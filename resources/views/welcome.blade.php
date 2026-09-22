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
    $primaryPhone = explode(',', $comPhone)[0] ?? '01721551970';
    $cleanPhone = preg_replace('/[^0-9]/', '', $primaryPhone);
    if (!str_starts_with($cleanPhone, '880') && str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '88' . $cleanPhone;
    } elseif (!str_starts_with($cleanPhone, '880')) {
        $cleanPhone = '8801721551970';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta content="web_standard" name="shell-type"/>
    <title>{{ $comName }} — All-in-One Cloud POS, Single Shop, Multi-Outlet &amp; eCommerce Platform</title>
    <meta name="description" content="Build and scale your single shop retail, multi-shop outlet sales, counter POS billing, inventory, couriers &amp; online store with {{ $comName }} Cloud POS." />
    <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <style>
        @layer base {
            html, body { margin: 0; padding: 0; }
            body { overscroll-behavior: none; }
            main > :first-child { margin-top: 0 !important; }
            main > :last-child { margin-bottom: 0 !important; }
        }
        ::-webkit-scrollbar { display: none; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Traveling packets along the connectors */
        @keyframes sst-flow { 
            0% { left: -6%; opacity: 0; } 
            12% { opacity: 1; } 
            88% { opacity: 1; } 
            100% { left: 102%; opacity: 0; } 
        }
        .sst-dot { 
            position: absolute; 
            top: 50%; 
            margin-top: -3.5px; 
            height: 7px; 
            width: 7px; 
            border-radius: 9999px; 
            animation: sst-flow 2.4s linear infinite; 
        }

        /* Old-way packet: travels halfway, breaks, flashes out */
        @keyframes sst-blocked { 
            0% { left: -6%; opacity: 0; } 
            12% { opacity: 1; } 
            46% { left: 46%; opacity: 1; transform: scale(1); } 
            54% { left: 48%; opacity: 1; transform: scale(1.9); } 
            62% { left: 48%; opacity: 0; transform: scale(.4); } 
            100% { left: 48%; opacity: 0; } 
        }
        .sst-dot-blocked { 
            position: absolute; 
            top: 50%; 
            margin-top: -3.5px; 
            height: 7px; 
            width: 7px; 
            border-radius: 9999px; 
            animation: sst-blocked 3.4s linear infinite; 
        }

        /* Breathing glow on the Core */
        @keyframes sst-breathe { 
            0%, 100% { box-shadow: 0 0 0 0 rgba(234, 88, 12, 0.45); } 
            50% { box-shadow: 0 0 0 16px rgba(234, 88, 12, 0); } 
        }
        .sst-core { 
            animation: sst-breathe 2.6s ease-in-out infinite; 
        }

        /* Feature pills hover and rise */
        @keyframes sst-rise { 
            from { opacity: 0; transform: translateX(10px); } 
            to { opacity: 1; transform: translateX(0); } 
        }
        .sst-feature { 
            animation: sst-rise .6s cubic-bezier(.21,.6,.35,1) both; 
        }
        /* Vertical traveling packet for mobile flow */
        @keyframes sst-flow-v { 
            0% { top: -10%; opacity: 0; } 
            20% { opacity: 1; } 
            80% { opacity: 1; } 
            100% { top: 105%; opacity: 0; } 
        }
        .sst-dot-v { 
            position: absolute; 
            left: 50%; 
            margin-left: -3.5px; 
            height: 7px; 
            width: 7px; 
            border-radius: 9999px; 
            background: #ea580c;
            box-shadow: 0 0 8px #ea580c;
            animation: sst-flow-v 1.6s linear infinite; 
        }

        /* ================= PROJECT CARD & FRAME ANIMATIONS ================= */
        .project-card-3d {
            perspective: 1200px;
            transform-style: preserve-3d;
            will-change: transform;
        }
        .project-card-inner {
            transform-style: preserve-3d;
            transition: transform 0.15s ease-out;
            position: relative;
        }
        .project-card-glare {
            position: absolute;
            inset: 0;
            pointer-events: none;
            border-radius: inherit;
            background: radial-gradient(circle 380px at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(255, 255, 255, 0.35), transparent 70%);
            opacity: 0;
            transition: opacity 0.35s ease;
            z-index: 25;
        }
        .project-card-3d:hover .project-card-glare {
            opacity: 1;
        }
        .project-frame-screen {
            position: relative;
            height: 210px;
            width: 100%;
            overflow: hidden;
            background-color: #0f172a;
        }
        .project-scroll-img {
            width: 100%;
            height: auto;
            min-height: 100%;
            display: block;
            transform: translateY(0%);
            transition: transform 6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            will-change: transform;
        }
        .project-frame-screen:hover .project-scroll-img,
        .project-card-3d:hover .project-scroll-img {
            transform: translateY(calc(-100% + 210px));
        }
        .project-scan-badge {
            position: absolute;
            bottom: 8px;
            right: 8px;
            z-index: 20;
            pointer-events: none;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .project-frame-screen:hover .project-scan-badge,
        .project-card-3d:hover .project-scan-badge {
            opacity: 0;
            transform: translateY(4px);
        }
        .project-scanner-beam {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.8), #ffffff, rgba(99, 102, 241, 0.8), transparent);
            box-shadow: 0 0 14px 2px rgba(99, 102, 241, 0.75);
            opacity: 0;
            pointer-events: none;
            z-index: 22;
        }
        .project-frame-screen:hover .project-scanner-beam {
            opacity: 1;
            animation: project-scan-loop 2.8s ease-in-out infinite;
        }
        @keyframes project-scan-loop {
            0% { top: 0%; opacity: 0; }
            15% { opacity: 1; }
            85% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        .project-reveal {
            opacity: 0;
            transform: translateY(35px) scale(0.97);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .project-reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Hotspot Pins */
        .hotspot-pin {
            position: absolute;
            width: 22px;
            height: 22px;
            border-radius: 9999px;
            background: rgba(79, 70, 229, 0.9);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7);
            animation: hotspot-pulse 2s infinite;
            cursor: pointer;
            z-index: 24;
            transition: transform 0.2s ease;
        }
        .hotspot-pin:hover {
            transform: scale(1.15);
            background: #4338ca;
        }
        @keyframes hotspot-pulse {
            0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(79, 70, 229, 0); }
            100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
        }

        /* Custom Modern Range Sliders */
        input[type=range].modern-slider {
            -webkit-appearance: none;
            appearance: none;
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 9999px;
            outline: none;
            transition: background 0.2s ease;
        }
        input[type=range].modern-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #3525cd;
            border: 3px solid #ffffff;
            box-shadow: 0 2px 8px rgba(53, 37, 205, 0.35);
            cursor: pointer;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        input[type=range].modern-slider::-webkit-slider-thumb:hover {
            transform: scale(1.2);
            background: #ff6a00;
        }
        input[type=range].modern-slider::-moz-range-thumb {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #3525cd;
            border: 3px solid #ffffff;
            box-shadow: 0 2px 8px rgba(53, 37, 205, 0.35);
            cursor: pointer;
        }

        /* Mobile Viewport Simulation for Project Cards */
        .project-frame-screen.is-mobile-view {
            max-width: 260px;
            margin: 0 auto;
            border-radius: 16px;
            border: 4px solid #1e293b;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        }

        @media (prefers-reduced-motion: reduce) { 
            .sst-dot, .sst-dot-blocked, .sst-dot-v, .sst-core, .sst-feature, .project-scroll-img, .project-reveal, .project-scanner-beam, .hotspot-pin { animation: none; transition: none; } 
        }
    </style>

    <!-- Tailwind Config with Custom System Design Tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-primary": "#ffffff",
                        "secondary-container": "#ff6a00",
                        "surface": "#faf8ff",
                        "surface-variant": "#dae2fd",
                        "on-tertiary-fixed": "#002113",
                        "outline": "#777587",
                        "on-secondary": "#ffffff",
                        "surface-canvas": "#F8F9FF",
                        "on-primary-container": "#dad7ff",
                        "surface-container-high": "#e2e7ff",
                        "surface-container-low": "#f2f3ff",
                        "primary-container": "#4f46e5",
                        "surface-container-lowest": "#ffffff",
                        "indigo-electric": "#6366F1",
                        "on-surface": "#131b2e",
                        "error-container": "#ffdad6",
                        "primary-fixed": "#e2dfff",
                        "surface-container": "#eaedff",
                        "on-background": "#131b2e",
                        "tertiary-container": "#006e4b",
                        "on-secondary-fixed": "#351000",
                        "background": "#faf8ff",
                        "on-primary-fixed-variant": "#3323cc",
                        "primary-fixed-dim": "#c3c0ff",
                        "secondary": "#a14000",
                        "error": "#ba1a1a",
                        "secondary-fixed": "#ffdbcc",
                        "outline-variant": "#c7c4d8",
                        "inverse-surface": "#283044",
                        "tertiary-fixed-dim": "#4edea3",
                        "surface-tint": "#4d44e3",
                        "on-secondary-fixed-variant": "#7b2f00",
                        "on-primary-fixed": "#0f0069",
                        "on-tertiary-fixed-variant": "#005236",
                        "on-secondary-container": "#571f00",
                        "border-subtle": "#E2E8F0",
                        "secondary-fixed-dim": "#ffb694",
                        "surface-bright": "#faf8ff",
                        "on-tertiary-container": "#67f4b7",
                        "tertiary-fixed": "#6ffbbe",
                        "tertiary": "#005338",
                        "inverse-primary": "#c3c0ff",
                        "surface-container-highest": "#dae2fd",
                        "surface-card": "#FFFFFF",
                        "inverse-on-surface": "#eef0ff",
                        "on-tertiary": "#ffffff",
                        "on-error": "#ffffff",
                        "slate-subtle": "#94A3B8",
                        "slate-body": "#475569",
                        "on-surface-variant": "#464555",
                        "primary": "#3525cd",
                        "surface-dim": "#d2d9f4",
                        "on-error-container": "#93000a"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "margin-desktop": "5rem",
                        "space-3xl": "6rem",
                        "space-2xl": "4rem",
                        "space-sm": "0.5rem",
                        "space-lg": "1.5rem",
                        "space-xl": "2.5rem",
                        "space-xs": "0.25rem",
                        gutter: "1.5rem",
                        "gutter-desktop": "2rem",
                        "space-md": "1rem",
                        margin: "1.5rem"
                    },
                    fontFamily: {
                        "headline-lg": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-xl-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "headline-md": ["Plus Jakarta Sans", "sans-serif"],
                        "body-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "body-md": ["Plus Jakarta Sans", "sans-serif"],
                        "display-hero-mobile": ["Plus Jakarta Sans", "sans-serif"],
                        "label-sm": ["Plus Jakarta Sans", "sans-serif"],
                        "label-md": ["Plus Jakarta Sans", "sans-serif"],
                        "display-hero": ["Plus Jakarta Sans", "sans-serif"],
                        caption: ["Plus Jakarta Sans", "sans-serif"],
                        "headline-xl": ["Plus Jakarta Sans", "sans-serif"],
                        "body-xl": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    fontSize: {
                        "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "headline-xl-mobile": ["30px", { lineHeight: "38px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "headline-sm": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "headline-md": ["24px", { lineHeight: "32px", letterSpacing: "-0.015em", fontWeight: "600" }],
                        "body-sm": ["14px", { lineHeight: "20px", letterSpacing: "0.005em", fontWeight: "400" }],
                        "body-md": ["16px", { lineHeight: "24px", letterSpacing: "0em", fontWeight: "400" }],
                        "display-hero-mobile": ["38px", { lineHeight: "44px", letterSpacing: "-0.02em", fontWeight: "800" }],
                        "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "600" }],
                        "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "600" }],
                        "display-hero": ["60px", { lineHeight: "68px", letterSpacing: "-0.03em", fontWeight: "800" }],
                        caption: ["11px", { lineHeight: "14px", letterSpacing: "0.03em", fontWeight: "500" }],
                        "headline-xl": ["44px", { lineHeight: "52px", letterSpacing: "-0.025em", fontWeight: "700" }],
                        "body-xl": ["18px", { lineHeight: "28px", letterSpacing: "-0.005em", fontWeight: "400" }]
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface antialiased selection:bg-primary-container selection:text-on-primary">

    <!-- ================= STICKY HEADER ================= -->
    <header class="fixed top-0 left-0 w-full z-50 bg-surface-card/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(19,27,46,0.05)] border-b border-border-subtle/80">
        <div class="h-16 sm:h-20 max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-3 sm:gap-6">
                <a class="flex items-center group py-1" href="{{ url('/') }}" title="{{ $comName }}">
                    <img alt="{{ $comName }}" class="h-9 sm:h-12 md:h-14 w-auto object-contain max-h-16 transition-transform hover:scale-105" src="{{ $systemLogo }}"/>
                </a>
                <nav class="hidden xl:flex items-center gap-6" data-active-classes="text-primary font-label-md">
                    <a aria-current="page" class="transition-colors text-primary font-label-md" href="{{ url('/') }}">Home</a>
                    <div class="relative group py-2">
                        <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors flex items-center gap-1" href="#solutions">
                            Solutions
                            <span class="material-symbols-outlined text-[16px]">expand_more</span>
                        </a>
                        <div class="absolute top-full left-0 hidden group-hover:flex flex-col w-56 p-2 bg-surface-card rounded-xl shadow-[0_16px_32px_-8px_rgba(79,70,229,0.12)] border border-border-subtle">
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="#solutions">Single Shop POS</a>
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="#solutions">Multi-Shop Outlets</a>
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="#solutions">Mobile App</a>
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="#solutions">ERP Integration</a>
                        </div>
                    </div>
                    <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="#modules-grid">Features</a>
                    <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="#projects">Projects</a>
                    <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="#hardware-section">Hardware &amp; Devices</a>
                    <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="{{ route('saas.pricing') }}">Pricing</a>
                    <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" href="#contact-us">Contact Us</a>
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-4">
                <a class="hidden sm:inline-flex items-center px-4 py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ route('login') }}">Login</a>
                <a class="hidden sm:inline-flex items-center px-5 py-2.5 rounded-lg font-label-md text-label-md text-on-primary bg-gradient-to-r from-primary-container via-indigo-electric to-secondary-container shadow-[0_2px_8px_rgba(79,70,229,0.25)] hover:shadow-[0_8px_20px_rgba(255,106,0,0.3)] transition-all transform hover:-translate-y-0.5" href="{{ route('saas.signup') }}">Start 14-Day Free Trial</a>
                
                @auth
                    <a href="{{ url('/dashboard') }}" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 hover:scale-105 transition-transform" title="Go to Dashboard">
                        <span class="material-symbols-outlined text-on-primary text-[18px]">dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 hover:scale-105 transition-transform" title="Login">
                        <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                    </a>
                @endauth

                <!-- Mobile Menu Toggle Button -->
                <button type="button" onclick="toggleMobileMenu()" class="xl:hidden p-2 rounded-lg text-on-surface hover:bg-surface-container transition-colors focus:outline-none focus:ring-2 focus:ring-primary/40" aria-label="Toggle Navigation">
                    <span class="material-symbols-outlined text-[26px]">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer Dropdown -->
        <div id="mobile-menu" class="hidden xl:hidden bg-surface-card border-t border-border-subtle px-4 py-4 space-y-2 shadow-2xl animate-in slide-in-from-top duration-200">
            <a href="{{ url('/') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg bg-surface-container-low text-primary font-bold text-sm">Home</a>
            <a href="#solutions" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-low text-sm font-semibold">Solutions</a>
            <a href="#modules-grid" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-low text-sm font-semibold">Features</a>
            <a href="#projects" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-low text-sm font-semibold">Live Projects</a>
            <a href="#hardware-section" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-low text-sm font-semibold">Hardware &amp; Devices</a>
            <a href="{{ route('saas.pricing') }}" class="block px-3.5 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-low text-sm font-semibold">Pricing</a>
            <a href="{{ route('login') }}" class="block px-3.5 py-2.5 rounded-lg text-on-surface font-bold text-sm bg-surface-container-low border border-border-subtle flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary">login</span>
                Merchant Login
            </a>
            <a href="#contact-us" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-low text-sm font-semibold">Contact Us</a>
            <div class="pt-2 border-t border-border-subtle">
                <a href="{{ route('saas.signup') }}" class="w-full text-center px-4 py-3 rounded-xl bg-primary-container text-on-primary font-bold text-sm block shadow-md">Start 14-Day Free Trial</a>
            </div>
        </div>
    </header>

    <main class="w-full pt-16 sm:pt-20 bg-surface min-h-[calc(100vh-80px)]">
        <div class="flex flex-col w-full">

            <!-- ================= HERO SECTION ================= -->
            <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-6 pb-16 sm:pt-10 sm:pb-20 lg:pt-14 lg:pb-28">
                <!-- Ambient Specular Glow Elements -->
                <div class="absolute top-0 right-1/4 w-72 sm:w-96 h-72 sm:h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none -z-0"></div>
                <div class="absolute bottom-10 left-10 w-60 sm:w-80 h-60 sm:h-80 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none -z-0"></div>
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    
                    <!-- Announcement Eyebrow Pill -->
                    <div class="flex justify-center mb-4 sm:mb-6">
                        <div class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 rounded-full bg-surface-card/90 shadow-sm border border-border-subtle/50 max-w-full text-center">
                            <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full bg-tertiary animate-pulse shrink-0"></span>
                            <span class="font-label-sm text-[11px] sm:text-xs text-primary font-bold tracking-wide uppercase truncate">
                                ⚡ Bangladesh's #1 Cloud POS &amp; eCommerce Operating System
                            </span>
                            <span class="material-symbols-outlined text-[14px] sm:text-[16px] text-primary shrink-0">arrow_forward</span>
                        </div>
                    </div>

                    <!-- Main Headline & Bilingual Subtitle -->
                    <div class="text-center max-w-4xl mx-auto space-y-3 sm:space-y-4 mb-8 sm:mb-10">
                        <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-6xl text-on-surface font-extrabold tracking-tight leading-[1.2] font-headline">
                            Build &amp; Scale Your Single Shop, <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">Multi-Shop Chain</span> &amp; Online Store
                        </h1>
                        <p class="text-sm sm:text-base md:text-lg text-on-surface-variant font-medium max-w-3xl mx-auto leading-relaxed px-2">
                            কাউন্টার পিওএস বিলিং, মাল্টি-আউটলেট স্টক সিন্ক, কুরিয়ার অটোমেশন ও সম্পূর্ণ হিসাব রাখুন এক ক্লিকে। {{ $comName }} brings zero-latency billing, warehouse transfers &amp; bKash direct checkout.
                        </p>
                    </div>

                    <!-- Hero Call-To-Actions (Stack nicely on mobile) -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-4 max-w-md sm:max-w-none mx-auto mb-10 sm:mb-14">
                        <a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-label-md text-label-md text-on-primary bg-primary-container shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-all text-center" href="{{ route('saas.signup') }}">
                            <span>Start 14-Day Free Trial</span>
                            <span class="material-symbols-outlined text-[18px]">rocket_launch</span>
                        </a>
                        <button class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl font-label-md text-label-md text-on-surface bg-surface-card shadow-sm hover:bg-surface-container-high transition-all text-center border border-border-subtle" onclick="document.getElementById('demo-modal').classList.remove('hidden')">
                            <span class="material-symbols-outlined text-primary text-[20px]">play_circle</span>
                            <span>Book Live Demo</span>
                        </button>
                        <a class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl font-label-md text-label-md text-on-tertiary bg-tertiary-container hover:bg-tertiary shadow-sm transition-all text-center" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20would%20like%20a%20consultation" target="_blank">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>WhatsApp ({{ $primaryPhone }})</span>
                        </a>
                    </div>

                    <!-- Trust Metrics Pills -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4 max-w-3xl mx-auto mb-12 sm:mb-16">
                        <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                            <p class="text-xl sm:text-2xl lg:text-3xl text-primary font-bold">150+</p>
                            <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Active Retailers</p>
                        </div>
                        <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                            <p class="text-xl sm:text-2xl lg:text-3xl text-secondary-container font-bold">10x</p>
                            <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Faster Counter Sales</p>
                        </div>
                        <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                            <p class="text-xl sm:text-2xl lg:text-3xl text-tertiary font-bold">99.9%</p>
                            <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Cloud Uptime SLA</p>
                        </div>
                        <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                            <p class="text-xl sm:text-2xl lg:text-3xl text-indigo-electric font-bold">Zero</p>
                            <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Hardware Lock-in</p>
                        </div>
                    </div>

                    <!-- Hero Visual Showcase Mockup Container with Floating Micro-Cards -->
                    <div class="relative max-w-5xl mx-auto mt-2 sm:mt-4">
                        <!-- Ambient decorative glow -->
                        <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-full h-72 bg-primary/10 blur-3xl rounded-full pointer-events-none -z-0"></div>
                        
                        <!-- Main Desktop Command Center Mockup Window -->
                        <div class="relative rounded-xl sm:rounded-2xl p-1.5 sm:p-3 bg-surface-card/90 backdrop-blur-md shadow-2xl border border-border-subtle overflow-hidden z-10">
                            <div class="flex items-center justify-between px-2.5 sm:px-3 py-1.5 sm:py-2 border-b border-border-subtle bg-surface-container-low rounded-t-lg sm:rounded-t-xl mb-1 sm:mb-1.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-error/70"></span>
                                    <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-secondary-container/70"></span>
                                    <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-tertiary/70"></span>
                                </div>
                                <span class="text-[10px] sm:text-xs text-on-surface-variant font-medium flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px] sm:text-[14px] text-tertiary">lock</span>
                                    {{ url('/admin/dashboard') }}
                                </span>
                                <div class="flex items-center gap-1.5 sm:gap-2">
                                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-tertiary animate-pulse"></span>
                                    <span class="text-[10px] sm:text-xs text-tertiary font-bold">Live Sync</span>
                                </div>
                            </div>
                            <img alt="{{ $comName }} Command Center Dashboard" class="w-full h-auto object-cover rounded-md sm:rounded-lg shadow-inner" src="{{ asset('backend/images/landing/dashboard_hero.png') }}"/>
                        </div>

                        <!-- Overlapping Mobile Phone Mockup (Visible on all devices) -->
                        <div class="absolute -bottom-4 sm:-bottom-10 -right-1 sm:-right-6 md:-right-8 w-28 sm:w-52 md:w-60 z-20 rounded-[1.2rem] sm:rounded-[2.2rem] p-1 sm:p-2 bg-inverse-surface shadow-[0_15px_35px_-8px_rgba(0,0,0,0.5)] sm:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.4)] border sm:border-4 border-slate-subtle/30 transform hover:scale-105 transition-all duration-300 block">
                            <div class="relative rounded-[1rem] sm:rounded-[1.8rem] overflow-hidden bg-surface-canvas shadow-inner border border-surface-card/20">
                                <div class="absolute top-1 sm:top-1.5 left-1/2 -translate-x-1/2 w-8 sm:w-16 h-2 sm:h-3.5 bg-inverse-surface rounded-full z-30 flex items-center justify-center">
                                    <div class="w-1 sm:w-2 h-1 sm:h-2 rounded-full bg-surface-variant/30"></div>
                                </div>
                                <img alt="{{ $comName }} Mobile App &amp; Fast Cashier Terminal" class="w-full h-auto object-cover" src="{{ asset('backend/images/landing/solution_mobile.png') }}"/>
                            </div>
                            <!-- Mobile Badge Pill -->
                            <div class="absolute -bottom-2 sm:-bottom-3 left-1/2 -translate-x-1/2 px-2 py-0.5 sm:px-3 sm:py-1 bg-primary text-on-primary rounded-full shadow-lg text-[8px] sm:text-xs font-bold flex items-center gap-1 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[10px] sm:text-[13px]">phone_iphone</span>
                                <span>Mobile POS</span>
                            </div>
                        </div>

                        <!-- Floating Glassmorphism Metric Badges (Desktop Only) -->
                        <div class="hidden md:flex items-center gap-3 absolute -top-5 -left-6 bg-surface-card/95 backdrop-blur-md p-3.5 rounded-xl shadow-lg border border-border-subtle z-30 animate-bounce" style="animation-duration: 4s;">
                            <div class="w-9 h-9 rounded-lg bg-tertiary-container flex items-center justify-center text-on-tertiary shrink-0">
                                <span class="material-symbols-outlined text-[20px]">sync_saved_locally</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-tertiary font-bold uppercase tracking-wide">Live Multi-Branch Sync</p>
                                <p class="text-xs sm:text-sm text-on-surface font-bold">50+ Counters Connected</p>
                            </div>
                        </div>

                        <div class="hidden lg:flex items-center gap-3 absolute top-1/2 -left-8 -translate-y-1/2 bg-surface-card/95 backdrop-blur-md p-3.5 rounded-xl shadow-lg border border-border-subtle z-30">
                            <div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary shrink-0">
                                <span class="material-symbols-outlined text-[20px]">devices</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-on-surface-variant uppercase font-semibold">Unified Engine</p>
                                <p class="text-xs sm:text-sm text-on-surface font-bold">Mobile &amp; Counter Unified</p>
                            </div>
                        </div>

                        <div class="hidden md:flex items-center gap-3 absolute bottom-4 left-6 bg-surface-card/95 backdrop-blur-md p-3.5 rounded-xl shadow-lg border border-border-subtle z-30">
                            <div class="w-9 h-9 rounded-lg bg-secondary-container flex items-center justify-center text-on-secondary shrink-0">
                                <span class="material-symbols-outlined text-[20px]">payments</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-on-surface-variant uppercase font-semibold">Instant Reconciliation</p>
                                <p class="text-xs sm:text-sm text-on-surface font-bold">bKash &amp; Courier 1-Click</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= TRUSTED INTEGRATIONS & LOGO MARQUEE ================= -->
            <section class="w-full bg-surface-card py-8 sm:py-10 shadow-xs border-y border-border-subtle/80">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    <p class="text-center text-[10px] sm:text-xs text-on-surface-variant font-bold tracking-widest uppercase mb-6 sm:mb-8">
                        Integrated Local Gateways, Automated Couriers &amp; Scalable Tech Stack
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-4 lg:gap-8">
                        <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-secondary-container shrink-0"></span> bKash Direct Merchant
                        </div>
                        <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-secondary shrink-0"></span> Nagad API
                        </div>
                        <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-primary shrink-0"></span> SSLCommerz
                        </div>
                        <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-electric shrink-0"></span> Stripe Cards
                        </div>
                        <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-tertiary shrink-0"></span> SteadFast Logistics
                        </div>
                        <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-error shrink-0"></span> Pathao Courier
                        </div>
                        <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-primary-container shrink-0"></span> Flutter iOS &amp; Android
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= UNIFIED ARCHITECTURE FLOW (STOREA STYLE) ================= -->
            <section class="relative overflow-hidden bg-white py-14 sm:py-20 lg:py-28 text-slate-800 border-y border-slate-200/80" id="unified-system">
                <!-- Background Subtle Warm Grid & Ambient Glows -->
                <div class="pointer-events-none absolute inset-0 opacity-[0.4] [mask-image:radial-gradient(70%_70%_at_50%_35%,black,transparent)]" style="background-image: linear-gradient(to right, rgba(234,88,12,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(234,88,12,0.08) 1px, transparent 1px); background-size: 32px 32px;"></div>
                <div aria-hidden="true" class="pointer-events-none absolute top-10 -left-20 h-80 w-80 rounded-full bg-orange-500/10 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute bottom-10 -right-20 h-80 w-80 rounded-full bg-amber-500/10 blur-3xl"></div>

                <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Heading -->
                    <div class="max-w-3xl mx-auto text-center">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-orange-50 border border-orange-200 text-[11px] font-bold uppercase tracking-wider text-orange-700 mb-3 sm:mb-4 shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-600 animate-ping"></span>
                            The Unified Engine
                        </div>
                        <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight font-headline">
                            One system runs your <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-amber-600">whole business</span>
                        </h2>
                        <p class="mt-3 sm:mt-4 text-xs sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed px-2">
                            কাউন্টার সেলস, অনলাইন স্টোর, মাল্টি-আউটলেট ওয়্যারহাউজ বা কুরিয়ার ট্র্যাকিং — <span class="text-orange-700 font-bold">SM Cloud POS</span> সব এক জায়গায় পরিচালনা করে। কোনো আলাদা সফটওয়্যার বা সাবস্ক্রিপশন জট নেই।
                        </p>
                    </div>

                    <!-- Responsive 3-Column Horizontal Architecture Flow (Mobile, Tablet & Desktop) -->
                    <div class="mt-6 sm:mt-10 max-w-4xl mx-auto overflow-hidden">
                        
                        <!-- Comparison Track: The Old Way vs The Automated Way -->
                        <div class="flex items-center gap-1.5 sm:gap-4 max-w-4xl mx-auto mb-5 sm:mb-8">
                            <div class="w-20 sm:w-48 shrink-0 text-right text-[8px] sm:text-xs font-semibold text-slate-500 leading-tight">
                                <span>The old way · <span class="hidden sm:inline">৫+ আলাদা </span>সফটওয়্যার</span>
                            </div>
                            <div class="relative flex-1 h-px bg-gradient-to-r from-slate-200 via-rose-300 to-slate-200">
                                <span class="sst-dot-blocked bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.8)]"></span>
                                <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 rounded-full border border-rose-200 bg-rose-50 px-1.5 sm:px-2.5 py-0.5 text-[7px] sm:text-[10px] font-bold text-rose-700 shadow-xs flex items-center gap-0.5 sm:gap-1 whitespace-nowrap">
                                    <span class="material-symbols-outlined text-[9px] sm:text-xs">close</span>
                                    <span>Data Conflicts · <span class="hidden sm:inline">৫টি বিল · </span>Out of Sync</span>
                                </span>
                            </div>
                            <div class="w-20 sm:w-48 shrink-0 text-[8px] sm:text-xs font-semibold text-emerald-600 flex items-center gap-1 sm:gap-1.5 leading-tight">
                                <span class="w-1.5 sm:w-2 h-1.5 sm:h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                                <span>A store that runs itself</span>
                            </div>
                        </div>

                        <!-- Interactive Animated 3-Column Architecture Flow -->
                        <div class="flex items-center justify-between gap-1 sm:gap-4">
                            
                            <!-- Left: Your Store / Source -->
                            <div class="w-[78px] xs:w-[88px] sm:w-48 shrink-0 flex flex-col items-center text-center p-1.5 sm:p-5 border sm:border-2 border-slate-200 bg-white shadow-sm sm:shadow-lg rounded-xl sm:rounded-2xl transition-all hover:border-orange-500/60 hover:shadow-xl">
                                <span class="flex items-center justify-center w-7 h-7 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-orange-50 text-orange-600 border border-orange-200 shadow-xs mb-1 sm:mb-2.5">
                                    <span class="material-symbols-outlined text-base sm:text-2xl">storefront</span>
                                </span>
                                <div class="text-[9px] sm:text-base font-bold text-slate-900 font-headline leading-tight">Your Store</div>
                                <div class="text-[6.5px] sm:text-[11px] text-slate-500 mt-0.5 font-medium leading-tight">Physical · Online · Multi-Branch</div>
                            </div>

                            <!-- Flow Connector: Left -> Center Core -->
                            <div class="relative flex-1 mx-0.5 sm:mx-0 h-0.5 bg-gradient-to-r from-orange-300 via-orange-400 to-orange-500 rounded-full">
                                <span class="sst-dot bg-orange-600 shadow-[0_0_8px_#ea580c]" style="animation-delay: 0s;"></span>
                                <span class="sst-dot bg-orange-600 shadow-[0_0_8px_#ea580c]" style="animation-delay: 0.8s;"></span>
                                <span class="sst-dot bg-orange-600 shadow-[0_0_8px_#ea580c]" style="animation-delay: 1.6s;"></span>
                            </div>

                            <!-- Center: SM Cloud POS Core Engine (Dark Orange Gradient + Glowing Pulse) -->
                            <div class="w-[90px] xs:w-[102px] sm:w-52 shrink-0 flex flex-col items-center text-center p-1.5 sm:p-5 border sm:border-2 border-orange-400 bg-gradient-to-br from-orange-600 via-orange-600 to-amber-700 shadow-lg sm:shadow-2xl shadow-orange-500/25 rounded-xl sm:rounded-2xl sst-core text-white">
                                <span class="flex items-center justify-center w-7 h-7 sm:w-14 sm:h-14 rounded-lg sm:rounded-2xl bg-white text-orange-600 shadow-sm sm:shadow-md mb-1 sm:mb-3">
                                    <span class="material-symbols-outlined text-base sm:text-3xl font-bold">hub</span>
                                </span>
                                <div class="text-[9px] sm:text-base font-extrabold font-headline tracking-wide leading-tight">
                                    SM Cloud POS
                                </div>
                                <div class="text-[6.5px] sm:text-[11px] text-orange-100 mt-0.5 sm:mt-1 font-semibold bg-orange-800/40 px-1 sm:px-2.5 py-0.2 sm:py-0.5 rounded-full border border-orange-300/40 whitespace-nowrap leading-tight">
                                    1 unified database
                                </div>
                            </div>

                            <!-- Right: 5 Staggered Modules Flowing from Core with Live Connectors -->
                            <div class="flex-1 ml-0.5 sm:ml-0 space-y-1 sm:space-y-3">
                                
                                <!-- Module 1: POS & Receipts -->
                                <div class="flex items-center gap-1 sm:gap-3">
                                    <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(234, 88, 12, 0.35));">
                                        <span class="sst-dot" style="background: #ea580c; box-shadow: 0 0 6px #ea580c; animation-delay: 0s;"></span>
                                    </div>
                                    <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-orange-500 transition-all" style="animation-delay: 0.15s;">
                                        <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-orange-50 text-orange-600 border border-orange-100 shrink-0">
                                            <span class="material-symbols-outlined text-[13px] sm:text-lg">point_of_sale</span>
                                        </span>
                                        <div class="text-left min-w-0">
                                            <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">POS &amp; Thermal Receipts</div>
                                            <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">Barcode, 80mm/58mm</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Module 2: Inventory & Stock -->
                                <div class="flex items-center gap-1 sm:gap-3">
                                    <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(217, 119, 6, 0.35));">
                                        <span class="sst-dot" style="background: #d97706; box-shadow: 0 0 6px #d97706; animation-delay: 0.45s;"></span>
                                    </div>
                                    <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-amber-500 transition-all" style="animation-delay: 0.27s;">
                                        <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-amber-50 text-amber-600 border border-amber-100 shrink-0">
                                            <span class="material-symbols-outlined text-[13px] sm:text-lg">inventory_2</span>
                                        </span>
                                        <div class="text-left min-w-0">
                                            <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">Inventory &amp; Batch Stock</div>
                                            <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">Multi-warehouse &amp; Alerts</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Module 3: Courier Automation -->
                                <div class="flex items-center gap-1 sm:gap-3">
                                    <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(194, 65, 12, 0.35));">
                                        <span class="sst-dot" style="background: #c2410c; box-shadow: 0 0 6px #c2410c; animation-delay: 0.9s;"></span>
                                    </div>
                                    <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-orange-600 transition-all" style="animation-delay: 0.39s;">
                                        <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-orange-50 text-orange-700 border border-orange-200 shrink-0">
                                            <span class="material-symbols-outlined text-[13px] sm:text-lg">local_shipping</span>
                                        </span>
                                        <div class="text-left min-w-0">
                                            <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">SteadFast &amp; Couriers</div>
                                            <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">1-Click Booking &amp; Sync</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Module 4: SMS & Customer Engagements -->
                                <div class="flex items-center gap-1 sm:gap-3">
                                    <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(225, 29, 72, 0.35));">
                                        <span class="sst-dot" style="background: #e11d48; box-shadow: 0 0 6px #e11d48; animation-delay: 1.35s;"></span>
                                    </div>
                                    <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-rose-500 transition-all" style="animation-delay: 0.51s;">
                                        <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-rose-50 text-rose-600 border border-rose-100 shrink-0">
                                            <span class="material-symbols-outlined text-[13px] sm:text-lg">sms</span>
                                        </span>
                                        <div class="text-left min-w-0">
                                            <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">SMS &amp; Due Reminders</div>
                                            <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">Auto Invoice &amp; OTP</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Module 5: Real-time Profit & Reports -->
                                <div class="flex items-center gap-1 sm:gap-3">
                                    <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(16, 185, 129, 0.35));">
                                        <span class="sst-dot" style="background: #10b981; box-shadow: 0 0 6px #10b981; animation-delay: 1.8s;"></span>
                                    </div>
                                    <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-emerald-500 transition-all" style="animation-delay: 0.63s;">
                                        <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0">
                                            <span class="material-symbols-outlined text-[13px] sm:text-lg">trending_up</span>
                                        </span>
                                        <div class="text-left min-w-0">
                                            <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">Live Profit &amp; Reports</div>
                                            <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">P&amp;L, Loss &amp; Expense</div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= CORE SOLUTIONS ARCHITECTURE ================= -->
            <section class="w-full py-14 sm:py-20 bg-surface" id="solutions">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-12 gap-3 sm:gap-4">
                        <div>
                            <span class="font-label-sm text-xs sm:text-sm uppercase tracking-wider text-primary font-bold">Engineered For Every Retail Model</span>
                            <h2 class="text-2xl sm:text-3xl md:text-4xl text-on-surface font-bold tracking-tight mt-1 font-headline">
                                Complete Omnichannel Operating Modules
                            </h2>
                        </div>
                        <p class="text-xs sm:text-sm text-on-surface-variant max-w-md leading-relaxed">
                            Modular cloud architecture tailored for single counters, 50+ outlet branch chains, and automated mobile stores.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                        <!-- Card 1 -->
                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                            <div>
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[24px] sm:text-[28px]">point_of_sale</span>
                                </div>
                                <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Single Shop &amp; Retail POS</h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                                    Lightning fast barcode counter billing, instant thermal receipt slip, custom VAT calculation, and cash drawer auto-kick.
                                </p>
                            </div>
                            <a href="{{ route('saas.signup') }}" class="pt-3 sm:pt-4 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                                <span>Explore Counter POS</span>
                                <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                            </a>
                        </div>

                        <!-- Card 2 -->
                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                            <div>
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-primary-container mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[24px] sm:text-[28px]">hub</span>
                                </div>
                                <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Multi-Shop Outlets Chain</h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                                    Manage central warehouse transfers, inter-branch requisition, cashier day-shifts, and consolidated live profit/loss.
                                </p>
                            </div>
                            <a href="{{ route('saas.signup') }}" class="pt-3 sm:pt-4 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                                <span>Multi-Outlet Setup</span>
                                <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                            </a>
                        </div>

                        <!-- Card 3: Mobile Apps with Mockup -->
                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                            <div>
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[24px] sm:text-[28px]">phone_iphone</span>
                                </div>
                                <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Native Mobile Store App</h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                                    Real-time catalog sync, direct push notifications for flash discounts, and 1-tap customer checkout on iOS &amp; Android.
                                </p>
                                <div class="overflow-hidden rounded-xl bg-surface-canvas p-2 mb-2 border border-border-subtle/60">
                                    <img alt="Native Mobile eCommerce App interface" class="w-full h-32 sm:h-36 object-contain rounded-lg" src="{{ asset('backend/images/landing/solution_mobile.png') }}"/>
                                </div>
                            </div>
                            <a href="{{ route('saas.signup') }}" class="pt-2 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                                <span>Get Native App</span>
                                <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                            </a>
                        </div>

                        <!-- Card 4: Accounting Sync with Balance Sheet Preview -->
                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                            <div>
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[24px] sm:text-[28px]">account_balance</span>
                                </div>
                                <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Full ERP &amp; Due Ledger</h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                                    Real-time Double-Entry Balance Sheet, automated ledger reconciliation, due customer SMS reminders, and vendor payables.
                                </p>
                                <div class="overflow-hidden rounded-xl bg-surface-canvas p-2 mb-2 border border-border-subtle/60">
                                    <img alt="Real-time Balance Sheet &amp; ERP Accounting module" class="w-full h-32 sm:h-36 object-cover object-top rounded-lg" src="{{ asset('backend/images/landing/erp_sync.png') }}"/>
                                </div>
                            </div>
                            <a href="{{ route('saas.signup') }}" class="pt-2 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                                <span>Accounting Docs</span>
                                <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= KEY FEATURES 9-GRID MODULE ================= -->
            <section class="w-full py-14 sm:py-20 bg-surface-canvas border-t border-border-subtle/60" id="modules-grid">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <!-- Section Header Row -->
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-12 gap-3 sm:gap-4">
                        <div>
                            <div class="inline-flex items-center px-3 py-1 rounded-md bg-surface-variant/40 border border-outline-variant/30 text-primary font-caption text-[11px] font-bold tracking-wider uppercase mb-2 sm:mb-3">
                                KEY FEATURES
                            </div>
                            <h2 class="text-2xl sm:text-3xl md:text-4xl text-on-surface font-bold tracking-tight max-w-2xl leading-tight font-headline">
                                Everything you need to run and scale your retail business
                            </h2>
                        </div>
                        <a class="text-xs sm:text-sm text-secondary font-bold flex items-center gap-1.5 hover:text-secondary-container transition-colors shrink-0" href="{{ route('saas.signup') }}">
                            <span>Explore all modules</span>
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                        </a>
                    </div>

                    <!-- 3x3 Key Features Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        
                        <!-- Card 1: Omnichannel POS & Dashboard -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                                    <img alt="Omnichannel POS &amp; Dashboard" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/pos_dashboard.png') }}"/>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Omnichannel POS &amp; Dashboard
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Instant real-time sales overview, branch switches, cash counter shifts, and visual profit analytics.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('login') }}">
                                <span>ENTERPRISE ADMIN</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 2: Customizable Online Store -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80 p-2 flex items-center justify-center bg-gradient-to-br from-surface-canvas to-surface-container-high/40">
                                    <img alt="Customizable Online Store" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/online_store.png') }}"/>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Customizable Online Store
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Modern web storefront optimized for super-fast browsing, mobile conversions, and customer checkout.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>MODULAR LAYOUTS</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 3: Product & Stock Management -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                                    <img alt="Product &amp; Stock Management" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/product_management.png') }}"/>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Product &amp; Stock Management
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Add, edit, barcode scan, and manage product variations, batch numbers, serials, and low-stock alerts.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>BULK VARIANT &amp; BARCODE</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 4: Order Management & Invoicing -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                                    <img alt="Order Management &amp; Invoicing" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/order_management.png') }}"/>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Order Management &amp; Invoicing
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Track and process POS sales, online orders, quotations, and returns with automated thermal &amp; A4 print.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>INSTANT POS INVOICING</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 5: Integrated Payment Gateways -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80 p-3 sm:p-4 flex flex-col justify-center bg-surface-card">
                                    <div class="grid grid-cols-2 gap-2 sm:gap-2.5">
                                        <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                            <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-secondary-container shrink-0"></span>
                                            <span class="text-[11px] sm:text-xs font-bold truncate">bKash Merchant</span>
                                        </div>
                                        <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                            <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-secondary shrink-0"></span>
                                            <span class="text-[11px] sm:text-xs font-bold truncate">Nagad API</span>
                                        </div>
                                        <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                            <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-primary shrink-0"></span>
                                            <span class="text-[11px] sm:text-xs font-bold truncate">SSLCommerz</span>
                                        </div>
                                        <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                            <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-tertiary shrink-0"></span>
                                            <span class="text-[11px] sm:text-xs font-bold truncate">Card POS</span>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Integrated Payment Gateways
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Accept payments via bKash, Nagad, SSLCommerz, Stripe, debit/credit cards, and multi-bank accounts.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>MULTI-METHOD SUPPORT</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 6: Easy OTP & SMS Notifications -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80 p-2.5 sm:p-3 flex flex-col justify-center space-y-1.5 sm:space-y-2 bg-surface-card">
                                    <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low border border-border-subtle/60 flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 sm:gap-2">
                                            <span class="material-symbols-outlined text-primary text-[16px] sm:text-[18px]">sms</span>
                                            <span class="text-[11px] sm:text-xs font-semibold">Due Alert SMS</span>
                                        </div>
                                        <span class="text-[10px] sm:text-xs text-tertiary font-bold">Delivered</span>
                                    </div>
                                    <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low border border-border-subtle/60 flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 sm:gap-2">
                                            <span class="material-symbols-outlined text-secondary-container text-[16px] sm:text-[18px]">lock</span>
                                            <span class="text-[11px] sm:text-xs font-semibold">Customer OTP</span>
                                        </div>
                                        <span class="text-[10px] sm:text-xs text-tertiary font-bold">Verified</span>
                                    </div>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Easy OTP &amp; SMS Notifications
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Instant customer verification with secure one-time password and automatic SMS order status updates.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>INSTANT SMS ALERTS</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 7: CRM & Warranty Claim Management -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                                    <img alt="CRM &amp; Warranty Claim Management" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/crm_warranty.png') }}"/>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    CRM &amp; Warranty Claim Management
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Centralize customer inquiries, repair service tracking, and supplier warranty replacements in one place.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>WARRANTY &amp; SUPPORT HUB</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 8: Customer & Due Ledger -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                                    <img alt="Customer &amp; Due Ledger" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/customer_ledger.png') }}"/>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Customer &amp; Due Ledger
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    Complete customer purchase history, due balance ledger, installment payment schedules, and loyalty points.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>DUE RECOVERY &amp; RETENTION</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                        <!-- Card 9: Automated Courier Dispatch -->
                        <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                                    <img alt="Automated Courier Dispatch" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/courier_hub.png') }}"/>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                                    Automated Courier Dispatch
                                </h3>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                                    1-click order consignment to SteadFast, Pathao, and RedX with real-time parcel delivery tracking.
                                </p>
                            </div>
                            <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                                <span>STEADFAST &amp; PATHAO API</span>
                                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            </a>
                        </div>

                    </div>

                    <!-- Bottom CTA Button -->
                    <div class="flex justify-center mt-8 sm:mt-12">
                        <a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-surface-container-high/60 border border-border-subtle hover:border-primary/40 text-xs sm:text-sm text-on-surface font-bold hover:bg-surface-card hover:text-primary transition-all shadow-xs hover:shadow-md w-full sm:w-auto text-center" href="{{ route('saas.signup') }}">
                            <span>Start Your Free Trial Now</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                    </div>

                </div>
            </section>

            <!-- ================= FEATURES DEEP DIVE WITH KPI PREVIEW ================= -->
            <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface-canvas" id="features">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12 lg:mb-16">
                        <span class="text-xs sm:text-sm uppercase tracking-wider text-secondary-container font-bold font-label-sm">Speed • Accuracy • Automation</span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl text-on-surface font-bold tracking-tight mt-1 sm:mt-2 font-headline">
                            Everything You Need to Power Daily Store Operations
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                        <!-- Left: Feature Modules Grid -->
                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                                <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[22px]">barcode_scanner</span>
                                </div>
                                <h4 class="text-base sm:text-lg text-on-surface font-bold">100% Offline-Ready Billing</h4>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                                    Internet disconnected? Cashiers can keep scanning and printing bills. Data auto-synchronizes once connection returns.
                                </p>
                            </div>
                            <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                                <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[22px]">inventory_2</span>
                                </div>
                                <h4 class="text-base sm:text-lg text-on-surface font-bold">Serial &amp; Batch Tracking</h4>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                                    Manage IMEI numbers, warranty dates, expiry alerts, and apparel variants (color, size) with zero inventory shrinkage.
                                </p>
                            </div>
                            <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                                <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-tertiary">
                                    <span class="material-symbols-outlined text-[22px]">local_shipping</span>
                                </div>
                                <h4 class="text-base sm:text-lg text-on-surface font-bold">1-Click Courier Consignment</h4>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                                    Auto-generate shipping labels and book deliveries directly into SteadFast &amp; Pathao APIs without typing customer addresses.
                                </p>
                            </div>
                            <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                                <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary-container">
                                    <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                                </div>
                                <h4 class="text-base sm:text-lg text-on-surface font-bold">Customer Due &amp; Installments</h4>
                                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                                    Automatic customer ledgers, due payment schedules, instant collection receipts, and automated payment reminder SMS.
                                </p>
                            </div>
                        </div>

                        <!-- Right: Real-time UI Snapshot Mockup Frame -->
                        <div class="lg:col-span-5 bg-surface-card border border-border-subtle p-4 sm:p-6 rounded-2xl shadow-xl space-y-4 sm:space-y-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span>
                                    <span class="text-xs sm:text-sm font-bold text-on-surface">Live Counter Terminal Status</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-surface-container-high text-[11px] sm:text-xs text-primary font-semibold">Active Shift</span>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                                <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low">
                                    <p class="text-[11px] sm:text-xs text-on-surface-variant font-medium">Daily Counter Sales</p>
                                    <p class="text-lg sm:text-2xl font-bold text-primary mt-1">৳ 48,250</p>
                                    <span class="text-[10px] sm:text-xs text-tertiary font-bold flex items-center gap-1 mt-1">
                                        <span class="material-symbols-outlined text-[13px] sm:text-[14px]">arrow_upward</span> +18.4% vs yesterday
                                    </span>
                                </div>
                                <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low">
                                    <p class="text-[11px] sm:text-xs text-on-surface-variant font-medium">Transactions Count</p>
                                    <p class="text-lg sm:text-2xl font-bold text-on-surface mt-1">142 Invoices</p>
                                    <span class="text-[10px] sm:text-xs text-on-surface-variant font-medium mt-1">Avg ৳ 339 / order</span>
                                </div>
                            </div>

                            <!-- Mini Inline Bar Chart Preview -->
                            <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low space-y-2">
                                <div class="flex justify-between items-center text-[11px] sm:text-xs text-on-surface-variant">
                                    <span>Peak Hourly Billing Velocity</span>
                                    <span class="font-bold text-on-surface">11:00 AM - 1:00 PM</span>
                                </div>
                                <div class="flex items-end gap-1.5 sm:gap-2 h-16 sm:h-20 pt-2">
                                    <div class="flex-1 bg-primary/20 rounded-t h-[30%]"></div>
                                    <div class="flex-1 bg-primary/30 rounded-t h-[45%]"></div>
                                    <div class="flex-1 bg-primary/50 rounded-t h-[70%]"></div>
                                    <div class="flex-1 bg-primary rounded-t h-[95%]"></div>
                                    <div class="flex-1 bg-primary rounded-t h-[80%]"></div>
                                    <div class="flex-1 bg-secondary-container rounded-t h-[60%]"></div>
                                    <div class="flex-1 bg-primary/40 rounded-t h-[50%]"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 sm:p-3.5 rounded-xl bg-primary text-on-primary">
                                <div class="flex items-center gap-2.5 sm:gap-3">
                                    <span class="material-symbols-outlined text-[20px] sm:text-[24px]">verified</span>
                                    <div>
                                        <p class="text-xs sm:text-sm font-bold">100% Tax &amp; NBR Ready</p>
                                        <p class="text-[10px] sm:text-xs opacity-80">Compliant with Bangladesh VAT Acts</p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-[18px] sm:text-[20px]">arrow_forward</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= FEATURED PROJECTS & LIVE ECOSYSTEM ================= -->
            <section class="w-full py-14 sm:py-20 lg:py-24 bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low border-t border-border-subtle/80 relative overflow-hidden" id="projects">
                <!-- Decorative Ambient Glows -->
                <div class="absolute top-1/4 -left-20 w-80 h-80 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-1/4 -right-20 w-80 h-80 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    
                    <!-- Section Header -->
                    <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-12">
                        <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-3 sm:mb-4 shadow-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>OUR LIVE ECOSYSTEM &amp; SPECIALIZED SOLUTIONS</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                            আমাদের জনপ্রিয় <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">লাইভ প্রজেক্ট ও ক্লাউড সিস্টেমসমূহ</span>
                        </h2>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-3 sm:mt-4 leading-relaxed max-w-2xl mx-auto">
                            বিভিন্ন সেক্টর ও বিজনেসের জন্য আমাদের ডেভেলপ করা আধুনিক রেডিমেড সফটওয়্যার ও প্ল্যাটফর্মগুলো সরাসরি লাইভ টেস্ট করে দেখুন।
                        </p>

                        <!-- Category Filter Tabs -->
                        <div class="flex flex-wrap items-center justify-center gap-2 mt-6 sm:mt-8">
                            <button type="button" onclick="filterProjects('all')" data-project-filter="all" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-primary text-white shadow-md transition-all">
                                🌟 All Projects (3)
                            </button>
                            <button type="button" onclick="filterProjects('ecommerce')" data-project-filter="ecommerce" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-surface-card text-on-surface-variant hover:text-primary border border-border-subtle hover:bg-surface-container-low transition-all">
                                🛍️ eCommerce &amp; Online Store
                            </button>
                            <button type="button" onclick="filterProjects('restaurant')" data-project-filter="restaurant" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-surface-card text-on-surface-variant hover:text-secondary-container border border-border-subtle hover:bg-surface-container-low transition-all">
                                🍽️ Restaurant POS &amp; KDS
                            </button>
                            <button type="button" onclick="filterProjects('corporate')" data-project-filter="corporate" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-surface-card text-on-surface-variant hover:text-tertiary border border-border-subtle hover:bg-surface-container-low transition-all">
                                🏢 Corporate IT &amp; Cloud Portal
                            </button>
                        </div>
                    </div>

                    <!-- 3-Column Responsive Project Showcase Grid -->
                    <div id="projects-grid" class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch">
                        
                        <!-- ================= PROJECT 1: E-COMMERCE PLATFORM ================= -->
                        <div data-category="ecommerce" class="project-card-item project-card-3d project-reveal relative rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-border-subtle hover:border-primary/60 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden group cursor-default" style="transition-delay: 0ms;">
                            <!-- Dynamic 3D Glare Light Effect -->
                            <div class="project-card-glare"></div>
                            
                            <div class="project-card-inner flex flex-col justify-between h-full">
                                <!-- Card Content Top -->
                                <div class="p-5 sm:p-6 pb-4">
                                    
                                    <!-- Device View Switcher Header -->
                                    <div class="flex items-center justify-between gap-2 mb-2 px-1">
                                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500">
                                            <span class="material-symbols-outlined text-[15px] text-primary">devices</span>
                                            <span>Live Mockup Frame</span>
                                        </div>
                                        <div class="inline-flex p-0.5 rounded-lg bg-slate-100 border border-slate-200 text-[10px] font-bold">
                                            <button type="button" onclick="toggleProjectDevice('proj-frame-1', 'desktop', this)" class="px-2 py-0.5 rounded-md bg-white text-primary shadow-2xs">🖥️ Desktop</button>
                                            <button type="button" onclick="toggleProjectDevice('proj-frame-1', 'mobile', this)" class="px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800">📱 Mobile</button>
                                        </div>
                                    </div>

                                    <!-- Live Browser Preview Mockup Frame with Auto-Scroll -->
                                    <div class="relative rounded-xl sm:rounded-2xl overflow-hidden bg-slate-900 border border-slate-200/90 shadow-sm mb-5 group/preview">
                                        <!-- Browser Top Bar -->
                                        <div class="flex items-center justify-between px-3 py-1.5 bg-slate-100/95 border-b border-slate-200">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f56]"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#ffbd2e]"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#27c93f]"></span>
                                            </div>
                                            <div class="px-2.5 py-0.5 rounded-md bg-white text-[10px] text-slate-600 font-mono flex items-center gap-1 shadow-2xs border border-slate-200 max-w-[190px] truncate">
                                                <span class="material-symbols-outlined text-[12px] text-emerald-600">lock</span>
                                                <span class="truncate">e-commerce.smcloudit.top</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                <span class="text-[9px] font-bold text-emerald-600 uppercase">Live</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Auto-scrolling Screenshot Screen with Hotspots -->
                                        <div id="proj-frame-1" class="project-frame-screen transition-all duration-300">
                                            <img src="{{ asset('backend/images/projects/ecommerce_preview.png') }}" alt="SM Cloud eCommerce Live Project Screenshot" class="project-scroll-img" loading="lazy"/>
                                            
                                            <!-- Hotspot Pin 1: Instant Checkout -->
                                            <div class="hotspot-pin top-1/4 left-1/3 group/pin" title="1-Click Fast Checkout">
                                                <span class="material-symbols-outlined text-[12px]">shopping_cart</span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                                    ⚡ ১-ক্লিক ইনস্ট্যান্ট চেকআউট
                                                </div>
                                            </div>

                                            <!-- Hotspot Pin 2: bKash Gateway -->
                                            <div class="hotspot-pin top-2/3 right-1/4 group/pin" title="Multi Payment Gateways">
                                                <span class="material-symbols-outlined text-[12px]">credit_card</span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                                    💳 বিকাশ/নগদ/কার্ড অটো পেমেন্ট
                                                </div>
                                            </div>

                                            <!-- Interactive Badge: Hover to Auto-Scroll -->
                                            <div class="project-scan-badge flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/80 text-white text-[9px] font-semibold backdrop-blur-xs shadow-xs">
                                                <span class="material-symbols-outlined text-[11px] animate-bounce">south</span>
                                                <span>Hover to Auto-Scroll</span>
                                            </div>
                                            
                                            <!-- Hover Action Overlay -->
                                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover/preview:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2 backdrop-blur-[1px] pointer-events-none group-hover/preview:pointer-events-auto">
                                                <button type="button" onclick="openLivePreviewModal('SM Cloud eCommerce Store', 'https://e-commerce.smcloudit.top/', 'eCommerce')" class="px-3 py-2 rounded-xl bg-primary text-white font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-primary-dark transition-all transform hover:scale-105">
                                                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                                                    <span>Quick Preview</span>
                                                </button>
                                                <a href="https://e-commerce.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-slate-100 transition-all transform hover:scale-105">
                                                    <span>Live Tab</span>
                                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Speed & Performance Badges -->
                                    <div class="flex items-center justify-between gap-1.5 mb-3 px-2 py-1 rounded-lg bg-slate-50 border border-slate-200/70 text-[10px] text-slate-600 font-semibold">
                                        <span class="flex items-center gap-0.5 text-emerald-700 font-bold"><span class="material-symbols-outlined text-[13px]">speed</span> 0.4s Fast Load</span>
                                        <span class="flex items-center gap-0.5 text-indigo-700 font-bold"><span class="material-symbols-outlined text-[13px]">lock</span> SSL 256-bit</span>
                                        <span class="flex items-center gap-0.5 text-blue-700 font-bold"><span class="material-symbols-outlined text-[13px]">cloud_done</span> 99.9% Uptime</span>
                                    </div>

                                    <!-- Card Header Info -->
                                    <div class="flex items-center justify-between gap-3 mb-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0 shadow-xs">
                                                <span class="material-symbols-outlined text-[22px]">shopping_bag</span>
                                            </div>
                                            <div>
                                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-primary font-caption block">
                                                    Online Store &amp; Multi-Vendor
                                                </span>
                                                <h3 class="text-lg sm:text-xl font-bold text-on-surface group-hover:text-primary transition-colors font-headline leading-tight">
                                                    SM Cloud eCommerce
                                                </h3>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Live
                                        </span>
                                    </div>

                                    <p class="text-xs sm:text-sm text-on-surface-variant font-medium mt-0.5">
                                        স্মার্ট অনলাইন ই-কমার্স শপ ও কাস্টমার পোর্টাল
                                    </p>

                                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                                        রেসপনসিভ অনলাইন শপ, ড্রপডাউন ক্যাটাগরি ক্যাটালগ, ১-ক্লিক কার্ট &amp; চেকআউট, পেমেন্ট গেটওয়ে এবং কুরিয়ার ট্র্যাকিং সমন্বিত আধুনিক ই-কমার্স প্ল্যাটফর্ম।
                                    </p>

                                    <!-- Key Highlights -->
                                    <div class="mt-4 pt-3.5 border-t border-border-subtle/70 space-y-2">
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>১-ক্লিক ইনস্ট্যান্ট চেকআউট ও কার্ট ম্যানেজমেন্ট</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>বিকাশ, নগদ, কার্ড ও ক্যাশ অন ডেলিভারি (COD)</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>স্টিডফাস্ট ও পাঠাও অটো কুরিয়ার কনসাইনমেন্ট</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>অটো এসএমএস নোটিফিকেশন ও অর্ডার ট্র্যাকিং</span>
                                        </div>
                                    </div>

                                    <!-- Feature Pills -->
                                    <div class="flex flex-wrap gap-1.5 mt-4">
                                        <span class="px-2.5 py-1 rounded-lg bg-surface-container-low text-[10px] sm:text-[11px] font-semibold text-on-surface-variant">eCommerce</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-surface-container-low text-[10px] sm:text-[11px] font-semibold text-on-surface-variant">Payment Gateways</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-surface-container-low text-[10px] sm:text-[11px] font-semibold text-on-surface-variant">Live Tracking</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-surface-container-low text-[10px] sm:text-[11px] font-semibold text-on-surface-variant">Mobile-First</span>
                                    </div>
                                </div>

                                <!-- Card Footer & Action Buttons -->
                                <div class="p-5 sm:p-6 pt-3.5 bg-surface-container-lowest/50 border-t border-border-subtle/80 space-y-2">
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" onclick="openLivePreviewModal('SM Cloud eCommerce Store', 'https://e-commerce.smcloudit.top/', 'eCommerce')" class="py-2.5 px-3 rounded-xl bg-surface-container-high text-primary text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-primary-fixed transition-all">
                                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                                            <span>Quick View</span>
                                        </button>
                                        <a href="https://e-commerce.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-primary-container text-on-primary text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-primary shadow-sm hover:shadow-md transition-all">
                                            <span>লাইভ সাইট</span>
                                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                        </a>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-on-surface-variant px-1 font-mono pt-1">
                                        <span class="truncate">https://e-commerce.smcloudit.top/</span>
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20eCommerce%20প্রজেক্টটি%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="text-tertiary font-bold hover:underline shrink-0 ml-2">WhatsApp</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= PROJECT 2: RESTAURANT POS ================= -->
                        <div data-category="restaurant" class="project-card-item project-card-3d project-reveal relative rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-orange-200 hover:border-secondary-container shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden group cursor-default" style="transition-delay: 150ms;">
                            <!-- Dynamic 3D Glare Light Effect -->
                            <div class="project-card-glare"></div>
                            
                            <div class="project-card-inner flex flex-col justify-between h-full">
                                <!-- Card Content Top -->
                                <div class="p-5 sm:p-6 pb-4">
                                    
                                    <!-- Device View Switcher Header -->
                                    <div class="flex items-center justify-between gap-2 mb-2 px-1">
                                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500">
                                            <span class="material-symbols-outlined text-[15px] text-orange-600">devices</span>
                                            <span>Live Mockup Frame</span>
                                        </div>
                                        <div class="inline-flex p-0.5 rounded-lg bg-orange-50 border border-orange-200 text-[10px] font-bold">
                                            <button type="button" onclick="toggleProjectDevice('proj-frame-2', 'desktop', this)" class="px-2 py-0.5 rounded-md bg-white text-secondary-container shadow-2xs">🖥️ Desktop</button>
                                            <button type="button" onclick="toggleProjectDevice('proj-frame-2', 'mobile', this)" class="px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800">📱 Mobile</button>
                                        </div>
                                    </div>

                                    <!-- Live Browser Preview Mockup Frame with Auto-Scroll -->
                                    <div class="relative rounded-xl sm:rounded-2xl overflow-hidden bg-slate-900 border border-orange-200/90 shadow-sm mb-5 group/preview">
                                        <!-- Browser Top Bar -->
                                        <div class="flex items-center justify-between px-3 py-1.5 bg-orange-50/95 border-b border-orange-200">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f56]"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#ffbd2e]"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#27c93f]"></span>
                                            </div>
                                            <div class="px-2.5 py-0.5 rounded-md bg-white text-[10px] text-slate-600 font-mono flex items-center gap-1 shadow-2xs border border-orange-200 max-w-[190px] truncate">
                                                <span class="material-symbols-outlined text-[12px] text-emerald-600">lock</span>
                                                <span class="truncate">resturentpos.smcloudit.top</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></span>
                                                <span class="text-[9px] font-bold text-orange-600 uppercase">Live</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Auto-scrolling Screenshot Screen with Hotspots -->
                                        <div id="proj-frame-2" class="project-frame-screen transition-all duration-300">
                                            <img src="{{ asset('backend/images/projects/restaurantpos_preview.png') }}" alt="SM Cloud Restaurant POS Live Project Screenshot" class="project-scroll-img" loading="lazy"/>
                                            
                                            <!-- Hotspot Pin 1: Kitchen Display KDS -->
                                            <div class="hotspot-pin top-1/4 left-1/4 !bg-orange-600 group/pin" title="Kitchen KDS Display">
                                                <span class="material-symbols-outlined text-[12px]">soup_kitchen</span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                                    👨‍🍳 রিয়েল-টাইম কিচেন KDS ডিসপ্লে
                                                </div>
                                            </div>

                                            <!-- Hotspot Pin 2: Table Layout -->
                                            <div class="hotspot-pin top-1/2 right-1/3 !bg-orange-600 group/pin" title="Table Management">
                                                <span class="material-symbols-outlined text-[12px]">table_bar</span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                                    🪑 ডাইন-ইন টেবিল সিলেকশন ও বিলিং
                                                </div>
                                            </div>

                                            <!-- Interactive Badge: Hover to Auto-Scroll -->
                                            <div class="project-scan-badge flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/80 text-white text-[9px] font-semibold backdrop-blur-xs shadow-xs">
                                                <span class="material-symbols-outlined text-[11px] animate-bounce">south</span>
                                                <span>Hover to Auto-Scroll</span>
                                            </div>
                                            
                                            <!-- Hover Action Overlay -->
                                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover/preview:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2 backdrop-blur-[1px] pointer-events-none group-hover/preview:pointer-events-auto">
                                                <button type="button" onclick="openLivePreviewModal('SM Cloud Restaurant POS & Kitchen KDS', 'https://resturentpos.smcloudit.top/', 'Restaurant POS')" class="px-3 py-2 rounded-xl bg-secondary-container text-white font-bold text-xs shadow-xl flex items-center gap-1 hover:opacity-90 transition-all transform hover:scale-105">
                                                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                                                    <span>Quick Preview</span>
                                                </button>
                                                <a href="https://resturentpos.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-slate-100 transition-all transform hover:scale-105">
                                                    <span>Live Tab</span>
                                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Speed & Performance Badges -->
                                    <div class="flex items-center justify-between gap-1.5 mb-3 px-2 py-1 rounded-lg bg-orange-50/60 border border-orange-200/70 text-[10px] text-slate-600 font-semibold">
                                        <span class="flex items-center gap-0.5 text-emerald-700 font-bold"><span class="material-symbols-outlined text-[13px]">speed</span> 0.3s Fast KDS</span>
                                        <span class="flex items-center gap-0.5 text-indigo-700 font-bold"><span class="material-symbols-outlined text-[13px]">receipt</span> Auto Slip</span>
                                        <span class="flex items-center gap-0.5 text-blue-700 font-bold"><span class="material-symbols-outlined text-[13px]">cloud_sync</span> Cloud Sync</span>
                                    </div>

                                    <!-- Card Header Info -->
                                    <div class="flex items-center justify-between gap-3 mb-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0 shadow-xs">
                                                <span class="material-symbols-outlined text-[22px]">restaurant</span>
                                            </div>
                                            <div>
                                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-secondary-container font-caption block">
                                                    Restaurant POS &amp; KDS Display
                                                </span>
                                                <h3 class="text-lg sm:text-xl font-bold text-on-surface group-hover:text-secondary-container transition-colors font-headline leading-tight">
                                                    SM Cloud Restaurant POS
                                                </h3>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-orange-50 text-orange-700 border border-orange-200 text-[10px] font-bold shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></span>
                                            Live
                                        </span>
                                    </div>

                                    <p class="text-xs sm:text-sm text-on-surface-variant font-medium mt-0.5">
                                        রেস্টুরেন্ট বিলিং, কিচেন ডিসপ্লে (KDS) ও টেবিল ম্যানেজমেন্ট
                                    </p>

                                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                                        ডাইন-ইন টেবিল লেআউট, কিচেন টোকেন ও KDS ডিসপ্লে স্ক্রিন, ওয়েটার অর্ডার, ফাস্ট কাউন্টার বিলিং এবং ফুড রেসিপি স্টক খরচ নিয়ন্ত্রণের পূর্ণাঙ্গ সিস্টেম।
                                    </p>

                                    <!-- Key Highlights -->
                                    <div class="mt-4 pt-3.5 border-t border-border-subtle/70 space-y-2">
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>ডাইন-ইন টেবিল সিলেকশন, টেক-অ্যাওয়ে ও হোম ডেলিভারি</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>রিয়েল-টাইম কিচেন ডিসপ্লে সিস্টেম (KDS) ও কিচেন স্লিপ</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>ফুড কম্বো, অ্যাড-অন মডিফায়ার ও উপাদান রেসিপি ইনভেন্টরি</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>ক্যাশিয়ার শিফট ক্লোজিং, ভ্যাট ও থার্মাল রিসিপ্ট প্রিন্টিং</span>
                                        </div>
                                    </div>

                                    <!-- Feature Pills -->
                                    <div class="flex flex-wrap gap-1.5 mt-4">
                                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Restaurant POS</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Kitchen KDS</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Table Layout</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Recipe Costing</span>
                                    </div>
                                </div>

                                <!-- Card Footer & Action Buttons -->
                                <div class="p-5 sm:p-6 pt-3.5 bg-surface-container-lowest/50 border-t border-border-subtle/80 space-y-2">
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" onclick="openLivePreviewModal('SM Cloud Restaurant POS & Kitchen KDS', 'https://resturentpos.smcloudit.top/', 'Restaurant POS')" class="py-2.5 px-3 rounded-xl bg-orange-100 text-orange-800 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-orange-200 transition-all">
                                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                                            <span>Quick View</span>
                                        </button>
                                        <a href="https://resturentpos.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-gradient-to-r from-secondary-container to-amber-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 hover:opacity-95 shadow-sm hover:shadow-md transition-all">
                                            <span>লাইভ সাইট</span>
                                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                        </a>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-on-surface-variant px-1 font-mono pt-1">
                                        <span class="truncate">https://resturentpos.smcloudit.top/</span>
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20Restaurant%20POS%20প্রজেক্টটি%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="text-tertiary font-bold hover:underline shrink-0 ml-2">WhatsApp</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================= PROJECT 3: SM CLOUD IT CORPORATE HUB ================= -->
                        <div data-category="corporate" class="project-card-item project-card-3d project-reveal relative rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-emerald-200 hover:border-tertiary-container shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden group cursor-default" style="transition-delay: 300ms;">
                            <!-- Dynamic 3D Glare Light Effect -->
                            <div class="project-card-glare"></div>
                            
                            <div class="project-card-inner flex flex-col justify-between h-full">
                                <!-- Card Content Top -->
                                <div class="p-5 sm:p-6 pb-4">
                                    
                                    <!-- Device View Switcher Header -->
                                    <div class="flex items-center justify-between gap-2 mb-2 px-1">
                                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500">
                                            <span class="material-symbols-outlined text-[15px] text-tertiary">devices</span>
                                            <span>Live Mockup Frame</span>
                                        </div>
                                        <div class="inline-flex p-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-[10px] font-bold">
                                            <button type="button" onclick="toggleProjectDevice('proj-frame-3', 'desktop', this)" class="px-2 py-0.5 rounded-md bg-white text-tertiary shadow-2xs">🖥️ Desktop</button>
                                            <button type="button" onclick="toggleProjectDevice('proj-frame-3', 'mobile', this)" class="px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800">📱 Mobile</button>
                                        </div>
                                    </div>

                                    <!-- Live Browser Preview Mockup Frame with Auto-Scroll -->
                                    <div class="relative rounded-xl sm:rounded-2xl overflow-hidden bg-slate-900 border border-emerald-200/90 shadow-sm mb-5 group/preview">
                                        <!-- Browser Top Bar -->
                                        <div class="flex items-center justify-between px-3 py-1.5 bg-emerald-50/95 border-b border-emerald-200">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f56]"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#ffbd2e]"></span>
                                                <span class="w-2.5 h-2.5 rounded-full bg-[#27c93f]"></span>
                                            </div>
                                            <div class="px-2.5 py-0.5 rounded-md bg-white text-[10px] text-slate-600 font-mono flex items-center gap-1 shadow-2xs border border-emerald-200 max-w-[190px] truncate">
                                                <span class="material-symbols-outlined text-[12px] text-emerald-600">lock</span>
                                                <span class="truncate">smcloudit.top</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                <span class="text-[9px] font-bold text-emerald-600 uppercase">Portal</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Auto-scrolling Screenshot Screen with Hotspots -->
                                        <div id="proj-frame-3" class="project-frame-screen transition-all duration-300">
                                            <img src="{{ asset('backend/images/projects/smcloudit_preview.png') }}" alt="SM Cloud IT Corporate Portal Live Project Screenshot" class="project-scroll-img" loading="lazy"/>
                                            
                                            <!-- Hotspot Pin 1: Cloud Server Infra -->
                                            <div class="hotspot-pin top-1/4 left-1/3 !bg-emerald-600 group/pin" title="Enterprise Cloud Server">
                                                <span class="material-symbols-outlined text-[12px]">dns</span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                                    ☁️ হাই-পারফরম্যান্স ক্লাউড সার্ভার
                                                </div>
                                            </div>

                                            <!-- Hotspot Pin 2: Custom API Gateway -->
                                            <div class="hotspot-pin top-2/3 right-1/4 !bg-emerald-600 group/pin" title="Custom Software & ERP">
                                                <span class="material-symbols-outlined text-[12px]">integration_instructions</span>
                                                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                                    ⚙️ কাস্টম ERP ও API সলিউশন
                                                </div>
                                            </div>

                                            <!-- Interactive Badge: Hover to Auto-Scroll -->
                                            <div class="project-scan-badge flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/80 text-white text-[9px] font-semibold backdrop-blur-xs shadow-xs">
                                                <span class="material-symbols-outlined text-[11px] animate-bounce">south</span>
                                                <span>Hover to Auto-Scroll</span>
                                            </div>
                                            
                                            <!-- Hover Action Overlay -->
                                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover/preview:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2 backdrop-blur-[1px] pointer-events-none group-hover/preview:pointer-events-auto">
                                                <button type="button" onclick="openLivePreviewModal('SM Cloud IT Official Corporate Portal', 'https://smcloudit.top/', 'Corporate IT')" class="px-3 py-2 rounded-xl bg-tertiary-container text-white font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-tertiary transition-all transform hover:scale-105">
                                                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                                                    <span>Quick Preview</span>
                                                </button>
                                                <a href="https://smcloudit.top/" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-slate-100 transition-all transform hover:scale-105">
                                                    <span>Live Tab</span>
                                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Speed & Performance Badges -->
                                    <div class="flex items-center justify-between gap-1.5 mb-3 px-2 py-1 rounded-lg bg-emerald-50/60 border border-emerald-200/70 text-[10px] text-slate-600 font-semibold">
                                        <span class="flex items-center gap-0.5 text-emerald-700 font-bold"><span class="material-symbols-outlined text-[13px]">speed</span> 0.3s Fast Uptime</span>
                                        <span class="flex items-center gap-0.5 text-indigo-700 font-bold"><span class="material-symbols-outlined text-[13px]">shield_person</span> ISO Standard</span>
                                        <span class="flex items-center gap-0.5 text-blue-700 font-bold"><span class="material-symbols-outlined text-[13px]">support_agent</span> 24/7 SLA</span>
                                    </div>

                                    <!-- Card Header Info -->
                                    <div class="flex items-center justify-between gap-3 mb-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 shadow-xs">
                                                <span class="material-symbols-outlined text-[22px]">cloud_sync</span>
                                            </div>
                                            <div>
                                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-tertiary font-caption block">
                                                    Enterprise IT Hub &amp; Solutions
                                                </span>
                                                <h3 class="text-lg sm:text-xl font-bold text-on-surface group-hover:text-tertiary transition-colors font-headline leading-tight">
                                                    SM Cloud IT Official Portal
                                                </h3>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-[10px] font-bold shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-600 animate-pulse"></span>
                                            Portal
                                        </span>
                                    </div>

                                    <p class="text-xs sm:text-sm text-on-surface-variant font-medium mt-0.5">
                                        এসএম ক্লাউড আইটি কর্পোরেট হাব ও ক্লাউড সার্ভিসেস
                                    </p>

                                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                                        কাস্টম ওয়েব ও এন্টারপ্রাইজ সফটওয়্যার ডেভেলপমেন্ট, হাই-পারফরম্যান্স ক্লাউড সার্ভার, কাস্টম এপিআই ইন্টিগ্রেশন এবং বিজনেস অটোমেশন সার্ভিস হাব।
                                    </p>

                                    <!-- Key Highlights -->
                                    <div class="mt-4 pt-3.5 border-t border-border-subtle/70 space-y-2">
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>কাস্টম ওয়েব সফটওয়্যার ও বিজনেস ERP ডেভেলপমেন্ট</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>ক্লাউড সার্ভার, ডোমেন হোস্টিং ও ডেটাবেজ ম্যানেজমেন্ট</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>পেমেন্ট গেটওয়ে, এসএমএস ও কাস্টম মোবাইল অ্যাপ এপিআই</span>
                                        </div>
                                        <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                            <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                            <span>২৪/৭ ডেডিকেটেড এক্সপার্ট টেকনিক্যাল সাপোর্ট ও মেইনটেনেন্স</span>
                                        </div>
                                    </div>

                                    <!-- Feature Pills -->
                                    <div class="flex flex-wrap gap-1.5 mt-4">
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">Custom Software</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">Cloud Infrastructure</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">API Integrations</span>
                                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">24/7 Support</span>
                                    </div>
                                </div>

                                <!-- Card Footer & Action Buttons -->
                                <div class="p-5 sm:p-6 pt-3.5 bg-surface-container-lowest/50 border-t border-border-subtle/80 space-y-2">
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" onclick="openLivePreviewModal('SM Cloud IT Official Corporate Portal', 'https://smcloudit.top/', 'Corporate IT')" class="py-2.5 px-3 rounded-xl bg-emerald-100 text-emerald-900 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-emerald-200 transition-all">
                                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                                            <span>Quick View</span>
                                        </button>
                                        <a href="https://smcloudit.top/" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-tertiary-container text-on-tertiary text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-tertiary shadow-sm hover:shadow-md transition-all">
                                            <span>লাইভ সাইট</span>
                                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                        </a>
                                    </div>
                                    <div class="flex items-center justify-between text-[11px] text-on-surface-variant px-1 font-mono pt-1">
                                        <span class="truncate">https://smcloudit.top/</span>
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20SM%20Cloud%20IT%20সার্ভিস%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="text-tertiary font-bold hover:underline shrink-0 ml-2">WhatsApp</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Custom Project & Consultation Strip -->
                    <div class="mt-8 sm:mt-12 p-5 sm:p-7 rounded-2xl bg-surface-card border border-border-subtle shadow-sm flex flex-col md:flex-row items-center justify-between gap-5">
                        <div class="flex items-center gap-4 text-center md:text-left flex-col md:flex-row">
                            <div class="w-12 h-12 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[28px]">handshake</span>
                            </div>
                            <div>
                                <h4 class="text-base sm:text-lg text-on-surface font-bold font-headline">
                                    আপনার ব্যবসার জন্য কাস্টমাইজড সফটওয়্যার বা ইউনিক প্রজেক্ট তৈরি করতে চান?
                                </h4>
                                <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                                    আমাদের এক্সপার্ট সফটওয়্যার আর্কিটেক্টদের সাথে আলোচনা করে আপনার প্রতিষ্ঠানের স্পেসিফিক রিকোয়ারমেন্ট অনুযায়ী সলিউশন নিন।
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0 flex-col sm:flex-row w-full md:w-auto">
                            <a class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl bg-primary-container text-on-primary text-xs sm:text-sm font-bold flex items-center gap-2 hover:bg-primary transition-all shadow-xs" href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20কাস্টম%20সফটওয়্যার%20প্রজেক্ট%20তৈরি%20করতে%20চাই" target="_blank">
                                <span class="material-symbols-outlined text-[18px]">chat</span> WhatsApp আলোচনা
                            </a>
                            <a class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl bg-surface-container-low text-on-surface text-xs sm:text-sm font-bold flex items-center gap-2 border border-border-subtle hover:bg-surface-container-high transition-colors" href="tel:{{ $cleanPhone }}">
                                <span class="material-symbols-outlined text-[18px] text-primary">call</span> কল: {{ $primaryPhone }}
                            </a>
                        </div>
                    </div>

                </div>
            </section>

            <!-- ================= SECTION: BEFORE VS AFTER TRANSFORMATION ================= -->
            <section class="w-full py-14 sm:py-20 bg-surface-container-low border-t border-border-subtle/80 relative overflow-hidden" id="before-after">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                        <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                            <span class="material-symbols-outlined text-[16px]">compare_arrows</span>
                            <span>BUSINESS TRANSFORMATION</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                            ম্যানুয়াল ব্যবসার ঝামেলা বনাম <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">{{ $comName }} এর আধুনিক রূপান্তর</span>
                        </h2>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-3 leading-relaxed max-w-2xl mx-auto">
                            দেখুন কীভাবে সনাতন খাতা-কলমের হিসাব ও অফলাইন ক্যাশ রেজিস্টার বদলে দিয়ে {{ $comName }} আপনার ব্যবসা পরিচালনাকে সহজ ও শতভাগ ঝামেলামুক্ত করে।
                        </p>
                    </div>

                    <!-- 2-Column Side-by-Side Comparison Card -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 items-stretch">
                        
                        <!-- Left: Old Manual Way (Red / Warning Tone) -->
                        <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-white border-2 border-red-200/80 shadow-md flex flex-col justify-between relative overflow-hidden group">
                            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-red-100/50 rounded-full blur-2xl pointer-events-none"></div>
                            <div>
                                <div class="flex items-center justify-between pb-4 border-b border-red-100 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[26px]">cancel</span>
                                        </div>
                                        <div>
                                            <span class="text-[11px] font-bold text-red-600 uppercase tracking-wider">পুরনো সনাতন পদ্ধতি</span>
                                            <h3 class="text-lg sm:text-xl font-bold text-slate-900">ম্যানুয়াল খাতা ও স্লো সফটওয়্যার</h3>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold">ঝামেলাপূর্ণ</span>
                                </div>

                                <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700">
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                        <span><strong>ক্যাশ ও হিসাবের গরমিল:</strong> দিনশেষে খাতার হিসাব মেলাতে ঘণ্টার পর ঘণ্টা সময় নষ্ট ও ক্যাশ ঘাটতি।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                        <span><strong>স্টক চুরি ও লস:</strong> কোন পণ্য কত পিস বিক্রি হলো আর গোডাউনে কত আছে তার সঠিক তথ্য না থাকা।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                        <span><strong>ধীরগতির কাউন্টার বিলিং:</strong> কাস্টমারের দীর্ঘ লাইন এবং পেমেন্ট রিসিভ করতে অপ্রয়োজনীয় বিলম্ব।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                        <span><strong>ম্যানুয়াল কুরিয়ার এন্ট্রি:</strong> কাস্টমারের নাম-ঠিকানা আবার কুরিয়ার ওয়েবসাইটে টাইপ করার বাড়তি যন্ত্রণা।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                        <span><strong>দোকানের বাইরে হিসাব দেখার উপায় নেই:</strong> মালিক দোকানে না থাকলে সেলসের সঠিক রিপোর্ট জানার সুযোগ নেই।</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="mt-6 pt-4 border-t border-red-100 flex items-center justify-between text-xs text-red-600 font-semibold">
                                <span>⚠️ মানসিক চাপ ও মাসিক স্টক ক্ষতির ঝুঁকি</span>
                                <span class="material-symbols-outlined text-[18px]">trending_down</span>
                            </div>
                        </div>

                        <!-- Right: Modern SM Cloud POS Way (Green / Indigo Tone) -->
                        <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-white border-2 border-emerald-300 shadow-xl flex flex-col justify-between relative overflow-hidden group">
                            <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-100/60 rounded-full blur-2xl pointer-events-none"></div>
                            <div>
                                <div class="flex items-center justify-between pb-4 border-b border-emerald-100 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[26px]">verified</span>
                                        </div>
                                        <div>
                                            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">{{ $comName }} স্মার্ট সমাধান</span>
                                            <h3 class="text-lg sm:text-xl font-bold text-slate-900">অল-ইন-ওয়ান ক্লাউড অপারেটিং সিস্টেম</h3>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                                        ১০০% অটোমেটেড
                                    </span>
                                </div>

                                <ul class="space-y-3.5 text-xs sm:text-sm text-slate-800">
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                        <span><strong>১-সেকেন্ডে ইনভয়েস প্রিন্ট:</strong> বারকোড স্ক্যান করলেই অটো ক্যালকুলেশন ও হাই-স্পিড রিসিপ্ট প্রিন্টিং।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                        <span><strong>জিরো স্টক লস ও ইনস্ট্যান্ট সিঙ্ক:</strong> প্রতিটি বিক্রির সাথে সাথে স্টক আপডেট ও লো-স্টক অটো অ্যালার্ট।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                        <span><strong>১-ক্লিকে অটো কুরিয়ার কনসাইনমেন্ট:</strong> স্টিডফাস্ট ও পাঠাও এপিআই-তে এক ক্লিকে পার্সেল বুকিং।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                        <span><strong>স্মার্টফোন থেকেই লাইভ মনিটরিং:</strong> আপনি যেখানেই থাকুন, রিয়েল-টাইমে ব্রাঞ্চ সেলস ও লাভ দেখুন।</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                        <span><strong>বিকাশ ও অনলাইন গেটওয়ে ইন্টিগ্রেশন:</strong> সরাসরি কিউআর কোড বা ডিজিটাল গেটওয়েতে নির্ভুল পেমেন্ট।</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="mt-6 pt-4 border-t border-emerald-100 flex items-center justify-between text-xs text-emerald-700 font-bold">
                                <span>🚀 ১০ গুণ দ্রুততর ব্যবসা পরিচালনা ও ১০০% মানসিক স্বস্তি</span>
                                <span class="material-symbols-outlined text-[18px]">trending_up</span>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- ================= SECTION: INTERACTIVE ROI & SAVINGS CALCULATOR ================= -->
            <section class="w-full py-14 sm:py-20 lg:py-24 bg-surface relative overflow-hidden" id="roi-calculator">
                <!-- Ambient Glow Elements -->
                <div class="absolute top-10 left-1/3 w-96 h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-10 right-10 w-80 h-80 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                        <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                            <span class="material-symbols-outlined text-[16px]">calculate</span>
                            <span>ROI &amp; COST SAVINGS CALCULATOR</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                            আপনার ব্যবসার <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">মাসিক লাভ ও সময় সাশ্রয়</span> হিসেব করুন
                        </h2>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-3 leading-relaxed max-w-2xl mx-auto">
                            নিচের স্লাইডারগুলো পরিবর্তন করে দেখুন {{ $comName }} ক্লাউড পিওএস ব্যবহারে আপনার প্রতিষ্ঠানে প্রতি মাসে কত টাকা ও কর্মঘণ্টা সাশ্রয় হবে।
                        </p>
                    </div>

                    <!-- Calculator Grid (2 Columns) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                        
                        <!-- Left: Interactive Sliders (7 cols) -->
                        <div class="lg:col-span-7 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-lg space-y-6 flex flex-col justify-between">
                            
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-on-surface mb-6 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary text-[22px]">tune</span>
                                    <span>আপনার ব্যবসার বর্তমান পরিধি নির্ধারণ করুন</span>
                                </h3>

                                <div class="space-y-6">
                                    <!-- Slider 1: Daily Invoices -->
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between">
                                            <label for="roi-orders-slider" class="text-xs sm:text-sm font-bold text-slate-700">
                                                দৈনিক গড় ইনভয়েস / অর্ডারের সংখ্যা:
                                            </label>
                                            <span class="px-3 py-1 rounded-lg bg-primary-fixed text-primary font-bold text-sm font-mono">
                                                <span id="val-orders">120</span> টি / দিন
                                            </span>
                                        </div>
                                        <input type="range" id="roi-orders-slider" min="20" max="1000" step="10" value="120" class="modern-slider w-full" oninput="calculateROI()"/>
                                        <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                                            <span>২০ টি</span>
                                            <span>৫০০ টি</span>
                                            <span>১,০০০+ টি</span>
                                        </div>
                                    </div>

                                    <!-- Slider 2: Outlets / Branches -->
                                    <div class="space-y-2 pt-2">
                                        <div class="flex items-center justify-between">
                                            <label for="roi-outlets-slider" class="text-xs sm:text-sm font-bold text-slate-700">
                                                মোট আউটলেট / ব্রাঞ্চ ও কাউন্টার সংখ্যা:
                                            </label>
                                            <span class="px-3 py-1 rounded-lg bg-orange-100 text-secondary-container font-bold text-sm font-mono">
                                                <span id="val-outlets">1</span> টি ব্রাঞ্চ
                                            </span>
                                        </div>
                                        <input type="range" id="roi-outlets-slider" min="1" max="15" step="1" value="1" class="modern-slider w-full" oninput="calculateROI()"/>
                                        <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                                            <span>১ টি (সিঙ্গেল শপ)</span>
                                            <span>৫ টি</span>
                                            <span>১৫+ টি চেইন শপ</span>
                                        </div>
                                    </div>

                                    <!-- Slider 3: Average Order Value -->
                                    <div class="space-y-2 pt-2">
                                        <div class="flex items-center justify-between">
                                            <label for="roi-aov-slider" class="text-xs sm:text-sm font-bold text-slate-700">
                                                গড় ইনভয়েস মূল্য (Average Order Value):
                                            </label>
                                            <span class="px-3 py-1 rounded-lg bg-emerald-100 text-tertiary font-bold text-sm font-mono">
                                                ৳ <span id="val-aov">850</span> BDT
                                            </span>
                                        </div>
                                        <input type="range" id="roi-aov-slider" min="150" max="4000" step="50" value="850" class="modern-slider w-full" oninput="calculateROI()"/>
                                        <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                                            <span>৳ ১৫০</span>
                                            <span>৳ ২,০০০</span>
                                            <span>৳ ৪,০০০+</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-primary text-[20px] shrink-0">info</span>
                                <span>অ্যালগরিদম ক্যালকুলেশন: ইনভেন্টরি লস প্রতিরোধ (৩.৫%), কাউন্টার দ্রুততা সাশ্রয় ও ম্যানুয়াল ভুল কমানোর পরিসংখ্যানের ওপর ভিত্তি করে হিসেবকৃত।</span>
                            </div>
                        </div>

                        <!-- Right: Live Output Display Card (5 cols) -->
                        <div class="lg:col-span-5 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white shadow-2xl flex flex-col justify-between relative overflow-hidden border border-indigo-900/50">
                            <!-- Background glow -->
                            <div class="absolute top-0 right-0 w-60 h-60 bg-primary/20 rounded-full blur-3xl pointer-events-none"></div>

                            <div>
                                <div class="flex items-center justify-between pb-4 border-b border-indigo-800/60 mb-6">
                                    <span class="text-xs uppercase font-bold tracking-wider text-indigo-300">আনুমানিক আর্থিক রিটার্ন (ROI)</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[10px] font-bold">Live Computed</span>
                                </div>

                                <!-- Big Main Metric: Monthly Savings -->
                                <div class="text-center py-4 bg-white/5 rounded-2xl border border-white/10 mb-6 backdrop-blur-xs">
                                    <p class="text-xs text-slate-300 uppercase tracking-wider font-semibold">মাসিক আনুমানিক লাভ ও সাশ্রয়</p>
                                    <p class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-emerald-400 mt-2 font-mono">
                                        ৳ <span id="roi-monthly-savings">34,680</span>
                                    </p>
                                    <p class="text-[11px] text-slate-400 mt-1 font-medium">ইনভেন্টরি লস প্রতিরোধ + ওভারহেড কমানো</p>
                                </div>

                                <!-- Sub-metrics Grid -->
                                <div class="grid grid-cols-2 gap-3 mb-6">
                                    <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                                        <p class="text-[11px] text-indigo-200">মাসিক বাঁচানো সময়</p>
                                        <p class="text-xl sm:text-2xl font-bold text-white mt-1">
                                            <span id="roi-hours-saved">54</span> ঘণ্টা
                                        </p>
                                        <p class="text-[9px] text-slate-400 mt-0.5">অটো অডিট ও বিলিং</p>
                                    </div>
                                    <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                                        <p class="text-[11px] text-indigo-200">কাউন্টার গতি বৃদ্ধি</p>
                                        <p class="text-xl sm:text-2xl font-bold text-amber-400 mt-1">
                                            <span id="roi-speed-boost">10x</span> গুণ
                                        </p>
                                        <p class="text-[9px] text-slate-400 mt-0.5">ফাস্ট বারকোড বিলিং</p>
                                    </div>
                                </div>
                            </div>

                            <!-- CTA in ROI card -->
                            <div class="space-y-2.5 pt-4 border-t border-indigo-800/60">
                                <a href="{{ route('saas.signup') }}" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-primary-container via-indigo-600 to-secondary-container text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 hover:opacity-95 shadow-lg transition-all">
                                    <span>এই লাভ উপভোগ করুন — 14-Day Free Trial</span>
                                    <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                                </a>
                                <a id="roi-whatsapp-btn" href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20ROI%20ক্যালকুলেটর%20দেখে%20কাস্টমাইজড%20প্যাকেজ%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center justify-center gap-2 transition-all">
                                    <span class="material-symbols-outlined text-[16px] text-emerald-400">chat</span>
                                    <span>ক্যালকুলেশন সহ WhatsApp-এ পরামর্শ নিন</span>
                                </a>
                            </div>

                        </div>

                    </div>
                </div>
            </section>

            <!-- ================= SECTION: INTERACTIVE WHATSAPP PROPOSAL & QUOTATION BUILDER ================= -->
            <section class="w-full py-14 sm:py-20 lg:py-24 bg-surface-canvas border-t border-border-subtle/80 relative overflow-hidden" id="quote-builder">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                        <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-orange-50 border border-orange-200 text-orange-800 text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                            <span class="material-symbols-outlined text-[16px]">request_quote</span>
                            <span>INSTANT QUOTATION BUILDER</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                            আপনার পছন্দের মডিউল দিয়ে <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">ইনস্ট্যান্ট প্রপোজাল তৈরি করুন</span>
                        </h2>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-3 leading-relaxed max-w-2xl mx-auto">
                            আপনার প্রয়োজনীয় সফটওয়্যার মডিউল ও হার্ডওয়্যার ডিভাইসগুলো সিলেক্ট করুন, সাথে সাথে স্বয়ংক্রিয় প্রপোজাল জেনারেট করে WhatsApp-এ পাঠান।
                        </p>
                    </div>

                    <!-- Quotation Builder Form & Summary (2 Columns) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                        
                        <!-- Left: Modular Checkboxes (8 cols) -->
                        <div class="lg:col-span-8 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-md space-y-6">
                            
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-3 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary">apps</span>
                                    <span>১. ক্লাউড সফটওয়্যার ফিচার ও অ্যাড-অন মডিউল</span>
                                </h3>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <!-- Module: Core POS (Always Selected) -->
                                    <label class="p-3.5 rounded-xl bg-slate-50 border-2 border-primary/40 flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" checked disabled class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900">Cloud POS Core Engine</span>
                                                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">ইনক্লুডেড</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">ইনভেন্টরি, বারকোড বিলিং, কাস্টমার বাকি ও দৈনিক সেলস রিপোর্ট</p>
                                        </div>
                                    </label>

                                    <!-- Module: Multi-Outlet -->
                                    <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-primary/60 flex items-start gap-3 cursor-pointer transition-all">
                                        <input type="checkbox" id="mod-multioutlet" data-price-monthly="500" data-name="Multi-Outlet Sync" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900">মাল্টি-আউটলেট সিঙ্ক</span>
                                                <span class="text-[11px] font-bold text-primary font-mono">+৳ ৫০০/মাস</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">একাধিক শাখা ও সেন্ট্রাল ওয়্যারহাউস স্টক ট্র্যান্সফার</p>
                                        </div>
                                    </label>

                                    <!-- Module: eCommerce Store -->
                                    <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-primary/60 flex items-start gap-3 cursor-pointer transition-all">
                                        <input type="checkbox" id="mod-ecommerce" data-price-monthly="1000" data-name="Online eCommerce Web Store" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900">অনলাইন ই-কমার্স শপ</span>
                                                <span class="text-[11px] font-bold text-primary font-mono">+৳ ১,০০০/মাস</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">কাস্টম ডোমেন, কার্ট, বিকাশ গেটওয়ে ও অনলাইন ক্যাটালগ</p>
                                        </div>
                                    </label>

                                    <!-- Module: Restaurant KDS -->
                                    <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-orange-400 flex items-start gap-3 cursor-pointer transition-all">
                                        <input type="checkbox" id="mod-restaurant" data-price-monthly="500" data-name="Restaurant KDS & Table Layout" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-orange-600 rounded focus:ring-orange-500"/>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900">রেস্টুরেন্ট KDS ও টেবিল</span>
                                                <span class="text-[11px] font-bold text-secondary-container font-mono">+৳ ৫০০/মাস</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">কিচেন ডিসপ্লে স্ক্রিন, ডাইন-ইন টেবিল ও ওয়েটার অর্ডারিং</p>
                                        </div>
                                    </label>

                                    <!-- Module: SMS Gateway -->
                                    <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-primary/60 flex items-start gap-3 cursor-pointer transition-all">
                                        <input type="checkbox" id="mod-sms" data-price-monthly="300" data-name="SMS & WhatsApp Automation" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900">অটো এসএমএস ও অ্যালার্ট</span>
                                                <span class="text-[11px] font-bold text-primary font-mono">+৳ ৩০০/মাস</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">ইনভয়েস কনফার্মেশন ও বকেয়া তাগাদা এসএমএস</p>
                                        </div>
                                    </label>

                                    <!-- Module: Courier Integration -->
                                    <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-emerald-500 flex items-start gap-3 cursor-pointer transition-all">
                                        <input type="checkbox" id="mod-courier" data-price-monthly="300" data-name="Courier API Auto-Booking" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500"/>
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900">অটো কুরিয়ার এপিআই</span>
                                                <span class="text-[11px] font-bold text-tertiary font-mono">+৳ ৩০০/মাস</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 mt-0.5">স্টিডফাস্ট ও পাঠাও ১-ক্লিক পার্সেল এন্ট্রি</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Hardware Devices Section -->
                            <div class="pt-4 border-t border-border-subtle">
                                <h3 class="text-base sm:text-lg font-bold text-on-surface mb-3 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-secondary-container">print</span>
                                    <span>২. পিওএস হার্ডওয়্যার ও ডিভাইস (ঐচ্ছিক - এককালীন ক্রয়)</span>
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <label class="p-3 rounded-xl bg-surface-card border border-border-subtle hover:border-secondary-container/60 flex items-start gap-2.5 cursor-pointer transition-all">
                                        <input type="checkbox" id="hw-printer" data-price-onetime="6950" data-name="80mm Thermal POS Printer" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-secondary-container rounded focus:ring-secondary-container"/>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block">৮০মিমি থার্মাল প্রিন্টার</span>
                                            <span class="text-[11px] text-secondary-container font-bold font-mono">৳ ৬,৯৫০</span>
                                            <span class="text-[10px] text-slate-400 block mt-0.5">অটো-কাটার সহ</span>
                                        </div>
                                    </label>

                                    <label class="p-3 rounded-xl bg-surface-card border border-border-subtle hover:border-secondary-container/60 flex items-start gap-2.5 cursor-pointer transition-all">
                                        <input type="checkbox" id="hw-scanner" data-price-onetime="2850" data-name="2D Handheld Barcode Scanner" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-secondary-container rounded focus:ring-secondary-container"/>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block">বারকোড স্ক্যানার</span>
                                            <span class="text-[11px] text-secondary-container font-bold font-mono">৳ ২,৮৫০</span>
                                            <span class="text-[10px] text-slate-400 block mt-0.5">1D/2D কিউআর রিডার</span>
                                        </div>
                                    </label>

                                    <label class="p-3 rounded-xl bg-surface-card border border-border-subtle hover:border-secondary-container/60 flex items-start gap-2.5 cursor-pointer transition-all">
                                        <input type="checkbox" id="hw-drawer" data-price-onetime="4250" data-name="Heavy Duty Cash Drawer" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-secondary-container rounded focus:ring-secondary-container"/>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block">হেভি ডিউটি ক্যাশ ড্রয়ার</span>
                                            <span class="text-[11px] text-secondary-container font-bold font-mono">৳ ৪,২৫০</span>
                                            <span class="text-[10px] text-slate-400 block mt-0.5">৫-নোট মেটাল ট্রে</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                        </div>

                        <!-- Right: Real-time Quotation Summary Box (4 cols) -->
                        <div class="lg:col-span-4 p-6 rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-primary/20 shadow-xl flex flex-col justify-between">
                            
                            <div>
                                <div class="flex items-center justify-between pb-3 border-b border-border-subtle mb-4">
                                    <h3 class="text-base font-bold text-on-surface flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-primary text-[20px]">receipt</span>
                                        <span>কোটেশন সারাংশ</span>
                                    </h3>
                                    <span class="px-2 py-0.5 rounded bg-primary-fixed text-primary text-[10px] font-bold">ইনস্ট্যান্ট এস্টিমেট</span>
                                </div>

                                <!-- Cost Summary Cards -->
                                <div class="space-y-3 mb-5">
                                    <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                                        <p class="text-[11px] text-slate-500 font-medium">মাসিক সফটওয়্যার সাবস্ক্রিপশন:</p>
                                        <p class="text-2xl font-bold text-primary mt-0.5 font-mono">
                                            ৳ <span id="quote-monthly-total">1,200</span> <span class="text-xs text-slate-500 font-sans font-normal">/ মাস</span>
                                        </p>
                                    </div>

                                    <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                                        <p class="text-[11px] text-slate-500 font-medium">হার্ডওয়্যার ডিভাইস (এককালীন):</p>
                                        <p class="text-xl font-bold text-secondary-container mt-0.5 font-mono">
                                            ৳ <span id="quote-hardware-total">0</span> <span class="text-xs text-slate-500 font-sans font-normal">BDT</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Customer Details Inputs -->
                                <div class="space-y-2.5 mb-4">
                                    <div>
                                        <label for="quote-name" class="text-[11px] font-bold text-slate-700 block mb-1">আপনার নাম:</label>
                                        <input type="text" id="quote-name" placeholder="যেমন: মো: করিম আহমেদ" class="w-full px-3 py-2 rounded-lg border border-border-subtle text-xs focus:ring-2 focus:ring-primary/40 focus:outline-none"/>
                                    </div>
                                    <div>
                                        <label for="quote-business" class="text-[11px] font-bold text-slate-700 block mb-1">প্রতিষ্ঠানের নাম ও ধরণ:</label>
                                        <input type="text" id="quote-business" placeholder="যেমন: আল-মদিনা সুপারশপ, ঢাকা" class="w-full px-3 py-2 rounded-lg border border-border-subtle text-xs focus:ring-2 focus:ring-primary/40 focus:outline-none"/>
                                    </div>
                                </div>
                            </div>

                            <!-- Dispatch Buttons -->
                            <div class="space-y-2 pt-3 border-t border-border-subtle">
                                <button type="button" onclick="sendWhatsAppQuotation()" class="w-full py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all transform hover:scale-[1.02]">
                                    <span class="material-symbols-outlined text-[18px]">chat</span>
                                    <span>WhatsApp-এ প্রপোজাল পাঠান</span>
                                </button>
                                <p class="text-[10px] text-center text-slate-400">
                                    ক্লিক করলে আপনার সিলেক্টেড ফিচারসহ রেডিমেড মেসেজ তৈরি হবে
                                </p>
                            </div>

                        </div>

                    </div>
                </div>
            </section>

            <!-- ================= POS HARDWARE & ACCESSORIES STORE MARKETPLACE ================= -->
            <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface" id="hardware-section">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <!-- Section Header -->
                    <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-12">
                        <div class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-full bg-secondary-fixed text-secondary text-xs sm:text-sm font-bold uppercase mb-2 sm:mb-3">
                            <span class="material-symbols-outlined text-[16px]">shopping_bag</span> পিওএস হার্ডওয়্যার ও এক্সেসরিজ মার্কেটপ্লেস
                        </div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl text-on-surface font-bold tracking-tight font-headline">
                            সুপারশপ ও রিটেইল পিওএস হার্ডওয়্যার ও ডিভাইস
                        </h2>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-2 leading-relaxed px-2">
                            ১০০% অরিজিনাল ব্র্যান্ডের পিওএস প্রিন্টার, বারকোড স্ক্যানার, টাচ টার্মিনাল, ক্যাশ ড্রয়ার ও রোল পেপার কিনুন সরাসরি ওয়ারেন্টি ও সারা দেশে ক্যাশ অন ডেলিভারি সুবিধায়।
                        </p>
                    </div>

                    <!-- Trust Badges Strip -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 mb-6 sm:mb-12">
                        <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                            <span class="material-symbols-outlined text-primary text-[20px] sm:text-[28px] shrink-0">verified</span>
                            <div>
                                <p class="text-[11px] sm:text-sm font-bold text-on-surface">১০০% অরিজিনাল</p>
                                <p class="text-[9px] sm:text-xs text-on-surface-variant">ব্র্যান্ড নিউ অফিসিয়াল পণ্য</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                            <span class="material-symbols-outlined text-tertiary text-[20px] sm:text-[28px] shrink-0">local_shipping</span>
                            <div>
                                <p class="text-[11px] sm:text-sm font-bold text-on-surface">ক্যাশ অন ডেলিভারি</p>
                                <p class="text-[9px] sm:text-xs text-on-surface-variant">সারা দেশে হোম ডেলিভারি</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                            <span class="material-symbols-outlined text-secondary-container text-[20px] sm:text-[28px] shrink-0">shield</span>
                            <div>
                                <p class="text-[11px] sm:text-sm font-bold text-on-surface">১ বছর ওয়ারেন্টি</p>
                                <p class="text-[9px] sm:text-xs text-on-surface-variant">অফিসিয়াল রিপ্লেসমেন্ট</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                            <span class="material-symbols-outlined text-indigo-electric text-[20px] sm:text-[28px] shrink-0">settings_suggest</span>
                            <div>
                                <p class="text-[11px] sm:text-sm font-bold text-on-surface">ফ্রি সেটআপ সাপোর্ট</p>
                                <p class="text-[9px] sm:text-xs text-on-surface-variant">প্লাগ অ্যান্ড প্লে গাইড</p>
                            </div>
                        </div>
                    </div>

                    <!-- Hardware Products 4-Column Responsive Grid (2 cols on mobile) -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-6">
                        
                        <!-- Product Card 1: 80mm Thermal Printer -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-secondary-container text-on-secondary text-[8px] sm:text-xs font-bold shadow-xs">বেস্ট সেলার</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="80mm Thermal POS Receipt Printer with Auto-Cutter" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_thermal_printer.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">থার্মাল পিওএস প্রিন্টার</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">৮০মিমি থার্মাল পিওএস প্রিন্টার (অটো-কাটার)</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">USB + LAN ডুয়াল পোর্ট • ২০০ মিমি/সেকেন্ড আল্ট্রা ফাস্ট প্রিন্ট</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ৬,৯৫০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ৮,৫০০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ ১,৫৫০</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('৮০মিমি থার্মাল পিওএস প্রিন্টার (অটো-কাটার)', '6950')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20৮০মিমি%20থার্মাল%20প্রিন্টার%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                        <!-- Product Card 2: Handheld Scanner -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-error text-on-error text-[8px] sm:text-xs font-bold shadow-xs">হট ডিল -২৫%</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="Handheld 1D 2D Barcode Scanner with Stand" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_handheld_scanner.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">বারকোড ও কিউআর স্ক্যানার</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">হ্যান্ডহেল্ড ১ডি/২ডি বারকোড স্ক্যানার (স্ট্যান্ড সহ)</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">অটো-সেন্স ডিটেকশন • প্লাগ অ্যান্ড প্লে USB • রাবারাইজড বডি</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ২,৮৫০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ৩,৮০০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ ৯৫০</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('হ্যান্ডহেল্ড ১ডি/২ডি বারকোড স্ক্যানার', '2850')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20হ্যান্ডহেল্ড%20স্ক্যানার%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                        <!-- Product Card 3: Omni-Directional 2D Scanner -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-primary text-on-primary text-[8px] sm:text-xs font-bold shadow-xs">সুপারশপ স্পেশাল</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="Tabletop Omni-Directional 2D Desktop Scanner" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_omni_scanner.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">কাউন্টার স্ক্যানার</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">টেবিলটপ অমনি-ডিরেকশনাল ২ডি স্ক্যানার</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">৩৬০° হ্যান্ডস-ফ্রি মাল্টি-লাইন স্ক্যান • মোবাইল স্ক্রিন রিডিং</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ৭,২০০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ৮,৯০০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ ১,৭০০</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('টেবিলটপ অমনি-ডিরেকশনাল ২ডি স্ক্যানার', '7200')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20টেবিলটপ%20অমনি%20স্ক্যানার%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                        <!-- Product Card 4: All-in-One Touch POS Terminal -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-secondary-container text-on-secondary text-[8px] sm:text-xs font-bold shadow-xs">ফ্ল্যাগশিপ টার্মিনাল</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="All in One Touch POS Terminal PC System" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_touch_terminal.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">টাচ টার্মিনাল পিসি</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">অল-ইন-ওয়ান টাচ পিওএস টার্মিনাল</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">১৫.৬" ক্যাপাসিটিভ টাচ • Intel Core i5 • 8GB RAM • SSD</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ৩৫,৫০০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ৪২,০০০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ ৬,৫০০</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('অল-ইন-ওয়ান টাচ পিওএস টার্মিনাল', '35500')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20টাচ%20পিওএস%20টার্মিনাল%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                        <!-- Product Card 5: Metal Cash Drawer -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-inverse-surface text-inverse-on-surface text-[8px] sm:text-xs font-bold shadow-xs">হেভি মেটাল</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="Heavy Duty Metal Cash Drawer with Lock &amp; RJ11" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_cash_drawer.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">ক্যাশ ড্রয়ার ও ভল্ট</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">মেটাল ক্যাশ ড্রয়ার (লক ও অটো-ওপেন)</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">৫টি নোট ও ৮টি কয়েন স্পেস • প্রিন্টার সিগন্যালে স্বয়ংক্রিয় ওপেন</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ৪,২০০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ৫,৫০০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ ১,৩০০</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('মেটাল ক্যাশ ড্রয়ার (লক ও অটো-ওপেন)', '4200')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20মেটাল%20ক্যাশ%20ড্রয়ার%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                        <!-- Product Card 6: Digital Weighing Scale -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-container text-on-tertiary text-[8px] sm:text-xs font-bold shadow-xs">গ্রোসারি স্পেশাল</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="Digital Weighing Scale with POS Serial Cable Sync" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_weight_scale.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">ডিজিটাল ওয়েট স্কেল</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">ডিজিটাল ওয়েট স্কেল (পিওএস ইন্টিগ্রেটেড)</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">৪০ কেজি ক্যাপাসিটি • পিওএসে অটো ওজন রিডিং • ব্রাইট এলইডি</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ৫,৮০০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ৭,৫০০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ ১,৭০০</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('ডিজিটাল ওয়েট স্কেল (পিওএস ইন্টিগ্রেটেড)', '5800')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20ডিজিটাল%20ওয়েট%20স্কেল%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                        <!-- Product Card 7: Barcode Label Sticker Printer -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-primary-container text-on-primary text-[8px] sm:text-xs font-bold shadow-xs">টপ রেটেড</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="High Speed Barcode Label Sticker Thermal Printer" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_label_printer.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">বারকোড স্টিকার প্রিন্টার</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">বারকোড লেবেল স্টিকার প্রিন্টার</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">প্রাইস ট্যাগ ও বারকোড প্রিন্টিং • কোনো রিবন বা কালি লাগে না</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ৯,৯৫০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ১২,৫০০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ ২,৫৫০</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('বারকোড লেবেল স্টিকার প্রিন্টার', '9950')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20বারকোড%20লেবেল%20প্রিন্টার%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                        <!-- Product Card 8: Thermal Paper Roll Pack -->
                        <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                            <div>
                                <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-surface-container-low mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3">
                                    <span class="absolute top-1.5 left-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-secondary text-on-secondary text-[8px] sm:text-xs font-bold shadow-xs">বান্ডেল অফার</span>
                                    <span class="absolute top-1.5 right-1.5 px-1.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-tertiary-fixed text-tertiary text-[8px] sm:text-xs font-semibold shadow-xs">ইন স্টক</span>
                                    <img alt="Thermal Paper Rolls Pack for POS billing" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ asset('backend/images/hardware/pos_thermal_paper.jpg') }}" loading="lazy"/>
                                </div>
                                <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">রিসিট পেপার রোল</p>
                                <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">থার্মাল পেপার রোল (১০ পিস প্যাক)</h3>
                                <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">৮০মিমি ডাস্ট-ফ্রি স্মুথ রোল • দীর্ঘস্থায়ী স্পষ্ট ডার্ক প্রিন্ট কোয়ালিটি</p>
                                <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                                    <span class="text-xs sm:text-lg font-bold text-primary">৳ ৭৫০</span>
                                    <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ ৯৫০</span>
                                    <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">১০ পিস প্যাক</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                                <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('থার্মাল পেপার রোল (১০ পিস প্যাক)', '750')">
                                    অর্ডার করুন
                                </button>
                                <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20থার্মাল%20পেপার%20রোল%20অর্ডার%20করতে%20চাই" target="_blank">
                                    <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                                </a>
                            </div>
                        </div>

                    </div>

                    <!-- Hardware Consultation CTA Bar -->
                    <div class="mt-8 sm:mt-12 p-4 sm:p-6 lg:p-8 rounded-2xl bg-surface-container-low border border-border-subtle flex flex-col md:flex-row items-center justify-between gap-5 sm:gap-6">
                        <div class="flex items-center gap-3.5 sm:gap-4 text-center md:text-left flex-col md:flex-row">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-primary text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[28px] sm:text-[32px]">headset_mic</span>
                            </div>
                            <div>
                                <h4 class="text-base sm:text-lg lg:text-xl text-on-surface font-bold font-headline">
                                    আপনার দোকানের জন্য কোন হার্ডওয়্যারটি উপযুক্ত বুঝতে পারছেন না?
                                </h4>
                                <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                                    আমাদের পিওএস বিশেষজ্ঞ টিমের সাথে সরাসরি কথা বলে আপনার বাজেটের সেরা প্যাকেজটি বেছে নিন।
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0 flex-col sm:flex-row w-full md:w-auto">
                            <a class="w-full sm:w-auto justify-center px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-tertiary text-on-tertiary text-xs sm:text-sm font-bold flex items-center gap-2 hover:bg-tertiary-container transition-colors shadow-xs" href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20পিওএস%20হার্ডওয়্যার%20প্যাকেজ%20সম্পর্কে%20জানতে%20চাই" target="_blank">
                                <span class="material-symbols-outlined text-[18px]">chat</span> WhatsApp কনসালটেশন
                            </a>
                            <a class="w-full sm:w-auto justify-center px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-surface-card text-on-surface text-xs sm:text-sm font-bold flex items-center gap-2 shadow-xs border border-border-subtle hover:bg-surface-container-high transition-colors" href="tel:{{ $cleanPhone }}">
                                <span class="material-symbols-outlined text-[18px] text-primary">call</span> কল: {{ $primaryPhone }}
                            </a>
                        </div>
                    </div>

                </div>
            </section>

            <!-- ================= INTERACTIVE PLATFORM DEMO BANNER ================= -->
            <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface-canvas overflow-hidden" id="demo">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl sm:rounded-3xl bg-inverse-surface text-inverse-on-surface p-5 sm:p-8 lg:p-14 relative overflow-hidden shadow-2xl">
                        <div class="absolute -right-20 -bottom-20 w-72 sm:w-96 h-72 sm:h-96 bg-primary-container/20 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center relative z-10">
                            <div class="lg:col-span-6 space-y-4 sm:space-y-6">
                                <span class="inline-block px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-full bg-surface-card/10 text-on-tertiary-container text-[11px] sm:text-xs font-bold uppercase tracking-wider">
                                    Interactive System Walkthrough
                                </span>
                                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-on-primary leading-tight font-headline">
                                    Experience the Cloud POS Command Center in Real-Time
                                </h2>
                                <p class="text-xs sm:text-sm md:text-base text-surface-variant leading-relaxed">
                                    Explore responsive counter checkout, automated cash drawers, customer CRM, balance sheets, and real-time SteadFast courier dispatching.
                                </p>
                                <div class="space-y-2 sm:space-y-3 pt-1 sm:pt-2">
                                    <div class="flex items-center gap-2.5 sm:gap-3 text-xs sm:text-sm">
                                        <span class="material-symbols-outlined text-tertiary-fixed-dim text-[18px] sm:text-[20px] shrink-0">check_circle</span>
                                        <span>Zero-Installation: Runs directly on Chrome, Edge, Safari &amp; Android</span>
                                    </div>
                                    <div class="flex items-center gap-2.5 sm:gap-3 text-xs sm:text-sm">
                                        <span class="material-symbols-outlined text-tertiary-fixed-dim text-[18px] sm:text-[20px] shrink-0">check_circle</span>
                                        <span>Multi-branch stock transfer with audit trail approval</span>
                                    </div>
                                    <div class="flex items-center gap-2.5 sm:gap-3 text-xs sm:text-sm">
                                        <span class="material-symbols-outlined text-tertiary-fixed-dim text-[18px] sm:text-[20px] shrink-0">check_circle</span>
                                        <span>1-Click PDF &amp; Thermal Esc/POS slip generator</span>
                                    </div>
                                </div>
                                <div class="pt-2 sm:pt-4 flex flex-col sm:flex-row gap-3 sm:gap-4">
                                    <button class="w-full sm:w-auto justify-center px-5 sm:px-6 py-3 sm:py-3.5 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-bold flex items-center gap-2 hover:bg-primary-container transition-all" onclick="document.getElementById('demo-modal').classList.remove('hidden')">
                                        <span class="material-symbols-outlined text-[18px]">play_arrow</span> Open Live Demo
                                    </button>
                                    <a class="w-full sm:w-auto justify-center px-5 sm:px-6 py-3 sm:py-3.5 rounded-xl bg-surface-card/10 text-inverse-on-surface text-xs sm:text-sm font-bold hover:bg-surface-card/20 transition-all flex items-center gap-2 border border-surface-card/20" href="{{ route('login') }}">
                                        <span class="material-symbols-outlined text-[18px]">key</span> Merchant Login
                                    </a>
                                </div>
                            </div>
                            <div class="lg:col-span-6 mt-4 lg:mt-0">
                                <div class="rounded-xl sm:rounded-2xl p-1.5 sm:p-2 bg-surface-card/10 backdrop-blur-md shadow-2xl overflow-hidden border border-surface-card/20">
                                    <img alt="{{ $comName }} Live System Dashboard Preview" class="w-full h-auto rounded-lg sm:rounded-xl object-cover" src="{{ asset('backend/images/landing/dashboard_hero.png') }}"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= SOCIAL PROOF & TESTIMONIALS ================= -->
            <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12 lg:mb-16">
                        <span class="text-xs sm:text-sm uppercase tracking-wider text-primary font-bold font-label-sm">Trusted Merchants Across Bangladesh</span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl text-on-surface font-bold tracking-tight mt-1 sm:mt-2 font-headline">
                            Powering 150+ Outlets &amp; Retail Stores
                        </h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs flex flex-col justify-between">
                            <div class="space-y-3 sm:space-y-4">
                                <div class="flex text-secondary-container">
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                </div>
                                <p class="text-xs sm:text-sm md:text-base text-on-surface italic leading-relaxed">
                                    "{{ $comName }} scaled our multi-branch retail operation seamlessly. The courier automation and instant daily profit &amp; loss reporting saved us hours of daily manual paperwork."
                                </p>
                            </div>
                            <div class="pt-4 sm:pt-6 mt-4 flex items-center gap-3 border-t border-border-subtle/40">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-primary-container text-on-primary font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                                    TH
                                </div>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-on-surface">Tanvir Hossain</p>
                                    <p class="text-[10px] sm:text-xs text-on-surface-variant">Owner, TechXpert Gadget Store (Dhaka)</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs flex flex-col justify-between">
                            <div class="space-y-3 sm:space-y-4">
                                <div class="flex text-secondary-container">
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                </div>
                                <p class="text-xs sm:text-sm md:text-base text-on-surface italic leading-relaxed">
                                    "কাউন্টারের জন্য এদের ৮০মিমি থার্মাল প্রিন্টার আর অমনি স্ক্যানার নিয়েছিলাম। বিলিং এখন আগের চেয়ে ৫ গুণ দ্রুত হয়। আর কাস্টমার ডিউ এসএমএস অপশনটা টাকা আদায়ে দারুণ কাজ করে।"
                                </p>
                            </div>
                            <div class="pt-4 sm:pt-6 mt-4 flex items-center gap-3 border-t border-border-subtle/40">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-tertiary-container text-on-tertiary font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                                    RK
                                </div>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-on-surface">Rafiqul Karim</p>
                                    <p class="text-[10px] sm:text-xs text-on-surface-variant">Managing Director, Green Mart Superstore</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs flex flex-col justify-between">
                            <div class="space-y-3 sm:space-y-4">
                                <div class="flex text-secondary-container">
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                    <span class="material-symbols-outlined text-[20px]">star</span>
                                </div>
                                <p class="text-xs sm:text-sm md:text-base text-on-surface italic leading-relaxed">
                                    "The SteadFast and Pathao courier API integration alone saved us 2 staff members. Invoices are booked and barcodes are printed in just one click right from the POS sales window."
                                </p>
                            </div>
                            <div class="pt-4 sm:pt-6 mt-4 flex items-center gap-3 border-t border-border-subtle/40">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-secondary text-on-secondary font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                                    SN
                                </div>
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-on-surface">Sayeda Naznin</p>
                                    <p class="text-[10px] sm:text-xs text-on-surface-variant">Founder, Modest Fashion Hub</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= FINAL HIGH-CONVERSION CTA BANNER ================= -->
            <section class="w-full py-12 sm:py-16 lg:py-24 bg-gradient-to-r from-primary via-indigo-electric to-primary-container text-on-primary" id="contact-us">
                <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6">
                    <span class="inline-block px-3.5 sm:px-4 py-1 sm:py-1.5 rounded-full bg-surface-card/20 backdrop-blur-md text-on-primary text-[11px] sm:text-xs font-bold uppercase tracking-wider">
                        🚀 Ready to Transform Your Retail Business?
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold tracking-tight max-w-4xl mx-auto leading-tight font-headline">
                        আপনার রিটেইল বা সুপারশপ ব্যবসাকে ডিজিটাল ও সম্পূর্ণ অটোমেটেড করুন
                    </h2>
                    <p class="text-sm sm:text-base md:text-lg text-on-primary-container max-w-2xl mx-auto leading-relaxed px-2">
                        Start your 14-day zero-risk trial or get a tailored hardware &amp; software package for your physical counter today.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4 max-w-md sm:max-w-none mx-auto">
                        <a class="w-full sm:w-auto px-6 sm:px-8 py-3.5 sm:py-4 rounded-xl bg-surface-card text-primary text-sm sm:text-base font-bold shadow-xl hover:scale-105 transition-all text-center" href="{{ route('saas.signup') }}">
                            Start 14-Day Free Trial
                        </a>
                        <a class="w-full sm:w-auto px-6 sm:px-8 py-3.5 sm:py-4 rounded-xl bg-surface-card/20 backdrop-blur-md text-on-primary text-sm sm:text-base font-bold hover:bg-surface-card/30 transition-all flex items-center justify-center gap-2 border border-white/20 text-center" href="tel:{{ $cleanPhone }}">
                            <span class="material-symbols-outlined text-[20px] sm:text-[24px]">call</span>
                            <span>কল করুন: {{ $primaryPhone }}</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- ================= CLIENT-SIDE INTERACTIVE MODALS ================= -->
            
            <!-- 1. Cash on Delivery Order Modal -->
            <div class="fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto" id="cod-order-modal">
                <div class="bg-surface-card rounded-2xl max-w-md w-full p-4 sm:p-6 shadow-2xl relative border border-border-subtle my-auto max-h-[92vh] overflow-y-auto">
                    <button class="absolute top-3 right-3 sm:top-4 sm:right-4 text-on-surface-variant hover:text-on-surface p-1 rounded-lg hover:bg-surface-container-low transition-colors" onclick="closeOrderModal()">
                        <span class="material-symbols-outlined text-[22px] sm:text-[24px]">close</span>
                    </button>
                    <div class="flex items-center gap-1.5 sm:gap-2 text-primary mb-1.5 sm:mb-2 text-xs sm:text-sm font-bold">
                        <span class="material-symbols-outlined text-[18px]">local_shipping</span> ক্যাশ অন ডেলিভারি অর্ডার
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-on-surface pr-6" id="modal-product-name">প্রোডাক্ট নাম</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">ইউনিট মূল্য: ৳ <span id="modal-product-price">0</span></p>
                    
                    <form class="space-y-3 sm:space-y-3.5 mt-4 sm:mt-5" onsubmit="handleOrderSubmit(event)">
                        <div>
                            <label class="text-[11px] sm:text-xs text-on-surface-variant font-bold block mb-1">অর্ডার পরিমাণ (Quantity)</label>
                            <div class="flex items-center gap-2.5 sm:gap-3">
                                <button class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-surface-container flex items-center justify-center font-bold text-base sm:text-lg hover:bg-surface-container-high transition-colors" onclick="adjustQty(-1)" type="button">-</button>
                                <span class="text-base sm:text-lg font-bold text-on-surface w-8 text-center" id="modal-qty">1</span>
                                <button class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-surface-container flex items-center justify-center font-bold text-base sm:text-lg hover:bg-surface-container-high transition-colors" onclick="adjustQty(1)" type="button">+</button>
                                <span class="ml-auto text-xs sm:text-sm text-primary font-bold">মোট: ৳ <span id="modal-total-price">0</span></span>
                            </div>
                        </div>
                        <div>
                            <label class="text-[11px] sm:text-xs text-on-surface-variant font-bold block mb-1">আপনার নাম / দোকানের নাম *</label>
                            <input class="w-full h-10 sm:h-11 px-3 sm:px-3.5 rounded-lg bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface outline-none focus:ring-2 focus:ring-primary" id="order-customer-name" placeholder="উদাঃ মোঃ তানভীর আহমেদ" required="" type="text"/>
                        </div>
                        <div>
                            <label class="text-[11px] sm:text-xs text-on-surface-variant font-bold block mb-1">মোবাইল / WhatsApp নম্বর *</label>
                            <input class="w-full h-10 sm:h-11 px-3 sm:px-3.5 rounded-lg bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface outline-none focus:ring-2 focus:ring-primary" id="order-customer-phone" placeholder="017XXXXXXXX" required="" type="tel"/>
                        </div>
                        <div>
                            <label class="text-[11px] sm:text-xs text-on-surface-variant font-bold block mb-1">ডেলিভারি ঠিকানা (থানা/জেলা সহ) *</label>
                            <input class="w-full h-10 sm:h-11 px-3 sm:px-3.5 rounded-lg bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface outline-none focus:ring-2 focus:ring-primary" id="order-customer-address" placeholder="রোড, বাড়ি নং, থানা ও জেলা" required="" type="text"/>
                        </div>
                        <div class="pt-1 sm:pt-2">
                            <button class="w-full py-3 sm:py-3.5 rounded-xl bg-tertiary text-on-tertiary text-xs sm:text-sm font-bold flex items-center justify-center gap-2 hover:bg-tertiary-container transition-colors shadow-xs" type="submit">
                                <span class="material-symbols-outlined text-[18px] sm:text-[20px]">chat</span> WhatsApp এ অর্ডার নিশ্চিত করুন
                            </button>
                        </div>
                        <p class="text-center text-[10px] sm:text-xs text-on-surface-variant">
                            🛡️ ১ বছরের অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি ও আনপ্যাকিং চেক সাপোর্ট।
                        </p>
                    </form>
                </div>
            </div>

            <!-- 2. Live Demo Booking Modal -->
            <div class="fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto" id="demo-modal">
                <div class="bg-surface-card rounded-2xl max-w-md w-full p-4 sm:p-6 shadow-2xl relative border border-border-subtle my-auto max-h-[92vh] overflow-y-auto">
                    <button class="absolute top-3 right-3 sm:top-4 sm:right-4 text-on-surface-variant hover:text-on-surface p-1 rounded-lg hover:bg-surface-container-low transition-colors" onclick="document.getElementById('demo-modal').classList.add('hidden')">
                        <span class="material-symbols-outlined text-[22px] sm:text-[24px]">close</span>
                    </button>
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-primary mb-2 sm:mb-3">
                        <span class="material-symbols-outlined text-[20px] sm:text-[22px]">calendar_today</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-on-surface">Book a Live Platform Demo</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Get a 1-on-1 walkthrough tailored to your retail shop, outlet chain, or online store.</p>
                    
                    <form class="space-y-3 sm:space-y-3.5 mt-4 sm:mt-5" onsubmit="handleDemoSubmit(event)">
                        <div>
                            <label class="text-[11px] sm:text-xs text-on-surface-variant font-bold block mb-1">Full Name</label>
                            <input class="w-full h-10 sm:h-11 px-3 sm:px-3.5 rounded-lg bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface outline-none focus:ring-2 focus:ring-primary" id="demo-name" placeholder="Your Name" required="" type="text"/>
                        </div>
                        <div>
                            <label class="text-[11px] sm:text-xs text-on-surface-variant font-bold block mb-1">Phone / WhatsApp Number</label>
                            <input class="w-full h-10 sm:h-11 px-3 sm:px-3.5 rounded-lg bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface outline-none focus:ring-2 focus:ring-primary" id="demo-phone" placeholder="+8801XXXXXXXXX" required="" type="tel"/>
                        </div>
                        <div>
                            <label class="text-[11px] sm:text-xs text-on-surface-variant font-bold block mb-1">Business Type</label>
                            <select id="demo-type" class="w-full h-10 sm:h-11 px-3 rounded-lg bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface outline-none focus:ring-2 focus:ring-primary">
                                <option>Single Retail Shop</option>
                                <option>Multi-Branch Outlets</option>
                                <option>Superstore &amp; Grocery</option>
                                <option>Fashion &amp; Apparel Store</option>
                                <option>Wholesale &amp; Distribution</option>
                            </select>
                        </div>
                        <button class="w-full py-3 sm:py-3.5 rounded-xl bg-primary-container text-on-primary text-xs sm:text-sm font-bold hover:opacity-90 transition-opacity shadow-xs" type="submit">
                            Submit &amp; Schedule Walkthrough
                        </button>
                    </form>
                </div>
            </div>

            <!-- 3. Quick Live Interactive Sandbox Preview Lightbox Modal -->
            <div id="quick-preview-modal" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md hidden flex flex-col justify-between p-2 sm:p-4 overflow-hidden">
                <!-- Modal Top Navigation Bar -->
                <div class="h-14 bg-slate-900 rounded-xl px-3 sm:px-5 flex items-center justify-between border border-slate-800 shadow-xl shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-[#ff5f56]"></span>
                            <span class="w-3 h-3 rounded-full bg-[#ffbd2e]"></span>
                            <span class="w-3 h-3 rounded-full bg-[#27c93f]"></span>
                        </div>
                        <div class="hidden sm:flex items-center gap-2 pl-2 border-l border-slate-700">
                            <span id="preview-modal-title" class="text-xs sm:text-sm font-bold text-white truncate max-w-[200px] md:max-w-[320px]">Live Project Preview</span>
                            <span id="preview-modal-badge" class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[10px] font-bold">Live</span>
                        </div>
                    </div>

                    <!-- Viewport Sizer Buttons -->
                    <div class="flex items-center gap-1 bg-slate-800/80 p-1 rounded-lg border border-slate-700">
                        <button type="button" onclick="setModalViewport('desktop')" id="vp-btn-desktop" class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-white flex items-center gap-1 shadow-xs transition-all">
                            <span class="material-symbols-outlined text-[14px]">desktop_windows</span>
                            <span class="hidden md:inline">Desktop</span>
                        </button>
                        <button type="button" onclick="setModalViewport('tablet')" id="vp-btn-tablet" class="px-2.5 py-1 rounded-md text-[11px] font-bold text-slate-300 hover:text-white flex items-center gap-1 transition-all">
                            <span class="material-symbols-outlined text-[14px]">tablet_mac</span>
                            <span class="hidden md:inline">Tablet</span>
                        </button>
                        <button type="button" onclick="setModalViewport('mobile')" id="vp-btn-mobile" class="px-2.5 py-1 rounded-md text-[11px] font-bold text-slate-300 hover:text-white flex items-center gap-1 transition-all">
                            <span class="material-symbols-outlined text-[14px]">smartphone</span>
                            <span class="hidden md:inline">Mobile</span>
                        </button>
                    </div>

                    <!-- Actions: Open in new tab and Close -->
                    <div class="flex items-center gap-2">
                        <a id="preview-modal-external" href="#" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold flex items-center gap-1 border border-slate-700 transition-colors">
                            <span class="hidden sm:inline">Open Live</span>
                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                        </a>
                        <button type="button" onclick="closeLivePreviewModal()" class="w-8 h-8 rounded-lg bg-red-500/20 hover:bg-red-500 text-red-300 hover:text-white flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                </div>

                <!-- Modal Body: Centered Iframe Sandbox Frame -->
                <div class="flex-1 my-2 flex items-center justify-center overflow-hidden relative">
                    <!-- Loading Spinner Overlay -->
                    <div id="preview-loading" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-950/90 z-20 text-white gap-3">
                        <div class="w-10 h-10 border-3 border-primary border-t-transparent rounded-full animate-spin"></div>
                        <p class="text-xs font-semibold text-slate-300">ইন্টারেক্টিভ লাইভ স্যান্ডবক্স লোড হচ্ছে...</p>
                    </div>

                    <!-- Responsive Sandbox Frame Container -->
                    <div id="preview-frame-container" class="w-full h-full max-w-full rounded-xl overflow-hidden bg-white shadow-2xl transition-all duration-300 flex flex-col">
                        <iframe id="preview-iframe" src="about:blank" class="w-full h-full border-0" onload="hidePreviewLoading()"></iframe>
                    </div>
                </div>
            </div>

            <!-- 4. 1-Click Instant Demo Credentials Modal -->
            <div id="instant-demo-modal" class="fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
                <div class="bg-surface-card rounded-2xl sm:rounded-3xl max-w-lg w-full p-5 sm:p-7 shadow-2xl relative border border-border-subtle my-auto max-h-[92vh] overflow-y-auto">
                    <button class="absolute top-4 right-4 text-on-surface-variant hover:text-on-surface p-1 rounded-lg hover:bg-surface-container-low transition-colors" onclick="document.getElementById('instant-demo-modal').classList.add('hidden')">
                        <span class="material-symbols-outlined text-[24px]">close</span>
                    </button>
                    
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-primary mb-3">
                        <span class="material-symbols-outlined text-[24px]">key</span>
                    </div>

                    <h3 class="text-lg sm:text-xl font-bold text-on-surface">1-Click Live Platform Demo Login</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                        সরাসরি ডেমো রোল সিলেক্ট করে এক ক্লিকে অ্যাডমিন, সেলস কাউন্টার বা কিচেন KDS প্যানেল টেস্ট করুন।
                    </p>

                    <!-- Role Selector Tabs -->
                    <div class="grid grid-cols-3 gap-2 mt-5">
                        <button type="button" onclick="switchDemoRole('admin')" id="demo-tab-admin" class="py-2 px-2.5 rounded-xl text-xs font-bold bg-primary text-white shadow-xs transition-all text-center">
                            👑 Store Admin
                        </button>
                        <button type="button" onclick="switchDemoRole('cashier')" id="demo-tab-cashier" class="py-2 px-2.5 rounded-xl text-xs font-bold bg-surface-container-low text-slate-700 hover:bg-surface-container transition-all text-center">
                            💳 POS Cashier
                        </button>
                        <button type="button" onclick="switchDemoRole('kitchen')" id="demo-tab-kitchen" class="py-2 px-2.5 rounded-xl text-xs font-bold bg-surface-container-low text-slate-700 hover:bg-surface-container transition-all text-center">
                            👨‍🍳 Kitchen KDS
                        </button>
                    </div>

                    <!-- Role Credentials Card -->
                    <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-semibold">Demo Role Privilege:</span>
                            <span id="demo-role-name" class="px-2 py-0.5 rounded bg-indigo-100 text-indigo-700 text-xs font-bold">Full Super-Admin Access</span>
                        </div>
                        <div class="space-y-1.5 font-mono text-xs">
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200">
                                <span class="text-slate-500">Email:</span>
                                <span id="demo-email-val" class="font-bold text-slate-900 select-all">admin@smcloudit.top</span>
                            </div>
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200">
                                <span class="text-slate-500">Password:</span>
                                <span id="demo-pass-val" class="font-bold text-slate-900 select-all">12345678</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2">
                        <a href="{{ route('login') }}" class="w-full py-3 px-4 rounded-xl bg-primary-container text-on-primary text-xs sm:text-sm font-bold flex items-center justify-center gap-2 hover:opacity-90 shadow-md transition-all">
                            <span>অটো-লগইন করে ডেমো ওপেন করুন</span>
                            <span class="material-symbols-outlined text-[18px]">login</span>
                        </a>
                        <p class="text-center text-[10px] text-slate-400">
                            কোনো রেজিস্ট্রেশনের প্রয়োজন নেই, সরাসরি লাইভ স্যান্ডবক্স টেস্ট করুন
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="w-full bg-surface-container-low border-t border-border-subtle py-10 sm:py-14 lg:py-16">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- 5-Column Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-10 mb-8 sm:mb-10">
                
                <!-- Column 1: Brand & Bio & Socials -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <a href="{{ url('/') }}" class="inline-block" title="{{ $comName }}">
                            <img alt="{{ $comName }}" class="h-9 sm:h-11 md:h-12 w-auto object-contain max-h-14" src="{{ $systemLogo }}"/>
                        </a>
                    </div>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                        Enterprise retail cloud operating system powering superstores, omnichannel merchants, and automated inventories across Bangladesh.
                    </p>
                    <div class="flex items-center gap-1.5 text-[10px] sm:text-xs text-tertiary bg-surface-card w-fit px-3 py-1 rounded-full border border-border-subtle shadow-xs font-semibold mb-4">
                        <span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span>
                        <span>POS CLOUD ACTIVE • 99.98% UPTIME</span>
                    </div>

                    <!-- Official Social Media Icons -->
                    <div>
                        <p class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider mb-2">Connect With Us</p>
                        <div class="flex items-center gap-2">
                            <!-- Facebook -->
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-surface-card border border-border-subtle flex items-center justify-center text-[#1877F2] hover:bg-[#1877F2] hover:text-white hover:border-[#1877F2] transition-all shadow-2xs hover:scale-110" title="Facebook">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <!-- YouTube -->
                            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-surface-card border border-border-subtle flex items-center justify-center text-[#FF0000] hover:bg-[#FF0000] hover:text-white hover:border-[#FF0000] transition-all shadow-2xs hover:scale-110" title="YouTube">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                            <!-- LinkedIn -->
                            <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-surface-card border border-border-subtle flex items-center justify-center text-[#0A66C2] hover:bg-[#0A66C2] hover:text-white hover:border-[#0A66C2] transition-all shadow-2xs hover:scale-110" title="LinkedIn">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <!-- Instagram -->
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-surface-card border border-border-subtle flex items-center justify-center text-[#E4405F] hover:bg-gradient-to-tr hover:from-[#f09433] hover:via-[#dc2743] hover:to-[#bc1888] hover:text-white hover:border-transparent transition-all shadow-2xs hover:scale-110" title="Instagram">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <!-- WhatsApp -->
                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-surface-card border border-border-subtle flex items-center justify-center text-[#25D366] hover:bg-[#25D366] hover:text-white hover:border-[#25D366] transition-all shadow-2xs hover:scale-110" title="WhatsApp">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            </a>
                            <!-- X / Twitter -->
                            <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-surface-card border border-border-subtle flex items-center justify-center text-slate-800 hover:bg-black hover:text-white hover:border-black transition-all shadow-2xs hover:scale-110" title="X (Twitter)">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Solutions -->
                <div>
                    <h4 class="text-sm sm:text-base font-bold text-on-surface mb-3 sm:mb-4">Solutions</h4>
                    <ul class="space-y-2 text-xs sm:text-sm text-on-surface-variant font-medium">
                        <li><a class="hover:text-primary transition-colors" href="#solutions">Single Shop POS</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#solutions">Multi-Shop Outlets</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#solutions">Mobile POS Android/iOS</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#solutions">Custom ERP Integration</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#features">Offline Sync Module</a></li>
                    </ul>
                </div>

                <!-- Column 3: Our Live Projects -->
                <div>
                    <h4 class="text-sm sm:text-base font-bold text-on-surface mb-3 sm:mb-4 flex items-center gap-1.5">
                        <span>Live Projects</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </h4>
                    <ul class="space-y-2 text-xs sm:text-sm text-on-surface-variant font-medium">
                        <li><a class="hover:text-primary transition-colors flex items-center gap-1" href="https://e-commerce.smcloudit.top/" target="_blank" rel="noopener noreferrer"><span>eCommerce Store</span> <span class="material-symbols-outlined text-[13px] text-slate-400">open_in_new</span></a></li>
                        <li><a class="hover:text-primary transition-colors flex items-center gap-1" href="https://resturentpos.smcloudit.top/" target="_blank" rel="noopener noreferrer"><span>Restaurant POS &amp; KDS</span> <span class="material-symbols-outlined text-[13px] text-slate-400">open_in_new</span></a></li>
                        <li><a class="hover:text-primary transition-colors flex items-center gap-1" href="https://smcloudit.top/" target="_blank" rel="noopener noreferrer"><span>SM Cloud IT Portal</span> <span class="material-symbols-outlined text-[13px] text-slate-400">open_in_new</span></a></li>
                        <li><a class="hover:text-primary transition-colors" href="#projects">Explore All Projects</a></li>
                    </ul>
                </div>

                <!-- Column 4: Hardware -->
                <div>
                    <h4 class="text-sm sm:text-base font-bold text-on-surface mb-3 sm:mb-4">Hardware</h4>
                    <ul class="space-y-2 text-xs sm:text-sm text-on-surface-variant font-medium">
                        <li><a class="hover:text-primary transition-colors" href="#hardware-section">Barcode Handheld Scanners</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#hardware-section">Thermal Receipt Printers</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#hardware-section">Heavy Duty Cash Drawers</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#hardware-section">Digital Weighing Scales</a></li>
                    </ul>
                </div>

                <!-- Column 5: Support & Contact -->
                <div>
                    <h4 class="text-sm sm:text-base font-bold text-on-surface mb-3 sm:mb-4">Support &amp; Contact</h4>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-1">{{ $comAddress }}</p>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-3">Helpline: {{ $primaryPhone }}</p>
                </div>

            </div>

            <!-- Bank & Payment Gateways Partner Bar -->
            <div class="py-5 my-6 border-y border-border-subtle flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                    <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                    <span>স্বীকৃত ব্যাংক ও সিকিউর পেমেন্ট মেথড:</span>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5">
                    <!-- bKash -->
                    <div class="transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 cursor-pointer" title="bKash">
                        <img src="{{ asset('images/payments/bkash.png') }}" alt="bKash" class="h-10 sm:h-12 w-auto object-contain rounded-md" />
                    </div>
                    <!-- VISA -->
                    <div class="transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 cursor-pointer" title="VISA">
                        <img src="{{ asset('images/payments/visa.png') }}" alt="VISA" class="h-10 sm:h-12 w-auto object-contain rounded-md" />
                    </div>
                    <!-- MasterCard -->
                    <div class="transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 cursor-pointer" title="MasterCard">
                        <img src="{{ asset('images/payments/mastercard.png') }}" alt="MasterCard" class="h-10 sm:h-12 w-auto object-contain rounded-md" />
                    </div>
                    <!-- American Express -->
                    <div class="transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 cursor-pointer" title="American Express">
                        <img src="{{ asset('images/payments/amex.png') }}" alt="American Express" class="h-10 sm:h-12 w-auto object-contain rounded-md" />
                    </div>
                    <!-- Nagad -->
                    <div class="transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 cursor-pointer" title="নগদ (Nagad)">
                        <img src="{{ asset('images/payments/nagad.png') }}" alt="নগদ" class="h-10 sm:h-12 w-auto object-contain rounded-md" />
                    </div>
                    <!-- Upay -->
                    <div class="transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 cursor-pointer" title="উপায় (Upay)">
                        <img src="{{ asset('images/payments/upay.png') }}" alt="উপায়" class="h-10 sm:h-12 w-auto object-contain rounded-md" />
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright & Policies -->
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <p class="text-xs text-on-surface-variant">© {{ date('Y') }} {{ $comName }}. Developed by SM Cloud IT. All rights reserved.</p>
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6 text-xs text-on-surface-variant font-medium">
                    <a class="hover:text-on-surface transition-colors" href="{{ route('saas.pricing') }}">Pricing</a>
                    <a class="hover:text-on-surface transition-colors" href="#contact-us">Privacy Policy</a>
                    <a class="hover:text-on-surface transition-colors" href="#contact-us">Terms of Service</a>
                    <a class="hover:text-on-surface transition-colors" href="#contact-us">System Status</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ================= FLOATING ACTION BUTTONS (CALL, WHATSAPP, SCROLL TO TOP) ================= -->
    <div class="fixed right-3.5 sm:right-5 bottom-4 sm:bottom-6 z-50 flex flex-col items-center gap-2.5 sm:gap-3 print:hidden">
        <!-- Call Helpline -->
        <a href="tel:{{ $primaryPhone }}" class="w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-[#1c2433] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:bg-[#111827] hover:scale-110 active:scale-95 transition-all duration-200 group" title="কল করুন: {{ $primaryPhone }}">
            <svg class="w-5 h-5 fill-current text-white transform group-hover:rotate-12 transition-transform duration-200" viewBox="0 0 24 24">
                <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
            </svg>
        </a>

        <!-- WhatsApp Chat -->
        <a href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20know%20more%20about%20your%20POS%20software" target="_blank" rel="noopener noreferrer" class="relative w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:bg-[#20bd5a] hover:scale-110 active:scale-95 transition-all duration-200 group" title="WhatsApp এ মেসেজ দিন">
            <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-30 pointer-events-none"></span>
            <svg class="w-6 h-6 fill-current text-white relative z-10 transform group-hover:scale-110 transition-transform duration-200" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
        </a>

    <!-- ================= RECENT ACTIVITY SOCIAL PROOF TOAST NOTIFICATION ================= -->
    <div id="social-proof-toast" class="fixed bottom-5 left-4 sm:left-6 z-40 max-w-xs sm:max-w-sm bg-white/95 backdrop-blur-md rounded-2xl p-3 sm:p-3.5 shadow-2xl border border-border-subtle transition-all duration-500 transform translate-y-24 opacity-0 pointer-events-none group/toast hover:pointer-events-auto">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 shadow-2xs mt-0.5">
                <span id="toast-icon" class="material-symbols-outlined text-[20px]">shopping_cart_checkout</span>
            </div>
            <div class="flex-1 pr-4">
                <p id="toast-title" class="text-xs font-bold text-slate-900 leading-tight">ঢাকা, মিরপুর থেকে একজন মার্চেন্ট</p>
                <p id="toast-desc" class="text-[11px] text-slate-600 mt-0.5">14-Day Free Trial অ্যাকাউন্ট শুরু করেছেন</p>
                <div class="flex items-center gap-2 mt-1 text-[9px] text-slate-400 font-medium">
                    <span class="flex items-center gap-0.5 text-emerald-600 font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        ভেরিফায়েড অ্যাক্টিভিটি
                    </span>
                    <span>•</span>
                    <span id="toast-time">৩ মিনিট আগে</span>
                </div>
            </div>
            <button type="button" onclick="dismissToast()" class="absolute top-2 right-2 text-slate-400 hover:text-slate-700 p-0.5 rounded-md hover:bg-slate-100 transition-colors" title="বন্ধ করুন">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
    </div>

    <!-- ================= FLOATING ACTION BUTTONS (CALL, WHATSAPP, SCROLL TO TOP) ================= -->
    <div class="fixed right-3.5 sm:right-5 bottom-4 sm:bottom-6 z-50 flex flex-col items-center gap-2.5 sm:gap-3 print:hidden">
        <!-- Call Helpline -->
        <a href="tel:{{ $primaryPhone }}" class="w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-[#1c2433] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:bg-[#111827] hover:scale-110 active:scale-95 transition-all duration-200 group" title="কল করুন: {{ $primaryPhone }}">
            <svg class="w-5 h-5 fill-current text-white transform group-hover:rotate-12 transition-transform duration-200" viewBox="0 0 24 24">
                <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
            </svg>
        </a>

        <!-- WhatsApp Chat -->
        <a href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20know%20more%20about%20your%20POS%20software" target="_blank" rel="noopener noreferrer" class="relative w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:bg-[#20bd5a] hover:scale-110 active:scale-95 transition-all duration-200 group" title="WhatsApp এ মেসেজ দিন">
            <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-30 pointer-events-none"></span>
            <svg class="w-6 h-6 fill-current text-white relative z-10 transform group-hover:scale-110 transition-transform duration-200" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
        </a>

        <!-- Scroll to Top -->
        <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-[#1c2433] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:bg-[#111827] hover:scale-110 active:scale-95 transition-all duration-200 group cursor-pointer" title="উপরে যান">
            <svg class="w-6 h-6 stroke-current stroke-[3] fill-none transform group-hover:-translate-y-1 transition-transform duration-200" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
            </svg>
        </button>
    </div>

    <!-- Interactive Client Scripts -->
    <script>
        let currentUnitCost = 0;
        let currentQty = 1;
        let currentProdName = "";
        const whatsappNumber = "{{ $cleanPhone }}";

        // ==========================================
        // 1. ORDER & DEMO MODAL HANDLERS
        // ==========================================
        function openOrderModal(productName, unitPrice) {
            currentProdName = productName;
            currentUnitCost = parseInt(unitPrice, 10);
            currentQty = 1;

            document.getElementById('modal-product-name').innerText = productName;
            document.getElementById('modal-product-price').innerText = currentUnitCost.toLocaleString();
            document.getElementById('modal-qty').innerText = currentQty;
            document.getElementById('modal-total-price').innerText = (currentUnitCost * currentQty).toLocaleString();

            document.getElementById('cod-order-modal').classList.remove('hidden');
        }

        function closeOrderModal() {
            document.getElementById('cod-order-modal').classList.add('hidden');
        }

        function adjustQty(delta) {
            currentQty = Math.max(1, currentQty + delta);
            document.getElementById('modal-qty').innerText = currentQty;
            document.getElementById('modal-total-price').innerText = (currentUnitCost * currentQty).toLocaleString();
        }

        function handleOrderSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('order-customer-name').value;
            const phone = document.getElementById('order-customer-phone').value;
            const addr = document.getElementById('order-customer-address').value;
            const total = currentUnitCost * currentQty;

            const message = `আসসালামু আলাইকুম, আমি {{ $comName }} হার্ডওয়্যার অর্ডার করতে চাই:\n\n` +
                            `পণ্য: ${currentProdName}\n` +
                            `পরিমাণ: ${currentQty} টি\n` +
                            `মোট মূল্য: ৳ ${total.toLocaleString()} BDT\n\n` +
                            `গ্রাহক নাম: ${name}\n` +
                            `মোবাইল: ${phone}\n` +
                            `ডেলিভারি ঠিকানা: ${addr}`;

            const waUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
            window.open(waUrl, '_blank');
            closeOrderModal();
        }

        function handleDemoSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('demo-name').value;
            const phone = document.getElementById('demo-phone').value;
            const type = document.getElementById('demo-type').value;

            const message = `Hi {{ $comName }}, I would like to schedule a Live Platform Demo:\n\n` +
                            `Name: ${name}\n` +
                            `Phone: ${phone}\n` +
                            `Business Type: ${type}`;

            const waUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
            window.open(waUrl, '_blank');
            document.getElementById('demo-modal').classList.add('hidden');
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        // ==========================================
        // 2. PROJECT FILTER TABS & DEVICE TOGGLE
        // ==========================================
        function filterProjects(category) {
            const filterBtns = document.querySelectorAll('.project-filter-btn');
            filterBtns.forEach((btn) => {
                const isCurrent = btn.getAttribute('data-project-filter') === category;
                if (isCurrent) {
                    btn.className = "project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-primary text-white shadow-md transition-all";
                } else {
                    btn.className = "project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-surface-card text-on-surface-variant hover:text-primary border border-border-subtle hover:bg-surface-container-low transition-all";
                }
            });

            const cards = document.querySelectorAll('.project-card-item');
            cards.forEach((card) => {
                const cardCat = card.getAttribute('data-category');
                if (category === 'all' || cardCat === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function toggleProjectDevice(frameId, deviceType, btn) {
            const frame = document.getElementById(frameId);
            if (!frame) return;

            const btnContainer = btn.parentElement;
            if (btnContainer) {
                const buttons = btnContainer.querySelectorAll('button');
                buttons.forEach(b => {
                    b.className = "px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800";
                });
                btn.className = "px-2 py-0.5 rounded-md bg-white text-primary shadow-2xs font-bold";
            }

            if (deviceType === 'mobile') {
                frame.classList.add('is-mobile-view');
            } else {
                frame.classList.remove('is-mobile-view');
            }
        }

        // ==========================================
        // 3. QUICK LIVE SANDBOX PREVIEW MODAL
        // ==========================================
        function openLivePreviewModal(title, url, category) {
            const modal = document.getElementById('quick-preview-modal');
            const iframe = document.getElementById('preview-iframe');
            const titleEl = document.getElementById('preview-modal-title');
            const badgeEl = document.getElementById('preview-modal-badge');
            const extEl = document.getElementById('preview-modal-external');
            const loading = document.getElementById('preview-loading');

            if (!modal || !iframe) return;

            if (titleEl) titleEl.innerText = title;
            if (badgeEl) badgeEl.innerText = category || 'Live';
            if (extEl) extEl.href = url;

            if (loading) loading.style.display = 'flex';
            iframe.src = url;

            setModalViewport('desktop');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLivePreviewModal() {
            const modal = document.getElementById('quick-preview-modal');
            const iframe = document.getElementById('preview-iframe');
            if (modal) modal.classList.add('hidden');
            if (iframe) iframe.src = 'about:blank';
            document.body.style.overflow = '';
        }

        function hidePreviewLoading() {
            const loading = document.getElementById('preview-loading');
            if (loading) loading.style.display = 'none';
        }

        function setModalViewport(type) {
            const container = document.getElementById('preview-frame-container');
            const btnDesktop = document.getElementById('vp-btn-desktop');
            const btnTablet = document.getElementById('vp-btn-tablet');
            const btnMobile = document.getElementById('vp-btn-mobile');

            [btnDesktop, btnTablet, btnMobile].forEach(b => {
                if (b) b.className = "px-2.5 py-1 rounded-md text-[11px] font-bold text-slate-300 hover:text-white flex items-center gap-1 transition-all";
            });

            if (!container) return;

            if (type === 'mobile') {
                container.style.maxWidth = '390px';
                container.style.borderRadius = '24px';
                container.style.border = '6px solid #1e293b';
                if (btnMobile) btnMobile.className = "px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-white flex items-center gap-1 shadow-xs transition-all";
            } else if (type === 'tablet') {
                container.style.maxWidth = '768px';
                container.style.borderRadius = '18px';
                container.style.border = '4px solid #1e293b';
                if (btnTablet) btnTablet.className = "px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-white flex items-center gap-1 shadow-xs transition-all";
            } else {
                container.style.maxWidth = '100%';
                container.style.borderRadius = '12px';
                container.style.border = 'none';
                if (btnDesktop) btnDesktop.className = "px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-white flex items-center gap-1 shadow-xs transition-all";
            }
        }

        // ==========================================
        // 4. INSTANT DEMO CREDENTIALS TABS
        // ==========================================
        function switchDemoRole(role) {
            const tabAdmin = document.getElementById('demo-tab-admin');
            const tabCashier = document.getElementById('demo-tab-cashier');
            const tabKitchen = document.getElementById('demo-tab-kitchen');
            const roleName = document.getElementById('demo-role-name');
            const emailVal = document.getElementById('demo-email-val');
            const passVal = document.getElementById('demo-pass-val');

            [tabAdmin, tabCashier, tabKitchen].forEach(t => {
                if (t) t.className = "py-2 px-2.5 rounded-xl text-xs font-bold bg-surface-container-low text-slate-700 hover:bg-surface-container transition-all text-center";
            });

            if (role === 'cashier') {
                if (tabCashier) tabCashier.className = "py-2 px-2.5 rounded-xl text-xs font-bold bg-primary text-white shadow-xs transition-all text-center";
                if (roleName) roleName.innerText = "Billing Counter & POS Terminal Access";
                if (emailVal) emailVal.innerText = "cashier@smcloudit.top";
                if (passVal) passVal.innerText = "12345678";
            } else if (role === 'kitchen') {
                if (tabKitchen) tabKitchen.className = "py-2 px-2.5 rounded-xl text-xs font-bold bg-secondary-container text-white shadow-xs transition-all text-center";
                if (roleName) roleName.innerText = "Kitchen KDS Display Screen";
                if (emailVal) emailVal.innerText = "kitchen@smcloudit.top";
                if (passVal) passVal.innerText = "12345678";
            } else {
                if (tabAdmin) tabAdmin.className = "py-2 px-2.5 rounded-xl text-xs font-bold bg-primary text-white shadow-xs transition-all text-center";
                if (roleName) roleName.innerText = "Full Super-Admin Access";
                if (emailVal) emailVal.innerText = "admin@smcloudit.top";
                if (passVal) passVal.innerText = "12345678";
            }
        }

        // ==========================================
        // 5. INTERACTIVE ROI SAVINGS CALCULATOR
        // ==========================================
        function calculateROI() {
            const ordersEl = document.getElementById('roi-orders-slider');
            const outletsEl = document.getElementById('roi-outlets-slider');
            const aovEl = document.getElementById('roi-aov-slider');

            if (!ordersEl || !outletsEl || !aovEl) return;

            const orders = parseInt(ordersEl.value, 10);
            const outlets = parseInt(outletsEl.value, 10);
            const aov = parseInt(aovEl.value, 10);

            // Update UI Labels
            const valOrders = document.getElementById('val-orders');
            const valOutlets = document.getElementById('val-outlets');
            const valAov = document.getElementById('val-aov');
            if (valOrders) valOrders.innerText = orders.toLocaleString();
            if (valOutlets) valOutlets.innerText = outlets.toLocaleString();
            if (valAov) valAov.innerText = aov.toLocaleString();

            // Mathematical Model Computation
            const grossMonthly = orders * aov * 30 * outlets;
            const savings = Math.round(grossMonthly * 0.034 + outlets * 4500);
            const hours = Math.round(outlets * 26 + (orders / 25) * 6);
            const speed = orders >= 250 ? '12x' : '10x';

            const outSavings = document.getElementById('roi-monthly-savings');
            const outHours = document.getElementById('roi-hours-saved');
            const outSpeed = document.getElementById('roi-speed-boost');
            if (outSavings) outSavings.innerText = savings.toLocaleString();
            if (outHours) outHours.innerText = hours.toLocaleString();
            if (outSpeed) outSpeed.innerText = speed;

            const waBtn = document.getElementById('roi-whatsapp-btn');
            if (waBtn) {
                const msg = `আসসালামু আলাইকুম, আমি {{ $comName }} ROI ক্যালকুলেটরে হিসেব করেছি:\n` +
                            `• দৈনিক ইনভয়েস: ${orders} টি\n` +
                            `• ব্রাঞ্চ সংখ্যা: ${outlets} টি\n` +
                            `• সম্ভাব্য মাসিক সাশ্রয়: ৳ ${savings.toLocaleString()} BDT\n\n` +
                            `আমি এই প্যাকেজটি নিয়ে আলোচনা করতে চাই।`;
                waBtn.href = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(msg)}`;
            }
        }

        // ==========================================
        // 6. INTERACTIVE WHATSAPP QUOTATION BUILDER
        // ==========================================
        function updateQuotation() {
            let monthlyTotal = 1200; // Base core plan
            let hardwareTotal = 0;

            // Monthly Addons
            const multioutlet = document.getElementById('mod-multioutlet');
            const ecommerce = document.getElementById('mod-ecommerce');
            const restaurant = document.getElementById('mod-restaurant');
            const sms = document.getElementById('mod-sms');
            const courier = document.getElementById('mod-courier');

            if (multioutlet && multioutlet.checked) monthlyTotal += 500;
            if (ecommerce && ecommerce.checked) monthlyTotal += 1000;
            if (restaurant && restaurant.checked) monthlyTotal += 500;
            if (sms && sms.checked) monthlyTotal += 300;
            if (courier && courier.checked) monthlyTotal += 300;

            // Hardware One-Time
            const printer = document.getElementById('hw-printer');
            const scanner = document.getElementById('hw-scanner');
            const drawer = document.getElementById('hw-drawer');

            if (printer && printer.checked) hardwareTotal += 6950;
            if (scanner && scanner.checked) hardwareTotal += 2850;
            if (drawer && drawer.checked) hardwareTotal += 4250;

            const outMonthly = document.getElementById('quote-monthly-total');
            const outHardware = document.getElementById('quote-hardware-total');
            if (outMonthly) outMonthly.innerText = monthlyTotal.toLocaleString();
            if (outHardware) outHardware.innerText = hardwareTotal.toLocaleString();
        }

        function sendWhatsAppQuotation() {
            const name = document.getElementById('quote-name') ? document.getElementById('quote-name').value.trim() : '';
            const business = document.getElementById('quote-business') ? document.getElementById('quote-business').value.trim() : '';

            let monthlyTotal = 1200;
            let hardwareTotal = 0;
            let selectedItems = ['• Cloud POS Core Engine (ইনক্লুডেড)'];

            if (document.getElementById('mod-multioutlet')?.checked) {
                monthlyTotal += 500;
                selectedItems.push('• মাল্টি-আউটলেট সিঙ্ক (+৳ ৫০০/মাস)');
            }
            if (document.getElementById('mod-ecommerce')?.checked) {
                monthlyTotal += 1000;
                selectedItems.push('• অনলাইন ই-কমার্স শপ (+৳ ১,০০০/মাস)');
            }
            if (document.getElementById('mod-restaurant')?.checked) {
                monthlyTotal += 500;
                selectedItems.push('• রেস্টুরেন্ট KDS ও টেবিল (+৳ ৫০০/মাস)');
            }
            if (document.getElementById('mod-sms')?.checked) {
                monthlyTotal += 300;
                selectedItems.push('• অটো এসএমএস ও অ্যালার্ট (+৳ ৩০০/মাস)');
            }
            if (document.getElementById('mod-courier')?.checked) {
                monthlyTotal += 300;
                selectedItems.push('• অটো কুরিয়ার এপিআই (+৳ ৩০০/মাস)');
            }

            let hwItems = [];
            if (document.getElementById('hw-printer')?.checked) {
                hardwareTotal += 6950;
                hwItems.push('• ৮০মিমি থার্মাল প্রিন্টার (৳ ৬,৯৫০)');
            }
            if (document.getElementById('hw-scanner')?.checked) {
                hardwareTotal += 2850;
                hwItems.push('• বারকোড স্ক্যানার (৳ ২,৮৫০)');
            }
            if (document.getElementById('hw-drawer')?.checked) {
                hardwareTotal += 4250;
                hwItems.push('• হেভি ডিউটি ক্যাশ ড্রয়ার (৳ ৪,২৫০)');
            }

            let msg = `আসসালামু আলাইকুম, আমি {{ $comName }} কাস্টম কোটেশন তৈরি করেছি:\n\n`;
            if (name) msg += `গ্রাহক: ${name}\n`;
            if (business) msg += `প্রতিষ্ঠান: ${business}\n\n`;

            msg += `📋 নির্বাচিত সফটওয়্যার মডিউল:\n` + selectedItems.join('\n') + `\n\n`;
            if (hwItems.length > 0) {
                msg += `🖨️ নির্বাচিত হার্ডওয়্যার:\n` + hwItems.join('\n') + `\n\n`;
            }

            msg += `💰 হিসাব সারাংশ:\n` +
                   `• মাসিক সাবস্ক্রিপশন: ৳ ${monthlyTotal.toLocaleString()} BDT / মাস\n` +
                   `• হার্ডওয়্যার এককালীন: ৳ ${hardwareTotal.toLocaleString()} BDT\n\n` +
                   `অনুগ্রহ করে প্যাকেজটি অ্যাক্টিভ করার প্রক্রিয়া জানিয়ে সহযোগিতা করবেন।`;

            const waUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(msg)}`;
            window.open(waUrl, '_blank');
        }

        // ==========================================
        // 7. RECENT ACTIVITY SOCIAL PROOF TOAST ENGINE
        // ==========================================
        const socialProofEvents = [
            { title: "ঢাকা, মিরপুর থেকে একজন মার্চেন্ট", desc: "14-Day Free Trial অ্যাকাউন্ট শুরু করেছেন", time: "২ মিনিট আগে", icon: "shopping_cart_checkout" },
            { title: "চট্টগ্রাম, জিইসি থেকে একটি ক্যাফে", desc: "Restaurant POS & KDS ডেমো বুক করেছেন", time: "৫ মিনিট আগে", icon: "restaurant" },
            { title: "উত্তরা থেকে একটি ফ্যাশন ব্র্যান্ড", desc: "Multi-Outlet POS কানেক্ট করেছে", time: "৮ মিনিট আগে", icon: "store" },
            { title: "সিলেট থেকে একজন ই-কমার্স ওনার", desc: "Online Web Storefront লাইভ করেছেন", time: "১১ মিনিট আগে", icon: "rocket_launch" },
            { title: "রাজশাহী থেকে একটি রিটেইল শপ", desc: "৮০মিমি থার্মাল প্রিন্টার অর্ডার করেছেন", time: "১৫ মিনিট আগে", icon: "print" },
            { title: "ধানমন্ডি থেকে একটি সুপারশপ", desc: "Steadfast Courier API অ্যাক্টিভ করেছে", time: "১৮ মিনিট আগে", icon: "local_shipping" }
        ];

        let toastIndex = 0;
        let toastInterval = null;
        let isToastDismissed = false;

        function showNextToast() {
            if (isToastDismissed) return;
            const toast = document.getElementById('social-proof-toast');
            const titleEl = document.getElementById('toast-title');
            const descEl = document.getElementById('toast-desc');
            const timeEl = document.getElementById('toast-time');
            const iconEl = document.getElementById('toast-icon');

            if (!toast) return;

            const ev = socialProofEvents[toastIndex % socialProofEvents.length];
            toastIndex++;

            if (titleEl) titleEl.innerText = ev.title;
            if (descEl) descEl.innerText = ev.desc;
            if (timeEl) timeEl.innerText = ev.time;
            if (iconEl) iconEl.innerText = ev.icon;

            // Slide In
            toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');

            // Auto Hide after 5.5s
            setTimeout(() => {
                if (!isToastDismissed) {
                    toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
                    toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
                }
            }, 5500);
        }

        function dismissToast() {
            isToastDismissed = true;
            const toast = document.getElementById('social-proof-toast');
            if (toast) {
                toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
                toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
            }
            if (toastInterval) clearInterval(toastInterval);
        }

        // ==========================================
        // 8. PROJECT SHOWCASE FRAME & 3D ANIMATION ENGINE
        // ==========================================
        document.addEventListener('DOMContentLoaded', () => {
            // Run initial computations
            calculateROI();
            updateQuotation();

            // Start Social Proof Toast after 4 seconds, then repeat every 13 seconds
            setTimeout(() => {
                showNextToast();
                toastInterval = setInterval(showNextToast, 13000);
            }, 4000);

            // 1. Intersection Observer for Fluid Staggered Viewport Reveal
            const revealCards = document.querySelectorAll('.project-reveal');
            if ('IntersectionObserver' in window && revealCards.length > 0) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
                });

                revealCards.forEach((card) => observer.observe(card));
            } else {
                revealCards.forEach((card) => card.classList.add('is-visible'));
            }

            // 2. Interactive 3D Card Tilt with Specular Glare Tracking
            const tiltCards = document.querySelectorAll('.project-card-3d');
            const isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);

            if (!isTouchDevice && window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
                tiltCards.forEach((card) => {
                    const inner = card.querySelector('.project-card-inner');
                    let rafId = null;

                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const x = e.clientX - rect.left;
                        const y = e.clientY - rect.top;

                        const percentX = (x / rect.width) * 100;
                        const percentY = (y / rect.height) * 100;

                        // Calculate tilt angles (clamped to max ±6.5 degrees)
                        const centerX = rect.width / 2;
                        const centerY = rect.height / 2;
                        const rotateX = ((y - centerY) / centerY) * -6.5;
                        const rotateY = ((x - centerX) / centerX) * 6.5;

                        if (rafId) cancelAnimationFrame(rafId);
                        rafId = requestAnimationFrame(() => {
                            card.style.setProperty('--mouse-x', `${percentX.toFixed(1)}%`);
                            card.style.setProperty('--mouse-y', `${percentY.toFixed(1)}%`);
                            if (inner) {
                                inner.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) scale3d(1.015, 1.015, 1.015)`;
                            }
                        });
                    });

                    card.addEventListener('mouseleave', () => {
                        if (rafId) cancelAnimationFrame(rafId);
                        if (inner) {
                            inner.style.transition = 'transform 0.5s cubic-bezier(0.23, 1, 0.32, 1)';
                            inner.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
                            setTimeout(() => {
                                if (inner) inner.style.transition = 'transform 0.15s ease-out';
                            }, 500);
                        }
                    });

                    card.addEventListener('mouseenter', () => {
                        if (inner) {
                            inner.style.transition = 'transform 0.15s ease-out';
                        }
                    });
                });
            }

            // 3. Mockup Frame Laser Scanner Effect on Hover
            const mockupScreens = document.querySelectorAll('.project-frame-screen');
            mockupScreens.forEach((screen) => {
                if (!screen.querySelector('.project-scanner-beam')) {
                    const scanner = document.createElement('div');
                    scanner.className = 'project-scanner-beam';
                    screen.appendChild(scanner);
                }
            });
        });
    </script>
</body>
</html>