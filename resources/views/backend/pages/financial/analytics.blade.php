@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Financial Analytics & Ratios'))

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - FINANCIAL ANALYTICS
       ═══════════════════════════════════════════════════════════ */
    .fa-hero-banner {
        background: linear-gradient(135deg, #090d16 0%, #1e1b4b 60%, #312e81 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(9, 13, 22, 0.25);
        position: relative;
        overflow: hidden;
    }
    .fa-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(168, 85, 247, 0.25) 0%, rgba(168, 85, 247, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .fa-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .fa-hero-sub {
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
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
        color: #ffffff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3) !important;
    }

    /* Ratio Cards */
    .ratio-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .ratio-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    .dark-theme .ratio-card {
        background: #1e293b;
        border-color: #334155;
    }
    .ratio-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }
    .ratio-card-1::before { background: #3b82f6; }
    .ratio-card-2::before { background: #10b981; }
    .ratio-card-3::before { background: #f59e0b; }
    .ratio-card-4::before { background: #8b5cf6; }
    .ratio-card-5::before { background: #06b6d4; }

    .ratio-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
    }
    .ratio-val {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .ratio-sub {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* Mobile Compact 2-Column Responsive Grid */
    @media (max-width: 767.98px) {
        .ratio-grid-container {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 16px !important;
        }
        .ratio-grid-container > [class*="col-"] {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            padding: 0 !important;
            margin-bottom: 0 !important;
        }
        .ratio-grid-container > [class*="col-"]:nth-child(5) {
            grid-column: span 2 !important;
        }
        .ratio-card {
            padding: 10px 12px !important;
            border-radius: 12px !important;
            min-height: 82px !important;
        }
        .ratio-card::before {
            width: 4px !important;
        }
        .ratio-label {
            font-size: 10px !important;
            font-weight: 800 !important;
            letter-spacing: 0.2px !important;
            margin-bottom: 4px !important;
        }
        .ratio-val {
            font-size: 16px !important;
            line-height: 1.15 !important;
        }
        .ratio-sub {
            font-size: 9px !important;
            margin-top: 3px !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }

    /* Analytics Chart Container */
    .analytics-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        margin-bottom: 24px;
    }
    .dark-theme .analytics-card {
        background: #1e293b;
        border-color: #334155;
    }

    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .card_style { border: none !important; box-shadow: none !important; }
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
@endphp

<div class="row">
    <div class="col-12">

        <!-- ══ FINTECH HERO BANNER ══ -->
        <div class="fa-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-activity mr-1 text-primary"></i> CFO Financial Intelligence
                    </span>
                    <span class="badge badge-primary font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="fa-hero-title">{{ __('Financial Analytics & Ratio Intelligence (আর্থিক বিশ্লেষণ)') }}</h1>
                <p class="fa-hero-sub">{{ __('Liquidity health, operating margins, capital efficiency benchmarks, cash flow simulation, and multi-month trends.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                <button type="button" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print Analytics') }}
                </button>
            </div>
        </div>

        <!-- ══ FILTER CONTROLS ══ -->
        <div class="card fin-filter-card mb-4" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.analytics') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <span class="text-xs font-weight-bold text-muted mr-1 uppercase">{{ __('Range:') }}</span>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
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
                            <a href="{{ route('financial.analytics') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ 5 CORE FINANCIAL HEALTH RATIOS ══ -->
        <div class="row g-3 mb-4 ratio-grid-container">
            <!-- 1. Gross Margin -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="ratio-card ratio-card-1">
                    <div>
                        <div class="ratio-label">
                            <span>{{ __('Gross Margin') }}</span>
                            <span class="badge badge-light px-1.5 py-0.5" style="font-size: 10px;">Target &gt;30%</span>
                        </div>
                        <div class="ratio-val text-primary">{{ number_format($metrics['grossMarginPercent'], 1) }}%</div>
                    </div>
                    <div class="ratio-sub">{{ __('Gross Profit / Net Revenue') }}</div>
                </div>
            </div>

            <!-- 2. Net Profit Margin -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="ratio-card ratio-card-2">
                    <div>
                        <div class="ratio-label">
                            <span>{{ __('Net Margin') }}</span>
                            <span class="badge {{ $metrics['netMarginPercent'] >= 10 ? 'badge-success' : 'badge-warning' }} px-1.5 py-0.5" style="font-size: 10px;">
                                {{ $metrics['netMarginPercent'] >= 10 ? 'Healthy' : 'Moderate' }}
                            </span>
                        </div>
                        <div class="ratio-val {{ $metrics['netMarginPercent'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($metrics['netMarginPercent'], 1) }}%
                        </div>
                    </div>
                    <div class="ratio-sub">{{ __('Net Income / Net Revenue') }}</div>
                </div>
            </div>

            <!-- 3. Expense Ratio -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="ratio-card ratio-card-3">
                    <div>
                        <div class="ratio-label">
                            <span>{{ __('Expense Ratio') }}</span>
                            <span class="badge badge-light px-1.5 py-0.5" style="font-size: 10px;">OpEx Efficiency</span>
                        </div>
                        <div class="ratio-val text-warning">{{ number_format($expenseToRevenueRatio, 1) }}%</div>
                    </div>
                    <div class="ratio-sub">{{ __('Operating Costs / Sales') }}</div>
                </div>
            </div>

            <!-- 4. Current Liquidity Ratio -->
            <div class="col-xl-3 col-md-6 col-sm-6 col-6 mb-2">
                <div class="ratio-card ratio-card-4">
                    <div>
                        <div class="ratio-label">
                            <span>{{ __('Current Ratio') }}</span>
                            <span class="badge {{ $currentRatio >= 1.5 ? 'badge-success' : ($currentRatio >= 1.0 ? 'badge-info' : 'badge-danger') }} px-1.5 py-0.5" style="font-size: 10px;">
                                {{ $currentRatio >= 1.5 ? 'Solvent (>1.5x)' : ($currentRatio >= 1.0 ? 'Adequate' : 'Liquidity Alert') }}
                            </span>
                        </div>
                        <div class="ratio-val" style="color: #6366f1;">{{ $currentRatio }}x</div>
                    </div>
                    <div class="ratio-sub">{{ __('Current Assets / Current Liabilities') }}</div>
                </div>
            </div>

            <!-- 5. Inventory Turnover -->
            <div class="col-xl-3 col-md-6 col-sm-12 col-12 mb-2">
                <div class="ratio-card ratio-card-5">
                    <div>
                        <div class="ratio-label">
                            <span>{{ __('Inventory Turnover') }}</span>
                            <span class="badge badge-light px-1.5 py-0.5" style="font-size: 10px;">Velocity</span>
                        </div>
                        <div class="ratio-val text-info">{{ $inventoryTurnover }}x</div>
                    </div>
                    <div class="ratio-sub">{{ __('COGS / Inventory Asset Valuation') }}</div>
                </div>
            </div>
        </div>

        <!-- ══ CHARTS SECTION ══ -->
        <div class="row g-4 mb-4">
            <!-- 6-Month Monthly Trend Area Chart -->
            <div class="col-lg-8 col-12 mb-3">
                <div class="analytics-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h6 class="font-weight-bold mb-0 text-dark">{{ __('6-Month Revenue, OpEx & Profit Trajectory') }}</h6>
                            <p class="text-muted small mb-0">{{ __('Historical monthly trend analysis') }}</p>
                        </div>
                    </div>
                    <div id="chart-monthly-trend" style="min-height: 320px;"></div>
                </div>
            </div>

            <!-- Expense Category Donut -->
            <div class="col-lg-4 col-12 mb-3">
                <div class="analytics-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h6 class="font-weight-bold mb-0 text-dark">{{ __('Expense Distribution') }}</h6>
                            <p class="text-muted small mb-0">{{ __('Allocation by expense category') }}</p>
                        </div>
                    </div>
                    @if(count($metrics['expensesByCategory']) > 0)
                        <div id="chart-expense-donut" style="min-height: 250px;"></div>
                        <div class="mt-2">
                            @foreach($metrics['expensesByCategory']->take(4) as $cat)
                            <div class="d-flex align-items-center justify-content-between py-1 border-bottom">
                                <span class="small font-weight-semibold text-muted">{{ $cat->category_name ?? __('General') }}</span>
                                <span class="small font-weight-bold text-dark">{{ number_format($cat->total_amount, 2) }} {{ $currency }}</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-light text-center my-4 py-4">
                            <i class="feather icon-pie-chart text-muted" style="font-size: 32px;"></i>
                            <p class="text-muted small mt-2 mb-0">{{ __('No expense entries recorded for this period') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ══ CASH FLOW SUMMARY & BRANCH COMPARISON ══ -->
        <div class="row g-4">
            <!-- Cash Flow Analysis -->
            <div class="col-lg-6 col-12 mb-3">
                <div class="analytics-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="font-weight-bold mb-0 text-dark">
                            <i class="feather icon-repeat text-success mr-1"></i> {{ __('Operating Cash Flow Simulation') }}
                        </h6>
                        <div class="d-print-none">
                            @include('backend.layouts.includes.report-export-toolbar')
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <tbody>
                                <tr class="bg-light">
                                    <th colspan="2" class="text-success"><i class="feather icon-arrow-down-left mr-1"></i>{{ __('Operating Inflows') }}</th>
                                </tr>
                                <tr>
                                    <td>{{ __('Net Sales Inflows') }}</td>
                                    <td class="text-right font-weight-bold text-success">{{ number_format($metrics['netSales'], 2) }} {{ $currency }}</td>
                                </tr>
                                <tr class="bg-light">
                                    <th colspan="2" class="text-danger"><i class="feather icon-arrow-up-right mr-1"></i>{{ __('Operating Outflows') }}</th>
                                </tr>
                                <tr>
                                    <td>{{ __('Cost of Goods Procurement (COGS)') }}</td>
                                    <td class="text-right font-weight-bold text-danger">{{ number_format($metrics['totalCogs'], 2) }} {{ $currency }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('General Operating Expenses & Payroll') }}</td>
                                    <td class="text-right font-weight-bold text-danger">{{ number_format($metrics['totalOperatingExpenses'], 2) }} {{ $currency }}</td>
                                </tr>
                                <tr class="bg-primary text-white font-weight-bold">
                                    <td>{{ __('Net Operating Surplus / Surplus Cash') }}</td>
                                    <td class="text-right font-weight-bold" style="font-size: 15px;">{{ number_format($metrics['netProfit'], 2) }} {{ $currency }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Branch-wise comparative performance -->
            @if($userBranchId == 1 && count($branchPerformance) > 0)
            <div class="col-lg-6 col-12 mb-3">
                <div class="analytics-card">
                    <h6 class="font-weight-bold mb-3 text-dark">
                        <i class="feather icon-git-branch text-primary mr-1"></i> {{ __('Multi-Branch Operating Comparative') }}
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>{{ __('Branch') }}</th>
                                    <th class="text-right">{{ __('Sales') }}</th>
                                    <th class="text-right">{{ __('Expenses') }}</th>
                                    <th class="text-right">{{ __('Net Surplus') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($branchPerformance as $bp)
                                <tr>
                                    <td class="font-weight-bold">{{ $bp['name'] }}</td>
                                    <td class="text-right text-success font-weight-semibold">{{ number_format($bp['sales'], 2) }}</td>
                                    <td class="text-right text-danger font-weight-semibold">{{ number_format($bp['expenses'], 2) }}</td>
                                    <td class="text-right font-weight-bold {{ $bp['profit'] >= 0 ? 'text-primary' : 'text-danger' }}">
                                        {{ number_format($bp['profit'], 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('backend/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Monthly Trend Area Chart
        const trendData = @json($monthlyTrend);
        const categories = trendData.map(item => item.month);
        const salesData = trendData.map(item => item.sales);
        const expenseData = trendData.map(item => item.expenses);
        const profitData = trendData.map(item => item.profit);

        if (document.querySelector("#chart-monthly-trend")) {
            const trendOptions = {
                series: [
                    { name: "{{ __('Sales') }}", data: salesData },
                    { name: "{{ __('Expenses') }}", data: expenseData },
                    { name: "{{ __('Net Profit') }}", data: profitData }
                ],
                chart: {
                    type: 'area',
                    height: 320,
                    toolbar: { show: false },
                    fontFamily: 'inherit'
                },
                colors: ['#4f46e5', '#ef4444', '#10b981'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                xaxis: { categories: categories },
                yaxis: {
                    labels: {
                        formatter: function (val) {
                            return val.toLocaleString();
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val.toLocaleString() + " {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}";
                        }
                    }
                }
            };
            const trendChart = new ApexCharts(document.querySelector("#chart-monthly-trend"), trendOptions);
            trendChart.render();
        }

        // 2. Expense Category Donut Chart
        @if(count($metrics['expensesByCategory']) > 0)
        const catNames = @json($metrics['expensesByCategory']->pluck('category_name'));
        const catAmounts = @json($metrics['expensesByCategory']->pluck('total_amount'));

        if (document.querySelector("#chart-expense-donut")) {
            const donutOptions = {
                series: catAmounts,
                labels: catNames,
                chart: {
                    type: 'donut',
                    height: 250,
                    fontFamily: 'inherit'
                },
                colors: ['#4f46e5', '#3b82f6', '#f59e0b', '#ec4899', '#10b981', '#8b5cf6'],
                legend: { position: 'bottom' },
                dataLabels: { enabled: false },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val.toLocaleString() + " {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}";
                        }
                    }
                }
            };
            const donutChart = new ApexCharts(document.querySelector("#chart-expense-donut"), donutOptions);
            donutChart.render();
        }
        @endif
    });
</script>
@endpush
