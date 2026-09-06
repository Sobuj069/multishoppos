<!DOCTYPE html>
<html class="dark h-full bg-[#0f131d]" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>{{ get_setting('com_name') ?: 'SM Cloud POS' }} — Enterprise Sign In Portal</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    <!-- Tailwind CSS with Stitch Theme Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "background": "#0f131d",
                        "surface": "#0f131d",
                        "surface-dim": "#0f131d",
                        "surface-bright": "#353944",
                        "surface-container-lowest": "#0a0e18",
                        "surface-container-low": "#171b26",
                        "surface-container": "#1c1f2a",
                        "surface-container-high": "#262a35",
                        "surface-container-highest": "#313540",
                        "surface-variant": "#313540",
                        "on-background": "#dfe2f1",
                        "on-surface": "#dfe2f1",
                        "on-surface-variant": "#ccc3d8",
                        "primary": "#d2bbff",
                        "primary-container": "#7c3aed",
                        "primary-fixed": "#eaddff",
                        "primary-fixed-dim": "#d2bbff",
                        "on-primary": "#3f008e",
                        "on-primary-container": "#ede0ff",
                        "on-primary-fixed-variant": "#5a00c6",
                        "secondary": "#c0c1ff",
                        "secondary-container": "#3131c0",
                        "secondary-fixed": "#e1e0ff",
                        "secondary-fixed-dim": "#c0c1ff",
                        "on-secondary": "#1000a9",
                        "on-secondary-container": "#b0b2ff",
                        "inverse-primary": "#732ee4",
                        "tertiary": "#4edea3",
                        "tertiary-container": "#007650",
                        "tertiary-fixed": "#6ffbbe",
                        "tertiary-fixed-dim": "#4edea3",
                        "on-tertiary": "#003824",
                        "on-tertiary-container": "#76ffc2",
                        "outline": "#958da1",
                        "outline-variant": "#4a4455",
                        "error": "#ffb4ab",
                        "error-container": "#93000a"
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        body: ['"Plus Jakarta Sans"', 'sans-serif']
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
            .pb-safe {
                padding-bottom: env(safe-area-inset-bottom, 0px);
            }
            .pt-safe {
                padding-top: env(safe-area-inset-top, 0px);
            }
        }
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        ::-webkit-scrollbar-thumb {
            background: #262a35;
            border-radius: 9999px;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-150%);
            animation: btnShimmerAnim 4s ease-in-out infinite;
        }
        @keyframes btnShimmerAnim {
            0% { transform: translateX(-150%); }
            100% { transform: translateX(250%); }
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-primary-container selection:text-white">

@php
    $sysLogo = get_setting('system_logo');
    $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : url('backend/images/logo.png');
    $showcaseBg = (!empty(get_setting('login_bg')) && file_exists(public_path('uploads/logo/' . get_setting('login_bg')))) 
        ? url('uploads/logo/' . get_setting('login_bg')) . '?v=' . time()
        : url('backend/images/pos_showcase_boutique.png') . '?v=' . time();
    $comName = get_setting('com_name') ?: 'SM Cloud POS';
    $demoEmail = env('APP_MODE') == 'demo' ? (old('email') ?: 'demopos@smcloud.com') : old('email');
    $demoPassword = env('APP_MODE') == 'demo' ? '12345678' : '';
@endphp

<!-- Ambient background glow -->
<div class="pointer-events-none fixed -top-24 left-1/2 -translate-x-1/2 w-96 h-96 rounded-full bg-primary-container/20 blur-[110px] z-0"></div>
<div class="pointer-events-none fixed -bottom-24 right-10 w-96 h-96 rounded-full bg-tertiary-container/15 blur-[120px] z-0"></div>

<!-- Mobile Header (Visible on small screens) -->
<header class="lg:hidden fixed top-0 w-full z-50 pt-safe bg-surface/85 backdrop-blur-xl border-b border-surface-container-highest/50">
    <div class="h-16 px-4 sm:px-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img alt="{{ $comName }}" class="h-9 w-auto max-w-[140px] object-contain" src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;">
            <div class="flex flex-col">
                <span class="text-sm font-bold text-on-surface tracking-tight leading-none">{{ $comName }}</span>
                <span class="text-[10px] text-on-surface-variant font-semibold tracking-wider uppercase mt-0.5">POS &amp; Retail</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high/80 backdrop-blur-md">
                <span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">Cloud Sync</span>
            </div>
        </div>
    </div>
</header>

<!-- Main Master Container -->
<main class="w-full flex-1 flex items-center justify-center p-3 sm:p-6 lg:p-8 pt-20 lg:pt-8 relative z-10">
    <div class="w-full max-w-6xl rounded-2xl overflow-hidden shadow-2xl bg-surface-container-lowest border border-surface-container-highest/60">
        <div class="grid grid-cols-1 lg:grid-cols-12 w-full min-h-[600px] lg:min-h-[760px]">

            <!-- Left Column: Immersive Brand & Retail Operations (7 cols = ~58%) -->
            <div class="hidden lg:flex lg:col-span-7 relative flex-col justify-between p-8 xl:p-12 overflow-hidden bg-surface-container-low border-r border-surface-container-highest/50">
                
                <!-- Ambient Background Scene with Scrim -->
                <div class="absolute inset-0 bg-cover bg-center mix-blend-luminosity opacity-20 filter blur-[1px]" style="background-image: url('{{ $showcaseBg }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-surface-container-low/85 to-transparent pointer-events-none"></div>

                <!-- Top Branding & Telemetry Pill -->
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;" alt="{{ $comName }}" class="h-10 max-w-[180px] object-contain">
                        <div>
                            <div class="flex items-baseline gap-1">
                                <span class="text-base text-on-surface font-bold tracking-tight">{{ $comName }}</span>
                            </div>
                            <p class="text-[11px] text-outline font-semibold tracking-wider uppercase">Cloud Solutions &amp; POS</p>
                        </div>
                    </div>

                    <!-- Telemetry Pill -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container-high/80 border border-surface-container-highest/60 backdrop-blur-md">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tertiary opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-tertiary"></span>
                        </span>
                        <span class="text-[11px] text-tertiary font-bold tracking-wider uppercase">Multi-Branch Cloud Architecture</span>
                    </div>
                </div>

                <!-- Central Headline & POS Mockup Panel -->
                <div class="relative z-10 my-auto py-6 flex flex-col gap-5">
                    <div class="space-y-2 max-w-lg">
                        <h1 class="text-3xl xl:text-4xl text-on-surface font-extrabold tracking-tight leading-tight">
                            Smart, Accelerated &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-primary-fixed to-secondary-fixed">Unified Store Operations.</span>
                        </h1>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Real-time multi-terminal inventory sync, rapid touch-first POS checkout, automated fiscal accounting, and multi-branch live intelligence designed for modern retail scales.
                        </p>
                    </div>

                    <!-- Micro Interactive Dashboard Terminal -->
                    <div class="relative w-full max-w-lg rounded-xl p-4 bg-surface-container/90 border border-surface-container-highest/80 backdrop-blur-xl shadow-xl space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-outline-variant/30">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[20px]">point_of_sale</span>
                                <span class="text-xs text-on-surface font-semibold">Flagship Terminal Active</span>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary-container/20 text-primary-fixed">Live Sync: Node-04</span>
                        </div>

                        <!-- Micro Stats Strip & Sparkline SVG -->
                        <div class="grid grid-cols-3 gap-2 items-center">
                            <div class="p-2.5 rounded-lg bg-surface-container-high border border-surface-container-highest/40">
                                <span class="text-[10px] font-semibold text-outline uppercase tracking-wider">Hourly Gross</span>
                                <p class="text-base text-on-surface font-bold mt-0.5">৳ 4,289.40</p>
                                <span class="text-[10px] font-semibold text-tertiary flex items-center gap-0.5">
                                    <span class="material-symbols-outlined text-[14px]">arrow_drop_up</span>+18.4%
                                </span>
                            </div>
                            <div class="p-2.5 rounded-lg bg-surface-container-high border border-surface-container-highest/40">
                                <span class="text-[10px] font-semibold text-outline uppercase tracking-wider">Transactions</span>
                                <p class="text-base text-on-surface font-bold mt-0.5">248</p>
                                <span class="text-[10px] font-semibold text-secondary flex items-center gap-0.5">
                                    <span class="material-symbols-outlined text-[14px]">speed</span>0.8s avg
                                </span>
                            </div>
                            <div class="p-2.5 rounded-lg bg-surface-container-high border border-surface-container-highest/40 flex flex-col justify-between h-full">
                                <span class="text-[10px] font-semibold text-outline uppercase tracking-wider">Traffic Flow</span>
                                <!-- Sparkline Graphic -->
                                <svg class="w-full h-6 text-primary mt-1" fill="none" stroke="currentColor" viewBox="0 0 100 28">
                                    <path d="M0 22 Q 15 25, 30 14 T 60 8 T 85 18 T 100 4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                                    <path d="M0 22 Q 15 25, 30 14 T 60 8 T 85 18 T 100 4 L 100 28 L 0 28 Z" fill="currentColor" fill-opacity="0.12" stroke="none"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Hardware status pill strip -->
                        <div class="flex items-center justify-between text-[11px] text-on-surface-variant pt-1">
                            <div class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                                <span>Thermal Receipt: Online</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                                <span>Laser Barcode: Ready</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                                <span>Cash Drawer: Latched</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Metrics Highlights -->
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high border border-surface-container-highest/50 text-on-surface-variant text-[11px] font-semibold">
                            <span class="material-symbols-outlined text-sm text-primary">bolt</span>
                            <span>Latency: &lt;12ms</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high border border-surface-container-highest/50 text-on-surface-variant text-[11px] font-semibold">
                            <span class="material-symbols-outlined text-sm text-tertiary">shield_lock</span>
                            <span>Encrypted Offline Buffer</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high border border-surface-container-highest/50 text-on-surface-variant text-[11px] font-semibold">
                            <span class="material-symbols-outlined text-sm text-secondary">sync_saved_locally</span>
                            <span>Zero Terminal Downtime</span>
                        </div>
                    </div>
                </div>

                <!-- Bottom Status & SLA Bar -->
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-outline-variant/30 text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-tertiary"></span>
                        <span class="text-xs font-medium text-on-surface">All Branch Gateways Operational</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm text-primary">verified</span>
                        <span class="text-xs font-semibold text-primary-fixed-dim">SLA 99.99% Cloud Uptime</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: High-Precision Login Console (5 cols = ~42% / Full on Mobile) -->
            <div class="col-span-1 lg:col-span-5 flex flex-col justify-between p-5 sm:p-8 lg:p-10 bg-surface-container z-20">
                
                <!-- Top Form Header -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] uppercase tracking-widest text-primary font-bold">Portal Access</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-tertiary-container/30 text-tertiary text-[10px] font-bold flex items-center gap-1 border border-tertiary/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary animate-pulse"></span>
                            SYS-ONLINE
                        </span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl text-on-surface font-extrabold tracking-tight">Sign In to Portal</h2>
                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        Enter verified administrator credentials to access your branch register and back-office console.
                    </p>
                </div>

                <!-- Authentication Form -->
                <form action="{{ route('login') }}" method="POST" id="portal-login-form" class="space-y-4 my-auto py-4">
                    @csrf

                    <!-- Field 1: Store / Branch Location -->
                    <div class="space-y-1">
                        <div class="flex items-center justify-between">
                            <label class="text-xs text-on-surface font-semibold" for="branch-id">Store / Branch Location</label>
                            <span class="text-[10px] text-tertiary font-bold flex items-center gap-1 tracking-wider uppercase">
                                <span class="material-symbols-outlined text-[14px]">check_circle</span> VERIFIED SYNC
                            </span>
                        </div>
                        <div class="relative flex items-center rounded-lg bg-surface-container-low border border-surface-container-highest/60 focus-within:border-primary-container focus-within:bg-surface-container-lowest transition-all">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px] pointer-events-none">storefront</span>
                            <input class="w-full h-[46px] pl-10 pr-3 bg-transparent text-on-surface text-sm focus:outline-none placeholder:text-outline/50" 
                                   id="branch-id" 
                                   name="branch_id"
                                   placeholder="Branch code or outlet" 
                                   type="text" 
                                   value="BR-4092 (Main Outlet)">
                        </div>
                    </div>

                    <!-- Field 2: Email or Username -->
                    <div class="space-y-1">
                        <label class="text-xs text-on-surface font-semibold" for="user-id">Email or Username</label>
                        <div class="relative flex items-center rounded-lg bg-surface-container-low border border-surface-container-highest/60 focus-within:border-primary-container focus-within:bg-surface-container-lowest transition-all">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px] pointer-events-none">alternate_email</span>
                            <input class="w-full h-[46px] pl-10 pr-3 bg-transparent text-on-surface text-sm focus:outline-none placeholder:text-outline/50" 
                                   id="user-id" 
                                   name="email" 
                                   placeholder="name@smcloud.com" 
                                   required="" 
                                   autofocus
                                   type="text" 
                                   value="{{ $demoEmail }}">
                        </div>
                    </div>

                    <!-- Field 3: Password -->
                    <div class="space-y-1">
                        <div class="flex items-center justify-between">
                            <label class="text-xs text-on-surface font-semibold" for="pass-field">Security Password</label>
                            @if (Route::has('password.request'))
                                <a class="text-xs text-primary hover:text-primary-fixed transition-colors font-medium" href="{{ route('password.request') }}">Forgot Password?</a>
                            @endif
                        </div>
                        <div class="relative flex items-center rounded-lg bg-surface-container-low border border-surface-container-highest/60 focus-within:border-primary-container focus-within:bg-surface-container-lowest transition-all">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px] pointer-events-none">lock</span>
                            <input class="w-full h-[46px] pl-10 pr-10 bg-transparent text-on-surface text-sm tracking-wider focus:outline-none placeholder:text-outline/50" 
                                   id="pass-field" 
                                   name="password" 
                                   placeholder="••••••••••••" 
                                   required="" 
                                   type="password" 
                                   value="{{ $demoPassword }}">
                            <button aria-label="Toggle password visibility" class="absolute right-3 text-outline hover:text-on-surface flex items-center justify-center transition-colors cursor-pointer" id="toggle-pwd-btn" type="button">
                                <span class="material-symbols-outlined text-[20px]" id="pwd-icon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Options: Remember & Security Chip -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input checked="" name="remember" class="sr-only peer" id="remember-device" type="checkbox">
                            <div class="w-4 h-4 rounded bg-surface-container-highest border border-surface-container-highest flex items-center justify-center peer-checked:bg-primary-container text-transparent peer-checked:text-white transition-all shadow-sm">
                                <span class="material-symbols-outlined text-[13px] font-bold">check</span>
                            </div>
                            <span class="text-xs text-on-surface-variant peer-checked:text-on-surface">Remember on this device</span>
                        </label>
                        <span class="text-[10px] text-outline px-2 py-0.5 rounded bg-surface-container-high border border-surface-container-highest/50 font-mono uppercase tracking-widest">AES-256</span>
                    </div>

                    <!-- Primary CTA Submit Button -->
                    <button id="submit-btn" class="btn-shimmer w-full h-[50px] rounded-lg bg-gradient-to-r from-primary-container via-inverse-primary to-secondary-container text-white font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-primary-container/30 hover:shadow-primary-container/50 hover:brightness-110 active:scale-[0.99] transition-all cursor-pointer" type="submit">
                        <span id="btn-text">Sign In to Admin</span>
                        <span id="btn-arrow" class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                        <svg id="btn-loader" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>

                    <!-- Alternative Fast Terminal Access -->
                    <div class="pt-1 space-y-2">
                        <div class="flex items-center gap-2">
                            <div class="h-px bg-outline-variant/30 flex-1"></div>
                            <span class="text-[10px] uppercase tracking-widest text-outline font-bold">Or Quick Terminal Access</span>
                            <div class="h-px bg-outline-variant/30 flex-1"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" onclick="autoFillDemo()" class="h-[42px] rounded-lg bg-surface-container-high hover:bg-surface-container-highest border border-surface-container-highest/50 text-on-surface text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer active:scale-95">
                                <span class="material-symbols-outlined text-primary text-[18px]">fingerprint</span>
                                <span>Biometric ID</span>
                            </button>
                            <button type="button" onclick="autoFillDemo()" class="h-[42px] rounded-lg bg-surface-container-high hover:bg-surface-container-highest border border-surface-container-highest/50 text-on-surface text-xs font-semibold flex items-center justify-center gap-1.5 transition-all cursor-pointer active:scale-95">
                                <span class="material-symbols-outlined text-secondary text-[18px]">dialpad</span>
                                <span>Register PIN</span>
                            </button>
                        </div>
                    </div>

                    <!-- Register Peripheral Health Box -->
                    <div class="rounded-lg p-2.5 bg-surface-container-lowest/90 border border-surface-container-highest/40 flex items-center gap-2.5">
                        <span class="relative flex h-2 w-2 shrink-0">
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-tertiary"></span>
                        </span>
                        <p class="text-[11px] text-on-surface-variant truncate">
                            <span class="text-on-surface font-semibold">Counter Register #01</span> — Receipt Printer • Barcode Scanner Ready
                        </p>
                    </div>
                </form>

                <!-- Footer Help, Direct Lines & Release Version -->
                <div class="pt-3 space-y-2 border-t border-outline-variant/30">
                    <div class="flex flex-wrap items-center justify-between gap-y-1 text-[11px] text-on-surface-variant">
                        <div class="flex items-center gap-2.5">
                            <a class="flex items-center gap-1 hover:text-tertiary transition-colors" href="tel:01721551970">
                                <span class="material-symbols-outlined text-[14px] text-tertiary">call</span>
                                <span>01721551970</span>
                            </a>
                            <span class="text-outline">/</span>
                            <a class="flex items-center gap-1 hover:text-tertiary transition-colors" href="https://wa.me/8801575424059" target="_blank" rel="noopener noreferrer">
                                <span class="material-symbols-outlined text-[14px] text-tertiary">chat</span>
                                <span>01575424059</span>
                            </a>
                        </div>
                        <div class="flex items-center gap-2 text-outline">
                            <a class="hover:text-on-surface transition-colors" href="#">Terms</a>
                            <span>•</span>
                            <a class="hover:text-on-surface transition-colors" href="#">Privacy</a>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-outline text-[10px]">
                        <span>{{ $comName }} ™ Enterprise Edition</span>
                        <span class="font-mono text-primary/80">v3.4 Pro</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<!-- Mobile Bottom Fixed Bar (Only visible on small devices) -->
