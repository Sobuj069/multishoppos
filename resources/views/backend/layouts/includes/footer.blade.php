<style>
    /* ==========================================================================
       SMCLOUD IT EXECUTIVE DESKTOP FOOTER & MOBILE FLOATING DOCK
       ========================================================================== */
    .app-desktop-footer {
        width: 100% !important;
        background: #ffffff !important;
        border-top: 1px solid #e2e8f0 !important;
        padding: 0.75rem 1.5rem !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        font-size: 0.8rem !important;
        color: #64748b !important;
        position: relative !important;
        z-index: 10 !important;
        margin-top: auto !important;
        box-sizing: border-box !important;
    }
    .dark-theme .app-desktop-footer {
        background: #0c0a1f !important;
        border-top-color: rgba(255, 255, 255, 0.08) !important;
        color: #94a3b8 !important;
    }

    .footer-side-section {
        flex: 1 1 0% !important;
        display: flex !important;
        align-items: center !important;
    }

    .footer-center-section {
        flex: 2 1 0% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
    }

    .footer-status-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 0.25rem 0.65rem !important;
        border-radius: 9999px !important;
        font-size: 0.72rem !important;
        font-weight: 600 !important;
        background: #f0fdf4 !important;
        color: #166534 !important;
        border: 1px solid #bbf7d0 !important;
    }
    .dark-theme .footer-status-pill {
        background: rgba(16, 185, 129, 0.12) !important;
        color: #34d399 !important;
        border-color: rgba(16, 185, 129, 0.3) !important;
    }

    .footer-pulse-dot {
        width: 7px !important;
        height: 7px !important;
        border-radius: 50% !important;
        background: #10b981 !important;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7) !important;
        animation: footerPulse 2s infinite !important;
    }
    @keyframes footerPulse {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .footer-badge-tag {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        padding: 0.25rem 0.65rem !important;
        border-radius: 8px !important;
        font-size: 0.72rem !important;
        font-weight: 600 !important;
        background: #f8fafc !important;
        color: #475569 !important;
        border: 1px solid #e2e8f0 !important;
    }
    .dark-theme .footer-badge-tag {
        background: rgba(255, 255, 255, 0.04) !important;
        color: #cbd5e1 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    .footer-scroll-top {
        width: 30px !important;
        height: 30px !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: #f1f5f9 !important;
        color: #64748b !important;
        border: 1px solid #e2e8f0 !important;
        cursor: pointer !important;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    }
    .footer-scroll-top:hover {
        background: #7c3aed !important;
        color: #ffffff !important;
        border-color: #7c3aed !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 10px rgba(124, 58, 237, 0.35) !important;
    }
    .dark-theme .footer-scroll-top {
        background: rgba(255, 255, 255, 0.06) !important;
        color: #94a3b8 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }
    .dark-theme .footer-scroll-top:hover {
        background: #ff6b00 !important;
        color: #ffffff !important;
        border-color: #ff6b00 !important;
        box-shadow: 0 4px 12px rgba(255, 107, 0, 0.4) !important;
    }

    /* Mobile Floating Dock */
    .mobile-floating-dock {
        position: fixed !important;
        bottom: 0 !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 1050 !important;
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border-top: 1px solid rgba(226, 232, 240, 0.9) !important;
        box-shadow: 0 -6px 25px rgba(15, 23, 42, 0.08) !important;
        padding: 0.4rem 0.75rem calc(0.4rem + env(safe-area-inset-bottom, 0px)) !important;
    }
    .dark-theme .mobile-floating-dock {
        background: rgba(12, 10, 31, 0.96) !important;
        border-top-color: rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 -8px 30px rgba(0, 0, 0, 0.55) !important;
    }

    .mobile-dock-btn {
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0.25rem 0.2rem !important;
        color: #64748b !important;
        text-decoration: none !important;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        position: relative !important;
    }
    .dark-theme .mobile-dock-btn {
        color: #94a3b8 !important;
    }
    .mobile-dock-btn.active {
        color: #7c3aed !important;
    }
    .dark-theme .mobile-dock-btn.active {
        color: #ff6b00 !important;
    }
    .mobile-dock-btn.active .dock-icon-box {
        background: #f5f3ff !important;
        color: #7c3aed !important;
        transform: translateY(-3px) scale(1.08) !important;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25) !important;
    }
    .dark-theme .mobile-dock-btn.active .dock-icon-box {
        background: rgba(255, 107, 0, 0.16) !important;
        color: #ff6b00 !important;
        box-shadow: 0 4px 14px rgba(255, 107, 0, 0.3) !important;
    }

    .dock-icon-box {
        width: 38px !important;
        height: 38px !important;
        border-radius: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.15rem !important;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    }
    .mobile-dock-btn:hover .dock-icon-box {
        color: #ff6b00 !important;
        transform: translateY(-2px) !important;
    }

    .dock-center-action {
        position: relative !important;
        top: -16px !important;
        width: 52px !important;
        height: 52px !important;
        border-radius: 50% !important;
        background: linear-gradient(135deg, #7c3aed 0%, #ff6b00 100%) !important;
        color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 0 8px 22px rgba(124, 58, 237, 0.48), 0 2px 6px rgba(255, 107, 0, 0.35) !important;
        border: 3.5px solid #ffffff !important;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        text-decoration: none !important;
    }
    .dark-theme .dock-center-action {
        border-color: #0c0a1f !important;
        box-shadow: 0 8px 25px rgba(255, 107, 0, 0.45), 0 2px 8px rgba(124, 58, 237, 0.4) !important;
    }
    .dock-center-action:hover,
    .dock-center-action:active {
        transform: scale(1.12) rotate(-5deg) !important;
        box-shadow: 0 10px 28px rgba(255, 107, 0, 0.65) !important;
    }

    .dock-label {
        font-size: 0.68rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.2px !important;
        margin-top: 2px !important;
    }

    @media (max-width: 768px) {
        .app-desktop-footer {
            display: none !important;
        }
    }
</style>

<!-- Desktop Footer -->
<footer class="app-desktop-footer">
    <!-- Left: Brand & Status -->
    <div class="footer-side-section" style="justify-content: flex-start; gap: 12px;">
        <div class="footer-status-pill">
            <span class="footer-pulse-dot"></span>
            <span>{{ __('Cloud Active') }}</span>
        </div>
        <span class="font-bold text-slate-800 dark:text-white" style="font-size: 0.82rem;">{{ get_setting('com_name') ?: config('app.name', 'MultiShop POS') }}</span>
        <span style="opacity: 0.3;">|</span>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ __('Enterprise v3.2') }}</span>
    </div>

    <!-- Center: Copyright & Brand Credential (PERFECTLY CENTERED) -->
    <div class="footer-center-section">
        <p class="font-semibold text-xs text-slate-500 dark:text-slate-400 m-0" style="letter-spacing: 0.2px;">
            © {{ date('Y') }} <span class="text-indigo-600 dark:text-indigo-400 font-bold">{{ get_setting('com_name') ?: config('app.name', 'MultiShop POS') }}</span>. {{ __('All Rights Reserved.') }}
        </p>
    </div>

    <!-- Right: Security Badge & Telemetry -->
    <div class="footer-side-section" style="justify-content: flex-end; gap: 10px;">
        <div class="footer-badge-tag">
            <i class="fas fa-lock text-emerald-500"></i>
            <span>{{ __('256-Bit SSL') }}</span>
        </div>
        <div class="footer-badge-tag">
            <i class="fas fa-bolt text-amber-500"></i>
            <span>{{ __('< 25ms Sync') }}</span>
        </div>
        <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'});" class="footer-scroll-top" title="{{ __('Scroll to Top') }}">
            <i class="fas fa-arrow-up text-xs"></i>
        </button>
    </div>
