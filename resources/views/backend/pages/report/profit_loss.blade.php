@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Profit & Loss Statement'))

@push('css')
    <style>
        .report-filter-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .kpi-blue::before { background: #3b82f6; }
        .kpi-amber::before { background: #f59e0b; }
        .kpi-red::before { background: #ef4444; }
        .kpi-green::before { background: #10b981; }

        .kpi-title {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            font-family: monospace;
            letter-spacing: -0.5px;
        }

        .kpi-blue .kpi-val { color: #1d4ed8; }
        .kpi-amber .kpi-val { color: #b45309; }
        .kpi-red .kpi-val { color: #dc2626; }
        .kpi-green .kpi-val { color: #047857; }

        .kpi-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 6px;
            font-weight: 600;
        }

        .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .report-table thead th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 14px;
            border: none;
        }

        .report-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-size: 12.5px;
            vertical-align: middle;
        }

        @media print {
            .h-hide, .app-sidebar, .app-topbar, .footer, .btn {
                display: none !important;
            }
            .kpi-grid {
                grid-template-columns: repeat(4, 1fr) !important;
            }
            .report-table-card {
                border: none !important;
                box-shadow: none !important;
            }
        }

        @media (max-width: 992px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 767.98px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                margin-bottom: 14px !important;
            }
            .kpi-card {
                padding: 10px 12px !important;
                border-radius: 10px !important;
                min-height: 72px !important;
            }
            .kpi-title {
                font-size: 10px !important;
                margin-bottom: 3px !important;
                letter-spacing: 0.3px !important;
            }
            .kpi-val {
                font-size: 15px !important;
                letter-spacing: 0 !important;
                line-height: 1.2 !important;
            }
            .kpi-sub {
                font-size: 9.5px !important;
                margin-top: 3px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
    $userBranchId = auth()->user()->branch_id;
    $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

    $tot_sales = 0;
    $tot_cogs = 0;
    $tot_expenses = 0;
    $tot_net_profit = 0;

    if (isset($groupedDates)) {
        foreach ($groupedDates as $k => $d) {
            $m = date('m', strtotime($k));
            $y = date('Y', strtotime($k));

            if ($userBranchId == 1) {
                if ($filterBranchId) {
                    $gSale = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $filterBranchId)->whereMonth('date', $m)->whereYear('date', $y), 'inv_subtotal');
                    $rSale = App\Models\ReturnItem::where('branch_id', $filterBranchId)->whereMonth('date', $m)->whereYear('date', $y)->sum('subtotal');
                    $sAmt = max(0, $gSale - $rSale);

                    $gPur = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $filterBranchId)->whereMonth('date', $m)->whereYear('date', $y), 'pur_subtotal');
                    $rPur = App\Models\ReturnItem::where('branch_id', $filterBranchId)->whereMonth('date', $m)->whereYear('date', $y)->sum('pur_subtotal');
                    $pAmt = max(0, $gPur - $rPur);

                    $exp = App\Models\Expense::where('branch_id', $filterBranchId)->whereMonth('date', $m)->whereYear('date', $y)->sum('amount');
                } else {
                    $gSale = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::whereMonth('date', $m)->whereYear('date', $y), 'inv_subtotal');
                    $rSale = App\Models\ReturnItem::whereMonth('date', $m)->whereYear('date', $y)->sum('subtotal');
                    $sAmt = max(0, $gSale - $rSale);

                    $gPur = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::whereMonth('date', $m)->whereYear('date', $y), 'pur_subtotal');
                    $rPur = App\Models\ReturnItem::whereMonth('date', $m)->whereYear('date', $y)->sum('pur_subtotal');
                    $pAmt = max(0, $gPur - $rPur);

                    $exp = App\Models\Expense::whereMonth('date', $m)->whereYear('date', $y)->sum('amount');
                }
            } else {
                $gSale = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $userBranchId)->whereMonth('date', $m)->whereYear('date', $y), 'inv_subtotal');
                $rSale = App\Models\ReturnItem::where('branch_id', $userBranchId)->whereMonth('date', $m)->whereYear('date', $y)->sum('subtotal');
                $sAmt = max(0, $gSale - $rSale);

                $gPur = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $userBranchId)->whereMonth('date', $m)->whereYear('date', $y), 'pur_subtotal');
                $rPur = App\Models\ReturnItem::where('branch_id', $userBranchId)->whereMonth('date', $m)->whereYear('date', $y)->sum('pur_subtotal');
                $pAmt = max(0, $gPur - $rPur);

                $exp = App\Models\Expense::where('branch_id', $userBranchId)->whereMonth('date', $m)->whereYear('date', $y)->sum('amount');
            }

            $tot_sales += $sAmt;
            $tot_cogs += $pAmt;
            $tot_expenses += $exp;
            $tot_net_profit += ($sAmt - $pAmt - $exp);
        }
    }
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ FILTER CARD ══ --}}
        <div class="report-filter-card h-hide" id="h-hide">
            <form action="{{ route('report.profit-loss') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Start Month') }}</label>
                        <input type="month" name="start_month" class="form-control" style="height: 38px !important;"
                            value="{{ isset($sdate) ? date('Y-m', strtotime($sdate)) : date('Y-01') }}">
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('End Month') }}</label>
                        <input type="month" name="end_month" class="form-control" style="height: 38px !important;"
                            value="{{ isset($edate) ? date('Y-m', strtotime($edate)) : date('Y-m') }}">
                    </div>

                    <div class="col-lg-6 col-md-4 col-12 px-1 px-md-2 mb-2 mb-md-3">
                        <div class="d-flex align-items-center gap-1">
                            
                            <a href="{{ route('report.profit-loss') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-dark btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" onclick="window.print()">
                                <i class="feather icon-printer"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ KPI 4-CARD HERO BENTO ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card kpi-blue">
                <div>
                    <div class="kpi-title"><i class="fa fa-shopping-cart mr-1"></i> {{ __('Total Sales Revenue') }}</div>
                    <div class="kpi-val">{{ number_format($tot_sales, 2) }}</div>
                </div>
                <div class="kpi-sub">{{ __('Gross revenue minus returns') }}</div>
            </div>

            <div class="kpi-card kpi-amber">
                <div>
                    <div class="kpi-title"><i class="fa fa-cubes mr-1"></i> {{ __('Cost of Goods Sold') }}</div>
                    <div class="kpi-val">{{ number_format($tot_cogs, 2) }}</div>
                </div>
                <div class="kpi-sub text-warning">{{ __('Inventory procurement cost') }}</div>
            </div>

            <div class="kpi-card kpi-red">
                <div>
                    <div class="kpi-title"><i class="fa fa-money mr-1"></i> {{ __('Operating Expenses') }}</div>
                    <div class="kpi-val">{{ number_format($tot_expenses, 2) }}</div>
                </div>
                <div class="kpi-sub text-danger">{{ __('Office and utilities spend') }}</div>
            </div>

            <div class="kpi-card kpi-green">
                <div>
                    <div class="kpi-title"><i class="fa fa-line-chart mr-1"></i> {{ __('Net Operating Profit') }}</div>
                    <div class="kpi-val" style="color: {{ $tot_net_profit >= 0 ? '#047857' : '#dc2626' }};">
                        {{ $tot_net_profit >= 0 ? '+' : '' }}{{ number_format($tot_net_profit, 2) }} {{ $currency }}
                    </div>
                </div>
                <div class="kpi-sub font-weight-bold text-success">{{ __('Revenue − COGS − Expenses') }}</div>
            </div>
        </div>

        {{-- ══ DATA TABLE CARD ══ --}}
        <div class="report-table-card print_area">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                    @include('backend.layouts.includes.report-export-toolbar')
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-trending-up mr-1 text-primary"></i> 
                    {{ __('Monthly Performance Statement') }} 
                    <span class="badge badge-light border text-muted ml-2 font-weight-normal">{{ date('F Y', strtotime($sdate)) }} — {{ date('F Y', strtotime($edate)) }}</span>
                </h5>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('Month') }}</th>
                            <th style="text-align: right;">{{ __('Sales Revenue') }}</th>
                            <th style="text-align: right;">{{ __('Cost of Goods (COGS)') }}</th>
                            <th style="text-align: right;">{{ __('Gross Profit') }}</th>
                            <th style="text-align: right;">{{ __('Operating Expenses') }}</th>
                            <th style="text-align: right;">{{ __('Net Profit / Loss') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($groupedDates) && count($groupedDates) > 0)
                            @foreach($groupedDates as $key => $data)
                                @php
                                    $mVal = date('m', strtotime($key));
                                    $yVal = date('Y', strtotime($key));

                                    if ($userBranchId == 1) {
                                        if ($filterBranchId) {
                                            $grossSale = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $filterBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal), 'inv_subtotal');
                                            $returnSale = App\Models\ReturnItem::where('branch_id', $filterBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('subtotal');
                                            $sale_amount = max(0, $grossSale - $returnSale);

                                            $grossPur = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $filterBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal), 'pur_subtotal');
                                            $returnPur = App\Models\ReturnItem::where('branch_id', $filterBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('pur_subtotal');
                                            $purchase_amount = max(0, $grossPur - $returnPur);

                                            $expense = App\Models\Expense::where('branch_id', $filterBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('amount');
                                        } else {
                                            $grossSale = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::whereMonth('date', $mVal)->whereYear('date', $yVal), 'inv_subtotal');
                                            $returnSale = App\Models\ReturnItem::whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('subtotal');
                                            $sale_amount = max(0, $grossSale - $returnSale);

                                            $grossPur = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::whereMonth('date', $mVal)->whereYear('date', $yVal), 'pur_subtotal');
                                            $returnPur = App\Models\ReturnItem::whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('pur_subtotal');
                                            $purchase_amount = max(0, $grossPur - $returnPur);

                                            $expense = App\Models\Expense::whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('amount');
                                        }
                                    } else {
                                        $grossSale = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $userBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal), 'inv_subtotal');
                                        $returnSale = App\Models\ReturnItem::where('branch_id', $userBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('subtotal');
                                        $sale_amount = max(0, $grossSale - $returnSale);

                                        $grossPur = App\Models\InvoiceItem::getFakeSum(App\Models\InvoiceItem::where('branch_id', $userBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal), 'pur_subtotal');
                                        $returnPur = App\Models\ReturnItem::where('branch_id', $userBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('pur_subtotal');
                                        $purchase_amount = max(0, $grossPur - $returnPur);

                                        $expense = App\Models\Expense::where('branch_id', $userBranchId)->whereMonth('date', $mVal)->whereYear('date', $yVal)->sum('amount');
                                    }

                                    $grossProfit = $sale_amount - $purchase_amount;
                                    $netProfit = $grossProfit - $expense;
                                @endphp
                                <tr>
                                    <td>
                                        <strong class="text-dark"><i class="fa fa-calendar-o mr-1 text-muted"></i>{{ date('F Y', strtotime($key)) }}</strong>
                                    </td>
                                    <td style="text-align: right; font-family: monospace;">{{ number_format($sale_amount, 2) }}</td>
                                    <td style="text-align: right; font-family: monospace; color: #b45309;">{{ number_format($purchase_amount, 2) }}</td>
                                    <td style="text-align: right; font-weight: 700; font-family: monospace; color: #16a34a;">
                                        {{ number_format($grossProfit, 2) }}
                                    </td>
                                    <td style="text-align: right; font-family: monospace; color: #dc2626;">{{ number_format($expense, 2) }}</td>
                                    <td style="text-align: right; font-weight: 800; font-family: monospace; font-size: 13.5px; color: {{ $netProfit >= 0 ? '#16a34a' : '#dc2626' }};">
                                        {{ $netProfit >= 0 ? '+' : '' }}{{ number_format($netProfit, 2) }} {{ $currency }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather icon-inbox fa-3x mb-3 d-block text-slate-400"></i>
                                        <h6>{{ __('No data found for the selected month range.') }}</h6>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
