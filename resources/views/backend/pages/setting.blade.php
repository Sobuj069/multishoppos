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

/* =========================================================
   INTERACTIVE SYSTEM CONFIGURATION CARDS (PRINT & INVOICING)
   ========================================================= */
.cfg-block {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    transition: all 0.2s ease;
}
.cfg-block:hover {
    border-color: #cbd5e1;
}
.cfg-block-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid #f1f5f9;
}
.cfg-block-title {
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 0;
}
.cfg-block-badge {
    font-size: 11px;
    font-weight: 700;
    color: #4f46e5;
    background: #eef2ff;
    padding: 3px 10px;
    border-radius: 20px;
}
.cfg-grid-2 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 12px;
}
.cfg-grid-3 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
}
.cfg-card {
    position: relative;
    border: 2px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 14px;
    padding: 16px;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    user-select: none;
}
.cfg-card:hover {
    border-color: #a5b4fc;
    background: #f1f5f9;
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(79, 70, 229, 0.08);
}
.cfg-card.is-active {
    border-color: #4f46e5;
    background: linear-gradient(180deg, #f5f3ff 0%, #ffffff 100%);
    box-shadow: 0 0 0 1px #4f46e5, 0 8px 20px rgba(79, 70, 229, 0.12);
}
.cfg-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 12px;
}
.cfg-card-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #e2e8f0;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    transition: all 0.2s ease;
}
.cfg-card.is-active .cfg-card-icon-box {
    background: #4f46e5;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
}
.cfg-radio-check {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    background: #ffffff;
}
.cfg-radio-check::after {
    content: '';
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: transparent;
    transition: all 0.2s ease;
}
.cfg-card.is-active .cfg-radio-check {
    border-color: #4f46e5;
    background: #4f46e5;
}
.cfg-card.is-active .cfg-radio-check::after {
    background: #ffffff;
}
.cfg-card-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 4px;
}
.cfg-card.is-active .cfg-card-title {
    color: #4338ca;
}
.cfg-card-desc {
    font-size: 11.5px;
    color: #64748b;
    line-height: 1.45;
    margin-bottom: 8px;
}
.cfg-card-tag {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 2px 7px;
    border-radius: 5px;
    background: #e2e8f0;
    color: #475569;
    width: fit-content;
}
.cfg-card.is-active .cfg-card-tag {
    background: #ede9fe;
    color: #6d28d9;
}

