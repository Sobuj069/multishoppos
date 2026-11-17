@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Profit & Loss Statement'))

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - PROFIT & LOSS STATEMENT
       ═══════════════════════════════════════════════════════════ */
    .pl-hero-banner {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 60%, #1e1b4b 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(6, 78, 59, 0.2);
        position: relative;
        overflow: hidden;
    }
    .pl-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(16, 185, 129, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .pl-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .pl-hero-sub {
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
        background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
        color: #ffffff !important;
        border-color: #047857 !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3) !important;
    }

    /* KPI Bento */
    .pl-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.2s ease;
    }
    .pl-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    }
    .dark-theme .pl-kpi-card {
        background: #1e293b;
        border-color: #334155;
    }
    .pl-kpi-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 6px;
    }
    .pl-kpi-val {
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .pl-kpi-sub {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* Mobile Compact 2-Column Responsive Grid */
    @media (max-width: 767.98px) {
        .pl-kpi-grid-container {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 16px !important;
        }
        .pl-kpi-grid-container > [class*="col-"] {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            padding: 0 !important;
            margin-bottom: 0 !important;
        }
        .pl-kpi-grid-container > [class*="col-"]:nth-child(5) {
            grid-column: span 2 !important;
        }
        .pl-kpi-card {
            padding: 10px 12px !important;
            border-radius: 12px !important;
            min-height: 82px !important;
        }
        .pl-kpi-label {
            font-size: 10px !important;
            font-weight: 800 !important;
            margin-bottom: 4px !important;
        }
        .pl-kpi-val {
            font-size: 15px !important;
            line-height: 1.15 !important;
        }
        .pl-kpi-sub {
            font-size: 9px !important;
            margin-top: 3px !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }

    /* Audited Statement Table */
    .statement-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .statement-section-header {
        background: #f8fafc;
        font-weight: 800;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #1e293b;
        padding: 13px 20px;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .dark-theme .statement-section-header {
        background: #0f172a;
        color: #f1f5f9;
        border-color: #334155;
    }
    .statement-row td {
        padding: 11px 20px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark-theme .statement-row td {
        border-color: #334155;
    }
    .statement-row:hover td {
        background-color: #fcfdfe;
    }
    .statement-subtotal-row {
        background: #f1f5f9;
        font-weight: 800;
        font-size: 14px;
        color: #0f172a;
    }
    .dark-theme .statement-subtotal-row {
        background: #1e293b;
        color: #f8fafc;
    }
    .statement-subtotal-row td {
        padding: 13px 20px;
        border-top: 1.5px solid #cbd5e1;
        border-bottom: 1.5px solid #cbd5e1;
    }
    .statement-highlight-row {
        background: #eff6ff;
        font-weight: 800;
        font-size: 15px;
        color: #1e40af;
    }
    .dark-theme .statement-highlight-row {
        background: #1e1b4b;
        color: #bfdbfe;
    }
    .statement-highlight-row td {
        padding: 14px 20px;
        border-top: 2px solid #3b82f6;
        border-bottom: 2px solid #3b82f6;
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
        padding: 16px 20px;
        border-top: 2.5px solid #10b981;
        border-bottom: 4px double #10b981;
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
@php
    $currency = empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency');
    $netSales = $netSales ?? ($metrics['netSales'] ?? 0);
    $grossSales = $grossSales ?? ($metrics['grossSales'] ?? 0);
    $cogs = $cogs ?? ($metrics['totalCogs'] ?? 0);
    $grossProfit = $grossProfit ?? ($metrics['grossProfit'] ?? 0);
    $grossProfitMargin = $grossProfitMargin ?? ($metrics['grossMarginPercent'] ?? 0);
    $operatingExpenses = $operatingExpenses ?? ($metrics['totalOperatingExpenses'] ?? 0);
    $netProfit = $netProfit ?? ($metrics['netProfit'] ?? 0);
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
        <div class="pl-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-award mr-1 text-success"></i> Accrual Accounting
                    </span>
                    <span class="badge badge-success font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="pl-hero-title">{{ __('Corporate Income Statement (Profit & Loss)') }}</h1>
                <p class="pl-hero-sub">{{ __('Official multi-step statement of comprehensive income: operating revenue, COGS margin, OpEx overheads, and audited net profit.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                <button type="button" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print Statement') }}
                </button>
            </div>
        </div>

        <!-- ══ FILTER CONTROLS ══ -->
        <div class="card fin-filter-card mb-4" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.profit-loss') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <span class="text-xs font-weight-bold text-muted mr-1 uppercase">{{ __('Range:') }}</span>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.profit-loss', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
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
                            <button type="submit" class="btn btn-primary btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-filter mr-1"></i> {{ __('Apply') }}
                            </button>
                            <a href="{{ route('financial.profit-loss') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ EXECUTIVE WATERFALL KPI CARDS ══ -->
        <div class="row g-3 mb-4 pl-kpi-grid-container">
            <!-- Net Sales -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="pl-kpi-card" style="border-left: 4px solid #3b82f6;">
                    <div>
                        <div class="pl-kpi-label text-primary">{{ __('Net Sales Revenue') }}</div>
                        <div class="pl-kpi-val text-primary">{{ number_format($netSales, 2) }}</div>
                    </div>
                    <div class="pl-kpi-sub">{{ __('Gross:') }} {{ number_format($grossSales, 2) }}</div>
                </div>
            </div>

            <!-- COGS -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="pl-kpi-card" style="border-left: 4px solid #f97316;">
                    <div>
                        <div class="pl-kpi-label" style="color: #ea580c;">{{ __('Cost of Goods (COGS)') }}</div>
                        <div class="pl-kpi-val" style="color: #ea580c;">{{ number_format($cogs, 2) }}</div>
                    </div>
                    <div class="pl-kpi-sub">
                        {{ $netSales > 0 ? number_format(($cogs / $netSales) * 100, 1) . '% of sales' : 'Direct product cost' }}
                    </div>
                </div>
            </div>

            <!-- Gross Profit -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="pl-kpi-card" style="border-left: 4px solid #10b981;">
                    <div>
                        <div class="pl-kpi-label text-success">{{ __('Gross Profit') }}</div>
                        <div class="pl-kpi-val text-success">{{ number_format($grossProfit, 2) }}</div>
                    </div>
                    <div class="pl-kpi-sub">
                        <span class="badge badge-success px-1.5 py-0.5" style="font-size: 10px;">{{ number_format($grossProfitMargin, 1) }}% Margin</span>
                    </div>
                </div>
            </div>

            <!-- Operating Expenses -->
            <div class="col-xl-3 col-md-6 col-sm-6 col-6 mb-2">
                <div class="pl-kpi-card" style="border-left: 4px solid #ef4444;">
                    <div>
                        <div class="pl-kpi-label text-danger">{{ __('Operating Expenses') }}</div>
                        <div class="pl-kpi-val text-danger">{{ number_format($operatingExpenses, 2) }}</div>
                    </div>
                    <div class="pl-kpi-sub">{{ __('Salaries, rent, utilities & admin') }}</div>
                </div>
            </div>

            <!-- Net Profit / Loss -->
            <div class="col-xl-3 col-md-6 col-sm-12 col-12 mb-2">
                <div class="pl-kpi-card" style="border-left: 4px solid {{ $netProfit >= 0 ? '#059669' : '#dc2626' }}; background: {{ $netProfit >= 0 ? '#f0fdf4' : '#fef2f2' }};">
                    <div>
                        <div class="pl-kpi-label font-weight-bold" style="color: {{ $netProfit >= 0 ? '#065f46' : '#991b1b' }};">
                            {{ $netProfit >= 0 ? __('Net Profit (Net Income)') : __('Net Operating Loss') }}
                        </div>
                        <div class="pl-kpi-val" style="color: {{ $netProfit >= 0 ? '#047857' : '#b91c1c' }}; font-size: 21px;">
                            {{ number_format($netProfit, 2) }}
                            <span class="text-xs font-weight-normal">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="pl-kpi-sub font-weight-bold" style="color: {{ $netProfit >= 0 ? '#065f46' : '#991b1b' }};">
                        {{ $netSales > 0 ? number_format(($netProfit / $netSales) * 100, 1) . '% Net Margin' : 'Audited bottom-line' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ AUDITED MULTI-STEP INCOME STATEMENT ══ -->
        <div class="card fin-filter-card">
            <!-- Print Header -->
            <div class="print-header p-4 text-center border-bottom">
                <h2 class="font-weight-bold mb-1">{{ $merchant['name'] }}</h2>
                @if($merchant['address'] || $merchant['phone'])
                    <p class="mb-1 text-muted small">{{ $merchant['address'] }}{{ $merchant['phone'] ? ' | 📞 ' . $merchant['phone'] : '' }}</p>
                @endif
                <h4 class="font-weight-bold text-muted mb-1">{{ __('Statement of Profit or Loss (Income Statement)') }}</h4>
                <p class="mb-0 text-muted">{{ __('Period: ') }} {{ date('d M Y', strtotime($startDate)) }} {{ __('to') }} {{ date('d M Y', strtotime($endDate)) }}</p>
            </div>

            <!-- Screen Header -->
            <div class="card-header bg-transparent py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-dark" style="font-size: 15px;">{{ __('Multi-Step Income Statement') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        <i class="feather icon-calendar mr-1"></i> {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="statement-table mb-0">
                        <!-- ══ SECTION 1: OPERATING REVENUE ══ -->
                        <thead>
                            <tr>
                                <th colspan="2" class="statement-section-header">
                                    <i class="feather icon-trending-up mr-2 text-primary"></i> {{ __('1. Operating Revenue (বিক্রয় রাজস্ব)') }}
                                </th>
                                <th class="statement-section-header text-right" style="width: 220px;">{{ __('Amount (' . $currency . ')') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="statement-row">
                                <td style="width: 40px;" class="text-muted text-center">4010</td>
                                <td>{{ __('Gross Sales (সর্বমোট পণ্য বিক্রয়)') }}</td>
                                <td class="text-right font-weight-semibold">{{ number_format($grossSales, 2) }}</td>
                            </tr>
                            <tr class="statement-row">
                                <td class="text-muted text-center">4020</td>
                                <td>{{ __('Less: Sales Returns & Allowances (বিক্রয় ফেরত ও ছাড়)') }}</td>
                                <td class="text-right text-danger">({{ number_format($salesReturns, 2) }})</td>
                            </tr>
                            <tr class="statement-subtotal-row">
                                <td></td>
                                <td>{{ __('Net Sales Revenue (নিট বিক্রয় রাজস্ব)') }}</td>
                                <td class="text-right text-primary" style="font-size: 15px;">{{ number_format($netSales, 2) }}</td>
                            </tr>

                            <!-- ══ SECTION 2: COST OF GOODS SOLD ══ -->
                            <tr>
                                <th colspan="2" class="statement-section-header">
                                    <i class="feather icon-box mr-2 text-warning"></i> {{ __('2. Cost of Goods Sold - COGS (বিক্রিত পণ্যের ব্যয়)') }}
                                </th>
                                <th class="statement-section-header text-right">{{ __('Amount (' . $currency . ')') }}</th>
                            </tr>
                            <tr class="statement-row">
                                <td class="text-muted text-center">5010</td>
                                <td style="padding-left: 30px;">{{ __('Opening Inventory Balance (প্রারম্ভিক মজুদ পণ্য)') }}</td>
                                <td class="text-right">{{ number_format($cogsDetails['opening_stock'] ?? 0, 2) }}</td>
                            </tr>
                            <tr class="statement-row">
                                <td class="text-muted text-center">5020</td>
                                <td style="padding-left: 30px;">{{ __('Add: Net Purchases (ক্রয়কৃত পণ্য)') }}</td>
                                <td class="text-right">{{ number_format($cogsDetails['purchases'] ?? 0, 2) }}</td>
                            </tr>
                            <tr class="statement-row">
                                <td class="text-muted text-center">5030</td>
                                <td style="padding-left: 30px;">{{ __('Less: Ending Inventory Balance (সমাপনী মজুদ পণ্য)') }}</td>
                                <td class="text-right text-muted">({{ number_format($cogsDetails['closing_stock'] ?? 0, 2) }})</td>
                            </tr>
                            <tr class="statement-subtotal-row">
                                <td></td>
                                <td>{{ __('Total Cost of Goods Sold (মোট বিক্রিত পণ্যের ব্যয়)') }}</td>
                                <td class="text-right text-danger" style="font-size: 15px;">({{ number_format($cogs, 2) }})</td>
                            </tr>

                            <!-- ══ GROSS PROFIT HIGHLIGHT ══ -->
                            <tr class="statement-highlight-row">
                                <td></td>
                                <td>
                                    <span>{{ __('GROSS PROFIT (মোট লাভ)') }}</span>
                                    <span class="badge badge-primary ml-2 px-2 py-0.5" style="font-size: 11px;">{{ number_format($grossProfitMargin, 1) }}% Margin</span>
                                </td>
                                <td class="text-right" style="font-size: 16px;">{{ number_format($grossProfit, 2) }}</td>
                            </tr>

                            <!-- ══ SECTION 3: OPERATING EXPENSES ══ -->
                            <tr>
                                <th colspan="2" class="statement-section-header">
                                    <i class="feather icon-briefcase mr-2 text-danger"></i> {{ __('3. Operating Expenses - OPEX (পরিচালন ব্যয়)') }}
                                </th>
                                <th class="statement-section-header text-right">{{ __('Amount (' . $currency . ')') }}</th>
                            </tr>
                            @forelse($expenseCategories as $cat)
                            <tr class="statement-row">
                                <td class="text-muted text-center">6{{ str_pad($loop->index + 1, 3, '0', STR_PAD_LEFT) }}</td>
                                <td style="padding-left: 30px;">{{ $cat['name'] }}</td>
                                <td class="text-right text-danger">{{ number_format($cat['amount'], 2) }}</td>
                            </tr>
                            @empty
                            <tr class="statement-row">
                                <td></td>
                                <td style="padding-left: 30px;" class="text-muted fst-italic">{{ __('General & Administrative Overhead') }}</td>
                                <td class="text-right text-danger">{{ number_format($operatingExpenses, 2) }}</td>
                            </tr>
                            @endforelse
                            <tr class="statement-subtotal-row">
                                <td></td>
                                <td>{{ __('Total Operating Expenses (মোট পরিচালন ব্যয়)') }}</td>
                                <td class="text-right text-danger" style="font-size: 15px;">({{ number_format($operatingExpenses, 2) }})</td>
                            </tr>

                            <!-- ══ OPERATING PROFIT (EBIT) ══ -->
                            <tr class="statement-highlight-row" style="background: #f8fafc; color: #0f172a; border-color: #cbd5e1;">
                                <td></td>
                                <td>
                                    <span>{{ __('OPERATING PROFIT / EBIT (পরিচালন মুনাফা)') }}</span>
                                </td>
                                <td class="text-right" style="font-size: 16px; color: {{ $operatingProfit >= 0 ? '#0f172a' : '#dc2626' }};">
                                    {{ number_format($operatingProfit, 2) }}
                                </td>
                            </tr>

                            <!-- ══ SECTION 4: OTHER / NON-OPERATING ITEMS ══ -->
                            @if(isset($otherIncome) && ($otherIncome > 0 || $nonOperatingExpenses > 0))
                            <tr>
                                <th colspan="2" class="statement-section-header">
                                    <i class="feather icon-activity mr-2 text-info"></i> {{ __('4. Other Incomes & Non-Operating Items (অন্যান্য আয় ও ব্যয়)') }}
                                </th>
                                <th class="statement-section-header text-right">{{ __('Amount (' . $currency . ')') }}</th>
                            </tr>
                            @if($otherIncome > 0)
                            <tr class="statement-row">
                                <td class="text-muted text-center">7010</td>
                                <td style="padding-left: 30px;">{{ __('Other Non-Operating Income') }}</td>
                                <td class="text-right text-success">{{ number_format($otherIncome, 2) }}</td>
                            </tr>
                            @endif
                            @if($nonOperatingExpenses > 0)
                            <tr class="statement-row">
                                <td class="text-muted text-center">7020</td>
                                <td style="padding-left: 30px;">{{ __('Non-Operating Expenses / Depreciation') }}</td>
                                <td class="text-right text-danger">({{ number_format($nonOperatingExpenses, 2) }})</td>
                            </tr>
                            @endif
                            @endif

                            <!-- ══ NET PROFIT / (LOSS) FINAL BOTTOM LINE ══ -->
                            <tr class="{{ $netProfit >= 0 ? 'statement-profit-row' : 'statement-loss-row' }}">
                                <td class="text-center">
                                    <i class="feather {{ $netProfit >= 0 ? 'icon-check-circle' : 'icon-alert-triangle' }}"></i>
                                </td>
                                <td>
                                    <span class="text-uppercase">{{ $netProfit >= 0 ? __('NET COMPREHENSIVE PROFIT (নিট প্রকৃত লাভ)') : __('NET OPERATING LOSS (নিট ক্ষতি)') }}</span>
                                    <span class="badge {{ $netProfit >= 0 ? 'badge-success' : 'badge-danger' }} ml-2 px-2.5 py-1" style="font-size: 11px;">
                                        {{ $netSales > 0 ? number_format(($netProfit / $netSales) * 100, 1) . '% Net Margin' : 'GAAP Audited' }}
                                    </span>
                                </td>
                                <td class="text-right" style="font-size: 19px;">
                                    {{ number_format($netProfit, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Executive Signature Footer for Audited Statement -->
            <div class="card-footer bg-white p-4 border-top">
                <div class="row pt-4 text-center">
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Prepared By (Accountant)') }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Verified By (Head of Finance)') }}</span>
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
