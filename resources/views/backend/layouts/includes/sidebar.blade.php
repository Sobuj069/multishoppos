@php
    $currentRoute = Route::currentRouteName() ?? '';
    $currentUrl = request()->path() ?? '';
    $isSuperAdmin = auth()->check() && auth()->user()->isSuperAdmin();
    $hiddenModules = json_decode(get_setting('hidden_sidebar_modules'), true) ?: [];

    // Active checker helpers
    $isPurchaseActive = str_starts_with($currentUrl, 'purchase') || str_starts_with($currentUrl, 'rtnPurchase');
    $isSalesActive = (str_starts_with($currentUrl, 'invoice') && !str_contains($currentRoute, 'create')) 
        || str_starts_with($currentUrl, 'quotation') 
        || str_starts_with($currentUrl, 'return/sale') 
        || str_starts_with($currentUrl, 'pre-orders');
    $isInstallmentActive = str_starts_with($currentUrl, 'installments');
    $isPosActive = $currentRoute === 'invoice.create' || str_starts_with($currentUrl, 'retail');
    $isAccountActive = str_starts_with($currentUrl, 'financial') 
        || in_array($currentUrl, ['bank-account','deposit','withdraw','bank-transfer-index','transaction-history']) 
        || str_starts_with($currentUrl, 'ownership') 
        || str_starts_with($currentUrl, 'payment');
    $isInventoryActive = str_starts_with($currentUrl, 'product') 
        || str_starts_with($currentUrl, 'category') 
        || str_starts_with($currentUrl, 'sub-category') 
        || str_starts_with($currentUrl, 'brand') 
        || str_starts_with($currentUrl, 'unit') 
        || str_starts_with($currentUrl, 'rack') 
        || str_starts_with($currentUrl, 'stock-adjust') 
        || str_starts_with($currentUrl, 'stock-audit') 
        || str_starts_with($currentUrl, 'transfer') 
        || str_starts_with($currentUrl, 'damage') 
        || str_starts_with($currentUrl, 'ai-auditor') 
        || str_starts_with($currentUrl, 'color') 
        || str_starts_with($currentUrl, 'size') 
        || str_starts_with($currentUrl, 'multiple/barcode');
    $isPayrollActive = str_starts_with($currentUrl, 'payroll') || str_starts_with($currentUrl, 'employee');
    $isAssetActive = str_starts_with($currentUrl, 'asset') || str_starts_with($currentUrl, 'expense');
    $isProductionActive = str_starts_with($currentUrl, 'service') || str_starts_with($currentUrl, 'warranty') || str_starts_with($currentUrl, 'supplier-claim');
    $isCrmActive = str_starts_with($currentUrl, 'crm') || str_starts_with($currentUrl, 'customer') || str_starts_with($currentUrl, 'supplier') || str_starts_with($currentUrl, 'discount-group');
    $isRtmActive = str_starts_with($currentUrl, 'ecomdrive') || str_starts_with($currentUrl, 'ad-cost') || str_starts_with($currentUrl, 'roi-tracking') || str_starts_with($currentUrl, 'courier-tracking') || str_starts_with($currentUrl, 'platform');
    $isConfigActive = str_starts_with($currentUrl, 'setting') || str_starts_with($currentUrl, 'branch') || str_starts_with($currentUrl, 'user') || str_starts_with($currentUrl, 'roles-permission') || str_starts_with($currentUrl, 'super-admin') || str_starts_with($currentUrl, 'activity-log') || str_starts_with($currentUrl, 'status/download/backup');
    $isReportActive = str_starts_with($currentUrl, 'report');
    $isSaasActive = str_starts_with($currentUrl, 'saas-admin');
    $isSubscriptionActive = str_starts_with($currentUrl, 'my-subscription');
    $isContentActive = str_starts_with($currentUrl, 'content-module');
@endphp

<style>
    /* ==========================================================================
       DEEP NAVY & GOLD BOUTIQUE ERP SIDEBAR THEME
       Background: Flat Dark Navy (#14181f)
       Accents: Warm Gold (#dfb76c), Crisp Slate (#e2e8f0, #94a3b8)
       ========================================================================== */
    .modern-sidebar {
        width: 275px;
        min-height: 100vh;
        background: #14181f !important;
        border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
        display: flex;
        flex-direction: column;
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        z-index: 1100;
        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        color: #f8fafc !important;
        box-shadow: 4px 0 30px rgba(0, 0, 0, 0.45);
    }

    .modern-sidebar.mini {
        width: 80px;
    }

    /* Hover effect for mini sidebar */
    .modern-sidebar.mini:hover {
        width: 275px;
        box-shadow: 10px 0 40px rgba(0, 0, 0, 0.65);
    }

    .modern-sidebar.mini .sidebar-label,
    .modern-sidebar.mini .sidebar-category-label,
    .modern-sidebar.mini .chevron {
        display: none !important;
    }

    .modern-sidebar.mini:hover .sidebar-label,
    .modern-sidebar.mini:hover .sidebar-category-label,
    .modern-sidebar.mini:hover .chevron {
        display: inline-block !important;
    }

    .modern-sidebar.mini .sidebar-nav > a,
    .modern-sidebar.mini .has-submenu > a {
        justify-content: center !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .modern-sidebar.mini:hover .sidebar-nav > a,
    .modern-sidebar.mini:hover .has-submenu > a {
        justify-content: space-between !important;
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }

    /* Submenu adjustments for mini sidebar */
    .modern-sidebar.mini .sidebar-submenu {
        padding-left: 0 !important;
        border-left: none !important;
    }

    .modern-sidebar.mini:hover .sidebar-submenu {
        padding-left: 0.75rem !important;
        border-left: 1.5px solid rgba(223, 183, 108, 0.25) !important;
        margin-left: 1.25rem !important;
    }

    .modern-sidebar.mini .sidebar-submenu a {
        justify-content: center !important;
        font-size: 0 !important;
    }

    .modern-sidebar.mini:hover .sidebar-submenu a {
        justify-content: flex-start !important;
        font-size: 0.83rem !important;
    }

    .modern-sidebar.mini .sidebar-submenu a i {
        font-size: 14px !important;
        margin: 0 !important;
        opacity: 1 !important;
    }

    .modern-sidebar.mini:hover .sidebar-submenu a i {
        font-size: 11px !important;
        margin-right: 6px !important;
    }

    .modern-sidebar.mini .logo-area-wrapper {
        justify-content: center;
        padding: 12px 0;
    }

    .modern-sidebar.mini:hover .logo-area-wrapper {
        justify-content: space-between;
        padding: 12px 0.85rem;
    }

    .modern-sidebar.mini .logo-area-wrapper a {
        justify-content: center;
    }

    .modern-sidebar.mini:hover .logo-area-wrapper a {
        justify-content: flex-start;
    }

    .modern-sidebar.mini .logo-area-wrapper button {
        margin: 0 auto;
    }

    /* Category Labels / Section Dividers */
    .sidebar-category-label {
        font-size: 10px !important;
        font-weight: 700 !important;
        letter-spacing: 0.08em !important;
        color: #94a3b8 !important;
        text-transform: uppercase !important;
        padding: 16px 12px 6px 12px !important;
        user-select: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sidebar-category-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(255, 255, 255, 0.08);
    }

    /* Scrollbar */
    .sidebar-nav {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 0.5rem 0.65rem;
    }

    .sidebar-nav::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    .sidebar-nav::-webkit-scrollbar-track {
        background: #101319;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: rgba(223, 183, 108, 0.3);
        border-radius: 9999px;
    }

    .sidebar-nav::-webkit-scrollbar-thumb:hover {
        background: rgba(223, 183, 108, 0.5);
    }

    /* Submenu Tree Pattern */
    .sidebar-submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s ease, opacity 0.3s ease, padding 0.3s ease;
        opacity: 0;
        margin-left: 1.25rem !important;
        padding-left: 0.75rem !important;
        border-left: 1.5px solid rgba(223, 183, 108, 0.25) !important;
        padding-top: 0;
        padding-bottom: 0;
    }

    .has-submenu.open > .sidebar-submenu {
        max-height: 1200px;
        opacity: 1;
        padding-top: 4px;
        padding-bottom: 6px;
        overflow: visible !important;
    }

    .has-submenu > a .chevron {
        transition: transform 0.3s ease, color 0.2s ease;
        color: #94a3b8 !important;
    }

    .has-submenu:hover > a .chevron {
        color: #dfb76c !important;
    }

    .has-submenu.open > a .chevron {
        transform: rotate(90deg);
        color: #dfb76c !important;
    }

    .sidebar-submenu a {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.7rem;
        border-radius: 7px;
        font-size: 0.83rem;
        font-weight: 600;
        color: #cbd5e1 !important;
        transition: all 0.2s ease;
        margin-bottom: 2px;
        text-decoration: none !important;
        border-left: 2px solid transparent;
    }

    .sidebar-submenu a:hover {
        background: rgba(255, 255, 255, 0.06) !important;
        color: #ffffff !important;
        transform: translateX(3px);
    }

    /* Active Submenu */
    .sidebar-submenu a.active-sub {
        background: rgba(223, 183, 108, 0.15) !important;
        color: #dfb76c !important;
        font-weight: 700 !important;
        border-left: 2px solid #dfb76c !important;
    }

    .sidebar-submenu a.active-sub i,
    .sidebar-submenu a.active-sub span,
    .sidebar-submenu a.active-sub svg {
        color: #dfb76c !important;
        opacity: 1 !important;
    }

    /* Direct Navigation Links & Submenu Parents */
    .sidebar-nav > a,
    .has-submenu > a {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.55rem 0.75rem;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 600 !important;
        color: #e2e8f0 !important;
        text-decoration: none !important;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        border-left: 3.5px solid transparent !important;
        margin-bottom: 2px;
    }

    .sidebar-nav > a:hover,
    .has-submenu > a:hover {
        background: rgba(223, 183, 108, 0.08) !important;
        color: #ffffff !important;
        border-left: 3.5px solid rgba(223, 183, 108, 0.6) !important;
    }

    .has-submenu.open > a {
        background: rgba(255, 255, 255, 0.04) !important;
        color: #ffffff !important;
        border-left: 3.5px solid rgba(223, 183, 108, 0.6) !important;
    }

    /* Active Direct Navigation Links */
    .sidebar-nav > a.active {
        background: rgba(223, 183, 108, 0.15) !important;
        color: #dfb76c !important;
        font-weight: 700 !important;
        border: 1px solid rgba(223, 183, 108, 0.22) !important;
        border-left: 3.5px solid #dfb76c !important;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.25) !important;
    }

    .sidebar-nav > a.active .sidebar-label {
        color: #dfb76c !important;
        font-weight: 700 !important;
    }

    /* Icon Box & Line Icons */
    .sidebar-line-icon,
    .sidebar-icon-box {
        width: 30px !important;
        height: 30px !important;
        border-radius: 8px !important;
        background: rgba(255, 255, 255, 0.05) !important;
        color: #cbd5e1 !important;
        border: 1px solid rgba(255, 255, 255, 0.09) !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    }

    .sidebar-line-icon svg,
    .sidebar-icon-box svg {
        width: 16px !important;
        height: 16px !important;
        stroke-width: 2;
    }

    .sidebar-nav a:hover .sidebar-line-icon,
    .has-submenu a:hover .sidebar-line-icon,
    .sidebar-nav a:hover .sidebar-icon-box,
    .has-submenu a:hover .sidebar-icon-box {
        background: rgba(223, 183, 108, 0.15) !important;
        color: #dfb76c !important;
        border-color: rgba(223, 183, 108, 0.4) !important;
        transform: scale(1.05);
    }

    .sidebar-nav a:hover .sidebar-line-icon svg,
    .has-submenu a:hover .sidebar-line-icon svg,
    .sidebar-nav a:hover .sidebar-line-icon i,
    .has-submenu a:hover .sidebar-line-icon i {
        color: #dfb76c !important;
    }

    .sidebar-nav > a.active .sidebar-line-icon,
    .has-submenu.open > a .sidebar-line-icon {
        background: rgba(223, 183, 108, 0.2) !important;
        color: #dfb76c !important;
        border-color: rgba(223, 183, 108, 0.45) !important;
    }

    .sidebar-nav > a.active .sidebar-line-icon svg,
    .has-submenu.open > a .sidebar-line-icon svg,
    .sidebar-nav > a.active .sidebar-line-icon i,
    .has-submenu.open > a .sidebar-line-icon i {
        color: #dfb76c !important;
    }

    /* Submenu Icons */
    .sidebar-submenu a i {
        font-size: 11px;
        width: 14px;
        text-align: center;
        opacity: 0.85;
        color: #cbd5e1;
        transition: all 0.2s ease;
    }

    .sidebar-submenu a:hover i {
        opacity: 1;
        color: #dfb76c;
        transform: scale(1.1);
    }

    /* Main content offset */
    .rightbar {
        margin-left: 275px;
        transition: margin-left 0.3s ease;
    }

    .rightbar.mini {
        margin-left: 80px;
    }

    /* Seamless height & color alignment with unified #14181f Top App Bar */
    .modern-sidebar .logo-area-wrapper {
        background-color: #14181f !important;
        height: 64px !important;
        min-height: 64px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-sizing: border-box !important;
    }
