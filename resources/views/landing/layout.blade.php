@php
    $sysLogo = get_setting('system_logo');
    $sysIcon = get_setting('system_icon');
    $systemLogo = $systemLogo ?? ((!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png')));
    $systemIcon = $systemIcon ?? ((!empty($sysIcon) && file_exists(public_path('uploads/logo/' . $sysIcon)))
        ? url('uploads/logo/' . $sysIcon)
        : (file_exists(public_path('uploads/logo/' . $sysLogo)) ? url('uploads/logo/' . $sysLogo) : url('backend/images/favicon.png')));
    $favicon = $favicon ?? $systemIcon;
    $comName = $comName ?? (get_setting('com_name') ?: 'SM Cloud POS');
    $comPhone = $comPhone ?? (get_setting('com_phone') ?: '01721551970, 01575424059');
    $comEmail = $comEmail ?? (get_setting('com_email') ?: 'info@smcloudit.top');
    $comAddress = $comAddress ?? (get_setting('com_address') ?: 'Dhaka, Bangladesh');
    $primaryPhone = $primaryPhone ?? (explode(',', $comPhone)[0] ?? '01721551970');
    $cleanPhone = $cleanPhone ?? preg_replace('/[^0-9]/', '', $primaryPhone);
    if (!str_starts_with($cleanPhone, '880') && str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '88' . $cleanPhone;
    } elseif (!str_starts_with($cleanPhone, '880')) {
        $cleanPhone = '8801721551970';
    }

    // Prepare hardware products grouped by category for navbar
    $navHardwareProducts = function_exists('get_landing_hardware_products') ? get_landing_hardware_products() : [];
    $navCategories = [];
    foreach ($navHardwareProducts as $p) {
        if (!($p['is_active'] ?? true)) continue;
        $cat = trim($p['category_bn'] ?? '');
        if (empty($cat)) $cat = 'পিওএস হার্ডওয়্যার';
        $navCategories[$cat][] = $p;
    }

    $navCatIcons = [
        'থার্মাল পিওএস প্রিন্টার' => 'print',
        'বারকোড ও কিউআর স্ক্যানার' => 'qr_code_scanner',
        'ক্যাশ ড্রয়ার' => 'point_of_sale',
        'সুপারশপ টেবিল স্ক্যানার' => 'barcode_scanner',
        'টাচ টার্মিনাল মেশিন' => 'desktop_windows',
        'ওয়েট স্কেল মেশিন' => 'scale',
        'লেবেল স্টিকার প্রিন্টার' => 'label',
        'রোল পেপার বান্ডেল' => 'receipt_long',
    ];

    $getCatIcon = function($catName) use ($navCatIcons) {
        if (isset($navCatIcons[$catName])) return $navCatIcons[$catName];
        $lower = mb_strtolower($catName);
        if (str_contains($lower, 'প্রিন্টার') || str_contains($lower, 'print')) return 'print';
        if (str_contains($lower, 'স্ক্যানার') || str_contains($lower, 'scan')) return 'qr_code_scanner';
        if (str_contains($lower, 'ড্রয়ার') || str_contains($lower, 'drawer')) return 'point_of_sale';
        if (str_contains($lower, 'স্কেল') || str_contains($lower, 'scale')) return 'scale';
        if (str_contains($lower, 'টার্মিনাল') || str_contains($lower, 'touch') || str_contains($lower, 'pos')) return 'desktop_windows';
        if (str_contains($lower, 'লেবেল') || str_contains($lower, 'label')) return 'label';
        if (str_contains($lower, 'রোল') || str_contains($lower, 'পেপার') || str_contains($lower, 'paper')) return 'receipt_long';
        return 'devices_other';
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta content="web_standard" name="shell-type"/>
    <title>@yield('title', ($comName ?? 'SM Cloud POS') . ' — All-in-One Cloud POS, Single Shop, Multi-Outlet & eCommerce Platform')</title>
    <meta name="description" content="@yield('meta_description', 'Build and scale your single shop retail, multi-shop outlet sales, counter POS billing, inventory, couriers & online store with ' . ($comName ?? 'SM Cloud POS') . '.')" />
    <link rel="shortcut icon" href="{{ $favicon ?? asset('backend/images/favicon.png') }}" type="image/x-icon">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet"/>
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
                <a class="flex items-center group py-1" href="{{ route('landing') }}" title="{{ $comName }}">
                    <img alt="{{ $comName }}" class="h-9 sm:h-12 md:h-14 w-auto object-contain max-h-16 transition-transform hover:scale-105" src="{{ $systemLogo }}"/>
                </a>
                <nav class="hidden xl:flex items-center gap-5">
                    <a class="transition-colors font-label-md {{ request()->routeIs('landing') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }}" href="{{ route('landing') }}">Home</a>
                    
                    <!-- CATEGORY MEGA MENU DROPDOWN -->
                    <div class="relative group py-2">
                        <a class="font-label-md text-label-md {{ request()->routeIs('landing.hardware*') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors flex items-center gap-1 cursor-pointer" href="{{ route('landing.hardware') }}">
                            <span>Category</span>
                            <span class="material-symbols-outlined text-[16px] transition-transform duration-200 group-hover:rotate-180">expand_more</span>
                        </a>
                        <div class="absolute top-full -left-20 hidden group-hover:block w-[880px] max-w-[92vw] bg-surface-card rounded-2xl shadow-[0_20px_50px_-10px_rgba(15,23,42,0.18)] border border-border-subtle z-50 p-5 animate-in fade-in duration-150">
                            <!-- Dropdown Header -->
                            <div class="flex items-center justify-between pb-3 mb-3.5 border-b border-border-subtle">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-bold">
                                        <span class="material-symbols-outlined text-[20px]">category</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-sm text-on-surface">হার্ডওয়্যার ক্যাটাগরি ও পণ্য সমূহ</h4>
                                        <p class="text-[11px] text-on-surface-variant">ক্যাটাগরি অনুযায়ী আপনার প্রয়োজনীয় পিওএস ডিভাইস বেছে নিন</p>
                                    </div>
                                </div>
                                <a href="{{ route('landing.hardware') }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold text-primary hover:bg-surface-container transition-colors">
                                    <span>সব পণ্য একসাথে দেখুন</span>
                                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                                </a>
                            </div>

                            <!-- 3-Column Categorized Grid -->
                            <div class="grid grid-cols-3 gap-3 max-h-[440px] overflow-y-auto pr-1">
                                @foreach($navCategories as $catName => $catProducts)
                                    <div class="p-3 rounded-xl bg-surface-container-low/50 hover:bg-surface-container-low border border-border-subtle/70 transition-all flex flex-col justify-between group/cat">
                                        <div>
                                            <!-- Category Title Link -->
                                            <a href="{{ route('landing.hardware', ['category' => $catName]) }}" class="flex items-center justify-between gap-1.5 mb-2 pb-1.5 border-b border-border-subtle/50 group-hover/cat:text-primary transition-colors">
                                                <div class="flex items-center gap-1.5 min-w-0">
                                                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">{{ $getCatIcon($catName) }}</span>
                                                    <span class="text-xs font-bold truncate text-on-surface group-hover/cat:text-primary">{{ $catName }}</span>
                                                </div>
                                                <span class="text-[10px] font-semibold px-1.5 py-0.2 rounded-full bg-surface-card border border-border-subtle text-slate-500 shrink-0">
                                                    {{ count($catProducts) }}
                                                </span>
                                            </a>

                                            <!-- Product List in this Category -->
                                            <div class="space-y-1.5">
                                                @foreach(array_slice($catProducts, 0, 3) as $np)
                                                    @php
                                                        $npImg = (!empty($np['image']) && file_exists(public_path($np['image'])))
                                                            ? asset($np['image'])
                                                            : asset('backend/images/hardware/pos_thermal_printer.jpg');
                                                    @endphp
                                                    <a href="{{ route('landing.hardware.detail', $np['slug'] ?? $np['id']) }}" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-surface-card border border-transparent hover:border-border-subtle/60 transition-all group/item">
                                                        <img src="{{ $npImg }}" alt="{{ $np['name_bn'] }}" class="w-8 h-8 object-cover rounded-md border border-border-subtle shrink-0">
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-[11px] font-semibold text-on-surface group-hover/item:text-primary truncate leading-tight">{{ $np['name_bn'] }}</p>
                                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                                <span class="text-[11px] font-bold text-primary">৳{{ number_format((float)($np['price'] ?? 0)) }}</span>
                                                                @if(!empty($np['regular_price']) && (float)$np['regular_price'] > (float)$np['price'])
                                                                    <span class="text-[10px] text-slate-400 line-through">৳{{ number_format((float)$np['regular_price']) }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <span class="material-symbols-outlined text-[14px] text-slate-300 group-hover/item:text-primary transition-colors shrink-0">chevron_right</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Category Footer Link -->
                                        <div class="mt-2 pt-1.5 border-t border-border-subtle/40">
                                            <a href="{{ route('landing.hardware', ['category' => $catName]) }}" class="text-[11px] font-bold text-primary hover:underline inline-flex items-center gap-0.5">
                                                <span>{{ $catName }} সব দেখুন</span>
                                                <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Dropdown Bottom Footer -->
                            <div class="mt-3.5 pt-3 border-t border-border-subtle flex items-center justify-between text-xs bg-surface-container-low/40 rounded-xl px-3 py-2.5">
                                <div class="flex items-center gap-2 text-on-surface-variant text-[11px] sm:text-xs">
                                    <span class="material-symbols-outlined text-emerald-600 text-[18px]">verified</span>
                                    <span>১০০% অফিসিয়াল ওয়ারেন্টি • সারা দেশে ক্যাশ অন ডেলিভারি</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('আসসালামু আলাইকুম, আমি পিওএস হার্ডওয়্যার ডিভাইস সম্পর্কে জানতে চাচ্ছি।') }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 font-bold text-xs inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[15px]">chat</span>
                                        <span>WhatsApp সাপোর্ট</span>
                                    </a>
                                    <a href="{{ route('landing.hardware') }}" class="px-3.5 py-1.5 rounded-lg bg-primary text-on-primary font-bold text-xs shadow-sm hover:opacity-90 transition-opacity">
                                        সকল ডিভাইস দেখুন
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative group py-2">
                        <a class="font-label-md text-label-md {{ request()->routeIs('landing.solutions') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors flex items-center gap-1" href="{{ route('landing.solutions') }}">
                            Solutions
                            <span class="material-symbols-outlined text-[16px]">expand_more</span>
                        </a>
                        <div class="absolute top-full left-0 hidden group-hover:flex flex-col w-56 p-2 bg-surface-card rounded-xl shadow-[0_16px_32px_-8px_rgba(79,70,229,0.12)] border border-border-subtle z-50">
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="{{ route('landing.solutions') }}#single-shop">Single Shop POS</a>
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="{{ route('landing.solutions') }}#multi-shop">Multi-Shop Outlets</a>
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="{{ route('landing.solutions') }}#mobile-app">Mobile App</a>
                            <a class="px-4 py-2 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" href="{{ route('landing.solutions') }}#erp-sync">ERP Integration</a>
                        </div>
                    </div>

                    <a class="font-label-md text-label-md {{ request()->routeIs('landing.features') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors" href="{{ route('landing.features') }}">Features</a>
                    <a class="font-label-md text-label-md {{ request()->routeIs('landing.projects') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors" href="{{ route('landing.projects') }}">Live Projects</a>
                    <a class="font-label-md text-label-md {{ request()->routeIs('landing.categories') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors" href="{{ route('landing.categories') }}">Categories</a>
                    <a class="font-label-md text-label-md {{ request()->routeIs('landing.hardware') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors" href="{{ route('landing.hardware') }}">Hardware &amp; Devices</a>
                    <a class="font-label-md text-label-md {{ request()->routeIs('landing.pricing') || request()->routeIs('saas.pricing') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors" href="{{ route('landing.pricing') }}">Pricing</a>
                    <a class="font-label-md text-label-md {{ request()->routeIs('landing.contact') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface' }} transition-colors" href="{{ route('landing.contact') }}">Contact Us</a>
                </nav>
            </div>

            <div class="flex items-center gap-2 sm:gap-4">
                @if(can_manage_frontend_mode())
                    @php
                        $isFrontendDisabled = is_frontend_landing_disabled();
                    @endphp
                    <a href="{{ route('super-admin.toggle-frontend') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold {{ $isFrontendDisabled ? 'bg-red-500/15 text-red-700 hover:bg-red-600 hover:text-white border border-red-300' : 'bg-amber-500/15 text-amber-800 hover:bg-amber-600 hover:text-white border border-amber-300' }} transition-all shadow-xs" title="Only you can see this button">
                        <span class="material-symbols-outlined text-[16px]">{{ $isFrontendDisabled ? 'lock' : 'toggle_on' }}</span>
                        <span>{{ $isFrontendDisabled ? 'Login Only (Click to Turn ON)' : 'Frontend: ON (Click to Turn OFF)' }}</span>
                    </a>
                @endif

                <a href="{{ route('landing.cart') }}" class="p-2 rounded-lg text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center relative" title="Shopping Cart">
                    <span class="material-symbols-outlined text-[22px]">shopping_cart</span>
                </a>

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
        <div id="mobile-menu" class="hidden xl:hidden bg-surface-card border-t border-border-subtle px-4 py-4 space-y-2 shadow-2xl animate-in slide-in-from-top duration-200 max-h-[85vh] overflow-y-auto">
            @if(can_manage_frontend_mode())
                @php
                    $isFrontendDisabled = is_frontend_landing_disabled();
                @endphp
                <div class="p-2.5 rounded-xl {{ $isFrontendDisabled ? 'bg-red-500/10 border border-red-300' : 'bg-amber-500/10 border border-amber-300' }} mb-2">
                    <div class="text-[11px] font-bold text-amber-800 mb-1 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">admin_panel_settings</span>
                        <span>Admin Control:</span>
                    </div>
                    <a href="{{ route('super-admin.toggle-frontend') }}" class="block w-full py-2 px-3 text-center rounded-lg text-xs font-bold {{ $isFrontendDisabled ? 'bg-emerald-600' : 'bg-red-600' }} text-white shadow-xs">
                        {{ $isFrontendDisabled ? 'Turn ON Frontend' : 'Turn OFF Frontend (Login Only)' }}
                    </a>
                </div>
            @endif
            <a href="{{ route('landing') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('landing') ? 'bg-surface-container-low text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }} text-sm">Home</a>

            <!-- Mobile Category Accordion -->
            <div class="rounded-xl border border-border-subtle/80 overflow-hidden bg-surface-container-low/30">
                <button type="button" onclick="toggleMobileCategoryMenu()" class="w-full flex items-center justify-between px-3.5 py-2.5 text-on-surface font-semibold text-sm hover:bg-surface-container-low transition-colors">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary">category</span>
                        <span>Category (হার্ডওয়্যার ক্যাটাগরি)</span>
                    </span>
                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200" id="mobile-category-arrow">expand_more</span>
                </button>
                <div id="mobile-category-submenu" class="hidden px-3 py-2 space-y-2.5 bg-surface-card border-t border-border-subtle/60">
                    @foreach($navCategories as $catName => $catProducts)
                        <div class="pb-2 border-b border-border-subtle/50 last:border-0 last:pb-0">
                            <a href="{{ route('landing.hardware', ['category' => $catName]) }}" onclick="toggleMobileMenu()" class="flex items-center justify-between text-xs font-bold text-on-surface hover:text-primary py-1">
                                <span class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-primary">{{ $getCatIcon($catName) }}</span>
                                    <span>{{ $catName }}</span>
                                </span>
                                <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-surface-container-low border border-border-subtle text-slate-500">
                                    {{ count($catProducts) }}
                                </span>
                            </a>
                            <div class="pl-5 space-y-1 mt-1">
                                @foreach($catProducts as $np)
                                    <a href="{{ route('landing.hardware.detail', $np['slug'] ?? $np['id']) }}" onclick="toggleMobileMenu()" class="flex items-center justify-between text-[11px] text-on-surface-variant hover:text-primary py-0.5">
                                        <span class="truncate pr-2">{{ $np['name_bn'] }}</span>
                                        <span class="font-bold text-primary shrink-0">৳{{ number_format((float)($np['price'] ?? 0)) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    <div class="pt-1">
                        <a href="{{ route('landing.hardware') }}" onclick="toggleMobileMenu()" class="block text-center py-2 px-3 rounded-lg bg-primary/10 text-primary font-bold text-xs hover:bg-primary/20 transition-colors">
                            সব ক্যাটাগরির হার্ডওয়্যার একসাথে দেখুন →
                        </a>
                    </div>
                </div>
            </div>
            <a href="{{ route('landing.solutions') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('landing.solutions') ? 'bg-surface-container-low text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }} text-sm font-semibold">Solutions</a>
            <a href="{{ route('landing.features') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('landing.features') ? 'bg-surface-container-low text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }} text-sm font-semibold">Features</a>
            <a href="{{ route('landing.projects') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('landing.projects') ? 'bg-surface-container-low text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }} text-sm font-semibold">Live Projects</a>
            <a href="{{ route('landing.hardware') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('landing.hardware') ? 'bg-surface-container-low text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }} text-sm font-semibold">Hardware &amp; Devices</a>
            <a href="{{ route('landing.pricing') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('landing.pricing') || request()->routeIs('saas.pricing') ? 'bg-surface-container-low text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }} text-sm font-semibold">Pricing</a>
            <a href="{{ route('login') }}" class="block px-3.5 py-2.5 rounded-lg text-on-surface font-bold text-sm bg-surface-container-low border border-border-subtle flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary">login</span>
                Merchant Login
            </a>
            <a href="{{ route('landing.contact') }}" onclick="toggleMobileMenu()" class="block px-3.5 py-2.5 rounded-lg {{ request()->routeIs('landing.contact') ? 'bg-surface-container-low text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }} text-sm font-semibold">Contact Us</a>
            <div class="pt-2 border-t border-border-subtle">
                <a href="{{ route('saas.signup') }}" class="w-full text-center px-4 py-3 rounded-xl bg-primary-container text-on-primary font-bold text-sm block shadow-md">Start 14-Day Free Trial</a>
            </div>
        </div>
    </header>

    <!-- Main Body Container -->
    <main class="w-full pt-16 sm:pt-20 bg-surface min-h-[calc(100vh-80px)]">
        <div class="flex flex-col w-full">
            @yield('content')
        </div>
    </main>

    <!-- ================= CLIENT-SIDE INTERACTIVE MODALS ================= -->
    <!-- 1. Cash on Delivery (COD) Order Modal -->
    <div class="fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto" id="cod-order-modal">
        <div class="bg-surface-card rounded-2xl max-w-md w-full p-4 sm:p-6 shadow-2xl relative border border-border-subtle my-auto max-h-[92vh] overflow-y-auto">
            <button class="absolute top-3 right-3 sm:top-4 sm:right-4 text-on-surface-variant hover:text-on-surface p-1 rounded-lg hover:bg-surface-container-low transition-colors" onclick="closeOrderModal()">
                <span class="material-symbols-outlined text-[22px] sm:text-[24px]">close</span>
            </button>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary mb-2 sm:mb-3">
                <span class="material-symbols-outlined text-[20px] sm:text-[22px]">local_shipping</span>
            </div>
            <h3 class="text-base sm:text-lg font-bold text-on-surface">ক্যাশ অন ডেলিভারি (COD) অর্ডার</h3>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-1" id="modal-product-name">POS Hardware Device</p>
            <div class="mt-2 p-2.5 sm:p-3 bg-surface-container-low rounded-xl border border-border-subtle">
                <span class="text-xs sm:text-sm text-on-surface-variant font-medium">একক মূল্য: </span>
                <span class="text-base sm:text-lg font-bold text-primary">৳ <span id="modal-product-price">0</span></span>
                <span class="text-[10px] sm:text-xs text-tertiary font-bold ml-2">(হোম ডেলিভারি প্রযোজ্য)</span>
            </div>
            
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
        <a href="tel:{{ $primaryPhone ?? '01721551970' }}" class="w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-[#1c2433] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:bg-[#111827] hover:scale-110 active:scale-95 transition-all duration-200 group" title="কল করুন: {{ $primaryPhone ?? '01721551970' }}">
            <svg class="w-5 h-5 fill-current text-white transform group-hover:rotate-12 transition-transform duration-200" viewBox="0 0 24 24">
                <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
            </svg>
        </a>

        <!-- WhatsApp Chat -->
        <a href="https://wa.me/{{ $cleanPhone ?? '8801721551970' }}?text=Hi%20{{ urlencode($comName ?? 'SM Cloud POS') }},%20I%20want%20to%20know%20more%20about%20your%20POS%20software" target="_blank" rel="noopener noreferrer" class="relative w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-lg hover:shadow-2xl hover:bg-[#20bd5a] hover:scale-110 active:scale-95 transition-all duration-200 group" title="WhatsApp এ মেসেজ দিন">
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

    <!-- ================= FOOTER ================= -->
    <footer class="w-full bg-surface-container-low border-t border-border-subtle py-10 sm:py-14 lg:py-16">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- 5-Column Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-10 mb-8 sm:mb-10">
                
                <!-- Column 1: Brand & Bio & Socials -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center mb-3 sm:mb-4">
                        <a href="{{ route('landing') }}" class="inline-block" title="{{ $comName }}">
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
                            <a href="https://wa.me/{{ $cleanPhone ?? '8801721551970' }}" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-full bg-surface-card border border-border-subtle flex items-center justify-center text-[#25D366] hover:bg-[#25D366] hover:text-white hover:border-[#25D366] transition-all shadow-2xs hover:scale-110" title="WhatsApp">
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
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.solutions') }}#single-shop">Single Shop POS</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.solutions') }}#multi-shop">Multi-Shop Outlets</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.solutions') }}#mobile-app">Mobile POS Android/iOS</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.solutions') }}#erp-sync">Custom ERP Integration</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.features') }}">Offline Sync Module</a></li>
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
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.projects') }}">Explore All Projects</a></li>
                    </ul>
                </div>

                <!-- Column 4: Hardware -->
                <div>
                    <h4 class="text-sm sm:text-base font-bold text-on-surface mb-3 sm:mb-4">Hardware</h4>
                    <ul class="space-y-2 text-xs sm:text-sm text-on-surface-variant font-medium">
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.hardware') }}">Barcode Handheld Scanners</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.hardware') }}">Thermal Receipt Printers</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.hardware') }}">Heavy Duty Cash Drawers</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('landing.hardware') }}">Digital Weighing Scales</a></li>
                    </ul>
                </div>

                <!-- Column 5: Support & Contact -->
                <div>
                    <h4 class="text-sm sm:text-base font-bold text-on-surface mb-3 sm:mb-4">Support &amp; Contact</h4>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-1">{{ $comAddress }}</p>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-3">Helpline: {{ $primaryPhone }}</p>
                    <p class="text-xs sm:text-sm text-on-surface-variant">Email: {{ $comEmail }}</p>
                </div>

            </div>

            <!-- Bank & Payment Gateways Partner Bar -->
            <div class="py-5 my-6 border-y border-border-subtle flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                    <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                    <span>স্বীকৃত ব্যাংক ও সিকিউর পেমেন্ট মেথড:</span>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3.5">
                    <!-- bKash -->
                    <div class="w-13 h-13 sm:w-16 sm:h-16 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-center p-2 sm:p-2.5 transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 hover:shadow-md cursor-pointer" title="bKash">
                        <img src="{{ asset('images/payments/bkash.png') }}" alt="bKash" class="max-h-7 sm:max-h-8 w-auto max-w-[90%] object-contain" />
                    </div>
                    <!-- VISA -->
                    <div class="w-13 h-13 sm:w-16 sm:h-16 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-center p-2 sm:p-2.5 transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 hover:shadow-md cursor-pointer" title="VISA">
                        <img src="{{ asset('images/payments/visa.svg') }}" alt="VISA" class="max-h-6 sm:max-h-7 w-auto max-w-[90%] object-contain" />
                    </div>
                    <!-- MasterCard -->
                    <div class="w-13 h-13 sm:w-16 sm:h-16 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-center p-2 sm:p-2.5 transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 hover:shadow-md cursor-pointer" title="MasterCard">
                        <img src="{{ asset('images/payments/mastercard.svg') }}" alt="MasterCard" class="max-h-7 sm:max-h-8 w-auto max-w-[90%] object-contain" />
                    </div>
                    <!-- American Express -->
                    <div class="w-13 h-13 sm:w-16 sm:h-16 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-center p-2 sm:p-2.5 transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 hover:shadow-md cursor-pointer" title="American Express">
                        <img src="{{ asset('images/payments/amex.svg') }}" alt="American Express" class="max-h-8 sm:max-h-9 w-auto max-w-[90%] object-contain rounded-[4px]" />
                    </div>
                    <!-- Nagad -->
                    <div class="w-13 h-13 sm:w-16 sm:h-16 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-center p-2 sm:p-2.5 transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 hover:shadow-md cursor-pointer" title="নগদ (Nagad)">
                        <img src="{{ asset('images/payments/nagad.svg') }}" alt="নগদ" class="max-h-7 sm:max-h-8 w-auto max-w-[90%] object-contain" />
                    </div>
                    <!-- Upay -->
                    <div class="w-13 h-13 sm:w-16 sm:h-16 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-center p-2 sm:p-2.5 transition-all duration-200 hover:scale-105 hover:-translate-y-0.5 hover:shadow-md cursor-pointer" title="উপায় (Upay)">
                        <img src="{{ asset('images/payments/upay.svg') }}" alt="উপায়" class="max-h-8 sm:max-h-9 w-auto max-w-[90%] object-contain" />
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright & Policies -->
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <p class="text-xs text-on-surface-variant">© {{ date('Y') }} {{ $comName }}. Developed by SM Cloud IT. All rights reserved.</p>
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6 text-xs text-on-surface-variant font-medium">
                    <a class="hover:text-on-surface transition-colors" href="{{ route('landing.pricing') }}">Pricing</a>
                    <a class="hover:text-on-surface transition-colors" href="{{ route('landing.categories') }}">Categories</a>
                    <a class="hover:text-on-surface transition-colors" href="{{ route('landing.cart') }}">Cart</a>
                    <a class="hover:text-on-surface transition-colors" href="{{ route('landing.about') }}">About Us</a>
                    <a class="hover:text-on-surface transition-colors" href="{{ route('landing.privacy') }}">Privacy Policy</a>
                    <a class="hover:text-on-surface transition-colors" href="{{ route('landing.terms') }}">Terms &amp; Conditions</a>
                    <a class="hover:text-on-surface transition-colors" href="{{ route('landing.sitemap') }}">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Interactive Client Scripts -->
    <script>
        let currentUnitCost = 0;
        let currentQty = 1;
        let currentProdName = "";
        const whatsappNumber = "{{ $cleanPhone ?? '8801721551970' }}";

        // ==========================================
        // 1. ORDER & DEMO MODAL HANDLERS
        // ==========================================
        function openOrderModal(productName, unitPrice) {
            currentProdName = productName;
            currentUnitCost = parseInt(unitPrice, 10);
            currentQty = 1;

            const nameEl = document.getElementById('modal-product-name');
            const priceEl = document.getElementById('modal-product-price');
            const qtyEl = document.getElementById('modal-qty');
            const totalEl = document.getElementById('modal-total-price');
            const modal = document.getElementById('cod-order-modal');

            if (nameEl) nameEl.innerText = productName;
            if (priceEl) priceEl.innerText = currentUnitCost.toLocaleString();
            if (qtyEl) qtyEl.innerText = currentQty;
            if (totalEl) totalEl.innerText = (currentUnitCost * currentQty).toLocaleString();

            if (modal) modal.classList.remove('hidden');
        }

        function closeOrderModal() {
            const modal = document.getElementById('cod-order-modal');
            if (modal) modal.classList.add('hidden');
        }

        function adjustQty(delta) {
            currentQty = Math.max(1, currentQty + delta);
            const qtyEl = document.getElementById('modal-qty');
            const totalEl = document.getElementById('modal-total-price');
            if (qtyEl) qtyEl.innerText = currentQty;
            if (totalEl) totalEl.innerText = (currentUnitCost * currentQty).toLocaleString();
        }

        function handleOrderSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('order-customer-name')?.value || '';
            const phone = document.getElementById('order-customer-phone')?.value || '';
            const addr = document.getElementById('order-customer-address')?.value || '';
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
            const name = document.getElementById('demo-name')?.value || '';
            const phone = document.getElementById('demo-phone')?.value || '';
            const type = document.getElementById('demo-type')?.value || '';

            const message = `Hi {{ $comName }}, I would like to schedule a Live Platform Demo:\n\n` +
                            `Name: ${name}\n` +
                            `Phone: ${phone}\n` +
                            `Business Type: ${type}`;

            const waUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
            window.open(waUrl, '_blank');
            const demoModal = document.getElementById('demo-modal');
            if (demoModal) demoModal.classList.add('hidden');
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        function toggleMobileCategoryMenu() {
            const sub = document.getElementById('mobile-category-submenu');
            const arrow = document.getElementById('mobile-category-arrow');
            if (sub) {
                sub.classList.toggle('hidden');
                if (arrow) {
                    arrow.classList.toggle('rotate-180');
                }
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
            // Run initial computations if present on current page
            if (document.getElementById('roi-orders-slider')) {
                calculateROI();
            }
            if (document.getElementById('quote-monthly-total')) {
                updateQuotation();
            }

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
    @stack('scripts')
</body>
</html>
