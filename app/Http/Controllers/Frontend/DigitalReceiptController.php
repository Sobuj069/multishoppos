<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DigitalReceiptController extends Controller
{
    public function show($invoice_no)
    {
        $query = Invoice::with([
            'customer',
            'user',
            'branch',
            'invoiceItems.product.unit',
            'invoiceItems.product_variation.size',
            'invoiceItems.product_variation.color',
            'installment.schedules'
        ]);

        // Prevent sequential invoice enumeration by unauthenticated visitors:
        // Public access requires the unguessable unique_id token; authenticated staff may also look up by invoice_no/id (branch-scoped).
        if (auth()->check()) {
            $query->where(function ($q) use ($invoice_no) {
                $q->where('unique_id', $invoice_no)
                  ->orWhere('invoice_no', $invoice_no)
                  ->orWhere('id', $invoice_no);
            });
        } else {
            $query->where('unique_id', $invoice_no);
        }

        $invoice = $query->firstOrFail();

        return view('frontend.digital_receipt', compact('invoice'));
    }
}