body.dark-theme .cfg-block {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .cfg-block-header {
    border-bottom-color: #334155;
}
body.dark-theme .cfg-block-title {
    color: #f8fafc;
}
body.dark-theme .cfg-card {
    background: #0f172a;
    border-color: #334155;
}
body.dark-theme .cfg-card:hover {
    background: #1e293b;
    border-color: #818cf8;
}
body.dark-theme .cfg-card.is-active {
    background: linear-gradient(180deg, #1e1b4b 0%, #0f172a 100%);
    border-color: #818cf8;
}
body.dark-theme .cfg-card-title {
    color: #f8fafc;
}
body.dark-theme .cfg-card.is-active .cfg-card-title {
    color: #a5b4fc;
}
body.dark-theme .cfg-card-desc {
    color: #94a3b8;
}
body.dark-theme .cfg-card-icon-box {
    background: #1e293b;
    color: #94a3b8;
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
            
            <!-- SECTION 1: PRINT FORMAT & THERMAL RECEIPT STYLE -->
            <div class="cfg-block">
                <div class="cfg-block-header">
                    <h6 class="cfg-block-title">
                        <i class="feather icon-file-text text-primary"></i>
                        {{ __('1. Invoice Print Format & Layout Template') }}
                    </h6>
                    <span class="cfg-block-badge">{{ __('Active Layout') }}</span>
                </div>
                <input type="hidden" name="types[]" value="inv_design">
                <input type="hidden" name="inv_design" id="input_inv_design" value="{{ get_setting('inv_design', 'pos') }}">
                <div class="cfg-options-group cfg-grid-3">
                    <!-- Option 1: POS Thermal -->
                    <div class="cfg-card {{ get_setting('inv_design') == 'pos' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_design', 'pos')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-smartphone"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('POS Thermal Receipt') }}</div>
                            <div class="cfg-card-desc">{{ __('Ultra-fast 80mm / 58mm continuous roll for retail POS counters.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Recommended for POS') }}</span>
                    </div>

                    <!-- Option 2: Standard A4 -->
                    <div class="cfg-card {{ get_setting('inv_design', 'a4') == 'a4' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_design', 'a4')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-file"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Standard A4 Full Page') }}</div>
                            <div class="cfg-card-desc">{{ __('Full commercial invoice layout with detailed itemization & warranty breakdown.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Corporate & Wholesale') }}</span>
                    </div>

                    <!-- Option 3: Standard A5 -->
                    <div class="cfg-card {{ get_setting('inv_design') == 'a5' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_design', 'a5')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-layers"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Compact A5 Half Page') }}</div>
                            <div class="cfg-card-desc">{{ __('Eco-friendly two-in-one memo slip format designed for modern shops.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Eco Half Sheet') }}</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: INVOICE HEADER BRANDING & LOGO -->
            <div class="cfg-block">
                <div class="cfg-block-header">
                    <h6 class="cfg-block-title">
                        <i class="feather icon-image text-primary"></i>
                        {{ __('2. Invoice Header Branding Style') }}
                    </h6>
                    <span class="cfg-block-badge">{{ __('Header Visuals') }}</span>
                </div>
                <input type="hidden" name="types[]" value="inv_logo">
                <input type="hidden" name="inv_logo" id="input_inv_logo" value="{{ get_setting('inv_logo', 'both') }}">
                <div class="cfg-options-group cfg-grid-3">
                    <!-- Option 1: Both -->
                    <div class="cfg-card {{ get_setting('inv_logo') == 'both' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'both')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-layout"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Both Logo + Store Title') }}</div>
                            <div class="cfg-card-desc">{{ __('Displays your official brand logo alongside the stylized business name header.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Most Popular') }}</span>
                    </div>

                    <!-- Option 2: Logo Only -->
                    <div class="cfg-card {{ get_setting('inv_logo') == 'logo' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'logo')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-shield"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Company Logo Only') }}</div>
                            <div class="cfg-card-desc">{{ __('Clean graphic-only header highlighting your high-resolution company badge.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Graphic Badge') }}</span>
                    </div>

                    <!-- Option 3: Name Only -->
                    <div class="cfg-card {{ get_setting('inv_logo') == 'name' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_logo', 'name')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-type"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Store Name Only') }}</div>
                            <div class="cfg-card-desc">{{ __('Simple text header without graphic logo, optimal for speedy thermal printing.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Minimal Text') }}</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: BARCODE SHEET STYLE -->
            <div class="cfg-block">
                <div class="cfg-block-header">
                    <h6 class="cfg-block-title">
                        <i class="feather icon-code text-primary"></i>
                        {{ __('3. Product Barcode & Label Sheet Format') }}
                    </h6>
                    <span class="cfg-block-badge">{{ __('Label Printing') }}</span>
                </div>
                <input type="hidden" name="types[]" value="pro_barcode">
                <input type="hidden" name="pro_barcode" id="input_pro_barcode" value="{{ get_setting('pro_barcode', 'single') }}">
                <div class="cfg-options-group cfg-grid-2">
                    <!-- Option 1: Single Roll -->
                    <div class="cfg-card {{ get_setting('pro_barcode', 'single') == 'single' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'pro_barcode', 'single')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-disc"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Single Thermal Sticker Roll') }}</div>
                            <div class="cfg-card-desc">{{ __('Continuous direct thermal rolls (38x25mm, 50x30mm) for barcode label printers.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Direct Thermal Roll') }}</span>
                    </div>

                    <!-- Option 2: A4 Multi-Sheet -->
                    <div class="cfg-card {{ get_setting('pro_barcode') == 'a4' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'pro_barcode', 'a4')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-grid"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('A4 Multi-Sticker Sheet Grid') }}</div>
                            <div class="cfg-card-desc">{{ __('Multi-column sticker sheet for regular office laser and inkjet printers.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Office Laser / Inkjet') }}</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: INVENTORY STOCK SOURCE ARCHITECTURE -->
            <div class="cfg-block">
                <div class="cfg-block-header">
                    <h6 class="cfg-block-title">
                        <i class="feather icon-box text-primary"></i>
                        {{ __('4. Multi-Branch Inventory Stock Architecture') }}
                    </h6>
                    <span class="cfg-block-badge">{{ __('Inventory Logic') }}</span>
                </div>
                <input type="hidden" name="types[]" value="inv_details">
                <input type="hidden" name="inv_details" id="input_inv_details" value="{{ get_setting('inv_details', 'single') }}">
                <div class="cfg-options-group cfg-grid-2">
                    <!-- Option 1: Central Single -->
                    <div class="cfg-card {{ get_setting('inv_details', 'single') == 'single' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_details', 'single')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-globe"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Unified Central Warehouse Stock') }}</div>
                            <div class="cfg-card-desc">{{ __('All sales registers and terminal counters deduct from a single central master inventory pool.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Centralized Operations') }}</span>
                    </div>

                    <!-- Option 2: Branch Isolated -->
                    <div class="cfg-card {{ get_setting('inv_details') == 'branch' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_details', 'branch')">
                        <div class="cfg-card-top">
                            <div class="cfg-card-icon-box">
                                <i class="feather icon-git-branch"></i>
                            </div>
                            <div class="cfg-radio-check"></div>
                        </div>
                        <div>
                            <div class="cfg-card-title">{{ __('Branch-Wise Isolated Stock') }}</div>
                            <div class="cfg-card-desc">{{ __('Each outlet branch manages its own dedicated stock quantities with transfer requisition requirements.') }}</div>
                        </div>
                        <span class="cfg-card-tag">{{ __('Independent Outlets') }}</span>
                    </div>
                </div>
            </div>

            <!-- SECTION 5 & 6: TAX & QR CODE DUAL CARDS -->
            <div class="row">
                <!-- VAT / Tax Card -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="cfg-block h-100 mb-0">
                        <div class="cfg-block-header">
                            <h6 class="cfg-block-title">
                                <i class="feather icon-percent text-primary"></i>
                                {{ __('5. Fiscal VAT / Tax Calculation') }}
                            </h6>
                        </div>
                        <input type="hidden" name="types[]" value="vat_include">
                        <input type="hidden" name="vat_include" id="input_vat_include" value="{{ is_vat_enabled() ? 'yes' : 'no' }}">
                        <div class="cfg-options-group cfg-grid-2">
                            <div class="cfg-card {{ !is_vat_enabled() ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'vat_include', 'no')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-slash"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Hide / Exclude VAT') }}</div>
                                    <div class="cfg-card-desc">{{ __('Clean prices without fiscal tax.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Standard Retail') }}</span>
                            </div>
                            <div class="cfg-card {{ is_vat_enabled() ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'vat_include', 'yes')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-check-circle"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Show / Apply VAT') }}</div>
                                    <div class="cfg-card-desc">{{ __('Itemized fiscal tax breakdown.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Tax Compliant') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QR Code Card -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="cfg-block h-100 mb-0">
                        <div class="cfg-block-header">
                            <h6 class="cfg-block-title">
                                <i class="feather icon-maximize text-primary"></i>
                                {{ __('6. Public QR Code E-Receipt') }}
                            </h6>
                        </div>
                        <input type="hidden" name="types[]" value="inv_qr_code">
                        <input type="hidden" name="inv_qr_code" id="input_inv_qr_code" value="{{ get_setting('inv_qr_code', 'yes') }}">
                        <div class="cfg-options-group cfg-grid-2">
                            <div class="cfg-card {{ get_setting('inv_qr_code', 'yes') == 'yes' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_qr_code', 'yes')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-check"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Print QR Code') }}</div>
                                    <div class="cfg-card-desc">{{ __('Customers can scan to verify receipt online.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Smart POS Feature') }}</span>
                            </div>
                            <div class="cfg-card {{ get_setting('inv_qr_code', 'yes') == 'no' ? 'is-active' : '' }}" onclick="selectConfigCard(this, 'inv_qr_code', 'no')">
                                <div class="cfg-card-top">
                                    <div class="cfg-card-icon-box">
                                        <i class="feather icon-x-circle"></i>
                                    </div>
                                    <div class="cfg-radio-check"></div>
                                </div>
                                <div>
                                    <div class="cfg-card-title">{{ __('Hide QR Code') }}</div>
                                    <div class="cfg-card-desc">{{ __('Disables digital verification QR.') }}</div>
                                </div>
                                <span class="cfg-card-tag">{{ __('Minimal Print') }}</span>
                            </div>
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

    function selectConfigCard(cardElement, inputName, val) {
        const parent = cardElement.closest('.cfg-options-group');
        if (parent) {
            parent.querySelectorAll('.cfg-card').forEach(c => c.classList.remove('is-active'));
            cardElement.classList.add('is-active');
        }
        const targetInput = document.getElementById('input_' + inputName);
        if (targetInput) {
            targetInput.value = val;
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
