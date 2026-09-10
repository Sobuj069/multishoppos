{{-- =========================================================================
     CUSTOM BRAND PRELOADER (Orange Orbital Droplet + Red Dynamic Swoosh)
     ========================================================================= --}}
<div id="app-preloader" class="app-preloader-wrapper">
    <div class="preloader-inner">
        <svg class="preloader-svg-brand" viewBox="0 0 130 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Orange Spinning Crescent Ring -->
            <g class="loader-orange-spin">
                <!-- Outer thin ring -->
                <circle cx="50" cy="38" r="13" stroke="#ff8c3a" stroke-width="1.8" stroke-opacity="0.8" fill="none" />
                <!-- Thick orange crescent head -->
                <path d="M 50 25 A 13 13 0 0 0 44 49.5" 
                      stroke="url(#orangeHeadGrad)" 
                      stroke-width="5.5" 
                      stroke-linecap="round" 
                      fill="none" />
            </g>

            <!-- Red Stylized Swoosh Line -->
            <path class="loader-red-swoosh" 
                  d="M 33 46 C 35 54 40 56 46 51 C 58 42 82 32 118 36" 
                  stroke="url(#redGrad)" 
                  stroke-width="3.2" 
                  stroke-linecap="round" 
                  stroke-linejoin="round" />

            <!-- Gradients Definition -->
            <defs>
                <linearGradient id="orangeHeadGrad" x1="50" y1="25" x2="38" y2="48" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#ffb066" />
                    <stop offset="50%" stop-color="#ff7a1a" />
                    <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="redGrad" x1="33" y1="50" x2="118" y2="36" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#ef4444" />
                    <stop offset="40%" stop-color="#dc2626" />
                    <stop offset="100%" stop-color="#e11d48" />
                </linearGradient>
            </defs>
        </svg>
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
        transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.4s;
    }

    .dark-theme .app-preloader-wrapper,
    .dark .app-preloader-wrapper {
        background: #18120e !important;
    }

    .preloader-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .preloader-svg-brand {
        width: 130px;
        height: 80px;
        overflow: visible;
        filter: drop-shadow(0 4px 14px rgba(255, 107, 0, 0.15));
    }

    /* Spinning & breathing orange droplet loop */
    .loader-orange-spin {
        transform-origin: 50px 38px;
        animation: rotateOrangeRing 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    @keyframes rotateOrangeRing {
        0% {
            transform: rotate(0deg) scale(0.98);
        }
        50% {
            transform: rotate(180deg) scale(1.05);
        }
        100% {
            transform: rotate(360deg) scale(0.98);
        }
    }

    /* Red signature swoosh with flowing wave & drawing effect */
    .loader-red-swoosh {
        stroke-dasharray: 140;
        stroke-dashoffset: 0;
        animation: swooshFlow 2.4s ease-in-out infinite;
    }

    @keyframes swooshFlow {
        0% {
            stroke-dashoffset: 20;
            opacity: 0.82;
        }
        50% {
            stroke-dashoffset: 0;
            opacity: 1;
        }
        100% {
            stroke-dashoffset: -20;
            opacity: 0.82;
        }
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
                }, 420);
            }
        }

        // Fast page load transition
        if (document.readyState === 'complete') {
            setTimeout(dismissPreloader, 150);
        } else {
            window.addEventListener('load', function() {
                setTimeout(dismissPreloader, 150);
            });
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(dismissPreloader, 500);
            });
        }

        // Failsafe timeout in case of slow resources
        setTimeout(dismissPreloader, 2000);
    })();
</script>