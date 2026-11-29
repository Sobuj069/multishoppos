<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $business_name }} - Customer Facing Display</title>

    <!-- Google Fonts: Inter & Hind Siliguri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            /* Realistic POS Light Theme Palette */
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --bg-subtle: #f8fafc;
            --header-dark: #1c1917;
            --header-border: #292524;
            --border-color: #e2e8f0;
            --border-light: #f1f5f9;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --text-sub: #94a3b8;
            --primary: #2563eb;
            --success: #059669;
            --emerald-bright: #10b981;
            --danger: #dc2626;
            --warning: #d97706;
            --led-box-bg: #1c1917;
            --led-box-text: #34d399;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            user-select: none;
        }

        /* ── TOP HEADER STRIP (Matching POS Header Aesthetic) ── */
        .cfd-header {
            height: 60px;
            background: var(--header-dark);
            border-bottom: 1px solid var(--header-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            z-index: 10;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-logo {
            height: 38px;
            width: auto;
            max-width: 130px;
            object-fit: contain;
            border-radius: 6px;
            background: #ffffff;
            padding: 2px 4px;
        }

        .header-brand-fallback {
            width: 38px;
            height: 38px;
            background: #ea580c;
            color: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
        }

        .brand-text h1 {
            font-size: 17px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
            letter-spacing: -0.2px;
        }

        .brand-text span {
            font-size: 11.5px;
            color: #a8a29e;
            font-weight: 600;
        }

        .header-clock {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 13.5px;
            font-weight: 700;
            color: #e7e5e4;
        }

        .header-clock #live_time {
            color: #38bdf8;
            font-family: monospace, sans-serif;
            font-size: 14.5px;
        }

        .header-tools {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cfd-badge {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #f5f5f4;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.9); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { transform: scale(1.1); box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { transform: scale(0.9); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .btn-fullscreen {
            background: #292524;
            border: 1px solid #44403c;
            color: #d6d3d1;
            border-radius: 6px;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-fullscreen:hover {
            color: #ffffff;
            background: #44403c;
        }

        /* ── MAIN WORKSPACE CONTAINER ── */
        .cfd-workspace {
            flex: 1 1 auto;
            position: relative;
            overflow: hidden;
            height: calc(100vh - 60px);
        }

        /* ── 1. IDLE / WELCOME VIEW (Clean Light Theme) ── */
        .view-idle {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 40px;
            text-align: center;
            background: radial-gradient(circle at 50% 30%, #ffffff 0%, #f1f5f9 100%);
        }

        .idle-hero-icon {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: #eff6ff;
            border: 2px solid #bfdbfe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            color: #2563eb;
            margin-bottom: 22px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.12);
            animation: gentleFloat 3s ease-in-out infinite;
        }

        @keyframes gentleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .idle-title {
            font-size: 34px;
            font-weight: 900;
            color: #0f172a;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .idle-subtitle {
            font-size: 16.5px;
            color: #64748b;
            max-width: 620px;
            margin-bottom: 40px;
            line-height: 1.5;
            font-weight: 500;
        }

        .idle-features-row {
            display: flex;
            gap: 20px;
            max-width: 950px;
            width: 100%;
        }

        .idle-card {
            flex: 1;
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 26px 20px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .idle-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }

        .idle-card-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 16px auto;
        }

        .idle-card-icon.blue { background: #eff6ff; color: #2563eb; }
        .idle-card-icon.green { background: #ecfdf5; color: #059669; }
        .idle-card-icon.amber { background: #fef3c7; color: #d97706; }

        .idle-card h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #0f172a;
        }

        .idle-card p {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.45;
        }

        /* ── 2. ACTIVE CART VIEW (Light Theme matching POS) ── */
        .view-cart {
            display: none;
            height: 100%;
            width: 100%;
            grid-template-columns: 1fr 420px;
            padding: 16px 20px;
            gap: 18px;
        }

        @media (min-width: 1440px) {
            .view-cart {
                grid-template-columns: 1fr 460px;
            }
        }

        /* Left: Scanned Items Table */
        .cart-items-section {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            height: 100%;
        }

        .cart-header-strip {
            padding: 12px 20px;
            background: var(--header-dark);
            border-bottom: 1px solid var(--header-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header-strip h2 {
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cart-header-strip h2 i {
            color: #34d399;
        }

        .cart-item-count-badge {
            background: #2563eb;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 12px;
            letter-spacing: 0.2px;
        }

        .cart-table-wrap {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 0;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table thead {
            position: sticky;
            top: 0;
            z-index: 5;
            background: #292524;
        }

        .cart-table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #e7e5e4;
            padding: 10px 16px;
            text-align: left;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #44403c;
        }

        .cart-table th.text-right { text-align: right; }
        .cart-table th.text-center { text-align: center; }

        .cart-row {
            background: #ffffff;
            transition: background 0.15s ease;
            border-bottom: 1px solid #f1f5f9;
        }

        .cart-row:nth-child(even) {
            background: #fafbfc;
        }

        .cart-row:hover {
            background: #f8fafc;
        }

        .cart-row td {
            padding: 12px 16px;
            vertical-align: middle;
        }

        .product-meta-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-thumb {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
            background: #f1f5f9;
            border: 1px solid var(--border-color);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #94a3b8;
        }

        .product-desc {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .product-name {
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .product-variation {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            color: #1d4ed8;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 1.5px 7px;
            border-radius: 4px;
            width: fit-content;
        }

        .product-qty-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            font-size: 14px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 6px;
            min-width: 36px;
        }

        .product-rate, .product-total {
            font-size: 14.5px;
            font-weight: 700;
            font-family: monospace, sans-serif;
        }

        .product-rate {
            color: #475569;
        }

        .product-total {
            color: #059669;
            font-weight: 800;
            font-size: 16px;
        }

        /* Right: Financial Ledger & Grand Total Panel */
        .cart-summary-section {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            padding: 20px;
            height: 100%;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }

        .customer-pill {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .customer-pill i {
            font-size: 20px;
            color: #2563eb;
        }

        .customer-pill .cust-title {
            font-size: 10.5px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .customer-pill .cust-name {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
        }

        /* Ledger Box */
        .ledger-box {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
        }

        .ledger-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            color: #475569;
            font-weight: 600;
        }

        .ledger-row.discount-row { color: #dc2626; }
        .ledger-row.delivery-row { color: #2563eb; }

        .ledger-val {
            font-weight: 800;
            font-family: monospace, sans-serif;
            font-size: 15px;
            color: #0f172a;
        }

        .ledger-row.discount-row .ledger-val { color: #dc2626; }
        .ledger-row.delivery-row .ledger-val { color: #2563eb; }

        /* Grand Total LED Box (Matching the High-Contrast POS Aesthetic) */
        .grand-total-led-card {
            background: var(--led-box-bg);
            border: 2px solid #059669;
            border-radius: 12px;
            padding: 18px 20px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
            margin-bottom: 16px;
        }

        .led-title {
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 4px;
        }

        .led-amount-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: monospace, sans-serif;
        }

        .led-currency {
            font-size: 26px;
            font-weight: 800;
            color: #34d399;
        }

        .led-amount {
            font-size: 42px;
            font-weight: 900;
            color: #ffffff;
            line-height: 1;
            letter-spacing: -1px;
        }

        /* Change & Due Boxes */
        .twin-status-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }

        .status-box {
            border-radius: 8px;
            padding: 10px 12px;
            text-align: center;
        }

        .status-box.change-box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }

        .status-box.due-box {
            background: #fff1f2;
            border: 1px solid #fecdd3;
        }

        .status-label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 2px;
            letter-spacing: 0.3px;
        }

        .status-box.change-box .status-label { color: #059669; }
        .status-box.due-box .status-label { color: #dc2626; }

        .status-val {
            font-size: 18px;
            font-weight: 800;
            font-family: monospace, sans-serif;
        }

        .status-box.change-box .status-val { color: #047857; }
        .status-box.due-box .status-val { color: #b91c1c; }

        /* Accepted Payment Logos */
        .accepted-methods-wrap {
            margin-top: auto;
            text-align: center;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
        }

        .methods-title {
            font-size: 10.5px;
            color: #94a3b8;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .methods-strip {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .method-icon {
            height: 24px;
            max-width: 48px;
            object-fit: contain;
        }

        /* ── 3. DYNAMIC QR PAYMENT MODE (Light Theme) ── */
        .view-qr-pay {
            display: none;
            height: 100%;
            width: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f8fafc;
            text-align: center;
        }

        .qr-card-container {
            background: #ffffff;
            border: 2px solid #6366f1;
            border-radius: 16px;
            padding: 32px 40px;
            max-width: 480px;
            width: 100%;
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.12);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .qr-mfs-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #e0e7ff;
            border: 1px solid #c7d2fe;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            color: #4338ca;
            margin-bottom: 16px;
        }

        .qr-canvas-wrap {
            background: #ffffff;
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-canvas-wrap canvas, .qr-canvas-wrap img {
            display: block;
            max-width: 220px;
            max-height: 220px;
        }

        .qr-amount-pill {
            background: #1c1917;
            border: 1px solid #292524;
            color: #34d399;
            font-size: 26px;
            font-weight: 900;
            padding: 8px 24px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-family: monospace, sans-serif;
            letter-spacing: -0.5px;
        }

        .qr-instruction {
            font-size: 13.5px;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .qr-instruction-bn {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }

        /* ── 4. THANK YOU / BILL SUCCESS VIEW (Light Theme) ── */
        .view-thankyou {
            display: none;
            height: 100%;
            width: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #f0fdf4;
            text-align: center;
        }

        .success-checkmark {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 44px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.35);
            animation: bounceIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            60% { transform: scale(1.15); opacity: 1; }
            100% { transform: scale(1); }
        }

        .thankyou-title {
            font-size: 32px;
            font-weight: 900;
            color: #065f46;
            margin-bottom: 8px;
        }

        .thankyou-subtitle {
            font-size: 18px;
            font-weight: 700;
            color: #059669;
            margin-bottom: 24px;
        }

        .thankyou-receipt-card {
            background: #ffffff;
            border: 1px solid #d1fae5;
            box-shadow: 0 4px 16px rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            padding: 16px 28px;
            display: flex;
            gap: 28px;
            margin-bottom: 20px;
        }

        .receipt-pill {
            display: flex;
            flex-direction: column;
            gap: 2px;
            text-align: left;
        }
        .receipt-pill span:first-child {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
        }
        .receipt-pill span:last-child {
            font-size: 16px;
            color: #0f172a;
            font-weight: 800;
            font-family: monospace, sans-serif;
        }
    </style>
</head>
<body>

    <!-- ── TOP HEADER STRIP (Matching POS Header Aesthetic) ── -->
    <header class="cfd-header">
        <div class="header-brand">
            @if($business_logo && file_exists(public_path('uploads/logo/' . $business_logo)))
                <img src="{{ asset('uploads/logo/' . $business_logo) }}" alt="Logo" class="header-logo">
            @else
                <div class="header-brand-fallback"><i class="fa fa-shopping-bag"></i></div>
            @endif
            <div class="brand-text">
                <h1>{{ $business_name }}</h1>
                <span>{{ $branch->name ?? __('Main Branch') }} • {{ __('Customer Screen') }}</span>
            </div>
        </div>

        <div class="header-clock">
            <span id="live_date"><i class="fa-regular fa-calendar mr-1"></i> --/--/----</span>
            <span id="live_time"><i class="fa-regular fa-clock mr-1"></i> --:--:--</span>
        </div>

        <div class="header-tools">
            <div class="cfd-badge">
                <span class="pulse-dot"></span>
                <span id="terminal_badge">{{ $terminal }}</span>
            </div>
            <button class="btn-fullscreen" onclick="toggleFullScreen()" title="Fullscreen Mode">
                <i class="fa-solid fa-expand"></i>
            </button>
        </div>
    </header>

    <!-- ── MAIN WORKSPACE ── -->
    <main class="cfd-workspace">

        <!-- 1. IDLE / WELCOME VIEW (Cart Empty) -->
        <section id="view-idle" class="view-idle">
            <div class="idle-hero-icon"><i class="fa-solid fa-store"></i></div>
            <h2 class="idle-title">{{ __('স্বাগতম!') }} Welcome to {{ $business_name }}</h2>
            <p class="idle-subtitle">{{ __('পরবর্তী সম্মানিত গ্রাহক, অনুগ্রহ করে কাউন্টারে আসুন। আমরা ক্যাশ ও ডিজিটাল পেমেন্ট গ্রহণ করি।') }}</p>

            <div class="idle-features-row">
                <div class="idle-card">
                    <div class="idle-card-icon blue"><i class="fa-solid fa-qrcode"></i></div>
                    <h3>{{ __('স্মার্ট কিউআর পেমেন্ট') }}</h3>
                    <p>{{ __('বিকাশ, নগদ বা বাংলা কিউআর দিয়ে মুহূর্তেই নির্ভুল পেমেন্ট সম্পন্ন করুন।') }}</p>
                </div>
                <div class="idle-card">
                    <div class="idle-card-icon green"><i class="fa-solid fa-bag-shopping"></i></div>
                    <h3>{{ __('সেরা পণ্য ও নিশ্চয়তা') }}</h3>
                    <p>{{ __('১০০% আসল ও কোয়ালিটি পণ্য সঠিক মূল্যে আপনার কাছে পৌঁছে দিতে আমরা প্রতিশ্রুতিবদ্ধ।') }}</p>
                </div>
                <div class="idle-card">
                    <div class="idle-card-icon amber"><i class="fa-solid fa-receipt"></i></div>
                    <h3>{{ __('ডিজিটাল ইনভয়েস') }}</h3>
                    <p>{{ __('প্রতিটি ক্রয়ে পাবেন নির্ভুল ডিজিটাল কম্পিউটারাইজড বিল ও ওয়্যারেন্টি সুবিধা।') }}</p>
                </div>
            </div>
        </section>

        <!-- 2. ACTIVE CART VIEW (Light Theme matching Cashier POS) -->
        <section id="view-cart" class="view-cart">
            <!-- Left: Scanned Items Table -->
            <div class="cart-items-section">
                <div class="cart-header-strip">
                    <h2><i class="fa-solid fa-cart-shopping"></i> {{ __('Your Items') }} (আপনার পণ্যসমূহ)</h2>
                    <span class="cart-item-count-badge" id="cart_total_items">0 Items</span>
                </div>

                <div class="cart-table-wrap">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th width="50%">{{ __('Item / Description') }}</th>
                                <th width="15%" class="text-right">{{ __('Rate') }}</th>
                                <th width="15%" class="text-center">{{ __('Qty') }}</th>
                                <th width="20%" class="text-right">{{ __('Total') }}</th>
                            </tr>
                        </thead>
                        <tbody id="cart_tbody">
                            <!-- Injected dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right: Financial Summary & Grand Total LED -->
            <div class="cart-summary-section">
                <div>
                    <div class="customer-pill">
                        <i class="fa-solid fa-user-check"></i>
                        <div>
                            <div class="cust-title">{{ __('Customer') }}</div>
                            <div class="cust-name" id="cust_display_name">{{ __('Unknown Customer') }}</div>
                        </div>
                    </div>

                    <div class="ledger-box">
                        <div class="ledger-row">
                            <span>{{ __('Subtotal') }} (মোট দাম):</span>
                            <span class="ledger-val">৳ <span id="summary_subtotal">0.00</span></span>
                        </div>
                        <div class="ledger-row discount-row" id="row_discount" style="display: none;">
                            <span><i class="fa-solid fa-tag mr-1"></i> {{ __('Discount') }} (ছাড়):</span>
                            <span class="ledger-val">- ৳ <span id="summary_discount">0.00</span></span>
                        </div>
                        <div class="ledger-row delivery-row" id="row_delivery" style="display: none;">
                            <span><i class="fa-solid fa-truck mr-1"></i> {{ __('Delivery / Other') }}:</span>
                            <span class="ledger-val">+ ৳ <span id="summary_delivery">0.00</span></span>
                        </div>
                    </div>

                    <div class="grand-total-led-card">
                        <div class="led-title">{{ __('TOTAL TO PAY (সর্বমোট প্রদেয়)') }}</div>
                        <div class="led-amount-wrap">
                            <span class="led-currency">৳</span>
                            <span class="led-amount" id="summary_payable">0.00</span>
                        </div>
                    </div>

                    <div class="twin-status-row" id="row_tender_status" style="display: none;">
                        <div class="status-box change-box">
                            <div class="status-label"><i class="fa-solid fa-hand-holding-dollar mr-1"></i> {{ __('Change Back') }}</div>
                            <div class="status-val">৳ <span id="summary_change">0.00</span></div>
                        </div>
                        <div class="status-box due-box">
                            <div class="status-label"><i class="fa-solid fa-clock mr-1"></i> {{ __('Due Amount') }}</div>
                            <div class="status-val">৳ <span id="summary_due">0.00</span></div>
                        </div>
                    </div>
                </div>

                <div class="accepted-methods-wrap">
                    <div class="methods-title">{{ __('Accepted Payment Channels') }}</div>
                    <div class="methods-strip">
                        <img src="{{ asset('images/payments/bkash.svg') }}" alt="bKash" class="method-icon" onerror="this.src='{{ asset('images/payment_methods/bkash.png') }}'">
                        <img src="{{ asset('images/payments/nagad.svg') }}" alt="Nagad" class="method-icon" onerror="this.src='{{ asset('images/payment_methods/nagad.png') }}'">
                        <img src="{{ asset('images/payments/upay.svg') }}" alt="Upay" class="method-icon" onerror="this.src='{{ asset('images/payment_methods/upay.png') }}'">
                        <img src="{{ asset('images/payments/visa.svg') }}" alt="Visa" class="method-icon" onerror="this.src='{{ asset('images/payment_methods/visa.png') }}'">
                        <img src="{{ asset('images/payments/mastercard.svg') }}" alt="Mastercard" class="method-icon" onerror="this.src='{{ asset('images/payment_methods/mastercard.png') }}'">
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. DYNAMIC QR PAYMENT OVERLAY -->
        <section id="view-qr-pay" class="view-qr-pay">
            <div class="qr-card-container">
                <div class="qr-mfs-badge" id="qr_method_title">
                    <i class="fa-solid fa-qrcode"></i> <span id="qr_mfs_name">Bangla QR / bKash Pay</span>
                </div>

                <div class="qr-canvas-wrap" id="cfd_qr_code_wrap">
                    <!-- Dynamic QR code rendered here -->
                </div>

                <div class="qr-amount-pill">
                    ৳ <span id="qr_display_amount">0.00</span>
                </div>

                <div class="qr-instruction qr-instruction-bn">
                    ১. আপনার বিকাশ / নগদ অ্যাপ দিয়ে কিউআর কোডটি স্ক্যান করুন
                </div>
                <div class="qr-instruction">
                    Scan with bKash, Nagad or any Bank App to pay exact amount
                </div>
            </div>
        </section>

        <!-- 4. THANK YOU / BILL SUCCESS VIEW -->
        <section id="view-thankyou" class="view-thankyou">
            <div class="success-checkmark"><i class="fa-solid fa-check"></i></div>
            <h2 class="thankyou-title">{{ __('পেমেন্ট সফলভাবে সম্পন্ন হয়েছে!') }}</h2>
            <p class="thankyou-subtitle">{{ __('ধন্যবাদ, আবার আসবেন!') }} Thank you for shopping with us!</p>

            <div class="thankyou-receipt-card">
                <div class="receipt-pill">
                    <span>{{ __('Total Paid') }}</span>
                    <span id="ty_paid_amount">৳ 0.00</span>
                </div>
                <div class="receipt-pill">
                    <span>{{ __('Payment Mode') }}</span>
                    <span id="ty_payment_mode">Cash</span>
                </div>
                <div class="receipt-pill">
                    <span>{{ __('Terminal') }}</span>
                    <span>{{ $terminal }}</span>
                </div>
            </div>
        </section>

    </main>

    <!-- Standalone QR Engine & Soundbox Scripts -->
    <script src="{{ asset('backend/js/qrcode.min.js') }}"></script>
    <script src="{{ asset('backend/js/pos_soundbox.js') }}"></script>

    <script>
        const terminalId = "{{ $terminal }}";
        const branchId = "{{ $branch->id ?? 1 }}";
        const broadcastChannelName = 'pos_cfd_channel';

        let cfdChannel = null;
        if ('BroadcastChannel' in window) {
            cfdChannel = new BroadcastChannel(broadcastChannelName);
        }

        // Live Clock
        function updateClock() {
            const now = new Date();
            const dateStr = now.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            const dateEl = document.getElementById('live_date');
            const timeEl = document.getElementById('live_time');
            if (dateEl) dateEl.innerHTML = '<i class="fa-regular fa-calendar mr-1"></i> ' + dateStr;
            if (timeEl) timeEl.innerHTML = '<i class="fa-regular fa-clock mr-1"></i> ' + timeStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // View Management with State Memory (Prevents layout jumping)
        let activeViewMode = 'idle';

        function setView(mode) {
            if (activeViewMode === mode) return; // Prevent layout re-trigger
            activeViewMode = mode;

            document.getElementById('view-idle').style.display = (mode === 'idle') ? 'flex' : 'none';
            document.getElementById('view-cart').style.display = (mode === 'cart') ? 'grid' : 'none';
            document.getElementById('view-qr-pay').style.display = (mode === 'qr') ? 'flex' : 'none';
            document.getElementById('view-thankyou').style.display = (mode === 'thankyou') ? 'flex' : 'none';
        }

        // Strict customer text sanitizer: guarantees ZERO internal stock, purchase cost, or warehouse leakage
        function sanitizeForCustomer(text) {
            if (!text) return '';
            return String(text)
                .replace(/Stk:\s*[\d\.]+\s*(pcs|kg|gm|ltr|box)?/gi, '')
                .replace(/Stock:\s*[\d\.]+/gi, '')
                .replace(/Cost:\s*[\d\.]+/gi, '')
                .replace(/Purchase:\s*[\d\.]+/gi, '')
                .replace(/FIFO:?\s*[\d\.]+/gi, '')
                .replace(/Wholesale:?\s*[\d\.]+/gi, '')
                .trim();
        }

        // Anti-Flicker State Tracking
        let lastRenderedSignature = '';
        let lastLocalActivityTime = 0;
        let hasActiveLocalChannel = false;

        function getCartSignature(data) {
            if (!data) return 'null';
            const type = data.type || 'idle';
            if (type === 'idle' || !data.items || data.items.length === 0) {
                return 'idle';
            }
            const itemsSig = (data.items || []).map(function(item) {
                return sanitizeForCustomer(item.name) + '|' + (item.rate || 0) + '|' + (item.qty || 0) + '|' + (item.total || 0);
            }).join(';;');

            return [
                type,
                parseFloat(data.payable || 0).toFixed(2),
                parseFloat(data.subtotal || 0).toFixed(2),
                parseFloat(data.paid || 0).toFixed(2),
                parseFloat(data.change || 0).toFixed(2),
                parseFloat(data.due || 0).toFixed(2),
                data.customer_name || '',
                itemsSig
            ].join(':::');
        }

        function renderState(data, source) {
            if (!data) return;

            const isLocal = (source === 'broadcast' || source === 'storage');
            if (isLocal) {
                hasActiveLocalChannel = true;
                lastLocalActivityTime = Date.now();
            }

            // Anti-Flicker Guard: If a local cashier is actively working, ignore remote empty/idle polls!
            if (!isLocal && hasActiveLocalChannel && (Date.now() - lastLocalActivityTime < 25000)) {
                if (data.type === 'idle' || !data.items || data.items.length === 0) {
                    return; // Ignore empty poll from overwriting active local cart
                }
            }

            const type = data.type || 'idle';

            // 1. Idle View
            if (type === 'idle' || !data.items || data.items.length === 0) {
                lastRenderedSignature = 'idle';
                setView('idle');
                return;
            }

            // 2. Bill Completed View
            if (type === 'bill_completed') {
                lastRenderedSignature = 'bill_completed';
                document.getElementById('ty_paid_amount').innerText = '৳ ' + (parseFloat(data.paid || data.payable || 0).toFixed(2));
                document.getElementById('ty_payment_mode').innerText = data.payment_mode || 'Cash';
                setView('thankyou');

                // Play soundbox voice alert on customer display only if standalone remote tablet (prevents duplicate audio when open on same PC)
                if (window.PosSoundbox && !hasActiveLocalChannel) {
                    window.PosSoundbox.announcePayment({
                        amount: parseFloat(data.paid || data.payable || 0),
                        method: data.payment_mode || 'cash'
                    });
                }

                // Reset back to idle after 6 seconds
                setTimeout(() => {
                    if (activeViewMode === 'thankyou') {
                        setView('idle');
                    }
                }, 6000);
                return;
            }

            // 3. Dynamic QR Payment View
            if (type === 'qr_payment') {
                const qrSig = 'qr_' + (data.payable || 0) + '_' + (data.qr_payload || '');
                if (lastRenderedSignature === qrSig) return;
                lastRenderedSignature = qrSig;

                document.getElementById('qr_mfs_name').innerText = data.qr_title || 'Bangla QR / bKash Pay';
                document.getElementById('qr_display_amount').innerText = parseFloat(data.payable || 0).toFixed(2);
                
                const qrWrap = document.getElementById('cfd_qr_code_wrap');
                if (qrWrap) {
                    qrWrap.innerHTML = '';
                    var cfdQrOk = false;
                    if (typeof QRCode !== 'undefined') {
                        try {
                            new QRCode(qrWrap, {
                                text: data.qr_payload || ('PAY:BDT:' + (data.payable || 0)),
                                width: 220,
                                height: 220,
                                colorDark: "#000000",
                                colorLight: "#ffffff",
                                correctLevel: QRCode.CorrectLevel.M
                            });
                            cfdQrOk = true;
                        } catch (e) {
                            console.warn('CFD QRCode render fallback:', e);
                        }
                    }
                    if (!cfdQrOk) {
                        var fallbackImgUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' + encodeURIComponent(data.qr_payload || ('PAY:BDT:' + (data.payable || 0)));
                        qrWrap.innerHTML = '<img src="' + fallbackImgUrl + '" style="width:220px;height:220px;display:block;" alt="QR Code">';
                    }
                }

                setView('qr');
                return;
            }

            // 4. Normal Cart View - Compare signature to eliminate DOM reflow/flicker
            const currentSignature = getCartSignature(data);
            if (currentSignature === lastRenderedSignature) {
                return; // Exactly identical data: zero DOM mutations!
            }
            lastRenderedSignature = currentSignature;

            setView('cart');

            // Render Scanned Items Table
            const tbody = document.getElementById('cart_tbody');
            tbody.innerHTML = '';

            data.items.forEach((item, idx) => {
                const cleanName = sanitizeForCustomer(item.name) || 'Product';
                const cleanVariation = sanitizeForCustomer(item.variation);

                const tr = document.createElement('tr');
                tr.className = 'cart-row';

                const imgHtml = item.image 
                    ? `<img src="${item.image}" class="product-thumb" alt="Product">`
                    : `<div class="product-thumb"><i class="fa fa-box"></i></div>`;

                tr.innerHTML = `
                    <td>
                        <div class="product-meta-wrap">
                            ${imgHtml}
                            <div class="product-desc">
                                <span class="product-name">${cleanName}</span>
                                ${cleanVariation ? `<span class="product-variation">${cleanVariation}</span>` : ''}
                            </div>
                        </div>
                    </td>
                    <td class="text-right product-rate">৳ ${parseFloat(item.rate || 0).toFixed(2)}</td>
                    <td class="text-center"><span class="product-qty-badge">${item.qty}</span></td>
                    <td class="text-right product-total">৳ ${parseFloat(item.total || 0).toFixed(2)}</td>
                `;
                tbody.appendChild(tr);
            });

            // Counters & Ledger
            document.getElementById('cart_total_items').innerText = (data.items.length) + ' Items';
            document.getElementById('cust_display_name').innerText = data.customer_name || 'Unknown Customer';
            document.getElementById('summary_subtotal').innerText = parseFloat(data.subtotal || 0).toFixed(2);
            document.getElementById('summary_payable').innerText = parseFloat(data.payable || 0).toFixed(2);

            // Discount Row
            const discount = parseFloat(data.discount || 0);
            const discountRow = document.getElementById('row_discount');
            if (discount > 0) {
                document.getElementById('summary_discount').innerText = discount.toFixed(2);
                discountRow.style.display = 'flex';
            } else {
                discountRow.style.display = 'none';
            }

            // Delivery Row
            const delivery = parseFloat(data.delivery || 0);
            const deliveryRow = document.getElementById('row_delivery');
            if (delivery > 0) {
                document.getElementById('summary_delivery').innerText = delivery.toFixed(2);
                deliveryRow.style.display = 'flex';
            } else {
                deliveryRow.style.display = 'none';
            }

            // Tender Status (Change & Due)
            const paid = parseFloat(data.paid || 0);
            const tenderRow = document.getElementById('row_tender_status');
            if (paid > 0) {
                document.getElementById('summary_change').innerText = parseFloat(data.change || 0).toFixed(2);
                document.getElementById('summary_due').innerText = parseFloat(data.due || 0).toFixed(2);
                tenderRow.style.display = 'grid';
            } else {
                tenderRow.style.display = 'none';
            }
        }

        // 1. Level 1: BroadcastChannel Listener (Instant zero-latency sync)
        if (cfdChannel) {
            cfdChannel.onmessage = function (event) {
                if (event.data) {
                    renderState(event.data, 'broadcast');
                }
            };
        }

        // 2. Storage event listener (Fallback for browsers sharing localStorage)
        window.addEventListener('storage', function (e) {
            if (e.key === 'pos_cfd_live_state' && e.newValue) {
                try {
                    renderState(JSON.parse(e.newValue), 'storage');
                } catch (err) {}
            }
        });

        // 3. Level 2: Polling for remote Wi-Fi tablets (Every 1.5s)
        function pollRemoteState() {
            fetch("{{ route('pos.customer-display.state') }}?terminal=" + encodeURIComponent(terminalId) + "&branch_id=" + encodeURIComponent(branchId))
                .then(res => res.json())
                .then(data => {
                    if (data && data.success && data.data) {
                        renderState(data.data, 'poll');
                    }
                })
                .catch(err => console.debug('CFD Poll quiet:', err));
        }

        setInterval(pollRemoteState, 1500);

        // Check on initial load
        const storedInit = localStorage.getItem('pos_cfd_live_state');
        if (storedInit) {
            try {
                renderState(JSON.parse(storedInit), 'storage');
            } catch(e) {}
        } else {
            pollRemoteState();
        }

        // Fullscreen toggle
        function toggleFullScreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {});
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        }
    </script>
</body>
</html>