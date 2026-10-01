@extends('backend.layouts.master')
@section('section-title', __('Stock'))
@section('page-title', __('Product Stock'))
@section('action-button')
    <a href="" class="btn add_list_btn" onclick="window.print()">{{ __('Print') }}</a>
@endsection
@push('css')
    <style>
        /* Modern Excel Spreadsheet Matrix Table Styling */
        .excel-table-container {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
            background: #ffffff;
            margin-bottom: 20px;
        }

        .excel-matrix-table {
            width: 100%;
            border-collapse: collapse !important;
            border: 1px solid #cbd5e1 !important;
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
            border: 1px solid #334155 !important;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        .excel-matrix-table tbody td {
            border: 1px solid #e2e8f0 !important;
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
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .excel-cat-badge:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Excel Summary Footer Rows */
        .excel-matrix-table tfoot tr.excel-page-total td {
            background: #f8fafc !important;
            color: #334155 !important;
            font-weight: 700 !important;
            font-size: 12.5px !important;
            border-top: 2px solid #94a3b8 !important;
            border-bottom: 1px solid #cbd5e1 !important;
            border-left: 1px solid #e2e8f0 !important;
            border-right: 1px solid #e2e8f0 !important;
            padding: 9px 8px !important;
            font-variant-numeric: tabular-nums;
        }

        .excel-matrix-table tfoot tr.excel-grand-total td {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            border-top: 1px solid #94a3b8 !important;
            border-bottom: 3px double #334155 !important;
            border-left: 1px solid #cbd5e1 !important;
            border-right: 1px solid #cbd5e1 !important;
            padding: 10px 8px !important;
            font-variant-numeric: tabular-nums;
        }

        /* Dark Theme Support */
        .dark-theme .excel-table-container {
            background: #181438 !important;
            border-color: #334155 !important;
        }
        .dark-theme .excel-matrix-table {
            background: #181438 !important;
            border-color: #334155 !important;
        }
        .dark-theme .excel-matrix-table thead th {
            background: #0f172a !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
        }
        .dark-theme .excel-matrix-table tbody td {
            background: #181438 !important;
            color: #e2e8f0 !important;
            border-color: #334155 !important;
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
            border-color: #334155 !important;
        }
        .dark-theme .excel-matrix-table tfoot tr.excel-page-total td {
            background: #1e1b4b !important;
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        .dark-theme .excel-matrix-table tfoot tr.excel-grand-total td {
            background: #0f172a !important;
            color: #ffffff !important;
            border-top-color: #64748b !important;
            border-bottom: 3px double #94a3b8 !important;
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
            .excel-matrix-table tfoot tr.excel-page-total td {
                background: #f8fafc !important;
                color: #000000 !important;
                border-top: 2px solid #000000 !important;
                border-bottom: 1px solid #000000 !important;
            }
            .excel-matrix-table tfoot tr.excel-grand-total td {
                background: #ffffff !important;
                color: #000000 !important;
                border-top: 1px solid #000000 !important;
                border-bottom: 3px double #000000 !important;
            }
            .h-hide {
                display: none !important;
            }
        }
    </style>
@endpush
@section('content')

    <div class="row">
        <div class="col-lg-12">
            <div class="card m-b-30 card_style">
                <div class="card-header">
                    @include('backend.layouts.includes.report-export-toolbar')
                  
                    <form action="{{ route('report.stock') }}" method="GET">
                        <div class="form-row align-items-end">
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Search Keyword') }}</label>
                                <input type="text" class="form-control" id="search_keyword" name="search_keyword"
                                    value="{{ $keyword }}" placeholder="{{ __('Barcode or Name') }}" style="height: 38px !important;">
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
                                    <a href="{{ route('report.stock') }}" class="btn add_list_btn_reset flex-grow-1" style="height: 38px !important; display: flex; align-items: center; justify-content: center;">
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
                        <table class="table excel-matrix-table text-center">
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
                            <tbody>
                                @php
                                    $row_purchase = 0;
                                    $row_transfer = 0;
                                    $row_receive  = 0;
                                    $row_sale     = 0;
                                    $row_sale_ret = 0;
                                    $row_pur_ret  = 0;
                                    $row_damage   = 0;
                                    $row_available = 0;
                                    $row_stock_qty = 0;
                                    $row_adjust_in_total = 0;
                                    $row_adjust_out_total = 0;
                                @endphp
                                @forelse($products as $data)
                                    @php
                                        $purchased_qty = purchased_qty($data);
                                        $invoiced_qty = invoiced_qty($data);
                                        $stock_qty = product_stock($data);
                                        $stock_transfer_qty = stock_transfer_qty($data);
                                        $stock_receive_qty = stock_receive_qty($data);
                                        $returned_qty = returned_qty($data);
                                        $damaged_qty = damaged_qty($data);
                                        $adjust_in = adjust_in($data);
                                        $adjust_out = adjust_out($data);
                                        $return_pur_qty = return_pur_qty($data);

                                        $row_purchase += (float) $purchased_qty;
                                        $row_transfer += (float) $stock_transfer_qty;
                                        $row_receive  += (float) $stock_receive_qty;
                                        $row_sale     += (float) $invoiced_qty;
                                        $row_sale_ret += (float) $returned_qty;
                                        $row_pur_ret  += (float) $return_pur_qty;
                                        $row_damage   += (float) $damaged_qty;
                                        $row_adjust_in_total   += (float) $adjust_in;
                                        $row_adjust_out_total   += (float) $adjust_out;
                                        
                                        $row_factor = ($data->unit && $data->unit->related_value) ? (float)$data->unit->related_value : 1;
                                        if ($row_factor <= 0) $row_factor = 1;
                                        $row_stock_qty += (product_fake_stock_val($data) / $row_factor);
                                    @endphp
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->index + 1 }}</td>
                                        <td class="text-left">
                                            <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ $data->name }}</div>
                                            <small class="text-muted"><i class="fa fa-barcode mr-1"></i>{{ $data->barcode }}</small>
                                        </td>
                                        <td>
                                            <span class="excel-cat-badge btn-view-category" 
                                                  data-category-name="{{ $data->category->name }}"
                                                  data-product-name="{{ $data->name }} - {{ $data->barcode }}"
                                                  title="{{ __('Click to view category details') }}">
                                                {{ $data->category->name }}
                                            </span>
                                        </td>
                                        @if (env('APP_SUB_CATEGORY') == 'yes')
                                            <td>
                                                <span class="badge badge-light border text-secondary" style="padding: 4px 8px; font-size: 11px;">
                                                    {{ $data->subCategory?->name ?? '-' }}
                                                </span>
                                            </td>
                                        @endif
                                        <td class="col-qty-in">{{ $purchased_qty }}</td>
                                        <td class="col-qty-transfer">
                                            {{ $stock_transfer_qty }}
                                            @php $allTransferOutImeis = []; @endphp
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $transOutQuery = App\Models\TransferItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $transOutQuery->where('from_branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $transOutQuery->where('from_branch_id', $userBranchId);
                                                    }
                                                    
                                                    $transOutItems = $transOutQuery->pluck('imei')->toArray();
                                                    foreach ($transOutItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allTransferOutImeis = array_merge($allTransferOutImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allTransferOutImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Stock Transfer') }}"
                                                            data-imeis="{{ json_encode(array_values($allTransferOutImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allTransferOutImeis) }})
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="col-qty-receive">
                                            {{ $stock_receive_qty }}
                                            @php $allTransferInImeis = []; @endphp
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $transInQuery = App\Models\TransferItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $transInQuery->where('to_branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $transInQuery->where('to_branch_id', $userBranchId);
                                                    }
                                                    
                                                    $transInItems = $transInQuery->pluck('imei')->toArray();
                                                    foreach ($transInItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allTransferInImeis = array_merge($allTransferInImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allTransferInImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Stock Receive') }}"
                                                            data-imeis="{{ json_encode(array_values($allTransferInImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allTransferInImeis) }})
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="col-qty-out">
                                            {{ $invoiced_qty }}
                                            @php
                                                $allSoldImeis = [];
                                            @endphp
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $invQuery = App\Models\InvoiceItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $invQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $invQuery->where('branch_id', $userBranchId);
                                                    }
                                                    
                                                    $invoiceItems = $invQuery->pluck('imei')->toArray();
                                                    foreach ($invoiceItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allSoldImeis = array_merge($allSoldImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allSoldImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Stock Out') }}"
                                                            data-imeis="{{ json_encode(array_values($allSoldImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allSoldImeis) }})
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="col-qty-sale-ret">
                                            {{ $returned_qty }}
                                            @php
                                                $allSaleReturnImeis = [];
                                            @endphp
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $rtnQuery = App\Models\ReturnItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $rtnQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $rtnQuery->where('branch_id', $userBranchId);
                                                    }
                                                    
                                                    $returnItems = $rtnQuery->pluck('imei')->toArray();
                                                    foreach ($returnItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allSaleReturnImeis = array_merge($allSaleReturnImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allSaleReturnImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Sale Return') }}"
                                                            data-imeis="{{ json_encode(array_values($allSaleReturnImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allSaleReturnImeis) }})
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="col-qty-pur-ret">
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                {{ $return_pur_qty }}
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $rtnQuery = App\Models\ReturnPurchaseItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $rtnQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $rtnQuery->where('branch_id', $userBranchId);
                                                    }
                                                    
                                                    $returnPurchaseItems = $rtnQuery->pluck('imei')->toArray();
                                                    $allReturnImeis = [];
                                                    foreach ($returnPurchaseItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allReturnImeis = array_merge($allReturnImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allReturnImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Purchase Return') }}"
                                                            data-imeis="{{ json_encode(array_values($allReturnImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allReturnImeis) }})
                                                    </button>
                                                @endif
                                            @else
                                                {{ $return_pur_qty }}
                                            @endif
                                        </td>
                                        <td class="col-qty-dmg">
                                            {{ $damaged_qty }}
                                            @php
                                                $allDamagedImeis = [];
                                            @endphp
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $dmgQuery = App\Models\DamageItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $dmgQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $dmgQuery->where('branch_id', $userBranchId);
                                                    }
                                                    
                                                    $damageItems = $dmgQuery->pluck('imei')->toArray();
                                                    foreach ($damageItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allDamagedImeis = array_merge($allDamagedImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allDamagedImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Damage') }}"
                                                            data-imeis="{{ json_encode(array_values($allDamagedImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allDamagedImeis) }})
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="col-qty-adj-in">
                                            {{ $adjust_in }}
                                            @php $allAdjustInImeis = []; @endphp
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $adjInQuery = App\Models\AdjustStockItem::where('product_id', $data->id)
                                                        ->where('stock_status', 1)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $adjInQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $adjInQuery->where('branch_id', $userBranchId);
                                                    }
                                                    
                                                    $adjInItems = $adjInQuery->pluck('imei')->toArray();
                                                    foreach ($adjInItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allAdjustInImeis = array_merge($allAdjustInImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allAdjustInImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Adjust In') }}"
                                                            data-imeis="{{ json_encode(array_values($allAdjustInImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allAdjustInImeis) }})
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="col-qty-adj-out">
                                            {{ $adjust_out }}
                                            @php $allAdjustOutImeis = []; @endphp
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $adjOutQuery = App\Models\AdjustStockItem::where('product_id', $data->id)
                                                        ->where('stock_status', 0)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $adjOutQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $adjOutQuery->where('branch_id', $userBranchId);
                                                    }
                                                    
                                                    $adjOutItems = $adjOutQuery->pluck('imei')->toArray();
                                                    foreach ($adjOutItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allAdjustOutImeis = array_merge($allAdjustOutImeis, $imeiArray);
                                                    }
                                                @endphp
                                                @if (count($allAdjustOutImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Adjust Out') }}"
                                                            data-imeis="{{ json_encode(array_values($allAdjustOutImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($allAdjustOutImeis) }})
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            @if ($data->product_variations->count() > 0)
                                                @php
                                                    $var_total = 0;
                                                    foreach ($data->product_variations as $variation) {
                                                        $var_total += variation_stock($variation->id);
                                                    }
                                                @endphp
                                                <span class="excel-stock-badge {{ $var_total > 0 ? 'badge-stock-pos' : ($var_total == 0 ? 'badge-stock-zero' : 'badge-stock-neg') }}">
                                                    {{ $var_total }} {{ $data->unit->name ?? __('Pics') }}
                                                </span>
                                                <div class="d-print-none">
                                                    <button type="button" class="btn btn-xs btn-primary btn-view-variations mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}"
                                                            data-category="{{ $data->category->name }}"
                                                            data-variations="{{ json_encode($data->product_variations->map(function($v) {
                                                                return [
                                                                    'size' => $v->size?->size ?? 'N/A',
                                                                    'color' => $v->color?->color ?? 'N/A',
                                                                    'stock' => variation_stock($v->id)
                                                                ];
                                                            })) }}"
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #007bff; border-color: #007bff; color: #fff; cursor: pointer;">
                                                        <i class="fa fa-list"></i> {{ __('Variations') }}
                                                    </button>
                                                </div>
                                                <div class="mt-2 text-left d-none d-print-block" style="font-size: 11px; background: #f8f9fa; padding: 5px; border-radius: 4px; border: 1px solid #ddd; min-width: 150px;">
                                                    @foreach ($data->product_variations as $v)
                                                        <div class="d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #eee; padding: 2px 0;">
                                                            <span style="margin-right: 10px;">{{ $v->size?->size ?? 'N/A' }} - {{ $v->color?->color ?? 'N/A' }}</span>
                                                            <strong>{{ variation_stock($v->id) }}</strong>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="excel-stock-badge {{ (float)$stock_qty > 0 ? 'badge-stock-pos' : ((float)$stock_qty == 0 ? 'badge-stock-zero' : 'badge-stock-neg') }}">
                                                    {{ $stock_qty }}
                                                </span>
                                            @endif
 
                                            @if ($data->imei == 1 || $data->imei == '1')
                                                @php
                                                    $userBranchId = auth()->user()->branch_id;
                                                    $filterBranchId = session('branch_filter_id');
                                                    $purQuery = App\Models\PurchaseItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->where('imei', '!=', '');
                                                    
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $purQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $purQuery->where('branch_id', $userBranchId);
                                                    }
                                                    
                                                    $purchaseItems = $purQuery->pluck('imei')->toArray();
                                                    $allImeis = [];
                                                    foreach ($purchaseItems as $imeiStr) {
                                                        $imeiArray = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $imeiStr))));
                                                        $allImeis = array_merge($allImeis, $imeiArray);
                                                    }
 
                                                    // Merge Adjust In IMEIs into all received IMEIs
                                                    $allImeis = array_merge($allImeis, $allAdjustInImeis ?? []);

                                                    $snQuery = App\Models\SerialNumber::where('product_id', $data->id)->where('status', 1);
                                                    if ($userBranchId == 1) {
                                                        if ($filterBranchId) {
                                                            $snQuery->where('branch_id', $filterBranchId);
                                                        }
                                                    } else {
                                                        $snQuery->where('branch_id', $userBranchId);
                                                    }
                                                    $snAvailable = $snQuery->pluck('serial')->toArray();
                                                    if (!empty($snAvailable)) {
                                                        $availableImeis = $snAvailable;
                                                    } else if (!App\Models\SerialNumber::where('product_id', $data->id)->exists()) {
                                                        $out = array_merge($allSoldImeis ?? [], $allReturnImeis ?? [], $allDamagedImeis ?? [], $allTransferOutImeis ?? [], $allAdjustOutImeis ?? []);
                                                        $actuallyOut = array_diff($out, $allSaleReturnImeis ?? []);
                                                        $availableImeis = array_diff($allImeis, $actuallyOut);
                                                    } else {
                                                        $availableImeis = [];
                                                    }
                                                @endphp
                                                @if (count($availableImeis) > 0)
                                                    <br>
                                                    <button type="button" class="btn btn-xs btn-info btn-view-imeis mt-1" 
                                                            data-product="{{ $data->name }} - {{ $data->barcode }}" 
                                                            data-column="{{ __('Available Stock') }}"
                                                            data-imeis="{{ json_encode(array_values($availableImeis)) }}" 
                                                            style="padding: 1px 5px; font-size: 10px; border-radius: 3px; background-color: #17a2b8; border-color: #17a2b8; color: #fff;">
                                                        <i class="fa fa-barcode"></i> {{ __('IMEI') }} ({{ count($availableImeis) }})
                                                    </button>
                                                @endif
                                            @endif

                                            @if (is_rack_enabled())
                                            {{-- Rack Badges & Quick Change Button --}}
                                            <div class="mt-2 d-flex flex-wrap align-items-center justify-content-center" id="rack-container-{{ $data->id }}">
                                                <div id="rack-badges-{{ $data->id }}" class="d-inline-flex flex-wrap align-items-center">
                                                    @if ($data->racks->count() > 0)
                                                        @foreach ($data->racks as $rk)
                                                            <span class="badge badge-warning text-dark font-weight-bold mr-1 mb-1" style="font-size: 11px; padding: 3px 6px;">
                                                                <i class="feather icon-layers"></i> {{ $rk->name }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        <span class="badge badge-light text-muted font-italic mr-1 mb-1" style="font-size: 11px; padding: 3px 6px;">
                                                            {{ __('No Rack') }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <button type="button" class="btn btn-xs btn-outline-primary btn-edit-rack mb-1" 
                                                        data-product-id="{{ $data->id }}" 
                                                        data-product-name="{{ $data->name }} - {{ $data->barcode }}" 
                                                        data-rack-ids="{{ json_encode($data->racks->pluck('id')) }}" 
                                                        title="{{ __('Change Rack') }}" 
                                                        style="padding: 2px 6px; font-size: 10px; border-radius: 4px;">
                                                    <i class="feather icon-edit"></i> {{ __('Rack') }}
                                                </button>
                                            </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center text-danger no_data_style py-4 font-weight-bold">{{ __('No Data Available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="excel-page-total">
                                    <td colspan="{{ env('APP_SUB_CATEGORY') == 'yes' ? 4 : 3 }}" class="text-right font-weight-bold text-uppercase">
                                        <i class="feather icon-bookmark mr-1"></i> {{ __('Page Total') }}
                                    </td>
                                    <td class="col-qty-in">{{ number_format($row_purchase) }}</td>
                                    <td class="col-qty-transfer">{{ number_format($row_transfer) }}</td>
                                    <td class="col-qty-receive">{{ number_format($row_receive) }}</td>
                                    <td class="col-qty-out">{{ number_format($row_sale) }}</td>
                                    <td class="col-qty-sale-ret">{{ number_format($row_sale_ret) }}</td>
                                    <td class="col-qty-pur-ret">{{ number_format($row_pur_ret) }}</td>
                                    <td class="col-qty-dmg">{{ number_format($row_damage) }}</td>
                                    <td class="col-qty-adj-in">{{ number_format($row_adjust_in_total) }}</td>
                                    <td class="col-qty-adj-out">{{ number_format($row_adjust_out_total) }}</td>
                                    <td class="font-weight-bold text-dark">{{ number_format($row_stock_qty) }}</td>
                                </tr>
                                <tr class="excel-grand-total">
                                    <td colspan="{{ env('APP_SUB_CATEGORY') == 'yes' ? 4 : 3 }}" class="text-right font-weight-bold text-uppercase">
                                        <i class="feather icon-layers mr-1"></i> {{ __('Total') }}
                                    </td>
                                    <td class="col-qty-in">{{ number_format($grand_purchase) }}</td>
                                    <td class="col-qty-transfer">{{ number_format($grand_transfer) }}</td>
                                    <td class="col-qty-receive">{{ number_format($grand_receive) }}</td>
                                    <td class="col-qty-out">{{ number_format($grand_sale) }}</td>
                                    <td class="col-qty-sale-ret">{{ number_format($grand_sale_ret) }}</td>
                                    <td class="col-qty-pur-ret">{{ number_format($grand_pur_ret) }}</td>
                                    <td class="col-qty-dmg">{{ number_format($grand_damage) }}</td>
                                    <td class="col-qty-adj-in">{{ number_format($grand_adjust_in_total) }}</td>
                                    <td class="col-qty-adj-out">{{ number_format($grand_adjust_out_total) }}</td>
                                    <td class="font-weight-bold text-dark">{{ number_format($grand_stock_qty) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="pagination justify-content-center">
                        {{ $products->onEachSide(1)->links() }}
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

    <script>
        // $(doucment).ready(function(){
        $('#resetBtn').click(function() {
            $("#product_id option:first").prop("selected", true).change();
            $("#category_id option:first").prop("selected", true).change();
            $("#brand_id option:first").prop("selected", true).change();
            $("#search_keyword").val('');
        });
        // });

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
    </script>
@endsection
