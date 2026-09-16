@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Chart of Accounts'))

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
    .fin-kpi-card {
        border-radius: 14px;
        padding: 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: transform 0.2s;
    }
    .fin-kpi-card:hover {
        transform: translateY(-2px);
    }
    .dark-theme .fin-kpi-card {
        background: #1e293b;
        border-color: #334155;
    }
    .fin-table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }
    .fin-table thead th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        font-size: 12.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        border-bottom: 2px solid #cbd5e1;
    }
    .dark-theme .fin-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .fin-table tbody td {
        padding: 12px 14px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dark-theme .fin-table tbody td {
        border-color: #334155;
    }
    .type-badge {
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-block;
    }
    .type-Asset { background: #e0e7ff; color: #3730a3; }
    .type-Liability { background: #fee2e2; color: #991b1b; }
    .type-Equity { background: #fef3c7; color: #92400e; }
    .type-Revenue { background: #dcfce7; color: #166534; }
    .type-Expense { background: #ffedd5; color: #9a3412; }
    
    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .card_style { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Filter Header Box -->
        <div class="card fin-filter-card mb-3" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.chart-of-accounts') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                                <i class="feather icon-printer mr-1"></i> {{ __('Print Statement') }}
                            </button>
                        </div>
                    </div>

                    <div class="row g-2 align-items-end">
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('End Date') }}</label>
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
                            
                            <a href="{{ route('financial.chart-of-accounts') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- 5-Pillar Accounting Metric Overview -->
        <div class="row g-3 mb-3">
            <div class="col-xl-2 col-md-4 col-6">
                <div class="fin-kpi-card border-left border-primary" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('1. Assets') }}</div>
                    <div class="h5 font-weight-bold text-primary mb-0 mt-1">
                        {{ number_format($metrics['totalAssets'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('Bank + Due + Stock + Assets') }}</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="fin-kpi-card border-left border-danger" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('2. Liabilities') }}</div>
                    <div class="h5 font-weight-bold text-danger mb-0 mt-1">
                        {{ number_format($metrics['totalLiabilities'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('Supplier Dues + VAT') }}</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="fin-kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('3. Equity') }}</div>
                    <div class="h5 font-weight-bold text-warning mb-0 mt-1">
                        {{ number_format($metrics['totalEquity'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('Owner Capital + Earnings') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="fin-kpi-card border-left border-success" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('4. Net Sales Revenue') }}</div>
                    <div class="h5 font-weight-bold text-success mb-0 mt-1">
                        {{ number_format($metrics['netSales'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('Gross Sales - Returns') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12">
                <div class="fin-kpi-card border-left border-info" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('5. Total Expenses') }}</div>
                    <div class="h5 font-weight-bold text-info mb-0 mt-1">
                        {{ number_format($metrics['totalOperatingExpenses'] + $metrics['totalCogs'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('COGS + Operating + Ads + Salaries') }}</div>
                </div>
            </div>
        </div>

        <!-- Chart of Accounts Master Table -->
        <div class="card fin-filter-card">
            <div class="card-header bg-transparent py-2.5 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-slate-800" style="font-size: 15px;">{{ __('Chart of Accounts') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table fin-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 100px;">{{ __('Code') }}</th>
                                <th>{{ __('Account Name & Description') }}</th>
                                <th style="width: 140px;">{{ __('Class Type') }}</th>
                                <th style="width: 160px;">{{ __('Category') }}</th>
                                <th style="width: 130px;" class="text-center">{{ __('Normal Balance') }}</th>
                                <th style="width: 180px;" class="text-right">{{ __('Current Balance') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($accounts as $acc)
                            <tr>
                                <td>
                                    <span class="font-weight-bold text-indigo-600 font-monospace">{{ $acc['code'] }}</span>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-slate-800">{{ $acc['name'] }}</div>
                                    <div class="text-xs text-muted">{{ $acc['notes'] }}</div>
                                </td>
                                <td>
                                    <span class="type-badge type-{{ $acc['type'] }}">{{ $acc['type'] }}</span>
                                </td>
                                <td>
                                    <span class="text-xs font-weight-semibold text-slate-600">{{ $acc['category'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $acc['normal_balance'] == 'Debit' ? 'badge-info' : 'badge-secondary' }} px-2 py-1 font-weight-bold">
                                        {{ $acc['normal_balance'] }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="font-weight-bold {{ $acc['balance'] < 0 ? 'text-danger' : 'text-slate-900' }}" style="font-size: 14.5px;">
                                        {{ number_format($acc['balance'], 2) }}
                                    </span>
                                    <span class="text-xs text-muted ml-1">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
