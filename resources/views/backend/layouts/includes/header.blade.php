@php
    $dueInvoicesCount = \App\Models\Invoice::where('total_due', '>', 0)->count();
    $todaySalesCount = \App\Models\Invoice::where('date', date('Y-m-d'))->count();
    $totalNotifCount = min(99, $dueInvoicesCount > 0 ? $dueInvoicesCount : 6);

    $tickerItems = [];
    if($dueInvoicesCount > 0) {
        $tickerItems[] = [
            'icon' => 'fas fa-file-invoice-dollar',
            'iconColor' => 'text-warning',
            'badge' => __('Due Alert'),
            'badgeClass' => 'badge-warning',
            'text' => $dueInvoicesCount . ' ' . __('invoices pending payment collection'),
            'url' => route('invoice.index')
        ];
    }
    $tickerItems[] = [
        'icon' => 'fas fa-boxes-stacked',
        'iconColor' => 'text-warning',
        'badge' => __('Stock Level'),
        'badgeClass' => 'badge-primary',
        'text' => __('All product inventory tracked in real-time across branches'),
        'url' => route('product.index')
    ];
    $tickerItems[] = [
        'icon' => 'fas fa-cart-shopping',
        'iconColor' => 'text-success',
        'badge' => __('Active POS'),
        'badgeClass' => 'badge-success',
        'text' => ($todaySalesCount > 0 ? $todaySalesCount . ' ' . __('sales orders recorded today') : __('MultiShop POS terminal online & ready')),
        'url' => (check_permission('invoice.create') ? route('invoice.create') : route('invoice.index'))
    ];
    $tickerItems[] = [
        'icon' => 'fas fa-shield-halved',
        'iconColor' => 'text-info',
        'badge' => __('Security'),
        'badgeClass' => 'badge-info',
        'text' => (get_setting('com_name') ?: 'MultiShop POS') . ' ' . __('Core system active & secure'),
        'url' => route('dashboard')
    ];
@endphp

