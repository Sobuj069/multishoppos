<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker 6 - 4x4 Address Pill Label</title>
    <style>
        @page { size: 4in 4in; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Arial', sans-serif; background: #fff; color: #000; padding: 10px; font-size: 10px; }
        .sticker-card { width: 3.8in; min-height: 3.8in; border: 2px solid #000; padding: 10px; display: flex; flex-direction: column; justify-content: space-between; page-break-after: always; }
        .top-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #000; padding-bottom: 6px; }
        .logo-box { background: #000; color: #fff; font-weight: bold; font-size: 12px; padding: 3px 10px; border-radius: 4px; }
        .meta-dt { text-align: right; font-size: 9px; }
        .cust-pill { border: 1.5px solid #000; border-radius: 6px; padding: 6px; margin: 8px 0; background: #fdfdfd; }
        .table-custom { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 9px; }
        .table-custom th, .table-custom td { border: 1px solid #000; padding: 3px 5px; }
        .table-custom th { background: #eee; }
        .barcode-bars { height: 26px; width: 75%; margin: 6px auto 2px auto; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 7px, transparent 7px, transparent 9px); }
        .barcode-txt { font-size: 9px; text-align: center; font-family: monospace; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $b)
    @php
        $inv = $b->invoice ?? null;
        $trackId = $b->tracking_id ?: ($inv?->invoice_no ?: 'SF123456789BD');
        $custName = $b->recipient_name ?: ($inv?->customer?->name ?: 'Customer');
        $custPhone = $b->recipient_phone ?: ($inv?->customer?->phone ?: '01700000000');
        $custAddr = $b->recipient_address ?: ($inv?->customer?->address ?: 'Uttara, Dhaka');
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

            <div class="cust-pill">
                <div style="font-weight:bold; font-size:11px;">👤 {{ $custName }}</div>
                <div>📞 {{ $custPhone }}</div>
                <div>📍 {{ $custAddr }}</div>
                <div style="font-size:8.5px; color:#555; margin-top:2px;">
                    Courier: <strong>{{ $b->courier_name ?: 'Steadfast' }}</strong> | Parcel ID: {{ $trackId }}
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
                            <td>{{ Str::limit($it->product?->name ?? 'Product', 20) }}</td>
                            <td style="text-align:center;">{{ $it->main_qty }}</td>
                            <td style="text-align:right;">{{ $it->rate }}</td>
                            <td style="text-align:right;">{{ $it->subtotal }}</td>
                        </tr>
                        @endforeach
                    @else
                        <tr><td>Premium Cotton Panjabi</td><td style="text-align:center;">1</td><td style="text-align:right;">1850</td><td style="text-align:right;">1850</td></tr>
                        <tr><td>Leather Wallet</td><td style="text-align:center;">2</td><td style="text-align:right;">650</td><td style="text-align:right;">1300</td></tr>
                    @endif
                </tbody>
            </table>

            <div style="display:flex; justify-content:space-between; font-weight:bold; font-size:12px; margin-top:4px;">
                <span>COD / DUE:</span>
                <span>{{ number_format($cod, 2) }}</span>
            </div>
        </div>

        <div>
            <div class="barcode-bars"></div>
            <div class="barcode-txt">{{ $trackId }}</div>
        </div>
    </div>
    @endforeach
</body>
</html>