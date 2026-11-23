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
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --bg-main: #090d16;
            --bg-card: #111827;
            --bg-card-sub: #1f2937;
            --border-color: #374151;
            --text-main: #f9fafb;
            --text-muted: #9ca3af;
            --primary: #3b82f6;
            --success: #10b981;
            --accent: #f59e0b;
            --danger: #ef4444;
            --led-bg: #030712;
            --led-text: #22c55e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Hind Siliguri', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            height: 100vh;
            width: 100vw;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            user-select: none;
        }

        /* ── HEADER STRIP ── */
        .cfd-header {
            height: 65px;
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
            border-bottom: 2px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-logo {
            height: 40px;
            width: auto;
            max-width: 120px;
            object-fit: contain;
            border-radius: 6px;
        }

        .header-brand-fallback {
            width: 40px;
            height: 40px;
            background: #2563eb;
            color: #fff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
        }

        .brand-text h1 {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #ffffff;
            line-height: 1.2;
        }

        .brand-text span {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .header-clock {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 14px;
            font-weight: 700;
            color: #e5e7eb;
        }

        .header-tools {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cfd-badge {
            background: rgba(59, 130, 246, 0.15);
            border: 1px solid #3b82f6;
            color: #60a5fa;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 6px;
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
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-muted);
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
            color: #fff;
            border-color: #6b7280;
        }

        /* ── MAIN WORKSPACE ── */
        .cfd-workspace {
            flex: 1 1 auto;
            position: relative;
            overflow: hidden;
            height: calc(100vh - 65px);
        }

        /* ── 1. IDLE / WELCOME VIEW ── */
        .view-idle {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 40px;
            text-align: center;
            background: radial-gradient(circle at center, #1e293b 0%, #090d16 80%);
        }

        .idle-hero-icon {
            font-size: 64px;
            color: #3b82f6;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .idle-title {
            font-size: 38px;
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .idle-subtitle {
            font-size: 18px;
            color: var(--text-muted);
            max-width: 600px;
            margin-bottom: 35px;
            line-height: 1.5;
        }

        .idle-features-row {
            display: flex;
            gap: 20px;
            max-width: 900px;
            width: 100%;
        }

        .idle-card {
            flex: 1;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }
        .idle-card:hover {
            transform: translateY(-4px);
            border-color: #3b82f6;
        }

        .idle-card-icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .idle-card-icon.blue { color: #60a5fa; }
        .idle-card-icon.green { color: #34d399; }
        .idle-card-icon.pink { color: #f472b6; }

        .idle-card h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #fff;
        }

        .idle-card p {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        /* ── 2. ACTIVE CART VIEW ── */
        .view-cart {
            display: none;
            height: 100%;
            width: 100%;
            grid-template-columns: 1fr 400px;
        }

        @media (min-width: 1440px) {
            .view-cart {
                grid-template-columns: 1fr 460px;
            }
        }

        /* Left: Scanned Items Table */
        .cart-items-section {
            display: flex;
            flex-direction: column;
            border-right: 2px solid var(--border-color);
            background: var(--bg-card);
            height: 100%;
            overflow: hidden;
        }

        .cart-header-strip {
            padding: 14px 24px;
            background: #1e293b;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header-strip h2 {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cart-item-count-badge {
            background: #2563eb;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 12px;
        }

        .cart-table-wrap {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 8px 16px;
        }

        .cart-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .cart-table th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .cart-table th.text-right { text-align: right; }
        .cart-table th.text-center { text-align: center; }

        .cart-row {
            background: #1f2937;
            border-radius: 8px;
            transition: all 0.25s ease;
        }

        .cart-row td {
            padding: 12px 14px;
            vertical-align: middle;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(0, 0, 0, 0.3);
        }

        .cart-row td:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }
        .cart-row td:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .cart-row.new-item-flash {
            animation: highlightFlash 1.5s ease-out;
        }

        @keyframes highlightFlash {
            0% { background: #065f46; transform: scale(1.01); }
            100% { background: #1f2937; transform: scale(1); }
        }

        .product-meta-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-thumb {
            width: 44px;
            height: 44px;
            border-radius: 6px;
            object-fit: cover;
            background: #374151;
            border: 1px solid #4b5563;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #9ca3af;
        }

        .product-desc {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .product-name {
            font-size: 14px;
            font-weight: 700;
            color: #f3f4f6;
            line-height: 1.25;
        }

        .product-variation {
            font-size: 11px;
            font-weight: 600;
            color: #93c5fd;
        }

        .product-qty-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #1e3a8a;
            border: 1px solid #3b82f6;
            color: #93c5fd;
            font-size: 14px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 6px;
            min-width: 38px;
        }

        .product-rate, .product-total {
            font-size: 15px;
            font-weight: 700;
            font-family: monospace, sans-serif;
        }

        .product-total {
            color: #34d399;
            font-weight: 800;
            font-size: 16px;
        }

        /* Right: Financial Ledger & Payment Hub */
        .cart-summary-section {
            background: #0d131f;
            display: flex;
            flex-direction: column;
            padding: 24px;
            height: 100%;
            justify-content: space-between;
        }

        .customer-pill {
            background: #1e293b;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .customer-pill i {
            font-size: 18px;
            color: #60a5fa;
        }

        .customer-pill .cust-title {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 700;
        }

        .customer-pill .cust-name {
            font-size: 14px;
            font-weight: 800;
            color: #ffffff;
        }

        /* Ledger Row */
        .ledger-box {
            background: #111827;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }

        .ledger-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: #d1d5db;
        }

        .ledger-row.discount-row { color: #f87171; }
        .ledger-row.delivery-row { color: #60a5fa; }

        .ledger-val {
            font-weight: 700;
            font-family: monospace, sans-serif;
            font-size: 15px;
        }

        /* Grand Total LED Box */
        .grand-total-led-card {
            background: linear-gradient(135deg, #022c22 0%, #064e3b 100%);
            border: 2px solid #059669;
            border-radius: 12px;
            padding: 18px 20px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.25);
            margin-bottom: 20px;
        }

        .led-title {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #a7f3d0;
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
            font-size: 44px;
            font-weight: 900;
            color: #ffffff;
            line-height: 1;
            letter-spacing: -1px;
            text-shadow: 0 0 15px rgba(52, 211, 153, 0.4);
        }

        /* Change & Due Boxes */
        .twin-status-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .status-box {
            background: #111827;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 12px;
            text-align: center;
        }

        .status-box.change-box {
            background: rgba(16, 185, 129, 0.1);
            border-color: #059669;
        }

        .status-box.due-box {
            background: rgba(239, 68, 68, 0.1);
            border-color: #dc2626;
        }

        .status-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .status-box.change-box .status-label { color: #34d399; }
        .status-box.due-box .status-label { color: #f87171; }

        .status-val {
            font-size: 18px;
            font-weight: 800;
            font-family: monospace, sans-serif;
            color: #fff;
        }

        /* Accepted Payment Logos */
        .accepted-methods-wrap {
            margin-top: auto;
            text-align: center;
            padding-top: 10px;
            border-top: 1px solid var(--border-color);
        }

        .methods-title {
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .methods-strip {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .method-icon {
            height: 24px;
            max-width: 45px;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.4));
        }

        /* ── 3. DYNAMIC QR PAYMENT MODE ── */
        .view-qr-pay {
            display: none;
            height: 100%;
            width: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: radial-gradient(circle at center, #1e1b4b 0%, #090d16 85%);
            text-align: center;
        }

        .qr-card-container {
            background: #111827;
            border: 2px solid #6366f1;
            border-radius: 16px;
            padding: 32px 40px;
            max-width: 480px;
            width: 100%;
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.25);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .qr-mfs-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #1e1b4b;
            border: 1px solid #4f46e5;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            color: #a5b4fc;
            margin-bottom: 16px;
        }

        .qr-canvas-wrap {
            background: #ffffff;
            padding: 16px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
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
            background: #022c22;
            border: 1px solid #059669;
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
            font-size: 14px;
            color: #d1d5db;
            line-height: 1.5;
            margin-bottom: 8px;
        }

        .qr-instruction-bn {
            font-size: 15px;
            font-weight: 700;
            color: #fbbf24;
        }

        /* ── 4. THANK YOU / BILL SUCCESS VIEW ── */
        .view-thankyou {
            display: none;
            height: 100%;
            width: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: radial-gradient(circle at center, #064e3b 0%, #090d16 80%);
            text-align: center;
        }

        .success-checkmark {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 0 35px rgba(16, 185, 129, 0.6);
            animation: bounceIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            60% { transform: scale(1.15); opacity: 1; }
            100% { transform: scale(1); }
        }

        .thankyou-title {
            font-size: 36px;
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .thankyou-subtitle {
            font-size: 20px;
            font-weight: 700;
            color: #34d399;
            margin-bottom: 20px;
        }

        .thankyou-receipt-card {
            background: #111827;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px 28px;
            display: flex;
            gap: 24px;
            margin-bottom: 20px;
        }

        .receipt-pill {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .receipt-pill span:first-child {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 700;
        }
        .receipt-pill span:last-child {
            font-size: 16px;
            color: #ffffff;
            font-weight: 800;
            font-family: monospace, sans-serif;
        }
    </style>
</head>
<body>

    <!-- ── TOP HEADER STRIP ── -->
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
            <span id="live_time" style="color: #60a5fa;"><i class="fa-regular fa-clock mr-1"></i> --:--:--</span>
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
                    <div class="idle-card-icon pink"><i class="fa-solid fa-receipt"></i></div>
                    <h3>{{ __('ডিজিটাল ইনভয়েস') }}</h3>
                    <p>{{ __('প্রতিটি ক্রয়ে পাবেন নির্ভুল ডিজিটাল কম্পিউটারাইজড বিল ও ওয়্যারেন্টি সুবিধা।') }}</p>
                </div>
            </div>
        </section>

        <!-- 2. ACTIVE CART VIEW (Items Added) -->
        <section id="view-cart" class="view-cart">
            <!-- Left: Scanned Items Table -->
            <div class="cart-items-section">
                <div class="cart-header-strip">
                    <h2><i class="fa-solid fa-cart-shopping text-primary"></i> {{ __('Your Items') }} (আপনার পণ্যসমূহ)</h2>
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

            <!-- Right: Financial Summary & LED Total -->
            <div class="cart-summary-section">
                <div>
                    <div class="customer-pill">
                        <i class="fa-solid fa-user-check"></i>
                        <div>
                            <div class="cust-title">{{ __('Customer') }}</div>
                            <div class="cust-name" id="cust_display_name">{{ __('Walk-in Customer') }}</div>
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
            document.getElementById('live_date').innerHTML = '<i class="fa-regular fa-calendar mr-1"></i> ' + dateStr;
            document.getElementById('live_time').innerHTML = '<i class="fa-regular fa-clock mr-1"></i> ' + timeStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Switch Display Views
        function setView(mode) {
            document.getElementById('view-idle').style.display = (mode === 'idle') ? 'flex' : 'none';
            document.getElementById('view-cart').style.display = (mode === 'cart') ? 'grid' : 'none';
            document.getElementById('view-qr-pay').style.display = (mode === 'qr') ? 'flex' : 'none';
            document.getElementById('view-thankyou').style.display = (mode === 'thankyou') ? 'flex' : 'none';
        }

        // Handle State Updates
        let lastPayloadStr = '';

        function renderState(data) {
            if (!data) return;
            const currentStr = JSON.stringify(data);
            if (currentStr === lastPayloadStr) return;
            lastPayloadStr = currentStr;

            const type = data.type || 'idle';

            if (type === 'idle' || !data.items || data.items.length === 0) {
                setView('idle');
                return;
            }

            if (type === 'bill_completed') {
                document.getElementById('ty_paid_amount').innerText = '৳ ' + (parseFloat(data.paid || data.payable || 0).toFixed(2));
                document.getElementById('ty_payment_mode').innerText = data.payment_mode || 'Cash';
                setView('thankyou');

                // Play soundbox voice on customer screen
                if (window.PosSoundbox) {
                    window.PosSoundbox.announcePayment({
                        amount: parseFloat(data.paid || data.payable || 0),
                        method: data.payment_mode || 'cash'
                    });
                }

                // Reset back to idle after 6 seconds
                setTimeout(() => {
                    setView('idle');
                }, 6000);
                return;
            }

            if (type === 'qr_payment') {
                document.getElementById('qr_mfs_name').innerText = data.qr_title || 'Bangla QR / bKash Pay';
                document.getElementById('qr_display_amount').innerText = parseFloat(data.payable || 0).toFixed(2);
                
                // Render QR code
                const qrWrap = document.getElementById('cfd_qr_code_wrap');
                qrWrap.innerHTML = '';
                new QRCode(qrWrap, {
                    text: data.qr_payload || ('PAY:BDT:' + (data.payable || 0)),
                    width: 220,
                    height: 220,
                    colorDark: "#000000",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });

                setView('qr');
                return;
            }

            // Normal Cart View
            setView('cart');

            // Render Items Table
            const tbody = document.getElementById('cart_tbody');
            tbody.innerHTML = '';

            data.items.forEach((item, idx) => {
                const tr = document.createElement('tr');
                tr.className = 'cart-row' + (item.is_new ? ' new-item-flash' : '');

                const imgHtml = item.image 
                    ? `<img src="${item.image}" class="product-thumb" alt="Product">`
                    : `<div class="product-thumb"><i class="fa fa-box"></i></div>`;

                tr.innerHTML = `
                    <td>
                        <div class="product-meta-wrap">
                            ${imgHtml}
                            <div class="product-desc">
                                <span class="product-name">${item.name}</span>
                                ${item.variation ? `<span class="product-variation">${item.variation}</span>` : ''}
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
            document.getElementById('cust_display_name').innerText = data.customer_name || 'Walk-in Customer';
            document.getElementById('summary_subtotal').innerText = parseFloat(data.subtotal || 0).toFixed(2);
            document.getElementById('summary_payable').innerText = parseFloat(data.payable || 0).toFixed(2);

            // Discount
            const discount = parseFloat(data.discount || 0);
            const discountRow = document.getElementById('row_discount');
            if (discount > 0) {
                document.getElementById('summary_discount').innerText = discount.toFixed(2);
                discountRow.style.display = 'flex';
            } else {
                discountRow.style.display = 'none';
            }

            // Delivery
            const delivery = parseFloat(data.delivery || 0);
            const deliveryRow = document.getElementById('row_delivery');
            if (delivery > 0) {
                document.getElementById('summary_delivery').innerText = delivery.toFixed(2);
                deliveryRow.style.display = 'flex';
            } else {
                deliveryRow.style.display = 'none';
            }

            // Tender status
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

        // 1. Level 1: BroadcastChannel Listener (Instant zero-latency dual screen on same machine)
        if (cfdChannel) {
            cfdChannel.onmessage = function (event) {
                if (event.data) {
                    renderState(event.data);
                }
            };
        }

        // 2. Storage event listener (fallback for browsers where BroadcastChannel is shared via localStorage)
        window.addEventListener('storage', function (e) {
            if (e.key === 'pos_cfd_live_state' && e.newValue) {
                try {
                    renderState(JSON.parse(e.newValue));
                } catch (err) {}
            }
        });

        // 3. Level 2: Polling for remote Wi-Fi tablets
        function pollRemoteState() {
            fetch("{{ route('pos.customer-display.state') }}?terminal=" + encodeURIComponent(terminalId) + "&branch_id=" + encodeURIComponent(branchId))
                .then(res => res.json())
                .then(data => {
                    if (data && data.success && data.data) {
                        renderState(data.data);
                    }
                })
                .catch(err => console.debug('CFD Poll quiet:', err));
        }

        setInterval(pollRemoteState, 1500);

        // Check on initial load
        const storedInit = localStorage.getItem('pos_cfd_live_state');
        if (storedInit) {
            try {
                renderState(JSON.parse(storedInit));
            } catch(e) {}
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
