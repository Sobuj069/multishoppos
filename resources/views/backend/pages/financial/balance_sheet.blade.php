@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Balance Sheet'))

@push('css')
<style>
    .fin-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .dark-theme .fin-filter-card {
        background: #1e293b;
        border-color: #334155;
    }
    .fin-pill-btn {
        padding: 4px 11px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
        transition: all 0.15s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
    }
    .fin-pill-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }
    .fin-pill-btn.active {
        background: var(--theme-color, #872c00) !important;
        color: #ffffff !important;
        border-color: var(--theme-color, #872c00) !important;
        box-shadow: 0 2px 8px rgba(135, 44, 0, 0.25) !important;
    }
    .dark-theme .fin-pill-btn {
        background: #0f172a;
        border-color: #334155;
        color: #cbd5e1;
    }
    .dark-theme .fin-pill-btn.active {
        background: var(--theme-color, #872c00) !important;
        color: #ffffff !important;
        border-color: var(--theme-color, #872c00) !important;
    }
    .sheet-card {
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        margin-bottom: 20px;
    }
    .dark-theme .sheet-card {
        background: #1e293b;
        border-color: #334155;
    }
    .sheet-header {
        padding: 14px 18px;
        border-bottom: 1.5px solid #e2e8f0;
        font-weight: 800;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .sheet-section-title {
        padding: 10px 18px;
        background: #f8fafc;
        font-weight: 700;
        font-size: 13px;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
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
        padding: 10px 18px;
        font-size: 13.5px;
        border-bottom: 1px solid #f8fafc;
    }
    .dark-theme .sheet-table td {
        border-color: #334155;
    }
    .sheet-subtotal-row td {
        background: #f1f5f9;
        font-weight: 700;
        border-top: 1px solid #cbd5e1;
        border-bottom: 1px solid #cbd5e1;
    }
    .dark-theme .sheet-subtotal-row td {
        background: #1e293b;
        color: #f1f5f9;
    }
    .sheet-grand-total td {
        background: #eef2ff;
        font-weight: 900;
        font-size: 16px;
        color: #3730a3;
        padding: 16px 18px;
        border-top: 2.5px solid #6366f1;
        border-bottom: 4px double #6366f1;
    }
    .dark-theme .sheet-grand-total td {
        background: #1e1b4b;
        color: #c7d2fe;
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
<div class="row">
    <div class="col-12">
        <!-- Filter Header Box -->
        <div class="card fin-filter-card mb-3" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.balance-sheet') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.balance-sheet', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                                <i class="feather icon-printer mr-1"></i> {{ __('Print Balance Sheet') }}
                            </button>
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
                            
                            <a href="{{ route('financial.balance-sheet') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Master Equation Verification Banner -->
        <div class="card fin-filter-card mb-4 border-left border-primary" style="border-left-width: 4px !important;">
            <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h6 class="font-weight-bold mb-1 text-slate-800">
                        <i class="feather icon-check-circle text-success mr-1"></i>
                        {{ __('Fundamental Accounting Equation: Assets = Liabilities + Equity') }}
                    </h6>
                    <p class="text-muted small mb-0">
                        {{ __('Total Assets of ') }} <strong>{{ number_format($metrics['totalAssets'], 2) }}</strong> {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                        {{ __('perfectly balances Total Liabilities & Equity of ') }} <strong>{{ number_format($totalLiabilitiesAndEquity, 2) }}</strong> {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-success px-3 py-2 font-weight-bold font-size-13">
                        <i class="fa fa-shield mr-1"></i> {{ __('Statement Balanced') }}
                    </span>
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>
        </div>

        <div class="print-header p-4 text-center border-bottom mb-3">
            <h2 class="font-weight-bold mb-1">{{ get_setting('com_name') ?? 'Business Name' }}</h2>
            @if(get_setting('com_address') || get_setting('com_phone'))
                <p class="mb-1 text-muted small">{{ get_setting('com_address') }}{{ get_setting('com_phone') ? ' | 📞 ' . get_setting('com_phone') : '' }}</p>
            @endif
            <h4 class="font-weight-bold text-muted mb-1">{{ __('Balance Sheet (Statement of Financial Position)') }}</h4>
            <p class="mb-0 text-muted">{{ __('As of: ') }} {{ date('d M Y', strtotime($endDate)) }}</p>
        </div>

        <!-- 2-Column Balance Sheet Structure -->
        <div class="row g-4">
            <!-- Left Side: ASSETS -->
            <div class="col-lg-6 col-12">
                <div class="sheet-card">
                    <div class="sheet-header bg-primary text-white">
                        <span><i class="feather icon-briefcase mr-2"></i>{{ __('ASSETS') }}</span>
                        <span>{{ number_format($metrics['totalAssets'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>

                    <!-- Current Assets Section -->
                    <div class="sheet-section-title">
                        <i class="feather icon-disc mr-1 text-primary"></i> {{ __('Current Assets (Liquid)') }}
                    </div>
<table class="sheet-table">
                        <tbody>
                            @foreach($metrics['bankAccounts'] as $bank)
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ $bank->bank_name }}</div>
                                    <div class="text-xs text-muted">{{ __('A/C: ') }}{{ $bank->account_number }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format(function_exists('bank_balance') ? bank_balance($bank->id) : $bank->balance, 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            @endforeach
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ __('Accounts Receivable') }}</div>
                                    <div class="text-xs text-muted">{{ __('Pending Customer Credit Dues') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalReceivables'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ __('Merchandise Inventory Asset') }}</div>
                                    <div class="text-xs text-muted">{{ __('Live Stock Valued at Purchase Cost') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalInventoryValue'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Current Assets') }}</td>
                                <td class="text-right font-weight-bold text-primary">
                                    {{ number_format($metrics['totalCurrentAssets'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Non-Current / Fixed Assets Section -->
                    <div class="sheet-section-title">
                        <i class="feather icon-layers mr-1 text-primary"></i> {{ __('Non-Current & Fixed Assets') }}
                    </div>
                    <table class="sheet-table">
                        <tbody>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ __('Property, Equipment & Machinery') }}</div>
                                    <div class="text-xs text-muted">{{ __('Office Hardware, Furniture & Fixtures') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalFixedAssets'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Non-Current Assets') }}</td>
                                <td class="text-right font-weight-bold text-primary">
                                    {{ number_format($metrics['totalFixedAssets'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <!-- Grand Total Assets -->
                            <tr class="sheet-grand-total">
                                <td class="pl-3 uppercase">{{ __('TOTAL ASSETS') }}</td>
                                <td class="text-right">
                                    {{ number_format($metrics['totalAssets'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right Side: LIABILITIES & EQUITY -->
            <div class="col-lg-6 col-12">
                <!-- LIABILITIES -->
                <div class="sheet-card">
                    <div class="sheet-header bg-danger text-white">
                        <span><i class="feather icon-alert-octagon mr-2"></i>{{ __('LIABILITIES') }}</span>
                        <span>{{ number_format($metrics['totalLiabilities'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>

                    <div class="sheet-section-title">
                        <i class="feather icon-disc mr-1 text-danger"></i> {{ __('Current Liabilities') }}
                    </div>
                    <table class="sheet-table">
                        <tbody>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ __('Accounts Payable') }}</div>
                                    <div class="text-xs text-muted">{{ __('Supplier Dues on Credit Purchases') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalPayables'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ __('VAT & Tax Payable') }}</div>
                                    <div class="text-xs text-muted">{{ __('Collected Government Taxes') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['totalVat'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Liabilities') }}</td>
                                <td class="text-right font-weight-bold text-danger">
                                    {{ number_format($metrics['totalLiabilities'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- EQUITY -->
                <div class="sheet-card">
                    <div class="sheet-header bg-warning text-dark">
                        <span><i class="feather icon-shield mr-2"></i>{{ __("OWNER'S EQUITY") }}</span>
                        <span>{{ number_format($metrics['totalEquity'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>

                    <div class="sheet-section-title">
                        <i class="feather icon-disc mr-1 text-warning"></i> {{ __('Capital & Reserves') }}
                    </div>
                    <table class="sheet-table">
                        <tbody>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ __("Owner's Capital & Partner Investments") }}</div>
                                    <div class="text-xs text-muted">{{ __('Contributed Business Equity') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold">
                                    {{ number_format($metrics['ownerEquity'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="pl-4">
                                    <div class="font-weight-bold text-slate-800">{{ __('Retained Earnings (Net Profit)') }}</div>
                                    <div class="text-xs text-muted">{{ __('Cumulative Net Operating Profit') }}</div>
                                </td>
                                <td class="text-right font-weight-semibold {{ $metrics['retainedEarnings'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($metrics['retainedEarnings'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <tr class="sheet-subtotal-row">
                                <td class="pl-3 font-weight-bold">{{ __('Total Equity') }}</td>
                                <td class="text-right font-weight-bold text-warning">
                                    {{ number_format($metrics['totalEquity'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                            <!-- Grand Total Liabilities & Equity -->
                            <tr class="sheet-grand-total">
                                <td class="pl-3 uppercase">{{ __('TOTAL LIABILITIES & EQUITY') }}</td>
                                <td class="text-right">
                                    {{ number_format($totalLiabilitiesAndEquity, 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
