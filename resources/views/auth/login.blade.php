<!DOCTYPE html>
<html class="h-full bg-white" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>{{ get_setting('com_name') ?: 'MultiShop' }} — Sign In &amp; Point of Sale</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fff1f1',
                            100: '#ffe1e1',
                            200: '#ffc7c7',
                            300: '#ffa0a0',
                            400: '#ff6262',
                            500: '#eb4444',
                            600: '#e53e3e',
                            700: '#c53030',
                            800: '#9b2c2c',
                            900: '#742a2a',
                        },
                        accent: {
                            orange: '#ff6b00',
                            amber: '#f59e0b',
                            emerald: '#10b981',
                            cyan: '#06b6d4',
                            indigo: '#6366f1',
                        }
                    }
                }
            }
        };
    </script>
    
    <!-- ToastMagic CSS -->
    {!! ToastMagic::styles() !!}

    <style>
        @layer base {
            html, body {
                margin: 0;
                padding: 0;
                height: 100%;
                width: 100%;
            }
            body {
                overscroll-behavior: none;
            }
        }
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 9999px;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-fill {
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }
        .hero-slide {
            transition: opacity 0.9s cubic-bezier(0.4, 0, 0.2, 1), transform 1s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hero-slide.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
            z-index: 10;
        }
        .hero-slide.inactive {
            opacity: 0;
            transform: scale(1.05);
            pointer-events: none;
            z-index: 1;
        }
        .slide-progress {
            transition: width 5.5s linear;
        }
    </style>
</head>

<body class="bg-white font-sans text-slate-800 antialiased h-screen w-full selection:bg-brand-500 selection:text-white overflow-x-hidden lg:overflow-hidden m-0 p-0">
@include('backend.layouts.includes.preloader')

@php
    $sysLogo = get_setting('system_logo');
    $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
    
    $comName = get_setting('com_name') ?: 'MultiShop POS';
    $demoEmail = env('APP_MODE') == 'demo' ? (old('email') ?: 'demopos@smcloud.com') : old('email');
    $demoPassword = env('APP_MODE') == 'demo' ? '12345678' : '';

    // High-resolution clean store images for full-screen edge-to-edge carousel
    $slides = [
        [
            'id' => 1,
            'image' => 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?q=80&w=1920&auto=format&fit=crop',
        ],
        [
            'id' => 2,
            'image' => 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?q=80&w=1920&auto=format&fit=crop',
        ],
        [
            'id' => 3,
            'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1920&auto=format&fit=crop',
        ],
        [
            'id' => 4,
            'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1920&auto=format&fit=crop',
        ],
        [
            'id' => 5,
            'image' => 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?q=80&w=1920&auto=format&fit=crop',
        ]
    ];
@endphp

