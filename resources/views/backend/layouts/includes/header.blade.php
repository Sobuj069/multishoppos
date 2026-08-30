<style>
    /* ==========================================================================
       MODERN TOP NAVBAR HEADER STYLES (ORANGE / SLATE / EMERALD - NO BLUE)
       ========================================================================== */
    .app-topbar {
        height: 64px;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        padding: 0 1.25rem;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
        transition: background-color 0.3s ease, border-color 0.3s ease;
        font-family: 'Times New Roman', Times, serif !important;
    }
    .dark-theme .app-topbar {
        background: #1e293b;
        border-bottom-color: #334155;
    }

    .topbar-wrapper {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Action Icon Button */
    .topbar-icon-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .dark-theme .topbar-icon-btn {
        background: #0f172a;
        border-color: #334155;
        color: #94a3b8;
    }
    .topbar-icon-btn:hover {
        background: #fff7ed;
        color: #FF6700;
        border-color: #ffedd5;
        transform: translateY(-1px);
    }
    .dark-theme .topbar-icon-btn:hover {
        background: #1e293b;
        color: #FF6700;
        border-color: #FF6700;
    }

    /* Topbar Group Capsule */
    .topbar-capsule {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 30px;
        padding: 3px 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .dark-theme .topbar-capsule {
        background: #0f172a;
        border-color: #334155;
    }

    /* Live Clock Pill */
    .topbar-clock-pill {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 0 10px 0 6px;
        font-size: 0.78rem;
        font-weight: 800;
        color: #334155;
        border-right: 1px solid #e2e8f0;
        letter-spacing: 0.5px;
    }
    .dark-theme .topbar-clock-pill {
        color: #e2e8f0;
        border-right-color: #334155;
    }
    .clock-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 8px #10b981;
    }

    /* Language Switcher */
    .topbar-lang-switch {
        display: inline-flex;
        background: #e2e8f0;
        border-radius: 20px;
        padding: 2px;
        gap: 2px;
    }
    .dark-theme .topbar-lang-switch {
        background: #334155;
    }
    .topbar-lang-link {
        font-size: 0.7rem;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 16px;
        color: #64748b;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .topbar-lang-link.active {
        background: #FF6700;
        color: #ffffff !important;
        box-shadow: 0 1px 4px rgba(255, 103, 0, 0.3);
    }
    .dark-theme .topbar-lang-link.active {
        background: #FF6700;
        color: #ffffff !important;
    }

    /* WhatsApp Button */
    .topbar-wa-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #16a34a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .topbar-wa-btn:hover {
        background: #16a34a;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(22, 163, 74, 0.25);
    }

    /* Branch Selector Box */
    .topbar-branch-box {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #334155;
    }
    .dark-theme .topbar-branch-box {
        background: #0f172a;
        border-color: #334155;
        color: #e2e8f0;
    }
    .topbar-branch-select {
        background: transparent;
        border: none;
        font-size: 0.78rem;
        font-weight: 800;
        color: inherit;
        outline: none;
        cursor: pointer;
        padding-right: 4px;
    }

    /* User Profile Trigger */
    .topbar-profile-trigger {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 10px 4px 4px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    .dark-theme .topbar-profile-trigger {
        background: #0f172a;
        border-color: #334155;
    }
    .topbar-profile-trigger:hover {
        background: #ffffff;
        border-color: #FF6700;
        box-shadow: 0 4px 12px rgba(255, 103, 0, 0.15);
    }
    .topbar-profile-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF6700, #FF8C38);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 900;
        flex-shrink: 0;
    }
    .topbar-profile-name {
        font-size: 0.78rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }
    .dark-theme .topbar-profile-name {
        color: #f8fafc;
    }
    .topbar-profile-role {
        font-size: 0.65rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>

<header class="app-topbar">
    <div class="topbar-wrapper">
        
        {{-- Left: Navigation Toggles --}}
        <div class="d-flex align-items-center" style="gap: 8px;">
            <button onclick="toggleSidebar()" class="topbar-icon-btn" title="{{ __('Toggle Sidebar') }}">
                <i class="fas fa-bars-staggered"></i>
            </button>
            <button id="full-hide-toggle" class="topbar-icon-btn" title="{{ __('Full Width View') }}">
                <i class="fas fa-eye-slash"></i>
            </button>
            <span class="d-none d-md-inline-block badge border ml-2 px-2.5 py-1.5" style="font-size: 0.75rem; font-weight: 800; color: #FF6700; border-color: #ffedd5 !important; background: #fff7ed;">
                <i class="fas fa-store mr-1"></i> {{ get_setting('com_name') ?: 'MultiShop POS' }}
            </span>
        </div>

        {{-- Right: System Suite & User Profile --}}
        <div class="d-flex align-items-center" style="gap: 10px;">
            @php
                $supportNumber = (env('APP_MODE') == 'demo') ? '01784-159071' : '01901-166585';
                $waNumber = '88' . str_replace('-', '', $supportNumber);
            @endphp
            
            {{-- Tools Capsule (Clock, Calculator, Fullscreen, Theme, Lang) --}}
            <div class="d-none d-sm-inline-flex topbar-capsule">
                <div class="topbar-clock-pill">
                    <span class="clock-live-dot"></span>
                    <span id="digital-clock">00:00:00 AM</span>
                </div>

                <button id="calculator-toggle" class="topbar-icon-btn border-0 bg-transparent" title="{{ __('Quick Calculator') }}" style="width: 32px; height: 32px;">
                    <i class="fas fa-calculator text-muted"></i>
                </button>

                <button id="full-screen-toggle" class="topbar-icon-btn border-0 bg-transparent" title="{{ __('Full Screen') }}" style="width: 32px; height: 32px;">
                    <i class="fas fa-expand text-muted"></i>
                </button>
                
                <button id="theme-toggle" class="topbar-icon-btn border-0 bg-transparent" title="{{ __('Switch Theme') }}" style="width: 32px; height: 32px;">
                    <i class="fas fa-moon text-muted"></i>
                </button>

                <div class="topbar-lang-switch ml-1">
                    <a href="{{ url('lang/en') }}" class="topbar-lang-link {{ App::getLocale() == 'en' ? 'active' : '' }}">EN</a>
                    <a href="{{ url('lang/bn') }}" class="topbar-lang-link {{ App::getLocale() == 'bn' ? 'active' : '' }}">BN</a>
                </div>
            </div>

            {{-- WhatsApp Help Button --}}
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="topbar-wa-btn d-none d-md-inline-flex" title="{{ __('WhatsApp Support') }}">
                <i class="fab fa-whatsapp"></i>
            </a>

            {{-- Branch Switcher --}}
            <div class="d-none d-md-inline-flex">
                @if (is_branch_switch_enabled() && check_permission('switch.branch'))
                <form method="POST" action="{{ route('switch.branch') }}" id="branchForm" class="m-0">
                    @csrf
                    <div class="topbar-branch-box">
                        <i class="fas fa-code-branch text-warning"></i>
                        <select name="branch_id" onchange="this.form.submit()" class="topbar-branch-select">
                            @foreach (App\Models\Branch::all() as $branch)
                                <option value="{{ $branch->id }}" {{ session('branch_filter_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
                @else
                <div class="topbar-branch-box">
                    <i class="fas fa-code-branch text-warning"></i>
                    <span>{{ auth()->user()->branch->name ?? __('Main Branch') }}</span>
                </div>
                @endif
            </div>

            {{-- Profile Dropdown --}}
            <div class="dropdown">
                <div class="topbar-profile-trigger" id="userDropdown" data-toggle="dropdown" data-display="static">
                    <div class="topbar-profile-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="d-none d-sm-flex flex-column text-left mr-1">
                        <span class="topbar-profile-name">{{ Auth::user()->name }}</span>
                        <span class="topbar-profile-role">{{ Auth::user()->role->name ?? __('Admin') }}</span>
                    </div>
                    <i class="fas fa-chevron-down text-muted" style="font-size: 0.65rem;"></i>
                </div>

                {{-- Dropdown Menu --}}
                <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 mt-2 p-0" style="min-width: 240px; border-radius: 14px; overflow: hidden;">
                    <div class="p-3 bg-light border-bottom d-flex align-items-center">
                        <div class="topbar-profile-avatar mr-2.5" style="width: 40px; height: 40px; font-size: 1rem;">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                            <span class="badge badge-pill badge-warning mt-1" style="font-size: 0.62rem; background: #fff7ed; color: #FF6700; border: 1px solid #ffedd5;">{{ Auth::user()->role->name ?? __('Admin') }}</span>
                        </div>
                    </div>

                    <div class="p-2">
                        @if (env('APP_MODE') != 'demo')
                        <a href="{{ route('profile') }}" class="dropdown-item d-flex align-items-center py-2 px-3 rounded text-dark font-weight-bold" style="font-size: 0.8rem; gap: 8px;">
                            <i class="far fa-user text-warning" style="width: 16px;"></i> {{ __('My Profile') }}
                        </a>
                        @endif
                        <div class="dropdown-divider my-1"></div>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();" class="dropdown-item d-flex align-items-center py-2 px-3 rounded text-danger font-weight-bold" style="font-size: 0.8rem; gap: 8px;">
                            <i class="fas fa-arrow-right-from-bracket text-danger" style="width: 16px;"></i> {{ __('Sign Out') }}
                        </a>
                        <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

@include('backend.layouts.includes.calculator')

@push('js')
<script>
    // Digital Clock
    function updateClock() {
        const now = new Date();
        const options = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        const timeStr = now.toLocaleTimeString('en-US', options);
        
        const clockElement = document.getElementById('digital-clock');
        const clockMobile = document.getElementById('digital-clock-mobile');
        
        if(clockElement) clockElement.textContent = timeStr;
        if(clockMobile) clockMobile.textContent = timeStr;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Full Screen Toggle Logic
    function toggleFullScreen() {
        const fsButton = document.getElementById('full-screen-toggle');
        const fsButtonMobile = document.getElementById('full-screen-toggle-mobile');
        
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
            if(fsButton) fsButton.innerHTML = '<i class="fas fa-compress text-muted"></i>';
            if(fsButtonMobile) fsButtonMobile.innerHTML = '<i class="fas fa-compress text-muted"></i><span style="font-size: 9px;">Exit</span>';
        } else {
            document.exitFullscreen();
            if(fsButton) fsButton.innerHTML = '<i class="fas fa-expand text-muted"></i>';
            if(fsButtonMobile) fsButtonMobile.innerHTML = '<i class="fas fa-expand text-muted"></i><span style="font-size: 9px;">Full</span>';
        }
    }

    document.getElementById('full-screen-toggle')?.addEventListener('click', toggleFullScreen);
    document.getElementById('full-screen-toggle-mobile')?.addEventListener('click', toggleFullScreen);

    // Theme Toggle Logic
    function toggleTheme() {
        const body = document.body;
        const html = document.documentElement;
        const icon = document.getElementById('theme-toggle')?.querySelector('i');
        const iconMobile = document.getElementById('theme-toggle-mobile')?.querySelector('i');
        
        if(body.classList.contains('dark-theme')) {
            body.classList.remove('dark-theme');
            html.classList.remove('dark-theme');
            if(icon) { icon.classList.remove('fa-sun'); icon.classList.add('fa-moon'); }
            if(iconMobile) { iconMobile.classList.remove('fa-sun'); iconMobile.classList.add('fa-moon'); }
            localStorage.setItem('theme', 'light');
        } else {
            body.classList.add('dark-theme');
            html.classList.add('dark-theme');
            if(icon) { icon.classList.remove('fa-moon'); icon.classList.add('fa-sun'); }
            if(iconMobile) { iconMobile.classList.remove('fa-moon'); iconMobile.classList.add('fa-sun'); }
            localStorage.setItem('theme', 'dark');
        }
    }

    document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
    document.getElementById('theme-toggle-mobile')?.addEventListener('click', toggleTheme);

    // Full Hide Sidebar Toggle
    const hideSidebarBtn = document.getElementById('full-hide-toggle');
    const container = document.getElementById('containerbar');
    
    if(hideSidebarBtn && container) {
        hideSidebarBtn.addEventListener('click', function() {
            container.classList.toggle('sidebar-none');
            const icon = this.querySelector('i');
            
            if(container.classList.contains('sidebar-none')) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                localStorage.setItem('sidebar_hidden', 'true');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                localStorage.setItem('sidebar_hidden', 'false');
            }
        });
    }

    // Restore States
    if (localStorage.getItem('sidebar_hidden') === 'true') {
        const container = document.getElementById('containerbar');
        if(container) container.classList.add('sidebar-none');
        const hideBtnI = document.getElementById('full-hide-toggle')?.querySelector('i');
        if(hideBtnI) { hideBtnI.classList.remove('fa-eye-slash'); hideBtnI.classList.add('fa-eye'); }
    }

    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-theme');
        document.documentElement.classList.add('dark-theme');
        const themeBtnI = document.getElementById('theme-toggle')?.querySelector('i');
        if(themeBtnI) { themeBtnI.classList.remove('fa-moon'); themeBtnI.classList.add('fa-sun'); }
    }
</script>
@endpush
