@extends('landing.layout')

@php
    $pageTitle = $page->meta_title ?: ($page->title ?? 'Subcategory & Filter Products');
    $metaDesc = $page->meta_description ?: ($page->subtitle ?? 'Filter and order POS products by subcategory.');
    $settings = $page->settings_json ?? [];
@endphp

@section('title', ($currentSubcategory ?? 'Subcategory') . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $metaDesc)

@section('content')
    <!-- Header Banner -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-10 border-b border-border-subtle/80">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs text-on-surface-variant mb-4">
                <a href="{{ route('landing') }}" class="hover:text-primary">Home</a>
                <span>/</span>
                <a href="{{ route('landing.categories') }}" class="hover:text-primary">Categories</a>
                <span>/</span>
                <a href="{{ route('landing.hardware') }}?category={{ $currentCategorySlug ?? '' }}" class="hover:text-primary font-medium text-on-surface">
                    {{ $currentCategoryName ?? 'All Categories' }}
                </a>
                @if(!empty($currentSubcategory))
                    <span>/</span>
                    <span class="text-primary font-bold">{{ $currentSubcategory }}</span>
                @endif
            </nav>

            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-on-surface tracking-tight font-headline">
                        {{ $currentSubcategory ?: ($currentCategoryName ?: 'Subcategory Products') }}
                    </h1>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1.5">
                        {{ $page->subtitle }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary-fixed text-primary border border-primary/20">
                        মোট {{ count($products) }} টি প্রোডাক্ট পাওয়া গেছে
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Grid & Filter Section -->
    <section class="w-full py-10 bg-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($products as $p)
                    <div class="bg-surface-card rounded-2xl border border-border-subtle p-4 hover:shadow-xl hover:border-primary/40 transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <!-- Image Container -->
                            <div class="w-full aspect-[4/3] rounded-xl bg-surface-container-low overflow-hidden relative mb-3">
                                <img src="{{ $p['image_url'] ?? url('backend/images/placeholder.png') }}" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform" alt="{{ $p['name_bn'] ?? $p['name_en'] }}">
                                @if(!empty($p['badge']))
                                    <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-primary text-on-primary shadow-xs">
                                        {{ $p['badge'] }}
                                    </span>
                                @endif
                            </div>

                            <!-- Category / Subcategory Tag -->
                            <div class="text-[11px] font-bold text-primary mb-1 uppercase tracking-wide">
                                {{ $p['category_bn'] ?? 'Hardware' }}
                            </div>

                            <!-- Product Name -->
                            <h4 class="font-bold text-on-surface text-sm sm:text-base line-clamp-2 leading-snug group-hover:text-primary transition-colors">
                                <a href="{{ route('landing.hardware.detail', $p['slug'] ?? $p['id']) }}">
                                    {{ $p['name_bn'] ?? $p['name_en'] }}
                                </a>
                            </h4>

                            <!-- Spec tags -->
                            @if(!empty($p['specs']))
                                <p class="text-xs text-on-surface-variant line-clamp-2 mt-1 mb-3">
                                    {{ $p['specs'] }}
                                </p>
                            @endif
                        </div>

                        <!-- Price & Order Action -->
                        <div class="pt-3 border-t border-border-subtle/60 mt-3">
                            <div class="flex items-baseline justify-between mb-3">
                                <div>
                                    <span class="text-base sm:text-lg font-black text-primary">৳{{ number_format($p['price_discounted'] ?? $p['price']) }}</span>
                                    @if(!empty($p['price_regular']) && $p['price_regular'] > $p['price'])
                                        <span class="text-xs text-on-surface-variant line-through ml-1.5">৳{{ number_format($p['price_regular']) }}</span>
                                    @endif
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                    ইন স্টক
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('landing.hardware.detail', $p['slug'] ?? $p['id']) }}" class="py-2 px-3 text-center rounded-xl border border-border-subtle text-xs font-bold text-on-surface hover:bg-surface-container transition-colors">
                                    বিস্তারিত
                                </a>
                                <button type="button" onclick="openOrderModal('{{ addslashes($p['name_bn'] ?? $p['name_en']) }}', '{{ $p['price_discounted'] ?? $p['price'] }}')" class="py-2 px-3 text-center rounded-xl bg-primary text-on-primary text-xs font-bold shadow-xs hover:opacity-95 transition-opacity">
                                    অর্ডার করুন
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-5xl text-outline mb-2">inventory_2</span>
                        <h4 class="font-bold text-on-surface text-lg">এই ক্যাটাগরিতে কোনো পণ্য পাওয়া যায়নি</h4>
                        <p class="text-xs sm:text-sm mt-1">অন্য ক্যাটাগরি ব্রাউজ করুন অথবা আমাদের হেল্পলাইনে যোগাযোগ করুন।</p>
                        <a href="{{ route('landing.categories') }}" class="mt-4 inline-block px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-bold shadow-sm">
                            সকল ক্যাটাগরি দেখুন
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
