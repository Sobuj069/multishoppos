<!DOCTYPE html>
<html class="h-full bg-white" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>{{ get_setting('com_name') ?: 'MultiShop' }} — Sign In</title>
    
    <!-- Favicon & PWA -->
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ url('backend/images/pwa-icon-192-v3.png') }}?v={{ time() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}?v={{ time() }}">
    <meta name="theme-color" content="#872C00">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SM Cloud IT POS">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                            400: '#ff6262',
                            500: '#eb4444',
                            600: '#e53e3e',
                            700: '#c53030'
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 30px -5px rgba(235, 68, 68, 0.25)',
                    }
                }
            }
        };
    </script>
    
    <!-- Preload Slider Images for Instant Smooth Display -->
    <link rel="preload" as="image" href="https://images.unsplash.com/photo-1578916171728-46686eac8d58?q=80&w=1600&auto=format&fit=crop">
    <link rel="preload" as="image" href="https://images.unsplash.com/photo-1550009158-9ebf69173e03?q=80&w=1600&auto=format&fit=crop">
    <link rel="preload" as="image" href="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1600&auto=format&fit=crop">
    <link rel="preload" as="image" href="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1600&auto=format&fit=crop">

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
            width: 5px;
        }
        ::-webkit-scrollbar-thumb {
            background-color: #e2e8f0;
            border-radius: 9999px;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .hero-slide {
            transition: opacity 0.8s ease-in-out;
        }
        .hero-slide.active {
            opacity: 1;
            pointer-events: auto;
            z-index: 10;
        }
        .hero-slide.inactive {
            opacity: 0;
            pointer-events: none;
            z-index: 1;
        }
        .slide-progress {
            transition: width 5s linear;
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
    
    $comName = get_setting('com_name') ?: 'MultiShop';
    $demoEmail = env('APP_MODE') == 'demo' ? (old('email') ?: 'demopos@smcloud.com') : old('email');
    $demoPassword = env('APP_MODE') == 'demo' ? '12345678' : '';

    // High-resolution clean store images for full-screen edge-to-edge carousel
    $slides = [
        'https://images.unsplash.com/photo-1578916171728-46686eac8d58?q=80&w=1600&auto=format&fit=crop', // Super Shop / Grocery
        'https://images.unsplash.com/photo-1550009158-9ebf69173e03?q=80&w=1600&auto=format&fit=crop', // Gadgets & Electronics
        'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1600&auto=format&fit=crop', // Beauty & Cosmetics
        'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1600&auto=format&fit=crop', // Restaurant POS & Cafe
        url('backend/images/default_login_bg.png') // Modern Boutique POS Counter
    ];
@endphp

<!-- Full-Screen Split Layout (0 Radius, Edge-to-Edge) -->
<main class="w-full h-full min-h-screen grid grid-cols-1 lg:grid-cols-12 m-0 p-0 bg-white">
    
    <!-- LEFT HALF: Clean Authentication Form (~45% width on desktop) -->
    <section class="lg:col-span-5 xl:col-span-5 2xl:col-span-4 h-full min-h-screen overflow-y-auto px-8 sm:px-14 md:px-20 lg:px-12 xl:px-16 py-10 flex flex-col justify-between bg-white border-r border-slate-100 z-20">
        
        <!-- Brand Logo Header Only (Centered & Large) -->
        <div class="w-full">
            <header class="flex items-center justify-center text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center">
                    <img alt="{{ $comName }}" class="h-20 sm:h-24 md:h-28 w-auto max-w-[340px] sm:max-w-[380px] object-contain" src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;">
                </a>
            </header>

            <!-- Welcome Text & Headings -->
            <div class="mt-8 text-center">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 uppercase">
                    WELCOME BACK
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                    Welcome back! Please enter your details to access your account.
                </p>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" id="portal-login-form" class="mt-8 space-y-5">
                @csrf

                <!-- Email / Username Input Group -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" for="email">Email / Username</label>
                    <div class="relative rounded-2xl">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <input class="block w-full pl-11 pr-4 py-3.5 bg-slate-50/70 border border-slate-200 rounded-2xl text-slate-800 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition duration-200 font-medium" 
                               id="email" 
                               name="email" 
                               placeholder="Enter your email" 
                               required="" 
                               autofocus
                               type="text" 
                               value="{{ $demoEmail }}">
                    </div>
                </div>

                <!-- Password Input Group with Eye Toggle -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" for="password">Password</label>
                    <div class="relative rounded-2xl">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <input class="block w-full pl-11 pr-12 py-3.5 bg-slate-50/70 border border-slate-200 rounded-2xl text-slate-800 placeholder-slate-400 text-sm tracking-wider focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition duration-200 font-medium" 
                               id="password" 
                               name="password" 
                               placeholder="••••••••••••" 
                               required="" 
                               type="password" 
                               value="{{ $demoPassword }}">
                        <button aria-label="Toggle password visibility" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer" id="toggle-password-btn" type="button">
                            <span class="material-symbols-outlined text-lg" id="eye-icon">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2.5 cursor-pointer select-none">
                        <input class="w-4 h-4 rounded text-brand-500 border-slate-300 focus:ring-brand-500/30 focus:ring-offset-0 transition cursor-pointer" id="remember" name="remember" type="checkbox" checked>
                        <span class="text-xs sm:text-sm font-medium text-slate-600">Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-xs sm:text-sm font-semibold text-brand-500 hover:text-brand-600 hover:underline transition" href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Primary Sign In Button -->
                <button class="w-full mt-2 py-3.5 px-6 rounded-2xl bg-gradient-to-r from-brand-500 to-rose-500 hover:from-brand-600 hover:to-rose-600 text-white font-semibold text-sm sm:text-base tracking-wide shadow-soft hover:shadow-brand-500/40 active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2 cursor-pointer" id="submit-btn" type="submit">
                    <span id="btn-text">Sign in</span>
                    <svg id="btn-loader" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>

                <!-- Direct Register Now Link -->
                <div class="pt-4 text-center">
                    <p class="text-xs sm:text-sm text-slate-500 font-medium">
                        Don't have an account? 
                        <a class="font-bold text-brand-500 hover:text-brand-600 hover:underline transition ml-1" href="{{ route('register') }}">
                            Register Now
                        </a>
                    </p>
                </div>
            </form>
        </div>

    </section>

    <!-- RIGHT HALF: Full-Bleed Clean Auto Image Slider (~55% width on desktop, 0 Radius) -->
    <section class="hidden lg:block lg:col-span-7 xl:col-span-7 2xl:col-span-8 relative h-full min-h-screen w-full overflow-hidden bg-slate-100 select-none group m-0 p-0" id="hero-carousel-container">
        
        <!-- Clean Slides with Preloaded Img Elements (No Black Flash) -->
        @foreach($slides as $index => $imageUrl)
            <div class="hero-slide absolute inset-0 w-full h-full {{ $index === 0 ? 'active' : 'inactive' }}" data-slide-index="{{ $index }}">
                <img alt="Store Preview" 
                     class="w-full h-full object-cover" 
                     src="{{ $imageUrl }}" 
                     loading="eager"
                     onerror="this.src='{{ url('backend/images/default_login_bg.png') }}'; this.onerror=null;">
            </div>
        @endforeach

    </section>

</main>

<!-- Scripts -->
<script src="{{ asset('backend') }}/js/jquery.min.js"></script>
{!! ToastMagic::scripts() !!}

<script>
    (function() {
        // Toggle password visibility
        const togglePasswordBtn = document.getElementById('toggle-password-btn');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');

        if (togglePasswordBtn && passwordInput && eyeIcon) {
            togglePasswordBtn.addEventListener('click', function() {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                eyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
                togglePasswordBtn.classList.toggle('text-brand-500', isPassword);
                togglePasswordBtn.classList.toggle('text-slate-400', !isPassword);
            });
        }

        // Form Submit Loading Feedback
        const loginForm = document.getElementById('portal-login-form');
        const submitBtn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        const btnLoader = document.getElementById('btn-loader');

        if (loginForm && submitBtn) {
            loginForm.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
                if (btnText) btnText.textContent = 'Signing in...';
                if (btnLoader) btnLoader.classList.remove('hidden');
            });
        }

        // Clean Auto Image Slider Controller
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.carousel-dot');
        const prevBtn = document.getElementById('prev-slide-btn');
        const nextBtn = document.getElementById('next-slide-btn');
        const container = document.getElementById('hero-carousel-container');

        if (slides.length > 0) {
            let currentIndex = 0;
            let slideTimer = null;
            const slideDuration = 5000; // 5s per slide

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

            // Initialize first slide
            showSlide(0);
        }
    })();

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

