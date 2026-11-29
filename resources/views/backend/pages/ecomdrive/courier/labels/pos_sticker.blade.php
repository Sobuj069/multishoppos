<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS Sticker - 80mm Receipt</title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Courier New', Courier, monospace; background: #fff; color: #000; width: 78mm; margin: 0 auto; padding: 10px 6px; font-size: 11px; }
        .receipt-card { page-break-after: always; text-align: center; }
        .logo-box { display: inline-block; background: #000; color: #fff; font-size: 10px; font-weight: bold; padding: 2px 10px; border-radius: 3px; margin-bottom: 3px; }
        .sub-title { font-size: 12px; font-weight: bold; margin-bottom: 8px; }
        .meta-grid { display: flex; justify-content: space-between; text-align: left; font-size: 9.5px; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 6px; }
        .items-tbl { width: 100%; border-collapse: collapse; margin-bottom: 6px; font-size: 10px; }
        .items-tbl th { background: #000; color: #fff; padding: 3px 4px; text-align: left; }
        .items-tbl td { padding: 3px 4px; border-bottom: 1px dashed #ddd; text-align: left; }
        .total-band { background: #000; color: #fff; font-size: 13px; font-weight: bold; padding: 4px 8px; display: flex; justify-content: space-between; margin: 6px 0; }
        .footer-row { display: flex; justify-content: space-between; font-size: 10px; font-weight: bold; margin-top: 6px; border-top: 1px solid #000; padding-top: 4px; }
        .barcode-bars { height: 30px; width: 80%; margin: 8px auto 2px auto; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 7px, transparent 7px, transparent 9px); }
        .barcode-txt { font-size: 10px; font-weight: bold; letter-spacing: 2px; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $b)
    @php
        $inv = $b->invoice ?? null;
        $storeName = get_setting('com_name') ?: 'SM Cloud POS';
        $custName = $b->recipient_name ?: ($inv?->customer?->name ?: 'Unknown Customer');
        $invNo = $inv?->invoice_no ?: ($b->tracking_id ?: 'INV-10045');
        $seller = $inv?->user?->name ?: (auth()->user()?->name ?: 'Staff');
        $total = $b->cod_amount ?: ($inv?->total_amount ?: 2580);
    @endphp
    <div class="receipt-card">
        <div class="logo-box">LOGO</div>
        <div style="font-size: 14px; font-weight: bold; margin-top: 2px;">{{ $storeName }}</div>
        <div class="sub-title">POS Machine Bill</div>

        <div class="meta-grid">
            <div>
                <strong>ISSUED TO:</strong><br>{{ $custName }}
            </div>
            <div style="text-align: right;">
                <strong>ORDER NO:</strong> {{ $invNo }}<br>
                <strong>DATE:</strong> {{ date('d/m/Y') }}
            </div>
        </div>

        <table class="items-tbl">
            <thead>
                <tr>
                    <th>DESCRIPTION</th>
                    <th style="text-align:right;">PRICE</th>
                    <th style="text-align:center;">QTY</th>
                    <th style="text-align:right;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @if($inv && $inv->items && count($inv->items) > 0)
                    @foreach($inv->items as $it)
                    <tr>
                        <td>{{ Str::limit($it->product?->name ?? 'Product', 15) }}</td>
                        <td style="text-align:right;">{{ $it->rate }}</td>
                        <td style="text-align:center;">{{ $it->main_qty }}</td>
                        <td style="text-align:right;">{{ $it->subtotal }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr><td>Cotton Panjabi</td><td style="text-align:right;">1850</td><td style="text-align:center;">1</td><td style="text-align:right;">1850</td></tr>
                    <tr><td>Leather Wallet</td><td style="text-align:right;">650</td><td style="text-align:center;">2</td><td style="text-align:right;">1300</td></tr>
                @endif
            </tbody>
        </table>

        <div class="total-band">
            <span>TOTAL:</span>
            <span>{{ number_format($total, 2) }}</span>
        </div>

        <div class="footer-row">
            <span>SELLER: {{ $seller }}</span>
            <span>THANK YOU</span>
        </div>

        <div class="barcode-bars"></div>
        <div class="barcode-txt">{{ $invNo }}</div>
    </div>
    @endforeach
</body>
</html>