<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DigitalReceiptController extends Controller
{
    public function show($invoice_no)
    {
        $invoice = Invoice::with(['customer', 'user', 'branch', 'invoiceItems.product'])
            ->where('invoice_no', $invoice_no)
            ->orWhere('id', $invoice_no)
            ->firstOrFail();

        return view('frontend.digital_receipt', compact('invoice'));
    }
}