<!-- Full-Screen Edge-to-Edge Grid (0 Radius, 0 Outer Margins) -->
<main class="w-full h-full min-h-screen grid grid-cols-1 lg:grid-cols-12 m-0 p-0 bg-white">
    
    <!-- LEFT HALF: Full-Height Clean White Authentication Console (5 cols on lg / 5 cols on xl) -->
    <div class="lg:col-span-5 xl:col-span-5 2xl:col-span-4 h-full min-h-screen overflow-y-auto flex flex-col justify-between p-6 sm:p-10 lg:p-12 xl:p-14 bg-white border-r border-slate-200/80 z-20">
        
        <div class="w-full max-w-md mx-auto flex flex-col justify-between h-full space-y-6">
            
            <!-- Top Header & Brand Identity -->
            <div class="w-full">
                <div class="flex items-center justify-between gap-3 pb-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl overflow-hidden flex items-center justify-center p-1.5 shadow-sm border border-slate-200 bg-slate-50">
                            <img alt="{{ $comName }}" class="w-full h-full object-contain" src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;">
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-lg font-bold text-slate-900 tracking-tight">{{ $comName }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-brand-50 text-brand-600 border border-brand-200">POS</span>
                            </div>
                            <p class="text-xs text-slate-500 font-medium tracking-wide">Multi-Store Retail &amp; Cloud Platform</p>
                        </div>
                    </div>

                    <!-- Live Status Pill -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/80 shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Online</span>
                    </div>
                </div>

                <!-- Form Intro Heading -->
                <div class="mt-6 space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Portal Access</span>
                        <a href="{{ route('saas.pricing') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900 transition-colors flex items-center gap-1">
                            <span>View Plans</span>
                            <span class="material-symbols-outlined text-xs">arrow_outward</span>
                        </a>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Sign In to Console</h1>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        Access your POS counter, back-office inventory, and multi-branch reports.
                    </p>
                </div>
            </div>

            <!-- Authentication Form -->
            <form action="{{ route('login') }}" method="POST" id="portal-login-form" class="w-full space-y-4 my-auto">
                @csrf

                <!-- Field 1: Store / Outlet Location -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-slate-700" for="branch-id">Store Outlet / Location</label>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs material-symbols-fill">verified</span> Synced
                        </span>
                    </div>
                    <div class="relative flex items-center rounded-xl bg-slate-50 border border-slate-200 focus-within:bg-white focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20 transition-all">
                        <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">storefront</span>
                        <input class="w-full h-11 pl-11 pr-3 bg-transparent text-slate-900 text-sm focus:outline-none placeholder:text-slate-400 font-medium" 
                               id="branch-id" 
                               name="branch_id"
                               placeholder="Branch code or name" 
                               type="text" 
                               value="Head Office &amp; Central Branch">
                    </div>
                </div>

                <!-- Field 2: Email or Username -->
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-slate-700" for="user-id">Email / Username</label>
                    <div class="relative flex items-center rounded-xl bg-slate-50 border border-slate-200 focus-within:bg-white focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20 transition-all">
                        <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">alternate_email</span>
                        <input class="w-full h-11 pl-11 pr-3 bg-transparent text-slate-900 text-sm focus:outline-none placeholder:text-slate-400 font-medium" 
                               id="user-id" 
                               name="email"
                               placeholder="name@company.com" 
                               required="" 
                               autofocus
                               type="text" 
                               value="{{ $demoEmail }}">
                    </div>
                </div>

                <!-- Field 3: Password with Eye Toggle -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-slate-700" for="pass-field">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs text-brand-600 hover:text-brand-700 transition-colors font-semibold" href="{{ route('password.request') }}">Forgot Password?</a>
                        @else
                            <a class="text-xs text-brand-600 hover:text-brand-700 transition-colors font-semibold" href="#">Forgot Password?</a>
                        @endif
                    </div>
                    <div class="relative flex items-center rounded-xl bg-slate-50 border border-slate-200 focus-within:bg-white focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20 transition-all">
                        <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">lock</span>
                        <input class="w-full h-11 pl-11 pr-11 bg-transparent text-slate-900 text-sm tracking-wider focus:outline-none placeholder:text-slate-400 font-medium" 
                               id="pass-field" 
                               name="password"
                               placeholder="••••••••••••" 
                               required="" 
                               type="password" 
                               value="{{ $demoPassword }}">
                        <button aria-label="Toggle password visibility" class="absolute right-3.5 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer" id="toggle-pwd-btn" type="button">
                            <span class="material-symbols-outlined text-lg" id="pwd-icon">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Encryption Badge -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input checked="" name="remember" class="sr-only peer" id="remember-device" type="checkbox">
                        <div class="w-4 h-4 rounded bg-slate-100 border border-slate-300 flex items-center justify-center peer-checked:bg-brand-500 peer-checked:border-brand-500 text-transparent peer-checked:text-white transition-all shadow-sm">
                            <span class="material-symbols-outlined text-xs font-bold">check</span>
                        </div>
                        <span class="text-xs text-slate-600 font-medium">Keep me signed in</span>
                    </label>
                    <span class="text-[10px] font-mono uppercase tracking-wider text-slate-500 px-2 py-0.5 rounded bg-slate-100 border border-slate-200">AES-256 Cloud</span>
                </div>

                <!-- Sign In Submit Button -->
                <button class="w-full h-12 rounded-xl bg-gradient-to-r from-brand-500 via-brand-600 to-rose-600 hover:from-brand-600 hover:to-rose-700 text-white font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-brand-500/25 hover:shadow-brand-500/35 active:scale-[0.99] transition-all cursor-pointer mt-2" id="submit-btn" type="submit">
                    <span id="btn-text">Sign In to Dashboard</span>
                    <span id="btn-arrow" class="material-symbols-outlined text-lg">arrow_forward</span>
                    <svg id="btn-loader" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>

                <!-- Quick Demo Login Action -->
                <div class="pt-1">
                    <div class="flex items-center gap-3 my-2">
                        <div class="h-px bg-slate-200 flex-1"></div>
                        <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400">Quick Demo Testing</span>
                        <div class="h-px bg-slate-200 flex-1"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button onclick="autoFillDemo()" class="h-10 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 hover:border-brand-500/40 text-slate-700 font-semibold text-xs flex items-center justify-center gap-1.5 transition-all cursor-pointer active:scale-95 shadow-sm" type="button">
                            <span class="material-symbols-outlined text-brand-500 text-base">fingerprint</span>
                            <span>1-Click Demo</span>
                        </button>
                        <a href="{{ route('saas.pricing') }}" class="h-10 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 hover:border-brand-500/40 text-slate-700 font-semibold text-xs flex items-center justify-center gap-1.5 transition-all cursor-pointer active:scale-95 shadow-sm text-decoration-none">
                            <span class="material-symbols-outlined text-amber-500 text-base">sell</span>
                            <span>Pricing &amp; Plans</span>
                        </a>
                    </div>
                </div>

                <!-- Merchant Store Registration Banner -->
                <div class="p-3.5 rounded-2xl bg-gradient-to-r from-brand-50/70 via-rose-50/50 to-orange-50/40 border border-brand-100 flex items-center justify-between gap-3 shadow-sm">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-brand-600 text-sm">rocket_launch</span>
                            <span class="text-xs text-slate-900 font-bold truncate">Don't have a store yet?</span>
                        </div>
                        <p class="text-[11px] text-slate-500 truncate mt-0.5">Start 14-Day free trial instantly</p>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-brand-500 to-rose-600 hover:brightness-105 text-white text-xs font-bold shadow-sm transition-all flex items-center gap-1 shrink-0 text-decoration-none">
                        <span>Create Store</span>
                        <span class="material-symbols-outlined text-xs">arrow_forward</span>
                    </a>
                </div>

            </form>

            <!-- Footer / Contact Support -->
            <div class="w-full pt-4 border-t border-slate-100 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-y-1.5 text-xs text-slate-500">
                    <div class="flex items-center gap-3">
                        <a class="flex items-center gap-1 hover:text-brand-600 transition-colors" href="tel:01721551970">
                            <span class="material-symbols-outlined text-sm text-brand-500">call</span>
                            <span>01721551970</span>
                        </a>
                        <span class="text-slate-300">•</span>
                        <a class="flex items-center gap-1 hover:text-emerald-600 transition-colors" href="https://wa.me/8801575424059" target="_blank" rel="noopener noreferrer">
                            <span class="material-symbols-outlined text-sm text-emerald-500">chat</span>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                    <div class="flex items-center gap-2 text-slate-400 text-[11px]">
                        <span class="font-mono text-slate-600">{{ $comName }}</span>
                        <span>•</span>
                        <span class="text-brand-600 font-bold">v3.5 Pro</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- RIGHT HALF: Full-Height Edge-to-Edge Clean Auto Image Slider (7 cols on lg / 7 cols on xl, 0 Radius) -->
    <div class="hidden lg:block lg:col-span-7 xl:col-span-7 2xl:col-span-8 relative h-full min-h-screen w-full overflow-hidden bg-slate-900 select-none group m-0 p-0" id="hero-carousel-container">
        
        <!-- Clean Slides (Edge-to-Edge full image) -->
        @foreach($slides as $index => $slide)
            <div class="hero-slide absolute inset-0 w-full h-full {{ $index === 0 ? 'active' : 'inactive' }}" data-slide-index="{{ $index }}">
                <div class="absolute inset-0 w-full h-full bg-cover bg-center transition-transform duration-1000 ease-out transform scale-100 group-hover:scale-105" 
                     style="background-image: url('{{ $slide['image'] }}');">
                </div>
            </div>
        @endforeach

        <!-- Minimalist Bottom Indicators (Clean floating over full image) -->
        <div class="absolute bottom-8 left-8 right-8 z-30 flex items-center justify-between gap-4 pointer-events-auto">
            
            <!-- Progress Bar Indicators -->
            <div class="flex items-center gap-2 flex-1 max-w-xs px-3.5 py-2 rounded-full bg-black/35 backdrop-blur-md border border-white/20 shadow-xl">
                @foreach($slides as $index => $slide)
                    <button class="carousel-dot flex-1 h-1.5 rounded-full bg-white/30 overflow-hidden cursor-pointer transition-all hover:bg-white/60 focus:outline-none" 
                            data-target-index="{{ $index }}" 
                            aria-label="Slide {{ $index + 1 }}"
                            type="button">
                        <div class="slide-progress h-full w-0 bg-white rounded-full shadow"></div>
                    </button>
                @endforeach
            </div>

            <!-- Subtle Prev/Next Navigation Controls -->
            <div class="flex items-center gap-2">
                <button id="prev-slide-btn" class="w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all active:scale-95 shadow-lg cursor-pointer" type="button" aria-label="Previous Slide">
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </button>
                <button id="next-slide-btn" class="w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all active:scale-95 shadow-lg cursor-pointer" type="button" aria-label="Next Slide">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </button>
            </div>

        </div>

    </div>

