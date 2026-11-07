@extends('backend.layouts.master')
@section('section-title', __('Procurement'))
@section('page-title', __('Edit Purchase Order'))

@section('action-button')
    <a href="{{ route('purchase.index') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" class="btn add_list_btn" style="border-radius: 8px; font-weight: 700;">
        <i class="mr-2 feather icon-list"></i>
        {{ __('Purchase Orders List') }}
    </a>
@endsection

@push('css')
<style>
    /* ==========================================================================
       ECOMDRIVE PROCUREMENT TERMINAL - EDIT VIEW STYLES
       ========================================================================== */
    .purchase-terminal-wrapper {
        max-width: 100%;
        margin: 0 auto;
    }

    /* Top Command Header Bar */
    .procurement-header-bento {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.06);
        padding: 18px 22px;
        margin-bottom: 20px;
        position: relative;
    }
    .dark-theme .procurement-header-bento {
        background: #140e0b;
        border-color: #2b1b14;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }

    .voucher-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--theme-color, #872c00) 0%, #682200 100%);
        color: #ffffff;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border: 1px solid rgba(223, 183, 108, 0.35);
    }
    .voucher-pill-badge .dot-live {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #3b82f6;
        box-shadow: 0 0 8px #3b82f6;
    }

    .ed-field-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .dark-theme .ed-field-label {
        color: #cbd5e1;
    }

    .ed-input-control,
    .procurement-header-bento .select2-container--default .select2-selection--single,
    .settlement-card .select2-container--default .select2-selection--single {
        border-radius: 9px !important;
        border: 1.5px solid #cbd5e1 !important;
        font-size: 13.5px !important;
        height: 42px !important;
        padding: 6px 12px !important;
        color: #0f172a !important;
        background-color: #f8fafc !important;
        font-weight: 600 !important;
        transition: all 0.2s ease !important;
    }
    .dark-theme .ed-input-control,
    .dark-theme .procurement-header-bento .select2-container--default .select2-selection--single,
    .dark-theme .settlement-card .select2-container--default .select2-selection--single {
        background-color: #1a130f !important;
        border-color: #3a261c !important;
        color: #f1f5f9 !important;
    }
    .ed-input-control:focus,
    .procurement-header-bento .select2-container--default.select2-container--focus .select2-selection--single,
    .settlement-card .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #872c00 !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(135, 44, 0, 0.15) !important;
    }

    .btn-supplier-quickadd {
        height: 42px;
        width: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: linear-gradient(135deg, #872c00 0%, #9e3602 100%);
        color: #ffffff !important;
        border: none;
        box-shadow: 0 2px 8px rgba(135, 44, 0, 0.35);
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .btn-supplier-quickadd:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(135, 44, 0, 0.45);
        color: #ffffff;
    }

    /* Integrated Live Barcode / Search Box */
    .scanner-search-box {
        background: #ffffff;
        border-radius: 14px;
        border: 1.5px solid #cbd5e1;
        padding: 6px 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
        transition: all 0.25s ease;
        position: relative;
    }
    .dark-theme .scanner-search-box {
        background: #140e0b;
        border-color: #3a261c;
    }
    .scanner-search-box:focus-within {
        border-color: #872c00;
        box-shadow: 0 0 0 4px rgba(135, 44, 0, 0.18);
    }
    .scanner-icon-wrap {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(135, 44, 0, 0.08);
        color: #872c00;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .dark-theme .scanner-icon-wrap {
        background: rgba(255, 107, 0, 0.15);
        color: #ff6b00;
    }
    .scanner-search-input {
        border: none !important;
        outline: none !important;
        background: transparent !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        width: 100% !important;
        padding: 8px 0 !important;
    }
    .dark-theme .scanner-search-input {
        color: #f8fafc !important;
    }
    .scanner-hint-chip {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .dark-theme .scanner-hint-chip {
        background: #1e293b;
        border-color: #334155;
        color: #94a3b8;
    }

    /* Autocomplete Dropdown Styling */
    .ui-autocomplete {
        max-height: 360px !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        z-index: 999999 !important;
        background: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 12px !important;
        box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.18) !important;
        padding: 6px !important;
        list-style: none !important;
    }
    .dark-theme .ui-autocomplete {
        background: #18120e !important;
        border-color: #3a261c !important;
        box-shadow: 0 12px 28px -4px rgba(0, 0, 0, 0.6) !important;
    }
    .ui-autocomplete .ui-menu-item {
        padding: 10px 14px !important;
        border-radius: 8px !important;
        margin-bottom: 2px !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .dark-theme .ui-autocomplete .ui-menu-item {
        border-bottom-color: #241610 !important;
    }
    .ui-autocomplete .ui-menu-item:hover,
    .ui-autocomplete .ui-menu-item.ui-state-focus,
    .ui-autocomplete .ui-state-active {
        background: linear-gradient(135deg, #872c00 0%, #9e3602 100%) !important;
        color: #ffffff !important;
        border-color: transparent !important;
        margin: 0 0 2px 0 !important;
    }
    .ui-autocomplete .ui-menu-item:hover .product-search-item-title,
    .ui-autocomplete .ui-menu-item.ui-state-focus .product-search-item-title,
    .ui-autocomplete .ui-state-active .product-search-item-title {
        color: #ffffff !important;
    }
    .ui-autocomplete .ui-menu-item:hover .product-search-item-badge,
    .ui-autocomplete .ui-menu-item.ui-state-focus .product-search-item-badge,
    .ui-autocomplete .ui-state-active .product-search-item-badge {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.3) !important;
    }

    .product-search-item-title {
        font-weight: 700;
        font-size: 13.5px;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .dark-theme .product-search-item-title {
        color: #f8fafc;
    }
    .product-search-item-badge {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        border: 1px solid #e2e8f0;
    }
    .dark-theme .product-search-item-badge {
        background: #1e293b;
        color: #cbd5e1;
        border-color: #334155;
    }

    /* Items Matrix Card */
    .procurement-table-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .dark-theme .procurement-table-card {
        background: #140e0b;
        border-color: #2b1b14;
    }
    .card-title-bar {
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .dark-theme .card-title-bar {
        background: #18120e;
        border-bottom-color: #2b1b14;
    }
    .card-title-bar h6 {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .dark-theme .card-title-bar h6 {
        color: #ffffff;
    }
    .item-counter-pill {
        background: #872c00;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
    }

    /* Matrix Table */
    .procurement-matrix-table {
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        width: 100% !important;
    }
    .procurement-matrix-table thead th {
        background: linear-gradient(135deg, var(--theme-color, #872c00) 0%, #a03802 100%) !important;
        color: #ffffff !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 12px 10px !important;
        border: none !important;
        vertical-align: middle !important;
        text-align: center;
    }
    .procurement-matrix-table thead th:first-child {
        text-align: left;
        padding-left: 16px !important;
    }
    .procurement-matrix-table tbody tr {
        transition: background-color 0.15s ease;
        border-bottom: 1px solid #f1f5f9;
    }
    .procurement-matrix-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .dark-theme .procurement-matrix-table tbody tr:hover {
        background-color: #1a130f;
    }
    .procurement-matrix-table tbody td {
        padding: 12px 10px !important;
        vertical-align: middle !important;
        font-size: 13px !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    .dark-theme .procurement-matrix-table tbody td {
        border-top-color: #2b1b14 !important;
        color: #e2e8f0;
    }

    .product-cell-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 13.5px;
        margin-bottom: 2px;
    }
    .dark-theme .product-cell-name {
        color: #ffffff;
    }
    .product-cell-sku {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        background: #f1f5f9;
        padding: 1px 6px;
        border-radius: 4px;
    }
    .dark-theme .product-cell-sku {
        background: #1e293b;
        color: #94a3b8;
    }

    .rate-input-box {
        width: 95px;
        height: 36px;
        border-radius: 8px !important;
        border: 1.5px solid #cbd5e1 !important;
        text-align: right;
        font-weight: 700 !important;
        font-size: 13.5px !important;
        padding: 4px 8px !important;
    }
    .rate-input-box:focus {
        border-color: #872c00 !important;
    }

    .btn-action-delete {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1.5px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
        transform: scale(1.05);
    }
    .dark-theme .btn-action-delete {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
    }

    /* Executive Settlement Card */
    .settlement-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        box-shadow: 0 4px 24px -4px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        position: sticky;
        top: 20px;
    }
    .dark-theme .settlement-card {
        background: #140e0b;
        border-color: #2b1b14;
    }
    .settlement-card-header {
        background: linear-gradient(135deg, var(--theme-color, #872c00) 0%, #a03802 100%);
        padding: 14px 18px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }
    .settlement-card-body {
        padding: 20px 18px;
    }
    .summary-calc-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .summary-calc-row label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin: 0;
    }
    .dark-theme .summary-calc-row label {
        color: #cbd5e1;
    }
    .summary-calc-input {
        width: 150px;
        height: 38px;
        border-radius: 8px !important;
        border: 1.5px solid #cbd5e1 !important;
        text-align: right;
        font-weight: 700 !important;
        font-size: 14px !important;
        padding: 4px 10px !important;
    }
    .summary-calc-input:focus {
        border-color: #872c00 !important;
    }

    /* Hero Net Payable Banner */
    .hero-payable-box {
        background: linear-gradient(135deg, var(--theme-color, #872c00) 0%, #682200 100%);
        border-radius: 12px;
        padding: 16px;
        margin: 16px 0;
        color: #ffffff;
        border: 1.5px solid rgba(223, 183, 108, 0.35);
        text-align: center;
        box-shadow: 0 4px 16px rgba(135, 44, 0, 0.25);
    }
    .hero-payable-title {
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #fed7aa;
        font-weight: 800;
        margin-bottom: 4px;
    }
    .hero-payable-amount {
        font-size: 26px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.5px;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    }
    .hero-payable-amount .currency-symbol {
        color: #fed7aa;
        font-size: 18px;
        font-weight: 700;
        margin-right: 2px;
    }

    .due-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 800;
    }
    .due-badge-danger {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
    .dark-theme .due-badge-danger {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
    }
    .due-badge-success {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .dark-theme .due-badge-success {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
    }

    .btn-quick-fill {
        padding: 2px 8px;
        font-size: 11px;
        font-weight: 700;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-quick-fill:hover {
        background: #872c00;
        color: #ffffff;
        border-color: #872c00;
    }

    /* Multi-Account Payment UI */
    .payment-section-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
    }
    .dark-theme .payment-section-box {
        background: #19100a;
        border-color: #2e1d13;
    }
    .btn-add-payment-row {
        background: rgba(135, 44, 0, 0.08);
        color: #872c00;
        border: 1px dashed #872c00;
        padding: 3px 10px;
        font-size: 11.5px;
        font-weight: 700;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
    }
    .btn-add-payment-row:hover {
        background: #872c00;
        color: #ffffff;
    }
    .dark-theme .btn-add-payment-row {
        background: rgba(254, 215, 170, 0.12);
        color: #fed7aa;
        border-color: #fed7aa;
    }
    .dark-theme .btn-add-payment-row:hover {
        background: #872c00;
        color: #ffffff;
    }
    .payment-row-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        margin-bottom: 8px;
    }
    .dark-theme .payment-row-card {
        background: #140e0b;
        border-color: #3b2314;
    }
    .payment-row-top {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .payment-bank-select-wrapper {
        flex: 1;
        min-width: 0;
    }
    .payment-amount-wrapper {
        width: 115px;
        flex-shrink: 0;
    }
    .btn-remove-payment-row {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .btn-remove-payment-row:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    .dark-theme .btn-remove-payment-row {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
    }
    .payment-row-note {
        font-size: 11.5px !important;
        border-radius: 6px !important;
        border: 1px dashed #cbd5e1 !important;
        height: 28px !important;
        padding: 2px 8px !important;
    }
    .dark-theme .payment-row-note {
        background: #1e130c !important;
        border-color: #3b2314 !important;
        color: #f1f5f9 !important;
    }

    .btn-post-purchase {
        width: 100%;
        height: 48px;
        background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);
        color: #ffffff !important;
        font-weight: 800;
        font-size: 15px;
        border-radius: 10px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(135, 44, 0, 0.35);
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .btn-post-purchase:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 22px rgba(135, 44, 0, 0.45);
        color: #ffffff !important;
    }
</style>
@endpush

@section('content')
<div class="purchase-terminal-wrapper">
    <form action="{{ route('purchase.updat', $purchase->id) }}" id="purchaseEditForm" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $purchase->id }}">
        <input type="hidden" name="branch_id" id="branch_id" value="{{ $purchase->branch_id }}">
        <input type="hidden" name="redirect_query" value="{{ request()->getQueryString() }}">

        {{-- 1. TOP BENTO PROCUREMENT HEADER --}}
        <div class="procurement-header-bento">
            <div class="row align-items-center mb-3">
                <div class="col-md-6 d-flex align-items-center gap-3">
                    <div class="voucher-pill-badge">
                        <span class="dot-live"></span>
                        <span>{{ __('PO #') }}</span>
                        <span>{{ $purchase->purchase_no ?? ('PUR-'.$purchase->id) }}</span>
                    </div>
                    <span class="text-muted small">|</span>
                    <span class="text-muted small font-weight-bold">
                        <i class="feather icon-clock mr-1"></i>{{ __('Created') }}: {{ $purchase->created_at ? $purchase->created_at->format('d M, Y h:i A') : date('d M, Y') }}
                    </span>
                </div>
                <div class="col-md-6 text-md-right mt-2 mt-md-0">
                    <span class="badge badge-light border px-3 py-2 text-dark font-weight-bold" style="font-size: 12px; border-radius: 8px;">
                        <i class="feather icon-map-pin mr-1 text-primary"></i>
                        {{ __('Branch') }}: {{ $purchase->branch?->name ?? ('Branch #'.$purchase->branch_id) }}
                    </span>
                </div>
            </div>

            <div class="row g-3">
                {{-- Purchase Date --}}
                <div class="col-md-3 mb-2">
                    <label class="ed-field-label"><i class="feather icon-calendar"></i> {{ __('Purchase Date *') }}</label>
                    <input type="date" class="form-control ed-input-control" value="{{ $purchase->date }}" name="date">
                </div>

                {{-- Purchase No (readonly) --}}
                <input type="hidden" class="form-control purchase_no" name="purchase_no" value="{{ $purchase->purchase_no }}" readonly>

                {{-- Supplier Selector --}}
                <div class="col-md-4 mb-2">
                    <label class="ed-field-label"><i class="feather icon-user-check"></i> {{ __('Supplier / Vendor *') }}</label>
                    <div class="d-flex align-items-center gap-2">
                        <div class="flex-grow-1">
                            <select class="select2 form-control" id="supplier" name="supplier_id" style="width: 100%;">
                                <option value="">{{ __('Select Supplier') }}</option>
                                @foreach ($supplier as $s)
                                    <option value="{{ $s->id }}" @if ($purchase->supplier_id == $s->id) selected @endif>
                                        {{ $s->name }} ({{ $s->phone ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" data-toggle="modal" data-target="#addModal" class="btn-supplier-quickadd" title="{{ __('Add New Supplier') }}">
                            <i class="feather icon-plus font-weight-bold"></i>
                        </button>
                    </div>
                </div>

                {{-- Purchase Note / Reference --}}
                <div class="col-md-5 mb-2">
                    <label class="ed-field-label"><i class="feather icon-file-text"></i> {{ __('Procurement Memo / Note') }}</label>
                    <input type="text" class="form-control ed-input-control" placeholder="{{ __('Optional remark...') }}" name="note" value="{{ $purchase->note ?? '' }}">
                </div>
            </div>
        </div>

        {{-- 2. HIGH-VELOCITY SCANNER & LIVE PRODUCT SEARCH BAR --}}
        <div class="scanner-search-box">
            <div class="scanner-icon-wrap">
                <i class="fa fa-barcode"></i>
            </div>
            <div class="flex-grow-1 position-relative">
                <input type="text" id="product_search" class="scanner-search-input" placeholder="{{ __('Scan Barcode or Type Product Name / SKU to Add Line Item...') }}" autocomplete="off">
            </div>
            <div class="scanner-hint-chip d-none d-md-flex">
                <i class="feather icon-zap text-warning"></i> {{ __('Instant Add on Enter/Scan') }}
            </div>
        </div>

        {{-- 3. TWO-COLUMN PROCUREMENT TERMINAL (LEFT: ITEMS MATRIX | RIGHT: SETTLEMENT DRAWER) --}}
        <div class="row">
            {{-- LEFT COLUMN: PROCUREMENT ITEMS MATRIX (COL-XL-8 COL-LG-7) --}}
            <div class="col-xl-8 col-lg-7">
                <div class="procurement-table-card">
                    <div class="card-title-bar">
                        <h6>
                            <i class="feather icon-box text-primary"></i>
                            {{ __('Purchased Line Items') }}
                        </h6>
                        <span class="item-counter-pill"><span id="item_count_badge">{{ count($purchase->purchaseItems) }}</span> {{ __('Items') }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table procurement-matrix-table">
                            <thead>
                                <tr>
                                    <th width="24%">{{ __('Product Details') }}</th>
                                    @if (env('APP_IMEI') == 'yes')
                                        <th width="14%">{{ __('IMEI / Serial') }}</th>
                                    @endif
                                    @if (env('APP_SC') == 'yes')
                                        <th width="14%">{{ __('Variation') }}</th>
                                    @endif
                                    @if (is_rack_enabled())
                                        <th width="14%">{{ __('Rack') }}</th>
                                    @endif
                                    <th width="12%">{{ __('Unit Cost') }}</th>
                                    <th width="16%">{{ __('Quantity') }}</th>
                                    @if (env('APP_WARRANTY') == 'yes')
                                        <th width="8%">{{ __('Warranty') }}</th>
                                    @endif
                                    <th width="12%">{{ __('Subtotal') }}</th>
                                    <th width="4%"><i class="fa fa-trash text-muted"></i></th>
                                </tr>
                            </thead>
                            @php
                                $purchaseItems = $purchase->purchaseItems;
                            @endphp
                            <tbody id="tbody">
                                @foreach ($purchaseItems as $key => $item)
                                @php
                                    $product_variation = App\Models\ProductVariation::where('product_id', $item->product_id)->get();
                                    $selectedRackIds = $item->product ? $item->product->racks->pluck('id')->toArray() : [];
                                    $isImei = ($item->product && ($item->product->imei == 1 || $item->product->imei == '1'));
                                @endphp
                                <tr>
                                    <input type="hidden" name="itemID[{{ $key }}]" value="{{ $item->id }}">
                                    <td class="text-left">
                                        <div class="product-cell-name">{{ $item->product?->name }}</div>
                                        <span class="product-cell-sku"><i class="feather icon-hash mr-1"></i>{{ $item->product?->barcode }}</span>
                                        <input type="hidden" value="{{ $item->product_id }}" name="product_id[{{ $key }}]" class="product" />
                                    </td>
                                    @if (env('APP_IMEI') == 'yes')
                                        <td class="text-center">
                                            @if ($isImei)
                                                <button type="button" class="btn btn-sm btn-outline-info font-weight-bold btn-enter-imei" data-id="old_{{ $item->id }}" style="border-radius: 6px;">
                                                    <i class="fa fa-barcode mr-1"></i> IMEIs (<span class="imei-count">{{ count(array_filter(array_map('trim', explode("\n", $item->imei)))) }}</span>)
                                                </button>
                                                <textarea name="old_imei[{{ $item->id }}]" class="imei-hidden-input d-none">{{ $item->imei }}</textarea>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    @endif
                                    @if (env('APP_SC') == 'yes')
                                        <td class="text-center">
                                            @if ($item->product_variation_id != null)
                                                <select name="product_variation_id[{{ $key }}]" class="form-control form-control-sm" style="border-radius: 6px; font-weight: 600;">
                                                    @foreach ($product_variation as $variation)
                                                        <option value="{{ $variation->id }}" @if ($variation->id == $item->product_variation_id) selected @endif>
                                                            {{ $variation->size?->size }} - {{ $variation->color?->color }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <span class="text-muted">-</span>
                                                <input type="hidden" value="{{ $item->product_variation_id }}" name="product_variation_id[{{ $key }}]" />
                                            @endif
                                        </td>
                                    @endif
                                    @if (is_rack_enabled())
                                        <td>
                                            <select name="new_rack_ids[{{ $key }}][]" class="form-control select2-rack" multiple data-placeholder="{{ __('Select Rack') }}" style="width: 100%;">
                                                @foreach ($racks ?? [] as $rack)
                                                    <option value="{{ $rack->id }}" {{ in_array($rack->id, $selectedRackIds) ? 'selected' : '' }}>{{ $rack->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    @endif
                                    <td class="text-center">
                                        <input type="number" step="any" class="form-control rate-input-box rate" name="new_rate[{{ $key }}]" value="{{ $item->rate }}" min="0" onchange="recalcRow(this)" oninput="recalcRow(this)" />
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center" style="gap: 4px;">
                                            @if ($item->product && $item->product->unit && $item->product->unit->related_unit == null)
                                                <input type="text" class="has_sub_unit" hidden value="false">
                                                <input type="number" value="{{ $item->main_qty }}" class="form-control main_qty text-center font-weight-bold" style="width: 75px; height: 36px; border-radius: 8px; border: 1.5px solid #cbd5e1;" name="new_main_qty[{{ $key }}]" data-value="{{ $item->stock_qty }}" data-related="{{ $item->product->unit->related_value }}" {{ $isImei ? 'readonly' : '' }} onkeydown="return event.keyCode !== 190" min="1" onchange="recalcRow(this)" oninput="recalcRow(this)">
                                                <input type="hidden" value="{{ $item->sub_qty }}" class="sub_qty" name="new_sub_qty[{{ $key }}]">
                                                <span class="badge badge-light border font-weight-bold text-uppercase px-2 py-1 ml-1" style="font-size:11px;">{{ $item->product->unit->name }}</span>
                                            @elseif ($item->product && $item->product->unit)
                                                <input type="text" class="has_sub_unit" hidden value="true">
                                                <input type="text" class="conversion" hidden value="{{ $item->product->unit->related_value }}">
                                                <div class="input-group input-group-sm" style="width: 100px;">
                                                    <input type="number" value="{{ $item->main_qty }}" class="form-control main_qty text-center font-weight-bold" style="height: 36px; border-radius: 8px 0 0 8px; border: 1.5px solid #cbd5e1;" name="new_main_qty[{{ $key }}]" data-value="{{ $item->stock_qty }}" data-related="{{ $item->product->unit->related_value }}" {{ $isImei ? 'readonly' : '' }} onkeydown="return event.keyCode !== 190" min="0" onchange="recalcRow(this)" oninput="recalcRow(this)">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text px-1 font-weight-bold text-uppercase" style="font-size: 10px; border-radius: 0 8px 8px 0;">{{ $item->product->unit->name }}</span>
                                                    </div>
                                                </div>
                                                <div class="input-group input-group-sm ml-1" style="width: 90px;">
                                                    <input type="number" value="{{ $item->sub_qty }}" class="form-control sub_qty text-center font-weight-bold" style="height: 36px; border-radius: 8px 0 0 8px; border: 1.5px solid #cbd5e1;" name="new_sub_qty[{{ $key }}]" onkeydown="return event.keyCode !== 190" min="0" max="{{ $item->product->unit->related_value - 1 }}" onchange="recalcRow(this)" oninput="recalcRow(this)">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text px-1 font-weight-bold text-uppercase" style="font-size: 10px; border-radius: 0 8px 8px 0;">{{ $item->product->unit->related_unit->name ?? 'gm' }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    @if (env('APP_WARRANTY') == 'yes')
                                        <td class="text-center">
                                            <span class="badge badge-info px-2 py-1 font-weight-bold">
                                                {{ !empty($item->warranty_value) ? ($item->warranty_value.' '.$item->warranty_unit) : '-' }}
                                            </span>
                                            <input type="hidden" name="new_warranty_value[{{ $key }}]" value="{{ $item->warranty_value }}">
                                            <input type="hidden" name="new_warranty_unit[{{ $key }}]" value="{{ $item->warranty_unit }}">
                                        </td>
                                    @endif
                                    <td class="text-right font-weight-bold text-dark">
                                        <span class="sub_total_display">{{ number_format($item->subtotal, 2) }}</span>
                                        <input type="hidden" name="new_subtotal_input[{{ $key }}]" class="sub_total" value="{{ $item->subtotal }}">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn-action-delete remove-btn" data-value="{{ $key }}" title="{{ __('Remove') }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: EXECUTIVE SETTLEMENT BENTO DRAWER (COL-XL-4 COL-LG-5) --}}
            <div class="col-xl-4 col-lg-5">
                <div class="settlement-card">
                    <div class="settlement-card-header">
                        <span><i class="feather icon-credit-card mr-2"></i>{{ __('Settlement & Payment') }}</span>
                        <span class="badge badge-warning text-dark px-2 py-1 small font-weight-bold">{{ __('Editing PO') }}</span>
                    </div>
                    <div class="settlement-card-body">
                        {{-- Gross Subtotal --}}
                        <div class="summary-calc-row">
                            <label>{{ __('Gross Total') }}:</label>
                            <input type="number" step="any" name="estimated_amount" value="{{ $purchase->rtn_total_amount > 0 ? $purchase->rtn_total_amount : $purchase->estimated_amount }}" class="form-control summary-calc-input bg-light estimated_amount" readonly>
                        </div>

                        {{-- Discount Input --}}
                        <div class="summary-calc-row">
                            <label>{{ __('Discount') }}:</label>
                            <div>
                                <input type="text" name="discount_percent" placeholder="e.g. 50 or 5%" class="form-control summary-calc-input discount_percent" value="{{ $purchase->discount ?? 0 }}">
                                <input type="hidden" name="discount_amount" class="discount_amount" value="{{ $purchase->discount_amount ?? 0 }}">
                            </div>
                        </div>

                        {{-- VAT / Tax Input --}}
                        @if (is_vat_enabled())
                        <div class="summary-calc-row">
                            <label>{{ __('VAT / Tax') }}:</label>
                            <div>
                                <input type="text" name="vat_percent" placeholder="e.g. 5%" class="form-control summary-calc-input vat_percent" value="{{ $purchase->vat ?? 0 }}">
                                <input type="hidden" name="vat_amount" class="vat_amount" value="{{ $purchase->vat_amount ?? 0 }}">
                            </div>
                        </div>
                        @else
                        <input type="hidden" name="vat_percent" class="vat_percent" value="{{ $purchase->vat ?? 0 }}">
                        <input type="hidden" name="vat_amount" class="vat_amount" value="{{ $purchase->vat_amount ?? 0 }}">
                        @endif

                        {{-- HERO NET PAYABLE DISPLAY --}}
                        <div class="hero-payable-box">
                            <div class="hero-payable-title">{{ __('Net Payable Amount') }}</div>
                            <div class="hero-payable-amount">
                                <span class="currency-symbol">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</span>
                                <span id="hero_total_display">{{ number_format($purchase->rtn_total_amount > 0 ? $purchase->rtn_total_amount : $purchase->total_amount, 2) }}</span>
                            </div>
                            <input type="hidden" step="any" name="total_amount" min="0" value="{{ $purchase->rtn_total_amount > 0 ? $purchase->rtn_total_amount : $purchase->total_amount }}" class="form-control total_amount">
                        </div>

                        {{-- Multi-Account Payment Section --}}
                        <div class="payment-section-box mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="ed-field-label mb-0 font-weight-bold" style="font-size: 13px;">
                                    <i class="feather icon-credit-card text-primary mr-1"></i> {{ __('Payment Method(s) *') }}
                                </label>
                                <button type="button" class="btn-add-payment-row" id="btn_add_payment_row" title="{{ __('Add Another Bank/Account') }}">
                                    <i class="feather icon-plus mr-1"></i> {{ __('Add Method') }}
                                </button>
                            </div>

                            {{-- Payment Rows Container --}}
                            <div id="payment_rows_container">
                                @if(isset($existing_payments) && count($existing_payments) > 0)
                                    @foreach ($existing_payments as $idx => $exPay)
                                    <div class="payment-row-card" data-row-index="{{ $idx }}">
                                        <div class="payment-row-top">
                                            <div class="payment-bank-select-wrapper">
                                                <select class="form-control select2-payment payment-bank-select" name="payment_bank_id[]" style="width: 100%;">
                                                    @foreach ($bank_accounts as $bank_account)
                                                        <option value="{{ $bank_account->id }}" {{ $bank_account->id == $exPay->bank_id ? 'selected' : '' }}>
                                                            {{ $bank_account->bank_name }} ({{ __('Bal') }}: {{ number_format(current_balance($bank_account->id), 2) }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="payment-amount-wrapper">
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text font-weight-bold px-1" style="background: #f1f5f9; font-size: 11px;">৳</span>
                                                    </div>
                                                    <input type="number" step="any" name="payment_amount[]" min="0" value="{{ $exPay->amount }}" placeholder="0.00" class="form-control payment-row-amount text-right font-weight-bold" style="font-size: 13.5px !important; padding: 2px 6px !important;">
                                                </div>
                                            </div>
                                            <button type="button" class="btn-remove-payment-row" title="{{ __('Remove this account') }}" style="{{ count($existing_payments) > 1 ? '' : 'display: none;' }}">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </div>
                                        <div class="payment-row-bottom mt-1">
                                            <input type="text" name="payment_note[]" value="{{ $exPay->note }}" class="form-control payment-row-note" placeholder="{{ __('Cheque # / Trx ID / Note (Optional)') }}">
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="payment-row-card" data-row-index="0">
                                        <div class="payment-row-top">
                                            <div class="payment-bank-select-wrapper">
                                                <select class="form-control select2-payment payment-bank-select" name="payment_bank_id[]" style="width: 100%;">
                                                    @foreach ($bank_accounts as $bank_account)
                                                        <option value="{{ $bank_account->id }}">
                                                            {{ $bank_account->bank_name }} ({{ __('Bal') }}: {{ number_format(current_balance($bank_account->id), 2) }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="payment-amount-wrapper">
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text font-weight-bold px-1" style="background: #f1f5f9; font-size: 11px;">৳</span>
                                                    </div>
                                                    <input type="number" step="any" name="payment_amount[]" min="0" value="{{ $purchase->rtn_total_amount > 0 ? $purchase->rtn_total_paid : $purchase->total_paid }}" placeholder="0.00" class="form-control payment-row-amount text-right font-weight-bold" style="font-size: 13.5px !important; padding: 2px 6px !important;">
                                                </div>
                                            </div>
                                            <button type="button" class="btn-remove-payment-row" title="{{ __('Remove this account') }}" style="display: none;">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </div>
                                        <div class="payment-row-bottom mt-1">
                                            <input type="text" name="payment_note[]" class="form-control payment-row-note" placeholder="{{ __('Cheque # / Trx ID / Note (Optional)') }}">
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Quick Action Buttons --}}
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                <span class="text-muted small font-weight-bold">{{ __('Quick Actions') }}:</span>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn-quick-fill" id="btn_pay_full">{{ __('Full Paid') }}</button>
                                    <button type="button" class="btn-quick-fill" id="btn_pay_zero">{{ __('0 (Due)') }}</button>
                                </div>
                            </div>

                            {{-- Total Paid Summary Display --}}
                            <div class="summary-calc-row mt-2 pt-2 border-top mb-0">
                                <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('Total Paid') }}:</label>
                                <div class="text-right">
                                    <span class="font-weight-bold text-success" id="total_paid_display" style="font-size: 15px;">{{ number_format($purchase->rtn_total_amount > 0 ? $purchase->rtn_total_paid : $purchase->total_paid, 2) }}</span>
                                    <input type="hidden" step="any" name="paid_amount" min="0" value="{{ $purchase->rtn_total_amount > 0 ? $purchase->rtn_total_paid : $purchase->total_paid }}" class="form-control paid_amount">
                                </div>
                            </div>
                        </div>

                        {{-- Due Amount Indicator --}}
                        <div class="summary-calc-row pt-2 border-top">
                            <label class="font-weight-bold">{{ __('Due / Balance') }}:</label>
                            <div id="due_badge_container">
                                @php
                                    $dueVal = $purchase->rtn_total_amount > 0 ? $purchase->rtn_total_due : $purchase->total_due;
                                @endphp
                                @if ($dueVal > 0)
                                    <span class="due-badge-pill due-badge-danger" id="due_display_badge">
                                        <i class="feather icon-alert-circle"></i> {{ number_format($dueVal, 2) }} {{ __('(Due)') }}
                                    </span>
                                @else
                                    <span class="due-badge-pill due-badge-success" id="due_display_badge">
                                        <i class="feather icon-check"></i> 0.00 {{ __('(Fully Paid)') }}
                                    </span>
                                @endif
                            </div>
                            <input type="hidden" step="any" name="due_amount" min="0" value="{{ $dueVal }}" class="form-control due_amount">
                        </div>

                        {{-- Submit CTA --}}
                        <div class="mt-4">
                            <button type="submit" class="btn-post-purchase submit_button" id="btnUpdatePurchase">
                                <i class="feather icon-save"></i> {{ __('Update Purchase Order') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Quick Add Supplier Modal --}}
<form action="{{ route('supplier.store') }}" method="POST">
    @csrf
    <x-add-modal title="{{ __('Add Supplier') }}" sizeClass="modal-lg">
        @if (auth()->user()->branch_id == 1)
            <x-select label="{{ __('Branch *') }}" name="branch_id" md="6">
                @foreach ($allBranch as $data)
                    <option value="{{ $data->id }}" {{ $purchase->branch_id == $data->id ? 'selected' : '' }}>{{ $data->name }}</option>
                @endforeach
            </x-select>
        @endif
        <x-input label="{{ __('Supplier Name *') }}" type="text" name="name" placeholder="{{ __('Enter Supplier Name') }}" required md="6" />
        <x-input label="{{ __('Email') }}" type="email" name="email" placeholder="{{ __('Enter Email') }}" md="6" />
        <x-input label="{{ __('Phone *') }}" type="text" name="phone" placeholder="{{ __('Enter Phone') }}" required md="6" />
        <x-input label="{{ __('Address') }}" type="text" name="address" placeholder="{{ __('Enter Address') }}" md="6" />
        <x-input label="{{ __('Advance Amount') }}" type="text" name="advance_amount" value="0" md="6" />
        <x-input label="{{ __('Due Amount') }}" type="text" name="due_amount" value="0" md="6" />
    </x-add-modal>
</form>

{{-- IMEI Input Modal --}}
<div class="modal fade" id="purchaseImeiModal" tabindex="-1" role="dialog" aria-labelledby="purchaseImeiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: 1px solid #e2e8f0;">
            <div class="modal-header" style="background: linear-gradient(135deg, #18120e 0%, #0f172a 100%); color: #fff;">
                <h5 class="modal-title font-weight-bold" id="purchaseImeiModalLabel">
                    <i class="fa fa-barcode mr-2 text-warning"></i>{{ __('Enter IMEI / Serial Numbers') }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="form-group mb-2">
                    <label for="modalImeiTextarea" class="font-weight-bold text-dark small mb-1">
                        {{ __('Enter 1 IMEI per line (For Dual-SIM, enter 2 comma-separated IMEIs per line):') }}
                    </label>
                    <textarea id="modalImeiTextarea" class="form-control" rows="8" placeholder="354829104829102&#10;354829104829103, 354829104829104" style="border-radius: 8px; font-family: monospace; font-size: 13.5px;"></textarea>
                    <div id="modalImeiError" class="alert alert-danger d-none mt-2" style="padding: 8px 12px; font-size: 13px;"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted"><i class="feather icon-info mr-1"></i>{{ __('Total lines determine product quantity') }}</small>
                    <span class="badge badge-primary px-2 py-1 font-weight-bold"><span id="modalImeiCount">0</span> {{ __('Units') }}</span>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-3" data-dismiss="modal" style="border-radius: 8px;">{{ __('Cancel') }}</button>
                <button type="button" id="btnConfirmPurchaseImei" class="btn btn-primary px-4 font-weight-bold" style="background: #872c00; border-color: #872c00; border-radius: 8px;">{{ __('Apply IMEIs') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    window.recalcRow = function(el) {
        var tr = el.closest('tr');
        if (!tr) return;
        var mainQtyEl = tr.querySelector('.main_qty');
        var subQtyEl = tr.querySelector('.sub_qty');
        var rateEl = tr.querySelector('.rate');
        var subtotalEl = tr.querySelector('.sub_total');
        var subtotalDisplay = tr.querySelector('.sub_total_display');
        if (!mainQtyEl || !rateEl || !subtotalEl) return;

        var main_val = parseFloat(mainQtyEl.value) || 0;
        var sub_val = subQtyEl ? (parseFloat(subQtyEl.value) || 0) : 0;
        var rate = parseFloat(rateEl.value) || 0;
        var related_by = parseFloat(mainQtyEl.getAttribute('data-related')) || 0;
        var has_sub_unit = (tr.querySelector('.has_sub_unit') || {}).value;

        var sub_unit_price = (has_sub_unit == 'true' && related_by > 0) ? (rate / related_by) : 0;
        var subTotal = ((main_val * rate) + (sub_val * sub_unit_price)).toFixed(2);

        subtotalEl.value = subTotal;
        if (subtotalDisplay) subtotalDisplay.textContent = subTotal;
        recalcTotals();
    };

    window.recalcTotals = function() {
        var sum = 0;
        document.querySelectorAll('.sub_total').forEach(function(el) {
            var v = parseFloat(el.value);
            if (!isNaN(v)) sum += v;
        });

        var estimatedEl = document.querySelector('input[name="estimated_amount"]');
        var totalEl = document.querySelector('input[name="total_amount"]');
        var dueEl = document.querySelector('input[name="due_amount"]');
        var paidEl = document.querySelector('input[name="paid_amount"]');
        var discountEl = document.querySelector('.discount_percent');
        var vatEl = document.querySelector('.vat_percent');

        if (estimatedEl) estimatedEl.value = sum.toFixed(2);

        var discountInput = discountEl ? discountEl.value : '0';
        var discountAmount = 0;
        if (discountInput && discountInput.toString().includes('%')) {
            discountAmount = sum * (parseFloat(discountInput) / 100);
        } else {
            discountAmount = parseFloat(discountInput) || 0;
        }
        var discAmtEl = document.querySelector('input[name="discount_amount"]');
        if (discAmtEl) discAmtEl.value = discountAmount.toFixed(2);

        var vatInput = vatEl ? vatEl.value : '0';
        var vatAmount = 0;
        if (vatInput && vatInput.toString().includes('%')) {
            vatAmount = sum * (parseFloat(vatInput) / 100);
        } else {
            vatAmount = parseFloat(vatInput) || 0;
        }
        var vatAmtEl = document.querySelector('input[name="vat_amount"]');
        if (vatAmtEl) vatAmtEl.value = vatAmount.toFixed(2);

        var total = sum - discountAmount + vatAmount;
        if (total < 0) total = 0;
        if (totalEl) totalEl.value = total.toFixed(2);
        var heroEl = document.getElementById('hero_total_display');
        if (heroEl) heroEl.textContent = total.toFixed(2);

        if (typeof window.recalcPayments === 'function') {
            window.recalcPayments();
        }
    };

    $(document).ready(function() {
        $('.select2-rack').select2({ placeholder: "{{ __('Select Rack') }}", width: '100%' });

        var nextRowIndex = {{ count($purchaseItems) }};
        var allAvailableRacks = @json($racks ?? []);

        function buildPurchaseRackOptions(selectedIds = []) {
            let html = '';
            if (allAvailableRacks && allAvailableRacks.length > 0) {
                allAvailableRacks.forEach(function(r) {
                    let isSelected = (selectedIds.map(String).indexOf(String(r.id)) !== -1) ? 'selected' : '';
                    html += `<option value="${r.id}" ${isSelected}>${r.name}</option>`;
                });
            }
            return html;
        }

        let pendingEditProductCounts = {};

        function incrementOrAddEditProduct(productId, productName) {
            let existingRows = $('#tbody tr').filter(function() {
                return String($(this).find('.product').val()) === String(productId);
            });

            if (existingRows.length > 0) {
                let targetRow = existingRows.first();
                let qtyInput = targetRow.find('.main_qty');
                if (qtyInput.length && !qtyInput.prop('readonly')) {
                    let currentQty = parseFloat(qtyInput.val()) || 0;
                    let newQty = currentQty + 1;
                    qtyInput.val(newQty);
                    if (typeof recalcRow === 'function') {
                        recalcRow(qtyInput[0]);
                    } else {
                        qtyInput.trigger('input');
                    }

                    targetRow.css('transition', 'background-color 0.25s ease');
                    let originalBg = targetRow.css('background-color');
                    targetRow.css('background-color', '#dcfce7');
                    setTimeout(() => targetRow.css('background-color', originalBg || ''), 600);

                    iziToast.success({
                        title: "{{ __('Quantity increased (+1)') }}",
                        message: (productName || '') + " (Total: " + newQty + ")",
                        position: "topRight",
                        timeout: 1200
                    });
                } else {
                    iziToast.info({
                        title: "{{ __('IMEI / Serial Product') }}",
                        message: "{{ __('Please enter serial numbers for this product.') }}",
                        position: "topRight"
                    });
                }
                return;
            }

            if (pendingEditProductCounts[productId]) {
                pendingEditProductCounts[productId]++;
                iziToast.info({
                    title: "{{ __('Adding Product...') }}",
                    message: (productName || '') + " (Qty: " + pendingEditProductCounts[productId] + ")",
                    position: "topRight",
                    timeout: 800
                });
                return;
            }

            pendingEditProductCounts[productId] = 1;
            addProductToEditTable(productId);
        }

        function addProductToEditTable(productId) {
            let url = "{{ route('sc-search-product-id', 'my_id') }}".replace("my_id", productId);
            let branchId = $('#branch_id').val();

            $.get(url, { branch_id: branchId }, (data) => {
                let initialQty = pendingEditProductCounts[productId] || 1;
                delete pendingEditProductCounts[productId];

                let key = nextRowIndex++;
                let isImei = data.product.imei == 1 || data.product.imei == '1';
                let readonly = isImei ? 'readonly' : '';
                let disabled = isImei ? 'disabled' : '';

                let variationHtml = '<span class="text-muted">-</span><input type="hidden" value="" name="product_variation_id[' + key + ']" />';
                if (data.variations && data.variations.length > 0) {
                    variationHtml = '<select name="product_variation_id[' + key + ']" class="form-control form-control-sm" style="border-radius: 6px; font-weight: 600;">';
                    data.variations.forEach(function(v) {
                        variationHtml += `<option value="${v.id}">${v.size || '-'}-${v.color || '-'}</option>`;
                    });
                    variationHtml += '</select>';
                }

                let qtyHtml = '';
                if (!data.product.unit || data.product.unit.related_unit == null) {
                    let uName = data.product.unit ? (data.product.unit.name || 'Pcs') : 'Pcs';
                    let relVal = data.product.unit ? (data.product.unit.related_value || 1) : 1;
                    qtyHtml = `
                        <input type="text" class="has_sub_unit" hidden value="false">
                        <div class="d-flex align-items-center justify-content-center">
                            <input type="number" value="${initialQty}" class="form-control main_qty text-center font-weight-bold" style="width: 75px; height: 36px; border-radius: 8px; border: 1.5px solid #cbd5e1;" name="new_main_qty[${key}]" data-related="${relVal}" ${readonly} onkeydown="return event.keyCode !== 190" min="1" onchange="recalcRow(this)" oninput="recalcRow(this)">
                            <input type="hidden" value="0" class="sub_qty" name="new_sub_qty[${key}]">
                            <span class="badge badge-light border font-weight-bold text-uppercase px-2 py-1 ml-1" style="font-size:11px;">${uName}</span>
                        </div>`;
                } else {
                    let mainUnitName = data.product.unit ? (data.product.unit.name || 'kg') : 'kg';
                    let subUnitName = (data.product.unit && data.product.unit.related_unit) ? (data.product.unit.related_unit.name || 'gm') : 'gm';
                    let relVal = data.product.unit ? (data.product.unit.related_value || 1000) : 1000;

                    qtyHtml = `
                        <input type="text" class="has_sub_unit" hidden value="true">
                        <input type="text" class="conversion" hidden value="${relVal}">
                        <div class="d-flex align-items-center justify-content-center" style="gap: 4px;">
                            <div class="input-group input-group-sm" style="width: 100px;">
                                <input type="number" value="${initialQty}" class="form-control main_qty text-center font-weight-bold" style="height: 36px; border-radius: 8px 0 0 8px; border: 1.5px solid #cbd5e1;" name="new_main_qty[${key}]" data-related="${relVal}" ${readonly} onkeydown="return event.keyCode !== 190" min="0" onchange="recalcRow(this)" oninput="recalcRow(this)">
                                <div class="input-group-append">
                                    <span class="input-group-text px-1 font-weight-bold text-uppercase" style="font-size: 10px; border-radius: 0 8px 8px 0;">${mainUnitName}</span>
                                </div>
                            </div>
                            <div class="input-group input-group-sm ml-1" style="width: 90px;">
                                <input type="number" value="0" class="form-control sub_qty text-center font-weight-bold" style="height: 36px; border-radius: 8px 0 0 8px; border: 1.5px solid #cbd5e1;" name="new_sub_qty[${key}]" onkeydown="return event.keyCode !== 190" min="0" max="${relVal - 1}" onchange="recalcRow(this)" oninput="recalcRow(this)">
                                <div class="input-group-append">
                                    <span class="input-group-text px-1 font-weight-bold text-uppercase" style="font-size: 10px; border-radius: 0 8px 8px 0;">${subUnitName}</span>
                                </div>
                            </div>
                        </div>`;
                }

                let initSubtotal = (parseFloat(data.product.purchase_price) * initialQty).toFixed(2);
                let row = `
                    <tr>
                        <td class="text-left">
                            <div class="product-cell-name">${data.product.name}</div>
                            <span class="product-cell-sku"><i class="feather icon-hash mr-1"></i>${data.product.barcode || ''}</span>
                            <input type="hidden" value="${data.product.id}" name="product_id[${key}]" class="product" />
                        </td>
                        @if (env('APP_IMEI') == 'yes')
                        <td class="text-center">
                            ${isImei ? `
                                <button type="button" class="btn btn-sm btn-outline-info font-weight-bold btn-enter-imei" data-id="new_${key}" style="border-radius: 6px;">
                                    <i class="fa fa-barcode mr-1"></i> IMEIs (<span class="imei-count">0</span>)
                                </button>
                                <textarea name="new_imei[${key}]" class="imei-hidden-input d-none"></textarea>
                            ` : '<span class="text-muted">-</span>'}
                        </td>
                        @endif
                        @if (env('APP_SC') == 'yes')
                        <td class="text-center">${variationHtml}</td>
                        @endif
                        @if (is_rack_enabled())
                        <td>
                            <select name="new_rack_ids[${key}][]" class="form-control select2-rack" multiple data-placeholder="{{ __('Select Rack') }}" style="width: 100%;">
                                ${buildPurchaseRackOptions(data.rack_ids || [])}
                            </select>
                        </td>
                        @endif
                        <td class="text-center">
                            <input type="number" step="any" class="form-control rate-input-box rate" name="new_rate[${key}]" value="${data.product.purchase_price}" min="0" onchange="recalcRow(this)" oninput="recalcRow(this)" />
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center">
                                ${qtyHtml}
                            </div>
                        </td>
                        @if (env('APP_WARRANTY') == 'yes')
                        <td class="text-center">
                            <span class="badge badge-info px-2 py-1 font-weight-bold">
                                ${(data.product.warranty_value || data.warranty_value) ? ((data.product.warranty_value || data.warranty_value) + ' ' + (data.product.warranty_unit || data.warranty_unit || 'M')) : '-'}
                            </span>
                            <input type="hidden" name="new_warranty_value[${key}]" value="${data.product.warranty_value || data.warranty_value || ''}">
                            <input type="hidden" name="new_warranty_unit[${key}]" value="${data.product.warranty_unit || data.warranty_unit || ''}">
                        </td>
                        @endif
                        <td class="text-right font-weight-bold text-dark">
                            <span class="sub_total_display">${initSubtotal}</span>
                            <input type="hidden" name="new_subtotal_input[${key}]" class="sub_total" value="${initSubtotal}">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn-action-delete remove-btn" data-value="${key}" title="{{ __('Remove') }}">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;

                $('#tbody').append(row);
                $('.select2-rack').select2({ placeholder: "{{ __('Select Rack') }}", width: '100%' });
                recalcTotals();
                $("#item_count_badge").text($("#tbody tr").length);
            });
        }

        // Search Product in Edit View
        var autoInstance = $("#product_search").autocomplete({
            minLength: 1,
            source: function(req, res) {
                let barcode = req.term.trim();
                let url = "{{ route('purchase.search') }}";
                let branchId = $('#branch_id').val();
                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    data: { req: barcode, branch_id: branchId },
                    success: function(data) {
                        res($.map(data, function(item) {
                            return {
                                id: item.id,
                                label: item.name,
                                barcode: item.barcode || '',
                                price: item.purchase_price,
                                value: item.name
                            };
                        }));
                    }
                });
            },
            select: function(event, ui) {
                incrementOrAddEditProduct(ui.item.id, ui.item.label);
                $(this).val("");
                return false;
            }
        });

        // Custom item renderer
        if (autoInstance.data("ui-autocomplete")) {
            autoInstance.data("ui-autocomplete")._renderItem = function(ul, item) {
                return $("<li>")
                    .append(`
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="product-search-item-title">${item.label}</div>
                                <span class="product-search-item-badge"><i class="feather icon-hash mr-1"></i>${item.barcode || 'N/A'}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-weight-bold" style="color: #872c00; font-size: 13.5px;">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} ${parseFloat(item.price || 0).toFixed(2)}</span>
                            </div>
                        </div>
                    `)
                    .appendTo(ul);
            };
        }

        // Handle Enter for Barcode scanner on edit view
        $('#product_search').on('keydown', function(e) {
            if (e.keyCode === 13) {
                e.preventDefault();
                let term = $(this).val().trim();
                if (term === '') return;

                let url = "{{ route('purchase.search') }}";
                let branchId = $('#branch_id').val();
                $.get(url, { req: term, branch_id: branchId }, function(data) {
                    if (data && data.length > 0) {
                        incrementOrAddEditProduct(data[0].id, data[0].name);
                        $('#product_search').val('');
                        $('#product_search').autocomplete('close');
                    } else {
                        iziToast.error({
                            title: "{{ __('No Product Found') }}",
                            message: "{{ __('No product matches:') }} " + term,
                            position: "topRight"
                        });
                    }
                });
            }
        });

        // Remove row
        $(document).on('click', '.remove-btn', function() {
            $(this).closest('tr').remove();
            recalcTotals();
            $("#item_count_badge").text($("#tbody tr").length);
        });

        const bankAccountsData = @json($bank_accounts ?? []);

        function generateBankOptionsHtml(selectedId = null) {
            let html = '';
            if (bankAccountsData && bankAccountsData.length > 0) {
                bankAccountsData.forEach(function(acc) {
                    let isSel = (selectedId && String(selectedId) === String(acc.id)) ? 'selected' : '';
                    html += `<option value="${acc.id}" ${isSel}>${acc.bank_name}</option>`;
                });
            }
            return html;
        }

        function updatePaymentRowRemoveButtons() {
            let rows = $("#payment_rows_container .payment-row-card");
            if (rows.length > 1) {
                rows.find(".btn-remove-payment-row").show();
            } else {
                rows.find(".btn-remove-payment-row").hide();
            }
        }

        window.recalcPayments = function() {
            let totalPayable = parseFloat($("input[name='total_amount']").val()) || 0;
            let totalPaid = 0;
            
            $(".payment-row-amount").each(function() {
                let val = parseFloat($(this).val()) || 0;
                totalPaid += val;
            });

            totalPaid = Math.round(totalPaid * 100) / 100;
            let dueAmount = Math.max(0, Math.round((totalPayable - totalPaid) * 100) / 100);

            $("#total_paid_display").text(totalPaid.toFixed(2));
            $("input[name='paid_amount']").val(totalPaid.toFixed(2));
            $("input[name='due_amount']").val(dueAmount.toFixed(2));

            let container = $("#due_badge_container");
            if (totalPaid > totalPayable) {
                let over = (totalPaid - totalPayable).toFixed(2);
                container.html(`<span class="due-badge-pill" style="background:#fffbeb; color:#b45309; border:1px solid #fde68a;"><i class="feather icon-alert-triangle"></i> +${over} (Overpaid)</span>`);
            } else if (dueAmount > 0) {
                container.html(`<span class="due-badge-pill due-badge-danger"><i class="feather icon-alert-circle"></i> ${dueAmount.toFixed(2)} {{ __('(Due)') }}</span>`);
            } else {
                container.html(`<span class="due-badge-pill due-badge-success"><i class="feather icon-check"></i> 0.00 {{ __('(Fully Paid)') }}</span>`);
            }

            updatePaymentRowRemoveButtons();
        };

        // Add Payment Row
        $("#btn_add_payment_row").on("click", function() {
            let totalPayable = parseFloat($("input[name='total_amount']").val()) || 0;
            let currentPaid = 0;
            $(".payment-row-amount").each(function() {
                currentPaid += parseFloat($(this).val()) || 0;
            });
            let remainingDue = Math.max(0, Math.round((totalPayable - currentPaid) * 100) / 100);

            let rowIdx = $("#payment_rows_container .payment-row-card").length;
            let newRowHtml = `
                <div class="payment-row-card" data-row-index="${rowIdx}">
                    <div class="payment-row-top">
                        <div class="payment-bank-select-wrapper">
                            <select class="form-control select2-payment payment-bank-select" name="payment_bank_id[]" style="width: 100%;">
                                ${generateBankOptionsHtml()}
                            </select>
                        </div>
                        <div class="payment-amount-wrapper">
                            <div class="input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold px-1" style="background: #f1f5f9; font-size: 11px;">৳</span>
                                </div>
                                <input type="number" step="any" name="payment_amount[]" min="0" value="${remainingDue > 0 ? remainingDue.toFixed(2) : '0'}" placeholder="0.00" class="form-control payment-row-amount text-right font-weight-bold" style="font-size: 13.5px !important; padding: 2px 6px !important;">
                            </div>
                        </div>
                        <button type="button" class="btn-remove-payment-row" title="{{ __('Remove this account') }}">
                            <i class="feather icon-trash-2"></i>
                        </button>
                    </div>
                    <div class="payment-row-bottom mt-1">
                        <input type="text" name="payment_note[]" class="form-control payment-row-note" placeholder="{{ __('Cheque # / Trx ID / Note (Optional)') }}">
                    </div>
                </div>
            `;

            let $newRow = $(newRowHtml);
            $("#payment_rows_container").append($newRow);
            $newRow.find('.select2-payment').select2();
            recalcPayments();
        });

        // Remove Payment Row
        $(document).on("click", ".btn-remove-payment-row", function() {
            let rows = $("#payment_rows_container .payment-row-card");
            if (rows.length > 1) {
                $(this).closest(".payment-row-card").remove();
                recalcPayments();
            }
        });

        // Input on any payment amount
        $(document).on("input", ".payment-row-amount", function() {
            let val = parseFloat($(this).val());
            if (val < 0) $(this).val(0);
            recalcPayments();
        });

        // Quick Pay buttons
        $('#btn_pay_full').on('click', function() {
            let total = parseFloat($("input[name='total_amount']").val()) || 0;
            let rows = $("#payment_rows_container .payment-row-card");
            if (rows.length === 1) {
                rows.first().find(".payment-row-amount").val(total.toFixed(2));
            } else {
                rows.slice(1).remove();
                rows.first().find(".payment-row-amount").val(total.toFixed(2));
            }
            recalcPayments();
        });

        $('#btn_pay_zero').on('click', function() {
            $(".payment-row-amount").val(0);
            recalcPayments();
        });

        $('.discount_percent, .vat_percent').on('input', function() {
            recalcTotals();
        });

        // IMEI Modal Handling
        let currentImeiTarget = null;

        function parseImeiInput(text) {
            let lines = (text || '').split(/\r?\n/).map(l => l.trim()).filter(l => l !== '');
            let tokens = [];
            for (let line of lines) {
                let items = line.split(/[\s,\/]+/).map(i => i.trim()).filter(i => i !== '');
                tokens.push(...items);
            }
            return { lines: lines, tokens: tokens };
        }

        $(document).on('click', '.btn-enter-imei', function() {
            let btn = $(this);
            currentImeiTarget = btn.siblings('.imei-hidden-input');
            let existingValue = currentImeiTarget.val() || '';
            $('#modalImeiTextarea').val(existingValue);

            let data = parseImeiInput(existingValue);
            $('#modalImeiCount').text(data.lines.length);
            $('#modalImeiError').addClass('d-none').html('');
            $('#btnConfirmPurchaseImei').prop('disabled', false);

            $('#purchaseImeiModal').modal('show');
        });

        $(document).on('input', '#modalImeiTextarea', function() {
            let data = parseImeiInput($(this).val());
            $('#modalImeiCount').text(data.lines.length);
        });

        $('#btnConfirmPurchaseImei').on('click', function() {
            if (!currentImeiTarget) return;
            let text = $('#modalImeiTextarea').val();
            let data = parseImeiInput(text);
            let count = data.lines.length;

            currentImeiTarget.val(text);
            let row = currentImeiTarget.closest('tr');
            row.find('.imei-count').text(count);

            let mainQtyInput = row.find('.main_qty');
            if (count > 0) {
                mainQtyInput.val(count);
            } else {
                mainQtyInput.val(1);
            }

            mainQtyInput.trigger('input');
            if (typeof recalcRow === 'function') {
                recalcRow(mainQtyInput[0]);
            }
            $('#purchaseImeiModal').modal('hide');
        });

        // Robust Notification & Form submission
        function safeNotify(type, title, message) {
            if (typeof iziToast !== 'undefined') {
                if (type === 'error') iziToast.error({ title: title, message: message, position: 'topRight' });
                else iziToast.warning({ title: title, message: message, position: 'topRight' });
            } else if (window.toastMagic && typeof window.toastMagic[type] === 'function') {
                window.toastMagic[type](message || title);
            } else {
                alert((title ? title + ': ' : '') + (message || ''));
            }
        }

        function validateEditPurchaseForm() {
            let supplierId = $("#supplier").val();
            let rowsCount = $("#tbody tr").length;

            if (!supplierId) {
                safeNotify('warning', "{{ __('Supplier Required') }}", "{{ __('Please select a supplier for this purchase order.') }}");
                try { $("#supplier").select2('open'); } catch(err){}
                return false;
            }

            if (rowsCount === 0) {
                safeNotify('warning', "{{ __('Product Required') }}", "{{ __('Please scan barcode or search to add at least one product.') }}");
                $('#product_search').focus();
                return false;
            }

            let hasValidQty = false;
            let invalidQtyFound = false;

            $('.main_qty').each(function() {
                let q = parseFloat($(this).val()) || 0;
                if (q > 0) {
                    hasValidQty = true;
                } else {
                    invalidQtyFound = true;
                }
            });

            if (!hasValidQty || invalidQtyFound) {
                safeNotify('warning', "{{ __('Invalid Quantity') }}", "{{ __('All items in the list must have a quantity greater than 0.') }}");
                return false;
            }

            return true;
        }

        $(document).on('click', '#btnUpdatePurchase, .btn-post-purchase', function(e) {
            e.preventDefault();
            if (validateEditPurchaseForm()) {
                let btn = $(this);
                btn.css({'pointer-events': 'none', 'opacity': '0.75'}).html('<i class="fa fa-spinner fa-spin mr-2"></i> {{ __("Updating Purchase...") }}');
                let form = document.getElementById('purchaseEditForm') || document.getElementById('purchaseForm');
                if (form) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            }
        });

        $('#purchaseEditForm, #purchaseForm').on('submit', function(e) {
            if (!validateEditPurchaseForm()) {
                e.preventDefault();
                return false;
            }
            $('#btnUpdatePurchase').css({'pointer-events': 'none', 'opacity': '0.75'}).html('<i class="fa fa-spinner fa-spin mr-2"></i> {{ __("Updating Purchase...") }}');
        });

        recalcTotals();
    });
</script>
@endpush