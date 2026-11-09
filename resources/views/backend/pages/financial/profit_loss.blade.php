@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Profit & Loss Statement'))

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
    .pl-kpi-card {
        border-radius: 14px;
        padding: 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    .dark-theme .pl-kpi-card {
        background: #1e293b;
        border-color: #334155;
    }
    .statement-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .statement-section-header {
        background: #f8fafc;
        font-weight: 800;
        font-size: 13.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #1e293b;
        padding: 12px 16px;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .dark-theme .statement-section-header {
        background: #0f172a;
        color: #f1f5f9;
        border-color: #334155;
    }
    .statement-row td {
        padding: 10px 16px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark-theme .statement-row td {
        border-color: #334155;
    }
    .statement-subtotal-row {
        background: #f1f5f9;
        font-weight: 700;
        font-size: 14px;
        color: #0f172a;
    }
    .dark-theme .statement-subtotal-row {
        background: #1e293b;
        color: #f8fafc;
    }
    .statement-subtotal-row td {
        padding: 12px 16px;
        border-top: 1.5px solid #cbd5e1;
        border-bottom: 1.5px solid #cbd5e1;
    }
    .statement-highlight-row {
        background: #eef2ff;
        font-weight: 800;
        font-size: 15px;
        color: #3730a3;
    }
    .dark-theme .statement-highlight-row {
        background: #1e1b4b;
        color: #c7d2fe;
    }
    .statement-highlight-row td {
        padding: 14px 16px;
        border-top: 2px solid #6366f1;
        border-bottom: 2px solid #6366f1;
    }
    .statement-profit-row {
        background: #ecfdf5;
        font-weight: 900;
        font-size: 16px;
        color: #065f46;
    }
    .dark-theme .statement-profit-row {
        background: #064e3b;
        color: #a7f3d0;
    }
    .statement-loss-row {
        background: #fef2f2;
        font-weight: 900;
        font-size: 16px;
        color: #991b1b;
    }
    .dark-theme .statement-loss-row {
        background: #7f1d1d;
        color: #fecaca;
    }
    .statement-profit-row td, .statement-loss-row td {
        padding: 16px;
        border-top: 2.5px solid #10b981;
        border-bottom: 2.5px solid #10b981;
    }
    .statement-loss-row td {
        border-color: #ef4444 !important;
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
                <form action="{{ route('financial.profit-loss') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                                <i class="feather icon-printer mr-1"></i> {{ __('Print Income Statement') }}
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
                            
                            <a href="{{ route('financial.profit-loss') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Top KPI Overview Cards -->
        <div class="row g-3 mb-3">
            <div class="col-xl-3 col-md-6 col-6">
                <div class="pl-kpi-card border-left border-primary" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Net Sales Revenue') }}</div>
                    <div class="h4 font-weight-bold text-primary mb-0 mt-1">
                        {{ number_format($metrics['netSales'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('Gross Sales: ') }} {{ number_format($metrics['grossSales'], 2) }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="pl-kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Cost of Goods Sold (COGS)') }}</div>
                    <div class="h4 font-weight-bold text-warning mb-0 mt-1">
                        {{ number_format($metrics['totalCogs'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('Gross COGS - Returns + Damages') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="pl-kpi-card border-left border-info" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Operating Expenses') }}</div>
                    <div class="h4 font-weight-bold text-info mb-0 mt-1">
                        {{ number_format($metrics['totalOperatingExpenses'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs text-muted mt-1">{{ __('General: ') }} {{ number_format($metrics['generalExpensesTotal'], 2) }} | {{ __('Ads: ') }} {{ number_format($metrics['adCostsTotal'], 2) }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="pl-kpi-card border-left {{ $metrics['netProfit'] >= 0 ? 'border-success' : 'border-danger' }}" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Net Profit / (Loss)') }}</div>
                    <div class="h4 font-weight-bold {{ $metrics['netProfit'] >= 0 ? 'text-success' : 'text-danger' }} mb-0 mt-1">
                        {{ number_format($metrics['netProfit'], 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
                    </div>
                    <div class="text-xs font-weight-bold {{ $metrics['netProfit'] >= 0 ? 'text-success' : 'text-danger' }} mt-1">
                        {{ __('Net Margin: ') }} {{ number_format($metrics['netMarginPercent'], 1) }}%
                    </div>
                </div>
            </div>
        </div>

        <!-- Formal Income Statement Master Table -->
        <div class="card fin-filter-card">
            <div class="print-header p-4 text-center border-bottom">
                <h2 class="font-weight-bold mb-1">{{ get_setting('com_name') ?? 'Business Name' }}</h2>
                @if(get_setting('com_address') || get_setting('com_phone'))
                    <p class="mb-1 text-muted small">{{ get_setting('com_address') }}{{ get_setting('com_phone') ? ' | 📞 ' . get_setting('com_phone') : '' }}</p>
                @endif
                <h4 class="font-weight-bold text-muted mb-1">{{ __('Profit & Loss Statement (Income Statement)') }}</h4>
                <p class="mb-0 text-muted">{{ __('For the period: ') }} {{ date('d M Y', strtotime($startDate)) }} {{ __('to') }} {{ date('d M Y', strtotime($endDate)) }}</p>
            </div>

            <div class="card-header bg-transparent py-2.5 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-slate-800" style="font-size: 15px;">{{ __('Profit & Loss Statement') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <div class="card-body p-0">
<table class="statement-table">
                    <tbody>
                        <!-- 1. OPERATING REVENUE -->
                        <tr>
                            <td colspan="2" class="statement-section-header">
                                <i class="feather icon-arrow-up-right text-success mr-2"></i>{{ __('1. Operating Revenue') }}
                            </td>
                        </tr>
                        <tr class="statement-row">
                            <td class="pl-4">{{ __('Gross Invoiced Sales Revenue') }}</td>
                            <td class="text-right font-weight-semibold" style="width: 240px;">
                                {{ number_format($metrics['grossSales'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        <tr class="statement-row">
                            <td class="pl-4 text-danger">{{ __('Less: Sales Returns & Refund Deductions') }}</td>
                            <td class="text-right text-danger font-weight-semibold">
                                ({{ number_format($metrics['salesReturns'], 2) }}) {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        <tr class="statement-subtotal-row">
                            <td class="pl-3 font-weight-bold">{{ __('Net Operating Revenue') }}</td>
                            <td class="text-right font-weight-bold text-primary" style="font-size: 15px;">
                                {{ number_format($metrics['netSales'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>

                        <!-- 2. COST OF GOODS SOLD -->
                        <tr>
                            <td colspan="2" class="statement-section-header">
                                <i class="feather icon-shopping-cart text-warning mr-2"></i>{{ __('2. Cost of Goods Sold (COGS)') }}
                            </td>
                        </tr>
                        <tr class="statement-row">
                            <td class="pl-4">{{ __('Direct Purchase Cost of Invoiced Products') }}</td>
                            <td class="text-right font-weight-semibold">
                                {{ number_format($metrics['grossCogs'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        <tr class="statement-row">
                            <td class="pl-4 text-success">{{ __('Less: Purchase Cost of Returned Items') }}</td>
                            <td class="text-right text-success font-weight-semibold">
                                ({{ number_format($metrics['returnsCogs'], 2) }}) {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        @if($metrics['damageCost'] > 0)
                        <tr class="statement-row">
                            <td class="pl-4 text-warning">{{ __('Add: Inventory Damage & Product Losses') }}</td>
                            <td class="text-right text-warning font-weight-semibold">
                                {{ number_format($metrics['damageCost'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        @endif
                        <tr class="statement-subtotal-row">
                            <td class="pl-3 font-weight-bold">{{ __('Total Cost of Goods Sold') }}</td>
                            <td class="text-right font-weight-bold text-warning" style="font-size: 15px;">
                                {{ number_format($metrics['totalCogs'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>

                        <!-- 3. GROSS PROFIT -->
                        <tr class="statement-highlight-row">
                            <td class="pl-3">
                                <strong>{{ __('GROSS PROFIT') }}</strong>
                                <span class="badge badge-primary ml-2 font-weight-bold">{{ __('Margin: ') }} {{ number_format($metrics['grossMarginPercent'], 1) }}%</span>
                            </td>
                            <td class="text-right font-weight-bold text-indigo-700" style="font-size: 16px;">
                                {{ number_format($metrics['grossProfit'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>

                        <!-- 4. OPERATING EXPENSES -->
                        <tr>
                            <td colspan="2" class="statement-section-header">
                                <i class="feather icon-file-text text-danger mr-2"></i>{{ __('3. Operating Expenses') }}
                            </td>
                        </tr>
                        @forelse($metrics['expensesByCategory'] as $expCat)
                        <tr class="statement-row">
                            <td class="pl-4">{{ $expCat->category_name ?? __('General Expense') }}</td>
                            <td class="text-right font-weight-semibold">
                                {{ number_format($expCat->total_amount, 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        @empty
                        <tr class="statement-row">
                            <td class="pl-4 text-muted">{{ __('General Operating & Office Expenses') }}</td>
                            <td class="text-right font-weight-semibold">
                                {{ number_format($metrics['generalExpensesTotal'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        @endforelse

                        @if($metrics['adCostsTotal'] > 0)
                        <tr class="statement-row">
                            <td class="pl-4">{{ __('Marketing, Advertising & Campaign Costs') }}</td>
                            <td class="text-right font-weight-semibold">
                                {{ number_format($metrics['adCostsTotal'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        @endif

                        @if($metrics['payrollTotal'] > 0)
                        <tr class="statement-row">
                            <td class="pl-4">{{ __('Employee Salaries, Allowances & Payroll') }}</td>
                            <td class="text-right font-weight-semibold">
                                {{ number_format($metrics['payrollTotal'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                        @endif

                        <tr class="statement-subtotal-row">
                            <td class="pl-3 font-weight-bold">{{ __('Total Operating Expenses') }}</td>
                            <td class="text-right font-weight-bold text-danger" style="font-size: 15px;">
                                {{ number_format($metrics['totalOperatingExpenses'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>

                        <!-- 5. NET PROFIT / LOSS -->
                        <tr class="{{ $metrics['netProfit'] >= 0 ? 'statement-profit-row' : 'statement-loss-row' }}">
                            <td class="pl-3">
                                <span>{{ $metrics['netProfit'] >= 0 ? __('NET OPERATING PROFIT (EBIT)') : __('NET OPERATING LOSS') }}</span>
                                <span class="badge {{ $metrics['netProfit'] >= 0 ? 'badge-success' : 'badge-danger' }} ml-2 font-weight-bold">
                                    {{ __('Net Margin: ') }} {{ number_format($metrics['netMarginPercent'], 1) }}%
                                </span>
                            </td>
                            <td class="text-right">
                                <span>{{ number_format($metrics['netProfit'], 2) }}</span> {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