<footer class="lg:hidden w-full pb-safe bg-surface/90 backdrop-blur-xl border-t border-surface-container-highest/50 py-3 px-4 flex items-center justify-between text-xs text-on-surface-variant z-40">
    <div class="flex items-center gap-1.5">
        <span class="text-[11px]">v3.4 Pro Enterprise</span>
        <span class="text-outline-variant">•</span>
        <span class="text-[11px] text-primary font-bold">Online</span>
    </div>
    <a class="flex items-center gap-1 text-primary hover:text-primary-fixed transition-colors text-xs font-semibold" href="tel:01721551970">
        <span class="material-symbols-outlined text-[16px]">support_agent</span>
        <span>Support Desk</span>
    </a>
</footer>

<!-- Scripts -->
<script src="{{ asset('backend') }}/js/jquery.min.js"></script>
{!! ToastMagic::scripts() !!}

<script>
    // Quick Credential Auto Filler
    function autoFillDemo() {
        const userInput = document.getElementById('user-id');
        const passInput = document.getElementById('pass-field');
        if (userInput && passInput) {
            userInput.value = 'demopos@smcloud.com';
            passInput.value = '12345678';
            
            userInput.parentElement.classList.add('border-primary-container');
            passInput.parentElement.classList.add('border-primary-container');
            setTimeout(() => {
                userInput.parentElement.classList.remove('border-primary-container');
                passInput.parentElement.classList.remove('border-primary-container');
            }, 500);
        }
    }

    // Toggle Password Visibility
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

    // Submit Animation & Loading State
    document.getElementById('portal-login-form')?.addEventListener('submit', function() {
        const submitBtn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        const btnArrow = document.getElementById('btn-arrow');
        const btnLoader = document.getElementById('btn-loader');

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
            if (btnText) btnText.innerText = 'Authenticating...';
            if (btnArrow) btnArrow.classList.add('hidden');
            if (btnLoader) btnLoader.classList.remove('hidden');
        }
    });

    // Toast Notifications from Laravel Session / Validation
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