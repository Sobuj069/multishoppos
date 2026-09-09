<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini Shipping Label (3x2)</title>
    <style>
        @page { size: 3in 2in; margin: 0; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 4px; background: #fff; color: #000; }
        .mini-label { width: 2.9in; height: 1.9in; border: 1.5px solid #000; padding: 6px; box-sizing: border-box; page-break-after: always; display: flex; flex-direction: column; justify-content: space-between; }
        .mini-header { display: flex; justify-content: space-between; font-size: 11px; font-weight: bold; border-bottom: 1px solid #000; padding-bottom: 3px; }
        .mini-body { font-size: 12px; line-height: 1.2; margin: 4px 0; }
        .mini-footer { display: flex; justify-content: space-between; font-size: 12px; font-weight: bold; border-top: 1px solid #000; padding-top: 3px; }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $booking)
    <div class="mini-label">
        <div class="mini-header">
            <span>{{ $booking->courier_name }}</span>
            <span>#{{ $booking->invoice?->invoice_no }}</span>
        </div>
        <div class="mini-body">
            <div style="font-weight: bold; font-size: 13px;">{{ $booking->recipient_name }}</div>
            <div style="font-weight: bold;">📞 {{ $booking->recipient_phone }}</div>
            <div style="font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">📍 {{ $booking->recipient_address }}</div>
        </div>
        <div class="mini-footer">
            <span>TRK: {{ $booking->tracking_id }}</span>
            <span>COD: {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($booking->cod_amount, 0) }}</span>
        </div>
    </div>
    @endforeach
</body>
</html>