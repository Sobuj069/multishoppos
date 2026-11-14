{{-- MultiShop POS - PWA Direct 1-Click Mobile & Desktop App Installer --}}
<style>
    /* PWA Mobile & Desktop Floating Banner */
    #pwaInstallBanner {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%) translateY(120%);
        width: calc(100% - 32px);
        max-width: 480px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 18px;
        box-shadow: 0 14px 35px rgba(0, 0, 0, 0.15);
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.35s ease;
        opacity: 0;
    }
    #pwaInstallBanner.is-visible {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
    }
    .pwa-banner-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    .pwa-banner-icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .pwa-banner-text {
        flex: 1;
        min-width: 0;
    }
    .pwa-banner-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
        line-height: 1.2;
    }
    .pwa-banner-sub {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.3;
        margin: 0;
    }
    .pwa-banner-btn {
        background: #872c00;
        color: #ffffff !important;
        border: none;
        padding: 9px 16px;
        font-size: 12.5px;
        font-weight: 700;
        border-radius: 10px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        text-decoration: none;
        transition: background 0.15s ease, transform 0.1s ease;
    }
    .pwa-banner-btn:hover {
        background: #6b2300;
        color: #ffffff !important;
    }
    .pwa-banner-close {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 16px;
        cursor: pointer;
        padding: 4px;
        line-height: 1;
        margin-left: -4px;
    }
    .pwa-banner-close:hover {
        color: #475569;
    }

    /* Mobile Responsive Viewport Safe Area */
    @supports (padding: max(0px)) {
        body {
            padding-top: max(0px, env(safe-area-inset-top));
            padding-bottom: max(0px, env(safe-area-inset-bottom));
        }
    }
</style>

<!-- Floating PWA Install Banner -->
<div id="pwaInstallBanner" role="dialog" aria-label="Install MultiShop POS">
    <div class="d-flex align-items-center" style="gap: 12px; flex: 1; min-width: 0;">
        <div class="pwa-banner-icon">
            <img src="{{ asset('backend/images/pwa-icon-192.png') }}?v={{ time() }}" alt="SMCloud IT Logo">
        </div>
        <div class="pwa-banner-text">
            <div class="pwa-banner-title">{{ __('MultiShop POS App') }}</div>
            <div class="pwa-banner-sub">{{ __('Install directly to your home screen. No downloads needed!') }}</div>
        </div>
    </div>
    <div class="d-flex align-items-center" style="gap: 8px;">
        <button type="button" class="pwa-banner-btn" onclick="window.installPwaApp()">
            <i class="fas fa-bolt"></i> {{ __('Install') }}
        </button>
        <button type="button" class="pwa-banner-close" onclick="dismissPwaBanner()" title="Close">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<!-- iOS Instruction Modal -->
<div class="modal fade" id="iosPwaModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-body p-4 text-center">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: #fff1f1; color: #872c00; border-radius: 16px; font-size: 24px;">
                    <i class="fab fa-apple"></i>
                </div>
                <h5 class="font-weight-bold text-dark mb-2">{{ __('Install on iPhone / iPad') }}</h5>
                <p class="text-muted small mb-3">
                    {{ __('Apple devices allow direct home screen install via Safari in 2 simple steps:') }}
                </p>
                <div class="text-left bg-light p-3 rounded-lg mb-3 small" style="border: 1px solid #e2e8f0; border-radius: 12px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge badge-primary badge-pill" style="background: #872c00;">1</span>
                        <span>{{ __('Tap the') }} <strong>{{ __('Share button') }}</strong> <i class="fas fa-arrow-up-from-bracket mx-1 text-primary"></i> {{ __('at the bottom bar of Safari.') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-primary badge-pill" style="background: #872c00;">2</span>
                        <span>{{ __('Scroll down and tap') }} <strong>"{{ __('Add to Home Screen') }}"</strong> <i class="fas fa-plus-square mx-1 text-primary"></i></span>
                    </div>
                </div>
                <button type="button" class="btn btn-primary btn-block font-weight-bold" data-dismiss="modal" style="background: #872c00; border: none; border-radius: 10px; padding: 10px;">
                    {{ __('Got It!') }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // Check if already running as standalone installed app
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (isStandalone) {
        // Already installed and running in App mode! Do not show install prompts
        return;
    }

    let pwaPrompt = null;
    const banner = document.getElementById('pwaInstallBanner');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        pwaPrompt = e;
        window.deferredPwaPrompt = e;

        // Check if dismissed recently (24 hours)
        const dismissedAt = localStorage.getItem('pwa_banner_dismissed_at');
        const now = Date.now();
        if (!dismissedAt || (now - parseInt(dismissedAt)) > (24 * 60 * 60 * 1000)) {
            setTimeout(() => {
                if (banner) banner.classList.add('is-visible');
            }, 1200);
        }
    });

    window.installPwaApp = function() {
        // If Android / Desktop Chrome / Edge prompt is available
        if (window.deferredPwaPrompt) {
            window.deferredPwaPrompt.prompt();
            window.deferredPwaPrompt.userChoice.then((choiceResult) => {
                if (choiceResult.outcome === 'accepted') {
                    if (banner) banner.classList.remove('is-visible');
                }
                window.deferredPwaPrompt = null;
            });
            return;
        }

        // Check if iOS Safari
        const isIos = /iphone|ipad|ipod/.test(window.navigator.userAgent.toLowerCase());
        if (isIos) {
            $('#iosPwaModal').modal('show');
            return;
        }

        // Fallback for other browsers: show guide or APK download
        if (banner) banner.classList.remove('is-visible');
        window.location.href = "{{ route('mobile-app.download') }}";
    };

    window.dismissPwaBanner = function() {
        if (banner) banner.classList.remove('is-visible');
        localStorage.setItem('pwa_banner_dismissed_at', Date.now().toString());
    };
})();
</script>
