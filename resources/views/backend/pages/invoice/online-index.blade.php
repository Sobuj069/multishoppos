@extends('backend.layouts.master')
@section('section-title', __('Invoice'))
@section('page-title', __('Web Order List'))

@if (check_permission('invoice.create'))
    @section('action-button')
        <a href="{{ route('invoice.create') }}" class="btn add_list_btn" style="border-radius: 10px; font-weight: 700; padding: 8px 16px;">
            <i class="mr-1 feather icon-plus"></i> {{ __('Add Invoice') }}
        </a>
    @endsection
@endif

@push('css')
    <style>
        /* =========================================================
           MODERN CLEAN SAAS WEB ORDER & INVOICE LIST HUB
           ========================================================= */
        .wo-shell {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. Executive KPI Strip */
        .wo-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 991px) {
            .wo-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 575px) {
            .wo-kpi-grid { grid-template-columns: 1fr; }
        }

        .wo-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 16px -10px rgba(15, 23, 42, 0.08);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }
        .wo-kpi-card:hover {
            transform: translateY(-2px);
            border-color: #cbd5e1;
            box-shadow: 0 10px 24px -12px rgba(15, 23, 42, 0.14);
        }
        .wo-kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            margin-bottom: 4px;
        }
        .wo-kpi-val {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.15;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .wo-kpi-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #94a3b8;
            margin-top: 3px;
        }
        .wo-kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .wo-icon-brand   { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
        .wo-icon-indigo  { background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; }
        .wo-icon-emerald { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .wo-icon-rose    { background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }

        /* 2. Main Unified Surface Card */
        .wo-surface {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 6px 22px -12px rgba(15, 23, 42, 0.08);
            overflow: visible;
        }

        /* Status Tabs + Action Toolbar */
        .wo-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
        }
        .wo-status-tabs {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px;
            border-radius: 12px;
        }
        .wo-tab-pill {
            border: 0;
            background: transparent;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 9px;
            cursor: pointer;
            transition: all 0.16s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .wo-tab-pill:hover {
            color: #0f172a;
            background: rgba(15, 23, 42, 0.04);
        }
        .wo-tab-pill.active {
            background: #0f172a;
            color: #ffffff;
            box-shadow: 0 3px 10px -4px rgba(15, 23, 42, 0.45);
        }
        .wo-tab-count {
            font-size: 10.5px;
            font-weight: 800;
            padding: 1px 6px;
            border-radius: 99px;
            background: rgba(148, 163, 184, 0.22);
            color: inherit;
        }
        .wo-tab-pill.active .wo-tab-count {
            background: rgba(255, 255, 255, 0.18);
        }

        .wo-actions-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .wo-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            padding: 7px 14px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none !important;
            transition: all 0.16s ease;
        }
        .wo-btn-emerald {
            background: #059669;
            color: #ffffff !important;
            box-shadow: 0 4px 12px -6px rgba(5, 150, 105, 0.6);
        }
        .wo-btn-emerald:hover { background: #047857; transform: translateY(-1px); }
        .wo-btn-brand {
            background: #c2410c;
            color: #ffffff !important;
            box-shadow: 0 4px 12px -6px rgba(194, 65, 12, 0.6);
        }
        .wo-btn-brand:hover { background: #9a3412; transform: translateY(-1px); }
        .wo-btn-outline {
            background: #ffffff;
            color: #334155 !important;
            border-color: #cbd5e1;
        }
        .wo-btn-outline:hover { background: #f8fafc; border-color: #94a3b8; color: #0f172a !important; }
        .wo-selected-pill {
            display: none;
            align-items: center;
            gap: 6px;
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #fed7aa;
            border-radius: 99px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
        }

        /* 3. Clean Filter Strip */
        .wo-filter-strip {
            padding: 16px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .wo-filter-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 5px;
        }
        .wo-filter-strip .form-control,
        .wo-filter-strip .select2-container--default .select2-selection--single {
            height: 38px !important;
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            background-color: #ffffff !important;
            font-size: 13px !important;
            color: #0f172a !important;
            box-shadow: none !important;
        }
        .wo-filter-strip .form-control:focus {
            border-color: #c2410c !important;
            box-shadow: 0 0 0 3px rgba(194, 65, 12, 0.12) !important;
        }
        .wo-filter-strip .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px !important;
            padding-left: 12px !important;
            color: #334155 !important;
        }
        .wo-filter-strip .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        /* 4. Modern Clean Table (Override Heavy Dark Header) */
        .wo-table-wrap {
            width: 100%;
            overflow-x: auto;
            overflow-y: visible;
        }
        table.wo-table {
            width: 100% !important;
            margin-bottom: 0 !important;
            border-collapse: collapse !important;
            border: 0 !important;
            background: #ffffff !important;
        }
        table.wo-table thead th {
            background: #f8fafc !important;
            background-image: none !important;
            color: #475569 !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            padding: 13px 14px !important;
            border: 0 !important;
            border-bottom: 1.5px solid #e2e8f0 !important;
            white-space: nowrap;
        }
        table.wo-table tbody tr {
            transition: background-color 0.14s ease;
        }
        table.wo-table tbody tr:hover {
            background-color: #fffbf7 !important;
        }
        table.wo-table tbody td {
            padding: 13px 14px !important;
            border: 0 !important;
            border-bottom: 1px solid #f1f5f9 !important;
            vertical-align: middle !important;
            font-size: 13px !important;
            color: #1e293b !important;
        }

        /* Row Cells */
        .wo-inv-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
            font-weight: 800;
            color: #9a3412 !important;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            padding: 3px 9px;
            border-radius: 7px;
            text-decoration: none !important;
            transition: all 0.15s ease;
        }
        .wo-inv-link:hover {
            background: #c2410c;
            border-color: #c2410c;
            color: #ffffff !important;
        }
        .wo-meta-sub {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .wo-cust-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .wo-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .wo-item-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            max-width: 260px;
        }
        .wo-item-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 3px 8px;
            line-height: 1.3;
        }
        .wo-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 99px;
            white-space: nowrap;
        }
        .wo-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }
        .wo-st-delivered { background: #dcfce7; color: #166534; }
        .wo-st-cancelled { background: #fee2e2; color: #991b1b; }
        .wo-st-transit   { background: #e0f2fe; color: #075985; }
        .wo-st-pending   { background: #f1f5f9; color: #475569; }

        .wo-consign-pill {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11.5px;
            font-weight: 700;
            color: #1d4ed8;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 2px 8px;
        }

        .wo-icon-act {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
            text-decoration: none !important;
        }
        .wo-icon-act:hover {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        /* Empty State */
        .wo-empty-state {
            padding: 54px 20px !important;
            text-align: center;
        }
        .wo-empty-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 14px;
            border-radius: 18px;
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
            border: 1px solid #fed7aa;
            color: #c2410c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        /* Footer Totals Bar */
        .wo-footer-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            border-radius: 0 0 18px 18px;
        }
        .wo-totals-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
        }
        .wo-total-chip {
            display: inline-flex;
            align-items: baseline;
            gap: 6px;
            font-size: 12.5px;
            color: #64748b;
            font-weight: 600;
        }
        .wo-total-chip strong {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
        }

        .dropdown-menu {
            position: absolute !important;
            z-index: 9999;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 14px 32px -12px rgba(15, 23, 42, 0.22);
            padding: 6px;
        }
        .dropdown-item {
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            padding: 7px 12px;
        }

        /* Dark Mode Support */
        body.dark-theme .wo-kpi-card,
        body.dark-theme .wo-surface {
            background: #131b2e !important;
            border-color: #1e293b !important;
        }
        body.dark-theme .wo-kpi-val,
        body.dark-theme .wo-total-chip strong {
            color: #f8fafc !important;
        }
        body.dark-theme .wo-toolbar,
        body.dark-theme .wo-filter-strip,
        body.dark-theme .wo-footer-bar {
            background: #0f172a !important;
            border-color: #1e293b !important;
        }
        body.dark-theme .wo-status-tabs {
            background: #131b2e !important;
            border-color: #1e293b !important;
        }
        body.dark-theme .wo-tab-pill { color: #94a3b8; }
        body.dark-theme .wo-tab-pill.active { background: #c2410c; color: #fff; }
        body.dark-theme table.wo-table { background: #131b2e !important; }
        body.dark-theme table.wo-table thead th {
            background: #0f172a !important;
            color: #94a3b8 !important;
            border-bottom-color: #1e293b !important;
        }
        body.dark-theme table.wo-table tbody td {
            color: #e2e8f0 !important;
            border-bottom-color: #1e293b !important;
        }
        body.dark-theme table.wo-table tbody tr:hover { background: #1a243b !important; }
        body.dark-theme .wo-item-chip {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }
        body.dark-theme .wo-btn-outline,
        body.dark-theme .wo-icon-act {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0 !important;
        }
        body.dark-theme .wo-filter-strip .form-control {
            background: #131b2e !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }

        /* Details Modal Theme Adaptability */
        .summary-box-modal {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
        }
        .modal-detail-label {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .modal-detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }
        body.dark-theme .modal-content {
            background-color: #1e293b !important;
            color: #f1f5f9 !important;
            border-color: #334155 !important;
        }
        body.dark-theme .summary-box-modal {
            background-color: #0f172a !important;
            border-color: #334155 !important;
        }
        body.dark-theme .modal-detail-value { color: #f1f5f9 !important; }

        @media print {
            body { margin: 0; font-size: 13px !important; background: #fff !important; }
            .h-hide, .wo-toolbar, .wo-filter-strip, .wo-kpi-grid, .wo-icon-act, .dropdown, .modal, .modal-backdrop { display: none !important; }
            .wo-surface { border: 0 !important; box-shadow: none !important; }
            .print_part2 { page-break-before: always; }
            .list-item { page-break-inside: avoid; }
            .logo_part img { max-width: 100px !important; height: auto !important; }
        }
    </style>
@endpush

@section('content')
    @php
        $currencySymbol = empty(get_setting('com_currency')) ? '৳' : get_setting('com_currency');
        $pageTotalAmt   = (float) $invoices->sum('total_amount');
        $pageTotalPaid  = (float) $invoices->sum('total_paid');
        $pageTotalDue   = (float) $invoices->sum('total_due');
        $pageOrderCount = $invoices->count();
        $paidOrdersCnt  = $invoices->filter(fn($r) => (float)$r->total_due <= 0)->count();
        $dueOrdersCnt   = $invoices->filter(fn($r) => (float)$r->total_due > 0)->count();
        $sentOrdersCnt  = $invoices->filter(fn($r) => !empty($r->consignment_id))->count();
        $notSentCnt     = $invoices->filter(fn($r) => empty($r->consignment_id))->count();

        $customersList  = App\Models\Customer::select('id', 'name', 'phone')->orderBy('name')->get();
        $productsList   = App\Models\Product::select('id', 'name')->orderBy('name')->get();
    @endphp

    <div class="wo-shell">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-0" style="border-radius: 12px;" role="alert">
                <strong><i class="feather icon-check-circle mr-1"></i> {{ __('Success') }}:</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-0" style="border-radius: 12px;" role="alert">
                <strong><i class="feather icon-info mr-1"></i> {{ __('Info') }}:</strong> {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif

        {{-- 1. Executive KPI Summary Cards --}}
        <div class="wo-kpi-grid h-hide">
            <div class="wo-kpi-card">
                <div>
                    <div class="wo-kpi-label">{{ __('Web Orders') }}</div>
                    <div class="wo-kpi-val">{{ method_exists($invoices, 'total') ? number_format($invoices->total()) : $pageOrderCount }}</div>
                    <div class="wo-kpi-sub">{{ $sentOrdersCnt }} {{ __('Dispatched') }} • {{ $notSentCnt }} {{ __('Pending') }}</div>
                </div>
                <div class="wo-kpi-icon wo-icon-brand"><i class="feather icon-shopping-bag"></i></div>
            </div>

            <div class="wo-kpi-card">
                <div>
                    <div class="wo-kpi-label">{{ __('Total Billed') }}</div>
                    <div class="wo-kpi-val">{{ $currencySymbol }} {{ number_format($pageTotalAmt, 2) }}</div>
                    <div class="wo-kpi-sub">{{ __('Showing') }} {{ $pageOrderCount }} {{ __('orders on page') }}</div>
                </div>
                <div class="wo-kpi-icon wo-icon-indigo"><i class="feather icon-layers"></i></div>
            </div>

            <div class="wo-kpi-card">
                <div>
                    <div class="wo-kpi-label">{{ __('Total Collected') }}</div>
                    <div class="wo-kpi-val" style="color: #059669;">{{ $currencySymbol }} {{ number_format($pageTotalPaid, 2) }}</div>
                    <div class="wo-kpi-sub">{{ $paidOrdersCnt }} {{ __('fully paid') }}</div>
                </div>
                <div class="wo-kpi-icon wo-icon-emerald"><i class="feather icon-check-circle"></i></div>
            </div>

            <div class="wo-kpi-card">
                <div>
                    <div class="wo-kpi-label">{{ __('Pending COD / Due') }}</div>
                    <div class="wo-kpi-val" style="color: #e11d48;">{{ $currencySymbol }} {{ number_format($pageTotalDue, 2) }}</div>
                    <div class="wo-kpi-sub">{{ $dueOrdersCnt }} {{ __('orders with balance') }}</div>
                </div>
                <div class="wo-kpi-icon wo-icon-rose"><i class="feather icon-clock"></i></div>
            </div>
        </div>

        {{-- 2. Unified Clean Order Surface --}}
        <div class="wo-surface">
            {{-- Top Segmented Status Tabs + Bulk Actions --}}
            <div class="wo-toolbar h-hide">
                <div class="wo-status-tabs" id="woStatusTabs">
                    <button type="button" class="wo-tab-pill active" onclick="filterOnlineRows('all', this)">
                        {{ __('All') }} <span class="wo-tab-count">{{ $pageOrderCount }}</span>
                    </button>
                    <button type="button" class="wo-tab-pill" onclick="filterOnlineRows('paid', this)">
                        {{ __('Paid') }} <span class="wo-tab-count">{{ $paidOrdersCnt }}</span>
                    </button>
                    <button type="button" class="wo-tab-pill" onclick="filterOnlineRows('due', this)">
                        {{ __('COD / Due') }} <span class="wo-tab-count">{{ $dueOrdersCnt }}</span>
                    </button>
                    <button type="button" class="wo-tab-pill" onclick="filterOnlineRows('sent', this)">
                        {{ __('Courier Sent') }} <span class="wo-tab-count">{{ $sentOrdersCnt }}</span>
                    </button>
                    <button type="button" class="wo-tab-pill" onclick="filterOnlineRows('notsent', this)">
                        {{ __('Not Sent') }} <span class="wo-tab-count">{{ $notSentCnt }}</span>
                    </button>
                </div>

                <div class="wo-actions-group">
                    <span class="wo-selected-pill" id="woSelectedPill">
                        <i class="feather icon-check-square"></i>
                        <span id="woSelectedCountBadge">0</span> {{ __('selected') }}
                    </span>
                    <button type="button" class="wo-btn wo-btn-emerald" onclick="openClearDuesModal()" title="{{ __('Clear due for selected invoices') }}">
                        <i class="feather icon-check-circle"></i> {{ __('Clear Selected Dues') }}
                    </button>
                    <button type="button" class="wo-btn wo-btn-brand" onclick="printSelectedInvoices()">
                        <i class="feather icon-tag"></i> {{ __('Print Label') }}
                    </button>
                    <button type="button" class="wo-btn wo-btn-outline" onclick="window.print()">
                        <i class="feather icon-printer"></i> {{ __('Print') }}
                    </button>
                </div>
            </div>

            {{-- Clean Server Filter Strip --}}
            <form action="{{ route('invoice.online.sale') }}" method="GET" class="wo-filter-strip h-hide">
                <div class="row align-items-end">
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-2 px-2">
                        <label class="wo-filter-label">{{ __('Start Date') }}</label>
                        <input type="date" class="form-control" name="startDate" value="{{ $startDate }}" />
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-2 px-2">
                        <label class="wo-filter-label">{{ __('End Date') }}</label>
                        <input type="date" class="form-control" name="endDate" value="{{ $endDate }}" />
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-12 mb-2 px-2">
                        <label class="wo-filter-label">{{ __('Invoice / Barcode') }}</label>
                        <input type="text" placeholder="{{ __('Scan or search...') }}" name="barcode"
                               value="{{ $barcode ?? ($invoice_no ?? '') }}" class="form-control barcode-filter-input" data-barcode-input>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-2 px-2">
                        <label class="wo-filter-label">{{ __('Product') }}</label>
                        <select name="product_id" class="select2 form-control">
                            <option value="">{{ __('All Products') }}</option>
                            @foreach ($productsList as $item)
                                <option value="{{ $item->id }}" {{ $product_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-lg-6 col-md-4 col-6 mb-2 px-2">
                        <label class="wo-filter-label">{{ __('Customer') }}</label>
                        <select name="customer_id" class="select2 form-control">
                            <option value="">{{ __('All Customers') }}</option>
                            @foreach ($customersList as $item)
                                <option value="{{ $item->id }}" {{ $customer_id == $item->id ? 'selected' : '' }}>{{ $item->name }} {{ $item->phone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-lg-6 col-md-4 col-12 mb-2 px-2 d-flex align-items-center" style="gap: 6px;">
                        <button type="submit" class="wo-btn wo-btn-brand flex-grow-1 justify-content-center" style="height: 38px;">
                            <i class="feather icon-search"></i> {{ __('Filter') }}
                        </button>
                        <a href="{{ route('invoice.online.sale') }}" class="wo-btn wo-btn-outline justify-content-center" style="height: 38px;" title="{{ __('Reset Filters') }}">
                            <i class="feather icon-rotate-ccw"></i>
                        </a>
                    </div>
                </div>
            </form>

            {{-- Clean Scannable Orders Table --}}
            <div class="wo-table-wrap">
                <table id="datatable-buttons" class="table wo-table">
                    <thead>
                        <tr>
                            <th style="width: 38px;" class="text-center">
                                <input type="checkbox" id="selectAll" style="width: 15px; height: 15px; cursor: pointer;">
                            </th>
                            <th style="width: 46px;">#SL</th>
                            <th>{{ __('Order & Date') }}</th>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Items') }}</th>
                            <th class="text-right">{{ __('Total') }}</th>
                            <th class="text-right">{{ __('Paid') }}</th>
                            <th class="text-right">{{ __('Due / COD') }}</th>
                            <th>{{ __('Courier & Status') }}</th>
                            <th class="text-right" style="width: 105px;">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_paid = 0;
                            $total_amt = 0;
                            $total_due = 0;
                        @endphp
                        @forelse($invoices as $key => $data)
                            @php
                                $total_paid += (float) $data->total_paid;
                                $total_amt  += (float) $data->total_amount;
                                $total_due  += (float) $data->total_due;
                                $inv_items = App\Models\InvoiceItem::where('invoice_id', $data->id)->with('product', 'product_variation.size', 'product_variation.color')->get();
                                $custName  = $data->customer?->name ?? __('Unknown Customer');
                                $custPhone = $data->customer?->phone ?? '';
                                $initials  = strtoupper(mb_substr(trim($custName), 0, 2));
                                $isPaidRow = ((float)$data->total_due <= 0);
                                $isSentRow = !empty($data->consignment_id);
                                $orderSt   = strtolower((string) ($data->order_status ?? ''));
                                $stClass   = $isSentRow
                                    ? ($orderSt === 'delivered' ? 'wo-st-delivered' : (in_array($orderSt, ['cancelled', 'cancelled_approval_pending']) ? 'wo-st-cancelled' : 'wo-st-transit'))
                                    : 'wo-st-pending';
                                $stLabel   = $isSentRow
                                    ? ($data->order_status ? ucfirst(str_replace('_', ' ', $data->order_status)) : __('Pending'))
                                    : __('Not Sent');
                                $hasReturns = App\Models\ReturnTbl::where('invoice_id', $data->id)->exists();
                                $return_tbl = $hasReturns ? App\Models\ReturnTbl::where('invoice_id', $data->id)->first() : null;
                            @endphp
                            <tr class="wo-order-row"
                                data-paid="{{ $isPaidRow ? '1' : '0' }}"
                                data-sent="{{ $isSentRow ? '1' : '0' }}">
                                <td class="text-center">
                                    <input type="checkbox" class="invoiceCheckbox" value="{{ $data->id }}" style="width: 15px; height: 15px; cursor: pointer;">
                                </td>
                                <td class="font-weight-bold text-muted">{{ $key + 1 }}</td>
                                <td style="white-space: nowrap;">
                                    <a href="javascript:void(0)" class="wo-inv-link" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}" title="{{ __('Click to View Details') }}">
                                        #{{ $data->invoice_no }}
                                    </a>
                                    <div class="wo-meta-sub">
                                        <span><i class="feather icon-calendar mr-1"></i>{{ $data->date }}</span>
                                        @if($data->user?->name)
                                            <span>• {{ $data->user->name }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="wo-cust-box">
                                        <span class="wo-avatar">{{ $initials }}</span>
                                        <div>
                                            <div class="font-weight-bold" style="color: #0f172a; line-height: 1.25;">{{ $custName }}</div>
                                            @if($custPhone)
                                                <div class="small text-muted">{{ $custPhone }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="wo-item-chips">
                                        @foreach ($inv_items as $item)
                                            <span class="wo-item-chip">
                                                {{ $item->product?->name ?? 'Item' }}
                                                @if (env('APP_SC') == 'yes' && ($item->product_variation?->size?->size || $item->product_variation?->color?->color))
                                                    <small class="text-muted">({{ $item->product_variation?->size?->size }}-{{ $item->product_variation?->color?->color }})</small>
                                                @endif
                                                @if ($data->status != 2 && $item->is_return == 1)
                                                    <span class="badge badge-danger px-1" style="font-size: 9px;">{{ __('Return') }}</span>
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="text-right font-weight-bold" style="white-space: nowrap;">
                                    {{ number_format((float)$data->total_amount, 2) }}
                                    @if((float)($data->return_amount ?? 0) > 0)
                                        <div class="small text-warning font-weight-bold" style="font-size: 10.5px;">Ret: {{ number_format((float)$data->return_amount, 2) }}</div>
                                    @endif
                                </td>
                                <td class="text-right font-weight-bold" style="color: #059669; white-space: nowrap;">
                                    {{ number_format((float)$data->total_paid, 2) }}
                                </td>
                                <td class="text-right font-weight-bold invoice-due-val" style="color: {{ (float)$data->total_due > 0 ? '#e11d48' : '#64748b' }}; white-space: nowrap;">
                                    {{ number_format((float)$data->total_due, 2) }}
                                </td>
                                <td style="white-space: nowrap;">
                                    <div class="mb-1">
                                        <span class="wo-status-badge {{ $stClass }}">
                                            <span class="wo-status-dot"></span> {{ $stLabel }}
                                        </span>
                                    </div>
                                    @if($isSentRow)
                                        <div>
                                            <span class="wo-consign-pill">{{ $data->consignment_id }}</span>
                                            <small class="text-muted ml-1">{{ $data->courier_type ?? 'Steadfast' }}</small>
                                        </div>
                                    @else
                                        <small class="text-muted">Consignment: N/A</small>
                                    @endif
                                </td>
                                <td class="text-right" style="white-space: nowrap;">
                                    <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                        <a href="javascript:void(0)" class="wo-icon-act" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}" title="{{ __('View Details') }}">
                                            <i class="feather icon-eye"></i>
                                        </a>
                                        <div class="dropdown d-inline-block">
                                            <button class="wo-icon-act" type="button" id="dropdownMenuButton-{{ $data->id }}" data-toggle="dropdown" data-boundary="window" aria-expanded="false" title="{{ __('More Actions') }}">
                                                <i class="feather icon-more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton-{{ $data->id }}">
                                                <a class="dropdown-item text-info font-weight-bold" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}">
                                                    <i class="feather icon-eye mr-1"></i> {{ __('View Details') }}
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                @if (check_permission('invoice.pay') && $data->total_due > 0)
                                                    <a class="dropdown-item text-success" href="{{ url('invoice/pay/' . $data->id) }}">
                                                        <i class="feather icon-dollar-sign mr-1"></i> {{ __('Pay Due') }}
                                                    </a>
                                                @endif
                                                @if ($data->total_due < 0)
                                                    <a href="#" data-toggle="modal" data-target="#editModal-{{ $data->id }}" class="dropdown-item text-primary">
                                                        <i class="fa fa-undo mr-1"></i> {{ __('Return Amount') }}
                                                    </a>
                                                @endif
                                                <a href="{{ url('return/sale/' . $data->id) }}" class="dropdown-item">
                                                    <i class="fa fa-undo mr-1"></i> {{ __('Return') }}
                                                </a>
                                                @if (check_permission('invoice.exchange'))
                                                    @if ($hasReturns)
                                                        <a href="#" class="dropdown-item text-muted disabled" onclick="alert('{{ __('This invoice has returns and cannot be exchanged. Please delete the return first.') }}'); return false;">
                                                            <i class="fa fa-undo mr-1"></i> {{ __('Exchange') }} <small class="badge badge-warning">{{ __('Returned') }}</small>
                                                        </a>
                                                    @else
                                                        <a href="{{ url('invoice/exchange/' . $data->id) }}" class="dropdown-item">
                                                            <i class="fa fa-exchange-alt mr-1"></i> {{ __('Exchange') }}
                                                        </a>
                                                    @endif
                                                @endif
                                                @if ($hasReturns)
                                                    <a href="#" class="dropdown-item text-muted disabled" onclick="alert('{{ __('This invoice has returns and cannot be edited. Please delete the return first.') }}'); return false;">
                                                        <i class="feather icon-edit mr-1"></i> {{ __('Edit & Exchange') }} <small class="badge badge-warning">{{ __('Returned') }}</small>
                                                    </a>
                                                @else
                                                    <a href="{{ route('inv.edit', $data->id) }}" class="dropdown-item">
                                                        <i class="feather icon-edit mr-1"></i> {{ __('Edit & Exchange') }}
                                                    </a>
                                                @endif
                                                <a class="dropdown-item" href="{{ route('invoice.print', $data->id) }}">
                                                    <i class="feather icon-printer mr-1"></i> {{ __('Print Invoice') }}
                                                </a>
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#printModal-{{ $data->id }}">
                                                    <i class="feather icon-tag mr-1"></i> {{ __('Print Label') }}
                                                </a>
                                                @if (check_permission('invoice.destroy') && $return_tbl?->invoice_id != $data->id)
                                                    <div class="dropdown-divider"></div>
                                                    <a href="#" class="dropdown-item text-danger" data-toggle="modal" data-target="#deleteModal-{{ $data->id }}">
                                                        <i class="feather icon-trash-2 mr-1"></i> {{ __('Delete') }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="wo-empty-state">
                                    <div class="wo-empty-icon"><i class="feather icon-inbox"></i></div>
                                    <h6 class="font-weight-bold mb-1" style="color: #0f172a; font-size: 16px;">{{ __('No Web Orders Found') }}</h6>
                                    <p class="text-muted small mb-3">{{ __('Try adjusting your date/search filters or create a new online order from POS.') }}</p>
                                    @if (check_permission('invoice.create'))
                                        <a href="{{ route('invoice.create') }}" class="wo-btn wo-btn-brand">
                                            <i class="feather icon-plus"></i> {{ __('Create New Order') }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Clean Summary Totals & Pagination Footer --}}
            <div class="wo-footer-bar">
                <div class="wo-totals-strip">
                    <span class="wo-total-chip">{{ __('Total:') }} <strong>{{ $currencySymbol }} {{ number_format($total_amt, 2) }}</strong></span>
                    <span class="wo-total-chip">{{ __('Paid:') }} <strong style="color: #059669;">{{ $currencySymbol }} {{ number_format($total_paid, 2) }}</strong></span>
                    <span class="wo-total-chip">{{ __('Due:') }} <strong style="color: #e11d48;">{{ $currencySymbol }} {{ number_format($total_due, 2) }}</strong></span>
                </div>
                <div>
                    {{ $invoices->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Modal for Clear Selected Dues --}}
    <div class="modal fade" id="clearDuesModal" tabindex="-1" role="dialog" aria-labelledby="clearDuesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title text-white" id="clearDuesModalLabel">
                        <i class="feather icon-dollar-sign mr-1"></i> {{ __('Clear Due for Selected Invoices') }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('invoice.online.clear-selected-dues') }}" method="POST">
                    @csrf
                    <input type="hidden" name="invoice_ids" id="selectedInvoiceIdsInput">
                    <div class="modal-body text-left">
                        <div class="alert alert-info py-2 px-3 mb-3" style="border-radius: 10px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="feather icon-check-square mr-1"></i> {{ __('Selected Invoices') }}: <strong id="modalSelectedCount">0</strong></span>
                                <span>{{ __('Total Due') }}: <strong id="modalTotalDue" class="text-danger font-weight-bold">TK 0.00</strong></span>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="modalBankId" class="font-weight-bold text-dark">{{ __('Select Deposit Bank / Payment Account') }} <span class="text-danger">*</span></label>
                            <select name="bank_id" id="modalBankId" class="form-control" required style="height: 42px; border-radius: 10px;">
                                @if(isset($bankAccounts))
                                    @foreach ($bankAccounts as $account)
                                        <option value="{{ $account->id }}">
                                            {{ $account->bank_name }} @if(!empty($account->account_number))({{ $account->account_number }})@endif
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="modalPaymentDate" class="font-weight-bold text-dark">{{ __('Payment Date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" id="modalPaymentDate" class="form-control" value="{{ date('Y-m-d') }}" required style="height: 42px; border-radius: 10px;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-dismiss="modal" style="border-radius: 9px;">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-success font-weight-bold" style="border-radius: 9px;">
                            <i class="feather icon-check-circle mr-1"></i> {{ __('Confirm Due Payment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Row Modals (Label Print, Return Amount, Delete, Details) --}}
    @foreach ($invoices as $data)
        <div class="modal fade" id="printModal-{{ $data->id }}" tabindex="-1" aria-labelledby="printModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="printModalLabel">{{ __('Print Label') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="printableArea-{{ $data->id }}" class="print_part mt-2">
                            <div class="logo_part text-center">
                                <span class="mt-2 text-black"><strong>
                                    <h5 class="text-center" style="font-size:26px; font-weight:800">{{ $data->shop?->shop_name ?: (get_setting('com_name') ?: config('app.name', 'POS')) }}</h5>
                                </strong></span>
                            </div>
                            <div class="text-right text-black container">
                                <strong style="font-size: 12px">Date: {{ $data->date }}</strong>
                            </div>
                            <div class="container text-black">
                                <div class="row">
                                    <div class="col">
                                        <strong>Invoice No: {{ $data->invoice_no }}</strong><br>
                                        <strong>Parcel ID: {{ $data->consignment_id }}</strong><br>
                                        <strong>NAME: {{ $data->customer?->name }}</strong><br>
                                        <strong>MOBILE: {{ $data->customer?->phone }}</strong><br>
                                        <strong>ADDRESS: {{ $data->customer?->address }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="container text-black mt-2">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="text-center text-black">Product List</h5>
                                        <ul class="list" style="list-style:none; margin-left:-40px">
                                            <li class="list-item" style="list-style:none;font-size:14px">
                                                <div class="row text-left product_font">
                                                    <div class="col-2 text-left"><strong style="font-size:14px">Sl</strong></div>
                                                    <div class="col-7 text-left"><strong style="font-size:14px">Description</strong></div>
                                                    <div class="col-3 text-right"><strong style="font-size:14px">Qty</strong></div>
                                                </div>
                                            </li>
                                            @php
                                                $labelProducts = App\Models\InvoiceItem::where('invoice_id', $data->id)->get();
                                                $sl = 1;
                                            @endphp
                                            @foreach ($labelProducts as $item)
                                                <li class="list-item" style="font-size:12px">
                                                    <div class="row">
                                                        <div class="col-2 text-left"><strong style="font-size:13px">{{ $sl++ }}</strong></div>
                                                        <div class="col-7 text-left"><strong style="font-size:13px">{{ $item->product?->name }}</strong></div>
                                                        <div class="col-3 text-right">
                                                            <strong style="font-size:13px">
                                                                @php
                                                                    if ($item->product?->unit?->related_unit == null) {
                                                                        $qty = $item->main_qty . ' ' . ($item->product?->unit?->name ?? '');
                                                                    } else {
                                                                        $sub_qty = $item->sub_qty ?? 0;
                                                                        if ($item->main_qty == 0 && $sub_qty == 0) {
                                                                            $qty = '0 ' . $item->product?->unit?->name;
                                                                        } else {
                                                                            $qty = '';
                                                                            if ($item->main_qty > 0) $qty .= $item->main_qty . ' ' . $item->product?->unit?->name;
                                                                            if ($item->main_qty > 0 && $sub_qty > 0) $qty .= ' - ';
                                                                            if ($sub_qty > 0) $qty .= $sub_qty . ' ' . $item->product?->unit?->related_unit?->name;
                                                                        }
                                                                    }
                                                                @endphp
                                                                {{ $qty }}
                                                            </strong>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4 mt-2 text-center text-black">
                                <span style="border:1px solid black;font-size: 16px; padding: 12px 20px;font-weight:800;">COD - TK {{ $data->total_due }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" onclick="printDiv('printableArea-{{ $data->id }}')">{{ __('Print') }}</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('invoice.return.amount', $data->id) }}" method="POST">
            @csrf
            <x-edit-modal title="Payment Amount" sizeClass="modal-md" id="{{ $data->id }}">
                <div class="mt-2 col-md-12">
                    <label class="form-label font-weight-bold">{{ __('Date') }}</label>
                    <input type="date" class="form-control" value="{{ date('Y-m-d') }}" name="date">
                    <div class="error">{{ $errors->has('date') ? $errors->first('date') : '' }}</div>
                </div>
                <div class="mt-2 col-md-12">
                    <label class="form-label font-weight-bold">{{ __('Bank Account') }} *</label>
                    @php
                        $bank_accounts = App\Models\BankAccount::where('status', 1)->orderBy('bank_name', 'asc')->get();
                    @endphp
                    <select class="select2" name="bank_id">
                        @foreach ($bank_accounts as $bank_account)
                            <option value="{{ $bank_account->id }}">{{ $bank_account->bank_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-2 col-md-12">
                    <input type="hidden" name="return_cus_amount" value="{{ $data->total_paid }}">
                    <label for="return_paid_amount" class="form-label fw-bold">{{ __('Amount') }} *</label>
                    <input type="number" class="form-control" min="1" step="any" required placeholder="Enter Amount" name="return_paid_amount" value="{{ abs($data->total_paid) }}">
                    <div class="error">{{ $errors->has('return_paid_amount') ? $errors->first('return_paid_amount') : '' }}</div>
                </div>
            </x-edit-modal>
        </form>

        <form action="{{ route('invoice.destroy', $data->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <x-delete-modal title="Invoice" id="{{ $data->id }}" />
        </form>

        @include('backend.pages.invoice.details-modal', ['data' => $data])
    @endforeach

    {{-- Bulk Label Print Container --}}
    <div id="bulkPrintContainer" class="d-none">
        @foreach ($invoices as $data)
            <div id="printableArea2-{{ $data->id }}" class="print_part2" style="margin-left: -10px">
                <div class="logo_part text-center" style="margin-top: 0px">
                    <span class="text-black"><strong>
                        <h5 class="text-center mt-2" style="font-size:22px; font-weight:800;">
                            {{ empty(get_setting('com_name')) ? config('app.name', 'POS') : get_setting('com_name') }}
                        </h5>
                    </strong></span>
                </div>
                <div class="mt-1 text-right text-black container" style="margin-top: 0px;">
                    <strong style="font-size: 12px">Date: {{ $data->date }}</strong>
                </div>
                <div class="container text-black" style="margin-left: -10px">
                    <div class="row">
                        <div class="col-1"></div>
                        <div class="col-10 text-left" style="line-height: 1.2;">
                            <strong>Invoice No: {{ $data->invoice_no }}</strong><br>
                            <strong>Parcel ID: {{ $data->consignment_id }}</strong><br>
                            <strong>NAME: {{ $data->customer?->name }}</strong><br>
                            <strong>MOBILE: {{ $data->customer?->phone }}</strong><br>
                            <strong>ADDRESS: {{ $data->customer?->address }}</strong>
                        </div>
                        <div class="col-1"></div>
                    </div>
                </div>
                <div class="container text-black">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-center text-black">Product List</h5>
                            <ul class="list" style="list-style:none;">
                                <li class="list-item" style="list-style:none;font-size:14px">
                                    <div class="row text-left product_font">
                                        <div class="col-2 text-left"><strong style="font-size:14px">Sl</strong></div>
                                        <div class="col-7 text-left"><strong style="font-size:14px">Description</strong></div>
                                        <div class="col-3 text-right"><strong style="font-size:14px">Qty</strong></div>
                                    </div>
                                </li>
                                @php
                                    $bulkProducts = App\Models\InvoiceItem::where('invoice_id', $data->id)->get();
                                    $sl = 1;
                                @endphp
                                @foreach ($bulkProducts as $item)
                                    <li class="list-item" style="font-size:12px">
                                        <div class="row">
                                            <div class="col-2 text-left"><strong style="font-size:13px">{{ $sl++ }}</strong></div>
                                            <div class="col-7 text-left">
                                                <strong style="font-size:13px">
                                                    {{ $item->product?->name }}
                                                    @if (env('APP_IMEI') == 'yes' && !empty($item->imei))
                                                        <br>IMEI: {{ str_replace(',', ', ', $item->imei) }}
                                                    @endif
                                                </strong>
                                            </div>
                                            <div class="col-3 text-right">
                                                <strong style="font-size:13px">
                                                    @php
                                                        if ($item->product?->unit?->related_unit == null) {
                                                            $qty = $item->main_qty . ' ' . ($item->product?->unit?->name ?? '');
                                                        } else {
                                                            $sub_qty = $item->sub_qty ?? 0;
                                                            if ($item->main_qty == 0 && $sub_qty == 0) {
                                                                $qty = '0 ' . $item->product?->unit?->name;
                                                            } else {
                                                                $qty = '';
                                                                if ($item->main_qty > 0) $qty .= $item->main_qty . ' ' . $item->product?->unit?->name;
                                                                if ($item->main_qty > 0 && $sub_qty > 0) $qty .= ' - ';
                                                                if ($sub_qty > 0) $qty .= $sub_qty . ' ' . $item->product?->unit?->related_unit?->name;
                                                            }
                                                        }
                                                    @endphp
                                                    {{ $qty }}
                                                </strong>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="mb-5 mt-2 text-center text-black">
                    <span style="border:1px solid black;font-size: 16px; padding: 15px 20px;font-weight:800;">COD - TK {{ $data->total_due }}</span>
                </div>
                <div class="mb-4 mt-4 text-center text-black">
                    NO Return/NO Exchange Please Check before delivery man leave<br>
                    Thank you for keeping trust on us
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('js')
    <script>
        function updateSelectedCounter() {
            let count = document.querySelectorAll(".invoiceCheckbox:checked").length;
            let pill = document.getElementById("woSelectedPill");
            let badge = document.getElementById("woSelectedCountBadge");
            if (badge) badge.textContent = count;
            if (pill) pill.style.display = count > 0 ? 'inline-flex' : 'none';
        }

        let selectAllEl = document.getElementById("selectAll");
        if (selectAllEl) {
            selectAllEl.addEventListener("click", function() {
                document.querySelectorAll(".invoiceCheckbox").forEach(cb => {
                    if (cb.closest('tr') && cb.closest('tr').style.display !== 'none') {
                        cb.checked = this.checked;
                    }
                });
                updateSelectedCounter();
            });
        }

        document.addEventListener("change", function(e) {
            if (e.target && e.target.classList.contains("invoiceCheckbox")) {
                updateSelectedCounter();
            }
        });

        function filterOnlineRows(mode, btnEl) {
            document.querySelectorAll('#woStatusTabs .wo-tab-pill').forEach(b => b.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');

            document.querySelectorAll('.wo-order-row').forEach(row => {
                let isPaid = row.getAttribute('data-paid') === '1';
                let isSent = row.getAttribute('data-sent') === '1';
                let show = true;
                if (mode === 'paid') show = isPaid;
                else if (mode === 'due') show = !isPaid;
                else if (mode === 'sent') show = isSent;
                else if (mode === 'notsent') show = !isSent;
                row.style.display = show ? '' : 'none';
            });
        }

        function openClearDuesModal() {
            let selectedInvoices = document.querySelectorAll(".invoiceCheckbox:checked");

            if (selectedInvoices.length === 0) {
                if (typeof toastMagic !== 'undefined' && toastMagic.error) {
                    toastMagic.error("{{ __('Please select at least one invoice to clear due.') }}");
                } else {
                    alert("{{ __('Please select at least one invoice using checkboxes to clear due.') }}");
                }
                return;
            }

            let ids = [];
            let totalDue = 0;

            selectedInvoices.forEach(cb => {
                ids.push(cb.value);
                let row = cb.closest('tr');
                if (row) {
                    let dueCell = row.querySelector('.invoice-due-val');
                    if (dueCell) {
                        totalDue += parseFloat(dueCell.textContent.replace(/[^0-9.-]+/g, '')) || 0;
                    }
                }
            });

            document.getElementById("selectedInvoiceIdsInput").value = JSON.stringify(ids);
            document.getElementById("modalSelectedCount").textContent = ids.length;
            document.getElementById("modalTotalDue").textContent = "TK " + totalDue.toFixed(2);

            $('#clearDuesModal').modal('show');
        }

        function printSelectedInvoices() {
            let selectedInvoices = document.querySelectorAll(".invoiceCheckbox:checked");

            if (selectedInvoices.length === 0) {
                if (typeof toastMagic !== 'undefined' && toastMagic.error) {
                    toastMagic.error("{{ __('Please select at least one invoice to print.') }}");
                } else {
                    alert("{{ __('Please select at least one invoice to print.') }}");
                }
                return;
            }

            $('.modal').modal('hide');

            setTimeout(() => {
                let printContents = "";
                selectedInvoices.forEach(invoice => {
                    let invoiceId = invoice.value;
                    let invoiceDiv = document.getElementById("printableArea2-" + invoiceId);
                    if (invoiceDiv) {
                        printContents += invoiceDiv.outerHTML + '<div style="page-break-after: always;"></div>';
                    }
                });

                if (printContents) {
                    let originalContents = document.body.innerHTML;
                    document.body.innerHTML = `
                    <html>
                    <head>
                    <title>Bulk Invoice Print</title>
                    <style>
                        @media print {
                            body { font-size: 14px !important; }
                            .print_part2 { width: 100%; page-break-before: always; }
                            .modal, .modal-backdrop { display: none !important; }
                            .list-item { page-break-inside: avoid; }
                            .logo_part img { max-width: 100px !important; height: auto !important; }
                        }
                    </style>
                    </head>
                    <body>` + printContents + `</body></html>`;

                    window.print();
                    document.body.innerHTML = originalContents;
                }
            }, 500);
        }

        function printDiv(divId) {
            var content = document.getElementById(divId).innerHTML;
            var originalContent = document.body.innerHTML;
            document.body.innerHTML = content;
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload();
        }
    </script>
@endpush
