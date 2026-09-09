<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>A4 Shipping Labels Sheet (4 per page)</title>
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #fff; color: #000; }
        .a4-grid { display: grid; grid-template-columns: 1fr 1fr; grid-gap: 15px; }
        .a4-card { border: 2px solid #000; padding: 14px; box-sizing: border-box; height: 130mm; display: flex; flex-direction: column; justify-content: space-between; page-break-inside: avoid; }
        .a4-header { display: flex; justify-content: space-between; border-bottom: 2px solid #000; padding-bottom: 6px; }
        .a4-body { font-size: 13px; line-height: 1.4; margin: 10px 0; }
        .a4-footer { display: flex; justify-content: space-between; border-top: 2px solid #000; padding-top: 6px; font-weight: bold; }
    </style>
</head>
<body onload="window.print()">
    <div class="a4-grid">
        @foreach($bookings as $booking)
        <div class="a4-card">
            <div class="a4-header">
                <span style="font-weight: 900; font-size: 16px; text-transform: uppercase;">{{ $booking->courier_name }}</span>
                <span style="font-weight: bold; font-size: 13px;">INV #{{ $booking->invoice?->invoice_no }}</span>
            </div>
            <div class="a4-body">
                <div style="font-size: 15px; font-weight: bold;">{{ $booking->recipient_name }}</div>
                <div style="font-size: 14px; font-weight: bold;">📞 {{ $booking->recipient_phone }}</div>
                <div style="margin-top: 4px;">📍 {{ $booking->recipient_address }}</div>
                <div style="margin-top: 8px; font-size: 12px;"><strong>Tracking ID:</strong> {{ $booking->tracking_id }}</div>
            </div>
            <div class="a4-footer">
                <span>Sender: {{ get_setting('com_name') ?: 'Store' }}</span>
                <span style="font-size: 16px; background: #000; color: #fff; padding: 2px 8px;">COD: {{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($booking->cod_amount, 2) }}</span>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>