</footer>

<!-- Mobile Sleek Curved Floating Bottom Navigation -->
<nav class="md:hidden mobile-floating-dock">
    <div class="flex items-center justify-between max-w-md mx-auto px-1">
        
        <!-- 1. Home / Dashboard -->
        <a href="{{ route('dashboard') }}" class="mobile-dock-btn {{ Route::is('dashboard') ? 'active' : '' }}">
            <div class="dock-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <span class="dock-label">{{ __('Home') }}</span>
        </a>

        <!-- 2. Sales / Invoices -->
        <a href="{{ route('invoice.index') }}" class="mobile-dock-btn {{ Route::is('invoice.index') ? 'active' : '' }}">
            <div class="dock-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="dock-label">{{ __('Sales') }}</span>
        </a>

        <!-- 3. Center Elevated POS Terminal Action -->
        <div class="flex flex-col items-center justify-center px-1">
            <a href="{{ route('invoice.create') }}" class="dock-center-action" title="{{ __('POS Terminal') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </a>
            <span class="dock-label font-extrabold text-indigo-600 dark:text-orange-400" style="margin-top: -10px;">{{ __('POS') }}</span>
        </div>

        <!-- 4. Products / Inventory -->
        <a href="{{ route('product.index') }}" class="mobile-dock-btn {{ Route::is('product.index') ? 'active' : '' }}">
            <div class="dock-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <span class="dock-label">{{ __('Stock') }}</span>
        </a>

        <!-- 5. Sidebar Menu Drawer Trigger -->
        <button type="button" onclick="openMobileSidebar()" class="mobile-dock-btn cursor-pointer">
            <div class="dock-icon-box">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
            </div>
            <span class="dock-label">{{ __('Menu') }}</span>
        </button>

    </div>
</nav>

<!-- Spacer for mobile dock -->
<div class="md:hidden h-20"></div>


