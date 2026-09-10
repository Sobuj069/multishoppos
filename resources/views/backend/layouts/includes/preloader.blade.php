{{-- =========================================================================
     CUSTOM BRAND PRELOADER (Exact Match with media_1789034046921.png)
     Rotating Orange Teardrop Swirl + Static Red Checkmark
     ========================================================================= --}}
<div id="app-preloader" class="app-preloader-wrapper">
    <div class="preloader-brand-box">
        <!-- Static Red Checkmark Baseline -->
        <svg class="checkmark-static-svg" viewBox="0 0 150 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M 50 49 L 61 63 C 61.5 63.6 62.5 63.6 63 63 L 128 35.5 C 130 34.5 132 35 133 35.5" 
                  stroke="#e52626" 
                  stroke-width="2.6" 
                  stroke-linecap="round" 
                  stroke-linejoin="round" />
        </svg>

        <!-- Continuous 360 Spinning Orange Teardrop Swirl -->
        <div class="spinner-swirl-wrap">
            <svg class="spinner-swirl-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M 9 14.5 C 10 9 14 5 19 5 C 25.5 5 30.5 10 30.5 16.5 C 30.5 23 25.5 28 19 28 C 14.5 28 11.5 25.5 10.5 22.5 C 9.5 19.5 11.5 17.5 13.5 18 C 15.5 18.5 16 20.5 14.5 22 C 13.5 23 15.5 25 18.5 25 C 23 25 26.5 21.5 26.5 16.5 C 26.5 12 23 8.5 18.5 8.5 C 14.5 8.5 11.5 11.5 10.5 15 Z" 
                      fill="url(#orangeSwirlGrad)" />
                <defs>
                    <linearGradient id="orangeSwirlGrad" x1="9" y1="5" x2="30.5" y2="28" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#ffb066" />
                        <stop offset="40%" stop-color="#f97316" />
                        <stop offset="100%" stop-color="#ea580c" />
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
        width: 150px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Red Checkmark */
    .checkmark-static-svg {
        position: absolute;
        left: 0;
        top: 0;
        width: 150px;
        height: 80px;
        pointer-events: none;
        overflow: visible;
    }

    /* Continuous 360-degree Smooth Spinning Orange Swirl */
    .spinner-swirl-wrap {
        position: absolute;
        left: 36px;
        top: 10px;
        width: 36px;
        height: 36px;
        animation: brandSwirlSpin 1.15s linear infinite;
        transform-origin: 18px 18px;
    }

    @keyframes brandSwirlSpin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    .spinner-swirl-svg {
        width: 100%;
        height: 100%;
        display: block;
        overflow: visible;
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