@php
    $sysLogo = get_setting('system_logo');
    $sysIcon = get_setting('system_icon');
    $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
    $systemIcon = (!empty($sysIcon) && file_exists(public_path('uploads/logo/' . $sysIcon)))
        ? url('uploads/logo/' . $sysIcon)
        : (file_exists(public_path('uploads/logo/' . $sysLogo)) ? url('uploads/logo/' . $sysLogo) : url('backend/images/favicon.png'));
    $favicon = $systemIcon;
    $comName = get_setting('com_name') ?: 'SM Cloud POS';
    $comPhone = get_setting('com_phone') ?: '01721551970, 01575424059';
    $comEmail = get_setting('com_email') ?: 'info@smcloudit.top';
    $comAddress = get_setting('com_address') ?: 'Dhaka, Bangladesh';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $comName }} — All-in-One Cloud POS, Single Shop, Multi-Outlet &amp; eCommerce Platform</title>
    <meta name="description" content="Build and scale your single shop retail, multi-shop outlet sales, counter POS billing, inventory, couriers &amp; online store with {{ $comName }} Cloud POS." />
    <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

    <style>
        @layer base { 
            html, body { margin: 0; padding: 0; } 
            main > :first-child { margin-top: 0 !important; } 
            main > :last-child { margin-bottom: 0 !important; } 
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .material-symbols-fill {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #FF6A00; }
    </style>

    <!-- Tailwind CSS with Custom Design Tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container": "#e5eeff",
                        "on-secondary-fixed": "#370e00",
                        "tertiary": "#000000",
                        "tertiary-fixed-dim": "#b4c5ff",
                        "on-error-container": "#93000a",
                        "on-secondary-container": "#5a1c00",
                        "surface-dark-elevated": "#101342",
                        "text-primary-dark": "#111827",
                        "primary-fixed-dim": "#c2c2f2",
                        "on-surface-variant": "#47464e",
                        "surface-container-high": "#dce9ff",
                        "background": "#f8f9ff",
                        "surface-container-low": "#eff4ff",
                        "text-secondary-slate": "#475569",
                        "on-secondary": "#ffffff",
                        "inverse-surface": "#213145",
                        "on-tertiary-fixed-variant": "#28428a",
                        "surface-variant": "#d3e4fe",
                        "secondary-container": "#fe6b25",
                        "on-primary-fixed-variant": "#42436b",
                        "surface-light-muted": "#F8FAFC",
                        "on-primary-container": "#7f80ac",
                        "on-primary-fixed": "#16173d",
                        "primary-container": "#16173d",
                        "surface-dim": "#cbdbf5",
                        "on-primary": "#ffffff",
                        "on-error": "#ffffff",
                        "on-secondary-fixed-variant": "#7f2b00",
                        "surface-tint": "#595b84",
                        "on-surface": "#0b1c30",
                        "secondary-fixed": "#ffdbce",
                        "on-background": "#0b1c30",
                        "on-tertiary": "#ffffff",
                        "border-subtle": "#E2E8F0",
                        "secondary": "#a63b00",
                        "surface-bright": "#f8f9ff",
                        "surface-container-lowest": "#ffffff",
                        "surface": "#f8f9ff",
                        "surface-container-highest": "#d3e4fe",
                        "tertiary-container": "#00174c",
                        "on-tertiary-container": "#6981cd",
                        "primary": "#000000",
                        "on-tertiary-fixed": "#00174c",
                        "inverse-on-surface": "#eaf1ff",
                        "outline": "#77767f",
                        "inverse-primary": "#c2c2f2",
                        "primary-fixed": "#e1e0ff",
                        "secondary-fixed-dim": "#ffb598",
                        "outline-variant": "#c8c5cf",
                        "tertiary-fixed": "#dbe1ff",
                        "error-container": "#ffdad6",
                        "surface-dark": "#070826",
                        "error": "#ba1a1a",
                        "cta-vibrant-orange": "#FF6A00"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "3xl": "1.5rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "gutter": "1.5rem",
                        "margin-section": "5rem",
                        "space-xl": "2.5rem",
                        "margin-section-mobile": "3rem",
                        "margin": "2rem",
                        "gutter-mobile": "1rem",
                        "space-xs": "0.25rem",
                        "space-sm": "0.5rem",
                        "space-md": "1rem",
                        "space-lg": "1.5rem"
                    },
                    fontFamily: {
                        "body-md": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-xl": ["Plus Jakarta Sans", "sans-serif"],
                        "display-hero": ["Plus Jakarta Sans", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "label-lg": ["Inter", "sans-serif"]
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-background font-body-md text-on-surface antialiased selection:bg-secondary-fixed selection:text-on-secondary-fixed">

    <!-- ================= STICKY HEADER (Light Theme) ================= -->
    <header class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-xl border-b border-slate-200/80 shadow-xs transition-all">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-20">
            
            <!-- Brand Logo & Single-Line Name -->
            <div class="flex items-center gap-4 lg:gap-6 shrink-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 transition-all hover:opacity-95 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/10 border border-orange-500/30 flex items-center justify-center p-1.5 shadow-xs shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ $systemIcon }}" alt="{{ $comName }}" class="w-full h-full object-contain"/>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline-sm text-base md:text-lg font-extrabold text-slate-900 tracking-tight leading-tight whitespace-nowrap group-hover:text-cta-vibrant-orange transition-colors">{{ $comName }}</span>
                        <span class="text-[10px] font-bold text-cta-vibrant-orange uppercase tracking-wider leading-none">Cloud POS &amp; ERP</span>
                    </div>
                </a>

                <!-- Desktop Nav Menu -->
                <nav class="hidden lg:flex items-center gap-1 ml-2">
                    <a href="#home" class="px-3 py-2 rounded-lg bg-orange-50 text-cta-vibrant-orange font-bold text-sm transition-colors">
                        {{ __('Home') }}
                    </a>
                    
                    <!-- Solutions Dropdown -->
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1 px-3 py-2 rounded-lg text-slate-700 hover:text-cta-vibrant-orange hover:bg-slate-50 font-semibold text-sm transition-colors cursor-pointer">
                            {{ __('Solutions') }}
                            <span class="material-symbols-outlined text-[18px]">expand_more</span>
                        </button>
                        <div class="absolute left-0 top-full pt-2 hidden group-hover:block w-64 z-50">
                            <div class="p-2 bg-white rounded-xl shadow-xl border border-slate-200 backdrop-blur-2xl flex flex-col space-y-1">
                                <a href="#solutions" class="px-3.5 py-2.5 rounded-lg text-sm text-slate-700 hover:bg-orange-50 hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">store</span>
                                    {{ __('Single Shop & Retail POS') }}
                                </a>
                                <a href="#solutions" class="px-3.5 py-2.5 rounded-lg text-sm text-slate-700 hover:bg-orange-50 hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">hub</span>
                                    {{ __('Multi-Shop Outlets Chain') }}
                                </a>
                                <a href="#solutions" class="px-3.5 py-2.5 rounded-lg text-sm text-slate-700 hover:bg-orange-50 hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">phone_iphone</span>
                                    {{ __('Mobile eCommerce Apps') }}
                                </a>
                                <a href="#erp" class="px-3.5 py-2.5 rounded-lg text-sm text-slate-700 hover:bg-orange-50 hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">sync_alt</span>
                                    {{ __('ERP & Courier Integration') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="#features" class="px-3 py-2 rounded-lg text-slate-700 hover:text-cta-vibrant-orange hover:bg-slate-50 font-semibold text-sm transition-colors">
                        {{ __('Features') }}
                    </a>

                    <a href="#hardware-store" class="px-3 py-2 rounded-lg text-slate-700 hover:text-cta-vibrant-orange hover:bg-slate-50 font-semibold text-sm transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">devices</span>
                        {{ __('Hardware & Devices') }}
                    </a>
                    
                    <a href="{{ route('saas.pricing') }}" class="px-3 py-2 rounded-lg text-slate-700 hover:text-cta-vibrant-orange hover:bg-slate-50 font-semibold text-sm transition-colors">
                        {{ __('Pricing') }}
                    </a>

                    <a href="#action-tabs" class="px-3 py-2 rounded-lg text-slate-700 hover:text-cta-vibrant-orange hover:bg-slate-50 font-semibold text-sm transition-colors">
                        {{ __('Demo') }}
                    </a>

                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg text-slate-700 hover:text-cta-vibrant-orange hover:bg-slate-50 font-semibold text-sm transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">lock_open</span>
                        {{ __('Login') }}
                    </a>

                    <a href="#contact" class="px-3 py-2 rounded-lg text-slate-700 hover:text-cta-vibrant-orange hover:bg-slate-50 font-semibold text-sm transition-colors">
                        {{ __('Contact') }}
                    </a>
                </nav>
            </div>

            <!-- Action Buttons: Login Always Visible & Highlighted -->
            <div class="flex items-center gap-2.5 shrink-0">
                
                <!-- Dedicated Login Button -->
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-3.5 sm:px-4 py-2 font-bold text-xs sm:text-sm text-slate-800 bg-slate-100 hover:bg-slate-200/80 border border-slate-200 hover:border-cta-vibrant-orange rounded-lg shadow-2xs transition-all hover:text-cta-vibrant-orange group" title="Sign In to POS & Dashboard">
                    <span class="material-symbols-outlined text-[18px] mr-1.5 text-cta-vibrant-orange group-hover:rotate-12 transition-transform">login</span>
                    {{ __('Login') }}
                </a>

                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-3.5 sm:px-4 py-2 font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:brightness-110 rounded-lg shadow-sm transition-all" title="Go to Dashboard">
                        <span class="material-symbols-outlined text-[18px] mr-1.5 text-white">dashboard</span>
                        {{ __('Dashboard') }}
                    </a>
                @endauth

                <button type="button" onclick="openDemoModal()" class="hidden xl:inline-flex items-center justify-center px-4 py-2 font-bold text-sm text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg shadow-2xs transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px] mr-1.5 text-cta-vibrant-orange">play_circle</span>
                    {{ __('Book a demo') }}
                </button>

                <a href="{{ route('saas.signup') }}" class="inline-flex items-center justify-center px-3.5 sm:px-5 py-2 font-bold text-xs sm:text-sm text-white bg-cta-vibrant-orange hover:bg-secondary-container shadow-[0_4px_16px_rgba(254,107,37,0.35)] hover:shadow-[0_6px_20px_rgba(254,107,37,0.45)] rounded-lg transition-all transform hover:-translate-y-0.5 whitespace-nowrap">
                    {{ __('Get Started') }}
                    <span class="material-symbols-outlined text-[18px] ml-1">arrow_forward</span>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button type="button" onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg text-slate-800 hover:bg-slate-100 transition-colors" aria-label="Toggle Menu">
                    <span class="material-symbols-outlined text-[26px]">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-slate-200 px-4 py-4 space-y-2 shadow-lg">
            <a href="#home" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg bg-orange-50 text-cta-vibrant-orange font-bold text-sm">{{ __('Home') }}</a>
            <a href="#solutions" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm font-semibold">{{ __('Solutions') }}</a>
            <a href="#features" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm font-semibold">{{ __('Features') }}</a>
            <a href="#hardware-store" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">devices</span>
                {{ __('POS Hardware & Devices') }}
            </a>
            <a href="{{ route('saas.pricing') }}" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm font-semibold">{{ __('Pricing') }}</a>
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-slate-800 font-bold text-sm bg-slate-50 border border-slate-200 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">login</span>
                {{ __('Login / Sign In') }}
            </a>
            <a href="#demo" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm font-semibold">{{ __('Interactive Demo') }}</a>
            <a href="#contact" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 text-sm font-semibold">{{ __('Contact Us') }}</a>
            <div class="pt-2 border-t border-slate-200 flex flex-col gap-2">
                <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-800 font-bold text-sm flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">login</span>
                    {{ __('Merchant / Admin Login') }}
                </a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="w-full text-center px-4 py-2.5 rounded-lg bg-gradient-to-r from-orange-600 to-amber-600 text-white font-bold text-sm flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">dashboard</span>
                        {{ __('Go to Dashboard') }}
                    </a>
                @endauth
                <a href="{{ route('saas.signup') }}" class="w-full text-center px-4 py-2.5 rounded-lg bg-cta-vibrant-orange text-white font-bold text-sm">{{ __('Start 14-Day Free Trial') }}</a>
            </div>
        </div>
    </header>

    <main class="w-full pt-20 bg-background" id="home">
        <div class="flex flex-col w-full">

            <!-- ================= 1. HERO SECTION (Light Theme) ================= -->
            <section class="relative w-full bg-gradient-to-b from-orange-50/40 via-white to-slate-50/70 overflow-hidden text-slate-900 border-b border-slate-200/60">
                <!-- Ambient glowing backgrounds -->
                <div class="absolute -top-40 -left-40 w-[600px] h-[600px] rounded-full bg-orange-200/30 blur-[140px] pointer-events-none"></div>
                <div class="absolute top-1/4 right-0 w-[500px] h-[500px] rounded-full bg-amber-200/25 blur-[130px] pointer-events-none"></div>

                <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8 pt-16 md:pt-24 pb-20 md:pb-28 flex flex-col items-center text-center">
                    
                    <!-- Enterprise badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-orange-50/90 border border-orange-200 text-cta-vibrant-orange font-bold text-xs md:text-sm mb-6 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-cta-vibrant-orange animate-pulse"></span>
                        <span>⚡ Cloud POS • Single Shop • Multi-Shop Outlets • eCommerce</span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="font-display-hero text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 max-w-5xl tracking-tight leading-[1.15] mb-6">
                        Build &amp; Scale Your Single Shop, Multi-Shop Outlet Sales &amp; POS with <span class="text-transparent bg-clip-text bg-gradient-to-r from-cta-vibrant-orange via-secondary-container to-secondary-fixed">{{ $comName }}</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-base sm:text-lg lg:text-xl text-slate-600 max-w-3xl mx-auto mb-8 leading-relaxed">
                        {{ $comName }} makes it effortless to manage lightning-fast counter POS billing, single shop &amp; multi-outlet sales, centralized warehouse stock, courier automation, and online eCommerce in one unified cloud system.
                    </p>

                    <!-- CTA Row -->
                    <div class="flex flex-wrap items-center justify-center gap-4 mb-12">
                        <a href="{{ route('saas.signup') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-base text-white bg-cta-vibrant-orange hover:bg-secondary-container rounded-xl shadow-[0_4px_24px_rgba(254,107,37,0.45)] transition-all transform hover:-translate-y-0.5">
                            {{ __('Get Started Free') }}
                            <span class="material-symbols-outlined ml-2 text-[20px]">arrow_forward</span>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-base text-slate-800 bg-white hover:bg-slate-50 border border-slate-300 hover:border-cta-vibrant-orange rounded-xl transition-all shadow-sm">
                            <span class="material-symbols-outlined mr-2 text-cta-vibrant-orange text-[22px]">login</span>
                            {{ __('Merchant Login') }}
                        </a>
                    </div>

                    <!-- Floating Stat Callouts -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 max-w-xl w-full mx-auto mb-12 text-left">
                        <div class="p-4 rounded-xl bg-white border border-slate-200/90 shadow-md">
                            <div class="text-2xl sm:text-3xl font-extrabold text-cta-vibrant-orange">150+</div>
                            <div class="text-xs sm:text-sm text-slate-600 font-medium mt-0.5">Cloud POS &amp; Store Features</div>
                        </div>
                        <div class="p-4 rounded-xl bg-white border border-slate-200/90 shadow-md">
                            <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">Single &amp; Multi</div>
                            <div class="text-xs sm:text-sm text-slate-600 font-medium mt-0.5">Shop &amp; Outlet Ready</div>
                        </div>
                        <div class="col-span-2 sm:col-span-1 p-4 rounded-xl bg-white border border-slate-200/90 shadow-md">
                            <div class="text-2xl sm:text-3xl font-extrabold text-secondary-container">10x</div>
                            <div class="text-xs sm:text-sm text-slate-600 font-medium mt-0.5">Faster Counter Sales &amp; Billing</div>
                        </div>
                    </div>

                    <!-- Hero Dashboard Display Card -->
                    <div class="relative w-full max-w-5xl rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(15,23,42,0.12)] bg-white border border-slate-200/90 group cursor-pointer" onclick="openDemoModal()">
                        <img alt="{{ $comName }} High Velocity Operations Dashboard" class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-[1.01]" src="{{ asset('backend/images/landing/dashboard_hero.png') }}"/>
                        <div class="absolute bottom-4 left-6 right-6 hidden md:flex items-center justify-between pointer-events-none">
                            <div class="px-3.5 py-1.5 rounded-lg bg-white/95 border border-slate-200 backdrop-blur-md text-slate-800 font-bold text-xs shadow-sm">
                                High Performance POS &amp; Multi-Store Dashboard
                            </div>
                            <div class="px-3.5 py-1.5 rounded-lg bg-white/95 border border-slate-200 backdrop-blur-md text-cta-vibrant-orange font-bold text-xs flex items-center gap-2 shadow-sm">
                                <span class="w-2 h-2 rounded-full bg-cta-vibrant-orange animate-ping"></span> Live Cloud POS &amp; Store Feed
                            </div>
                        </div>
                    </div>

                </div>
            </section>


            <!-- ================= 2. KEY FEATURES GRID ================= -->
            <section class="w-full bg-background py-16 md:py-24" id="features">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <!-- Section Header -->
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                        <div>
                            <span class="inline-block px-3.5 py-1 rounded-full bg-surface-container-high text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2">
                                Key Features
                            </span>
                            <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight max-w-xl">
                                Everything you need to run and scale your retail business
                            </h2>
                        </div>
                        <a href="#action-tabs" class="inline-flex items-center gap-1 font-semibold text-secondary hover:text-cta-vibrant-orange transition-colors group self-start md:self-auto text-sm sm:text-base">
                            Explore all modules
                            <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                    </div>

                    <!-- 9 Feature Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <!-- 1. Perfect Dashboard -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Perfect Dashboard Interface" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/pos_dashboard.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Omnichannel POS & Dashboard</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Instant real-time sales overview, branch switches, cash counter shifts, and visual profit analytics.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Enterprise Admin</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 2. Customizable Frontend -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Customizable Frontend Builder" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/online_store.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Customizable Online Store</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Modern web storefront optimized for super-fast browsing, mobile conversions, and customer checkout.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Modular Layouts</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 3. Product Management -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Product Catalog Management" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/product_management.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Product & Stock Management</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Add, edit, barcode scan, and manage product variations, batch numbers, serials, and low-stock alerts.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Bulk Variant & Barcode</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 4. Order Management -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Order Management Flow" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/order_management.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Order Management & Invoicing</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Track and process POS sales, online orders, quotations, and returns with automated thermal & A4 print.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Instant POS Invoicing</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 5. Payment Gateway -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Integrated Payment Gateways" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/payment_gateway.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Integrated Payment Gateways</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Accept payments via bKash, Nagad, SSLCommerz, Stripe, debit/credit cards, and multi-bank accounts.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Multi-Method Support</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 6. Easy OTP Login -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Fast OTP Authentication" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/sms_otp.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Easy OTP & SMS Notifications</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Instant customer verification with secure one-time password and automatic SMS order status updates.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Instant SMS Alerts</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 7. Support Ticket System -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Support Ticket Resolution Center" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/crm_warranty.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">CRM & Warranty Claim Management</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Centralize customer inquiries, repair service tracking, and supplier warranty replacements in one place.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Warranty & Support Hub</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 8. Customer Management -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Customer Analytics & Profile Hub" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/customer_ledger.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Customer & Due Ledger</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">Complete customer purchase history, due balance ledger, installment payment schedules, and loyalty points.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>Due Recovery & Retention</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                        <!-- 9. Delivery & Courier -->
                        <div class="group bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between border border-border-subtle/60">
                            <div>
                                <div class="rounded-xl overflow-hidden mb-4 bg-surface-container-low aspect-[16/10]">
                                    <img alt="Delivery Courier Dispatching" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('backend/images/landing/courier_hub.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Automated Courier Dispatch</h3>
                                <p class="text-sm text-text-secondary-slate leading-relaxed">1-click order consignment to SteadFast, Pathao, and RedX with real-time parcel delivery tracking.</p>
                            </div>
                            <div class="pt-4 flex items-center text-cta-vibrant-orange font-bold text-xs uppercase tracking-wide">
                                <span>SteadFast & Pathao API</span>
                                <span class="material-symbols-outlined text-[16px] ml-1">chevron_right</span>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Explore Button -->
                    <div class="mt-12 text-center">
                        <a href="{{ route('saas.signup') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-surface-container-low hover:bg-surface-container text-on-surface font-bold text-sm sm:text-base rounded-xl shadow-sm transition-all border border-border-subtle">
                            {{ __('Start Your Free Trial Now') }}
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                    </div>

                </div>
            </section>


            <!-- ================= 3. WHO WE ARE ================= -->
            <section class="w-full bg-surface-container-low py-16 md:py-24">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                        
                        <!-- Visual Column -->
                        <div class="lg:col-span-6 relative">
                            <div class="relative rounded-2xl overflow-hidden shadow-xl bg-surface-container-lowest p-2 border border-border-subtle">
                                <img alt="{{ $comName }} ecosystem mockup" class="w-full h-auto rounded-xl object-cover" src="{{ asset('backend/images/landing/ecosystem_mockup.png') }}"/>
                            </div>
                            
                            <!-- Quick stats overlay (Light Theme) -->
                            <div class="absolute -bottom-6 -right-2 sm:-right-4 hidden sm:flex items-center gap-3.5 p-4 rounded-2xl bg-white text-slate-900 shadow-2xl border border-slate-200/90">
                                <div class="w-12 h-12 rounded-xl bg-orange-50 border border-orange-200/70 flex items-center justify-center text-cta-vibrant-orange shrink-0">
                                    <span class="material-symbols-outlined text-[28px] material-symbols-fill">verified</span>
                                </div>
                                <div>
                                    <div class="font-extrabold text-base sm:text-lg text-slate-900">Bangladesh's #1</div>
                                    <div class="text-xs text-slate-500 font-medium">Cloud POS &amp; eCommerce Engine</div>
                                </div>
                            </div>
                        </div>

                        <!-- Copy Column -->
                        <div class="lg:col-span-6 flex flex-col items-start lg:pl-6 mt-6 lg:mt-0">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-bold text-xs uppercase tracking-wider mb-3">
                                Who We Are
                            </span>
                            <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight mb-4">
                                Complete Retail & eCommerce Operating System Built in Bangladesh
                            </h2>
                            <p class="text-base sm:text-lg text-text-secondary-slate mb-6 leading-relaxed">
                                We engineer complete commerce ecosystems — cloud POS, mobile apps, online storefronts, and automated accounting — crafted for scale, reliability, and local market supremacy.
                            </p>
                            
                            <div class="space-y-3 mb-8 w-full">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-secondary text-[22px] material-symbols-fill">check_circle</span>
                                    <span class="text-sm sm:text-base font-semibold text-on-surface">Integrated Local Couriers (SteadFast, Pathao, RedX) & Payment Gateways</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-secondary text-[22px] material-symbols-fill">check_circle</span>
                                    <span class="text-sm sm:text-base font-semibold text-on-surface">Multi-branch inventory synchronization with high-concurrency database stability</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-secondary text-[22px] material-symbols-fill">check_circle</span>
                                    <span class="text-sm sm:text-base font-semibold text-on-surface">Dedicated 24/7 localized engineering & customer onboarding support</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-4">
                                <button type="button" onclick="openDemoModal()" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-sm sm:text-base text-white bg-cta-vibrant-orange hover:bg-secondary-container rounded-xl shadow-[0_4px_16px_rgba(254,107,37,0.35)] transition-all cursor-pointer">
                                    Request a demo
                                    <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span>
                                </button>
                                <a href="tel:{{ explode(',', $comPhone)[0] }}" class="inline-flex items-center justify-center px-6 py-3.5 font-semibold text-sm sm:text-base text-on-surface bg-surface-container-lowest hover:bg-white rounded-xl border border-border-subtle shadow-sm transition-all">
                                    <span class="material-symbols-outlined mr-2 text-cta-vibrant-orange text-[20px]">phone</span>
                                    {{ explode(',', $comPhone)[0] }}
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


            <!-- ================= 4. SOLUTIONS OVERVIEW ================= -->
            <section class="w-full bg-background py-16 md:py-24" id="solutions">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="text-center max-w-2xl mx-auto mb-12">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-surface-container-high text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2">
                            Engineered For Every Business
                        </span>
                        <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight">
                            Solutions Overview
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        
                        <!-- Solution 1: Single Shop POS -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group border border-border-subtle/60">
                            <div>
                                <div class="h-44 flex items-center justify-center bg-surface-container-low rounded-xl mb-4 p-3">
                                    <img alt="Single Shop POS Solution" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="{{ asset('backend/images/landing/solution_single_vendor.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Single Shop &amp; Retail POS</h3>
                                <p class="text-xs sm:text-sm text-text-secondary-slate leading-relaxed">Perfect for single retail shops needing high-speed barcode counter billing, cash register, and direct sales management.</p>
                            </div>
                            <a class="pt-4 inline-flex items-center text-cta-vibrant-orange font-bold text-sm group-hover:underline" href="{{ route('saas.signup') }}">
                                Get Started
                                <span class="material-symbols-outlined text-[16px] ml-1">north_east</span>
                            </a>
                        </div>

                        <!-- Solution 2: Multi-Shop Outlets -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group border border-border-subtle/60">
                            <div>
                                <div class="h-44 flex items-center justify-center bg-surface-container-low rounded-xl mb-4 p-3">
                                    <img alt="Multi-Shop Outlets Chain" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="{{ asset('backend/images/landing/solution_multivendor.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Multi-Shop Outlets Chain</h3>
                                <p class="text-xs sm:text-sm text-text-secondary-slate leading-relaxed">Effortlessly manage multiple branch outlets, central warehouse transfers, branch-wise sales reports, cashier shifts, and custom roles.</p>
                            </div>
                            <a class="pt-4 inline-flex items-center text-cta-vibrant-orange font-bold text-sm group-hover:underline" href="{{ route('saas.signup') }}">
                                Learn more
                                <span class="material-symbols-outlined text-[16px] ml-1">north_east</span>
                            </a>
                        </div>

                        <!-- Solution 3: Mobile Apps -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group border border-border-subtle/60">
                            <div>
                                <div class="h-44 flex items-center justify-center bg-surface-container-low rounded-xl mb-4 p-3">
                                    <img alt="Mobile eCommerce Apps" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="{{ asset('backend/images/landing/solution_mobile.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Native Mobile Apps</h3>
                                <p class="text-xs sm:text-sm text-text-secondary-slate leading-relaxed">Native Flutter Android & iOS apps with push alerts, one-tap orders, and seamless backend synchronization.</p>
                            </div>
                            <a class="pt-4 inline-flex items-center text-cta-vibrant-orange font-bold text-sm group-hover:underline" href="#action-tabs">
                                View Demo
                                <span class="material-symbols-outlined text-[16px] ml-1">north_east</span>
                            </a>
                        </div>

                        <!-- Solution 4: Custom eCommerce -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group border border-border-subtle/60">
                            <div>
                                <div class="h-44 flex items-center justify-center bg-surface-container-low rounded-xl mb-4 p-3">
                                    <img alt="Custom Engineered eCommerce" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="{{ asset('backend/images/landing/solution_erp.png') }}"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Custom ERP Integration</h3>
                                <p class="text-xs sm:text-sm text-text-secondary-slate leading-relaxed">Custom-tailored business workflows, wholesale distributions, accounting books, and automated stock audits.</p>
                            </div>
                            <a class="pt-4 inline-flex items-center text-cta-vibrant-orange font-bold text-sm group-hover:underline" href="#erp">
                                Explore ERP
                                <span class="material-symbols-outlined text-[16px] ml-1">north_east</span>
                            </a>
                        </div>

                    </div>
                </div>
            </section>


            <!-- ================= 5. TECHNOLOGY STACK & INTEGRATIONS (Light Theme) ================= -->
            <section class="w-full bg-slate-50 py-16 md:py-24 text-slate-900 border-t border-b border-slate-200/80 relative overflow-hidden" id="integrations">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    
                    <div class="text-center mb-12">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-orange-50 border border-orange-200 text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2">
                            Connected Ecosystem
                        </span>
                        <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                            Technology Stack &amp; Local Integrations
                        </h2>
                    </div>

                    <!-- Integrated Apps Ecosystem Hub -->
                    <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-lg mb-12">
                        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> bKash Gateway
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Nagad
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> SSLCommerz
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span> Stripe Card
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> SteadFast Courier
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Pathao Logistics
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span> RedX Courier
                            </div>
                            <div class="px-4 py-2.5 bg-orange-50 border border-orange-200 rounded-xl font-bold text-sm text-cta-vibrant-orange flex items-center gap-2 shadow-xs">
                                <span class="w-2.5 h-2.5 rounded-full bg-cta-vibrant-orange"></span> Biznify ERP
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Laravel 10
                            </div>
                            <div class="px-4 py-2.5 bg-slate-50 hover:bg-orange-50/50 border border-slate-200 rounded-xl font-bold text-sm text-slate-800 flex items-center gap-2 shadow-xs transition-colors">
                                <span class="w-2.5 h-2.5 rounded-full bg-cyan-500"></span> Flutter App
                            </div>
                        </div>
                    </div>

                    <!-- Mobile App Highlight Showcase -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center bg-gradient-to-br from-white via-orange-50/30 to-amber-50/20 border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-lg">
                        <div class="lg:col-span-6 flex flex-col items-start">
                            <span class="text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2">
                                Omnichannel Ready
                            </span>
                            <h3 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-slate-900 mb-4">
                                Sell Anywhere with Your Mobile App
                            </h3>
                            
                            <ul class="space-y-3.5 mb-8">
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-orange-100 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">sync</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-slate-700 font-medium">Real-time product catalog and order sync with your physical store</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-orange-100 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">devices</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-slate-700 font-medium">Blazing fast native checkout interface for customers & cashiers</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-orange-100 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">notifications_active</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-slate-700 font-medium">Instant push notifications for discounts, promotions & flash sales</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-orange-100 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">phone_iphone</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-slate-700 font-medium">Fully compatible with Android &amp; Apple iOS platforms</span>
                                </li>
                            </ul>

                            <div class="flex flex-wrap items-center gap-4">
                                <div class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 flex items-center gap-3 shadow-xs">
                                    <span class="material-symbols-outlined text-secondary-container text-[24px]">android</span>
                                    <div>
                                        <div class="text-[10px] text-slate-500 uppercase font-medium">Available on</div>
                                        <div class="text-xs sm:text-sm text-slate-900 font-bold">Google Play Store</div>
                                    </div>
                                </div>
                                <div class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 flex items-center gap-3 shadow-xs">
                                    <span class="material-symbols-outlined text-slate-600 text-[24px]">terminal</span>
                                    <div>
                                        <div class="text-[10px] text-slate-500 uppercase font-medium">Download on</div>
                                        <div class="text-xs sm:text-sm text-slate-900 font-bold">Apple App Store</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-6 flex justify-center mt-6 lg:mt-0">
                            <div class="max-w-md w-full">
                                <img alt="Mobile app preview interface" class="w-full h-auto drop-shadow-xl rounded-2xl border border-slate-200/80" src="{{ asset('backend/images/landing/solution_mobile.png') }}"/>
                            </div>
                        </div>
                    </div>

                </div>
            </section>


            <!-- ================= 6. WHY CHOOSE GETCOMMERCE ================= -->
            <section class="w-full bg-background py-16 md:py-24">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="text-center max-w-2xl mx-auto mb-12">
                        <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight">
                            Why Choose <span class="text-cta-vibrant-orange">{{ $comName }}</span>
                        </h2>
                        <p class="text-sm sm:text-base text-text-secondary-slate mt-2">
                            Engineered for high-volume trade, rock-solid security, and effortless operational scale across Bangladesh.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <!-- 1. Expert Team -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow border border-border-subtle/60">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[26px]">groups</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Expert Engineering</h3>
                            <p class="text-sm text-text-secondary-slate leading-relaxed">5+ years of battle-tested Laravel & POS app development experience delivering bespoke architectures.</p>
                        </div>

                        <!-- 2. Fast Deployment -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow border border-border-subtle/60">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[26px]">rocket_launch</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Fast Turnkey Deployment</h3>
                            <p class="text-sm text-text-secondary-slate leading-relaxed">Launch your physical POS and online shop within minutes using preconfigured, production-ready modules.</p>
                        </div>

                        <!-- 3. Local Support -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow border border-border-subtle/60">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[26px]">headset_mic</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">24/7 Bengali Support</h3>
                            <p class="text-sm text-text-secondary-slate leading-relaxed">Direct phone, WhatsApp, and remote support from local technical engineers whenever you need assistance.</p>
                        </div>

                        <!-- 4. Secure & Reliable -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow border border-border-subtle/60">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[26px]">security</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Secure &amp; Reliable</h3>
                            <p class="text-sm text-text-secondary-slate leading-relaxed">Multi-tenant role permissions, activity audit logs, automated daily backups, and encrypted database protection.</p>
                        </div>

                        <!-- 5. Mobile Friendly -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow border border-border-subtle/60">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[26px]">smartphone</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Mobile Friendly & Responsive</h3>
                            <p class="text-sm text-text-secondary-slate leading-relaxed">Seamless checkout and cashier billing experience across touchscreens, barcode scanners, tablets, and phones.</p>
                        </div>

                        <!-- 6. ERP Integrated -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow border border-border-subtle/60">
                            <div class="w-12 h-12 rounded-xl bg-surface-container-low text-secondary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[26px]">hub</span>
                            </div>
                            <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Full ERP Integration</h3>
                            <p class="text-sm text-text-secondary-slate leading-relaxed">Double-entry accounting, profit & loss, balance sheets, payroll, damage logs, and multi-branch transfer.</p>
                        </div>

                    </div>
                </div>
            </section>


            <!-- ================= 7. INTEGRATION WITH ERP (Biznify) ================= -->
            <section class="w-full bg-surface-container-low py-16 md:py-24" id="erp">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-12">
                        <div class="lg:col-span-6">
                            <span class="inline-block px-3.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-bold text-xs uppercase tracking-wider mb-2">
                                Unified Architecture
                            </span>
                            <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight mb-4">
                                Seamless Integration with ERP Software
                            </h2>
                            <p class="text-base sm:text-lg text-text-secondary-slate leading-relaxed">
                                Connect physical store counters, warehouse stocks, and online checkout carts with <strong class="text-on-surface">{{ $comName }}</strong>. From product cataloging to courier tracking and trial balance ledger, manage your entire empire from a single screen.
                            </p>
                        </div>
                        <div class="lg:col-span-6 flex justify-center">
                            <div class="relative w-full max-w-lg bg-surface-container-lowest p-4 rounded-2xl shadow-lg border border-border-subtle">
                                <img alt="Biznify ERP Integration Interface" class="w-full h-auto rounded-xl object-cover" src="{{ asset('backend/images/landing/erp_sync.png') }}"/>
                                <div class="absolute -top-3.5 right-4 bg-cta-vibrant-orange text-white px-3.5 py-1.5 rounded-full font-bold text-xs shadow-md flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">sync_alt</span>
                                    Integrated ERP Sync
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4 Highlight Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-border-subtle/60">
                            <div class="w-10 h-10 rounded-xl bg-surface-container text-cta-vibrant-orange flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[20px]">sync</span>
                            </div>
                            <h4 class="font-headline-sm text-base font-bold text-on-surface mb-1">Auto-sync sales</h4>
                            <p class="text-xs sm:text-sm text-text-secondary-slate">Instant updates across POS cashier, online store, stock quantities, and accounts.</p>
                        </div>
                        
                        <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-border-subtle/60">
                            <div class="w-10 h-10 rounded-xl bg-surface-container text-cta-vibrant-orange flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[20px]">dashboard_customize</span>
                            </div>
                            <h4 class="font-headline-sm text-base font-bold text-on-surface mb-1">25+ ready templates</h4>
                            <p class="text-xs sm:text-sm text-text-secondary-slate">Launch your shop quickly with specialized layouts tailored for electronics, grocery, and fashion.</p>
                        </div>

                        <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-border-subtle/60">
                            <div class="w-10 h-10 rounded-xl bg-surface-container text-cta-vibrant-orange flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[20px]">verified_user</span>
                            </div>
                            <h4 class="font-headline-sm text-base font-bold text-on-surface mb-1">100% Secured payment</h4>
                            <p class="text-xs sm:text-sm text-text-secondary-slate">Automated transaction reconciliation with banking gateways and safe encryption.</p>
                        </div>

                        <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-border-subtle/60">
                            <div class="w-10 h-10 rounded-xl bg-surface-container text-cta-vibrant-orange flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined text-[20px]">support_agent</span>
                            </div>
                            <h4 class="font-headline-sm text-base font-bold text-on-surface mb-1">24/7 dedicated support</h4>
                            <p class="text-xs sm:text-sm text-text-secondary-slate">Direct phone, WhatsApp and ticket resolution from our specialized engineering team.</p>
                        </div>
                    </div>

            <!-- ================= 8. POS HARDWARE & SUPPLIES STORE ================= -->
            <section class="w-full bg-surface-container-low py-16 md:py-24 border-t border-border-subtle/50" id="hardware-store">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <!-- Section Header -->
                    <div class="text-center max-w-3xl mx-auto mb-10">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-surface-container-high text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-3 shadow-xs">
                            <span class="material-symbols-outlined text-[16px]">shopping_bag</span>
                            পিওএস হার্ডওয়্যার ও এক্সেসরিজ মার্কেটপ্লেস
                        </span>
                        <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight leading-tight">
                            সুপারশপ ও রিটেইল ব্যবসার কমপ্লিট পিওএস হার্ডওয়্যার ও ডিভাইস সলিউশন
                        </h2>
                        <p class="text-sm sm:text-base text-text-secondary-slate mt-3 leading-relaxed">
                            ১০০% অরিজিনাল ব্র্যান্ডের পিওএস প্রিন্টার, বারকোড স্ক্যানার, টাচ টার্মিনাল, ক্যাশ ড্রয়ার ও রোল পেপার কিনুন সরাসরি ওয়ারেন্টি ও সারা দেশে ক্যাশ অন ডেলিভারি সুবিধায়।
                        </p>
                    </div>

                    <!-- Trust / Feature Highlights Bar -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 mb-10 max-w-4xl mx-auto">
                        <div class="flex items-center gap-2.5 p-3 sm:p-3.5 bg-surface-container-lowest rounded-xl border border-border-subtle/70 shadow-xs">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-orange-500/10 text-cta-vibrant-orange flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]">verified</span>
                            </div>
                            <div class="text-left">
                                <div class="text-xs font-bold text-on-surface">১০০% অরিজিনাল</div>
                                <div class="text-[11px] text-text-secondary-slate">ব্র্যান্ড নিউ পণ্য</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 p-3 sm:p-3.5 bg-surface-container-lowest rounded-xl border border-border-subtle/70 shadow-xs">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]">local_shipping</span>
                            </div>
                            <div class="text-left">
                                <div class="text-xs font-bold text-on-surface">ক্যাশ অন ডেলিভারি</div>
                                <div class="text-[11px] text-text-secondary-slate">সারা বাংলাদেশে</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 p-3 sm:p-3.5 bg-surface-container-lowest rounded-xl border border-border-subtle/70 shadow-xs">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-blue-500/10 text-blue-600 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]">shield</span>
                            </div>
                            <div class="text-left">
                                <div class="text-xs font-bold text-on-surface">অফিসিয়াল ওয়ারেন্টি</div>
                                <div class="text-[11px] text-text-secondary-slate">১ বছর রিপ্লেসমেন্ট</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 p-3 sm:p-3.5 bg-surface-container-lowest rounded-xl border border-border-subtle/70 shadow-xs">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-purple-500/10 text-purple-600 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]">settings_suggest</span>
                            </div>
                            <div class="text-left">
                                <div class="text-xs font-bold text-on-surface">ফ্রি সেটআপ সাপোর্ট</div>
                                <div class="text-[11px] text-text-secondary-slate">প্লাগ অ্যান্ড প্লে রেডি</div>
                            </div>
                        </div>
                    </div>

                    <!-- Category Filter Buttons -->
                    <div class="flex items-center justify-center flex-wrap gap-2 mb-10" id="hardware-filter-tabs">
                        <button type="button" onclick="filterHardware('all', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-cta-vibrant-orange text-white shadow-sm transition-all cursor-pointer">
                            সবগুলো পণ্য (১০)
                        </button>
                        <button type="button" onclick="filterHardware('printers', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-surface-container-lowest text-text-secondary-slate hover:text-on-surface border border-border-subtle hover:border-cta-vibrant-orange/50 transition-all cursor-pointer">
                            প্রিন্টার ও স্ক্যানার (৪)
                        </button>
                        <button type="button" onclick="filterHardware('terminals', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-surface-container-lowest text-text-secondary-slate hover:text-on-surface border border-border-subtle hover:border-cta-vibrant-orange/50 transition-all cursor-pointer">
                            টার্মিনাল ও ড্রয়ার (২)
                        </button>
                        <button type="button" onclick="filterHardware('scales', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-surface-container-lowest text-text-secondary-slate hover:text-on-surface border border-border-subtle hover:border-cta-vibrant-orange/50 transition-all cursor-pointer">
                            ডিজিটাল স্কেল (১)
                        </button>
                        <button type="button" onclick="filterHardware('supplies', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-surface-container-lowest text-text-secondary-slate hover:text-on-surface border border-border-subtle hover:border-cta-vibrant-orange/50 transition-all cursor-pointer">
                            রোল ও স্টিকার (২)
                        </button>
                        <button type="button" onclick="filterHardware('software', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-surface-container-lowest text-text-secondary-slate hover:text-on-surface border border-border-subtle hover:border-cta-vibrant-orange/50 transition-all cursor-pointer">
                            সফটওয়্যার লাইসেন্স (১)
                        </button>
                    </div>

                    <!-- Products Grid (10 Items) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6" id="hardware-products-grid">
                        
                        <!-- 1. 80mm Thermal Receipt Printer -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="printers">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-cta-vibrant-orange text-white shadow-xs">
                                    বেস্ট সেলার
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_thermal_printer.jpg') }}" alt="80mm Thermal POS Receipt Printer" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    থার্মাল পিওএস প্রিন্টার
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    ৮০মিমি থার্মাল পিওএস প্রিন্টার (অটো-কাটার)
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">80mm Thermal Receipt Printer (USB+LAN)</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>USB + LAN ডুয়াল হাই-স্পিড পোর্ট</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>অটো-পেপার কাটার (Auto-Cutter)</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>২০০ মিমি/সেকেন্ড আল্ট্রা ফাস্ট প্রিন্ট</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১ বছরের অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ৬,৯৫০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৮,৫০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                             সেভ ৳ ১,৫৫০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি ৮০মিমি থার্মাল পিওএস প্রিন্টার (৳ ৬,৯৫০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('৮০মিমি থার্মাল পিওএস প্রিন্টার (অটো-কাটার)', '6950', '{{ asset('backend/images/hardware/pos_thermal_printer.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Handheld Barcode Scanner -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="printers">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-blue-600 text-white shadow-xs">
                                    হট ডিল -২৫%
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_handheld_scanner.jpg') }}" alt="Handheld 1D/2D Barcode Scanner" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    বারকোড ও কিউআর স্ক্যানার
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    হ্যান্ডহেল্ড ১ডি/২ডি বারকোড স্ক্যানার (স্ট্যান্ড সহ)
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">Handheld 1D/2D Barcode Scanner with Auto Stand</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>1D বারকোড ও 2D/QR কোড দ্রুত স্ক্যান</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>অটো-সেন্স ডিটেকশন ও অ্যাডজাস্টেবল স্ট্যান্ড</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>প্লাগ অ্যান্ড প্লে USB (কোনো ড্রাইভার লাগে না)</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১ বছরের ওয়ারেন্টি ও টেকসই রাবারাইজড বডি</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ২,৮৫০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৩,৮০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                             সেভ ৳ ৯৫০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি হ্যান্ডহেল্ড ১ডি/২ডি বারকোড স্ক্যানার (৳ ২,৮৫০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('হ্যান্ডহেল্ড ১ডি/২ডি বারকোড স্ক্যানার (স্ট্যান্ড সহ)', '2850', '{{ asset('backend/images/hardware/pos_handheld_scanner.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Tabletop Omni Scanner -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="printers">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-purple-600 text-white shadow-xs">
                                    সুপারশপ স্পেশাল
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_omni_scanner.jpg') }}" alt="Tabletop Omni-Directional 2D Scanner" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    সুপারশপ কাউন্টার স্ক্যানার
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    টেবিলটপ অমনি-ডিরেকশনাল ২ডি স্ক্যানার
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">Tabletop Omni-Directional 2D Desktop Scanner</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>৩৬০° অমনি-ডিরেকশনাল মাল্টি-লাইন স্ক্যান</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>মোবাইল স্ক্রিন ও ক্ষতিগ্রস্ত বারকোড দ্রুত রিড</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>কাউন্টারে হ্যান্ডস-ফ্রি সুপার ফাস্ট বিলিং</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১ বছরের অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ৭,২০০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৮,৯০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                             সেভ ৳ ১,৭০০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি টেবিলটপ অমনি-ডিরেকশনাল স্ক্যানার (৳ ৭,২০০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('টেবিলটপ অমনি-ডিরেকশনাল ২ডি স্ক্যানার', '7200', '{{ asset('backend/images/hardware/pos_omni_scanner.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Barcode Label Sticker Printer -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="printers">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-emerald-600 text-white shadow-xs">
                                    টপ রেটেড
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_label_printer.jpg') }}" alt="Direct Thermal Barcode Label Printer" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    বারকোড স্টিকার প্রিন্টার
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    বারকোড লেবেল স্টিকার প্রিন্টার (থার্মাল)
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">High-Speed Barcode & Label Sticker Printer</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>প্রাইস ট্যাগ ও প্রোডাক্ট বারকোড লেবেল প্রিন্ট</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>কোনো কালি বা রিবন লাগে না (Direct Thermal)</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>২০মিমি থেকে ১০৮মিমি পেপার সাপোর্ট</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১ বছরের ওয়ারেন্টি ও সফটওয়্যার সেটআপ ফ্রি</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ৯,৯৫০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ১২,৫০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                             সেভ ৳ ২,৫৫০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি বারকোড লেবেল স্টিকার প্রিন্টার (৳ ৯,৯৫০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('বারকোড লেবেল স্টিকার প্রিন্টার (থার্মাল)', '9950', '{{ asset('backend/images/hardware/pos_label_printer.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Metal Cash Drawer -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="terminals">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-slate-800 text-white shadow-xs">
                                    হেভি মেটাল
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_cash_drawer.jpg') }}" alt="Heavy Duty Metal Cash Drawer" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    ক্যাশ ড্রয়ার ও ভল্ট
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    মেটাল ক্যাশ ড্রয়ার (লক ও অটো-ওপেন)
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">Heavy-Duty 5-Bills & 8-Coins Metal Cash Drawer</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>৫টি নোট ও ৮টি কয়েন স্পেস কম্পার্টমেন্ট</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>বিল প্রিন্ট হলে স্বয়ংক্রিয়ভাবে ড্রয়ার খুলে যায়</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>৩-পজিশন হেভি সিকিউরিটি চাবি লক</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>মজবুত স্টিল ফ্রেম ও স্মুথ বল-বেয়ারিং ড্রাইভ</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ৪,২০০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৫,৫০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                            সেভ ৳ ১,৩০০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি মেটাল ক্যাশ ড্রয়ার (৳ ৪,২০০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('মেটাল ক্যাশ ড্রয়ার (লক ও অটো-ওপেন)', '4200', '{{ asset('backend/images/hardware/pos_cash_drawer.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Digital Weighing Scale -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="scales">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-amber-600 text-white shadow-xs">
                                    গ্রোসারি স্পেশাল
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_weight_scale.jpg') }}" alt="Digital Weighing Scale for POS" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    ডিজিটাল ওয়েট স্কেল
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    ডিজিটাল ওয়েট স্কেল (পিওএস ইন্টিগ্রেটেড)
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">Digital Weighing Scale with POS & Barcode Sync</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>৪০ কেজি ক্যাপাসিটি ও ২ গ্রাম হাই প্রিসিশন</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>পিওএস সফটওয়্যারে স্বয়ংক্রিয় লাইভ ওজন ইনপুট</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>উভয় দিকে ব্রাইট এলইডি ডিসপ্লে ও ব্যাকআপ ব্যাটারি</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>সুপারশপ, ফলমূল ও সুইটমিটের জন্য আদর্শ</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ৫,৮০০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৭,৫০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                             সেভ ৳ ১,৭০০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি ডিজিটাল ওয়েট স্কেল (৳ ৫,৮০০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('ডিজিটাল ওয়েট স্কেল (পিওএস ইন্টিগ্রেটেড)', '5800', '{{ asset('backend/images/hardware/pos_weight_scale.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Thermal Paper Rolls (Bundle) -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="supplies">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-teal-600 text-white shadow-xs">
                                    বান্ডেল অফার
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_thermal_paper.jpg') }}" alt="Thermal Receipt Paper Roll" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    রিসিট পেপার রোল
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    থার্মাল পেপার রোল (৮০মিমি / ৫৮মিমি - ১০ পিস)
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">Premium 80mm / 58mm Thermal Paper Rolls (10 Pack)</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>৮০মিমি × ৮০মিমি ও ৫৮মিমি সাইজ অপশন</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>ক্লিয়ার ডার্ক ও লং-লাস্টিং প্রিন্ট টেক্সট</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>স্মুথ ও ডাস্ট-ফ্রি (প্রিন্টার হেড সেভ করে)</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১০ পিসের ইকোনমি সেভার প্যাক</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ৭৫০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৯৫০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                            ১০ প্যাক
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি থার্মাল পেপার রোল ১০ প্যাক (৳ ৭৫০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('থার্মাল পেপার রোল (১০ পিস প্যাক)', '750', '{{ asset('backend/images/hardware/pos_thermal_paper.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 8. Barcode Label Sticker Roll -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="supplies">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-indigo-600 text-white shadow-xs">
                                    ইজি পিল
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_barcode_stickers.jpg') }}" alt="Barcode Label Sticker Roll" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    বারকোড স্টিকার রোল
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    বারকোড লেবেল স্টিকার রোল (৩৮মিমি × ২৫মিমি)
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">Barcode Sticker Roll 38x25mm (1000 Stickers)</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১০০০ পিস স্টিকার প্রতি রোলে</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>হাই-গ্রেড অ্যাডহেসিভ গ্লু (সহজে খোলে না)</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>স্ক্র্যাচ ও আর্দ্রতা প্রতিরোধী কোটিং</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>পোশাক, গ্রোসারি ও কসমেটিক্স ট্যাগিং উপযোগী</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ২৪০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৩৫০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                            ১০০০ পিস
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি বারকোড লেবেল স্টিকার রোল (৳ ২৪০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('বারকোড লেবেল স্টিকার রোল (৩৮মিমি × ২৫মিমি)', '240', '{{ asset('backend/images/hardware/pos_barcode_stickers.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 9. All-in-One Touch POS Terminal -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="terminals">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-gradient-to-r from-orange-600 to-amber-600 text-white shadow-xs">
                                    ফ্ল্যাগশিপ টার্মিনাল
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইন স্টক
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_touch_terminal.jpg') }}" alt="All-in-One Touch POS Terminal" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    টাচ পিওএস টার্মিনাল
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    অল-ইন-ওয়ান টাচ পিওএস মনিটর / ডেস্কটপ টার্মিনাল
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">All-in-One 15.6" Capacitive Touch POS Terminal PC</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১৫.৬ ইঞ্চি ট্রু-ফ্ল্যাট ক্যাপাসিটিভ টাচ ডিসপ্লে</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>Intel Core i5 / 8GB RAM / 128GB High-Speed SSD</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>কাস্টমার ডিসপ্লে সাপোর্ট ও হেভি মেটাল বেস</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১ বছরের ফুল ওয়ারেন্টি ও অন-সাইট সেটআপ সাপোর্ট</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ৩৫,৫০০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ৪২,০০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                             সেভ ৳ ৬,৫০০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি অল-ইন-ওয়ান টাচ পিওএস টার্মিনাল (৳ ৩৫,৫০০) অর্ডার করতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('অল-ইন-ওয়ান টাচ পিওএস টার্মিনাল', '35500', '{{ asset('backend/images/hardware/pos_touch_terminal.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 10. Multi-Shop POS Software License & Setup Service -->
                        <div class="hw-card group bg-surface-container-lowest rounded-2xl border border-border-subtle/80 hover:border-cta-vibrant-orange/60 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden" data-category="software">
                            <div class="relative p-4 bg-slate-50/60 flex items-center justify-center border-b border-border-subtle/40 overflow-hidden h-52">
                                <span class="absolute top-3 left-3 z-10 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-gradient-to-r from-red-600 to-orange-600 text-white shadow-xs">
                                    কমপ্লিট প্যাকেজ
                                </span>
                                <span class="absolute top-3 right-3 z-10 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1 shadow-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    ইনস্ট্যান্ট সেটআপ
                                </span>
                                <div class="w-36 h-36 rounded-full bg-white border border-slate-200/90 shadow-sm flex items-center justify-center p-3 group-hover:scale-105 group-hover:border-cta-vibrant-orange/50 group-hover:shadow-md transition-all duration-300">
                                    <img src="{{ asset('backend/images/hardware/pos_software_package.jpg') }}" alt="Multi-Shop POS Software License" class="max-h-28 max-w-full object-contain transform group-hover:scale-110 transition-transform duration-300" loading="lazy">
                                </div>
                            </div>
                            <div class="p-4 sm:p-5 flex flex-col flex-1">
                                <div class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider mb-1">
                                    সফটওয়্যার ও সেটআপ
                                </div>
                                <h3 class="font-bold text-base text-on-surface group-hover:text-cta-vibrant-orange transition-colors leading-snug">
                                    মাল্টি-শপ পিওএস সফটওয়্যার লাইসেন্স ও সেটআপ সার্ভিস
                                </h3>
                                <div class="text-xs text-text-secondary-slate mt-0.5">Multi-Shop Cloud POS Lifetime Software & Onboarding</div>
                                
                                <ul class="mt-3.5 space-y-1.5 text-xs text-on-surface/85 flex-1">
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>আনলিমিটেড প্রোডাক্ট, ক্যাশিয়ার ও বিলিং ইনভয়েস</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>কুরিয়ার (Steadfast/Pathao) ও এসএমএস গেটওয়ে</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>অনসাইট / রিমোট ট্রেনিং ও ডাটাবেজ কনফিগারেশন</span>
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-600 shrink-0">check_circle</span>
                                        <span>১ বছর ফ্রি ক্লাউড ব্যাকআপ ও ভিআইপি টেক সাপোর্ট</span>
                                    </li>
                                </ul>

                                <div class="mt-4 pt-3.5 border-t border-border-subtle/70">
                                    <div class="flex items-baseline justify-between mb-3">
                                        <div>
                                            <span class="text-lg sm:text-xl font-extrabold text-cta-vibrant-orange">৳ ১৮,৫০০</span>
                                            <span class="text-xs text-text-secondary-slate line-through ml-1.5">৳ ২৫,০০০</span>
                                        </div>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-orange-50 text-orange-600 border border-orange-200">
                                            সেভ ৳ ৬,৫০০
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="https://wa.me/8801721551970?text={{ urlencode('আমি মাল্টি-শপ পিওএস সফটওয়্যার লাইসেন্স ও সেটআপ প্যাকেজ (৳ ১৮,৫০০) নিতে চাই। বিস্তারিত জানাবেন?') }}" target="_blank" class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>WhatsApp</span>
                                        </a>
                                        <button type="button" onclick="openHardwareOrderModal('মাল্টি-শপ পিওএস সফটওয়্যার লাইসেন্স ও সেটআপ সার্ভিস', '18500', '{{ asset('backend/images/hardware/pos_software_package.jpg') }}')" class="w-full py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs text-center flex items-center justify-center gap-1 shadow-sm transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">shopping_cart_checkout</span>
                                            <span>অর্ডার করুন</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Hardware Consultation Banner (Light Theme) -->
                    <div class="mt-12 bg-gradient-to-r from-orange-50 via-white to-amber-50 rounded-2xl p-6 sm:p-8 border border-orange-200/90 text-slate-900 flex flex-col md:flex-row items-center justify-between gap-6 shadow-md">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-orange-100 text-cta-vibrant-orange flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[30px]">headset_mic</span>
                            </div>
                            <div>
                                <h4 class="text-base sm:text-lg font-bold text-slate-900">আপনার দোকানের জন্য কোন হার্ডওয়্যারটি উপযুক্ত বুঝতে পারছেন না?</h4>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">আমাদের পিওএস বিশেষজ্ঞ টিমের সাথে সরাসরি কথা বলে আপনার বাজেটের সেরা প্যাকেজটি বেছে নিন।</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0 w-full md:w-auto">
                            <a href="https://wa.me/8801721551970?text={{ urlencode('আসসালামু আলাইকুম, আমি পিওএস হার্ডওয়্যার ও প্যাকেজ সম্পর্কে পরামর্শ ও বিস্তারিত জানতে চাই।') }}" target="_blank" class="flex-1 md:flex-none px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm transition-colors">
                                <span class="material-symbols-outlined text-[18px]">chat</span>
                                <span>WhatsApp কনসালটেশন</span>
                            </a>
                            <a href="tel:01721551970" class="flex-1 md:flex-none px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-center gap-2 border border-slate-300 shadow-xs transition-colors">
                                <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">call</span>
                                <span>সরাসরি কল দিন</span>
                            </a>
                        </div>
                    </div>

                </div>
            </section>


            <!-- ================= 9. TESTIMONIALS ================= -->
            <section class="w-full bg-background py-16 md:py-24">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="text-center max-w-2xl mx-auto mb-12">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-surface-container-high text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2">
                            Merchant Success Stories
                        </span>
                        <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight">
                            Trusted by 150+ Growing Retailers &amp; Merchants
                        </h2>
                    </div>

                    <div class="max-w-4xl mx-auto bg-surface-container-lowest rounded-3xl p-6 sm:p-10 shadow-lg relative overflow-hidden border border-border-subtle">
                        <div class="absolute -right-6 -bottom-6 text-surface-container-high opacity-30 select-none pointer-events-none">
                            <span class="material-symbols-outlined text-[160px]">format_quote</span>
                        </div>
                        <div class="flex items-center gap-1 text-secondary-container mb-4">
                            <span class="material-symbols-outlined text-[22px] material-symbols-fill">star</span>
                            <span class="material-symbols-outlined text-[22px] material-symbols-fill">star</span>
                            <span class="material-symbols-outlined text-[22px] material-symbols-fill">star</span>
                            <span class="material-symbols-outlined text-[22px] material-symbols-fill">star</span>
                            <span class="material-symbols-outlined text-[22px] material-symbols-fill">star</span>
                        </div>
                        <blockquote class="text-base sm:text-xl md:text-2xl leading-snug text-on-surface mb-6 italic font-medium">
                            “One platform, total control. {{ $comName }} scaled our multi-branch retail operation seamlessly. The courier automation and instant daily profit & loss reporting saved us hours of daily manual paperwork. It feels like this system was built specifically for our workflow.”
                        </blockquote>
                        <div class="flex items-center gap-4 pt-2">
                            <div class="w-12 sm:w-14 h-12 sm:h-14 rounded-full bg-surface-container flex items-center justify-center text-cta-vibrant-orange font-extrabold text-lg">
                                TH
                            </div>
                            <div>
                                <div class="font-bold text-base text-on-surface">Tanvir Hossain</div>
                                <div class="text-xs sm:text-sm text-text-secondary-slate">Owner of TechXpert Gadget Store</div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>


            <!-- ================= 9. GETCOMMERCE IN ACTION (Tab Switcher) ================= -->
            <section class="w-full bg-surface-container-low py-16 md:py-24" id="action-tabs">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="text-center max-w-2xl mx-auto mb-12">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-surface-container-high text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2">
                            Interactive Walkthrough
                        </span>
                        <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight">
                            {{ $comName }} in Action
                        </h2>
                        <p class="text-sm sm:text-base text-text-secondary-slate mt-2">
                            Explore our clean interfaces, lightning-fast POS checkout, and native mobile apps.
                        </p>
                    </div>

                    <!-- Tab Buttons -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10 max-w-3xl mx-auto">
                        <button type="button" class="p-4 rounded-2xl bg-surface-container-lowest shadow-md text-left transition-all border-l-4 border-cta-vibrant-orange cursor-pointer" id="tab-admin" onclick="switchActionTab('admin')">
                            <div class="flex items-center justify-between">
                                <span class="text-base font-bold text-on-surface">Admin &amp; POS Panel</span>
                                <span class="material-symbols-outlined text-cta-vibrant-orange text-[20px]" id="icon-admin">tune</span>
                            </div>
                            <p class="text-xs sm:text-sm text-text-secondary-slate mt-1">Manage sales, stock audits, branches, and ledger with ease.</p>
                        </button>

                        <button type="button" class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm text-left transition-all border-l-4 border-transparent hover:bg-surface-container-high/30 cursor-pointer" id="tab-store" onclick="switchActionTab('store')">
                            <div class="flex items-center justify-between">
                                <span class="text-base font-bold text-on-surface">Online Storefront</span>
                                <span class="material-symbols-outlined text-text-secondary-slate text-[20px]" id="icon-store">storefront</span>
                            </div>
                            <p class="text-xs sm:text-sm text-text-secondary-slate mt-1">100+ responsive e-commerce templates ready for customers.</p>
                        </button>

                        <button type="button" class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm text-left transition-all border-l-4 border-transparent hover:bg-surface-container-high/30 cursor-pointer" id="tab-mobile" onclick="switchActionTab('mobile')">
                            <div class="flex items-center justify-between">
                                <span class="text-base font-bold text-on-surface">Native Mobile App</span>
                                <span class="material-symbols-outlined text-text-secondary-slate text-[20px]" id="icon-mobile">phone_android</span>
                            </div>
                            <p class="text-xs sm:text-sm text-text-secondary-slate mt-1">Reach shoppers anytime with high-speed Android & iOS apps.</p>
                        </button>
                    </div>

                    <!-- Screen Container -->
                    <div class="rounded-3xl overflow-hidden shadow-2xl bg-surface-container-lowest p-2 sm:p-4 max-w-5xl mx-auto border border-border-subtle">
                        <div class="w-full transition-all duration-300" id="view-admin">
                            <img alt="{{ $comName }} Admin Panel UI" class="w-full h-auto rounded-2xl object-cover" src="{{ asset('backend/images/landing/action_admin.png') }}"/>
                        </div>
                        <div class="hidden w-full transition-all duration-300" id="view-store">
                            <img alt="{{ $comName }} Storefront Templates" class="w-full h-auto rounded-2xl object-cover" src="{{ asset('backend/images/landing/action_store.png') }}"/>
                        </div>
                        <div class="hidden w-full transition-all duration-300" id="view-mobile">
                            <img alt="{{ $comName }} Native Mobile App Screens" class="w-full h-auto rounded-2xl object-cover" src="{{ asset('backend/images/landing/action_mobile.png') }}"/>
                        </div>
                    </div>

                </div>
            </section>


            <!-- ================= 10. FINAL CONVERSION CTA BANNER (Light Theme) ================= -->
            <section class="w-full bg-slate-50/80 py-16 md:py-24 border-t border-slate-200/80 relative overflow-hidden" id="demo">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="bg-gradient-to-r from-orange-50 via-white to-amber-50 border border-orange-200/90 rounded-3xl p-6 sm:p-12 shadow-xl overflow-hidden relative">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                            
                            <div class="lg:col-span-7 text-left">
                                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-100 text-cta-vibrant-orange font-bold text-xs mb-4 border border-orange-200">
                                    <span class="w-2 h-2 rounded-full bg-cta-vibrant-orange animate-ping"></span>
                                    Start your journey today
                                </div>
                                <h2 class="font-display-hero text-2xl sm:text-4xl md:text-5xl font-extrabold leading-tight text-slate-900 mb-4">
                                    Ready to Scale Your Retail Business with {{ $comName }}?
                                </h2>
                                <p class="text-sm sm:text-base md:text-lg text-slate-600 mb-8 max-w-xl leading-relaxed">
                                    Get a free consultation and see how {{ $comName }} simplifies your retail counters, billing, couriers, and finances.
                                </p>
                                
                                <div class="flex flex-wrap items-center gap-4">
                                    <a href="{{ route('saas.signup') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-sm sm:text-base text-white bg-cta-vibrant-orange hover:bg-secondary-container rounded-xl shadow-[0_4px_24px_rgba(254,107,37,0.45)] transition-all transform hover:-translate-y-0.5">
                                        {{ __('Start 14-Day Free Trial') }}
                                        <span class="material-symbols-outlined ml-2 text-[20px]">rocket_launch</span>
                                    </a>
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-sm sm:text-base text-slate-800 bg-white hover:bg-slate-50 border border-slate-300 hover:border-cta-vibrant-orange rounded-xl shadow-xs transition-all">
                                        <span class="material-symbols-outlined mr-2 text-cta-vibrant-orange text-[20px]">login</span>
                                        {{ __('Sign In to POS') }}
                                    </a>
                                </div>
                            </div>

                            <div class="lg:col-span-5 flex justify-center mt-6 lg:mt-0">
                                <div class="relative w-full max-w-md">
                                    <img alt="{{ $comName }} ready to launch shopping illustration" class="w-full h-auto drop-shadow-xl" src="{{ asset('backend/images/landing/ecosystem_mockup.png') }}"/>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- ================= FOOTER (Light Theme) ================= -->
    <footer class="w-full bg-white text-slate-600 border-t border-slate-200" id="contact">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-12 mb-12">
                
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/10 border border-orange-500/30 flex items-center justify-center p-1.5 shadow-xs shrink-0">
                            <img src="{{ $systemIcon }}" alt="{{ $comName }}" class="w-full h-full object-contain"/>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-headline-sm text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-tight whitespace-nowrap">{{ $comName }}</span>
                            <span class="text-[10px] font-bold text-cta-vibrant-orange uppercase tracking-wider leading-none">Cloud POS &amp; ERP</span>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 max-w-sm leading-relaxed">
                        {{ $comName }} is an enterprise-grade cloud POS & commerce engine powering retail shops, multi-branch inventory, couriers, and accounting across Bangladesh.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook" class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-orange-50 border border-slate-200 flex items-center justify-center text-slate-700 hover:text-cta-vibrant-orange transition-colors shadow-2xs">
                            <span class="material-symbols-outlined text-[18px]">public</span>
                        </a>
                        <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn" class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-orange-50 border border-slate-200 flex items-center justify-center text-slate-700 hover:text-cta-vibrant-orange transition-colors shadow-2xs">
                            <span class="material-symbols-outlined text-[18px]">share</span>
                        </a>
                        <a href="https://wa.me/8801721551970" target="_blank" rel="noopener" aria-label="WhatsApp" class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-orange-50 border border-slate-200 flex items-center justify-center text-slate-700 hover:text-cta-vibrant-orange transition-colors shadow-2xs">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-2">
                    <span class="font-bold text-sm sm:text-base text-slate-900 mb-2">Solutions & Modules</span>
                    <a href="#solutions" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Single Vendor POS & Store</a>
                    <a href="#solutions" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Multi-Branch Outlets</a>
                    <a href="#hardware-store" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors flex items-center gap-1 font-semibold">
                        <span class="material-symbols-outlined text-[15px] text-cta-vibrant-orange">devices</span>
                        POS Hardware & Devices
                    </a>
                    <a href="#solutions" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Native Mobile eCommerce App</a>
                    <a href="#erp" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">SteadFast & Pathao Courier Sync</a>
                    <a href="#erp" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Financial Accounting & Ledgers</a>
                    <a href="{{ route('saas.pricing') }}" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Subscription Pricing</a>
                </div>

                <div class="lg:col-span-2 flex flex-col gap-2">
                    <span class="font-bold text-sm sm:text-base text-slate-900 mb-2">Quick Links</span>
                    <a href="{{ route('login') }}" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px] text-cta-vibrant-orange">lock_open</span>
                        Sign In / Login
                    </a>
                    <a href="{{ route('saas.signup') }}" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Register Shop</a>
                    <a href="#hardware-store" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Hardware Store</a>
                    <a href="{{ route('saas.pricing') }}" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Plans & Pricing</a>
                    <a href="#features" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Features List</a>
                    <a href="#action-tabs" class="text-xs sm:text-sm text-slate-600 hover:text-cta-vibrant-orange transition-colors">Live Demo Screens</a>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <span class="font-bold text-sm sm:text-base text-slate-900 mb-1">Contact Support</span>
                    <div class="text-xs sm:text-sm text-slate-600 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">call</span>
                        <span>{{ $comPhone }}</span>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-600 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">mail</span>
                        <span>{{ $comEmail }}</span>
                    </div>
                    <div class="text-xs sm:text-sm text-slate-600 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">location_on</span>
                        <span>{{ $comAddress }}</span>
                    </div>

                    <div class="mt-2 p-3.5 rounded-xl bg-orange-50/80 border border-orange-200/90">
                        <span class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider block mb-1">Ready to start?</span>
                        <p class="text-xs text-slate-700">Book an instant online onboarding consultation with our team.</p>
                    </div>
                </div>

            </div>

            <div class="pt-6 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                    <a href="#" class="hover:text-cta-vibrant-orange transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-cta-vibrant-orange transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-cta-vibrant-orange transition-colors">Courier Policies</a>
                </div>
                <p class="text-xs text-slate-500">
                    © {{ date('Y') }} {{ $comName }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- ================= HARDWARE QUICK ORDER MODAL (Light Theme) ================= -->
    <div id="hardware-order-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 sm:p-7 shadow-2xl relative text-slate-900 animate-in fade-in zoom-in duration-200">
            <button type="button" onclick="closeHardwareOrderModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-800 cursor-pointer transition-colors" aria-label="Close modal">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>
            
            <div class="flex items-center gap-3.5 mb-5 pb-4 border-b border-slate-200">
                <div class="w-14 h-14 rounded-xl bg-slate-50 p-1.5 flex items-center justify-center shrink-0 border border-slate-200 overflow-hidden">
                    <img id="hw_product_img" src="" alt="Product" class="max-h-full max-w-full object-contain">
                </div>
                <div class="pr-6">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-cta-vibrant-orange block mb-0.5">ক্যাশ অন ডেলিভারি অর্ডার</span>
                    <h3 id="hw_product_name" class="font-bold text-base text-slate-900 leading-tight">Product Name</h3>
                    <div id="hw_product_price" class="text-sm font-extrabold text-cta-vibrant-orange mt-1">৳ 0</div>
                </div>
            </div>

            <div class="space-y-3.5 my-4">
                <!-- Quantity & Price Live Calculation -->
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="text-xs font-semibold text-slate-700 uppercase">অর্ডার পরিমাণ (Quantity)</label>
                    <div class="flex items-center gap-2.5">
                        <button type="button" onclick="changeHwQty(-1)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-800 font-bold flex items-center justify-center cursor-pointer border border-slate-300 shadow-2xs transition-colors">−</button>
                        <input type="number" id="hw_qty" value="1" min="1" onchange="updateHwTotal()" class="w-12 text-center bg-transparent text-slate-900 font-bold text-sm focus:outline-none"/>
                        <button type="button" onclick="changeHwQty(1)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-800 font-bold flex items-center justify-center cursor-pointer border border-slate-300 shadow-2xs transition-colors">+</button>
                    </div>
                </div>

                <div class="text-right text-xs font-bold text-cta-vibrant-orange" id="hw_total_calc">
                    মোট মূল্য: ৳ 0
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">আপনার নাম / দোকানের নাম</label>
                    <input type="text" id="hw_cust_name" placeholder="যেমন: তানভীর হাসান / নিউ ফ্যাশন" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-cta-vibrant-orange text-sm"/>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">মোবাইল / WhatsApp নম্বর <span class="text-red-500">*</span></label>
                    <input type="tel" id="hw_cust_phone" placeholder="যেমন: 017XXXXXXXX" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-cta-vibrant-orange text-sm"/>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">ডেলিভারি ঠিকানা (থানা/জেলা সহ)</label>
                    <input type="text" id="hw_cust_address" placeholder="যেমন: শপ #১২, মিরপুর-১০, ঢাকা" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-cta-vibrant-orange text-sm"/>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">বিশেষ নোট বা নির্দেশনা (ঐচ্ছিক)</label>
                    <input type="text" id="hw_cust_note" placeholder="যেমন: জরুরি ডেলিভারি প্রয়োজন" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-cta-vibrant-orange text-sm"/>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="button" onclick="submitHardwareOrder()" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    <span>WhatsApp এ অর্ডার নিশ্চিত করুন</span>
                </button>
                <button type="button" onclick="closeHardwareOrderModal()" class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 font-bold text-sm text-center transition-all cursor-pointer">
                    বন্ধ করুন
                </button>
            </div>
            
            <p class="text-[11px] text-slate-500 text-center mt-3">
                🛡️ ১ বছরের অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি ও আনপ্যাকিং চেক সাপোর্ট।
            </p>
        </div>
    </div>

    <!-- ================= INTERACTIVE DEMO / CONTACT MODAL (Light Theme) ================= -->
    <div id="demo-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative text-slate-900 animate-in fade-in zoom-in duration-200">
            <button type="button" onclick="closeDemoModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-800 cursor-pointer transition-colors" aria-label="Close modal">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>
            
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-cta-vibrant-orange flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">calendar_today</span>
                </div>
                <div>
                    <h3 class="font-bold text-xl text-slate-900">Book a Live Platform Demo</h3>
                    <p class="text-xs text-slate-600">Get a 1-on-1 walkthrough tailored to your business.</p>
                </div>
            </div>

            <div class="space-y-4 my-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Full Name</label>
                    <input type="text" id="demo_name" placeholder="e.g. Tanvir Ahmed" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-cta-vibrant-orange text-sm"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Phone / WhatsApp Number</label>
                    <input type="tel" id="demo_phone" placeholder="e.g. 017XXXXXXXX" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-cta-vibrant-orange text-sm"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Business Type</label>
                    <select id="demo_type" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:bg-white focus:border-cta-vibrant-orange text-sm">
                        <option value="retail">Single Retail Shop</option>
                        <option value="multibranch">Multi-Branch Outlets</option>
                        <option value="ecommerce">E-Commerce & Online Store</option>
                        <option value="wholesale">Wholesale & Distribution</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="submitDemoLead()" class="w-full py-3 rounded-xl bg-cta-vibrant-orange hover:bg-secondary-container text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                    <span>Submit Request</span>
                </button>
                <a href="{{ route('saas.signup') }}" class="w-full py-3 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-800 font-bold text-sm text-center transition-all flex items-center justify-center">
                    <span>Or Start Free Trial</span>
                </a>
            </div>
            
            <div id="demo-success-msg" class="hidden mt-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs text-center font-medium">
                Thank you! Our solution consultant will call/WhatsApp you within 15 minutes.
            </div>
        </div>
    </div>

    <!-- ================= JAVASCRIPT ================= -->
    <script>
        // Hardware Category Filter
        function filterHardware(category, btn) {
            const cards = document.querySelectorAll('.hw-card');
            const buttons = document.querySelectorAll('.hw-filter-btn');
            
            buttons.forEach(b => {
                b.classList.remove('bg-cta-vibrant-orange', 'text-white');
                b.classList.add('bg-surface-container-lowest', 'text-text-secondary-slate', 'border', 'border-border-subtle');
            });
            
            btn.classList.remove('bg-surface-container-lowest', 'text-text-secondary-slate', 'border', 'border-border-subtle');
            btn.classList.add('bg-cta-vibrant-orange', 'text-white');
            
            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        // Hardware Quick Order Modal State & Actions
        let currentHwPrice = 0;
        let currentHwName = '';

        function openHardwareOrderModal(name, price, image) {
            currentHwName = name;
            currentHwPrice = parseInt(price) || 0;
            
            document.getElementById('hw_product_name').innerText = name;
            document.getElementById('hw_product_price').innerText = '৳ ' + Number(price).toLocaleString('en-US');
            document.getElementById('hw_product_img').src = image;
            document.getElementById('hw_qty').value = 1;
            updateHwTotal();
            
            const modal = document.getElementById('hardware-order-modal');
            modal.classList.remove('hidden');
        }

        function closeHardwareOrderModal() {
            const modal = document.getElementById('hardware-order-modal');
            modal.classList.add('hidden');
        }

        function changeHwQty(delta) {
            const qtyInput = document.getElementById('hw_qty');
            let qty = parseInt(qtyInput.value) || 1;
            qty = Math.max(1, qty + delta);
            qtyInput.value = qty;
            updateHwTotal();
        }

        function updateHwTotal() {
            const qty = parseInt(document.getElementById('hw_qty').value) || 1;
            const total = currentHwPrice * qty;
            document.getElementById('hw_total_calc').innerText = `মোট মূল্য: ৳ ${total.toLocaleString('en-US')}`;
        }

        function submitHardwareOrder() {
            const qty = parseInt(document.getElementById('hw_qty').value) || 1;
            const name = document.getElementById('hw_cust_name').value.trim();
            const phone = document.getElementById('hw_cust_phone').value.trim();
            const address = document.getElementById('hw_cust_address').value.trim();
            const note = document.getElementById('hw_cust_note').value.trim();
            
            if (!phone) {
                alert('অনুগ্রহ করে আপনার মোবাইল / WhatsApp নম্বর দিন।');
                return;
            }
            
            const total = currentHwPrice * qty;
            let message = `*পিওএস হার্ডওয়্যার অর্ডার রিকোয়েস্ট*\n`;
            message += `──────────────────\n`;
            message += `📦 পণ্য: ${currentHwName}\n`;
            message += `🔢 পরিমাণ: ${qty} টি\n`;
            message += `💰 মোট মূল্য: ৳ ${total.toLocaleString('en-US')}\n`;
            message += `──────────────────\n`;
            message += `👤 নাম: ${name || 'গ্রাহক'}\n`;
            message += `📱 ফোন/হোয়াটসঅ্যাপ: ${phone}\n`;
            if (address) message += `📍 ডেলিভারি ঠিকানা: ${address}\n`;
            if (note) message += `📝 নোট: ${note}\n`;
            message += `\nআমি ক্যাশ অন ডেলিভারিতে এই অর্ডারটি নিশ্চিত করতে চাই।`;
            
            window.open(`https://wa.me/8801721551970?text=${encodeURIComponent(message)}`, '_blank');
            closeHardwareOrderModal();
        }

        // Interactive Tab Switcher
        function switchActionTab(tabKey) {
            const tabs = ['admin', 'store', 'mobile'];
            tabs.forEach(t => {
                const btn = document.getElementById('tab-' + t);
                const view = document.getElementById('view-' + t);
                const icon = document.getElementById('icon-' + t);
                
                if (t === tabKey) {
                    btn.classList.remove('border-transparent');
                    btn.classList.add('border-cta-vibrant-orange', 'shadow-md');
                    if (icon) {
                        icon.classList.remove('text-text-secondary-slate');
                        icon.classList.add('text-cta-vibrant-orange');
                    }
                    view.classList.remove('hidden');
                } else {
                    btn.classList.remove('border-cta-vibrant-orange', 'shadow-md');
                    btn.classList.add('border-transparent');
                    if (icon) {
                        icon.classList.remove('text-cta-vibrant-orange');
                        icon.classList.add('text-text-secondary-slate');
                    }
                    view.classList.add('hidden');
                }
            });
        }

        // Mobile Menu Drawer Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        }

        // Demo Modal Handlers
        function openDemoModal() {
            const modal = document.getElementById('demo-modal');
            modal.classList.remove('hidden');
        }

        function closeDemoModal() {
            const modal = document.getElementById('demo-modal');
            modal.classList.add('hidden');
        }

        function submitDemoLead() {
            const name = document.getElementById('demo_name').value.trim();
            const phone = document.getElementById('demo_phone').value.trim();
            const type = document.getElementById('demo_type').value;
            
            if (!phone) {
                alert('Please provide your Phone / WhatsApp number so our team can reach you.');
                return;
            }

            const successMsg = document.getElementById('demo-success-msg');
            successMsg.classList.remove('hidden');

            // Quick WhatsApp link trigger
            setTimeout(() => {
                const text = encodeURIComponent(`Hi {{ $comName }}, I am ${name || 'Merchant'} (${phone}). I would like a live demo for my ${type} business.`);
                window.open(`https://wa.me/8801721551970?text=${text}`, '_blank');
            }, 1000);
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            const demoModal = document.getElementById('demo-modal');
            const hwModal = document.getElementById('hardware-order-modal');
            if (e.target === demoModal) {
                closeDemoModal();
            }
            if (e.target === hwModal) {
                closeHardwareOrderModal();
            }
        });
    </script>
</body>
</html>
