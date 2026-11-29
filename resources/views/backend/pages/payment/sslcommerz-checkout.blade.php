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
            /* Corporate Banking Light Theme (Default) */
            --bg-page: #f1f5f9;
            --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
            --card-bg: #ffffff;
            --card-elevated: #f8fafc;
            --border-color: #e2e8f0;
            --border-highlight: #cbd5e1;
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --bank-primary: #1e40af;
            --bank-primary-gradient: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #0284c7 100%);
            --bank-emerald: #059669;
            --bank-emerald-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --bank-gold: #d97706;
            --shadow-subtle: 0 20px 45px -12px rgba(15, 23, 42, 0.08), 0 0 0 1px rgba(15, 23, 42, 0.05);
            --radius-xl: 22px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
        }

        /* Dark Theme Override (Toggleable) */
        [data-theme="dark"] {
            --bg-page: #0b1322;
            --bg-gradient: linear-gradient(135deg, #090e17 0%, #0f1b2d 50%, #0b1322 100%);
            --card-bg: #111d33;
            --card-elevated: #162540;
            --border-color: rgba(255, 255, 255, 0.08);
            --border-highlight: rgba(255, 255, 255, 0.16);
            --text-heading: #f8fafc;
            --text-body: #cbd5e1;
            --text-muted: #94a3b8;
            --shadow-subtle: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background-color: var(--bg-page);
            background-image: var(--bg-gradient);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 14px;
            transition: background-color 0.3s ease;
        }

        .checkout-container {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        /* Top Security Ribbon */
        .security-ribbon {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 30px;
            padding: 8px 18px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #065f46;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.08);
        }

        [data-theme="dark"] .security-ribbon {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.25);
            color: #34d399;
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
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        .theme-toggle-btn {
            background: transparent;
            border: none;
            color: inherit;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 700;
        }

        /* Main Portal Card */
        .portal-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-subtle);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        /* Portal Header */
        .portal-header {
            padding: 22px 24px;
            background: linear-gradient(180deg, rgba(30, 64, 175, 0.03) 0%, transparent 100%);
            border-bottom: 1px solid var(--border-color);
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
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #0284c7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 20px;
            box-shadow: 0 6px 14px rgba(29, 78, 216, 0.25);
        }

        .merchant-name {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.01em;
            line-height: 1.25;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .verified-badge {
            color: #0284c7;
            font-size: 14px;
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
            background: rgba(37, 99, 235, 0.08);
            border: 1px solid rgba(37, 99, 235, 0.25);
            color: #2563eb;
            padding: 6px 12px;
            border-radius: 20px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        [data-theme="dark"] .invoice-pill {
            color: #60a5fa;
            border-color: rgba(96, 165, 250, 0.3);
            background: rgba(96, 165, 250, 0.1);
        }

        .portal-body {
            padding: 24px;
        }

        /* Alerts */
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
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }
        [data-theme="dark"] .alert-danger {
            background: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
        }
        [data-theme="dark"] .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border-color: rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        /* ------------------------------------------------------------------ */
        /* VIRTUAL SMART CARD (Luxurious Sapphire Navy & Gold Chip)            */
        /* ------------------------------------------------------------------ */
        .smart-card-wrap {
            margin-bottom: 22px;
        }

        .virtual-card {
            background: linear-gradient(135deg, #0a192f 0%, #102a4e 45%, #183e75 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 22px 24px;
            box-shadow: 0 16px 36px -10px rgba(10, 25, 47, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            color: #ffffff;
        }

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

        .card-status-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            padding: 4px 10px;
            border-radius: 20px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .pill-settled {
            color: #34d399;
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        .card-embossed-ref {
            font-family: 'JetBrains Mono', monospace;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.14em;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8), 0 0 1px rgba(255, 255, 255, 0.4);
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

        .card-meta-label {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 3px;
            display: block;
        }

        .card-meta-val {
            font-size: 13.5px;
            font-weight: 700;
            color: #f1f5f9;
            text-transform: uppercase;
        }

        .card-payable-val {
            font-family: 'JetBrains Mono', monospace;
            font-size: 21px;
            font-weight: 900;
            color: #38bdf8;
            letter-spacing: -0.01em;
        }

        .card-payable-val.settled {
            color: #34d399;
        }

        /* ------------------------------------------------------------------ */
        /* TRANSACTION LEDGER TABLE                                           */
        /* ------------------------------------------------------------------ */
        .ledger-box {
            background: var(--card-elevated);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 16px 20px;
            margin-bottom: 22px;
        }

        .ledger-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--border-color);
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-heading);
        }

        .ledger-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 0;
            font-size: 13.5px;
        }

        .ledger-label {
            color: var(--text-muted);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ledger-val {
            font-weight: 600;
            color: var(--text-heading);
            text-align: right;
            max-width: 60%;
            word-break: break-word;
        }

        .ledger-val-mono {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
        }

        .copy-pill {
            background: rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border-color);
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 10.5px;
            color: var(--text-muted);
            cursor: pointer;
            margin-left: 6px;
            transition: all 0.2s;
        }
        .copy-pill:hover {
            background: rgba(37, 99, 235, 0.1);
            color: #2563eb;
        }

        .ledger-divider {
            height: 1px;
            background: var(--border-color);
            margin: 10px 0;
        }

        .due-row {
            background: rgba(37, 99, 235, 0.05);
            border: 1px dashed rgba(37, 99, 235, 0.35);
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            margin-top: 6px;
        }

        .due-row.settled-bg {
            background: rgba(5, 150, 105, 0.06);
            border-color: rgba(5, 150, 105, 0.35);
        }

        .due-badge-highlight {
            font-family: 'JetBrains Mono', monospace;
            font-size: 19px;
            font-weight: 900;
            color: #2563eb;
            letter-spacing: -0.01em;
        }

        .due-badge-highlight.settled-color {
            color: #059669;
        }

        /* ------------------------------------------------------------------ */
        /* FULLY SETTLED CERTIFICATE (When total_due <= 0)                    */
        /* ------------------------------------------------------------------ */
        .settled-certificate-box {
            background: linear-gradient(180deg, #ecfdf5 0%, #f0fdf4 100%);
            border: 1.5px solid #a7f3d0;
            border-radius: var(--radius-lg);
            padding: 26px 22px;
            text-align: center;
            box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.1);
            margin-bottom: 22px;
        }

        [data-theme="dark"] .settled-certificate-box {
            background: linear-gradient(180deg, rgba(5, 150, 105, 0.12) 0%, rgba(5, 150, 105, 0.04) 100%);
            border-color: rgba(16, 185, 129, 0.35);
        }

        .settled-stamp {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 16px;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }

        .settled-headline {
            font-size: 18px;
            font-weight: 900;
            color: #065f46;
            margin-bottom: 6px;
            letter-spacing: -0.01em;
        }

        [data-theme="dark"] .settled-headline {
            color: #34d399;
        }

        .settled-summary {
            font-size: 13.5px;
            color: #1e293b;
            font-weight: 600;
            margin-bottom: 12px;
        }

        [data-theme="dark"] .settled-summary {
            color: #e2e8f0;
        }

        .settled-info-note {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid #d1fae5;
            border-radius: var(--radius-md);
            padding: 12px 14px;
            font-size: 12px;
            color: #047857;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            text-align: left;
            line-height: 1.45;
            margin-bottom: 18px;
        }

        [data-theme="dark"] .settled-info-note {
            background: rgba(0, 0, 0, 0.25);
            border-color: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }

        .settled-actions-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-settled-receipt {
            padding: 13px 20px;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border: none;
            border-radius: var(--radius-md);
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.3);
            transition: all 0.2s;
        }

        .btn-settled-receipt:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(5, 150, 105, 0.4);
        }

        .btn-settled-print {
            padding: 13px 18px;
            background: #ffffff;
            border: 1.5px solid #d1d5db;
            border-radius: var(--radius-md);
            color: #374151;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            cursor: pointer;
        }

        [data-theme="dark"] .btn-settled-print {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            color: #f1f5f9;
        }

        .btn-settled-print:hover {
            background: #f3f4f6;
            border-color: #9ca3af;
        }

        /* ------------------------------------------------------------------ */
        /* PAYMENT FORM (When Due > 0)                                        */
        /* ------------------------------------------------------------------ */
        .gateway-section {
            margin-bottom: 22px;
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
            background: var(--card-elevated);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 12px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .channel-card:hover {
            border-color: #93c5fd;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.06);
        }

        .channel-icon {
            font-size: 20px;
        }

        .channel-name {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-heading);
        }

        .channel-sub {
            font-size: 9px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .c-bkash { color: #e2136e; }
        .c-nagad { color: #f7941d; }
        .c-rocket { color: #9c27b0; }
        .c-card { color: #2563eb; }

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
            font-size: 12px;
            font-weight: 800;
            color: var(--text-heading);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .amount-preset-btn {
            background: rgba(37, 99, 235, 0.08);
            border: 1px solid rgba(37, 99, 235, 0.25);
            color: #2563eb;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .amount-preset-btn:hover {
            background: rgba(37, 99, 235, 0.16);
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
            background: rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            font-weight: 800;
            color: #2563eb;
            pointer-events: none;
        }

        [data-theme="dark"] .bank-currency-tag {
            background: rgba(255, 255, 255, 0.06);
            color: #38bdf8;
        }

        .bank-amount-input {
            width: 100%;
            background: #ffffff;
            border: 1.5px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 16px 18px 16px 96px;
            color: var(--text-heading);
            font-family: 'JetBrains Mono', monospace;
            font-size: 22px;
            font-weight: 800;
            outline: none;
            transition: all 0.2s;
        }

        [data-theme="dark"] .bank-amount-input {
            background: #091220;
            color: #ffffff;
        }

        .bank-amount-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .btn-bank-authorize {
            width: 100%;
            padding: 17px 22px;
            background: var(--bank-primary-gradient);
            border: none;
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
            box-shadow: 0 12px 26px -6px rgba(37, 99, 235, 0.4);
            transition: all 0.2s;
        }

        .btn-bank-authorize:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -6px rgba(37, 99, 235, 0.55);
            filter: brightness(1.05);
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
        /* COMPLIANCE SEALS & FOOTER                                          */
        /* ------------------------------------------------------------------ */
        .trust-seals-grid {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--border-color);
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .seal-pill {
            background: var(--card-elevated);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 10.5px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .seal-pill i {
            color: #2563eb;
            font-size: 13px;
        }

        .portal-footer {
            padding: 16px 24px;
            background: var(--card-elevated);
            border-top: 1px solid var(--border-color);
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
            color: var(--text-body);
        }

        .partner-seal i {
            color: #f59e0b;
        }

        .portal-back-btn {
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }

        .portal-back-btn:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            body {
                padding: 14px 10px;
            }
            .portal-header, .portal-body {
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
    $customerName = $invoice->customer?->name ?: 'Unknown Customer';
    $customerPhone = $invoice->customer?->phone ?: 'N/A';
    $totalAmount = (float)$invoice->total_amount;
    $totalPaid = (float)$invoice->total_paid;
    $totalDue = (float)$invoice->total_due;
    
    // Strict multi-payment prevention:
    // When total_due <= 0 and payment is made, invoice is fully settled
    $isSettled = ($totalDue <= 0.01) && ($totalPaid >= $totalAmount && $totalPaid > 0);
    $activeDue = max(0.00, $totalDue);
    $invoiceRef = $invoice->invoice_no ?: ('INV-' . str_pad($invoice->id, 7, '0', STR_PAD_LEFT));
@endphp

<div class="checkout-container">
    
    <!-- 1. Real-time Security & Bank Regulation Ribbon -->
    <div class="security-ribbon">
        <div class="security-ribbon-left">
            <span class="pulse-dot"></span>
            <span>256-BIT SSL SECURE BANK GATEWAY</span>
        </div>
        <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" title="Switch Light/Dark Theme">
            <i class="fa-solid fa-circle-half-stroke"></i>
            <span id="themeLabel">Theme</span>
        </button>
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
                    <div class="portal-subtitle">Digital Banking Counter</div>
                </div>
            </div>
            <div class="invoice-pill" title="Official Invoice Number">
                #{{ $invoiceRef }}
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

            <!-- 3. Smart Virtual Banking Card -->
            <div class="smart-card-wrap">
                <div class="virtual-card">
                    <!-- Top Row -->
                    <div class="card-row-top">
                        <div class="card-bank-badge">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>{{ strtoupper($branchName) }}</span>
                        </div>
                        <div class="card-contactless">
                            <i class="fa-solid fa-wifi"></i>
                        </div>
                    </div>

                    <!-- EMV Gold Chip & Card Status -->
                    <div class="card-row-chip">
                        <div class="emv-chip" title="EMV Smart Payment Chip">
                            <div class="chip-line-h"></div>
                            <div class="chip-line-v"></div>
                            <div class="chip-core"></div>
                        </div>
                        @if($isSettled)
                            <div class="card-status-pill pill-settled">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>PAID & SETTLED</span>
                            </div>
                        @else
                            <div class="card-status-pill">
                                <i class="fa-solid fa-lock"></i>
                                <span>DEBIT / MFS</span>
                            </div>
                        @endif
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
                            <span class="card-meta-label">BILLING ACCOUNT</span>
                            <span class="card-meta-val">{{ Str::limit($customerName, 20) }}</span>
                        </div>
                        <div class="card-meta-block" style="text-align: right;">
                            <span class="card-meta-label">{{ $isSettled ? 'OUTSTANDING DUE' : 'NET PAYABLE' }}</span>
                            <span class="card-payable-val {{ $isSettled ? 'settled' : '' }}">
                                ৳ {{ number_format($activeDue, 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Bank Transaction Ledger Summary -->
            <div class="ledger-box">
                <div class="ledger-header">
                    <span>Transaction Ledger Breakdown</span>
                    <span style="color: var(--text-muted); font-size: 10px; font-weight: 700;">BANGLADESH BANK REGULATED</span>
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
                            <span style="color: var(--text-muted); display: block; font-size: 11.5px; font-family: 'JetBrains Mono', monospace;">{{ $customerPhone }}</span>
                        @endif
                    </span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-regular fa-calendar-check" style="font-size: 11px;"></i> Date & Time:</span>
                    <span class="ledger-val">{{ date('d M, Y • h:i A', strtotime($invoice->created_at)) }}</span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-solid fa-receipt" style="font-size: 11px;"></i> Total Amount:</span>
                    <span class="ledger-val ledger-val-mono">৳ {{ number_format($totalAmount, 2) }}</span>
                </div>

                <div class="ledger-row">
                    <span class="ledger-label"><i class="fa-solid fa-circle-check" style="font-size: 11px; color: #059669;"></i> Total Paid:</span>
                    <span class="ledger-val ledger-val-mono" style="color: #059669;">৳ {{ number_format($totalPaid, 2) }}</span>
                </div>

                <div class="due-row ledger-row {{ $isSettled ? 'settled-bg' : '' }}">
                    <span class="ledger-label">
                        <i class="fa-solid fa-wallet" style="color: {{ $isSettled ? '#059669' : '#2563eb' }};"></i> 
                        {{ $isSettled ? 'Current Due Status:' : 'Remaining Due Balance:' }}
                    </span>
                    <span class="due-badge-highlight {{ $isSettled ? 'settled-color' : '' }}">
                        ৳ {{ number_format($activeDue, 2) }}
                    </span>
                </div>
            </div>

            <!-- 5. CONDITIONAL LOGIC: FULLY SETTLED vs PAYABLE DUE -->
            @if($isSettled)
                <!-- ======================================================== -->
                <!-- FULLY SETTLED: MULTIPLE PAYMENTS STRICTLY PREVENTED      -->
                <!-- ======================================================== -->
                <div class="settled-certificate-box">
                    <div class="settled-stamp">
                        <i class="fa-solid fa-check-double"></i>
                    </div>
                    <div class="settled-headline">Payment Completed & Invoice Closed</div>
                    <div class="settled-summary">
                        Total ৳ {{ number_format($totalPaid, 2) }} has been completely received and verified.
                    </div>
                    <div class="settled-info-note">
                        <i class="fa-solid fa-shield-halved" style="font-size: 16px; margin-top: 2px;"></i>
                        <div>
                            <strong>Duplicate Payment Protection Active:</strong>
                            Further payments are strictly locked because this invoice has 0 due. If the cashier adds items or changes billing in POS, any newly created due balance will automatically become payable here.
                        </div>
                    </div>
                    <div class="settled-actions-row">
                        <a href="{{ route('receipt.digital', $invoice->invoice_no ?: $invoice->id) }}" class="btn-settled-receipt">
                            <i class="fa-solid fa-file-invoice"></i> View Official Digital Receipt
                        </a>
                        <button type="button" onclick="window.print()" class="btn-settled-print">
                            <i class="fa-solid fa-print"></i> Print Receipt
                        </button>
                    </div>
                </div>

            @else
                <!-- ======================================================== -->
                <!-- ACTIVE DUE: ALLOWS PAYMENT ONLY FOR REMAINING BALANCE    -->
                <!-- ======================================================== -->

                <!-- Supported Payment Channels -->
                <div class="gateway-section">
                    <div class="gateway-title">
                        <span><i class="fa-solid fa-building-columns" style="color: #2563eb;"></i> Supported Payment Networks</span>
                        <span style="color: #059669; font-size: 10px;">● ZERO CONVENIENCE FEE</span>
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

                <!-- Payment Authorization Form -->
                <form action="{{ route('payment.sslcommerz.initiate', $invoice->id) }}" method="POST" id="bankPaymentForm">
                    @csrf
                    <div class="auth-form-group">
                        <div class="auth-label-row">
                            <label class="auth-label" for="amount">
                                <i class="fa-solid fa-coins" style="color: #d97706;"></i> Payment Amount (BDT)
                            </label>
                            <button type="button" class="amount-preset-btn" onclick="resetFullDue({{ $activeDue }})">
                                Pay Exact Due (৳{{ number_format($activeDue, 2) }})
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
                                   max="{{ $activeDue }}" 
                                   id="amount" 
                                   name="amount" 
                                   class="bank-amount-input" 
                                   value="{{ number_format($activeDue, 2, '.', '') }}" 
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
            @endif

            <!-- 6. Compliance Trust Seals -->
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

        <!-- 7. Footer -->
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
    // Theme Management
    function initTheme() {
        const savedTheme = localStorage.getItem('pos_checkout_theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateThemeLabel(savedTheme);
    }

    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('pos_checkout_theme', newTheme);
        updateThemeLabel(newTheme);
    }

    function updateThemeLabel(theme) {
        const label = document.getElementById('themeLabel');
        if (label) {
            label.textContent = theme === 'dark' ? 'Dark' : 'Light';
        }
    }

    initTheme();

    function copyRef(text, btn) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check" style="color: #059669;"></i> Copied';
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
