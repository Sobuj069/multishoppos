@extends('backend.layouts.master')
@section('section-title', __('Stock'))
@section('page-title', __('Low Stock Report'))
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
            padding: 8px 10px !important;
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
            background-color: #f0fdf4 !important;
        }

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
            .h-hide {
                display: none !important;
            }
        }
    </style>
@endpush
@section('content')

    <div class="row">
        <div class="col-lg-12">
            <div class="card card_style m-b-30">
                <div class="card-header">
                    @include('backend.layouts.includes.report-export-toolbar')
                    
                    <form action="{{ route('report.low.stock') }}" method="GET">
                        <div class="form-row align-items-end h-hide">
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Search') }}</label>
                                <input type="text" class="form-control" style="height: 38px !important;" id="search_keyword" name="search_keyword" value="{{ $keyword }}" placeholder="{{ __('Barcode or Name') }}">
                            </div>  
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Product') }}</label>
                                <select class="select2" name="product_id" id="product_id">
                                    <option value="">{{ __('Select Product') }}</option>
                                    @foreach ($produc as $product)
                                        <option value="{{ $product->id }}" 
                                            {{ $product_id == $product->id ? 'SELECTED' : '' }} >
                                            {{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Category') }}</label>
                                <select name="category_id" id="category_id" class="select2">
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category_id == $category->id ? 'SELECTED' : '' }}
                                            >{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-12 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Brand') }}</label>
                                <select name="brand_id" id="brand_id" class="select2">
                                    <option value="">{{ __('Select Brand') }}</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            {{ $brand_id == $brand->id ? 'SELECTED' : '' }}
                                            >{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-12 mb-3">
                                <div class="d-flex align-items-center" style="gap: 5px;">
                                    <a href="{{ route('report.low.stock') }}" class="btn add_list_btn_reset flex-grow-1" style="height: 38px !important; display: flex; align-items: center; justify-content: center;">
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
                        <table id="alltableinfo" class="table excel-matrix-table text-center">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">{{ __('#SL') }}</th>
                                    <th style="width: 25%; text-align: left;">{{ __('Product') }}</th>
                                    <th>{{ __('Category') }}</th>
                                    <th>{{ __('Brand') }}</th>
                                    <th>{{ __('Low Stock Alert Qty') }}</th>
                                    <th>{{ __('Available Stock') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sl = 1;
                                    $hasData = false;
                                @endphp
                                @foreach($products as $key => $data)
                                    @php
                                        $stock_qty = product_stock($data);
                                        $factor = ($data->unit && $data->unit->related_unit) ? ($data->unit->related_value ?: 1) : 1;
                                        $currentBaseStock = (float)product_fake_stock_val($data);
                                        
                                        if ($data->main_qty !== null && $data->main_qty > 0) {
                                            $alertThresholdInBase = (float)$data->main_qty * $factor;
                                            $isLowStock = ($currentBaseStock <= $alertThresholdInBase);
                                        } else {
                                            $isLowStock = ($currentBaseStock <= 0);
                                        }
                                    @endphp
                                    @if($isLowStock)
                                        @php $hasData = true; @endphp
                                        <tr>
                                            <td class="text-muted font-weight-bold">{{ $sl++ }}</td>
                                            <td class="text-left">
                                                <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ $data->name }}</div>
                                                <small class="text-muted"><i class="fa fa-barcode mr-1"></i>{{ $data->barcode }}</small>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border text-dark" style="font-size: 11px; padding: 4px 8px;">
                                                    {{ $data->category->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border text-secondary" style="font-size: 11px; padding: 4px 8px;">
                                                    {{ ($data->brand_id == NULL) ? __('No Brand') : ($data->brand->name ?? '') }}
                                                </span>
                                            </td>
                                            <td class="font-weight-bold text-danger">
                                                {{ $data->main_qty ?? 0 }} {{ $data->unit->name ?? '' }}
                                            </td>
                                            <td>
                                                <span class="excel-stock-badge {{ (float)$stock_qty > 0 ? 'badge-stock-pos' : ((float)$stock_qty == 0 ? 'badge-stock-zero' : 'badge-stock-neg') }}">
                                                    {{ $stock_qty }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                @if(!$hasData)
                                    <tr>
                                        <td colspan="100%" class="text-center text-danger no_data_style py-4 font-weight-bold">{{ __('No Data Available') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // $(doucment).ready(function(){
            $('#resetBtn').click(function(){
                $("#product_id option:first").prop("selected", true).change();
                $("#category_id option:first").prop("selected", true).change();
                $("#brand_id option:first").prop("selected", true).change();
                $("#search_keyword").val('');
            });
        // });
    </script>
@endsection
