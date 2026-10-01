@extends('backend.layouts.master')
@section('section-title', __('Stock'))
@section('page-title', __('IMEI Stock Report'))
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

        .col-qty-in { color: #059669 !important; font-weight: 700; }
        .col-qty-out { color: #2563eb !important; font-weight: 700; }
        .col-qty-sale-ret { color: #d97706 !important; font-weight: 600; }
        .col-qty-pur-ret { color: #ea580c !important; font-weight: 600; }
        .col-qty-dmg { color: #dc2626 !important; font-weight: 700; }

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
            <div class="card m-b-30 card_style">
                <div class="card-header">
                    @include('backend.layouts.includes.report-export-toolbar')
                    @php
                        $brands = App\Models\Brand::get();
                        $categories = App\Models\Category::get();
                        $produc = App\Models\Product::get();
                    @endphp
                    <form action="{{ route('report.stock') }}" method="GET">
                        <div class="form-row align-items-end h-hide">
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-bold text-muted small uppercase mb-1">{{ __('Search') }}</label>
                                <input type="text" class="form-control" style="height: 38px !important;" id="search_keyword" name="search_keyword" value="{{ $keyword }}" placeholder="{{ __('Barcode or Name') }}">
                            </div>  
                            <div class="col-md-3 mb-3">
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
                            
                            <div class="col-md-2 mb-3">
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
                            <div class="col-md-2 mb-3">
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
                            <div class="col-md-2 mb-3">
                                <a href="{{ route('report.stock') }}" class="btn add_list_btn_reset w-100" style="height: 38px !important; display: flex; align-items: center; justify-content: center;">
                                    <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                                </a>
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
                                    <th style="width: 20%; text-align: left;">{{ __('Product') }}</th>
                                    <th>{{ __('Category') }}</th>
                                    <th>{{ __('Stock In') }}</th>
                                    <th>{{ __('Stock Out') }}</th>
                                    <th>{{ __('Sale Return') }}</th>
                                    <th>{{ __('Purchase Return') }}</th>
                                    <th>{{ __('Damage') }}</th>
                                    <th>{{ __('Available Stock') }}</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @forelse($products as $data)
                                    @php
                                        $purchased_qty = purchased_qty($data);
                                        $invoiced_qty = invoiced_qty($data);
                                        $stock_qty = product_stock($data);
                                        $returned_qty = returned_qty($data);
                                        $damaged_qty = damaged_qty($data);
                                        $return_pur_qty = return_pur_qty($data);
                                    @endphp
                                    <tr>
                                        <td class="text-muted font-weight-bold">{{ $loop->index + 1 }}</td>
                                        <td class="text-left">
                                            <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ $data->name }}</div>
                                            <small class="text-muted"><i class="fa fa-barcode mr-1"></i>{{ $data->barcode }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-light border text-dark" style="font-size: 11px; padding: 4px 8px;">
                                                {{ $data->category?->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="col-qty-in">{{ $purchased_qty }}</td>
                                        <td class="col-qty-out">
                                            {{ $invoiced_qty }}
                                            @if($data->has_serial == 1)
                                                @php
                                                    $soldImeisRaw = App\Models\InvoiceItem::where('product_id', $data->id)
                                                        ->whereNotNull('imei')
                                                        ->whereHas('invoice', function ($q) {
                                                            $q->where('status', '!=', 2);
                                                        })
                                                        ->pluck('imei');

                                                    $serialsAvailable = App\Models\SerialNumber::where('product_id', $data->id)
                                                        ->where('status', 1)
                                                        ->pluck('serial');

                                                    $serialsSoldDb = App\Models\SerialNumber::where('product_id', $data->id)
                                                        ->where('status', 0)
                                                        ->pluck('serial');

                                                    $soldImeis = [];
                                                    foreach ($serialsSoldDb as $s) {
                                                        $s = trim((string) $s);
                                                        if ($s !== '') {
                                                            $soldImeis[$s] = true;
                                                        }
                                                    }

                                                    foreach ($soldImeisRaw as $raw) {
                                                        $raw = str_replace("\r", "", (string) $raw);
                                                        $parts = preg_split('/\r?\n/', $raw) ?: [];
                                                        foreach ($parts as $p) {
                                                            $p = trim((string) $p);
                                                            if ($p !== '') {
                                                                $soldImeis[$p] = true;
                                                            }
                                                        }
                                                    }

                                                    $soldImeisList = array_keys($soldImeis);
                                                @endphp
                                                @if(count($soldImeisList) > 0)
                                                    <div class="mt-1 text-left" style="font-size: 12px;">
                                                        <div class="font-weight-bold text-muted small">IMEI:</div>
                                                        <ol class="pl-3 mb-0">
                                                            @foreach ($soldImeisList as $sImei)
                                                                <li>{{ $sImei }}</li>
                                                            @endforeach
                                                        </ol>
                                                    </div>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="col-qty-sale-ret">{{ $returned_qty }}</td>
                                        <td class="col-qty-pur-ret">{{ $return_pur_qty }}</td>
                                        <td class="col-qty-dmg">{{ $damaged_qty }}</td>
                                        <td>
                                            <span class="excel-stock-badge {{ (float)$stock_qty > 0 ? 'badge-stock-pos' : ((float)$stock_qty == 0 ? 'badge-stock-zero' : 'badge-stock-neg') }}">
                                                {{ $stock_qty }}
                                            </span>
                                            @if($data->has_serial == 1)
                                                @php
                                                    if (!isset($soldImeis)) {
                                                        $soldImeisRaw = App\Models\InvoiceItem::where('product_id', $data->id)
                                                            ->whereNotNull('imei')
                                                            ->whereHas('invoice', function ($q) {
                                                                $q->where('status', '!=', 2);
                                                            })
                                                            ->pluck('imei');

                                                        $serialsAvailable = App\Models\SerialNumber::where('product_id', $data->id)
                                                            ->where('status', 1)
                                                            ->pluck('serial');

                                                        $serialsSoldDb = App\Models\SerialNumber::where('product_id', $data->id)
                                                            ->where('status', 0)
                                                            ->pluck('serial');

                                                        $soldImeis = [];
                                                        foreach ($serialsSoldDb as $s) {
                                                            $s = trim((string) $s);
                                                            if ($s !== '') {
                                                                $soldImeis[$s] = true;
                                                            }
                                                        }

                                                        foreach ($soldImeisRaw as $raw) {
                                                            $raw = str_replace("\r", "", (string) $raw);
                                                            $parts = preg_split('/\r?\n/', $raw) ?: [];
                                                            foreach ($parts as $p) {
                                                                $p = trim((string) $p);
                                                                if ($p !== '') {
                                                                    $soldImeis[$p] = true;
                                                                }
                                                            }
                                                        }
                                                    }

                                                    $availableImeis = [];
                                                    foreach ($serialsAvailable as $s) {
                                                        $s = trim((string) $s);
                                                        if ($s !== '') {
                                                            $availableImeis[] = $s;
                                                        }
                                                    }
                                                @endphp
                                                @if(count($availableImeis) > 0)
                                                    <div class="mt-1 text-left" style="font-size: 12px;">
                                                        <div class="font-weight-bold text-muted small">IMEI:</div>
                                                        <ol class="pl-3 mb-0">
                                                            @foreach ($availableImeis as $aImei)
                                                                <li>{{ $aImei }}</li>
                                                            @endforeach
                                                        </ol>
                                                    </div>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center no_data_style text-danger py-4 font-weight-bold">{{ __('No Data Available') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination justify-content-center">
                        {{ $products->onEachSide(1)->links() }}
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
