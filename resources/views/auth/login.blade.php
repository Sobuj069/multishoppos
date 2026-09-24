<!DOCTYPE html>
<html class="dark h-full bg-[#0B0F19]" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>{{ get_setting('com_name') ?: 'MultiShop' }} — Sign In & Point of Sale</title>
    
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
            darkMode: "class",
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
                        },
                        dark: {
                            950: '#070a11',
                            900: '#0B0F19',
                            850: '#0F172A',
                            800: '#1E293B',
                            750: '#283548',
                            700: '#334155',
                            600: '#475569',
                            500: '#64748B',
                        }
                    },
                    keyframes: {
                        'fade-in': {
                            '0%': { opacity: '0', transform: 'translateY(12px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        'slide-track': {
                            '0%': { transform: 'translateX(0)' },
                            '100%': { transform: 'translateX(-50%)' }
                        },
                        'pulse-glow': {
                            '0%, 100%': { opacity: '0.4', transform: 'scale(1)' },
                            '50%': { opacity: '0.8', transform: 'scale(1.05)' }
                        }
                    },
                    animation: {
                        'fade-in': 'fade-in 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                        'pulse-glow': 'pulse-glow 4s ease-in-out infinite',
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
            }
            body {
                overscroll-behavior: none;
            }
        }
        ::-webkit-scrollbar {
            display: none;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-fill {
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }
        .hero-slide {
            transition: opacity 0.7s cubic-bezier(0.4, 0, 0.2, 1), transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hero-slide.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
            z-index: 10;
        }
        .hero-slide.inactive {
            opacity: 0;
            transform: scale(1.04);
            pointer-events: none;
            z-index: 1;
        }
        .slide-progress {
            transition: width 5.5s linear;
        }
        .glass-card {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .glass-card-light {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
    </style>
</head>

<body class="bg-dark-950 font-sans text-slate-100 antialiased min-h-screen selection:bg-brand-500 selection:text-white flex items-center justify-center p-0 sm:p-4 md:p-6 lg:p-8">
@include('backend.layouts.includes.preloader')

@php
    $sysLogo = get_setting('system_logo');
    $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
    
    $comName = get_setting('com_name') ?: 'MultiShop POS';
    $demoEmail = env('APP_MODE') == 'demo' ? (old('email') ?: 'demopos@smcloud.com') : old('email');
    $demoPassword = env('APP_MODE') == 'demo' ? '12345678' : '';

    // Carousel slides collection with high-res curated industry scenes
    $slides = [
        [
            'id' => 1,
            'tag' => 'Grocery & Supermarket',
            'icon' => 'shopping_cart',
            'title' => 'Super Shop & Grocery Automation',
            'subtitle' => 'High-speed barcode scanning, digital scale sync, batch expiry tracking & automated billing built for extreme checkout rush.',
            'badge1' => '⚡ 0.2s Lightning Checkout',
            'badge2' => '⚖️ Auto Weight Scale & Barcode',
            'chips' => ['Barcode Scanner', 'Weight Scale', 'Batch Expiry', 'Thermal Receipt'],
            'image' => 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?q=80&w=1400&auto=format&fit=crop',
            'accent' => 'from-emerald-500 to-teal-600',
            'pill_bg' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30'
        ],
        [
            'id' => 2,
            'tag' => 'Gadgets & Electronics',
            'icon' => 'devices',
            'title' => 'Smart Gadgets & Electronics Hub',
            'subtitle' => 'Individual IMEI & Serial number tracking, digital warranty management, EMI installment engine & multi-warehouse transfer.',
            'badge1' => '📱 IMEI & Serial No. Tracking',
            'badge2' => '🛡️ Warranty & Service Cards',
            'chips' => ['IMEI Tracker', 'Warranty Cards', 'EMI Engine', 'Multi-Warehouse'],
            'image' => 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?q=80&w=1400&auto=format&fit=crop',
            'accent' => 'from-blue-500 to-indigo-600',
            'pill_bg' => 'bg-blue-500/20 text-blue-300 border-blue-500/30'
        ],
        [
            'id' => 3,
            'tag' => 'Cosmetics & Fashion',
            'icon' => 'styler',
            'title' => 'Cosmetics & Fashion Boutique POS',
            'subtitle' => 'Color/Shade/Size matrix inventory, customer loyalty reward points, digital receipts & omnichannel eCommerce live sync.',
            'badge1' => '💄 Variant & Shade Matrix',
            'badge2' => '🎁 98.4% Customer Retention',
            'chips' => ['Color/Size Matrix', 'Loyalty Points', 'Gift Vouchers', 'eCommerce Sync'],
            'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1400&auto=format&fit=crop',
            'accent' => 'from-pink-500 to-rose-600',
            'pill_bg' => 'bg-pink-500/20 text-pink-300 border-pink-500/30'
        ],
        [
            'id' => 4,
            'tag' => 'Restaurant & Cafe',
            'icon' => 'restaurant',
            'title' => 'Restaurant POS & Kitchen Display',
            'subtitle' => 'Live Kitchen Display System (KDS), floor table management, waiter mobile ordering & recipe raw material cost tracking.',
            'badge1' => '🍽️ KDS & Floor Table Matrix',
            'badge2' => '⏱️ 35% Faster Food Prep',
            'chips' => ['Kitchen Display (KDS)', 'Table Orders', 'Recipe Costing', 'Split Billing'],
            'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1400&auto=format&fit=crop',
            'accent' => 'from-amber-500 to-orange-600',
            'pill_bg' => 'bg-amber-500/20 text-amber-300 border-amber-500/30'
        ]
    ];
@endphp

<!-- Main Container -->
<main class="w-full max-w-[1440px] min-h-screen sm:min-h-[900px] lg:h-[880px] rounded-none sm:rounded-3xl overflow-hidden shadow-2xl bg-dark-900 border border-slate-800/80 grid grid-cols-1 lg:grid-cols-12 relative">
    
    <!-- LEFT COLUMN: Authentication Form (~46% on desktop = 5 cols or 5.5 cols) -->
    <div class="lg:col-span-5 xl:col-span-5 flex flex-col justify-between p-6 sm:p-10 lg:p-11 bg-dark-900 z-20 overflow-y-auto relative border-r border-slate-800/80">
        
        <!-- Ambient subtle glow behind form -->
        <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-brand-500/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-accent-orange/10 blur-3xl pointer-events-none"></div>

        <!-- Top Header & Brand Identity -->
        <div class="relative z-10">
            <div class="flex items-center justify-between gap-3 pb-6 border-b border-slate-800/80">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl overflow-hidden flex items-center justify-center p-1.5 shadow-lg shadow-brand-500/20 border border-brand-500/30 bg-dark-850">
                        <img alt="{{ $comName }}" class="w-full h-full object-contain" src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;">
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-lg font-bold text-white tracking-tight">{{ $comName }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-brand-500/20 text-brand-400 border border-brand-500/30">POS</span>
                        </div>
                        <p class="text-xs text-slate-400 font-medium tracking-wide">Multi-Store Retail &amp; Cloud Platform</p>
                    </div>
                </div>

                <!-- Live Status Pill -->
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-dark-800/90 border border-slate-700/60 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">Online</span>
                </div>
            </div>

            <!-- Form Introduction -->
            <div class="mt-6 space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-400">Portal Access</span>
                    <a href="{{ route('saas.pricing') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition-colors flex items-center gap-1">
                        <span>View Plans</span>
                        <span class="material-symbols-outlined text-xs">arrow_outward</span>
                    </a>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Sign In to Console</h1>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Access your POS counter, back-office inventory, and multi-branch reports.
                </p>
            </div>
        </div>

        <!-- Authentication Form -->
        <form action="{{ route('login') }}" method="POST" id="portal-login-form" class="relative z-10 my-6 space-y-4">
            @csrf

            <!-- Field 1: Store / Outlet Location -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-semibold text-slate-300" for="branch-id">Store Outlet / Location</label>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400 flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs material-symbols-fill">verified</span> Synced
                    </span>
                </div>
                <div class="relative flex items-center rounded-xl bg-dark-850 border border-slate-700/70 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20 transition-all">
                    <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">storefront</span>
                    <input class="w-full h-11 pl-11 pr-3 bg-transparent text-white text-sm focus:outline-none placeholder:text-slate-500 font-medium" 
                           id="branch-id" 
                           name="branch_id"
                           placeholder="Branch code or name" 
                           type="text" 
                           value="Head Office &amp; Central Branch">
                </div>
            </div>

            <!-- Field 2: Email or Username -->
            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-slate-300" for="user-id">Email / Username</label>
                <div class="relative flex items-center rounded-xl bg-dark-850 border border-slate-700/70 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20 transition-all">
                    <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">alternate_email</span>
                    <input class="w-full h-11 pl-11 pr-3 bg-transparent text-white text-sm focus:outline-none placeholder:text-slate-500 font-medium" 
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
                    <label class="text-xs font-semibold text-slate-300" for="pass-field">Password</label>
                    @if (Route::has('password.request'))
                        <a class="text-xs text-brand-400 hover:text-brand-300 transition-colors font-semibold" href="{{ route('password.request') }}">Forgot Password?</a>
                    @else
                        <a class="text-xs text-brand-400 hover:text-brand-300 transition-colors font-semibold" href="#">Forgot Password?</a>
                    @endif
                </div>
                <div class="relative flex items-center rounded-xl bg-dark-850 border border-slate-700/70 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-500/20 transition-all">
                    <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">lock</span>
                    <input class="w-full h-11 pl-11 pr-11 bg-transparent text-white text-sm tracking-wider focus:outline-none placeholder:text-slate-500 font-medium" 
                           id="pass-field" 
                           name="password"
                           placeholder="••••••••••••" 
                           required="" 
                           type="password" 
                           value="{{ $demoPassword }}">
                    <button aria-label="Toggle password visibility" class="absolute right-3.5 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer" id="toggle-pwd-btn" type="button">
                        <span class="material-symbols-outlined text-lg" id="pwd-icon">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Remember Me & Encryption Badge -->
            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input checked="" name="remember" class="sr-only peer" id="remember-device" type="checkbox">
                    <div class="w-4 h-4 rounded bg-dark-800 border border-slate-600 flex items-center justify-center peer-checked:bg-brand-500 peer-checked:border-brand-500 text-transparent peer-checked:text-white transition-all shadow-sm">
                        <span class="material-symbols-outlined text-xs font-bold">check</span>
                    </div>
                    <span class="text-xs text-slate-300 font-medium">Keep me signed in</span>
                </label>
                <span class="text-[10px] font-mono uppercase tracking-wider text-slate-400 px-2 py-0.5 rounded bg-dark-800 border border-slate-700/70">AES-256 Cloud</span>
            </div>

            <!-- Sign In Submit Button -->
            <button class="w-full h-12 rounded-xl bg-gradient-to-r from-brand-500 via-brand-600 to-rose-600 hover:from-brand-600 hover:to-rose-700 text-white font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-brand-500/30 hover:shadow-brand-500/40 active:scale-[0.99] transition-all cursor-pointer mt-2" id="submit-btn" type="submit">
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
                    <div class="h-px bg-slate-800 flex-1"></div>
                    <span class="text-[10px] uppercase font-bold tracking-widest text-slate-500">Quick Demo Testing</span>
                    <div class="h-px bg-slate-800 flex-1"></div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button onclick="autoFillDemo()" class="h-10 rounded-xl bg-dark-850 hover:bg-dark-800 border border-slate-700/70 hover:border-brand-500/50 text-slate-200 font-semibold text-xs flex items-center justify-center gap-1.5 transition-all cursor-pointer active:scale-95 shadow-sm" type="button">
                        <span class="material-symbols-outlined text-brand-400 text-base">fingerprint</span>
                        <span>1-Click Demo</span>
                    </button>
                    <a href="{{ route('saas.pricing') }}" class="h-10 rounded-xl bg-dark-850 hover:bg-dark-800 border border-slate-700/70 hover:border-brand-500/50 text-slate-200 font-semibold text-xs flex items-center justify-center gap-1.5 transition-all cursor-pointer active:scale-95 shadow-sm text-decoration-none">
                        <span class="material-symbols-outlined text-accent-amber text-base">sell</span>
                        <span>Pricing &amp; Plans</span>
                    </a>
                </div>
            </div>

            <!-- Merchant Store Registration Banner -->
            <div class="p-3.5 rounded-2xl bg-gradient-to-r from-dark-850 to-dark-800 border border-brand-500/30 flex items-center justify-between gap-3 shadow-md">
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-brand-400 text-sm">rocket_launch</span>
                        <span class="text-xs text-white font-bold truncate">Don't have a store yet?</span>
                    </div>
                    <p class="text-[11px] text-slate-400 truncate mt-0.5">Start 14-Day free trial instantly</p>
                </div>
                <a href="{{ route('saas.signup') }}" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-brand-500 to-rose-600 hover:brightness-110 text-white text-xs font-bold shadow-md transition-all flex items-center gap-1 shrink-0 text-decoration-none">
                    <span>Create Store</span>
                    <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </a>
            </div>

        </form>

        <!-- Footer / Contact Support -->
        <div class="relative z-10 pt-4 border-t border-slate-800/80 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-y-1.5 text-xs text-slate-400">
                <div class="flex items-center gap-3">
                    <a class="flex items-center gap-1 hover:text-brand-400 transition-colors" href="tel:01721551970">
                        <span class="material-symbols-outlined text-sm text-brand-400">call</span>
                        <span>01721551970</span>
                    </a>
                    <span class="text-slate-600">•</span>
                    <a class="flex items-center gap-1 hover:text-emerald-400 transition-colors" href="https://wa.me/8801575424059" target="_blank" rel="noopener noreferrer">
                        <span class="material-symbols-outlined text-sm text-emerald-400">chat</span>
                        <span>WhatsApp</span>
                    </a>
                </div>
                <div class="flex items-center gap-2 text-slate-500 text-[11px]">
                    <span class="font-mono text-slate-400">{{ $comName }}</span>
                    <span>•</span>
                    <span class="text-brand-400 font-bold">v3.5 Pro</span>
                </div>
            </div>
        </div>

    </div>

    <!-- RIGHT COLUMN: Multi-Store Hero Carousel (~54% on desktop = 7 cols) -->
    <div class="hidden lg:block lg:col-span-7 xl:col-span-7 relative h-full overflow-hidden bg-dark-950 select-none group" id="hero-carousel-container">
        
        <!-- Slides Loop -->
        @foreach($slides as $index => $slide)
            <div class="hero-slide absolute inset-0 w-full h-full {{ $index === 0 ? 'active' : 'inactive' }}" data-slide-index="{{ $index }}">
                
                <!-- Background Image with High-Definition Scrim & Gradients -->
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-1000 ease-out transform scale-100 group-hover:scale-105" 
                     style="background-image: url('{{ $slide['image'] }}');">
                </div>

                <!-- Multi-Layer Vignette & Color Glow -->
                <div class="absolute inset-0 bg-gradient-to-t from-dark-950 via-dark-950/60 to-dark-950/30"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-dark-900 via-dark-950/40 to-transparent"></div>
                <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-gradient-to-br {{ $slide['accent'] }} opacity-20 blur-3xl pointer-events-none"></div>

                <!-- Slide Content Container -->
                <div class="relative z-10 w-full h-full flex flex-col justify-between p-8 xl:p-12 text-white">
                    
                    <!-- Top Pill & Category Identifier -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full {{ $slide['pill_bg'] }} backdrop-blur-md border text-xs font-bold tracking-wide shadow-lg">
                            <span class="material-symbols-outlined text-sm">{{ $slide['icon'] }}</span>
                            <span>{{ $slide['tag'] }}</span>
                        </div>

                        <!-- Top Floating Metric Badge -->
                        <div class="glass-card px-4 py-2 rounded-2xl flex items-center gap-2.5 shadow-xl">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span class="text-xs font-semibold text-slate-200">{{ $slide['badge1'] }}</span>
                        </div>
                    </div>

                    <!-- Center Floating Cards & Badges -->
                    <div class="my-auto py-6 space-y-4 max-w-xl">
                        
                        <!-- Floating Pill 2 -->
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-xl bg-slate-900/80 backdrop-blur-md border border-slate-700/60 text-xs font-semibold text-slate-300 shadow-md animate-fade-in">
                            <span class="material-symbols-outlined text-sm text-brand-400">check_circle</span>
                            <span>{{ $slide['badge2'] }}</span>
                        </div>

                        <!-- Main Title -->
                        <h2 class="text-3xl xl:text-4xl font-black tracking-tight leading-tight text-white drop-shadow-md">
                            {{ $slide['title'] }}
                        </h2>

                        <!-- Subtitle -->
                        <p class="text-sm xl:text-base text-slate-300 leading-relaxed font-normal drop-shadow">
                            {{ $slide['subtitle'] }}
                        </p>

                        <!-- Chips / Feature Tags -->
                        <div class="flex flex-wrap items-center gap-2 pt-2">
                            @foreach($slide['chips'] as $chip)
                                <span class="px-3 py-1 rounded-lg bg-slate-900/70 backdrop-blur-md border border-slate-700/50 text-xs font-semibold text-slate-200 shadow-sm flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-400"></span>
                                    <span>{{ $chip }}</span>
                                </span>
                            @endforeach
                        </div>

                        <!-- CTA Trial Action inside Slide -->
                        <div class="pt-3">
                            <a href="{{ route('saas.signup') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white backdrop-blur-md border border-white/20 text-xs font-bold transition-all shadow-lg hover:shadow-xl group/btn text-decoration-none">
                                <span class="material-symbols-outlined text-sm text-brand-400 group-hover/btn:scale-110 transition-transform">bolt</span>
                                <span>Launch Free Store in 60s</span>
                                <span class="material-symbols-outlined text-xs">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Bottom Spacer (Leaves room for controls) -->
                    <div class="h-10"></div>

                </div>
            </div>
        @endforeach

        <!-- Interactive Carousel Control Footer (Fixed over slides) -->
        <div class="absolute bottom-8 left-8 right-8 xl:left-12 xl:right-12 z-20 flex items-center justify-between gap-4 pt-4 border-t border-white/10 backdrop-blur-sm">
            
            <!-- Slide Indicators & Progress Bars -->
            <div class="flex items-center gap-2 sm:gap-3 flex-1">
                @foreach($slides as $index => $slide)
                    <button class="carousel-dot flex-1 h-1.5 rounded-full bg-white/20 overflow-hidden cursor-pointer transition-all hover:bg-white/40 focus:outline-none" 
                            data-target-index="{{ $index }}" 
                            aria-label="Go to slide {{ $index + 1 }}"
                            type="button">
                        <div class="slide-progress h-full w-0 bg-gradient-to-r from-brand-400 to-accent-orange rounded-full"></div>
                    </button>
                @endforeach
            </div>

            <!-- Slide Navigation Buttons -->
            <div class="flex items-center gap-2 pl-4 shrink-0">
                <button id="prev-slide-btn" class="w-9 h-9 rounded-xl bg-slate-900/80 hover:bg-brand-500 border border-slate-700/60 hover:border-brand-500 text-white flex items-center justify-center transition-all active:scale-95 shadow-lg cursor-pointer" type="button" aria-label="Previous Slide">
                    <span class="material-symbols-outlined text-base">chevron_left</span>
                </button>
                <button id="next-slide-btn" class="w-9 h-9 rounded-xl bg-slate-900/80 hover:bg-brand-500 border border-slate-700/60 hover:border-brand-500 text-white flex items-center justify-center transition-all active:scale-95 shadow-lg cursor-pointer" type="button" aria-label="Next Slide">
                    <span class="material-symbols-outlined text-base">chevron_right</span>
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
                submitBtn.classList.add('opacity-80', 'cursor-not-allowed', 'brightness-110');
                if (btnText) btnText.textContent = 'Verifying Credentials...';
                if (btnArrow) btnArrow.classList.add('hidden');
                if (btnLoader) btnLoader.classList.remove('hidden');
            });
        }

        // Hero Slider Controller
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
            
            userInput.parentElement.classList.add('border-brand-500', 'ring-2', 'ring-brand-500/30');
            passInput.parentElement.classList.add('border-brand-500', 'ring-2', 'ring-brand-500/30');
            setTimeout(() => {
                userInput.parentElement.classList.remove('border-brand-500', 'ring-2', 'ring-brand-500/30');
                passInput.parentElement.classList.remove('border-brand-500', 'ring-2', 'ring-brand-500/30');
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