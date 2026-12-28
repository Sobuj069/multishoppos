@extends('website.layouts.tech')

@section('content')
    @php
        $siteBrand   = $brand['company_name'] ?? 'SM Cloud IT';
        $uspItems    = (array) ($solutions['usp_items'] ?? []);
        $catGradients = [
            'linear-gradient(135deg, #0B1F13 0%, #5EA632 100%)',
            'linear-gradient(135deg, #14532D 0%, #72BF44 100%)',
            'linear-gradient(135deg, #064E3B 0%, #16A34A 100%)',
            'linear-gradient(135deg, #1A2E05 0%, #65A30D 100%)',
            'linear-gradient(135deg, #052E16 0%, #22C55E 100%)',
            'linear-gradient(135deg, #111827 0%, #15803D 100%)',
        ];
    @endphp

    {{-- ===================================================================== --}}
    {{-- 1. HERO BANNER CAROUSEL (8 COL) + 2 STACKED PROMO CARDS (4 COL)       --}}
    {{-- ===================================================================== --}}
    @if(!empty($hero['enabled']) && !empty($heroSlides))
    <section class="max-w-[1380px] mx-auto px-3 sm:px-5 pt-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
            {{-- Main Hero Slider --}}
            <div
                class="lg:col-span-8 relative rounded-md overflow-hidden bg-[#0B1F13] h-[250px] sm:h-[340px] lg:h-[385px] shadow-sm"
                x-data="{
                    active: 0,
                    total: {{ count($heroSlides) }},
                    timer: null,
                    init() {
                        if (this.total > 1) {
                            this.timer = setInterval(() => { this.active = (this.active + 1) % this.total; }, 5200);
                        }
                    },
                    prev() { this.active = (this.active - 1 + this.total) % this.total; },
                    next() { this.active = (this.active + 1) % this.total; }
                }"
            >
                @foreach($heroSlides as $idx => $slide)
                    <div
                        x-show="active === {{ $idx }}"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 scale-[1.01]"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="absolute inset-0"
                    >
                        <img src="{{ $slide['image_url'] }}" alt="{{ $slide['title'] ?? $siteBrand }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-[#05140B]/92 via-[#0B1F13]/70 to-transparent"></div>
                        <div class="absolute inset-0 p-5 sm:p-8 lg:p-10 flex flex-col justify-center max-w-xl">
                            @if(!empty($slide['badge']))
                                <span class="inline-flex w-fit px-2.5 py-1 rounded text-[10px] font-extrabold uppercase tracking-widest bg-[#72BF44] text-white mb-2.5">
                                    {{ $slide['badge'] }}
                                </span>
                            @endif
                            <h1 class="text-xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-tight tracking-tight">
                                {{ $slide['title'] ?? $siteBrand }}
                            </h1>
                            @if(!empty($slide['subtitle']))
                                <p class="mt-2.5 text-xs sm:text-sm text-slate-200 leading-relaxed max-w-md hidden sm:block">
                                    {{ $slide['subtitle'] }}
                                </p>
                            @endif
                            <div class="mt-4 sm:mt-6 flex items-center gap-3">
                                <a href="{{ url($slide['cta_url'] ?? '/shop') }}" class="px-5 py-2.5 rounded smc-btn-primary text-xs sm:text-sm font-bold shadow-lg transition inline-flex items-center gap-1.5">
                                    <span>{{ $slide['cta_label'] ?? 'Shop Now' }}</span>
                                    <span>&rarr;</span>
                                </a>
                                <a href="{{ route('store.shop', ['sort' => 'deals']) }}" class="px-4 py-2.5 rounded bg-white/15 hover:bg-white/25 backdrop-blur-xs text-white text-xs sm:text-sm font-bold border border-white/25 transition hidden sm:inline-flex">
                                    Best Deals
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if(count($heroSlides) > 1)
                    <button type="button" @click="prev()" aria-label="Previous" class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-[#72BF44] text-white flex items-center justify-center transition cursor-pointer">&lsaquo;</button>
                    <button type="button" @click="next()" aria-label="Next" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-[#72BF44] text-white flex items-center justify-center transition cursor-pointer">&rsaquo;</button>
                    <div class="absolute bottom-3.5 left-1/2 -translate-x-1/2 flex items-center gap-1.5">
                        @foreach($heroSlides as $idx => $s)
                            <button type="button" @click="active = {{ $idx }}" :class="active === {{ $idx }} ? 'w-7 bg-[#FFD700]' : 'w-2.5 bg-white/50'" class="h-1.5 rounded-full transition-all cursor-pointer"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right 2 Stacked Promo Cards --}}
            <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3">
                @foreach(array_slice($promoCards, 0, 2) as $pc)
                    <a href="{{ url($pc['url'] ?? '/shop') }}" class="group relative rounded-md overflow-hidden bg-[#0B1F13] h-[140px] sm:h-[186px] block shadow-sm">
                        <img src="{{ $pc['image_url'] }}" alt="{{ $pc['title'] ?? 'Promo' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#05140B]/92 via-[#0B1F13]/55 to-transparent"></div>
                        <div class="absolute inset-0 p-4 flex flex-col justify-end">
                            @if(!empty($pc['eyebrow']))
                                <span class="text-[10px] font-extrabold uppercase tracking-widest" style="color: {{ $pc['accent'] ?? '#FFD700' }};">
                                    {{ $pc['eyebrow'] }}
                                </span>
                            @endif
                            <h2 class="text-sm sm:text-lg font-extrabold text-white leading-snug mt-0.5">
                                {{ $pc['title'] ?? 'Special Offer' }}
                            </h2>
                            <span class="mt-1.5 text-xs font-bold text-[#9FE070] group-hover:text-white transition">
                                {{ $pc['cta'] ?? 'Shop Now ›' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 2. 4-COLUMN USP TRUST STRIP                                           --}}
    {{-- ===================================================================== --}}
    @if(!empty($solutions['enabled']) && !empty($uspItems))
    <section class="max-w-[1380px] mx-auto px-3 sm:px-5 mt-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach(array_slice($uspItems, 0, 4) as $usp)
                <div class="bg-white rounded border border-neutral-200 px-3.5 py-3 flex items-center gap-3 shadow-2xs">
                    <div class="w-10 h-10 rounded-lg bg-[#0B1F13] text-[#72BF44] flex items-center justify-center shrink-0">
                        @switch($usp['icon'] ?? 'shield')
                            @case('truck')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                @break
                            @case('card')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                @break
                            @case('headset')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                @break
                            @default
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @endswitch
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-[13px] font-extrabold text-neutral-900 truncate">{{ $usp['title'] ?? '' }}</h3>
                        <p class="text-[11px] text-neutral-500 line-clamp-2 leading-tight mt-0.5">{{ $usp['description'] ?? '' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 3. TOP CATEGORIES (LIVE DATABASE CATEGORIES + PRODUCT COUNTS)         --}}
    {{-- ===================================================================== --}}
    @if(!empty($productsCfg['show_top_categories']) && $topCategories->isNotEmpty())
    <section class="max-w-[1380px] mx-auto px-3 sm:px-5 mt-8">
        <div class="ryans-section-bar">
            <h2 class="ryans-section-tag">{{ $productsCfg['top_categories_title'] ?? 'Top Categories' }}</h2>
            <a href="{{ route('store.shop') }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">View All Categories &rsaquo;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($topCategories as $idx => $cat)
                <a href="{{ route('store.shop', ['category' => $cat->id]) }}" class="group rounded-md overflow-hidden p-4 text-white relative min-h-[115px] flex flex-col justify-between shadow-sm hover:-translate-y-0.5 transition" style="background: {{ $catGradients[$idx % count($catGradients)] }};">
                    <div class="flex items-start justify-between gap-2">
                        <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-bold">{{ $cat->store_count }} items</span>
                        @if($cat->store_thumb)
                            <div class="w-12 h-12 rounded bg-white p-1 shrink-0 shadow-sm overflow-hidden">
                                <img src="{{ $cat->store_thumb }}" alt="{{ $cat->name }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform">
                            </div>
                        @endif
                    </div>
                    <div class="mt-2">
                        <h3 class="text-sm font-extrabold leading-tight line-clamp-1">{{ $cat->name }}</h3>
                        <span class="text-[11px] text-white/80 group-hover:text-[#FFD700] transition">Shop now &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 4. FEATURED PRODUCTS (LIVE SAAS / POS DATABASE PRODUCTS)              --}}
    {{-- ===================================================================== --}}
    @if(!empty($productsCfg['show_featured_row']))
    <section class="max-w-[1380px] mx-auto px-3 sm:px-5 mt-8">
        <div class="ryans-section-bar">
            <h2 class="ryans-section-tag">{{ $productsCfg['featured_title'] ?? 'Featured Tech Products' }}</h2>
            <a href="{{ route('store.shop') }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">See all &rsaquo;</a>
        </div>
        @if($featuredProducts->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach($featuredProducts as $product)
                    @include('website.partials.product-card', ['product' => $product, 'variant' => 'home'])
                @endforeach
            </div>
        @else
            <div class="bg-white rounded border border-neutral-200 p-10 text-center">
                <p class="text-sm font-bold text-neutral-700">No active inventory products found yet.</p>
                <p class="text-xs text-neutral-500 mt-1">Add products in your POS Inventory &mdash; they appear here automatically in real time!</p>
            </div>
        @endif
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 5. BEST DEALS & OFFERS                                                --}}
    {{-- ===================================================================== --}}
    @if(!empty($productsCfg['show_best_deals']) && $dealProducts->isNotEmpty())
    <section class="max-w-[1380px] mx-auto px-3 sm:px-5 mt-8">
        <div class="ryans-section-bar">
            <h2 class="ryans-section-tag">{{ $productsCfg['best_deals_title'] ?? 'Best Deals & Offers' }}</h2>
            <a href="{{ route('store.shop', ['sort' => 'deals']) }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">All Deals &rsaquo;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($dealProducts as $product)
                @include('website.partials.product-card', ['product' => $product, 'variant' => 'home'])
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 6. NEW ARRIVALS                                                       --}}
    {{-- ===================================================================== --}}
    @if(!empty($productsCfg['show_new_arrivals']) && $newArrivals->isNotEmpty())
    <section class="max-w-[1380px] mx-auto px-3 sm:px-5 mt-8">
        <div class="ryans-section-bar">
            <h2 class="ryans-section-tag">{{ $productsCfg['new_arrivals_title'] ?? 'New Arrivals' }}</h2>
            <a href="{{ route('store.shop', ['sort' => 'latest']) }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">Explore Latest &rsaquo;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($newArrivals as $product)
                @include('website.partials.product-card', ['product' => $product, 'variant' => 'home'])
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 7. CONTINUOUS BRAND MARQUEE                                           --}}
    {{-- ===================================================================== --}}
    @if(!empty($partners['enabled']) && !empty($brandItems))
    <section class="max-w-[1380px] mx-auto px-3 sm:px-5 mt-9">
        <div class="ryans-section-bar">
            <h2 class="ryans-section-tag">{{ $partners['title'] ?? 'Top Tech Brands' }}</h2>
            <a href="{{ route('store.shop') }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">Shop All Brands &rsaquo;</a>
        </div>
        <div class="bg-white rounded border border-neutral-200 py-4 px-3 smc-brand-marquee">
            <div class="smc-brand-track">
                @foreach(array_merge($brandItems, $brandItems) as $br)
                    <a href="{{ $br['url'] }}" class="h-14 min-w-[140px] px-5 rounded border border-neutral-100 bg-neutral-50 hover:border-[#72BF44] hover:bg-white flex items-center justify-center transition shrink-0">
                        @if(!empty($br['logo']))
                            <img src="{{ $br['logo'] }}" alt="{{ $br['name'] }}" class="h-7 max-w-[105px] object-contain">
                        @else
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F13]">{{ $br['name'] }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ===================================================================== --}}
    {{-- 8. SEO INTRO + SHOWROOMS & BRANCH PICKUP                              --}}
    {{-- ===================================================================== --}}
    @if(!empty($leadership['enabled']))
    <section id="showrooms" class="max-w-[1380px] mx-auto px-3 sm:px-5 mt-9">
        <div class="bg-white rounded-md border border-neutral-200 p-5 sm:p-7">
            <h2 class="text-lg sm:text-xl font-extrabold text-[#0B1F13]">
                {{ $leadership['seo_heading'] ?? ($siteBrand . ' — Leading Tech & IT Store in Bangladesh') }}
            </h2>
            <p class="mt-2 text-xs sm:text-sm text-neutral-600 leading-relaxed">
                {{ $leadership['seo_body'] ?? '' }}
            </p>

            @if(!empty($showrooms))
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($showrooms as $sr)
                        <div class="rounded border border-neutral-200 bg-[#F8FAFC] p-4 hover:border-[#72BF44] transition">
                            <h3 class="text-sm font-extrabold text-[#0B1F13]">{{ $sr['name'] ?? 'Outlet' }}</h3>
                            @if(!empty($sr['address']))
                                <p class="text-xs text-neutral-600 mt-1.5">{{ $sr['address'] }}</p>
                            @endif
                            <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-[11px] font-semibold">
                                @if(!empty($sr['phone']))
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $sr['phone']) }}" style="color: var(--smc-primary);">&#9742; {{ $sr['phone'] }}</a>
                                @endif
                                @if(!empty($sr['hours']))
                                    <span class="text-neutral-500">{{ $sr['hours'] }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    @endif
@endsection
