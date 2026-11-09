@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Balance Sheet'))

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - BALANCE SHEET
       ═══════════════════════════════════════════════════════════ */
    .bs-hero-banner {
        background: linear-gradient(135deg, #0b132b 0%, #1e293b 60%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(11, 19, 43, 0.2);
        position: relative;
        overflow: hidden;
    }
    .bs-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(59, 130, 246, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .bs-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .bs-hero-sub {
        font-size: 13px;
        color: #cbd5e1;
        margin-bottom: 0;
        max-width: 680px;
    }
    .fin-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    .dark-theme .fin-filter-card {
        background: #1e293b;
        border-color: #334155;
    }
    .fin-pill-btn {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
    }
    .fin-pill-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }
    .fin-pill-btn.active {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
        color: #ffffff !important;
        border-color: #1d4ed8 !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3) !important;
    }

    /* Equation Banner */
    .equation-banner {
        border-radius: 14px;
        padding: 18px 24px;
        border: 1.5px solid #3b82f6;
        background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
        box-shadow: 0 4px 16px rgba(59, 130, 246, 0.08);
    }
    .equation-banner.unbalanced {
        border-color: #f59e0b;
        background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);
    }

    /* 2-Column Balance Sheet Cards */
    .sheet-card {
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        margin-bottom: 24px;
        overflow: hidden;
    }
    .dark-theme .sheet-card {
        background: #1e293b;
        border-color: #334155;
    }
    .sheet-header {
        padding: 16px 20px;
        font-weight: 800;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .sheet-header-assets {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        color: #ffffff;
    }
    .sheet-header-liabilities {
        background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);
        color: #ffffff;
    }
    .sheet-header-equity {
        background: linear-gradient(135deg, #92400e 0%, #d97706 100%);
        color: #ffffff;
    }

    .sheet-section-title {
        padding: 11px 20px;
        background: #f8fafc;
        font-weight: 800;
        font-size: 12px;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark-theme .sheet-section-title {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .sheet-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .sheet-table td {
        padding: 12px 20px;
        font-size: 13.5px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }
    .dark-theme .sheet-table td {
        border-color: #334155;
    }
    .sheet-subtotal-row td {
        background: #f1f5f9;
        font-weight: 800;
        font-size: 14px;
        border-top: 1.5px solid #cbd5e1;
        border-bottom: 1.5px solid #cbd5e1;
    }
    .dark-theme .sheet-subtotal-row td {
        background: #1e293b;
        color: #f1f5f9;
    }
    .sheet-grand-total td {
        background: #eff6ff;
        font-weight: 900;
        font-size: 16px;
        color: #1e40af;
        padding: 16px 20px;
        border-top: 2.5px solid #2563eb;
        border-bottom: 4px double #2563eb;
    }
    .sheet-grand-total-right td {
        background: #fefce8;
        font-weight: 900;
        font-size: 16px;
        color: #854d0e;
        padding: 16px 20px;
        border-top: 2.5px solid #d97706;
        border-bottom: 4px double #d97706;
    }

    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .card_style { border: none !important; box-shadow: none !important; }
        .print-header { display: block !important; }
    }
    .print-header { display: none; }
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
@endphp

<div class="row">
    <div class="col-12">

        <!-- ══ FINTECH HERO BANNER ══ -->
        <div class="bs-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-briefcase mr-1 text-primary"></i> Statement of Financial Position
                    </span>
                    <span class="badge badge-primary font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="bs-hero-title">{{ __('Corporate Balance Sheet (উদ্বৃত্ত পত্র)') }}</h1>
                <p class="bs-hero-sub">{{ __('Comprehensive snapshot of financial solvency: total corporate assets versus external creditor liabilities and owner equity reserves.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                <button type="button" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print Balance Sheet') }}
                </button>
            </div>
        </div>

        <!-- ══ FILTER CONTROLS ══ -->
        <div class="card fin-filter-card mb-4" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.balance-sheet') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <span class="text-xs font-weight-bold text-muted mr-1 uppercase">{{ __('Range:') }}</span>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
                        </div>
                    </div>

                    <div class="row g-2 align-items-end">
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('As of Date') }}</label>
                            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                        </div>
                        @if($userBranchId == 1)
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Branch') }}</label>
                            <select name="branch_id" class="form-control form-control-sm select2">
                                <option value="">{{ __('All Branches (Consolidated)') }}</option>
                                @foreach($allBranches as $branch)
                                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-md-3 col-6 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-filter mr-1"></i> {{ __('Apply') }}
                            </button>
                            <a href="{{ route('financial.balance-sheet') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ FUNDAMENTAL ACCOUNTING EQUATION BANNER ══ -->
        <div class="equation-banner {{ $isBalanced ? '' : 'unbalanced' }} mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h6 class="font-weight-bold mb-0 text-dark">
                            <i class="feather {{ $isBalanced ? 'icon-check-circle text-success' : 'icon-alert-triangle text-warning' }} mr-1"></i>
                            {{ __('Fundamental Accounting Equation: Total Assets = Liabilities + Shareholder Equity') }}
                        </h6>
                        <span class="badge {{ $isBalanced ? 'badge-success' : 'badge-warning' }} px-2 py-0.5" style="font-size: 11px;">
                            {{ $isBalanced ? '✓ Equation Verified' : 'Variance: ' . number_format($balanceDiff, 2) . ' ' . $currency }}
                        </span>
                    </div>
                    <p class="text-muted small mb-0">
                        {{ __('Total Assets of ') }} <strong>{{ number_format($metrics['totalAssets'], 2) }} {{ $currency }}</strong>
                        {{ __('balances Total Liabilities & Equity of ') }} <strong>{{ number_format($totalLiabilitiesAndEquity, 2) }} {{ $currency }}</strong>.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2" id="h-hide">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>
        </div>

        <!-- Print Header -->
        <div class="print-header p-4 text-center border-bottom mb-3">
            <h2 class="font-weight-bold mb-1">{{ $merchant['name'] }}</h2>
            @if($merchant['address'] || $merchant['phone'])
                <p class="mb-1 text-muted small">{{ $merchant['address'] }}{{ $merchant['phone'] ? ' | 📞 ' . $merchant['phone'] : '' }}</p>
            @endif
            <h4 class="font-weight-bold text-muted mb-1">{{ __('Balance Sheet (Statement of Financial Position)') }}</h4>
            <p class="mb-0 text-muted">{{ __('As of: ') }} {{ date('d M Y', strtotime($endDate)) }}</p>
        </div>

        <!-- ══ 2-COLUMN BALANCE SHEET BENTO ══ -->
        <div class="row g-4">
            <!-- ════ LEFT COLUMN: ASSETS ════ -->
            <div class="col-lg-6 col-12 mb-3">
                <div class="sheet-card">
                    <div class="sheet-header sheet-header-assets">
                        <span><i class="feather icon-briefcase mr-2"></i>{{ __('ASSETS (মোট সম্পদ)') }}</span>
                        <span>{{ number_format($metrics['totalAssets'], 2) }} {{ $currency }}</span>
                    </div>

                    <!-- Current Assets -->
                    <div class="sheet-section-title">
                        <i class="feather icon-disc mr-1 text-primary"></i> {{ __('1. Current Assets (চলতি সম্পদ)') }}
                    </div>
                    <table class="sheet-table">
                        <tbody>
                            @foreach($metrics['bankAccounts'] as $bank)
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ $bank->bank_name }}</div>
                                    <div class="text-xs text-muted">{{ __('A/C: ') }}{{ $bank->account_number }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format(function_exists('bank_balance') ? bank_balance($bank->id) : $bank->balance, 2) }} {{ $currency }}
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ __('Accounts Receivable (প্রাপ্য হিসাব)') }}</div>
                                    <div class="text-xs text-muted">{{ __('Outstanding Customer Credit Dues') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalReceivables'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ __('Merchandise Inventory Asset (মজুদ পণ্য সম্পদ)') }}</div>
                                    <div class="text-xs text-muted">{{ __('Live Stock Valued at Purchase Cost') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalInventoryValue'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Current Assets (মোট চলতি সম্পদ)') }}</td>
                                <td class="text-right font-weight-bold text-primary">
                                    {{ number_format($metrics['totalCurrentAssets'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Non-Current / Fixed Assets -->
                    <div class="sheet-section-title">
                        <i class="feather icon-layers mr-1 text-primary"></i> {{ __('2. Non-Current & Fixed Assets (স্থায়ী সম্পদ)') }}
                    </div>
                    <table class="sheet-table">
                        <tbody>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ __('Property, Equipment & Fixtures') }}</div>
                                    <div class="text-xs text-muted">{{ __('Office Hardware, Fixtures & Equipment') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalFixedAssets'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Non-Current Assets (মোট স্থায়ী সম্পদ)') }}</td>
                                <td class="text-right font-weight-bold text-primary">
                                    {{ number_format($metrics['totalFixedAssets'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <!-- Grand Total Assets -->
                            <tr class="sheet-grand-total">
                                <td class="pl-3 uppercase font-weight-bold">
                                    <i class="feather icon-check-circle mr-1"></i> {{ __('TOTAL ASSETS (সর্বমোট সম্পদ)') }}
                                </td>
                                <td class="text-right font-weight-bold">
                                    {{ number_format($metrics['totalAssets'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ════ RIGHT COLUMN: LIABILITIES & EQUITY ════ -->
            <div class="col-lg-6 col-12 mb-3">
                <!-- LIABILITIES CARD -->
                <div class="sheet-card mb-4">
                    <div class="sheet-header sheet-header-liabilities">
                        <span><i class="feather icon-alert-octagon mr-2"></i>{{ __('LIABILITIES (মোট দায়)') }}</span>
                        <span>{{ number_format($metrics['totalLiabilities'], 2) }} {{ $currency }}</span>
                    </div>

                    <div class="sheet-section-title">
                        <i class="feather icon-disc mr-1 text-danger"></i> {{ __('1. Current Liabilities (চলতি দায়)') }}
                    </div>
                    <table class="sheet-table">
                        <tbody>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ __('Accounts Payable (প্রদেয় হিসাব)') }}</div>
                                    <div class="text-xs text-muted">{{ __('Supplier Dues on Credit Procurement') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold text-danger">
                                    {{ number_format($metrics['totalPayables'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ __('VAT & Tax Payable (প্রদেয় ভ্যাট)') }}</div>
                                    <div class="text-xs text-muted">{{ __('Collected Government Taxes') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold text-danger">
                                    {{ number_format($metrics['totalVat'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Liabilities (মোট চলতি দায়)') }}</td>
                                <td class="text-right font-weight-bold text-danger">
                                    {{ number_format($metrics['totalLiabilities'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- EQUITY CARD -->
                <div class="sheet-card">
                    <div class="sheet-header sheet-header-equity">
                        <span><i class="feather icon-shield mr-2"></i>{{ __("SHAREHOLDER EQUITY (মালিকানা স্বত্ব)") }}</span>
                        <span>{{ number_format($metrics['totalEquity'], 2) }} {{ $currency }}</span>
                    </div>

                    <div class="sheet-section-title">
                        <i class="feather icon-disc mr-1 text-warning"></i> {{ __('2. Capital Reserves & Retained Earnings') }}
                    </div>
                    <table class="sheet-table">
                        <tbody>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ __("Partner Capital Contributions (মূলধন)") }}</div>
                                    <div class="text-xs text-muted">{{ __('Contributed Business Equity') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['ownerEquity'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-dark">{{ __('Retained Earnings / Current Income (সংরক্ষিত আয়)') }}</div>
                                    <div class="text-xs text-muted">{{ __('Cumulative Net Operating Profit') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold {{ $metrics['retainedEarnings'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($metrics['retainedEarnings'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Shareholder Equity (মোট মূলধন তহবিল)') }}</td>
                                <td class="text-right font-weight-bold text-warning">
                                    {{ number_format($metrics['totalEquity'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                            <!-- Grand Total Liabilities & Equity -->
                            <tr class="sheet-grand-total-right">
                                <td class="pl-3 uppercase font-weight-bold">
                                    <i class="feather icon-check-circle mr-1"></i> {{ __('TOTAL LIABILITIES & EQUITY') }}
                                </td>
                                <td class="text-right font-weight-bold">
                                    {{ number_format($totalLiabilitiesAndEquity, 2) }} {{ $currency }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Signature Footer -->
        <div class="card fin-filter-card mt-2">
            <div class="card-footer bg-white p-4">
                <div class="row pt-3 text-center">
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Prepared By (Accountant)') }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Audited By (Finance Controller)') }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Approved By (Managing Director)') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
