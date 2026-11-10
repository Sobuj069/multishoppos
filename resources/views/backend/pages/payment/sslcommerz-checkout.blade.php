<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Secure Banking Checkout - Invoice #{{ $invoice->invoice_no ?: $invoice->id }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --bank-bg-dark: #060b14;
            --bank-card-bg: #0b1322;
            --bank-elevated: #111e33;
            --bank-elevated-hover: #162642;
            --bank-border: rgba(255, 255, 255, 0.08);
            --bank-border-focus: rgba(59, 130, 246, 0.5);
            --bank-primary: #1d4ed8;
            --bank-primary-gradient: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #0284c7 100%);
            --bank-gold: #f59e0b;
            --bank-gold-gradient: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            --bank-emerald: #10b981;
            --bank-emerald-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --radius-xl: 24px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background-color: var(--bank-bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 14px;
            background-image: 
                radial-gradient(circle at 10% 10%, rgba(37, 99, 235, 0.15) 0%, transparent 45%),
                radial-gradient(circle at 90% 90%, rgba(16, 185, 129, 0.10) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(15, 23, 42, 0.7) 0%, transparent 100%);
            background-attachment: fixed;
        }

        .checkout-container {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        /* Top Security Trust Ribbon */
        .security-ribbon {
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.25);
            border-radius: 30px;
            padding: 7px 16px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #34d399;
            backdrop-filter: blur(10px);
        }

        .security-ribbon-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 7px rgba(16, 185, 129, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .security-ribbon-right {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #cbd5e1;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10.5px;
        }

        /* Main Portal Card */
        .portal-card {
            background: var(--bank-card-bg);
            border: 1px solid var(--bank-border);
            border-radius: var(--radius-xl);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.04);
            overflow: hidden;
            backdrop-filter: blur(16px);
        }

        /* Portal Header */
        .portal-header {
            padding: 22px 24px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0) 100%);
            border-bottom: 1px solid var(--bank-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bank-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .bank-emblem {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #0284c7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 19px;
            box-shadow: 0 6px 14px rgba(29, 78, 216, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .bank-titles {
            display: flex;
            flex-direction: column;
        }

        .merchant-name {
            font-size: 17px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.01em;
            line-height: 1.25;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .verified-badge {
            color: #38bdf8;
            font-size: 13px;
        }

        .portal-subtitle {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .invoice-pill {
            background: rgba(37, 99, 235, 0.12);
            border: 1px solid rgba(37, 99, 235, 0.3);
            color: #60a5fa;
            padding: 6px 12px;
            border-radius: 20px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .portal-body {
            padding: 24px;
        }

        /* Flash Alerts */
        .bank-alert {
            padding: 13px 16px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        /* ------------------------------------------------------------------ */
        /* SMART BANKING CARD (Virtual Credit / Debit Card Look)               */
        /* ------------------------------------------------------------------ */
        .smart-card-wrap {
            margin-bottom: 24px;
            perspective: 1000px;
        }

        .virtual-card {
            background: linear-gradient(135deg, #0c1a30 0%, #0f274a 45%, #183e75 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 22px 24px;
            box-shadow: 0 15px 35px -8px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        /* Subtle metallic card sheen / watermarks */
        .virtual-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 75% 25%, rgba(255, 255, 255, 0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .virtual-card::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: -20px;
            width: 140px;
            height: 140px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .card-row-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            position: relative;
            z-index: 2;
        }

        .card-bank-badge {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #93c5fd;
        }

        .card-contactless {
            color: #cbd5e1;
            font-size: 17px;
            opacity: 0.85;
            transform: rotate(90deg);
        }

        .card-row-chip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            position: relative;
            z-index: 2;
        }

        /* Gold EMV Chip */
        .emv-chip {
            width: 44px;
            height: 33px;
            background: linear-gradient(135deg, #fcd34d 0%, #b45309 50%, #fef08a 100%);
            border-radius: 7px;
            border: 1px solid rgba(0, 0, 0, 0.3);
            position: relative;
            box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.4), 0 2px 4px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .chip-line-h {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(0, 0, 0, 0.4);
        }

        .chip-line-v {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 1px;
            background: rgba(0, 0, 0, 0.4);
        }

        .chip-core {
            position: absolute;
            top: 6px;
            bottom: 6px;
            left: 10px;
            right: 10px;
            border: 1px solid rgba(0, 0, 0, 0.35);
            border-radius: 3px;
        }

        .card-scheme-logos {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #e2e8f0;
            background: rgba(0, 0, 0, 0.25);
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .card-scheme-logos i {
            color: #38bdf8;
        }

        /* Embossed Card Numbers */
        .card-embossed-ref {
            font-family: 'JetBrains Mono', monospace;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.16em;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8), 0 0 1px rgba(255, 255, 255, 0.5);
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .card-row-bottom {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }

        .card-meta-block {
            display: flex;
            flex-direction: column;
        }

        .card-meta-label {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .card-meta-val {
            font-size: 13px;
            font-weight: 700;
            color: #f1f5f9;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .card-payable-val {
            font-family: 'JetBrains Mono', monospace;
            font-size: 20px;
            font-weight: 900;
            color: #34d399;
            text-shadow: 0 0 12px rgba(16, 185, 129, 0.4);
            letter-spacing: -0.01em;
        }

        /* ------------------------------------------------------------------ */
        /* BANKING LEDGER SUMMARY TABLE                                       */
        /* ------------------------------------------------------------------ */
        .ledger-box {
            background: var(--bank-elevated);
            border: 1px solid var(--bank-border);
            border-radius: var(--radius-lg);
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .ledger-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--bank-border);
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #cbd5e1;
        }

        .ledger-header-left {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ledger-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            font-size: 13px;
        }

        .ledger-label {
            color: var(--text-secondary);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ledger-val {
            font-weight: 600;
            color: var(--text-primary);
            text-align: right;
            max-width: 60%;
            word-break: break-word;
        }

        .ledger-val-mono {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
        }

        .copy-pill {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--bank-border);
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 10px;
            color: #94a3b8;
            cursor: pointer;
            margin-left: 6px;
            transition: all 0.2s;
        }

        .copy-pill:hover {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
            border-color: rgba(37, 99, 235, 0.4);
        }

        .ledger-divider {
            height: 1px;
            background: var(--bank-border);
            margin: 10px 0;
        }

        .due-row {
            background: rgba(16, 185, 129, 0.06);
            border: 1px dashed rgba(16, 185, 129, 0.35);
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            margin-top: 6px;
        }

        .due-row .ledger-label {
            font-weight: 800;
            color: #f8fafc;
            font-size: 13.5px;
        }

        .due-badge-highlight {
            font-family: 'JetBrains Mono', monospace;
            font-size: 19px;
            font-weight: 900;
            color: #34d399;
            letter-spacing: -0.01em;
        }

        /* ------------------------------------------------------------------ */
        /* PAYMENT GATEWAY CHANNELS                                           */
        /* ------------------------------------------------------------------ */
        .gateway-section {
            margin-bottom: 24px;
        }

        .gateway-title {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .channel-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .channel-card {
            background: var(--bank-elevated);
            border: 1px solid var(--bank-border);
            border-radius: var(--radius-md);
            padding: 12px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .channel-card:hover {
            border-color: var(--bank-border-focus);
            background: var(--bank-elevated-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
        }

        .channel-icon {
            font-size: 20px;
        }

        .channel-name {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .channel-sub {
            font-size: 9px;
            font-weight: 600;
            color: var(--text-muted);
        }

        /* Channel specific icon tints */
        .c-bkash { color: #e2136e; }
        .c-nagad { color: #f7941d; }
        .c-rocket { color: #9c27b0; }
        .c-card { color: #3b82f6; }

        /* ------------------------------------------------------------------ */
        /* AUTHORIZATION FORM                                                 */
        /* ------------------------------------------------------------------ */
        .auth-form-group {
            margin-bottom: 20px;
        }

        .auth-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .auth-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .amount-preset-btn {
            background: rgba(37, 99, 235, 0.15);
            border: 1px solid rgba(37, 99, 235, 0.3);
            color: #93c5fd;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .amount-preset-btn:hover {
            background: rgba(37, 99, 235, 0.3);
            color: #ffffff;
        }

        .bank-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .bank-currency-tag {
            position: absolute;
            left: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--bank-border);
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 800;
            color: #38bdf8;
            pointer-events: none;
        }

        .bank-amount-input {
            width: 100%;
            background: #091220;
            border: 1.5px solid var(--bank-border);
            border-radius: var(--radius-md);
            padding: 16px 18px 16px 96px;
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            font-size: 22px;
            font-weight: 800;
            outline: none;
            transition: all 0.2s;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .bank-amount-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25), inset 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        /* Primary Payment CTA */
        .btn-bank-authorize {
            width: 100%;
            padding: 17px 22px;
            background: var(--bank-primary-gradient);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: var(--radius-md);
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.02em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 12px 28px -6px rgba(37, 99, 235, 0.5);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-bank-authorize:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 36px -6px rgba(37, 99, 235, 0.65);
            filter: brightness(1.08);
        }

        .btn-bank-authorize:active {
            transform: translateY(0);
        }

        .sub-cta-note {
            margin-top: 14px;
            text-align: center;
            font-size: 11.5px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .sub-cta-note i {
            color: #10b981;
        }

        /* ------------------------------------------------------------------ */
        /* COMPLIANCE & TRUST SEAL STRIP                                      */
        /* ------------------------------------------------------------------ */
        .trust-seals-grid {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--bank-border);
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .seal-pill {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 8px;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 10.5px;
            font-weight: 600;
            color: #94a3b8;
        }

        .seal-pill i {
            color: #38bdf8;
            font-size: 13px;
        }

        /* Footer */
        .portal-footer {
            padding: 16px 24px;
            background: rgba(0, 0, 0, 0.3);
            border-top: 1px solid var(--bank-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-muted);
        }

        .partner-seal {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: #94a3b8;
        }

        .partner-seal i {
            color: #f59e0b;
        }

        .portal-back-btn {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }

        .portal-back-btn:hover {
            color: #93c5fd;
            text-decoration: underline;
        }

        /* Responsive Optimization */
        @media (max-width: 480px) {
            body {
                padding: 12px 10px;
            }
            .portal-header {
                padding: 18px 16px;
            }
            .portal-body {
                padding: 18px 16px;
            }
            .channel-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .virtual-card {
                padding: 18px 18px;
            }
            .card-embossed-ref {
                font-size: 16px;
                letter-spacing: 0.12em;
            }
            .bank-amount-input {
                font-size: 20px;
                padding-left: 92px;
            }
            .trust-seals-grid {
                grid-template-columns: 1fr;
            }
            .portal-footer {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
                padding: 16px 18px;
            }
        }
    </style>
</head>
<body>

@php
    $branch = $invoice->branch;
    $branchName = $branch?->name ?: config('app.name', 'SM Cloud POS');
    $customerName = $invoice->customer?->name ?: 'Walk-in Customer';
    $customerPhone = $invoice->customer?->phone ?: 'N/A';
    $totalAmount = (float)$invoice->total_amount;
    $totalPaid = (float)$invoice->total_paid;
    $totalDue = (float)$invoice->total_due > 0 ? (float)$invoice->total_due : ($totalPaid > 0 ? 0.00 : $totalAmount);
    $defaultPayable = $totalDue > 0 ? $totalDue : $totalAmount;
    $invoiceRef = $invoice->invoice_no ?: ('INV-' . str_pad($invoice->id, 7, '0', STR_PAD_LEFT));
@endphp

<div class="checkout-container">
    
    <!-- 1. Real-time Security & Bank Regulation Ribbon -->
    <div class="security-ribbon">
        <div class="security-ribbon-left">
            <span class="pulse-dot"></span>
            <span>256-BIT SSL ENCRYPTED GATEWAY</span>
        </div>
        <div class="security-ribbon-right">
            <i class="fa-solid fa-lock"></i>
            <span>TLS 1.3 SECURE</span>
        </div>
    </div>

    <!-- 2. Main Portal Card -->
    <div class="portal-card">
        
        <!-- Portal Header -->
        <div class="portal-header">
            <div class="bank-brand">
                <div class="bank-emblem">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <div class="bank-titles">
                    <div class="merchant-name">
                        <span>{{ $branchName }}</span>
                        <i class="fa-solid fa-circle-check verified-badge" title="Verified Merchant"></i>
                    </div>
                    <div class="portal-subtitle">Official Banking Portal</div>
                </div>
            </div>
            <div class="invoice-pill" title="Official Invoice Number">
                <i class="fa-solid fa-file-invoice"></i>
                <span>#{{ $invoiceRef }}</span>
            </div>
        </div>

        <!-- Portal Body -->
        <div class="portal-body">
            
            @if(session('error'))
                <div class="bank-alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if(session('success'))
                <div class="bank-alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <!-- 3. Smart Virtual Banking Card Component -->
            <div class="smart-card-wrap">
                <div class="virtual-card">
                    <!-- Top Row -->
                    <div class="card-row-top">
                        <div class="card-bank-badge">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>{{ strtoupper($branchName) }} PAY</span>
                        </div>
                        <div class="card-contactless">
                            <i class="fa-solid fa-wifi"></i>
                        </div>
                    </div>

                    <!-- EMV Gold Chip & Security Scheme -->
                    <div class="card-row-chip">
                        <div class="emv-chip" title="EMV Smart Payment Chip">
                            <div class="chip-line-h"></div>
                            <div class="chip-line-v"></div>
                            <div class="chip-core"></div>
                        </div>
                        <div class="card-scheme-logos">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>DEBIT / MFS GATEWAY</span>
                        </div>
                    </div>

                    <!-- Embossed Reference / Card Digits -->
                    <div class="card-embossed-ref">
                        <span>{{ substr($invoiceRef, 0, 4) }}</span>
                        <span>••••</span>
                        <span>••••</span>
                        <span>{{ substr($invoiceRef, -4) }}</span>
                    </div>

                    <!-- Bottom Row: Cardholder & Amount Payable -->
                    <div class="card-row-bottom">
                        <div class="card-meta-block">
                            <span class="card-meta-label">AUTHORIZED PAYER</span>
                            <span class="card-meta-val">{{ Str::limit($customerName, 20) }}</span>
                        </div>
                        <div class="card-meta-block" style="text-align: right;">
                            <span class="card-meta-label">PAYABLE BALANCE</span>
                            <span class="card-payable-val">৳ {{ number_format($defaultPayable, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Bank Transaction Ledger Summary -->
            <div class="ledger-box">
                <div class="ledger-header">
                    <div class="ledger-header-left">
                        <i class="fa-solid fa-receipt"></i>
                        <span>Transaction Ledger Details</span>
                    </div>
                    <span style="color: var(--text-muted); font-size: 10px;">BANGLADESH BANK REGULATED</span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-solid fa-hashtag" style="font-size: 11px;"></i> Invoice Ref:</span>
                    <span class="ledger-val ledger-val-mono">
                        {{ $invoiceRef }}
                        <button type="button" class="copy-pill" onclick="copyRef('{{ $invoiceRef }}', this)">
                            <i class="fa-regular fa-copy"></i> Copy
                        </button>
                    </span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-solid fa-user" style="font-size: 11px;"></i> Customer:</span>
                    <span class="ledger-val">
                        <strong>{{ $customerName }}</strong>
                        @if($customerPhone && $customerPhone !== 'N/A')
                            <span style="color: var(--text-secondary); display: block; font-size: 11.5px; font-family: 'JetBrains Mono', monospace;">{{ $customerPhone }}</span>
                        @endif
                    </span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-regular fa-calendar-check" style="font-size: 11px;"></i> Transaction Date:</span>
                    <span class="ledger-val">{{ date('d M, Y • h:i A', strtotime($invoice->created_at)) }}</span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-solid fa-calculator" style="font-size: 11px;"></i> Total Bill:</span>
                    <span class="ledger-val ledger-val-mono">৳ {{ number_format($totalAmount, 2) }}</span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-solid fa-circle-check" style="font-size: 11px; color: #10b981;"></i> Settled Amount:</span>
                    <span class="ledger-val ledger-val-mono" style="color: #34d399;">৳ {{ number_format($totalPaid, 2) }}</span>
                </div>

                <div class="due-row ledger-row">
                    <span class="ledger-label">
                        <i class="fa-solid fa-wallet" style="color: #f59e0b;"></i> Net Payable (Due):
                    </span>
                    <span class="due-badge-highlight">৳ {{ number_format($defaultPayable, 2) }}</span>
                </div>
            </div>

            <!-- 5. Supported Payment Channels -->
            <div class="gateway-section">
                <div class="gateway-title">
                    <span><i class="fa-solid fa-building-columns" style="color: #38bdf8;"></i> Supported Banking & MFS Networks</span>
                    <span style="color: #34d399; font-size: 10px;">● ZERO CONVENIENCE FEE</span>
                </div>
                <div class="channel-grid">
                    <div class="channel-card">
                        <i class="fa-solid fa-mobile-screen-button channel-icon c-bkash"></i>
                        <span class="channel-name">bKash</span>
                        <span class="channel-sub">MFS Wallet</span>
                    </div>
                    <div class="channel-card">
                        <i class="fa-solid fa-wallet channel-icon c-nagad"></i>
                        <span class="channel-name">Nagad</span>
                        <span class="channel-sub">MFS Wallet</span>
                    </div>
                    <div class="channel-card">
                        <i class="fa-solid fa-bolt channel-icon c-rocket"></i>
                        <span class="channel-name">Rocket / Upay</span>
                        <span class="channel-sub">Bank Wallet</span>
                    </div>
                    <div class="channel-card">
                        <i class="fa-solid fa-credit-card channel-icon c-card"></i>
                        <span class="channel-name">Visa / Cards</span>
                        <span class="channel-sub">Net Banking</span>
                    </div>
                </div>
            </div>

            <!-- 6. Payment Authorization Form -->
            <form action="{{ route('payment.sslcommerz.initiate', $invoice->id) }}" method="POST" id="bankPaymentForm">
                @csrf
                <div class="auth-form-group">
                    <div class="auth-label-row">
                        <label class="auth-label" for="amount">
                            <i class="fa-solid fa-coins" style="color: #f59e0b;"></i> Authorization Amount (BDT)
                        </label>
                        <button type="button" class="amount-preset-btn" onclick="resetFullDue({{ $defaultPayable }})">
                            Pay Full ৳{{ number_format($defaultPayable, 2) }}
                        </button>
                    </div>
                    <div class="bank-input-wrap">
                        <div class="bank-currency-tag">
                            <span>BDT</span>
                            <span>৳</span>
                        </div>
                        <input type="number" 
                               step="0.01" 
                               min="1" 
                               max="{{ $defaultPayable > 0 ? $defaultPayable : $totalAmount }}" 
                               id="amount" 
                               name="amount" 
                               class="bank-amount-input" 
                               value="{{ number_format($defaultPayable, 2, '.', '') }}" 
                               required>
                    </div>
                </div>

                <button type="submit" class="btn-bank-authorize" id="paySubmitBtn">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Authorize & Pay with SSLCommerz</span>
                </button>
            </form>

            <div class="sub-cta-note">
                <i class="fa-solid fa-lock"></i>
                <span>Direct encrypted connection via Bangladesh Bank approved PSO</span>
            </div>

            <!-- 7. Compliance Trust Seals -->
            <div class="trust-seals-grid">
                <div class="seal-pill">
                    <i class="fa-solid fa-shield-check"></i>
                    <span>PCI-DSS Level 1 Certified</span>
                </div>
                <div class="seal-pill">
                    <i class="fa-solid fa-fingerprint"></i>
                    <span>256-Bit TLS End-to-End</span>
                </div>
                <div class="seal-pill">
                    <i class="fa-solid fa-landmark"></i>
                    <span>Bangladesh Bank Regulated</span>
                </div>
                <div class="seal-pill">
                    <i class="fa-solid fa-arrows-rotate"></i>
                    <span>Instant POS Reconciliation</span>
                </div>
            </div>

        </div>

        <!-- 8. Footer -->
        <div class="portal-footer">
            <div class="partner-seal">
                <i class="fa-solid fa-certificate"></i>
                <span>Powered by SSLCommerz Bangladesh</span>
            </div>
            <div>
                @if(auth()->check())
                    <a href="{{ route('invoice.index') }}" class="portal-back-btn">
                        <i class="fa-solid fa-arrow-left"></i> Back to POS
                    </a>
                @else
                    <a href="{{ route('receipt.digital', $invoice->invoice_no ?: $invoice->id) }}" class="portal-back-btn">
                        <i class="fa-solid fa-receipt"></i> View Official Receipt
                    </a>
                @endif
            </div>
        </div>

    </div>
</div>

<script>
    function copyRef(text, btn) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check" style="color: #10b981;"></i> Copied';
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                }, 2000);
            });
        }
    }

    function resetFullDue(amount) {
        const input = document.getElementById('amount');
        if (input) {
            input.value = parseFloat(amount).toFixed(2);
            input.focus();
        }
    }

    // Interactive button loading state on submission
    const form = document.getElementById('bankPaymentForm');
    const submitBtn = document.getElementById('paySubmitBtn');
    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.75';
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> <span>Connecting to Bank Gateway...</span>';
        });
    }
</script>

</body>
</html>
