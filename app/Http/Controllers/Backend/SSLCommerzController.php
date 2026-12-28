<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\SslcommerzPayment;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SSLCommerzController extends Controller
{
    private function resolveCheckoutInvoice($id): Invoice
    {
        $query = Invoice::with(['customer', 'branch', 'invoiceItems.product']);
        if (auth()->check()) {
            $query->where(function ($q) use ($id) {
                $q->where('unique_id', $id)
                  ->orWhere('id', $id)
                  ->orWhere('invoice_no', $id);
            });
        } else {
            // Public checkout links must use the unguessable unique_id token (blocks sequential /checkout/1, /checkout/2 enumeration)
            $query->where('unique_id', $id);
        }
        return $query->firstOrFail();
    }

    /**
     * Show Checkout & Online Payment Selection Page
     */
    public function checkout($id)
    {
        $invoice = $this->resolveCheckoutInvoice($id);

        // Strict SuperAdmin Permission Check: Only permitted merchants can use SSLCommerz
        if (!is_ssl_enabled_for_branch($invoice->branch_id)) {
            abort(403, 'Online Payment Gateway is not permitted for this merchant. SuperAdmin authorization required.');
        }

        $payments = SslcommerzPayment::where('invoice_id', $invoice->id)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $totalDue = (float) $invoice->total_due;
        $totalPaid = (float) $invoice->total_paid;
        $totalAmount = (float) $invoice->total_amount;
        $isFullySettled = ($totalDue <= 0.01) && ($totalPaid >= $totalAmount && $totalPaid > 0);

        return view('backend.pages.payment.sslcommerz-checkout', compact('invoice', 'payments', 'isFullySettled'));
    }

    /**
     * Initiate Payment Request to SSLCommerz API
     */
    public function initiate(Request $request, $id)
    {
        $invoice = $this->resolveCheckoutInvoice($id);

        // Strict SuperAdmin Permission Check: Only permitted merchants can use SSLCommerz
        if (!is_ssl_enabled_for_branch($invoice->branch_id)) {
            return back()->with('error', 'Online Payment Gateway is disabled for this merchant. SuperAdmin permission is required.');
        }

        $totalDue = (float) $invoice->total_due;
        $totalPaid = (float) $invoice->total_paid;
        $totalAmount = (float) $invoice->total_amount;

        // Prevent duplicate / multiple payments if already fully settled
        if ($totalDue <= 0.01 && $totalPaid >= $totalAmount && $totalPaid > 0) {
            return back()->with('error', 'This invoice has already been fully paid and settled. Multiple payments are disabled unless new balance is added in POS.');
        }

        // Determine payable amount
        $requestedAmount = (float) $request->input('amount');
        if ($requestedAmount > 0) {
            $payableAmount = $requestedAmount;
        } elseif ($totalDue > 0) {
            $payableAmount = $totalDue;
        } else {
            $payableAmount = $totalAmount;
        }

        // Strictly prevent paying more than the remaining due balance
        if ($totalDue > 0 && $payableAmount > $totalDue) {
            $payableAmount = $totalDue;
        }

        if ($payableAmount <= 0) {
            return back()->with('error', 'Payable balance is 0. No payment is required.');
        }

        // Generate unique transaction ID
        $tran_id = 'SSLCZ_' . $invoice->id . '_' . date('YmdHis') . '_' . rand(100, 999);

        // Fetch credentials dynamically for this merchant/branch
        $sslConfig = get_ssl_config_for_branch($invoice->branch_id);
        $storeId = $sslConfig['store_id'];
        $storePassword = $sslConfig['store_password'];
        $mode = $sslConfig['mode'];
        $currency = config('sslcommerz.currency', 'BDT');
        $verifySsl = config('sslcommerz.verify_ssl', false);

        $apiUrl = config("sslcommerz.endpoints.{$mode}.make_payment", 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php');

        // Prepare customer data with robust fallbacks
        $customerName  = trim($invoice->customer?->name ?: 'Unknown Customer');
        $customerPhone = trim($invoice->customer?->phone ?: '01700000000');
        $customerEmail = trim($invoice->customer?->email ?: 'customer@cloudpos.local');
        $customerAddress = trim($invoice->customer?->address ?: 'Dhaka, Bangladesh');

        // Construct SSLCommerz V4 Initiation Payload
        $postData = [
            'store_id'         => $storeId,
            'store_passwd'     => $storePassword,
            'total_amount'     => number_format($payableAmount, 2, '.', ''),
            'currency'         => $currency,
            'tran_id'          => $tran_id,
            'success_url'      => route('payment.sslcommerz.success'),
            'fail_url'         => route('payment.sslcommerz.fail'),
            'cancel_url'       => route('payment.sslcommerz.cancel'),
            'ipn_url'          => route('payment.sslcommerz.ipn'),

            // Customer Information
            'cus_name'         => $customerName,
            'cus_email'        => $customerEmail,
            'cus_add1'         => $customerAddress,
            'cus_city'         => 'Dhaka',
            'cus_state'        => 'Dhaka',
            'cus_postcode'     => '1200',
            'cus_country'      => 'Bangladesh',
            'cus_phone'        => $customerPhone,

            // Shipment Information
            'shipping_method'  => 'NO',
            'num_of_item'      => max(1, $invoice->invoiceItems->count()),

            // Product Information
            'product_name'     => 'Invoice #' . ($invoice->invoice_no ?: $invoice->id),
            'product_category' => 'Retail POS',
            'product_profile'  => 'general',

            // Custom metadata references
            'value_a'          => $invoice->id,
            'value_b'          => $invoice->branch_id,
            'value_c'          => auth()->id() ?? '',
            'value_d'          => $invoice->invoice_no,
        ];

        // Create pending payment log in database
        $paymentLog = SslcommerzPayment::create([
            'branch_id'        => $invoice->branch_id,
            'invoice_id'       => $invoice->id,
            'customer_id'      => $invoice->customer_id,
            'tran_id'          => $tran_id,
            'amount'           => $payableAmount,
            'currency'         => $currency,
            'status'           => 'PENDING',
            'payment_channel'  => 'sslcommerz',
            'created_by'       => auth()->id() ?? $invoice->created_by,
        ]);

        try {
            // Call SSLCommerz V4 API
            $response = Http::withOptions(['verify' => $verifySsl])
                ->asForm()
                ->timeout(30)
                ->post($apiUrl, $postData);

            $resData = $response->json();

            // Store raw response
            $paymentLog->update([
                'raw_init_response' => $resData ?: ['raw_body' => $response->body()],
            ]);

            if ($response->successful() && !empty($resData['status']) && $resData['status'] === 'SUCCESS' && !empty($resData['GatewayPageURL'])) {
                // Redirect user to SSLCommerz Hosted Checkout (bKash, Nagad, Cards)
                return redirect()->away($resData['GatewayPageURL']);
            }

            // Failure handling
            $errorMessage = $resData['failedreason'] ?? 'Failed to initiate payment session with SSLCommerz gateway.';
            $paymentLog->update([
                'status'        => 'FAILED',
                'error_message' => $errorMessage,
            ]);

            return back()->with('error', 'SSLCommerz Gateway Error: ' . $errorMessage);
        } catch (\Exception $e) {
            Log::error('SSLCommerz Initiation Exception: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $paymentLog->update([
                'status'        => 'FAILED',
                'error_message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Gateway Connection Error: ' . $e->getMessage());
        }
    }

    /**
     * SSLCommerz Success Callback (POST)
     * Performs strict bank-grade server-to-server verification via Order Validation API
     */
    public function success(Request $request)
    {
        $tran_id = $request->input('tran_id');
        $val_id  = $request->input('val_id');

        if (empty($tran_id) || empty($val_id)) {
            return redirect()->route('invoice.index')->with('error', 'Invalid callback payload from payment gateway.');
        }

        $paymentLog = SslcommerzPayment::where('tran_id', $tran_id)->first();
        if (!$paymentLog) {
            return redirect()->route('invoice.index')->with('error', 'Payment transaction record not found.');
        }

        // Check if already processed (Idempotency check)
        if ($paymentLog->status === 'VALIDATED') {
            return $this->redirectAfterPayment($paymentLog, 'Payment was already processed and verified successfully.');
        }

        // Server-to-Server Validation Call using branch credentials
        $validationResult = $this->validateTransactionWithServer($val_id, $paymentLog->branch_id);

        if ($validationResult['valid']) {
            $valData = $validationResult['data'];

            // Process invoice credit and bank transactions safely inside DB transaction
            $this->processPaymentSuccess($paymentLog, $valData, $val_id);

            $methodName = $valData['card_type'] ?? ($paymentLog->card_type ?: 'Digital Payment');
            $msg = "Payment of {$paymentLog->currency} " . number_format($paymentLog->amount, 2) . " via {$methodName} completed and verified successfully!";

            return $this->redirectAfterPayment($paymentLog, $msg, true);
        }

        // Validation failed
        $paymentLog->update([
            'status'        => 'FAILED',
            'val_id'        => $val_id,
            'error_message' => $validationResult['message'] ?? 'Validation server rejected transaction.',
            'raw_payload'   => $validationResult['data'] ?? [],
        ]);

        return $this->redirectAfterPayment($paymentLog, 'Payment validation failed: ' . ($validationResult['message'] ?? 'Verification rejected.'), false);
    }

    /**
     * SSLCommerz Fail Callback (POST)
     */
    public function fail(Request $request)
    {
        $tran_id = $request->input('tran_id');
        $paymentLog = SslcommerzPayment::where('tran_id', $tran_id)->first();

        if ($paymentLog && $paymentLog->status !== 'VALIDATED') {
            $paymentLog->update([
                'status'        => 'FAILED',
                'error_message' => $request->input('error') ?: 'Customer cancelled or transaction was declined.',
                'raw_payload'   => $request->all(),
            ]);
        }

        return $this->redirectAfterPayment($paymentLog, 'Payment was declined or failed. You may retry checkout.', false);
    }

    /**
     * SSLCommerz Cancel Callback (POST)
     */
    public function cancel(Request $request)
    {
        $tran_id = $request->input('tran_id');
        $paymentLog = SslcommerzPayment::where('tran_id', $tran_id)->first();

        if ($paymentLog && $paymentLog->status !== 'VALIDATED') {
            $paymentLog->update([
                'status'        => 'CANCELLED',
                'error_message' => 'Payment transaction was cancelled by user.',
                'raw_payload'   => $request->all(),
            ]);
        }

        return $this->redirectAfterPayment($paymentLog, 'Payment process was cancelled.', false);
    }

    /**
     * SSLCommerz Instant Payment Notification (IPN) Webhook
     */
    public function ipn(Request $request)
    {
        $tran_id = $request->input('tran_id');
        $val_id  = $request->input('val_id');

        Log::info('SSLCommerz IPN Received', $request->all());

        if (empty($tran_id) || empty($val_id)) {
            return response()->json(['status' => 'INVALID_INPUT'], 400);
        }

        $paymentLog = SslcommerzPayment::where('tran_id', $tran_id)->first();
        if (!$paymentLog) {
            return response()->json(['status' => 'TRANSACTION_NOT_FOUND'], 404);
        }

        if ($paymentLog->status === 'VALIDATED') {
            return response()->json(['status' => 'ALREADY_VALIDATED'], 200);
        }

        $validationResult = $this->validateTransactionWithServer($val_id, $paymentLog->branch_id);
        if ($validationResult['valid']) {
            $this->processPaymentSuccess($paymentLog, $validationResult['data'], $val_id);
            return response()->json(['status' => 'IPN_VALIDATED_SUCCESSFULLY'], 200);
        }

        return response()->json(['status' => 'VALIDATION_FAILED', 'reason' => $validationResult['message']], 400);
    }

    /**
     * Check transaction status via SSLCommerz API
     */
    public function checkStatus($tran_id)
    {
        $paymentLog = SslcommerzPayment::with('invoice')->where('tran_id', $tran_id)->firstOrFail();

        $sslConfig = get_ssl_config_for_branch($paymentLog->branch_id);
        $storeId = $sslConfig['store_id'];
        $storePassword = $sslConfig['store_password'];
        $mode = $sslConfig['mode'];

        $statusUrl = config("sslcommerz.endpoints.{$mode}.transaction_status");
        $verifySsl = config('sslcommerz.verify_ssl', false);

        $response = Http::withOptions(['verify' => $verifySsl])->get($statusUrl, [
            'merchant_trans_id' => $tran_id,
            'store_id'          => $storeId,
            'store_passwd'      => $storePassword,
            'format'            => 'json',
        ]);

        return response()->json([
            'local_payment' => $paymentLog,
            'sslcz_status'  => $response->json(),
        ]);
    }

    /**
     * Query SSLCommerz Order Validation API
     */
    protected function validateTransactionWithServer($val_id, $branchId = null): array
    {
        $sslConfig = get_ssl_config_for_branch($branchId);
        $storeId = $sslConfig['store_id'];
        $storePassword = $sslConfig['store_password'];
        $mode = $sslConfig['mode'];

        $validateUrl = config("sslcommerz.endpoints.{$mode}.order_validate", 'https://sandbox.sslcommerz.com/validator/api/validationserverAPI.php');
        $verifySsl = config('sslcommerz.verify_ssl', false);

        try {
            $response = Http::withOptions(['verify' => $verifySsl])
                ->timeout(30)
                ->get($validateUrl, [
                    'val_id'       => $val_id,
                    'store_id'     => $storeId,
                    'store_passwd' => $storePassword,
                    'v'            => 1,
                    'format'       => 'json',
                ]);

            $valData = $response->json();

            if (!$response->successful() || empty($valData)) {
                return ['valid' => false, 'message' => 'Empty or failed HTTP response from validation server.', 'data' => []];
            }

            $status = strtoupper($valData['status'] ?? '');
            if ($status === 'VALID' || $status === 'VALIDATED') {
                return ['valid' => true, 'message' => 'Valid', 'data' => $valData];
            }

            return ['valid' => false, 'message' => 'Validation server returned status: ' . ($valData['status'] ?? 'UNKNOWN'), 'data' => $valData];
        } catch (\Exception $e) {
            Log::error('Order Validation Exception: ' . $e->getMessage());
            return ['valid' => false, 'message' => 'Server communication error: ' . $e->getMessage(), 'data' => []];
        }
    }

    /**
     * Process validated payment into Invoice and Accounting Ledgers
     */
    protected function processPaymentSuccess(SslcommerzPayment $paymentLog, array $valData, string $val_id): void
    {
        DB::transaction(function () use ($paymentLog, $valData, $val_id) {
            $invoice = Invoice::lockForUpdate()->find($paymentLog->invoice_id);
            if (!$invoice) {
                return;
            }

            $paidAmount   = (float) $paymentLog->amount;
            $cardType     = $valData['card_type'] ?? 'SSLCommerz Gateway';
            $cardBrand    = $valData['card_brand'] ?? 'ONLINE';
            $bankTranId   = $valData['bank_tran_id'] ?? '';
            $cardIssuer   = $valData['card_issuer'] ?? '';

            // 1. Mark Payment Log VALIDATED
            $paymentLog->update([
                'val_id'       => $val_id,
                'card_type'    => $cardType,
                'card_brand'   => $cardBrand,
                'card_issuer'  => $cardIssuer,
                'bank_tran_id' => $bankTranId,
                'status'       => 'VALIDATED',
                'validated_at' => now(),
                'raw_payload'  => $valData,
            ]);

            // 2. Ensure Gateway Bank Account Exists
            $gatewayAccount = BankAccount::where('bank_name', 'LIKE', '%SSLCommerz%')
                ->orWhere('account_number', 'SSLCZ-001')
                ->orWhere('account_number', 'SSLCZ-DIGITAL-01')
                ->first();

            if (!$gatewayAccount) {
                $gatewayAccount = BankAccount::create([
                    'bank_name'       => 'SSLCommerz Gateway (bKash/Nagad/Cards)',
                    'account_number'  => 'SSLCZ-001',
                    'opening_balance' => 0.00,
                    'status'          => 1,
                    'date'            => date('Y-m-d'),
                    'created_by'      => $paymentLog->created_by ?: 1,
                ]);
            }

            // 3. Create Bank Transaction Record
            $bankTx = new BankTransaction();
            $bankTx->trans_type = 'deposit';
            $bankTx->pay_type   = 'sslcommerz';
            $bankTx->branch_id  = $invoice->branch_id;
            $bankTx->bank_id    = $gatewayAccount->id;
            $bankTx->invoice_id = $invoice->id;
            $bankTx->date       = Carbon::now()->format('Y-m-d');
            $bankTx->amount     = $paidAmount;
            $bankTx->note       = "Online Payment [{$cardBrand} - {$cardType}] TranID: {$paymentLog->tran_id} (BankRef: {$bankTranId})";
            $bankTx->status     = 'Approved';
            $bankTx->created_by = $paymentLog->created_by ?: 1;
            $bankTx->save();

            // 4. Create General Ledger Transaction
            $tx = new Transaction();
            $tx->transaction_type = 'Received from Customer';
            $tx->branch_id        = $invoice->branch_id;
            $tx->bank_id          = $gatewayAccount->id;
            $tx->invoice_id       = $invoice->id;
            $tx->customer_id      = $invoice->customer_id;
            $tx->date             = Carbon::now()->format('Y-m-d');
            $tx->debit            = null;
            $tx->credit           = $paidAmount;
            $tx->created_by       = $paymentLog->created_by ?: 1;
            $tx->save();

            // 5. Update Invoice Balances & Status
            $newTotalPaid = (float) $invoice->total_paid + $paidAmount;
            $newTotalDue  = max(0, (float) $invoice->total_amount - $newTotalPaid);

            $invoice->total_paid   = $newTotalPaid;
            $invoice->total_due    = $newTotalDue;
            $invoice->order_status = ($newTotalDue <= 0.01) ? 'Paid' : 'Partial';
            $invoice->status       = 1;
            $invoice->save();
        });
    }

    /**
     * Helper redirect after payment flow completes
     */
    protected function redirectAfterPayment(?SslcommerzPayment $paymentLog, string $message, bool $success = true)
    {
        $statusKey = $success ? 'success' : 'error';

        if (!$paymentLog) {
            return redirect()->route('invoice.index')->with($statusKey, $message);
        }

        // If user is logged in
        if (auth()->check()) {
            return redirect()->route('invoice.index')->with($statusKey, $message);
        }

        // If public customer checkout, redirect to public digital receipt
        if ($paymentLog->invoice) {
            return redirect()->route('receipt.digital', $paymentLog->invoice->invoice_no ?: $paymentLog->invoice->id)->with($statusKey, $message);
        }

        return redirect()->route('invoice.index')->with($statusKey, $message);
    }
}
