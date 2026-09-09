<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\AbandonedCart;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Customer;
use App\Models\UtmAttribution;
use App\Services\EcomDrive\MetaCapiService;
use App\Services\EcomDrive\SmsAutomationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FunnelCheckoutController extends Controller
{
    use \App\Http\Controllers\Backend\EcomDrive\AutoMigratesEcomDrive;

    protected $capiService;
    protected $smsService;

    public function __construct(MetaCapiService $capiService, SmsAutomationService $smsService)
    {
        $this->capiService = $capiService;
        $this->smsService = $smsService;
    }

    public function show($slug)
    {
        $this->ensureEcomDriveMigrated();

        $page = LandingPage::with('mainProduct')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $page->increment('visits_count');

        // Fire Meta CAPI ViewContent event
        $this->capiService->sendEvent('ViewContent', null, [
            'content_name' => $page->title,
            'value' => (float)$page->mainProduct?->price,
        ]);

        return view('frontend.funnel.checkout', compact('page'));
    }

    public function captureKeystroke(Request $request)
    {
        $this->ensureEcomDriveMigrated();

        $sessionId = $request->session_id ?: session()->getId();
        $phone = $request->phone;

        if ($phone && strlen($phone) >= 6) {
            AbandonedCart::updateOrCreate(
                ['session_id' => $sessionId],
                [
                    'customer_name' => $request->name,
                    'customer_phone' => $phone,
                    'customer_address' => $request->address,
                    'district' => $request->district,
                    'subtotal' => $request->subtotal ?? 0,
                    'shipping_cost' => $request->shipping_cost ?? 0,
                    'total_amount' => $request->total_amount ?? 0,
                    'status' => 'abandoned',
                ]
            );
        }

        return response()->json(['success' => true]);
    }

    public function submitOrder(Request $request, $slug)
    {
        $this->ensureEcomDriveMigrated();

        $page = LandingPage::with('mainProduct')->where('slug', $slug)->firstOrFail();

        $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_phone' => 'required|string|max:50',
            'customer_address' => 'required|string|max:300',
            'district' => 'required|string',
        ]);

        $shipping = ($request->district === 'Dhaka') ? $page->delivery_inside_dhaka : $page->delivery_outside_dhaka;
        $product = $page->mainProduct;
        $qty = max(1, (int)($request->quantity ?? 1));
        $subtotal = ($product->price ?? 0) * $qty;
        $totalAmount = $subtotal + $shipping;

        $invoice = DB::transaction(function() use ($request, $page, $product, $qty, $shipping, $subtotal, $totalAmount) {
            $customer = Customer::firstOrCreate(
                ['phone' => $request->customer_phone],
                ['name' => $request->customer_name, 'address' => $request->customer_address, 'branch_id' => 1]
            );

            $invoiceNo = 'WEB-' . date('ymd') . '-' . rand(1000, 9999);

            $inv = Invoice::create([
                'invoice_no' => $invoiceNo,
                'customer_id' => $customer->id,
                'branch_id' => 1,
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'due_amount' => $totalAmount,
                'sale_type' => 'Online',
                'order_status' => 'Pending',
                'delivery_charge' => $shipping,
                'sub_total' => $subtotal,
                'status' => 'Unpaid',
                'description' => "Landing Page Order: {$page->title}",
                'invoice_date' => now(),
            ]);

            InvoiceItem::create([
                'invoice_id' => $inv->id,
                'product_id' => $product->id,
                'branch_id' => 1,
                'main_qty' => $qty,
                'unit_price' => $product->price ?? 0,
                'total_price' => $subtotal,
            ]);

            // Save UTM data if present
            UtmAttribution::create([
                'invoice_id' => $inv->id,
                'utm_source' => $request->utm_source ?: 'LandingPage',
                'utm_medium' => $request->utm_medium ?: 'direct',
                'utm_campaign' => $request->utm_campaign ?: $page->slug,
                'referrer_url' => $request->header('referer'),
                'ip_address' => $request->ip(),
            ]);

            // Mark abandoned cart as recovered if exists
            $sessionId = $request->session_id ?: session()->getId();
            AbandonedCart::where('session_id', $sessionId)->orWhere('customer_phone', $request->customer_phone)->update([
                'status' => 'recovered',
                'recovered_invoice_id' => $inv->id,
                'recovered_at' => now(),
            ]);

            $page->increment('orders_count');

            return $inv;
        });

        // Fire Meta CAPI Purchase event
        $this->capiService->sendEvent('Purchase', $invoice, [
            'value' => (float)$invoice->total_amount,
        ]);

        // Trigger SMS
        $this->smsService->triggerEvent('order_created', $invoice);

        return redirect()->route('funnel.success', ['invoice_no' => $invoice->invoice_no]);
    }

    public function success(Request $request)
    {
        $invoiceNo = $request->query('invoice_no');
        $invoice = Invoice::where('invoice_no', $invoiceNo)->first();

        return view('frontend.funnel.success', compact('invoice'));
    }
}