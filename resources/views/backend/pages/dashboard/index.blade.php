@extends('backend.layouts.master')
@section('page-title', __('Command Center Dashboard'))

@php
    $statusCounts = $data['status_counts'] ?? ['approved' => 0, 'processing' => 0, 'delivered' => 0, 'cancelled' => 0];
    $sourcesData = $data['sources'] ?? ['web' => 0, 'pos' => 0];
    $monthlySalesData = $monthly_sales ?? array_fill(0, 12, 0);
    $monthlyPurchasesData = $monthly_purchases ?? array_fill(0, 12, 0);
@endphp

@push('css')
<style>
    /* ==========================================================================
       ECOMDRIVE COMMAND CENTER DASHBOARD STYLES (DARK BURNT ORANGE & CHARCOAL)
       ========================================================================== */
    :root {
        --cc-brand-orange: #872c00;
        --cc-accent-orange: #ff6b00;
        --cc-orange-hover: #9e3602;
        --cc-orange-light: #fff7ed;
        --cc-emerald: #10b981;
        --cc-emerald-light: #ecfdf5;
        --cc-bg-card: #ffffff;
        --cc-border: #e2e8f0;
        --cc-text-dark: #0f172a;
        --cc-text-muted: #64748b;
        --cc-subnav-bg: #f8fafc;
    }

    .dark-theme {
        --cc-brand-orange: #ff6b00;
        --cc-accent-orange: #ff8c3a;
        --cc-orange-hover: #872c00;
        --cc-orange-light: rgba(255, 107, 0, 0.12);
        --cc-emerald: #10b981;
        --cc-emerald-light: rgba(16, 185, 129, 0.15);
        --cc-bg-card: #18120e;
        --cc-border: #2e2118;
        --cc-text-dark: #f8fafc;
        --cc-text-muted: #94a3b8;
        --cc-subnav-bg: #140e0b;
    }

    .cc-dashboard-wrapper {
        color: var(--cc-text-dark);
        padding-bottom: 2.5rem;
    }

    /* ==========================================================================
       1. SUB-HEADER COMMAND STRIP (TABS + DHAKA TIME + PERIOD FILTER + REFRESH)
       ========================================================================== */
    .cc-command-strip {
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        border-radius: 14px;
        padding: 8px 14px;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .cc-nav-tabs {
        display: flex;
        align-items: center;
        gap: 4px;
        overflow-x: auto;
        padding-bottom: 2px;
        margin: 0;
        list-style: none;
    }
    .cc-nav-tabs::-webkit-scrollbar {
        height: 3px;
    }
    .cc-nav-tabs::-webkit-scrollbar-thumb {
        background: var(--cc-border);
        border-radius: 4px;
    }

    .cc-nav-tab-btn {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        background: transparent;
        border: 1px solid transparent;
        padding: 6px 13px;
        border-radius: 8px;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .cc-nav-tab-btn:hover {
        color: var(--cc-text-dark);
        background: rgba(135, 44, 0, 0.06);
    }
    .dark-theme .cc-nav-tab-btn:hover {
        background: rgba(255, 107, 0, 0.12);
        color: #ffffff;
    }
    .cc-nav-tab-btn.active {
        background: #872c00;
        color: #ffffff !important;
        border-color: #872c00;
        box-shadow: 0 2px 8px rgba(135, 44, 0, 0.28);
    }
    .dark-theme .cc-nav-tab-btn.active {
        background: #ff6b00;
        border-color: #ff6b00;
        color: #ffffff !important;
        box-shadow: 0 2px 10px rgba(255, 107, 0, 0.4);
    }

    /* Right Command Controls (Dhaka Time, Filter, Refresh) */
    .cc-strip-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    /* Dhaka Time Badge */
    .dhaka-time-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        background: #ffffff;
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 700;
    }
    .dark-theme .dhaka-time-badge {
        background: #1c140f;
    }
    .dhaka-pulse-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--cc-emerald);
        box-shadow: 0 0 8px var(--cc-emerald);
        animation: pulseDhaka 2s infinite ease-in-out;
    }
    @keyframes pulseDhaka {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.3); opacity: 0.6; }
    }
    .dhaka-label {
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: var(--cc-text-muted);
    }
    .dhaka-clock-val {
        color: var(--cc-text-dark);
        font-family: monospace;
        font-weight: 800;
    }

    /* Date Period Filter Dropdown Pill */
    .cc-filter-dropdown-box {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 0.78rem;
        font-weight: 700;
        position: relative;
    }
    .dark-theme .cc-filter-dropdown-box {
        background: #1c140f;
    }
    .cc-filter-select {
        background: transparent;
        border: none;
        outline: none;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--cc-text-dark);
        cursor: pointer;
        padding-right: 2px;
    }
    .dark-theme .cc-filter-select option {
        background: #18120e;
        color: #ffffff;
    }

    /* Refresh Button */
    .btn-dash-refresh {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid var(--cc-border);
        color: var(--cc-text-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .dark-theme .btn-dash-refresh {
        background: #1c140f;
        color: #cbd5e1;
    }
    .btn-dash-refresh:hover {
        background: var(--cc-orange-light);
        border-color: #ffedd5;
        color: #872c00;
        transform: rotate(180deg);
    }
    .dark-theme .btn-dash-refresh:hover {
        background: #872c00;
        border-color: #ff6b00;
        color: #ffffff;
    }

    /* ==========================================================================
       2. 4-TIER KPI METRIC CARDS (ECOMDRIVE STYLE WITH DROPDOWN & GROWTH)
       ========================================================================== */
    .cc-kpi-card {
        background: var(--cc-bg-card);
        border: 1px solid var(--cc-border);
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .cc-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(135, 44, 0, 0.08);
        border-color: #fed7aa;
    }
    .dark-theme .cc-kpi-card:hover {
        border-color: #872c00;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    }

    .kpi-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }
    .kpi-card-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        text-transform: capitalize;
    }
    .kpi-mini-period-select {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        border-radius: 6px;
        padding: 2px 6px;
        outline: none;
        cursor: pointer;
    }
    .dark-theme .kpi-mini-period-select {
        background: #231913;
        color: #cbd5e1;
    }

    .kpi-metric-val {
        font-size: 1.65rem;
        font-weight: 900;
        color: var(--cc-text-dark);
        letter-spacing: -0.5px;
        line-height: 1.15;
        margin: 0.4rem 0 0.75rem 0;
    }

    .kpi-growth-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.74rem;
        font-weight: 600;
    }
    .kpi-growth-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 800;
    }
    .kpi-growth-pill.positive {
        background: var(--cc-emerald-light);
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .dark-theme .kpi-growth-pill.positive {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
        border-color: rgba(16, 185, 129, 0.35);
    }
    .kpi-growth-pill.negative {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }
    .dark-theme .kpi-growth-pill.negative {
        background: rgba(239, 68, 68, 0.2);
        color: #f87171;
        border-color: rgba(239, 68, 68, 0.35);
    }
    .kpi-prev-text {
        color: var(--cc-text-muted);
        font-size: 0.72rem;
    }

    /* ==========================================================================
       3. BENTO DONUT CHARTS & VISUALIZATIONS SECTION
       ========================================================================== */
    .cc-bento-card {
        background: var(--cc-bg-card);
        border: 1px solid var(--cc-border);
        border-radius: 14px;
        padding: 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        margin-bottom: 1.25rem;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .cc-bento-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        padding-bottom: 0.9rem;
        border-bottom: 1px solid var(--cc-border);
        margin-bottom: 1rem;
    }
    .cc-bento-title {
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--cc-text-dark);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Sub-tabs for Web Orders vs Incomplete */
    .bento-subtab-group {
        display: inline-flex;
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        padding: 3px;
        gap: 3px;
    }
    .dark-theme .bento-subtab-group {
        background: #140e0b;
    }
    .bento-subtab-btn {
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        background: transparent;
        border: none;
        padding: 4px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .bento-subtab-btn.active {
        background: #ffffff;
        color: #872c00;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
    }
    .dark-theme .bento-subtab-btn.active {
        background: #231913;
        color: #ff8c3a;
    }

    /* View Toggle Pill (Chart vs Table) */
    .bento-view-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--cc-text-muted);
    }
    .view-toggle-pill-wrap {
        display: inline-flex;
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        padding: 2px;
        gap: 2px;
    }
    .dark-theme .view-toggle-pill-wrap {
        background: #140e0b;
    }
    .view-toggle-btn {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        background: transparent;
        border: none;
        padding: 3px 8px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .view-toggle-btn.active {
        background: #872c00;
        color: #ffffff;
    }
    .dark-theme .view-toggle-btn.active {
        background: #ff6b00;
        color: #ffffff;
    }

    /* Donut Chart Container & Center Overlays */
    .donut-chart-container {
        position: relative;
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .donut-center-info {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        pointer-events: none;
    }
    .donut-center-count {
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--cc-text-dark);
        line-height: 1;
        letter-spacing: -0.5px;
    }
    .donut-center-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-top: 3px;
    }

    /* Legends Below Donut */
    .bento-legend-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-top: 1rem;
        padding-top: 0.85rem;
        border-top: 1px dashed var(--cc-border);
    }
    .bento-legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--cc-text-muted);
        padding: 4px 8px;
        border-radius: 6px;
        background: var(--cc-subnav-bg);
    }
    .dark-theme .bento-legend-item {
        background: #140e0b;
    }
    .legend-color-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
    .legend-color-dot.approved { background: #10b981; }
    .legend-color-dot.processing { background: #ff6b00; }
    .legend-color-dot.delivered { background: #3b82f6; }
    .legend-color-dot.cancelled { background: #ef4444; }
    .legend-color-dot.web { background: #872c00; }
    .legend-color-dot.pos { background: #10b981; }

    /* Orders by Source Table View */
    .bento-table-view {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.8rem;
    }
    .bento-table-view th {
        font-size: 0.72rem;
        font-weight: 800;
        color: var(--cc-text-muted);
        text-transform: uppercase;
        padding: 8px 10px;
        border-bottom: 1px solid var(--cc-border);
    }
    .bento-table-view td {
        padding: 10px;
        border-bottom: 1px solid var(--cc-border);
        font-weight: 600;
    }

    /* ==========================================================================
       4. ANALYTICS & OPERATIONS CARDS
       ========================================================================== */
    .dash-section-card {
        background: var(--cc-bg-card);
        border: 1px solid var(--cc-border);
        border-radius: 14px;
        padding: 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        margin-bottom: 1.25rem;
    }

    .dash-table {
        width: 100%;
        margin-bottom: 0;
        font-size: 0.82rem;
    }
    .dash-table th {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--cc-text-muted);
        border-bottom: 1px solid var(--cc-border);
        padding: 9px 12px;
    }
    .dash-table td {
        padding: 10px 12px;
        vertical-align: middle;
        border-bottom: 1px solid var(--cc-border);
    }

    .badge-status-pill {
        font-size: 0.68rem;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
    }
    .badge-status-pill.success { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .badge-status-pill.warning { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
    .badge-status-pill.danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .badge-status-pill.info { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

    /* Operational Hub Mini Cards */
    .op-stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        border-radius: 10px;
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        margin-bottom: 8px;
        text-decoration: none !important;
        color: var(--cc-text-dark);
        transition: all 0.2s ease;
    }
    .op-stat-card:hover {
        background: var(--cc-bg-card);
        border-color: #872c00;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(135, 44, 0, 0.08);
        color: #872c00;
    }

    /* Tab Content Transitions */
    .tab-content-panel {
        display: none;
        animation: fadeInTab 0.2s ease-in-out;
    }
    .tab-content-panel.active {
        display: block;
    }
    @keyframes fadeInTab {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')
<div class="pos-dash-wrapper cc-dashboard-wrapper">
    
    {{-- ==========================================================================
         1. SUB-HEADER COMMAND STRIP (TABS, DHAKA TIME, PERIOD SELECTOR, REFRESH)
         ========================================================================== --}}
    <div class="cc-command-strip">
        {{-- Left: Sub-Navigation Tabs --}}
        <ul class="cc-nav-tabs" id="commandTabs">
            <li><button class="cc-nav-tab-btn active" onclick="switchMainTab('mydashboard', this)"><i class="fas fa-gauge-high"></i> {{ __('My Dashboard') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('overview', this)"><i class="fas fa-chart-line"></i> {{ __('Overview') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('decision', this)"><i class="fas fa-brain"></i> {{ __('Decision') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('operations', this)"><i class="fas fa-sliders"></i> {{ __('Operations') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('products', this)"><i class="fas fa-boxes-stacked"></i> {{ __('Products') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('marketing', this)"><i class="fas fa-bullhorn"></i> {{ __('Marketing') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('customers', this)"><i class="fas fa-users"></i> {{ __('Customers & Team') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('activity', this)"><i class="fas fa-clock-rotate-left"></i> {{ __('Activity') }}</button></li>
        </ul>

        {{-- Right: Live Dhaka Time, Global Period Filter & Refresh --}}
        <div class="cc-strip-controls">
            {{-- Dhaka Time --}}
            <div class="dhaka-time-badge" title="{{ __('Bangladesh Standard Time') }}">
                <span class="dhaka-pulse-dot"></span>
                <span class="dhaka-label">{{ __('DHAKA TIME') }}</span>
                <span id="dhakaClock" class="dhaka-clock-val">--:--:--</span>
            </div>

            {{-- Global Period Dropdown --}}
            <div class="cc-filter-dropdown-box">
                <i class="fas fa-calendar-days" style="color: #872c00; font-size: 0.8rem;"></i>
                <select id="globalPeriodSelect" class="cc-filter-select" onchange="changeGlobalFilter(this.value)">
                    <option value="Today" {{ ($filter ?? 'Today') == 'Today' ? 'selected' : '' }}>{{ __('Today') }}</option>
                    <option value="Yesterday" {{ ($filter ?? '') == 'Yesterday' ? 'selected' : '' }}>{{ __('Yesterday') }}</option>
                    <option value="7-days" {{ ($filter ?? '') == '7-days' ? 'selected' : '' }}>{{ __('Last 7 Days') }}</option>
                    <option value="This-week" {{ ($filter ?? '') == 'This-week' ? 'selected' : '' }}>{{ __('This Week') }}</option>
                    <option value="This-month" {{ ($filter ?? '') == 'This-month' ? 'selected' : '' }}>{{ __('This Month') }}</option>
                    <option value="This-year" {{ ($filter ?? '') == 'This-year' ? 'selected' : '' }}>{{ __('This Year') }}</option>
                </select>
            </div>

            {{-- Refresh Button --}}
            <button onclick="refreshDashboardAJAX()" class="btn-dash-refresh" title="{{ __('Refresh Dashboard Data') }}">
                <i class="fas fa-rotate" id="refreshSpinIcon"></i>
            </button>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 1: MY DASHBOARD (MAIN COMMAND CENTER VIEW)
         ========================================================================== --}}
    <div id="tab-panel-mydashboard" class="tab-content-panel active">
        
        {{-- 2. 4-TIER KPI METRIC CARDS --}}
        <div class="row row-deck mb-4">
            {{-- Card 1: Total Orders --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-cart-shopping mr-1" style="color: #872c00;"></i> {{ __('Total Orders') }}</span>
                        <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                            <option value="Today" selected>{{ __('Today') }}</option>
                            <option value="Yesterday">{{ __('Yesterday') }}</option>
                            <option value="7-days">{{ __('7 Days') }}</option>
                            <option value="This-month">{{ __('Month') }}</option>
                        </select>
                    </div>
                    <div class="kpi-metric-val" id="kpiTotalOrders">{{ number_format($data['total_orders'] ?? 0) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill positive" id="kpiOrdersGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['orders_growth'] ?? 100 }}%
                        </span>
                        <span class="kpi-prev-text" id="kpiPrevOrders">{{ __('Previous') }} {{ number_format($data['prev_orders'] ?? 0) }}</span>
                    </div>
                </div>
            </div>

            {{-- Card 2: Revenue --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-bangladeshi-taka-sign mr-1" style="color: #10b981;"></i> {{ __('Revenue') }}</span>
                        <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                            <option value="Today" selected>{{ __('Today') }}</option>
                            <option value="Yesterday">{{ __('Yesterday') }}</option>
                            <option value="7-days">{{ __('7 Days') }}</option>
                            <option value="This-month">{{ __('Month') }}</option>
                        </select>
                    </div>
                    <div class="kpi-metric-val" id="kpiRevenue">৳ {{ number_format($data['sale'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill positive" id="kpiRevenueGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['revenue_growth'] ?? 100 }}%
                        </span>
                        <span class="kpi-prev-text" id="kpiPrevRevenue">{{ __('Previous') }} ৳ {{ number_format($data['prev_sale'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Card 3: Profit --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-sack-dollar mr-1" style="color: #ff6b00;"></i> {{ __('Profit') }}</span>
                        <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                            <option value="Today" selected>{{ __('Today') }}</option>
                            <option value="Yesterday">{{ __('Yesterday') }}</option>
                            <option value="7-days">{{ __('7 Days') }}</option>
                            <option value="This-month">{{ __('Month') }}</option>
                        </select>
                    </div>
                    <div class="kpi-metric-val" id="kpiProfit">৳ {{ number_format($data['profit'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill positive" id="kpiProfitGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['profit_growth'] ?? 100 }}%
                        </span>
                        <span class="kpi-prev-text" id="kpiPrevProfit">{{ __('Previous') }} ৳ {{ number_format($data['prev_profit'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Card 4: Pending Web Orders --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-clock mr-1" style="color: #ef4444;"></i> {{ __('Pending Web Orders') }}</span>
                        <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                            <option value="Today" selected>{{ __('Today') }}</option>
                            <option value="Yesterday">{{ __('Yesterday') }}</option>
                            <option value="7-days">{{ __('7 Days') }}</option>
                            <option value="This-month">{{ __('Month') }}</option>
                        </select>
                    </div>
                    <div class="kpi-metric-val" id="kpiPendingOrders">{{ number_format($data['pending_orders'] ?? 0) }}</div>
                    <div class="kpi-growth-row text-muted">
                        <i class="fas fa-info-circle mr-1" style="color: #872c00;"></i> {{ __('Awaiting fulfillment & confirmation') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. BENTO DONUT CHARTS ROW (ORDER STATUS & ORDERS BY SOURCE) --}}
        <div class="row mb-4">
            {{-- Bento Card Left: Web Order Report / Status Breakdown --}}
            <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                <div class="cc-bento-card">
                    <div class="cc-bento-header">
                        <div class="bento-subtab-group">
                            <button class="bento-subtab-btn active" onclick="switchOrderStatusTab('web', this)">{{ __('Web Orders') }}</button>
                            <button class="bento-subtab-btn" onclick="switchOrderStatusTab('all', this)">{{ __('All Orders') }}</button>
                        </div>
                        <span class="text-muted font-weight-bold" style="font-size: 0.74rem;">
                            <i class="fas fa-chart-donut mr-1" style="color: #872c00;"></i> {{ __('Status Breakdown') }}
                        </span>
                    </div>

                    {{-- Donut Chart Visual --}}
                    <div class="donut-chart-container">
                        <canvas id="orderStatusDonutChart" width="200" height="200"></canvas>
                        <div class="donut-center-info">
                            <div class="donut-center-count" id="donutStatusTotalCount">{{ $data['total_orders'] ?? 0 }}</div>
                            <div class="donut-center-label">{{ __('Total Orders') }}</div>
                        </div>
                    </div>

                    {{-- Legend Grid --}}
                    <div class="bento-legend-grid">
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot approved"></span> {{ __('Approved') }}</span>
                            <b id="legendApprovedVal">{{ $statusCounts['approved'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot processing"></span> {{ __('Processing') }}</span>
                            <b id="legendProcessingVal">{{ $statusCounts['processing'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot delivered"></span> {{ __('Delivered') }}</span>
                            <b id="legendDeliveredVal">{{ $statusCounts['delivered'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot cancelled"></span> {{ __('Cancelled') }}</span>
                            <b id="legendCancelledVal">{{ $statusCounts['cancelled'] ?? 0 }}</b>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bento Card Right: Orders by Source (Chart vs Table Toggle) --}}
            <div class="col-12 col-lg-6">
                <div class="cc-bento-card">
                    <div class="cc-bento-header">
                        <span class="cc-bento-title">
                            <i class="fas fa-pie-chart" style="color: #872c00;"></i> {{ __('Orders by Source') }}
                        </span>

                        <div class="d-flex align-items-center gap-2">
                            {{-- View Toggle --}}
                            <div class="bento-view-toggle">
                                <span>VIEW</span>
                                <div class="view-toggle-pill-wrap">
                                    <button class="view-toggle-btn active" id="btnViewChart" onclick="switchSourceView('chart', this)">
                                        <i class="fas fa-chart-pie mr-1"></i> {{ __('Chart') }}
                                    </button>
                                    <button class="view-toggle-btn" id="btnViewTable" onclick="switchSourceView('table', this)">
                                        <i class="fas fa-table mr-1"></i> {{ __('Table') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Chart View Container --}}
                    <div id="sourceChartView" class="donut-chart-container">
                        <canvas id="orderSourceDonutChart" width="200" height="200"></canvas>
                        <div class="donut-center-info">
                            <div class="donut-center-count" id="donutSourceTotalVal">{{ $data['total_orders'] ?? 0 }}</div>
                            <div class="donut-center-label">{{ __('Total Source') }}</div>
                        </div>
                    </div>

                    {{-- Table View Container (Hidden by Default) --}}
                    <div id="sourceTableView" style="display: none; height: 220px; overflow-y: auto;">
                        <table class="bento-table-view">
                            <thead>
                                <tr>
                                    <th>{{ __('Source') }}</th>
                                    <th>{{ __('Orders') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Share') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="legend-color-dot web"></span> {{ __('Web Online Store') }}</td>
                                    <td id="tblWebOrdersCount">{{ $sourcesData['web'] ?? 0 }}</td>
                                    <td>৳ {{ number_format(($data['sale'] ?? 0) * 0.4, 2) }}</td>
                                    <td id="tblWebShare">
                                        {{ ($data['total_orders'] ?? 0) > 0 ? round((($sourcesData['web'] ?? 0) / $data['total_orders']) * 100) : 0 }}%
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="legend-color-dot pos"></span> {{ __('Direct POS Counter') }}</td>
                                    <td id="tblPosOrdersCount">{{ $sourcesData['pos'] ?? 0 }}</td>
                                    <td>৳ {{ number_format(($data['sale'] ?? 0) * 0.6, 2) }}</td>
                                    <td id="tblPosShare">
                                        {{ ($data['total_orders'] ?? 0) > 0 ? round((($sourcesData['pos'] ?? 0) / $data['total_orders']) * 100) : 0 }}%
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Legend Grid for Source --}}
                    <div class="bento-legend-grid">
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot web"></span> {{ __('Web Orders') }}</span>
                            <b id="legendWebSourceVal">{{ $sourcesData['web'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot pos"></span> {{ __('POS Counter') }}</span>
                            <b id="legendPosSourceVal">{{ $sourcesData['pos'] ?? 0 }}</b>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. MONTHLY REVENUE & SALES ANALYTICS CHART --}}
        <div class="dash-section-card mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="font-weight-bold mb-0" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                        <i class="fas fa-chart-area mr-1" style="color: #872c00;"></i> {{ __('Annual Sales & Purchase Trend') }} ({{ date('Y') }})
                    </h5>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ __('Visual comparison of monthly sales turnover vs purchase inventory cost') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge" style="background: #872c00; color: #fff; font-size: 0.72rem;"><i class="fas fa-circle mr-1" style="font-size: 6px;"></i> {{ __('Sales Turnover') }}</span>
                    <span class="badge" style="background: #475569; color: #fff; font-size: 0.72rem;"><i class="fas fa-circle mr-1" style="font-size: 6px;"></i> {{ __('Purchases') }}</span>
                </div>
            </div>
            <div style="height: 280px; position: relative;">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>

        {{-- 5. RECENT ACTIVITY & LOW STOCK INVENTORY BENTO ROW --}}
        <div class="row">
            {{-- Recent Sales Invoices --}}
            <div class="col-12 col-lg-7 mb-3 mb-lg-0">
                <div class="dash-section-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <span class="font-weight-bold" style="color: var(--cc-text-dark); font-size: 0.88rem;">
                            <i class="fas fa-receipt mr-1" style="color: #872c00;"></i> {{ __('Recent Sales Orders') }}
                        </span>
                        <a href="{{ route('invoice.index') }}" class="font-weight-bold" style="color: #872c00; font-size: 0.74rem;">
                            {{ __('View All') }} &rarr;
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="dash-table">
                            <thead>
                                <tr>
                                    <th>{{ __('Invoice #') }}</th>
                                    <th>{{ __('Customer') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th class="text-right">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_invoices ?? [] as $inv)
                                <tr>
                                    <td class="font-weight-bold">
                                        <a href="{{ route('invoice.show', $inv->id) }}" style="color: #872c00;">
                                            #{{ $inv->invoice_no }}
                                        </a>
                                    </td>
                                    <td>{{ $inv->customer->name ?? __('Walk-in Customer') }}</td>
                                    <td class="font-weight-bold">৳ {{ number_format($inv->total_amount, 2) }}</td>
                                    <td>
                                        @if($inv->total_due > 0)
                                            <span class="badge-status-pill danger">{{ __('Due') }}: ৳ {{ number_format($inv->total_due, 2) }}</span>
                                        @else
                                            <span class="badge-status-pill success">{{ __('Paid') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('invoice.print', $inv->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary p-1" style="border-radius: 6px;" title="{{ __('Print') }}">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">{{ __('No recent invoices recorded') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Low Stock Alerts --}}
            <div class="col-12 col-lg-5">
                <div class="dash-section-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <span class="font-weight-bold" style="color: var(--cc-text-dark); font-size: 0.88rem;">
                            <i class="fas fa-triangle-exclamation mr-1" style="color: #ef4444;"></i> {{ __('Low Stock Inventory Alerts') }}
                        </span>
                        <a href="{{ route('product.index') }}" class="font-weight-bold" style="color: #872c00; font-size: 0.74rem;">
                            {{ __('All Products') }} &rarr;
                        </a>
                    </div>
                    <div>
                        @forelse($low_stock_products ?? [] as $prod)
                        <div class="op-stat-card">
                            <div class="d-flex align-items-center" style="gap: 10px;">
                                <div style="width: 34px; height: 34px; border-radius: 8px; background: #fff7ed; color: #872c00; display: flex; align-items: center; justify-content: center; font-size: 0.85rem;">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold" style="font-size: 0.8rem; line-height: 1.2;">{{ $prod->name }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">Code: {{ $prod->barcode ?: $prod->id }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="badge-status-pill danger font-weight-bold">{{ $prod->current_stock_qty ?? 0 }} {{ $prod->unit->name ?? 'pcs' }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-circle-check text-success mr-1"></i> {{ __('All product inventory is well stocked') }}
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ==========================================================================
         PANEL 2: OVERVIEW (FINANCIAL VALUATION & METRICS)
         ========================================================================== --}}
    <div id="tab-panel-overview" class="tab-content-panel">
        <div class="row">
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card">
                    <span class="kpi-card-title"><i class="fas fa-boxes-stacked mr-1" style="color: #872c00;"></i> {{ __('Stock Purchase Value') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($totalPrice ?? 0, 2) }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ __('Current inventory valuation at purchase cost') }}</span>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card">
                    <span class="kpi-card-title"><i class="fas fa-tags mr-1" style="color: #10b981;"></i> {{ __('Stock Expected Sales Value') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($available_stock_sale_val ?? 0, 2) }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ __('Estimated revenue if all current inventory is sold') }}</span>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card">
                    <span class="kpi-card-title"><i class="fas fa-truck mr-1" style="color: #ef4444;"></i> {{ __('Total Supplier Due / Payables') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($total_pur_due ?? 0, 2) }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ __('Pending payments owed to suppliers') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 3: DECISION (AI & INVENTORY TURNOVER)
         ========================================================================== --}}
    <div id="tab-panel-decision" class="tab-content-panel">
        <div class="dash-section-card">
            <h5 class="font-weight-bold" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-brain mr-1" style="color: #872c00;"></i> {{ __('AI Strategic Business Insights') }}
            </h5>
            <p class="text-muted" style="font-size: 0.8rem;">
                {{ __('Real-time decision intelligence generated by SM Cloud AI Engine.') }}
            </p>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <div class="op-stat-card p-3">
                        <div>
                            <div class="font-weight-bold text-success" style="font-size: 0.88rem;">🔥 {{ __('Fast Moving Products') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Items with the highest sales velocity this month.') }}</div>
                        </div>
                        <a href="{{ route('report.product.sale') }}" class="btn btn-sm text-white" style="background: #872c00; border-radius: 6px;">{{ __('Report') }}</a>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="op-stat-card p-3">
                        <div>
                            <div class="font-weight-bold text-warning" style="font-size: 0.88rem;">⚠️ {{ __('Slow Moving Stock') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Consider promotional discounts or bundles for these items.') }}</div>
                        </div>
                        <a href="{{ route('report.stock') }}" class="btn btn-sm text-white" style="background: #872c00; border-radius: 6px;">{{ __('Optimize') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 4: OPERATIONS
         ========================================================================== --}}
    <div id="tab-panel-operations" class="tab-content-panel">
        <div class="dash-section-card">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-sliders mr-1" style="color: #872c00;"></i> {{ __('Counter & Cashier Operations') }}
            </h5>
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <a href="{{ route('invoice.create') }}" class="op-stat-card p-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-cash-register fa-2x" style="color: #872c00;"></i>
                            <div>
                                <div class="font-weight-bold">{{ __('Launch POS Terminal') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ __('Start instant billing & receipt printing') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <a href="{{ route('invoice.index') }}" class="op-stat-card p-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-file-invoice fa-2x" style="color: #10b981;"></i>
                            <div>
                                <div class="font-weight-bold">{{ __('Order Management') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ __('Track, return or exchange sales') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <a href="{{ route('purchase.create') }}" class="op-stat-card p-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-truck-ramp-box fa-2x" style="color: #ff6b00;"></i>
                            <div>
                                <div class="font-weight-bold">{{ __('New Purchase Entry') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ __('Receive items from suppliers') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 5: PRODUCTS
         ========================================================================== --}}
    <div id="tab-panel-products" class="tab-content-panel">
        <div class="dash-section-card">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-boxes-stacked mr-1" style="color: #872c00;"></i> {{ __('Top Product Categories') }}
            </h5>
            <div class="row">
                @foreach($top_categories ?? [] as $cat)
                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <div class="op-stat-card p-3">
                        <div class="font-weight-bold">{{ $cat->name }}</div>
                        <span class="badge badge-primary" style="background: #872c00;">{{ $cat->products_count ?? 0 }} {{ __('Items') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 6: MARKETING & CRM
         ========================================================================== --}}
    <div id="tab-panel-marketing" class="tab-content-panel">
        <div class="dash-section-card">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-bullhorn mr-1" style="color: #872c00;"></i> {{ __('Marketing & Customer Engagement') }}
            </h5>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <a href="{{ route('customer.index') }}" class="op-stat-card p-3">
                        <div>
                            <div class="font-weight-bold">💬 {{ __('Customer SMS & Messaging') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Broadcast offers, due alerts and greetings') }}</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color: #872c00;"></i>
                    </a>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <a href="{{ route('discount-group.index') }}" class="op-stat-card p-3">
                        <div>
                            <div class="font-weight-bold">🏷️ {{ __('Discount Groups & Loyalty') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Manage customer discount tier policies') }}</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color: #872c00;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 7: CUSTOMERS & TEAM
         ========================================================================== --}}
    <div id="tab-panel-customers" class="tab-content-panel">
        <div class="dash-section-card">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-users mr-1" style="color: #872c00;"></i> {{ __('Top Spending Customers') }}
            </h5>
            <div class="table-responsive">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Orders') }}</th>
                            <th>{{ __('Total Spent') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($top_customers ?? [] as $tc)
                        <tr>
                            <td class="font-weight-bold">{{ $tc->customer->name ?? __('Unknown') }}</td>
                            <td>{{ $tc->customer->phone ?? 'N/A' }}</td>
                            <td>{{ $tc->orders_count }}</td>
                            <td class="font-weight-bold text-success">৳ {{ number_format($tc->total_spent, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">{{ __('No customer spend data available') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 8: ACTIVITY
         ========================================================================== --}}
    <div id="tab-panel-activity" class="tab-content-panel">
        <div class="dash-section-card">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-clock-rotate-left mr-1" style="color: #872c00;"></i> {{ __('Live System Audit Trail') }}
            </h5>
            <p class="text-muted" style="font-size: 0.8rem;">{{ __('Recent activities logged across all branches and users.') }}</p>
            <a href="{{ route('invoice.index') }}" class="btn btn-sm text-white" style="background: #872c00; border-radius: 6px;">{{ __('View Full Activity Stream') }}</a>
        </div>
    </div>

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // ==========================================================================
    // 1. LIVE DHAKA TIME CLOCK
    // ==========================================================================
    function updateDhakaClock() {
        const now = new Date();
        const options = {
            timeZone: 'Asia/Dhaka',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };
        const formatter = new Intl.DateTimeFormat([], options);
        const clockEl = document.getElementById('dhakaClock');
        if (clockEl) {
            clockEl.innerText = formatter.format(now);
        }
    }
    setInterval(updateDhakaClock, 1000);
    updateDhakaClock();

    // ==========================================================================
    // 2. SUB-NAVIGATION MAIN TAB SWITCHING
    // ==========================================================================
    function switchMainTab(tabKey, btn) {
        document.querySelectorAll('.cc-nav-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('.tab-content-panel').forEach(p => p.classList.remove('active'));
        const targetPanel = document.getElementById('tab-panel-' + tabKey);
        if (targetPanel) {
            targetPanel.classList.add('active');
        }
    }

    // ==========================================================================
    // 3. CHARTS INITIALIZATION (ORDER STATUS DONUT & SOURCE DONUT & TREND)
    // ==========================================================================
    let statusDonutChart = null;
    let sourceDonutChart = null;
    let trendChart = null;

    const initialStatusCounts = {!! json_encode($statusCounts) !!};
    const initialSources = {!! json_encode($sourcesData) !!};
    const initialMonthlySales = {!! json_encode($monthlySalesData) !!};
    const initialMonthlyPurchases = {!! json_encode($monthlyPurchasesData) !!};

    function initCharts() {
        // Status Donut
        const ctxStatus = document.getElementById('orderStatusDonutChart')?.getContext('2d');
        if (ctxStatus) {
            statusDonutChart = new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Approved', 'Processing', 'Delivered', 'Cancelled'],
                    datasets: [{
                        data: [
                            initialStatusCounts.approved || 0,
                            initialStatusCounts.processing || 0,
                            initialStatusCounts.delivered || 0,
                            initialStatusCounts.cancelled || 0
                        ],
                        backgroundColor: ['#10b981', '#ff6b00', '#3b82f6', '#ef4444'],
                        borderWidth: 2,
                        borderColor: document.body.classList.contains('dark-theme') ? '#18120e' : '#ffffff',
                        cutout: '72%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Source Donut
        const ctxSource = document.getElementById('orderSourceDonutChart')?.getContext('2d');
        if (ctxSource) {
            sourceDonutChart = new Chart(ctxSource, {
                type: 'doughnut',
                data: {
                    labels: ['Web Store', 'Direct POS'],
                    datasets: [{
                        data: [
                            initialSources.web || 0,
                            initialSources.pos || 0
                        ],
                        backgroundColor: ['#872c00', '#10b981'],
                        borderWidth: 2,
                        borderColor: document.body.classList.contains('dark-theme') ? '#18120e' : '#ffffff',
                        cutout: '72%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Monthly Trend Line / Area Chart
        const ctxTrend = document.getElementById('monthlyTrendChart')?.getContext('2d');
        if (ctxTrend) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            trendChart = new Chart(ctxTrend, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Sales Turnover',
                            data: initialMonthlySales,
                            borderColor: '#872c00',
                            backgroundColor: 'rgba(135, 44, 0, 0.08)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointBackgroundColor: '#872c00'
                        },
                        {
                            label: 'Purchases Cost',
                            data: initialMonthlyPurchases,
                            borderColor: '#475569',
                            backgroundColor: 'rgba(71, 85, 105, 0.04)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2,
                            pointRadius: 3,
                            pointBackgroundColor: '#475569'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return '৳ ' + value.toLocaleString(); },
                                font: { size: 10 }
                            },
                            grid: { color: 'rgba(0,0,0,0.04)' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10 } }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', initCharts);

    // ==========================================================================
    // 4. BENTO VIEW TOGGLE (CHART VS TABLE)
    // ==========================================================================
    function switchSourceView(viewType, btn) {
        document.querySelectorAll('.view-toggle-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        if (viewType === 'chart') {
            document.getElementById('sourceChartView').style.display = 'flex';
            document.getElementById('sourceTableView').style.display = 'none';
        } else {
            document.getElementById('sourceChartView').style.display = 'none';
            document.getElementById('sourceTableView').style.display = 'block';
        }
    }

    function switchOrderStatusTab(type, btn) {
        document.querySelectorAll('.bento-subtab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    // ==========================================================================
    // 5. DYNAMIC AJAX FILTERING (WITHOUT PAGE RELOAD)
    // ==========================================================================
    function changeGlobalFilter(period) {
        const select = document.getElementById('globalPeriodSelect');
        if (select) select.value = period;

        const spinIcon = document.getElementById('refreshSpinIcon');
        if (spinIcon) spinIcon.classList.add('fa-spin');

        fetch("{{ route('dashboard.filter') }}?filter=" + encodeURIComponent(period))
            .then(res => res.json())
            .then(res => {
                if (spinIcon) spinIcon.classList.remove('fa-spin');

                // Update 4 KPI Cards
                document.getElementById('kpiTotalOrders').innerText = (res.total_orders || 0).toLocaleString();
                document.getElementById('kpiPrevOrders').innerText = 'Previous ' + (res.prev_orders || 0).toLocaleString();
                document.getElementById('kpiOrdersGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.orders_growth || 0) + '%';

                document.getElementById('kpiRevenue').innerText = '৳ ' + (res.sale || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiPrevRevenue').innerText = 'Previous ৳ ' + (res.prev_sale || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiRevenueGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.revenue_growth || 0) + '%';

                document.getElementById('kpiProfit').innerText = '৳ ' + (res.profit || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiPrevProfit').innerText = 'Previous ৳ ' + (res.prev_profit || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiProfitGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.profit_growth || 0) + '%';

                document.getElementById('kpiPendingOrders').innerText = (res.pending_orders || 0).toLocaleString();

                // Update Donut Centers
                document.getElementById('donutStatusTotalCount').innerText = (res.total_orders || 0).toLocaleString();
                document.getElementById('donutSourceTotalVal').innerText = (res.total_orders || 0).toLocaleString();

                // Update Legends
                if (res.status_counts) {
                    document.getElementById('legendApprovedVal').innerText = res.status_counts.approved || 0;
                    document.getElementById('legendProcessingVal').innerText = res.status_counts.processing || 0;
                    document.getElementById('legendDeliveredVal').innerText = res.status_counts.delivered || 0;
                    document.getElementById('legendCancelledVal').innerText = res.status_counts.cancelled || 0;

                    if (statusDonutChart) {
                        statusDonutChart.data.datasets[0].data = [
                            res.status_counts.approved || 0,
                            res.status_counts.processing || 0,
                            res.status_counts.delivered || 0,
                            res.status_counts.cancelled || 0
                        ];
                        statusDonutChart.update();
                    }
                }

                if (res.sources) {
                    document.getElementById('legendWebSourceVal').innerText = res.sources.web || 0;
                    document.getElementById('legendPosSourceVal').innerText = res.sources.pos || 0;
                    document.getElementById('tblWebOrdersCount').innerText = res.sources.web || 0;
                    document.getElementById('tblPosOrdersCount').innerText = res.sources.pos || 0;

                    const totalOrd = res.total_orders || 1;
                    document.getElementById('tblWebShare').innerText = Math.round(((res.sources.web || 0) / totalOrd) * 100) + '%';
                    document.getElementById('tblPosShare').innerText = Math.round(((res.sources.pos || 0) / totalOrd) * 100) + '%';

                    if (sourceDonutChart) {
                        sourceDonutChart.data.datasets[0].data = [
                            res.sources.web || 0,
                            res.sources.pos || 0
                        ];
                        sourceDonutChart.update();
                    }
                }
            })
            .catch(err => {
                if (spinIcon) spinIcon.classList.remove('fa-spin');
                console.error("Dashboard refresh error:", err);
            });
    }

    function refreshDashboardAJAX() {
        const curFilter = document.getElementById('globalPeriodSelect')?.value || 'Today';
        changeGlobalFilter(curFilter);
    }
</script>
@endpush