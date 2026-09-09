<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker 7 - 4x4 Wide Dispatch Label</title>
    <style>
        @page { size: 4in 4in; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Arial', sans-serif; background: #fff; color: #000; padding: 10px; font-size: 10px; }
        .sticker-card { width: 3.8in; min-height: 3.8in; border: 2px solid #000; padding: 10px; display: flex; flex-direction: column; justify-content: space-between; page-break-after: always; }
        .top-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #000; padding-bottom: 6px; }
        .logo-box { background: #000; color: #fff; font-weight: 900; font-size: 12px; padding: 4px 12px; border-radius: 4px; }
        .top-dt { text-align: right; font-size: 9px; font-weight: bold; }
        .mid-grid { display: flex; justify-content: space-between; gap: 8px; margin: 8px 0; border-bottom: 1px dashed #999; padding-bottom: 6px; }
        .left-cust { flex: 1; font-size: 9.5px; line-height: 1.35; }
        .right-barcode { width: 45%; text-align: center; display: flex; flex-direction: column; justify-content: center; }
        .barcode-bars-lg { height: 35px; width: 100%; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 7px, transparent 7px, transparent 9px); }
        .parcel-tag { font-size: 10px; font-weight: bold; margin-top: 4px; }
        .table-custom { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 9px; }
        .table-custom th, .table-custom td { border: 1px solid #000; padding: 3px 5px; }
        .table-custom th { background: #000; color: #fff; }
        .totals-bar { display: flex; justify-content: space-between; align-items: center; background: #000; color: #fff; padding: 4px 8px; font-weight: bold; font-size: 11px; border-radius: 3px; margin-top: 4px; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $b)
    @php
        $inv = $b->invoice ?? null;
        $trackId = $b->tracking_id ?: ($inv?->invoice_no ?: 'SF123456789BD');
        $custName = $b->recipient_name ?: ($inv?->customer?->name ?: 'Customer');
        $custPhone = $b->recipient_phone ?: ($inv?->customer?->phone ?: '01712345678');
        $custAddr = $b->recipient_address ?: ($inv?->customer?->address ?: 'Flat B-4, House 25, Road 11, Sector 10, Uttara, Dhaka');
        $cod = $b->cod_amount ?: ($inv?->total_due > 0 ? $inv?->total_due : ($inv?->total_amount ?: 2580));
    @endphp
    <div class="sticker-card">
        <div>
            <div class="top-row">
                <div class="logo-box">LOGO</div>
                <div class="top-dt">
                    <div>Date: {{ date('d/m/Y') }}</div>
                    <div>IV No: {{ $inv?->invoice_no ?: 'INV-10045' }}</div>
                </div>
            </div>

            <div class="mid-grid">
                <div class="left-cust">
                    <div>Courier: <strong>{{ $b->courier_name ?: 'Steadfast Courier' }}</strong></div>
                    <div style="font-weight:bold; font-size:10.5px; margin-top:2px;">👤 {{ $custName }}</div>
                    <div>📞 {{ $custPhone }}</div>
                    <div style="font-size:8.5px;">📍 {{ $custAddr }}</div>
                </div>
                <div class="right-barcode">
                    <div class="barcode-bars-lg"></div>
                    <div style="font-size:8px; font-family:monospace; font-weight:bold;">{{ $inv?->invoice_no ?: 'INV-10045' }}</div>
                    <div class="parcel-tag">Parcel ID: {{ $trackId }}</div>
                </div>
            </div>

            <table class="table-custom">
                <thead>
                    <tr><th>Product</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Price</th><th style="text-align:right;">Total</th></tr>
                </thead>
                <tbody>
                    @if($inv && $inv->items && count($inv->items) > 0)
                        @foreach($inv->items as $it)
                        <tr>
                            <td>{{ Str::limit($it->product?->name ?? 'Product', 18) }}</td>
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

        <div class="totals-bar">
            <span>TOTAL / COD DUE:</span>
            <span>{{ number_format($cod, 2) }}</span>
        </div>
    </div>
    @endforeach
</body>
</html>