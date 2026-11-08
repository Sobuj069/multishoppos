@extends('backend.layouts.master')
@section('section-title', __('Procurement'))
@section('page-title', __('Create Purchase Order'))

@push('css')
<style>
    /* ==========================================================================
       ECOMDRIVE PROCUREMENT TERMINAL - CORE STYLES
       ========================================================================== */
    :root {
        --ed-primary: #872c00;
        --ed-primary-hover: #9e3602;
        --ed-primary-glow: rgba(135, 44, 0, 0.25);
        --ed-dark: #18120e;
        --ed-slate: #0f172a;
        --ed-surface: #ffffff;
        --ed-surface-alt: #f8fafc;
        --ed-border: #e2e8f0;
        --ed-border-focus: #872c00;
        --ed-emerald: #10b981;
        --ed-emerald-hover: #059669;
        --ed-danger: #ef4444;
    }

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
        background: #ff6b00;
        box-shadow: 0 0 8px #ff6b00;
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

    /* Stepper Qty Box */
    .qty-stepper-box {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    .dark-theme .qty-stepper-box {
        background: #18120e;
        border-color: #3a261c;
    }
    .qty-stepper-btn {
        width: 32px;
        height: 34px;
        border: none;
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease;
        cursor: pointer;
    }
    .dark-theme .qty-stepper-btn {
        background: #241610;
        color: #f1f5f9;
    }
    .qty-stepper-btn:hover:not(:disabled) {
        background: #e2e8f0;
    }
    .qty-stepper-input {
        width: 60px;
        height: 34px;
        border: none !important;
        text-align: center;
        font-weight: 700 !important;
        font-size: 14px !important;
        background: transparent !important;
        color: #0f172a !important;
    }
    .dark-theme .qty-stepper-input {
        color: #ffffff !important;
    }

    .rate-input-box {
        width: 95px;
        height: 34px;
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

    /* Empty Table State */
    .empty-cart-banner {
        padding: 50px 20px;
        text-align: center;
    }
    .empty-cart-icon {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #94a3b8;
        margin-bottom: 12px;
    }
    .dark-theme .empty-cart-icon {
        background: #18120e;
        border-color: #3a261c;
        color: #64748b;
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

    /* Fast Action Buttons */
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

    .btn-terminal-reset {
        width: 100%;
        height: 38px;
        background: #f8fafc;
        color: #64748b !important;
        font-weight: 700;
        font-size: 13px;
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        margin-top: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-terminal-reset:hover {
        background: #fee2e2;
        color: #dc2626 !important;
        border-color: #fca5a5;
    }
    .dark-theme .btn-terminal-reset {
        background: #18120e;
        border-color: #3a261c;
        color: #94a3b8 !important;
    }
</style>
@endpush

@section('action-button')
    <a href="{{ route('purchase.index') }}" class="btn add_list_btn" style="border-radius: 8px; font-weight: 700;">
        <i class="mr-2 feather icon-list"></i>
        {{ __('Purchase Orders List') }}
    </a>
@endsection

@section('content')
@php
    $targetBranchId = (auth()->user()->branch_id == 1) ? ($filterBranchId ?? null) : auth()->user()->branch_id;
@endphp

@if (auth()->user()->branch_id == 1 && empty($targetBranchId))
    <div class="card p-5 text-center border-0 shadow-sm" style="border-radius: 14px;">
        <div class="mb-3"><i class="feather icon-alert-triangle text-warning" style="font-size: 42px;"></i></div>
        <h4 class="font-weight-bold text-dark">{{ __('Please Select a Branch First') }}</h4>
        <p class="text-muted">{{ __('To create a purchase order, please select your active branch filter from the top bar.') }}</p>
    </div>
@else
    <div class="purchase-terminal-wrapper">
        <form class="needs-validation" novalidate id="purchaseForm" action="{{ route('purchase.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="branch_id" id="branch_id" value="{{ $targetBranchId }}">

            {{-- 1. TOP BENTO PROCUREMENT HEADER --}}
            <div class="procurement-header-bento">
                <div class="row align-items-center mb-3">
                    <div class="col-md-6 d-flex align-items-center gap-3">
                        <div class="voucher-pill-badge">
                            <span class="dot-live"></span>
                            <span>{{ __('Voucher #') }}</span>
                            <span class="purchase_no_display">PUR0000X</span>
                        </div>
                        <span class="text-muted small">|</span>
                        <span class="text-muted small font-weight-bold">
                            <i class="feather icon-calendar mr-1"></i>{{ date('d M, Y') }}
                        </span>
                    </div>
                    <div class="col-md-6 text-md-right mt-2 mt-md-0">
                        <span class="badge badge-light border px-3 py-2 text-dark font-weight-bold" style="font-size: 12px; border-radius: 8px;">
                            <i class="feather icon-map-pin mr-1 text-primary"></i>
                            {{ __('Branch ID') }}: {{ $targetBranchId }}
                        </span>
                    </div>
                </div>

                <div class="row g-3">
                    {{-- Purchase Date --}}
                    <div class="col-md-3 mb-2">
                        <label class="ed-field-label"><i class="feather icon-calendar"></i> {{ __('Purchase Date *') }}</label>
                        <input type="date" class="form-control ed-input-control" value="{{ date('Y-m-d') }}" name="date">
                    </div>

                    {{-- Purchase No (Hidden input synced with display) --}}
                    <input type="hidden" class="form-control purchase_no" name="purchase_no" value="">

                    {{-- Supplier Selector with Quick Add --}}
                    <div class="col-md-4 mb-2">
                        <label class="ed-field-label"><i class="feather icon-user-check"></i> {{ __('Supplier / Vendor *') }}</label>
                        <div class="d-flex align-items-center gap-2">
                            <div class="flex-grow-1">
                                <select class="select2 form-control" id="supplier" name="supplier_id" style="width: 100%;">
                                    <option value="">{{ __('Select Supplier') }}</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }} ({{ $supplier->phone ?? 'N/A' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" data-toggle="modal" data-target="#addModal" class="btn-supplier-quickadd" title="{{ __('Quick Add Supplier') }}">
                                <i class="feather icon-plus font-weight-bold"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Purchase Note / Reference --}}
                    <div class="col-md-5 mb-2">
                        <label class="ed-field-label"><i class="feather icon-file-text"></i> {{ __('Procurement Memo / Note') }}</label>
                        <input type="text" class="form-control ed-input-control" placeholder="{{ __('Optional supplier invoice #, vehicle ref or remark...') }}" name="note">
                    </div>
                </div>
            </div>

            {{-- 1.5. PURCHASE REQUISITION QUICK-LOAD BAR (Auto-Split Supplier Requisitions) --}}
            <div class="requisition-import-bar mb-3 p-2.5 rounded-lg border d-flex align-items-center justify-content-between flex-wrap" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-color: #86efac; gap: 10px; border-radius: 12px; box-shadow: 0 2px 6px rgba(16,185,129,0.08);">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-success font-weight-bold px-2 py-1.5" style="font-size: 11px; background: #059669; border-radius: 6px;">
                        <i class="feather icon-clipboard mr-1"></i> {{ __('Requisition Import') }}
                    </span>
                    <span class="small font-weight-bold text-dark d-none d-md-inline" style="color: #065f46 !important;">
                        {{ __('Load Low-Stock Items by Requisition No:') }}
                    </span>
                </div>
                <div class="d-flex align-items-center flex-grow-1 justify-content-end gap-2" style="max-width: 640px;">
                    <select id="req_picker_select" class="form-control form-control-sm select2" style="width: 300px;">
                        <option value="">{{ __('-- Select Auto-Split Requisition PO --') }}</option>
                        @foreach($activeRequisitions ?? [] as $r)
                            <option value="{{ $r->id }}" data-reqno="{{ $r->requisition_no }}" data-supplier="{{ $r->supplier_id }}" {{ (isset($preloadRequisition) && $preloadRequisition->id == $r->id) ? 'selected' : '' }}>
                                {{ $r->requisition_no }} ({{ $r->supplier?->name ?? 'General' }})
                            </option>
                        @endforeach
                    </select>
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <input type="text" id="req_no_manual_input" class="form-control form-control-sm font-weight-bold text-uppercase" placeholder="REQ-PRAN-..." value="{{ $preloadRequisition->requisition_no ?? '' }}">
                        <div class="input-group-append">
                            <button type="button" id="btn_import_requisition" class="btn btn-sm btn-success font-weight-bold px-2.5">
                                <i class="feather icon-download mr-1"></i> {{ __('Import') }}
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="purchase_requisition_id" id="loaded_requisition_id" value="{{ $preloadRequisition->id ?? '' }}">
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
                                {{ __('Purchase Line Items') }}
                            </h6>
                            <span class="item-counter-pill"><span id="item_count_badge">0</span> {{ __('Items Added') }}</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table procurement-matrix-table">
                                <thead>
                                    <tr>
                                        <th width="4%">#</th>
                                        <th width="24%">{{ __('Product Details') }}</th>
                                        @if (env('APP_IMEI') == 'yes')
                                            <th width="12%">{{ __('IMEI / Serial') }}</th>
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
                                <tbody id="table_body">
                                </tbody>
                            </table>

                            {{-- Empty State Placeholder --}}
                            <div id="empty_cart_state" class="empty-cart-banner">
                                <div class="empty-cart-icon">
                                    <i class="feather icon-shopping-bag"></i>
                                </div>
                                <h6 class="font-weight-bold text-dark mb-1">{{ __('No Items in Procurement List') }}</h6>
                                <p class="text-muted small mb-0">{{ __('Scan a barcode or use the search bar above to populate items.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: EXECUTIVE SETTLEMENT BENTO DRAWER (COL-XL-4 COL-LG-5) --}}
                <div class="col-xl-4 col-lg-5">
                    <div class="settlement-card">
                        <div class="settlement-card-header">
                            <span><i class="feather icon-credit-card mr-2"></i>{{ __('Settlement & Payment') }}</span>
                            <span class="badge badge-success px-2 py-1 small">{{ __('Auto-Calculated') }}</span>
                        </div>
                        <div class="settlement-card-body">
                            {{-- Gross Subtotal --}}
                            <div class="summary-calc-row">
                                <label>{{ __('Gross Total') }}:</label>
                                <input type="number" step="any" name="estimated_amount" value="0" class="form-control summary-calc-input bg-light" readonly>
                            </div>

                            {{-- Discount Input --}}
                            <div class="summary-calc-row">
                                <label>{{ __('Discount') }}:</label>
                                <div>
                                    <input type="text" name="discount_input" class="form-control summary-calc-input discount_input" placeholder="e.g. 50 or 5%">
                                    <input type="hidden" name="discount" class="discount_percent">
                                    <input type="hidden" name="discount_amount" class="discount_amount">
                                </div>
                            </div>

                            {{-- VAT / Tax Input --}}
                            @if (is_vat_enabled())
                            <div class="summary-calc-row">
                                <label>{{ __('VAT / Tax') }}:</label>
                                <div>
                                    <input type="text" name="vat_input" class="form-control summary-calc-input vat_input" placeholder="e.g. 5%">
                                    <input type="hidden" name="vat_percent" class="vat_percent">
                                    <input type="hidden" name="vat_amount" class="vat_amount">
                                </div>
                            </div>
                            @else
                            <input type="hidden" name="vat_input" class="vat_input" value="0">
                            <input type="hidden" name="vat_percent" class="vat_percent" value="0">
                            <input type="hidden" name="vat_amount" class="vat_amount" value="0">
                            @endif

                            {{-- HERO NET PAYABLE DISPLAY --}}
                            <div class="hero-payable-box">
                                <div class="hero-payable-title">{{ __('Net Payable Amount') }}</div>
                                <div class="hero-payable-amount">
                                    <span class="currency-symbol">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</span>
                                    <span id="hero_total_display">0.00</span>
                                </div>
                                <input type="hidden" step="any" name="total_amount" min="0" value="0" class="form-control total_amount">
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
                                                    <input type="number" step="any" name="payment_amount[]" min="0" value="0" placeholder="0.00" class="form-control payment-row-amount text-right font-weight-bold" style="font-size: 13.5px !important; padding: 2px 6px !important;">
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
                                        <span class="font-weight-bold text-success" id="total_paid_display" style="font-size: 15px;">0.00</span>
                                        <input type="hidden" step="any" name="paid_amount" min="0" value="0" class="form-control paid_amount">
                                    </div>
                                </div>
                            </div>

                            {{-- Due Amount Indicator --}}
                            <div class="summary-calc-row pt-2 border-top">
                                <label class="font-weight-bold">{{ __('Due / Balance') }}:</label>
                                <div id="due_badge_container">
                                    <span class="due-badge-pill due-badge-success" id="due_display_badge">
                                        <i class="feather icon-check"></i> {{ __('0.00 (Fully Paid)') }}
                                    </span>
                                </div>
                                <input type="hidden" step="any" name="due_amount" min="0" value="0" class="form-control due_amount">
                            </div>

                            {{-- Submit CTAs --}}
                            <div class="mt-4">
                                <button type="submit" class="btn-post-purchase submit_button" id="btnPostPurchase">
                                    <i class="feather icon-check-circle"></i> {{ __('Confirm & Post Purchase') }}
                                </button>
                                <button type="button" class="btn-terminal-reset reset_button">
                                    <i class="feather icon-refresh-cw"></i> {{ __('Clear & Reset Terminal') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endif

{{-- Quick Add Supplier Modal --}}
<form action="{{ route('supplier.store') }}" method="POST">
    @csrf
    <x-add-modal title="{{ __('Add New Supplier') }}" sizeClass="modal-lg">
        @if (auth()->user()->branch_id == 1)
            <x-select label="{{ __('Branch *') }}" name="branch_id" md="6">
                @foreach ($allBranch as $data)
                    <option value="{{ $data->id }}" {{ ($targetBranchId == $data->id) ? 'selected' : '' }}>{{ $data->name }}</option>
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
    $(document).ready(function() {
        // Fetch purchase number dynamically
        function fetchPurchaseNo(branchId) {
            if (branchId) {
                $.ajax({
                    url: '{{ route('get.purchase.no') }}',
                    type: 'GET',
                    data: { branch_id: branchId },
                    success: function(response) {
                        $('.purchase_no').val(response.purchase_no);
                        $('.purchase_no_display').text(response.purchase_no);
                    },
                    error: function() {
                        $('.purchase_no_display').text('PUR00001');
                    }
                });
            }
        }

        function fetchSuppliers(branchId) {
            if (branchId) {
                $.ajax({
                    url: '{{ route('get.suppliers.by.branch') }}',
                    type: 'GET',
                    data: { branch_id: branchId },
                    success: function(suppliers) {
                        let $supSelect = $('#supplier');
                        $supSelect.empty();
                        if (suppliers && suppliers.length > 0) {
                            suppliers.forEach(function(s) {
                                let phoneText = s.phone ? s.phone : 'N/A';
                                $supSelect.append(new Option(`${s.name} (${phoneText})`, s.id));
                            });
                            $supSelect.val(suppliers[0].id).trigger('change');
                        }
                    }
                });
            }
        }

        var initialBranchId = $('#branch_id').val();
        fetchPurchaseNo(initialBranchId);

        $('#branch_id').on('change', function() {
            let bId = $(this).val();
            fetchPurchaseNo(bId);
            fetchSuppliers(bId);
        });

        // Focus search bar on load
        setTimeout(function() {
            var searchInput = document.getElementById('product_search');
            if (searchInput) searchInput.focus();
        }, 300);

        let count = 0;
        let db_pid_array = [];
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

        function updateEmptyState() {
            let rows = $("#table_body tr").length;
            $("#item_count_badge").text(rows);
            if (rows > 0) {
                $("#empty_cart_state").hide();
            } else {
                $("#empty_cart_state").show();
            }
        }

        let pendingProductCounts = {};

        function incrementOrAddPurchaseProduct(productId, productName) {
            let existingRows = $('#table_body tr').filter(function() {
                return String($(this).find('.product').val()) === String(productId);
            });

            if (existingRows.length > 0) {
                let targetRow = existingRows.first();
                let qtyInput = targetRow.find('.main_qty');
                if (qtyInput.length && !qtyInput.prop('readonly')) {
                    let currentQty = parseFloat(qtyInput.val()) || 0;
                    let newQty = currentQty + 1;
                    qtyInput.val(newQty).trigger('input');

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

            if (pendingProductCounts[productId]) {
                pendingProductCounts[productId]++;
                iziToast.info({
                    title: "{{ __('Adding Product...') }}",
                    message: (productName || '') + " (Qty: " + pendingProductCounts[productId] + ")",
                    position: "topRight",
                    timeout: 800
                });
                return;
            }

            pendingProductCounts[productId] = 1;
            addProductRow(productId);
        }

        function addProductRow(productId, targetQty = null) {
            let url = "{{ route('sc-search-product-id', 'my_id') }}".replace("my_id", productId);
            let branchId = $('#branch_id').val();

            $.get(url, { branch_id: branchId }, (data) => {
                let initialQty = (targetQty !== null && targetQty !== undefined && targetQty > 0) ? targetQty : (pendingProductCounts[productId] || 1);
                delete pendingProductCounts[productId];

                let isImei = data.product.imei == 1 || data.product.imei == '1';
                let readonly = isImei ? 'readonly' : '';
                let disabled = isImei ? 'disabled' : '';

                if (data.variations && data.variations.length > 0) {
                    data.variations.forEach((variation) => {
                        count++;
                        let index = `${data.product.id}_${variation.id}`;
                        let quantity_data = '';

                        if (!data.product.unit || data.product.unit.related_unit == null) {
                            let uName = data.product.unit ? (data.product.unit.name || 'Pcs') : 'Pcs';
                            let relVal = data.product.unit ? (data.product.unit.related_value || 1) : 1;
                            quantity_data = `
                                <input type="text" class="has_sub_unit" hidden value="false">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="qty-stepper-box">
                                        <button class="qty-stepper-btn btn-decrease" type="button" ${disabled}>-</button>
                                        <input type="number" class="qty-stepper-input main_qty font-weight-bold text-center" value="${initialQty}" min="1" name="new_main_qty[${index}]" data-related="${relVal}" ${readonly} onkeydown="return event.keyCode !== 190">
                                        <button class="qty-stepper-btn btn-increase" type="button" ${disabled}>+</button>
                                    </div>
                                    <span class="badge badge-light border font-weight-bold text-uppercase px-2 py-1 ml-1" style="font-size:11px;">${uName}</span>
                                    <input type="hidden" value="0" class="sub_qty" name="new_sub_qty[${index}]">
                                </div>`;
                        } else {
                            let mainUnitName = data.product.unit ? (data.product.unit.name || 'kg') : 'kg';
                            let subUnitName = (data.product.unit && data.product.unit.related_unit) ? (data.product.unit.related_unit.name || 'gm') : 'gm';
                            let relVal = data.product.unit ? (data.product.unit.related_value || 1000) : 1000;

                            quantity_data = `
                                <input type="text" class="has_sub_unit" hidden value="true">
                                <input type="text" class="conversion" hidden value="${relVal}">
                                <div class="d-flex align-items-center justify-content-center" style="gap: 4px;">
                                    <div class="qty-stepper-box">
                                        <button class="qty-stepper-btn btn-decrease" type="button" ${disabled}>-</button>
                                        <input type="number" class="qty-stepper-input main_qty font-weight-bold text-center" value="${initialQty}" min="0" name="new_main_qty[${index}]" data-related="${relVal}" ${readonly} onkeydown="return event.keyCode !== 190">
                                        <button class="qty-stepper-btn btn-increase" type="button" ${disabled}>+</button>
                                    </div>
                                    <span class="badge badge-light border font-weight-bold text-uppercase px-2 py-1" style="font-size:11px;">${mainUnitName}</span>
                                    <div class="input-group input-group-sm ml-1" style="width: 90px;">
                                        <input type="number" value="0" class="form-control sub_qty text-center font-weight-bold" style="height: 34px; border-radius: 6px 0 0 6px;" name="new_sub_qty[${index}]" data-related="${relVal}" onkeydown="return event.keyCode !== 190" min="0" max="${relVal - 1}" placeholder="${subUnitName}">
                                        <div class="input-group-append">
                                            <span class="input-group-text px-1 font-weight-bold text-uppercase" style="font-size: 10px; border-radius: 0 6px 6px 0;">${subUnitName}</span>
                                        </div>
                                    </div>
                                </div>`;
                        }

                        let initSubtotal = (parseFloat(data.product.purchase_price) * initialQty).toFixed(2);
                        let row = `
                            <tr>
                                <td class="text-left font-weight-bold text-muted">${count}</td>
                                <td class="text-left">
                                    <div class="product-cell-name">${data.product.name}</div>
                                    <span class="product-cell-sku"><i class="feather icon-hash mr-1"></i>${data.product.barcode || ''}</span>
                                    <input type="hidden" value="${data.product.id}" name="new_product[${index}]" class="product">
                                </td>
                                @if (env('APP_IMEI') == 'yes')
                                <td class="text-center">
                                    ${isImei ? `
                                        <button type="button" class="btn btn-sm btn-outline-info font-weight-bold btn-enter-imei" data-id="${index}" style="border-radius: 6px;">
                                            <i class="fa fa-barcode mr-1"></i> IMEIs (<span class="imei-count">0</span>)
                                        </button>
                                        <textarea name="new_imei[${index}]" class="imei-hidden-input d-none"></textarea>
                                    ` : '<span class="text-muted">-</span>'}
                                </td>
                                @endif
                                @if (env('APP_SC') == 'yes')
                                <td class="text-center">
                                    <span class="badge badge-light border font-weight-bold px-2 py-1">${variation.size || '-'}-${variation.color || '-'}</span>
                                    <input type="hidden" value="${variation.id}" name="variation[${index}]">
                                </td>
                                @endif
                                @if (is_rack_enabled())
                                <td>
                                    <select name="new_rack_ids[${index}][]" class="form-control select2-rack" multiple data-placeholder="{{ __('Select Rack') }}" style="width: 100%;">
                                        ${buildPurchaseRackOptions(data.rack_ids || [])}
                                    </select>
                                </td>
                                @endif
                                <td class="text-center">
                                    <input type="number" step="any" value="${data.product.purchase_price}" class="form-control rate-input-box rate" name="new_rate[${index}]">
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center">
                                        ${quantity_data}
                                    </div>
                                </td>
                                @if (env('APP_WARRANTY') == 'yes')
                                <td class="text-center">
                                    <span class="badge badge-info px-2 py-1 font-weight-bold">
                                        ${(data.product.warranty_value || data.warranty_value) ? ((data.product.warranty_value || data.warranty_value) + ' ' + (data.product.warranty_unit || data.warranty_unit || 'M')) : '-'}
                                    </span>
                                    <input type="hidden" name="new_warranty_value[${index}]" value="${data.product.warranty_value || data.warranty_value || ''}">
                                    <input type="hidden" name="new_warranty_unit[${index}]" value="${data.product.warranty_unit || data.warranty_unit || ''}">
                                </td>
                                @endif
                                <td class="text-right font-weight-bold text-dark">
                                    <span class="sub_total">${initSubtotal}</span>
                                    <input type="hidden" name="new_subtotal_input[${index}]" class="subtotal_input" value="${initSubtotal}">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn-action-delete remove" title="{{ __('Remove') }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                        $("#table_body").append(row);
                    });
                } else {
                    count++;
                    let index = data.product.id;
                    let quantity_data = '';

                    if (!data.product.unit || data.product.unit.related_unit == null) {
                        let uName = data.product.unit ? (data.product.unit.name || 'Pcs') : 'Pcs';
                        let relVal = data.product.unit ? (data.product.unit.related_value || 1) : 1;
                        quantity_data = `
                            <input type="text" class="has_sub_unit" hidden value="false">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="qty-stepper-box">
                                    <button class="qty-stepper-btn btn-decrease" type="button" ${disabled}>-</button>
                                    <input type="number" class="qty-stepper-input main_qty font-weight-bold text-center" value="${initialQty}" min="1" name="new_main_qty[${index}]" data-related="${relVal}" ${readonly} onkeydown="return event.keyCode !== 190">
                                    <button class="qty-stepper-btn btn-increase" type="button" ${disabled}>+</button>
                                </div>
                                <span class="badge badge-light border font-weight-bold text-uppercase px-2 py-1 ml-1" style="font-size:11px;">${uName}</span>
                                <input type="hidden" value="0" class="sub_qty" name="new_sub_qty[${index}]">
                            </div>`;
                    } else {
                        let mainUnitName = data.product.unit ? (data.product.unit.name || 'kg') : 'kg';
                        let subUnitName = (data.product.unit && data.product.unit.related_unit) ? (data.product.unit.related_unit.name || 'gm') : 'gm';
                        let relVal = data.product.unit ? (data.product.unit.related_value || 1000) : 1000;

                        quantity_data = `
                            <input type="text" class="has_sub_unit" hidden value="true">
                            <input type="text" class="conversion" hidden value="${relVal}">
                            <div class="d-flex align-items-center justify-content-center" style="gap: 4px;">
                                <div class="qty-stepper-box">
                                    <button class="qty-stepper-btn btn-decrease" type="button" ${disabled}>-</button>
                                    <input type="number" class="qty-stepper-input main_qty font-weight-bold text-center" value="${initialQty}" min="0" name="new_main_qty[${index}]" data-related="${relVal}" ${readonly} onkeydown="return event.keyCode !== 190">
                                    <button class="qty-stepper-btn btn-increase" type="button" ${disabled}>+</button>
                                </div>
                                <span class="badge badge-light border font-weight-bold text-uppercase px-2 py-1" style="font-size:11px;">${mainUnitName}</span>
                                <div class="input-group input-group-sm ml-1" style="width: 90px;">
                                    <input type="number" value="0" class="form-control sub_qty text-center font-weight-bold" style="height: 34px; border-radius: 6px 0 0 6px;" name="new_sub_qty[${index}]" data-related="${relVal}" onkeydown="return event.keyCode !== 190" min="0" max="${relVal - 1}" placeholder="${subUnitName}">
                                    <div class="input-group-append">
                                        <span class="input-group-text px-1 font-weight-bold text-uppercase" style="font-size: 10px; border-radius: 0 6px 6px 0;">${subUnitName}</span>
                                    </div>
                                </div>
                            </div>`;
                    }

                    let initSubtotal = (parseFloat(data.product.purchase_price) * initialQty).toFixed(2);
                    let row = `
                        <tr>
                            <td class="text-left font-weight-bold text-muted">${count}</td>
                            <td class="text-left">
                                <div class="product-cell-name">${data.product.name}</div>
                                <span class="product-cell-sku"><i class="feather icon-hash mr-1"></i>${data.product.barcode || ''}</span>
                                <input type="hidden" value="${data.product.id}" name="new_product[${index}]" class="product">
                            </td>
                            @if (env('APP_IMEI') == 'yes')
                            <td class="text-center">
                                ${isImei ? `
                                    <button type="button" class="btn btn-sm btn-outline-info font-weight-bold btn-enter-imei" data-id="${index}" style="border-radius: 6px;">
                                        <i class="fa fa-barcode mr-1"></i> IMEIs (<span class="imei-count">0</span>)
                                    </button>
                                    <textarea name="new_imei[${index}]" class="imei-hidden-input d-none"></textarea>
                                ` : '<span class="text-muted">-</span>'}
                            </td>
                            @endif
                            @if (env('APP_SC') == 'yes')
                            <td class="text-center"><span class="text-muted">-</span></td>
                            @endif
                            @if (is_rack_enabled())
                            <td>
                                <select name="new_rack_ids[${index}][]" class="form-control select2-rack" multiple data-placeholder="{{ __('Select Rack') }}" style="width: 100%;">
                                    ${buildPurchaseRackOptions(data.rack_ids || [])}
                                </select>
                            </td>
                            @endif
                            <td class="text-center">
                                <input type="number" step="any" value="${data.product.purchase_price}" class="form-control rate-input-box rate" name="new_rate[${index}]">
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center">
                                    ${quantity_data}
                                </div>
                            </td>
                            @if (env('APP_WARRANTY') == 'yes')
                            <td class="text-center">
                                <span class="badge badge-info px-2 py-1 font-weight-bold">
                                    ${(data.product.warranty_value || data.warranty_value) ? ((data.product.warranty_value || data.warranty_value) + ' ' + (data.product.warranty_unit || data.warranty_unit || 'M')) : '-'}
                                </span>
                                <input type="hidden" name="new_warranty_value[${index}]" value="${data.product.warranty_value || data.warranty_value || ''}">
                                <input type="hidden" name="new_warranty_unit[${index}]" value="${data.product.warranty_unit || data.warranty_unit || ''}">
                            </td>
                            @endif
                            <td class="text-right font-weight-bold text-dark">
                                <span class="sub_total">${initSubtotal}</span>
                                <input type="hidden" name="new_subtotal_input[${index}]" class="subtotal_input" value="${initSubtotal}">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn-action-delete remove" title="{{ __('Remove') }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    $("#table_body").append(row);
                }

                $('.select2-rack').select2({ placeholder: "{{ __('Select Rack') }}", width: '100%' });
                db_pid_array.push(String(productId));
                updateEmptyState();
                updateGrandTotal();
            });
        }

        // Live autocomplete search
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
                incrementOrAddPurchaseProduct(ui.item.id, ui.item.label);
                $(this).val("");
                return false;
            }
        });

        // Custom item renderer for rich dropdown presentation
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

        // Handle Enter key for Barcode Scanner & quick add
        $('#product_search').on('keydown', function(e) {
            if (e.keyCode === 13) {
                e.preventDefault();
                let term = $(this).val().trim();
                if (term === '') return;

                let url = "{{ route('purchase.search') }}";
                let branchId = $('#branch_id').val();
                $.get(url, { req: term, branch_id: branchId }, function(data) {
                    if (data && data.length > 0) {
                        let matched = data[0];
                        incrementOrAddPurchaseProduct(matched.id, matched.name);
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

        // Stepper Quantity Buttons
        $(document).on('click', '.btn-increase', function() {
            let input = $(this).siblings('.main_qty');
            if (input.length && !input.prop('readonly')) {
                input.val(parseInt(input.val() || 0) + 1).trigger('input');
            }
        });

        $(document).on('click', '.btn-decrease', function() {
            let input = $(this).siblings('.main_qty');
            let row = $(this).closest('tr');
            let hasSub = row.find('.has_sub_unit').val() === 'true';
            let subQty = parseFloat(row.find('.sub_qty').val()) || 0;
            let minVal = (hasSub && subQty > 0) ? 0 : 1;
            if (input.length && !input.prop('readonly')) {
                let currentVal = parseInt(input.val() || 0);
                if (currentVal > minVal) {
                    input.val(currentVal - 1).trigger('input');
                }
            }
        });

        // Row Removal
        $(document).on("click", ".remove", function() {
            let row = $(this).closest("tr");
            let productId = row.find(".product").val();
            row.remove();

            if ($(`.product[value="${productId}"]`).length === 0) {
                db_pid_array = db_pid_array.filter((id) => String(id) !== String(productId));
                delete pendingProductCounts[productId];
            }

            updateEmptyState();
            updateGrandTotal();
        });

        // Calculation Handlers
        $(document).on("input", ".main_qty, .rate, .sub_qty", function() {
            let row = $(this).closest("tr");
            let mainQty = parseFloat(row.find(".main_qty").val()) || 0;
            let subQty = parseFloat(row.find(".sub_qty").val()) || 0;
            let rate = parseFloat(row.find(".rate").val()) || 0;
            let hasSubUnit = row.find(".has_sub_unit").val() === "true";
            let conversion = parseFloat(row.find(".conversion").val()) || 1;

            let totalQty = mainQty;
            if (hasSubUnit) {
                totalQty += (subQty / conversion);
            }

            let subtotal = (totalQty * rate).toFixed(2);
            row.find(".sub_total").text(subtotal);
            row.find(".subtotal_input").val(subtotal);

            updateGrandTotal();
        });

        // Discount & VAT calculation
        $(document).on("input", ".discount_input", function() {
            let value = $(this).val().trim();
            let estimated = parseFloat($("input[name='estimated_amount']").val()) || 0;
            let amount = 0;

            if (value.includes("%")) {
                let percent = parseFloat(value.replace("%", "")) || 0;
                amount = (estimated * percent) / 100;
            } else {
                amount = parseFloat(value) || 0;
            }

            $(".discount_percent").val(value);
            $(".discount_amount").val(amount.toFixed(2));
            updatePayableAmount();
        });

        $(document).on("input", ".vat_input", function() {
            let value = $(this).val().trim();
            let estimated = parseFloat($("input[name='estimated_amount']").val()) || 0;
            let amount = 0;

            if (value.includes("%")) {
                let percent = parseFloat(value.replace("%", "")) || 0;
                amount = (estimated * percent) / 100;
            } else {
                amount = parseFloat(value) || 0;
            }

            $(".vat_percent").val(value);
            $(".vat_amount").val(amount.toFixed(2));
            updatePayableAmount();
        });

        function updateGrandTotal() {
            let grandTotal = 0;
            $(".subtotal_input").each(function() {
                grandTotal += parseFloat($(this).val()) || 0;
            });

            $("input[name='estimated_amount']").val(grandTotal.toFixed(2));
            $(".discount_input").trigger("input");
            $(".vat_input").trigger("input");
            updatePayableAmount();
        }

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

        function recalcPayments() {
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
        }

        function updatePayableAmount() {
            let estimatedAmount = parseFloat($("input[name='estimated_amount']").val()) || 0;
            let discountAmount = parseFloat($(".discount_amount").val()) || 0;
            let vatAmount = parseFloat($(".vat_amount").val()) || 0;

            let payableAmount = estimatedAmount - discountAmount + vatAmount;
            if (payableAmount < 0) payableAmount = 0;

            let oldPayable = parseFloat($("input[name='total_amount']").val()) || 0;
            $("input[name='total_amount']").val(payableAmount.toFixed(2));
            $("#hero_total_display").text(payableAmount.toFixed(2));

            // If only 1 payment row exists and it was either 0 or matched old payable, keep it auto-synced
            let rows = $("#payment_rows_container .payment-row-card");
            if (rows.length === 1) {
                let currentAmt = parseFloat(rows.first().find(".payment-row-amount").val()) || 0;
                if (currentAmt === oldPayable || currentAmt === 0) {
                    rows.first().find(".payment-row-amount").val(payableAmount.toFixed(2));
                }
            }

            recalcPayments();
        }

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

        // Quick Pay Buttons
        $("#btn_pay_full").on("click", function() {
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

        $("#btn_pay_zero").on("click", function() {
            $(".payment-row-amount").val(0);
            recalcPayments();
        });

        // Reset Terminal
        $(".reset_button").on("click", function() {
            $("#table_body").empty();
            db_pid_array = [];
            $("input[name='estimated_amount']").val("0");
            $(".discount_input").val("");
            $(".discount_amount").val("0");
            $(".vat_input").val("");
            $(".vat_amount").val("0");
            $("input[name='total_amount']").val("0");
            $("#hero_total_display").text("0.00");
            $("#payment_rows_container .payment-row-card").slice(1).remove();
            $(".payment-row-amount").val("0");
            $(".payment-row-note").val("");
            updateEmptyState();
            recalcPayments();
        });

        // IMEI Modal Handling
        let currentImeiTarget = null;
        let debounceTimer = null;

        function parseImeiInput(text) {
            let lines = (text || '').split(/\r?\n/).map(l => l.trim()).filter(l => l !== '');
            let tokens = [];
            for (let line of lines) {
                let items = line.split(/[\s,\/]+/).map(i => i.trim()).filter(i => i !== '');
                tokens.push(...items);
            }
            return { lines: lines, tokens: tokens };
        }

        function validateImeis() {
            if (!currentImeiTarget) return;
            let text = $('#modalImeiTextarea').val();
            let data = parseImeiInput(text);
            let tokens = data.tokens;

            $('#modalImeiError').addClass('d-none').html('');
            $('#btnConfirmPurchaseImei').prop('disabled', false);

            let uniqueTokens = new Set();
            let internalDuplicates = new Set();
            for (let token of tokens) {
                if (uniqueTokens.has(token)) {
                    internalDuplicates.add(token);
                }
                uniqueTokens.add(token);
            }

            if (internalDuplicates.size > 0) {
                $('#modalImeiError').removeClass('d-none').text("Duplicate IMEIs in list: " + Array.from(internalDuplicates).join(', '));
                $('#btnConfirmPurchaseImei').prop('disabled', true);
                return;
            }

            let otherTokens = new Set();
            let crossRowDuplicates = new Set();
            $('.imei-hidden-input').not(currentImeiTarget).each(function() {
                let val = $(this).val() || '';
                let rData = parseImeiInput(val);
                for (let rToken of rData.tokens) {
                    otherTokens.add(rToken);
                }
            });

            for (let token of tokens) {
                if (otherTokens.has(token)) {
                    crossRowDuplicates.add(token);
                }
            }

            if (crossRowDuplicates.size > 0) {
                $('#modalImeiError').removeClass('d-none').text("IMEIs already entered in other rows: " + Array.from(crossRowDuplicates).join(', '));
                $('#btnConfirmPurchaseImei').prop('disabled', true);
                return;
            }

            if (tokens.length > 0) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    $.ajax({
                        url: "{{ route('check-imei-duplicates') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            imeis: tokens
                        },
                        success: function(response) {
                            if (response.duplicates && response.duplicates.length > 0) {
                                $('#modalImeiError').removeClass('d-none').text("IMEIs currently active in stock: " + response.duplicates.join(', '));
                                $('#btnConfirmPurchaseImei').prop('disabled', true);
                            }
                        }
                    });
                }, 300);
            }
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
            validateImeis();
        });

        $(document).on('input', '#modalImeiTextarea', function() {
            let data = parseImeiInput($(this).val());
            $('#modalImeiCount').text(data.lines.length);
            validateImeis();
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
            $('#purchaseImeiModal').modal('hide');
        });

        // Robust Notification & Form Submission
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

        function validatePurchaseForm() {
            let supplierId = $("#supplier").val();
            let rowsCount = $("#table_body tr").length;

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
                let row = $(this).closest('tr');
                let m = parseFloat($(this).val()) || 0;
                let s = parseFloat(row.find('.sub_qty').val()) || 0;
                if (m > 0 || s > 0) {
                    hasValidQty = true;
                } else {
                    invalidQtyFound = true;
                }
            });

            if (!hasValidQty || invalidQtyFound) {
                safeNotify('warning', "{{ __('Invalid Quantity') }}", "{{ __('All items in the list must have a quantity greater than 0.') }}");
                return false;
            }

            // Ensure purchase_no is filled
            let pNo = $('.purchase_no').val();
            if (!pNo || pNo.trim() === '' || pNo === 'PUR0000X') {
                let dispText = $('.purchase_no_display').text().trim();
                if (dispText && dispText !== 'PUR0000X') {
                    $('.purchase_no').val(dispText);
                } else {
                    $('.purchase_no').val('PUR00001');
                }
            }

            return true;
        }

        $(document).on('click', '#btnPostPurchase, .btn-post-purchase', function(e) {
            e.preventDefault();
            if (validatePurchaseForm()) {
                let btn = $(this);
                btn.css({'pointer-events': 'none', 'opacity': '0.75'}).html('<i class="fa fa-spinner fa-spin mr-2"></i> {{ __("Posting Purchase...") }}');
                
                let form = document.getElementById('purchaseForm');
                if (form) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            }
        });

        $('#purchaseForm').on('submit', function(e) {
            if (!validatePurchaseForm()) {
                e.preventDefault();
                return false;
            }
            $('#btnPostPurchase').css({'pointer-events': 'none', 'opacity': '0.75'}).html('<i class="fa fa-spinner fa-spin mr-2"></i> {{ __("Posting Purchase...") }}');
        });

        // ══════════════════════════════════════════════════════════════════════════
        // REQUISITION QUICK-IMPORT INTEGRATION
        // ══════════════════════════════════════════════════════════════════════════
        function importRequisitionProducts(requisitionIdOrNo) {
            if (!requisitionIdOrNo) {
                iziToast.warning({ title: "{{ __('Warning') }}", message: "{{ __('Please select or type a Requisition No.') }}", position: "topRight" });
                return;
            }

            let $btn = $('#btn_import_requisition');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

            let url = "{{ route('retail.requisitions.data', ':id') }}".replace(':id', encodeURIComponent(requisitionIdOrNo));

            $.get(url, function(res) {
                $btn.prop('disabled', false).html('<i class="feather icon-download mr-1"></i> {{ __("Import") }}');

                if (!res || !res.success || !res.requisition) {
                    iziToast.error({ title: "{{ __('Error') }}", message: res.message || "{{ __('Requisition not found.') }}", position: "topRight" });
                    return;
                }

                let req = res.requisition;

                // 1. Auto-select Supplier
                if (req.supplier_id) {
                    $('#supplier').val(req.supplier_id).trigger('change');
                }

                // 2. Set hidden requisition id and input box
                $('#loaded_requisition_id').val(req.id);
                $('#req_no_manual_input').val(req.requisition_no);

                // 3. Import each line item with its suggested reorder quantity
                if (req.items && req.items.length > 0) {
                    req.items.forEach(function(item) {
                        addProductRow(item.product_id, item.reorder_quantity);
                    });

                    iziToast.success({
                        title: "{{ __('Requisition Loaded!') }}",
                        message: `{{ __('Loaded :c items from :no (:s)') }}`.replace(':c', req.items.length).replace(':no', req.requisition_no).replace(':s', req.supplier_name),
                        position: "topRight",
                        timeout: 3000
                    });
                } else {
                    iziToast.warning({
                        title: "{{ __('Empty Requisition') }}",
                        message: "{{ __('This requisition has no line items.') }}",
                        position: "topRight"
                    });
                }
            }).fail(function(xhr) {
                $btn.prop('disabled', false).html('<i class="feather icon-download mr-1"></i> {{ __("Import") }}');
                let errMsg = xhr.responseJSON?.message || "{{ __('Failed to load requisition.') }}";
                iziToast.error({ title: "{{ __('Error') }}", message: errMsg, position: "topRight" });
            });
        }

        // When dropdown option selected
        $('#req_picker_select').on('change', function() {
            let selectedVal = $(this).val();
            let selectedNo = $(this).find('option:selected').data('reqno');
            if (selectedNo) {
                $('#req_no_manual_input').val(selectedNo);
            }
            if (selectedVal) {
                importRequisitionProducts(selectedVal);
            }
        });

        // When Import button clicked
        $('#btn_import_requisition').on('click', function() {
            let val = $('#req_no_manual_input').val().trim() || $('#req_picker_select').val();
            importRequisitionProducts(val);
        });

        // When Enter pressed on manual input
        $('#req_no_manual_input').on('keydown', function(e) {
            if (e.keyCode === 13) {
                e.preventDefault();
                let val = $(this).val().trim();
                if (val) {
                    importRequisitionProducts(val);
                }
            }
        });

        @if(isset($preloadRequisition))
            // Auto-load requisition passed via URL query
            setTimeout(function() {
                importRequisitionProducts("{{ $preloadRequisition->id }}");
            }, 600);
        @endif
    });
</script>
@endpush