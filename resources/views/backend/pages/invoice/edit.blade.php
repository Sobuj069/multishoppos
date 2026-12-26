@extends('backend.layouts.master')
@section('page-title', __('Invoice Edit & Exchange'))

@push('css')
    <style>
        .invoice-contentbar {
            margin: 15px 15px 40px 15px !important;
            padding: 0 !important;
        }
        .invoice-edit-wrapper {
            max-width: 1400px;
            margin: 0 auto;
        }
        .modern-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1.5px solid #94a3b8;
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.08);
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .dark-theme .modern-card {
            background: #130f2e !important;
            border-color: #334155 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
        }
        .modern-card-header {
            padding: 14px 20px;
            background: #f1f5f9;
            border-bottom: 1.5px solid #94a3b8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .dark-theme .modern-card-header {
            background: #171338 !important;
            border-bottom-color: #334155 !important;
        }
        .modern-card-header h5 {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .dark-theme .modern-card-header h5 {
            color: #ffffff !important;
        }
        
        /* Top Meta Cards */
        .meta-stat-card {
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 14px 16px;
            height: 100%;
            transition: all 0.2s ease;
        }
        .dark-theme .meta-stat-card {
            background: #171338 !important;
            border-color: #334155 !important;
        }
        .meta-stat-card .label {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .dark-theme .meta-stat-card .label {
            color: #94a3b8 !important;
        }
        .meta-stat-card .value {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
        }
        .dark-theme .meta-stat-card .value {
            color: #f1f5f9 !important;
        }
        .due-alert-card {
            background: #fef2f2;
            border: 1.5px solid #fca5a5;
        }
        .dark-theme .due-alert-card {
            background: #2a121d !important;
            border-color: #4c1d2d !important;
        }

        /* Search Bar */
        .search-container {
            background: #ffffff;
            border: 1.5px solid #94a3b8;
            border-radius: 10px;
            padding: 4px 14px;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            gap: 10px;
        }
        .search-container:focus-within {
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.15);
        }
        .dark-theme .search-container {
            background: #171338 !important;
            border-color: #475569 !important;
        }
        .search-icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: linear-gradient(135deg, #334155 0%, #0f172a 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .search-input {
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            padding: 8px 0 !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            width: 100%;
        }
        .search-input:focus {
            outline: none !important;
            box-shadow: none !important;
        }
        .dark-theme .search-input {
            color: #ffffff !important;
        }

        /* High-Contrast Table with Darker Borders */
        .modern-table {
            border-collapse: collapse !important;
            border-spacing: 0 !important;
            border-radius: 8px !important;
            overflow: hidden !important;
            border: 1.5px solid #64748b !important;
            margin-bottom: 0 !important;
            width: 100% !important;
        }
        .modern-table thead th {
            background: #0f172a !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            font-size: 12px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            padding: 12px 10px !important;
            border: 1px solid #334155 !important;
            vertical-align: middle !important;
            text-align: center;
        }
        .modern-table tbody tr {
            transition: all 0.15s ease;
        }
        .modern-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .dark-theme .modern-table tbody tr:hover {
            background-color: #1e293b !important;
        }
        .modern-table tbody td {
            vertical-align: middle !important;
            padding: 10px 8px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 13px;
        }
        .dark-theme .modern-table tbody td {
            border: 1px solid #334155 !important;
            color: #e2e8f0 !important;
        }
        .product-name-title {
            font-weight: 800;
            color: #0f172a;
            font-size: 13.5px;
            text-align: left;
        }
        .dark-theme .product-name-title {
            color: #f1f5f9 !important;
        }
        .barcode-chip {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 5px;
            margin-top: 3px;
            border: 1.5px solid #cbd5e1;
        }
        .dark-theme .barcode-chip {
            background: #1e293b !important;
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        .btn-imei-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: linear-gradient(135deg, #334155 0%, #0f172a 100%);
            color: #ffffff !important;
            border-radius: 6px;
            padding: 4px 9px;
            font-size: 11px;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-imei-badge:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.4);
            color: #ffffff;
        }
        .modern-table .form-control {
            border-radius: 6px !important;
            border: 1.5px solid #94a3b8 !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            padding: 4px 6px !important;
            height: 36px !important;
            text-align: center;
            transition: all 0.2s ease;
            background: #ffffff;
            color: #0f172a;
        }
        .modern-table .form-control:focus {
            border-color: #0f172a !important;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.15) !important;
        }
        .dark-theme .modern-table .form-control {
            background-color: #171338 !important;
            border-color: #475569 !important;
            color: #ffffff !important;
        }
        .modern-table .form-control[readonly] {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
            font-weight: 800 !important;
        }
        .dark-theme .modern-table .form-control[readonly] {
            background-color: #0d1220 !important;
            color: #38bdf8 !important;
        }
        .unit-badge {
            font-size: 11.5px;
            font-weight: 800;
            color: #1e293b;
            background: #e2e8f0;
            padding: 4px 7px;
            border-radius: 6px;
            border: 1.5px solid #cbd5e1;
            white-space: nowrap;
        }
        .dark-theme .unit-badge {
            background: #1e293b !important;
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        .btn-trash-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #fef2f2;
            color: #dc2626;
            border: 1.5px solid #fca5a5;
            transition: all 0.2s ease;
        }
        .btn-trash-action:hover {
            background: #dc2626;
            color: #ffffff;
            transform: scale(1.05);
        }
        .dark-theme .btn-trash-action {
            background: #3c1626 !important;
            color: #f87171 !important;
            border-color: #5c1d35 !important;
        }

        /* Summary Section */
        .summary-box {
            background: #ffffff;
            border: 1.5px solid #94a3b8;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
        }
        .dark-theme .summary-box {
            background: #171338 !important;
            border-color: #334155 !important;
        }
        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13.5px;
        }
        .dark-theme .summary-row {
            border-bottom-color: #334155 !important;
        }
        .summary-row:last-child {
            border-bottom: none;
        }
        .summary-row .title {
            font-weight: 800;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .dark-theme .summary-row .title {
            color: #cbd5e1 !important;
        }
        .pill-btn {
            border-radius: 6px !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            padding: 3px 8px !important;
            transition: all 0.2s ease !important;
            cursor: pointer;
        }
        .btn-neutral-pill {
            background: #f1f5f9;
            border: 1.5px solid #94a3b8;
            color: #0f172a !important;
        }
        .btn-neutral-pill:hover {
            background: #0f172a;
            color: #ffffff !important;
            border-color: #0f172a;
        }
        .btn-update-invoice {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important;
            font-weight: 700;
            font-size: 16px;
            padding: 12px 36px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-update-invoice:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.45);
            color: #ffffff !important;
        }

        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
