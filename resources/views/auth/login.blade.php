<!DOCTYPE html>
<html class="dark h-full bg-[#18120e]" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>{{ get_setting('com_name') ?: 'SM Cloud POS' }} — Portal Sign In</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS with Exact Palette Tokens -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "secondary": "#ffb783",
                        "tertiary-fixed-dim": "#ffb95f",
                        "on-tertiary": "#472a00",
                        "on-tertiary-fixed-variant": "#653e00",
                        "surface-variant": "#3b332f",
                        "surface-bright": "#3f3833",
                        "error-container": "#93000a",
                        "primary-fixed-dim": "#ffb693",
                        "surface-container-lowest": "#130d09",
                        "on-secondary-fixed": "#301400",
                        "on-primary-container": "#572000",
                        "surface": "#18120e",
                        "tertiary-container": "#d58800",
                        "inverse-primary": "#a04100",
                        "secondary-container": "#d97722",
                        "on-tertiary-container": "#482b00",
                        "outline": "#a98a7d",
                        "on-primary-fixed-variant": "#7a3000",
                        "on-surface": "#ede0d9",
                        "on-secondary": "#4f2500",
                        "on-secondary-container": "#451f00",
                        "inverse-surface": "#ede0d9",
                        "on-background": "#ede0d9",
                        "surface-container-highest": "#3b332f",
                        "surface-container-high": "#302924",
                        "tertiary-fixed": "#ffddb8",
                        "secondary-fixed-dim": "#ffb783",
                        "on-error": "#690005",
                        "on-secondary-fixed-variant": "#713700",
                        "surface-container": "#251e1a",
                        "on-tertiary-fixed": "#2a1700",
                        "on-error-container": "#ffdad6",
                        "primary-container": "#ff6b00",
                        "primary": "#ffb693",
                        "background": "#18120e",
                        "primary-fixed": "#ffdbcc",
                        "on-primary": "#561f00",
                        "surface-tint": "#ffb693",
                        "inverse-on-surface": "#362f2a",
                        "on-surface-variant": "#e2bfb0",
                        "outline-variant": "#5a4136",
                        "error": "#ffb4ab",
                        "tertiary": "#ffb95f",
                        "secondary-fixed": "#ffdcc5",
                        "surface-dim": "#18120e",
                        "on-primary-fixed": "#351000",
                        "surface-container-low": "#211a16"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "margin-desktop": "2.5rem",
                        "space-sm": "0.75rem",
                        "space-2xl": "3rem",
                        "space-xs": "0.5rem",
                        "space-lg": "1.5rem",
                        "margin-tablet": "1.5rem",
                        "gutter-mobile": "1rem",
                        "space-md": "1rem",
                        "gutter-desktop": "1.5rem",
                        "space-xl": "2rem",
                        "space-3xl": "4rem",
                        "margin-mobile": "1rem",
                        "space-2xs": "0.25rem"
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "title-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "metric-currency": ["Plus Jakarta Sans"],
                        "title-lg": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"],
                        "display-lg-mobile": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "label-lg": ["Plus Jakarta Sans"],
                        "display-lg": ["Plus Jakarta Sans"]
                    },
                    fontSize: {
                        "headline-xl-mobile": ["26px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "700" }],
                        "title-md": ["16px", { lineHeight: "24px", fontWeight: "600" }],
                        "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "headline-xl": ["36px", { lineHeight: "44px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "metric-currency": ["32px", { lineHeight: "36px", letterSpacing: "-0.03em", fontWeight: "800" }],
                        "title-lg": ["20px", { lineHeight: "28px", fontWeight: "600" }],
                        "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
                        "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "600" }],
                        "label-sm": ["10px", { lineHeight: "14px", letterSpacing: "0.04em", fontWeight: "700" }],
                        "display-lg-mobile": ["32px", { lineHeight: "40px", letterSpacing: "-0.02em", fontWeight: "800" }],
                        "headline-md": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "700" }],
                        "label-lg": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "600" }],
                        "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.03em", fontWeight: "800" }]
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
            main > :first-child {
                margin-top: 0 !important;
            }
            main > :last-child {
                margin-bottom: 0 !important;
            }
        }
        ::-webkit-scrollbar {
            display: none;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen selection:bg-[#ff6b00] selection:text-white">
@include('backend.layouts.includes.preloader')

@php
    $sysLogo = get_setting('system_logo');
    $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
    $showcaseBg = (!empty(get_setting('login_bg')) && file_exists(public_path('uploads/logo/' . get_setting('login_bg')))) 
        ? url('uploads/logo/' . get_setting('login_bg')) . '?v=' . time()
        : (file_exists(public_path('backend/images/pos_showcase_orange.png')) ? url('backend/images/pos_showcase_orange.png') . '?v=' . time() : url('backend/images/pos_showcase_boutique.png') . '?v=' . time());
    $comName = get_setting('com_name') ?: 'SM Cloud POS';
    $demoEmail = env('APP_MODE') == 'demo' ? (old('email') ?: 'demopos@smcloud.com') : old('email');
    $demoPassword = env('APP_MODE') == 'demo' ? '12345678' : '';
@endphp

<main class="w-full min-h-screen flex items-center justify-center p-space-sm sm:p-space-lg bg-surface">
    <div class="flex flex-col w-full max-w-6xl min-h-[921px] lg:h-[860px] rounded-xl overflow-hidden shadow-2xl bg-surface-container-lowest border border-outline-variant/30">
        <div class="grid grid-cols-1 lg:grid-cols-12 w-full h-full">

            <!-- Left Column: Immersive Brand & Retail Operations (7 cols = ~58%) -->
            <div class="hidden lg:flex lg:col-span-7 relative flex-col justify-between p-space-xl lg:p-space-3xl overflow-hidden bg-surface-container-low border-r border-outline-variant/30">
                
                <!-- Ambient Background Scene with Editorial Scrim -->
                <div class="absolute inset-0 bg-cover bg-center mix-blend-luminosity opacity-40 filter blur-[0.5px]" data-alt="Modern retail boutique POS terminal counter" style="background-image: url('{{ $showcaseBg }}');"></div>
                
                <!-- Orange & Warm Charcoal Gradient Overlays -->
                <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(24,18,14,0.85)_0%,rgba(255,107,0,0.25)_50%,rgba(19,13,9,0.95)_100%)] pointer-events-none"></div>
                <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-[#ff6b00]/20 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 right-10 w-80 h-80 rounded-full bg-secondary-container/25 blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest via-surface-container-low/70 to-transparent pointer-events-none"></div>

                <!-- Top Branding & Telemetry Pill -->
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-space-md">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-11 h-11 rounded-lg overflow-hidden flex items-center justify-center shadow-lg shadow-primary-container/20 border border-primary-container/30 bg-surface-container-lowest">
                            <img alt="{{ $comName }}" class="w-full h-full object-cover" src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;">
                        </div>
                        <div>
                            <div class="flex items-baseline gap-1">
                                <span class="font-headline-md text-title-lg text-on-surface font-bold tracking-tight">{{ $comName }}</span>
                                <span class="font-label-md text-label-md text-primary-container font-extrabold uppercase tracking-wider">IT</span>
                            </div>
                            <p class="font-label-sm text-label-sm text-outline tracking-wider uppercase">Cloud Solutions &amp; POS</p>
                        </div>
                    </div>

                    <!-- Telemetry Pill -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container-high/80 backdrop-blur-md border border-primary-container/30 shadow-sm shadow-primary-container/10">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-container opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-container"></span>
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">Cloud Sync</span>
                    </div>
                </div>

                <!-- Central Headline & Operations Showcase -->
                <div class="relative z-10 my-auto py-space-xl flex flex-col gap-space-lg">
                    <div class="space-y-space-sm max-w-xl">
                        <h1 class="font-display-lg text-display-lg text-on-surface tracking-tight leading-tight">
                            Smart, Accelerated &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#ff8c3a] via-[#ff6b00] to-secondary">Unified Store Operations.</span>
                        </h1>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-lg leading-relaxed">
                            Real-time multi-terminal inventory sync, rapid touch-first POS checkout, automated fiscal accounting, and multi-branch live intelligence designed for modern retail scales.
                        </p>
                    </div>

                    <!-- Quick Highlights Strip -->
                    <div class="flex flex-wrap items-center gap-space-xs pt-space-xs">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high border border-primary-container/20 text-on-surface-variant font-label-sm text-label-sm font-semibold">
                            <span class="material-symbols-outlined text-xs text-[#ff6b00]">bolt</span>
                            <span>Touch-First POS</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high border border-primary-container/20 text-on-surface-variant font-label-sm text-label-sm font-semibold">
                            <span class="material-symbols-outlined text-xs text-[#ff6b00]">sync_alt</span>
                            <span>Multi-Branch Sync</span>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high border border-primary-container/20 text-on-surface-variant font-label-sm text-label-sm font-semibold">
                            <span class="material-symbols-outlined text-xs text-[#ff6b00]">shield</span>
                            <span>Secure Ledger</span>
                        </div>
                    </div>

                    <!-- Free Trial CTA Box -->
                    <div class="pt-2">
                        <a href="{{ route('saas.signup') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-primary-container/20 to-primary-container/10 hover:from-primary-container/30 hover:to-primary-container/20 border border-primary-container/40 text-secondary hover:text-white font-label-md text-xs font-bold transition-all shadow-sm text-decoration-none group">
                            <span class="material-symbols-outlined text-sm text-[#ff6b00] group-hover:scale-110 transition-transform">rocket_launch</span>
                            <span>Create Your Merchant Store (14-Day Free Trial)</span>
                            <span class="material-symbols-outlined text-xs text-primary-container">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Bottom Status & SLA Bar -->
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-space-sm pt-space-md border-t border-outline-variant/30 text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-primary-container animate-pulse"></span>
                        <span class="font-label-md text-label-md font-medium text-on-surface">All Branch Gateways Operational</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-primary-container">verified</span>
                        <span class="font-label-md text-label-md font-semibold text-secondary">SLA 99.99% Cloud Uptime</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sleek High-Precision Login Console (5 cols = ~42% / Full on Mobile) -->
            <div class="col-span-1 lg:col-span-5 flex flex-col justify-between p-space-lg sm:p-space-xl lg:p-space-2xl bg-[#18120e] z-20 border-l border-outline-variant/30">
                
                <!-- Mobile Branding Header (Visible on Mobile) -->
                <div class="lg:hidden flex items-center justify-between pb-3 border-b border-outline-variant/30 mb-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-lg overflow-hidden flex items-center justify-center shadow border border-primary-container/30 bg-surface-container-lowest">
                            <img alt="{{ $comName }}" class="w-full h-full object-cover" src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;">
                        </div>
                        <div>
                            <span class="font-headline-md text-sm text-on-surface font-bold">{{ $comName }}</span>
                            <p class="font-label-sm text-[10px] text-outline uppercase tracking-wider">Cloud Solutions &amp; POS</p>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-primary-container/15 text-secondary font-label-sm text-[10px] font-semibold border border-primary-container/30 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#ff6b00] animate-pulse"></span>
                        ONLINE
                    </span>
                </div>

                <!-- Top Form Header -->
                <div class="space-y-space-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-label-sm text-label-sm uppercase tracking-widest text-[#ff6b00] font-bold">Portal Access</span>
                        <a href="{{ route('saas.pricing') }}" class="px-2.5 py-0.5 rounded-full bg-primary-container/15 hover:bg-primary-container/25 text-secondary hover:text-white font-label-sm text-[11px] font-bold flex items-center gap-1.5 border border-primary-container/30 transition-all text-decoration-none">
                            <span class="material-symbols-outlined text-xs text-[#ff6b00]">sell</span>
                            <span>Pricing Plans &nearr;</span>
                        </a>
                    </div>
                    <h2 class="font-headline-xl text-headline-xl text-on-surface font-bold tracking-tight">Sign In to Portal</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Enter verified administrator credentials to access your branch register and back-office console.
                    </p>
                </div>

                <!-- Authentication Form -->
                <form action="{{ route('login') }}" method="POST" id="portal-login-form" class="space-y-space-md my-auto py-space-md">
                    @csrf

                    <!-- Field 1: Branch ID -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="font-label-md text-label-md text-on-surface font-semibold" for="branch-id">Store / Branch Location</label>
                            <span class="font-label-sm text-label-sm text-[#ff6b00] font-semibold flex items-center gap-1 uppercase tracking-wider">
                                <span class="material-symbols-outlined text-xs">check_circle</span> VERIFIED SYNC
                            </span>
                        </div>
                        <div class="relative flex items-center rounded-lg bg-surface-container-low border border-outline-variant/40 focus-within:border-[#ff6b00] focus-within:ring-1 focus-within:ring-[#ff6b00] transition-all">
                            <span class="material-symbols-outlined absolute left-3.5 text-outline text-body-lg pointer-events-none">storefront</span>
                            <input class="w-full h-[48px] pl-11 pr-3 bg-transparent text-on-surface font-body-md text-body-md focus:outline-none placeholder:text-outline/50" 
                                   id="branch-id" 
                                   name="branch_id"
                                   placeholder="Branch code or name" 
                                   type="text" 
                                   value="BR-4092 (Gulshan Outlet)">
                        </div>
                    </div>

                    <!-- Field 2: Email / Username -->
                    <div class="space-y-1.5">
                        <label class="font-label-md text-label-md text-on-surface font-semibold" for="user-id">Email or Username</label>
                        <div class="relative flex items-center rounded-lg bg-surface-container-low border border-outline-variant/40 focus-within:border-[#ff6b00] focus-within:ring-1 focus-within:ring-[#ff6b00] transition-all">
                            <span class="material-symbols-outlined absolute left-3.5 text-outline text-body-lg pointer-events-none">alternate_email</span>
                            <input class="w-full h-[48px] pl-11 pr-3 bg-transparent text-on-surface font-body-md text-body-md focus:outline-none placeholder:text-outline/50" 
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
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="font-label-md text-label-md text-on-surface font-semibold" for="pass-field">Security Password</label>
                            @if (Route::has('password.request'))
                                <a class="font-label-sm text-label-sm text-[#ff7a1a] hover:text-[#ffb693] transition-colors font-semibold" href="{{ route('password.request') }}">Forgot Password?</a>
                            @else
                                <a class="font-label-sm text-label-sm text-[#ff7a1a] hover:text-[#ffb693] transition-colors font-semibold" href="#">Forgot Password?</a>
                            @endif
                        </div>
                        <div class="relative flex items-center rounded-lg bg-surface-container-low border border-outline-variant/40 focus-within:border-[#ff6b00] focus-within:ring-1 focus-within:ring-[#ff6b00] transition-all">
                            <span class="material-symbols-outlined absolute left-3.5 text-outline text-body-lg pointer-events-none">lock</span>
                            <input class="w-full h-[48px] pl-11 pr-11 bg-transparent text-on-surface font-body-md text-body-md tracking-wider focus:outline-none placeholder:text-outline/50" 
                                   id="pass-field" 
                                   name="password"
                                   placeholder="Enter secure password" 
                                   required="" 
                                   type="password" 
                                   value="{{ $demoPassword }}">
                            <button aria-label="Toggle password visibility" class="absolute right-3.5 text-outline hover:text-on-surface flex items-center justify-center transition-colors cursor-pointer" id="toggle-pwd-btn" type="button">
                                <span class="material-symbols-outlined text-body-lg" id="pwd-icon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Options: Remember & Security Chip -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input checked="" name="remember" class="sr-only peer" id="remember-device" type="checkbox">
                            <div class="w-5 h-5 rounded bg-surface-container-highest border border-outline-variant/40 flex items-center justify-center peer-checked:bg-[#ff6b00] peer-checked:border-[#ff6b00] text-transparent peer-checked:text-white transition-all shadow-sm">
                                <span class="material-symbols-outlined text-sm font-bold">check</span>
                            </div>
                            <span class="font-body-md text-body-md text-on-surface-variant peer-checked:text-on-surface">Remember on this device</span>
                        </label>
                        <span class="font-label-sm text-label-sm text-outline px-2 py-0.5 rounded bg-surface-container-high border border-outline-variant/30 font-mono uppercase tracking-widest">AES-256</span>
                    </div>

                    <!-- Primary CTA Submit Button -->
                    <button class="w-full h-[52px] rounded-lg bg-gradient-to-r from-[#ff7a1a] to-[#ea580c] text-white font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-[0_10px_25px_-5px_rgba(255,107,0,0.4)] hover:shadow-[0_12px_28px_-4px_rgba(255,107,0,0.55)] hover:brightness-110 active:scale-[0.99] transition-all cursor-pointer" id="submit-btn" type="submit">
                        <span id="btn-text">Sign In to Admin</span>
                        <span id="btn-arrow" class="material-symbols-outlined text-title-lg">arrow_forward</span>
                        <svg id="btn-loader" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>

                    <!-- New Merchant Onboarding Banner / Registration Options -->
                    <div class="p-3.5 rounded-xl bg-gradient-to-r from-surface-container-high to-surface-container-highest border border-primary-container/40 flex items-center justify-between gap-3 shadow-lg">
                        <div class="text-left overflow-hidden">
                            <div class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[#ff6b00] text-base">rocket_launch</span>
                                <span class="font-label-md text-xs text-on-surface font-bold truncate">Don't have a shop yet?</span>
                            </div>
                            <p class="font-label-sm text-[11px] text-outline truncate mt-0.5">Start 14-day free trial on your own subdomain</p>
                        </div>
                        <a href="{{ route('saas.signup') }}" class="px-3.5 py-2 rounded-lg bg-gradient-to-r from-[#ff7a1a] to-[#ea580c] hover:brightness-110 text-white font-label-md text-xs font-extrabold shadow-sm transition-all flex items-center gap-1 shrink-0 text-decoration-none">
                            <span>Register Shop</span>
                            <span class="material-symbols-outlined text-xs">arrow_forward</span>
                        </a>
                    </div>

                    <!-- Alternative Fast Terminal Access -->
                    <div class="pt-space-2xs space-y-space-xs">
                        <div class="flex items-center gap-2">
                            <div class="h-px bg-outline-variant/30 flex-1"></div>
                            <span class="font-label-sm text-label-sm uppercase tracking-widest text-outline font-semibold">Or Quick Demo Login</span>
                            <div class="h-px bg-outline-variant/30 flex-1"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-space-xs">
                            <button onclick="autoFillDemo()" class="h-[40px] rounded-lg bg-surface-container-high hover:bg-surface-container-highest border border-outline-variant/30 hover:border-primary-container/40 text-on-surface font-label-md text-label-md flex items-center justify-center gap-2 transition-all cursor-pointer active:scale-95" type="button">
                                <span class="material-symbols-outlined text-[#ff6b00] text-title-md">fingerprint</span>
                                <span>Demo Login</span>
                            </button>
                            <a href="{{ route('saas.pricing') }}" class="h-[40px] rounded-lg bg-surface-container-high hover:bg-surface-container-highest border border-outline-variant/30 hover:border-primary-container/40 text-on-surface font-label-md text-label-md flex items-center justify-center gap-2 transition-all cursor-pointer active:scale-95 text-decoration-none">
                                <span class="material-symbols-outlined text-secondary text-title-md">payments</span>
                                <span>View Plans</span>
                            </a>
                        </div>
                    </div>

                    <!-- Register Peripheral Health Box -->
                    <div class="rounded-lg p-2.5 bg-surface-container-lowest border border-outline-variant/30 flex items-center gap-2.5">
                        <span class="relative flex h-2 w-2 shrink-0">
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[#ff6b00]"></span>
                        </span>
                        <p class="font-label-sm text-label-sm text-on-surface-variant truncate">
                            <span class="text-on-surface font-semibold">Counter Register #01</span> — Receipt Printer • Barcode Scanner Ready
                        </p>
                    </div>
                </form>

                <!-- Footer Help, Direct Lines & Release Version -->
                <div class="pt-space-sm space-y-space-xs border-t border-outline-variant/30">
                    <div class="flex flex-wrap items-center justify-between gap-y-1 font-label-sm text-label-sm text-on-surface-variant">
                        <div class="flex items-center gap-3">
                            <a class="flex items-center gap-1 text-on-surface-variant hover:text-[#ff8c3a] transition-colors" href="tel:01721551970">
                                <span class="material-symbols-outlined text-sm text-[#ff6b00]">call</span>
                                <span>01721551970</span>
                            </a>
                            <span class="text-outline">/</span>
                            <a class="flex items-center gap-1 text-on-surface-variant hover:text-[#ff8c3a] transition-colors" href="https://wa.me/8801575424059" target="_blank" rel="noopener noreferrer">
                                <span class="material-symbols-outlined text-sm text-[#ff6b00]">chat</span>
                                <span>01575424059</span>
                            </a>
                        </div>
                        <div class="flex items-center gap-2 text-outline">
                            <a class="hover:text-on-surface transition-colors" href="#">Terms</a>
                            <span>•</span>
                            <a class="hover:text-on-surface transition-colors" href="#">Privacy</a>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-outline font-label-sm text-label-sm">
                        <span>{{ $comName }} ™ Enterprise Edition</span>
                        <span class="font-mono text-primary font-medium">v3.4 Pro</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<!-- Scripts -->
<script src="{{ asset('backend') }}/js/jquery.min.js"></script>
{!! ToastMagic::scripts() !!}

<script>
    (function() {
        // Interactive Password Visibility Toggle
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
                if (btnText) btnText.textContent = 'Authenticating...';
                if (btnArrow) btnArrow.classList.add('hidden');
                if (btnLoader) btnLoader.classList.remove('hidden');
            });
        }
    })();

    // Quick Credential Auto Filler Helper
    function autoFillDemo() {
        const userInput = document.getElementById('user-id');
        const passInput = document.getElementById('pass-field');
        if (userInput && passInput) {
            userInput.value = 'demopos@smcloud.com';
            passInput.value = '12345678';
            
            userInput.parentElement.classList.add('border-[#ff6b00]', 'ring-1', 'ring-[#ff6b00]');
            passInput.parentElement.classList.add('border-[#ff6b00]', 'ring-1', 'ring-[#ff6b00]');
            setTimeout(() => {
                userInput.parentElement.classList.remove('border-[#ff6b00]', 'ring-1', 'ring-[#ff6b00]');
                passInput.parentElement.classList.remove('border-[#ff6b00]', 'ring-1', 'ring-[#ff6b00]');
            }, 500);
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