</main>

<!-- Scripts -->
<script src="{{ asset('backend') }}/js/jquery.min.js"></script>
{!! ToastMagic::scripts() !!}

<script>
    (function() {
        // Password Visibility Toggle
        const toggleBtn = document.getElementById('toggle-pwd-btn');
        const pwdInput = document.getElementById('pass-field');
        const pwdIcon = document.getElementById('pwd-icon');

        if (toggleBtn && pwdInput && pwdIcon) {
            toggleBtn.addEventListener('click', function() {
                const isPassword = pwdInput.getAttribute('type') === 'password';
                pwdInput.setAttribute('type', isPassword ? 'text' : 'password');
                pwdIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
            });
        }

        // Form Submit Loading Feedback
        const loginForm = document.getElementById('portal-login-form');
        const submitBtn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        const btnArrow = document.getElementById('btn-arrow');
        const btnLoader = document.getElementById('btn-loader');

        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-80', 'cursor-not-allowed', 'brightness-105');
                if (btnText) btnText.textContent = 'Verifying Credentials...';
                if (btnArrow) btnArrow.classList.add('hidden');
                if (btnLoader) btnLoader.classList.remove('hidden');
            });
        }

        // Full-bleed Hero Slider Controller
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.carousel-dot');
        const prevBtn = document.getElementById('prev-slide-btn');
        const nextBtn = document.getElementById('next-slide-btn');
        const container = document.getElementById('hero-carousel-container');

        if (slides.length > 0) {
            let currentIndex = 0;
            let slideTimer = null;
            const slideDuration = 5500; // 5.5s per slide

            function showSlide(index) {
                if (index < 0) index = slides.length - 1;
                if (index >= slides.length) index = 0;
                currentIndex = index;

                slides.forEach((slide, i) => {
                    if (i === currentIndex) {
                        slide.classList.remove('inactive');
                        slide.classList.add('active');
                    } else {
                        slide.classList.remove('active');
                        slide.classList.add('inactive');
                    }
                });

                // Update progress bars
                dots.forEach((dot, i) => {
                    const bar = dot.querySelector('.slide-progress');
                    if (bar) {
                        if (i === currentIndex) {
                            bar.style.transition = 'none';
                            bar.style.width = '0%';
                            setTimeout(() => {
                                bar.style.transition = `width ${slideDuration}ms linear`;
                                bar.style.width = '100%';
                            }, 20);
                        } else if (i < currentIndex) {
                            bar.style.transition = 'none';
                            bar.style.width = '100%';
                        } else {
                            bar.style.transition = 'none';
                            bar.style.width = '0%';
                        }
                    }
                });

                resetTimer();
            }

            function nextSlide() {
                showSlide(currentIndex + 1);
            }

            function prevSlide() {
                showSlide(currentIndex - 1);
            }

            function resetTimer() {
                if (slideTimer) clearInterval(slideTimer);
                slideTimer = setInterval(nextSlide, slideDuration);
            }

            // Click on dots
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const target = parseInt(dot.getAttribute('data-target-index'), 10);
                    showSlide(target);
                });
            });

            // Prev & Next Buttons
            if (prevBtn) prevBtn.addEventListener('click', prevSlide);
            if (nextBtn) nextBtn.addEventListener('click', nextSlide);

            // Pause on hover
            if (container) {
                container.addEventListener('mouseenter', () => {
                    if (slideTimer) clearInterval(slideTimer);
                    const activeBar = dots[currentIndex]?.querySelector('.slide-progress');
                    if (activeBar) {
                        const computedWidth = window.getComputedStyle(activeBar).width;
                        activeBar.style.transition = 'none';
                        activeBar.style.width = computedWidth;
                    }
                });
                container.addEventListener('mouseleave', () => {
                    resetTimer();
                    const activeBar = dots[currentIndex]?.querySelector('.slide-progress');
                    if (activeBar) {
                        activeBar.style.transition = `width ${slideDuration}ms linear`;
                        activeBar.style.width = '100%';
                    }
                });
            }

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowRight') nextSlide();
                if (e.key === 'ArrowLeft') prevSlide();
            });

            // Initialize first slide progress
            showSlide(0);
        }
    })();

    // 1-Click Demo Credential Auto Filler Helper
    function autoFillDemo() {
        const userInput = document.getElementById('user-id');
        const passInput = document.getElementById('pass-field');
        if (userInput && passInput) {
            userInput.value = 'demopos@smcloud.com';
            passInput.value = '12345678';
            
            userInput.parentElement.classList.add('border-brand-500', 'ring-2', 'ring-brand-500/20');
            passInput.parentElement.classList.add('border-brand-500', 'ring-2', 'ring-brand-500/20');
            setTimeout(() => {
                userInput.parentElement.classList.remove('border-brand-500', 'ring-2', 'ring-brand-500/20');
                passInput.parentElement.classList.remove('border-brand-500', 'ring-2', 'ring-brand-500/20');
            }, 600);
        }
    }

    // Toast Notifications from Laravel Validation / Session
    @if ((isset($errors) && $errors->any()) || session('success') || session('status') || session('error'))
        document.addEventListener('DOMContentLoaded', function () {
            const toast = new ToastMagic();
            @if(isset($errors) && $errors->any())
                @foreach ($errors->all() as $error)
                    toast.error("{{ $error }}");
                @endforeach
            @endif
            @if(session('success'))
                toast.success("{{ session('success') }}");
            @endif
            @if(session('status'))
                toast.info("{{ session('status') }}");
            @endif
            @if(session('error'))
                toast.error("{{ session('error') }}");
            @endif
        });
    @endif
</script>

</body>
</html>