@extends('backend.layouts.master')
@section('section-title', __('System Control'))
@section('page-title', __('Master System Control'))

@push('css')
<style>
/* =========================================================
   MASTER SYSTEM CONTROL HUB STYLES
   ========================================================= */
.master-hub-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-radius: 20px;
    padding: 24px 28px;
    color: #ffffff;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
}
.master-hub-header::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, transparent 70%);
    pointer-events: none;
}
.master-hub-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
    flex-shrink: 0;
}

/* Modern Tab Strip */
.master-tabs-wrap {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 12px;
}
.master-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 700;
    color: #64748b;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    transition: all 0.2s ease;
}
.master-tab-btn:hover {
    color: #0f172a;
    background: #f8fafc;
    border-color: #cbd5e1;
}
.master-tab-btn.is-active {
    background: #4f46e5;
    color: #ffffff !important;
    border-color: #4f46e5;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
}

/* Section Divider */
.master-group-title {
    font-size: 14px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #475569;
    margin: 24px 0 12px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.master-group-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}

/* Feature Toggle Cards */
.feat-toggle-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 16px 18px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    height: 100%;
}
.feat-toggle-card:hover {
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
    border-color: #cbd5e1;
}
.feat-icon-box {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.feat-title {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
}
.feat-env-tag {
    display: inline-block;
    padding: 1px 6px;
    background: #f1f5f9;
    color: #64748b;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    font-family: monospace;
    margin-left: 6px;
}
.feat-desc {
    font-size: 12px;
    color: #64748b;
    line-height: 1.4;
    margin-bottom: 0;
}

/* iOS-style toggle switch */
.master-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
}
.master-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.master-slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #cbd5e1;
    transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 34px;
}
.master-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.master-switch input:checked + .master-slider {
    background-color: #10b981;
}
.master-switch input:checked + .master-slider:before {
    transform: translateX(20px);
}

/* Sticky Action Footer */
.master-save-bar {
    position: sticky;
    bottom: 20px;
    z-index: 30;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 14px 24px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 24px;
}
.master-btn-save {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    padding: 9px 24px;
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    transition: all 0.2s ease;
}
.master-btn-save:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
}

