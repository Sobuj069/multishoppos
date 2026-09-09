<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker 1 - 2x3 Inch Thermal Label</title>
    <style>
        @page { size: 2in 3in; margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Arial', sans-serif; background: #fff; color: #000; padding: 6px; }
        .sticker-card { width: 1.88in; min-height: 2.85in; border: 1.5px solid #000; padding: 6px; display: flex; flex-direction: column; justify-content: space-between; text-align: center; page-break-after: always; }
        .store-banner { background: #000; color: #fff; font-weight: 900; font-size: 13px; font-style: italic; padding: 4px 2px; letter-spacing: 0.3px; border-radius: 2px; }
        .id-line { font-size: 11px; font-weight: 800; margin: 4px 0 2px 0; }
        .cust-name { font-size: 10px; font-weight: 700; color: #111; line-height: 1.2; }
        .cust-phone { font-size: 11px; font-weight: 800; margin-top: 1px; }
        .cod-badge { background: #000; color: #fff; font-size: 13px; font-weight: 900; padding: 3px; border-radius: 3px; margin: 4px 0; }
        .prod-list { font-size: 8.5px; font-weight: 700; color: #222; line-height: 1.2; margin-bottom: 2px; word-break: break-word; }
        .note-line { font-size: 8px; color: #333; margin-bottom: 4px; font-style: italic; }
        .barcode-box { margin-top: auto; padding-top: 2px; border-top: 1px dashed #666; }
        .barcode-bars { height: 26px; width: 85%; margin: 0 auto; background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px, #000 4px, #000 7px, transparent 7px, transparent 9px); }
        .barcode-text { font-size: 9px; font-family: monospace; font-weight: bold; letter-spacing: 1px; margin-top: 1px; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $b)
    @php
        $inv = $b->invoice ?? null;
        $storeName = get_setting('com_name') ?: 'EcomDrive Demo Store';
        $trackId = $b->tracking_id ?: ($inv?->invoice_no ?: 'SF' . rand(100000000, 999999999) . 'BD');
        $custName = $b->recipient_name ?: ($inv?->customer?->name ?: 'Customer');
        $custPhone = $b->recipient_phone ?: ($inv?->customer?->phone ?: '01700000000');
        $cod = $b->cod_amount ?: ($inv?->total_due > 0 ? $inv?->total_due : ($inv?->total_amount ?: 0));
        $note = $inv?->note ?: (get_setting('sticker_custom_note') ?: 'Gift wrap the first item.');
    @endphp
    <div class="sticker-card">
        <div class="store-banner">{{ $storeName }}</div>
        <div class="id-line">ID - {{ $trackId }}</div>
        <div>
            <div class="cust-name">{{ $custName }}</div>
            <div class="cust-phone">{{ $custPhone }}</div>
        </div>
        <div class="cod-badge">COD - {{ number_format($cod, 2) }}</div>
        <div class="prod-list">
            Products: 
            @if($inv && $inv->items && count($inv->items) > 0)
                @foreach($inv->items as $idx => $it)
                    ({{ $it->product?->name ?? 'Item' }}-{{ $it->main_qty }}){{ !$loop->last ? '+' : '' }}
                @endforeach
            @else
                (PNJ-NVY-L-1)+(WLT-BRN-01-2)
            @endif
        </div>
        <div class="note-line">Note - {{ $note }}</div>
        <div class="barcode-box">
            <div class="barcode-bars"></div>
            <div class="barcode-text">{{ $inv?->invoice_no ?: $trackId }}</div>
        </div>
    </div>
    @endforeach
</body>
</html>