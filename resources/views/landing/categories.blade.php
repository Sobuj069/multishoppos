@extends('landing.layout')

@php
    $pageTitle = $page->meta_title ?: ($page->title ?? 'Product Categories');
    $metaDesc = $page->meta_description ?: ($page->subtitle ?? 'Browse all POS hardware and software categories.');
    $settings = $page->settings_json ?? [];
@endphp

@section('title', $pageTitle . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $metaDesc)

@section('content')
    <!-- Category Hero Header -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">category</span>
                <span>{{ $settings['banner_headline'] ?? 'PRODUCT CATEGORIES' }}</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                {{ $page->title }}
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                {{ $page->subtitle }}
            </p>
        </div>
    </section>

    <!-- Categories Grid Section -->
    <section class="w-full py-12 sm:py-16 bg-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">

            @php
                // Build category list from categories table or hardware products
                $categoryIcons = [
                    'pos_machine' => ['icon' => 'point_of_sale', 'color' => 'bg-indigo-500/10 text-indigo-600 border-indigo-200'],
                    'barcode_scanner' => ['icon' => 'barcode_scanner', 'color' => 'bg-emerald-500/10 text-emerald-600 border-emerald-200'],
                    'receipt_printer' => ['icon' => 'print', 'color' => 'bg-blue-500/10 text-blue-600 border-blue-200'],
                    'cash_drawer' => ['icon' => 'savings', 'color' => 'bg-amber-500/10 text-amber-600 border-amber-200'],
                    'software' => ['icon' => 'cloud_sync', 'color' => 'bg-purple-500/10 text-purple-600 border-purple-200'],
                    'accessories' => ['icon' => 'devices_other', 'color' => 'bg-rose-500/10 text-rose-600 border-rose-200'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @forelse($categories as $cat)
                    @php
                        $catSlug = $cat['slug'] ?? \Illuminate\Support\Str::slug($cat['name']);
                        $iconStyle = $categoryIcons[$catSlug] ?? ['icon' => 'category', 'color' => 'bg-primary-fixed/50 text-primary border-primary/20'];
                        $subCats = $cat['subcategories'] ?? [];
                        $prodCount = $cat['product_count'] ?? 0;
                    @endphp

                    <div class="bg-surface-card rounded-2xl border border-border-subtle p-6 hover:shadow-xl hover:border-primary/40 transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <!-- Header: Icon & Count -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center border {{ $iconStyle['color'] }} group-hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[28px]">{{ $iconStyle['icon'] }}</span>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-surface-container text-on-surface-variant border border-border-subtle">
                                    {{ $prodCount }} টি পণ্য
                                </span>
                            </div>

                            <!-- Name & Subtitle -->
                            <h3 class="text-xl font-bold text-on-surface mb-2 group-hover:text-primary transition-colors">
                                {{ $cat['name'] }}
                            </h3>
                            <p class="text-xs sm:text-sm text-on-surface-variant line-clamp-2 leading-relaxed mb-4">
                                {{ $cat['description'] ?? 'উচ্চমানের অফিসিয়াল ওয়ারেন্টি যুক্ত পিওএস ডিভাইস ও রিটেইল হার্ডওয়্যার।' }}
                            </p>

                            <!-- Subcategories inline preview -->
                            @if(!empty($subCats))
                                <div class="space-y-1.5 pt-3 border-t border-border-subtle/70">
                                    <div class="text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">উপ-বিভাগ (Subcategories):</div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach(array_slice($subCats, 0, 4) as $sub)
                                            <a href="{{ route('landing.subcategory', ['category' => $catSlug, 'subcategory' => $sub['slug'] ?? \Illuminate\Support\Str::slug($sub['name'])]) }}" class="px-2.5 py-1 rounded-lg text-xs font-medium bg-surface-container hover:bg-primary-fixed hover:text-primary transition-colors border border-border-subtle/50">
                                                {{ $sub['name'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Action Button -->
                        <div class="pt-6 mt-4 border-t border-border-subtle/50 flex items-center justify-between">
                            <a href="{{ route('landing.hardware') }}?category={{ $catSlug }}" class="text-xs sm:text-sm font-bold text-primary flex items-center gap-1 group-hover:gap-2 transition-all">
                                <span>পণ্যসমূহ দেখুন</span>
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                            <a href="{{ route('landing.hardware') }}?category={{ $catSlug }}" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl text-outline mb-2">category</span>
                        <p>কোনো ক্যাটাগরি পাওয়া যায়নি।</p>
                    </div>
                @endforelse
            </div>

            <!-- Bottom Banner CTA -->
            <div class="mt-12 p-8 rounded-3xl bg-gradient-to-r from-primary-container/15 via-indigo-electric/10 to-secondary-container/15 border border-primary/20 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold text-on-surface">কাস্টম প্যাকেজ বা স্পেশাল কোটেশন প্রয়োজন?</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1">আপনার শপের সাইজ ও চাহিদা অনুযায়ী প্যাকেজ রেডি করে দিতে আমাদের প্রতিনিধিকে কল করুন।</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="tel:01721551970" class="px-5 py-3 rounded-xl bg-surface-card border border-border-subtle text-xs sm:text-sm font-bold text-on-surface hover:bg-surface-container transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary">call</span>
                        <span>01721551970</span>
                    </a>
                    <a href="{{ route('landing.contact') }}" class="px-6 py-3 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-bold shadow-md hover:opacity-95 transition-opacity">
                        বুক এ ডেমো
                    </a>
                </div>
            </div>

        </div>
    </section>
@endsection
