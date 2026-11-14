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
<div id="pwaInstallBanner" role="dialog" aria-label="Install SM Cloud IT POS">
    <div class="d-flex align-items-center" style="gap: 12px; flex: 1; min-width: 0;">
        <div class="pwa-banner-icon">
            <img src="{{ asset('backend/images/pwa-icon-192-v3.png') }}?v={{ time() }}" alt="SMCloud IT Logo">
        </div>
        <div class="pwa-banner-text">
            <div class="pwa-banner-title">{{ __('SM Cloud IT POS') }}</div>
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

<!-- PC Desktop Instruction Modal -->
<div class="modal fade" id="pcPwaModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center" style="gap: 10px;">
                    <img src="{{ asset('backend/images/pwa-icon-192-v3.png') }}?v={{ time() }}" alt="SMCloud IT Logo" style="width: 40px; height: 40px; border-radius: 10px; object-fit: contain; border: 1px solid #e2e8f0; padding: 2px;">
                    <div>
                        <h6 class="font-weight-bold text-dark m-0" style="font-size: 15px;">{{ __('SM Cloud IT POS') }}</h6>
                        <small class="text-muted">{{ __('Direct Desktop App Installation') }}</small>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="p-3 rounded-lg mb-3 text-left" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge badge-success font-weight-bold" style="font-size: 11px;">{{ __('কোনো ফাইল ডাউনলোড ছাড়াই ১-ক্লিকে ইনস্ট্যান্ট অ্যাপ') }}</span>
                    </div>
                    <div style="font-size: 13px; color: #166534; line-height: 1.6;">
                        কোনো ফাইল ডাউনলোড বা সেভ করতে হবে না! আপনার ব্রাউজারের (Chrome/Edge) <strong>অ্যাড্রেস বারের ডানে</strong> (যেখানে লিঙ্ক থাকে) দেখুন একটি <strong>💻 বা ⊕ (Install SM Cloud IT POS)</strong> আইকন আছে।
                        <br><br>
                        সেখানে চাপ দিলেই ১ সেকেন্ডে আপনার ডেক্সটপে <strong>SM Cloud IT POS</strong> নামে অ্যাপ ইনস্টল হয়ে যাবে এবং সরাসরি লগইন অবস্থায় ওপেন হবে!
                    </div>
                </div>

                <div class="p-3 rounded-lg mb-3 text-left" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
                    <div style="font-size: 12.5px; color: #475569; line-height: 1.5;">
                        💡 <strong>টিপস:</strong> আপনার ডেক্সটপে যদি আগে থেকে কোনো পুরোনো শর্টকাট থাকে, সেটি Delete করে ব্রাউজারের অ্যাড্রেস বার থেকে নতুন করে Install চাপুন।
                    </div>
                </div>

                <button type="button" class="btn btn-block font-weight-bold text-white" data-dismiss="modal" style="background: #872c00; border-radius: 12px; padding: 12px; font-size: 14px;">
                    <i class="fas fa-check-circle mr-1"></i> {{ __('ঠিক আছে, বুঝতে পেরেছি') }}
                </button>

                <div class="mt-3">
                    <a href="{{ route('pc-app.download') }}" class="text-muted" style="font-size: 11.5px; text-decoration: underline;">
                        {{ __('যদি উইন্ডোজ ইনস্টলার ফাইল (.exe) ডাউনলোড করতে চান এখানে ক্লিক করুন') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Android Instruction Modal -->
<div class="modal fade" id="androidPwaModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center" style="gap: 10px;">
                    <img src="{{ asset('backend/images/pwa-icon-192-v3.png') }}?v={{ time() }}" alt="SMCloud IT Logo" style="width: 40px; height: 40px; border-radius: 10px; object-fit: contain; border: 1px solid #e2e8f0; padding: 2px;">
                    <div>
                        <h6 class="font-weight-bold text-dark m-0" style="font-size: 15px;">{{ __('SM Cloud IT POS Mobile App') }}</h6>
                        <small class="text-muted">{{ __('Android Installation') }}</small>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="outline: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="p-3 rounded-lg mb-3 text-left" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge badge-success font-weight-bold" style="font-size: 11px;">{{ __('১-ট্যাপ ইনস্টল (কোনো ফাইল ছাড়াই)') }}</span>
                    </div>
                    <div style="font-size: 13px; color: #166534; line-height: 1.6;">
                        Chrome ব্রাউজারের উপরে ডানদিকের <strong>থ্রি-ডট (⋮)</strong> মেন্যুতে চাপ দিয়ে <strong>"Install app"</strong> অথবা <strong>"Add to Home screen"</strong> চাপুন। সরাসরি ফোনে নতুন লোগো সহ অ্যাপ ইনস্টল হয়ে যাবে!
                    </div>
                </div>

                <button type="button" class="btn btn-block font-weight-bold text-white mb-2" data-dismiss="modal" style="background: #872c00; border-radius: 12px; padding: 12px; font-size: 14px;">
                    <i class="fas fa-check-circle mr-1"></i> {{ __('ঠিক আছে') }}
                </button>

                <div class="mt-2">
                    <a href="{{ route('mobile-app.download') }}" class="text-muted" style="font-size: 11.5px; text-decoration: underline;">
                        {{ __('অথবা সরাসরি APK ফাইল ইনস্টল করতে চান? এখানে ক্লিক করুন') }}
                    </a>
                </div>
            </div>
        </div>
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

    window.installPwaPcApp = function(e) {
        if (e && e.preventDefault) e.preventDefault();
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
        $('#pcPwaModal').modal('show');
    };

    window.installPwaMobileApp = function(e) {
        if (e && e.preventDefault) e.preventDefault();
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
        const isIos = /iphone|ipad|ipod/.test(window.navigator.userAgent.toLowerCase());
        if (isIos) {
            $('#iosPwaModal').modal('show');
            return;
        }
        $('#androidPwaModal').modal('show');
    };

    window.installPwaApp = function(e) {
        const isMobile = /android|iphone|ipad|ipod|blackberry|iemobile|opera mini/i.test(navigator.userAgent.toLowerCase());
        if (isMobile) {
            window.installPwaMobileApp(e);
        } else {
            window.installPwaPcApp(e);
        }
    };

    window.dismissPwaBanner = function() {
        if (banner) banner.classList.remove('is-visible');
        localStorage.setItem('pwa_banner_dismissed_at', Date.now().toString());
    };
})();
</script>
