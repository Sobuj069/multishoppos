<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker 4 - 3x4 Striped Parcel Label</title>
    <style>
        @page { size: 3in 4in; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Arial', sans-serif; background: #fff; color: #000; padding: 8px; font-size: 9.5px; }
        .sticker-card { width: 2.85in; min-height: 3.85in; border: 1.5px solid #000; padding: 8px; display: flex; flex-direction: column; justify-content: space-between; page-break-after: always; }
        .top-banner { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #000; padding-bottom: 4px; }
        .logo-box { background: #000; color: #fff; font-weight: bold; font-size: 10px; padding: 3px 8px; border-radius: 3px; }
        .parcel-hdr { text-align: right; }
        .parcel-hdr .p-title { font-weight: bold; font-size: 10px; }
        .meta-sub { font-size: 8px; color: #444; margin: 3px 0; }
        .cust-box { border: 1px dashed #444; padding: 4px; margin: 4px 0; border-radius: 3px; }
        .cust-name { font-weight: bold; font-size: 10px; }
        .prod-tbl { width: 100%; border-collapse: collapse; margin: 4px 0; font-size: 8.5px; }
        .prod-tbl th, .prod-tbl td { border: 1px solid #ccc; padding: 2px 4px; }
        .prod-tbl th { background: #000; color: #fff; }
        .prod-tbl tr:nth-child(even) { background: #f9f9f9; }
        .note-box { font-size: 8px; background: #f1f1f1; padding: 3px 5px; border-left: 3px solid #000; margin-top: 4px; }
        .barcode-bars { height: 22px; width: 70%; margin: 4px auto 1px auto; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 6px, transparent 6px, transparent 8px); }
        .barcode-txt { font-size: 8px; text-align: center; font-family: monospace; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $b)
    @php
        $inv = $b->invoice ?? null;
        $phone = get_setting('com_phone') ?: '01700000000';
        $trackId = $b->tracking_id ?: ($inv?->invoice_no ?: 'SF123456789BD');
        $custName = $b->recipient_name ?: ($inv?->customer?->name ?: 'Customer');
        $custPhone = $b->recipient_phone ?: ($inv?->customer?->phone ?: '01700000000');
        $custAddr = $b->recipient_address ?: ($inv?->customer?->address ?: 'Uttara, Dhaka');
        $cod = $b->cod_amount ?: ($inv?->total_due > 0 ? $inv?->total_due : ($inv?->total_amount ?: 2580));
    @endphp
    <div class="sticker-card">
        <div>
            <div class="top-banner">
                <div class="logo-box">LOGO</div>
                <div class="parcel-hdr">
                    <div class="p-title">Parcel Id</div>
                    <div style="font-weight:bold; font-size:9px;">{{ $trackId }}</div>
                </div>
            </div>

            <div class="meta-sub">
                Hotline: {{ $phone }} | DATE: {{ date('d M Y') }}<br>
                Courier: <strong>{{ $b->courier_name ?: 'Steadfast Courier' }}</strong>
            </div>

            <div class="cust-box">
                <div>Invoice To:</div>
                <div class="cust-name">👤 {{ $custName }}</div>
                <div>📞 {{ $custPhone }}</div>
                <div>📍 {{ $custAddr }}</div>
            </div>

            <table class="prod-tbl">
                <thead>
                    <tr><th>Product</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Price</th></tr>
                </thead>
                <tbody>
                    @if($inv && $inv->items && count($inv->items) > 0)
                        @foreach($inv->items as $it)
                        <tr>
                            <td>{{ Str::limit($it->product?->name ?? 'Product', 18) }}</td>
                            <td style="text-align:center;">{{ $it->main_qty }}</td>
                            <td style="text-align:right;">{{ $it->rate }}</td>
                        </tr>
                        @endforeach
                    @else
                        <tr><td>Premium Cotton Panjabi</td><td style="text-align:center;">1</td><td style="text-align:right;">1850</td></tr>
                        <tr><td>Leather Wallet</td><td style="text-align:center;">2</td><td style="text-align:right;">650</td></tr>
                    @endif
                </tbody>
            </table>

            <div style="text-align: right; font-size: 8.5px; font-weight: bold; margin-top: 3px;">
                Due Amount: {{ number_format($cod, 2) }}
            </div>

            <div class="note-box">
                Order Note: {{ $inv?->note ?: 'Gift wrap the first item.' }}
            </div>
        </div>

        <div>
            <div class="barcode-bars"></div>
            <div class="barcode-txt">{{ $inv?->invoice_no ?: $trackId }}</div>
        </div>
    </div>
    @endforeach
</body>
</html>