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

/* Section Header */
.master-group-title {
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #475569;
    margin: 20px 0 12px 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Feature Toggle Cards */
.feat-toggle-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 18px;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}
.feat-toggle-card:hover {
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
    border-color: #cbd5e1;
}
.feat-toggle-card.is-active-flag {
    border-color: #cbd5e1;
    background: #ffffff;
}
.feat-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.feat-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
}
.feat-env-tag {
    display: inline-block;
    padding: 2px 7px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 5px;
    font-size: 10.5px;
    font-weight: 700;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    border: 1px solid #e2e8f0;
}
.feat-desc {
    font-size: 12px;
    color: #64748b;
    line-height: 1.45;
    margin-bottom: 0;
}

/* iOS-style toggle switch */
.master-switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
    margin-bottom: 0;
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
    transition: .25s cubic-bezier(0.4, 0, 0.2, 1);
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
    transition: .25s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.25);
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
    cursor: pointer;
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
body.dark-theme .feat-toggle-card {
    background: #1e293b;
    border-color: #334155;
}
body.dark-theme .feat-title {
    color: #f8fafc;
}
body.dark-theme .feat-env-tag {
    background: #0f172a;
    border-color: #334155;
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

    <!-- 1.5 MASTER LIVE WEBSITE vs DIRECT LOGIN ONLY CONTROL CARD (SUPER ADMIN ONLY) -->
    @php
        $websiteOn = isset($isWebsiteEnabled) ? (bool)$isWebsiteEnabled : (bool)\App\Models\WebContent::getActive()->is_website_enabled;
    @endphp
    <div class="card border-0 mb-4 shadow-sm" style="border-radius: 18px; overflow: hidden; border: 2px solid {{ $websiteOn ? '#bbf7d0' : '#fecaca' }} !important; background: {{ $websiteOn ? 'linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%)' : 'linear-gradient(135deg, #fff5f5 0%, #ffffff 100%)' }};">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px;">
                <div class="d-flex align-items-start" style="gap: 16px;">
                    <div style="width: 52px; height: 52px; border-radius: 14px; background: {{ $websiteOn ? '#dcfce7' : '#fee2e2' }}; color: {{ $websiteOn ? '#16a34a' : '#dc2626' }}; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0; box-shadow: 0 4px 12px {{ $websiteOn ? 'rgba(22, 163, 74, 0.2)' : 'rgba(220, 38, 38, 0.2)' }};">
                        <i class="fas {{ $websiteOn ? 'fa-globe' : 'fa-lock' }}"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px; margin-bottom: 4px;">
                            <h5 class="font-weight-bold mb-0" style="color: #0f172a; font-size: 1.15rem;">
                                {{ __('Live Website vs Direct Login Only Mode') }}
                            </h5>
                            <span class="badge" style="font-size: 0.75rem; font-weight: 800; padding: 4px 12px; border-radius: 20px; {{ $websiteOn ? 'background: #16a34a; color: #fff;' : 'background: #dc2626; color: #fff;' }}">
                                {{ $websiteOn ? __('🌐 Live Website: ON') : __('🔒 Website OFF — Login Only Active') }}
                            </span>
                        </div>
                        <p class="text-muted mb-0" style="font-size: 0.88rem; max-width: 700px; line-height: 1.5;">
                            @if($websiteOn)
                                <strong>{{ __('বর্তমানে লাইভ ওয়েবসাইট চালু আছে।') }}</strong> {{ __('যেকোনো ভিজিটর হোম URL (/) ভিজিট করলে আপনার সম্পূর্ণ ডায়নামিক ওয়েবসাইট দেখতে পাবে। আপনি চাইলে এক ক্লিকে বন্ধ করে শুধু Login পেজ চালু করতে পারবেন।') }}
                            @else
                                <strong>{{ __('বর্তমানে ওয়েবসাইট বন্ধ আছে (Login Only Mode)।') }}</strong> {{ __('ভিজিটররা হোম URL (/) বা /website-এ গেলে সরাসরি Login পেজ দেখতে পাবে—কোনো ওয়েবসাইট দেখা যাবে না।') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                    <a href="{{ $websiteOn ? url('/') : url('/website?preview=1') }}" target="_blank" class="btn btn-outline-secondary font-weight-bold d-inline-flex align-items-center" style="gap: 8px; border-radius: 12px; padding: 11px 18px; text-decoration: none;">
                        <i class="fas fa-external-link-alt text-primary"></i>
                        <span>{{ $websiteOn ? __('Visit Website') : __('Preview Website') }}</span>
                    </a>
                    <a href="{{ route('webcontent.index') }}" class="btn btn-outline-primary font-weight-bold d-inline-flex align-items-center" style="gap: 8px; border-radius: 12px; padding: 11px 18px; text-decoration: none;">
                        <i class="feather icon-sliders"></i>
                        <span>{{ __('Edit Content') }}</span>
                    </a>
                    <form action="{{ route('super-admin.toggle-website') }}" method="POST" class="d-inline mb-0">
                        @csrf
                        <button type="submit" class="btn font-weight-bold d-inline-flex align-items-center" style="gap: 8px; border-radius: 12px; padding: 11px 22px; box-shadow: 0 4px 14px {{ $websiteOn ? 'rgba(220, 38, 38, 0.28)' : 'rgba(22, 163, 74, 0.28)' }}; {{ $websiteOn ? 'background: #dc2626; color: #fff; border: none;' : 'background: #16a34a; color: #fff; border: none;' }}">
                            <i class="fas {{ $websiteOn ? 'fa-power-off' : 'fa-globe' }}"></i>
                            <span>{{ $websiteOn ? __('Website OFF করুন (Login Only)') : __('Website ON করুন (Live)') }}</span>
                        </button>
                    </form>
                </div>
            </div>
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
        <button type="button" onclick="switchMasterTab('mobileapp')" id="tabBtn-mobileapp" class="master-tab-btn">
            <i class="fab fa-android text-success"></i>
            <span>{{ __('Mobile App & APK') }}</span>
        </button>
    </div>

    <!-- 3. Tab Contents -->

    <!-- TAB 1: ENV TOGGLES (Full 27 Flags Categorized) -->
    <div id="masterTab-env" class="master-tab-content">
        <form method="POST" action="{{ route('super-admin.settings.env') }}">
            @csrf

            <!-- Feature Flags Control Bar -->
            <div class="p-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h6 class="font-bold text-dark dark:text-white mb-0" style="font-size: 14.5px;">
                        <i class="feather icon-sliders mr-1.5 text-primary"></i>{{ __('Environment Feature Matrix') }}
                    </h6>
                    <small class="text-muted">{{ __('Toggle application capabilities, hardware integrations, and workflow engines.') }}</small>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="input-group input-group-sm" style="width: 240px;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white dark:bg-slate-800 border-right-0"><i class="feather icon-search text-muted"></i></span>
                        </div>
                        <input type="text" id="envFlagSearch" class="form-control form-control-sm border-left-0" placeholder="{{ __('Search feature flag...') }}" onkeyup="filterEnvFlags(this.value)">
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-success font-weight-bold" onclick="$('.env-flag-check').prop('checked', true); updateEnvFlagBadges();">
                        <i class="feather icon-check-circle mr-1"></i>{{ __('Enable All') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" onclick="$('.env-flag-check').prop('checked', false); updateEnvFlagBadges();">
                        <i class="feather icon-slash mr-1"></i>{{ __('Disable All') }}
                    </button>
                    <span id="envActiveCounterBadge" class="badge badge-primary px-2.5 py-1.5 font-weight-bold" style="font-size: 11.5px; border-radius: 8px;">
                        {{ __('Active: 0 / 27') }}
                    </span>
                </div>
            </div>

            @php
                $envFeatureGroups = [
                    __('POS, Billing & Inventory Features') => [
                        'APP_SC' => [
                            'title' => __('Variation Matrix Engine'),
                            'tag' => 'APP_SC',
                            'icon' => 'feather icon-layers',
                            'icon_bg' => 'bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600',
                            'desc' => __('Enable multi-attribute variations including color, size, capacity, and matrix combinations for products.'),
                            'checked' => (env('APP_SC') == 'yes')
                        ],
                        'APP_IMEI' => [
                            'title' => __('IMEI & Serial Tracker'),
                            'tag' => 'APP_IMEI',
                            'icon' => 'feather icon-hash',
                            'icon_bg' => 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600',
                            'desc' => __('Track individual unique serial numbers and IMEIs across purchases, sales, warranty, and inventory.'),
                            'checked' => (env('APP_IMEI') == 'yes')
                        ],
                        'APP_WARRANTY' => [
                            'title' => __('Warranty & Claims System'),
                            'tag' => 'APP_WARRANTY',
                            'icon' => 'feather icon-shield',
                            'icon_bg' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-600',
                            'desc' => __('Manage customer product warranties, warranty period validation, claims processing, and supplier RMA.'),
                            'checked' => (env('APP_WARRANTY') == 'yes')
                        ],
                        'APP_VAT' => [
                            'title' => __('VAT & Tax Calculations'),
                            'tag' => 'APP_VAT',
                            'icon' => 'feather icon-percent',
                            'icon_bg' => 'bg-blue-50 dark:bg-blue-950/50 text-blue-600',
                            'desc' => __('Enable VAT, GST, and tax input fields and calculation rules across POS, sales, and purchase workflows.'),
                            'checked' => (function_exists('is_vat_enabled') ? is_vat_enabled() : (env('APP_VAT') == 'yes'))
                        ],
                        'APP_ONLINE' => [
                            'title' => __('Online & E-Commerce Channel'),
                            'tag' => 'APP_ONLINE',
                            'icon' => 'feather icon-globe',
                            'icon_bg' => 'bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600',
                            'desc' => __('Manage multi-channel online sales orders, advance pre-orders, and courier shipping operations.'),
                            'checked' => (function_exists('is_online_enabled') ? is_online_enabled() : (env('APP_ONLINE') == 'yes'))
                        ],
                        'APP_INSTALLMENT' => [
                            'title' => __('POS Installment & EMI Suite'),
                            'tag' => 'APP_INSTALLMENT',
                            'icon' => 'feather icon-calendar',
                            'icon_bg' => 'bg-purple-50 dark:bg-purple-950/50 text-purple-600',
                            'desc' => __('Enable hire purchase agreements, EMI repayment schedules, down-payments, and installment registers.'),
                            'checked' => (env('APP_INSTALLMENT') == 'yes')
                        ],
                        'APP_LOYALTY' => [
                            'title' => __('Customer Loyalty Rewards'),
                            'tag' => 'APP_LOYALTY',
                            'icon' => 'feather icon-award',
                            'icon_bg' => 'bg-rose-50 dark:bg-rose-950/50 text-rose-600',
                            'desc' => __('Award points on customer purchases and allow point redemption as discounts at the POS checkout.'),
                            'checked' => (env('APP_LOYALTY') == 'yes')
                        ],
                        'SHOW_COST_RATE_IN_POS' => [
                            'title' => __('Show Purchase Cost in POS'),
                            'tag' => 'SHOW_COST_RATE_IN_POS',
                            'icon' => 'feather icon-eye',
                            'icon_bg' => 'bg-teal-50 dark:bg-teal-950/50 text-teal-600',
                            'desc' => __('Display product purchase cost rate alongside selling price in POS search and cart for margin visibility.'),
                            'checked' => (env('SHOW_COST_RATE_IN_POS') == 'yes')
                        ],
                        'APP_AUDITOR' => [
                            'title' => __('AI Stock Auditor ✨'),
                            'tag' => 'APP_AUDITOR',
                            'icon' => 'feather icon-cpu',
                            'icon_bg' => 'bg-violet-50 dark:bg-violet-950/50 text-violet-600',
                            'desc' => __('Automated artificial intelligence inventory audit to detect stock discrepancies and variance anomalies.'),
                            'checked' => (env('APP_AUDITOR') == 'yes')
                        ],
                        'APP_SUB_CATEGORY' => [
                            'title' => __('Product Sub-Categories'),
                            'tag' => 'APP_SUB_CATEGORY',
                            'icon' => 'feather icon-git-branch',
                            'icon_bg' => 'bg-sky-50 dark:bg-sky-950/50 text-sky-600',
                            'desc' => __('Enable hierarchical 2-tier sub-category grouping and classification under primary parent categories.'),
                            'checked' => (env('APP_SUB_CATEGORY') == 'yes')
                        ],
                        'APP_UNIT' => [
                            'title' => __('Measurement Units Module'),
                            'tag' => 'APP_UNIT',
                            'icon' => 'feather icon-maximize-2',
                            'icon_bg' => 'bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600',
                            'desc' => __('Manage custom product measurement units (e.g. Pcs, Kg, Box, Liter, Meter) across the catalog.'),
                            'checked' => (env('APP_UNIT') == 'yes')
                        ],
                        'APP_RACK' => [
                            'title' => __('Storage Racks & Stock Bins'),
                            'tag' => 'APP_RACK',
                            'icon' => 'feather icon-server',
                            'icon_bg' => 'bg-slate-50 dark:bg-slate-800 text-slate-600',
                            'desc' => __('Track warehouse shelf, aisle, and rack location coordinates for physical inventory storage.'),
                            'checked' => (function_exists('is_rack_enabled') ? is_rack_enabled() : (env('APP_RACK') == 'yes'))
                        ]
                    ],
                    __('Receipts, Printing & Scanning Engine') => [
                        'APP_AUTO_PRINT' => [
                            'title' => __('Auto Print Prompt'),
                            'tag' => 'APP_AUTO_PRINT',
                            'icon' => 'feather icon-printer',
                            'icon_bg' => 'bg-sky-50 dark:bg-sky-950/50 text-sky-600',
                            'desc' => __('Automatically invoke the browser print dialog immediately when opening receipt and invoice previews.'),
                            'checked' => (env('APP_AUTO_PRINT') == 'yes')
                        ],
                        'APP_MOBILE_SCANNER' => [
                            'title' => __('Mobile Camera Barcode Scanner'),
                            'tag' => 'APP_MOBILE_SCANNER',
                            'icon' => 'feather icon-camera',
                            'icon_bg' => 'bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600',
                            'desc' => __('Utilize integrated smartphone or web camera barcode & QR scanning directly in the POS checkout.'),
                            'checked' => (env('APP_MOBILE_SCANNER') == 'yes')
                        ],
                        'APP_WEIGHT_SCALE' => [
                            'title' => __('Digital Weighing Scale Integration ⚖️'),
                            'tag' => 'APP_WEIGHT_SCALE',
                            'icon' => 'feather icon-activity',
                            'icon_bg' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-600',
                            'desc' => __('Enable digital weighing scale barcode scanning (embedded weight in grams) for loose grocery items like potatoes, onions, meat, vegetables.'),
                            'checked' => (function_exists('is_weight_scale_enabled') ? is_weight_scale_enabled() : (env('APP_WEIGHT_SCALE') == 'yes'))
                        ],
                        'APP_QR_CODE' => [
                            'title' => __('Dynamic Invoice QR Code'),
                            'tag' => 'APP_QR_CODE',
                            'icon' => 'feather icon-grid',
                            'icon_bg' => 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600',
                            'desc' => __('Render dynamic scannable QR verification codes on all thermal receipts and A4 printed invoices.'),
                            'checked' => (function_exists('is_invoice_qr_enabled') ? is_invoice_qr_enabled() : (env('APP_QR_CODE', 'yes') == 'yes'))
                        ],
                        'APP_ZATCA' => [
                            'title' => __('Saudi ZATCA Phase-1 QR'),
                            'tag' => 'APP_ZATCA',
                            'icon' => 'feather icon-check-square',
                            'icon_bg' => 'bg-teal-50 dark:bg-teal-950/50 text-teal-600',
                            'desc' => __('Generate Saudi Arabia ZATCA tax authority compliant TLV Base64 QR code on all invoice prints.'),
                            'checked' => (env('APP_ZATCA') == 'yes')
                        ],
                        'APP_AUTOMOBILE' => [
                            'title' => __('Quotations & Estimates Engine'),
                            'tag' => 'APP_AUTOMOBILE',
                            'icon' => 'feather icon-file-text',
                            'icon_bg' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-600',
                            'desc' => __('Generate sales estimates, proforma price quotations, and vehicle repair worksheets.'),
                            'checked' => (env('APP_AUTOMOBILE') == 'yes')
                        ],
                        'APP_INVOICE_NOTE' => [
                            'title' => __('Custom Invoice Notes Engine'),
                            'tag' => 'APP_INVOICE_NOTE',
                            'icon' => 'feather icon-edit-3',
                            'icon_bg' => 'bg-blue-50 dark:bg-blue-950/50 text-blue-600',
                            'desc' => __('Attach custom internal remarks, public footer notes, and terms & conditions on customer invoices.'),
                            'checked' => (env('APP_INVOICE_NOTE') == 'yes')
                        ],
                        'APP_REF_INV' => [
                            'title' => __('Reference Invoice Tracking'),
                            'tag' => 'APP_REF_INV',
                            'icon' => 'feather icon-link',
                            'icon_bg' => 'bg-violet-50 dark:bg-violet-950/50 text-violet-600',
                            'desc' => __('Record manual external reference invoice numbers and supplier purchase order references.'),
                            'checked' => (env('APP_REF_INV') == 'yes')
                        ]
                    ],
                    __('Customer, Branch & System Workflows') => [
                        'APP_CUSTOMER_PHONE_ONLY' => [
                            'title' => __('Quick Phone-Only Customer'),
                            'tag' => 'APP_CUSTOMER_PHONE_ONLY',
                            'icon' => 'feather icon-phone',
                            'icon_bg' => 'bg-violet-50 dark:bg-violet-950/50 text-violet-600',
                            'desc' => __('Allow ultra-fast customer creation requiring only phone number (Name, Email & Address optional).'),
                            'checked' => (env('APP_CUSTOMER_PHONE_ONLY') == 'yes')
                        ],
                        'APP_BRANCH_SWITCH' => [
                            'title' => __('Navbar Branch Switcher'),
                            'tag' => 'APP_BRANCH_SWITCH',
                            'icon' => 'feather icon-repeat',
                            'icon_bg' => 'bg-orange-50 dark:bg-orange-950/50 text-orange-600',
                            'desc' => __('Allow authorized personnel to quickly switch active store/outlet branch from the top navigation bar.'),
                            'checked' => (env('APP_BRANCH_SWITCH', 'yes') != 'no')
                        ],
                        'APP_DISCOUNT_GROUP' => [
                            'title' => __('Customer Discount Groups'),
                            'tag' => 'APP_DISCOUNT_GROUP',
                            'icon' => 'feather icon-tag',
                            'icon_bg' => 'bg-pink-50 dark:bg-pink-950/50 text-pink-600',
                            'desc' => __('Automatically apply tiered percentage or flat discounts linked to customer group memberships.'),
                            'checked' => (env('APP_DISCOUNT_GROUP') == 'yes')
                        ],
                        'APP_COURIER_FRAUD_CHECK' => [
                            'title' => __('Courier Delivery Fraud Shield'),
                            'tag' => 'APP_COURIER_FRAUD_CHECK',
                            'icon' => 'feather icon-alert-triangle',
                            'icon_bg' => 'bg-rose-50 dark:bg-rose-950/50 text-rose-600',
                            'desc' => __('Perform real-time customer courier delivery success rate checks to prevent fake/fraudulent orders.'),
                            'checked' => (env('APP_COURIER_FRAUD_CHECK') == 'yes')
                        ],
                        'APP_SERVICE' => [
                            'title' => __('Production & Service Hub'),
                            'tag' => 'APP_SERVICE',
                            'icon' => 'feather icon-tool',
                            'icon_bg' => 'bg-cyan-50 dark:bg-cyan-950/50 text-cyan-600',
                            'desc' => __('Manage product repair services, service tickets, technician assignments, and service billing.'),
                            'checked' => (env('APP_SERVICE') == 'yes')
                        ],
                        'APP_POS_AUTO_FULL_VIEW' => [
                            'title' => __('POS Auto Fullscreen Mode'),
                            'tag' => 'APP_POS_AUTO_FULL_VIEW',
                            'icon' => 'feather icon-maximize',
                            'icon_bg' => 'bg-blue-50 dark:bg-blue-950/50 text-blue-600',
                            'desc' => __('Automatically maximize POS terminal window to full viewport width for an immersive counter view.'),
                            'checked' => (env('APP_POS_AUTO_FULL_VIEW') == 'yes')
                        ],
                        'APP_POS_DEFAULT_CATALOG' => [
                            'title' => __('POS Product Catalog Default View'),
                            'tag' => 'APP_POS_DEFAULT_CATALOG',
                            'icon' => 'feather icon-grid',
                            'icon_bg' => 'bg-amber-50 dark:bg-amber-950/50 text-amber-600',
                            'desc' => __('Show product catalog grid by default when POS loads. When OFF, POS opens in full-width cart mode and catalog only displays when toggled on via the catalog button.'),
                            'checked' => (function_exists('is_pos_default_catalog_enabled') ? is_pos_default_catalog_enabled() : (env('APP_POS_DEFAULT_CATALOG') == 'yes'))
                        ],
                        'HIDE_ADMIN_BRANCH' => [
                            'title' => __('Hide Admin Branch Selection'),
                            'tag' => 'HIDE_ADMIN_BRANCH',
                            'icon' => 'feather icon-slash',
                            'icon_bg' => 'bg-slate-50 dark:bg-slate-800 text-slate-600',
                            'desc' => __('Hide global branch selector dropdown from admin profiles, restricting them to their assigned branch.'),
                            'checked' => (env('HIDE_ADMIN_BRANCH') == 'yes')
                        ],
                        'HIDE_CUSTOMER_DATES' => [
                            'title' => __('Hide Customer Account Dates'),
                            'tag' => 'HIDE_CUSTOMER_DATES',
                            'icon' => 'feather icon-calendar',
                            'icon_bg' => 'bg-slate-50 dark:bg-slate-800 text-slate-600',
                            'desc' => __('Hide registration and created date timestamps across customer listings and reports.'),
                            'checked' => (env('HIDE_CUSTOMER_DATES') == 'yes')
                        ]
                    ]
                ];
            @endphp

            @foreach ($envFeatureGroups as $groupTitle => $flags)
                <div class="env-category-group mb-4">
                    <div class="master-group-title pb-1 border-bottom">
                        <span class="font-weight-bold text-uppercase text-primary" style="font-size: 12.5px; letter-spacing: 0.5px;">
                            <i class="feather icon-chevron-right mr-1"></i>{{ $groupTitle }}
                        </span>
                        <span class="badge badge-light font-weight-bold px-2 py-1" style="font-size: 11px;">
                            {{ count($flags) }} {{ __('Flags') }}
                        </span>
                    </div>

                    <div class="row g-3">
                        @foreach ($flags as $envKey => $flag)
                            <div class="col-12 col-md-6 col-lg-4 mb-3 env-item-card" data-title="{{ strtolower($flag['title'] . ' ' . $flag['tag'] . ' ' . $flag['desc']) }}">
                                <div class="feat-toggle-card h-100">
                                    <div>
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div class="feat-icon-box {{ $flag['icon_bg'] }}">
                                                <i class="{{ $flag['icon'] }}"></i>
                                            </div>
                                            <span class="feat-env-tag">{{ $flag['tag'] }}</span>
                                        </div>
                                        <div class="feat-title mb-1">
                                            {{ $flag['title'] }}
                                        </div>
                                        <p class="feat-desc">
                                            {{ $flag['desc'] }}
                                        </p>
                                    </div>
                                    <div class="mt-3 pt-2.5 border-top d-flex align-items-center justify-content-between">
                                        <span class="badge {{ $flag['checked'] ? 'badge-success' : 'badge-light text-muted' }} env-status-badge" style="font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 6px;">
                                            {{ $flag['checked'] ? __('ENABLED') : __('DISABLED') }}
                                        </span>
                                        <label class="master-switch">
                                            <input type="checkbox" name="{{ $envKey }}" value="yes" class="env-flag-check"
                                                {{ $flag['checked'] ? 'checked' : '' }}
                                                onchange="onEnvSwitchChange(this)">
                                            <span class="master-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Sticky Save Footer -->
            <div class="master-save-bar">
                <div class="d-flex align-items-center gap-2">
                    <i class="feather icon-info text-primary"></i>
                    <span class="text-muted small">{{ __('Saved environment parameters are safely persisted to the runtime configuration (.env).') }}</span>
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

            <!-- Sidebar Control Bar -->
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
                        'web_content' => ['label' => __('Website Content (Live Website CMS)'), 'icon' => 'feather icon-globe', 'desc' => __('Run & customize your full dynamic corporate & product showcase website')],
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

    <!-- TAB 3: MOBILE APP & APK MANAGEMENT -->
    <div id="masterTab-mobileapp" class="master-tab-content d-none">
        <div class="row">
            <!-- Left Column: APK Status & Direct Download -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm rounded-xl h-100" style="border: 1px solid #e2e8f0 !important;">
                    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="feat-icon-box bg-emerald-50 text-emerald-600" style="background: #ecfdf5; color: #059669;">
                                <i class="fab fa-android font-size-18"></i>
                            </div>
                            <div>
                                <h6 class="font-bold text-dark mb-0" style="font-size: 14.5px;">{{ __('Android Application Package (APK)') }}</h6>
                                <small class="text-muted">{{ __('MultiShop POS Mobile App Distribution') }}</small>
                            </div>
                        </div>
                        @if($hasApk)
                            <span class="badge badge-pill badge-success px-3 py-1 font-weight-bold" style="background: #10b981; font-size: 11px;">
                                <i class="fas fa-check-circle mr-1"></i> {{ __('Live & Available') }}
                            </span>
                        @else
                            <span class="badge badge-pill badge-warning px-3 py-1 font-weight-bold" style="background: #f59e0b; color: #fff; font-size: 11px;">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ __('Not Uploaded Yet') }}
                            </span>
                        @endif
                    </div>
                    <div class="card-body p-4">
                        <div class="p-3 rounded-lg mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted font-weight-semibold" style="font-size: 13px;">{{ __('Package Status') }}</span>
                                <span class="font-weight-bold {{ $hasApk ? 'text-success' : 'text-danger' }}" style="font-size: 13px;">
                                    {{ $hasApk ? __('Ready for Download') : __('No APK File Found') }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted font-weight-semibold" style="font-size: 13px;">{{ __('App Version') }}</span>
                                <span class="badge badge-light border font-weight-bold text-primary" style="font-size: 12px;">v{{ $apkVersion }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted font-weight-semibold" style="font-size: 13px;">{{ __('File Size') }}</span>
                                <span class="font-weight-bold text-dark" style="font-size: 13px;">{{ $hasApk ? $apkSize . ' MB' : '---' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted font-weight-semibold" style="font-size: 13px;">{{ __('Last Updated') }}</span>
                                <span class="font-weight-bold text-dark" style="font-size: 13px;">{{ $apkModified ?: '---' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <span class="text-muted font-weight-semibold" style="font-size: 13px;">{{ __('Storage Location') }}</span>
                                <code class="small text-muted" style="font-size: 11.5px;">public/downloads/MultiShopPOS.apk</code>
                            </div>
                        </div>

                        @if($hasApk)
                            <div class="d-flex" style="gap: 10px;">
                                <a href="{{ route('mobile-app.download') }}" class="btn btn-success flex-fill py-2.5 font-weight-bold d-flex align-items-center justify-content-center gap-2" style="border-radius: 10px; background: #10b981; border: none; font-size: 13px;">
                                    <i class="fab fa-android"></i> {{ __('Download Mobile APK') }}
                                </a>
                                <a href="{{ route('pc-app.download') }}" class="btn btn-info flex-fill py-2.5 font-weight-bold d-flex align-items-center justify-content-center gap-2" style="border-radius: 10px; background: #0284c7; border: none; font-size: 13px;">
                                    <i class="fab fa-windows"></i> {{ __('Download PC App (.exe)') }}
                                </a>
                            </div>
                        @else
                            <div class="alert alert-info py-2 px-3 mb-0 small text-center" style="border-radius: 8px;">
                                <i class="feather icon-info mr-1"></i> {{ __('Upload your compiled APK using the form on the right to enable downloads.') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Upload New APK & Version -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm rounded-xl h-100" style="border: 1px solid #e2e8f0 !important;">
                    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center gap-2">
                        <div class="feat-icon-box bg-primary-50 text-primary" style="background: #eef2ff; color: #4f46e5;">
                            <i class="feather icon-upload-cloud font-size-18"></i>
                        </div>
                        <div>
                            <h6 class="font-bold text-dark mb-0" style="font-size: 14.5px;">{{ __('Upload / Update APK') }}</h6>
                            <small class="text-muted">{{ __('Replace or install new Android APK build') }}</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('super-admin.settings.upload-apk') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark small mb-1">{{ __('App Version Name / Code') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white"><i class="feather icon-tag text-muted"></i></span>
                                    </div>
                                    <input type="text" name="apk_version" class="form-control" value="{{ $apkVersion }}" placeholder="e.g. 1.0.0" required>
                                </div>
                                <small class="text-muted">{{ __('Displayed to merchants and users upon downloading.') }}</small>
                            </div>

                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-dark small mb-1">{{ __('Select APK File (.apk)') }} <span class="text-danger">*</span></label>
                                <div class="custom-file">
                                    <input type="file" name="apk_file" class="custom-file-input" id="customApkFile" accept=".apk" required onchange="$(this).next('.custom-file-label').html(this.files[0] ? this.files[0].name : 'Choose .apk file...')">
                                    <label class="custom-file-label" for="customApkFile">{{ __('Choose .apk file...') }}</label>
                                </div>
                                <small class="text-muted mt-1 d-block"><i class="feather icon-info mr-1 text-primary"></i>{{ __('Maximum allowed upload size is 200MB. Only valid .apk files are supported.') }}</small>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block py-2.5 font-weight-bold" style="border-radius: 10px; background: #4f46e5; border: none;">
                                <i class="feather icon-upload mr-1.5"></i> {{ __('Upload & Publish APK') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Full Width: Merchant Permission Control Guide -->
            <div class="col-12 mb-4">
                <div class="card border-0 shadow-sm rounded-xl" style="border: 1px solid #e2e8f0 !important; background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="feat-icon-box mt-1" style="background: #fef3c7; color: #d97706;">
                                    <i class="feather icon-shield font-size-20"></i>
                                </div>
                                <div>
                                    <h5 class="font-bold text-dark mb-1" style="font-size: 15px;">{{ __('Merchant Permission & Access Control') }}</h5>
                                    <p class="text-muted mb-2" style="font-size: 13px; max-width: 750px;">
                                        {{ __('Only merchants and staff with the') }} <code class="font-weight-bold text-primary">mobile-app.download</code> {{ __('permission will see the "Download Mobile App" option in their top-right user profile dropdown and have access to download the APK. By default, Superadmin (User ID 1) always has full access.') }}
                                    </p>
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <span class="badge badge-light border px-2.5 py-1 text-dark" style="font-size: 11.5px;">
                                            <i class="fas fa-lock text-warning mr-1"></i> {{ __('Guarded by Roles & Permissions') }}
                                        </span>
                                        <span class="badge badge-light border px-2.5 py-1 text-dark" style="font-size: 11.5px;">
                                            <i class="fas fa-ban text-danger mr-1"></i> {{ __('Non-permitted users receive 403 Forbidden') }}
                                        </span>
                                        <span class="badge badge-light border px-2.5 py-1 text-dark" style="font-size: 11.5px;">
                                            <i class="fas fa-user-check text-success mr-1"></i> {{ __('Multi-Tenant Isolation Enforced') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('roles-permission.index') }}" class="btn btn-outline-primary font-weight-bold px-3 py-2" style="border-radius: 10px;">
                                    <i class="feather icon-settings mr-1.5"></i> {{ __('Configure Roles & Permissions') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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

    /* Feature Flags (Env) Filtering & Dynamic Badges */
    function filterEnvFlags(query) {
        query = (query || '').toLowerCase().trim();
        $('.env-item-card').each(function() {
            const text = $(this).attr('data-title') || '';
            if (!query || text.includes(query)) {
                $(this).removeClass('d-none');
            } else {
                $(this).addClass('d-none');
            }
        });

        $('.env-category-group').each(function() {
            const visibleCards = $(this).find('.env-item-card:not(.d-none)').length;
            if (visibleCards === 0) {
                $(this).addClass('d-none');
            } else {
                $(this).removeClass('d-none');
            }
        });
    }

    function onEnvSwitchChange(checkbox) {
        const isChecked = $(checkbox).is(':checked');
        const card = $(checkbox).closest('.feat-toggle-card');
        const badge = card.find('.env-status-badge');

        if (isChecked) {
            badge.removeClass('badge-light text-muted').addClass('badge-success').text("{{ __('ENABLED') }}");
        } else {
            badge.removeClass('badge-success').addClass('badge-light text-muted').text("{{ __('DISABLED') }}");
        }
        updateEnvCounter();
    }

    function updateEnvFlagBadges() {
        $('.env-flag-check').each(function() {
            onEnvSwitchChange(this);
        });
    }

    function updateEnvCounter() {
        const total = $('.env-flag-check').length;
        const active = $('.env-flag-check:checked').length;
        $('#envActiveCounterBadge').text("{{ __('Active') }}: " + active + " / " + total);
    }

    /* Sidebar Modules Filtering & Dynamic Badges */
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

    $(document).ready(function() {
        updateEnvCounter();
    });
</script>
@endpush