</style>

<div class="modern-sidebar" id="modernSidebar">

    {{-- ===== BRAND HEADER ===== --}}
    <div class="logo-area-wrapper px-3.5 py-3 border-b border-white/[0.08] flex items-center justify-between relative overflow-hidden bg-[#101319] w-full min-h-[58px]">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 relative z-10 overflow-hidden group flex-1 no-underline">
            <!-- Brand Icon / Mini Logo -->
            @php
                $sysIcon = !empty(get_setting('system_icon')) ? url('uploads/logo/' . get_setting('system_icon')) : (!empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : url('backend/images/favicon.png'));
                $comName = get_setting('com_name') ?: config('app.name', 'SM Cloud POS');
            @endphp
            <div class="w-9 h-9 rounded-xl bg-white/[0.04] border border-white/10 flex items-center justify-center flex-shrink-0 overflow-hidden shadow-sm group-hover:border-[#dfb76c]/50 group-hover:bg-[#dfb76c]/10 transition-all">
                <img src="{{ $sysIcon }}" onerror="this.src='{{ url('backend/images/favicon.png') }}'; this.onerror=null;" class="w-7 h-7 object-contain rounded-md" alt="{{ $comName }}">
            </div>

            <!-- Company Name & ERP Subtitle -->
            <div class="sidebar-label overflow-hidden flex flex-col justify-center min-w-0">
                <span class="font-extrabold text-[14px] text-white tracking-tight truncate leading-tight group-hover:text-[#dfb76c] transition-colors">
                    {{ $comName }}
                </span>
                <span class="text-[9.5px] font-bold text-[#dfb76c] tracking-widest uppercase truncate leading-tight mt-0.5">
                    {{ get_setting('com_tagline') ?: 'CLOUD POS ERP' }}
                </span>
            </div>
        </a>
        <button onclick="toggleSidebar()" class="sidebar-label w-7 h-7 rounded-lg bg-white/[0.05] hover:bg-white/[0.1] hover:border-[#dfb76c]/40 hover:text-[#dfb76c] border border-white/10 text-slate-300 flex items-center justify-center transition-all duration-200 shadow-sm flex-shrink-0 cursor-pointer ml-1.5" title="Toggle Compact Mode" id="toggleIcon">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h7" />
            </svg>
        </button>
    </div>

    {{-- ===== NAVIGATION ===== --}}
    <nav class="sidebar-nav py-2">

        <div class="sidebar-category-label">{{ __('CORE & OPERATIONS') }}</div>

        {{-- 1. HOME --}}
        <a href="{{ route('dashboard') }}"
           class="{{ $currentRoute === 'dashboard' ? 'active' : '' }} group mb-1">
            <div class="flex items-center gap-3 overflow-hidden">
                <span class="sidebar-line-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </span>
                <span class="sidebar-label truncate">{{ __('Home') }}</span>
            </div>
            <i class="fas fa-chevron-right text-[10px] text-slate-500 group-hover:text-[#dfb76c] group-hover:translate-x-0.5 transition-transform sidebar-label flex-shrink-0"></i>
        </a>

        {{-- CONTENT MODULE (DYNAMIC STOREFRONT & WEBSITE BUILDER) --}}
        @if(!in_array('content_module', $hiddenModules))
        <div class="has-submenu {{ $isContentActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)" class="cursor-pointer" style="border-left: 3px solid #818cf8;">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon text-indigo-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate font-bold text-white">{{ __('Content Module') }}</span>
                </div>
                <span class="sidebar-label bg-indigo-500 text-white text-[9px] font-extrabold px-1.5 py-0.5 rounded shadow-xs flex-shrink-0 mr-1.5">WEBSITE</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(!function_exists('is_storefront_online_enabled') || is_storefront_online_enabled())
                <a href="{{ url('/store/' . get_active_shop_slug()) }}" target="_blank" class="text-amber-300 font-bold">
                    <i class="feather icon-external-link text-warning"></i> <span>{{ __('আমার লাইভ স্টোর ভিজিট ↗') }}</span>
                </a>
                @endif
                <a href="{{ route('content.index') }}" class="{{ Route::is('content.index') ? 'active-sub' : '' }}">
                    <i class="feather icon-grid text-indigo-400"></i> <span>{{ __('সকল পেজ ওভারভিউ') }}</span>
                </a>
                @if(can_manage_frontend_mode())
                    @php $isFrontendDisabled = is_frontend_landing_disabled(); @endphp
                    <a href="{{ route('super-admin.toggle-frontend') }}" class="{{ $isFrontendDisabled ? 'text-rose-400' : 'text-emerald-400' }} font-bold" title="{{ $isFrontendDisabled ? 'Login Only মোড চালু আছে। ক্লিক করলে Frontend চালু হবে।' : 'Frontend চালু আছে। ক্লিক করলে Login Only মোড চালু হবে।' }}">
                        <i class="fas {{ $isFrontendDisabled ? 'fa-lock text-rose-400' : 'fa-globe text-emerald-400' }}"></i>
                        <span>{{ $isFrontendDisabled ? __('Login Only (অন করুন)') : __('Frontend: ON') }}</span>
                    </a>
                @endif
                <a href="{{ route('content.edit', 'landing') }}" class="{{ request()->route('pageKey') === 'landing' ? 'active-sub' : '' }}">
                    <i class="feather icon-home"></i> <span>{{ __('হোম / ল্যান্ডিং পেজ') }}</span>
                </a>
                <a href="{{ route('content.edit', 'category') }}" class="{{ request()->route('pageKey') === 'category' ? 'active-sub' : '' }}">
                    <i class="feather icon-package"></i> <span>{{ __('ক্যাটাগরি পেজ') }}</span>
                </a>
                <a href="{{ route('content.edit', 'subcategory') }}" class="{{ request()->route('pageKey') === 'subcategory' ? 'active-sub' : '' }}">
                    <i class="feather icon-filter"></i> <span>{{ __('সাব-ক্যাটাগরি পেজ') }}</span>
                </a>
                <a href="{{ route('content.edit', 'product_detail') }}" class="{{ request()->route('pageKey') === 'product_detail' ? 'active-sub' : '' }}">
                    <i class="feather icon-box"></i> <span>{{ __('প্রোডাক্ট বিস্তারিত পেজ') }}</span>
                </a>
                <a href="{{ route('content.edit', 'cart') }}" class="{{ request()->route('pageKey') === 'cart' ? 'active-sub' : '' }}">
                    <i class="feather icon-shopping-cart"></i> <span>{{ __('শপিং কার্ট পেজ') }}</span>
                </a>
                <a href="{{ route('content.edit', 'checkout') }}" class="{{ request()->route('pageKey') === 'checkout' ? 'active-sub' : '' }}">
                    <i class="feather icon-credit-card"></i> <span>{{ __('চেকআউট পেজ') }}</span>
                </a>
                <a href="{{ route('content.edit', 'order_confirmation') }}" class="{{ request()->route('pageKey') === 'order_confirmation' ? 'active-sub' : '' }}">
                    <i class="feather icon-check-circle text-emerald-400"></i> <span>{{ __('অর্ডার কনফার্মেশন') }}</span>
                </a>
                <a href="{{ route('content.edit', 'contact') }}" class="{{ request()->route('pageKey') === 'contact' ? 'active-sub' : '' }}">
                    <i class="feather icon-phone-call"></i> <span>{{ __('যোগাযোগ পেজ (Contact)') }}</span>
                </a>
                <a href="{{ route('content.edit', 'privacy_policy') }}" class="{{ request()->route('pageKey') === 'privacy_policy' ? 'active-sub' : '' }}">
                    <i class="feather icon-shield"></i> <span>{{ __('প্রাইভেসি পলিসি') }}</span>
                </a>
                <a href="{{ route('content.edit', 'terms') }}" class="{{ request()->route('pageKey') === 'terms' ? 'active-sub' : '' }}">
                    <i class="feather icon-file-text"></i> <span>{{ __('শর্তাবলি ও রিটার্ন পলিসি') }}</span>
                </a>
                <a href="{{ route('content.edit', 'sitemap') }}" class="{{ request()->route('pageKey') === 'sitemap' ? 'active-sub' : '' }}">
                    <i class="feather icon-map"></i> <span>{{ __('সাইটম্যাপ ও এসইও') }}</span>
                </a>
                <a href="{{ route('content.edit', 'about') }}" class="{{ request()->route('pageKey') === 'about' ? 'active-sub' : '' }}">
                    <i class="feather icon-info"></i> <span>{{ __('আমাদের সম্পর্কে (About Us)') }}</span>
                </a>
            </div>
        </div>
        @endif

        {{-- 2. PURCHASE --}}
        @if(!in_array('purchase', $hiddenModules) && (main_menu_permission('purchase') || main_menu_permission('rtnPurchase')))
        <div class="has-submenu {{ $isPurchaseActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Purchase') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if (check_permission('report.purchase'))
                    <a href="{{ route('report.purchase') }}" class="{{ $currentRoute === 'report.purchase' ? 'active-sub' : '' }}">
                        <i class="feather icon-pie-chart"></i>
                        <span>{{ __('Purchase Dashboard') }}</span>
                    </a>
                @endif
                @if(!in_array('retail', $hiddenModules) && check_permission('retail.requisitions.index'))
                    <a href="{{ route('retail.requisitions.index') }}" class="{{ str_starts_with($currentRoute, 'retail.requisitions') ? 'active-sub' : '' }}">
                        <i class="feather icon-clipboard"></i>
                        <span>{{ __('Purchase Requisition') }}</span>
                    </a>
                @endif
                @if (check_permission('purchase.index'))
                    <a href="{{ route('purchase.index') }}" class="{{ $currentRoute === 'purchase.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-list"></i>
                        <span>{{ __('Purchase Order') }}</span>
                    </a>
                @endif
                @if (check_permission('purchase.create'))
                    <a href="{{ route('purchase.create') }}" class="{{ $currentRoute === 'purchase.create' ? 'active-sub' : '' }}">
                        <i class="feather icon-plus-circle"></i>
                        <span>{{ __('Purchase Receive') }}</span>
                    </a>
                @endif
                @if (check_permission('rtnPurchase.index'))
                    <a href="{{ route('rtnPurchase.index') }}" class="{{ $currentRoute === 'rtnPurchase.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-corner-up-right"></i>
                        <span>{{ __('Purchase Return') }}</span>
                    </a>
                @endif
                @if (check_permission('payment.pay-supplier'))
                    <a href="{{ route('payment.pay-supplier') }}" class="{{ $currentRoute === 'payment.pay-supplier' ? 'active-sub' : '' }}">
                        <i class="feather icon-credit-card"></i>
                        <span>{{ __('Purchase Payment') }}</span>
                    </a>
                @endif
                @if (check_permission('report.purchase'))
                    <a href="{{ route('report.purchase') }}" class="{{ $currentRoute === 'report.purchase' ? 'active-sub' : '' }}">
                        <i class="feather icon-bar-chart-2"></i>
                        <span>{{ __('Purchase Report') }}</span>
                    </a>
                @endif
            </div>
        </div>
        @endif

        {{-- 3. SALES --}}
        @if(!in_array('sale_list', $hiddenModules) && (main_menu_permission('invoice') || main_menu_permission('quotation') || main_menu_permission('return') || main_menu_permission('pre-orders')))
        <div class="has-submenu {{ $isSalesActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Sales') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if (check_permission('invoice.index'))
                    <a href="{{ route('invoice.index') }}" class="{{ $currentRoute === 'invoice.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-file-text"></i>
                        <span>{{ __('Sales History') }}</span>
                    </a>
                @endif
                @if (check_permission('return.sale') || check_permission('invoice.return'))
                    <a href="{{ route('return.sale') }}" class="{{ $currentRoute === 'return.sale' ? 'active-sub' : '' }}">
                        <i class="feather icon-corner-up-left"></i>
                        <span>{{ __('Sale Return') }}</span>
                    </a>
                @endif
                @if((env('APP_AUTOMOBILE') == 'yes' || $isSuperAdmin) && !in_array('quotation', $hiddenModules) && main_menu_permission('quotation'))
                    @if (check_permission('quotation.index'))
                    <a href="{{ route('quotation.index') }}" class="{{ $currentRoute === 'quotation.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-file-plus"></i>
                        <span>{{ __('Quotations & Estimates') }}</span>
                    </a>
                    @endif
                    @if (check_permission('quotation.create'))
                    <a href="{{ route('quotation.create') }}" class="{{ $currentRoute === 'quotation.create' ? 'active-sub' : '' }}">
                        <i class="feather icon-plus-square"></i>
                        <span>{{ __('Create Quotation') }}</span>
                    </a>
                    @endif
                @endif
                @if((is_online_enabled() || $isSuperAdmin) && !in_array('online_sale', $hiddenModules))
                    @if (check_permission('invoice.online.sale'))
                        <a href="{{ route('invoice.online.sale') }}" class="{{ $currentRoute === 'invoice.online.sale' ? 'active-sub' : '' }}">
                            <i class="feather icon-globe"></i>
                            <span>{{ __('E-Commerce Orders') }}</span>
                        </a>
                    @endif
                    @if (check_permission('pre-orders.index'))
                    <a href="{{ route('pre-orders.index') }}" class="{{ $currentRoute === 'pre-orders.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-clock"></i>
                        <span>{{ __('Advance Pre-Orders') }}</span>
                    </a>
                    @endif
                @endif
                @if (check_permission('report.sale'))
                    <a href="{{ route('report.sale') }}" class="{{ $currentRoute === 'report.sale' ? 'active-sub' : '' }}">
                        <i class="feather icon-trending-up"></i>
                        <span>{{ __('Sales Performance') }}</span>
                    </a>
                @endif
            </div>
        </div>
        @endif

        {{-- 4. POS --}}
        @if(!in_array('pos', $hiddenModules) && (check_permission('invoice.create') || main_menu_permission('retail')))
        <div class="has-submenu {{ $isPosActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5M5.25 3.75v16.5m13.5-16.5v16.5" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('POS') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(check_permission('invoice.create'))
                <a href="{{ route('invoice.create') }}" onclick="if(window.requestFullscreen) { document.documentElement.requestFullscreen(); }" class="{{ $currentRoute === 'invoice.create' ? 'active-sub' : '' }}">
                    <i class="feather icon-monitor"></i>
                    <span>{{ __('POS Terminal') }}</span>
                </a>
                @endif
                @if(!in_array('retail', $hiddenModules) && main_menu_permission('retail'))
                    @if(check_permission('retail.shifts.index'))
                    <a href="{{ route('retail.shifts.index') }}" class="{{ str_starts_with($currentRoute, 'retail.shifts') ? 'active-sub' : '' }}">
                        <i class="feather icon-clock"></i>
                        <span>{{ __('Cashier Shifts (X/Z)') }}</span>
                    </a>
                    @endif
                    @if(check_permission('retail.promotions.index'))
                    <a href="{{ route('retail.promotions.index') }}" class="{{ str_starts_with($currentRoute, 'retail.promotions') ? 'active-sub' : '' }}">
                        <i class="feather icon-gift"></i>
                        <span>{{ __('Deals & BOGO Offers') }}</span>
                    </a>
                    @endif
                    @if(check_permission('retail.coupons.index'))
                    <a href="{{ route('retail.coupons.index') }}" class="{{ str_starts_with($currentRoute, 'retail.coupons') ? 'active-sub' : '' }}">
                        <i class="feather icon-tag"></i>
                        <span>{{ __('Vouchers & Coupons') }}</span>
                    </a>
                    @endif
                @endif
            </div>
        </div>
        @endif

        {{-- 5. EMI & INSTALLMENTS --}}
        @if((env('APP_INSTALLMENT') == 'yes' || $isSuperAdmin) && !in_array('installment', $hiddenModules) && main_menu_permission('installments'))
        <div class="has-submenu {{ $isInstallmentActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('EMI & Installments') }}</span>
                </div>
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    @if(isset($todayDueCount) && $todayDueCount > 0)
                        <span class="sidebar-label px-1.5 py-0.5 text-[10px] font-bold text-slate-900 bg-[#dfb76c] rounded-full shadow-sm" title="{{ __('Today\'s Due') }}">{{ $todayDueCount }}</span>
                    @endif
                    <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            <div class="sidebar-submenu">
                @if(check_permission('installments.index'))
                <a href="{{ route('installments.index') }}" class="{{ $currentRoute === 'installments.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-list"></i>
                    <span>{{ __('Installment Accounts') }}</span>
                </a>
                @endif
                @if(check_permission('installments.today-due'))
                <a href="{{ route('installments.today-due') }}" class="{{ $currentRoute === 'installments.today-due' ? 'active-sub' : '' }} flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="feather icon-calendar"></i>
                        <span>{{ __('Today\'s Due') }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-[10px] font-bold text-slate-900 bg-[#dfb76c] rounded-full shadow-sm">{{ $todayDueCount ?? 0 }}</span>
                </a>
                @endif
                @if(check_permission('installments.today-collection'))
                <a href="{{ route('installments.today-collection') }}" class="{{ $currentRoute === 'installments.today-collection' ? 'active-sub' : '' }} flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="feather icon-check-square"></i>
                        <span>{{ __('Today\'s Collection') }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-[10px] font-bold text-white bg-emerald-500 rounded-full shadow-sm">{{ $todayCollectionCount ?? 0 }}</span>
                </a>
                @endif
                @if(check_permission('installments.overdue'))
                <a href="{{ route('installments.overdue') }}" class="{{ $currentRoute === 'installments.overdue' ? 'active-sub' : '' }} flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="feather icon-alert-circle"></i>
                        <span>{{ __('Overdue Accounts') }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-[10px] font-bold text-white bg-rose-500 rounded-full shadow-sm">{{ $overdueCount ?? 0 }}</span>
                </a>
                @endif
                @if(check_permission('installments.completed'))
                <a href="{{ route('installments.completed') }}" class="{{ $currentRoute === 'installments.completed' ? 'active-sub' : '' }} flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="feather icon-check-circle"></i>
                        <span>{{ __('Completed Accounts') }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-[10px] font-bold text-white bg-sky-500 rounded-full shadow-sm">{{ $completedCount ?? 0 }}</span>
                </a>
                @endif
            </div>
        </div>
        @endif

        <div class="sidebar-category-label">{{ __('FINANCE & ACCOUNTS') }}</div>

        {{-- 6. ACCOUNT --}}
        @if(!in_array('finance', $hiddenModules) && (main_menu_permission('bank-account') || main_menu_permission('payment') || main_menu_permission('financial') || main_menu_permission('ownership')))
        <div class="has-submenu {{ $isAccountActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5m-15 10.5V10.5m-1.5 0h18" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Account') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(!in_array('finance', $hiddenModules) && main_menu_permission('financial'))
                    @if(check_permission('financial.chart-of-accounts'))
                    <a href="{{ route('financial.chart-of-accounts') }}" class="{{ $currentUrl == 'financial/chart-of-accounts' ? 'active-sub' : '' }}">
                        <i class="feather icon-book"></i> <span>{{ __('Chart of Accounts') }}</span>
                    </a>
                    @endif
                    @if(check_permission('financial.profit-loss'))
                    <a href="{{ route('financial.profit-loss') }}" class="{{ $currentUrl == 'financial/profit-loss' ? 'active-sub' : '' }}">
                        <i class="feather icon-trending-up"></i> <span>{{ __('Profit & Loss') }}</span>
                    </a>
                    @endif
                    @if(check_permission('financial.trial-balance'))
                    <a href="{{ route('financial.trial-balance') }}" class="{{ $currentUrl == 'financial/trial-balance' ? 'active-sub' : '' }}">
                        <i class="feather icon-layers"></i> <span>{{ __('Trial Balance') }}</span>
                    </a>
                    @endif
                    @if(check_permission('financial.balance-sheet'))
                    <a href="{{ route('financial.balance-sheet') }}" class="{{ $currentUrl == 'financial/balance-sheet' ? 'active-sub' : '' }}">
                        <i class="feather icon-file-text"></i> <span>{{ __('Balance Sheet') }}</span>
                    </a>
                    @endif
                    @if(check_permission('financial.analytics'))
                    <a href="{{ route('financial.analytics') }}" class="{{ $currentUrl == 'financial/analytics' ? 'active-sub' : '' }}">
                        <i class="feather icon-activity"></i> <span>{{ __('Financial Analytics') }}</span>
                    </a>
                    @endif
                @endif
                @if (main_menu_permission('bank-account'))
                    @if (check_permission('bank-account.index') && !in_array('bank_account', $hiddenModules))
                        <a href="{{ url('bank-account') }}"><i class="feather icon-credit-card"></i> <span>{{ __('Bank Accounts') }}</span></a>
                    @endif
                    @if (check_permission('deposit-create') && !in_array('deposit', $hiddenModules))
                        <a href="{{ url('deposit') }}"><i class="feather icon-plus-square"></i> <span>{{ __('Fund Deposit') }}</span></a>
                    @endif
                    @if (check_permission('bank-transfer-index') && !in_array('bank_transfer', $hiddenModules))
                        <a href="{{ url('bank-transfer-index') }}"><i class="feather icon-shuffle"></i> <span>{{ __('Fund Transfer') }}</span></a>
                    @endif
                    @if (check_permission('withdraw') && !in_array('withdraw', $hiddenModules))
                        <a href="{{ url('withdraw') }}"><i class="feather icon-minus-square"></i> <span>{{ __('Fund Withdrawal') }}</span></a>
                    @endif
                    @if (check_permission('ownership.index'))
                        <a href="{{ route('ownership.index') }}"><i class="feather icon-user-check"></i> <span>{{ __('Capital & Equity') }}</span></a>
                    @endif
                @endif
                @if(!in_array('payment', $hiddenModules) && main_menu_permission('payment'))
                    @if (check_permission('payment.pay-supplier'))
                        <a href="{{ route('payment.pay-supplier') }}" class="{{ $currentRoute === 'payment.pay-supplier' ? 'active-sub' : '' }}">
                            <i class="feather icon-arrow-up-right"></i> <span>{{ __('Pay Supplier') }}</span>
                        </a>
                    @endif
                    @if (check_permission('payment.pay-customer'))
                        <a href="{{ route('payment.pay-customer') }}" class="{{ $currentRoute === 'payment.pay-customer' ? 'active-sub' : '' }}">
                            <i class="feather icon-arrow-down-left"></i> <span>{{ __('Customer Collection') }}</span>
                        </a>
                    @endif
                @endif
                @if (check_permission('transaction-history') && !in_array('transaction_history', $hiddenModules))
                    <a href="{{ url('transaction-history') }}"><i class="feather icon-activity"></i> <span>{{ __('Transaction History') }}</span></a>
                @endif
            </div>
        </div>
        @endif

        <div class="sidebar-category-label">{{ __('INVENTORY & CATALOG') }}</div>

        {{-- 7. INVENTORY --}}
        @if((!in_array('product', $hiddenModules) || !in_array('stock_report', $hiddenModules)) && (main_menu_permission('product') || main_menu_permission('category') || main_menu_permission('sub-category') || main_menu_permission('brand') || main_menu_permission('unit') || main_menu_permission('stock-adjust') || main_menu_permission('stock-audit') || main_menu_permission('transfer') || main_menu_permission('damage') || main_menu_permission('rack') || main_menu_permission('multiple') || main_menu_permission('ai-auditor')))
        <div class="has-submenu {{ $isInventoryActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Inventory') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if (check_permission('report.stock') && !in_array('stock_report', $hiddenModules))
                    <a href="{{ route('report.stock') }}" class="{{ $currentRoute === 'report.stock' ? 'active-sub' : '' }}">
                        <i class="feather icon-box"></i> <span>{{ __('Live Inventory') }}</span>
                    </a>
                @endif
                @if (check_permission('product.index') && !in_array('product', $hiddenModules))
                    <a href="{{ route('product.index') }}" class="{{ $currentRoute === 'product.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-layers"></i> <span>{{ __('Product List') }}</span>
                    </a>
                @endif
                @if (check_permission('product.create') && !in_array('product', $hiddenModules))
                    <a href="{{ route('product.create') }}" class="{{ $currentRoute === 'product.create' ? 'active-sub' : '' }}">
                        <i class="feather icon-plus-square"></i> <span>{{ __('Add Product') }}</span>
                    </a>
                @endif
                @if (check_permission('category.index') && !in_array('category', $hiddenModules))
                    <a href="{{ route('category.index') }}" class="{{ $currentRoute === 'category.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-tag"></i> <span>{{ __('Product Categories') }}</span>
                    </a>
                @endif
                @if ((env('APP_SUB_CATEGORY') == 'yes' || $isSuperAdmin) && check_permission('sub-category.index'))
                    <a href="{{ route('sub-category.index') }}" class="{{ $currentRoute === 'sub-category.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-grid"></i> <span>{{ __('Sub-Categories') }}</span>
                    </a>
                @endif
                @if (check_permission('brand.index') && !in_array('brand', $hiddenModules))
                    <a href="{{ route('brand.index') }}" class="{{ $currentRoute === 'brand.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-award"></i> <span>{{ __('Brands & Makers') }}</span>
                    </a>
                @endif
                @if((is_unit_enabled() || $isSuperAdmin) && !in_array('unit', $hiddenModules) && check_permission('unit.index'))
                    <a href="{{ route('unit.index') }}" class="{{ $currentRoute === 'unit.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-maximize-2"></i> <span>{{ __('Measurement Units') }}</span>
                    </a>
                @endif
                @if (env('APP_SC') == 'yes' || $isSuperAdmin)
                    @if(!in_array('color', $hiddenModules) && check_permission('color.index'))
                        <a href="{{ route('color.index') }}" class="{{ $currentRoute === 'color.index' ? 'active-sub' : '' }}"><i class="feather icon-droplet"></i> <span>{{ __('Color Variants') }}</span></a>
                    @endif
                    @if(!in_array('size', $hiddenModules) && check_permission('size.index'))
                        <a href="{{ route('size.index') }}" class="{{ $currentRoute === 'size.index' ? 'active-sub' : '' }}"><i class="feather icon-minimize"></i> <span>{{ __('Size Variants') }}</span></a>
                    @endif
                @endif
                @if (check_permission('multiple.barcode'))
                    <a href="{{ route('multiple.barcode') }}" class="{{ $currentRoute === 'multiple.barcode' ? 'active-sub' : '' }}">
                        <i class="feather icon-maximize"></i> <span>{{ __('Barcode Generator') }}</span>
                    </a>
                @endif
                @if(!in_array('transfer', $hiddenModules) && check_permission('transfer.index'))
                    <a href="{{ route('transfer.index') }}" class="{{ $currentRoute === 'transfer.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-repeat"></i> <span>{{ __('Branch Transfer') }}</span>
                    </a>
                @endif
                @if(!in_array('stock_audit', $hiddenModules) && check_permission('stock-audit.index'))
                    <a href="{{ route('stock-audit.index') }}" class="{{ $currentRoute === 'stock-audit.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-check-square"></i> <span>{{ __('Physical Stock Audit') }}</span>
                    </a>
                @endif
                @if(!in_array('stock_adjust', $hiddenModules) && ($isSuperAdmin || auth()->user()->id == 1 || check_permission('stock-adjust.index')))
                    <a href="{{ route('stock-adjust.index') }}" class="{{ $currentRoute === 'stock-adjust.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-sliders"></i> <span>{{ __('Stock Adjustments') }}</span>
                    </a>
                @endif
                @if(!in_array('damage', $hiddenModules) && check_permission('damage.index'))
                    <a href="{{ route('damage.index') }}" class="{{ $currentRoute === 'damage.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-trash-2"></i> <span>{{ __('Damage Records') }}</span>
                    </a>
                @endif
                @if ((is_rack_enabled() || $isSuperAdmin) && !in_array('rack', $hiddenModules) && check_permission('rack.index'))
                    <a href="{{ route('rack.index') }}" class="{{ $currentRoute === 'rack.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-server"></i> <span>{{ __('Storage Racks') }}</span>
                    </a>
                @endif
                @if((config('services.app_auditor') == 'yes' || $isSuperAdmin) && !in_array('ai_stock_auditor', $hiddenModules) && check_permission('ai-auditor.index'))
                    <a href="{{ route('ai-auditor.index') }}" class="{{ $currentRoute === 'ai-auditor.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-cpu"></i> <span>AI Stock Auditor ✨</span>
                    </a>
                @endif
                @if($isSuperAdmin)
                    <a href="{{ route('saas.product-importer.index') }}" class="{{ Route::is('saas.product-importer.*') ? 'active-sub' : '' }} flex items-center justify-between">
                        <div class="flex items-center gap-2 overflow-hidden">
                            <i class="feather icon-upload-cloud text-amber-300"></i> <span class="truncate">{{ __('AI Product Importer') }}</span>
                        </div>
                        <span class="sidebar-label bg-[#dfb76c] text-slate-900 text-[9px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">AI</span>
                    </a>
                @endif
            </div>
        </div>
        @endif

        <div class="sidebar-category-label">{{ __('WORKFORCE & SERVICES') }}</div>

        {{-- 8. PAYROLL --}}
        @if(!in_array('payroll', $hiddenModules) && (main_menu_permission('payroll') || main_menu_permission('employee')))
        <div class="has-submenu {{ $isPayrollActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Payroll') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(check_permission('employee.index'))
                <a href="{{ route('employee.index') }}" class="{{ $currentRoute === 'employee.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-users"></i> <span>{{ __('Employee Directory') }}</span>
                </a>
                @endif
                @if(check_permission('payroll.department.index'))
                <a href="{{ route('payroll.department.index') }}" class="{{ $currentRoute === 'payroll.department.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-briefcase"></i> <span>{{ __('Departments') }}</span>
                </a>
                @endif
                @if(check_permission('payroll.designation.index'))
                <a href="{{ route('payroll.designation.index') }}" class="{{ $currentRoute === 'payroll.designation.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-award"></i> <span>{{ __('Designations') }}</span>
                </a>
                @endif
                @if(check_permission('payroll.attendance.index'))
                <a href="{{ route('payroll.attendance.index') }}" class="{{ $currentRoute === 'payroll.attendance.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-clock"></i> <span>{{ __('Attendance Tracking') }}</span>
                </a>
                @endif
                @if(check_permission('payroll.leave-application.index'))
                <a href="{{ route('payroll.leave-application.index') }}" class="{{ $currentRoute === 'payroll.leave-application.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-file-text"></i> <span>{{ __('Leave Requests') }}</span>
                </a>
                @endif
                @if(check_permission('payroll.leave-type.index'))
                <a href="{{ route('payroll.leave-type.index') }}" class="{{ $currentRoute === 'payroll.leave-type.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-sun"></i> <span>{{ __('Leave Policies') }}</span>
                </a>
                @endif
                @if(check_permission('payroll.salary-sheet.index'))
                <a href="{{ route('payroll.salary-sheet.index') }}" class="{{ $currentRoute === 'payroll.salary-sheet.index' ? 'active-sub' : '' }}">
                    <i class="feather icon-dollar-sign"></i> <span>{{ __('Salary & Payslips') }}</span>
                </a>
                @endif
            </div>
        </div>
        @endif

        {{-- 9. ASSET --}}
        @if((!in_array('asset', $hiddenModules) || !in_array('expense', $hiddenModules)) && (main_menu_permission('asset') || main_menu_permission('expense')))
        <div class="has-submenu {{ $isAssetActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Asset') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(!in_array('asset', $hiddenModules) && main_menu_permission('asset'))
                    @if(check_permission('asset.index'))
                    <a href="{{ route('asset.index') }}" class="{{ $currentRoute === 'asset.index' ? 'active-sub' : '' }}">
                        <i class="feather icon-package"></i> <span>{{ __('Asset Inventory') }}</span>
                    </a>
                    @endif
                    @if(check_permission('asset.create'))
                    <a href="{{ route('asset.create') }}" class="{{ $currentRoute === 'asset.create' ? 'active-sub' : '' }}">
                        <i class="feather icon-plus-square"></i> <span>{{ __('Register Asset') }}</span>
                    </a>
                    @endif
                @endif
                @if(!in_array('expense', $hiddenModules) && main_menu_permission('expense'))
                    @if (check_permission('expense.index'))
                        <a href="{{ route('expense.index') }}" class="{{ $currentRoute === 'expense.index' ? 'active-sub' : '' }}">
                            <i class="feather icon-file-minus"></i> <span>{{ __('Business Expenses') }}</span>
                        </a>
                    @endif
                    @if (check_permission('expense.create'))
                        <a href="{{ route('expense.create') }}" class="{{ $currentRoute === 'expense.create' ? 'active-sub' : '' }}">
                            <i class="feather icon-plus-circle"></i> <span>{{ __('Add Expense') }}</span>
                        </a>
                    @endif
                    @if(check_permission('expense.category-index'))
                    <a href="{{ route('expense.category-index') }}" class="{{ $currentRoute === 'expense.category-index' ? 'active-sub' : '' }}">
                        <i class="feather icon-tag"></i> <span>{{ __('Expense Categories') }}</span>
                    </a>
                    @endif
                @endif
            </div>
        </div>
        @endif

        {{-- 10. PRODUCTION & SERVICES --}}
        @if((((env('APP_SERVICE') == 'yes' || $isSuperAdmin) && !in_array('service', $hiddenModules) && main_menu_permission('service')) || (!in_array('warranty_management', $hiddenModules) && (main_menu_permission('warranty') || main_menu_permission('warranty-claim') || main_menu_permission('warranty-delivery') || main_menu_permission('supplier-claim')))))
        <div class="has-submenu {{ $isProductionActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 9.75v1.414l5.637 5.637" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Production') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if((env('APP_SERVICE') == 'yes' || $isSuperAdmin) && !in_array('service', $hiddenModules) && main_menu_permission('service'))
                    @if(check_permission('service.index'))
                    <a href="{{ route('service.index') }}" class="{{ $currentRoute === 'service.index' ? 'active-sub' : '' }}"><i class="feather icon-tool"></i> <span>{{ __('Service Catalog') }}</span></a>
                    @endif
                    @if(check_permission('service-invoice.index'))
                    <a href="{{ route('service-invoice.index') }}" class="{{ $currentRoute === 'service-invoice.index' ? 'active-sub' : '' }}"><i class="feather icon-file-text"></i> <span>{{ __('Service Invoices') }}</span></a>
                    @endif
                    @if(check_permission('service-invoice.create'))
                    <a href="{{ route('service-invoice.create') }}" class="{{ $currentRoute === 'service-invoice.create' ? 'active-sub' : '' }}"><i class="feather icon-plus-square"></i> <span>{{ __('Create Service Invoice') }}</span></a>
                    @endif
                @endif
                @if(!in_array('warranty_management', $hiddenModules))
                    @if(check_permission('warranty-claim.create'))
                    <a href="{{ route('warranty-claim.create') }}" class="{{ $currentRoute === 'warranty-claim.create' ? 'active-sub' : '' }}"><i class="feather icon-plus-circle"></i> <span>{{ __('Warranty Registration') }}</span></a>
                    @endif
                    @if(check_permission('warranty-claim.index'))
                    <a href="{{ route('warranty-claim.index') }}" class="{{ $currentRoute === 'warranty-claim.index' ? 'active-sub' : '' }}"><i class="feather icon-settings"></i> <span>{{ __('Warranty Management') }}</span></a>
                    @endif
                    @if(check_permission('supplier-claim.index'))
                    <a href="{{ route('supplier-claim.index') }}" class="{{ $currentRoute === 'supplier-claim.index' ? 'active-sub' : '' }}"><i class="feather icon-external-link"></i> <span>{{ __('Supplier Claims') }}</span></a>
                    @endif
                    @if(check_permission('warranty.index'))
                    <a href="{{ route('warranty.index') }}" class="{{ $currentRoute === 'warranty.index' ? 'active-sub' : '' }}"><i class="feather icon-shield"></i> <span>{{ __('Warranty Policies') }}</span></a>
                    @endif
                    @if(check_permission('service-center.index'))
                    <a href="{{ route('service-center.index') }}" class="{{ $currentRoute === 'service-center.index' ? 'active-sub' : '' }}"><i class="feather icon-home"></i> <span>{{ __('Service Centers') }}</span></a>
                    @endif
                @endif
            </div>
        </div>
        @endif

        <div class="sidebar-category-label">{{ __('CRM & MARKETING') }}</div>

        {{-- 11. POST CRM --}}
        @if(!in_array('crm', $hiddenModules) && (main_menu_permission('crm') || main_menu_permission('customer') || main_menu_permission('supplier') || main_menu_permission('discount-group')))
        <div class="has-submenu {{ $isCrmActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('POST CRM') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(check_permission('crm.dashboard'))
                <a href="{{ route('crm.dashboard') }}" class="{{ $currentRoute === 'crm.dashboard' ? 'active-sub' : '' }}"><i class="feather icon-activity"></i> <span>{{ __('CRM Analytics') }}</span></a>
                @endif
                @if(check_permission('crm.leads.index'))
                <a href="{{ route('crm.leads.index') }}" class="{{ str_starts_with($currentRoute, 'crm.leads') ? 'active-sub' : '' }}"><i class="feather icon-filter"></i> <span>{{ __('Leads & Pipeline') }}</span></a>
                @endif
                @if(check_permission('crm.deals.index'))
                <a href="{{ route('crm.deals.index') }}" class="{{ str_starts_with($currentRoute, 'crm.deals') ? 'active-sub' : '' }}"><i class="feather icon-briefcase"></i> <span>{{ __('Deals & Opportunities') }}</span></a>
                @endif
                @if(check_permission('customer.index'))
                <a href="{{ route('customer.index') }}" class="{{ str_starts_with($currentUrl, 'customer') && !str_contains($currentUrl, 'upcoming-wishlist') ? 'active-sub' : '' }}"><i class="feather icon-users"></i> <span>{{ __('Customers & Clients') }}</span></a>
                @endif
                @if(check_permission('supplier.index'))
                <a href="{{ route('supplier.index') }}" class="{{ str_starts_with($currentUrl, 'supplier') ? 'active-sub' : '' }}"><i class="feather icon-truck"></i> <span>{{ __('Suppliers & Vendors') }}</span></a>
                @endif
                @if(check_permission('crm.tickets.index'))
                <a href="{{ route('crm.tickets.index') }}" class="{{ str_starts_with($currentRoute, 'crm.tickets') ? 'active-sub' : '' }}"><i class="feather icon-headphones"></i> <span>{{ __('Support & Tickets') }}</span></a>
                @endif
                @if(check_permission('crm.segments.index'))
                <a href="{{ route('crm.segments.index') }}" class="{{ str_starts_with($currentRoute, 'crm.segments') ? 'active-sub' : '' }}"><i class="feather icon-pie-chart"></i> <span>{{ __('Customer Segments (RFM)') }}</span></a>
                @endif
                @if(is_loyalty_enabled() && check_permission('crm.loyalty.index'))
                <a href="{{ route('crm.loyalty.index') }}" class="{{ str_starts_with($currentRoute, 'crm.loyalty') ? 'active-sub' : '' }}"><i class="feather icon-gift"></i> <span>{{ __('Loyalty & Rewards') }}</span></a>
                @endif
                @if(check_permission('crm.whatsapp.index'))
                <a href="{{ route('crm.whatsapp.index') }}" class="{{ str_starts_with($currentRoute, 'crm.whatsapp') ? 'active-sub' : '' }}"><i class="fa fa-whatsapp"></i> <span>{{ __('WhatsApp Templates') }}</span></a>
                @endif
                @if(check_permission('crm.due_recovery.index'))
                <a href="{{ route('crm.due_recovery.index') }}" class="{{ str_starts_with($currentRoute, 'crm.due_recovery') ? 'active-sub' : '' }}"><i class="feather icon-dollar-sign"></i> <span>{{ __('Due & Debt Recovery') }}</span></a>
                @endif
                @if(check_permission('crm.sales_targets.index'))
                <a href="{{ route('crm.sales_targets.index') }}" class="{{ str_starts_with($currentRoute, 'crm.sales_targets') ? 'active-sub' : '' }}"><i class="feather icon-award"></i> <span>{{ __('Sales Targets & Quotas') }}</span></a>
                @endif
            </div>
        </div>
        @endif

        {{-- 12. RTM --}}
        @if((is_online_enabled() || $isSuperAdmin) && !in_array('rtm', $hiddenModules) && !in_array('ecomdrive', $hiddenModules) && (main_menu_permission('ecomdrive') || main_menu_permission('courier') || main_menu_permission('ad-cost') || main_menu_permission('roi') || main_menu_permission('platform')))
        <div class="has-submenu {{ $isRtmActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('RTM') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(check_permission('ecomdrive.courier.index'))
                <a href="{{ route('ecomdrive.courier.index') }}" class="{{ str_starts_with($currentRoute, 'ecomdrive.courier') ? 'active-sub' : '' }}"><i class="feather icon-truck"></i> <span>{{ __('Courier & Fulfillment Hub') }}</span></a>
                @endif
                @if(check_permission('ecomdrive.fraud.index'))
                <a href="{{ route('ecomdrive.fraud.index') }}" class="{{ str_starts_with($currentRoute, 'ecomdrive.fraud') ? 'active-sub' : '' }}"><i class="feather icon-shield"></i> <span>{{ __('Fake Order Shield') }}</span></a>
                @endif
                @if(check_permission('ecomdrive.callcenter.pipeline'))
                <a href="{{ route('ecomdrive.callcenter.pipeline') }}" class="{{ str_starts_with($currentRoute, 'ecomdrive.callcenter') ? 'active-sub' : '' }}"><i class="feather icon-phone-call"></i> <span>{{ __('Call Center & Confirmation') }}</span></a>
                @endif
                @if(check_permission('ecomdrive.abandoned_cart.index'))
                <a href="{{ route('ecomdrive.abandoned_cart.index') }}" class="{{ str_starts_with($currentRoute, 'ecomdrive.abandoned_cart') ? 'active-sub' : '' }}"><i class="feather icon-shopping-cart"></i> <span>{{ __('Abandoned Cart Recovery') }}</span></a>
                @endif
                @if(check_permission('ecomdrive.landing.index'))
                <a href="{{ route('ecomdrive.landing.index') }}" class="{{ str_starts_with($currentRoute, 'ecomdrive.landing') ? 'active-sub' : '' }}"><i class="feather icon-layers"></i> <span>{{ __('1-Page Landing Funnels') }}</span></a>
                @endif
                @if(check_permission('ecomdrive.reconciliation.index'))
                <a href="{{ route('ecomdrive.reconciliation.index') }}" class="{{ str_starts_with($currentRoute, 'ecomdrive.reconciliation') ? 'active-sub' : '' }}"><i class="feather icon-check-circle"></i> <span>{{ __('Courier COD Reconciliation') }}</span></a>
                @endif
                @if(check_permission('ad-cost.index'))
                <a href="{{ route('ad-cost.index') }}" class="{{ $currentRoute === 'ad-cost.index' ? 'active-sub' : '' }}"><i class="feather icon-dollar-sign"></i> <span>{{ __('Ad Spend Log') }}</span></a>
                @endif
                @if(check_permission('roi.tracking'))
                <a href="{{ route('roi.tracking') }}" class="{{ $currentRoute === 'roi.tracking' ? 'active-sub' : '' }}"><i class="feather icon-trending-up"></i> <span>{{ __('ROI Analytics') }}</span></a>
                @endif
                @if(check_permission('courier.tracking'))
                <a href="{{ route('courier.tracking') }}" class="{{ $currentRoute === 'courier.tracking' ? 'active-sub' : '' }}"><i class="feather icon-search"></i> <span>{{ __('Courier Tracking') }}</span></a>
                @endif
                @if(check_permission('platform.index'))
                <a href="{{ route('platform.index') }}" class="{{ $currentRoute === 'platform.index' ? 'active-sub' : '' }}"><i class="feather icon-globe"></i> <span>{{ __('Sales Channels') }}</span></a>
                @endif
            </div>
        </div>
        @endif

        <div class="sidebar-category-label">{{ __('SYSTEM & INTELLIGENCE') }}</div>

        {{-- 13. CONFIGURATION --}}
        @if((!in_array('setting', $hiddenModules) || !in_array('branch', $hiddenModules) || !in_array('user', $hiddenModules) || !in_array('roles_permission', $hiddenModules)) && (main_menu_permission('setting') || main_menu_permission('branch') || main_menu_permission('user') || main_menu_permission('roles-permission') || main_menu_permission('activity-log') || check_permission('status.download.backup') || $isSuperAdmin))
        <div class="has-submenu {{ $isConfigActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Configuration') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if (check_permission('setting.index') && !in_array('setting', $hiddenModules))
                    <a href="{{ route('setting.index') }}" class="{{ $currentRoute === 'setting.index' ? 'active-sub' : '' }}"><i class="feather icon-settings"></i> <span>{{ __('General Settings') }}</span></a>
                @endif
                @if(!in_array('branch', $hiddenModules) && check_permission('branch.index'))
                    <a href="{{ route('branch.index') }}" class="{{ str_starts_with($currentUrl, 'branch') ? 'active-sub' : '' }}"><i class="feather icon-home"></i> <span>{{ __('Branch Outlets') }}</span></a>
                @endif
                @if(!in_array('user', $hiddenModules) && main_menu_permission('user'))
                    <a href="{{ route('user.index') }}" class="{{ $currentRoute === 'user.index' ? 'active-sub' : '' }}"><i class="feather icon-user"></i> <span>{{ __('Staff & User Access') }}</span></a>
                @endif
                @if (main_menu_permission('roles-permission') && !in_array('roles_permission', $hiddenModules))
                    <a href="{{ route('roles-permission.index') }}" class="{{ $currentRoute === 'roles-permission.index' ? 'active-sub' : '' }}"><i class="feather icon-shield"></i> <span>{{ __('Role & Permissions') }}</span></a>
                @endif
                @if ($isSuperAdmin)
                    <a href="{{ route('super-admin.settings') }}" class="{{ $currentRoute === 'super-admin.settings' ? 'active-sub' : '' }}"><i class="feather icon-sliders"></i> <span>{{ __('Master System Control') }}</span></a>
                @endif
                @if(!in_array('activity_log', $hiddenModules) && (check_permission('activity-log.index') || $isSuperAdmin))
                    <a href="{{ route('activity-log.index') }}" class="{{ $currentRoute === 'activity-log.index' ? 'active-sub' : '' }}"><i class="feather icon-list"></i> <span>{{ __('Audit & Activity Logs') }}</span></a>
                @endif
                @if (check_permission('status.download.backup') && !in_array('database_backup', $hiddenModules))
                    <a href="{{ route('status.download.backup') }}"><i class="feather icon-download"></i> <span>{{ __('Database Backups') }}</span></a>
                @endif
            </div>
        </div>
        @endif

        {{-- 14. REPORT / ANALYTICS --}}
        @if(!in_array('report', $hiddenModules) && main_menu_permission('report'))
        <div class="has-submenu {{ $isReportActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('Report') }}</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <div class="sidebar-submenu">
                @if(check_permission('report.summary') || check_permission('report.daily') || $isSuperAdmin)
                <a href="{{ route('report.summary') }}" class="{{ Route::is('report.summary') ? 'active-sub' : '' }}"><i class="feather icon-file-text"></i> <span>{{ __('Sales & Profit Summary') }}</span></a>
                @endif
                @if (check_permission('report.daily.stock'))
                    <a href="{{ route('report.daily.stock') }}" class="{{ Route::is('report.daily.stock') ? 'active-sub' : '' }}"><i class="feather icon-calendar"></i> <span>{{ __('Daily Stock') }}</span></a>
                @endif
                @if (check_permission('report.inventory.register'))
                    <a href="{{ route('report.inventory.register') }}" class="{{ Route::is('report.inventory.register') ? 'active-sub' : '' }}"><i class="feather icon-list"></i> <span>{{ __('Inventory Register') }}</span></a>
                @endif
                @if (check_permission('report.stock'))
                    <a href="{{ route('report.stock') }}" class="{{ Route::is('report.stock') ? 'active-sub' : '' }}"><i class="feather icon-box"></i> <span>{{ __('Stock Balance') }}</span></a>
                @endif
                @if (check_permission('report.daily'))
                    <a href="{{ route('report.daily') }}" class="{{ Route::is('report.daily') ? 'active-sub' : '' }}"><i class="feather icon-pie-chart"></i> <span>{{ __('Daily Sales Summary') }}</span></a>
                @endif
                @if (check_permission('report.sale'))
                    <a href="{{ route('report.sale') }}" class="{{ Route::is('report.sale') ? 'active-sub' : '' }}"><i class="feather icon-trending-up"></i> <span>{{ __('Sales Performance') }}</span></a>
                @endif
                @if (check_permission('report.purchase'))
                    <a href="{{ route('report.purchase') }}" class="{{ Route::is('report.purchase') ? 'active-sub' : '' }}"><i class="feather icon-shopping-cart"></i> <span>{{ __('Procurement Report') }}</span></a>
                @endif
                @if (check_permission('report.supplier-ledger'))
                    <a href="{{ route('report.supplier-ledger') }}" class="{{ Route::is('report.supplier-ledger') ? 'active-sub' : '' }}"><i class="feather icon-book"></i> <span>{{ __('Supplier Statement') }}</span></a>
                @endif
                @if (check_permission('report.customer-ledger'))
                    <a href="{{ route('report.customer-ledger') }}" class="{{ Route::is('report.customer-ledger') ? 'active-sub' : '' }}"><i class="feather icon-book-open"></i> <span>{{ __('Customer Statement') }}</span></a>
                @endif
                @if (check_permission('report.account-ledger'))
                    <a href="{{ route('report.account-ledger') }}" class="{{ Route::is('report.account-ledger') ? 'active-sub' : '' }}"><i class="feather icon-list"></i> <span>{{ __('General Ledger') }}</span></a>
                @endif
                @if (check_permission('report.profit-loss'))
                    <a href="{{ route('report.profit-loss') }}" class="{{ Route::is('report.profit-loss') ? 'active-sub' : '' }}"><i class="feather icon-dollar-sign"></i> <span>{{ __('Profit & Loss Analysis') }}</span></a>
                @endif
                @if (check_permission('report.low.stock'))
                    <a href="{{ route('report.low.stock') }}" class="{{ Route::is('report.low.stock') ? 'active-sub' : '' }}"><i class="feather icon-alert-triangle"></i> <span>{{ __('Low Stock Alerts') }}</span></a>
                @endif
                @if (check_permission('report.customer-due'))
                    <a href="{{ route('report.customer-due') }}" class="{{ Route::is('report.customer-due') ? 'active-sub' : '' }}"><i class="feather icon-user-minus"></i> <span>{{ __('Customer Receivables') }}</span></a>
                @endif
                @if (check_permission('report.supplier-due'))
                    <a href="{{ route('report.supplier-due') }}" class="{{ Route::is('report.supplier-due') ? 'active-sub' : '' }}"><i class="feather icon-user-plus"></i> <span>{{ __('Supplier Payables') }}</span></a>
                @endif
            </div>
        </div>
        @endif

        {{-- SAAS PLATFORM HUB (STRICTLY SUPERADMIN ONLY) --}}
        @if($isSuperAdmin)
        <div class="has-submenu {{ $isSaasActive ? 'open' : '' }} mb-1">
            <a href="javascript:void(0);" onclick="toggleSubmenu(this)"
                class="cursor-pointer">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('SaaS Platform Hub') }}</span>
                </div>
                <div class="flex items-center gap-1.5 flex-shrink-0">
                    <span class="sidebar-label bg-[#dfb76c] text-slate-900 text-[9px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">OWNER</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="chevron sidebar-label w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
            <div class="sidebar-submenu">
                <a href="{{ route('saas.dashboard') }}" class="{{ Route::is('saas.dashboard') ? 'active-sub' : '' }}">
                    <i class="feather icon-activity"></i> <span>{{ __('SaaS Command Center') }}</span>
                </a>
                <a href="{{ route('saas.tenants.index') }}" class="{{ Route::is('saas.tenants.*') ? 'active-sub' : '' }}">
                    <i class="feather icon-users"></i> <span>{{ __('Merchant Directory') }}</span>
                </a>
                <a href="{{ route('saas.product-importer.index') }}" class="{{ Route::is('saas.product-importer.*') ? 'active-sub' : '' }} flex items-center justify-between">
                    <div class="flex items-center gap-2 overflow-hidden">
                        <i class="feather icon-upload-cloud text-amber-300"></i> <span class="truncate">{{ __('AI Product Importer') }}</span>
                    </div>
                    <span class="sidebar-label bg-[#dfb76c] text-slate-900 text-[9px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">AI</span>
                </a>
                <a href="{{ route('saas.plans.index') }}" class="{{ Route::is('saas.plans.*') ? 'active-sub' : '' }}">
                    <i class="feather icon-layers"></i> <span>{{ __('Subscription Plans') }}</span>
                </a>
                <a href="{{ route('saas.billing.index') }}" class="{{ Route::is('saas.billing.*') ? 'active-sub' : '' }}">
                    <i class="feather icon-credit-card"></i> <span>{{ __('Billing Ledger') }}</span>
                </a>
                <a href="{{ route('saas.landing-products.index') }}" class="{{ Route::is('saas.landing-products.*') ? 'active-sub' : '' }}">
                    <i class="feather icon-shopping-bag text-emerald-400"></i> <span>{{ __('Hardware & Landing Prices') }}</span>
                </a>
                <a href="{{ route('saas.pricing') }}" target="_blank">
                    <i class="feather icon-external-link"></i> <span>{{ __('Public Pricing Page') }}</span>
                </a>
            </div>
        </div>

        {{-- Top-level Direct Link for SuperAdmin AI Product Importer --}}
        <div class="mb-1">
            <a href="{{ route('saas.product-importer.index') }}"
                class="{{ Route::is('saas.product-importer.*') ? 'active' : '' }}">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon text-[#dfb76c]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate font-semibold">{{ __('AI Product Importer') }}</span>
                </div>
                <span class="sidebar-label bg-[#dfb76c] text-slate-900 text-[9px] font-black px-1.5 py-0.5 rounded shadow-sm flex-shrink-0">EXCEL / PDF</span>
            </a>
        </div>
        @endif

        {{-- Merchant's My Subscription Link (For Shop Admin / SuperAdmin) --}}
        @if(auth()->check() && auth()->user()->isAdminOrSuperAdmin())
        <div class="mb-1">
            <a href="{{ route('saas.tenant.subscription') }}"
                class="{{ $isSubscriptionActive ? 'active' : '' }}">
                <div class="flex items-center gap-3 overflow-hidden">
                    <span class="sidebar-line-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </span>
                    <span class="sidebar-label truncate">{{ __('My Subscription') }}</span>
                </div>
                <span class="sidebar-label bg-[#dfb76c] text-slate-900 text-[9px] font-extrabold px-1.5 py-0.5 rounded shadow-sm flex-shrink-0">PRO</span>
            </a>
        </div>
        @endif

    </nav>

    {{-- Sidebar Bottom: User Profile & Direct Sign Out --}}
    <div class="p-3 border-t border-white/[0.07] bg-[#0f1217] mt-auto flex flex-col gap-2 flex-shrink-0">
        <div class="flex items-center justify-between p-2 rounded-xl bg-white/[0.03] border border-white/[0.06] hover:bg-white/[0.06] hover:border-[#dfb76c]/30 transition-all">
            <a href="{{ route('profile') }}" class="flex items-center gap-2.5 overflow-hidden flex-1 cursor-pointer no-underline group" title="{{ __('Manage Profile & Password') }}">
                <div class="relative flex-shrink-0">
                    @php
                        $sidebarUser = Auth::user();
                        $sidebarAvatarUrl = $sidebarUser ? $sidebarUser->getAvatarUrl() : \App\Models\User::buildSystemAvatarSvgDataUri('avatar:royal-navy', 'Admin');
                    @endphp
                    <img src="{{ $sidebarAvatarUrl }}" alt="{{ $sidebarUser?->name ?? 'User' }}" class="js-user-avatar-img w-8 h-8 rounded-full object-cover border border-[#dfb76c] shadow-sm group-hover:scale-105 transition-transform" style="background: #14181f;">
                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-500 rounded-full border-2 border-[#0f1217]"></span>
                </div>
                <div class="sidebar-label overflow-hidden">
                    <div class="font-semibold text-xs text-slate-200 truncate group-hover:text-[#dfb76c] transition-colors">{{ Auth::user()?->name ?? __('User') }}</div>
                    <div class="text-[10px] text-slate-400 font-mono truncate">{{ Auth::user()?->email ?? (Auth::user()?->role?->name ?? __('Admin')) }}</div>
                </div>
            </a>
            <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="sidebar-label w-7 h-7 rounded-lg bg-white/[0.04] hover:bg-rose-500/15 border border-white/10 hover:border-rose-500/30 text-slate-400 hover:text-rose-400 flex items-center justify-center transition-all cursor-pointer flex-shrink-0 ml-1.5" title="{{ __('Sign Out') }}">
                <i class="fas fa-arrow-right-from-bracket text-xs"></i>
            </button>
        </div>
        <div class="sidebar-label flex items-center justify-between px-1 text-[10px] text-slate-500 font-mono font-medium">
            <span>v3.4.2 Boutique ERP</span>
            <a class="hover:text-[#dfb76c] flex items-center gap-1 text-slate-400 transition-colors" href="tel:01721551970">
                <i class="fas fa-headset text-[10px]"></i> Support
            </a>
        </div>
    </div>

</div>

{{-- Hidden Logout Form --}}
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('modernSidebar');
        const rightbar = document.querySelector('.rightbar');
        const icon = document.getElementById('toggleIcon');
        const container = document.getElementById('containerbar');

        if (container && container.classList.contains('sidebar-none')) {
            container.classList.remove('sidebar-none');
            localStorage.setItem('sidebar_hidden', 'false');
            if (sidebar) {
                sidebar.classList.remove('mini');
                sidebar.style.display = '';
            }
            if (rightbar) {
                rightbar.classList.remove('mini');
                rightbar.style.marginLeft = window.innerWidth > 768 ? '270px' : '0';
            }
            if (icon) icon.style.transform = 'rotate(0deg)';
            localStorage.setItem('sidebarState', 'full');
            return;
        }

        if (window.innerWidth > 768) {
            if (!sidebar) return;
            const isMini = sidebar.classList.toggle('mini');
            if (rightbar) {
                rightbar.classList.toggle('mini');
                rightbar.style.marginLeft = isMini ? '80px' : '270px';
            }
            if (icon) {
                icon.style.transform = isMini ? 'rotate(180deg)' : 'rotate(0deg)';
            }
            localStorage.setItem('sidebarState', isMini ? 'mini' : 'full');
        } else {
            if (!sidebar) return;
            if (sidebar.classList.contains('mobile-open')) {
                closeMobileSidebar();
            } else {
                openMobileSidebar();
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (window.innerWidth > 768 && localStorage.getItem('sidebarState') === 'mini') {
            const sidebar = document.getElementById('modernSidebar');
            const rightbar = document.querySelector('.rightbar');
            const icon = document.getElementById('toggleIcon');
            
            sidebar.classList.add('mini');
            if (rightbar) {
                rightbar.classList.add('mini');
                rightbar.style.marginLeft = '80px';
            }
            if (icon) {
                icon.style.transform = 'rotate(180deg)';
            }
        }

        document.querySelectorAll('.has-submenu.open .sidebar-submenu').forEach(function(submenu) {
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
            submenu.style.opacity = '1';
            submenu.style.paddingTop = '2px';
            submenu.style.paddingBottom = '4px';
        });

        document.querySelectorAll('.sidebar-nav a:not([onclick])').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && link.getAttribute('href') !== '#') {
                    closeMobileSidebar();
                }
            });
        });
    });

    function toggleSubmenu(el) {
        const parent = el.closest('.has-submenu');
        const submenu = parent.querySelector('.sidebar-submenu');
        const isOpen = parent.classList.contains('open');

        if (isOpen) {
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
            submenu.offsetHeight;
            submenu.style.maxHeight = '0px';
            submenu.style.opacity = '0';
            submenu.style.paddingTop = '0';
            submenu.style.paddingBottom = '0';
            parent.classList.remove('open');
        } else {
            submenu.style.maxHeight = submenu.scrollHeight + 'px';
            submenu.style.opacity = '1';
            submenu.style.paddingTop = '2px';
            submenu.style.paddingBottom = '4px';
            parent.classList.add('open');
        }
    }

    function openMobileSidebar() {
        const sidebar = document.getElementById('modernSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.add('mobile-open');
        if (overlay) overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileSidebar() {
        const sidebar = document.getElementById('modernSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('mobile-open');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeMobileSidebar();
        }
    });
</script>