@endpush

@section('invoice')
    <div class="invoice-contentbar">
        <div class="invoice-edit-wrapper">
            <form action="{{ route('invoice.up', $invoice->id) }}" id="payment_form" method="POST">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $invoice->customer_id }}">

                {{-- Top Info & Meta Card --}}
                <div class="modern-card">
                    <div class="modern-card-header">
                        <h5>
                            <i class="feather icon-edit-3" style="color: #0f172a;"></i>
                            {{ __('Edit & Exchange Invoice') }} #<strong>{{ $invoice->invoice_no }}</strong>
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-dark px-2 py-1" style="font-size: 12px; background: #0f172a;">{{ __('Branch') }}: {{ $invoice->branch?->name ?? __('Default') }}</span>
                            <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-outline-secondary ml-2 py-1 px-2" style="border-radius: 6px; font-size: 12px; font-weight: 700;">
                                <i class="feather icon-list mr-1"></i> {{ __('Invoice List') }}
                            </a>
                        </div>
                    </div>
                    <div class="p-3">
                        <div class="row">
                            <div class="col-md-3 col-6 mb-2 mb-md-0">
                                <div class="meta-stat-card">
                                    <div class="label">
                                        <i class="feather icon-lock"></i>
                                        {{ __('Original Invoice Date') }}
                                    </div>
                                    <input type="date" class="form-control font-weight-bold bg-light" id="date" value="{{ $invoice->date }}" name="date" readonly style="border-radius: 8px; border: 1.5px solid #cbd5e1; cursor: not-allowed;">
                                    <small class="text-muted d-block mt-1" style="font-size: 10.5px;">{{ __('Locked on original sale date') }}</small>
                                </div>
                            </div>

                            <div class="col-md-3 col-6 mb-2 mb-md-0">
                                <div class="meta-stat-card" style="border-color: #3b82f6; background: #eff6ff;">
                                    <div class="label text-primary">
                                        <i class="feather icon-calendar text-primary"></i>
                                        {{ __('Edit / Adjustment Date') }}
                                    </div>
                                    <input type="date" class="form-control font-weight-bold" id="edit_date" value="{{ date('Y-m-d') }}" name="edit_date" required style="border-radius: 8px; border: 1.5px solid #3b82f6;">
                                    <small class="text-primary d-block mt-1" style="font-size: 10.5px;">{{ __('Extra/Refund applies to this date') }}</small>
                                </div>
                            </div>

                            <div class="col-md-3 col-6 mb-2 mb-md-0">
                                <div class="meta-stat-card">
                                    <div class="label">
                                        <i class="feather icon-user"></i>
                                        {{ __('Customer') }}
                                    </div>
                                    <div class="value d-flex align-items-center justify-content-between">
                                        <span>{{ $invoice->customer?->name ?? __('Unknown Customer') }}</span>
                                        @if($invoice->customer?->phone)
                                            <small class="text-muted">({{ $invoice->customer->phone }})</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 col-6">
                                <div class="meta-stat-card due-alert-card">
                                    <div class="label text-danger">
                                        <i class="feather icon-alert-circle text-danger"></i>
                                        {{ __('Previous Customer Due') }}
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="value text-danger" style="font-size: 16px;">৳ {{ number_format($previousDue ?? 0, 2) }}</span>
                                        <span class="badge badge-light text-muted" style="font-size: 11px; border: 1px solid #fca5a5;">{{ __('Total') }}: ৳ {{ number_format($totalCustomerDue ?? 0, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Product Search Bar --}}
                        <div class="mt-3">
                            <div class="search-container">
                                <div class="search-icon-badge">
                                    <i class="fa fa-barcode"></i>
                                </div>
                                <input type="text" id="product_search" class="search-input" placeholder="{{ __('Scan Barcode or Search Product by Name...') }}" autocomplete="off">
                                <input type="hidden" id="search_product_id">
                                <span class="badge badge-light text-dark py-1 px-2 d-none d-sm-inline font-weight-bold" style="border: 1.5px solid #cbd5e1; border-radius: 6px;">[Auto Add]</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Items Table Card --}}
                <div class="modern-card">
                    <div class="modern-card-header">
                        <h5>
                            <i class="feather icon-shopping-cart" style="color: #0f172a;"></i>
                            {{ __('Invoice Items') }}
                        </h5>
                        <small class="text-muted font-weight-bold"><i class="feather icon-info mr-1"></i>{{ __('Modify quantities, discounts, variations or add exchange items.') }}</small>
                    </div>

                    <div class="p-3">
                        <div class="table-responsive">
                            <table class="table modern-table text-center">
                                <thead>
                                    <tr>
                                        <th width="4%">#</th>
                                        <th class="text-left" width="26%">{{ __('Product') }}</th>
                                        <th width="24%">{{ __('Quantity') }}</th>
                                        <th width="12%">{{ __('Rate') }}</th>
                                        <th width="12%">{{ __('Discount') }}</th>
                                        <th width="14%">{{ __('Total') }}</th>
                                        <th width="5%">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody">
                                    @foreach ($invoiceItem as $key => $item)
                                        @php
                                            $factor = ($item->product->unit && $item->product->unit->related_value) ? $item->product->unit->related_value : 1;
                                            $sold_qty_sub = ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
                                            $max_available_sub = product_fake_stock_val($item->product) + $sold_qty_sub;
                                        @endphp
                                        <input type="hidden" name="itemId[]" value="{{ $item->id }}">
                                        <tr>
                                            <td><strong>{{ ++$key }}</strong></td>
                                            <td class="text-left">
                                                <div class="product-name-title">{{ $item->product->name }}</div>
                                                @if($item->product->barcode)
                                                    <span class="barcode-chip"><i class="feather icon-hash mr-1"></i>{{ $item->product->barcode }}</span>
                                                @endif
                                                <input type="hidden" value="{{ $item->product_id }}" name="product_id[]" />

                                                {{-- Variations --}}
                                                @php
                                                    $variations = $item->product->product_variations()
                                                        ->leftJoin('product_sizes', 'product_variations.size_id', '=', 'product_sizes.id')
                                                        ->select('product_variations.*')
                                                        ->orderBy('product_sizes.size', 'asc')
                                                        ->get();
                                                @endphp
                                                @if($variations && count($variations) > 0)
                                                    <div class="mt-1">
                                                        <select name="variation_id[]" class="form-control size" style="min-width: 140px; font-size: 12px; height: 32px; border: 1.5px solid #94a3b8;" required>
                                                            <option value="">{{ __('Select Variation') }}</option>
                                                            @foreach($variations as $variation)
                                                                @php
                                                                    $stock = variation_stock($variation->id);
                                                                    if ($item->product_variation_id == $variation->id) {
                                                                        $stock += $sold_qty_sub;
                                                                    }
                                                                    $isOutOfStock = $stock <= 0;
                                                                @endphp
                                                                <option value="{{ $variation->id }}" stock="{{ $stock }}"
                                                                    {{ $item->product_variation_id == $variation->id ? 'selected' : '' }}
                                                                    {{ ($isOutOfStock && $item->product_variation_id != $variation->id) ? 'disabled' : '' }}>
                                                                    {{ $variation->size->size ?? '' }} - {{ $variation->color->color ?? '' }} (Qty: {{ $stock }}){{ ($isOutOfStock && $item->product_variation_id != $variation->id) ? ' (Out of Stock)' : '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @else
                                                    <input type="hidden" name="variation_id[]">
                                                @endif

                                                {{-- IMEI --}}
                                                @if(env('APP_IMEI') == 'yes')
                                                    @if($item->product->imei == 1)
                                                        <div class="mt-1">
                                                            <button type="button" class="btn-imei-badge btn-enter-invoice-imei" 
                                                                    data-product-id="{{ $item->product_id }}"
                                                                    data-product-name="{{ $item->product->name }}">
                                                                <i class="fa fa-barcode"></i> {{ __('IMEI') }} (<span class="imei-count">{{ count(array_filter(array_map('trim', explode("\n", $item->imei)))) }}</span>)
                                                            </button>
                                                            <textarea name="imei[]" class="imei_input imei-hidden-input d-none">{{ $item->imei }}</textarea>
                                                        </div>
                                                    @else
                                                        <input type="hidden" name="imei[]">
                                                    @endif
                                                @else
                                                    <input type="hidden" name="imei[]">
                                                @endif
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center justify-content-center gap-1">
                                                    @if ($item->product->is_service == 0)
                                                        @if ($item->product->unit->related_unit == null)
                                                            <input type="text" class="has_sub_unit" hidden value="false">
                                                            <span class="unit-badge">{{ $item->product->unit->name }}:</span>
                                                            <input type="number" value="{{ $item->main_qty }}"
                                                                class="form-control main_qty" style="max-width: 80px;" name="main_qty[]"
                                                                data-value="{{ $max_available_sub }}"
                                                                data-related="{{ $item->product->unit->related_value }}"
                                                                onkeydown="return event.keyCode !== 190"
                                                                min="0" @if (env('APP_IMEI') == 'yes' && $item->product->imei == 1) readonly @endif>
                                                        @else
                                                            <input type="text" class="has_sub_unit" hidden value="true">
                                                            <input type="text" class="conversion" hidden value="{{ $item->product->unit->related_value }}">
                                                            <span class="unit-badge">{{ $item->product->unit->name }}:</span>
                                                            <input type="number" value="{{ $item->main_qty }}"
                                                                class="form-control main_qty" style="max-width: 70px;"
                                                                name="main_qty[]"
                                                                data-value="{{ $max_available_sub }}"
                                                                data-related="{{ $item->product->unit->related_value }}"
                                                                onkeydown="return event.keyCode !== 190"
                                                                min="0" @if (env('APP_IMEI') == 'yes' && $item->product->imei == 1) readonly @endif>

                                                            <span class="unit-badge ml-1">{{ $item->product->unit->related_unit->name }}:</span>
                                                            <input type="number" value="{{ $item->sub_qty }}"
                                                                class="form-control sub_qty" style="max-width: 70px;"
                                                                name="sub_qty[]"
                                                                onkeydown="return event.keyCode !== 190"
                                                                min="0" max="" @if (env('APP_IMEI') == 'yes' && $item->product->imei == 1) readonly @endif>
                                                        @endif
                                                    @else
                                                        <span class="unit-badge">{{ __('Pcs') }}:</span>
                                                        <input type="number" value="{{ $item->main_qty }}"
                                                            class="form-control main_qty" style="max-width: 80px;" name="main_qty[]"
                                                            data-value="99999999"
                                                            min="0" @if (env('APP_IMEI') == 'yes' && $item->product->imei == 1) readonly @endif>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <input type="number" step="any" value="{{ $item->rate }}" class="form-control rate" name="rate[]" style="min-width: 80px;" />
                                            </td>

                                            <td>
                                                <input type="text" value="{{ $item->product_discount ?? 0 }}" class="form-control product_discount" name="product_discount[]" style="min-width: 70px;" />
                                            </td>

                                            <td>
                                                <input type="number" step="any" readonly name="sub_total[]" class="form-control sub_total font-weight-bold" value="{{ $item->subtotal }}" style="min-width: 85px;" />
                                            </td>

                                            <td>
                                                <a href="#" class="btn-trash-action remove-btn-server" title="{{ __('Remove') }}">
                                                    <i class="feather icon-trash-2"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Summary & Financial Calculations --}}
                        <div class="row mt-4 justify-content-end">
                            <div class="col-lg-7 mb-3 mb-lg-0">
                                <div class="summary-box h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="feather icon-info text-dark font-weight-bold"></i>
                                            <strong class="text-dark">{{ __('Quick Notes & Shortcuts') }}</strong>
                                        </div>
                                        <ul class="text-muted pl-3 mb-0" style="font-size: 12.5px; line-height: 1.8;">
                                            <li>{{ __('Press') }} <kbd class="px-1 py-0 bg-light border font-weight-bold">Enter</kbd> {{ __('in the search bar to automatically add highlighted product.') }}</li>
                                            <li>{{ __('Discounts can be entered as fixed numbers (e.g. 50) or percentages (e.g. 10%).') }}</li>
                                            <li>{{ __('For IMEI products, quantities are automatically synchronized when selecting IMEIs.') }}</li>
                                        </ul>
                                    </div>

                                    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <span class="badge badge-light text-dark p-2" style="border: 1.5px solid #cbd5e1; font-size: 12px; font-weight: 700;">
                                            <i class="feather icon-clock mr-1"></i> {{ __('Created') }}: {{ $invoice->created_at ? $invoice->created_at->format('d M, Y h:i A') : '-' }}
                                        </span>
                                        <span class="badge badge-dark px-3 py-2" style="font-size: 12px; background: #0f172a;">
                                            <i class="feather icon-check-circle mr-1"></i> {{ __('Invoice Active') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="summary-box">
                                    <div class="summary-row">
                                        <span class="title">{{ __('Grand Total') }}</span>
                                        <input type="number" step="any" name="estimated_amount" value="0" class="form-control estimated_amount text-right font-weight-bold" readonly style="max-width: 140px; border-radius: 8px;">
                                    </div>

                                    <div class="summary-row">
                                        <span class="title">{{ __('Discount') }}</span>
                                        <div style="max-width: 140px; width: 100%;">
                                            @php
                                                $edit_discount = $invoice->discount;
                                                if (is_numeric($edit_discount) && ($invoice->discount_amount && (str_contains($invoice->discount_amount, '%') || !is_numeric($invoice->discount_amount)))) {
                                                    $edit_discount = $invoice->discount_amount;
                                                }
                                            @endphp
                                            <input type="text" class="form-control discount_amount text-right font-weight-bold" name="discount_amount" placeholder="0%" value="{{ $edit_discount }}" style="border-radius: 8px;">
                                            <input type="hidden" class="form-control discount" name="discount">
                                        </div>
                                    </div>

                                    {{-- Net Total Row (Dark Slate / Emerald Highlight - No Harsh Blue) --}}
                                    <div class="summary-row py-2" style="background: #0f172a; border-radius: 8px; padding-left: 12px; padding-right: 12px; margin: 6px 0;">
                                        <span class="title" style="color: #ffffff; font-size: 14px;">{{ __('Net Total') }}</span>
                                        <div class="text-right font-weight-bold" style="font-size: 19px; color: #10b981;" id="grand_total">0.00</div>
                                        <input type="hidden" id="grandTotal" name="total_amount">
                                    </div>

                                    <div class="summary-row">
                                        <span class="title" style="color: #334155;">
                                            <i class="feather icon-bookmark"></i>
                                            {{ __('Previously Paid') }}
                                        </span>
                                        <span class="font-weight-bold text-dark" style="font-size: 14px;">৳ {{ number_format($invoice->total_paid ?? 0, 2) }}</span>
                                    </div>

                                    <div class="summary-row">
                                        <span class="title">
                                            {{ __('Paid Amount') }}
                                            <button type="button" class="btn pill-btn btn-neutral-pill ml-1" id="btn_pay_full">{{ __('Full') }}</button>
                                            <button type="button" class="btn pill-btn btn-neutral-pill ml-1" id="btn_pay_reset">{{ __('Reset') }}</button>
                                        </span>
                                        <input type="number" step="any" id="total_paid" name="total_paid" value="{{ $invoice->total_paid }}" class="form-control text-right font-weight-bold" style="max-width: 140px; font-size: 14px; border-radius: 8px;">
                                    </div>

                                    <div class="summary-row">
                                        <span class="title text-danger">
                                            {{ __('Due Amount') }}
                                            <button type="button" class="btn btn-success pill-btn ml-1" id="btn_pay_remaining_due" style="display: none; background: #059669; border-color: #059669;">
                                                <i class="fa fa-credit-card mr-1"></i> <span id="due_badge_val">৳0.00</span>
                                            </button>
                                        </span>
                                        <input type="number" step="any" id="total_due" name="total_due" value="{{ $invoice->total_due }}" class="form-control text-right text-danger font-weight-bold" style="max-width: 140px; font-size: 14px; background-color: #fef2f2; border: 1.5px solid #fca5a5; border-radius: 8px;" readonly>
                                    </div>

                                    <div class="summary-row">
                                        <span class="title text-success">{{ __('Change Amount') }}</span>
                                        <input type="number" step="any" id="change_amount" name="change_amount" value="{{ number_format($invoice->change_amount ?? 0, 2, '.', '') }}" class="form-control text-right text-success font-weight-bold" style="max-width: 140px; font-size: 14px; background-color: #f0fdf4; border: 1.5px solid #86efac; border-radius: 8px;" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Update Button Action Bar --}}
                        <div class="mt-4 pt-3 border-top text-right">
                            <button type="button" id="update_btn" class="btn-update-invoice">
                                <i class="feather icon-save"></i>
                                <span>{{ __('Update Invoice') }}</span>
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Invoice IMEI Modal --}}
    <div class="modal fade" id="invoiceImeiModal" tabindex="-1" role="dialog" aria-labelledby="invoiceImeiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: 1.5px solid #64748b;">
                <div class="modal-header" style="background: #0f172a; color: #ffffff;">
                    <h5 class="modal-title font-weight-bold text-white" id="invoiceImeiModalLabel">
                        <i class="fa fa-barcode mr-2"></i>{{ __('Select IMEI(s)') }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group text-left">
                        <label class="font-weight-bold text-dark mb-2" id="invoiceImeiModalProductName" style="font-size: 15px;"></label>
                        <div id="invoiceImeiChecklist" style="max-height: 300px; overflow-y: auto; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1.5px solid #cbd5e1;">
                            <!-- Checkboxes dynamically rendered -->
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <span class="badge badge-dark px-2 py-1" style="font-size: 12px; background: #0f172a;"><span id="invoiceImeiCount" class="font-weight-bold">0</span> {{ __('IMEI(s) selected') }}</span>
                        <small class="text-muted font-weight-bold">{{ __('Checked items will sync with quantity.') }}</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-dismiss="modal" style="border-radius: 8px; font-weight: 700;">{{ __('Cancel') }}</button>
                    <button type="button" id="btnConfirmInvoiceImei" class="btn btn-success px-4 font-weight-bold" style="border-radius: 8px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">{{ __('Confirm Selection') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('update_btn').addEventListener('click', function(e) {
                var imeiError = false;
                var imeiInputs = document.querySelectorAll('.imei_input');
                
                for (var i = 0; i < imeiInputs.length; i++) {
                    var input = imeiInputs[i];
                    var row = input.closest('tr');
                    var qtyInput = row.querySelector('.main_qty');
                    var qty = parseInt(qtyInput.value) || 0;
                    var imeiText = input.value.trim();
                    imeiText = imeiText.replace(/\r/g, '');
                    var imeiList = imeiText ? imeiText.split(/[,\n]+/).filter(x => x.trim() !== "") : [];
                    
                    if (qty > 0 && imeiList.length !== qty) {
                        iziToast.warning({
                            title: "{{ __('IMEI Required') }}",
                            message: "{{ __('Please enter exactly') }} " + qty + " {{ __('IMEIs for this product. Current: ') }}" + imeiList.length,
                            position: "topRight",
                        });
                        imeiError = true;
                        break;
                    }
                }

                if (!imeiError) {
                    var customer_id = document.querySelector("input[name='customer_id']").value;
                    var total_amount = parseFloat(document.getElementById("grandTotal").value) || 0;
                    var paid_amount = parseFloat(document.getElementById("total_paid").value) || 0;
                    var due_amount = total_amount - paid_amount;
                    if (customer_id == 1 && due_amount > 0.01) {
                        iziToast.warning({
                            title: "{{ __('Unknown customer cannot have a due amount!') }}",
                            message: "{{ __('Please pay the full amount.') }}",
                            position: "topRight",
                        });
                        return false;
                    }
                    document.getElementById('payment_form').submit();
                }
            });
        });

        $(document).ready(function() {
            var empty = '';
            $('#product_search').blur();
            estimatedAmount();

            function empty_field_check(placeholder) {
                if (typeof placeholder == NaN || placeholder == null || (typeof placeholder === 'string' && placeholder.trim() == "") || placeholder == 'null') {
                    placeholder = 0;
                }
                return placeholder;
            }

            function to_sub_unit(main_val, sub_val, related_by, has_sub_unit) {
                if (has_sub_unit == 'true') {
                    return (main_val * related_by) + sub_val;
                }
                return main_val;
            }

            function convert_to_main_and_sub(quantity, has_sub_unit, related_by) {
                var main_qty = parseInt(quantity) || 0;
                var main_qty_as_sub = 0;
                var sub_qty = 0;

                if (has_sub_unit == "true" && quantity != 0 && related_by != 0) {
                    main_qty = parseInt(quantity / related_by);
                    main_qty_as_sub = main_qty * related_by;
                    sub_qty = quantity - main_qty_as_sub;
                }

                return {
                    'main_qty': main_qty,
                    'sub_qty': sub_qty
                };
            }

            function calculate_sub_total(main_qty, sub_qty, unit_price, related_by, has_sub_unit, discount = 0) {
                var sub_unit_price = 0;
                if (has_sub_unit == "true" && related_by != 0) {
                    sub_unit_price = parseFloat(unit_price / related_by);
                }
                var main_price = main_qty * unit_price;
                var sub_price = sub_qty * sub_unit_price;
                var total = main_price + sub_price;

                let discountAmount = 0;
                discount = (discount || '0').toString();
                if (discount.includes("%")) {
                    let percent = parseFloat(discount.replace('%', '')) || 0;
                    discountAmount = total * (percent / 100);
                } else {
                    discountAmount = parseFloat(discount) || 0;
                }

                return parseFloat(total - discountAmount).toFixed(2);
            }

            function pExist(pid) {
                let exists = false;
                $("input[name='product_id[]']").each(function() {
                    if ($(this).val() == pid) {
                        exists = true;
                    }
                });
                return exists;
            }

            function addProductToCard(data) {
                var x = Date.now();
                domPrepend(data, x);
                estimatedAmount();
            }

            // Product Autocomplete
            $("#product_search").autocomplete({
                source: function(req, res) {
                    let url = "{{ route('product-search') }}";
                    $.get(url, { req: req.term }, (data) => {
                        res($.map(data, function(item) {
                            return {
                                id: item.id,
                                value: item.name + (item.barcode ? " " + item.barcode : ""),
                                price: item.selling_price
                            }
                        }));
                    });
                },
                select: function(event, ui) {
                    $(this).val(ui.item.value);
                    $("#search_product_id").val(ui.item.id);
                    let url = "{{ route('sc-search-product-id', 'my_id') }}".replace('my_id', ui.item.id);
                    $.get(url, (data) => {
                        if (data.product.is_service == 0 && data.pure_stock <= 0) {
                            iziToast.warning({
                                title: "{{ __('Out of stock') }}",
                                message: "{{ __('This product is out of stock.') }}",
                                position: "topRight",
                            });
                            return false;
                        }

                        if (data.variations && data.variations.length > 0) {
                            addProductToCard(data);
                        } else if (pExist(data.product.id) == true) {
                            iziToast.warning({
                                title: "{{ __('Already Added') }}",
                                message: "{{ __('Please increase the quantity directly in the table.') }}",
                                position: "topRight",
                            });
                        } else {
                            addProductToCard(data);
                        }
                    });

                    $(this).val('');
                    return false;
                },
                response: function(event, ui) {
                    if (ui.content.length == 1) {
                        ui.item = ui.content[0];
                        $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                        $(this).autocomplete('close');
                    }
                },
                minLength: 0
            });

            $(document).on('click', '.remove-btn, .remove-btn-server', function(e) {
                e.preventDefault();
                $(this).closest('tr').remove();
                estimatedAmount();
            });

            function domPrepend(data = null, index = null) {
                var name = data.product.name;
                var quantity_data = '';
                var variation_data = '';

                if (data.variations && data.variations.length > 0) {
                    variation_data += `<select name="variation_id[]" class="form-control size mt-1" style="min-width: 140px; font-size: 12px; height: 32px; border: 1.5px solid #94a3b8;" required>
                    <option value="">{{ __('Select Variation') }}</option>`;

                    $.each(data.variations, function(idx, value) {
                        let isOutOfStock = parseFloat(value.stock) <= 0;
                        variation_data += `<option stock='${value.stock}' value='${value.id}' ${isOutOfStock ? 'disabled' : ''}>
                        ${value.size} - ${value.color} (Qty: ${value.stock})${isOutOfStock ? ' (Out of Stock)' : ''}</option>`;
                    });

                    variation_data += '</select>';
                } else {
                    variation_data = `<input type="hidden" name="variation_id[]">`;
                }

                if (data.product.is_service == 0) {
                    if (!data.product.unit || data.product.unit.related_unit == null) {
                        quantity_data =
                            `<input type="text" class="has_sub_unit" hidden value="false">
                             <span class="unit-badge">${data.product.unit ? data.product.unit.name : 'Unit'}:</span>
                             <input type="number" value="1" class="form-control main_qty" style="max-width: 80px;" name="main_qty[]" 
                             data-value="${data.pure_stock}" data-related="${data.product.unit ? data.product.unit.related_value : 0}" 
                             onkeydown="return event.keyCode !== 190" min="0">`;
                    } else {
                        quantity_data =
                            `<input type="text" class="has_sub_unit" hidden value="true">
                             <input type="text" class="conversion" hidden value="${data.product.unit.related_value}">
                             <span class="unit-badge">${data.product.unit.name}:</span>
                             <input type="number" value="1" class="form-control main_qty" style="max-width: 70px;" name="main_qty[]" 
                             data-value="${data.pure_stock}" data-related="${data.product.unit.related_value}" 
                             onkeydown="return event.keyCode !== 190" min="0">

                             <span class="unit-badge ml-1">${data.product.unit.related_unit.name}:</span>
                             <input type="number" value="0" class="form-control sub_qty" style="max-width: 70px;" name="sub_qty[]"  
                             onkeydown="return event.keyCode !== 190" min="0" max="${data.product.unit.related_value - 1}">`;
                    }
                } else {
                    quantity_data =
                        `<span class="unit-badge">{{ __('Pcs') }}:</span>
                         <input type="number" value="1" class="form-control main_qty" style="max-width: 80px;" name="main_qty[]" data-value="99999999" onkeydown="return event.keyCode !== 190" min="0">`;
                }

                var imei_data = '';
                @if(env('APP_IMEI') == 'yes')
                    if (data.product.imei == 1) {
                        imei_data = `
                            <div class="mt-1">
                                <button type="button" class="btn-imei-badge btn-enter-invoice-imei" 
                                        data-product-id="${data.product.id}"
                                        data-product-name="${data.product.name}">
                                    <i class="fa fa-barcode"></i> {{ __('IMEI') }} (<span class="imei-count">0</span>)
                                </button>
                                <textarea name="imei[]" class="imei_input imei-hidden-input d-none"></textarea>
                            </div>`;
                    } else {
                        imei_data = `<input type="hidden" name="imei[]">`;
                    }
                @else
                    imei_data = `<input type="hidden" name="imei[]">`;
                @endif

                let dom = `
                    <tr id="tbody_tr">
                        <td><span class="badge badge-dark px-1 py-0 font-weight-bold" style="background: #0f172a;">{{ __('NEW') }}</span></td>
                        <td class="text-left">
                            <div class="product-name-title">${data.product.name}</div>
                            ${data.product.barcode ? `<span class="barcode-chip"><i class="feather icon-hash mr-1"></i>${data.product.barcode}</span>` : ''}
                            ${variation_data}
                            ${imei_data}
                            <input type="hidden" class="name" value="${name.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, '')}" name="name[]" />
                            <input type="hidden" value="${data.product.id}" name="product_id[]" />
                        </td>
                        
                        <td>
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                ${quantity_data}
                            </div>
                        </td>
                        <td>
                            <input type="number" step="any" value="${data.product.selling_price}" class="form-control rate" name="rate[]" style="min-width: 80px;" />
                        </td>
                        <td>
                            <input type="text" value="0" class="form-control product_discount" name="product_discount[]" style="min-width: 70px;" />
                        </td>
                        <td>
                            <input type="number" step="any" readonly name="sub_total[]" class="form-control sub_total font-weight-bold" value="${data.product.selling_price}" style="min-width: 85px;" />
                        </td>
                        <td>
                            <a href="#" class="btn-trash-action remove-btn" title="{{ __('Remove') }}"><i class="feather icon-trash-2"></i></a>
                        </td>
                    </tr>
                `;
                $("#tbody").prepend(dom);
            }

            function handle_change(obj) {
                var main_val = parseInt(empty_field_check(obj.parents('tr').find('.main_qty').val()));
                var sub_val = parseInt(empty_field_check(obj.parents('tr').find('.sub_qty').val()));
                let related_by = parseInt(empty_field_check(obj.parents('tr').find('.main_qty').attr('data-related')));
                var has_sub_unit = obj.parents('tr').find('.has_sub_unit').val();
                let converted_sub = to_sub_unit(main_val, sub_val, related_by, has_sub_unit);
                
                let stock = 0;
                let variation_select = obj.parents('tr').find('select[name="variation_id[]"]');
                if (variation_select.length > 0) {
                    let selectedOption = variation_select.find('option:selected');
                    let variationStock = parseFloat(selectedOption.attr('stock'));
                    if (!isNaN(variationStock)) {
                        stock = variationStock;
                    } else {
                        stock = parseFloat(obj.parents('tr').find('.main_qty').attr('data-value')) || 0;
                    }
                } else {
                    stock = parseFloat(obj.parents('tr').find('.main_qty').attr('data-value')) || 0;
                }

                if (stock < converted_sub) {
                    var converted;
                    if (has_sub_unit == "true") {
                        converted = convert_to_main_and_sub(stock, has_sub_unit, related_by);
                        obj.parents('tr').find('.main_qty').val(converted.main_qty);
                        obj.parents('tr').find('.sub_qty').val(converted.sub_qty);
                    } else {
                        converted = convert_to_main_and_sub(stock, has_sub_unit, related_by);
                        obj.parents('tr').find('.main_qty').val(converted.main_qty);
                    }

                    let price = parseFloat(obj.parents('tr').find('.rate').val()) || 0;
                    let discount = obj.parents('tr').find('.product_discount').val() || '0';

                    let subTotal = calculate_sub_total(converted.main_qty, converted.sub_qty, price, related_by, has_sub_unit, discount);
                    obj.parents('tr').find('.sub_total').val(subTotal);
                    estimatedAmount();

                    iziToast.warning({
                        title: "{{ __('Not Enough Stock') }}",
                        position: "topRight",
                    });
                } else {
                    let price = parseFloat(obj.parents('tr').find('.rate').val()) || 0;
                    let discount = obj.parents('tr').find('.product_discount').val() || '0';
                    let subTotal = calculate_sub_total(main_val, sub_val, price, related_by, has_sub_unit, discount);
                    obj.parents('tr').find('.sub_total').val(subTotal);
                    estimatedAmount();
                }
            }

            function imeiCount(value) {
                value = (value ?? '').toString().replace(/\r/g, '').trim();
                if (!value) return 0;
                return value.split(/[,\n]+/).map(v => v.trim()).filter(v => v !== '').length;
            }

            function syncQtyFromImeiInput($input) {
                var $row = $input.closest('tr');
                var count = imeiCount($input.val());
                var $mainQty = $row.find('.main_qty').first();
                var $subQty = $row.find('.sub_qty').first();
                if ($mainQty.length) {
                    $mainQty.val(count);
                    $mainQty.prop('readonly', true);
                }
                if ($subQty.length) {
                    $subQty.val(0);
                    $subQty.prop('readonly', true);
                }
                if ($mainQty.length) {
                    handle_change($mainQty);
                } else {
                    estimatedAmount();
                }
            }

            $(function() {
                $('.imei_input').each(function() {
                    syncQtyFromImeiInput($(this));
                });
            });

            $(document).on('input', '.imei_input', function() {
                syncQtyFromImeiInput($(this));
            });

            $(document).on('keyup change', '.main_qty, .sub_qty, .rate, .product_discount, select[name="variation_id[]"]', function(e) {
                handle_change($(this));
            });

            function estimatedAmount() {
                var sum = 0;
                $(".sub_total").each(function() {
                    var value = $(this).val();
                    if (!isNaN(value) && value.length != 0) {
                        sum += parseFloat(value);
                    }
                });
                $("input[name='estimated_amount']").val(sum.toFixed(2));
                totalCalculate();
            }

            $(document).on("keyup change", "input[name='discount_amount']", function() {
                totalCalculate();
            });

            function totalCalculate() {
                let discount = $(".discount_amount").val();
                let estimated_amount = parseFloat($("input[name='estimated_amount']").val()) || 0;

                discount = empty_field_check(discount);

                let discountAmount = 0;
                if ((typeof discount === 'string' || discount instanceof String) && discount.includes("%")) {
                    let percent = parseFloat(discount.replace('%', '')) || 0;
                    discountAmount = Math.round(estimated_amount * (percent / 100));
                } else {
                    discountAmount = parseFloat(discount) || 0;
                }
                let total_amount = estimated_amount - discountAmount;
                if (total_amount < 0) total_amount = 0;

                $("#grand_total").text(total_amount.toFixed(2));
                $("#grandTotal").val(total_amount.toFixed(2));
                $(".discount").val(discountAmount.toFixed(2));

                let paidVal = $("#total_paid").val();
                let paid = parseFloat(paidVal);
                if (isNaN(paid)) {
                    paid = {{ (float)($invoice->total_paid ?? 0) }};
                    $("#total_paid").val(paid.toFixed(2));
                }
                let due = total_amount - paid;
                let change = paid - total_amount;
                if (due < 0) due = 0;
                if (change < 0) change = 0;
                $("#total_due").val(due.toFixed(2));
                $("#change_amount").val(change.toFixed(2));
                $("#due_badge_val").text("৳" + due.toFixed(2));

                if (due > 0.01) {
                    $("#btn_pay_remaining_due").show();
                } else {
                    $("#btn_pay_remaining_due").hide();
                }
            }

            $(document).on("keyup change input", "#total_paid", function() {
                let total_amount = parseFloat($("#grandTotal").val()) || 0;
                let paid_amount = parseFloat($(this).val()) || 0;
                let due = total_amount - paid_amount;
                let change = paid_amount - total_amount;
                if (due < 0) due = 0;
                if (change < 0) change = 0;
                $("#total_due").val(due.toFixed(2));
                $("#change_amount").val(change.toFixed(2));
                $("#due_badge_val").text("৳" + due.toFixed(2));

                if (due > 0.01) {
                    $("#btn_pay_remaining_due").show();
                } else {
                    $("#btn_pay_remaining_due").hide();
                }
            });

            $(document).on("click", "#btn_pay_remaining_due, #btn_pay_full", function() {
                let total_amount = parseFloat($("#grandTotal").val()) || 0;
                $("#total_paid").val(total_amount.toFixed(2));
                $("#total_paid").trigger("input");
                iziToast.success({
                    title: "{{ __('Payment Updated') }}",
                    message: "{{ __('Full payment recorded') }} (৳" + total_amount.toFixed(2) + "). {{ __('Due amount is now ৳0.00.') }}",
                    position: "topRight",
                });
            });

            $(document).on("click", "#btn_pay_reset", function() {
                let initialPaid = {{ (float)($invoice->total_paid ?? 0) }};
                $("#total_paid").val(initialPaid.toFixed(2));
                $("#total_paid").trigger("input");
            });

            // Invoice IMEI Modal logic
            let currentImeiTarget = null;
            let currentProductRow = null;

            $(document).on('click', '.btn-enter-invoice-imei', function() {
                let btn = $(this);
                currentProductRow = btn.closest('tr');
                currentImeiTarget = btn.siblings('.imei-hidden-input');
                
                let productId = btn.data('product-id');
                let productName = btn.data('product-name');
                let invoiceId = "{{ $invoice->id }}";
                
                $('#invoiceImeiModalProductName').text(productName);
                $('#invoiceImeiChecklist').html('<div class="text-center py-3 text-muted font-weight-bold"><i class="fa fa-spinner fa-spin mr-1"></i> {{ __("Loading available IMEIs...") }}</div>');
                
                let selectedList = (currentImeiTarget.val() || '').split(/[,\n]+/).map(x => x.trim()).filter(x => x !== '');

                $.ajax({
                    url: "{{ route('get-invoice-item-candidate-imeis') }}",
                    type: "GET",
                    data: {
                        product_id: productId,
                        invoice_id: invoiceId
                    },
                    success: function(data) {
                        let html = '';
                        let allCandidateImeis = Array.from(new Set([...data.current, ...data.available])).filter(x => x !== '');
                        
                        if (allCandidateImeis.length === 0) {
                            html = '<div class="text-muted text-center py-3 font-weight-bold">{{ __("No available IMEIs for this product.") }}</div>';
                        } else {
                            allCandidateImeis.forEach(function(imei) {
                                let isChecked = selectedList.includes(imei) ? 'checked' : '';
                                html += `
                                    <div class="form-check mb-2 d-flex align-items-center gap-2">
                                        <input class="form-check-input imei-checkbox" type="checkbox" value="${imei}" id="chk_${imei}" ${isChecked} style="width: 17px; height: 17px; cursor: pointer; flex: none;">
                                        <label class="form-check-label mb-0 text-dark" for="chk_${imei}" style="font-size: 13.5px; font-weight: 700; cursor: pointer; user-select: none;">
                                            ${imei} ${data.current.includes(imei) ? '<span class="badge badge-success ml-1" style="font-size: 10px;">Already in Invoice</span>' : ''}
                                        </label>
                                    </div>
                                `;
                            });
                        }
                        $('#invoiceImeiChecklist').html(html);
                        updateModalSelectedCount();
                        $('#invoiceImeiModal').modal('show');
                    },
                    error: function() {
                        $('#invoiceImeiChecklist').html('<div class="text-danger text-center py-3 font-weight-bold">{{ __("Failed to load IMEIs.") }}</div>');
                    }
                });
            });

            $(document).on('change', '.imei-checkbox', function() {
                updateModalSelectedCount();
            });

            function updateModalSelectedCount() {
                let count = $('.imei-checkbox:checked').length;
                $('#invoiceImeiCount').text(count);
            }

            $(document).on('click', '#btnConfirmInvoiceImei', function() {
                if (!currentImeiTarget) return;
                
                let checkedValues = [];
                $('.imei-checkbox:checked').each(function() {
                    checkedValues.push($(this).val());
                });
                
                let count = checkedValues.length;
                let text = checkedValues.join('\n');
                
                currentImeiTarget.val(text);
                currentProductRow.find('.imei-count').text(count);
                
                let mainQtyInput = currentProductRow.find('.main_qty');
                if (mainQtyInput.length) {
                    mainQtyInput.val(count);
                }
                let subQtyInput = currentProductRow.find('.sub_qty');
                if (subQtyInput.length) {
                    subQtyInput.val(0);
                }
                
                if (mainQtyInput.length) {
                    handle_change(mainQtyInput);
                } else {
                    estimatedAmount();
                }

                $('#invoiceImeiModal').modal('hide');
            });
        });
    </script>
@endpush
