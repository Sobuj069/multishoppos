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
    <title>{{ $comName }} — Enterprise eCommerce & Cloud POS Platform</title>
    <meta name="description" content="Build and scale your eCommerce business with {{ $comName }}. Single-vendor, multi-vendor marketplace, POS, courier & payment integration." />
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
        ::-webkit-scrollbar-track { background: #070826; }
        ::-webkit-scrollbar-thumb { background: #1f235a; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ff6a00; }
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

    <!-- ================= STICKY HEADER ================= -->
    <header class="fixed top-0 left-0 w-full z-50 bg-surface-dark-elevated/90 backdrop-blur-xl border-b border-white/5 shadow-[0_4px_24px_rgba(7,8,38,0.35)] transition-all">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-20">
            
            <!-- Brand Logo & Single-Line Name -->
            <div class="flex items-center gap-4 lg:gap-6 shrink-0">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 transition-all hover:opacity-95 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/10 border border-orange-500/30 flex items-center justify-center p-1.5 shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ $systemIcon }}" alt="{{ $comName }}" class="w-full h-full object-contain"/>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline-sm text-base md:text-lg font-extrabold text-white tracking-tight leading-tight whitespace-nowrap">{{ $comName }}</span>
                        <span class="text-[10px] font-bold text-cta-vibrant-orange uppercase tracking-wider leading-none">Cloud POS &amp; ERP</span>
                    </div>
                </a>

                <!-- Desktop Nav Menu -->
                <nav class="hidden lg:flex items-center gap-1 ml-2">
                    <a href="#home" class="px-3 py-2 rounded-lg bg-surface-dark text-cta-vibrant-orange font-semibold text-sm transition-colors">
                        {{ __('Home') }}
                    </a>
                    
                    <!-- Solutions Dropdown -->
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-1 px-3 py-2 rounded-lg text-inverse-on-surface hover:text-white font-semibold text-sm transition-colors cursor-pointer">
                            {{ __('Solutions') }}
                            <span class="material-symbols-outlined text-[18px]">expand_more</span>
                        </button>
                        <div class="absolute left-0 top-full pt-2 hidden group-hover:block w-60 z-50">
                            <div class="p-2 bg-surface-dark-elevated rounded-xl shadow-[0_12px_32px_rgba(7,8,38,0.55)] border border-white/10 backdrop-blur-2xl flex flex-col space-y-1">
                                <a href="#solutions" class="px-3.5 py-2.5 rounded-lg text-sm text-inverse-on-surface hover:bg-surface-dark hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">store</span>
                                    {{ __('Single Vendor Store') }}
                                </a>
                                <a href="#solutions" class="px-3.5 py-2.5 rounded-lg text-sm text-inverse-on-surface hover:bg-surface-dark hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">hub</span>
                                    {{ __('Multi Vendor Marketplace') }}
                                </a>
                                <a href="#solutions" class="px-3.5 py-2.5 rounded-lg text-sm text-inverse-on-surface hover:bg-surface-dark hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">phone_iphone</span>
                                    {{ __('Mobile eCommerce Apps') }}
                                </a>
                                <a href="#erp" class="px-3.5 py-2.5 rounded-lg text-sm text-inverse-on-surface hover:bg-surface-dark hover:text-cta-vibrant-orange transition-colors flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">sync_alt</span>
                                    {{ __('ERP & Courier Integration') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="#features" class="px-3 py-2 rounded-lg text-inverse-on-surface hover:text-white font-semibold text-sm transition-colors">
                        {{ __('Features') }}
                    </a>
                    
                    <a href="{{ route('saas.pricing') }}" class="px-3 py-2 rounded-lg text-inverse-on-surface hover:text-white font-semibold text-sm transition-colors">
                        {{ __('Pricing') }}
                    </a>

                    <a href="#action-tabs" class="px-3 py-2 rounded-lg text-inverse-on-surface hover:text-white font-semibold text-sm transition-colors">
                        {{ __('Demo') }}
                    </a>

                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg text-inverse-on-surface hover:text-white font-semibold text-sm transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-cta-vibrant-orange">lock_open</span>
                        {{ __('Login') }}
                    </a>

                    <a href="#contact" class="px-3 py-2 rounded-lg text-inverse-on-surface hover:text-white font-semibold text-sm transition-colors">
                        {{ __('Contact') }}
                    </a>
                </nav>
            </div>

            <!-- Action Buttons: Login Always Visible & Highlighted -->
            <div class="flex items-center gap-2.5 shrink-0">
                
                <!-- Dedicated Login Button -->
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-3.5 sm:px-4 py-2 font-bold text-xs sm:text-sm text-white bg-surface-dark hover:bg-surface-dark-elevated border border-white/20 hover:border-cta-vibrant-orange rounded-lg shadow-sm transition-all hover:text-cta-vibrant-orange group" title="Sign In to POS & Dashboard">
                    <span class="material-symbols-outlined text-[18px] mr-1.5 text-cta-vibrant-orange group-hover:rotate-12 transition-transform">login</span>
                    {{ __('Login') }}
                </a>

                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-3.5 sm:px-4 py-2 font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:brightness-110 rounded-lg shadow-sm transition-all" title="Go to Dashboard">
                        <span class="material-symbols-outlined text-[18px] mr-1.5 text-white">dashboard</span>
                        {{ __('Dashboard') }}
                    </a>
                @endauth

                <button type="button" onclick="openDemoModal()" class="hidden xl:inline-flex items-center justify-center px-4 py-2 font-bold text-sm text-white bg-surface-dark hover:bg-surface-dark-elevated border border-white/10 rounded-lg shadow-sm transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[18px] mr-1.5 text-cta-vibrant-orange">play_circle</span>
                    {{ __('Book a demo') }}
                </button>

                <a href="{{ route('saas.signup') }}" class="inline-flex items-center justify-center px-3.5 sm:px-5 py-2 font-bold text-xs sm:text-sm text-white bg-cta-vibrant-orange hover:bg-secondary-container shadow-[0_4px_16px_rgba(254,107,37,0.35)] hover:shadow-[0_6px_20px_rgba(254,107,37,0.45)] rounded-lg transition-all transform hover:-translate-y-0.5 whitespace-nowrap">
                    {{ __('Get Started') }}
                    <span class="material-symbols-outlined text-[18px] ml-1">arrow_forward</span>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button type="button" onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg text-white hover:bg-surface-dark transition-colors" aria-label="Toggle Menu">
                    <span class="material-symbols-outlined text-[26px]">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden bg-surface-dark-elevated border-t border-white/10 px-4 py-4 space-y-2">
            <a href="#home" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg bg-surface-dark text-cta-vibrant-orange font-semibold text-sm">{{ __('Home') }}</a>
            <a href="#solutions" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-white/90 hover:bg-surface-dark text-sm font-semibold">{{ __('Solutions') }}</a>
            <a href="#features" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-white/90 hover:bg-surface-dark text-sm font-semibold">{{ __('Features') }}</a>
            <a href="{{ route('saas.pricing') }}" class="block px-3 py-2 rounded-lg text-white/90 hover:bg-surface-dark text-sm font-semibold">{{ __('Pricing') }}</a>
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-white font-bold text-sm bg-surface-dark/70 border border-white/10 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">login</span>
                {{ __('Login / Sign In') }}
            </a>
            <a href="#demo" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-white/90 hover:bg-surface-dark text-sm font-semibold">{{ __('Interactive Demo') }}</a>
            <a href="#contact" onclick="toggleMobileMenu()" class="block px-3 py-2 rounded-lg text-white/90 hover:bg-surface-dark text-sm font-semibold">{{ __('Contact Us') }}</a>
            <div class="pt-2 border-t border-white/10 flex flex-col gap-2">
                <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-lg bg-surface-dark hover:bg-surface-dark/80 border border-white/20 text-white font-bold text-sm flex items-center justify-center gap-1.5">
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

            <!-- ================= 1. HERO SECTION ================= -->
            <section class="relative w-full bg-surface-dark overflow-hidden text-on-primary">
                <!-- Ambient glowing backgrounds -->
                <div class="absolute -top-40 -left-40 w-[600px] h-[600px] rounded-full bg-surface-dark-elevated blur-[140px] opacity-70 pointer-events-none"></div>
                <div class="absolute top-1/4 right-0 w-[500px] h-[500px] rounded-full bg-secondary/20 blur-[130px] opacity-50 pointer-events-none"></div>

                <div class="relative max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8 pt-16 md:pt-24 pb-20 md:pb-28 flex flex-col items-center text-center">
                    
                    <!-- Enterprise badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-surface-dark-elevated border border-white/10 text-cta-vibrant-orange font-semibold text-xs md:text-sm mb-6 shadow-md">
                        <span class="w-2 h-2 rounded-full bg-cta-vibrant-orange animate-pulse"></span>
                        <span>150+ Enterprise-ready eCommerce & POS Features</span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="font-display-hero text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white max-w-4xl tracking-tight leading-[1.15] mb-6">
                        Build &amp; Scale Your eCommerce with <span class="text-transparent bg-clip-text bg-gradient-to-r from-cta-vibrant-orange via-secondary-container to-secondary-fixed">{{ $comName }}</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-base sm:text-lg lg:text-xl text-surface-container-high max-w-2xl mx-auto mb-8 leading-relaxed">
                        {{ $comName }} makes it simple to launch and scale your eCommerce business from a single-vendor retail shop to a robust enterprise-grade multi-branch marketplace.
                    </p>

                    <!-- CTA Row -->
                    <div class="flex flex-wrap items-center justify-center gap-4 mb-12">
                        <a href="{{ route('saas.signup') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-base text-white bg-cta-vibrant-orange hover:bg-secondary-container rounded-xl shadow-[0_4px_24px_rgba(254,107,37,0.45)] transition-all transform hover:-translate-y-0.5">
                            {{ __('Get Started Free') }}
                            <span class="material-symbols-outlined ml-2 text-[20px]">arrow_forward</span>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-base text-white bg-surface-dark-elevated hover:bg-surface-dark border border-white/20 rounded-xl transition-all shadow-md">
                            <span class="material-symbols-outlined mr-2 text-cta-vibrant-orange text-[22px]">login</span>
                            {{ __('Merchant Login') }}
                        </a>
                    </div>

                    <!-- Floating Stat Callouts -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 max-w-xl w-full mx-auto mb-12 text-left">
                        <div class="p-4 rounded-xl bg-surface-dark-elevated/70 border border-white/5 backdrop-blur-md">
                            <div class="text-2xl sm:text-3xl font-extrabold text-cta-vibrant-orange">150+</div>
                            <div class="text-xs sm:text-sm text-surface-variant font-medium mt-0.5">Built-in Features</div>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-dark-elevated/70 border border-white/5 backdrop-blur-md">
                            <div class="text-2xl sm:text-3xl font-extrabold text-white">99.9%</div>
                            <div class="text-xs sm:text-sm text-surface-variant font-medium mt-0.5">System Uptime</div>
                        </div>
                        <div class="col-span-2 sm:col-span-1 p-4 rounded-xl bg-surface-dark-elevated/70 border border-white/5 backdrop-blur-md">
                            <div class="text-2xl sm:text-3xl font-extrabold text-secondary-container">10x</div>
                            <div class="text-xs sm:text-sm text-surface-variant font-medium mt-0.5">Faster Go-to-Market</div>
                        </div>
                    </div>

                    <!-- Hero Video / Dashboard Display Card -->
                    <div class="relative w-full max-w-5xl rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.6)] bg-surface-dark-elevated border border-white/10 group cursor-pointer" onclick="openDemoModal()">
                        <img alt="{{ $comName }} High Velocity Operations Dashboard" class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-[1.01]" src="https://lh3.googleusercontent.com/aida/AEtjO1VuR4D_UJZqdmzkE9Zgy-0b0xmd7CKAOlNFkQB6GX-IxnFk5DvR3RahyB7iKs7j9f4z6B5a8-33YDnjVq-1aAbhff6J6M-GLiSjNYGE-75WloQhBTfADeQrkw8d8emk6QMtPcn0-meoTjWH7f_B797JNWnze2ZketbWXLE8gLuac1_Sbdql8gjYd0tX8MchKswDECJzokVxh_2B108lBQwC6VHczxgiu7W41hrkJyJ1hSKfc21IuERdnnM"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-surface-dark/90 via-surface-dark/20 to-transparent flex items-center justify-center">
                            <div class="w-16 sm:w-20 h-16 sm:h-20 rounded-full bg-cta-vibrant-orange text-white flex items-center justify-center shadow-[0_0_35px_rgba(255,106,0,0.7)] group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-[32px] sm:text-[36px] material-symbols-fill">play_arrow</span>
                            </div>
                        </div>
                        <div class="absolute bottom-4 left-6 right-6 hidden md:flex items-center justify-between pointer-events-none">
                            <div class="px-3.5 py-1.5 rounded-lg bg-surface-dark/90 backdrop-blur-md text-white font-medium text-xs">
                                Interactive Platform Walkthrough • Real-time Demo
                            </div>
                            <div class="px-3.5 py-1.5 rounded-lg bg-surface-dark/90 backdrop-blur-md text-cta-vibrant-orange font-semibold text-xs flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-cta-vibrant-orange animate-ping"></span> Live Cloud POS & Store Feed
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
                                    <img alt="Perfect Dashboard Interface" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1WfRlmUIbm-NxUhIugKwbMziPvL02Dnva1WQ9qgFQjOlnpKO707RKnAzoAaFdz0wFEzMsOdPTOZFuBgO64ogqkICKPyz1P4apIrwimnglMeyKQcc1sF7jLSbbxSjVkdP9qVXC0Uobb0B-cHSWqWE9fE82OqbTw7NS6lLq4YHjjGl8AIVLueYW4q33HF5KYrQR9f6gX7xWIKHkM_HZzLHiUPazmsWscuh-12eqeXQ6DTDx6DK0dFLdfm5ew"/>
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
                                    <img alt="Customizable Frontend Builder" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1UZk-mH51JD5npZME-AZ4HDDvjGhG9ioq67htDJpu5m3yey8vwsNpv8C23BgWdWE5JdFDI6Sq785f8e2gVQ5VOxvXOJmC7hY8VphTtBD-Pbbjckb5fJY2SLC4uOtbtGWhyrYxAXER2zSjZVYlRdjsywDANw96RJqohrLkVn8hSXOw5eCC-Wvozs25QEvUttXi5AP07knggwSeLFsagjGVsNNtEzzHO1kFhG6IMcuYoTBPwZFJ9vvEg8JIw"/>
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
                                    <img alt="Product Catalog Management" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1Vq1NgkuLAPkdtyCgVUURsIyclQ0d7xRmPNHjG_a8WN8kaMDppo4oAJALsgagqOk8GlvJaGAoK1GYSRghT821vC2Upm7HwzJ5XODaOUKz2l_wnA7JUYsjl1NGiey3pAZbbJ3o1jDv7crcW8sTMeM49ShYNceI_GJW7ZNxn_6z99AFpICUDD0NLCPfKj0rYhT5HW2af0derYn6gj0n8lBu0TomFLF4_HadwL9KdphuO8uDNCxy6OJAujnw"/>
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
                                    <img alt="Order Management Flow" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1Xc925JlX911mnOKrpNNLrdOzsEh84io1XYXPODL-QmqCzLKdSzh-ucnxHOlA7ffVePU1LmEqELTz6Clw1w61kmNYtduEmqKMrGzduMhSxZnA6FVfKOoysP7c-EPo66uAsf568CI1FiVFwtaAazpWuuAM8DLO9XBtiSrzGBv0UR5ywjamItO9z8rHmk5r4AuivG9St_vL1F6vhkL9AXAivfYyQty_Od8rXpRQa5wxQA95-xPQprrBvbVI0"/>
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
                                    <img alt="Integrated Payment Gateways" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1Wb64dqnUctE795WqhBsfuKYU0nCEFJYuM6CEoMrpvxaxLTBISDm0ZXEBkA5X923PRqxcvmfK7dJH9YGxZ-3v5bvv0nm0R4nLDLrxsi_HZ2gH-0TWaGN6J_EU0-cqPbzmbS--LymYBYOUWUhn3O7k7uDivfcqqBjjyQGF9i0sj24Cyr6kIO2DUio7EzSxQGHESNgkWQY2VeUmxpjVQpguuw128etpVBSq2izFtj9d9ukDXLF9vistsznLA"/>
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
                                    <img alt="Fast OTP Authentication" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1V0mUFQoUlaZz6dpo-SrW8Kl0WH1K84IRRxBBMg5vGx2FfhZgAp-kvccHMZvewnQQcxS1QbggxHMOgBpTfMPu3eaab0e7VMi9Piht6tiEPbDTUHL5NLylT11_7ywpQ0YIlp1s-58nppdsy2wHidVN0LfHT_6Xs2ST9pEC5-7gHBEQMFWua7TMhn_J_D2GUUSHmLM8FXeWyBWrp_i-zGpzHotB7JIlnEVQg68akivQidW0O_H6AZmahrxT0"/>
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
                                    <img alt="Support Ticket Resolution Center" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1XqMaQ_TfWikKtp83CHGrNG-DWcmWDbmL6gxvjL2dQvKxzEWclno4a2_a1Vpd3aFOIGKdKy-SgbB17n4aw91TdxP2fffz5PB6IBnV8ptECfjChTnoAaFY23OFwgvNKeLqSJzJ_J648LZOqGNcvRyBntx_s1I-BG2kcBRfKPuUyrnSM5DjiJKZ3uLMnLe79z8ZdDOMtuiELUXRG8n7rOzWcx3ds2kbt03MyqdTk_DpP9ZiEqH_IEOU2bafo"/>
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
                                    <img alt="Customer Analytics & Profile Hub" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1XHDNIUhfajTjhLW1uCnGbdxdQMMaTpOuyLfkx7PnBR6ueAW_PvBZBKicf53wV7AtFpf0Ynvj0WN-7pwxva8qKHO-WFa5HTa8aO3m2GbeNq35-3cAxouod36YLKgG1NYhqvCS5uqQf-FRyasuF94LdO_lNqBREidijBOIDi8zRqhXjYetqxMD_eZrs_DpS6XC6FbwP0ChtNV8uCiCHRZlF2dUYR-nGPMNv8HMjUcLa4xJsQyWmaclzYOsM"/>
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
                                    <img alt="Delivery Courier Dispatching" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://lh3.googleusercontent.com/aida/AEtjO1V0KnWB4TrVW2ymyTjaHWZL8o3qJOQn-kuJM1HnDFihRCpbSPr_a72lB1D0alIeCprNSZuyaOpt4eeX8OYTyjUOXl0jVEsv6BRUxaVCoGaVpL4BFT7VTlVbmdYk-51YA6fELrIh5nPzwbXt3Wd4dPlRQkYXg4VMfkaZLy4QY_gRKvsfJQ7nlR3qjgnwGTViB4XO8vtb3n_637yertA8URYS8tQw-tyLNbYK5AlfFQNtUpLVLmGSyUAg4W8"/>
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
                                <img alt="{{ $comName }} ecosystem mockup" class="w-full h-auto rounded-xl object-cover" src="https://lh3.googleusercontent.com/aida/AEtjO1VgomnxYWOsdgYswK_HB0yUwhj2O2UQG2ikUcob1O1ya2xkS8QNcNEJuFXv63VK4UVX5osl_XLJYJKmbzSa_YCN0q7_FfhROc34KmQjJu0Am6zs7W12qve8dt0NRdG--XVfJYENlNReUVdTwrc0I-8G2TCoZhXI0D5PNz7Jz29C7Egy11fNaz1FkqlTig9w_3z7TS67eodtnnkjhfDsacH9WygIthZwX_x4qMCMGdvJGrvZPf6IwSa_gWg"/>
                            </div>
                            
                            <!-- Quick stats overlay -->
                            <div class="absolute -bottom-6 -right-2 sm:-right-4 hidden sm:flex items-center gap-4 p-4 rounded-xl bg-surface-dark-elevated text-white shadow-2xl border border-white/10">
                                <div class="w-12 h-12 rounded-lg bg-cta-vibrant-orange/20 flex items-center justify-center text-cta-vibrant-orange">
                                    <span class="material-symbols-outlined text-[28px] material-symbols-fill">verified</span>
                                </div>
                                <div>
                                    <div class="font-bold text-base sm:text-lg">Bangladeshi #1</div>
                                    <div class="text-xs text-surface-variant">Cloud POS & eCommerce Engine</div>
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
                        
                        <!-- Solution 1: Single Vendor -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group border border-border-subtle/60">
                            <div>
                                <div class="h-44 flex items-center justify-center bg-surface-container-low rounded-xl mb-4 p-3">
                                    <img alt="Single Vendor Solution" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="https://lh3.googleusercontent.com/aida/AEtjO1XArb-izBkUl8f8t2UNv2sw_bA9NQi2IunoXjJNczTA-Uodf1KGshKtVDlLRXEP9Sh2opCUDhibiolJ5u9xWeIKJgF5o05EgROYCqZyyzv8yhL9jDz3eaji1FpTdzT598VD8s_I0iWDU1k_nO6izDeudF5DKp-EbGeBZ_XtgSn4dmcLdW7KvlsdQwUDT63G0ClFer9HC_KatO2eYMge0-uo_zdgarh7h4IhHwts96vCnIt-p65GoO9QEQ"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Single Vendor Retail</h3>
                                <p class="text-xs sm:text-sm text-text-secondary-slate leading-relaxed">Perfect for retail brands selling products through their physical shops and online storefront directly.</p>
                            </div>
                            <a class="pt-4 inline-flex items-center text-cta-vibrant-orange font-bold text-sm group-hover:underline" href="{{ route('saas.signup') }}">
                                Get Started
                                <span class="material-symbols-outlined text-[16px] ml-1">north_east</span>
                            </a>
                        </div>

                        <!-- Solution 2: Multi-Vendor -->
                        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group border border-border-subtle/60">
                            <div>
                                <div class="h-44 flex items-center justify-center bg-surface-container-low rounded-xl mb-4 p-3">
                                    <img alt="Multi-Vendor Marketplace" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="https://lh3.googleusercontent.com/aida/AEtjO1Xva-gSTL_WN3NAWrZrQNP9cxsH14z0oCNRYrA-cwvbS_YW_4I6mNOuULsRZuiJYlO4mnUsq5h08OoLnBVujRYVYpuDsbK1e3pdzargZ9dIADc2GXFMt1wlFGsjvDMp2V4dXxgPZ1DYQd8iSP6CBcOFEZ7PCrhtwnW2jpNMJICYs6UweYiimZLdkL3EAv8wb6f6FqYdHuw-mYjCu6M2PDLwmKQXr-c7IP_9T2FLZEMMpm70RUOzsT_Wg20"/>
                                </div>
                                <h3 class="font-headline-sm text-lg font-bold text-on-surface mb-1.5">Multi-Vendor Marketplace</h3>
                                <p class="text-xs sm:text-sm text-text-secondary-slate leading-relaxed">Build a full-fledged enterprise online marketplace with individual vendor portals, commission splits, and payouts.</p>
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
                                    <img alt="Mobile eCommerce Apps" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="https://lh3.googleusercontent.com/aida/AEtjO1UD-KoYnx56LIFF9NgFVFCn2fKtM0hPFBIYF-ArP-KiUpndldXdRQMpUPcbARbnW1kdLsRnZE4VYX6MLvPn3fKGC5pa5czlUbZ--CV1gLydJfTzrXzXlTJ_RS7QDbYPlnCNq36A28U1l9n60XO7Fjfge-MTgYaqOjSTvXHi3MlH8JxHxxanRgLBdKIKJnpZ1CrgtUJFdRhqDQst1IVeRmjmyWMISxBUqVg5Pth-661VGjIfc3Om9-QOsw"/>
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
                                    <img alt="Custom Engineered eCommerce" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform" src="https://lh3.googleusercontent.com/aida/AEtjO1Wb-JpinpQfmThQdoDAoxIqZ9XLrIsdK-B9jZSXEs14VzTXEF91DlEXNR2vWux7gpkr5LJ0f5Cuf6P7UaDWU_ppHj_ip90St-LXNkf4xQRb35C5Msx7ct9DQp9-kbtcsQ5sV9RBMGj2ptEy1PZdCF90Sk0UYLFUaOysI3qj492xzeeXCyAVnYvItWL-6lVPNNTDiOcgBr5SHZP0mrFi1y5MdNDRT7EZbXLiYIplD-KhtFF2NIB-HFk06TQ"/>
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


            <!-- ================= 5. TECHNOLOGY STACK & INTEGRATIONS ================= -->
            <section class="w-full bg-surface-dark py-16 md:py-24 text-on-primary relative overflow-hidden" id="integrations">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    
                    <div class="text-center mb-12">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-surface-dark-elevated text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2 border border-white/10">
                            Connected Ecosystem
                        </span>
                        <h2 class="font-headline-xl text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
                            Technology Stack &amp; Local Integrations
                        </h2>
                    </div>

                    <!-- Integrated Apps Ecosystem Hub -->
                    <div class="bg-surface-dark-elevated/80 border border-white/10 rounded-3xl p-6 sm:p-10 shadow-2xl mb-12">
                        <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span> bKash Gateway
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span> Nagad
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-400"></span> SSLCommerz
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span> Stripe Card
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span> SteadFast Courier
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Pathao Logistics
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> RedX Courier
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-cta-vibrant-orange flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-cta-vibrant-orange"></span> Biznify ERP
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Laravel 10
                            </div>
                            <div class="px-4 py-2.5 bg-surface-dark border border-white/10 rounded-xl font-bold text-sm text-white flex items-center gap-2 shadow-md">
                                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span> Flutter App
                            </div>
                        </div>
                    </div>

                    <!-- Mobile App Highlight Showcase -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center bg-surface-dark-elevated border border-white/10 rounded-3xl p-6 sm:p-10">
                        <div class="lg:col-span-6 flex flex-col items-start">
                            <span class="text-cta-vibrant-orange font-bold text-xs uppercase tracking-wider mb-2">
                                Omnichannel Ready
                            </span>
                            <h3 class="font-headline-xl text-2xl sm:text-4xl font-extrabold text-white mb-4">
                                Sell Anywhere with Your Mobile App
                            </h3>
                            
                            <ul class="space-y-3.5 mb-8">
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-cta-vibrant-orange/20 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">sync</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-surface-variant font-medium">Real-time product catalog and order sync with your physical store</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-cta-vibrant-orange/20 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">devices</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-surface-variant font-medium">Blazing fast native checkout interface for customers & cashiers</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-cta-vibrant-orange/20 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">notifications_active</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-surface-variant font-medium">Instant push notifications for discounts, promotions & flash sales</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-cta-vibrant-orange/20 text-cta-vibrant-orange flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[16px]">phone_iphone</span>
                                    </span>
                                    <span class="text-sm sm:text-base text-surface-variant font-medium">Fully compatible with Android &amp; Apple iOS platforms</span>
                                </li>
                            </ul>

                            <div class="flex flex-wrap items-center gap-4">
                                <div class="px-4 py-2.5 rounded-xl bg-surface-dark border border-white/10 flex items-center gap-3 shadow-md">
                                    <span class="material-symbols-outlined text-secondary-container text-[24px]">android</span>
                                    <div>
                                        <div class="text-[10px] text-surface-variant uppercase font-medium">Available on</div>
                                        <div class="text-xs sm:text-sm text-white font-bold">Google Play Store</div>
                                    </div>
                                </div>
                                <div class="px-4 py-2.5 rounded-xl bg-surface-dark border border-white/10 flex items-center gap-3 shadow-md">
                                    <span class="material-symbols-outlined text-surface-variant text-[24px]">terminal</span>
                                    <div>
                                        <div class="text-[10px] text-surface-variant uppercase font-medium">Download on</div>
                                        <div class="text-xs sm:text-sm text-white font-bold">Apple App Store</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-6 flex justify-center mt-6 lg:mt-0">
                            <div class="max-w-md w-full">
                                <img alt="Mobile app preview interface" class="w-full h-auto drop-shadow-2xl rounded-2xl border border-white/5" src="https://lh3.googleusercontent.com/aida/AEtjO1XW74KVcO43x_GXrsxMHzhFNkjG-A2hbU-kvQ0GUGWsOdjmnpk9ENtDyLNAc6xTP3pm4HSBsMdrP_BrWGV6byM3F-qIZA5KjpUfmksTC_lkzgW00GrxQsqHM4qFC2xZUvIo9m_kvbeKzY430NfRqsJaplT_Iy0s1fpKE6ZAKMa_BqdLO55guxN2mHg3A4pw4ndBzYb0zBNJa5UgBiH8U2kcRydapczz4XeLdeM109ae7I3pDEB-PyimiQ"/>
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
                                <img alt="Biznify ERP Integration Interface" class="w-full h-auto rounded-xl object-cover" src="https://lh3.googleusercontent.com/aida/AEtjO1XGRIJSStTm50PQWAiWE3ZkPZO6vKEbmrYr6aLlyt4dImFgxFxh3kHPyVEBgC_8fhWDLOQhQahCoI_bWFN0w2-3sQrSMNCnrbtjuV99uDKxodDG_4s_f6TR8YwHyK4vFbSXe3cv_AyCxOcC2qjFre2OjhaHlUIKojugtX4EPo2gCr4lp8nF6sEb9secC8BP9cqnC2ew7ESy51gU8uAfu0_bjE9SaytRccmHd1qOucclr2L8nQtzBnMDaOc"/>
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

                </div>
            </section>


            <!-- ================= 8. TESTIMONIALS ================= -->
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
                            <img alt="{{ $comName }} Admin Panel UI" class="w-full h-auto rounded-2xl object-cover" src="https://lh3.googleusercontent.com/aida/AEtjO1WL3W1mvLb45UMop8s4n0gO2o0bp02GdYHzu1BdQUO70Sbs0KidgSsi8ECdgjbE9_rSIgTwrte5dkrYQkARPBMjpvsBAD83xVkjG4mMh2Cat86FGPFTgnHNyNJt8p7RKRafPDMqYrfbcmalqc7eTM41JD6YS-K_Udm3JN9kU7oB0aI7ZRp6F-r6GJsaMUc_8rjIfRQGkBB3iEzOl63dQaTpRnDTg3mfd0pO2xS-xVlWtULPgGJyLv6pcfo"/>
                        </div>
                        <div class="hidden w-full transition-all duration-300" id="view-store">
                            <img alt="{{ $comName }} Storefront Templates" class="w-full h-auto rounded-2xl object-cover" src="https://lh3.googleusercontent.com/aida/AEtjO1UZk-mH51JD5npZME-AZ4HDDvjGhG9ioq67htDJpu5m3yey8vwsNpv8C23BgWdWE5JdFDI6Sq785f8e2gVQ5VOxvXOJmC7hY8VphTtBD-Pbbjckb5fJY2SLC4uOtbtGWhyrYxAXER2zSjZVYlRdjsywDANw96RJqohrLkVn8hSXOw5eCC-Wvozs25QEvUttXi5AP07knggwSeLFsagjGVsNNtEzzHO1kFhG6IMcuYoTBPwZFJ9vvEg8JIw"/>
                        </div>
                        <div class="hidden w-full transition-all duration-300" id="view-mobile">
                            <img alt="{{ $comName }} Native Mobile App Screens" class="w-full h-auto rounded-2xl object-cover" src="https://lh3.googleusercontent.com/aida/AEtjO1WigVLEhcYCqZTqWWmUSntmb1vbzGuZS0V-Vaou6EQsM0eTYMvn4Y_8V7f53PPfrNfKJj7GXfWahV5fADj4XACi64_E4HvkT8z921aLwOekE-D0TiHRdJaCcXhmJvUs3u1ZbWqCA_tfQXQRzuXQCjBj4yNXNOOCmZUiM66c3yM4e-3Uw7zwIP0nxeEUmgb05WW5oh9GgrqN_3xzsGRN_G_rfzMrpZsxHbvmC817ccLPyoAFFBXsPBT-DA"/>
                        </div>
                    </div>

                </div>
            </section>


            <!-- ================= 10. FINAL CONVERSION CTA BANNER ================= -->
            <section class="w-full bg-surface-dark py-16 md:py-24 relative overflow-hidden" id="demo">
                <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="bg-gradient-to-r from-surface-dark-elevated via-surface-dark to-surface-dark-elevated border border-white/10 rounded-3xl p-6 sm:p-12 shadow-2xl overflow-hidden relative">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                            
                            <div class="lg:col-span-7 text-left">
                                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container/20 text-cta-vibrant-orange font-bold text-xs mb-4 border border-cta-vibrant-orange/30">
                                    <span class="w-2 h-2 rounded-full bg-cta-vibrant-orange animate-ping"></span>
                                    Start your journey today
                                </div>
                                <h2 class="font-display-hero text-2xl sm:text-4xl md:text-5xl font-extrabold leading-tight text-white mb-4">
                                    Ready to Scale Your Retail Business with {{ $comName }}?
                                </h2>
                                <p class="text-sm sm:text-base md:text-lg text-surface-variant mb-8 max-w-xl leading-relaxed">
                                    Get a free consultation and see how {{ $comName }} simplifies your retail counters, billing, couriers, and finances.
                                </p>
                                
                                <div class="flex flex-wrap items-center gap-4">
                                    <a href="{{ route('saas.signup') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-sm sm:text-base text-white bg-cta-vibrant-orange hover:bg-secondary-container rounded-xl shadow-[0_4px_24px_rgba(254,107,37,0.45)] transition-all transform hover:-translate-y-0.5">
                                        {{ __('Start 14-Day Free Trial') }}
                                        <span class="material-symbols-outlined ml-2 text-[20px]">rocket_launch</span>
                                    </a>
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3.5 font-bold text-sm sm:text-base text-white bg-surface-dark hover:bg-surface-dark-elevated border border-white/20 rounded-xl shadow-md transition-all">
                                        <span class="material-symbols-outlined mr-2 text-cta-vibrant-orange text-[20px]">login</span>
                                        {{ __('Sign In to POS') }}
                                    </a>
                                </div>
                            </div>

                            <div class="lg:col-span-5 flex justify-center mt-6 lg:mt-0">
                                <div class="relative w-full max-w-md">
                                    <img alt="{{ $comName }} ready to launch shopping illustration" class="w-full h-auto drop-shadow-2xl" src="https://lh3.googleusercontent.com/aida/AEtjO1VoQuf0J5uwA70AwS6WsPgqrmVCt3jNb5jFIJh3OL2SR4DG3eE-g8OgVsiUCnVl1cTWT_MG6qp1AqAgGrDY73heBWK09p1bLnWuYh696kAeaaU6UTUndotVgH5OYal8O7OQMY8Y4qUXb8x0g4V7OQM-CNaN8xtJbnHBwBseixFjRfLZzvZl9ZvAS_wQCoQSle6M_WCWzzDSo6jqVR-Cywjkwuaa-rRqh12bz_HLypN22yDuwa-hT_Y9nxs"/>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="w-full bg-surface-dark text-inverse-on-surface border-t border-white/5" id="contact">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-12 mb-12">
                
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500/20 to-amber-500/10 border border-orange-500/30 flex items-center justify-center p-1.5 shadow-sm shrink-0">
                            <img src="{{ $systemIcon }}" alt="{{ $comName }}" class="w-full h-full object-contain"/>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-headline-sm text-base sm:text-lg font-extrabold text-white tracking-tight leading-tight whitespace-nowrap">{{ $comName }}</span>
                            <span class="text-[10px] font-bold text-cta-vibrant-orange uppercase tracking-wider leading-none">Cloud POS &amp; ERP</span>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-surface-variant max-w-sm leading-relaxed">
                        {{ $comName }} is an enterprise-grade cloud POS & commerce engine powering retail shops, multi-branch inventory, couriers, and accounting across Bangladesh.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook" class="w-9 h-9 rounded-lg bg-surface-dark-elevated border border-white/10 flex items-center justify-center text-inverse-on-surface hover:text-cta-vibrant-orange hover:bg-surface-dark transition-colors">
                            <span class="material-symbols-outlined text-[18px]">public</span>
                        </a>
                        <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn" class="w-9 h-9 rounded-lg bg-surface-dark-elevated border border-white/10 flex items-center justify-center text-inverse-on-surface hover:text-cta-vibrant-orange hover:bg-surface-dark transition-colors">
                            <span class="material-symbols-outlined text-[18px]">share</span>
                        </a>
                        <a href="https://wa.me/8801721551970" target="_blank" rel="noopener" aria-label="WhatsApp" class="w-9 h-9 rounded-lg bg-surface-dark-elevated border border-white/10 flex items-center justify-center text-inverse-on-surface hover:text-cta-vibrant-orange hover:bg-surface-dark transition-colors">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-2">
                    <span class="font-bold text-sm sm:text-base text-white mb-2">Solutions & Modules</span>
                    <a href="#solutions" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Single Vendor POS & Store</a>
                    <a href="#solutions" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Multi-Branch Outlets</a>
                    <a href="#solutions" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Native Mobile eCommerce App</a>
                    <a href="#erp" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">SteadFast & Pathao Courier Sync</a>
                    <a href="#erp" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Financial Accounting & Ledgers</a>
                    <a href="{{ route('saas.pricing') }}" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Subscription Pricing</a>
                </div>

                <div class="lg:col-span-2 flex flex-col gap-2">
                    <span class="font-bold text-sm sm:text-base text-white mb-2">Quick Links</span>
                    <a href="{{ route('login') }}" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px] text-cta-vibrant-orange">lock_open</span>
                        Sign In / Login
                    </a>
                    <a href="{{ route('saas.signup') }}" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Register Shop</a>
                    <a href="{{ route('saas.pricing') }}" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Plans & Pricing</a>
                    <a href="#features" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Features List</a>
                    <a href="#action-tabs" class="text-xs sm:text-sm text-surface-variant hover:text-white transition-colors">Live Demo Screens</a>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-3">
                    <span class="font-bold text-sm sm:text-base text-white mb-1">Contact Support</span>
                    <div class="text-xs sm:text-sm text-surface-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">call</span>
                        <span>{{ $comPhone }}</span>
                    </div>
                    <div class="text-xs sm:text-sm text-surface-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">mail</span>
                        <span>{{ $comEmail }}</span>
                    </div>
                    <div class="text-xs sm:text-sm text-surface-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-cta-vibrant-orange">location_on</span>
                        <span>{{ $comAddress }}</span>
                    </div>

                    <div class="mt-2 p-3.5 rounded-xl bg-surface-dark-elevated border border-white/10">
                        <span class="text-[11px] font-bold text-cta-vibrant-orange uppercase tracking-wider block mb-1">Ready to start?</span>
                        <p class="text-xs text-inverse-on-surface">Book an instant online onboarding consultation with our team.</p>
                    </div>
                </div>

            </div>

            <div class="pt-6 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-4 text-xs text-surface-variant">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-white transition-colors">Courier Policies</a>
                </div>
                <p class="text-xs text-surface-variant">
                    © {{ date('Y') }} {{ $comName }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- ================= INTERACTIVE DEMO / CONTACT MODAL ================= -->
    <div id="demo-modal" class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-surface-dark-elevated border border-white/10 rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative text-white animate-in fade-in zoom-in duration-200">
            <button type="button" onclick="closeDemoModal()" class="absolute top-4 right-4 text-surface-variant hover:text-white cursor-pointer" aria-label="Close modal">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>
            
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-cta-vibrant-orange/20 text-cta-vibrant-orange flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">calendar_today</span>
                </div>
                <div>
                    <h3 class="font-bold text-xl text-white">Book a Live Platform Demo</h3>
                    <p class="text-xs text-surface-variant">Get a 1-on-1 walkthrough tailored to your business.</p>
                </div>
            </div>

            <div class="space-y-4 my-6">
                <div>
                    <label class="block text-xs font-semibold text-surface-variant uppercase mb-1">Full Name</label>
                    <input type="text" id="demo_name" placeholder="e.g. Tanvir Ahmed" class="w-full px-4 py-2.5 rounded-xl bg-surface-dark border border-white/10 text-white placeholder:text-white/40 focus:outline-none focus:border-cta-vibrant-orange text-sm"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-surface-variant uppercase mb-1">Phone / WhatsApp Number</label>
                    <input type="tel" id="demo_phone" placeholder="e.g. 017XXXXXXXX" class="w-full px-4 py-2.5 rounded-xl bg-surface-dark border border-white/10 text-white placeholder:text-white/40 focus:outline-none focus:border-cta-vibrant-orange text-sm"/>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-surface-variant uppercase mb-1">Business Type</label>
                    <select id="demo_type" class="w-full px-4 py-2.5 rounded-xl bg-surface-dark border border-white/10 text-white focus:outline-none focus:border-cta-vibrant-orange text-sm">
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
                <a href="{{ route('saas.signup') }}" class="w-full py-3 rounded-xl bg-surface-dark hover:bg-surface-dark/80 border border-white/10 text-white font-bold text-sm text-center transition-all flex items-center justify-center">
                    <span>Or Start Free Trial</span>
                </a>
            </div>
            
            <div id="demo-success-msg" class="hidden mt-4 p-3 rounded-xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-xs text-center font-medium">
                Thank you! Our solution consultant will call/WhatsApp you within 15 minutes.
            </div>
        </div>
    </div>

    <!-- ================= JAVASCRIPT ================= -->
    <script>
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
            const modal = document.getElementById('demo-modal');
            if (e.target === modal) {
                closeDemoModal();
            }
        });
    </script>
</body>
</html>
