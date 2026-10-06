@extends('backend.layouts.master')
@section('section-title', __('Stock'))
@section('page-title', __('Product Stock'))
@section('action-button')
    <a href="javascript:void(0)" class="btn add_list_btn" onclick="window.print()">
        <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
    </a>
@endsection
@push('css')
    <style>
        /* Executive Stock KPI Dashboard Cards */
        .kpi-stock-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }
        .kpi-stock-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }
        .kpi-stock-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
        }
        .kpi-stock-emerald::before { background: linear-gradient(to bottom, #10b981, #059669); }
        .kpi-stock-blue::before { background: linear-gradient(to bottom, #3b82f6, #1d4ed8); }
        .kpi-stock-purple::before { background: linear-gradient(to bottom, #8b5cf6, #6d28d9); }
        .kpi-stock-amber::before { background: linear-gradient(to bottom, #f59e0b, #d97706); }

        .kpi-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 14px;
            flex-shrink: 0;
        }
        .kpi-stock-emerald .kpi-icon-wrap { background: #ecfdf5; color: #059669; }
        .kpi-stock-blue .kpi-icon-wrap { background: #eff6ff; color: #2563eb; }
        .kpi-stock-purple .kpi-icon-wrap { background: #f5f3ff; color: #7c3aed; }
        .kpi-stock-amber .kpi-icon-wrap { background: #fffbeb; color: #d97706; }

        .kpi-body {
            flex-grow: 1;
            min-width: 0;
        }
        .kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 3px;
        }
        .kpi-value {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }
        .kpi-unit {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }
        .kpi-subtext {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 3px;
            font-weight: 500;
        }

        /* Modern Excel Spreadsheet Matrix Table Styling */
        .excel-table-container {
            border: 2px solid #64748b;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
            background: #ffffff;
            margin-bottom: 15px;
        }

        .excel-matrix-table {
            width: 100%;
            border-collapse: collapse !important;
            border: 2px solid #64748b !important;
            background: #ffffff;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 12.5px;
            margin-bottom: 0 !important;
        }

        .excel-matrix-table thead th {
            background: #1e293b !important;
            color: #f8fafc !important;
            font-weight: 700 !important;
            font-size: 11.5px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            padding: 10px 8px !important;
            border: 1.5px solid #0f172a !important;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .excel-matrix-table tbody td {
            border: 1px solid #64748b !important;
            padding: 7px 9px !important;
            vertical-align: middle !important;
            font-size: 12.5px !important;
            color: #1e293b;
            font-variant-numeric: tabular-nums;
            background: #ffffff;
        }

        .excel-matrix-table tbody tr:nth-child(even) td {
            background-color: #fcfcfd !important;
        }

        .excel-matrix-table tbody tr:hover td {
            background-color: #f0fdf4 !important; /* Excel soft green row highlight */
        }

        /* Column Specific Accents */
        .col-qty-in { color: #059669 !important; font-weight: 700; }
        .col-qty-transfer { color: #475569 !important; font-weight: 600; }
        .col-qty-receive { color: #0284c7 !important; font-weight: 600; }
        .col-qty-out { color: #2563eb !important; font-weight: 700; }
        .col-qty-sale-ret { color: #d97706 !important; font-weight: 600; }
        .col-qty-pur-ret { color: #ea580c !important; font-weight: 600; }
        .col-qty-dmg { color: #dc2626 !important; font-weight: 700; }
        .col-qty-adj-in { color: #059669 !important; font-weight: 600; }
        .col-qty-adj-out { color: #dc2626 !important; font-weight: 600; }

        .excel-stock-badge {
            display: inline-block;
            min-width: 48px;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 12.5px;
            font-variant-numeric: tabular-nums;
            border: 1px solid transparent;
        }
        .excel-stock-badge.badge-stock-pos {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .excel-stock-badge.badge-stock-zero {
            background: #f8fafc;
            color: #64748b;
            border-color: #e2e8f0;
        }
        .excel-stock-badge.badge-stock-neg {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .excel-cat-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .excel-cat-badge:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Excel Summary Footer Rows */
        .excel-matrix-table tfoot tr.excel-grand-total td {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            border-top: 2.5px solid #1e293b !important;
            border-bottom: 3.5px double #0f172a !important;
            border-left: 1px solid #64748b !important;
            border-right: 1px solid #64748b !important;
            padding: 10px 8px !important;
            font-variant-numeric: tabular-nums;
        }

        /* Load More & Infinite Scroll UI */
        .load-more-btn {
            border-radius: 20px;
            font-weight: 600;
            padding: 8px 22px;
            border: 1.5px solid #64748b;
            background: #ffffff;
            color: #1e293b;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        .load-more-btn:hover {
            background: #1e293b;
            color: #ffffff;
            border-color: #1e293b;
        }

        /* Dark Theme Support */
        .dark-theme .kpi-stock-card {
            background: #181438 !important;
            border-color: #334155 !important;
        }
        .dark-theme .kpi-label { color: #94a3b8 !important; }
        .dark-theme .kpi-value { color: #f8fafc !important; }
        .dark-theme .excel-table-container {
            background: #181438 !important;
            border: 2px solid #64748b !important;
        }
        .dark-theme .excel-matrix-table {
            background: #181438 !important;
            border: 2px solid #64748b !important;
        }
        .dark-theme .excel-matrix-table thead th {
            background: #0f172a !important;
            color: #f8fafc !important;
            border: 1.5px solid #475569 !important;
        }
        .dark-theme .excel-matrix-table tbody td {
            background: #181438 !important;
            color: #e2e8f0 !important;
            border: 1px solid #475569 !important;
        }
        .dark-theme .excel-matrix-table tbody tr:nth-child(even) td {
            background-color: #1d1944 !important;
        }
        .dark-theme .excel-matrix-table tbody tr:hover td {
            background-color: #272259 !important;
        }
        .dark-theme .excel-cat-badge {
            background: #1e1b4b !important;
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        .dark-theme .excel-matrix-table tfoot tr.excel-grand-total td {
            background: #0f172a !important;
            color: #ffffff !important;
            border-top: 2.5px solid #64748b !important;
            border-bottom: 3.5px double #cbd5e1 !important;
            border-left: 1px solid #475569 !important;
            border-right: 1px solid #475569 !important;
        }

        /* Print styles */
        @media print {
            .excel-table-container {
                border: none !important;
                box-shadow: none !important;
            }
            .excel-matrix-table {
                border: 1px solid #000000 !important;
            }
            .excel-matrix-table thead th {
                background: #f1f5f9 !important;
                color: #000000 !important;
                border: 1px solid #000000 !important;
            }
            .excel-matrix-table tbody td {
                color: #000000 !important;
                border: 1px solid #999999 !important;
                background: #ffffff !important;
            }
            .excel-matrix-table tfoot tr.excel-grand-total td {
                background: #ffffff !important;
                color: #000000 !important;
                border-top: 1px solid #000000 !important;
                border-bottom: 3px double #000000 !important;
            }
            .h-hide, #load-more-container, #infinite-scroll-loading, #no-more-products, .pagination {
                display: none !important;
            }
        }
    </style>
@endpush
@section('content')

    <!-- Executive Stock KPI Dashboard -->
    <div class="row mb-3" id="stockKpiSection">
        <!-- Total Available Stock Units -->
        <div class="col-xl-3 col-md-6 col-12 mb-2">
            <div class="kpi-stock-card kpi-stock-emerald">
                <div class="kpi-icon-wrap">
                    <i class="feather icon-box"></i>
                </div>
                <div class="kpi-body">
                    <div class="kpi-label">{{ __('Total Available Stock') }}</div>
                    <div class="kpi-value"><span id="kpi-avail-stock">{{ number_format($grand_stock_qty) }}</span> <span class="kpi-unit">{{ __('Units') }}</span></div>
                    <div class="kpi-subtext"><i class="feather icon-check-circle text-success mr-1"></i>{{ __('Current in-hand stock') }}</div>
                </div>
            </div>
        </div>

        <!-- Total Stock Purchase Value (Cost) -->
        <div class="col-xl-3 col-md-6 col-12 mb-2">
            <div class="kpi-stock-card kpi-stock-blue">
                <div class="kpi-icon-wrap">
                    <i class="feather icon-shopping-cart"></i>
                </div>
                <div class="kpi-body">
                    <div class="kpi-label">{{ __('Total Purchase Value') }}</div>
                    <div class="kpi-value">৳ <span id="kpi-pur-value">{{ number_format($grand_purchase_value, 2) }}</span></div>
                    <div class="kpi-subtext"><i class="feather icon-trending-up text-primary mr-1"></i>{{ __('Total Stock Cost Rate') }}</div>
                </div>
            </div>
        </div>

        <!-- Total Sales / MRP Value -->
        <div class="col-xl-3 col-md-6 col-12 mb-2">
            <div class="kpi-stock-card kpi-stock-purple">
                <div class="kpi-icon-wrap">
                    <i class="feather icon-tag"></i>
                </div>
                <div class="kpi-body">
                    <div class="kpi-label">{{ __('Total Sales Value (MRP)') }}</div>
                    <div class="kpi-value">৳ <span id="kpi-sale-value">{{ number_format($grand_mrp_value, 2) }}</span></div>
                    <div class="kpi-subtext"><i class="feather icon-dollar-sign text-purple mr-1"></i>{{ __('Total Expected Sales Rate') }}</div>
                </div>
            </div>
        </div>

        <!-- Inflow & Outflow Movement Summary -->
        <div class="col-xl-3 col-md-6 col-12 mb-2">
            <div class="kpi-stock-card kpi-stock-amber">
                <div class="kpi-icon-wrap">
                    <i class="feather icon-activity"></i>
                </div>
                <div class="kpi-body">
                    <div class="kpi-label">{{ __('Stock In vs Sold') }}</div>
                    <div class="kpi-value" style="font-size: 16px; margin-top: 2px;">
                        <span class="text-success font-weight-bold"><i class="feather icon-arrow-down-left"></i> <span id="kpi-in-qty">{{ number_format($grand_purchase) }}</span> In</span>
                        <span class="text-muted mx-1">|</span>
                        <span class="text-primary font-weight-bold"><i class="feather icon-arrow-up-right"></i> <span id="kpi-out-qty">{{ number_format($grand_sale) }}</span> Out</span>
                    </div>
                    <div class="kpi-subtext"><i class="feather icon-refresh-cw mr-1"></i>{{ __('Total movement summary') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-header">
                    @include('backend.layouts.includes.report-export-toolbar')
                  
                    <form action="{{ route('report.stock') }}" method="GET" id="stockFilterForm">
                        <div class="form-row align-items-end">
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Search Keyword') }}</label>
                                <input type="text" class="form-control" id="search_keyword" name="search_keyword"
                                    value="{{ $keyword }}" placeholder="{{ __('Barcode or Name') }}" style="height: 38px !important;" autocomplete="off">
                            </div>
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Product') }}</label>
                                <select class="select2" name="product_id" id="product_id">
                                    <option value="">{{ __('Select Product') }}</option>
                                    @foreach ($produc as $product)
                                        <option value="{{ $product->id }}" {{ $product_id == $product->id ? 'SELECTED' : '' }}>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Category') }}</label>
                                <select name="category_id" id="category_id" class="select2">
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'SELECTED' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if (env('APP_SUB_CATEGORY') == 'yes')
                                <div class="col-md-2 col-12 mb-3">
                                    <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Sub Category') }}</label>
                                    <select name="sub_category_id" id="sub_category_id" class="select2">
                                        <option value="">{{ __('Select Sub Category') }}</option>
                                        @foreach ($subCategories ?? [] as $subCat)
                                            <option value="{{ $subCat->id }}" {{ ($sub_category_id ?? '') == $subCat->id ? 'SELECTED' : '' }}>
                                                {{ $subCat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Brand') }}</label>
                                <select name="brand_id" id="brand_id" class="select2">
                                    <option value="">{{ __('Select Brand') }}</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $brand_id == $brand->id ? 'SELECTED' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-12 mb-3">
                                <div class="d-flex align-items-center" style="gap: 5px;">
                                    <button type="submit" class="btn add_list_btn flex-grow-1" style="height: 38px !important; display: flex; align-items: center; justify-content: center;">
                                        <i class="feather icon-filter mr-1"></i> {{ __('Filter') }}
                                    </button>
                                    <a href="{{ route('report.stock') }}" class="btn add_list_btn_reset flex-grow-1" id="btnStockReset" style="height: 38px !important; display: flex; align-items: center; justify-content: center;">
                                        <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                                    </a>
                                    <a href="#" class="btn add_list_btn flex-grow-1" style="height: 38px !important; display: flex; align-items: center; justify-content: center;" onclick="window.print()">
                                        <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
                <div class="card-body">
                    <div class="table-responsive excel-table-container">
                        <table class="table excel-matrix-table text-center" id="stockMatrixTable">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">{{ __('#SL') }}</th>
                                    <th style="width: 22%; text-align: left;">{{ __('Product') }}</th>
                                    <th>{{ __('Category') }}</th>
                                    @if (env('APP_SUB_CATEGORY') == 'yes')
                                        <th>{{ __('Sub Category') }}</th>
                                    @endif
                                    <th>{{ __('Stock In') }}</th>
                                    <th>{{ __('Stock Transfer') }}</th>
                                    <th>{{ __('Stock Receive') }}</th>
                                    <th>{{ __('Stock Out') }}</th>
                                    <th>{{ __('Sale Return') }}</th>
                                    <th>{{ __('Purchase Return') }}</th>
                                    <th>{{ __('Damage') }}</th>
                                    <th>{{ __('Adjust In') }}</th>
                                    <th>{{ __('Adjust Out') }}</th>
                                    <th>{{ __('Available Stock') }}</th>
                                </tr>
                            </thead>
                            <tbody id="stock-table-body">
                                @include('backend.pages.report.partials.stock_rows', ['products' => $products, 'startIndex' => 0])
                            </tbody>
                            <tfoot>
                                <tr class="excel-grand-total">
                                    <td colspan="{{ env('APP_SUB_CATEGORY') == 'yes' ? 4 : 3 }}" class="text-right font-weight-bold text-uppercase">
                                        <i class="feather icon-layers mr-1"></i> {{ __('Total') }}
                                    </td>
                                    <td class="col-qty-in" id="footer-grand-purchase">{{ number_format($grand_purchase) }}</td>
                                    <td class="col-qty-transfer" id="footer-grand-transfer">{{ number_format($grand_transfer) }}</td>
                                    <td class="col-qty-receive" id="footer-grand-receive">{{ number_format($grand_receive) }}</td>
                                    <td class="col-qty-out" id="footer-grand-sale">{{ number_format($grand_sale) }}</td>
                                    <td class="col-qty-sale-ret" id="footer-grand-sale-ret">{{ number_format($grand_sale_ret) }}</td>
                                    <td class="col-qty-pur-ret" id="footer-grand-pur-ret">{{ number_format($grand_pur_ret) }}</td>
                                    <td class="col-qty-dmg" id="footer-grand-damage">{{ number_format($grand_damage) }}</td>
                                    <td class="col-qty-adj-in" id="footer-grand-adjust-in">{{ number_format($grand_adjust_in_total) }}</td>
                                    <td class="col-qty-adj-out" id="footer-grand-adjust-out">{{ number_format($grand_adjust_out_total) }}</td>
                                    <td class="font-weight-bold text-dark" id="footer-grand-stock-qty">{{ number_format($grand_stock_qty) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Infinite Scroll / Modern Pagination Controls -->
                    <div id="infinite-scroll-loading" style="display:none;" class="text-center py-3">
                        <i class="fa fa-spinner fa-spin fa-2x" style="color: #1e293b;"></i>
                        <div class="mt-1 font-weight-bold text-muted small">{{ __('Loading more stock data...') }}</div>
                    </div>

                    <div id="load-more-container" class="text-center my-3" style="{{ $products->hasMorePages() ? '' : 'display:none;' }}">
                        <button type="button" id="btn-load-more" class="btn load-more-btn">
                            <i class="feather icon-arrow-down mr-1"></i> {{ __('Load More') }} 
                            (<span id="showing-text">{{ __('Showing') }} <span id="current-count">{{ $products->lastItem() ?? 0 }}</span> {{ __('of') }} <span id="total-count">{{ $products->total() }}</span></span>)
                        </button>
                    </div>

                    <div id="no-more-products" class="text-center text-muted py-3" style="{{ !$products->hasMorePages() && $products->total() > 0 ? '' : 'display:none;' }}">
                        <i class="feather icon-check-circle mr-1 text-success"></i> {{ __('Showing all') }} <span id="final-total-count">{{ $products->total() }}</span> {{ __('products') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View IMEI Modal -->
    <div class="modal fade" id="viewImeiModal" tabindex="-1" role="dialog" aria-labelledby="viewImeiModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content card_style">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="viewImeiModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-left">
                    <div class="form-group">
                        <label class="font-weight-bold mb-2" id="viewImeiListLabel"></label>
                        <div id="viewImeiList" class="imei-list-container">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 500;">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Variations Modal -->
    <div class="modal fade" id="viewVariationsModal" tabindex="-1" role="dialog" aria-labelledby="viewVariationsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content card_style">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="viewVariationsModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-left">
                    <div class="mb-3">
                        <span class="badge badge-info" id="viewVariationsCategory" style="font-size: 12px; padding: 6px 10px;"></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>{{ __('Size') }}</th>
                                    <th>{{ __('Color') }}</th>
                                    <th class="text-right">{{ __('Stock') }}</th>
                                </tr>
                            </thead>
                            <tbody id="viewVariationsList">
                            </tbody>
                            <tfoot>
                                <tr class="font-weight-bold bg-light">
                                    <td colspan="2" class="text-left">{{ __('Total Qty =') }}</td>
                                    <td class="text-right" id="viewVariationsTotal"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 500;">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Category Modal -->
    <div class="modal fade" id="viewCategoryModal" tabindex="-1" role="dialog" aria-labelledby="viewCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content card_style">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="viewCategoryModalLabel">{{ __('Category Details') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-left">
                    <div class="form-group">
                        <label class="font-weight-bold mb-1">{{ __('Product:') }}</label>
                        <p id="viewCategoryProduct" class="text-muted mb-3" style="font-size: 14px; font-weight: 500;"></p>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold mb-1">{{ __('Category Name:') }}</label>
                        <h4 class="text-info font-weight-bold mb-0" id="viewCategoryName"></h4>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px; font-weight: 500;">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>

    @if (is_rack_enabled())
    <!-- Change Rack Modal -->
    <div class="modal fade" id="changeRackModal" tabindex="-1" role="dialog" aria-labelledby="changeRackModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content card_style">
                <form id="changeRackForm">
                    @csrf
                    <input type="hidden" id="changeRackProductId" name="product_id">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold" id="changeRackModalLabel">{{ __('Assign / Change Rack') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-left">
                        <div class="form-group">
                            <label class="font-weight-bold mb-1">{{ __('Product:') }}</label>
                            <p id="changeRackProductName" class="text-primary mb-3" style="font-size: 14px; font-weight: 600;"></p>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold mb-1">{{ __('Select Rack(s):') }}</label>
                            <select name="rack_ids[]" id="changeRackSelect" class="form-control select2" multiple style="width: 100%" data-placeholder="{{ __('Select Rack(s)') }}">
                                @foreach ($racks ?? [] as $rackItem)
                                    <option value="{{ $rackItem->id }}">{{ $rackItem->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">{{ __('You can select multiple racks for this product.') }}</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary" id="btnSaveRack" style="border-radius: 8px;">{{ __('Save Changes') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // ----------------------------------------------------
            // Real-Time Filter & Modern Infinite Scroll Setup
            // ----------------------------------------------------
            let currentPage = {{ $products->currentPage() }};
            let hasMorePages = {{ $products->hasMorePages() ? 'true' : 'false' }};
            let isLoading = false;
            let activeFilterRequest = null;
            let searchTimeout = null;

            function getFilterQuery(page) {
                let params = $('#stockFilterForm').serializeArray();
                params = params.filter(function(p) { return p.value && p.value.trim() !== ''; });
                params.push({ name: 'page', value: page });
                return $.param(params);
            }

            function updateKpiAndTotals(res) {
                if (res.grand_stock_qty !== undefined) $('#kpi-avail-stock').text(res.grand_stock_qty);
                if (res.grand_purchase_value !== undefined) $('#kpi-pur-value').text(res.grand_purchase_value);
                if (res.grand_mrp_value !== undefined) $('#kpi-sale-value').text(res.grand_mrp_value);
                if (res.grand_purchase !== undefined) $('#kpi-in-qty').text(res.grand_purchase);
                if (res.grand_sale !== undefined) $('#kpi-out-qty').text(res.grand_sale);

                if (res.grand_purchase !== undefined) $('#footer-grand-purchase').text(res.grand_purchase);
                if (res.grand_transfer !== undefined) $('#footer-grand-transfer').text(res.grand_transfer);
                if (res.grand_receive !== undefined) $('#footer-grand-receive').text(res.grand_receive);
                if (res.grand_sale !== undefined) $('#footer-grand-sale').text(res.grand_sale);
                if (res.grand_sale_ret !== undefined) $('#footer-grand-sale-ret').text(res.grand_sale_ret);
                if (res.grand_pur_ret !== undefined) $('#footer-grand-pur-ret').text(res.grand_pur_ret);
                if (res.grand_damage !== undefined) $('#footer-grand-damage').text(res.grand_damage);
                if (res.grand_adjust_in_total !== undefined) $('#footer-grand-adjust-in').text(res.grand_adjust_in_total);
                if (res.grand_adjust_out_total !== undefined) $('#footer-grand-adjust-out').text(res.grand_adjust_out_total);
                if (res.grand_stock_qty !== undefined) $('#footer-grand-stock-qty').text(res.grand_stock_qty);
            }

            function loadMoreStock() {
                if (isLoading || !hasMorePages) return;
                isLoading = true;

                $('#infinite-scroll-loading').show();
                $('#btn-load-more').prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> {{ __("Loading...") }}');

                let nextPage = currentPage + 1;
                let queryStr = getFilterQuery(nextPage);

                $.ajax({
                    url: "{{ route('report.stock') }}?" + queryStr,
                    type: 'GET',
                    dataType: 'json',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function(res) {
                        if (res.success && res.html && res.html.trim() !== '') {
                            $('#stock-table-body').append(res.html);
                            currentPage = res.current_page;
                            hasMorePages = res.has_more;

                            $('#current-count').text(res.to || 0);
                            $('#total-count').text(res.total || 0);
                            $('#final-total-count').text(res.total || 0);

                            if (!hasMorePages) {
                                $('#load-more-container').hide();
                                $('#no-more-products').show();
                            } else {
                                $('#load-more-container').show();
                                $('#btn-load-more').prop('disabled', false).html('<i class="feather icon-arrow-down mr-1"></i> {{ __("Load More") }} ({{ __("Showing") }} <span id="current-count">' + res.to + '</span> {{ __("of") }} <span id="total-count">' + res.total + '</span>)');
                            }
                        } else {
                            hasMorePages = false;
                            $('#load-more-container').hide();
                            $('#no-more-products').show();
                        }
                    },
                    error: function() {
                        // Error loading more
                    },
                    complete: function() {
                        isLoading = false;
                        $('#infinite-scroll-loading').hide();
                        $('#btn-load-more').prop('disabled', false);
                    }
                });
            }

            function triggerFilterAjax() {
                if (activeFilterRequest) {
                    activeFilterRequest.abort();
                }

                isLoading = true;
                $('#infinite-scroll-loading').show();
                $('#load-more-container').hide();
                $('#no-more-products').hide();

                let queryStr = getFilterQuery(1);

                activeFilterRequest = $.ajax({
                    url: "{{ route('report.stock') }}?" + queryStr,
                    type: 'GET',
                    dataType: 'json',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function(res) {
                        if (res.success) {
                            $('#stock-table-body').html(res.html);
                            currentPage = res.current_page;
                            hasMorePages = res.has_more;

                            $('#current-count').text(res.to || 0);
                            $('#total-count').text(res.total || 0);
                            $('#final-total-count').text(res.total || 0);

                            updateKpiAndTotals(res);

                            if (!hasMorePages) {
                                $('#load-more-container').hide();
                                if (res.total > 0) {
                                    $('#no-more-products').show();
                                }
                            } else {
                                $('#load-more-container').show();
                                $('#btn-load-more').prop('disabled', false).html('<i class="feather icon-arrow-down mr-1"></i> {{ __("Load More") }} ({{ __("Showing") }} <span id="current-count">' + res.to + '</span> {{ __("of") }} <span id="total-count">' + res.total + '</span>)');
                            }
                        }
                    },
                    error: function(xhr, status) {
                        if (status !== 'abort') {
                            // error
                        }
                    },
                    complete: function() {
                        isLoading = false;
                        $('#infinite-scroll-loading').hide();
                    }
                });
            }

            // Window Scroll event for auto infinite loading
            $(window).on('scroll', function() {
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 350) {
                    if (hasMorePages && !isLoading) {
                        loadMoreStock();
                    }
                }
            });

            // Manual Load More button click
            $('#btn-load-more').on('click', function(e) {
                e.preventDefault();
                loadMoreStock();
            });

            // Real-Time filter on form submit
            $('#stockFilterForm').on('submit', function(e) {
                e.preventDefault();
                triggerFilterAjax();
            });

            // Instant filter on dropdown selects
            $('#product_id, #category_id, #sub_category_id, #brand_id').on('change', function() {
                triggerFilterAjax();
            });

            // Instant filter on Search Keyword typing (debounced)
            $('#search_keyword').on('input keyup', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    triggerFilterAjax();
                }, 350);
            });

            // Reset button handler
            $('#btnStockReset').on('click', function(e) {
                e.preventDefault();
                $('#search_keyword').val('');
                $("#product_id").val('').trigger('change');
                $("#category_id").val('').trigger('change');
                if ($("#sub_category_id").length) $("#sub_category_id").val('').trigger('change');
                $("#brand_id").val('').trigger('change');
                triggerFilterAjax();
            });

            // ----------------------------------------------------
            // Modal Handlers (delegated for dynamic rows)
            // ----------------------------------------------------
            $(document).on('click', '.btn-view-imeis', function() {
                let title = $(this).data('product');
                let column = $(this).data('column');
                let imeis = $(this).data('imeis') || [];
                
                $('#viewImeiModalLabel').text(title);
                $('#viewImeiListLabel').text(column + ' IMEIs (' + imeis.length + '):');
                
                let html = '<ol class="imei-ol-list" style="padding-left: 20px;">';
                imeis.forEach(function(imei) {
                    html += '<li class="mb-1">' + imei + '</li>';
                });
                html += '</ol>';
                if (imeis.length === 0) {
                    html = '<div class="text-muted text-center">No IMEIs available</div>';
                }
                $('#viewImeiList').html(html);
                $('#viewImeiModal').modal('show');
            });

            $(document).on('click', '.btn-view-variations', function() {
                let title = $(this).data('product');
                let category = $(this).data('category');
                let variations = $(this).data('variations') || [];
                
                $('#viewVariationsModalLabel').text(title);
                $('#viewVariationsCategory').text('{{ __("Category:") }} ' + category);
                
                let html = '';
                let total = 0;
                variations.forEach(function(v) {
                    total += parseFloat(v.stock) || 0;
                    html += '<tr>' +
                            '<td>' + v.size + '</td>' +
                            '<td>' + v.color + '</td>' +
                            '<td class="text-right">' + v.stock + ' Pics</td>' +
                            '</tr>';
                });
                $('#viewVariationsList').html(html);
                $('#viewVariationsTotal').text(total + ' Pics');
                $('#viewVariationsModal').modal('show');
            });

            $(document).on('click', '.btn-view-category', function() {
                let categoryName = $(this).data('category-name');
                let productName = $(this).data('product-name');
                
                $('#viewCategoryProduct').text(productName);
                $('#viewCategoryName').text(categoryName);
                $('#viewCategoryModal').modal('show');
            });

            @if (is_rack_enabled())
            $(document).on('click', '.btn-edit-rack', function() {
                let productId = $(this).data('product-id');
                let productName = $(this).data('product-name');
                let rackIds = $(this).data('rack-ids') || [];
                
                $('#changeRackProductId').val(productId);
                $('#changeRackProductName').text(productName);
                $('#changeRackSelect').val(rackIds).trigger('change');
                $('#changeRackModal').modal('show');
            });

            $('#changeRackForm').on('submit', function(e) {
                e.preventDefault();
                let productId = $('#changeRackProductId').val();
                let url = "{{ url('product') }}/" + productId + "/update-racks";
                let formData = $(this).serialize();
                let btn = $('#btnSaveRack');
                btn.prop('disabled', true).text('{{ __("Saving...") }}');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        btn.prop('disabled', false).text('{{ __("Save Changes") }}');
                        $('#changeRackModal').modal('hide');
                        if (response.success) {
                            let badgesHtml = '';
                            let updatedRackIds = [];
                            if (response.racks && response.racks.length > 0) {
                                response.racks.forEach(function(rk) {
                                    updatedRackIds.push(rk.id);
                                    badgesHtml += '<span class="badge badge-warning text-dark font-weight-bold mr-1 mb-1" style="font-size: 11px; padding: 3px 6px;"><i class="feather icon-layers"></i> ' + rk.name + '</span>';
                                });
                            } else {
                                badgesHtml = '<span class="badge badge-light text-muted font-italic mr-1 mb-1" style="font-size: 11px; padding: 3px 6px;">{{ __("No Rack") }}</span>';
                            }
                            $('#rack-badges-' + productId).html(badgesHtml);
                            $('.btn-edit-rack[data-product-id="' + productId + '"]').data('rack-ids', updatedRackIds);

                            if (typeof iziToast !== 'undefined') {
                                iziToast.success({
                                    title: '{{ __("Success") }}',
                                    message: response.message,
                                    position: 'topRight'
                                });
                            }
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text('{{ __("Save Changes") }}');
                        if (typeof iziToast !== 'undefined') {
                            iziToast.error({
                                title: '{{ __("Error") }}',
                                message: '{{ __("Failed to update rack!") }}',
                                position: 'topRight'
                            });
                        }
                    }
                });
            });
            @endif
        });
    </script>
@endpush
