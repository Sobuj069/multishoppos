@extends('backend.layouts.master')
@section('section-title', __('Invoice'))
@section('page-title', __('Invoice List'))

@if (check_permission('invoice.create'))
    @section('action-button')
        <a href="{{ route('invoice.create') }}" class="btn btn-primary btn-sm rounded-lg font-weight-bold shadow-sm">
            <i class="feather icon-plus mr-1"></i>
            {{ __('New Sale (POS Invoice)') }}
        </a>
    @endsection
@endif

@push('css')
    <style>
        /* ═══════════════════════════════════════════════════════════
           FINTECH ENTERPRISE SALES INVOICE SUITE - MODERN UI
           ═══════════════════════════════════════════════════════════ */
        .inv-hero-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.2);
            position: relative;
            overflow: hidden;
        }
        .inv-hero-banner::after {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(129, 140, 248, 0.25) 0%, rgba(129, 140, 248, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .inv-hero-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #ffffff;
            margin-bottom: 6px;
        }
        .inv-hero-sub {
            font-size: 13px;
            color: #cbd5e1;
            margin-bottom: 0;
            max-width: 680px;
        }

        /* 4-KPI Bento Cards */
        .inv-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .inv-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
        }
        .dark-theme .inv-kpi-card, body.dark-theme .inv-kpi-card {
            background: #1e293b;
            border-color: #334155;
        }
        .inv-kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        .inv-kpi-blue::before { background: #3b82f6; }
        .inv-kpi-purple::before { background: #8b5cf6; }
        .inv-kpi-green::before { background: #10b981; }
        .inv-kpi-rose::before { background: #ef4444; }

        .inv-kpi-label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 6px;
        }
        .dark-theme .inv-kpi-label, body.dark-theme .inv-kpi-label {
            color: #94a3b8;
        }
        .inv-kpi-val {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
            line-height: 1.2;
        }
        .inv-kpi-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 6px;
        }

        /* Filter Card */
        .inv-filter-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }
        .dark-theme .inv-filter-card, body.dark-theme .inv-filter-card {
            background: #1e293b;
            border-color: #334155;
        }

        /* Modern Table Card */
        .inv-table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
            overflow: visible !important;
        }
        .dark-theme .inv-table-card, body.dark-theme .inv-table-card,
        .dark-theme .inv-filter-card, body.dark-theme .inv-filter-card {
            background: #181438 !important;
            border-color: #334155 !important;
        }
        .dark-theme .inv-filter-card .input-group-text.bg-white,
        body.dark-theme .inv-filter-card .input-group-text.bg-white {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #cbd5e1 !important;
        }
        .dark-theme .barcode-filter-input,
        body.dark-theme .barcode-filter-input {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #ffffff !important;
        }

        /* Bulletproof Table Styling (Fixes White Row Bug in Dark Mode) */
        .inv-master-table {
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            margin-bottom: 0 !important;
        }
        .inv-master-table thead th {
            background: #f8fafc !important;
            color: #334155 !important;
            font-size: 12px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            padding: 14px 16px !important;
            border-top: none !important;
            border-bottom: 2px solid #e2e8f0 !important;
            border-left: none !important;
            border-right: none !important;
        }
        .dark-theme .inv-master-table thead th,
        body.dark-theme .inv-master-table thead th {
            background: #0f172a !important;
            color: #94a3b8 !important;
            border-bottom: 2px solid #334155 !important;
        }

        body:not(.dark-theme) .inv-master-table tbody tr {
            background-color: #ffffff !important;
            transition: all 0.15s ease !important;
        }
        body:not(.dark-theme) .inv-master-table tbody tr:hover {
            background-color: #f8fafc !important;
        }
        body:not(.dark-theme) .inv-master-table tbody td {
            padding: 13px 16px !important;
            font-size: 13.5px !important;
            vertical-align: middle !important;
            border-top: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            border-left: none !important;
            border-right: none !important;
            color: #1e293b !important;
        }

        .dark-theme .inv-master-table,
        body.dark-theme .inv-master-table {
            background-color: #181438 !important;
        }
        .dark-theme .inv-master-table tbody tr,
        body.dark-theme .inv-master-table tbody tr,
        .dark-theme .inv-master-table tbody tr td,
        body.dark-theme .inv-master-table tbody tr td,
        .dark-theme .inv-master-table tbody tr:nth-of-type(odd) td,
        body.dark-theme .inv-master-table tbody tr:nth-of-type(odd) td {
            background-color: #181438 !important;
            border-bottom: 1px solid #334155 !important;
            color: #f1f5f9 !important;
        }
        .dark-theme .inv-master-table tbody tr:nth-of-type(even) td,
        body.dark-theme .inv-master-table tbody tr:nth-of-type(even) td {
            background-color: #1d1944 !important;
            border-bottom: 1px solid #334155 !important;
            color: #f1f5f9 !important;
        }
        .dark-theme .inv-master-table tbody tr:hover,
        body.dark-theme .inv-master-table tbody tr:hover,
        .dark-theme .inv-master-table tbody tr:hover td,
        body.dark-theme .inv-master-table tbody tr:hover td {
            background-color: #272259 !important;
            color: #ffffff !important;
        }

        .dark-theme .inv-master-table td .text-dark,
        body.dark-theme .inv-master-table td .text-dark,
        .dark-theme .inv-master-table .text-dark,
        body.dark-theme .inv-master-table .text-dark,
        .dark-theme .text-dark,
        body.dark-theme .text-dark {
            color: #f1f5f9 !important;
        }

        .inv-code-badge {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            font-weight: 700;
            padding: 4px 10px;
            background: #eff6ff;
            border-radius: 8px;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
        }
        .inv-code-badge:hover {
            background: #dbeafe;
            color: #1d4ed8;
            transform: scale(1.02);
        }
        .dark-theme .inv-code-badge, body.dark-theme .inv-code-badge {
            background: #0f172a;
            color: #93c5fd;
            border-color: #1e3a8a;
        }

        /* Status Badges */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 800;
            border-radius: 9999px;
            line-height: 1.3;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        .badge-status.badge-paid {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .badge-status.badge-partial {
            background-color: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .badge-status.badge-due {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .badge-status.badge-returned {
            background-color: #fdf2f8;
            color: #be185d;
            border: 1px solid #fbcfe8;
        }

        .dark-theme .badge-status.badge-paid, body.dark-theme .badge-status.badge-paid {
            background-color: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.3);
        }
        .dark-theme .badge-status.badge-partial, body.dark-theme .badge-status.badge-partial {
            background-color: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border-color: rgba(245, 158, 11, 0.3);
        }
        .dark-theme .badge-status.badge-due, body.dark-theme .badge-status.badge-due {
            background-color: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.3);
        }

        /* Action Dropdown */
        .btn-invoice-action {
            background-color: #f8fafc;
            color: #334155;
            border: 1px solid #cbd5e1;
            font-weight: 700;
            font-size: 12px;
            padding: 5px 12px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-invoice-action:hover {
            background-color: #f1f5f9;
            color: #0f172a;
            border-color: #94a3b8;
        }
        .dark-theme .btn-invoice-action, body.dark-theme .btn-invoice-action {
            background-color: #0f172a;
            color: #e2e8f0;
            border-color: #334155;
        }
        .dark-theme .btn-invoice-action:hover, body.dark-theme .btn-invoice-action:hover {
            background-color: #334155;
            color: #ffffff;
        }

        /* Modern Dropdown */
        .dropdown-menu-modern {
            min-width: 190px;
            padding: 6px;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            z-index: 1050;
        }
        .dark-theme .dropdown-menu-modern, body.dark-theme .dropdown-menu-modern {
            background-color: #0f172a !important;
            border-color: #334155 !important;
        }
        .dropdown-menu-modern .dropdown-item {
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            border-radius: 8px;
            display: flex;
            align-items: center;
            transition: all 0.15s ease;
        }
        .dark-theme .dropdown-menu-modern .dropdown-item, body.dark-theme .dropdown-menu-modern .dropdown-item {
            color: #cbd5e1;
        }
        .dropdown-menu-modern .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .dark-theme .dropdown-menu-modern .dropdown-item:hover, body.dark-theme .dropdown-menu-modern .dropdown-item:hover {
            background-color: #1e293b;
            color: #ffffff;
        }

        /* Footer Row */
        .inv-footer-row td {
            background: #f8fafc !important;
            font-weight: 800 !important;
            padding: 15px 16px !important;
            border-top: 2px solid #cbd5e1 !important;
            border-bottom: 2px solid #cbd5e1 !important;
        }
        .dark-theme .inv-footer-row td, body.dark-theme .inv-footer-row td {
            background: #0f172a !important;
            border-color: #334155 !important;
        }

        @media print {
            #h-hide, .app-sidebar, .app-topbar, .footer, .action-btns { display: none !important; }
            .contentbar { padding: 0 !important; margin: 0 !important; }
            .inv-table-card { border: none !important; box-shadow: none !important; }
        }
    </style>
@endpush

@section('content')
@php
    $currency = empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency');
    $merchant = function_exists('get_current_merchant_info') ? get_current_merchant_info() : [
        'name' => get_setting('com_name') ?: 'Business Enterprise',
        'address' => get_setting('com_address') ?: '',
        'phone' => get_setting('com_phone') ?: '',
        'email' => get_setting('com_email') ?: '',
    ];

    // Compute totals for current dataset
    $total_paid = 0;
    $total_amt = 0;
    $total_due = 0;
    foreach($invoices as $invItem) {
        $total_paid += (float)$invItem->total_paid;
        $total_amt += (float)$invItem->total_amount;
        $total_due += (float)$invItem->total_due;
    }
@endphp

<div class="row">
    <div class="col-12">

        <!-- ══ FINTECH SALES HERO BANNER ══ -->
        <div class="inv-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-shopping-cart mr-1 text-primary"></i> POS Sales Ledger
                    </span>
                    <span class="badge badge-primary font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="inv-hero-title">{{ __('Sales Invoice Management Hub (বিক্রয় ইনভয়েস তালিকা)') }}</h1>
                <p class="inv-hero-sub">{{ __('Track customer billing history, due receivables, exchange adjustments, payment receipts, and print official invoices.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                @if (check_permission('invoice.create'))
                    <a href="{{ route('invoice.create') }}" class="btn btn-warning text-dark font-weight-bold btn-sm rounded-lg shadow-sm">
                        <i class="feather icon-plus mr-1"></i> {{ __('Create New Sale (POS)') }}
                    </a>
                @endif
                <button type="button" class="btn btn-outline-light btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print List') }}
                </button>
            </div>
        </div>

        <!-- ══ 4 REAL-TIME SALES KPI BENTO CARDS ══ -->
        <div class="row g-3 mb-4">
            <!-- 1. Total Invoices Count -->
            <div class="col-xl-3 col-md-6 col-12 mb-2">
                <div class="inv-kpi-card inv-kpi-blue">
                    <div>
                        <div class="inv-kpi-label text-primary">
                            <i class="feather icon-file-text mr-1"></i> {{ __('Total Invoices Billed') }}
                        </div>
                        <div class="inv-kpi-val text-primary">
                            {{ $invoices->total() }}
                            <span class="text-xs font-weight-normal text-muted">{{ __('Invoices') }}</span>
                        </div>
                    </div>
                    <div class="inv-kpi-sub">{{ __('Total customer transactions logged') }}</div>
                </div>
            </div>

            <!-- 2. Gross Billed Revenue -->
            <div class="col-xl-3 col-md-6 col-12 mb-2">
                <div class="inv-kpi-card inv-kpi-purple">
                    <div>
                        <div class="inv-kpi-label" style="color: #7c3aed;">
                            <i class="feather icon-trending-up mr-1"></i> {{ __('Gross Billed Revenue') }}
                        </div>
                        <div class="inv-kpi-val" style="color: #6d28d9;">
                            {{ number_format($total_amt, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="inv-kpi-sub">{{ __('Cumulative total sales volume') }}</div>
                </div>
            </div>

            <!-- 3. Total Collected / Paid -->
            <div class="col-xl-3 col-md-6 col-12 mb-2">
                <div class="inv-kpi-card inv-kpi-green">
                    <div>
                        <div class="inv-kpi-label text-success">
                            <i class="feather icon-check-circle mr-1"></i> {{ __('Total Collected (Paid)') }}
                        </div>
                        <div class="inv-kpi-val text-success">
                            +{{ number_format($total_paid, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="inv-kpi-sub">{{ __('Cleared cash & bank sales collections') }}</div>
                </div>
            </div>

            <!-- 4. Total Outstanding Due -->
            <div class="col-xl-3 col-md-6 col-12 mb-2">
                <div class="inv-kpi-card inv-kpi-rose">
                    <div>
                        <div class="inv-kpi-label text-danger">
                            <i class="feather icon-alert-circle mr-1"></i> {{ __('Outstanding Customer Due') }}
                        </div>
                        <div class="inv-kpi-val text-danger">
                            {{ number_format($total_due, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="inv-kpi-sub">{{ __('Accounts receivable pending recovery') }}</div>
                </div>
            </div>
        </div>

        <!-- ══ MODERN FILTER BAR ══ -->
        <div class="card inv-filter-card" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('invoice.index') }}" method="GET">
                    <div class="row g-2 align-items-end">
                        <!-- Date Range -->
                        <div class="col-xl-2 col-md-3 col-6 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('Start Date') }}</label>
                            <input type="date" class="form-control form-control-sm" name="startDate" value="{{ $startDate }}" />
                        </div>
                        <div class="col-xl-2 col-md-3 col-6 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('End Date') }}</label>
                            <input type="date" class="form-control form-control-sm" name="endDate" value="{{ $endDate }}" />
                        </div>

                        <!-- Smart Search -->
                        <div class="col-xl-2 col-md-3 col-12 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('Barcode / Invoice') }}</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="feather icon-search text-muted"></i></span>
                                </div>
                                <input type="text" placeholder="{{ __('Barcode / Invoice No') }}" name="barcode"
                                    value="{{ $barcode ?? ($invoice_no ?? '') }}" class="form-control barcode-filter-input" data-barcode-input>
                            </div>
                        </div>

                        <!-- Customer -->
                        <div class="col-xl-2 col-md-3 col-6 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('Customer') }}</label>
                            <select name="customer_id" class="select2 form-control form-control-sm">
                                <option value="">{{ __('All Customers') }}</option>
                                @foreach ($allCustomer as $item)
                                    <option value="{{ $item->id }}" {{ $customer_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }} {{ $item->phone ? '(' . $item->phone . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Product -->
                        <div class="col-xl-2 col-md-4 col-6 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('Product') }}</label>
                            <select name="product_id" class="select2 form-control form-control-sm">
                                <option value="">{{ __('All Products') }}</option>
                                @foreach ($allProduct as $item)
                                    <option value="{{ $item->id }}" {{ $product_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category -->
                        <div class="col-xl-2 col-md-4 col-6 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('Category') }}</label>
                            <select name="category_id" class="select2 form-control form-control-sm">
                                <option value="">{{ __('All Categories') }}</option>
                                @foreach ($allCategory as $item)
                                    <option value="{{ $item->id }}" {{ $category_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Supplier -->
                        <div class="col-xl-2 col-md-4 col-6 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('Supplier') }}</label>
                            <select name="supplier_id" class="select2 form-control form-control-sm">
                                <option value="">{{ __('All Suppliers') }}</option>
                                @foreach ($allSupplier as $item)
                                    <option value="{{ $item->id }}" {{ $supplier_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if (env('APP_IMEI') == 'yes')
                        <div class="col-xl-2 col-md-4 col-6 mb-2">
                            <label class="font-weight-bold text-muted small mb-1">{{ __('IMEI') }}</label>
                            <input type="text" placeholder="{{ __('Enter IMEI') }}" name="imei" value="{{ $imei }}" class="form-control form-control-sm">
                        </div>
                        @endif

                        <!-- Filter & Reset Buttons -->
                        <div class="col-xl-2 col-md-4 col-12 mb-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-filter mr-1"></i> {{ __('Apply') }}
                            </button>
                            <a href="{{ route('invoice.index') }}" class="btn btn-light btn-sm flex-fill font-weight-bold border">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ INVOICE LIST MASTER TABLE CARD ══ -->
        <div class="inv-table-card">
            <!-- Header bar with Title & Export Toolbar -->
            <div class="card-header bg-transparent py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-dark" style="font-size: 15px;">{{ __('Sales Invoices & Receipts') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        {{ $invoices->total() }} {{ __('Total Billed Records') }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <!-- Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table inv-master-table mb-0" id="datatable-buttons">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ __('#SL') }}</th>
                                <th style="width: 120px;">{{ __('Date') }}</th>
                                <th style="width: 150px;">{{ __('Invoice No') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th class="text-right" style="width: 140px;">{{ __('Total Amount') }}</th>
                                <th class="text-right" style="width: 130px;">{{ __('Total Paid') }}</th>
                                <th class="text-right" style="width: 130px;">{{ __('Total Due') }}</th>
                                <th class="text-center" style="width: 120px;">{{ __('Status') }}</th>
                                <th class="text-center action-btns" style="width: 110px;">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $key => $data)
                                @php
                                    $return_tbl = App\Models\ReturnTbl::where('invoice_id', $data->id)->first();
                                    $customerName = $data->customer?->name ?: __('Unknown Customer');
                                    $customerPhone = $data->customer?->phone ?: '';
                                @endphp
                                <tr>
                                    <!-- #SL -->
                                    <td class="text-center font-weight-bold text-muted">{{ $key + 1 }}</td>

                                    <!-- Date -->
                                    <td>
                                        <div class="font-weight-semibold text-dark">{{ date('d M Y', strtotime($data->date)) }}</div>
                                        <div class="text-xs text-muted">{{ date('h:i A', strtotime($data->created_at)) }}</div>
                                    </td>

                                    <!-- Invoice No with Details trigger -->
                                    <td>
                                        <a href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}" class="inv-code-badge" title="{{ __('Click to preview full details') }}">
                                            <i class="feather icon-file-text mr-1"></i> {{ $data->invoice_no }}
                                        </a>
                                        @if(!empty($data->consignment_id))
                                            <div><span class="badge badge-light border mt-1" style="font-size: 10px; font-family: monospace;">CID: {{ $data->consignment_id }}</span></div>
                                        @endif
                                    </td>

                                    <!-- Customer Profile -->
                                    <td>
                                        <div class="font-weight-bold text-dark" style="font-size: 14px;">{{ $customerName }}</div>
                                        @if($customerPhone)
                                            <div class="text-xs text-muted"><i class="feather icon-phone mr-1"></i>{{ $customerPhone }}</div>
                                        @endif
                                    </td>

                                    <!-- Total Amount -->
                                    <td class="text-right">
                                        <span class="font-weight-bold text-dark" style="font-size: 14.5px;">
                                            {{ number_format((float)$data->total_amount, 2) }}
                                        </span>
                                        <span class="text-xs text-muted ml-1">{{ $currency }}</span>
                                    </td>

                                    <!-- Total Paid -->
                                    <td class="text-right">
                                        <span class="font-weight-bold text-success" style="font-size: 14.5px;">
                                            {{ number_format((float)$data->total_paid, 2) }}
                                        </span>
                                        <span class="text-xs text-muted ml-1">{{ $currency }}</span>
                                    </td>

                                    <!-- Total Due -->
                                    <td class="text-right">
                                        @if((float)$data->total_due > 0)
                                            <span class="font-weight-bold text-danger" style="font-size: 14.5px;">
                                                {{ number_format((float)$data->total_due, 2) }}
                                            </span>
                                            <span class="text-xs text-muted ml-1">{{ $currency }}</span>
                                        @else
                                            <span class="text-muted font-weight-normal">0.00</span>
                                        @endif
                                    </td>

                                    <!-- Status Pill -->
                                    <td class="text-center">
                                        @if ($data->status == 2)
                                            <span class="badge-status badge-returned"><i class="feather icon-corner-up-left"></i> {{ __('Returned') }}</span>
                                        @elseif ($data->total_due <= 0 && $data->total_paid > 0)
                                            <span class="badge-status badge-paid"><i class="feather icon-check-circle"></i> {{ __('Paid') }}</span>
                                        @elseif ($data->total_paid > 0 && $data->total_due > 0)
                                            <span class="badge-status badge-partial"><i class="feather icon-clock"></i> {{ __('Partial') }}</span>
                                        @else
                                            <span class="badge-status badge-due"><i class="feather icon-alert-circle"></i> {{ __('Due') }}</span>
                                        @endif

                                        @if ($data->is_edited == 1 || $data->edit_status == 'edited')
                                            <div class="mt-1"><span class="badge badge-light border text-primary" style="font-size: 10px;"><i class="feather icon-edit-2 mr-0.5"></i> {{ __('Edited') }}</span></div>
                                        @elseif($data->is_edited == 2 || $data->edit_status == 'exchange')
                                            <div class="mt-1"><span class="badge badge-light border text-purple" style="font-size: 10px;"><i class="feather icon-refresh-cw mr-0.5"></i> {{ __('Exchange') }}</span></div>
                                        @endif
                                    </td>

                                    <!-- Actions Dropdown -->
                                    <td class="text-center action-btns">
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-invoice-action dropdown-toggle" type="button"
                                                id="dropdownMenuButton-{{ $data->id }}" data-toggle="dropdown" data-boundary="window">
                                                <i class="feather icon-more-horizontal mr-1 text-muted"></i> {{ __('Action') }}
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right shadow border-0 dropdown-menu-modern" aria-labelledby="dropdownMenuButton-{{ $data->id }}">
                                                <a class="dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal-{{ $data->id }}">
                                                    <i class="feather icon-eye text-info mr-2"></i> <span>{{ __('View Details') }}</span>
                                                </a>

                                                <a class="dropdown-item" href="{{ route('invoice.print', ['id' => $data->id, 'design' => 'a4']) }}" target="_blank" style="font-weight: 700; color: #1e3a8a;">
                                                    <i class="feather icon-file-text text-primary mr-2"></i> <span>{{ __('Print A4 Invoice') }}</span>
                                                </a>

                                                <a class="dropdown-item" href="{{ route('invoice.print', ['id' => $data->id, 'design' => 'pos']) }}" target="_blank">
                                                    <i class="feather icon-printer text-success mr-2"></i> <span>{{ __('Print POS Thermal (80mm)') }}</span>
                                                </a>

                                                <a class="dropdown-item" href="{{ route('invoice.print', ['id' => $data->id, 'design' => 'a5']) }}" target="_blank">
                                                    <i class="feather icon-file text-secondary mr-2"></i> <span>{{ __('Print A5 Invoice') }}</span>
                                                </a>

                                                @if ($data->total_due > 0 && is_ssl_enabled_for_branch($data->branch_id))
                                                    <a class="dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#paymentQrModal-{{ $data->id }}" style="font-weight: 600; color: #0284c7;">
                                                        <i class="feather icon-maximize-2 text-info mr-2"></i> <span>{{ __('Payment QR Code') }}</span>
                                                    </a>
                                                @endif

                                                @if (check_permission('invoice.edit'))
                                                    @if ($return_tbl?->invoice_id == $data->id)
                                                        <a class="dropdown-item text-muted disabled" href="#" onclick="alert('{{ __('This invoice has returns and cannot be edited. Please delete the return first.') }}'); return false;">
                                                            <i class="feather icon-edit text-muted mr-2"></i> <span>{{ __('Edit & Exchange') }}</span> <small class="badge badge-warning ml-auto">{{ __('Returned') }}</small>
                                                        </a>
                                                    @else
                                                        <a class="dropdown-item" href="{{ route('inv.edit', $data->id) }}">
                                                            <i class="feather icon-edit text-primary mr-2"></i> <span>{{ __('Edit & Exchange') }}</span>
                                                        </a>
                                                    @endif
                                                @endif

                                                @if (check_permission('invoice.pay') && $data->total_due > 0)
                                                    <a class="dropdown-item" href="{{ url('invoice/pay/' . $data->id) }}">
                                                        <i class="feather icon-dollar-sign text-success mr-2"></i> <span>{{ __('Pay Due') }}</span>
                                                    </a>
                                                @endif

                                                @if ($data->total_due > 0 && is_ssl_enabled_for_branch($data->branch_id))
                                                    <a class="dropdown-item" href="{{ route('payment.sslcommerz.checkout', $data->unique_id ?: $data->id) }}" target="_blank" style="color: #e2136e; font-weight: 700;">
                                                        <i class="feather icon-credit-card mr-2" style="color: #e2136e;"></i> <span>{{ __('Pay Online (bKash/Nagad)') }}</span>
                                                    </a>
                                                    <a class="dropdown-item" href="javascript:void(0)" onclick="navigator.clipboard.writeText('{{ route('payment.sslcommerz.checkout', $data->unique_id ?: $data->id) }}'); if(typeof toastr !== 'undefined'){ toastr.success('Online Payment Link copied!'); } else { alert('Online Payment Link copied!'); }">
                                                        <i class="feather icon-copy text-primary mr-2"></i> <span>{{ __('Copy Pay Link') }}</span>
                                                    </a>
                                                @endif

                                                @if ($data->isOnlineBilled())
                                                    <a class="dropdown-item" href="{{ route('receipt.digital', $data->unique_id ?: ($data->invoice_no ?: $data->id)) }}" target="_blank">
                                                        <i class="feather icon-smartphone text-info mr-2"></i> <span>{{ __('Digital E-Receipt') }}</span>
                                                    </a>
                                                @endif

                                                <div class="dropdown-divider my-1"></div>

                                                @if (check_permission('return.create') || check_permission('return.sale') || check_permission('invoice.return'))
                                                    <a href="{{ url('return/sale/' . $data->id) }}" class="dropdown-item text-danger">
                                                        <i class="feather icon-corner-up-left mr-2"></i> <span>{{ __('Return') }}</span>
                                                    </a>
                                                @endif

                                                @if (check_permission('invoice.destroy'))
                                                    <a href="#" class="dropdown-item text-danger" data-toggle="modal"
                                                        data-target="#deleteModal-{{ $data->id }}">
                                                        <i class="feather icon-trash-2 mr-2"></i> <span>{{ __('Delete') }}</span>
                                                        @if ($return_tbl?->invoice_id == $data->id)
                                                            <small class="badge badge-warning ml-auto">{{ __('Returned') }}</small>
                                                        @endif
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">
                                        <i class="feather icon-file-text" style="font-size: 36px; color: #cbd5e1;"></i>
                                        <p class="mt-2 mb-0">{{ __('No Sales Invoices found matching the filter criteria.') }}</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($invoices) > 0)
                            <tfoot>
                                <tr class="inv-footer-row text-right">
                                    <td colspan="4" class="text-right font-weight-bold uppercase">{{ __('Page Total:') }}</td>
                                    <td class="text-right font-weight-bold text-dark" style="font-size: 14.5px;">{{ number_format($total_amt, 2) }} {{ $currency }}</td>
                                    <td class="text-right font-weight-bold text-success" style="font-size: 14.5px;">+{{ number_format($total_paid, 2) }} {{ $currency }}</td>
                                    <td class="text-right font-weight-bold text-danger" style="font-size: 14.5px;">{{ number_format($total_due, 2) }} {{ $currency }}</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                <!-- Modals rendered outside table -->
                @foreach ($invoices as $data)
                    @php
                        $return_tbl = App\Models\ReturnTbl::where('invoice_id', $data->id)->first();
                    @endphp

                    {{-- Return amount modal  --}}
                    <form action="{{ route('invoice.return.amount', $data->id) }}" method="POST">
                        @csrf
                        <x-edit-modal title="{{ __('Payment Amount') }}" sizeClass="modal-md" id="{{ $data->id }}">
                            <div class="mt-2 col-md-12">
                                <label class="form-label font-weight-bold">{{ __('Date') }}</label>
                                <input type="date" class="form-control" value="{{ date('Y-m-d') }}" name="date">
                                <div class="error">
                                    {{ (isset($errors) && $errors->has('date')) ? $errors->first('date') : '' }}
                                </div>
                            </div>
                            <div class="mt-2 col-md-12">
                                <label class="form-label font-weight-bold">{{ __('Bank Account *') }}</label>
                                @php
                                    $bank_accounts = App\Models\BankAccount::where('status', 1)
                                        ->orderBy('bank_name', 'asc')
                                        ->get();
                                @endphp
                                <select class="select2 form-control" name="bank_id">
                                    @foreach ($bank_accounts as $bank_account)
                                        <option value="{{ $bank_account->id }}">
                                            {{ $bank_account->bank_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mt-2 col-md-12">
                                <input type="hidden" name="return_cus_amount" value="{{ $data->total_paid }}">
                                <label for="return_paid_amount" class="form-label fw-bold">{{ __('Amount *') }}</label>
                                <input type="number" class="form-control" min="1" step="any" required placeholder="{{ __('Enter Amount') }}" name="return_paid_amount" value="{{ abs($data->total_paid) }}">
                                <div class="error">
                                    {{ (isset($errors) && $errors->has('return_paid_amount')) ? $errors->first('return_paid_amount') : '' }}
                                </div>
                            </div>
                        </x-edit-modal>
                    </form>

                    {{-- Delete modal --}}
                    <form action="{{ route('invoice.destroy', $data->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <x-delete-modal title="{{ __('Invoice') }}" id="{{ $data->id }}" />
                    </form>

                    {{-- Details Modal --}}
                    @include('backend.pages.invoice.details-modal', ['data' => $data])

                    {{-- Payment QR Code Modal (Only for unpaid invoices with SSL active) --}}
                    @if ($data->total_due > 0 && is_ssl_enabled_for_branch($data->branch_id))
                        @include('backend.pages.invoice.qr-payment-modal', ['data' => $data])
                    @endif
                @endforeach
            </div>

            <!-- Pagination Bar -->
            @if($invoices->hasPages())
                <div class="card-footer bg-white py-3 px-3 border-top d-flex justify-content-center">
                    {{ $invoices->onEachSide(1)->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
