{{-- =========================================================================
     CUSTOM BRAND PRELOADER (Exact Match with Animated Orange Ring + Red Swoosh)
     ========================================================================= --}}
<div id="app-preloader" class="app-preloader-wrapper">
    <div class="preloader-brand-box">
        <!-- Static Elegant Red Swoosh Baseline -->
        <svg class="swoosh-static-svg" viewBox="0 0 110 55" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M 17 32 C 19.5 37.5 23 39 27.5 35.5 C 35.5 28.5 59 20.5 98 21.5" 
                  stroke="#e53935" 
                  stroke-width="2.2" 
                  stroke-linecap="round" 
                  stroke-linejoin="round" />
        </svg>

        <!-- Smooth 360-Degree Continuous Rotating Orange Ring -->
        <div class="spinner-ring-wrap">
            <svg class="spinner-ring-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Faint Outer Track -->
                <circle cx="18" cy="18" r="13.5" stroke="#fed7aa" stroke-width="2" stroke-opacity="0.3" />
                <!-- Rotating Gradient Arc with Thick Round Head -->
                <path d="M 18 4.5 A 13.5 13.5 0 0 1 31.5 18 A 13.5 13.5 0 0 1 20.5 31.2" 
                      stroke="url(#orangeSpinGrad)" 
                      stroke-width="3.6" 
                      stroke-linecap="round" />
                <defs>
                    <linearGradient id="orangeSpinGrad" x1="18" y1="4.5" x2="20" y2="31" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#ff7a1a" />
                        <stop offset="45%" stop-color="#f97316" />
                        <stop offset="100%" stop-color="#fdba74" stop-opacity="0.15" />
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>
</div>

<style>
    .app-preloader-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: #ffffff;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999999;
        transition: opacity 0.35s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.35s;
    }

    .dark-theme .app-preloader-wrapper,
    .dark .app-preloader-wrapper {
        background: #18120e !important;
    }

    .preloader-brand-box {
        position: relative;
        width: 110px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Red Swoosh Baseline */
    .swoosh-static-svg {
        position: absolute;
        left: 0;
        top: 0;
        width: 110px;
        height: 55px;
        pointer-events: none;
    }

    /* Continuous 360-degree Smooth Spinning Ring */
    .spinner-ring-wrap {
        position: absolute;
        left: 17px;
        top: 3px;
        width: 32px;
        height: 32px;
        animation: brandPreloaderSpin 1.05s linear infinite;
        transform-origin: center center;
    }

    @keyframes brandPreloaderSpin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    .spinner-ring-svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .app-preloader-hidden {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }
</style>

<script>
    (function() {
        function dismissPreloader() {
            var pl = document.getElementById('app-preloader');
            if (pl && !pl.classList.contains('app-preloader-hidden')) {
                pl.classList.add('app-preloader-hidden');
                setTimeout(function() {
                    if (pl.parentNode) {
                        pl.style.display = 'none';
                    }
                }, 380);
            }
        }

        if (document.readyState === 'complete') {
            setTimeout(dismissPreloader, 100);
        } else {
            window.addEventListener('load', function() {
                setTimeout(dismissPreloader, 100);
            });
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(dismissPreloader, 400);
            });
        }

        // Failsafe timeout
        setTimeout(dismissPreloader, 2000);
    })();
</script>