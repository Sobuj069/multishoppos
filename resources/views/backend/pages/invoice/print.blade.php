@extends('backend.layouts.master')
@section('page-title', 'Invoice Print')
@push('css')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Hind+Siliguri:wght@400;600;700&display=swap');

        .invoice-contentbar {
            margin: 30px auto;
            padding: 10px;
            max-width: 850px;
            font-family: 'Roboto', 'Hind Siliguri', Arial, sans-serif;
            color: #111827;
            font-size: 13px;
            line-height: 1.4;
        }

        .invoice-wrapper {
            background: #ffffff;
            padding: 30px 35px;
            border: 1px solid #d1d5db;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            position: relative;
            box-sizing: border-box;
        }

        /* ── HEADER ── */
        .rokomari-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1.5px solid #111827;
        }

        .header-brand-group {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
        }

        .header-logo-container {
            max-width: 140px;
            display: flex;
            align-items: center;
        }

        .header-logo-container img {
            max-height: 55px;
            max-width: 135px;
            object-fit: contain;
        }

        .header-brand-name-text {
            font-size: 22px;
            font-weight: 900;
            color: #0f172a;
            margin: 0;
            line-height: 1.1;
        }

        .header-divider-line {
            width: 1px;
            height: 45px;
            background: #cbd5e1;
            margin: 0 5px;
        }

        .header-company-address {
            font-size: 12px;
            color: #374151;
            line-height: 1.4;
            max-width: 400px;
        }

        .header-company-address a {
            color: #111827;
            text-decoration: none;
        }

        .header-invoice-tag-box {
            text-align: right;
            flex-shrink: 0;
        }

        .header-invoice-small-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .header-invoice-id-number {
            font-size: 17px;
            font-weight: 900;
            color: #000000;
            font-family: 'Roboto', monospace;
            letter-spacing: -0.3px;
        }

        /* ── 2-COLUMN ORDER & DELIVERY INFO ── */
        .order-meta-grid {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 25px;
            margin-top: 15px;
            margin-bottom: 15px;
            font-size: 12.5px;
        }

        .meta-column-title {
            font-size: 13.5px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .meta-line {
            margin-bottom: 4px;
            color: #4b5563;
            line-height: 1.4;
        }

        .meta-line strong {
            color: #111827;
            font-weight: 700;
        }

        .meta-line-hero-id {
            font-weight: 800;
            color: #000000;
            font-size: 13.5px;
        }

        /* ── PRODUCTS TABLE ── */
        .rokomari-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-top: 10px;
            border: 1px solid #d1d5db;
        }

        .rokomari-table thead th {
            background-color: #0f172a !important;
            color: #ffffff !important;
            font-weight: 800;
            padding: 7px 10px;
            border: 1px solid #0f172a;
            text-align: center;
            font-size: 12px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .rokomari-table tbody td {
            padding: 6px 10px;
            border: 1px solid #d1d5db;
            color: #111827;
            vertical-align: middle;
        }

        .rokomari-table tbody tr:hover {
            background-color: #fafafa;
        }

        .product-name-cell {
            text-align: left;
            font-size: 12.5px;
            line-height: 1.35;
        }

        .product-name-title {
            font-weight: 600;
            color: #000000;
        }

        .item-badge-detail {
            font-size: 10.5px;
            color: #4b5563;
            display: inline-block;
            margin-top: 2px;
        }

        /* ── FINANCIAL SUMMARY TABLE ── */
        .totals-summary-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 8px;
        }

        .rokomari-totals-table {
            width: 320px;
            border-collapse: collapse;
            font-size: 12.5px;
            border: 1px solid #d1d5db;
        }

        .rokomari-totals-table td {
            padding: 5px 12px;
            border: 1px solid #d1d5db;
            vertical-align: middle;
        }

        .rokomari-totals-table td:first-child {
            text-align: left;
            font-weight: 500;
            color: #374151;
            width: 55%;
        }

        .rokomari-totals-table td:last-child {
            text-align: right;
            font-weight: 700;
            color: #000000;
            font-family: monospace;
            font-size: 13px;
            width: 45%;
        }

        .rokomari-totals-table tr.payable-highlight-row td {
            background-color: #e2e8f0 !important;
            font-weight: 900 !important;
            color: #0f172a !important;
            font-size: 13.5px !important;
            border: 1px solid #94a3b8 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* ── FOOTER & DISCLAIMER ── */
        .rokomari-footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            font-size: 11.5px;
            color: #374151;
            line-height: 1.5;
        }

        .care-contact-text {
            font-size: 11px;
            font-weight: 700;
            color: #1f2937;
            text-transform: uppercase;
        }

        .thank-you-text {
            font-size: 12.5px;
            font-weight: 700;
            color: #000000;
            margin-top: 4px;
        }

        .inv-signatures-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 40px;
            padding-top: 10px;
        }

        .signature-block {
            text-align: center;
            width: 180px;
        }

        .signature-line {
            border-top: 1.5px solid #111827;
            margin-bottom: 5px;
        }

        .signature-label {
            font-size: 11.5px;
            font-weight: 700;
            color: #374151;
            text-transform: uppercase;
        }

        .print-btn-floating {
            display: block;
            margin: 20px auto;
            max-width: 200px;
            font-weight: 700;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* ── PRINT MEDIA (ENFORCES 1:1 SCREEN APPEARANCE ON A4) ── */
        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm 10mm;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
                box-sizing: border-box !important;
            }

            html, body {
                background: #ffffff !important;
                color: #111827 !important;
                font-family: 'Roboto', 'Hind Siliguri', Arial, sans-serif !important;
                font-size: 12px !important;
                line-height: 1.4 !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                min-height: 0 !important;
            }

            .print_hidden, 
            .print-btn-floating, 
            .app-sidebar, 
            .modern-sidebar, 
            #modernSidebar, 
            .sidebar-overlay, 
            .app-topbar, 
            header, 
            .footer, 
            .preloader,
            #invoice_topbar,
            .alert,
            .modal,
            .chatbot-container,
            .calculator-modal {
                display: none !important;
            }

            #containerbar, 
            .main-container, 
            .rightbar, 
            .flex-grow, 
            .contentbar, 
            .container-fluid, 
            .row, 
            .col-12 {
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: 0 !important;
                background: #ffffff !important;
                box-shadow: none !important;
            }

            .invoice-contentbar {
                margin: 0 auto !important;
                padding: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }

            .invoice-wrapper {
                background: #ffffff !important;
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 auto !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            /* ── HEADER LAYOUT (ALWAYS ROW, NEVER WRAP) ── */
            .rokomari-header {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
                padding-bottom: 12px !important;
                border-bottom: 2px solid #0f172a !important;
                width: 100% !important;
            }

            .header-brand-group {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                gap: 15px !important;
                flex: 1 !important;
            }

            .header-logo-container {
                max-width: 140px !important;
                display: flex !important;
                align-items: center !important;
            }

            .header-logo-container img {
                max-height: 55px !important;
                max-width: 135px !important;
                object-fit: contain !important;
            }

            .header-brand-name-text {
                font-size: 20px !important;
                font-weight: 900 !important;
                color: #0f172a !important;
                margin: 0 !important;
            }

            .header-divider-line {
                display: block !important;
                width: 1px !important;
                height: 45px !important;
                background: #cbd5e1 !important;
                margin: 0 8px !important;
            }

            .header-company-address {
                font-size: 11.5px !important;
                color: #1f2937 !important;
                line-height: 1.35 !important;
                max-width: 420px !important;
            }

            .header-invoice-tag-box {
                display: block !important;
                text-align: right !important;
                flex-shrink: 0 !important;
                margin-left: auto !important;
            }

            .header-invoice-small-label {
                font-size: 12px !important;
                color: #4b5563 !important;
                font-weight: 600 !important;
                text-transform: uppercase !important;
                margin-bottom: 2px !important;
            }

            .header-invoice-id-number {
                font-size: 17px !important;
                font-weight: 900 !important;
                color: #0f172a !important;
                font-family: 'Roboto', monospace !important;
                letter-spacing: -0.3px !important;
            }

            /* ── 2-COLUMN ORDER & DELIVERY INFO (SIDE-BY-SIDE) ── */
            .order-meta-grid {
                display: grid !important;
                grid-template-columns: 1.1fr 1fr !important;
                gap: 25px !important;
                margin-top: 15px !important;
                margin-bottom: 15px !important;
                font-size: 12px !important;
                width: 100% !important;
            }

            .meta-column-title {
                font-size: 13px !important;
                font-weight: 800 !important;
                color: #0f172a !important;
                margin-bottom: 6px !important;
            }

            .meta-line {
                margin-bottom: 3px !important;
                color: #374151 !important;
                line-height: 1.35 !important;
            }

            .meta-line strong {
                color: #0f172a !important;
                font-weight: 700 !important;
            }

            .meta-line-hero-id {
                font-weight: 900 !important;
                color: #0f172a !important;
                font-size: 13px !important;
            }

            /* ── PRODUCTS TABLE (DARK NAVY HEADER & EXACT PRINT ADJUST) ── */
            .rokomari-table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 11.5px !important;
                margin-top: 10px !important;
                border: 1px solid #cbd5e1 !important;
            }

            .rokomari-table thead th {
                background-color: #0f172a !important;
                color: #ffffff !important;
                font-weight: 800 !important;
                padding: 7px 10px !important;
                border: 1px solid #0f172a !important;
                text-align: center !important;
                font-size: 11.5px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .rokomari-table tbody td {
                padding: 6px 10px !important;
                border: 1px solid #cbd5e1 !important;
                color: #111827 !important;
                vertical-align: middle !important;
            }

            .rokomari-table tbody tr {
                background-color: #ffffff !important;
            }

            .product-name-cell {
                text-align: left !important;
            }

            .product-name-title {
                font-weight: 700 !important;
                color: #0f172a !important;
            }

            /* ── TOTALS TABLE ── */
            .totals-summary-container {
                display: flex !important;
                justify-content: flex-end !important;
                margin-top: 8px !important;
                width: 100% !important;
            }

            .rokomari-totals-table {
                width: 320px !important;
                border-collapse: collapse !important;
                font-size: 12px !important;
                border: 1px solid #cbd5e1 !important;
            }

            .rokomari-totals-table td {
                padding: 5px 10px !important;
                border: 1px solid #cbd5e1 !important;
            }

            .rokomari-totals-table tr.payable-highlight-row td {
                background-color: #e2e8f0 !important;
                color: #0f172a !important;
                font-weight: 800 !important;
                font-size: 12.5px !important;
                border: 1px solid #94a3b8 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* ── FOOTER & DISCLAIMER ── */
            .rokomari-footer {
                margin-top: 18px !important;
                padding-top: 8px !important;
                border-top: 1px solid #cbd5e1 !important;
                font-size: 11px !important;
                color: #4b5563 !important;
                line-height: 1.4 !important;
            }

            .care-contact-text {
                font-size: 10.5px !important;
                font-weight: 700 !important;
                color: #1f2937 !important;
            }

            .thank-you-text {
                font-size: 12px !important;
                font-weight: 800 !important;
                color: #0f172a !important;
                margin-top: 3px !important;
            }

            /* ── SIGNATURES (SIDE-BY-SIDE 3 COLS) ── */
            .inv-signatures-section {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: flex-end !important;
                margin-top: 35px !important;
                padding-top: 5px !important;
                width: 100% !important;
            }

            .signature-block {
                text-align: center !important;
                width: 180px !important;
            }

            .signature-line {
                border-top: 1.5px solid #0f172a !important;
                margin-bottom: 4px !important;
            }

            .signature-label {
                font-size: 11px !important;
                font-weight: 700 !important;
                color: #1f2937 !important;
                text-transform: uppercase !important;
            }
        }

        /* ── MOBILE SCREENS ONLY (NEVER IN PRINT) ── */
        @media screen and (max-width: 768px) {
            .invoice-wrapper { padding: 15px !important; }
            .rokomari-header { flex-direction: column !important; align-items: flex-start !important; gap: 10px; }
            .header-invoice-tag-box { text-align: left !important; }
            .order-meta-grid { grid-template-columns: 1fr !important; gap: 12px; }
            .totals-summary-container { justify-content: stretch !important; }
            .rokomari-totals-table { width: 100% !important; }
            .inv-signatures-section { flex-direction: column !important; align-items: center !important; gap: 25px !important; }
        }
    </style>
@endpush

@section('invoice')
    @if(empty($invoice))
        <div class="container mt-5">
            <div class="alert alert-danger text-center">
                <h4>{{ __('Invoice not found or invalid.') }}</h4>
            </div>
        </div>
    @else
    @php
        /* ── Branch info ── */
        $branch = null;
        if (get_setting('inv_details') == 'branch') {
            $branch = App\Models\Branch::where('id', $invoice->branch_id)->first();
        }
        $shopName    = $branch ? $branch->shop_name    : (get_setting('com_name')    ?: config('app.name', 'POS'));
        $shopAddress = $branch ? $branch->address      : (get_setting('com_address') ?: '');
        $shopPhone   = $branch ? $branch->phone        : (get_setting('com_phone')   ?: '');
        $shopEmail   = $branch ? $branch->email        : (get_setting('com_email')   ?: 'admin@'.strtolower(str_replace(' ', '', $shopName)).'.com');
        $shopLogo    = ($branch && !empty($branch->logo)) ? asset('uploads/logo/'.$branch->logo) : (!empty(get_setting('system_logo')) ? url('uploads/logo/'.get_setting('system_logo')) : url('backend/images/no_images.png'));

        $currency = 'Tk.';

        /* ── Payments List ── */
        $invoicePayments = \App\Models\BankTransaction::where('invoice_id', $invoice->id)->with('bank_account')->orderBy('date', 'asc')->get();
        $payMethodName = $invoicePayments->first()?->bank_account?->bank_name ?? 'Cash';
        if ((float)$invoice->total_due <= 0) {
            $paymentStatusText = $payMethodName . ':Paid';
        } elseif ((float)$invoice->total_paid > 0) {
            $paymentStatusText = $payMethodName . ':Partial Paid';
        } else {
            $paymentStatusText = 'COD:Not Paid';
        }

        /* ── Group Items ── */
        $groupedItems = $invoice->invoiceItems->groupBy(function($item) {
            return $item->product_id . '_' . ($item->product_variation_id ?? 0);
        });

        $regularItems = [];
        $serviceItems = [];
        $hasProductDiscount = false;

        foreach ($groupedItems as $group) {
            $item = $group->first();
            $comb_main = $group->sum('actual_main');
            $comb_sub = $group->sum('actual_sub');
            $comb_subtotal = $group->sum('subtotal');
            
            $displayItem = clone $item;
            $displayItem->main_qty = $comb_main;
            $displayItem->actual_main = $comb_main;
            $displayItem->sub_qty = $comb_sub;
            $displayItem->actual_sub = $comb_sub;
            $displayItem->subtotal = $comb_subtotal;

            if (!empty($item->product_discount) && ((float)$item->product_discount > 0 || str_contains($item->product_discount, '%'))) {
                $hasProductDiscount = true;
            }
            if ($item->product?->is_service == 1) {
                $serviceItems[] = $displayItem;
            } else {
                $regularItems[] = $displayItem;
            }
        }
        $allItems = array_merge($regularItems, $serviceItems);
        $totalItemCount = count($allItems);
        $sl = 1;
    @endphp

    <div class="invoice-contentbar">
        @include('backend.pages.invoice.partials.print-format-switcher', ['activeDesign' => 'a4'])
        <div class="row justify-content-center">
            <div class="col-12">
                @php
                    $isSsl = is_ssl_enabled_for_branch($invoice->branch_id);
                    $checkoutUrl = route('payment.sslcommerz.checkout', $invoice->unique_id ?: $invoice->id);
                    $digitalReceiptUrl = route('receipt.digital', $invoice->unique_id ?: ($invoice->invoice_no ?: $invoice->id));
                    $targetQrUrl = $isSsl ? $checkoutUrl : $digitalReceiptUrl;
                    $dueAmount = (float) $invoice->total_due;
                    $payableAmount = $dueAmount > 0 ? $dueAmount : (float)$invoice->total_amount;
                @endphp

                @if($isSsl && $dueAmount > 0)
                <!-- SCREEN ONLY: Counter Scan & Pay Display -->
                <div class="card shadow border-0 mb-3 print_hidden" style="max-width: 800px; margin: 0 auto; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; border-radius: 12px; overflow: hidden;">
                    <div class="card-body p-3 text-center">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge badge-warning font-weight-bold px-2 py-1" style="font-size: 11.5px; border-radius: 6px;">
                                <i class="feather icon-maximize-2 mr-1"></i> {{ __('COUNTER SCAN & PAY') }}
                            </span>
                            <span class="badge badge-light text-dark font-weight-bold px-2 py-1" style="font-size: 11.5px; border-radius: 6px;">
                                {{ $invoice->invoice_no }}
                            </span>
                        </div>
                        <div class="font-weight-bold text-warning" style="font-size: 26px; line-height: 1.2;">
                            {{ __('Payable Due: ৳') }}{{ number_format($dueAmount, 2) }}
                        </div>
                        <div class="d-inline-block bg-white p-2 rounded shadow-sm my-2" style="border: 3px solid #e2136e;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($targetQrUrl) }}" 
                                 alt="Scan to Pay QR" style="width: 150px; height: 150px; display: block; margin: 0 auto;" />
                            <div class="font-weight-bold text-uppercase mt-1" style="font-size: 10px; color: #e2136e;">bKash • Nagad • Rocket • Cards</div>
                        </div>
                        <div class="text-warning font-weight-bold mt-1 mb-0" style="font-size: 12.5px;">
                            <i class="feather icon-camera mr-1"></i> {{ __('ফোনের ক্যামেরা (Phone Camera) দিয়ে স্ক্যান করুন') }}
                        </div>
                        <div class="text-light small mb-2" style="font-size: 10.5px; opacity: 0.9;">
                            {{ __('(বিকাশ অ্যাপ দিয়ে নয় — ফোনের সাধারণ ক্যামেরা বা Google Lens দিয়ে স্ক্যান করলেই বিকাশ পেমেন্ট পেজ আসবে)') }}
                        </div>
                        <div class="d-flex justify-content-center" style="gap: 6px; flex-wrap: wrap;">
                            <a href="{{ $targetQrUrl }}" target="_blank" class="btn btn-sm text-white font-weight-bold px-3" style="background: #e2136e; border-radius: 6px;">
                                <i class="feather icon-external-link mr-1"></i> {{ __('Open Checkout') }}
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-light font-weight-bold px-3" style="border-radius: 6px;"
                                    onclick="navigator.clipboard.writeText('{{ $targetQrUrl }}'); alert('{{ __('Payment Link copied!') }}');">
                                <i class="feather icon-copy mr-1"></i> {{ __('Copy Pay Link') }}
                            </button>
                            <a href="{{ route('invoice.create') }}" class="btn btn-sm btn-success font-weight-bold px-3" style="border-radius: 6px;">
                                <i class="feather icon-plus mr-1"></i> {{ __('New Sale (POS)') }}
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <div id="print-area" class="invoice-wrapper">

                    {{-- ══ ROKOMARI STYLE HEADER ══ --}}
                    <div class="rokomari-header">
                        <div class="header-brand-group">
                            <div class="header-logo-container">
                                @if (get_setting('inv_logo') == 'name')
                                    <h2 class="header-brand-name-text">{{ $shopName }}</h2>
                                @else
                                    <img src="{{ $shopLogo }}" alt="{{ $shopName }}">
                                @endif
                            </div>

                            <div class="header-divider-line"></div>

                            <div class="header-company-address">
                                <strong>{{ $shopName }}</strong>, {!! nl2br(e($shopAddress ?: 'Dhaka, Bangladesh')) !!}
                                @if($shopPhone)<br>Phone: {{ $shopPhone }}@endif
                                @if($shopEmail)<br>Email: {{ $shopEmail }}@endif
                            </div>
                        </div>

                        <div class="header-invoice-tag-box">
                            <div class="header-invoice-small-label">Invoice</div>
                            <div class="header-invoice-id-number">ID #{{ $invoice->invoice_no }}</div>
                        </div>
                    </div>

                    {{-- ══ 2-COLUMN ORDER INFO & DELIVERY ADDRESS ══ --}}
                    <div class="order-meta-grid">
                        <!-- Left: Order Info -->
                        <div>
                            <div class="meta-column-title">{{ __('Order Info:') }}</div>
                            <div class="meta-line">
                                <span>Order ID:</span> <span class="meta-line-hero-id">{{ $invoice->invoice_no }}</span>
                            </div>
                            <div class="meta-line">
                                <span>Placed:</span> <strong>{{ date('d M Y, h:i A', strtotime($invoice->created_at ?: $invoice->date)) }}</strong>
                            </div>
                            <div class="meta-line">
                                <span>Payment Method:</span> <strong>{{ $paymentStatusText }}</strong>
                            </div>
                            <div class="meta-line">
                                <span>Total Product:</span> <strong>{{ $totalItemCount }} {{ $totalItemCount > 1 ? 'Items' : 'Item' }}</strong>
                            </div>
                            <div class="meta-line">
                                <span>Sold By / Delivery:</span> <strong>{{ $invoice->user->name ?? 'Sales Officer' }}</strong>
                            </div>
                            @if(!empty($invoice->note))
                            <div class="meta-line">
                                <span>Note:</span> <strong>{{ $invoice->note }}</strong>
                            </div>
                            @endif
                        </div>

                        <!-- Right: Delivery Address -->
                        <div>
                            <div class="meta-column-title">{{ __('Delivery Address:') }}</div>
                            <div class="meta-line">
                                <span>Name:</span> <strong>{{ $invoice->customer->name }}</strong>
                            </div>
                            <div class="meta-line">
                                <span>Address:</span> {{ $invoice->customer->address ?: 'Default Address' }}
                            </div>
                            <div class="meta-line">
                                <span>Phone:</span> {{ $invoice->customer->phone }}
                            </div>
                            @if(!empty($invoice->customer->email))
                            <div class="meta-line">
                                <span>Email:</span> {{ $invoice->customer->email }}
                            </div>
                            @endif
                            @if(env('APP_AUTOMOBILE') == 'yes' && !empty($invoice->vehicle_reg_no))
                            <div class="meta-line">
                                <span>Reg No:</span> <strong>{{ $invoice->vehicle_reg_no }}</strong>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- ══ PRODUCTS TABLE ══ --}}
                    <table class="rokomari-table">
                        <thead>
                            <tr>
                                <th style="width: 35px;">Sl</th>
                                <th style="width: 70px;">Id</th>
                                <th style="text-align: left;">Product</th>
                                <th style="width: 65px;">Quantity</th>
                                <th style="width: 95px; text-align: right;">Price(TK.)</th>
                                <th style="width: 95px; text-align: right;">Total(TK.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allItems as $item)
                                @php
                                    $product = App\Models\Product::where('id', $item->product_id)->with('unit.related_unit')->first();
                                    $itemCode = $product->barcode ?: ($product->id ?? '-');
                                    $hasSubUnit = ($product && $product->unit && $product->unit->related_unit != null && (float)$product->unit->related_value > 0);
                                    if ($hasSubUnit) {
                                        $subVal = (float)($item->sub_qty ?? 0);
                                        $qtyVal = (float)$item->main_qty + ($subVal / (float)$product->unit->related_value);
                                        $qtyDisplay = rtrim(rtrim(number_format($qtyVal, 3), '0'), '.');
                                    } else {
                                        $qtyVal = (float)$item->main_qty;
                                        $qtyDisplay = number_format($qtyVal, 0);
                                    }
                                    $rateVal = (float)$item->rate;
                                    $subtotalVal = (float)$item->subtotal;
                                    
                                    // Original price before item discount if available
                                    $hasDiscount = (!empty($item->product_discount) && ((float)$item->product_discount > 0 || str_contains($item->product_discount, '%')));
                                    $origRate = $rateVal;
                                    if ($hasDiscount) {
                                        if (str_contains($item->product_discount, '%')) {
                                            $pct = (float) str_replace('%', '', $item->product_discount);
                                            $origRate = ($pct < 100) ? ($rateVal / (1 - ($pct/100))) : $rateVal;
                                        } else {
                                            $origRate = $rateVal + ((float)$item->product_discount / max(1, $qtyVal));
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td style="text-align: center;">{{ $sl++ }}</td>
                                    <td style="text-align: center; font-family: monospace; font-size: 11px;">{{ $itemCode }}</td>
                                    <td class="product-name-cell">
                                        <span class="product-name-title">{{ $item->product?->name }}</span>
                                        @if(!empty($item->new_details))
                                            <br><span class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px; background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; padding: 1px 5px; border-radius: 3px; display: inline-block; margin-top: 2px;">🎁 {{ $item->new_details }}</span>
                                        @endif
                                        @if(env('APP_SC') == 'yes' && $item->product_variation_id != null)
                                            <br><span class="item-badge-detail">({{ $item->product_variation?->size?->size }}-{{ $item->product_variation?->color?->color }})</span>
                                        @endif
                                        @if(env('APP_IMEI') == 'yes' && !empty($item->imei))
                                            <br><span class="item-badge-detail">IMEI: {{ str_replace("\n", ", ", $item->imei) }}</span>
                                        @endif
                                        @if($item->warranty_value)
                                            <br><span class="item-badge-detail">Warranty: {{ $item->warranty_value }} {{ $item->warranty_unit }}{{ $item->warranty_value > 1 ? 's' : '' }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center; font-weight: 700;">{{ $qtyDisplay }}</td>
                                    <td style="text-align: right; font-family: monospace;">
                                        @if($hasDiscount && $origRate > $rateVal)
                                            <span style="text-decoration: line-through; color: #9ca3af; font-size: 11px; margin-right: 4px;">{{ number_format($origRate, 0) }}</span>
                                        @endif
                                        <strong>{{ number_format($rateVal, 0) }}</strong>
                                    </td>
                                    <td style="text-align: right; font-weight: 700; font-family: monospace;">
                                        {{ number_format($subtotalVal, 0) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- ══ FINANCIAL SUMMARY TABLE ══ --}}
                    <div class="totals-summary-container">
                        <table class="rokomari-totals-table">
                            <tr>
                                <td>Subtotal</td>
                                <td>{{ number_format($invoice->estimated_amount, 0) }} Tk.</td>
                            </tr>
                            @if((float)$invoice->discount_amount > 0)
                            <tr>
                                <td><em>Discount</em></td>
                                <td style="color: #dc2626;">({{ number_format($invoice->discount_amount, 0) }}) Tk.</td>
                            </tr>
                            @endif
                            @if((float)$invoice->delivery_charge > 0)
                            <tr>
                                <td>Delivery Charge</td>
                                <td>{{ number_format($invoice->delivery_charge, 0) }} Tk.</td>
                            </tr>
                            @endif
                            @if((float)$invoice->vat_amount > 0)
                            <tr>
                                <td>VAT / Tax</td>
                                <td>{{ number_format($invoice->vat_amount, 0) }} Tk.</td>
                            </tr>
                            @endif
                            <tr>
                                <td><strong>Total</strong></td>
                                <td><strong>{{ number_format($invoice->total_amount, 0) }} Tk.</strong></td>
                            </tr>
                            @if((float)$invoice->total_paid > 0)
                            <tr>
                                <td>Paid</td>
                                <td style="color: #16a34a;">{{ number_format($invoice->total_paid, 0) }} Tk.</td>
                            </tr>
                            @endif
                            <!-- Customer Payable / Due Highlight Row -->
                            <tr class="payable-highlight-row">
                                <td>{{ (float)$invoice->total_due <= 0 ? 'Customer Paid' : 'Customer Payable' }}</td>
                                <td>{{ number_format((float)$invoice->total_due <= 0 ? $invoice->total_amount : $invoice->total_due, 0) }} Tk.</td>
                            </tr>
                            @php
                                $displayPreviousDue = (float) $invoice->previous_due;
                                if ($displayPreviousDue <= 0 && $invoice->customer_id && $invoice->customer_id != 1) {
                                    $priorInvDue = (float) \App\Models\Invoice::where('customer_id', $invoice->customer_id)
                                        ->where('id', '<', $invoice->id)
                                        ->sum('total_due');
                                    $custObj = \App\Models\Customer::find($invoice->customer_id);
                                    $openBal = $custObj ? open_balance_customer($invoice->customer_id, $custObj->due_amount) : 0;
                                    $displayPreviousDue = $priorInvDue + $openBal;
                                }
                            @endphp
                            @if($displayPreviousDue > 0)
                            <tr>
                                <td>Previous Due</td>
                                <td style="color: #dc2626;">{{ number_format($displayPreviousDue, 0) }} Tk.</td>
                            </tr>
                            <tr style="background-color: #fef2f2;">
                                <td><strong>Total Outstanding</strong></td>
                                <td style="color: #dc2626;"><strong>{{ number_format($invoice->total_due + $displayPreviousDue, 0) }} Tk.</strong></td>
                            </tr>
                            @endif
                        </table>
                    </div>

                    {{-- ══ FOOTER CARE DISCLAIMER ══ --}}
                    <div class="rokomari-footer">
                        <div class="care-contact-text">
                            IF YOU HAVE ANY QUESTION CONCERNING THIS INVOICE, CONTACT OUR CARE DEPARTMENT AT {{ strtoupper($shopEmail ?: 'SUPPORT@POS.COM') }}
                        </div>
                        <div class="thank-you-text">
                            Thank you for your order.
                        </div>
                    </div>

                    {{-- ══ SIGNATURES & QR CODE ══ --}}
                    <div class="inv-signatures-section">
                        <div class="signature-block">
                            <div class="signature-line"></div>
                            <div class="signature-label">{{ __('Customer Signature') }}</div>
                        </div>

                        @if(is_invoice_qr_enabled())
                        @php
                            $qrInvoiceData = $targetQrUrl;
                        @endphp
                        <div style="text-align: center;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=85x85&data={{ urlencode($qrInvoiceData) }}" 
                                 alt="QR" style="width: 68px; height: 68px; border: 1px solid #d1d5db; padding: 2px; border-radius: 4px;" />
                            <div style="font-size: 8.5px; font-weight: 800; color: #1e293b; margin-top: 2px; text-transform: uppercase;">
                                {{ ($isSsl && $dueAmount > 0) ? __('Scan & Pay (bKash)') : __('Scan for Receipt') }}
                            </div>
                        </div>
                        @endif

                        <div class="signature-block">
                            <div class="signature-line"></div>
                            <div class="signature-label">{{ __('Authorized Signature') }}</div>
                        </div>
                    </div>

                </div>{{-- /invoice-wrapper --}}

                <button class="btn btn-primary print-btn-floating print_hidden" onclick="print_receipt('print-area')">
                    <i class="fa fa-print mr-1"></i> {{ __('Print Invoice') }}
                </button>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('js')
    <script src="{{ asset('backend/js/pos_soundbox.js') }}"></script>
    <script>
        localStorage.removeItem('pos-items');

        // Play Bangla Soundbox Voice Alert on Invoice Print Screen
        try {
            var invId = {{ $invoice->id }};
            var invAmount = {{ (float) ($invoice->total_paid ?: $invoice->paid_amount ?: $invoice->total_amount ?: 0) }};
            var invMethod = "{{ $invoice->bank?->bank_name ?? 'Cash' }}";

            var cfdChan = ('BroadcastChannel' in window) ? new BroadcastChannel('pos_cfd_channel') : null;
            if (cfdChan) {
                cfdChan.postMessage({
                    type: 'bill_completed',
                    payment_mode: invMethod,
                    payable: {{ (float) ($invoice->total_amount ?: 0) }},
                    paid: invAmount
                });
            }
            try {
                localStorage.setItem('pos_cfd_live_state', JSON.stringify({
                    type: 'bill_completed',
                    payment_mode: invMethod,
                    payable: {{ (float) ($invoice->total_amount ?: 0) }},
                    paid: invAmount
                }));
            } catch (e) {}

            var announcedKey = 'pos_soundbox_announced_' + invId;
            var pendingData = null;
            try {
                var rawPending = sessionStorage.getItem('pos_soundbox_pending_bill');
                if (rawPending) {
                    pendingData = JSON.parse(rawPending);
                    sessionStorage.removeItem('pos_soundbox_pending_bill');
                }
            } catch(e) {}

            var shouldAnnounce = !sessionStorage.getItem(announcedKey);
            if (shouldAnnounce && window.PosSoundbox) {
                sessionStorage.setItem(announcedKey, '1');
                var finalMethod = (pendingData && pendingData.method) ? pendingData.method : invMethod;
                var finalAmount = (pendingData && pendingData.amount > 0) ? pendingData.amount : invAmount;
                setTimeout(function() {
                    window.PosSoundbox.announcePayment({
                        method: finalMethod,
                        amount: finalAmount
                    });
                }, 300);
            }
        } catch(err) {
            console.debug('Soundbox print hook:', err);
        }

        let hasPrinted = false;

        function print_receipt(divName) {
            hasPrinted = true;
            window.print();
        }

        $(document).on('keydown', function(e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                e.preventDefault();
                if (!hasPrinted) {
                    print_receipt('print-area');
                } else {
                    window.location.href = "{{ route('invoice.create') }}";
                }
            } else if (e.key === 'Escape' || e.keyCode === 27) {
                window.location.href = "{{ route('invoice.create') }}";
            }
        });

        window.onafterprint = function() {
            hasPrinted = true;
        };

        @if(env('APP_AUTO_PRINT') == 'yes')
        $(document).ready(function() {
            print_receipt('print-area');
            window.location.href = "{{ route('invoice.create') }}";
        });
        @endif
    </script>
@endpush
