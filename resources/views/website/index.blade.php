@php
    $logoUrl = !empty($brand['logo_url']) ? $brand['logo_url'] : asset('images/webcontent/logo.png');
    $heroImgUrl = !empty($hero['hero_image_url']) ? $hero['hero_image_url'] : asset('images/webcontent/solar/hero-solar-plant.jpg');
    $solutionChipsList = !empty($contact['solution_chips']) ? $contact['solution_chips'] : ['Solar EPC', 'LONGi PV', 'Haier & BESS', 'HiTHIUM BESS', 'Partnerships', 'Oil & Gas'];
    $interestChipsPayload = collect($solutionChipsList)->map(fn($c) => ['label' => $c, 'value' => $c])->values()->all();
    $capacityTiersList = !empty($contact['capacity_tiers']) ? $contact['capacity_tiers'] : ['< 100 kW', '100–500 kW', '500 kW – 2 MW', '2 MW+ Utility'];
    $typingPhrasesList = !empty($hero['typewriter_phrases']) ? $hero['typewriter_phrases'] : ['Built to Scale.', 'Built to Perform.', 'Built for Industry.', 'Powered by Solar.'];
    $phonesRaw = (string) ($contact['phones'] ?? '+880 1755 521596 • +880 1891-748859');
    $phoneParts = array_values(array_filter(array_map('trim', explode('•', $phonesRaw))));
    $primaryPhone = $phoneParts[0] ?? '+880 1755 521596';
    $salesPhone = $phoneParts[1] ?? '';

    $seoTitle = ($seo->meta_title ?? '') !== '' ? $seo->meta_title : ($brand['meta_title'] ?? (($brand['company_name'] ?? 'TriEdge Ventures Ltd.') . ' | Solar EPC, BESS & Industrial Energy'));
    $seoDesc = ($seo->meta_description ?? '') !== '' ? $seo->meta_description : ($brand['meta_description'] ?? ($brand['tagline'] ?? ''));
    $seoCanonical = ($seo->canonical_url ?? '') !== '' ? $seo->canonical_url : url('/');
    $seoOgImg = $ogImageUrl ?? $heroImgUrl;
    $seoTwImg = $twitterImageUrl ?? $seoOgImg;
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    @if(!empty($seo->meta_keywords))
        <meta name="keywords" content="{{ $seo->meta_keywords }}">
    @endif
    <meta name="robots" content="{{ $seo->robots_meta ?? 'index, follow' }}">
    @if(!empty($seo->author))
        <meta name="author" content="{{ $seo->author }}">
    @endif
    <meta name="theme-color" content="{{ $seo->theme_color ?? '#020617' }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">

    {{-- Open Graph / Facebook / LinkedIn / WhatsApp --}}
    <meta property="og:type" content="{{ $seo->og_type ?? 'website' }}">
    <meta property="og:locale" content="{{ $seo->og_locale ?? 'en_US' }}">
    <meta property="og:site_name" content="{{ $brand['company_name'] ?? 'TriEdge Ventures Ltd.' }}">
    <meta property="og:title" content="{{ $seo->og_title ?: $seoTitle }}">
    <meta property="og:description" content="{{ $seo->og_description ?: $seoDesc }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImg }}">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card" content="{{ $seo->twitter_card ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seo->twitter_title ?: ($seo->og_title ?: $seoTitle) }}">
    <meta name="twitter:description" content="{{ $seo->twitter_description ?: ($seo->og_description ?: $seoDesc) }}">
    <meta name="twitter:image" content="{{ $seoTwImg }}">
    @if(!empty($seo->twitter_site))
        <meta name="twitter:site" content="{{ $seo->twitter_site }}">
    @endif

    {{-- Search Engine Site Verification Tags --}}
    @if(!empty($seo->google_site_verification))
        <meta name="google-site-verification" content="{{ $seo->google_site_verification }}">
    @endif
    @if(!empty($seo->bing_site_verification))
        <meta name="msvalidate.01" content="{{ $seo->bing_site_verification }}">
    @endif
    @if(!empty($seo->facebook_domain_verification))
        <meta name="facebook-domain-verification" content="{{ $seo->facebook_domain_verification }}">
    @endif

    {{-- Schema.org JSON-LD Structured Data --}}
    @if(!empty($seo->schema_enabled))
        @php
            $schemaSameAs = array_values(array_filter([
                $footer['social_links']['facebook'] ?? null,
                $footer['social_links']['linkedin'] ?? null,
            ]));
            $schemaPayload = [
                '@context'    => 'https://schema.org',
                '@type'       => $seo->schema_type ?: 'Organization',
                'name'        => $brand['company_name'] ?? 'TriEdge Ventures Ltd.',
                'description' => $seoDesc,
                'url'         => $seoCanonical,
                'logo'        => $logoUrl,
                'image'       => $seoOgImg,
                'telephone'   => $primaryPhone,
                'email'       => $contact['email'] ?? '',
                'priceRange'  => $seo->schema_price_range ?: '$$$',
                'address'     => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => $contact['address_full'] ?? '',
                    'addressLocality' => 'Dhaka',
                    'postalCode'      => '1230',
                    'addressCountry'  => 'BD',
                ],
                'sameAs'      => $schemaSameAs,
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($schemaPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
    @if(!empty($seo->schema_custom_json))
        <script type="application/ld+json">{!! $seo->schema_custom_json !!}</script>
    @endif

    {{-- Google Analytics 4 / Tag Manager / Meta Pixel --}}
    @if(!empty($seo->google_analytics_id))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($seo->google_analytics_id) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($seo->google_analytics_id));
        </script>
    @endif
    @if(!empty($seo->google_tag_manager_id))
        <script>
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});
            var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';
            j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer',@json($seo->google_tag_manager_id));
        </script>
    @endif
    @if(!empty($seo->meta_pixel_id))
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', @json($seo->meta_pixel_id)); fbq('track', 'PageView');
        </script>
    @endif

    {{-- Custom Head Scripts --}}
    @if(!empty($seo->custom_head_scripts))
        {!! $seo->custom_head_scripts !!}
    @endif

    {{-- Exact Self-Hosted Solersystem Fonts, Compiled Tailwind v4 CSS & Interactive 3D Solar Plant JS --}}
    <link rel="stylesheet" href="{{ asset('webcontent-assets/fonts-D9ArgEsO.css') }}">
    <link rel="stylesheet" href="{{ asset('webcontent-assets/app-CIPSZNEA.css') }}">
    <script type="module" src="{{ asset('webcontent-assets/app-Bvh0R5cu.js') }}"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <style>
        /* DialedCoffee-Inspired Scroll-Driven 3D Solar Hardware Showcase */
        .s3d-track {
            position: relative;
            height: 245vh;
            width: 100%;
            background: #030814;
        }
        .s3d-stage {
            position: sticky;
            top: 0;
            height: 100vh;
            min-height: 620px;
            width: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 50% 42%, #133566 0%, #091832 52%, #030814 100%);
            transition: background 0.7s ease;
            color: #f8fafc;
        }
        .s3d-grid-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
            opacity: 0.14;
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, 0.25) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.25) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(circle at 50% 50%, black 25%, transparent 78%);
            -webkit-mask-image: radial-gradient(circle at 50% 50%, black 25%, transparent 78%);
            pointer-events: none;
        }
        .s3d-watermark {
            position: absolute;
            z-index: 1;
            left: 0;
            right: 0;
            text-align: center;
            font-weight: 900;
            font-size: clamp(3.4rem, 11.5vw, 11.5rem);
            line-height: 0.92;
            letter-spacing: -0.04em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.085);
            white-space: nowrap;
            user-select: none;
            pointer-events: none;
            will-change: transform;
        }
        .s3d-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            cursor: grab;
            touch-action: pan-y;
        }
        .s3d-overlay {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 1280px;
            height: 100%;
            margin: 0 auto;
            padding: 86px 24px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            pointer-events: none;
        }
        .s3d-top-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }
        .s3d-story-panel {
            max-width: 390px;
            background: rgba(15, 23, 42, 0.56);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 22px;
            padding: 20px 22px;
            box-shadow: 0 24px 50px -20px rgba(0, 0, 0, 0.65);
            pointer-events: auto;
        }
        .s3d-phase-tag {
            display: inline-block;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            padding: 5px 11px;
            border-radius: 999px;
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
        .s3d-phase-title {
            margin-top: 10px;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
            color: #ffffff;
        }
        .s3d-phase-desc {
            margin-top: 8px;
            font-size: 13px;
            line-height: 1.55;
            color: rgba(226, 232, 240, 0.85);
        }
        .s3d-specs-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 14px;
        }
        .s3d-spec-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 9px 11px;
        }
        .s3d-spec-label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(148, 163, 184, 0.9);
        }
        .s3d-spec-val {
            font-size: 14px;
            font-weight: 800;
            color: #ffffff;
            margin-top: 2px;
        }
        .s3d-progress-wrap {
            margin-top: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .s3d-progress-rail {
            flex: 1;
            height: 4px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.14);
            overflow: hidden;
        }
        .s3d-progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #38bdf8, #fbbf24);
            border-radius: 99px;
        }
        .s3d-top-controls {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            pointer-events: auto;
        }
        .s3d-hint-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: rgba(241, 245, 249, 0.92);
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 999px;
            padding: 7px 14px;
        }
        .s3d-spin-btn {
            font-size: 11.5px;
            font-weight: 700;
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            padding: 7px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .s3d-spin-btn:hover, .s3d-spin-btn.s3d-btn-active {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #0f172a;
        }
        .s3d-bottom-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .s3d-switcher {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(15, 23, 42, 0.62);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 18px;
            padding: 8px;
            pointer-events: auto;
        }
        .s3d-sku-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 13px;
            border: 1px solid transparent;
            background: transparent;
            color: rgba(226, 232, 240, 0.8);
            text-align: left;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .s3d-sku-btn:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .s3d-sku-btn.s3d-sku-active {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(251, 191, 36, 0.55);
            color: #fff;
            box-shadow: 0 8px 22px -10px rgba(0, 0, 0, 0.6);
        }
        .s3d-sku-thumb {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.2);
            flex-shrink: 0;
        }
        .s3d-hud-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(26px);
            -webkit-backdrop-filter: blur(26px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            padding: 10px 14px;
            box-shadow: 0 20px 44px -18px rgba(0, 0, 0, 0.7);
            pointer-events: auto;
        }
        .s3d-hud-thumb {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .s3d-hud-btn {
            background: #f59e0b;
            color: #0f172a;
            font-size: 12px;
            font-weight: 800;
            padding: 9px 16px;
            border-radius: 999px;
            border: 0;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.18s ease, background 0.18s ease;
        }
        .s3d-hud-btn:hover {
            background: #fbbf24;
            transform: translateY(-1px);
        }
        @media (max-width: 900px) {
            .s3d-track { height: 200vh; }
            .s3d-overlay { padding: 72px 14px 16px; }
            .s3d-story-panel { max-width: 100%; padding: 14px 16px; }
            .s3d-phase-title { font-size: 17px; }
            .s3d-phase-desc { display: none; }
            .s3d-top-controls { display: none; }
            .s3d-switcher { width: 100%; overflow-x: auto; }
            .s3d-hud-card { display: none; }
        }
    </style>
</head>
<body
    class="bg-white text-slate-900 antialiased selection:bg-slate-900 selection:text-white"
    x-data="solarPortfolio({
        products: {{ \Illuminate\Support\Js::from($catalogProducts) }},
        leaders: {{ \Illuminate\Support\Js::from($leadership['leaders'] ?? []) }},
        defaultInterest: {{ \Illuminate\Support\Js::from($interestChipsPayload[0]['value'] ?? 'Solar EPC') }}
    })"
    x-init="
        typingPhrases = {{ \Illuminate\Support\Js::from($typingPhrasesList) }};
        typedText = typingPhrases[0] || 'Built to Scale.';
        interestChips = {{ \Illuminate\Support\Js::from($interestChipsPayload) }};
        scaleOptions = {{ \Illuminate\Support\Js::from($capacityTiersList) }};
        selectedScale = scaleOptions[1] || scaleOptions[0] || '';
        @if(empty($brand['show_preloader']))
            pageLoading = false;
        @endif
    "
