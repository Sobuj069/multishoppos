<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $brand['meta_title'] ?? ($brand['company_name'] ?? 'TriEdge Ventures Ltd.') }}</title>
    <meta name="description" content="{{ $brand['meta_description'] ?? '' }}">

    <!-- Fonts: Space Grotesk + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Space Grotesk"', '"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <!-- Three.js (r128 UMD for zero-CORS interactive 3D Solar Plant model) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <style>
        :root {
            --wc-primary: {{ $brand['primary_color'] ?? '#020617' }};
            --wc-accent: {{ $brand['accent_color'] ?? '#d97706' }};
            --wc-secondary: {{ $brand['secondary_accent'] ?? '#059669' }};
        }
        [x-cloak] { display: none !important; }
        body {
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        }
        .font-display {
            font-family: "Space Grotesk", "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        }

        /* Preloader Animations */
        @keyframes loaderSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes loaderPulse {
            0%, 100% { transform: scale(1); opacity: 0.92; }
            50% { transform: scale(1.06); opacity: 1; }
        }
        .loader-ring { animation: loaderSpin 1.35s linear infinite; }
        .loader-pulse { animation: loaderPulse 1.4s ease-in-out infinite; }

        /* Studio Glass Panel (.transparent-banner-panel) */
        .transparent-banner-panel {
            background: rgba(255, 255, 255, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: background 0.35s ease, border-color 0.35s ease, backdrop-filter 0.35s ease, transform 0.35s ease, box-shadow 0.35s ease;
        }
        .transparent-banner-panel:hover {
            background: rgba(255, 255, 255, 0.72);
            border-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transform: translateY(-4px);
            box-shadow: 0 24px 48px -20px rgba(15, 23, 42, 0.18);
        }

        /* Typewriter Cursor */
        @keyframes cursorBlink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }
        .typing-cursor {
            display: inline-block;
            width: 3px;
            height: 0.88em;
            margin-left: 3px;
            vertical-align: -0.08em;
            background-color: var(--wc-accent);
            animation: 0.9s steps(2, start) infinite cursorBlink;
        }

        /* Seamless Partner Marquee */
        .marquee-wrapper {
            overflow: hidden;
            mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
        }
        @keyframes logoMarquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: logoMarquee 26s linear infinite;
        }
        .marquee-wrapper:hover .marquee-track {
            animation-play-state: paused;
        }

        /* Studio Card */
        .studio-card {
            border-radius: 22px;
            border: 1px solid #eceef2;
            background: #ffffff;
            overflow: hidden;
            transition: border-color 0.3s ease, box-shadow 0.35s ease, transform 0.35s ease;
        }
        .studio-card:hover {
            border-color: #d8dde6;
            box-shadow: 0 24px 48px -20px rgba(15, 23, 42, 0.12);
            transform: translateY(-3px);
        }
        .studio-media-frame {
            background: #f5f6f8;
            overflow: hidden;
        }
        .studio-card .studio-media-frame img {
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .studio-card:hover .studio-media-frame img {
            transform: scale(1.045);
        }

        /* Scroll Reveal */
        [data-reveal] {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        [data-reveal].revealed {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-white text-slate-900 antialiased selection:bg-slate-900 selection:text-white"
      x-data="solarPortfolio()"
      x-init="initApp()">

    {{-- ===================================================================== --}}
    {{-- 1. PAGE PRELOADER OVERLAY                                             --}}
    {{-- ===================================================================== --}}
    @if(!empty($brand['show_preloader']))
    <div x-show="pageLoading"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex items-center justify-center bg-white">
        <div class="relative flex h-24 w-24 items-center justify-center">
            <svg class="loader-ring absolute inset-0 h-full w-full" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="44" fill="none" stroke="#e2e8f0" stroke-width="4" />
                <circle cx="50" cy="50" r="44" fill="none" stroke="#0f2942" stroke-width="4" stroke-linecap="round" stroke-dasharray="88 200" />
                <circle cx="50" cy="50" r="44" fill="none" stroke="var(--wc-accent)" stroke-width="4" stroke-linecap="round" stroke-dasharray="52 240" stroke-dashoffset="-145" />
            </svg>
            <div class="loader-pulse flex h-12 w-12 items-center justify-center">
                @if(!empty($brand['logo_url']))
                    <img src="{{ $brand['logo_url'] }}" alt="{{ $brand['company_name'] }}" class="h-11 w-auto object-contain">
                @else
                    <svg class="h-10 w-10" viewBox="0 0 48 48" fill="none">
                        <path d="M24 5L41 36H32L24 21.5L16 36H7L24 5Z" fill="#0f2942"/>
                        <path d="M24 19L35 39H13L24 19Z" fill="var(--wc-accent)" fill-opacity="0.9"/>
                        <circle cx="24" cy="31" r="4" fill="#ffffff"/>
                    </svg>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- 2. STICKY FROSTED HEADER                                              --}}
    {{-- ===================================================================== --}}
    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="#hero" class="flex items-center gap-3 group">
                @if(!empty($brand['logo_url']))
                    <img src="{{ $brand['logo_url'] }}" alt="{{ $brand['company_name'] }}" class="h-9 sm:h-11 w-auto object-contain">
                @else
                    <svg class="h-9 w-9 sm:h-10 sm:w-10 shrink-0" viewBox="0 0 48 48" fill="none">
                        <path d="M24 5L41 36H32L24 21.5L16 36H7L24 5Z" fill="#0f2942"/>
                        <path d="M24 19L35 39H13L24 19Z" fill="var(--wc-accent)" fill-opacity="0.92"/>
                        <circle cx="24" cy="31" r="4" fill="#ffffff"/>
                    </svg>
                @endif
                <div class="leading-tight">
                    <div class="font-display text-sm sm:text-base font-bold tracking-tight text-slate-950">
                        {{ $brand['company_name'] ?? 'TriEdge Ventures Ltd.' }}
                    </div>
                    @if(!empty($brand['tagline']))
                        <div class="text-[10px] sm:text-[11px] font-medium text-slate-500">
                            {{ $brand['tagline'] }}
                        </div>
                    @endif
                </div>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden lg:flex items-center gap-7">
                @foreach(($brand['nav_items'] ?? []) as $nav)
                    <a href="{{ $nav['anchor'] ?? '#' }}" class="text-sm font-medium text-slate-600 transition-colors hover:text-slate-950">
                        {{ $nav['label'] ?? '' }}
                    </a>
                @endforeach
                <a href="{{ $brand['header_cta_anchor'] ?? '#contact' }}"
                   class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition-colors hover:bg-amber-600">
                    {{ $brand['header_cta_label'] ?? 'Get Quote' }}
                </a>
                @auth
                    <a href="{{ route('webcontent.index') }}" class="rounded-full border border-slate-200 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-100" title="Edit Website Content">
                        CMS ⚙
                    </a>
                @endauth
            </nav>

            {{-- Mobile Hamburger --}}
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden rounded-xl border border-slate-200 p-2 text-slate-700 hover:bg-slate-50"
                    aria-label="Toggle Menu">
                <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Slide-Down Drawer --}}
        <div x-show="mobileMenuOpen" x-cloak x-transition
             class="lg:hidden border-t border-slate-100 bg-white px-4 pb-5 pt-3 shadow-lg">
            <div class="flex flex-col space-y-2.5">
                @foreach(($brand['nav_items'] ?? []) as $nav)
                    <a href="{{ $nav['anchor'] ?? '#' }}" @click="mobileMenuOpen = false"
                       class="rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        {{ $nav['label'] ?? '' }}
                    </a>
                @endforeach
                <a href="{{ $brand['header_cta_anchor'] ?? '#contact' }}" @click="mobileMenuOpen = false"
                   class="mt-2 block w-full rounded-full bg-slate-950 px-5 py-3 text-center text-sm font-semibold text-white hover:bg-amber-600">
                    {{ $brand['header_cta_label'] ?? 'Get Quote' }}
                </a>
            </div>
        </div>
    </header>

    {{-- ===================================================================== --}}
    {{-- 3. HERO SECTION (FULL-BLEED PARALLAX + GLASS PANEL + TYPEWRITER)      --}}
    {{-- ===================================================================== --}}
    @if(!empty($hero['enabled']))
    <section id="hero" class="relative overflow-hidden bg-slate-100 min-h-[520px] sm:h-[82vh] sm:min-h-[560px] flex items-center">
        <div class="absolute inset-0 overflow-hidden">
            @if(!empty($hero['hero_image_url']))
                <img src="{{ $hero['hero_image_url'] }}"
                     alt="{{ $hero['headline_prefix'] ?? 'Solar Power' }}"
                     x-ref="heroBg"
                     class="h-full w-full object-cover object-center scale-[1.06] will-change-transform">
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-white/55 via-white/15 to-transparent"></div>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="transparent-banner-panel max-w-lg rounded-[24px] sm:rounded-[28px] p-5 sm:p-8">
                @if(!empty($hero['eyebrow']))
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700 mb-3">
                        {{ $hero['eyebrow'] }}
                    </div>
                @endif

                <h1 class="font-display text-[2rem] sm:text-5xl font-bold leading-[1.1] tracking-tight text-slate-950">
                    <span class="block">{{ $hero['headline_prefix'] ?? 'Solar Power.' }}</span>
                    <span class="block mt-1">
                        <span x-text="typedText"></span><span class="typing-cursor"></span>
                    </span>
                </h1>

                @if(!empty($hero['subtitle']))
                    <p class="mt-4 text-sm sm:text-base font-medium text-slate-800 leading-relaxed">
                        {{ $hero['subtitle'] }}
                    </p>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if(!empty($hero['primary_cta_label']))
                        <a href="{{ $hero['primary_cta_anchor'] ?? '#products' }}"
                           class="inline-flex items-center justify-center rounded-full bg-slate-950 px-6 py-3 text-xs sm:text-sm font-semibold text-white transition-colors hover:bg-amber-600 shadow-sm">
                            {{ $hero['primary_cta_label'] }}
                        </a>
                    @endif
                    @if(!empty($hero['secondary_cta_label']))
                        <a href="{{ $hero['secondary_cta_anchor'] ?? '#solar-twin' }}"
                           class="inline-flex items-center justify-center rounded-full border border-slate-900/20 bg-white/60 px-6 py-3 text-xs sm:text-sm font-semibold text-slate-950 backdrop-blur-md transition-colors hover:bg-white">
                            {{ $hero['secondary_cta_label'] }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 4. STRATEGIC PARTNERS & APPROVALS MARQUEE                             --}}
    {{-- ===================================================================== --}}
    @if(!empty($partners['enabled']) && !empty($partners['items']))
    <section class="border-y border-slate-100 bg-white py-5 sm:py-6">
        <div class="marquee-wrapper mx-auto max-w-7xl">
            <div class="marquee-track">
                @for($rep = 0; $rep < 2; $rep++)
                    <div class="flex items-center gap-12 sm:gap-16 px-6 sm:px-8">
                        @foreach($partners['items'] as $partner)
                            @php
                                $iconType = $partner['icon_type'] ?? 'dot';
                                $pColor = $partner['accent_color'] ?? '#059669';
                            @endphp
                            <div class="flex items-center gap-2.5 shrink-0 select-none">
                                @if($iconType === 'sun')
                                    <svg class="h-5 w-5" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                                    </svg>
                                @elseif($iconType === 'bolt')
                                    <svg class="h-4 w-4" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z"/>
                                    </svg>
                                @elseif($iconType === 'pin')
                                    <svg class="h-4 w-4" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2"/>
                                    </svg>
                                @elseif($iconType === 'shield')
                                    <svg class="h-4 w-4" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="M12 3l7 4v5c0 4.5-3 8.2-7 9-4-.8-7-4.5-7-9V7l7-4z"/>
                                    </svg>
                                @elseif($iconType === 'dot')
                                    <span class="h-2.5 w-2.5 rounded-sm inline-block" style="background-color: {{ $pColor }}"></span>
                                @endif

                                <span class="font-display text-base sm:text-lg font-bold tracking-tight"
                                      style="color: {{ $iconType === 'pill' ? $pColor : '#0f172a' }}">
                                    {{ $partner['name'] ?? '' }}
                                </span>

                                @if(!empty($partner['sub_tag']))
                                    <span class="rounded px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider"
                                          style="background-color: {{ $pColor }}18; color: {{ $pColor }}">
                                        {{ $partner['sub_tag'] }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 5. PRODUCTS / HARDWARE CATALOG + SPECS MODAL                          --}}
    {{-- ===================================================================== --}}
    @if(!empty($productsCfg['enabled']))
    <section id="products" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between mb-10" data-reveal>
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">
                        {{ $productsCfg['eyebrow'] ?? 'Products' }}
                    </div>
                    <h2 class="mt-1.5 font-display text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
                        {{ $productsCfg['title'] ?? 'Solar Hardware' }}
                    </h2>
                </div>

                {{-- Category Filter Pills --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:flex-wrap">
                    <button type="button"
                            @click="activeCategory = 'All'"
                            :class="activeCategory === 'All' ? 'bg-slate-950 text-white border-slate-950' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400 hover:text-slate-950'"
                            class="shrink-0 rounded-full border px-4 py-1.5 text-xs font-semibold transition-all">
                        All
                    </button>
                    <template x-for="cat in categories" :key="cat">
                        <button type="button"
                                @click="activeCategory = cat"
                                :class="activeCategory === cat ? 'bg-slate-950 text-white border-slate-950' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400 hover:text-slate-950'"
                                class="shrink-0 rounded-full border px-4 py-1.5 text-xs font-semibold transition-all"
                                x-text="cat"></button>
                    </template>
                </div>
            </div>

            {{-- 3-Column Studio Card Grid --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="product in filteredProducts" :key="product.id">
                    <article class="studio-card flex flex-col">
                        <div class="studio-media-frame relative aspect-[4/3] w-full flex items-center justify-center">
                            <template x-if="product.image">
                                <img :src="product.image" :alt="product.name" class="h-full w-full object-cover" loading="lazy">
                            </template>
                            <template x-if="!product.image">
                                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                                    <svg class="h-12 w-12 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <span class="text-xs font-semibold" x-text="product.brand"></span>
                                </div>
                            </template>
                            <span class="absolute left-3.5 top-3.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-slate-900 shadow-sm"
                                  x-text="product.brand"></span>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="font-mono text-[11px] font-semibold text-amber-700" x-text="product.power_rating"></div>
                            <h3 class="mt-1.5 font-display text-lg font-bold leading-snug text-slate-950" x-text="product.name"></h3>

                            <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-3.5 mt-5">
                                <button type="button" @click="openProductModal(product)"
                                        class="text-xs font-semibold text-slate-600 transition-colors hover:text-amber-700">
                                    Specs →
                                </button>
                                <button type="button" @click="requestQuoteForProduct(product)"
                                        class="rounded-full bg-slate-950 px-4 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-amber-600">
                                    Quote
                                </button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 6. SOLUTIONS BANNERS & SIX INDUSTRIAL PILLARS                         --}}
    {{-- ===================================================================== --}}
    @if(!empty($solutions['enabled']))
    <section id="solutions" class="bg-[#fafafa] py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">

            {{-- Featured Solution Banners --}}
            @foreach(($solutions['banners'] ?? []) as $banner)
                @php
                    $isRight = ($banner['alignment'] ?? 'left') === 'right';
                    $isEmerald = ($banner['badge_theme'] ?? 'amber') === 'emerald';
                @endphp
                <div class="relative h-[320px] sm:h-[460px] w-full overflow-hidden rounded-[22px] sm:rounded-[28px] bg-slate-200" data-reveal>
                    @if(!empty($banner['image_url']))
                        <img src="{{ $banner['image_url'] }}" alt="{{ $banner['title'] ?? '' }}" class="h-full w-full object-cover object-center">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/30 via-transparent to-transparent"></div>

                    <div class="absolute inset-0 flex items-end p-5 sm:p-10 {{ $isRight ? 'justify-end' : 'justify-start' }}">
                        <div class="transparent-banner-panel max-w-sm w-full rounded-[22px] p-5 sm:p-7">
                            @if(!empty($banner['badge']))
                                <span class="inline-block rounded-full bg-white/80 px-3 py-1 text-[11px] font-bold {{ $isEmerald ? 'text-emerald-800' : 'text-amber-800' }}">
                                    {{ $banner['badge'] }}
                                </span>
                            @endif
                            <h2 class="mt-3 font-display text-2xl sm:text-3xl font-bold tracking-tight text-slate-950">
                                {{ $banner['title'] ?? '' }}
                            </h2>
                            @if(!empty($banner['cta_label']))
                                <a href="{{ $banner['cta_anchor'] ?? '#contact' }}"
                                   class="mt-4 inline-flex items-center rounded-full bg-slate-950 px-5 py-2.5 text-xs font-semibold text-white transition-colors {{ $isEmerald ? 'hover:bg-emerald-700' : 'hover:bg-amber-600' }}">
                                    {{ $banner['cta_label'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Six Industrial Pillars Card --}}
            @if(!empty($solutions['pillars']))
            <div class="overflow-hidden rounded-[22px] sm:rounded-[28px] border border-slate-200 bg-white" data-reveal>
                <div class="relative h-[260px] sm:h-[400px] w-full overflow-hidden bg-slate-900">
                    @if(!empty($solutions['pillars_banner']['image_url']))
                        <img src="{{ $solutions['pillars_banner']['image_url'] }}"
                             alt="{{ $solutions['pillars_banner']['title'] ?? 'Six Industrial Pillars' }}"
                             class="h-full w-full object-cover object-center">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-10 sm:left-10">
                        <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-300">
                            {{ $solutions['pillars_banner']['eyebrow'] ?? 'Integrated Platform' }}
                        </div>
                        <h2 class="mt-1.5 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">
                            {{ $solutions['pillars_banner']['title'] ?? 'Six Industrial Pillars' }}
                        </h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 divide-y sm:divide-y-0 divide-slate-100">
                    @foreach($solutions['pillars'] as $pillar)
                        <a href="{{ $pillar['anchor'] ?? '#contact' }}"
                           class="group flex flex-col justify-between border-b border-r border-slate-100 p-6 sm:p-7 transition-colors hover:bg-slate-50/80">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-slate-400 group-hover:text-amber-700 transition-colors">
                                    {{ $pillar['number'] ?? '01' }}
                                </span>
                                <span class="text-sm text-slate-300 transition-transform group-hover:translate-x-1 group-hover:text-slate-900">→</span>
                            </div>
                            <div class="mt-3">
                                <h3 class="font-display text-base font-bold text-slate-950">{{ $pillar['title'] ?? '' }}</h3>
                                <p class="mt-1 text-xs sm:text-sm text-slate-500">{{ $pillar['subtitle'] ?? '' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 7. INTERACTIVE 3D MODEL (THREE.JS SOLAR PLANT & IRRIGATION)           --}}
    {{-- ===================================================================== --}}
    @if(!empty($threeD['enabled']))
    <section id="solar-twin" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between mb-6" data-reveal>
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">
                        {{ $threeD['eyebrow'] ?? 'Interactive 3D Model' }}
                    </div>
                    <h2 class="mt-1.5 font-display text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
                        {{ $threeD['title'] ?? 'Solar Plant & Centrifugal Irrigation' }}
                    </h2>
                </div>
                <div class="text-xs font-medium text-slate-400">
                    {{ $threeD['hint_text'] ?? 'Drag to rotate 360°' }}
                </div>
            </div>

            <div class="relative w-full h-[360px] sm:h-[540px] rounded-[24px] overflow-hidden bg-white">
                <div x-ref="solarCanvas" class="h-full w-full cursor-grab active:cursor-grabbing"></div>
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 8. LEADERSHIP & NATIONAL ENERGY STATS + BIO MODAL                     --}}
    {{-- ===================================================================== --}}
    @if(!empty($leadership['enabled']))
    <section id="leadership" class="border-t border-slate-100 bg-[#fafafa] py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between mb-10" data-reveal>
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">
                        {{ $leadership['eyebrow'] ?? 'Leadership' }}
                    </div>
                    <h2 class="mt-1.5 font-display text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
                        {{ $leadership['title'] ?? 'Executive Team' }}
                    </h2>
                </div>

                @if(!empty($leadership['stats']))
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 sm:gap-8">
                    @foreach($leadership['stats'] as $stat)
                        <div class="text-left lg:text-right">
                            <div class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-slate-950"
                                 data-count-up="{{ $stat['value'] ?? '' }}">
                                {{ $stat['value'] ?? '' }}
                            </div>
                            <div class="mt-0.5 text-[11px] font-medium text-slate-500">
                                {{ $stat['label'] ?? '' }}
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="leader in leaders" :key="leader.id">
                    <article class="studio-card flex flex-col">
                        <div class="studio-media-frame aspect-[4/3] w-full flex items-center justify-center">
                            <template x-if="leader.photo_url">
                                <img :src="leader.photo_url" :alt="leader.name" class="h-full w-full object-cover object-top" loading="lazy">
                            </template>
                            <template x-if="!leader.photo_url">
                                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-800 via-slate-900 to-slate-950 text-white">
                                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-amber-500/20 border border-amber-400/40 font-display text-2xl font-bold text-amber-300"
                                         x-text="getInitials(leader.name)"></div>
                                    <span class="mt-2.5 text-xs font-medium text-slate-400" x-text="leader.role"></span>
                                </div>
                            </template>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="text-xs font-semibold text-amber-700" x-text="leader.role"></div>
                            <h3 class="mt-1 font-display text-lg font-bold text-slate-950" x-text="leader.name"></h3>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs font-semibold">
                                <div class="flex items-center gap-3">
                                    <template x-if="leader.email">
                                        <a :href="'mailto:' + leader.email" class="text-slate-500 hover:text-slate-950 transition-colors">Email</a>
                                    </template>
                                    <template x-if="leader.linkedin_url">
                                        <a :href="leader.linkedin_url" target="_blank" rel="noopener" class="text-sky-700 hover:text-sky-900 transition-colors">LinkedIn ↗</a>
                                    </template>
                                </div>
                                <button type="button" @click="openLeaderModal(leader)"
                                        class="text-slate-900 hover:text-amber-700 transition-colors">
                                    Bio →
                                </button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 9. CONTACT / GET A SOLAR QUOTE SPLIT CARD                             --}}
    {{-- ===================================================================== --}}
    @if(!empty($contact['enabled']))
    <section id="contact" class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[28px] sm:rounded-[32px] border border-slate-200 bg-white shadow-[0_24px_60px_-30px_rgba(15,23,42,0.12)] grid grid-cols-1 lg:grid-cols-12" data-reveal>

                {{-- Left Column: HQ Info + Map --}}
                <div class="lg:col-span-5 bg-[#f8f9fb] p-6 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-200/80">
                    <div>
                        @if(!empty($contact['hq_badge']))
                        <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1 text-xs font-semibold text-slate-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            <span>{{ $contact['hq_badge'] }}</span>
                        </div>
                        @endif

                        <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold tracking-tight text-slate-950">
                            {{ $contact['title'] ?? 'Get a Solar Quote.' }}
                        </h2>
                        <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">
                            {{ $contact['subtitle'] ?? '' }}
                        </p>

                        <div class="mt-6 space-y-3">
                            @if(!empty($contact['phones']))
                            <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-white p-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        {{ $contact['sales_label'] ?? 'Corporate & Solar Sales' }}
                                    </div>
                                    <div class="mt-0.5 text-sm font-bold text-slate-900">{{ $contact['phones'] }}</div>
                                </div>
                            </div>
                            @endif

                            @if(!empty($contact['email']))
                            <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-white p-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        {{ $contact['email_label'] ?? 'Email' }}
                                    </div>
                                    <a href="mailto:{{ $contact['email'] }}" class="mt-0.5 block text-sm font-bold text-slate-900 hover:text-amber-700">
                                        {{ $contact['email'] }}
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Embedded Google Map --}}
                    @if(!empty($contact['map_embed_url']))
                    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        <iframe src="{{ $contact['map_embed_url'] }}"
                                class="h-48 sm:h-52 w-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                        <div class="flex items-center justify-between gap-2 px-4 py-3 text-xs">
                            <span class="font-medium text-slate-600 truncate">{{ $contact['address_short'] ?? '' }}</span>
                            @if(!empty($contact['map_directions_url']))
                                <a href="{{ $contact['map_directions_url'] }}" target="_blank" rel="noopener"
                                   class="shrink-0 font-bold text-amber-700 hover:text-amber-900">
                                    Directions ↗
                                </a>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Right Column: Interactive 3-Step Quote Form --}}
                <div class="lg:col-span-7 bg-white p-6 sm:p-10">
                    <form @submit.prevent="submitEnquiry()" class="space-y-6">
                        {{-- Step 1: Select Solution --}}
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                                1. Select Solution
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="sol in solutionChips" :key="sol">
                                    <button type="button" @click="form.interest = sol"
                                            :class="form.interest === sol ? 'bg-slate-950 text-white border-slate-950' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400'"
                                            class="rounded-full border px-4 py-2 text-xs font-semibold transition-all"
                                            x-text="sol"></button>
                                </template>
                            </div>
                        </div>

                        {{-- Step 2: Estimated Capacity --}}
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                                2. Estimated Capacity
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <template x-for="cap in capacityTiers" :key="cap">
                                    <button type="button" @click="form.estimated_capacity = cap"
                                            :class="form.estimated_capacity === cap ? 'bg-amber-50 text-amber-800 border-amber-300 ring-1 ring-amber-200' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400'"
                                            class="rounded-xl border px-3 py-2.5 text-xs font-semibold transition-all text-center"
                                            x-text="cap"></button>
                                </template>
                            </div>
                        </div>

                        {{-- Step 3: Your Details --}}
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                                3. Your Details
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <input type="text" x-model="form.name" required placeholder="Full Name *"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none">
                                <input type="email" x-model="form.email" required placeholder="Work Email *"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none">
                                <input type="text" x-model="form.company" placeholder="Company / Factory Name"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none">
                                <input type="text" x-model="form.phone" placeholder="Phone / WhatsApp (+880...)"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none">
                            </div>
                            <textarea x-model="form.message" required rows="4"
                                      placeholder="Brief project location, roof size, or specific product model *"
                                      class="mt-3.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:bg-white focus:outline-none"></textarea>
                        </div>

                        {{-- Feedback Banner --}}
                        <div x-show="formFeedback" x-cloak
                             :class="formSuccess ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'"
                             class="rounded-xl border px-4 py-3 text-xs font-semibold" x-text="formFeedback"></div>

                        <button type="submit" :disabled="submitting"
                                class="w-full rounded-full bg-slate-950 px-6 py-4 text-sm font-semibold text-white transition-colors hover:bg-amber-600 disabled:opacity-60">
                            <span x-show="!submitting">{{ $contact['submit_button_label'] ?? 'Send Project Brief →' }}</span>
                            <span x-show="submitting" x-cloak>Sending Project Brief...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 10. 4-COLUMN CORPORATE FOOTER                                         --}}
    {{-- ===================================================================== --}}
    <footer class="border-t border-slate-200 bg-[#f8f9fb] pt-16 pb-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
                {{-- Col 1: Brand + Badges + Socials --}}
                <div class="md:col-span-4">
                    <div class="flex items-center gap-3">
                        @if(!empty($brand['logo_url']))
                            <img src="{{ $brand['logo_url'] }}" alt="{{ $brand['company_name'] }}" class="h-9 w-auto object-contain">
                        @else
                            <svg class="h-9 w-9 shrink-0" viewBox="0 0 48 48" fill="none">
                                <path d="M24 5L41 36H32L24 21.5L16 36H7L24 5Z" fill="#0f2942"/>
                                <path d="M24 19L35 39H13L24 19Z" fill="var(--wc-accent)" fill-opacity="0.92"/>
                                <circle cx="24" cy="31" r="4" fill="#ffffff"/>
                            </svg>
                        @endif
                        <div>
                            <div class="font-display text-base font-bold text-slate-950">{{ $brand['company_name'] ?? '' }}</div>
                            <div class="text-[11px] font-medium text-slate-500">{{ $brand['tagline'] ?? '' }}</div>
                        </div>
                    </div>

                    <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600">
                        {{ $footer['summary'] ?? '' }}
                    </p>

                    @if(!empty($footer['badges']))
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($footer['badges'] as $badge)
                            <span class="rounded-full border px-3 py-1 text-[11px] font-semibold {{ ($badge['theme'] ?? 'slate') === 'amber' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-slate-200 bg-white text-slate-700' }}">
                                {{ $badge['text'] ?? '' }}
                            </span>
                        @endforeach
                    </div>
                    @endif

                    {{-- Social Circular Icons --}}
                    <div class="mt-5 flex items-center gap-2.5">
                        @if(!empty($footer['social_links']['facebook']))
                        <a href="{{ $footer['social_links']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"
                           class="flex h-9 w-9 items-center justify-center rounded-full bg-[#1877F2] text-white shadow-sm hover:opacity-90 transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
                        </a>
                        @endif
                        @if(!empty($footer['social_links']['linkedin']))
                        <a href="{{ $footer['social_links']['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"
                           class="flex h-9 w-9 items-center justify-center rounded-full bg-[#0A66C2] text-white shadow-sm hover:opacity-90 transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14m-.5 15.5v-5.3a3.26 3.26 0 00-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 011.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 001.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 00-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </a>
                        @endif
                        @if(!empty($footer['social_links']['whatsapp']))
                        <a href="{{ $footer['social_links']['whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"
                           class="flex h-9 w-9 items-center justify-center rounded-full bg-[#25D366] text-white shadow-sm hover:opacity-90 transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2a9.95 9.95 0 00-8.6 14.94L2 22l5.25-1.38A9.95 9.95 0 1012.04 2zm5.8 14.08c-.24.68-1.42 1.3-1.97 1.38-.5.07-1.14.1-1.85-.12-.43-.14-.98-.32-1.68-.62-2.96-1.28-4.89-4.26-5.04-4.46-.15-.2-1.2-1.6-1.2-3.05s.76-2.16 1.03-2.46c.27-.3.59-.37.78-.37h.57c.18 0 .43-.07.67.51.25.6.84 2.06.91 2.21.08.15.13.32.03.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.02 1.12 1 2.07 1.31 2.36 1.46.3.15.47.12.64-.07.18-.2.74-.86.94-1.16.2-.3.39-.25.67-.15.27.1 1.73.81 2.03.96.3.15.49.22.57.34.07.13.07.72-.17 1.4z"/></svg>
                        </a>
                        @endif
                        @if(!empty($footer['social_links']['email']))
                        <a href="{{ $footer['social_links']['email'] }}" aria-label="Email"
                           class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-rose-600 shadow-sm hover:bg-slate-50 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Col 2: Hardware Links --}}
                <div class="md:col-span-3">
                    <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-900">
                        {{ $footer['col1_title'] ?? 'Solar Hardware' }}
                    </h4>
                    <ul class="mt-4 space-y-2.5 text-xs sm:text-sm text-slate-600">
                        @foreach(($footer['col1_links'] ?? []) as $lk)
                            <li><a href="{{ $lk['url'] ?? '#products' }}" class="hover:text-amber-700 transition-colors">{{ $lk['label'] ?? '' }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Col 3: Platform Links --}}
                <div class="md:col-span-2">
                    <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-900">
                        {{ $footer['col2_title'] ?? 'Platform' }}
                    </h4>
                    <ul class="mt-4 space-y-2.5 text-xs sm:text-sm text-slate-600">
                        @foreach(($footer['col2_links'] ?? []) as $lk)
                            <li><a href="{{ $lk['url'] ?? '#solutions' }}" class="hover:text-amber-700 transition-colors">{{ $lk['label'] ?? '' }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Col 4: Corporate Office --}}
                <div class="md:col-span-3">
                    <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-900">Corporate Office</h4>
                    <p class="mt-4 text-xs sm:text-sm leading-relaxed text-slate-600">
                        {{ $contact['address_full'] ?? '' }}
                    </p>
                    <div class="mt-4 space-y-2 text-xs">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Phone</div>
                            <div class="mt-0.5 font-bold text-slate-900">{{ $contact['phones'] ?? '' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</div>
                            <div class="mt-0.5 font-semibold text-slate-800">{{ $contact['email'] ?? '' }}</div>
                            @if(!empty($contact['secondary_email']))
                                <div class="text-slate-500">{{ $contact['secondary_email'] }}</div>
                            @endif
                        </div>
                        @if(!empty($contact['office_hours']))
                            <div class="pt-1 text-slate-500">{{ $contact['office_hours'] }}</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bottom Copyright Bar --}}
            <div class="mt-12 flex flex-col gap-3 border-t border-slate-200/80 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <div>{{ $footer['copyright_text'] ?? '' }}</div>
                <div class="flex items-center gap-6">
                    <span>{{ $footer['vision_text'] ?? '' }}</span>
                    <a href="#hero" class="font-semibold text-slate-900 hover:text-amber-700">Back to top ↑</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ===================================================================== --}}
    {{-- MODAL 1: PRODUCT SPECS MODAL                                          --}}
    {{-- ===================================================================== --}}
    <div x-show="selectedProduct" x-cloak
         x-transition.opacity
         @keydown.escape.window="selectedProduct = null"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm">
        <div @click.away="selectedProduct = null"
             class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-[24px] bg-white p-5 sm:p-7 shadow-2xl">
            <button type="button" @click="selectedProduct = null"
                    class="absolute right-4 top-4 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-slate-600 shadow hover:bg-slate-100 hover:text-slate-950">
                ×
            </button>

            <template x-if="selectedProduct">
                <div>
                    <div class="studio-media-frame aspect-[16/10] w-full rounded-2xl mb-5 flex items-center justify-center">
                        <template x-if="selectedProduct.image">
                            <img :src="selectedProduct.image" :alt="selectedProduct.name" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!selectedProduct.image">
                            <span class="font-display text-lg font-bold text-slate-400" x-text="selectedProduct.brand"></span>
                        </template>
                    </div>

                    <div class="text-xs font-semibold text-amber-700">
                        <span x-text="selectedProduct.brand"></span>
                        <span x-show="selectedProduct.partnership_tier"> • <span x-text="selectedProduct.partnership_tier"></span></span>
                    </div>
                    <h3 class="mt-1 font-display text-2xl font-bold text-slate-950" x-text="selectedProduct.name"></h3>
                    <div class="mt-1 font-mono text-xs text-slate-400">
                        <span x-text="selectedProduct.model_code"></span>
                        <span x-show="selectedProduct.power_rating"> • <span x-text="selectedProduct.power_rating"></span></span>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-slate-600" x-text="selectedProduct.summary"></p>

                    <div class="mt-5 grid grid-cols-2 gap-3" x-show="selectedProduct.specs && selectedProduct.specs.length">
                        <template x-for="(sp, idx) in selectedProduct.specs" :key="idx">
                            <div class="rounded-xl bg-slate-50 p-3.5 border border-slate-100">
                                <div class="text-[11px] font-medium text-slate-400" x-text="sp.label"></div>
                                <div class="mt-0.5 text-sm font-bold text-slate-950" x-text="sp.value"></div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-2.5">
                        <button type="button" @click="selectedProduct = null"
                                class="rounded-full border border-slate-200 px-5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Close
                        </button>
                        <button type="button" @click="requestQuoteForProduct(selectedProduct)"
                                class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                            Request Quote
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- MODAL 2: EXECUTIVE BIO MODAL                                          --}}
    {{-- ===================================================================== --}}
    <div x-show="selectedLeader" x-cloak
         x-transition.opacity
         @keydown.escape.window="selectedLeader = null"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm">
        <div @click.away="selectedLeader = null"
             class="relative max-h-[88vh] w-full max-w-lg overflow-y-auto rounded-[24px] bg-white p-6 sm:p-7 shadow-2xl">
            <button type="button" @click="selectedLeader = null"
                    class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-950">
                ×
            </button>

            <template x-if="selectedLeader">
                <div>
                    <div class="flex items-center gap-4 pr-8">
                        <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl bg-slate-900 flex items-center justify-center">
                            <template x-if="selectedLeader.photo_url">
                                <img :src="selectedLeader.photo_url" :alt="selectedLeader.name" class="h-full w-full object-cover object-top">
                            </template>
                            <template x-if="!selectedLeader.photo_url">
                                <span class="font-display text-lg font-bold text-amber-300" x-text="getInitials(selectedLeader.name)"></span>
                            </template>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-amber-700" x-text="selectedLeader.role"></div>
                            <h3 class="font-display text-xl font-bold text-slate-950" x-text="selectedLeader.name"></h3>
                            <div class="text-xs text-slate-500" x-text="selectedLeader.education"></div>
                        </div>
                    </div>

                    <p class="mt-5 text-sm leading-relaxed text-slate-600" x-text="selectedLeader.bio"></p>

                    <ul class="mt-4 space-y-2" x-show="selectedLeader.highlights && selectedLeader.highlights.length">
                        <template x-for="(hl, hIdx) in selectedLeader.highlights" :key="hIdx">
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-600"></span>
                                <span x-text="hl"></span>
                            </li>
                        </template>
                    </ul>

                    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-slate-100 pt-4">
                        <template x-if="selectedLeader.email">
                            <a :href="'mailto:' + selectedLeader.email"
                               class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                                Email
                            </a>
                        </template>
                        <template x-if="selectedLeader.linkedin_url">
                            <a :href="selectedLeader.linkedin_url" target="_blank" rel="noopener"
                               class="rounded-full border border-slate-200 px-5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                LinkedIn ↗
                            </a>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- ALPINE.JS CONTROLLER + INTERACTIVE 3D THREE.JS SOLAR PLANT ENGINE     --}}
    {{-- ===================================================================== --}}
    <script>
        function solarPortfolio() {
            const companyName = @json($brand['company_name'] ?? 'TriEdge Ventures Ltd.');
            const typewriterPhrases = @json($hero['typewriter_phrases'] ?? ['Built for Industry.', 'Built to Perform.', 'Built to Scale.']);
            const productsData = @json($catalogProducts);
            const categoriesData = @json($catalogCategories);
            const leadersData = @json($leadership['leaders'] ?? []);
            const solutionChipsData = @json($contact['solution_chips'] ?? ['Solar EPC', 'LONGi PV']);
            const capacityTiersData = @json($contact['capacity_tiers'] ?? ['< 100 kW', '100–500 kW']);
            const enquiryUrl = @json(route('website.enquiry'));

            return {
                pageLoading: @json(!empty($brand['show_preloader'])),
                mobileMenuOpen: false,
                typedText: typewriterPhrases[0] || '',
                activeCategory: 'All',
                products: productsData,
                categories: categoriesData,
                leaders: leadersData,
                selectedProduct: null,
                selectedLeader: null,
                solutionChips: solutionChipsData,
                capacityTiers: capacityTiersData,
                form: {
                    interest: solutionChipsData[0] || 'Solar EPC',
                    estimated_capacity: capacityTiersData[1] || capacityTiersData[0] || '',
                    name: '',
                    email: '',
                    company: '',
                    phone: '',
                    message: ''
                },
                submitting: false,
                formFeedback: '',
                formSuccess: false,

                get filteredProducts() {
                    if (this.activeCategory === 'All') return this.products;
                    return this.products.filter(p => p.category === this.activeCategory);
                },

                getInitials(name) {
                    if (!name) return 'EX';
                    return name.split(' ').filter(Boolean).slice(0, 2).map(w => w[0].toUpperCase()).join('');
                },

                initApp() {
                    setTimeout(() => { this.pageLoading = false; }, 520);
                    this.startTypewriter();
                    this.initParallax();
                    this.initReveal();
                    this.initThreeDScene();
                },

                startTypewriter() {
                    if (!typewriterPhrases.length) return;
                    let phraseIdx = 0;
                    let charIdx = typewriterPhrases[0].length;
                    let deleting = false;

                    const tick = () => {
                        const current = typewriterPhrases[phraseIdx] || '';
                        if (!deleting) {
                            charIdx++;
                            this.typedText = current.slice(0, charIdx);
                            if (charIdx >= current.length) {
                                deleting = true;
                                setTimeout(tick, 2200);
                                return;
                            }
                            setTimeout(tick, 70);
                        } else {
                            charIdx--;
                            this.typedText = current.slice(0, charIdx);
                            if (charIdx <= 0) {
                                deleting = false;
                                phraseIdx = (phraseIdx + 1) % typewriterPhrases.length;
                                setTimeout(tick, 320);
                                return;
                            }
                            setTimeout(tick, 38);
                        }
                    };
                    setTimeout(() => { deleting = true; tick(); }, 2200);
                },

                initParallax() {
                    const bg = this.$refs.heroBg;
                    if (!bg) return;
                    window.addEventListener('scroll', () => {
                        const y = Math.min(window.scrollY, 700);
                        bg.style.transform = `translateY(${y * 0.14}px) scale(1.06)`;
                    }, { passive: true });
                },

                initReveal() {
                    const els = document.querySelectorAll('[data-reveal]');
                    if (!('IntersectionObserver' in window)) {
                        els.forEach(el => el.classList.add('revealed'));
                        return;
                    }
                    const io = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('revealed');
                                io.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12 });
                    els.forEach(el => io.observe(el));
                },

                openProductModal(product) {
                    this.selectedProduct = product;
                },

                openLeaderModal(leader) {
                    this.selectedLeader = leader;
                },

                requestQuoteForProduct(product) {
                    this.selectedProduct = null;
                    if (product.quote_solution && this.solutionChips.includes(product.quote_solution)) {
                        this.form.interest = product.quote_solution;
                    }
                    const codePart = product.model_code ? ` (${product.model_code})` : '';
                    this.form.message = `Hello ${companyName} team, please share pricing and datasheet for ${product.name}${codePart}.`;
                    const el = document.getElementById('contact');
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                },

                async submitEnquiry() {
                    this.submitting = true;
                    this.formFeedback = '';
                    try {
                        const res = await fetch(enquiryUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                            },
                            body: JSON.stringify(this.form)
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.formSuccess = true;
                            this.formFeedback = data.message || 'Project brief submitted successfully!';
                            this.form.name = '';
                            this.form.email = '';
                            this.form.company = '';
                            this.form.phone = '';
                            this.form.message = '';
                        } else {
                            this.formSuccess = false;
                            this.formFeedback = data.message || 'Please check all required fields and try again.';
                        }
                    } catch (err) {
                        this.formSuccess = false;
                        this.formFeedback = 'Network error. Please try again shortly.';
                    } finally {
                        this.submitting = false;
                    }
                },

                initThreeDScene() {
                    const container = this.$refs.solarCanvas;
                    if (!container || typeof THREE === 'undefined') return;

                    const width = container.clientWidth || 900;
                    const height = container.clientHeight || 480;

                    const scene = new THREE.Scene();
                    scene.background = new THREE.Color(0xffffff);

                    const camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 200);
                    camera.position.set(14, 11.5, 16);
                    camera.lookAt(0, 0.8, 0);

                    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
                    renderer.setSize(width, height);
                    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
                    renderer.shadowMap.enabled = true;
                    container.appendChild(renderer.domElement);

                    // Studio Lighting
                    scene.add(new THREE.AmbientLight(0xffffff, 0.85));
                    const sunLight = new THREE.DirectionalLight(0xfff5d6, 0.95);
                    sunLight.position.set(10, 16, 8);
                    sunLight.castShadow = true;
                    scene.add(sunLight);

                    const root = new THREE.Group();
                    scene.add(root);

                    // Base Platform Slab
                    const baseMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.9 });
                    const base = new THREE.Mesh(new THREE.BoxGeometry(15.5, 0.45, 9.5), baseMat);
                    base.position.set(0, -0.22, 0);
                    root.add(base);

                    // Industrial White Factory Building
                    const buildingMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.7 });
                    const building = new THREE.Mesh(new THREE.BoxGeometry(5.6, 2.3, 4.4), buildingMat);
                    building.position.set(-4.0, 1.15, -1.7);
                    root.add(building);

                    // Dark Architectural Windows on Building Front
                    const winMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.3 });
                    for (let i = 0; i < 4; i++) {
                        const win = new THREE.Mesh(new THREE.BoxGeometry(0.45, 1.25, 0.08), winMat);
                        win.position.set(-5.7 + i * 1.1, 1.05, 0.52);
                        root.add(win);
                    }

                    // Tilted Rooftop Solar PV Panel Array
                    const frameMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, metalness: 0.4, roughness: 0.4 });
                    const cellMat = new THREE.MeshStandardMaterial({ color: 0x1e3a5f, metalness: 0.5, roughness: 0.25 });
                    for (let row = 0; row < 2; row++) {
                        for (let col = 0; col < 4; col++) {
                            const panelGroup = new THREE.Group();
                            const frame = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.06, 1.55), frameMat);
                            const cell = new THREE.Mesh(new THREE.BoxGeometry(1.1, 0.07, 1.46), cellMat);
                            panelGroup.add(frame, cell);
                            panelGroup.rotation.x = 0.26;
                            panelGroup.position.set(-5.9 + col * 1.28, 2.65, -2.75 + row * 1.85);
                            root.add(panelGroup);
                        }
                    }

                    // BESS Container + Smart Inverter Cabinet
                    const bess = new THREE.Mesh(new THREE.BoxGeometry(1.5, 1.35, 2.2), new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.6 }));
                    bess.position.set(-6.1, 0.68, 2.1);
                    root.add(bess);

                    const inverter = new THREE.Mesh(new THREE.BoxGeometry(0.95, 1.25, 0.7), new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.4 }));
                    inverter.position.set(-4.2, 0.62, 2.3);
                    root.add(inverter);
                    const screen = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.24, 0.04), new THREE.MeshStandardMaterial({ color: 0x0284c7, emissive: 0x0369a1 }));
                    screen.position.set(-4.2, 0.85, 2.66);
                    root.add(screen);

                    // Centrifugal Water Pump (Navy Cylinder)
                    const pumpMat = new THREE.MeshStandardMaterial({ color: 0x0f2942, metalness: 0.5, roughness: 0.35 });
                    const pumpBody = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.42, 1.2, 20), pumpMat);
                    pumpBody.rotation.z = Math.PI / 2;
                    pumpBody.position.set(-2.3, 0.55, 2.2);
                    root.add(pumpBody);

                    // Concrete Water Tank & Glowing Blue Water
                    const tankWallMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.8 });
                    const tank = new THREE.Mesh(new THREE.BoxGeometry(1.7, 0.75, 1.5), tankWallMat);
                    tank.position.set(-0.75, 0.38, 2.2);
                    root.add(tank);
                    const waterMat = new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.15, metalness: 0.1 });
                    const tankWater = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.58, 1.26), waterMat);
                    tankWater.position.set(-0.75, 0.48, 2.2);
                    root.add(tankWater);

                    // Pipe + Animated Water Droplets from Pump into Tank
                    const pipeMat = new THREE.MeshStandardMaterial({ color: 0x475569, metalness: 0.5, roughness: 0.4 });
                    const pipeV = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 1.2, 12), pipeMat);
                    pipeV.position.set(-1.75, 0.95, 2.2);
                    root.add(pipeV);
                    const pipeH = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 0.85, 12), pipeMat);
                    pipeH.rotation.z = Math.PI / 2;
                    pipeH.position.set(-1.35, 1.5, 2.2);
                    root.add(pipeH);

                    const droplets = [];
                    const dropGeo = new THREE.SphereGeometry(0.08, 10, 10);
                    for (let d = 0; d < 10; d++) {
                        const drop = new THREE.Mesh(dropGeo, waterMat);
                        drop.userData = { t: d / 10 };
                        root.add(drop);
                        droplets.push(drop);
                    }

                    // Irrigated Green Farm Plot + Water Channels + Crop Rows
                    const grassBorder = new THREE.Mesh(new THREE.BoxGeometry(7.6, 0.25, 7.6), new THREE.MeshStandardMaterial({ color: 0x65a30d, roughness: 0.9 }));
                    grassBorder.position.set(3.4, 0.12, 0.1);
                    root.add(grassBorder);

                    const soil = new THREE.Mesh(new THREE.BoxGeometry(6.9, 0.28, 6.9), new THREE.MeshStandardMaterial({ color: 0x78350f, roughness: 1.0 }));
                    soil.position.set(3.4, 0.15, 0.1);
                    root.add(soil);

                    const cropMat = new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.8 });
                    const cropGeo = new THREE.ConeGeometry(0.14, 0.52, 6);
                    for (let r = 0; r < 5; r++) {
                        const zPos = -2.4 + r * 1.25;
                        // Irrigation water trench between rows
                        const trench = new THREE.Mesh(new THREE.BoxGeometry(6.6, 0.06, 0.26), waterMat);
                        trench.position.set(3.4, 0.3, zPos - 0.5);
                        root.add(trench);

                        for (let c = 0; c < 11; c++) {
                            const crop = new THREE.Mesh(cropGeo, cropMat);
                            crop.position.set(0.35 + c * 0.6, 0.52, zPos);
                            root.add(crop);
                        }
                    }

                    // Glowing Sun Overhead
                    const sun = new THREE.Mesh(
                        new THREE.SphereGeometry(0.85, 24, 24),
                        new THREE.MeshBasicMaterial({ color: 0xfde047 })
                    );
                    sun.position.set(-2.2, 6.2, -3.5);
                    root.add(sun);

                    // Smooth 360° Drag Rotation
                    let isDragging = false;
                    let prevX = 0;
                    let targetRotY = -0.35;
                    let currentRotY = -0.35;

                    const onDown = (e) => {
                        isDragging = true;
                        prevX = e.touches ? e.touches[0].clientX : e.clientX;
                    };
                    const onMove = (e) => {
                        if (!isDragging) return;
                        const x = e.touches ? e.touches[0].clientX : e.clientX;
                        targetRotY += (x - prevX) * 0.008;
                        prevX = x;
                    };
                    const onUp = () => { isDragging = false; };

                    renderer.domElement.addEventListener('mousedown', onDown);
                    window.addEventListener('mousemove', onMove);
                    window.addEventListener('mouseup', onUp);
                    renderer.domElement.addEventListener('touchstart', onDown, { passive: true });
                    window.addEventListener('touchmove', onMove, { passive: true });
                    window.addEventListener('touchend', onUp);

                    const onResize = () => {
                        const w = container.clientWidth || 900;
                        const h = container.clientHeight || 480;
                        camera.aspect = w / h;
                        camera.updateProjectionMatrix();
                        renderer.setSize(w, h);
                    };
                    window.addEventListener('resize', onResize);

                    const animate = () => {
                        requestAnimationFrame(animate);
                        if (!isDragging) targetRotY += 0.0018;
                        currentRotY += (targetRotY - currentRotY) * 0.08;
                        root.rotation.y = currentRotY;

                        // Animate water flow arc into tank
                        droplets.forEach(drop => {
                            drop.userData.t = (drop.userData.t + 0.022) % 1;
                            const t = drop.userData.t;
                            drop.position.set(-0.95 + t * 0.25, 1.48 - (t * t * 0.92), 2.2);
                        });

                        renderer.render(scene, camera);
                    };
                    animate();
                }
            };
        }
    </script>
</body>
</html>
