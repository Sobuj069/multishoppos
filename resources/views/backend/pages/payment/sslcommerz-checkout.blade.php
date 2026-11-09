<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Invoice #{{ $invoice->invoice_no }} - Online Checkout</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <!-- FontAwesome / Feather -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-body: #0b0f19;
            --surface-card: #111827;
            --surface-elevated: #1e293b;
            --border-color: rgba(255, 255, 255, 0.08);
            --border-hover: rgba(99, 102, 241, 0.4);
            --primary: #4f46e5;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            --accent-bkash: #e2136e;
            --accent-nagad: #f7941d;
            --accent-success: #10b981;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --radius-lg: 20px;
            --radius-md: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(99, 102, 241, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 85% 85%, rgba(226, 19, 110, 0.08) 0%, transparent 40%);
        }

        .checkout-wrapper {
            width: 100%;
            max-width: 560px;
        }

        .checkout-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
            overflow: hidden;
            backdrop-filter: blur(12px);
        }

        .checkout-header {
            padding: 28px 28px 20px;
            border-bottom: 1px solid var(--border-color);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.03) 0%, transparent 100%);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .merchant-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .merchant-logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            box-shadow: 0 8px 16px rgba(79, 70, 229, 0.3);
        }

        .merchant-name {
            font-size: 18px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
        }

        .merchant-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .invoice-badge {
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.3);
            color: #818cf8;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
        }

        .checkout-body {
            padding: 24px 28px;
        }

        /* Flash Alerts */
        .alert {
            padding: 14px 16px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        /* Order Summary Box */
        .summary-card {
            background: var(--surface-elevated);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 18px 20px;
            margin-bottom: 24px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            font-size: 14px;
        }

        .summary-label {
            color: var(--text-muted);
        }

        .summary-value {
            color: var(--text-main);
            font-weight: 600;
        }

        .summary-divider {
            height: 1px;
            background: var(--border-color);
            margin: 10px 0;
        }

        .due-highlight {
            font-size: 18px;
            font-weight: 800;
            color: #f59e0b;
            font-family: 'JetBrains Mono', monospace;
        }

        /* Method Gateway Strip */
        .methods-strip {
            margin-bottom: 24px;
        }

        .methods-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .badges-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .pay-badge {
            background: var(--surface-elevated);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .pay-badge:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
        }

        .pay-badge i {
            font-size: 20px;
        }
        .badge-bkash { color: #e2136e; }
        .badge-nagad { color: #f7941d; }
        .badge-card { color: #3b82f6; }
        .badge-rocket { color: #8c3294; }

        /* Payment Form */
        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .amount-input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .currency-prefix {
            position: absolute;
            left: 16px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 18px;
            font-weight: 700;
            color: #818cf8;
            pointer-events: none;
        }

        .amount-input {
            width: 100%;
            background: #0f172a;
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 14px 16px 14px 64px;
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 800;
            outline: none;
            transition: all 0.2s;
        }

        .amount-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        }

        /* Pay Button */
        .btn-pay-now {
            width: 100%;
            padding: 16px 20px;
            background: var(--primary-gradient);
            border: none;
            border-radius: var(--radius-md);
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4);
            transition: all 0.2s ease;
        }

        .btn-pay-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(79, 70, 229, 0.6);
        }

        .btn-pay-now:active {
            transform: translateY(0);
        }

        .security-badge {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .security-badge i {
            color: var(--accent-success);
        }

        .checkout-footer {
            padding: 16px 28px;
            background: rgba(0, 0, 0, 0.2);
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-muted);
        }

        .back-link {
            color: #818cf8;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .checkout-header, .checkout-body {
                padding: 20px 18px;
            }
            .badges-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

<div class="checkout-wrapper">
    <div class="checkout-card">
        <!-- Header -->
        <div class="checkout-header">
            <div class="merchant-brand">
                <div class="merchant-logo">
                    <i class="fa-solid fa-store"></i>
                </div>
                <div>
                    <div class="merchant-name">{{ $invoice->branch?->name ?: config('app.name', 'SM Cloud POS') }}</div>
                    <div class="merchant-sub">Digital Checkout Counter</div>
                </div>
            </div>
            <div class="invoice-badge">
                #{{ $invoice->invoice_no ?: $invoice->id }}
            </div>
        </div>

        <!-- Body -->
        <div class="checkout-body">
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <!-- Summary -->
            <div class="summary-card">
                <div class="summary-row">
                    <span class="summary-label">Customer</span>
                    <span class="summary-value">{{ $invoice->customer?->name ?: 'Walk-in Customer' }} ({{ $invoice->customer?->phone ?: 'N/A' }})</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Invoice Date</span>
                    <span class="summary-value">{{ date('d M, Y', strtotime($invoice->created_at)) }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Total Amount</span>
                    <span class="summary-value">৳ {{ number_format($invoice->total_amount, 2) }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Already Paid</span>
                    <span class="summary-value" style="color: #10b981;">৳ {{ number_format($invoice->total_paid, 2) }}</span>
                </div>
                <div class="summary-divider"></div>
                <div class="summary-row">
                    <span class="summary-label" style="font-weight: 700; color: #f8fafc;">Outstanding Due</span>
                    <span class="due-highlight">৳ {{ number_format($invoice->total_due, 2) }}</span>
                </div>
            </div>

            <!-- Accepted Payment Channels -->
            <div class="methods-strip">
                <div class="methods-title">
                    <i class="fa-solid fa-shield-halved"></i> Supported Payment Methods
                </div>
                <div class="badges-grid">
                    <div class="pay-badge">
                        <i class="fa-solid fa-mobile-screen-button badge-bkash"></i>
                        <span>bKash</span>
                    </div>
                    <div class="pay-badge">
                        <i class="fa-solid fa-wallet badge-nagad"></i>
                        <span>Nagad</span>
                    </div>
                    <div class="pay-badge">
                        <i class="fa-solid fa-bolt badge-rocket"></i>
                        <span>Rocket / Upay</span>
                    </div>
                    <div class="pay-badge">
                        <i class="fa-solid fa-credit-card badge-card"></i>
                        <span>Cards / Bank</span>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <form action="{{ route('payment.sslcommerz.initiate', $invoice->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="amount">Payment Amount (BDT)</label>
                    <div class="amount-input-box">
                        <span class="currency-prefix">৳</span>
                        <input type="number" 
                               step="0.01" 
                               min="1" 
                               max="{{ (float)$invoice->total_due > 0 ? (float)$invoice->total_due : (float)$invoice->total_amount }}" 
                               id="amount" 
                               name="amount" 
                               class="amount-input" 
                               value="{{ (float)$invoice->total_due > 0 ? number_format($invoice->total_due, 2, '.', '') : number_format($invoice->total_amount, 2, '.', '') }}" 
                               required>
                    </div>
                </div>

                <button type="submit" class="btn-pay-now">
                    <i class="fa-solid fa-lock"></i>
                    <span>Proceed to Pay with SSLCommerz</span>
                </button>
            </form>

            <div class="security-badge">
                <i class="fa-solid fa-circle-check"></i>
                <span>Bank-Grade 256-Bit SSL Encrypted & PCI-DSS Compliant</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="checkout-footer">
            <span>Powered by SSLCommerz Bangladesh</span>
            @if(auth()->check())
                <a href="{{ route('invoice.index') }}" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i> Back to POS
                </a>
            @else
                <a href="{{ route('receipt.digital', $invoice->invoice_no ?: $invoice->id) }}" class="back-link">
                    <i class="fa-solid fa-receipt"></i> View Digital Receipt
                </a>
            @endif
        </div>
    </div>
</div>

</body>
</html>