/* Dark Mode Overrides */
body.dark-theme .master-tabs-wrap {
    border-bottom-color: #334155;
}
body.dark-theme .master-tab-btn {
    background: #1e293b;
    border-color: #334155;
    color: #cbd5e1;
}
body.dark-theme .master-tab-btn:hover {
    background: #0f172a;
    color: #f8fafc;
}
body.dark-theme .master-group-title {
    color: #94a3b8;
}
body.dark-theme .master-group-title::after {
    background: #334155;
}
body.dark-theme .feat-toggle-card {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .feat-title {
    color: #f8fafc;
}
body.dark-theme .feat-env-tag {
    background: #0f172a;
    color: #94a3b8;
}
body.dark-theme .feat-desc {
    color: #94a3b8;
}
body.dark-theme .master-save-bar {
    background: #1e293b;
    border-color: #334155;
    color: #f8fafc;
}
</style>
@endpush

@section('content')
    <!-- 1. Master Hub Hero Header -->
    <div class="master-hub-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center">
            <div class="master-hub-icon-box mr-3">
                <i class="feather icon-cpu"></i>
            </div>
            <div>
                <h4 class="font-bold text-white mb-1" style="font-size: 1.3rem;">{{ __('Master System & Environment Control') }}</h4>
                <p class="text-slate-300 small mb-0">{{ __('Global runtime overrides, feature switches, and navigation module visibility') }}</p>
            </div>
        </div>
        <div class="badge badge-light px-3 py-2 text-dark font-weight-bold" style="border-radius: 10px; font-size: 13px;">
            <i class="feather icon-shield mr-1 text-primary"></i> {{ __('Super Admin Only') }}
        </div>
    </div>

    <!-- 2. Modern Tab Strip -->
    <div class="master-tabs-wrap">
        <button type="button" onclick="switchMasterTab('env')" id="tabBtn-env" class="master-tab-btn is-active">
            <i class="feather icon-toggle-right"></i>
            <span>{{ __('Feature Flags (.env)') }}</span>
        </button>
        <button type="button" onclick="switchMasterTab('sidebar')" id="tabBtn-sidebar" class="master-tab-btn">
            <i class="feather icon-sidebar"></i>
            <span>{{ __('Sidebar Modules Visibility') }}</span>
        </button>
    </div>

    <!-- 3. Tab Contents -->

    <!-- TAB 1: ENV TOGGLES -->
    <div id="masterTab-env" class="master-tab-content">
        <form method="POST" action="{{ route('super-admin.settings.env') }}">
            @csrf

            <!-- Group A: POS & Core Sales Engine -->
            <div class="master-group-title">
                <i class="feather icon-shopping-cart text-primary"></i>
                <span>{{ __('POS, Billing & Inventory Features') }}</span>
            </div>

            <div class="row g-3">
                {{-- APP_SC --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 mr-3">
                                <i class="feather icon-layers"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Variation Engine') }}
                                    <span class="feat-env-tag">APP_SC</span>
                                </div>
                                <p class="feat-desc">{{ __('Enable color, size, and product multi-attribute variation matrix.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_SC" value="yes" {{ env('APP_SC') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_IMEI --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 mr-3">
                                <i class="feather icon-hash"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('IMEI & Serial Tracker') }}
                                    <span class="feat-env-tag">APP_IMEI</span>
                                </div>
                                <p class="feat-desc">{{ __('Track individual product serials/IMEI across purchase, sale, and stock.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_IMEI" value="yes" {{ env('APP_IMEI') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_WARRANTY --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-amber-50 dark:bg-amber-950/50 text-amber-600 mr-3">
                                <i class="feather icon-shield"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Warranty Claims') }}
                                    <span class="feat-env-tag">APP_WARRANTY</span>
                                </div>
                                <p class="feat-desc">{{ __('Manage product warranty periods, customer claims, and tracking.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_WARRANTY" value="yes" {{ env('APP_WARRANTY') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_VAT --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-blue-50 dark:bg-blue-950/50 text-blue-600 mr-3">
                                <i class="feather icon-percent"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('VAT / Tax Calculation') }}
                                    <span class="feat-env-tag">APP_VAT</span>
                                </div>
                                <p class="feat-desc">{{ __('Enable VAT/Tax input fields on checkout POS, sales, and purchase orders.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_VAT" value="yes" {{ is_vat_enabled() ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_ONLINE --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600 mr-3">
                                <i class="feather icon-globe"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Online Sales Channel') }}
                                    <span class="feat-env-tag">APP_ONLINE</span>
                                </div>
                                <p class="feat-desc">{{ __('E-commerce and courier channels synchronization and tracking.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_ONLINE" value="yes" {{ env('APP_ONLINE') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_INSTALLMENT --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-purple-50 dark:bg-purple-950/50 text-purple-600 mr-3">
                                <i class="feather icon-clock"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('POS Installment System') }}
                                    <span class="feat-env-tag">APP_INSTALLMENT</span>
                                </div>
                                <p class="feat-desc">{{ __('Enable installment sale checkout, EMI registers, and daily collection reports.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_INSTALLMENT" value="yes" {{ env('APP_INSTALLMENT') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_LOYALTY --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-rose-50 dark:bg-rose-950/50 text-rose-600 mr-3">
                                <i class="feather icon-award"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Loyalty Points Rewards') }}
                                    <span class="feat-env-tag">APP_LOYALTY</span>
                                </div>
                                <p class="feat-desc">{{ __('Customer loyalty points accumulation and checkout redemption.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_LOYALTY" value="yes" {{ env('APP_LOYALTY') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- SHOW_COST_RATE_IN_POS --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-teal-50 dark:bg-teal-950/50 text-teal-600 mr-3">
                                <i class="feather icon-eye"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Show Cost Price in POS') }}
                                    <span class="feat-env-tag">SHOW_COST_RATE_IN_POS</span>
                                </div>
                                <p class="feat-desc">{{ __('Show product purchase cost alongside selling price in POS screen.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="SHOW_COST_RATE_IN_POS" value="yes" {{ env('SHOW_COST_RATE_IN_POS') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Group B: Receipts, Printing & Scanner Engine -->
            <div class="master-group-title">
                <i class="feather icon-printer text-primary"></i>
                <span>{{ __('Receipts, Printing & Scanning') }}</span>
            </div>

            <div class="row g-3">
                {{-- APP_AUTO_PRINT --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-sky-50 dark:bg-sky-950/50 text-sky-600 mr-3">
                                <i class="feather icon-printer"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Auto Print Dialog') }}
                                    <span class="feat-env-tag">APP_AUTO_PRINT</span>
                                </div>
                                <p class="feat-desc">{{ __('Automatically open print prompt on invoice & receipt view.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_AUTO_PRINT" value="yes" {{ env('APP_AUTO_PRINT') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_MOBILE_SCANNER --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 mr-3">
                                <i class="feather icon-camera"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Mobile Camera Barcode Scanner') }}
                                    <span class="feat-env-tag">APP_MOBILE_SCANNER</span>
                                </div>
                                <p class="feat-desc">{{ __('Scan product barcodes using smartphone camera in POS screen.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_MOBILE_SCANNER" value="yes" {{ env('APP_MOBILE_SCANNER') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_QR_CODE --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-slate-50 dark:bg-slate-800 text-slate-600 mr-3">
                                <i class="feather icon-grid"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Invoice QR Code') }}
                                    <span class="feat-env-tag">APP_QR_CODE</span>
                                </div>
                                <p class="feat-desc">{{ __('Render dynamic QR code on all printed invoices and receipts.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_QR_CODE" value="yes" {{ env('APP_QR_CODE', 'yes') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_ZATCA --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 mr-3">
                                <i class="feather icon-check-square"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Saudi ZATCA Phase-1 QR') }}
                                    <span class="feat-env-tag">APP_ZATCA</span>
                                </div>
                                <p class="feat-desc">{{ __('Generate Saudi Arabia ZATCA compliant TLV Base64 QR code.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_ZATCA" value="yes" {{ env('APP_ZATCA') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Group C: Customer, Branch & Other Options -->
            <div class="master-group-title">
                <i class="feather icon-users text-primary"></i>
                <span>{{ __('Customer, Branch & System Workflows') }}</span>
            </div>

            <div class="row g-3">
                {{-- APP_CUSTOMER_PHONE_ONLY --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-violet-50 dark:bg-violet-950/50 text-violet-600 mr-3">
                                <i class="feather icon-phone"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Quick Phone-Only Customer') }}
                                    <span class="feat-env-tag">APP_CUSTOMER_PHONE_ONLY</span>
                                </div>
                                <p class="feat-desc">{{ __('Allow customer creation with only a phone number (Name/Address optional).') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_CUSTOMER_PHONE_ONLY" value="yes" {{ env('APP_CUSTOMER_PHONE_ONLY') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_BRANCH_SWITCH --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-orange-50 dark:bg-orange-950/50 text-orange-600 mr-3">
                                <i class="feather icon-repeat"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Top Branch Switcher') }}
                                    <span class="feat-env-tag">APP_BRANCH_SWITCH</span>
                                </div>
                                <p class="feat-desc">{{ __('Allow staff to switch active branch context from top navbar.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_BRANCH_SWITCH" value="yes" {{ env('APP_BRANCH_SWITCH', 'yes') != 'no' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_DISCOUNT_GROUP --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-pink-50 dark:bg-pink-950/50 text-pink-600 mr-3">
                                <i class="feather icon-tag"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Customer Discount Groups') }}
                                    <span class="feat-env-tag">APP_DISCOUNT_GROUP</span>
                                </div>
                                <p class="feat-desc">{{ __('Auto-tier discounts linked to customer group memberships.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_DISCOUNT_GROUP" value="yes" {{ env('APP_DISCOUNT_GROUP') == 'yes' ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>

                {{-- APP_RACK --}}
                <div class="col-12 col-md-6 mb-3">
                    <div class="feat-toggle-card">
                        <div class="d-flex align-items-start">
                            <div class="feat-icon-box bg-slate-50 dark:bg-slate-800 text-slate-600 mr-3">
                                <i class="feather icon-server"></i>
                            </div>
                            <div>
                                <div class="feat-title">
                                    {{ __('Rack & Warehouse Bins') }}
                                    <span class="feat-env-tag">APP_RACK</span>
                                </div>
                                <p class="feat-desc">{{ __('Multi-rack organization and stock bin location management.') }}</p>
                            </div>
                        </div>
                        <label class="master-switch">
                            <input type="checkbox" name="APP_RACK" value="yes" {{ is_rack_enabled() ? 'checked' : '' }}>
                            <span class="master-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Sticky Save Footer -->
            <div class="master-save-bar">
                <div class="d-flex align-items-center gap-2">
                    <i class="feather icon-info text-primary"></i>
                    <span class="text-muted small">{{ __('Saved environment parameters are safely persisted to the runtime configuration.') }}</span>
                </div>
                <button type="submit" class="master-btn-save">
                    <i class="feather icon-save mr-1.5"></i> {{ __('Save Environment Flags') }}
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: SIDEBAR VISIBILITY CONTROL -->
    <div id="masterTab-sidebar" class="master-tab-content d-none">
        <form method="POST" action="{{ route('super-admin.settings.sidebar') }}">
            @csrf

            <div class="p-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h6 class="font-bold text-dark dark:text-white mb-0" style="font-size: 14.5px;">{{ __('Sidebar Navigation Visibility') }}</h6>
                    <small class="text-muted">{{ __('Checked modules below will be hidden from all staff sidebars') }}</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-light border" onclick="$('.sidebar-mod-check').prop('checked', true);">
                        {{ __('Hide All') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-light border" onclick="$('.sidebar-mod-check').prop('checked', false);">
                        {{ __('Show All') }}
                    </button>
                </div>
            </div>

            <div class="p-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h6 class="font-bold text-dark dark:text-white mb-0" style="font-size: 14.5px;">
                        <i class="feather icon-layout mr-1.5 text-primary"></i>{{ __('Sidebar Navigation Visibility') }}
                    </h6>
                    <small class="text-muted">{{ __('Checked modules below will be hidden from staff and user sidebars.') }}</small>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="input-group input-group-sm" style="width: 220px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white dark:bg-slate-800 border-right-0"><i class="feather icon-search text-muted"></i></span>
                        </div>
                        <input type="text" id="sidebarModuleSearch" class="form-control form-control-sm border-left-0" placeholder="{{ __('Search module...') }}" onkeyup="filterSidebarModules(this.value)">
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger font-weight-bold" onclick="$('.sidebar-mod-check').prop('checked', true); updateHiddenCount();">
                        <i class="feather icon-eye-off mr-1"></i>{{ __('Hide All') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" onclick="$('.sidebar-mod-check').prop('checked', false); updateHiddenCount();">
                        <i class="feather icon-eye mr-1"></i>{{ __('Show All') }}
                    </button>
                </div>
            </div>

            @php
                $categorizedModules = [
                    __('Main Navigation Modules (Core Suites)') => [
                        'purchase' => ['label' => __('Purchase'), 'icon' => 'feather icon-shopping-bag', 'desc' => __('Purchase orders, receives, requisitions, returns & payments')],
                        'sale_list' => ['label' => __('Sales'), 'icon' => 'feather icon-shopping-cart', 'desc' => __('Sales history, sale returns, quotations, pre-orders & metrics')],
                        'pos' => ['label' => __('POS'), 'icon' => 'feather icon-monitor', 'desc' => __('POS terminal checkout, cashier shifts, deals & coupons')],
                        'installment' => ['label' => __('EMI & Installments'), 'icon' => 'feather icon-calendar', 'desc' => __('Hire purchase / installment agreements, schedules & collections')],
                        'finance' => ['label' => __('Account'), 'icon' => 'feather icon-book-open', 'desc' => __('Chart of accounts, profit & loss, trial balance, balance sheet & ledgers')],
                        'product' => ['label' => __('Inventory'), 'icon' => 'feather icon-box', 'desc' => __('Product catalog, live stock, categories, brands & barcode generator')],
                        'payroll' => ['label' => __('Payroll'), 'icon' => 'feather icon-users', 'desc' => __('Employee directory, departments, attendance, leaves & salary sheets')],
                        'asset' => ['label' => __('Asset'), 'icon' => 'feather icon-package', 'desc' => __('Asset inventory, asset registration & business expenses')],
                        'service' => ['label' => __('Production'), 'icon' => 'feather icon-tool', 'desc' => __('Service catalog, service invoices, warranty & supplier claims')],
                        'crm' => ['label' => __('POST CRM'), 'icon' => 'feather icon-user-check', 'desc' => __('CRM analytics, leads pipeline, deals, loyalty & debt recovery')],
                        'rtm' => ['label' => __('RTM (EcomDrive 360)'), 'icon' => 'feather icon-globe', 'desc' => __('Multi-courier hub, fraud shield, call center & funnels')],
                        'report' => ['label' => __('Report'), 'icon' => 'feather icon-pie-chart', 'desc' => __('Summary, daily sales, stock balance, ledgers & receivables')]
                    ],
                    __('Financial, Banking & Accounting Submodules') => [
                        'bank_account' => ['label' => __('Bank Accounts'), 'icon' => 'feather icon-credit-card', 'desc' => __('Bank accounts list & ledger balance tracking')],
                        'deposit' => ['label' => __('Fund Deposit'), 'icon' => 'feather icon-plus-square', 'desc' => __('Direct fund deposit transactions')],
                        'bank_transfer' => ['label' => __('Fund Transfer'), 'icon' => 'feather icon-shuffle', 'desc' => __('Inter-bank and cash fund transfers')],
                        'withdraw' => ['label' => __('Fund Withdrawal'), 'icon' => 'feather icon-minus-square', 'desc' => __('Cash and bank withdrawal records')],
                        'payment' => ['label' => __('Purchase & Customer Payment'), 'icon' => 'feather icon-arrow-up-right', 'desc' => __('Supplier payments and customer collections')],
                        'transaction_history' => ['label' => __('Transaction History'), 'icon' => 'feather icon-activity', 'desc' => __('Unified chronological financial transaction logs')],
                        'expense' => ['label' => __('Business Expenses'), 'icon' => 'feather icon-file-minus', 'desc' => __('Operating expenses & category management')]
                    ],
                    __('Inventory, Warehouse & Stock Submodules') => [
                        'stock_report' => ['label' => __('Live Inventory'), 'icon' => 'feather icon-archive', 'desc' => __('Real-time branch inventory quantities & valuation')],
                        'category' => ['label' => __('Product Categories'), 'icon' => 'feather icon-tag', 'desc' => __('Categories and sub-categories catalog')],
                        'brand' => ['label' => __('Brands & Makers'), 'icon' => 'feather icon-award', 'desc' => __('Product manufacturers and brand catalog')],
                        'unit' => ['label' => __('Measurement Units'), 'icon' => 'feather icon-maximize-2', 'desc' => __('Units of measure (Pcs, Kg, Box, etc.)')],
                        'color' => ['label' => __('Color Variants'), 'icon' => 'feather icon-droplet', 'desc' => __('Product color variant attributes')],
                        'size' => ['label' => __('Size Variants'), 'icon' => 'feather icon-minimize', 'desc' => __('Product size and dimension attributes')],
                        'transfer' => ['label' => __('Branch Transfer'), 'icon' => 'feather icon-repeat', 'desc' => __('Inter-branch stock requisitions & transfers')],
                        'stock_audit' => ['label' => __('Physical Stock Audit'), 'icon' => 'feather icon-check-square', 'desc' => __('Physical inventory counts & verification audit')],
                        'stock_adjust' => ['label' => __('Stock Adjustments'), 'icon' => 'feather icon-sliders', 'desc' => __('Manual stock increment/decrement adjustments')],
                        'damage' => ['label' => __('Damage Records'), 'icon' => 'feather icon-trash-2', 'desc' => __('Damaged, expired & lost product records')],
                        'rack' => ['label' => __('Storage Racks'), 'icon' => 'feather icon-server', 'desc' => __('Warehouse shelf & rack location tracking')],
                        'ai_stock_auditor' => ['label' => __('AI Stock Auditor ✨'), 'icon' => 'feather icon-cpu', 'desc' => __('Automated AI inventory anomaly detection')]
                    ],
                    __('Sales, Commerce & Service Submodules') => [
                        'retail' => ['label' => __('Retail & Promotions'), 'icon' => 'feather icon-gift', 'desc' => __('Cashier shift tracking (X/Z), BOGO deals & coupons')],
                        'return' => ['label' => __('Sale & Purchase Return'), 'icon' => 'feather icon-corner-up-left', 'desc' => __('Customer sale returns and supplier purchase returns')],
                        'quotation' => ['label' => __('Quotations & Estimates'), 'icon' => 'feather icon-file-plus', 'desc' => __('Sales quotes and proforma estimates')],
                        'online_sale' => ['label' => __('E-Commerce Orders'), 'icon' => 'feather icon-globe', 'desc' => __('Online e-commerce orders & advance pre-orders')],
                        'sms' => ['label' => __('SMS Automation'), 'icon' => 'feather icon-message-circle', 'desc' => __('Automated customer SMS notifications & marketing')],
                        'warranty_management' => ['label' => __('Warranty Management'), 'icon' => 'feather icon-shield', 'desc' => __('Customer warranty cards & supplier claim management')]
                    ],
                    __('System & Administration Submodules') => [
                        'branch' => ['label' => __('Branch Outlets'), 'icon' => 'feather icon-home', 'desc' => __('Store branches, multi-outlet management & assignments')],
                        'user' => ['label' => __('Staff & User Access'), 'icon' => 'feather icon-user', 'desc' => __('Employee user accounts & login management')],
                        'roles_permission' => ['label' => __('Role & Permissions'), 'icon' => 'feather icon-shield', 'desc' => __('User roles, ACL permissions & security access')],
                        'activity_log' => ['label' => __('Audit & Activity Logs'), 'icon' => 'feather icon-list', 'desc' => __('System activity logs & audit tracking')],
                        'database_backup' => ['label' => __('Database Backups'), 'icon' => 'feather icon-download', 'desc' => __('SQL database export & manual backup generation')]
                    ]
                ];
            @endphp

            @foreach ($categorizedModules as $categoryTitle => $moduleList)
                <div class="sidebar-category-group mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-2.5 pb-1 border-bottom">
                        <span class="font-weight-bold text-uppercase text-primary" style="font-size: 12px; letter-spacing: 0.5px;">
                            <i class="feather icon-chevron-right mr-1"></i>{{ $categoryTitle }}
                        </span>
                        <span class="badge badge-light font-weight-bold px-2 py-1" style="font-size: 11px;">
                            {{ count($moduleList) }} {{ __('Modules') }}
                        </span>
                    </div>

                    <div class="row g-3">
                        @foreach ($moduleList as $key => $mod)
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3 module-item-card" data-title="{{ strtolower($mod['label'] . ' ' . $mod['desc']) }}">
                                <label class="feat-toggle-card cursor-pointer mb-0 h-100 d-flex flex-column justify-content-between p-3 rounded-xl border {{ in_array($key, $hiddenModules) ? 'border-danger bg-red-50/20' : 'border-slate-200 bg-white' }}" for="mod_{{ $key }}">
                                    <div>
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 d-flex align-items-center justify-content-center shadow-xs" style="font-size: 14px;">
                                                <i class="{{ $mod['icon'] }}"></i>
                                            </div>
                                            <input type="checkbox" name="hidden_modules[]" value="{{ $key }}" id="mod_{{ $key }}"
                                                class="sidebar-mod-check w-4 h-4 rounded text-danger"
                                                style="accent-color: #ef4444; width: 18px; height: 18px; cursor: pointer;"
                                                onchange="onModuleCheckChange(this)"
                                                {{ in_array($key, $hiddenModules) ? 'checked' : '' }}>
                                        </div>
                                        <div class="font-weight-bold text-dark dark:text-white" style="font-size: 13.5px; line-height: 1.3;">
                                            {{ $mod['label'] }}
                                        </div>
                                        <p class="text-muted mb-0 mt-1" style="font-size: 11.5px; line-height: 1.35;">
                                            {{ $mod['desc'] }}
                                        </p>
                                    </div>
                                    <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between">
                                        <span class="badge {{ in_array($key, $hiddenModules) ? 'badge-danger' : 'badge-success' }} status-badge" style="font-size: 9.5px; font-weight: 700;">
                                            {{ in_array($key, $hiddenModules) ? __('HIDDEN') : __('VISIBLE') }}
                                        </span>
                                        <code class="text-muted" style="font-size: 10px;">{{ $key }}</code>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Sticky Save Footer -->
            <div class="master-save-bar">
                <div class="d-flex align-items-center gap-2">
                    <i class="feather icon-info text-primary"></i>
                    <span class="text-muted small">{{ __('Sidebar modifications apply immediately across all branches and accounts.') }}</span>
                </div>
                <button type="submit" class="master-btn-save">
                    <i class="feather icon-save mr-1.5"></i> {{ __('Save Sidebar Configuration') }}
                </button>
            </div>
        </form>
    </div>
@endsection

@push('js')
<script>
    function switchMasterTab(tabKey) {
        $('.master-tab-content').addClass('d-none');
        $('#masterTab-' + tabKey).removeClass('d-none');

        $('.master-tab-btn').removeClass('is-active');
        $('#tabBtn-' + tabKey).addClass('is-active');
    }

    function filterSidebarModules(query) {
        query = (query || '').toLowerCase().trim();
        $('.module-item-card').each(function() {
            const text = $(this).attr('data-title') || '';
            if (!query || text.includes(query)) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });

        // Hide empty category groups if all cards in it are hidden
        $('.sidebar-category-group').each(function() {
            const visibleCards = $(this).find('.module-item-card:not(.d-none)').length;
            if (visibleCards === 0) {
                $(this).addClass('d-none');
            } else {
                $(this).removeClass('d-none');
            }
        });
    }

    function onModuleCheckChange(checkbox) {
        const isHidden = $(checkbox).is(':checked');
        const card = $(checkbox).closest('.feat-toggle-card');
        const badge = card.find('.status-badge');

        if (isHidden) {
            card.addClass('border-danger bg-red-50/20').removeClass('border-slate-200 bg-white');
            badge.addClass('badge-danger').removeClass('badge-success').text("{{ __('HIDDEN') }}");
        } else {
            card.removeClass('border-danger bg-red-50/20').addClass('border-slate-200 bg-white');
            badge.removeClass('badge-danger').addClass('badge-success').text("{{ __('VISIBLE') }}");
        }
    }

    function updateHiddenCount() {
        $('.sidebar-mod-check').each(function() {
            onModuleCheckChange(this);
        });
    }
</script>
@endpush
