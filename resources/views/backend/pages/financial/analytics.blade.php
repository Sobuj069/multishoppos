@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Financial Analytics & Ratios'))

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
    .analytics-card {
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        margin-bottom: 20px;
        padding: 18px;
    }
    .dark-theme .analytics-card {
        background: #1e293b;
        border-color: #334155;
    }
    .ratio-card {
        border-radius: 14px;
        padding: 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
    }
    .dark-theme .ratio-card {
        background: #1e293b;
        border-color: #334155;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Filter Header Box -->
        <div class="card fin-filter-card mb-3" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.analytics') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <a href="{{ route('financial.analytics', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.analytics', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                                <i class="feather icon-printer mr-1"></i> {{ __('Print Analytics') }}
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
                            
                            <a href="{{ route('financial.analytics') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- 5 Core Financial Health Ratios -->
        <div class="row g-3 mb-4">
            <div class="col-xl-2 col-md-4 col-6">
                <div class="ratio-card border-left border-primary" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Gross Margin') }}</div>
                    <div class="h4 font-weight-bold text-primary mb-0 mt-1">{{ number_format($metrics['grossMarginPercent'], 1) }}%</div>
                    <div class="text-xs text-muted mt-1">{{ __('Gross Profit / Net Revenue') }}</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="ratio-card border-left {{ $metrics['netMarginPercent'] >= 0 ? 'border-success' : 'border-danger' }}" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Net Profit Margin') }}</div>
                    <div class="h4 font-weight-bold {{ $metrics['netMarginPercent'] >= 0 ? 'text-success' : 'text-danger' }} mb-0 mt-1">{{ number_format($metrics['netMarginPercent'], 1) }}%</div>
                    <div class="text-xs text-muted mt-1">{{ __('Net Profit / Net Revenue') }}</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="ratio-card border-left border-warning" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Expense Ratio') }}</div>
                    <div class="h4 font-weight-bold text-warning mb-0 mt-1">{{ number_format($expenseToRevenueRatio, 1) }}%</div>
                    <div class="text-xs text-muted mt-1">{{ __('Expenses / Net Revenue') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-6">
                <div class="ratio-card border-left border-info" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Current Ratio (Liquidity)') }}</div>
                    <div class="h4 font-weight-bold text-info mb-0 mt-1">{{ $currentRatio }}x</div>
                    <div class="text-xs text-muted mt-1">{{ __('Current Assets / Liabilities') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12">
                <div class="ratio-card border-left border-dark" style="border-left-width: 4px !important;">
                    <div class="text-muted small font-weight-bold uppercase">{{ __('Inventory Turnover') }}</div>
                    <div class="h4 font-weight-bold text-dark mb-0 mt-1">{{ $inventoryTurnover }}x</div>
                    <div class="text-xs text-muted mt-1">{{ __('COGS / Inventory Asset Value') }}</div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row g-4 mb-4">
            <!-- 6-Month Monthly Trend Chart -->
            <div class="col-lg-8 col-12">
                <div class="analytics-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h6 class="font-weight-bold mb-0 text-slate-800">{{ __('6-Month Revenue vs Expense & Profit Trend') }}</h6>
                            <p class="text-muted small mb-0">{{ __('Historical monthly operational performance') }}</p>
                        </div>
                    </div>
                    <div id="chart-monthly-trend" style="min-height: 320px;"></div>
                </div>
            </div>

            <!-- Expense Category Distribution -->
            <div class="col-lg-4 col-12">
                <div class="analytics-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h6 class="font-weight-bold mb-0 text-slate-800">{{ __('Expense Breakdown') }}</h6>
                            <p class="text-muted small mb-0">{{ __('Distribution by expense category') }}</p>
                        </div>
                    </div>
                    @if(count($metrics['expensesByCategory']) > 0)
                        <div id="chart-expense-donut" style="min-height: 250px;"></div>
                        <div class="mt-2">
                            @foreach($metrics['expensesByCategory']->take(4) as $cat)
                            <div class="d-flex align-items-center justify-content-between py-1 border-bottom">
                                <span class="small font-weight-semibold text-slate-700">{{ $cat->category_name ?? __('General') }}</span>
                                <span class="small font-weight-bold text-slate-900">{{ number_format($cat->total_amount, 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span>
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

        <!-- Cash Flow Summary & Multi-Branch Performance -->
        <div class="row g-4">
            <!-- Cash Flow Analysis -->
            <div class="col-lg-6 col-12">
                <div class="analytics-card">
                    <h6 class="font-weight-bold mb-3 text-slate-800"><i class="feather icon-dollar-sign text-success mr-1"></i>{{ __('Cash Flow Inflows vs Outflows (Period Estimate)') }}</h6>
                    <div class="d-flex justify-content-end mb-2 d-print-none">@include('backend.layouts.includes.report-export-toolbar')</div>
<div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <tbody>
                                <tr class="bg-light">
                                    <th colspan="2" class="text-success"><i class="feather icon-arrow-down-left mr-1"></i>{{ __('Estimated Cash Inflows') }}</th>
                                </tr>
                                <tr>
                                    <td>{{ __('Net Sales Collections') }}</td>
                                    <td class="text-right font-weight-bold text-success">{{ number_format($metrics['netSales'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</td>
                                </tr>
                                <tr class="bg-light">
                                    <th colspan="2" class="text-danger"><i class="feather icon-arrow-up-right mr-1"></i>{{ __('Estimated Cash Outflows') }}</th>
                                </tr>
                                <tr>
                                    <td>{{ __('Cost of Goods Sold (COGS)') }}</td>
                                    <td class="text-right font-weight-bold text-danger">{{ number_format($metrics['totalCogs'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('Total Operating Expenses & Payroll') }}</td>
                                    <td class="text-right font-weight-bold text-danger">{{ number_format($metrics['totalOperatingExpenses'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</td>
                                </tr>
                                <tr class="bg-primary text-white font-weight-bold">
                                    <td>{{ __('Net Cash Flow / Operating Surplus') }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($metrics['netProfit'], 2) }} {{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Branch-wise Performance -->
            @if(count($branchPerformance) > 0)
            <div class="col-lg-6 col-12">
                <div class="analytics-card">
                    <h6 class="font-weight-bold mb-3 text-slate-800"><i class="feather icon-map-pin text-primary mr-1"></i>{{ __('Branch-Wise Comparative Performance') }}</h6>
                    <div class="d-flex justify-content-end mb-2 d-print-none">@include('backend.layouts.includes.report-export-toolbar')</div>
<div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>{{ __('Branch') }}</th>
                                    <th class="text-right">{{ __('Sales') }}</th>
                                    <th class="text-right">{{ __('Expenses') }}</th>
                                    <th class="text-right">{{ __('Net Profit') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($branchPerformance as $bp)
                                <tr>
                                    <td class="font-weight-bold">{{ $bp['name'] }}</td>
                                    <td class="text-right font-weight-semibold text-primary">{{ number_format($bp['sales'], 2) }}</td>
                                    <td class="text-right font-weight-semibold text-danger">{{ number_format($bp['expenses'], 2) }}</td>
                                    <td class="text-right font-weight-bold {{ $bp['profit'] >= 0 ? 'text-success' : 'text-danger' }}">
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
