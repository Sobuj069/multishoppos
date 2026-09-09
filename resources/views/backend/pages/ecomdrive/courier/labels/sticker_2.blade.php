<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker 2 - 3x4 Inch Ruled Label</title>
    <style>
        @page { size: 3in 4in; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Arial', sans-serif; background: #fff; color: #000; padding: 8px; font-size: 10px; }
        .sticker-card { width: 2.85in; min-height: 3.85in; border: 1.5px solid #000; padding: 8px; display: flex; flex-direction: column; justify-content: space-between; page-break-after: always; }
        .hdr { display: flex; justify-content: space-between; align-items: baseline; border-bottom: 1.5px solid #000; padding-bottom: 4px; }
        .hdr-title { font-weight: 900; font-size: 13px; }
        .hdr-help { font-size: 8.5px; color: #333; }
        .meta-row { display: flex; justify-content: space-between; font-size: 8.5px; margin: 4px 0; border-bottom: 1px dashed #ccc; padding-bottom: 4px; }
        .inv-to { font-size: 9px; line-height: 1.3; margin: 4px 0; }
        .inv-to-title { font-weight: bold; font-size: 9.5px; }
        .table-wrap { width: 100%; border-collapse: collapse; margin: 5px 0; font-size: 8.5px; }
        .table-wrap th, .table-wrap td { border: 1px solid #000; padding: 2px 4px; text-align: left; }
        .table-wrap th { background: #f0f0f0; font-weight: bold; }
        .totals-row { display: flex; justify-content: flex-end; font-size: 8.5px; }
        .totals-table { width: 55%; border-collapse: collapse; }
        .totals-table td { padding: 1px 3px; text-align: right; }
        .due-row { font-weight: bold; font-size: 10px; border-top: 1px solid #000; }
        .barcode-bars { height: 22px; width: 60%; margin: 2px auto 0 auto; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 6px, transparent 6px, transparent 8px); }
        .barcode-txt { font-size: 8px; text-align: center; font-family: monospace; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $b)
    @php
        $inv = $b->invoice ?? null;
        $storeName = get_setting('com_name') ?: 'EcomDrive Demo Store';
        $phone = get_setting('com_phone') ?: '01700000000';
        $trackId = $b->tracking_id ?: ($inv?->invoice_no ?: 'SF123456789BD');
        $custName = $b->recipient_name ?: ($inv?->customer?->name ?: 'Customer');
        $custPhone = $b->recipient_phone ?: ($inv?->customer?->phone ?: '01700000000');
        $custAddr = $b->recipient_address ?: ($inv?->customer?->address ?: 'Uttara, Dhaka');
        $cod = $b->cod_amount ?: ($inv?->total_due > 0 ? $inv?->total_due : ($inv?->total_amount ?: 2580));
    @endphp
    <div class="sticker-card">
        <div>
            <div class="hdr">
                <span class="hdr-title">{{ $storeName }}</span>
                <span class="hdr-help">Help Line: {{ $phone }}</span>
            </div>
            <div class="meta-row">
                <div>
                    <div>Courier: <strong>{{ $b->courier_name ?: 'Steadfast' }}</strong></div>
                    <div>Delivery ID: {{ $trackId }}</div>
                </div>
                <div style="text-align: right;">
                    <div>Inv No: {{ $inv?->invoice_no ?: 'INV-10045' }}</div>
                    <div>Date: {{ date('d/m/Y') }}</div>
                </div>
            </div>
            <div class="inv-to">
                <div class="inv-to-title">Invoice To:</div>
                <div>👤 {{ $custName }}</div>
                <div>📞 {{ $custPhone }}</div>
                <div>📍 {{ $custAddr }}</div>
            </div>

            <table class="table-wrap">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align:center;">Qty</th>
                        <th style="text-align:right;">Price</th>
                        <th style="text-align:right;">Total</th>
                    </tr>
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

            <div class="totals-row">
                <table class="totals-table">
                    <tr><td>Sub Total:</td><td>{{ $inv?->estimated_amount ?: 3150 }}</td></tr>
                    <tr><td>Delivery:</td><td>{{ $inv?->shipping_cost ?: 80 }}</td></tr>
                    <tr><td>Discount:</td><td>-{{ $inv?->discount_amount ?: 150 }}</td></tr>
                    <tr class="due-row"><td>Due Amount:</td><td>{{ number_format($cod, 2) }}</td></tr>
                </table>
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