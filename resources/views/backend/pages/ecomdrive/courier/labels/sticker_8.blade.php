<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker 8 - 4x3 SKU Condensed Label</title>
    <style>
        @page { size: 4in 3in; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Arial', sans-serif; background: #fff; color: #000; padding: 8px; font-size: 9.5px; }
        .sticker-card { width: 3.85in; min-height: 2.85in; border: 1.5px solid #000; padding: 8px; display: flex; flex-direction: column; justify-content: space-between; page-break-after: always; }
        .top-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 1.5px solid #000; padding-bottom: 4px; }
        .logo-box { background: #000; color: #fff; font-weight: bold; font-size: 11px; padding: 2px 10px; border-radius: 3px; }
        .meta-dt { text-align: right; font-size: 8.5px; }
        .cust-row { display: flex; justify-content: space-between; margin: 4px 0; font-size: 9px; }
        .sku-table { width: 100%; border-collapse: collapse; margin: 4px 0; font-size: 8.5px; }
        .sku-table th, .sku-table td { border: 1px solid #000; padding: 2px 4px; }
        .sku-table th { background: #000; color: #fff; }
        .barcode-bars { height: 22px; width: 60%; margin: 2px auto 1px auto; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 6px, transparent 6px, transparent 8px); }
        .barcode-txt { font-size: 8px; text-align: center; font-family: monospace; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $b)
    @php
        $inv = $b->invoice ?? null;
        $trackId = $b->tracking_id ?: ($inv?->invoice_no ?: 'SF123456789BD');
        $custName = $b->recipient_name ?: ($inv?->customer?->name ?: 'Customer');
        $custPhone = $b->recipient_phone ?: ($inv?->customer?->phone ?: '01700000000');
        $cod = $b->cod_amount ?: ($inv?->total_due > 0 ? $inv?->total_due : ($inv?->total_amount ?: 2580));
    @endphp
    <div class="sticker-card">
        <div>
            <div class="top-row">
                <div class="logo-box">LOGO</div>
                <div class="meta-dt">
                    <div>Date: {{ date('d/m/Y') }}</div>
                    <div>IV No: {{ $inv?->invoice_no ?: 'INV-10045' }}</div>
                </div>
            </div>

            <div class="cust-row">
                <div>
                    <strong>Courier:</strong> {{ $b->courier_name ?: 'Steadfast' }}<br>
                    <strong>Customer:</strong> {{ $custName }} ({{ $custPhone }})
                </div>
                <div style="text-align: right;">
                    <strong>Parcel ID:</strong> {{ $trackId }}<br>
                    <strong>COD:</strong> {{ number_format($cod, 2) }}
                </div>
            </div>

            <table class="sku-table">
                <thead>
                    <tr><th>Product SKU / Code</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Price</th><th style="text-align:right;">Total</th></tr>
                </thead>
                <tbody>
                    @if($inv && $inv->items && count($inv->items) > 0)
                        @foreach($inv->items as $it)
                        <tr>
                            <td>{{ $it->product?->name ?? 'SKU-ITEM' }}</td>
                            <td style="text-align:center;">{{ $it->main_qty }}</td>
                            <td style="text-align:right;">{{ $it->rate }}</td>
                            <td style="text-align:right;">{{ $it->subtotal }}</td>
                        </tr>
                        @endforeach
                    @else
                        <tr><td>PNJ-NVY-L - Premium Cotton</td><td style="text-align:center;">1</td><td style="text-align:right;">1850</td><td style="text-align:right;">1850</td></tr>
                        <tr><td>WLT-BRN-01 - Leather Wallet</td><td style="text-align:center;">2</td><td style="text-align:right;">650</td><td style="text-align:right;">1300</td></tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div>
            <div class="barcode-bars"></div>
            <div class="barcode-txt">{{ $trackId }}</div>
        </div>
    </div>
    @endforeach
</body>
</html>