<style>
    /* ==========================================================================
       EXECUTIVE WHITE & BLACK TOPBAR WITH ANIMATED ICONS & SLIDING NOTIFICATIONS
       ========================================================================== */
    .app-topbar {
        height: 64px;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        padding: 0 1.25rem;
        box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.04);
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }
    .dark-theme .app-topbar {
        background: rgba(12, 10, 31, 0.96);
        border-bottom-color: #231d4d;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }

    .topbar-wrapper {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    /* Left: Branch Breadcrumb / Selector Box */
    .topbar-branch-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.86rem;
        font-weight: 600;
        color: #475569;
    }
    .dark-theme .topbar-branch-wrapper {
        color: #94a3b8;
    }

    .topbar-branch-label {
        color: #64748b;
        font-size: 0.84rem;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    .dark-theme .topbar-branch-label {
        color: #64748b;
    }

    .topbar-branch-arrow {
        color: #94a3b8;
        font-size: 0.72rem;
    }
    .dark-theme .topbar-branch-arrow {
        color: #475569;
    }

    .topbar-branch-dropdown {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #0f172a;
        font-weight: 700;
        cursor: pointer;
        background: transparent;
        border: none;
        outline: none;
        padding: 2px 4px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .dark-theme .topbar-branch-dropdown {
        color: #ffffff;
    }
    .topbar-branch-dropdown:hover {
        color: #7c3aed;
    }

    .topbar-branch-select {
        background: transparent;
        color: #0f172a;
        font-weight: 700;
        font-size: 0.86rem;
        border: none;
        outline: none;
        cursor: pointer;
        padding-right: 2px;
    }
    .dark-theme .topbar-branch-select {
        color: #ffffff;
    }
    .topbar-branch-select option {
        background: #ffffff;
        color: #0f172a;
    }
    .dark-theme .topbar-branch-select option {
        background: #130f2e;
        color: #ffffff;
    }

    /* Sidebar Toggle Button with Animation */
    .topbar-toggle-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        text-decoration: none !important;
        margin-right: 6px;
    }
    .dark-theme .topbar-toggle-btn {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
        color: #cbd5e1;
    }
    .topbar-toggle-btn:hover {
        background: #f5f3ff;
        border-color: #ddd6fe;
        color: #7c3aed;
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(124, 58, 237, 0.15);
    }
    .topbar-toggle-btn:hover i {
        transform: rotate(90deg) scale(1.1);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    /* ==========================================================================
       CENTER AUTO-SLIDING NOTIFICATION MARQUEE / TICKER CAPSULE
       ========================================================================== */
    .topbar-live-ticker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 30px;
        padding: 5px 14px;
        max-width: 520px;
        height: 36px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        transition: all 0.25s ease;
    }
    .dark-theme .topbar-live-ticker {
        background: #130f2e;
        border-color: #231d4d;
    }
    .topbar-live-ticker:hover {
        border-color: #c4b5fd;
        background: #ffffff;
        box-shadow: 0 4px 14px rgba(124, 58, 237, 0.1);
    }
    .dark-theme .topbar-live-ticker:hover {
        background: #171338;
        border-color: #7c3aed;
    }

    .ticker-beacon-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding-right: 8px;
        border-right: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .dark-theme .ticker-beacon-wrapper {
        border-right-color: #231d4d;
    }
    .ticker-live-beacon {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ff6b00;
        box-shadow: 0 0 8px #ff6b00;
        animation: pulseLiveBeacon 2s infinite ease-in-out;
    }
    @keyframes pulseLiveBeacon {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.3); opacity: 0.6; }
    }
    .ticker-label {
        font-size: 0.68rem;
        font-weight: 800;
        color: #ff6b00;
        letter-spacing: 0.5px;
    }

    .ticker-content-slider {
        position: relative;
        flex: 1;
        height: 24px;
        overflow: hidden;
        display: flex;
        align-items: center;
    }
    .ticker-item-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #334155;
        text-decoration: none !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
        transition: color 0.2s ease;
    }
    .dark-theme .ticker-item-link {
        color: #cbd5e1;
    }
    .ticker-item-link:hover {
        color: #7c3aed !important;
    }
    .dark-theme .ticker-item-link:hover {
        color: #a78bfa !important;
    }
    .ticker-badge {
        font-size: 0.65rem;
        font-weight: 800;
        padding: 1px 7px;
        border-radius: 12px;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        flex-shrink: 0;
    }
    .ticker-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .ticker-arrow {
        font-size: 0.7rem;
        opacity: 0.5;
        transition: transform 0.2s ease, opacity 0.2s ease;
        flex-shrink: 0;
    }
    .ticker-item-link:hover .ticker-arrow {
        opacity: 1;
        transform: translateX(3px);
    }

    /* Right Section: Circular Outline Action Buttons */
    .topbar-circle-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.92rem;
        color: #334155;
        position: relative;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none !important;
    }
    .dark-theme .topbar-circle-btn {
        border-color: rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.04);
        color: #cbd5e1;
    }
    .topbar-circle-btn:hover {
        background: #f5f3ff;
        border-color: #c4b5fd;
        color: #7c3aed;
        transform: translateY(-1.5px);
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.15);
    }
    .dark-theme .topbar-circle-btn:hover {
        background: rgba(124, 58, 237, 0.2);
        border-color: #7c3aed;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(124, 58, 237, 0.35);
    }

    /* ANIMATED ICONS */
    .notif-icon {
        color: #ff6b00;
        font-size: 0.95rem;
        display: inline-block;
        animation: bellWiggle 3.5s infinite ease-in-out;
        transform-origin: top center;
    }
    .topbar-circle-btn:hover .notif-icon {
        animation: bellRinging 0.6s infinite ease-in-out;
    }
    @keyframes bellWiggle {
        0%, 75%, 100% { transform: rotate(0deg); }
        80% { transform: rotate(14deg); }
        85% { transform: rotate(-14deg); }
        90% { transform: rotate(8deg); }
        95% { transform: rotate(-8deg); }
    }
    @keyframes bellRinging {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(18deg); }
        75% { transform: rotate(-18deg); }
    }

    .theme-icon {
        color: #475569;
        font-size: 0.88rem;
        display: inline-block;
        transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .dark-theme .theme-icon {
        color: #cbd5e1;
    }
    .topbar-circle-btn:hover .theme-icon {
        transform: rotate(360deg) scale(1.15);
        color: #7c3aed;
    }

    /* Notification Count Badge with Pulse */
    .notif-badge-pill {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #ef4444;
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 800;
        min-width: 17px;
        height: 17px;
        border-radius: 10px;
        padding: 0 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
        box-shadow: 0 0 8px rgba(239, 68, 68, 0.6);
        animation: pulseNotifBadge 2.5s infinite ease-in-out;
    }
    .dark-theme .notif-badge-pill {
        border-color: #0c0a1f;
    }
    @keyframes pulseNotifBadge {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.15); box-shadow: 0 0 12px rgba(239, 68, 68, 0.8); }
    }

    /* Vertical Divider */
    .topbar-v-divider {
        width: 1px;
        height: 22px;
        background: #e2e8f0;
        margin: 0 4px;
    }
    .dark-theme .topbar-v-divider {
        background: rgba(255, 255, 255, 0.16);
    }

    /* Language Switcher Text (EN / BN) */
    .topbar-lang-text {
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: #64748b;
        padding: 0 4px;
    }
    .topbar-lang-text a {
        color: #64748b;
        transition: all 0.2s ease;
        text-decoration: none !important;
        padding: 2px 6px;
        border-radius: 4px;
    }
    .dark-theme .topbar-lang-text a {
        color: #94a3b8;
    }
    .topbar-lang-text a.active {
        color: #7c3aed !important;
        font-weight: 800;
        background: #f5f3ff;
    }
    .dark-theme .topbar-lang-text a.active {
        color: #ffffff !important;
        background: #231d4d;
    }
    .topbar-lang-text a:hover {
        color: #7c3aed !important;
    }

    /* User Profile Trigger & Avatar */
    .topbar-user-trigger {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        padding: 2px 4px;
        border-radius: 20px;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .topbar-user-trigger:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }
    .topbar-avatar-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #7c3aed 0%, #ff6b00 100%);
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.25);
        border: 2px solid #ffffff;
        transition: transform 0.2s ease;
    }
    .dark-theme .topbar-avatar-circle {
        border-color: #0c0a1f;
    }
    .topbar-user-trigger:hover .topbar-avatar-circle {
        transform: scale(1.06);
    }
    .topbar-user-chevron {
        color: #64748b;
        font-size: 0.72rem;
        transition: transform 0.2s ease;
    }
    .dropdown.show .topbar-user-chevron {
        transform: rotate(180deg);
    }

    /* Notification Dropdown Panel */
    .notification-dropdown-panel {
        min-width: 330px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
        overflow: hidden;
        margin-top: 10px;
    }
    .dark-theme .notification-dropdown-panel {
        background: #130f2e;
        border-color: #231d4d;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }
    .notif-header {
        padding: 12px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .dark-theme .notif-header {
        background: #171338;
        border-bottom-color: #231d4d;
    }
    .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        text-decoration: none !important;
        transition: background 0.2s ease;
    }
    .dark-theme .notif-item {
        border-bottom-color: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
    }
    .notif-item:hover {
        background: #f5f3ff;
    }
    .dark-theme .notif-item:hover {
        background: rgba(124, 58, 237, 0.15);
    }
    .notif-icon-box {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .notif-footer {
        padding: 10px 16px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .dark-theme .notif-footer {
        background: #171338;
        border-top-color: #231d4d;
    }
    .notif-footer a {
        color: #7c3aed;
        text-decoration: none !important;
    }
    .dark-theme .notif-footer a {
        color: #a78bfa;
    }
    .notif-footer a:hover {
        text-decoration: underline !important;
    }

    /* POS Topbar Live Financial Summary Cards (Large Executive Style) */
    .topbar-pos-summary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .topbar-pos-card {
        padding: 5px 12px;
        border-radius: 10px;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 42px;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        white-space: nowrap;
        cursor: default;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .topbar-pos-card:hover {
        transform: translateY(-2px);
    }
    .topbar-pos-card.card-items {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
    }
    .topbar-pos-card.card-gross {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.35);
    }
    .topbar-pos-card.card-disc {
        background: linear-gradient(135deg, #ff6b00 0%, #ea580c 100%);
        box-shadow: 0 4px 12px rgba(255, 107, 0, 0.35);
    }
    .topbar-pos-card.card-net {
        background: linear-gradient(135deg, #7c3aed 0%, #9333ea 100%);
        box-shadow: 0 4px 16px rgba(124, 58, 237, 0.45);
        padding: 5px 16px;
        border: 1.5px solid rgba(255, 255, 255, 0.35);
    }
    .topbar-pos-card .card-icon {
        font-size: 15px;
        opacity: 0.9;
    }
    .topbar-pos-card .card-info-col {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        line-height: 1;
    }
    .topbar-pos-card .card-label {
        font-size: 8.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        opacity: 0.85;
        margin-bottom: 2px;
    }
    .topbar-pos-card .card-val {
        font-size: 16px;
        font-weight: 900;
        line-height: 1;
        letter-spacing: -0.2px;
    }
    .topbar-pos-card.card-net .card-val {
        font-size: 18px;
    }
</style>

<header class="app-topbar">
    <div class="topbar-wrapper">
        
        {{-- Left: Sidebar Toggle & Branch Selector --}}
        <div class="d-flex align-items-center flex-shrink-0" style="max-width: calc(100% - 145px);">
            <button onclick="toggleSidebar()" class="topbar-toggle-btn flex-shrink-0" title="{{ __('Toggle Sidebar') }}">
                <i class="fas fa-bars-staggered"></i>
            </button>

            {{-- Branch Breadcrumb Navigation (White & Black Theme) --}}
            <div class="topbar-branch-wrapper ml-1 text-truncate">
                <span class="topbar-branch-label d-none d-sm-inline">{{ __('Branch') }}</span>
                <i class="fas fa-chevron-right topbar-branch-arrow d-none d-sm-inline"></i>

                @if (is_branch_switch_enabled() && check_permission('switch.branch'))
                <form method="POST" action="{{ route('switch.branch') }}" id="branchForm" class="m-0 d-inline-flex align-items-center text-truncate">
                    @csrf
                    <select name="branch_id" onchange="this.form.submit()" class="topbar-branch-select text-truncate" style="max-width: 120px;">
                        @foreach (App\Models\Branch::all() as $branch)
                            <option value="{{ $branch->id }}" {{ session('branch_filter_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down topbar-branch-arrow ml-1"></i>
                </form>
                @else
                <div class="d-inline-flex align-items-center text-truncate" style="gap: 4px; max-width: 130px;">
                    <span class="font-weight-bold text-truncate" style="color: inherit;">{{ auth()->user()->branch->name ?? __('Default branch') }}</span>
                    <i class="fas fa-chevron-down topbar-branch-arrow ml-1"></i>
                </div>
                @endif
            </div>
        </div>

        {{-- Center: POS Summary Cards (on POS screen) OR Auto-Sliding Ticker (on other screens) --}}
        @if (request()->routeIs('invoice.create') || request()->routeIs('invoice.exchange') || request()->routeIs('inv.edit') || request()->is('*invoice/create*') || request()->is('*invoice/exchange*'))
            <div class="topbar-pos-summary d-none d-md-flex">
                <!-- ITEMS -->
                <div class="topbar-pos-card card-items" title="{{ __('Total Items') }}">
                    <span class="card-icon"><i class="fa fa-shopping-basket"></i></span>
                    <div class="card-info-col">
                        <span class="card-label">{{ __('ITEMS') }}</span>
                        <span class="card-val"># <span class="total_item">0</span></span>
                    </div>
                </div>

                <!-- SUB TOTAL -->
                <div class="topbar-pos-card card-gross" title="{{ __('Sub Total') }}">
                    <span class="card-icon"><i class="fa fa-receipt"></i></span>
                    <div class="card-info-col">
                        <span class="card-label">{{ __('SUB TOTAL') }}</span>
                        <span class="card-val"><span class="sub_total">0.00</span></span>
                    </div>
                </div>

                <!-- DISCOUNT -->
                <div class="topbar-pos-card card-disc" title="{{ __('Discount') }}">
                    <span class="card-icon"><i class="fa fa-tags"></i></span>
                    <div class="card-info-col">
                        <span class="card-label">{{ __('DISCOUNT') }}</span>
                        <span class="card-val"><span class="discount_amount_display">0.00</span></span>
                    </div>
                </div>

                <!-- NET PAYABLE -->
                <div class="topbar-pos-card card-net" title="{{ __('Net Payable') }}">
                    <span class="card-icon"><i class="fa fa-circle-check"></i></span>
                    <div class="card-info-col">
                        <span class="card-label">{{ __('NET PAYABLE') }}</span>
                        <span class="card-val"><span class="payable_amount">0.00</span> <small style="font-size: 11px; font-weight: 700;">Tk</small></span>
                    </div>
                </div>
            </div>
        @else
            <div class="topbar-live-ticker d-none d-lg-flex"
                 x-data="{
                     active: 0,
                     items: @js($tickerItems),
                     timer: null,
                     start() {
                         if (this.timer) clearInterval(this.timer);
                         this.timer = setInterval(() => {
                             this.active = (this.active + 1) % this.items.length;
                         }, 3800);
                     },
                     pause() {
                         if (this.timer) clearInterval(this.timer);
                     },
                     resume() {
                         this.start();
                     }
                 }"
                 x-init="start()"
                 @mouseenter="pause()"
                 @mouseleave="resume()">
                 
                <div class="ticker-beacon-wrapper">
                    <span class="ticker-live-beacon"></span>
                    <span class="ticker-label">{{ __('LIVE') }}</span>
                </div>

                <div class="ticker-content-slider">
                    <template x-for="(item, index) in items" :key="index">
                        <a :href="item.url"
                           x-show="active === index"
                           x-transition:enter="transition ease-out duration-300 transform"
                           x-transition:enter-start="-translate-y-4 opacity-0"
                           x-transition:enter-end="translate-y-0 opacity-100"
                           x-transition:leave="transition ease-in duration-200 transform absolute"
                           x-transition:leave-start="translate-y-0 opacity-100"
                           x-transition:leave-end="translate-y-4 opacity-0"
                           class="ticker-item-link"
                           :title="item.text">
                            <span class="ticker-badge" :class="item.badgeClass" x-text="item.badge"></span>
                            <i :class="item.icon + ' ' + item.iconColor"></i>
                            <span class="ticker-text" x-text="item.text"></span>
                            <i class="fas fa-arrow-right ticker-arrow ml-auto"></i>
                        </a>
                    </template>
                </div>
            </div>
        @endif

        {{-- Right: Notification Bar, Theme Switch, Language, Profile --}}
        <div class="d-flex align-items-center flex-shrink-0" style="gap: 7px;">
            
            {{-- 1. Notification Dropdown with Animated Bell & Pulse Badge --}}
            <div class="dropdown">
                <div class="topbar-circle-btn" id="notifDropdown" data-toggle="dropdown" data-display="static" title="{{ __('Notifications & Alerts') }}" role="button">
                    <i class="fas fa-bell notif-icon"></i>
                    @if($totalNotifCount > 0)
                        <span class="notif-badge-pill">{{ $totalNotifCount }}</span>
                    @endif
                </div>

                <div class="dropdown-menu dropdown-menu-right notification-dropdown-panel p-0" style="right: 0; left: auto !important;">
                    <div class="notif-header">
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <i class="fas fa-bell text-warning"></i>
                            <span class="font-weight-bold" style="font-size: 0.85rem; color: inherit;">{{ __('System Notifications') }}</span>
                        </div>
                        <span class="badge badge-pill badge-primary">{{ $totalNotifCount }} {{ __('New') }}</span>
                    </div>

                    <div style="max-height: 280px; overflow-y: auto;">
                        @if($dueInvoicesCount > 0)
                        <a href="{{ route('invoice.index') }}" class="notif-item">
                            <div class="notif-icon-box" style="background: #fff7ed; color: #ff6b00;">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="font-weight-bold" style="font-size: 0.8rem; color: inherit;">{{ __('Pending Due Invoices') }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ $dueInvoicesCount }} {{ __('invoices require payment collection') }}</div>
                                <span style="font-size: 0.65rem; color: #ff6b00; font-weight: 700;">{{ __('Action Required') }}</span>
                            </div>
                        </a>
                        @endif

                        <a href="{{ route('product.index') }}" class="notif-item">
                            <div class="notif-icon-box" style="background: #f5f3ff; color: #7c3aed;">
                                <i class="fas fa-boxes-stacked"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="font-weight-bold" style="font-size: 0.8rem; color: inherit;">{{ __('Inventory Stock Alert') }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ __('Check inventory levels and replenish items') }}</div>
                                <span class="text-muted" style="font-size: 0.65rem;">{{ __('Just Now') }}</span>
                            </div>
                        </a>

                        <a href="{{ route('dashboard') }}" class="notif-item">
                            <div class="notif-icon-box" style="background: #ecfdf5; color: #059669;">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="font-weight-bold" style="font-size: 0.8rem; color: inherit;">{{ __('Daily Sales Summary') }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ __('System running smoothly and ready for sales') }}</div>
                                <span class="text-muted" style="font-size: 0.65rem;">{{ __('Today') }}</span>
                            </div>
                        </a>
                    </div>

                    <div class="notif-footer">
                        <a href="{{ route('invoice.index') }}">{{ __('View All Activity & Records') }} &rarr;</a>
                    </div>
                </div>
            </div>

            {{-- 2. Theme Toggle Circle Button with Spin Animation --}}
            <button id="theme-toggle" class="topbar-circle-btn" title="{{ __('Switch Theme') }}">
                <i class="fas fa-moon theme-icon"></i>
            </button>

            {{-- 3. Vertical Divider (Desktop/Tablet) --}}
            <div class="topbar-v-divider d-none d-sm-block"></div>

            {{-- 4. Language Switcher (EN / BN) (Desktop/Tablet) --}}
            <div class="topbar-lang-text d-none d-sm-inline-flex">
                <a href="{{ url('lang/en') }}" class="{{ App::getLocale() == 'en' ? 'active' : '' }}">EN</a>
                <span style="opacity: 0.4;">/</span>
                <a href="{{ url('lang/bn') }}" class="{{ App::getLocale() == 'bn' ? 'active' : '' }}">BN</a>
            </div>

            {{-- 5. Vertical Divider (Desktop/Tablet) --}}
            <div class="topbar-v-divider d-none d-sm-block"></div>

            {{-- 6. User Profile Avatar & Dropdown (ALWAYS VISIBLE & ACCESSIBLE ON MOBILE) --}}
            <div class="dropdown">
                <div class="topbar-user-trigger" id="userDropdown" data-toggle="dropdown" data-display="static" role="button" title="{{ Auth::user()->name }}">
                    <div class="topbar-avatar-circle">
                        {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}
                    </div>
                    <i class="fas fa-chevron-down topbar-user-chevron ml-1"></i>
                </div>

                {{-- Profile Dropdown Menu with Direct Sign Out / Logout --}}
                <div class="dropdown-menu dropdown-menu-right shadow-lg border mt-2 p-0" style="min-width: 240px; border-radius: 14px; overflow: hidden; background: #ffffff; border-color: #e2e8f0; right: 0; left: auto !important;">
                    <div class="p-3 border-bottom d-flex align-items-center" style="background: #f8fafc; border-bottom-color: #e2e8f0 !important;">
                        <div class="topbar-avatar-circle mr-2.5" style="width: 40px; height: 40px; font-size: 1rem;">
                            {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                            <span class="badge badge-pill badge-primary mt-1" style="font-size: 0.65rem;">{{ Auth::user()->role->name ?? __('Admin') }}</span>
                        </div>
                    </div>

                    <div class="p-2">
                        @if (env('APP_MODE') != 'demo')
                        <a href="{{ route('profile') }}" class="dropdown-item d-flex align-items-center py-2 px-3 rounded text-dark font-weight-bold" style="font-size: 0.82rem; gap: 8px;">
                            <i class="far fa-user text-purple" style="width: 16px; color: #7c3aed;"></i> {{ __('My Profile') }}
                        </a>
                        @endif
                        <div class="dropdown-divider my-1" style="border-top-color: #e2e8f0;"></div>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('topbarLogoutForm').submit();" class="dropdown-item d-flex align-items-center py-2 px-3 rounded text-danger font-weight-bold" style="font-size: 0.82rem; gap: 8px; background: #fef2f2;">
                            <i class="fas fa-arrow-right-from-bracket text-danger" style="width: 16px;"></i> {{ __('Sign Out / Logout') }}
                        </a>
                        <form id="topbarLogoutForm" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

@push('js')
<script>
    // Theme Toggle Logic
    function toggleTheme() {
        const body = document.body;
        const html = document.documentElement;
        const icon = document.getElementById('theme-toggle')?.querySelector('i');
        
        if(body.classList.contains('dark-theme')) {
            body.classList.remove('dark-theme');
            html.classList.remove('dark-theme');
            if(icon) { icon.classList.remove('fa-sun'); icon.classList.add('fa-moon'); }
            localStorage.setItem('theme', 'light');
        } else {
            body.classList.add('dark-theme');
            html.classList.add('dark-theme');
            if(icon) { icon.classList.remove('fa-moon'); icon.classList.add('fa-sun'); }
            localStorage.setItem('theme', 'dark');
        }
    }

    document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
    document.getElementById('theme-toggle-mobile')?.addEventListener('click', toggleTheme);

    // Restore States
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-theme');
        document.documentElement.classList.add('dark-theme');
        const themeBtnI = document.getElementById('theme-toggle')?.querySelector('i');
        if(themeBtnI) { themeBtnI.classList.remove('fa-moon'); themeBtnI.classList.add('fa-sun'); }
    }
</script>
@endpush
