<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Z-Report #{{ $shift->id }} (Shift Closing)</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap');
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier Prime', Courier, monospace !important;
            color: #000000 !important;
            -webkit-print-color-adjust: exact !important;
        }
        body {
            background-color: #f1f5f9;
            padding: 20px;
        }
        .receipt-card {
            max-width: 80mm;
            margin: 0 auto;
            background: #fff;
            padding: 15px;
            border: 1px solid #ccc;
            font-size: 13px;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }
        .title {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge {
            display: inline-block;
            border: 1.5px solid #000;
            padding: 2px 8px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 4px;
            background: #000;
            color: #fff !important;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .divider {
            border-bottom: 1px dashed #000;
            margin: 6px 0;
        }
        .double-divider {
            border-bottom: 2px solid #000;
            margin: 6px 0;
        }
        .total-row {
            font-size: 14px;
            font-weight: 700;
        }
        .btn-print {
            display: block;
            width: 80mm;
            margin: 0 auto 10px auto;
            padding: 8px;
            background: #dc2626;
            color: #fff !important;
            text-align: center;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
            border: none;
        }
        .sig-block {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            text-align: center;
        }
        .sig-line {
            border-top: 1px solid #000;
            width: 32mm;
            padding-top: 3px;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .btn-print { display: none; }
            .receipt-card { border: none; padding: 5px; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

    <button class="btn-print" onclick="window.print()">🖨️ Print Final Z-Report</button>

    <div class="receipt-card">
        <div class="header">
            <div class="title">{{ get_setting('com_name') ?: 'MultiShop POS' }}</div>
            <div>{{ $shift->branch?->name ?? 'Main Branch' }}</div>
            <div class="badge">** FINAL FISCAL Z-REPORT **</div>
        </div>

        <div class="row">
            <span>Shift ID:</span>
            <strong>#{{ $shift->id }}</strong>
        </div>
        <div class="row">
            <span>Cashier:</span>
            <strong>{{ $shift->user?->name }}</strong>
        </div>
        <div class="row">
            <span>Opened:</span>
            <span>{{ $shift->opening_time->format('d/m/y h:i A') }}</span>
        </div>
        <div class="row">
            <span>Closed:</span>
            <span>{{ $shift->closing_time ? $shift->closing_time->format('d/m/y h:i A') : date('d/m/y h:i A') }}</span>
        </div>

        <div class="divider"></div>

        <div class="row">
            <span>Transactions:</span>
            <strong>{{ $shift->total_transactions_count }} sales</strong>
        </div>
        <div class="row">
            <span>Opening Float:</span>
            <strong>৳{{ number_format($shift->opening_float, 2) }}</strong>
        </div>
        <div class="row">
            <span>Total Cash Sales:</span>
            <strong>+৳{{ number_format($shift->total_cash_sales, 2) }}</strong>
        </div>
        <div class="row">
            <span>Bank / Card Sales:</span>
            <strong>৳{{ number_format($shift->total_bank_sales, 2) }}</strong>
        </div>
        <div class="row">
            <span>Expenses Paid:</span>
            <strong>-৳{{ number_format($shift->total_expense_paid, 2) }}</strong>
        </div>

        <div class="double-divider"></div>

        <div class="row total-row">
            <span>Expected Cash:</span>
            <strong>৳{{ number_format($shift->expected_cash, 2) }}</strong>
        </div>
        <div class="row total-row">
            <span>Counted Cash:</span>
            <strong>৳{{ number_format($shift->closing_cash_actual ?? 0, 2) }}</strong>
        </div>

        <div class="divider"></div>

        <div class="row total-row" style="font-size: 15px;">
            <span>Discrepancy:</span>
            @if($shift->cash_difference == 0)
                <strong>৳0.00 (EXACT)</strong>
            @elseif($shift->cash_difference > 0)
                <strong>+৳{{ number_format($shift->cash_difference, 2) }} (OVER)</strong>
            @else
                <strong>-৳{{ number_format(abs($shift->cash_difference), 2) }} (SHORT)</strong>
            @endif
        </div>

        @if($shift->closing_note)
            <div class="divider"></div>
            <div style="font-size: 11px;">
                <strong>Note:</strong> {{ $shift->closing_note }}
            </div>
        @endif

        <div class="sig-block">
            <div>
                <div class="sig-line">Cashier Sign</div>
            </div>
            <div>
                <div class="sig-line">Supervisor Sign</div>
            </div>
        </div>

        <div style="text-align: center; font-size: 10px; margin-top: 20px;">
            * DRAWER AUDITED & REGISTER RESET *
        </div>
    </div>

</body>
</html>