@include('backend.layouts.includes.pwa-installer')

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('{{ asset("sw.js") }}').catch(() => {});
        });
    }
</script>

<!-- 14-Day Free Trial Expired WhatsApp Modal -->
@php
    $showTrialModal = session('trial_expired_modal') || (isset($errors) && (str_contains($errors->first(), '১৪ দিন') || str_contains($errors->first(), '017121551970')));
    $modalTenantName = session('trial_expired_tenant_name') ?: 'Merchant Store';
    $modalUserEmail = session('trial_expired_user_email') ?: old('email');
    $modalWhatsApp = session('trial_expired_whatsapp') ?: '017121551970';
    $modalWaUrl = session('trial_expired_wa_url') ?: ('https://wa.me/88' . $modalWhatsApp . '?text=' . urlencode("Hello SuperAdmin, amar store '{$modalTenantName}' ({$modalUserEmail}) er 14-days free trial sesh hoyeche. Please amar account approve kore din."));
    $modalDate = session('trial_expired_date') ?: '14 Days';
@endphp

@if($showTrialModal)
<div id="trial-expired-modal-backdrop" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md transition-opacity duration-300">
    <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-red-200 overflow-hidden transform transition-all duration-300 scale-100 animate-in fade-in zoom-in-95">
        
        <!-- Red Top Accent Bar -->
        <div class="h-2 w-full bg-gradient-to-r from-red-600 via-amber-500 to-rose-600"></div>

        <div class="p-6 sm:p-8 text-center">
            
            <!-- Close Button -->
            <button type="button" onclick="document.getElementById('trial-expired-modal-backdrop').remove()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition p-2 rounded-full hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Icon with glowing ping ring -->
            <div class="relative inline-flex items-center justify-center mb-4">
                <span class="absolute inline-flex h-16 w-16 rounded-full bg-red-400 opacity-25 animate-ping"></span>
                <div class="relative inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-red-100 text-red-600 border border-red-200 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>

            <!-- Title -->
            <span class="inline-block px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full uppercase tracking-wider mb-2">
                14-Day Trial Expired
            </span>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                আপনার ১৪ দিনের ফ্রি ট্রায়ালের মেয়াদ শেষ হয়েছে!
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                আপনার অ্যাকাউন্টের ১৪ দিনের ফ্রি ট্রায়াল সময়সীমা সমাপ্ত হয়েছে। <b>সুপারঅ্যাডমিন থেকে অনুমোদন না পাওয়া পর্যন্ত</b> অ্যাপ ব্যবহার বন্ধ থাকবে। সফটওয়্যারটি সক্রিয় করতে অনুগ্রহ করে হোয়াটসঅ্যাপে যোগাযোগ করুন।
            </p>

            <!-- Merchant Details Info Card -->
            <div class="mt-4 bg-slate-50 border border-slate-200 rounded-2xl p-3.5 text-left text-xs space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 font-medium">মার্চেন্ট / স্টোর:</span>
                    <span class="text-slate-900 font-bold">{{ $modalTenantName }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 font-medium">রেজিস্টার্ড ইমেইল:</span>
                    <span class="text-slate-700 font-semibold">{{ $modalUserEmail }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 font-medium">অ্যাকাউন্ট স্ট্যাটাস:</span>
                    <span class="text-red-600 font-bold flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                        অনুমোদনের অপেক্ষায় (Approval Pending)
                    </span>
                </div>
            </div>

            <!-- Dedicated WhatsApp Contact Card -->
            <div class="mt-5 bg-gradient-to-br from-emerald-50 via-teal-50 to-emerald-100/60 border border-emerald-300 rounded-2xl p-4 sm:p-5 text-center shadow-sm">
                <div class="flex items-center justify-center gap-2 text-emerald-800 text-xs font-bold uppercase tracking-wider mb-1">
                    <svg class="w-4 h-4 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.158.572 4.183 1.572 5.937l-1.644 6.003 6.179-1.621c1.704.93 3.655 1.458 5.731 1.458 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    সুপারঅ্যাডমিনের সাথে হোয়াটসঅ্যাপে যোগাযোগ করুন
                </div>

                <div class="text-2xl font-black text-emerald-700 tracking-wider font-mono my-1 select-all">
                    {{ $modalWhatsApp }}
                </div>
                
                <p class="text-xs text-slate-500 mb-3">
                    মেসেজ পাঠালে সুপারঅ্যাডমিন প্যানেল থেকে আপনার অ্যাকাউন্ট সাথে সাথে চালু করে দেওয়া হবে।
                </p>

                <!-- WhatsApp Button -->
                <a href="{{ $modalWaUrl }}" target="_blank" class="w-full py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-extrabold text-sm flex items-center justify-center gap-2 shadow-md shadow-emerald-500/25 transition transform hover:scale-[1.01] active:scale-[0.99] mb-2">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.158.572 4.183 1.572 5.937l-1.644 6.003 6.179-1.621c1.704.93 3.655 1.458 5.731 1.458 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    <span>হোয়াটসঅ্যাপে যোগাযোগ করুন (WhatsApp Now)</span>
                </a>

                <!-- Call Button -->
                <a href="tel:{{ $modalWhatsApp }}" class="w-full py-2 px-3 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-xs flex items-center justify-center gap-1.5 transition">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <span>সরাসরি ফোন করুন ({{ $modalWhatsApp }})</span>
                </a>
            </div>

            <!-- Dismiss / Close button -->
            <div class="mt-5">
                <button type="button" onclick="document.getElementById('trial-expired-modal-backdrop').remove()" class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition">
                    বুঝেছি, উইন্ডো বন্ধ করুন (Dismiss)
                </button>
            </div>

        </div>
    </div>
</div>
@endif

</body>
</html>