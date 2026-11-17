@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Sales & Profit Summary Report'))

@push('css')
    <style>
        .report-header-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 18px 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

        .filter-quick-btn {
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 700;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            transition: all 0.2s ease;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
        }

        .filter-quick-btn:hover, .filter-quick-btn.active {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
        }

        /* ── HERO KPI BENTO CARDS ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        @media (max-width: 1200px) {
            .kpi-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                margin-bottom: 14px !important;
            }
            .kpi-grid > .kpi-card:nth-child(5) {
                grid-column: span 2 !important;
            }
            .kpi-card {
                padding: 10px 12px !important;
                border-radius: 10px !important;
                min-height: 72px !important;
            }
            .kpi-label {
                font-size: 10px !important;
                margin-bottom: 2px !important;
                line-height: 1.2 !important;
            }
            .kpi-value {
                font-size: 15px !important;
                margin: 2px 0 1px 0 !important;
                line-height: 1.2 !important;
            }
            .kpi-card small {
                font-size: 9.5px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
        }

        .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 16px;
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

        .kpi-card.sales::before { background: #4f46e5; }
        .kpi-card.cost::before { background: #0284c7; }
        .kpi-card.profit::before { background: #059669; }
        .kpi-card.return::before { background: #e11d48; }
        .kpi-card.discount::before { background: #d97706; }

        .kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
        }

        .kpi-value {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin: 4px 0 2px 0;
            font-family: monospace;
        }

        .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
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

        .report-table tfoot th {
            background: #f8fafc;
            color: #0f172a;
            font-weight: 800;
            font-size: 13px;
            padding: 12px 14px;
            border-top: 2px solid #cbd5e1;
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
    $netSales = $grandTotalSaleAmount - $grandTotalReturnAmount;
    $netCost = $grandTotalCostAmount;
    $netMargin = $netSales > 0 ? round(($grandTotalProfit / $netSales) * 100, 1) : 0;
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ TOP FILTER CARD ══ --}}
        <div class="report-header-card">
            <form action="{{ route('report.summary') }}" method="GET" id="summaryFilterForm">
                <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 15px;">
                    
                    {{-- Quick Date Presets --}}
                    <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                        <a href="{{ route('report.summary', ['filter' => 'Today']) }}" class="filter-quick-btn {{ $filter === 'Today' || (!$filter && $sdate === date('Y-m-d') && $edate === date('Y-m-d')) ? 'active' : '' }}">{{ __('Today') }}</a>
                        <a href="{{ route('report.summary', ['filter' => 'Yesterday']) }}" class="filter-quick-btn {{ $filter === 'Yesterday' ? 'active' : '' }}">{{ __('Yesterday') }}</a>
                        <a href="{{ route('report.summary', ['filter' => 'This-week']) }}" class="filter-quick-btn {{ $filter === 'This-week' ? 'active' : '' }}">{{ __('This Week') }}</a>
                        <a href="{{ route('report.summary', ['filter' => 'This-month']) }}" class="filter-quick-btn {{ $filter === 'This-month' ? 'active' : '' }}">{{ __('This Month') }}</a>
                        <a href="{{ route('report.summary', ['filter' => 'This-year']) }}" class="filter-quick-btn {{ $filter === 'This-year' ? 'active' : '' }}">{{ __('This Year') }}</a>
                    </div>

                    {{-- Custom Date Inputs & Action Buttons --}}
                    <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <input type="date" name="start_date" value="{{ $sdate }}" class="form-control form-control-sm font-weight-bold" style="width: 140px;">
                            <span class="text-muted font-weight-bold">-</span>
                            <input type="date" name="end_date" value="{{ $edate }}" class="form-control form-control-sm font-weight-bold" style="width: 140px;">
                            
                        </div>

                        {{-- Print & Export Actions --}}
                        <div class="btn-group">
                            <a href="{{ route('dashboard.product-sales-summary.print', ['start_date' => $sdate, 'end_date' => $edate]) }}" target="_blank" class="btn btn-sm btn-dark font-weight-bold px-3 shadow-sm">
                                <i class="feather icon-printer mr-1"></i> {{ __('Print Ledger') }}
                            </a>
                            <a href="{{ route('dashboard.product-sales-summary.pdf', ['start_date' => $sdate, 'end_date' => $edate]) }}" target="_blank" class="btn btn-sm btn-outline-danger font-weight-bold px-3 shadow-sm">
                                <i class="feather icon-download mr-1"></i> {{ __('Export PDF') }}
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>

        {{-- ══ KPI BENTO SUMMARY CARDS ══ --}}
        <div class="kpi-grid">
            
            <div class="kpi-card sales">
                <span class="kpi-label">{{ __('Total Gross Sales') }}</span>
                <span class="kpi-value text-indigo" style="color: #4f46e5;">{{ number_format($grandTotalSaleAmount, 2) }} {{ $currency }}</span>
                <small class="text-muted font-weight-bold">{{ number_format($grandTotalQty, 0) }} {{ __('Units Sold') }}</small>
            </div>

            <div class="kpi-card cost">
                <span class="kpi-label">{{ __('Total Purchase Cost') }}</span>
                <span class="kpi-value text-info" style="color: #0284c7;">{{ number_format($grandTotalCostAmount, 2) }} {{ $currency }}</span>
                <small class="text-muted">{{ __('Base Inventory Cost') }}</small>
            </div>

            <div class="kpi-card return">
                <span class="kpi-label">{{ __('Sales Returns') }}</span>
                <span class="kpi-value text-danger" style="color: #e11d48;">-{{ number_format($grandTotalReturnAmount, 2) }} {{ $currency }}</span>
                <small class="text-muted font-weight-bold">{{ number_format($grandTotalReturnQty, 0) }} {{ __('Units Returned') }}</small>
            </div>

            <div class="kpi-card discount">
                <span class="kpi-label">{{ __('Invoice Discounts') }}</span>
                <span class="kpi-value text-warning" style="color: #d97706;">-{{ number_format($grandTotalDiscount, 2) }} {{ $currency }}</span>
                <small class="text-muted">{{ __('Coupons & Promo Reductions') }}</small>
            </div>

            <div class="kpi-card profit">
                <span class="kpi-label">{{ __('Net Gross Profit') }}</span>
                <span class="kpi-value text-success" style="color: #059669;">{{ number_format($grandTotalProfit - $grandTotalDiscount, 2) }} {{ $currency }}</span>
                <small class="text-success font-weight-bold"><i class="feather icon-trending-up mr-1"></i>{{ $netMargin }}% {{ __('Margin') }}</small>
            </div>

        </div>

        {{-- ══ DATA BREAKDOWN TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                    @include('backend.layouts.includes.report-export-toolbar')
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-file-text mr-1 text-primary"></i> {{ __('Itemized Sales & Profit Ledger') }}
                </h5>
                <span class="badge badge-light border text-muted px-2.5 py-1 font-weight-bold">{{ count($summary) }} {{ __('Products Handled') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Product Description') }}</th>
                            <th style="text-align: center;">{{ __('Sold Qty') }}</th>
                            <th style="text-align: center;">{{ __('Return Qty') }}</th>
                            <th style="text-align: right;">{{ __('Gross Sales') }}</th>
                            <th style="text-align: right;">{{ __('Returns Amount') }}</th>
                            <th style="text-align: right;">{{ __('Purchase Cost') }}</th>
                            <th style="text-align: right;">{{ __('Gross Profit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summary as $index => $item)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $item['name'] }}</strong>
                                    <br><small class="text-muted font-mono">Code: {{ $item['code'] }}</small>
                                </td>
                                <td style="text-align: center; font-weight: 700; font-family: monospace;">
                                    {{ number_format($item['total_qty'], 0) }}
                                </td>
                                <td style="text-align: center; font-family: monospace; color: {{ $item['return_qty'] > 0 ? '#e11d48' : '#64748b' }}; font-weight: 700;">
                                    {{ number_format($item['return_qty'], 0) }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700;">
                                    {{ number_format($item['total_sale'], 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: right; font-family: monospace; color: {{ $item['return_amount'] > 0 ? '#e11d48' : '#64748b' }};">
                                    {{ $item['return_amount'] > 0 ? '-' . number_format($item['return_amount'], 2) : '0.00' }} {{ $currency }}
                                </td>
                                <td style="text-align: right; font-family: monospace; color: #475569;">
                                    {{ number_format($item['total_cost'], 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 800; color: {{ $item['total_profit'] >= 0 ? '#059669' : '#dc2626' }};">
                                    {{ number_format($item['total_profit'], 2) }} {{ $currency }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="feather icon-inbox fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No product sales or transactions recorded in this period.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" style="text-align: right;">{{ __('GRAND TOTALS:') }}</th>
                            <th style="text-align: center; font-family: monospace;">{{ number_format($grandTotalQty, 0) }}</th>
                            <th style="text-align: center; font-family: monospace; color: #e11d48;">{{ number_format($grandTotalReturnQty, 0) }}</th>
                            <th style="text-align: right; font-family: monospace; color: #4f46e5;">{{ number_format($grandTotalSaleAmount, 2) }} {{ $currency }}</th>
                            <th style="text-align: right; font-family: monospace; color: #e11d48;">-{{ number_format($grandTotalReturnAmount, 2) }} {{ $currency }}</th>
                            <th style="text-align: right; font-family: monospace;">{{ number_format($grandTotalCostAmount, 2) }} {{ $currency }}</th>
                            <th style="text-align: right; font-family: monospace; color: #059669; font-size: 14px;">{{ number_format($grandTotalProfit, 2) }} {{ $currency }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
