@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Sales Report & Revenue Analytics'))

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

        .filter-quick-btn {
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 6px;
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
        .kpi-green::before { background: #10b981; }
        .kpi-indigo::before { background: #6366f1; }
        .kpi-amber::before { background: #f59e0b; }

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
        .kpi-green .kpi-val { color: #047857; }
        .kpi-indigo .kpi-val { color: #4338ca; }
        .kpi-amber .kpi-val { color: #b45309; }

        .kpi-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 6px;
            font-weight: 600;
        }

        /* ── TABLE CARD ── */
        .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .report-table-header {
            padding: 16px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
            .h-hide, .app-sidebar, .app-topbar, .footer, .btn, .filter-quick-btn {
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
    $sdateStr = isset($sdate) ? date('Y-m-d', strtotime($sdate)) : date('Y-m-01');
    $edateStr = isset($edate) ? date('Y-m-d', strtotime($edate)) : date('Y-m-d');
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ FILTER CARD ══ --}}
        <div class="report-filter-card h-hide" id="h-hide">
            <form action="{{ route('report.sale') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Category') }}</label>
                        <select class="select2 form-control" name="category_id">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if (env('APP_SUB_CATEGORY') == 'yes')
                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Sub Category') }}</label>
                        <select class="select2 form-control" name="sub_category_id">
                            <option value="">{{ __('All Sub Categories') }}</option>
                            @foreach ($subCategories ?? [] as $subCat)
                                <option value="{{ $subCat->id }}" {{ request('sub_category_id') == $subCat->id ? 'selected' : '' }}>{{ $subCat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-lg-2 col-md-4 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Product') }}</label>
                        <select class="select2 form-control" name="product_id">
                            <option value="">{{ __('All Products') }}</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-3 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Start Date') }}</label>
                        <input type="date" name="start_date" class="form-control" style="height: 38px !important;" value="{{ $sdateStr }}">
                    </div>

                    <div class="col-lg-2 col-md-3 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('End Date') }}</label>
                        <input type="date" name="end_date" class="form-control" style="height: 38px !important;" value="{{ $edateStr }}">
                    </div>

                    <div class="col-lg-2 col-md-6 col-12 px-1 px-md-2 mb-2 mb-md-3">
                        <div class="d-flex align-items-center gap-1">
                            
                            <a href="{{ route('report.sale') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-dark btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" onclick="window.print()">
                                <i class="feather icon-printer"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Quick Date Presets -->
                <div class="d-flex align-items-center flex-wrap gap-2 pt-2 border-top">
                    <span class="text-xs font-weight-bold text-muted text-uppercase mr-2">{{ __('Quick Range:') }}</span>
                    <a href="{{ route('report.sale', ['start_date' => date('Y-m-d'), 'end_date' => date('Y-m-d')]) }}" 
                       class="filter-quick-btn {{ $sdateStr == date('Y-m-d') && $edateStr == date('Y-m-d') ? 'active' : '' }}">
                        {{ __('Today') }}
                    </a>
                    <a href="{{ route('report.sale', ['start_date' => date('Y-m-d', strtotime('-7 days')), 'end_date' => date('Y-m-d')]) }}" 
                       class="filter-quick-btn {{ $sdateStr == date('Y-m-d', strtotime('-7 days')) ? 'active' : '' }}">
                        {{ __('Last 7 Days') }}
                    </a>
                    <a href="{{ route('report.sale', ['start_date' => date('Y-m-01'), 'end_date' => date('Y-m-d')]) }}" 
                       class="filter-quick-btn {{ $sdateStr == date('Y-m-01') && $edateStr == date('Y-m-d') ? 'active' : '' }}">
                        {{ __('This Month') }}
                    </a>
                    <a href="{{ route('report.sale', ['start_date' => date('Y-m-01', strtotime('-1 month')), 'end_date' => date('Y-m-t', strtotime('-1 month'))]) }}" 
                       class="filter-quick-btn {{ $sdateStr == date('Y-m-01', strtotime('-1 month')) ? 'active' : '' }}">
                        {{ __('Last Month') }}
                    </a>
                    <a href="{{ route('report.sale', ['start_date' => date('Y-01-01'), 'end_date' => date('Y-m-d')]) }}" 
                       class="filter-quick-btn {{ $sdateStr == date('Y-01-01') ? 'active' : '' }}">
                        {{ __('This Year') }}
                    </a>
                </div>
            </form>
        </div>

        @php
            $kpi_sub_total = 0;
            $kpi_total_sale = 0;
            $kpi_total_goods = 0;
            $kpi_total_discount = 0;
            $kpi_total_profit = 0;
            $kpi_total_qty = 0;
            $hasFilter = $hasItemFilter ?? false;
            $adjs = $invoiceAdjustments ?? collect();
            $sm = $saleMetrics ?? null;

            if (isset($invoiceItem)) {
                foreach ($invoiceItem as $inv) {
                    $iQuery = App\Models\InvoiceItem::where('invoice_id', $inv->id);
                    if ($sdateStr && $edateStr) {
                        $iQuery->whereBetween('date', [$sdateStr, $edateStr]);
                    }
                    $items = $iQuery->get();
                    foreach ($items as $it) {
                        $kpi_total_qty += ($it->main_qty - $it->rtn_main);
                    }

                    if (!$hasFilter && $inv->original_total_amount !== null) {
                        // Option A: Locked original invoice amount on its original sale date
                        $lockedNet = (float) $inv->original_total_amount;
                        $lockedCost = $inv->original_pur_cost !== null ? (float) $inv->original_pur_cost : (float) $items->sum('pur_subtotal');
                        $lockedDisc = $inv->original_discount_amount !== null ? (float) $inv->original_discount_amount : (float) $inv->discount_amount;
                        $kpi_total_sale += $lockedNet;
                        $kpi_total_goods += $lockedCost;
                        $kpi_total_discount += $lockedDisc;
                        $kpi_total_profit += ($lockedNet - $lockedCost);
                    } else {
                        $sAmt = 0;
                        $gCost = 0;
                        foreach ($items as $it) {
                            $netSale = $it->inv_subtotal - $it->rtn_total;
                            $sAmt += $netSale;
                            $uCost = $it->main_qty > 0 ? $it->pur_subtotal / $it->main_qty : 0;
                            $retCost = $uCost * $it->rtn_main;
                            $gCost += ($it->pur_subtotal - $retCost);
                        }
                        $invDisc = $hasFilter ? 0 : (float) $inv->discount_amount;
                        $invDeliv = $hasFilter ? 0 : (float) ($inv->delivery_charge ?? 0);
                        $kpi_total_sale += ($sAmt - $invDisc + $invDeliv);
                        $kpi_total_goods += $gCost;
                        $kpi_total_discount += $invDisc;
                        $kpi_total_profit += ($sAmt - $gCost - $invDisc + $invDeliv);
                    }
                }
            }

            // Use unified Option A metrics when viewing full range (no item/category sub-filter)
            if (!$hasFilter && $sm) {
                $kpi_total_sale = $sm['net_sale'];
                $kpi_total_profit = $sm['net_profit'];
                $kpi_total_discount = $sm['net_discount'];
            }
            $adjSaleTotal = (!$hasFilter && $sm) ? $sm['adj_sale_diff'] : 0;
        @endphp

        {{-- ══ KPI 4-CARD HERO BENTO ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card kpi-blue">
                <div>
                    <div class="kpi-title"><i class="fa fa-shopping-cart mr-1"></i> {{ __('Total Net Sales') }}</div>
                    <div class="kpi-val">{{ number_format($kpi_total_sale, 2) }}</div>
                </div>
                <div class="kpi-sub">
                    @if(abs($adjSaleTotal) > 0.001)
                        <span class="text-primary font-weight-bold">{{ __('Incl. Edit/Exchange') }}: {{ $adjSaleTotal >= 0 ? '+' : '' }}{{ number_format($adjSaleTotal, 2) }}</span>
                    @else
                        {{ __('Aligned with Dashboard & Daily Report') }}
                    @endif
                </div>
            </div>

            <div class="kpi-card kpi-green">
                <div>
                    <div class="kpi-title"><i class="fa fa-line-chart mr-1"></i> {{ __('Net Profit Earned') }}</div>
                    <div class="kpi-val">{{ $kpi_total_profit >= 0 ? '+' : '' }}{{ number_format($kpi_total_profit, 2) }}</div>
                </div>
                <div class="kpi-sub text-success">{{ __('Net Sales − Purchase COGS') }}</div>
            </div>

            <div class="kpi-card kpi-amber">
                <div>
                    <div class="kpi-title"><i class="fa fa-tag mr-1"></i> {{ __('Total Discounts Given') }}</div>
                    <div class="kpi-val">-{{ number_format($kpi_total_discount, 2) }}</div>
                </div>
                <div class="kpi-sub text-warning">{{ __('Invoice level discounts') }}</div>
            </div>

            <div class="kpi-card kpi-indigo">
                <div>
                    <div class="kpi-title"><i class="fa fa-cubes mr-1"></i> {{ __('Total Units Sold') }}</div>
                    <div class="kpi-val">{{ number_format($kpi_total_qty, 0) }}</div>
                </div>
                <div class="kpi-sub font-weight-bold text-primary">{{ __('Product quantity delivered') }}</div>
            </div>
        </div>

        {{-- ══ DATA TABLE CARD ══ --}}
        <div class="report-table-card print_area">
            <div class="report-table-header">
                    @include('backend.layouts.includes.report-export-toolbar')
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-file-text mr-1 text-primary"></i> 
                    {{ __('Sales Transactions') }} 
                    <span class="badge badge-light border text-muted ml-2 font-weight-normal">{{ date('d M, Y', strtotime($sdateStr)) }} — {{ date('d M, Y', strtotime($edateStr)) }}</span>
                </h5>
                <div class="text-muted text-xs font-weight-bold">
                    {{ __('Showing') }} {{ isset($invoiceItem) ? $invoiceItem->count() : 0 }} {{ __('Invoices') }}
                    @if($adjs->count() > 0)
                        + {{ $adjs->count() }} {{ __('Edit/Exchange Adjustments') }}
                    @endif
                </div>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Invoice No') }}</th>
                            <th>{{ __('Item Details') }}</th>
                            <th style="text-align: center;">{{ __('Quantity') }}</th>
                            <th style="text-align: right;">{{ __('Rate') }}</th>
                            <th style="text-align: right;">{{ __('Discount') }}</th>
                            <th style="text-align: right;">{{ __('Total') }}</th>
                            <th style="text-align: right;">{{ __('Profit') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rowNum = 0;
                            $tblDiscountTotal = 0;
                            $tblSaleTotal = 0;
                            $tblProfitTotal = 0;
                        @endphp
                        @if((isset($invoiceItem) && $invoiceItem->count() > 0) || $adjs->count() > 0)
                            @if(isset($invoiceItem))
                                @foreach($invoiceItem as $key => $data)
                                    @php
                                        $rowNum++;
                                        $itemsQuery = App\Models\InvoiceItem::where('invoice_id', $data->id);
                                        if ($sdateStr && $edateStr) {
                                            $itemsQuery->whereBetween('date', [$sdateStr, $edateStr]);
                                        }
                                        $items = $itemsQuery->get();
                                        $isLockedOrig = (!$hasFilter && $data->original_total_amount !== null);
                                        if ($isLockedOrig) {
                                            $rowDiscount = $data->original_discount_amount !== null ? (float) $data->original_discount_amount : (float) $data->discount_amount;
                                            $rowTotal = (float) $data->original_total_amount;
                                            $rowCost = $data->original_pur_cost !== null ? (float) $data->original_pur_cost : (float) $items->sum('pur_subtotal');
                                            $rowProfit = $rowTotal - $rowCost;
                                        } else {
                                            $rowSale = 0;
                                            $rowCost = 0;
                                            foreach ($items as $item) {
                                                $netSale = $item->inv_subtotal - $item->rtn_total;
                                                $rowSale += $netSale;
                                                $unitCost = $item->main_qty > 0 ? $item->pur_subtotal / $item->main_qty : 0;
                                                $rowCost += ($item->pur_subtotal - ($unitCost * $item->rtn_main));
                                            }
                                            $rowDiscount = $hasFilter ? 0 : (float) $data->discount_amount;
                                            $rowTotal = $hasFilter ? $rowSale : (float) $data->total_amount;
                                            $rowProfit = $rowSale - $rowCost - $rowDiscount + ($hasFilter ? 0 : (float) ($data->delivery_charge ?? 0));
                                        }
                                        $tblDiscountTotal += $rowDiscount;
                                        $tblSaleTotal += $rowTotal;
                                        $tblProfitTotal += $rowProfit;
                                    @endphp
                                    <tr>
                                        <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $rowNum }}</td>
                                        <td style="white-space: nowrap;">{{ date('d M, Y', strtotime($data->date)) }}</td>
                                        <td>
                                            <a href="{{ route('invoice.show', $data->id) }}" class="font-weight-bold text-primary">
                                                #{{ $data->invoice_no }}
                                            </a>
                                            @if($isLockedOrig)
                                                <br><span class="badge badge-light border text-info" style="font-size: 10px;">
                                                    <i class="fa fa-lock mr-1"></i>{{ __('Original Locked') }} ({{ __('Now') }}: {{ number_format($data->total_amount, 2) }})
                                                </span>
                                            @endif
                                            @if($data->customer)
                                                <br><small class="text-muted">{{ $data->customer->name }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @foreach ($items as $item)
                                                <div class="py-1">
                                                    <strong>{{ $item->product?->name }}</strong>
                                                    @if(env('APP_IMEI') == 'yes' && !empty($item->imei))
                                                        <br><span class="badge badge-light border text-xs">IMEI: {{ $item->imei }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </td>
                                        <td style="text-align: center; font-weight: 700;">
                                            @foreach ($items as $item)
                                                <div>{{ number_format($item->main_qty - $item->rtn_main, 2) }} {{ $item->product?->unit?->name }}</div>
                                            @endforeach
                                        </td>
                                        <td style="text-align: right; font-family: monospace;">
                                            @foreach ($items as $item)
                                                <div>{{ number_format($item->rate, 2) }}</div>
                                            @endforeach
                                        </td>
                                        <td style="text-align: right; font-family: monospace; color: #dc2626;">
                                            {{ number_format($rowDiscount, 2) }}
                                        </td>
                                        <td style="text-align: right; font-weight: 700; font-family: monospace; color: #0f172a;">
                                            {{ number_format($rowTotal, 2) }}
                                        </td>
                                        <td style="text-align: right; font-weight: 700; font-family: monospace; color: {{ $rowProfit >= 0 ? '#16a34a' : '#dc2626' }};">
                                            {{ $rowProfit >= 0 ? '+' : '' }}{{ number_format($rowProfit, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif

                            {{-- Option A: Edit / Exchange Date-Wise Adjustment Rows --}}
                            @foreach($adjs as $adj)
                                @php
                                    $rowNum++;
                                    $tblDiscountTotal += (float) $adj->discount_diff;
                                    $tblSaleTotal += (float) $adj->sale_diff;
                                    $tblProfitTotal += (float) $adj->profit_diff;
                                    $isPositiveAdj = (float) $adj->sale_diff >= 0;
                                @endphp
                                <tr style="background: {{ $isPositiveAdj ? '#eff6ff' : '#fef2f2' }};">
                                    <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $rowNum }}</td>
                                    <td style="white-space: nowrap; font-weight: 600;">{{ date('d M, Y', strtotime($adj->adjustment_date)) }}</td>
                                    <td>
                                        @if($adj->invoice)
                                            <a href="{{ route('invoice.show', $adj->invoice_id) }}" class="font-weight-bold text-primary">
                                                #{{ $adj->invoice->invoice_no }}
                                            </a>
                                        @else
                                            <span class="font-weight-bold">#{{ $adj->invoice_id }}</span>
                                        @endif
                                        <br>
                                        <span class="badge {{ $adj->type === 'exchange' ? 'badge-warning text-dark' : 'badge-info text-white' }}" style="font-size: 10px;">
                                            {{ $adj->type === 'exchange' ? __('Exchange Adjustment') : __('Edit Adjustment') }}
                                        </span>
                                        @if($adj->customer)
                                            <br><small class="text-muted">{{ $adj->customer->name }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-bold {{ $isPositiveAdj ? 'text-primary' : 'text-danger' }}">
                                            {{ $isPositiveAdj ? __('Extra Sale on Edit/Exchange') : __('Reduction / Refund on Edit/Exchange') }}
                                        </div>
                                        <small class="text-muted">
                                            {{ __('Orig Date') }}: {{ $adj->original_invoice_date ? date('d M, Y', strtotime($adj->original_invoice_date)) : '-' }}
                                            | {{ number_format($adj->old_total_amount, 2) }} → {{ number_format($adj->new_total_amount, 2) }}
                                        </small>
                                    </td>
                                    <td style="text-align: center; color: #64748b;">—</td>
                                    <td style="text-align: right; font-family: monospace; color: #64748b;">—</td>
                                    <td style="text-align: right; font-family: monospace; color: #dc2626;">
                                        {{ $adj->discount_diff >= 0 ? '' : '-' }}{{ number_format(abs($adj->discount_diff), 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; font-family: monospace; color: {{ $isPositiveAdj ? '#1d4ed8' : '#dc2626' }};">
                                        {{ $adj->sale_diff >= 0 ? '+' : '' }}{{ number_format($adj->sale_diff, 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; font-family: monospace; color: {{ $adj->profit_diff >= 0 ? '#16a34a' : '#dc2626' }};">
                                        {{ $adj->profit_diff >= 0 ? '+' : '' }}{{ number_format($adj->profit_diff, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather icon-inbox fa-3x mb-3 d-block text-slate-400"></i>
                                        <h6>{{ __('No sales records found for the selected filter range.') }}</h6>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                    @if($rowNum > 0)
                    <tfoot>
                        <tr style="background: #f8fafc; font-weight: 800; border-top: 2px solid #cbd5e1;">
                            <td colspan="6" class="text-right text-uppercase" style="letter-spacing: 0.4px;">{{ __('Total (Selected Range)') }}</td>
                            <td style="text-align: right; font-family: monospace; color: #dc2626;">{{ number_format($tblDiscountTotal, 2) }}</td>
                            <td style="text-align: right; font-family: monospace; color: #0f172a;">{{ number_format($tblSaleTotal, 2) }}</td>
                            <td style="text-align: right; font-family: monospace; color: {{ $tblProfitTotal >= 0 ? '#16a34a' : '#dc2626' }};">
                                {{ $tblProfitTotal >= 0 ? '+' : '' }}{{ number_format($tblProfitTotal, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
