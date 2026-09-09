<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courier Thermal Shipping Labels (4x6)</title>
    <style>
        @page {
            size: 4in 6in;
            margin: 0;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            background: #fff;
            color: #000;
        }
        .label-container {
            width: 3.8in;
            height: 5.7in;
            border: 2px solid #000;
            padding: 12px;
            box-sizing: border-box;
            page-break-after: always;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .header {
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            text-align: center;
        }
        .courier-badge {
            display: inline-block;
            background: #000;
            color: #fff;
            padding: 4px 10px;
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
        }
        .tracking {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-top: 6px;
        }
        .body-section {
            padding: 10px 0;
            font-size: 13px;
            line-height: 1.4;
        }
        .recipient-box {
            border: 1px dashed #000;
            padding: 8px;
            margin-bottom: 8px;
        }
        .footer {
            border-top: 2px solid #000;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
        }
        .cod-box {
            font-size: 20px;
            background: #000;
            color: #fff;
            padding: 4px 8px;
        }
    </style>
</head>
<body onload="window.print()">
    @foreach($bookings as $booking)
    <div class="label-container">
        <div class="header">
            <span class="courier-badge">{{ $booking->courier_name }}</span>
            <div class="tracking">TRACKING: {{ $booking->tracking_id }}</div>
            <div style="font-size: 12px; margin-top: 4px;">Invoice #{{ $booking->invoice?->invoice_no }}</div>
        </div>

        <div class="body-section">
            <div class="recipient-box">
                <strong style="font-size: 14px;">DELIVER TO:</strong>
                <div style="font-size: 15px; font-weight: bold; margin-top: 2px;">{{ $booking->recipient_name }}</div>
                <div style="font-size: 14px; font-weight: bold;">📞 {{ $booking->recipient_phone }}</div>
                <div style="margin-top: 4px;">{{ $booking->recipient_address }}</div>
            </div>

            <div style="font-size: 11px;">
                <strong>Items:</strong>
                @if($booking->invoice && $booking->invoice->items)
                    @foreach($booking->invoice->items as $it)
                        <div>• {{ $it->product?->name }} (Qty: {{ $it->main_qty }})</div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="footer">
            <div>
                <div>CASH ON DELIVERY (COD)</div>
                <div style="font-size: 11px; font-weight: normal;">Date: {{ date('d M, Y') }}</div>
            </div>
            <div class="cod-box">
                Tk {{ number_format($booking->cod_amount, 2) }}
            </div>
        </div>
    </div>
    @endforeach
</body>
</html>