@extends('backend.layouts.master')
@section('section-title', __('System Settings'))
@section('page-title', __('General Settings'))

@push('css')
<style>
/* =========================================================
   MODERN GENERAL SETTINGS HUB STYLES
   ========================================================= */
.gen-settings-header {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    border-radius: 20px;
    padding: 24px 28px;
    color: #ffffff;
    margin-bottom: 24px;
    box-shadow: 0 10px 30px rgba(79, 70, 229, 0.2);
    position: relative;
    overflow: hidden;
}
.gen-settings-header::after {
    content: '';
    position: absolute;
    top: -40px;
    right: -40px;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
    pointer-events: none;
}
.gen-header-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    flex-shrink: 0;
}

/* Tab Navigation */
.gen-tabs-wrap {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 12px;
    flex-wrap: wrap;
}
.gen-tab-btn {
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
.gen-tab-btn:hover {
    color: #0f172a;
    background: #f8fafc;
    border-color: #cbd5e1;
}
.gen-tab-btn.is-active {
    background: #4f46e5;
    color: #ffffff !important;
    border-color: #4f46e5;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
}

/* Bento Card Sections */
.gen-bento-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    overflow: hidden;
    margin-bottom: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
}
.gen-bento-header {
    padding: 16px 22px;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.gen-bento-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0;
}
.gen-bento-body {
    padding: 22px;
}

/* Modern Asset Uploaders */
.asset-upload-card {
    background: #f8fafc;
    border: 1.5px dashed #cbd5e1;
    border-radius: 16px;
    padding: 18px;
    text-align: center;
    transition: all 0.2s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
}
.asset-upload-card:hover {
    background: #f1f5f9;
    border-color: #6366f1;
}
.asset-preview-box {
    width: 100%;
    height: 90px;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 12px;
    padding: 8px;
}
.asset-preview-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.asset-preview-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 12px;
    padding: 4px;
}
.asset-preview-icon img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.asset-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 2px;
}
.asset-hint {
    font-size: 11px;
    color: #64748b;
    margin-bottom: 12px;
}
.asset-btn-upload {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: #ffffff;
    color: #4f46e5;
    border: 1px solid #c7d2fe;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}
.asset-btn-upload:hover {
    background: #4f46e5;
    color: #ffffff;
    border-color: #4f46e5;
}

/* Modern Input Styling */
.gen-form-label {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    margin-bottom: 6px;
    display: block;
}
.gen-input-wrap {
    position: relative;
}
.gen-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
}
.gen-input-icon-textarea {
    position: absolute;
    left: 14px;
    top: 14px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
}
.gen-form-control {
    border-radius: 12px !important;
    border: 1.5px solid #cbd5e1 !important;
    padding: 10px 14px 10px 38px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    background: #f8fafc !important;
    transition: all 0.2s ease !important;
    width: 100%;
}
.gen-form-control:focus {
    background: #ffffff !important;
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12) !important;
    outline: none;
}
.gen-form-select {
    border-radius: 12px !important;
    border: 1.5px solid #cbd5e1 !important;
    padding: 10px 14px !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    background: #f8fafc !important;
    transition: all 0.2s ease !important;
    width: 100%;
}
.gen-form-select:focus {
    background: #ffffff !important;
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12) !important;
    outline: none;
}

/* Sticky Bottom Save Bar */
.gen-save-bar {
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
}
.gen-btn-save {
    background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    padding: 10px 26px;
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    transition: all 0.2s ease;
    cursor: pointer;
}
.gen-btn-save:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(79, 70, 229, 0.4);
}

