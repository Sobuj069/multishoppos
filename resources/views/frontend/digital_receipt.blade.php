<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital E-Receipt — #{{ $invoice->invoice_no }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-print-color-adjust: exact;
        }

        body {
            background-color: #0f172a;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 12px;
        }

        .receipt-card {
            max-width: 440px;
            width: 100%;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            position: relative;
        }

        /* Top Notch / Header */
        .receipt-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
            color: #ffffff;
            text-align: center;
            padding: 28px 20px 20px 20px;
            position: relative;
        }

        .receipt-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            right: 0;
            height: 20px;
            background: #ffffff;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .store-logo {
            max-height: 55px;
            max-width: 180px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .store-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .store-meta {
            font-size: 11.5px;
            color: #94a3b8;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #34d399;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 3px 12px;
            border-radius: 999px;
            margin-top: 10px;
        }

        .receipt-body {
            padding: 10px 22px 24px 22px;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 6px;
            color: #64748b;
        }

        .meta-row strong {
            color: #0f172a;
            font-weight: 700;
        }

        .divider {
            border-top: 1.5px dashed #cbd5e1;
            margin: 14px 0;
        }

        /* Items List */
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .item-info {
            flex: 1;
            padding-right: 12px;
        }

        .item-name {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
        }

        .item-qty-rate {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 500;
            margin-top: 2px;
        }

        .item-total {
            font-weight: 800;
            font-family: monospace;
            font-size: 13.5px;
            color: #0f172a;
        }

        /* Summary Total Rows */
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            margin-bottom: 6px;
            color: #475569;
        }

        .summary-row.grand-total {
            font-size: 18px;
            font-weight: 900;
            color: #0f172a;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 2px solid #0f172a;
        }

        .grand-total .total-amt {
            font-family: monospace;
            color: #047857;
            font-size: 20px;
        }

        /* Action Buttons */
        .receipt-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-rcpt {
            padding: 10px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-print { background: #0f172a; color: #ffffff !important; }
        .btn-print:hover { background: #1e293b; }

        .btn-wa { background: #10b981; color: #ffffff !important; }
        .btn-wa:hover { background: #059669; }

        .receipt-footer {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 16px;
        }
    </style>
</head>
<body>

@php
    $currency = get_setting('com_currency') ?: 'Tk.';
    $comName = get_setting('com_name') ?: 'MultiShop POS';
    $comPhone = get_setting('com_phone') ?: get_setting('phone') ?: '';
    $sysLogo = get_setting('system_logo');
@endphp

<div class="receipt-card">
    
    <!-- Top Header -->
    <div class="receipt-header">
        @if($sysLogo && file_exists(public_path('uploads/logo/' . $sysLogo)))
            <img src="{{ url('uploads/logo/' . $sysLogo) }}" alt="Logo" class="store-logo">
        @endif
        <div class="store-name">{{ $comName }}</div>
        <div class="store-meta">{{ $invoice->branch?->name ?? 'Main Outlet' }} | {{ $invoice->branch?->phone ?: $comPhone }}</div>
        <div class="status-pill">
            <i class="fa fa-check-circle"></i> {{ __('Verified Digital Receipt') }}
        </div>
    </div>

    <!-- Receipt Content -->
    <div class="receipt-body">
        
        <div class="meta-row">
            <span>{{ __('Invoice No') }}:</span>
            <strong class="font-mono">{{ $invoice->invoice_no }}</strong>
        </div>
        <div class="meta-row">
            <span>{{ __('Date & Time') }}:</span>
            <strong>{{ Carbon\Carbon::parse($invoice->date)->format('d M, Y') }} {{ $invoice->created_at ? $invoice->created_at->format('h:i A') : '' }}</strong>
        </div>
        <div class="meta-row">
            <span>{{ __('Customer') }}:</span>
            <strong>{{ $invoice->customer?->name ?: 'Walking Customer' }}</strong>
        </div>
        @if($invoice->user)
        <div class="meta-row">
            <span>{{ __('Served By') }}:</span>
            <strong>{{ $invoice->user->name }}</strong>
        </div>
        @endif

        <div class="divider"></div>

        <!-- Purchased Items -->
        <div class="items-list">
            @foreach($invoice->invoiceItems as $item)
                <div class="item-row">
                    <div class="item-info">
                        <div class="item-name">{{ $item->product?->name ?: ($item->product_name ?: 'Product Item') }}</div>
                        <div class="item-qty-rate">{{ (float)$item->quantity }} x {{ number_format($item->price, 2) }} {{ $currency }}</div>
                    </div>
                    <div class="item-total">
                        {{ number_format($item->total_price, 2) }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="divider"></div>

        <!-- Financial Summary -->
        <div class="summary-row">
            <span>{{ __('Subtotal') }}</span>
            <strong class="font-mono">{{ number_format($invoice->sub_total ?? $invoice->total_amount, 2) }} {{ $currency }}</strong>
        </div>

        @if(($invoice->discount_amount ?? $invoice->discount) > 0)
        <div class="summary-row" style="color: #047857;">
            <span>{{ __('Discount Applied') }}</span>
            <strong class="font-mono">-{{ number_format($invoice->discount_amount ?? $invoice->discount, 2) }} {{ $currency }}</strong>
        </div>
        @endif

        @if(($invoice->tax_amount ?? 0) > 0)
        <div class="summary-row">
            <span>{{ __('VAT / Tax') }}</span>
            <strong class="font-mono">+{{ number_format($invoice->tax_amount, 2) }} {{ $currency }}</strong>
        </div>
        @endif

        <div class="summary-row grand-total">
            <span>{{ __('Grand Total') }}</span>
            <span class="total-amt">{{ number_format($invoice->total_amount, 2) }} {{ $currency }}</span>
        </div>

        <div class="summary-row" style="margin-top: 6px;">
            <span>{{ __('Total Paid') }}</span>
            <strong class="font-mono text-success">{{ number_format($invoice->paid_amount ?? $invoice->total_paid, 2) }} {{ $currency }}</strong>
        </div>

        @if(($invoice->total_due ?? $invoice->due_amount) > 0)
        <div class="summary-row" style="color: #dc2626;">
            <span>{{ __('Due Balance') }}</span>
            <strong class="font-mono">{{ number_format($invoice->total_due ?? $invoice->due_amount, 2) }} {{ $currency }}</strong>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="receipt-actions">
            <button onclick="window.print()" class="btn-rcpt btn-print">
                <i class="fa fa-print"></i> {{ __('Print / PDF') }}
            </button>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $comPhone) }}" target="_blank" class="btn-rcpt btn-wa">
                <i class="fa fa-whatsapp"></i> {{ __('Help / Chat') }}
            </a>
        </div>

        <div class="receipt-footer">
            {{ __('Thank you for shopping with us! Please keep this digital receipt for warranty or return claims.') }}
        </div>

    </div>

</div>

</body>
</html>
