@extends('backend.layouts.master')
@section('page-title', __('Packing Slip & Delivery Note'))
@push('css')
    <style>
        .packing-wrapper {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border: 2px solid #000;
            font-family: Arial, sans-serif;
            color: #000;
        }
        .packing-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .packing-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .packing-table th, .packing-table td {
            border: 1px solid #000;
            padding: 8px 12px;
            font-size: 13px;
        }
        .packing-table th {
            background: #f0f0f0;
            font-weight: bold;
        }
        .check-box {
            width: 16px;
            height: 16px;
            border: 1.5px solid #000;
            display: inline-block;
        }
        @media print {
            .no-print, .leftbar, .topbar, .topbar-mobile, .footerbar, .sidebar-overlay { display: none !important; }
            .rightbar { margin-left: 0 !important; width: 100% !important; }
            .packing-wrapper { border: 2px solid #000 !important; margin: 0 !important; max-width: 100% !important; }
            @page { size: A4; margin: 10mm; }
        }
    </style>
@endpush

@section('invoice')
<div class="container-fluid py-3">
    @include('backend.pages.invoice.partials.print-format-switcher', ['activeDesign' => 'packing'])
    <div class="d-flex justify-content-end mb-3 no-print gap-2" style="max-width: 800px; margin: 0 auto 15px auto;">
        <button onclick="window.print()" class="btn btn-dark btn-sm rounded-lg font-weight-bold px-3 py-2">
            <i class="feather icon-printer mr-1"></i> {{ __('Print Packing Slip') }}
        </button>
        <a href="{{ route('invoice.index') }}" class="btn btn-light border btn-sm rounded-lg font-weight-bold px-3 py-2">
            <i class="feather icon-arrow-left mr-1"></i> {{ __('Back') }}
        </a>
    </div>

    <div class="packing-wrapper">
        <div class="packing-header">
            <div>
                <h2 style="font-size: 22px; font-weight: 900; margin: 0;">{{ get_setting('com_name') ?: 'Store' }}</h2>
                <div style="font-size: 12px;">{{ get_setting('com_phone') }} | {{ get_setting('com_address') }}</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 16px; font-weight: 900; text-transform: uppercase;">PACKING SLIP / DISPATCH</div>
                <div style="font-size: 14px; font-weight: bold;">Order #{{ $invoice->invoice_no }}</div>
                <div style="font-size: 12px;">Date: {{ date('d M, Y', strtotime($invoice->created_at)) }}</div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 13px;">
            <div style="width: 48%; border: 1px dashed #000; padding: 12px;">
                <strong>DELIVER TO (RECIPIENT):</strong>
                <div style="font-size: 15px; font-weight: bold; margin-top: 4px;">{{ $invoice->customer?->name }}</div>
                <div>📞 {{ $invoice->customer?->phone }}</div>
                <div>📍 {{ $invoice->customer?->address }}</div>
            </div>
            <div style="width: 48%; border: 1px dashed #000; padding: 12px;">
                <strong>DISPATCH DETAILS:</strong>
                <div>Payment Method: <strong>{{ $invoice->payment_type ?? 'COD' }}</strong></div>
                <div>Collect COD Amount: <strong style="font-size: 16px;">{{ get_setting('com_currency') ?: '৳' }} {{ number_format(($invoice->total_due > 0 ? $invoice->total_due : ($invoice->total_amount ?? $invoice->grand_total ?? 0)), 2) }}</strong></div>
                <div>Fulfillment By: {{ $invoice->user?->name ?? 'Fulfillment Team' }}</div>
            </div>
        </div>

        <table class="packing-table">
            <thead>
                <tr>
                    <th width="40" style="text-align:center;">Check</th>
                    <th width="40">#</th>
                    <th>Item Description & SKU</th>
                    <th width="80" style="text-align:center;">Qty</th>
                    <th width="120" style="text-align:right;">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->invoiceItems as $k => $item)
                    <tr>
                        <td style="text-align:center;"><span class="check-box"></span></td>
                        <td>{{ $k + 1 }}</td>
                        <td>
                            <strong>{{ $item->product?->name }}</strong>
                            @if($item->product_variation)
                                ({{ $item->product_variation->size?->size }} - {{ $item->product_variation->color?->color }})
                            @endif
                            @if(!empty($item->imei))
                                <br><small>SN/IMEI: {{ $item->imei }}</small>
                            @endif
                        </td>
                        <td style="text-align:center; font-weight:bold;">{{ $item->actual_main ?? $item->main_qty }}</td>
                        <td style="text-align:right;">{{ number_format((float)($item->subtotal ?? (($item->rate ?? $item->price ?? 0) * ($item->actual_main ?? $item->main_qty ?? 1))), 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="border-top: 2px solid #000; padding-top: 15px; display: flex; justify-content: space-between; font-size: 12px;">
            <div>
                <strong>Quality & Packing Checklist:</strong>
                <div>[ ] All items verified & packed &nbsp; [ ] Warranty card included &nbsp; [ ] Fragile sticker placed</div>
            </div>
            <div style="text-align: right;">
                <strong>Packed By:</strong> _______________________
            </div>
        </div>
    </div>
</div>
@endsection