>
    {{-- Minimal Logo-Only Preloader --}}
    @if(!empty($brand['show_preloader']))
    <div
        x-show="pageLoading"
        x-transition:leave="transition ease-out duration-500"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-105"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-white"
        aria-label="Loading"
    >
        <div class="relative flex h-28 w-28 items-center justify-center">
            <svg class="loader-ring absolute inset-0 h-full w-full" viewBox="0 0 100 100" fill="none">
                <circle cx="50" cy="50" r="45" stroke="#e2e8f0" stroke-width="2.5" />
                <path d="M50 5 A45 45 0 0 1 95 50" stroke="#0f2942" stroke-width="3" stroke-linecap="round" />
                <path d="M95 50 A45 45 0 0 1 65 92.5" stroke="#d97706" stroke-width="3" stroke-linecap="round" />
            </svg>
            <img
                src="{{ $logoUrl }}"
                alt="{{ $brand['company_name'] ?? 'Logo' }}"
                class="loader-logo-pulse h-14 w-auto object-contain"
            >
        </div>
    </div>
    @endif

    {{-- Motion Scroll Progress Hairline --}}
    <div data-motion-progress class="fixed left-0 top-0 z-50 h-[2.5px] w-full origin-left scale-x-0 bg-amber-600"></div>

    {{-- Crisp White Header with Clear Logo --}}
    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/95 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2.5 sm:px-6 sm:py-3 lg:px-8">
            <a href="#hero" class="flex items-center gap-2.5 sm:gap-3">
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $brand['company_name'] ?? 'Logo' }}"
                    class="h-9 w-auto object-contain sm:h-11"
                >
                <div class="leading-tight">
                    <span class="font-display text-sm font-bold text-slate-950 sm:text-base">{{ $brand['company_name'] ?? 'TriEdge Ventures Ltd.' }}</span>
                    @if(!empty($brand['tagline']))
                        <span class="block text-[10px] font-medium text-slate-500 sm:text-[11px]">{{ $brand['tagline'] }}</span>
                    @endif
                </div>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 lg:flex">
                @foreach(($brand['nav_items'] ?? []) as $nav)
                    <a href="{{ $nav['anchor'] ?? '#' }}" class="transition hover:text-slate-950">{{ $nav['label'] ?? '' }}</a>
                @endforeach
                <a href="{{ $brand['header_cta_anchor'] ?? '#contact' }}" class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                    {{ $brand['header_cta_label'] ?? 'Get Quote' }}
                </a>
                @auth
                    <a href="{{ route('webcontent.index') }}" class="rounded-full border border-slate-200 px-3.5 py-1.5 text-[11px] font-semibold text-slate-700 transition hover:bg-slate-50" title="Edit Website Content">
                        CMS ⚙
                    </a>
                @endauth
            </nav>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-700 lg:hidden"
                x-on:click="mobileNavOpen = !mobileNavOpen"
                aria-label="Toggle Menu"
            >
                <svg x-show="!mobileNavOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="mobileNavOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div x-show="mobileNavOpen" x-transition x-cloak class="border-t border-slate-100 bg-white px-4 py-4 shadow-lg lg:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                @foreach(($brand['nav_items'] ?? []) as $nav)
                    <a href="{{ $nav['anchor'] ?? '#' }}" x-on:click="mobileNavOpen = false" class="rounded-xl px-3 py-2.5 hover:bg-slate-50">{{ $nav['label'] ?? '' }}</a>
                @endforeach
                <a href="{{ $brand['header_cta_anchor'] ?? '#contact' }}" x-on:click="mobileNavOpen = false" class="mt-2 rounded-full bg-slate-950 px-5 py-2.5 text-center text-xs font-semibold text-white">
                    {{ $brand['header_cta_label'] ?? 'Get Quote' }}
                </a>
            </div>
        </div>
    </header>

    {{-- Full-Bleed Vivid 3D Architectural Solar Banner Hero --}}
    @if(!empty($hero['enabled']))
    <section id="hero" class="relative w-full overflow-hidden bg-slate-100 sm:h-[82vh] sm:min-h-[560px]">
        <img
            data-hero-parallax
            src="{{ $heroImgUrl }}"
            alt="{{ $hero['headline_prefix'] ?? 'Solar Power' }}"
            class="absolute inset-0 h-full w-full object-cover object-[62%_78%] contrast-[1.06] saturate-[1.1] sm:object-center"
        >

        <div class="relative z-10 mx-auto flex max-w-7xl flex-col justify-center px-4 py-10 sm:h-full sm:px-6 lg:px-8">
            <div class="transparent-banner-panel w-full max-w-lg rounded-[24px] p-5 sm:rounded-[28px] sm:p-8">
                @if(!empty($hero['eyebrow']))
                <p data-hero-stagger class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-700 sm:text-[11px]">
                    {{ $hero['eyebrow'] }}
                </p>
                @endif
                <h1 data-hero-stagger class="mt-2 font-display text-[2rem] font-bold leading-[1.1] text-slate-950 drop-shadow-[0_1px_12px_rgba(255,255,255,0.95)] sm:text-5xl">
                    {{ $hero['headline_prefix'] ?? 'Solar Power.' }}<br>
                    <span class="inline-flex min-h-[1.18em] items-baseline">
                        <span x-text="typedText">{{ $typingPhrasesList[0] ?? 'Built to Scale.' }}</span><span class="typing-cursor" aria-hidden="true"></span>
                    </span>
                </h1>
                @if(!empty($hero['subtitle']))
                <p data-hero-stagger class="mt-2.5 text-xs font-medium text-slate-800 drop-shadow-[0_1px_8px_rgba(255,255,255,0.95)] sm:mt-3 sm:text-sm">
                    {{ $hero['subtitle'] }}
                </p>
                @endif
                <div data-hero-stagger class="mt-5 flex flex-wrap gap-2.5 sm:mt-6">
                    @if(!empty($hero['primary_cta_label']))
                    <a href="{{ $hero['primary_cta_anchor'] ?? '#products' }}" class="rounded-full bg-slate-950 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-amber-600 sm:px-6 sm:text-sm">
                        {{ $hero['primary_cta_label'] }}
                    </a>
                    @endif
                    @if(!empty($hero['secondary_cta_label']))
                    <a href="{{ $hero['secondary_cta_anchor'] ?? '#solar-twin' }}" class="rounded-full border border-slate-900/20 bg-white/55 px-5 py-2.5 text-xs font-semibold text-slate-950 backdrop-blur-md transition hover:bg-white sm:px-6 sm:text-sm">
                        {{ $hero['secondary_cta_label'] }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Infinite Scrolling Partner Logo Marquee Strip --}}
    @if(!empty($partners['enabled']) && !empty($partners['items']))
    <section aria-label="Strategic Partners and Approvals" class="border-y border-slate-100 bg-white py-5 sm:py-6">
        <div class="marquee-wrapper mx-auto max-w-7xl overflow-hidden">
            <div class="marquee-track items-center gap-10 sm:gap-16">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    <div class="flex shrink-0 items-center gap-10 pr-10 sm:gap-16 sm:pr-16">
                        @foreach($partners['items'] as $partner)
                            @php
                                $iconType = $partner['icon_type'] ?? 'dot';
                                $pColor = $partner['accent_color'] ?? '#059669';
                                $pName = $partner['name'] ?? '';
                            @endphp
                            <div class="flex items-center gap-2.5 opacity-80 transition hover:opacity-100">
                                @if($iconType === 'sun')
                                    <svg class="h-6 w-6" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <circle cx="12" cy="12" r="5" />
                                        <path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3M4.93 19.07l2.12-2.12M16.95 7.05l2.12-2.12" stroke-linecap="round" />
                                    </svg>
                                @elseif($iconType === 'bolt')
                                    <svg class="h-5 w-5" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z"/>
                                    </svg>
                                @elseif($iconType === 'pin')
                                    <svg class="h-5 w-5" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="M12 22c4-4 8-7.5 8-12a8 8 0 10-16 0c0 4.5 4 8 8 12z" />
                                        <circle cx="12" cy="10" r="2.5" fill="currentColor" />
                                    </svg>
                                @elseif($iconType === 'shield')
                                    <svg class="h-5 w-5" style="color: {{ $pColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="M12 2L4 6v6c0 5.5 3.4 9.8 8 11 4.6-1.2 8-5.5 8-11V6l-8-4z" />
                                    </svg>
                                @elseif($iconType === 'dot')
                                    <span class="h-2.5 w-2.5 rounded-sm" style="background-color: {{ $pColor }}"></span>
                                @endif

                                @if($pName === 'LONGi')
                                    <span class="font-display text-xl font-bold tracking-tight text-slate-900">LONG<span class="text-red-600">i</span></span>
                                @elseif($iconType === 'pill')
                                    <span class="font-display text-xl font-extrabold tracking-tight" style="color: {{ $pColor }}">{{ $pName }}</span>
                                @else
                                    <span class="font-display text-lg font-extrabold tracking-wider text-slate-900">{{ $pName }}</span>
                                @endif

                                @if(!empty($partner['sub_tag']))
                                    <span class="rounded px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider" style="background-color: {{ $pColor }}1a; color: {{ $pColor }}">{{ $partner['sub_tag'] }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>
    @endif

    {{-- DialedCoffee-Inspired Scroll-Driven 360° 3D Solar Hardware Experience --}}
    <section id="solar-3d-showcase" aria-label="Interactive 3D Solar Hardware Showcase">
        <div id="solar3dTrack" class="s3d-track">
            <div id="solar3dStage" class="s3d-stage">
                <div class="s3d-grid-bg" aria-hidden="true"></div>
                <div id="s3dWatermark" class="s3d-watermark font-display" aria-hidden="true">HI-MO 7 BIFACIAL</div>
                <canvas id="solar3dCanvas" class="s3d-canvas"></canvas>

                <div class="s3d-overlay">
                    {{-- Top Story Panel + Interactive Hints --}}
                    <div class="s3d-top-row">
                        <div class="s3d-story-panel">
                            <span id="s3dPhaseTag" class="s3d-phase-tag">01 / FRONT ARCHITECTURE</span>
                            <h2 id="s3dPhaseTitle" class="s3d-phase-title font-display">N-Type HPDC Dual-Glass Array</h2>
                            <p id="s3dPhaseDesc" class="s3d-phase-desc">
                                144 half-cut monocrystalline cells with anti-reflective tempered solar glass engineered for Bangladesh high-irradiance rooftops.
                            </p>

                            <div class="s3d-specs-grid">
                                <div class="s3d-spec-box">
                                    <div id="s3dSpecALabel" class="s3d-spec-label">Module Efficiency</div>
                                    <div id="s3dSpecAVal" class="s3d-spec-val">22.8% Peak</div>
                                </div>
                                <div class="s3d-spec-box">
                                    <div id="s3dSpecBLabel" class="s3d-spec-label">Bifacial Gain</div>
                                    <div id="s3dSpecBVal" class="s3d-spec-val">+25% Rear Yield</div>
                                </div>
                            </div>

                            <div class="s3d-progress-wrap">
                                <span style="font-size: 10px; font-weight: 700; color: rgba(203,213,225,0.8); text-transform: uppercase; letter-spacing: 0.08em;">Scroll 360°</span>
                                <div class="s3d-progress-rail">
                                    <div id="s3dProgressBar" class="s3d-progress-fill"></div>
                                </div>
                                <span id="s3dProgressPct" style="font-size: 11px; font-weight: 800; color: #fbbf24; min-width: 30px; text-align: right;">0%</span>
                            </div>
                        </div>

                        <div class="s3d-top-controls">
                            <div class="s3d-hint-pill">
                                <span style="width: 8px; height: 8px; border-radius: 50%; background: #34d399; display: inline-block;"></span>
                                Scroll to Rotate 360° • Drag Model to Inspect
                            </div>
                            <button type="button" id="s3dAutoSpinBtn" class="s3d-spin-btn">↻ Auto-Spin 360°</button>
                        </div>
                    </div>

                    {{-- Bottom Product Switcher Dock + Floating Frosted-Glass Quote HUD --}}
                    <div class="s3d-bottom-row">
                        <div class="s3d-switcher" role="tablist" aria-label="Switch 3D Solar Product">
                            <button type="button" class="s3d-sku-btn s3d-sku-active" data-s3d-sku="0" data-thumb="{{ asset('images/webcontent/solar/product-longi-620w.jpg') }}" aria-pressed="true">
                                <img src="{{ asset('images/webcontent/solar/product-longi-620w.jpg') }}" alt="LONGi 620W" class="s3d-sku-thumb">
                                <div>
                                    <div style="font-size: 10px; font-weight: 700; color: #fbbf24; text-transform: uppercase;">01 • Solar Panel</div>
                                    <div style="font-size: 12.5px; font-weight: 800; white-space: nowrap;">LONGi Hi-MO 7</div>
                                </div>
                            </button>

                            <button type="button" class="s3d-sku-btn" data-s3d-sku="1" data-thumb="{{ asset('images/webcontent/solar/product-haier-inverter.jpg') }}" aria-pressed="false">
                                <img src="{{ asset('images/webcontent/solar/product-haier-inverter.jpg') }}" alt="Haier Inverter" class="s3d-sku-thumb">
                                <div>
                                    <div style="font-size: 10px; font-weight: 700; color: #34d399; text-transform: uppercase;">02 • Inverter</div>
                                    <div style="font-size: 12.5px; font-weight: 800; white-space: nowrap;">Haier HS3P Hybrid</div>
                                </div>
                            </button>

                            <button type="button" class="s3d-sku-btn" data-s3d-sku="2" data-thumb="{{ asset('images/webcontent/solar/product-hithium-bess.jpg') }}" aria-pressed="false">
                                <img src="{{ asset('images/webcontent/solar/product-hithium-bess.jpg') }}" alt="HiTHIUM BESS" class="s3d-sku-thumb">
                                <div>
                                    <div style="font-size: 10px; font-weight: 700; color: #fbbf24; text-transform: uppercase;">03 • Energy Storage</div>
                                    <div style="font-size: 12.5px; font-weight: 800; white-space: nowrap;">HiTHIUM LFP BESS</div>
                                </div>
                            </button>
                        </div>

                        <div class="s3d-hud-card">
                            <img id="s3dHudThumb" src="{{ asset('images/webcontent/solar/product-longi-620w.jpg') }}" alt="Active 3D Hardware" class="s3d-hud-thumb">
                            <div>
                                <div id="s3dHudBrand" style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: #f59e0b;">LONGi Solar</div>
                                <div id="s3dHudName" style="font-size: 13.5px; font-weight: 800; color: #ffffff;">Hi-MO 7 Bifacial 620W</div>
                                <div id="s3dHudPower" style="font-size: 11px; color: rgba(203,213,225,0.85);">620W • 22.8% Efficiency</div>
                            </div>
                            <button type="button" id="s3dHudQuoteBtn" class="s3d-hud-btn" data-interest="LONGi PV">Get Quote →</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visual-First 3D Studio Products Gallery --}}
    @if(!empty($productsCfg['enabled']))
    <section id="products" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">{{ $productsCfg['eyebrow'] ?? 'Products' }}</p>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 sm:text-4xl">{{ $productsCfg['title'] ?? 'Solar Hardware' }}</h2>
                </div>

                <div class="no-scrollbar flex flex-nowrap gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible sm:pb-0">
                    <template x-for="cat in productCategories" :key="cat">
                        <button
                            type="button"
                            x-on:click="activeCategory = cat"
                            :class="activeCategory === cat
                                ? 'bg-slate-950 text-white border-slate-950'
                                : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'"
                            class="shrink-0 rounded-full border px-4 py-1.5 text-xs font-semibold transition"
                            x-text="cat"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="(product, idx) in filteredProducts" :key="`${activeCategory}-${product.slug}`">
                    <article
                        x-init="observeProductCard($el, idx)"
                        data-tilt-card
                        class="studio-card flex flex-col overflow-hidden rounded-[22px]"
                    >
                        <div class="studio-media-frame relative aspect-[4/3] w-full">
                            <img :src="product.image" :alt="product.name" loading="lazy" class="h-full w-full object-cover contrast-[1.03]">
                            <span class="absolute left-3.5 top-3.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-slate-900 shadow-sm" x-text="product.brand"></span>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="font-mono text-[11px] font-semibold text-amber-700" x-text="product.power_rating"></div>
                                <h3 class="mt-1 font-display text-lg font-bold text-slate-950" x-text="product.name"></h3>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5">
                                <button type="button" x-on:click="openProductModal(product)" class="text-xs font-semibold text-slate-600 hover:text-slate-950">Specs →</button>
                                <button type="button" x-on:click="requestProductQuote(product)" class="rounded-full bg-slate-950 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-600">Quote</button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>
    @endif

    {{-- Full-Width Vivid Panoramic Banners & Six Industrial Pillars --}}
    @if(!empty($solutions['enabled']))
    <section id="solutions" class="space-y-6 bg-[#fafafa] py-14 sm:space-y-8 sm:py-20">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:space-y-8 sm:px-6 lg:px-8">

            @foreach(($solutions['banners'] ?? []) as $banner)
                @php
                    $isRight = ($banner['alignment'] ?? 'left') === 'right';
                    $isEmerald = ($banner['badge_theme'] ?? 'amber') === 'emerald';
                    $bImg = !empty($banner['image_url']) ? $banner['image_url'] : asset('images/webcontent/solar/showcase-rooftop.jpg');
                @endphp
                <div data-reveal class="group relative h-[320px] overflow-hidden rounded-[22px] border border-slate-200 shadow-sm sm:h-[460px] sm:rounded-[28px]">
                    <img src="{{ $bImg }}" alt="{{ $banner['title'] ?? '' }}" class="h-full w-full object-cover contrast-[1.05] saturate-[1.08] transition duration-700 group-hover:scale-[1.03]">
                    <div class="transparent-banner-panel absolute inset-x-4 bottom-4 rounded-2xl p-4 sm:inset-x-auto sm:bottom-8 {{ $isRight ? 'sm:right-8' : 'sm:left-8' }} sm:max-w-sm sm:p-6">
                        @if(!empty($banner['badge']))
                            <span class="inline-block rounded-full bg-white/75 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.16em] {{ $isEmerald ? 'text-emerald-800' : 'text-amber-800' }} sm:text-[11px]">
                                {{ $banner['badge'] }}
                            </span>
                        @endif
                        <h2 data-text-animate class="mt-1.5 font-display text-xl font-bold text-slate-950 drop-shadow-[0_1px_10px_rgba(255,255,255,0.95)] sm:text-3xl">
                            {{ $banner['title'] ?? '' }}
                        </h2>
                        @if(!empty($banner['cta_label']))
                            <a href="{{ $banner['cta_anchor'] ?? '#contact' }}" class="mt-3 inline-block rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white transition {{ $isEmerald ? 'hover:bg-emerald-700' : 'hover:bg-amber-600' }} sm:mt-4">
                                {{ $banner['cta_label'] }}
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- Editorial Full-Scale Solar Photo + Clean White Swiss Architectural Index --}}
            @if(!empty($solutions['pillars']))
            <div data-reveal class="overflow-hidden rounded-[22px] border border-slate-200 bg-white shadow-sm sm:rounded-[28px]">
                <div class="group relative h-[280px] w-full overflow-hidden sm:h-[420px]">
                    <img
                        src="{{ !empty($solutions['pillars_banner']['image_url']) ? $solutions['pillars_banner']['image_url'] : asset('images/webcontent/solar/banner-solar-farm.jpg') }}"
                        alt="{{ $solutions['pillars_banner']['title'] ?? 'Six Industrial Pillars' }}"
                        class="h-full w-full object-cover object-center contrast-[1.04] saturate-[1.06] transition duration-700 group-hover:scale-[1.03]"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/15 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-10">
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-300">{{ $solutions['pillars_banner']['eyebrow'] ?? 'Integrated Platform' }}</span>
                        <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-white sm:text-4xl">{{ $solutions['pillars_banner']['title'] ?? 'Six Industrial Pillars' }}</h2>
                    </div>
                </div>

                <div class="grid grid-cols-2 bg-white lg:grid-cols-3">
                    @foreach($solutions['pillars'] as $pillar)
                        <a
                            href="{{ $pillar['anchor'] ?? '#contact' }}"
                            class="group/item flex items-start justify-between gap-2 border-b border-r border-slate-200 p-4 transition-colors hover:bg-slate-50/90 sm:gap-4 sm:p-6 lg:p-7"
                        >
                            <div class="min-w-0">
                                <div class="font-mono text-[11px] font-semibold text-slate-400 transition-colors group-hover/item:text-amber-700 sm:text-xs">
                                    {{ $pillar['number'] ?? '01' }}
                                </div>
                                <h3 class="mt-1.5 font-display text-sm font-bold leading-snug text-slate-950 sm:mt-2 sm:text-base">
                                    {{ $pillar['title'] ?? '' }}
                                </h3>
                                <p class="mt-1 text-[11px] leading-snug text-slate-500 sm:text-xs">
                                    {{ $pillar['subtitle'] ?? '' }}
                                </p>
                            </div>
                            <span class="mt-0.5 hidden shrink-0 text-sm text-slate-300 transition-all group-hover/item:translate-x-1 group-hover/item:text-slate-900 sm:inline">→</span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- Pure, Clean, Animated Real 3D Solar Plant & Centrifugal Irrigation Model (Exact Three.js r187 SolarSystemScene) --}}
    @if(!empty($threeD['enabled']))
    <section id="solar-twin" class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-wrap items-end justify-between gap-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">{{ $threeD['eyebrow'] ?? 'Interactive 3D Model' }}</p>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 sm:text-4xl">{{ $threeD['title'] ?? 'Solar Plant & Centrifugal Irrigation' }}</h2>
                </div>
                <span class="text-xs font-medium text-slate-400">{{ $threeD['hint_text'] ?? 'Drag to rotate 360°' }}</span>
            </div>

            <div data-reveal class="mt-2 h-[360px] w-full cursor-grab active:cursor-grabbing sm:mt-4 sm:h-[580px]">
                <div x-ref="solarCanvas" class="h-full w-full"></div>
            </div>
        </div>
    </section>
    @endif

    {{-- Leadership Portrait Gallery & Animated Number Counters --}}
    @if(!empty($leadership['enabled']))
    <section id="leadership" class="border-t border-slate-100 bg-[#fafafa] py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-700">{{ $leadership['eyebrow'] ?? 'Leadership' }}</p>
                    <h2 data-text-animate class="mt-1 font-display text-2xl font-bold text-slate-950 sm:text-4xl">{{ $leadership['title'] ?? 'Executive Team' }}</h2>
                </div>
                @if(!empty($leadership['stats']))
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 sm:gap-6">
                    @foreach($leadership['stats'] as $stat)
                        <div class="rounded-2xl border border-slate-200/70 bg-white px-4 py-3 lg:border-0 lg:bg-transparent lg:p-0 lg:text-right">
                            <div data-count-up="{{ $stat['value'] ?? '' }}" class="font-display text-2xl font-bold text-slate-950 sm:text-3xl">{{ $stat['value'] ?? '' }}</div>
                            <div class="text-[11px] font-medium text-slate-500">{{ $stat['label'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div data-reveal-group class="mt-8 grid gap-6 sm:mt-10 md:grid-cols-3 md:gap-7">
                @php
                    $leaderCrop = [
                        'shaikh-md-ruhul-amin' => 'object-[52%_64%]',
                        'provas-chandra-das'   => 'object-[50%_15%]',
                        'vojon-kumar-saha'     => 'object-[60%_46%]',
                    ];
                @endphp
                @foreach(($leadership['leaders'] ?? []) as $leader)
                    @php
                        $lSlug = $leader['slug'] ?? \Illuminate\Support\Str::slug($leader['name'] ?? '');
                        $cropClass = $leaderCrop[$lSlug] ?? 'object-center';
                        $lPhoto = !empty($leader['photo_url']) ? $leader['photo_url'] : asset('images/webcontent/logo.png');
                    @endphp
                    <article data-reveal-item data-tilt-card class="studio-card overflow-hidden rounded-[22px] sm:rounded-[24px]">
                        <div class="studio-media-frame h-72 w-full sm:h-80">
                            <img
                                src="{{ $lPhoto }}"
                                alt="{{ $leader['name'] ?? 'Executive' }}"
                                class="h-full w-full object-cover {{ $cropClass }}"
                            >
                        </div>
                        <div class="p-5">
                            <div class="text-xs font-semibold text-amber-700">{{ $leader['role'] ?? '' }}</div>
                            <h3 class="mt-0.5 font-display text-lg font-bold text-slate-950">{{ $leader['name'] ?? '' }}</h3>

                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs font-semibold">
                                <div class="flex items-center gap-3">
                                    @if(!empty($leader['email']))
                                        <a href="mailto:{{ $leader['email'] }}" class="text-slate-500 hover:text-slate-950">Email</a>
                                    @endif
                                    @if(!empty($leader['linkedin_url']))
                                        <a href="{{ $leader['linkedin_url'] }}" target="_blank" rel="noopener" class="text-sky-700 hover:underline">LinkedIn ↗</a>
                                    @endif
                                </div>
                                <button type="button" x-on:click="openLeader({{ \Illuminate\Support\Js::from($leader) }})" class="text-slate-950 hover:text-amber-700">Bio →</button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Clean Light Architectural Contact, Embedded Google Map & Project Quote Studio --}}
    @if(!empty($contact['enabled']))
    <section id="contact" class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_24px_60px_-30px_rgba(15,23,42,0.12)] sm:rounded-[32px]">
                <div class="grid lg:grid-cols-12">
                    {{-- Left Panel: Clean Simple Light Surface + Live Google Map --}}
                    <div class="flex flex-col justify-between border-b border-slate-200 bg-[#f8f9fb] p-6 sm:p-10 lg:col-span-5 lg:border-b-0 lg:border-r">
                        <div>
                            @if(!empty($contact['hq_badge']))
                            <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                {{ $contact['hq_badge'] }}
                            </span>
                            @endif

                            <h2 data-text-animate class="mt-4 font-display text-3xl font-bold leading-tight text-slate-950 sm:text-4xl">
                                {{ $contact['title'] ?? 'Get a Solar Quote.' }}
                            </h2>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                {{ $contact['subtitle'] ?? '' }}
                            </p>

                            <div class="mt-6 space-y-2.5">
                                @if(!empty($contact['phones']))
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $primaryPhone) }}" class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-3.5 transition hover:border-slate-300">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $contact['sales_label'] ?? 'Corporate & Solar Sales' }}</div>
                                        <div class="text-xs font-semibold text-slate-900 sm:text-sm">{{ $contact['phones'] }}</div>
                                    </div>
                                </a>
                                @endif

                                @if(!empty($contact['email']))
                                <a href="mailto:{{ $contact['email'] }}" class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-3.5 transition hover:border-slate-300">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $contact['email_label'] ?? 'Email' }}</div>
                                        <div class="truncate text-xs font-semibold text-slate-900 sm:text-sm">{{ $contact['email'] }}</div>
                                    </div>
                                </a>
                                @endif
                            </div>

                            @if(!empty($contact['map_embed_url']))
                            <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                                <iframe
                                    title="{{ $brand['company_name'] ?? 'Location' }} Map"
                                    src="{{ $contact['map_embed_url'] }}"
                                    class="h-48 w-full border-0 sm:h-52"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen
                                ></iframe>
                                <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-3.5 py-2.5 text-xs">
                                    <span class="truncate font-medium text-slate-600">{{ $contact['address_short'] ?? '' }}</span>
                                    @if(!empty($contact['map_directions_url']))
                                    <a href="{{ $contact['map_directions_url'] }}" target="_blank" rel="noopener" class="shrink-0 font-semibold text-amber-700 hover:underline">
                                        Directions ↗
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Right Interactive Form Panel --}}
                    <div class="bg-white p-6 sm:p-10 lg:col-span-7">
                        <div x-show="submitSuccess" x-transition x-cloak class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-900">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs text-white">✓</span>
                            <span x-text="submitSuccess"></span>
                        </div>
                        <div x-show="submitErrors.general" x-transition x-cloak class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800" x-text="submitErrors.general?.[0]"></div>

                        <form x-on:submit.prevent="submitEnquiry()" class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">1. Select Solution</label>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    <template x-for="chip in interestChips" :key="chip.value">
                                        <button
                                            type="button"
                                            x-on:click="enquiry.interest = chip.value"
                                            :class="enquiry.interest === chip.value
                                                ? 'border-slate-950 bg-slate-950 text-white shadow-sm'
                                                : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-400 hover:bg-white'"
                                            class="rounded-full border px-3.5 py-1.5 text-xs font-semibold transition"
                                            x-text="chip.label"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">2. Estimated Capacity</label>
                                <div class="mt-2.5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                    <template x-for="scale in scaleOptions" :key="scale">
                                        <button
                                            type="button"
                                            x-on:click="selectedScale = scale"
                                            :class="selectedScale === scale
                                                ? 'border-amber-600 bg-amber-50 text-amber-900'
                                                : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300'"
                                            class="rounded-xl border px-3 py-2 text-center text-xs font-semibold transition"
                                            x-text="scale"
                                        ></button>
                                    </template>
                                </div>
                            </div>

                            <div class="space-y-3.5">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500">3. Your Details</label>
                                <div class="grid gap-3.5 sm:grid-cols-2">
                                    <div>
                                        <input type="text" x-model="enquiry.name" required placeholder="Full Name *" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                        <p x-show="submitErrors.name" class="mt-1 text-xs text-rose-600" x-text="submitErrors.name?.[0]"></p>
                                    </div>
                                    <div>
                                        <input type="email" x-model="enquiry.email" required placeholder="Work Email *" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                        <p x-show="submitErrors.email" class="mt-1 text-xs text-rose-600" x-text="submitErrors.email?.[0]"></p>
                                    </div>
                                </div>
                                <div class="grid gap-3.5 sm:grid-cols-2">
                                    <input type="text" x-model="enquiry.company" placeholder="Company / Factory Name" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                    <input type="text" x-model="enquiry.phone" placeholder="Phone / WhatsApp (+880...)" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5">
                                </div>
                                <div>
                                    <textarea rows="3" x-model="enquiry.message" required placeholder="Brief project location, roof size, or specific LONGi / Haier model *" class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-slate-950 focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-950/5"></textarea>
                                    <p x-show="submitErrors.message" class="mt-1 text-xs text-rose-600" x-text="submitErrors.message?.[0]"></p>
                                </div>
                            </div>

                            <button
                                type="submit"
                                :disabled="submitting"
                                class="group inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-slate-950 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600 disabled:opacity-60"
                            >
                                <span x-show="!submitting">{{ rtrim((string)($contact['submit_button_label'] ?? 'Send Project Brief'), ' →') }}</span>
                                <span x-show="!submitting" class="transition-transform group-hover:translate-x-1">→</span>
                                <span x-show="submitting" x-cloak>Submitting...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Product Datasheet Modal --}}
    <div x-show="activeProductModal" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm" x-on:keydown.escape.window="closeProductModal()">
        <div x-on:click.outside="closeProductModal()" class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-[26px] border border-slate-200 bg-white p-6 shadow-2xl sm:p-7">
            <button type="button" x-on:click="closeProductModal()" class="absolute right-5 top-5 rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50">✕</button>
            <div class="aspect-[16/10] overflow-hidden rounded-2xl bg-[#f5f6f8]">
                <img :src="activeProductModal?.image || '{{ asset('images/webcontent/solar/hero-solar-plant.jpg') }}'" :alt="activeProductModal?.name || 'Product'" class="h-full w-full object-cover">
            </div>
            <div class="mt-4 flex items-center gap-2 text-xs font-semibold text-amber-700">
                <span x-text="activeProductModal?.brand"></span>
                <span>•</span>
                <span x-text="activeProductModal?.partnership_tier"></span>
            </div>
            <h3 class="mt-1 font-display text-2xl font-bold text-slate-950" x-text="activeProductModal?.name"></h3>
            <p class="mt-1 font-mono text-xs text-slate-500" x-text="`${activeProductModal?.model_code || ''} • ${activeProductModal?.power_rating || ''}`"></p>
            <p class="mt-3 text-sm leading-relaxed text-slate-600" x-text="activeProductModal?.summary"></p>
            <div class="mt-5 grid grid-cols-2 gap-2.5">
                <template x-for="(spec, i) in (activeProductModal?.specs || [])" :key="i">
                    <div class="rounded-xl border border-slate-100 bg-[#fafafa] p-3">
                        <div class="text-[11px] text-slate-500" x-text="spec.label"></div>
                        <div class="text-sm font-bold text-slate-950" x-text="spec.value"></div>
                    </div>
                </template>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" x-on:click="closeProductModal()" class="rounded-full border border-slate-200 px-5 py-2 text-xs font-semibold text-slate-700">Close</button>
                <button type="button" x-on:click="requestProductQuote(activeProductModal)" class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white hover:bg-amber-600">Request Quote</button>
            </div>
        </div>
    </div>

    {{-- Executive Bio Modal --}}
    <div x-show="activeLeaderModal" x-transition.opacity x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/45 p-4 backdrop-blur-sm" x-on:keydown.escape.window="closeLeader()">
        <div x-on:click.outside="closeLeader()" class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-[26px] border border-slate-200 bg-white p-6 shadow-2xl sm:p-8">
            <button type="button" x-on:click="closeLeader()" class="absolute right-5 top-5 rounded-full border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600">✕</button>
            <div class="flex items-center gap-4">
                <img :src="activeLeaderModal?.photo || '{{ $logoUrl }}'" :alt="activeLeaderModal?.name || 'Leader'" class="h-20 w-20 rounded-2xl object-cover object-center">
                <div>
                    <div class="text-xs font-semibold text-amber-700" x-text="activeLeaderModal?.role"></div>
                    <h3 class="font-display text-2xl font-bold text-slate-950" x-text="activeLeaderModal?.name"></h3>
                    <p class="text-xs text-slate-500" x-text="activeLeaderModal?.education"></p>
                </div>
            </div>
            <p class="mt-5 text-sm leading-relaxed text-slate-600" x-text="activeLeaderModal?.bio"></p>
            <ul class="mt-4 space-y-1.5">
                <template x-for="(hl, i) in (activeLeaderModal?.highlights || [])" :key="i">
                    <li class="flex items-start gap-2 text-xs text-slate-700">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-slate-900"></span>
                        <span x-text="hl"></span>
                    </li>
                </template>
            </ul>
            <div class="mt-6 flex gap-2 border-t border-slate-100 pt-4">
                <a x-show="activeLeaderModal?.email" :href="`mailto:${activeLeaderModal?.email}`" class="rounded-full bg-slate-950 px-5 py-2 text-xs font-semibold text-white">Email</a>
                <a x-show="activeLeaderModal?.linkedin_url" :href="activeLeaderModal?.linkedin_url" target="_blank" rel="noopener" class="rounded-full border border-slate-200 px-5 py-2 text-xs font-semibold text-slate-700">LinkedIn ↗</a>
            </div>
        </div>
    </div>

    {{-- Full Executive Corporate Footer (Exact Solersystem Layout & Full-Color Official Social Icons) --}}
    <footer class="border-t border-slate-200 bg-[#f8f9fb] pt-16 pb-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
                {{-- Brand & Mission Column --}}
                <div class="lg:col-span-4">
                    <a href="#hero" class="flex items-center gap-3">
                        <img src="{{ $logoUrl }}" alt="{{ $brand['company_name'] ?? 'Logo' }}" class="h-11 w-auto object-contain">
                        <div class="leading-tight">
                            <div class="font-display text-base font-bold text-slate-950">{{ $brand['company_name'] ?? '' }}</div>
                            <div class="text-[11px] font-medium text-slate-500">{{ $brand['tagline'] ?? '' }}</div>
                        </div>
                    </a>

                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-600">
                        {{ $footer['summary'] ?? '' }}
                    </p>

                    @if(!empty($footer['badges']))
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach($footer['badges'] as $badge)
                            <span class="rounded-full border px-3 py-1 text-[11px] font-semibold {{ ($badge['theme'] ?? 'slate') === 'amber' ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-slate-200 bg-white text-slate-700' }}">
                                {{ $badge['text'] ?? '' }}
                            </span>
                        @endforeach
                    </div>
                    @endif

                    <div class="mt-6 flex items-center gap-3">
                        @if(!empty($footer['social_links']['facebook']))
                        <a href="{{ $footer['social_links']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" class="flex h-10 w-10 items-center justify-center rounded-full shadow-sm transition duration-200 hover:-translate-y-0.5 hover:scale-105 hover:shadow-md">
                            <svg class="h-10 w-10" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="24" fill="#1877F2"/>
                                <path d="M32.4 30.2L33.5 23H26.6V18.3C26.6 16.3 27.6 14.4 30.7 14.4H33.9V8.3C33.9 8.3 31 7.8 28.2 7.8C22.4 7.8 18.6 11.3 18.6 17.7V23H12.3V30.2H18.6V47.4C19.9 47.6 21.2 47.7 22.6 47.7C24 47.7 25.3 47.6 26.6 47.4V30.2H32.4Z" fill="#FFFFFF"/>
                            </svg>
                        </a>
                        @endif
                        @if(!empty($footer['social_links']['linkedin']))
                        <a href="{{ $footer['social_links']['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn" class="flex h-10 w-10 items-center justify-center rounded-full shadow-sm transition duration-200 hover:-translate-y-0.5 hover:scale-105 hover:shadow-md">
                            <svg class="h-10 w-10" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="24" fill="#0A66C2"/>
                                <path d="M16.4 19.6H12.3V33.6H16.4V19.6ZM14.35 12.8C13.02 12.8 11.95 13.88 11.95 15.2C11.95 16.52 13.02 17.6 14.35 17.6C15.68 17.6 16.75 16.52 16.75 15.2C16.75 13.88 15.68 12.8 14.35 12.8ZM35.6 25.6C35.6 21.3 33.3 19.2 29.9 19.2C27.5 19.2 26.1 20.5 25.5 21.5V19.6H21.5C21.55 20.8 21.5 33.6 21.5 33.6H25.5V25.9C25.5 25.47 25.54 25.05 25.67 24.75C26.02 23.9 26.82 23.02 28.18 23.02C29.95 23.02 30.72 24.37 30.72 26.35V33.6H35.6V25.6Z" fill="#FFFFFF"/>
                            </svg>
                        </a>
                        @endif
                        @if(!empty($footer['social_links']['whatsapp']))
                        <a href="{{ $footer['social_links']['whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp" class="flex h-10 w-10 items-center justify-center rounded-full shadow-sm transition duration-200 hover:-translate-y-0.5 hover:scale-105 hover:shadow-md">
                            <svg class="h-10 w-10" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="24" fill="#25D366"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M24.06 10.8C16.82 10.8 10.94 16.68 10.94 23.92C10.94 26.24 11.55 28.5 12.7 30.48L10.82 37.3L17.8 35.47C19.72 36.52 21.87 37.07 24.06 37.07C31.3 37.07 37.18 31.19 37.18 23.95C37.18 20.44 35.81 17.14 33.33 14.66C30.85 12.18 27.56 10.8 24.06 10.8ZM24.06 34.6C22.09 34.6 20.17 34.07 18.49 33.07L18.09 32.83L13.95 33.92L15.06 29.88L14.8 29.47C13.71 27.73 13.13 25.72 13.13 23.66C13.13 17.63 18.03 12.73 24.07 12.73C26.99 12.73 29.74 13.87 31.8 15.93C33.86 18 35 20.75 35 23.67C35 29.7 30.1 34.6 24.06 34.6Z" fill="#FFFFFF"/>
                                <path d="M30.05 26.44C29.72 26.27 28.11 25.48 27.81 25.37C27.51 25.26 27.29 25.21 27.07 25.54C26.85 25.87 26.22 26.61 26.03 26.83C25.84 27.05 25.65 27.08 25.32 26.91C24.99 26.75 23.93 26.4 22.68 25.28C21.71 24.41 21.05 23.34 20.86 23.01C20.67 22.68 20.84 22.5 21 22.34C21.15 22.19 21.33 21.95 21.5 21.76C21.66 21.57 21.72 21.43 21.83 21.21C21.94 20.99 21.88 20.8 21.8 20.63C21.72 20.47 21.06 18.85 20.79 18.19C20.52 17.55 20.25 17.64 20.05 17.63C19.86 17.62 19.64 17.62 19.42 17.62C19.2 17.62 18.84 17.7 18.54 18.03C18.24 18.36 17.39 19.15 17.39 20.77C17.39 22.39 18.57 23.95 18.73 24.17C18.9 24.39 21.05 27.71 24.35 29.13C25.13 29.47 25.74 29.67 26.22 29.82C27.01 30.07 27.72 30.04 28.29 29.95C28.92 29.86 30.24 29.15 30.51 28.38C30.78 27.61 30.78 26.95 30.7 26.82C30.62 26.68 30.38 26.6 30.05 26.44Z" fill="#FFFFFF"/>
                            </svg>
                        </a>
                        @endif
                        @if(!empty($footer['social_links']['email']))
                        <a href="{{ $footer['social_links']['email'] }}" aria-label="Email" title="Email" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:scale-105 hover:shadow-md">
                            <svg class="h-5 w-5" viewBox="0 0 48 48" fill="none">
                                <path d="M6 12C6 9.8 7.8 8 10 8H12L24 17.5L36 8H38C40.2 8 42 9.8 42 12V36C42 38.2 40.2 40 38 40H34V20.5L24 28L14 20.5V40H10C7.8 40 6 38.2 6 36V12Z" fill="#EA4335"/>
                                <path d="M6 12C6 9.8 7.8 8 10 8H12L14 9.6V40H10C7.8 40 6 38.2 6 36V12Z" fill="#4285F4"/>
                                <path d="M42 12C42 9.8 40.2 8 38 8H36L34 9.6V40H38C40.2 40 42 38.2 42 36V12Z" fill="#34A853"/>
                                <path d="M36 8L24 17.5L34 20.5V9.6L36 8Z" fill="#FBBC05"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Solar Products Column --}}
                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-slate-900">{{ $footer['col1_title'] ?? 'Solar Hardware' }}</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        @foreach(($footer['col1_links'] ?? []) as $lk)
                            <li><a href="{{ $lk['url'] ?? '#products' }}" class="transition hover:text-slate-950">{{ $lk['label'] ?? '' }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Business Platform Column --}}
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-slate-900">{{ $footer['col2_title'] ?? 'Platform' }}</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                        @foreach(($footer['col2_links'] ?? []) as $lk)
                            <li><a href="{{ $lk['url'] ?? '#solutions' }}" class="transition hover:text-slate-950">{{ $lk['label'] ?? '' }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Corporate Office Column --}}
                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-slate-900">Corporate Office</h3>
                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                        <p class="leading-relaxed">{{ $contact['address_full'] ?? '' }}</p>
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Phone</div>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $primaryPhone) }}" class="block font-semibold text-slate-900 hover:text-amber-700">{{ $primaryPhone }}</a>
                            @if($salesPhone !== '')
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $salesPhone) }}" class="block text-xs text-slate-600 hover:text-amber-700">Solar Sales: {{ $salesPhone }}</a>
                            @endif
                        </div>
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Email</div>
                            <a href="mailto:{{ $contact['email'] ?? '' }}" class="block hover:text-slate-950">{{ $contact['email'] ?? '' }}</a>
                            @if(!empty($contact['secondary_email']))
                                <a href="mailto:{{ $contact['secondary_email'] }}" class="block text-xs text-slate-500 hover:text-slate-950">{{ $contact['secondary_email'] }}</a>
                            @endif
                        </div>
                        @if(!empty($contact['office_hours']))
                            <div class="text-xs text-slate-500">{{ $contact['office_hours'] }}</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bottom Copyright Bar --}}
            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row">
                <div>{{ $footer['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($brand['company_name'] ?? '') . ' All rights reserved.') }}</div>
                <div class="flex items-center gap-6">
                    <span>{{ $footer['vision_text'] ?? 'Partnership Before Projects • 2035 Vision' }}</span>
                    <a href="#hero" class="font-semibold text-slate-800 transition hover:text-amber-700">Back to top ↑</a>
                </div>
            </div>
        </div>
    </footer>

    <script type="module" src="{{ asset('webcontent-assets/solar-3d-showcase.js') }}"></script>
    @if(!empty($seo->custom_body_scripts))
        {!! $seo->custom_body_scripts !!}
    @endif
</body>
</html>
