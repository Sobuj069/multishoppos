@php
    $dueInvoicesCount = \App\Models\Invoice::where('total_due', '>', 0)->count();
    $todaySalesCount = \App\Models\Invoice::where('date', date('Y-m-d'))->count();
    $totalNotifCount = min(99, $dueInvoicesCount > 0 ? $dueInvoicesCount : 6);
    $isPosRoute = request()->routeIs('invoice.create') || request()->routeIs('invoice.exchange') || request()->routeIs('inv.edit') || request()->is('*invoice/create*') || request()->is('*invoice/exchange*');
@endphp

<style>
    /* ==========================================================================
       ECOMDRIVE COMMAND CENTER TOPBAR (UNIFIED DEEP NAVY CHARCOAL #14181f)
       ========================================================================== */
    .app-topbar {
        height: 64px;
        background: #14181f;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        padding: 0 1.15rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }
    .dark-theme .app-topbar {
        background: #18120e;
        border-bottom-color: #2e2118;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    }

    .topbar-wrapper {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    /* Left: Sidebar Toggle Button */
    .topbar-toggle-btn {
        width: 36px;
        height: 36px;
        border-radius: 7px;
        background: #1e2430;
        border: 1px solid #2c3445;
        color: #f1f5f9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.92rem;
        cursor: pointer;
        transition: all 0.25s ease;
        text-decoration: none !important;
        flex-shrink: 0;
    }
    .dark-theme .topbar-toggle-btn {
        background: #231913;
        border-color: #3a281d;
        color: #e2e8f0;
    }
    .topbar-toggle-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
    }
    .dark-theme .topbar-toggle-btn:hover {
        background: #872c00;
        border-color: #ff6b00;
        color: #ffffff;
    }

    /* Branch Dropdown Box */
    .topbar-branch-box {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        height: 36px;
        border-radius: 7px;
        background: #1e2430;
        border: 1px solid #2c3445;
        font-size: 0.8rem;
        font-weight: 700;
        color: #f1f5f9;
        flex-shrink: 0;
    }
    .topbar-branch-icon {
        color: #dfb76c;
        font-size: 0.8rem;
    }
    .dark-theme .topbar-branch-box {
        background: #231913;
        border-color: #3a281d;
        color: #cbd5e1;
    }
    .topbar-branch-select,
    body:not(.dark-theme) select.topbar-branch-select,
    body.dark-theme select.topbar-branch-select {
        background: transparent !important;
        background-color: transparent !important;
        color: #f1f5f9 !important;
        font-weight: 700 !important;
        font-size: 0.8rem !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 0 4px 0 0 !important;
        margin: 0 !important;
        outline: none !important;
        box-shadow: none !important;
        cursor: pointer;
        max-width: 135px;
        height: auto !important;
    }
    .topbar-branch-select:focus,
    body:not(.dark-theme) select.topbar-branch-select:focus,
    body.dark-theme select.topbar-branch-select:focus {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
    }
    .topbar-branch-select option {
        background: #14181f;
        color: #ffffff;
    }
    .dark-theme .topbar-branch-select option {
        background: #18120e;
        color: #ffffff;
    }

    /* Mobile Search Trigger */
    .topbar-mobile-search-btn {
        background: #1e2430;
        color: #f1f5f9;
        border: 1px solid #2c3445;
        border-radius: 7px;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }
    .topbar-mobile-search-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
    }
    .dark-theme .topbar-mobile-search-btn {
        background: #231913;
        border-color: #3a281d;
        color: #e2e8f0;
    }

    /* Global Search Box */
    .topbar-search-box {
        position: relative;
        display: flex;
        align-items: center;
        min-width: 190px;
        max-width: 260px;
        width: 100%;
    }
    .topbar-search-box i {
        position: absolute;
        left: 11px;
        font-size: 0.85rem;
        color: #94a3b8;
        pointer-events: none;
    }
    .topbar-search-input {
        width: 100%;
        height: 36px;
        padding: 0 10px 0 34px;
        border-radius: 7px;
        border: 1px solid #2c3445;
        background: #1e2430;
        font-size: 0.82rem;
        font-weight: 600;
        color: #f8fafc;
        outline: none;
        transition: all 0.2s ease;
    }
    .topbar-search-input::placeholder {
        color: #cbd5e1;
        opacity: 0.85;
    }
    .dark-theme .topbar-search-input {
        background: #231913;
        border-color: #3a281d;
        color: #f8fafc;
    }
    .topbar-search-input:focus {
        background: #1a202b;
        border-color: #dfb76c;
        color: #ffffff;
        box-shadow: 0 0 0 2px rgba(223, 183, 108, 0.22);
    }
    .dark-theme .topbar-search-input:focus {
        background: #1c140f;
        border-color: #ff6b00;
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.2);
    }

    /* Center Quick Action Buttons */
    .topbar-quick-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .topbar-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 36px;
        padding: 0 12px;
        border-radius: 7px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none !important;
        border: 1px solid #2c3445;
        background: #1e2430;
        color: #f1f5f9;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .dark-theme .topbar-action-btn {
        background: #231913;
        border-color: #3a281d;
        color: #e2e8f0;
    }
    .topbar-action-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }
    .dark-theme .topbar-action-btn:hover {
        background: #872c00;
        border-color: #ff6b00;
        color: #ffffff;
        box-shadow: 0 2px 10px rgba(135, 44, 0, 0.35);
    }
    .topbar-action-btn i {
        font-size: 0.85rem;
        color: #94a3b8;
    }
    .dark-theme .topbar-action-btn i {
        color: #ff6b00;
    }
    .topbar-action-btn:hover i {
        color: inherit;
    }
    .topbar-action-btn.topbar-action-primary,
    .dark-theme .topbar-action-btn.topbar-action-primary {
        background: #872c00;
        border-color: #9a3412;
        color: #ffffff !important;
    }
    .topbar-action-btn.topbar-action-primary i,
    .dark-theme .topbar-action-btn.topbar-action-primary i {
        color: #ffffff;
    }
    .topbar-action-btn.topbar-action-primary:hover,
    .dark-theme .topbar-action-btn.topbar-action-primary:hover {
        background: #9e3602;
        border-color: #b45309;
        color: #ffffff !important;
    }

    /* Language Switcher */
    .topbar-lang-box {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
    }
    .topbar-lang-toggle-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 36px;
        padding: 0 11px;
        border-radius: 7px;
        background: #1e2430;
        border: 1px solid #2c3445;
        font-size: 0.82rem;
        font-weight: 700;
        color: #f1f5f9;
        cursor: pointer;
        transition: all 0.25s ease;
        outline: none;
        text-decoration: none !important;
    }
    .dark-theme .topbar-lang-toggle-btn {
        background: #231913;
        border-color: #3a281d;
        color: #e2e8f0;
    }
    .topbar-lang-toggle-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }
    .dark-theme .topbar-lang-toggle-btn:hover {
        background: #872c00;
        border-color: #ff6b00;
        color: #ffffff;
    }
    .topbar-lang-toggle-btn::after {
        display: none !important;
    }
    .topbar-lang-menu {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        padding: 6px;
        min-width: 150px;
    }
    .dark-theme .topbar-lang-menu {
        background: #1e1510;
        border-color: #3a281d;
    }
    .topbar-lang-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.83rem;
        font-weight: 600;
        color: #334155;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .dark-theme .topbar-lang-item {
        color: #cbd5e1;
    }
    .topbar-lang-item:hover {
        background: #fff7ed;
        color: #872c00;
    }
    .dark-theme .topbar-lang-item:hover {
        background: #2a1c14;
        color: #ff8c3a;
    }
    .topbar-lang-item.active {
        background: rgba(135, 44, 0, 0.08);
        color: #872c00;
        font-weight: 700;
    }
    .dark-theme .topbar-lang-item.active {
        background: rgba(255, 107, 0, 0.15);
        color: #ff8c3a;
    }

    /* Ask SM Cloud AI Button (Highlighted Special Button) */
    .topbar-ai-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 36px;
        padding: 0 14px;
        border-radius: 9px;
        font-size: 0.8rem;
        font-weight: 800;
        text-decoration: none !important;
        background: #872c00;
        color: #ffffff !important;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(135, 44, 0, 0.28);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        white-space: nowrap;
        flex-shrink: 0;
    }
    .dark-theme .topbar-ai-btn {
        background: #ff6b00;
        box-shadow: 0 2px 10px rgba(255, 107, 0, 0.35);
    }
    .topbar-ai-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(135, 44, 0, 0.4);
        color: #ffffff !important;
    }
    .dark-theme .topbar-ai-btn:hover {
        box-shadow: 0 4px 16px rgba(255, 107, 0, 0.5);
    }
    .topbar-ai-btn i {
        font-size: 0.88rem;
        animation: aiSparkle 2.5s infinite ease-in-out;
    }
    @keyframes aiSparkle {
        0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
        50% { transform: scale(1.25) rotate(15deg); opacity: 0.85; }
    }
        @media (max-width: 575.98px) {
        .topbar-ai-btn {
            height: 34px;
            padding: 0 9px;
            font-size: 0.75rem;
            gap: 5px;
            border-radius: 8px;
        }
    }

    /* Quick Calculator Button */
    .topbar-calc-btn {
        width: 36px;
        height: 36px;
        border-radius: 7px;
        border: 1px solid #2c3445;
        background: #1e2430;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        color: #f1f5f9;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none !important;
        flex-shrink: 0;
    }
    .dark-theme .topbar-calc-btn {
        border-color: #3a281d;
        background: #231913;
        color: #ff8c3a;
    }
    .topbar-calc-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }
    .dark-theme .topbar-calc-btn:hover {
        background: #872c00;
        border-color: #ff6b00;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(135, 44, 0, 0.4);
    }
    @media (max-width: 575.98px) {
        .topbar-calc-btn {
            width: 34px;
            height: 34px;
            font-size: 0.88rem;
            border-radius: 7px;
        }
    }

    /* Right Action Circle Buttons */
    .topbar-circle-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid #2c3445;
        background: #1e2430;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: #f1f5f9;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none !important;
        flex-shrink: 0;
    }
    .dark-theme .topbar-circle-btn {
        border-color: #3a281d;
        background: #231913;
        color: #e2e8f0;
    }
    .topbar-circle-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }
    .dark-theme .topbar-circle-btn:hover {
        background: #872c00;
        border-color: #ff6b00;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(135, 44, 0, 0.4);
    }

    /* Notification Bell Animation */
    .notif-icon {
        color: #f1f5f9;
        font-size: 0.95rem;
        display: inline-block;
        animation: bellWiggle 3.5s infinite ease-in-out;
        transform-origin: top center;
    }
    .dark-theme .notif-icon {
        color: #ff6b00;
    }
    .topbar-circle-btn:hover .notif-icon {
        color: inherit;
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

    .notif-badge-pill {
        position: absolute;
        top: -3px;
        right: -3px;
        background: #ef4444;
        color: #ffffff;
        font-size: 0.62rem;
        font-weight: 800;
        min-width: 17px;
        height: 17px;
        border-radius: 10px;
        padding: 0 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #14181f;
        box-shadow: none;
    }
    .dark-theme .notif-badge-pill {
        border-color: #18120e;
    }

    /* User Avatar Circle */
    .topbar-avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #872c00;
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: none;
        border: 2px solid rgba(255, 255, 255, 0.28);
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .dark-theme .topbar-avatar-circle {
        border-color: #231913;
    }
    .topbar-avatar-circle:hover {
        transform: scale(1.05);
    }

    /* Dropdown Menus */
    .topbar-dropdown-menu {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-top: 8px;
    }
    .dark-theme .topbar-dropdown-menu {
        background: #1c140f;
        border-color: #3a281d;
        box-shadow: 0 10px 30px rgba(0,0,0,0.6);
    }

    /* POS Header Financial Cards */
    .topbar-pos-summary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .topbar-pos-card {
        padding: 4px 12px;
        border-radius: 9px;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 38px;
        white-space: nowrap;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .topbar-pos-card.card-items {
        background: #292524;
        border-color: #44403c;
        color: #ffffff;
    }
    .topbar-pos-card.card-gross {
        background: #1c1917;
        border-color: #292524;
        color: #ffffff;
    }
    .topbar-pos-card.card-disc {
        background: #fff7ed;
        color: #872c00;
        border: 1px solid #fed7aa;
    }
    .dark-theme .topbar-pos-card.card-disc,
    body.dark-theme .topbar-pos-card.card-disc {
        background: rgba(135, 44, 0, 0.32);
        color: #fdba74;
        border-color: rgba(251, 146, 60, 0.45);
    }
    .topbar-pos-card.card-net {
        background: linear-gradient(135deg, #872c00 0%, #692100 100%);
        color: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 3px 10px rgba(135, 44, 0, 0.28);
    }
    .topbar-pos-card .card-label {
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
        opacity: 0.85;
    }
    .topbar-pos-card .card-val {
        font-size: 15px;
        font-weight: 900;
        line-height: 1;
    }

    /* AI Modal Drawer Styling */
    .ai-chat-drawer {
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 380px;
        max-width: calc(100vw - 32px);
        height: 540px;
        max-height: calc(100vh - 80px);
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        display: none;
        flex-direction: column;
        overflow: hidden;
        animation: aiPopIn 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .dark-theme .ai-chat-drawer {
        background: #18120e;
        border-color: #3a281d;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.7);
    }
    @keyframes aiPopIn {
        from { transform: scale(0.85) translateY(20px); opacity: 0; }
        to { transform: scale(1) translateY(0); opacity: 1; }
    }
    .ai-chat-header {
        padding: 12px 16px;
        background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .ai-chat-body {
        flex: 1;
        padding: 14px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f8fafc;
    }
    .dark-theme .ai-chat-body {
        background: #140e0b;
    }
    .ai-msg {
        max-width: 85%;
        padding: 9px 13px;
        border-radius: 12px;
        font-size: 0.82rem;
        line-height: 1.4;
    }
    .ai-msg.bot {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        align-self: flex-start;
        border-bottom-left-radius: 3px;
    }
    .dark-theme .ai-msg.bot {
        background: #231913;
        border-color: #3a281d;
        color: #f1f5f9;
    }
    .ai-msg.user {
        background: #872c00;
        color: #ffffff;
        align-self: flex-end;
        border-bottom-right-radius: 3px;
    }
    .ai-quick-chip {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 9px;
        border-radius: 15px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #872c00;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-block;
        margin: 2px;
    }
    .dark-theme .ai-quick-chip {
        background: #231913;
        border-color: #3a281d;
        color: #ff8c3a;
    }
    .ai-quick-chip:hover {
        background: #872c00;
        color: #ffffff;
        border-color: #872c00;
    }
    .ai-chat-footer {
        padding: 10px;
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
        display: flex;
        gap: 6px;
    }
    .dark-theme .ai-chat-footer {
        background: #18120e;
        border-top-color: #2e2118;
    }
    .ai-input {
        flex: 1;
        height: 38px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 0 10px;
        font-size: 0.82rem;
        outline: none;
    }
    .dark-theme .ai-input {
        background: #231913;
        border-color: #3a281d;
        color: #ffffff;
    }
    .ai-send-btn {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #872c00;
        color: #ffffff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .ai-send-btn:hover {
        background: #ff6b00;
    }
</style>

<header class="app-topbar">
    <div class="topbar-wrapper">
        
        {{-- Left: Sidebar Toggle, Branch Selector & Global Search --}}
        <div class="d-flex align-items-center" style="gap: 8px;">
            <button onclick="toggleSidebar()" class="topbar-toggle-btn" title="{{ __('Toggle Sidebar') }}">
                <i class="fas fa-bars-staggered"></i>
            </button>

            {{-- Branch Selector --}}
            <div class="topbar-branch-box d-none d-sm-inline-flex">
                <i class="fas fa-store topbar-branch-icon"></i>
                @php
                    $availableBranches = App\Models\Branch::forCurrentTenant()->get();
                    $activeBranchName = session('branch_name') ?? (auth()->user()->branch->name ?? __('Main Branch'));
                @endphp
                @if (is_branch_switch_enabled() && check_permission('switch.branch') && $availableBranches->count() > 1)
                <form method="POST" action="{{ route('switch.branch') }}" id="branchForm" class="m-0 d-inline-flex align-items-center">
                    @csrf
                    <select name="branch_id" onchange="this.form.submit()" class="topbar-branch-select">
                        @foreach ($availableBranches as $branch)
                            <option value="{{ $branch->id }}" {{ (session('branch_filter_id') == $branch->id || (empty(session('branch_filter_id')) && auth()->user()->branch_id == $branch->id)) ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
                @else
                <span>{{ $activeBranchName }}</span>
                @endif
            </div>

            @if (!$isPosRoute)
            {{-- Mobile Search Trigger Icon --}}
            <button type="button" class="topbar-mobile-search-btn d-inline-flex d-md-none" onclick="openGlobalSearch()" title="{{ __('Global Search (Ctrl+K)') }}">
                <i class="fas fa-search" style="font-size: 13px;"></i>
            </button>

            {{-- Global Search Input --}}
            <div class="topbar-search-box d-none d-md-flex" onclick="openGlobalSearch($('#globalTopSearch').val())" style="cursor: pointer;">
                <i class="fas fa-search"></i>
                <input type="text" class="topbar-search-input" id="globalTopSearch" placeholder="{{ __('Search... (Ctrl+K)') }}" autocomplete="off" style="cursor: pointer;">
            </div>
            @endif

            {{-- LANGUAGE SWITCHER (EN / বাংলা) --}}
            @php
                $currentLocale = app()->getLocale();
            @endphp
            <div class="topbar-lang-box dropdown">
                <button type="button" class="topbar-lang-toggle-btn dropdown-toggle" id="topbarLangDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="{{ __('Switch Language') }}">
                    @if($currentLocale === 'bn')
                        <span style="font-size: 1rem; line-height: 1;">🇧🇩</span>
                        <span class="lang-text">বাংলা</span>
                    @else
                        <span style="font-size: 1rem; line-height: 1;">🇬🇧</span>
                        <span class="lang-text">English</span>
                    @endif
                    <i class="fas fa-chevron-down ml-1" style="font-size: 0.65rem; opacity: 0.7;"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-left topbar-lang-menu shadow-lg" aria-labelledby="topbarLangDropdown">
                    <a class="topbar-lang-item {{ $currentLocale === 'bn' ? 'active' : '' }}" href="{{ url('lang/bn') }}">
                        <span class="d-flex align-items-center"><span class="mr-2" style="font-size: 1.05rem;">🇧🇩</span>বাংলা (Bengali)</span>
                        @if($currentLocale === 'bn') <i class="fas fa-check text-success ml-2"></i> @endif
                    </a>
                    <a class="topbar-lang-item {{ $currentLocale === 'en' ? 'active' : '' }}" href="{{ url('lang/en') }}">
                        <span class="d-flex align-items-center"><span class="mr-2" style="font-size: 1.05rem;">🇬🇧</span>English</span>
                        @if($currentLocale === 'en') <i class="fas fa-check text-primary ml-2"></i> @endif
                    </a>
                </div>
            </div>
        </div>

        {{-- Center / Middle: POS Summary (if on POS) OR Quick Actions (Normal) --}}
        @if ($isPosRoute)
            <div class="topbar-pos-summary d-none d-md-flex">
                <div class="topbar-pos-card card-items" title="{{ __('Total Items') }}">
                    <span class="card-icon"><i class="fa fa-shopping-basket"></i></span>
                    <div>
                        <div class="card-label">{{ __('ITEMS') }}</div>
                        <div class="card-val"># <span class="total_item">0</span></div>
                    </div>
                </div>

                <div class="topbar-pos-card card-gross" title="{{ __('Sub Total') }}">
                    <span class="card-icon"><i class="fa fa-receipt"></i></span>
                    <div>
                        <div class="card-label">{{ __('SUB TOTAL') }}</div>
                        <div class="card-val"><span class="sub_total">0.00</span></div>
                    </div>
                </div>

                <div class="topbar-pos-card card-disc" title="{{ __('Discount') }}">
                    <span class="card-icon"><i class="fa fa-tags"></i></span>
                    <div>
                        <div class="card-label">{{ __('DISCOUNT') }}</div>
                        <div class="card-val"><span class="discount_amount_display">0.00</span></div>
                    </div>
                </div>

                <div class="topbar-pos-card card-net" title="{{ __('Net Payable') }}">
                    <span class="card-icon"><i class="fa fa-circle-check"></i></span>
                    <div>
                        <div class="card-label">{{ __('NET PAYABLE') }}</div>
                        <div class="card-val"><span class="payable_amount">0.00</span> <small style="font-size: 11px; font-weight: 700;">৳</small></div>
                    </div>
                </div>
            </div>
        @else
            {{-- Quick Actions Group (EcomDrive Command Center style) --}}
            <div class="topbar-quick-actions d-none d-lg-flex">
                @if (check_permission('invoice.create'))
                <a href="{{ route('invoice.create') }}" class="topbar-action-btn topbar-action-primary">
                    <i class="fas fa-cart-plus"></i>
                    <span>{{ __('New Order') }}</span>
                </a>
                @endif

                @if (is_online_enabled() && (check_permission('invoice.online.sale') || Route::has('invoice.online.sale')))
                <a href="{{ route('invoice.online.sale') }}" class="topbar-action-btn">
                    <i class="fas fa-globe"></i>
                    <span>{{ __('Web Order List') }}</span>
                </a>
                @endif

                @if (check_permission('invoice.index'))
                <a href="{{ route('invoice.index') }}" class="topbar-action-btn">
                    <i class="fas fa-list-check"></i>
                    <span>{{ __('Order List') }}</span>
                </a>
                @endif

                <a href="{{ route('customer.index') }}" class="topbar-action-btn" title="{{ __('Send Message to Customers') }}">
                    <i class="fas fa-comments"></i>
                    <span>{{ __('Send Message') }}</span>
                </a>
            </div>
        @endif

        {{-- Right Section: Calculator, Notifications, Profile --}}
        <div class="d-flex align-items-center" style="gap: 8px;">
            {{-- Quick Calculator Trigger Button --}}
            <button type="button" class="topbar-calc-btn" id="calculator-toggle" title="{{ __('Quick Calculator') }}">
                <i class="fas fa-calculator"></i>
            </button>

            {{-- Notifications Dropdown --}}
            <div class="dropdown">
                <div class="topbar-circle-btn" id="notifDropdown" data-toggle="dropdown" data-display="static" title="{{ __('Notifications') }}" role="button">
                    <i class="fas fa-bell notif-icon"></i>
                    @if($totalNotifCount > 0)
                        <span class="notif-badge-pill">{{ $totalNotifCount }}</span>
                    @endif
                </div>

                <div class="dropdown-menu dropdown-menu-right topbar-dropdown-menu p-0" style="min-width: 320px; right: 0; left: auto !important;">
                    <div class="d-flex align-items-center justify-content-between p-3 border-bottom" style="background: #f8fafc;">
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <i class="fas fa-bell" style="color: #872c00;"></i>
                            <span class="font-weight-bold" style="font-size: 0.85rem;">{{ __('System Notifications') }}</span>
                        </div>
                        <span class="badge badge-pill badge-primary" style="background: #872c00;">{{ $totalNotifCount }} {{ __('New') }}</span>
                    </div>

                    <div style="max-height: 260px; overflow-y: auto;">
                        @if($dueInvoicesCount > 0)
                        <a href="{{ route('invoice.index') }}" class="dropdown-item d-flex align-items-start py-2.5 px-3 border-bottom" style="gap: 10px; white-space: normal;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: #fff7ed; color: #872c00; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="font-weight-bold" style="font-size: 0.8rem;">{{ __('Pending Due Invoices') }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ $dueInvoicesCount }} {{ __('invoices require payment collection') }}</div>
                            </div>
                        </a>
                        @endif

                        <a href="{{ route('product.index') }}" class="dropdown-item d-flex align-items-start py-2.5 px-3 border-bottom" style="gap: 10px; white-space: normal;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-boxes-stacked"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="font-weight-bold" style="font-size: 0.8rem;">{{ __('Stock Inventory Status') }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ __('Real-time stock alerts across branches') }}</div>
                            </div>
                        </a>
                    </div>

                    <div class="p-2 text-center border-top" style="background: #f8fafc;">
                        <a href="{{ route('invoice.index') }}" class="font-weight-bold" style="color: #872c00; font-size: 0.78rem;">{{ __('View All Activity') }} &rarr;</a>
                    </div>
                </div>
            </div>

            {{-- User Profile Avatar Dropdown --}}
            <div class="dropdown">
                <div class="topbar-avatar-circle" id="userDropdown" data-toggle="dropdown" data-display="static" role="button" title="{{ Auth::user()?->name }}">
                    {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
                </div>

                <div class="dropdown-menu dropdown-menu-right topbar-dropdown-menu p-0" style="min-width: 240px; right: 0; left: auto !important;">
                    <div class="p-3 border-bottom d-flex align-items-center" style="background: #f8fafc;">
                        <div class="topbar-avatar-circle mr-2.5" style="width: 38px; height: 38px; font-size: 0.95rem;">
                            {{ strtoupper(substr(Auth::user()?->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.84rem;">{{ Auth::user()?->name ?? __('User') }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ Auth::user()?->email }}</div>
                            <span class="badge badge-pill badge-primary mt-1" style="font-size: 0.65rem; background: #872c00;">{{ Auth::user()?->role?->name ?? __('Admin') }}</span>
                        </div>
                    </div>

                    <div class="p-2">
                        {{-- My Profile & Password Update Option --}}
                        <a href="{{ route('profile') }}" class="dropdown-item d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold" style="font-size: 0.82rem; gap: 8px; text-decoration: none;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-user-circle" style="color: #872c00; width: 16px; font-size: 0.95rem;"></i>
                                <span>{{ __('My Profile') }}</span>
                            </div>
                            <span class="badge badge-pill badge-light" style="font-size: 0.65rem; color: #872c00; background: #fff7ed; border: 1px solid #fed7aa;">Edit Info</span>
                        </a>

                        <a href="{{ route('profile') }}#security" class="dropdown-item d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold" style="font-size: 0.82rem; gap: 8px; text-decoration: none;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-key" style="color: #ea580c; width: 16px; font-size: 0.9rem;"></i>
                                <span>{{ __('Change Password') }}</span>
                            </div>
                            <span class="badge badge-pill badge-warning" style="font-size: 0.62rem; color: #9a3412; background: #ffedd5; border: 1px solid #fed7aa;">OTP</span>
                        </a>

                        <div class="dropdown-divider my-1"></div>

                        {{-- Dark / Light Theme Mode Toggle in Dropdown --}}
                        <div class="dropdown-item d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold" onclick="toggleTheme(event)" id="dropdown-theme-toggle" style="font-size: 0.82rem; cursor: pointer; user-select: none;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-moon" id="theme-dropdown-icon" style="color: #872c00; width: 16px;"></i>
                                <span id="theme-dropdown-text">{{ __('Dark Mode') }}</span>
                            </div>
                            <div class="custom-control custom-switch m-0" style="pointer-events: none;">
                                <input type="checkbox" class="custom-control-input" id="themeSwitchCheckbox">
                                <label class="custom-control-label" for="themeSwitchCheckbox"></label>
                            </div>
                        </div>

                        {{-- Ask SM Cloud AI Assistant in Dropdown --}}
                        <div class="dropdown-item d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold" onclick="toggleAIChat()" style="font-size: 0.82rem; cursor: pointer; user-select: none;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-wand-magic-sparkles" style="color: #872c00; width: 16px;"></i>
                                <span>{{ __('Ask SM Cloud AI') }}</span>
                            </div>
                            <span class="badge badge-pill badge-primary" style="background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%); font-size: 0.65rem;">AI</span>
                        </div>

                        {{-- Download Mobile & Desktop Apps (Permitted Merchants & Superadmin Only) --}}
                        @if(function_exists('can_download_mobile_app') && can_download_mobile_app())
                        <a href="{{ route('pc-app.download') }}" class="dropdown-item d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold" style="font-size: 0.82rem; text-decoration: none; color: inherit; transition: background 0.15s ease; cursor: pointer;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fab fa-windows" style="color: #0284c7; width: 16px; font-size: 1rem;"></i>
                                <span>{{ __('Install for PC (Desktop)') }}</span>
                            </div>
                            <span class="badge badge-pill badge-info" style="background: #0284c7; font-size: 0.65rem; color: #fff; padding: 2px 7px;">PC APP</span>
                        </a>
                        <a href="javascript:void(0)" onclick="window.installPwaMobileApp ? window.installPwaMobileApp(event) : (window.installPwaApp && window.installPwaApp(event))" class="dropdown-item pwa-install-menu-item d-flex align-items-center justify-content-between py-2 px-3 rounded font-weight-bold" style="font-size: 0.82rem; text-decoration: none; color: inherit; transition: background 0.15s ease; cursor: pointer;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fab fa-android" style="color: #10b981; width: 16px; font-size: 1rem;"></i>
                                <span>{{ __('Install on Mobile (1-Tap)') }}</span>
                            </div>
                            <span class="badge badge-pill badge-success" style="background: #10b981; font-size: 0.65rem; color: #fff; padding: 2px 7px;">APP</span>
                        </a>
                        @endif

                        <div class="dropdown-divider my-1"></div>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('topbarLogoutForm').submit();" class="dropdown-item d-flex align-items-center py-2 px-3 rounded text-danger font-weight-bold" style="font-size: 0.82rem; gap: 8px; background: #fef2f2;">
                            <i class="fas fa-arrow-right-from-bracket text-danger" style="width: 16px;"></i> {{ __('Sign Out') }}
                        </a>
                        <form id="topbarLogoutForm" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

{{-- ==========================================================================
     ASK SM CLOUD AI INTERACTIVE ASSISTANT DRAWER / MODAL
     ========================================================================== --}}
<div id="aiChatDrawer" class="ai-chat-drawer">
    <div class="ai-chat-header">
        <div class="d-flex align-items-center" style="gap: 8px;">
            <i class="fas fa-wand-magic-sparkles" style="font-size: 1.1rem;"></i>
            <div>
                <div class="font-weight-bold" style="font-size: 0.9rem; line-height: 1.1;">Ask SM Cloud AI</div>
                <div style="font-size: 0.68rem; opacity: 0.85;">Intelligent Business Assistant</div>
            </div>
        </div>
        <div class="d-flex align-items-center" style="gap: 6px;">
            <button onclick="clearAIChat()" class="btn btn-sm text-white p-0 mr-2" title="{{ __('Clear Chat') }}" style="background: transparent; border: none; font-size: 0.75rem; opacity: 0.85;">
                <i class="fas fa-trash-can"></i>
            </button>
            <button onclick="toggleAIChat()" class="btn btn-sm text-white p-0" style="background: transparent; border: none; font-size: 1rem; line-height: 1;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <div id="aiChatBody" class="ai-chat-body">
        <div class="ai-msg bot">
            👋 <b>স্বাগতম!</b> আমি <b>SM Cloud AI</b>। আজকের বিক্রয়, স্টক লেভেল, বকেয়া হিসাব বা যেকোনো রিপোর্ট সম্পর্কে আমাকে প্রশ্ন করুন।
        </div>
        <div class="d-flex flex-wrap" style="gap: 4px; margin-top: 4px;">
            <span class="ai-quick-chip" onclick="askQuickAI('আজকের মোট বিক্রয় ও লাভ কত?')">📊 আজকের বিক্রয় ও লাভ</span>
            <span class="ai-quick-chip" onclick="askQuickAI('স্টক কম থাকা প্রোডাক্ট কোনগুলো?')">📦 কম স্টক প্রোডাক্ট</span>
            <span class="ai-quick-chip" onclick="askQuickAI('কাস্টমারদের মোট বকেয়া কত?')">💰 মোট বকেয়া</span>
            <span class="ai-quick-chip" onclick="askQuickAI('বেস্ট সেলিং প্রোডাক্ট কোনগুলো?')">🔥 টপ প্রোডাক্টস</span>
        </div>
    </div>

    <div class="ai-chat-footer">
        <input type="text" id="aiInputText" class="ai-input" placeholder="আপনার প্রশ্নটি লিখুন..." onkeypress="if(event.key === 'Enter') sendAIMessage()">
        <button class="ai-send-btn" onclick="sendAIMessage()">
            <i class="fas fa-paper-plane"></i>
        </button>
    </div>
</div>

{{-- Universal Global Spotlight Search Modal --}}
@include('backend.layouts.includes.global-search-modal')

@push('js')
<script>
    // Theme Toggle Logic
    function updateThemeUI(isDark) {
        const dropdownIcon = document.getElementById('theme-dropdown-icon');
        const dropdownText = document.getElementById('theme-dropdown-text');
        const switchCheckbox = document.getElementById('themeSwitchCheckbox');

        if (dropdownIcon) {
            if (isDark) {
                dropdownIcon.classList.remove('fa-moon');
                dropdownIcon.classList.add('fa-sun');
                dropdownIcon.style.color = '#ff8c3a';
            } else {
                dropdownIcon.classList.remove('fa-sun');
                dropdownIcon.classList.add('fa-moon');
                dropdownIcon.style.color = '#872c00';
            }
        }

        if (dropdownText) {
            dropdownText.innerText = isDark ? '{{ __('Light Mode') }}' : '{{ __('Dark Mode') }}';
        }

        if (switchCheckbox) {
            switchCheckbox.checked = isDark;
        }
    }

    function toggleTheme(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const body = document.body;
        const html = document.documentElement;
        const isDark = body.classList.contains('dark-theme');
        
        if (isDark) {
            body.classList.remove('dark-theme');
            html.classList.remove('dark-theme');
            localStorage.setItem('theme', 'light');
            updateThemeUI(false);
        } else {
            body.classList.add('dark-theme');
            html.classList.add('dark-theme');
            localStorage.setItem('theme', 'dark');
            updateThemeUI(true);
        }
    }

    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-theme');
        document.documentElement.classList.add('dark-theme');
        updateThemeUI(true);
    } else {
        updateThemeUI(false);
    }

    // AI Chat Drawer Toggle & AJAX Handling
    function toggleAIChat() {
        const drawer = document.getElementById('aiChatDrawer');
        if (window.jQuery) {
            $('.dropdown.show, .dropdown-menu.show').removeClass('show');
            $('#userDropdown').dropdown('hide');
        }
        if (drawer.style.display === 'flex') {
            drawer.style.display = 'none';
        } else {
            drawer.style.display = 'flex';
            setTimeout(() => {
                document.getElementById('aiInputText')?.focus();
            }, 100);
        }
    }

    function askQuickAI(promptText) {
        document.getElementById('aiInputText').value = promptText;
        sendAIMessage();
    }

    function sendAIMessage() {
        const input = document.getElementById('aiInputText');
        const msg = input.value.trim();
        if (!msg) return;

        const body = document.getElementById('aiChatBody');
        
        // Append user msg
        const userDiv = document.createElement('div');
        userDiv.className = 'ai-msg user';
        userDiv.innerText = msg;
        body.appendChild(userDiv);
        input.value = '';

        // Append loading
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'ai-msg bot';
        loadingDiv.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> উত্তর তৈরি হচ্ছে...';
        body.appendChild(loadingDiv);
        body.scrollTop = body.scrollHeight;

        fetch("{{ route('ai-chatbot.chat') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: msg })
        })
        .then(res => res.json())
        .then(data => {
            loadingDiv.innerHTML = data.reply ? data.reply.replace(/\n/g, '<br>') : 'কোনো উত্তর পাওয়া যায়নি।';
            body.scrollTop = body.scrollHeight;
        })
        .catch(err => {
            loadingDiv.innerHTML = '<span class="text-danger">সার্ভারে সংযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।</span>';
            body.scrollTop = body.scrollHeight;
        });
    }

    function clearAIChat() {
        fetch("{{ route('ai-chatbot.clear') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then(() => {
            const body = document.getElementById('aiChatBody');
            body.innerHTML = '<div class="ai-msg bot">👋 চ্যাট হিস্ট্রি ক্লিয়ার হয়েছে! নতুন প্রশ্ন করুন।</div>';
        });
    }

    // Ctrl+K Global Search Trigger
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (typeof openGlobalSearch === 'function') {
                openGlobalSearch();
            }
        }
    });
</script>
@endpush