@php
    $siteBrand       = trim((string) ($brand['company_name'] ?? 'SM Cloud IT')) ?: 'SM Cloud IT';
    $siteTagline     = trim((string) ($brand['tagline'] ?? 'Trusted Tech, Laptops, Gadgets & IT Solutions in Bangladesh'));
    $siteLogoUrl     = trim((string) ($brand['logo_url'] ?? ''));
    $themePrimary    = trim((string) ($brand['primary_color'] ?? '#72BF44')) ?: '#72BF44';
    $themePrimaryDk  = trim((string) ($brand['primary_dark'] ?? '#5EA632')) ?: '#5EA632';
    $themeHeaderBg   = trim((string) ($brand['header_bg'] ?? '#0B1F13')) ?: '#0B1F13';
    $themeFooterBg   = trim((string) ($brand['footer_bg'] ?? '#0B1F13')) ?: '#0B1F13';
    $themeAccent     = trim((string) ($brand['accent_color'] ?? '#FFD700')) ?: '#FFD700';
    $freeThreshold   = (float) ($brand['free_shipping_threshold'] ?? 50000);
    $showCookieBar   = !empty($brand['show_cookie_banner']);
    $quickCtaLabel   = trim((string) ($brand['quick_cta_label'] ?? 'All Deals')) ?: 'All Deals';
    $quickCtaUrl     = trim((string) ($brand['quick_cta_url'] ?? '/shop?sort=deals')) ?: '/shop?sort=deals';

    $siteHotline     = trim((string) ($contact['hotline'] ?? '01721-551970'));
    $siteEmail       = trim((string) ($contact['email'] ?? 'support@smcloudit.com'));
    $siteAddress     = trim((string) ($contact['address'] ?? 'Dhaka, Bangladesh'));
    $siteWhatsappRaw = trim((string) ($contact['whatsapp'] ?? '8801721551970'));
    $waDigits        = preg_replace('/[^0-9]/', '', $siteWhatsappRaw);
    if (strlen($waDigits) === 11 && str_starts_with($waDigits, '0')) {
        $waDigits = '88' . $waDigits;
    }
    $whatsappChatUrl = $waDigits !== '' ? ('https://wa.me/' . $waDigits) : route('store.track');

    $pageTitle       = trim($__env->yieldContent('title')) ?: ($seo->meta_title ?: ($siteBrand . ' | ' . $siteTagline));
    $pageDesc        = trim($__env->yieldContent('meta_description')) ?: ($seo->meta_description ?: $siteTagline);
    $canonicalUrl    = $seo->canonical_url ?: url()->current();
    $robotsMeta      = $seo->robots_meta ?: 'index, follow';

    $socials = (array) ($footer['social_links'] ?? []);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    @if(!empty($seo->meta_keywords))
        <meta name="keywords" content="{{ $seo->meta_keywords }}">
    @endif
    <meta name="robots" content="{{ $robotsMeta }}">
    <meta name="author" content="{{ $seo->author ?: $siteBrand }}">
    <meta name="theme-color" content="{{ $seo->theme_color ?: $themeHeaderBg }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Open Graph & Twitter SEO Meta --}}
    <meta property="og:type" content="{{ $seo->og_type ?: 'website' }}">
    <meta property="og:locale" content="{{ $seo->og_locale ?: 'en_US' }}">
    <meta property="og:site_name" content="{{ $siteBrand }}">
    <meta property="og:title" content="{{ trim($__env->yieldContent('og_title')) ?: ($seo->og_title ?: $pageTitle) }}">
    <meta property="og:description" content="{{ trim($__env->yieldContent('og_description')) ?: ($seo->og_description ?: $pageDesc) }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ trim($__env->yieldContent('og_image')) ?: $ogImageUrl }}">
    <meta name="twitter:card" content="{{ $seo->twitter_card ?: 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ trim($__env->yieldContent('og_title')) ?: ($seo->twitter_title ?: $pageTitle) }}">
    <meta name="twitter:description" content="{{ trim($__env->yieldContent('og_description')) ?: ($seo->twitter_description ?: $pageDesc) }}">
    <meta name="twitter:image" content="{{ trim($__env->yieldContent('og_image')) ?: $twitterImageUrl }}">
    @if(!empty($seo->twitter_site))
        <meta name="twitter:site" content="{{ $seo->twitter_site }}">
    @endif

    {{-- Search Console & Domain Verification --}}
    @if(!empty($seo->google_site_verification))
        <meta name="google-site-verification" content="{{ $seo->google_site_verification }}">
    @endif
    @if(!empty($seo->bing_site_verification))
        <meta name="msvalidate.01" content="{{ $seo->bing_site_verification }}">
    @endif
    @if(!empty($seo->facebook_domain_verification))
        <meta name="facebook-domain-verification" content="{{ $seo->facebook_domain_verification }}">
    @endif

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN + Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    {{-- Structured Data (Schema.org JSON-LD) --}}
    @if($seo->schema_enabled)
        @php
            $schemaData = [
                '@context'    => 'https://schema.org',
                '@type'       => $seo->schema_type ?: 'Store',
                'name'        => $siteBrand,
                'url'         => ($storeHomeUrl ?? url('/')),
                'description' => $pageDesc,
                'telephone'   => $siteHotline,
                'email'       => $siteEmail,
                'priceRange'  => $seo->schema_price_range ?: '$$',
                'address'     => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => $siteAddress,
                    'addressCountry'  => 'BD',
                ],
            ];
            if ($siteLogoUrl !== '') {
                $schemaData['logo'] = $siteLogoUrl;
            }
        @endphp
        <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
    @if(!empty($seo->schema_custom_json))
        <script type="application/ld+json">{!! $seo->schema_custom_json !!}</script>
    @endif

    {{-- Google Analytics 4 / Tag Manager / Meta Pixel --}}
    @if(!empty($seo->google_analytics_id))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ e($seo->google_analytics_id) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ e($seo->google_analytics_id) }}');
        </script>
    @endif
    @if(!empty($seo->google_tag_manager_id))
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ e($seo->google_tag_manager_id) }}');</script>
    @endif
    @if(!empty($seo->meta_pixel_id))
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ e($seo->meta_pixel_id) }}');fbq('track','PageView');</script>
    @endif
    @if(!empty($seo->custom_head_scripts))
        {!! $seo->custom_head_scripts !!}
    @endif

    {{-- Exact Ryans-Style SM Cloud IT Design System CSS --}}
    <style>
        :root {
            --smc-primary: {{ $themePrimary }};
            --smc-primary-dark: {{ $themePrimaryDk }};
            --smc-header-bg: {{ $themeHeaderBg }};
            --smc-footer-bg: {{ $themeFooterBg }};
            --smc-accent: {{ $themeAccent }};
        }
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; background: #F2F5F2; color: #1E293B; }

        /* Signature Ryans Section Heading Bar */
        .ryans-section-bar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            border-bottom: 2px solid var(--smc-header-bg);
            margin-bottom: 1rem;
        }
        .ryans-section-tag {
            display: inline-block;
            background: var(--smc-header-bg);
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            padding: 0.48rem 1.5rem 0.48rem 0.95rem;
            clip-path: polygon(0 0, calc(100% - 14px) 0, 100% 100%, 0 100%);
        }

        /* Theme Color Helpers */
        .smc-header { background-color: var(--smc-header-bg) !important; }
        .smc-footer { background-color: var(--smc-footer-bg) !important; }
        .smc-btn-primary { background-color: var(--smc-primary); color: #ffffff; }
        .smc-btn-primary:hover { background-color: var(--smc-primary-dark); }
        .smc-text-primary { color: var(--smc-primary); }
        .smc-border-primary { border-color: var(--smc-primary); }

        /* Continuous Brand Marquee */
        .smc-brand-marquee {
            overflow: hidden;
            position: relative;
            mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
        }
        .smc-brand-track {
            display: flex;
            width: max-content;
            gap: 0.75rem;
            animation: smc-marquee 30s linear infinite;
            will-change: transform;
        }
        .smc-brand-marquee:hover .smc-brand-track { animation-play-state: paused; }
        @keyframes smc-marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        @media print {
            header, footer, nav, .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
        }
    </style>

    <script>
        window.__INITIAL_CART__ = @json($cartData);
        window.__INITIAL_WISHLIST__ = @json($wishlistIds);
        window.__INITIAL_COMPARE__ = @json($compareIds);
        window.__FREE_SHIPPING_THRESHOLD__ = {{ (float) $freeThreshold }};
        window.__STORE_ROUTES__ = {
            cartAdd: @json(route('store.cart.add')),
            cartBase: @json(url('/shop/cart')),
            favToggle: @json(route('store.favorites.toggle')),
            cmpToggle: @json(route('store.compare.toggle')),
        };

        document.addEventListener('alpine:init', () => {
            const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            Alpine.store('shop', {
                mobileMenuOpen: false,
                mobileSearchOpen: false,
                cartOpen: false,
                busy: false,
                toast: '',
                toastTimer: null,
                cart: window.__INITIAL_CART__ || { count: 0, subtotal: 0, shipping: 0, total: 0, items: [] },
                wishlistIds: (window.__INITIAL_WISHLIST__ || []).map(Number),
                compareIds: (window.__INITIAL_COMPARE__ || []).map(Number),

                hasWishlist(id) { return this.wishlistIds.includes(Number(id)); },
                hasCompare(id) { return this.compareIds.includes(Number(id)); },

                openMenu() { this.cartOpen = false; this.mobileSearchOpen = false; this.mobileMenuOpen = true; },
                closeMenu() { this.mobileMenuOpen = false; },
                openCart() { this.mobileMenuOpen = false; this.mobileSearchOpen = false; this.cartOpen = true; },
                closeCart() { this.cartOpen = false; },
                toggleSearch() { this.mobileMenuOpen = false; this.cartOpen = false; this.mobileSearchOpen = !this.mobileSearchOpen; },

                showToast(msg) {
                    this.toast = msg;
                    clearTimeout(this.toastTimer);
                    this.toastTimer = setTimeout(() => { this.toast = ''; }, 2800);
                },
                formatTk(val) {
                    return 'Tk ' + Math.round(Number(val || 0)).toLocaleString('en-US');
                },

                async addToCart(productId, quantity = 1, variant = '') {
                    if (this.busy) return;
                    this.busy = true;
                    try {
                        const res = await fetch(window.__STORE_ROUTES__.cartAdd, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken(),
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ product_id: productId, quantity: Number(quantity) || 1, variant: variant || '' }),
                        });
                        const data = await res.json();
                        if (data.cart) this.cart = data.cart;
                        if (res.ok) {
                            this.openCart();
                            if (data.message) this.showToast(data.message);
                        } else if (data.message) {
                            this.showToast(data.message);
                        }
                    } catch (e) {}
                    finally { this.busy = false; }
                },

                async updateQty(productId, quantity) {
                    if (this.busy) return;
                    this.busy = true;
                    try {
                        const res = await fetch(`${window.__STORE_ROUTES__.cartBase}/${productId}`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken(),
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ quantity: Math.max(0, Number(quantity) || 0) }),
                        });
                        const data = await res.json();
                        if (data.cart) this.cart = data.cart;
                    } catch (e) {}
                    finally { this.busy = false; }
                },

                async removeItem(productId) {
                    if (this.busy) return;
                    this.busy = true;
                    try {
                        const res = await fetch(`${window.__STORE_ROUTES__.cartBase}/${productId}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken(),
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
                        const data = await res.json();
                        if (data.cart) this.cart = data.cart;
                    } catch (e) {}
                    finally { this.busy = false; }
                },

                async toggleWishlist(productId) {
                    try {
                        const res = await fetch(window.__STORE_ROUTES__.favToggle, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken(),
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ product_id: productId }),
                        });
                        const data = await res.json();
                        if (Array.isArray(data.ids)) this.wishlistIds = data.ids.map(Number);
                        if (data.message) this.showToast(data.message);
                    } catch (e) {}
                },

                async toggleCompare(productId) {
                    try {
                        const res = await fetch(window.__STORE_ROUTES__.cmpToggle, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken(),
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ product_id: productId }),
                        });
                        const data = await res.json();
                        if (Array.isArray(data.ids)) this.compareIds = data.ids.map(Number);
                        if (data.message) this.showToast(data.message);
                    } catch (e) {}
                },
            });
        });
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
</head>
<body class="bg-[#F2F5F2] text-neutral-900 antialiased min-h-screen flex flex-col pb-16 md:pb-0">
    @if(!empty($seo->google_tag_manager_id))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ e($seo->google_tag_manager_id) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- ===================================================================== --}}
    {{-- STICKY 3-TIER RYANS-STYLE NAVY TECH HEADER (SM CLOUD IT)              --}}
    {{-- ===================================================================== --}}
    <header class="smc-header sticky top-0 z-40 text-white shadow-md">
        {{-- Desktop Tier 1: Thin Utility Strip --}}
        <div class="hidden md:block border-b border-white/10">
            <div class="max-w-[1380px] mx-auto px-4 lg:px-5 h-8 flex items-center justify-between text-[11px] text-slate-200">
                <div class="flex items-center gap-4">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteHotline) }}" class="flex items-center gap-1.5 hover:text-white transition">
                        <span class="font-bold" style="color: var(--smc-primary);">&#9742;</span>
                        <span>Hotline: <strong class="text-white">{{ $siteHotline }}</strong></span>
                    </a>
                    <span class="hidden lg:inline text-white/25">|</span>
                    <span class="hidden lg:inline text-slate-300">{{ $siteEmail }}</span>
                    <span class="hidden xl:inline text-white/25">|</span>
                    <span class="hidden xl:inline text-slate-300">{{ $contact['working_hours'] ?? 'Sat – Thu • 10:00 AM – 8:30 PM' }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('store.track') }}" class="hover:text-[#FFD700] transition">Track Order</a>
                    <a href="{{ route('store.shop', ['sort' => 'deals']) }}" class="hover:text-[#FFD700] transition">Offers &amp; Deals</a>
                    <a href="{{ route('store.shop', ['sort' => 'latest']) }}" class="hover:text-[#FFD700] transition">New Arrivals</a>
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="font-semibold text-[#FFD700] hover:underline transition">
                        {{ auth()->check() ? 'Admin / POS Panel' : 'POS Login' }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Desktop Tier 2: Logo, Search Bar, Quick CTA & Action Icons --}}
        <div class="hidden md:block border-b border-white/10">
            <div class="max-w-[1380px] mx-auto px-4 lg:px-5 py-3 flex items-center gap-5">
                {{-- Brand Logo --}}
                <a href="{{ ($storeHomeUrl ?? route('home')) }}" class="shrink-0 flex items-center gap-2.5 group">
                    @if($siteLogoUrl !== '')
                        <img src="{{ $siteLogoUrl }}" alt="{{ $siteBrand }}" class="h-10 w-auto max-w-[190px] object-contain">
                    @else
                        <span class="w-9 h-9 rounded-lg flex items-center justify-center font-black text-base text-white shadow-inner" style="background: linear-gradient(135deg, #72BF44, #3E8E1E);">
                            SM
                        </span>
                        <span class="leading-tight">
                            <span class="block font-extrabold text-lg tracking-tight text-white group-hover:text-[#9FE070] transition">{{ $siteBrand }}</span>
                            <span class="block text-[9.5px] font-bold tracking-[0.18em] uppercase text-[#9FE070]">TECH &amp; IT STORE</span>
                        </span>
                    @endif
                </a>

                {{-- Centered Wide Search Bar --}}
                <form action="{{ route('store.shop') }}" method="GET" class="flex-1 max-w-2xl mx-auto">
                    <div class="flex h-10 rounded overflow-hidden bg-white shadow-sm">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Search laptops, desktops, monitors, accessories, model or SKU..."
                            class="flex-1 bg-white px-4 text-sm text-neutral-900 placeholder:text-neutral-500 focus:outline-none"
                        >
                        <button type="submit" aria-label="Search" class="px-5 smc-btn-primary font-semibold transition flex items-center justify-center cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Quick Action + Cart + Favorites + Compare + Account --}}
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ url($quickCtaUrl) }}" class="px-3.5 py-2 rounded border text-xs font-extrabold uppercase tracking-wide transition hover:bg-white/10" style="border-color: var(--smc-primary); color: var(--smc-accent);">
                        {{ $quickCtaLabel }}
                    </a>

                    <button type="button" @click="$store.shop.openCart()" title="Shopping Cart" class="relative p-1.5 text-slate-200 hover:text-white transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        </svg>
                        <span x-text="$store.shop.cart.count" class="absolute -top-0.5 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center">{{ $cartData['count'] }}</span>
                    </button>

                    <a href="{{ route('store.favorites') }}" title="Favorites" class="relative p-1.5 text-slate-200 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span x-show="$store.shop.wishlistIds.length > 0" x-text="$store.shop.wishlistIds.length" x-cloak class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[#DC3545] text-white text-[10px] font-bold flex items-center justify-center"></span>
                    </a>

                    <a href="{{ route('store.compare') }}" title="Compare Products" class="relative p-1.5 text-slate-200 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span x-show="$store.shop.compareIds.length > 0" x-text="$store.shop.compareIds.length" x-cloak class="absolute -top-0.5 -right-1 min-w-[17px] h-[17px] px-1 rounded-full text-white text-[10px] font-bold flex items-center justify-center" style="background-color: var(--smc-primary);"></span>
                    </a>

                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" title="{{ auth()->check() ? 'Dashboard' : 'Login' }}" class="p-1.5 text-slate-200 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Desktop Tier 3: Horizontal Category Mega-Menu (Live DB Categories -> SubCategories & Brands) --}}
        <nav class="hidden md:block bg-[#07170E] border-t border-white/10" aria-label="Categories">
            <div class="max-w-[1380px] mx-auto px-4 lg:px-5 flex items-center flex-wrap gap-0.5 text-[12.5px] font-semibold">
                <a href="{{ route('store.shop') }}" class="px-3 py-2.5 whitespace-nowrap hover:bg-white/10 transition {{ request()->routeIs('store.shop') && !request('category') ? 'text-[#FFD700]' : 'text-slate-100' }}">
                    All Products
                </a>
                @foreach($navCategories->take(11) as $navCat)
                    @php
                        $isCatActive = (int) request('category') === (int) $navCat->id;
                        $hasDrop = $navCat->store_subs->isNotEmpty() || $navCat->store_brands->isNotEmpty();
                    @endphp
                    <div class="relative group">
                        <a href="{{ route('store.shop', ['category' => $navCat->id]) }}" class="flex items-center gap-1 px-3 py-2.5 whitespace-nowrap hover:bg-white/10 transition {{ $isCatActive ? 'text-[#FFD700]' : 'text-slate-100' }}">
                            <span>{{ $navCat->name }}</span>
                            @if($hasDrop)
                                <svg class="w-3 h-3 opacity-70 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            @endif
                        </a>
                        @if($hasDrop)
                            <div class="hidden group-hover:block absolute left-0 top-full w-64 bg-white text-neutral-900 rounded-b-md shadow-2xl border border-neutral-200 py-2.5 z-50">
                                <a href="{{ route('store.shop', ['category' => $navCat->id]) }}" class="block px-4 py-1.5 text-xs font-extrabold border-b border-neutral-100 mb-1.5 hover:bg-emerald-50" style="color: var(--smc-primary);">
                                    View All {{ $navCat->name }} ({{ $navCat->store_count }})
                                </a>
                                @if($navCat->store_subs->isNotEmpty())
                                    <p class="px-4 pt-1 pb-0.5 text-[10px] font-extrabold uppercase tracking-wider text-neutral-400">Subcategories</p>
                                    @foreach($navCat->store_subs->take(8) as $sub)
                                        <a href="{{ route('store.shop', ['category' => $navCat->id, 'subcategory' => $sub->id]) }}" class="block px-4 py-1.5 text-xs font-medium text-neutral-700 hover:bg-emerald-50 hover:text-[#72BF44] transition">
                                            {{ $sub->name }}
                                        </a>
                                    @endforeach
                                @endif
                                @if($navCat->store_brands->isNotEmpty())
                                    <p class="px-4 pt-2 pb-0.5 text-[10px] font-extrabold uppercase tracking-wider text-neutral-400">Shop by Brand</p>
                                    <div class="px-3 py-1 flex flex-wrap gap-1.5">
                                        @foreach($navCat->store_brands->take(8) as $br)
                                            <a href="{{ route('store.shop', ['category' => $navCat->id, 'brand' => $br->id]) }}" class="px-2 py-0.5 rounded bg-neutral-100 hover:bg-[#72BF44] hover:text-white text-[11px] font-semibold text-neutral-700 transition">
                                                {{ $br->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </nav>

        {{-- Mobile Top Bar --}}
        <div class="md:hidden">
            <div class="px-3 h-14 flex items-center justify-between gap-2">
                <button type="button" @click="$store.shop.openMenu()" aria-label="Menu" class="p-2 text-white cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ ($storeHomeUrl ?? route('home')) }}" class="flex items-center gap-2 min-w-0">
                    @if($siteLogoUrl !== '')
                        <img src="{{ $siteLogoUrl }}" alt="{{ $siteBrand }}" class="h-8 w-auto max-w-[140px] object-contain">
                    @else
                        <span class="font-extrabold text-base tracking-tight text-white truncate">{{ $siteBrand }}</span>
                    @endif
                </a>
                <div class="flex items-center gap-1">
                    <button type="button" @click="$store.shop.toggleSearch()" aria-label="Search" class="p-2 text-white cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    <button type="button" @click="$store.shop.openCart()" aria-label="Cart" class="relative p-2 text-white cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9"/></svg>
                        <span x-text="$store.shop.cart.count" class="absolute top-0.5 right-0.5 min-w-[16px] h-[16px] px-1 rounded-full bg-[#DC3545] text-white text-[9px] font-bold flex items-center justify-center">{{ $cartData['count'] }}</span>
                    </button>
                </div>
            </div>
            <div x-show="$store.shop.mobileSearchOpen" x-cloak class="px-3 pb-3 border-t border-white/10 pt-2">
                <form action="{{ route('store.shop') }}" method="GET" class="flex h-9 rounded overflow-hidden bg-white">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products, models, SKU..." class="flex-1 px-3 text-xs text-neutral-900 focus:outline-none">
                    <button type="submit" class="px-4 smc-btn-primary text-xs font-bold cursor-pointer">Search</button>
                </form>
            </div>
        </div>
    </header>

    {{-- ===================================================================== --}}
    {{-- MOBILE OFF-CANVAS CATEGORY DRAWER                                     --}}
    {{-- ===================================================================== --}}
    <div x-show="$store.shop.mobileMenuOpen" x-cloak @keydown.escape.window="$store.shop.closeMenu()" class="fixed inset-0 z-50 md:hidden flex">
        <div @click="$store.shop.closeMenu()" class="fixed inset-0 bg-black/60 backdrop-blur-[1px]"></div>
        <div class="relative w-[285px] max-w-[82vw] h-full smc-header text-white flex flex-col shadow-2xl overflow-y-auto">
            <div class="flex items-center justify-between px-4 py-3.5 border-b border-white/15">
                <span class="font-extrabold text-sm tracking-wide">{{ $siteBrand }}</span>
                <button type="button" @click="$store.shop.closeMenu()" class="p-1 text-slate-300 hover:text-white cursor-pointer">&times;</button>
            </div>
            <ul class="divide-y divide-white/10 text-sm">
                <li>
                    <a href="{{ route('store.shop') }}" class="flex items-center justify-between px-4 py-3 font-semibold hover:bg-white/5">
                        <span>All Products</span><span class="text-xs text-[#9FE070]">&rarr;</span>
                    </a>
                </li>
                @foreach($navCategories as $mCat)
                    <li x-data="{ open: false }">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('store.shop', ['category' => $mCat->id]) }}" class="flex-1 px-4 py-3 font-semibold text-white">
                                {{ $mCat->name }} <span class="text-[11px] text-[#9FE070]">({{ $mCat->store_count }})</span>
                            </a>
                            @if($mCat->store_subs->isNotEmpty() || $mCat->store_brands->isNotEmpty())
                                <button type="button" @click="open = !open" class="px-4 py-3 text-[#9FE070] font-bold cursor-pointer" x-text="open ? '−' : '+'"></button>
                            @endif
                        </div>
                        <div x-show="open" x-cloak class="bg-[#05110A] px-5 py-2 space-y-1.5 text-xs">
                            @foreach($mCat->store_subs as $mSub)
                                <a href="{{ route('store.shop', ['category' => $mCat->id, 'subcategory' => $mSub->id]) }}" class="block py-1 text-emerald-200">{{ $mSub->name }}</a>
                            @endforeach
                            @foreach($mCat->store_brands as $mBr)
                                <a href="{{ route('store.shop', ['category' => $mCat->id, 'brand' => $mBr->id]) }}" class="block py-1 text-slate-300">{{ $mBr->name }}</a>
                            @endforeach
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="mt-auto border-t border-white/15 p-4 space-y-2 text-xs">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('store.track') }}" class="py-2 text-center rounded bg-white/10 font-semibold">Track Order</a>
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="py-2 text-center rounded smc-btn-primary font-semibold">{{ auth()->check() ? 'Dashboard' : 'POS Login' }}</a>
                </div>
                <p class="text-center text-[11px] text-slate-300 pt-1">Hotline: <strong class="text-white">{{ $siteHotline }}</strong></p>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- SLIDE-OVER ALPINE SHOPPING CART DRAWER                                --}}
    {{-- ===================================================================== --}}
    <div x-show="$store.shop.cartOpen" x-cloak @keydown.escape.window="$store.shop.closeCart()" class="fixed inset-0 z-50 flex justify-end">
        <div @click="$store.shop.closeCart()" class="fixed inset-0 bg-black/60 backdrop-blur-[1px]"></div>
        <div class="relative w-full max-w-md h-full bg-white text-neutral-900 flex flex-col shadow-2xl">
            <div class="px-4 py-3.5 flex items-center justify-between text-white smc-header">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#FFD700]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9"/></svg>
                    <h2 class="font-bold text-sm uppercase tracking-wide">Your Cart (<span x-text="$store.shop.cart.count">0</span>)</h2>
                </div>
                <button type="button" @click="$store.shop.closeCart()" class="p-1 text-slate-300 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
            </div>

            <div x-show="$store.shop.cart.count > 0 && window.__FREE_SHIPPING_THRESHOLD__ > 0" class="bg-emerald-50 border-b border-emerald-100 px-4 py-2 text-[11px] text-neutral-700">
                <template x-if="$store.shop.cart.subtotal >= window.__FREE_SHIPPING_THRESHOLD__">
                    <p class="font-semibold text-emerald-700">&#10003; You unlocked FREE Express Delivery in Dhaka!</p>
                </template>
                <template x-if="$store.shop.cart.subtotal < window.__FREE_SHIPPING_THRESHOLD__">
                    <p>Add <strong class="text-neutral-900" x-text="$store.shop.formatTk(window.__FREE_SHIPPING_THRESHOLD__ - $store.shop.cart.subtotal)"></strong> more for <strong style="color: var(--smc-primary);">Free Dhaka Delivery</strong></p>
                </template>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-3">
                <template x-if="$store.shop.cart.items.length === 0">
                    <div class="h-full flex flex-col items-center justify-center text-center py-12">
                        <div class="w-16 h-16 rounded-full bg-neutral-100 text-neutral-400 flex items-center justify-center mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9"/></svg>
                        </div>
                        <p class="font-bold text-neutral-900 text-sm">Your shopping cart is empty</p>
                        <p class="text-xs text-neutral-500 mt-1">Browse genuine laptops, hardware &amp; accessories.</p>
                        <a href="{{ route('store.shop') }}" @click="$store.shop.closeCart()" class="mt-4 px-5 py-2 rounded smc-btn-primary text-xs font-bold transition">Shop Now</a>
                    </div>
                </template>

                <template x-for="item in $store.shop.cart.items" :key="item.id">
                    <div class="flex gap-3 p-3 rounded border border-neutral-200 bg-white">
                        <a :href="item.url" class="w-16 h-16 rounded border border-neutral-100 bg-neutral-50 flex items-center justify-center shrink-0 overflow-hidden p-1">
                            <template x-if="item.thumbnail"><img :src="item.thumbnail" :alt="item.name" class="w-full h-full object-contain"></template>
                            <template x-if="!item.thumbnail"><span class="text-[10px] font-bold text-neutral-400">TECH</span></template>
                        </a>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <a :href="item.url" class="text-xs font-bold text-neutral-900 hover:text-[#72BF44] line-clamp-2 leading-snug" x-text="item.name"></a>
                                <button type="button" @click="$store.shop.removeItem(item.id)" :disabled="$store.shop.busy" class="text-neutral-400 hover:text-[#DC3545] font-bold text-base leading-none cursor-pointer px-1">&times;</button>
                            </div>
                            <p class="text-[11px] text-neutral-500 mt-0.5" x-text="item.sku + (item.variant ? ' • ' + item.variant : '')"></p>
                            <div class="mt-2 flex items-center justify-between gap-2">
                                <div class="inline-flex items-center h-7 rounded border border-neutral-300 overflow-hidden">
                                    <button type="button" @click="$store.shop.updateQty(item.id, item.quantity - 1)" :disabled="$store.shop.busy" class="w-7 h-full bg-neutral-50 hover:bg-neutral-200 text-xs font-bold cursor-pointer">&minus;</button>
                                    <span class="w-8 text-center text-xs font-bold" x-text="item.quantity"></span>
                                    <button type="button" @click="$store.shop.updateQty(item.id, item.quantity + 1)" :disabled="$store.shop.busy" class="w-7 h-full bg-neutral-50 hover:bg-neutral-200 text-xs font-bold cursor-pointer">+</button>
                                </div>
                                <span class="text-xs font-extrabold text-neutral-950" x-text="$store.shop.formatTk(item.line_total)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="$store.shop.cart.items.length > 0" class="border-t border-neutral-200 bg-[#F9FAFB] p-4 space-y-3">
                <dl class="space-y-1.5 text-xs">
                    <div class="flex justify-between"><dt class="text-neutral-600">Subtotal</dt><dd class="font-bold text-neutral-900" x-text="$store.shop.formatTk($store.shop.cart.subtotal)"></dd></div>
                    <div class="flex justify-between"><dt class="text-neutral-600">Est. Shipping (Dhaka)</dt><dd class="font-bold text-emerald-700" x-text="$store.shop.cart.shipping === 0 ? 'Free' : $store.shop.formatTk($store.shop.cart.shipping)"></dd></div>
                    <div class="flex justify-between text-sm pt-2 border-t border-neutral-200"><dt class="font-extrabold text-neutral-950">Total</dt><dd class="font-extrabold text-neutral-950" x-text="$store.shop.formatTk($store.shop.cart.total)"></dd></div>
                </dl>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('store.cart') }}" class="h-10 rounded border border-neutral-300 bg-white hover:bg-neutral-100 text-neutral-800 text-xs font-bold flex items-center justify-center transition">View Cart</a>
                    <a href="{{ route('store.checkout') }}" class="h-10 rounded smc-btn-primary text-xs font-bold flex items-center justify-center transition">Checkout &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Live Alpine Toast --}}
    <div x-show="$store.shop.toast" x-cloak x-transition class="fixed top-20 right-4 z-50 max-w-xs rounded bg-[#0B1F13] border border-[#72BF44] text-white px-4 py-2.5 text-xs font-semibold shadow-2xl flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-[#FFD700] shrink-0"></span>
        <span x-text="$store.shop.toast"></span>
    </div>

    @if(session('success'))
        <div class="no-print max-w-[1380px] mx-auto w-full px-3 sm:px-5 mt-3">
            <div class="rounded bg-emerald-50 border border-emerald-500 px-4 py-2.5 text-sm text-neutral-900 flex items-center justify-between gap-4">
                <span>&#10003; {{ session('success') }}</span>
                <a href="{{ route('store.cart') }}" class="font-semibold text-emerald-700 underline whitespace-nowrap">View Cart</a>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="no-print max-w-[1380px] mx-auto w-full px-3 sm:px-5 mt-3">
            <div class="rounded bg-red-50 border border-[#DC3545] px-4 py-2.5 text-sm text-red-800">{{ session('error') }}</div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ===================================================================== --}}
    {{-- RYANS-STYLE 4-COLUMN DARK NAVY FOOTER + PAYMENT LOGOS                 --}}
    {{-- ===================================================================== --}}
    <footer class="smc-footer text-slate-300 mt-14 border-t border-white/10">
        <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ ($storeHomeUrl ?? route('home')) }}" class="inline-flex items-center gap-2.5">
                    @if($siteLogoUrl !== '')
                        <img src="{{ $siteLogoUrl }}" alt="{{ $siteBrand }}" class="h-10 w-auto max-w-[180px] object-contain">
                    @else
                        <span class="w-9 h-9 rounded-lg flex items-center justify-center font-black text-base text-white" style="background: linear-gradient(135deg, #72BF44, #3E8E1E);">{{ strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $siteBrand) ?: 'SM', 0, 2)) }}</span>
                        <span class="font-extrabold text-xl text-white tracking-tight">{{ $siteBrand }}</span>
                    @endif
                </a>
                <p class="text-xs leading-relaxed text-slate-300">
                    {{ $footer['summary'] ?? $siteTagline }}
                </p>

                {{-- Track Order Quick Form --}}
                <form action="{{ route('store.track') }}" method="GET" class="pt-1">
                    <div class="flex h-9 rounded overflow-hidden max-w-sm">
                        <input type="text" name="order_number" placeholder="Order Ref (SMC-...) or Phone Number" class="flex-1 bg-white px-3 text-xs text-neutral-900 placeholder:text-neutral-500 focus:outline-none">
                        <button type="submit" class="px-4 smc-btn-primary text-xs font-bold transition cursor-pointer">Track</button>
                    </div>
                </form>

                {{-- Social Pills --}}
                <div class="flex flex-wrap items-center gap-2">
                    @if(!empty($socials['facebook']))
                        <a href="{{ $socials['facebook'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-[#1877F2] text-white text-[11px] font-bold hover:opacity-90">Facebook</a>
                    @endif
                    @if(!empty($socials['youtube']))
                        <a href="{{ $socials['youtube'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-[#FF0000] text-white text-[11px] font-bold hover:opacity-90">YouTube</a>
                    @endif
                    @if(!empty($socials['instagram']))
                        <a href="{{ $socials['instagram'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-[#E1306C] text-white text-[11px] font-bold hover:opacity-90">Instagram</a>
                    @endif
                    @if(!empty($socials['linkedin']))
                        <a href="{{ $socials['linkedin'] }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-[#0A66C2] text-white text-[11px] font-bold hover:opacity-90">LinkedIn</a>
                    @endif
                    <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded bg-[#25D366] text-white text-[11px] font-bold hover:opacity-90">WhatsApp</a>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-white text-sm font-bold mb-3">{{ $footer['col1_title'] ?? 'Shop Categories' }}</h3>
                <ul class="space-y-2 text-xs">
                    @foreach(($footer['col1_links'] ?? []) as $lk)
                        <li><a href="{{ url($lk['url'] ?? '/shop') }}" class="hover:text-[#FFD700] transition">{{ $lk['label'] ?? '' }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-white text-sm font-bold mb-3">{{ $footer['col2_title'] ?? 'Customer Care' }}</h3>
                <ul class="space-y-2 text-xs">
                    @foreach(($footer['col2_links'] ?? []) as $lk)
                        <li><a href="{{ url($lk['url'] ?? '/shop/track-order') }}" class="hover:text-[#FFD700] transition">{{ $lk['label'] ?? '' }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-white text-sm font-bold mb-3">Contact {{ $siteBrand }}</h3>
                <ul class="space-y-2.5 text-xs leading-relaxed">
                    <li class="flex items-start gap-2"><span style="color: var(--smc-primary);">&#9679;</span><span>{{ $siteAddress }}</span></li>
                    <li class="flex items-center gap-2"><span style="color: var(--smc-primary);">&#9742;</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteHotline) }}" class="text-white font-semibold hover:text-[#FFD700]">Hotline: {{ $siteHotline }}</a></li>
                    <li class="flex items-center gap-2"><span class="text-[#25D366]">&#9993;</span><span>WhatsApp: {{ $siteWhatsappRaw }}</span></li>
                    <li class="flex items-center gap-2"><span style="color: var(--smc-primary);">&#64;</span><span>{{ $siteEmail }}</span></li>
                </ul>
            </div>
        </div>

        {{-- Bottom Payment Methods & Copyright --}}
        <div class="border-t border-white/10">
            <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-4 flex flex-col lg:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs">
                    <span class="text-slate-200 font-semibold mr-1">Pay With:</span>
                    @foreach([
                        ['file' => 'bkash.svg', 'name' => 'bKash'],
                        ['file' => 'nagad.svg', 'name' => 'Nagad'],
                        ['file' => 'rocket.svg', 'name' => 'Rocket'],
                        ['file' => 'upay.svg', 'name' => 'Upay'],
                        ['file' => 'visa.svg', 'name' => 'Visa'],
                        ['file' => 'mastercard.svg', 'name' => 'Mastercard'],
                        ['file' => 'amex.svg', 'name' => 'American Express'],
                        ['file' => 'banglaqr.svg', 'name' => 'Bangla QR'],
                    ] as $gw)
                        <span title="{{ $gw['name'] }}" class="h-8 min-w-[54px] px-2.5 rounded bg-white inline-flex items-center justify-center">
                            <img src="{{ asset('images/techstore/payments/' . $gw['file']) }}" alt="{{ $gw['name'] }}" class="h-5 max-w-[52px] w-auto object-contain">
                        </span>
                    @endforeach
                </div>
                <p class="text-xs text-slate-400 text-center lg:text-right">
                    {{ $footer['copyright_text'] ?? ('© ' . date('Y') . ' ' . $siteBrand . '. All rights reserved.') }}
                </p>
            </div>
        </div>
    </footer>

    {{-- Mobile Bottom Navigation Bar (Ryans Style) --}}
    <nav aria-label="Mobile navigation" class="md:hidden fixed bottom-0 inset-x-0 z-40 smc-header border-t border-white/15 text-white grid grid-cols-5 h-14 text-[10px] font-medium">
        <a href="{{ ($storeHomeUrl ?? route('home')) }}" class="flex flex-col items-center justify-center gap-0.5 {{ (request()->routeIs('home') || request()->routeIs('merchant.store')) ? 'text-[#FFD700]' : 'text-slate-200' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
            <span>Home</span>
        </a>
        <a href="{{ route('store.shop', ['sort' => 'deals']) }}" class="flex flex-col items-center justify-center gap-0.5 text-slate-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
            <span>Offers</span>
        </a>
        <button type="button" @click="$store.shop.openCart()" class="relative flex flex-col items-center justify-center gap-0.5 text-slate-200 cursor-pointer">
            <span class="relative">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9"/></svg>
                <span x-text="$store.shop.cart.count" class="absolute -top-1.5 -right-2.5 min-w-[15px] h-[15px] px-1 rounded-full bg-[#DC3545] text-white text-[9px] font-bold flex items-center justify-center">{{ $cartData['count'] }}</span>
            </span>
            <span>Cart</span>
        </button>
        <a href="{{ route('store.track') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('store.track') ? 'text-[#FFD700]' : 'text-slate-200' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            <span>Track</span>
        </a>
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="flex flex-col items-center justify-center gap-0.5 text-slate-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>{{ auth()->check() ? 'Admin' : 'Login' }}</span>
        </a>
    </nav>

    {{-- Floating WhatsApp Chat Button --}}
    <a href="{{ $whatsappChatUrl }}" target="_blank" rel="noopener" title="Chat on WhatsApp" aria-label="WhatsApp" class="no-print fixed bottom-16 md:bottom-5 right-4 z-30 w-11 h-11 md:w-12 md:h-12 rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-lg flex items-center justify-center transition">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.264 8.264 0 01-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.183 8.183 0 012.41 5.83c.02 4.54-3.68 8.23-8.22 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/></svg>
    </a>

    @if($showCookieBar)
        <div
            x-data="{ show: false, init() { try { this.show = !localStorage.getItem('smc_cookie_ok'); } catch (e) {} }, ok() { try { localStorage.setItem('smc_cookie_ok', '1'); } catch (e) {} this.show = false; } }"
            x-show="show" x-cloak x-transition
            class="no-print fixed bottom-16 md:bottom-4 inset-x-3 z-40 flex justify-center pointer-events-none"
        >
            <div class="pointer-events-auto w-full max-w-2xl rounded-lg bg-[#0B1F13] border border-white/20 text-white px-4 py-3 shadow-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                <p class="text-slate-200">We use cookies to preserve your shopping cart, favorites, and comparison list for a fast tech shopping experience.</p>
                <button type="button" @click="ok()" class="px-4 py-1.5 rounded bg-white text-[#0B1F13] font-bold hover:bg-emerald-100 cursor-pointer shrink-0">Accept</button>
            </div>
        </div>
    @endif

    @if(!empty($seo->custom_body_scripts))
        {!! $seo->custom_body_scripts !!}
    @endif
    @stack('scripts')
</body>
</html>
