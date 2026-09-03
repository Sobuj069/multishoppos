<!DOCTYPE html>
<html class="h-full bg-slate-950" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ get_setting('com_name') ?: 'MultiShop POS' }} — Enterprise Sign In Portal</title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ (!empty(get_setting('system_icon')))?url('uploads/logo/'.get_setting('system_icon')):url('backend/images/no_images.png') }}">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS v3 -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- ToastMagic CSS -->
    {!! ToastMagic::styles() !!}

    <!-- Custom Aesthetics & Glow Styles with Rich Keyframe Animations -->
    <style data-purpose="custom-decorations">
        .glow-radial {
            background: radial-gradient(circle at 30% 20%, rgba(99, 102, 241, 0.18), transparent 45%),
                        radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.15), transparent 50%);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 9999px;
        }
        .glass-dark {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        /* ── Rich Keyframe Animations ── */
        @keyframes floatAura {
            0%, 100% {
                transform: translate(0, 0) scale(1);
                opacity: 0.25;
            }
            50% {
                transform: translate(25px, 20px) scale(1.15);
                opacity: 0.4;
            }
        }

        @keyframes floatAuraReverse {
            0%, 100% {
                transform: translate(0, 0) scale(1);
                opacity: 0.2;
            }
            50% {
                transform: translate(-20px, -25px) scale(1.18);
                opacity: 0.35;
            }
        }

        @keyframes gradientShimmer {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes fadeInSlideUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInSlideLeft {
            from {
                opacity: 0;
                transform: translateX(28px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes buttonShimmer {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(200%);
            }
        }

        @keyframes softPulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.35);
            }
            50% {
                box-shadow: 0 0 0 8px rgba(99, 102, 241, 0);
            }
        }

        /* ── Applied Animation Classes ── */
        .animate-aura-1 {
            animation: floatAura 9s ease-in-out infinite;
        }

        .animate-aura-2 {
            animation: floatAuraReverse 11s ease-in-out infinite;
        }

        .animate-shimmer-text {
            background-size: 200% 200%;
            animation: gradientShimmer 5s ease infinite;
        }

        .anim-fade-up {
            opacity: 0;
            animation: fadeInSlideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .anim-fade-left {
            opacity: 0;
            animation: fadeInSlideLeft 0.85s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .anim-delay-100 { animation-delay: 0.1s; }
        .anim-delay-200 { animation-delay: 0.2s; }
        .anim-delay-300 { animation-delay: 0.3s; }
        .anim-delay-400 { animation-delay: 0.4s; }
        .anim-delay-500 { animation-delay: 0.5s; }

        .btn-shimmer-wrap {
            position: relative;
            overflow: hidden;
        }

        .btn-shimmer-wrap::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-100%);
            animation: buttonShimmer 4s ease-in-out infinite;
        }

        .interactive-card {
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .interactive-card:hover {
            transform: translateY(-4px) scale(1.01);
            border-color: rgba(99, 102, 241, 0.55);
            box-shadow: 0 12px 30px -8px rgba(99, 102, 241, 0.25);
        }

        .interactive-pill {
            transition: all 0.3s ease;
        }

        .interactive-pill:hover {
            transform: translateY(-2px);
            border-color: rgba(99, 102, 241, 0.6);
            background: rgba(15, 23, 42, 0.95);
        }
    </style>
</head>

<body class="h-full font-sans antialiased text-slate-100 bg-slate-950 selection:bg-indigo-500 selection:text-white overflow-x-hidden">

@php
    $systemLogo = (!empty(get_setting('system_logo')))?url('uploads/logo/'.get_setting('system_logo')):url('backend/images/no_images.png');
    $showcaseBg = !empty(get_setting('login_bg')) ? url('uploads/logo/' . get_setting('login_bg')) : asset('backend/images/stitch_pos_bg.jpg');
    $comName = get_setting('com_name') ?: 'MultiShop POS';
@endphp

<!-- BEGIN: MasterLayout -->
<main class="min-h-full flex flex-col lg:flex-row overflow-hidden relative">

    <!-- BEGIN: LeftHeroShowcase -->
    <section class="lg:w-[56%] xl:w-[58%] bg-slate-950 relative flex flex-col justify-between p-8 sm:p-12 lg:p-14 border-b lg:border-b-0 lg:border-r border-slate-800/80 overflow-hidden glow-radial" 
             data-purpose="brand-showcase" 
             style="background-image: url('{{ $showcaseBg }}'); background-size: cover; background-position: center center;">
        
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-slate-950/70 z-0 pointer-events-none"></div>

        <!-- Animated Background Ambient Aura -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/25 rounded-full blur-3xl pointer-events-none animate-aura-1"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-purple-600/20 rounded-full blur-3xl pointer-events-none animate-aura-2"></div>

        <!-- Top Brand Header -->
        <div class="relative z-10">
            <div class="flex items-center gap-4 mb-6 anim-fade-up">
                <div class="h-12 w-12 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-purple-500 p-[1px] shadow-lg shadow-indigo-500/20 hover:scale-105 transition-transform duration-300">
                    <div class="h-full w-full bg-slate-900 rounded-[11px] flex items-center justify-center p-1.5 overflow-hidden">
                        @if(!empty(get_setting('system_logo')))
                            <img src="{{ $systemLogo }}" alt="Logo" class="h-full w-full object-contain">
                        @else
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                                <path d="M3 6h18"></path>
                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                            </svg>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-xl font-bold tracking-tight text-white">{{ $comName }}</h1>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">Enterprise</span>
                    </div>
                    <p class="text-xs text-slate-400 font-medium tracking-wide uppercase mt-0.5">Cloud Retail Architecture</p>
                </div>
            </div>

            <!-- Tag badge -->
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-slate-900/90 border border-slate-700/70 text-slate-300 backdrop-blur-md mb-6 anim-fade-up anim-delay-100 hover:border-indigo-500/50 transition-colors">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span>MULTI-BRANCH CLOUD ARCHITECTURE</span>
            </div>

            <!-- Headline & Copy -->
            <div class="max-w-2xl anim-fade-up anim-delay-200">
                <h2 class="text-3xl sm:text-4xl xl:text-5xl font-extrabold tracking-tight text-white leading-[1.15]">
                    Smart, Accelerated &amp; <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-300 to-indigo-200 animate-shimmer-text">Unified Store Operations.</span>
                </h2>
                <p class="mt-4 text-sm sm:text-base text-slate-400 leading-relaxed max-w-xl">
                    Real-time multi-terminal inventory sync, rapid touch-first POS checkout, automated fiscal accounting, and multi-branch live intelligence designed for modern retail scales.
                </p>
            </div>
        </div>

        <!-- Center Visual Card (POS Hardware Snapshot) -->
        <div class="relative z-10 my-8 max-w-2xl anim-fade-up anim-delay-300">
            <div class="flex flex-wrap gap-3 mb-4">
                <span class="interactive-pill inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-950/80 text-indigo-300 border border-indigo-500/30 backdrop-blur-md shadow-lg">
                    <svg class="w-4 h-4 text-indigo-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    Sub-second Barcode Processing
                </span>
                <span class="interactive-pill inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-medium bg-slate-950/80 text-emerald-300 border border-emerald-500/30 backdrop-blur-md shadow-lg">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    Dual Display Support
                </span>
            </div>
            
            <div class="grid sm:grid-cols-2 gap-3">
                <div class="interactive-card p-3.5 rounded-xl border border-slate-700/60 bg-slate-950/80 backdrop-blur-md hover:bg-slate-900/90 flex items-start gap-3 shadow-lg">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600/20 text-indigo-400 flex items-center justify-center shrink-0 mt-0.5 border border-indigo-500/20 group-hover:rotate-6 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-semibold text-white">Instant POS &amp; Offline Billing</h4>
                        <p class="text-[11px] text-slate-300 mt-0.5 leading-normal">Seamless cash register resilience with offline transactional queuing.</p>
                    </div>
                </div>

                <div class="interactive-card p-3.5 rounded-xl border border-slate-700/60 bg-slate-950/80 backdrop-blur-md hover:bg-slate-900/90 flex items-start gap-3 shadow-lg">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-500/20 group-hover:rotate-6 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-semibold text-white">Multi-Branch Live Stock Sync</h4>
                        <p class="text-[11px] text-slate-300 mt-0.5 leading-normal">Inter-branch transfers, warehouse audits, and auto replenishment.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Platform Status Bar -->
        <div class="relative z-10 flex items-center justify-between pt-4 border-t border-slate-800/80 text-xs text-slate-400 anim-fade-up anim-delay-400">
            <div class="flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span>All Branch Gateways Operational</span>
            </div>
            <span class="text-slate-500 hidden sm:inline">SLA 99.99% Cloud Uptime</span>
        </div>
    </section>
    <!-- END: LeftHeroShowcase -->

    <!-- BEGIN: RightAuthPortal -->
    <section class="lg:w-[44%] xl:w-[42%] bg-slate-900/70 relative flex flex-col justify-between p-6 sm:p-10 lg:p-14 overflow-y-auto custom-scrollbar anim-fade-left" data-purpose="sign-in-panel">
        
        <!-- Subtle top corner light -->
        <div class="absolute top-0 right-0 w-72 h-72 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none animate-aura-1"></div>

        <!-- Content Container -->
        <div class="w-full max-w-md mx-auto my-auto relative z-10 py-6">
            
            <!-- Mobile Brand Title (visible small screens) -->
            <div class="flex flex-col items-center text-center mb-8 lg:hidden anim-fade-up">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-purple-600 p-[1px] shadow-lg shadow-indigo-500/20 mb-3">
                    <div class="w-full h-full bg-slate-950 rounded-[15px] flex items-center justify-center p-2 overflow-hidden">
                        @if(!empty(get_setting('system_logo')))
                            <img src="{{ $systemLogo }}" alt="Logo" class="h-full w-full object-contain">
                        @else
                            <svg class="w-7 h-7 text-indigo-400" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24">
                                <rect height="14" rx="2" width="20" x="2" y="5"></rect>
                                <line x1="2" x2="22" y1="10" y2="10"></line>
                            </svg>
                        @endif
                    </div>
                </div>
                <h2 class="text-xl font-bold tracking-tight text-white">{{ $comName }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">Cloud Retail &amp; Enterprise Management</p>
            </div>

            <!-- Sign-in Header -->
            <div class="mb-8 anim-fade-up anim-delay-100">
                <h3 class="text-2xl font-bold tracking-tight text-white">Sign In to Portal</h3>
                <p class="text-xs text-slate-400 mt-1.5 leading-normal">
                    Enter your verified administrator credentials to access your branch register and back-office console.
                </p>
            </div>

            <!-- Sign-in Form -->
            <form action="{{ route('login') }}" method="POST" id="loginForm" class="space-y-5 anim-fade-up anim-delay-200" data-purpose="auth-form">
                @csrf

                <!-- Email / Username Input -->
                <div class="group">
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5 tracking-wide group-focus-within:text-indigo-400 transition-colors" for="email-input">Email or Username</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-400 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <input class="block w-full rounded-xl bg-slate-950/80 border border-slate-700/80 pl-10 pr-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-slate-950 transition-all duration-300 tracking-normal" 
                               id="email-input" 
                               name="email"
                               placeholder="admin@multishop.com" 
                               required="" 
                               autofocus
                               type="text" 
                               value="{{ env('APP_MODE') == 'demo' ? 'johirulsobuj03@gmail.com' : old('email') }}">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="group">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-300 tracking-wide group-focus-within:text-indigo-400 transition-colors" for="password-input">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-medium text-indigo-400 hover:text-indigo-300 transition-colors" href="{{ route('password.request') }}">Forgot Password?</a>
                        @endif
                    </div>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-400 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </div>
                        <input class="block w-full rounded-xl bg-slate-950/80 border border-slate-700/80 pl-10 pr-10 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-slate-950 transition-all duration-300 tracking-widest" 
                               id="password-input" 
                               name="password"
                               placeholder="••••••••••••" 
                               required="" 
                               type="password" 
                               value="{{ env('APP_MODE') == 'demo' ? '12345678' : '' }}">
                        
                        <!-- Password Toggle Button -->
                        <button aria-label="Toggle password visibility" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-indigo-400 focus:outline-none transition-colors" id="toggle-password" type="button">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="eyeIcon">
                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer group select-none">
                        <input checked="" name="remember" class="w-4 h-4 rounded border-slate-700 bg-slate-950 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-900 transition-colors cursor-pointer" type="checkbox">
                        <span class="text-xs text-slate-400 group-hover:text-slate-200 transition-colors">Remember on this device</span>
                    </label>
                </div>

                <!-- Primary Submit Button -->
                <button id="loginBtn" class="btn-shimmer-wrap w-full py-3 px-4 rounded-xl bg-gradient-to-r from-indigo-600 via-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm shadow-lg shadow-indigo-600/30 hover:shadow-indigo-600/50 transition-all duration-300 transform active:scale-[0.98] flex items-center justify-center gap-2 group cursor-pointer" type="submit">
                    <span id="btnText">Sign In to Admin</span>
                    <svg id="btnArrow" class="w-4 h-4 transform group-hover:translate-x-1.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    <svg id="btnLoader" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </button>
            </form>

            <!-- BEGIN: DemoCredentialsBlock -->
            @if (env('APP_MODE') == 'demo')
                <div class="mt-8 pt-6 border-t border-slate-800/80 anim-fade-up anim-delay-300" data-purpose="demo-quick-auth">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Demo Credentials</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20">
                            1-Click Login
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <!-- Super Admin Demo Button -->
                        <button class="interactive-card flex items-center justify-center gap-2 py-2 px-3 rounded-lg bg-slate-950/70 border border-slate-800 hover:border-indigo-500/50 hover:bg-slate-800/60 text-slate-300 hover:text-white transition-all text-xs font-medium group shadow-sm cursor-pointer" onclick="fillCredentials('johirulsobuj03@gmail.com', '12345678')" type="button">
                            <svg class="w-3.5 h-3.5 text-indigo-400 group-hover:scale-125 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <span>Super Admin</span>
                        </button>
                        <!-- Branch Manager Demo Button -->
                        <button class="interactive-card flex items-center justify-center gap-2 py-2 px-3 rounded-lg bg-slate-950/70 border border-slate-800 hover:border-indigo-500/50 hover:bg-slate-800/60 text-slate-300 hover:text-white transition-all text-xs font-medium group shadow-sm cursor-pointer" onclick="fillCredentials('branch@pos.com', '12345678')" type="button">
                            <svg class="w-3.5 h-3.5 text-purple-400 group-hover:scale-125 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <span>Branch Manager</span>
                        </button>
                    </div>
                </div>
            @endif
            <!-- END: DemoCredentialsBlock -->

        </div>

        <!-- Footer & Help Links -->
        <footer class="relative z-10 pt-6 mt-4 border-t border-slate-800/60 flex flex-wrap items-center justify-between text-xs text-slate-500 gap-3 anim-fade-up anim-delay-400" data-purpose="auth-footer">
            <!-- WhatsApp Support Link -->
            <a class="inline-flex items-center gap-1.5 text-slate-400 hover:text-emerald-400 hover:-translate-y-0.5 transition-all" href="https://wa.me/8801784159071" rel="noopener noreferrer" target="_blank">
                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"></path>
                </svg>
                <span>WhatsApp Support</span>
            </a>

            <!-- System Version -->
            <span class="font-mono text-[11px] text-slate-500">{{ $comName }} v3.4 Pro</span>

            <!-- Links -->
            <div class="flex items-center gap-3 text-[11px]">
                <a class="hover:text-slate-400 transition-colors" href="#">Terms</a>
                <span>•</span>
                <a class="hover:text-slate-400 transition-colors" href="#">Privacy</a>
            </div>
        </footer>
    </section>
    <!-- END: RightAuthPortal -->

</main>
<!-- END: MasterLayout -->

<!-- Scripts -->
<script src="{{ asset('backend') }}/js/jquery.min.js"></script>
{!! ToastMagic::scripts() !!}

<!-- BEGIN: InteractiveScripts -->
<script data-purpose="auth-interactions">
    // Quick Credential auto-filler for instant demo testing
    function fillCredentials(email, password) {
        const emailInput = document.getElementById('email-input');
        const passwordInput = document.getElementById('password-input');
        if (emailInput && passwordInput) {
            emailInput.value = email;
            passwordInput.value = password;
            
            // Brief visual focus effect
            emailInput.classList.add('ring-2', 'ring-indigo-500');
            setTimeout(() => {
                emailInput.classList.remove('ring-2', 'ring-indigo-500');
            }, 400);
        }
    }

    // Toggle password reveal handler
    const toggleBtn = document.getElementById('toggle-password');
    const pwdInput = document.getElementById('password-input');

    if (toggleBtn && pwdInput) {
        toggleBtn.addEventListener('click', () => {
            const isPassword = pwdInput.getAttribute('type') === 'password';
            pwdInput.setAttribute('type', isPassword ? 'text' : 'password');
            pwdInput.classList.toggle('tracking-widest', !isPassword);
        });
    }

    // Form submit loading state
    document.getElementById('loginForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('loginBtn');
        const text = document.getElementById('btnText');
        const arrow = document.getElementById('btnArrow');
        const loader = document.getElementById('btnLoader');
        
        btn.disabled = true;
        btn.classList.add('opacity-80', 'cursor-not-allowed');
        text.innerText = "Signing in...";
        if (arrow) arrow.classList.add('hidden');
        if (loader) loader.classList.remove('hidden');
    });

    // Toast notifications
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
<!-- END: InteractiveScripts -->

</body>
</html>
