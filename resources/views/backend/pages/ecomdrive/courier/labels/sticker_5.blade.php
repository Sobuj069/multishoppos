<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker 5 - 3x3 Compact Dispatch</title>
    <style>
        @page { size: 3in 3in; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Arial', sans-serif; background: #fff; color: #000; padding: 6px; font-size: 9px; }
        .sticker-card { width: 2.85in; min-height: 2.85in; border: 1.5px solid #000; padding: 6px; display: flex; flex-direction: column; justify-content: space-between; page-break-after: always; }
        .hdr { display: flex; justify-content: space-between; border-bottom: 1.5px solid #000; padding-bottom: 2px; }
        .hdr-title { font-weight: 900; font-size: 12px; }
        .meta-strip { font-size: 8px; margin: 3px 0; border-bottom: 1px dashed #bbb; padding-bottom: 2px; }
        .cust-strip { margin: 3px 0; font-size: 8.5px; }
        .prod-strip { font-size: 8px; border: 1px solid #000; padding: 3px; border-radius: 2px; margin: 3px 0; }
        .barcode-bars { height: 20px; width: 65%; margin: 2px auto 1px auto; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 6px, transparent 6px, transparent 8px); }
        .barcode-txt { font-size: 7.5px; text-align: center; font-family: monospace; font-weight: bold; }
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
                <span style="font-size:8px;">Help: {{ $phone }}</span>
            </div>
            <div class="meta-strip">
                Courier: <strong>{{ $b->courier_name ?: 'Steadfast' }}</strong> | Inv: {{ $inv?->invoice_no ?: 'INV-10045' }}<br>
                Parcel ID: <strong>{{ $trackId }}</strong> | Date: {{ date('d/m/y') }}
            </div>
            <div class="cust-strip">
                <div><strong>To:</strong> {{ $custName }} ({{ $custPhone }})</div>
                <div>📍 {{ $custAddr }}</div>
            </div>
            <div class="prod-strip">
                <strong>Items:</strong>
                @if($inv && $inv->items && count($inv->items) > 0)
                    @foreach($inv->items as $it)
                        <div>• {{ $it->product?->name ?? 'Product' }} x {{ $it->main_qty }}</div>
                    @endforeach
                @else
                    <div>• Premium Cotton Panjabi x 1</div>
                    <div>• Leather Wallet x 2</div>
                @endif
            </div>
            <div style="font-weight:bold; font-size:10px; text-align:right;">
                COD: {{ number_format($cod, 2) }}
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