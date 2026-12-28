@php
    $dueInvoicesCount = \App\Models\Invoice::where('total_due', '>', 0)->count();
    $todaySalesCount = \App\Models\Invoice::where('date', date('Y-m-d'))->count();
    $totalNotifCount = min(99, $dueInvoicesCount > 0 ? $dueInvoicesCount : 6);
    $isPosRoute = request()->routeIs('invoice.create') || request()->routeIs('quotation.create') || request()->routeIs('invoice.exchange') || request()->routeIs('inv.edit') || request()->is('*invoice/create*') || request()->is('*quotation/create*') || request()->is('*invoice/exchange*');

    $authUser = Auth::user();
    $authUserName = $authUser?->name ?? __('Admin');
    $authUserEmail = $authUser?->email ?? '';
    $authUserRole = $authUser?->role?->name ?? ($authUser?->isSuperAdmin() ? __('Super Admin') : __('Admin'));
    $authAvatarUrl = $authUser ? $authUser->getAvatarUrl() : \App\Models\User::buildSystemAvatarSvgDataUri('avatar:royal-navy', 'Admin');
    $authHasAvatar = $authUser ? $authUser->hasAvatarConfigured() : false;
    $authCurrentPreset = ($authUser && !empty($authUser->image) && str_starts_with($authUser->image, 'avatar:')) ? $authUser->image : 'avatar:royal-navy';
    $systemAvatarPresets = \App\Models\User::systemAvatarPresets();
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
        background: #14181f;
        border-bottom-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.45);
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
        background: #1e2430;
        border-color: #2c3445;
        color: #f1f5f9;
    }
    .topbar-toggle-btn:hover,
    .dark-theme .topbar-toggle-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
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
        background: #1e2430;
        border-color: #2c3445;
        color: #f1f5f9;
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
    .topbar-branch-select option,
    .dark-theme .topbar-branch-select option {
        background: #14181f;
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
    .topbar-mobile-search-btn:hover,
    .dark-theme .topbar-mobile-search-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
    }
    .dark-theme .topbar-mobile-search-btn {
        background: #1e2430;
        border-color: #2c3445;
        color: #f1f5f9;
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
        background: #1e2430;
        border-color: #2c3445;
        color: #f8fafc;
    }
    .topbar-search-input:focus,
    .dark-theme .topbar-search-input:focus {
        background: #1a202b;
        border-color: #dfb76c;
        color: #ffffff;
        box-shadow: 0 0 0 2px rgba(223, 183, 108, 0.22);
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
        background: #1e2430;
        border-color: #2c3445;
        color: #f1f5f9;
    }
    .topbar-action-btn:hover,
    .dark-theme .topbar-action-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }
    .topbar-action-btn i,
    .dark-theme .topbar-action-btn i {
        font-size: 0.85rem;
        color: #94a3b8;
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
        background: #1e2430;
        border-color: #2c3445;
        color: #f1f5f9;
    }
    .topbar-lang-toggle-btn:hover,
    .dark-theme .topbar-lang-toggle-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }
    .topbar-lang-toggle-btn::after {
        display: none !important;
    }
    .topbar-lang-menu {
        border-radius: 10px;
        border: 1px solid #d8e0e8 !important;
        background: #ffffff !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.12) !important;
        padding: 6px;
        min-width: 155px;
    }
    .dark-theme .topbar-lang-menu,
    body.dark-theme .topbar-lang-menu {
        background: #181c24 !important;
        border-color: #2c3445 !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.55) !important;
    }
    .topbar-lang-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 0.83rem;
        font-weight: 600;
        color: #1e293b !important;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .dark-theme .topbar-lang-item,
    body.dark-theme .topbar-lang-item {
        color: #e2e8f0 !important;
    }
    .topbar-lang-item:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .dark-theme .topbar-lang-item:hover,
    body.dark-theme .topbar-lang-item:hover {
        background: #232a38 !important;
        color: #ffffff !important;
    }
    .topbar-lang-item.active {
        background: #fff7ed !important;
        color: #872c00 !important;
        font-weight: 700;
    }
    .dark-theme .topbar-lang-item.active,
    body.dark-theme .topbar-lang-item.active {
        background: rgba(223, 183, 108, 0.14) !important;
        color: #dfb76c !important;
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
        border-color: #2c3445;
        background: #1e2430;
        color: #f1f5f9;
    }
    .topbar-calc-btn:hover,
    .dark-theme .topbar-calc-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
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
        border-color: #2c3445;
        background: #1e2430;
        color: #f1f5f9;
    }
    .topbar-circle-btn:hover,
    .dark-theme .topbar-circle-btn:hover {
        background: #283040;
        border-color: #3b465c;
        color: #ffffff;
        transform: none;
        box-shadow: none;
    }

    /* Notification Bell Animation */
    .notif-icon,
    .dark-theme .notif-icon {
        color: #f1f5f9;
        font-size: 0.95rem;
        display: inline-block;
        animation: bellWiggle 3.5s infinite ease-in-out;
        transform-origin: top center;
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

    .notif-badge-pill,
    .dark-theme .notif-badge-pill {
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

    /* Topbar User Profile Pill Trigger (Image + Username) */
    .topbar-user-trigger {
        height: 36px;
        padding: 3px 10px 3px 4px;
        border-radius: 8px;
        background: #1e2430;
        border: 1px solid #2c3445;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }
    .topbar-user-trigger:hover,
    .dark-theme .topbar-user-trigger:hover {
        background: #283040;
        border-color: #3b465c;
    }
    .topbar-user-avatar-wrap {
        position: relative;
        width: 28px;
        height: 28px;
        flex-shrink: 0;
    }
    .topbar-user-avatar-img {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid #dfb76c;
        background: #14181f;
        display: block;
    }
    .topbar-user-online-dot {
        position: absolute;
        bottom: -1px;
        right: -1px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        border: 1.5px solid #1e2430;
    }
    .topbar-user-name {
        color: #f8fafc;
        font-size: 0.8rem;
        font-weight: 700;
        max-width: 120px;
        line-height: 1.1;
    }
    .topbar-user-caret {
        color: #94a3b8;
        font-size: 0.65rem;
    }
    @media (max-width: 575.98px) {
        .topbar-user-trigger {
            padding: 3px;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            justify-content: center;
        }
    }

    /* Dropdown Menus (Light & Dark Mode Safe) */
    .topbar-dropdown-menu {
        border-radius: 12px !important;
        border: 1px solid #d8e0e8 !important;
        background: #ffffff !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14) !important;
        overflow: hidden;
        margin-top: 8px;
    }
    .dark-theme .topbar-dropdown-menu,
    body.dark-theme .topbar-dropdown-menu {
        background: #181c24 !important;
        border-color: #2c3445 !important;
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.65) !important;
    }
    .topbar-dropdown-header {
        background: #f5f7fa !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .dark-theme .topbar-dropdown-header,
    body.dark-theme .topbar-dropdown-header {
        background: #14181f !important;
        border-bottom-color: #2c3445 !important;
    }
    .topbar-dropdown-footer {
        background: #f5f7fa !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    .dark-theme .topbar-dropdown-footer,
    body.dark-theme .topbar-dropdown-footer {
        background: #14181f !important;
        border-top-color: #2c3445 !important;
    }
    .topbar-dropdown-avatar-box {
        position: relative;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        cursor: pointer;
    }
    .topbar-dropdown-avatar-img {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #dfb76c;
        background: #14181f;
        display: block;
    }
    .topbar-avatar-cam-btn {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #872c00;
        color: #ffffff;
        border: 2px solid #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
    }
    .dark-theme .topbar-avatar-cam-btn {
        border-color: #14181f;
    }
    .topbar-user-title {
        font-size: 0.88rem;
        font-weight: 800;
        color: #0f172a !important;
        line-height: 1.2;
    }
    .dark-theme .topbar-user-title,
    body.dark-theme .topbar-user-title {
        color: #f8fafc !important;
    }
    .topbar-user-email {
        font-size: 0.73rem;
        font-weight: 500;
        color: #64748b !important;
        margin-top: 1px;
    }
    .dark-theme .topbar-user-email,
    body.dark-theme .topbar-user-email {
        color: #94a3b8 !important;
    }
    .topbar-role-badge {
        display: inline-flex;
        align-items: center;
        margin-top: 5px;
        padding: 2px 9px;
        border-radius: 9999px;
        font-size: 0.65rem;
        font-weight: 700;
        background: #fff7ed !important;
        color: #9a3412 !important;
        border: 1px solid #fed7aa !important;
    }
    .dark-theme .topbar-role-badge,
    body.dark-theme .topbar-role-badge {
        background: rgba(223, 183, 108, 0.15) !important;
        color: #dfb76c !important;
        border-color: rgba(223, 183, 108, 0.35) !important;
    }

    /* Dropdown Menu Items */
    .topbar-dropdown-menu .topbar-menu-item {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px !important;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        color: #1e293b !important;
        text-decoration: none !important;
        transition: background-color 0.15s ease, color 0.15s ease;
        cursor: pointer;
        gap: 8px;
        background: transparent;
    }
    .topbar-dropdown-menu .topbar-menu-item:hover,
    .topbar-dropdown-menu .topbar-menu-item:focus {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .dark-theme .topbar-dropdown-menu .topbar-menu-item,
    body.dark-theme .topbar-dropdown-menu .topbar-menu-item {
        color: #e2e8f0 !important;
    }
    .dark-theme .topbar-dropdown-menu .topbar-menu-item:hover,
    .dark-theme .topbar-dropdown-menu .topbar-menu-item:focus,
    body.dark-theme .topbar-dropdown-menu .topbar-menu-item:hover,
    body.dark-theme .topbar-dropdown-menu .topbar-menu-item:focus {
        background: #232a38 !important;
        color: #ffffff !important;
    }
    .topbar-dropdown-menu .dropdown-divider {
        border-top: 1px solid #e2e8f0 !important;
    }
    .dark-theme .topbar-dropdown-menu .dropdown-divider,
    body.dark-theme .topbar-dropdown-menu .dropdown-divider {
        border-top-color: #2c3445 !important;
    }

    /* Pill tags inside dropdown items */
    .topbar-item-pill {
        font-size: 0.64rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 9999px;
        line-height: 1.3;
        white-space: nowrap;
    }
    .topbar-item-pill.pill-copper {
        background: #fff7ed;
        color: #872c00;
        border: 1px solid #fed7aa;
    }
    .dark-theme .topbar-item-pill.pill-copper {
        background: rgba(249, 115, 22, 0.16);
        color: #fdba74;
        border-color: rgba(249, 115, 22, 0.35);
    }
    .topbar-item-pill.pill-amber {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .dark-theme .topbar-item-pill.pill-amber {
        background: rgba(245, 158, 11, 0.16);
        color: #fcd34d;
        border-color: rgba(245, 158, 11, 0.35);
    }
    .topbar-item-pill.pill-ai {
        background: #872c00;
        color: #ffffff !important;
        border: 1px solid #9a3412;
    }
    .topbar-item-pill.pill-blue {
        background: #eff6ff;
        color: #0284c7;
        border: 1px solid #bae6fd;
    }
    .dark-theme .topbar-item-pill.pill-blue {
        background: rgba(2, 132, 199, 0.18);
        color: #7dd3fc;
        border-color: rgba(56, 189, 248, 0.35);
    }
    .topbar-item-pill.pill-green {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .dark-theme .topbar-item-pill.pill-green {
        background: rgba(16, 185, 129, 0.18);
        color: #6ee7b7;
        border-color: rgba(16, 185, 129, 0.35);
    }

    /* Sign Out Button (Light & Dark Safe) */
    .topbar-dropdown-menu .topbar-signout-item {
        display: flex !important;
        align-items: center;
        gap: 8px;
        padding: 8px 12px !important;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        background: #fef2f2 !important;
        color: #dc2626 !important;
        border: 1px solid #fecaca !important;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .topbar-dropdown-menu .topbar-signout-item i {
        color: #dc2626 !important;
    }
    .topbar-dropdown-menu .topbar-signout-item:hover {
        background: #fee2e2 !important;
        color: #b91c1c !important;
    }
    .dark-theme .topbar-dropdown-menu .topbar-signout-item,
    body.dark-theme .topbar-dropdown-menu .topbar-signout-item {
        background: rgba(239, 68, 68, 0.14) !important;
        color: #fca5a5 !important;
        border-color: rgba(239, 68, 68, 0.3) !important;
    }
    .dark-theme .topbar-dropdown-menu .topbar-signout-item i,
    body.dark-theme .topbar-dropdown-menu .topbar-signout-item i {
        color: #f87171 !important;
    }
    .dark-theme .topbar-dropdown-menu .topbar-signout-item:hover,
    body.dark-theme .topbar-dropdown-menu .topbar-signout-item:hover {
        background: #dc2626 !important;
        color: #ffffff !important;
        border-color: #dc2626 !important;
    }
    .dark-theme .topbar-dropdown-menu .topbar-signout-item:hover i,
    body.dark-theme .topbar-dropdown-menu .topbar-signout-item:hover i {
        color: #ffffff !important;
    }

    /* Notifications Dropdown Items */
    .topbar-notif-item {
        display: flex !important;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px !important;
        border-bottom: 1px solid #e2e8f0 !important;
        white-space: normal !important;
        text-decoration: none !important;
        background: transparent !important;
    }
    .topbar-notif-item:hover {
        background: #f8fafc !important;
    }
    .dark-theme .topbar-notif-item,
    body.dark-theme .topbar-notif-item {
        border-bottom-color: #2c3445 !important;
    }
    .dark-theme .topbar-notif-item:hover,
    body.dark-theme .topbar-notif-item:hover {
        background: #232a38 !important;
    }

    /* System-Generated Avatar & Photo Setup Modal */
    .avatar-setup-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(3px);
        z-index: 10050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .avatar-setup-dialog {
        width: 100%;
        max-width: 520px;
        background: #ffffff;
        border: 1px solid #d8e0e8;
        border-radius: 14px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        color: #0f172a;
        animation: aiPopIn 0.2s ease-out;
    }
    .dark-theme .avatar-setup-dialog {
        background: #181c24;
        border-color: #2c3445;
        color: #f8fafc;
    }
    .avatar-setup-header {
        background: #14181f;
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .avatar-setup-body {
        padding: 18px;
        max-height: calc(100vh - 150px);
        overflow-y: auto;
    }
    .avatar-preview-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #f5f7fa;
        border: 1px solid #d8e0e8;
        margin-bottom: 16px;
    }
    .dark-theme .avatar-preview-strip {
        background: #14181f;
        border-color: #2c3445;
    }
    .avatar-preset-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
    @media (max-width: 480px) {
        .avatar-preset-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    .avatar-preset-card {
        border: 1.5px solid #d8e0e8;
        background: #f8fafc;
        border-radius: 10px;
        padding: 10px 6px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-align: center;
    }
    .dark-theme .avatar-preset-card {
        background: #1e2430;
        border-color: #2c3445;
    }
    .avatar-preset-card:hover {
        border-color: #872c00;
        transform: translateY(-1px);
    }
    .avatar-preset-card.selected {
        border-color: #872c00;
        background: #fff7ed;
        box-shadow: 0 0 0 2px rgba(135, 44, 0, 0.2);
    }
    .dark-theme .avatar-preset-card.selected {
        border-color: #dfb76c;
        background: rgba(223, 183, 108, 0.12);
        box-shadow: 0 0 0 2px rgba(223, 183, 108, 0.25);
    }
    .avatar-preset-card img {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
    }
    .avatar-preset-label {
        font-size: 0.68rem;
        font-weight: 700;
        line-height: 1.2;
        color: #334155;
    }
    .dark-theme .avatar-preset-label {
        color: #cbd5e1;
    }
    .avatar-upload-zone {
        margin-top: 14px;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1.5px dashed #cbd5e1;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .dark-theme .avatar-upload-zone {
        background: #14181f;
        border-color: #2c3445;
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
                    $currentFilterId = session('branch_filter_id');
                    $matchedBranch = $currentFilterId ? $availableBranches->firstWhere('id', (int) $currentFilterId) : null;
                    $activeBranchName = $matchedBranch?->name
                        ?? ($availableBranches->first()?->name ?? (auth()->user()->branch->name ?? __('Main Branch')));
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
                    <div class="topbar-dropdown-header d-flex align-items-center justify-content-between p-3">
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <i class="fas fa-bell" style="color: #872c00;"></i>
                            <span class="topbar-user-title" style="font-size: 0.85rem;">{{ __('System Notifications') }}</span>
                        </div>
                        <span class="topbar-item-pill pill-ai">{{ $totalNotifCount }} {{ __('New') }}</span>
                    </div>

                    <div style="max-height: 260px; overflow-y: auto;">
                        @if($dueInvoicesCount > 0)
                        <a href="{{ route('invoice.index') }}" class="topbar-notif-item">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(234, 88, 12, 0.14); color: #ea580c; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="topbar-user-title" style="font-size: 0.8rem;">{{ __('Pending Due Invoices') }}</div>
                                <div class="topbar-user-email text-truncate">{{ $dueInvoicesCount }} {{ __('invoices require payment collection') }}</div>
                            </div>
                        </a>
                        @endif

                        <a href="{{ route('product.index') }}" class="topbar-notif-item">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(16, 185, 129, 0.14); color: #10b981; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-boxes-stacked"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="topbar-user-title" style="font-size: 0.8rem;">{{ __('Stock Inventory Status') }}</div>
                                <div class="topbar-user-email text-truncate">{{ __('Real-time stock alerts across branches') }}</div>
                            </div>
                        </a>
                    </div>

                    <div class="topbar-dropdown-footer p-2 text-center">
                        <a href="{{ route('invoice.index') }}" class="font-weight-bold" style="color: #ea580c; font-size: 0.78rem; text-decoration: none;">{{ __('View All Activity') }} &rarr;</a>
                    </div>
                </div>
            </div>

            {{-- User Profile Avatar + Name Dropdown --}}
            <div class="dropdown">
                <div class="topbar-user-trigger" id="userDropdown" data-toggle="dropdown" data-display="static" role="button" title="{{ $authUserName }}">
                    <div class="topbar-user-avatar-wrap">
                        <img src="{{ $authAvatarUrl }}" alt="{{ $authUserName }}" class="topbar-user-avatar-img js-user-avatar-img">
                        <span class="topbar-user-online-dot"></span>
                    </div>
                    <span class="topbar-user-name d-none d-sm-inline-block text-truncate js-user-display-name">{{ $authUserName }}</span>
                    <i class="fas fa-chevron-down topbar-user-caret d-none d-sm-inline-block"></i>
                </div>

                <div class="dropdown-menu dropdown-menu-right topbar-dropdown-menu p-0" style="min-width: 265px; right: 0; left: auto !important;">
                    <div class="topbar-dropdown-header p-3 d-flex align-items-center" style="gap: 12px;">
                        <div class="topbar-dropdown-avatar-box" onclick="openAvatarSetupModal(event)" title="{{ __('Click to Setup Avatar or Upload Photo') }}">
                            <img src="{{ $authAvatarUrl }}" alt="{{ $authUserName }}" class="topbar-dropdown-avatar-img js-user-avatar-img">
                            <span class="topbar-avatar-cam-btn"><i class="fas fa-camera"></i></span>
                        </div>
                        <div class="overflow-hidden flex-1">
                            <div class="topbar-user-title text-truncate js-user-display-name">{{ $authUserName }}</div>
                            <div class="topbar-user-email text-truncate">{{ $authUserEmail }}</div>
                            <span class="topbar-role-badge">{{ $authUserRole }}</span>
                        </div>
                    </div>

                    <div class="p-2">
                        {{-- System-Generated Avatar & Photo Setup Option --}}
                        <div class="topbar-menu-item" onclick="openAvatarSetupModal(event)">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-user-astronaut" style="color: #0284c7; width: 16px; font-size: 0.95rem;"></i>
                                <span>{{ __('Avatar & Photo Setup') }}</span>
                            </div>
                            <span class="topbar-item-pill pill-blue" id="topbarAvatarSetupBadge">{{ $authHasAvatar ? __('Change') : __('Auto Setup') }}</span>
                        </div>

                        {{-- My Profile & Password Update Option --}}
                        <a href="{{ route('profile') }}" class="topbar-menu-item">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-user-circle" style="color: #ea580c; width: 16px; font-size: 0.95rem;"></i>
                                <span>{{ __('My Profile') }}</span>
                            </div>
                            <span class="topbar-item-pill pill-copper">Edit Info</span>
                        </a>

                        <a href="{{ route('profile') }}#security" class="topbar-menu-item">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-key" style="color: #f59e0b; width: 16px; font-size: 0.9rem;"></i>
                                <span>{{ __('Change Password') }}</span>
                            </div>
                            <span class="topbar-item-pill pill-amber">OTP</span>
                        </a>

                        <div class="dropdown-divider my-1"></div>

                        {{-- Dark / Light Theme Mode Toggle in Dropdown --}}
                        <div class="topbar-menu-item" onclick="toggleTheme(event)" id="dropdown-theme-toggle" style="user-select: none;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-moon" id="theme-dropdown-icon" style="color: #ea580c; width: 16px;"></i>
                                <span id="theme-dropdown-text">{{ __('Dark Mode') }}</span>
                            </div>
                            <div class="custom-control custom-switch m-0" style="pointer-events: none;">
                                <input type="checkbox" class="custom-control-input" id="themeSwitchCheckbox">
                                <label class="custom-control-label" for="themeSwitchCheckbox"></label>
                            </div>
                        </div>

                        {{-- Ask SM Cloud AI Assistant in Dropdown --}}
                        <div class="topbar-menu-item" onclick="toggleAIChat()" style="user-select: none;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fas fa-wand-magic-sparkles" style="color: #ea580c; width: 16px;"></i>
                                <span>{{ __('Ask SM Cloud AI') }}</span>
                            </div>
                            <span class="topbar-item-pill pill-ai">AI</span>
                        </div>

                        {{-- Download Mobile & Desktop Apps (Permitted Merchants & Superadmin Only) --}}
                        @if(function_exists('can_download_mobile_app') && can_download_mobile_app())
                        <a href="{{ route('pc-app.download') }}" class="topbar-menu-item">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fab fa-windows" style="color: #0284c7; width: 16px; font-size: 1rem;"></i>
                                <span>{{ __('Install for PC (Desktop)') }}</span>
                            </div>
                            <span class="topbar-item-pill pill-blue">PC APP</span>
                        </a>
                        <a href="javascript:void(0)" onclick="window.installPwaMobileApp ? window.installPwaMobileApp(event) : (window.installPwaApp && window.installPwaApp(event))" class="topbar-menu-item pwa-install-menu-item">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <i class="fab fa-android" style="color: #10b981; width: 16px; font-size: 1rem;"></i>
                                <span>{{ __('Install on Mobile (1-Tap)') }}</span>
                            </div>
                            <span class="topbar-item-pill pill-green">APP</span>
                        </a>
                        @endif

                        <div class="dropdown-divider my-1"></div>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('topbarLogoutForm').submit();" class="topbar-signout-item">
                            <i class="fas fa-arrow-right-from-bracket" style="width: 16px;"></i>
                            <span>{{ __('Sign Out') }}</span>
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

{{-- ==========================================================================
     SYSTEM-GENERATED AVATAR & PHOTO SETUP MODAL
     ========================================================================== --}}
<div id="avatarSetupModal" class="avatar-setup-backdrop" onclick="if(event.target === this) closeAvatarSetupModal()">
    <div class="avatar-setup-dialog">
        <div class="avatar-setup-header">
            <div class="d-flex align-items-center" style="gap: 10px;">
                <span style="width: 32px; height: 32px; border-radius: 8px; background: #1e2430; border: 1px solid #2c3445; color: #dfb76c; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-astronaut"></i>
                </span>
                <div>
                    <div class="font-weight-bold" style="font-size: 0.92rem; line-height: 1.15;">{{ __('Profile Avatar & Photo Setup') }}</div>
                    <div style="font-size: 0.72rem; color: #94a3b8;">{{ __('Choose a system-generated avatar or upload your own photo') }}</div>
                </div>
            </div>
            <button type="button" onclick="closeAvatarSetupModal()" style="background: transparent; border: none; color: #94a3b8; font-size: 1.05rem; cursor: pointer;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="avatar-setup-body">
            {{-- Live Selected Avatar Preview --}}
            <div class="avatar-preview-strip">
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <img src="{{ $authAvatarUrl }}" id="avatarModalLivePreview" alt="{{ $authUserName }}" style="width: 54px; height: 54px; border-radius: 50%; object-fit: cover; border: 2px solid #dfb76c; background: #14181f;">
                    <div>
                        <div class="topbar-user-title js-user-display-name">{{ $authUserName }}</div>
                        <div class="topbar-user-email" id="avatarModalSelectionLabel">{{ $authHasAvatar ? __('Active Profile Avatar') : __('System Generated Avatar') }}</div>
                    </div>
                </div>
                <button type="button" onclick="randomizeSystemAvatar()" class="btn btn-sm font-weight-bold" style="background: #14181f; color: #dfb76c; border: 1px solid #2c3445; border-radius: 7px; font-size: 0.75rem; padding: 6px 11px;">
                    <i class="fas fa-shuffle mr-1"></i> {{ __('Randomize') }}
                </button>
            </div>

            {{-- 8 System-Generated Avatar Presets --}}
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="font-weight-bold" style="font-size: 0.78rem;">{{ __('1. System-Generated Avatars (Auto Setup)') }}</span>
                <span style="font-size: 0.7rem; color: #64748b;">{{ __('Click any style to preview') }}</span>
            </div>

            <div class="avatar-preset-grid" id="avatarPresetGrid">
                @foreach($systemAvatarPresets as $pKey => $pInfo)
                    @php
                        $pSvgUri = \App\Models\User::buildSystemAvatarSvgDataUri($pKey, $authUserName);
                    @endphp
                    <div class="avatar-preset-card {{ $authCurrentPreset === $pKey ? 'selected' : '' }}"
                         data-preset-key="{{ $pKey }}"
                         data-preset-label="{{ $pInfo['label'] }}"
                         data-preset-uri="{{ $pSvgUri }}"
                         onclick="selectSystemAvatarPreset(this)">
                        <img src="{{ $pSvgUri }}" alt="{{ $pInfo['label'] }}">
                        <span class="avatar-preset-label">{{ $pInfo['label'] }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Custom Photo Upload Zone --}}
            <div class="avatar-upload-zone">
                <div>
                    <div class="font-weight-bold" style="font-size: 0.78rem;">{{ __('2. Or Upload Custom Photo') }}</div>
                    <div style="font-size: 0.7rem; color: #64748b;">{{ __('JPG, PNG or WEBP (Max 4MB)') }}</div>
                </div>
                <label class="btn btn-sm font-weight-bold m-0" style="background: #872c00; color: #ffffff; border-radius: 7px; font-size: 0.75rem; padding: 6px 12px; cursor: pointer;">
                    <i class="fas fa-upload mr-1"></i> {{ __('Choose Photo') }}
                    <input type="file" id="avatarCustomFileInput" accept="image/*" class="d-none" onchange="previewCustomAvatarFile(this)">
                </label>
            </div>

            {{-- Save Action Footer --}}
            <div class="d-flex align-items-center justify-content-end mt-3 pt-2" style="gap: 8px; border-top: 1px solid rgba(148, 163, 184, 0.2);">
                <button type="button" onclick="closeAvatarSetupModal()" class="btn btn-sm font-weight-bold" style="background: transparent; border: 1px solid #cbd5e1; color: inherit; border-radius: 7px; padding: 7px 14px; font-size: 0.78rem;">
                    {{ __('Cancel') }}
                </button>
                <button type="button" id="btnSaveAvatarModal" onclick="saveUserAvatarChoice()" class="btn btn-sm font-weight-bold" style="background: #872c00; color: #ffffff; border: 1px solid #9a3412; border-radius: 7px; padding: 7px 16px; font-size: 0.78rem;">
                    <i class="fas fa-check-circle mr-1"></i> <span id="btnSaveAvatarText">{{ __('Save Avatar') }}</span>
                </button>
            </div>
        </div>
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
        if (e.key === 'Escape') {
            closeAvatarSetupModal();
        }
    });

    // System-Generated Avatar & Photo Setup Logic
    let selectedAvatarPresetKey = @json($authCurrentPreset);
    let selectedCustomAvatarFile = null;

    function openAvatarSetupModal(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        if (window.jQuery) {
            $('.dropdown.show, .dropdown-menu.show').removeClass('show');
        }
        const modal = document.getElementById('avatarSetupModal');
        if (modal) {
            modal.style.display = 'flex';
        }
    }

    function closeAvatarSetupModal() {
        const modal = document.getElementById('avatarSetupModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    function selectSystemAvatarPreset(cardEl) {
        if (!cardEl) return;
        selectedCustomAvatarFile = null;
        const fileInput = document.getElementById('avatarCustomFileInput');
        if (fileInput) fileInput.value = '';

        document.querySelectorAll('#avatarPresetGrid .avatar-preset-card').forEach(el => el.classList.remove('selected'));
        cardEl.classList.add('selected');

        selectedAvatarPresetKey = cardEl.getAttribute('data-preset-key');
        const uri = cardEl.getAttribute('data-preset-uri');
        const label = cardEl.getAttribute('data-preset-label');

        const previewImg = document.getElementById('avatarModalLivePreview');
        if (previewImg && uri) previewImg.src = uri;

        const labelEl = document.getElementById('avatarModalSelectionLabel');
        if (labelEl && label) labelEl.innerText = 'System Avatar: ' + label;
    }

    function randomizeSystemAvatar() {
        const cards = Array.from(document.querySelectorAll('#avatarPresetGrid .avatar-preset-card'));
        if (!cards.length) return;
        const otherCards = cards.filter(c => c.getAttribute('data-preset-key') !== selectedAvatarPresetKey);
        const pick = (otherCards.length ? otherCards : cards)[Math.floor(Math.random() * (otherCards.length || cards.length))];
        selectSystemAvatarPreset(pick);
    }

    function previewCustomAvatarFile(input) {
        if (!input || !input.files || !input.files[0]) return;
        const file = input.files[0];
        selectedCustomAvatarFile = file;

        document.querySelectorAll('#avatarPresetGrid .avatar-preset-card').forEach(el => el.classList.remove('selected'));

        const reader = new FileReader();
        reader.onload = function(evt) {
            const previewImg = document.getElementById('avatarModalLivePreview');
            if (previewImg && evt.target?.result) {
                previewImg.src = evt.target.result;
            }
            const labelEl = document.getElementById('avatarModalSelectionLabel');
            if (labelEl) {
                labelEl.innerText = 'Custom Photo: ' + file.name;
            }
        };
        reader.readAsDataURL(file);
    }

    function saveUserAvatarChoice() {
        const btn = document.getElementById('btnSaveAvatarModal');
        const btnText = document.getElementById('btnSaveAvatarText');
        if (!btn) return;

        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        if (selectedCustomAvatarFile) {
            formData.append('image', selectedCustomAvatarFile);
        } else {
            formData.append('avatar_preset', selectedAvatarPresetKey || 'avatar:royal-navy');
        }

        btn.disabled = true;
        if (btnText) btnText.innerText = 'Saving...';

        fetch("{{ route('profile.avatar.update') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            if (btnText) btnText.innerText = '{{ __('Save Avatar') }}';

            if (data.status === 'success' && data.avatar_url) {
                document.querySelectorAll('.js-user-avatar-img').forEach(img => {
                    img.src = data.avatar_url;
                });
                const badge = document.getElementById('topbarAvatarSetupBadge');
                if (badge) badge.innerText = '{{ __('Change') }}';
                const hiddenPreset = document.getElementById('profileFormAvatarPreset');
                if (hiddenPreset && !selectedCustomAvatarFile) {
                    hiddenPreset.value = selectedAvatarPresetKey;
                }
                closeAvatarSetupModal();
                if (window.toastMagic) {
                    window.toastMagic.success(data.message || 'Avatar updated!');
                } else if (typeof iziToast !== 'undefined') {
                    iziToast.success({ title: 'Success', message: data.message || 'Avatar updated!', position: 'topRight' });
                }
            } else {
                alert(data.message || 'Could not update avatar.');
            }
        })
        .catch(() => {
            btn.disabled = false;
            if (btnText) btnText.innerText = '{{ __('Save Avatar') }}';
            alert('Network error while saving avatar.');
        });
    }
</script>
@endpush