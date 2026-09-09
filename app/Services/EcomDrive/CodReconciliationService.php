<?php

namespace App\Services\EcomDrive;

use App\Models\CourierCodReconciliation;
use App\Models\CourierCodEntry;
use App\Models\Invoice;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\ActualPayment;
use Illuminate\Support\Facades\DB;

class CodReconciliationService
{
    /**
     * Process and match a list of courier tracking IDs against POS invoices.
     */
    public function processSettlement($courierName, $statementRef, $settlementDate, array $parcelEntries, $bankAccountId, $userId = null)
    {
        return DB::transaction(function () use ($courierName, $statementRef, $settlementDate, $parcelEntries, $bankAccountId, $userId) {
            $totalParcels = count($parcelEntries);
            $totalCod = 0;
            $totalDelivery = 0;
            $totalCodFee = 0;
            $totalReturnFee = 0;

            foreach ($parcelEntries as $entry) {
                $totalCod += (float)($entry['cod_amount'] ?? 0);
                $totalDelivery += (float)($entry['delivery_fee'] ?? 0);
                $totalCodFee += (float)($entry['cod_fee'] ?? 0);
                $totalReturnFee += (float)($entry['return_fee'] ?? 0);
            }

            $netPayout = $totalCod - ($totalDelivery + $totalCodFee + $totalReturnFee);

            $reconciliation = CourierCodReconciliation::create([
                'courier_name' => $courierName,
                'statement_ref' => $statementRef,
                'settlement_date' => $settlementDate,
                'total_parcels' => $totalParcels,
                'total_cod_amount' => $totalCod,
                'total_delivery_fee' => $totalDelivery,
                'total_cod_fee' => $totalCodFee,
                'total_return_fee' => $totalReturnFee,
                'net_settlement_amount' => $netPayout,
                'bank_account_id' => $bankAccountId,
                'status' => 'reconciled',
                'created_by' => $userId ?: auth()->id(),
            ]);

            foreach ($parcelEntries as $entry) {
                $trackingId = trim($entry['tracking_id']);
                $cod = (float)($entry['cod_amount'] ?? 0);
                $delFee = (float)($entry['delivery_fee'] ?? 0);
                $codFee = (float)($entry['cod_fee'] ?? 0);
                $retFee = (float)($entry['return_fee'] ?? 0);
                $net = $cod - ($delFee + $codFee + $retFee);

                $inv = Invoice::where('tracking_id', $trackingId)
                    ->orWhere('invoice_no', $trackingId)
                    ->first();

                CourierCodEntry::create([
                    'reconciliation_id' => $reconciliation->id,
                    'invoice_id' => $inv?->id,
                    'tracking_id' => $trackingId,
                    'cod_amount' => $cod,
                    'delivery_fee' => $delFee,
                    'cod_fee' => $codFee,
                    'return_fee' => $retFee,
                    'net_amount' => $net,
                    'status' => $inv ? 'matched' : 'unmatched',
                ]);

                // Auto update invoice payment & status
                if ($inv) {
                    $inv->paid_amount = $inv->total_amount;
                    $inv->due_amount = 0;
                    $inv->status = 'Paid';
                    $inv->order_status = 'Delivered';
                    $inv->save();

                    ActualPayment::create([
                        'invoice_id' => $inv->id,
                        'customer_id' => $inv->customer_id,
                        'amount' => $inv->total_amount,
                        'payment_type' => 'Courier COD Settlement',
                        'bank_account_id' => $bankAccountId,
                        'date' => $settlementDate,
                    ]);
                }
            }

            // Credit Bank Account
            if ($bankAccountId && $netPayout > 0) {
                $bank = BankAccount::find($bankAccountId);
                if ($bank) {
                    $bank->increment('current_balance', $netPayout);

                    BankTransaction::create([
                        'bank_account_id' => $bankAccountId,
                        'transaction_type' => 'Deposit',
                        'amount' => $netPayout,
                        'date' => $settlementDate,
                        'note' => "Courier COD Remittance Payout ({$courierName} - Ref: {$statementRef})",
                    ]);
                }
            }

            return $reconciliation;
        });
    }
}