/* Dark Mode Overrides */
body.dark-theme .gen-tabs-wrap {
    border-bottom-color: #334155;
}
body.dark-theme .gen-tab-btn {
    background: #1e293b;
    border-color: #334155;
    color: #cbd5e1;
}
body.dark-theme .gen-tab-btn:hover {
    background: #0f172a;
    color: #f8fafc;
}
body.dark-theme .gen-bento-card {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .gen-bento-header {
    background: #0f172a;
    border-bottom-color: #334155;
}
body.dark-theme .gen-bento-title {
    color: #f8fafc;
}
body.dark-theme .asset-upload-card {
    background: #0f172a;
    border-color: #334155;
}
body.dark-theme .asset-preview-box,
body.dark-theme .asset-preview-icon {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .asset-title {
    color: #f8fafc;
}
body.dark-theme .asset-btn-upload {
    background: #1e293b;
    border-color: #4338ca;
    color: #c7d2fe;
}
body.dark-theme .gen-form-label {
    color: #94a3b8;
}
body.dark-theme .gen-form-control,
body.dark-theme .gen-form-select {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}
body.dark-theme .gen-save-bar {
    background: #1e293b;
    border-color: #334155;
    color: #f8fafc;
}
</style>
@endpush

@section('content')
    <!-- 1. Header Banner -->
    <div class="gen-settings-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center">
            <div class="gen-header-icon-box mr-3">
                <i class="feather icon-settings"></i>
            </div>
            <div>
                <h4 class="font-bold text-white mb-1" style="font-size: 1.3rem;">{{ __('Company & General Settings') }}</h4>
                <p class="text-white-50 small mb-0">{{ __('Manage company branding, receipts, print configurations, and third-party APIs') }}</p>
            </div>
        </div>
        <span class="badge badge-light px-3 py-2 text-dark font-weight-bold" style="border-radius: 10px; font-size: 13px;">
            <i class="feather icon-home mr-1 text-primary"></i> {{ get_setting('com_name') ?: 'Store Configuration' }}
        </span>
    </div>

    <!-- 2. Modern Tab Navigation Strip -->
    <div class="gen-tabs-wrap">
        <button type="button" onclick="switchSettingTab('branding')" id="tabBtn-branding" class="gen-tab-btn is-active">
            <i class="feather icon-image"></i>
            <span>{{ __('Company & Branding') }}</span>
        </button>
        <button type="button" onclick="switchSettingTab('operational')" id="tabBtn-operational" class="gen-tab-btn">
            <i class="feather icon-printer"></i>
            <span>{{ __('Print & Invoicing Defaults') }}</span>
        </button>
        @if(env('APP_COURIER_FRAUD_CHECK') == 'yes' && auth()->check() && auth()->user()->isSuperAdmin())
            <button type="button" onclick="switchSettingTab('courier')" id="tabBtn-courier" class="gen-tab-btn">
                <i class="feather icon-truck"></i>
                <span>{{ __('Courier & Fraud APIs') }}</span>
            </button>
        @endif
    </div>

    <!-- 3. Form Content -->
    <form method="POST" action="{{ route('setting.update') }}" enctype="multipart/form-data" id="mainSettingForm">
        @csrf

        <!-- TAB 1: COMPANY & BRANDING -->
        <div id="settingTab-branding" class="setting-tab-section">
            <!-- Brand Assets Bento Card -->
            <div class="gen-bento-card">
                <div class="gen-bento-header">
                    <div class="d-flex align-items-center">
                        <div class="w-7 h-7 rounded bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 d-inline-flex align-items-center justify-content-center mr-2" style="font-size: 13px;">
                            <i class="feather icon-aperture"></i>
                        </div>
                        <h6 class="gen-bento-title">{{ __('Branding Assets & Logo') }}</h6>
                    </div>
                    <span class="text-muted small">{{ __('Visible on header, printouts & login page') }}</span>
                </div>
                <div class="gen-bento-body">
                    <div class="row g-3">
                        <!-- Favicon -->
                        <div class="col-12 col-md-4 mb-3 mb-md-0">
                            <div class="asset-upload-card">
                                <div class="asset-preview-icon">
                                    <img id="image_icon" src="{{ !empty(get_setting('system_icon')) ? url('uploads/logo/' . get_setting('system_icon')) : url('backend/images/favicon.png') }}" alt="Favicon">
                                </div>
                                <div class="asset-title">{{ __('Favicon Icon') }}</div>
                                <div class="asset-hint">{{ __('32×32 PNG or ICO') }}</div>
                                <label class="asset-btn-upload mb-0">
                                    <i class="feather icon-upload"></i> {{ __('Change Favicon') }}
                                    <input type="file" name="system_icon" style="display:none" onchange="readURLIcon(this);">
                                </label>
                            </div>
                        </div>

                        <!-- System Logo -->
                        <div class="col-12 col-md-4 mb-3 mb-md-0">
                            <div class="asset-upload-card">
                                <div class="asset-preview-box">
                                    <img id="image_logo" src="{{ !empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : url('backend/images/no_images.png') }}" alt="System Logo">
                                </div>
                                <div class="asset-title">{{ __('Main System Logo') }}</div>
                                <div class="asset-hint">{{ __('Wide SVG or Transparent PNG') }}</div>
                                <label class="asset-btn-upload mb-0">
                                    <i class="feather icon-upload"></i> {{ __('Upload Logo') }}
                                    <input type="file" name="system_logo" style="display:none" onchange="readURLLogo(this);">
                                </label>
                            </div>
                        </div>

                        <!-- Login BG -->
                        <div class="col-12 col-md-4">
                            <div class="asset-upload-card">
                                <div class="asset-preview-box">
                                    <img id="image_login_bg" src="{{ (!empty(get_setting('login_bg')) && file_exists(public_path('uploads/logo/' . get_setting('login_bg')))) ? url('uploads/logo/' . get_setting('login_bg')) . '?v=' . time() : url('backend/images/pos_showcase_boutique.png') . '?v=' . time() }}" alt="Login Background">
                                </div>
                                <div class="asset-title">{{ __('Login Screen Wallpaper') }}</div>
                                <div class="asset-hint">{{ __('1920×1080 Full HD Recommended') }}</div>
                                <label class="asset-btn-upload mb-0">
                                    <i class="feather icon-upload"></i> {{ __('Change Background') }}
                                    <input type="file" name="login_bg" style="display:none" onchange="readURLLoginBg(this);">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Store Details Bento Card -->
            <div class="gen-bento-card">
                <div class="gen-bento-header">
                    <div class="d-flex align-items-center">
                        <div class="w-7 h-7 rounded bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 d-inline-flex align-items-center justify-content-center mr-2" style="font-size: 13px;">
                            <i class="feather icon-briefcase"></i>
                        </div>
                        <h6 class="gen-bento-title">{{ __('Company Identity & Contact') }}</h6>
                    </div>
                </div>
                <div class="gen-bento-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Company / Store Name *') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-home gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_name">
                                <input type="text" name="com_name" class="gen-form-control" value="{{ get_setting('com_name') }}" placeholder="{{ __('e.g. My Premium Shop') }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Official Email') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-mail gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_email">
                                <input type="email" name="com_email" class="gen-form-control" value="{{ get_setting('com_email') }}" placeholder="{{ __('contact@store.com') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Primary Contact Phone') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-phone gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_phone">
                                <input type="text" name="com_phone" class="gen-form-control" value="{{ get_setting('com_phone') }}" placeholder="{{ __('01721551970, 01575424059') }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Currency Symbol / Code') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-dollar-sign gen-input-icon"></i>
                                <input type="hidden" name="types[]" value="com_currency">
                                <input type="text" name="com_currency" class="gen-form-control" value="{{ get_setting('com_currency') }}" placeholder="{{ __('BDT, $, SAR, etc.') }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="gen-form-label">{{ __('Store Address & Footer Note') }}</label>
                            <div class="gen-input-wrap">
                                <i class="feather icon-map-pin gen-input-icon-textarea"></i>
                                <input type="hidden" name="types[]" value="com_address">
                                <textarea name="com_address" rows="3" class="gen-form-control" placeholder="{{ __('Street, City, State, Country') }}">{{ get_setting('com_address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: PRINT & INVOICING -->
        <div id="settingTab-operational" class="setting-tab-section d-none">
            <div class="gen-bento-card">
                <div class="gen-bento-header">
                    <div class="d-flex align-items-center">
                        <div class="w-7 h-7 rounded bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 d-inline-flex align-items-center justify-content-center mr-2" style="font-size: 13px;">
                            <i class="feather icon-printer"></i>
                        </div>
                        <h6 class="gen-bento-title">{{ __('Print, Thermal Receipts & Barcode Layout') }}</h6>
                    </div>
                </div>
                <div class="gen-bento-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Barcode Sheet Style') }}</label>
                            <input type="hidden" name="types[]" value="pro_barcode">
                            <select name="pro_barcode" class="gen-form-select">
                                <option value="a4" {{ get_setting('pro_barcode') == 'a4' ? 'selected' : '' }}>{{ __('A4 Sheet (Multi Barcode)') }}</option>
                                <option value="single" {{ get_setting('pro_barcode') == 'single' ? 'selected' : '' }}>{{ __('Single Thermal Roll') }}</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Invoice Header Branding') }}</label>
                            <input type="hidden" name="types[]" value="inv_logo">
                            <select name="inv_logo" class="gen-form-select">
                                <option value="name" {{ get_setting('inv_logo') == 'name' ? 'selected' : '' }}>{{ __('Store Name Only') }}</option>
                                <option value="logo" {{ get_setting('inv_logo') == 'logo' ? 'selected' : '' }}>{{ __('Company Logo Only') }}</option>
                                <option value="both" {{ get_setting('inv_logo') == 'both' ? 'selected' : '' }}>{{ __('Both (Logo + Name)') }}</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Invoice Print Format') }}</label>
                            <input type="hidden" name="types[]" value="inv_design">
                            <select name="inv_design" class="gen-form-select">
                                <option value="a4" {{ get_setting('inv_design') == 'a4' ? 'selected' : '' }}>{{ __('Standard A4 Full Page') }}</option>
                                <option value="a5" {{ get_setting('inv_design') == 'a5' ? 'selected' : '' }}>{{ __('Standard A5 Half Page') }}</option>
                                <option value="pos" {{ get_setting('inv_design') == 'pos' ? 'selected' : '' }}>{{ __('POS Thermal 80mm Receipt') }}</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Inventory Stock Source Mode') }}</label>
                            <input type="hidden" name="types[]" value="inv_details">
                            <select name="inv_details" class="gen-form-select">
                                <option value="single" {{ get_setting('inv_details') == 'single' ? 'selected' : '' }}>{{ __('Single Shop Central Inventory') }}</option>
                                <option value="branch" {{ get_setting('inv_details') == 'branch' ? 'selected' : '' }}>{{ __('Branch-Wise Isolated Stock') }}</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('VAT / Tax Status') }}</label>
                            <input type="hidden" name="types[]" value="vat_include">
                            <select name="vat_include" class="gen-form-select">
                                <option value="no" {{ !is_vat_enabled() ? 'selected' : '' }}>{{ __('Exclude / Disabled (Hide VAT)') }}</option>
                                <option value="yes" {{ is_vat_enabled() ? 'selected' : '' }}>{{ __('Include / Enabled (Show VAT)') }}</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="gen-form-label">{{ __('Invoice QR Code Print') }}</label>
                            <input type="hidden" name="types[]" value="inv_qr_code">
                            <select name="inv_qr_code" class="gen-form-select">
                                <option value="yes" {{ get_setting('inv_qr_code', 'yes') == 'yes' ? 'selected' : '' }}>{{ __('Show QR Code on Invoices') }}</option>
                                <option value="no" {{ get_setting('inv_qr_code', 'yes') == 'no' ? 'selected' : '' }}>{{ __('Hide QR Code on Invoices') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: COURIER & FRAUD APIS -->
        @if(env('APP_COURIER_FRAUD_CHECK') == 'yes' && auth()->check() && auth()->user()->isSuperAdmin())
            <div id="settingTab-courier" class="setting-tab-section d-none">
                <!-- Steadfast -->
                <div class="gen-bento-card">
                    <div class="gen-bento-header">
                        <div class="d-flex align-items-center">
                            <div class="w-7 h-7 rounded bg-emerald-50 text-emerald-600 d-inline-flex align-items-center justify-content-center mr-2">
                                <i class="feather icon-send"></i>
                            </div>
                            <h6 class="gen-bento-title">{{ __('Steadfast Courier API') }}</h6>
                        </div>
                    </div>
                    <div class="gen-bento-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Steadfast API Key') }}</label>
                                <input type="hidden" name="types[]" value="steadfast_api_key">
                                <input type="text" name="steadfast_api_key" class="gen-form-control" value="{{ get_setting('steadfast_api_key') ?: env('STEADFAST_API_KEY') }}" placeholder="{{ __('API Key') }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Steadfast Secret Key') }}</label>
                                <input type="hidden" name="types[]" value="steadfast_secret_key">
                                <input type="password" name="steadfast_secret_key" class="gen-form-control" value="{{ get_setting('steadfast_secret_key') ?: env('STEADFAST_SECRET_KEY') }}" placeholder="{{ __('Secret Key') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pathao -->
                <div class="gen-bento-card">
                    <div class="gen-bento-header">
                        <div class="d-flex align-items-center">
                            <div class="w-7 h-7 rounded bg-rose-50 text-rose-600 d-inline-flex align-items-center justify-content-center mr-2">
                                <i class="feather icon-navigation"></i>
                            </div>
                            <h6 class="gen-bento-title">{{ __('Pathao Courier API') }}</h6>
                        </div>
                    </div>
                    <div class="gen-bento-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Client ID') }}</label>
                                <input type="hidden" name="types[]" value="pathao_client_id">
                                <input type="text" name="pathao_client_id" class="gen-form-control" value="{{ get_setting('pathao_client_id') ?: (env('PATHAO_CLIENT_ID') ?: 'jnegkRrewZ') }}" placeholder="{{ __('Client ID') }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Client Secret') }}</label>
                                <input type="hidden" name="types[]" value="pathao_client_secret">
                                <input type="password" name="pathao_client_secret" class="gen-form-control" value="{{ get_setting('pathao_client_secret') ?: env('PATHAO_CLIENT_SECRET') }}" placeholder="{{ __('Client Secret') }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Registered Email / Phone') }}</label>
                                <input type="hidden" name="types[]" value="pathao_username">
                                <input type="text" name="pathao_username" class="gen-form-control" value="{{ get_setting('pathao_username') ?: env('PATHAO_USERNAME') }}" placeholder="{{ __('Account Email / Phone') }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Pathao Password') }}</label>
                                <input type="hidden" name="types[]" value="pathao_password">
                                <input type="password" name="pathao_password" class="gen-form-control" value="{{ get_setting('pathao_password') ?: env('PATHAO_PASSWORD') }}" placeholder="{{ __('Account Password') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fraud Checker -->
                <div class="gen-bento-card">
                    <div class="gen-bento-header">
                        <div class="d-flex align-items-center">
                            <div class="w-7 h-7 rounded bg-amber-50 text-amber-600 d-inline-flex align-items-center justify-content-center mr-2">
                                <i class="feather icon-shield"></i>
                            </div>
                            <h6 class="gen-bento-title">{{ __('Custom Courier Fraud Checker API') }}</h6>
                        </div>
                    </div>
                    <div class="gen-bento-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Fraud API Base URL') }}</label>
                                <input type="hidden" name="types[]" value="courier_fraud_api_url">
                                <input type="text" name="courier_fraud_api_url" class="gen-form-control" value="{{ get_setting('courier_fraud_api_url') }}" placeholder="{{ __('e.g. https://api.fraudchecker.xyz') }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="gen-form-label">{{ __('Fraud API Key') }}</label>
                                <input type="hidden" name="types[]" value="courier_fraud_api_key">
                                <input type="password" name="courier_fraud_api_key" class="gen-form-control" value="{{ get_setting('courier_fraud_api_key') }}" placeholder="{{ __('API Authorization Key') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Sticky Bottom Save Bar -->
        <div class="gen-save-bar">
            <div class="d-flex align-items-center gap-2">
                <i class="feather icon-check-circle text-primary"></i>
                <span class="text-muted small">{{ __('Settings will immediately take effect across invoices, POS, and printouts.') }}</span>
            </div>
            <button type="submit" class="gen-btn-save">
                <i class="feather icon-save mr-1.5"></i> {{ __('Save System Settings') }}
            </button>
        </div>
    </form>
@endsection

@push('js')
<script>
    function switchSettingTab(tabKey) {
        $('.setting-tab-section').addClass('d-none');
        $('#settingTab-' + tabKey).removeClass('d-none');

        $('.gen-tab-btn').removeClass('is-active');
        $('#tabBtn-' + tabKey).addClass('is-active');
    }

    function readURLIcon(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image_icon').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function readURLLogo(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image_logo').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function readURLLoginBg(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image_login_bg').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
