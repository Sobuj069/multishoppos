@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $bannerHeadline = $settings['banner_headline'] ?? 'প্রোডাক্ট ক্যাটাগরি ও কালেকশন';
    $bannerTagline = $settings['banner_tagline'] ?? 'আপনার ব্যবসার প্রয়োজনীয় সকল পণ্য ও ডিভাইস ক্যাটাগরি অনুযায়ী নির্বাচন করুন';
@endphp

@section('title', ($page?->meta_title ?: 'সকল ক্যাটাগরি') . ' — ' . $storeName)
@section('meta_description', $page?->meta_description ?: $bannerTagline)

@section('content')
    <!-- Categories Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-brand-900 to-indigo-950 text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-[1240px] mx-auto text-center space-y-3">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-amber-300 text-xs font-bold border border-white/15">
                <span class="material-symbols-outlined text-[16px]">category</span>
                <span>ক্যাটালগ ডিরেক্টরি</span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">{{ $bannerHeadline }}</h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto">{{ $bannerTagline }}</p>
        </div>
    </div>

    <!-- Category Grid -->
    <div class="max-w-[1240px] mx-auto px-4 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($categories as $cat)
                @php
                    $catSlug = \Illuminate\Support\Str::slug($cat->name);
                    $subCount = $cat->subCategories ? $cat->subCategories->count() : 0;
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-6 hover:shadow-xl hover:border-brand-500 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-brand-600 group-hover:text-white transition-all shadow-xs">
                            <span class="material-symbols-outlined text-[28px]">category</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-lg group-hover:text-brand-600 transition-colors mb-2">
                            <a href="{{ route('store.category.products', ['shop_slug' => $shopSlug, 'category_slug' => $catSlug]) }}">
                                {{ $cat->name }}
                            </a>
                        </h3>
                        @if($subCount > 0)
                            <div class="text-xs text-slate-500 mb-3">
                                <span>{{ $subCount }} টি সাব-ক্যাটাগরি রয়েছে</span>
                            </div>
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach($cat->subCategories->take(4) as $sub)
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium">
                                        {{ $sub->name }}
                                    </span>
                                @endforeach
                                @if($subCount > 4)
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-400 text-[11px] font-medium">+{{ $subCount - 4 }}</span>
                                @endif
                            </div>
                        @else
                            <p class="text-xs text-slate-400 mb-4">এই ক্যাটাগরির সকল অরিজিনাল পণ্য দেখুন।</p>
                        @endif
                    </div>

                    <a href="{{ route('store.category.products', ['shop_slug' => $shopSlug, 'category_slug' => $catSlug]) }}" class="w-full py-2.5 px-4 rounded-xl bg-slate-50 hover:bg-brand-600 hover:text-white text-brand-700 font-bold text-xs flex items-center justify-center gap-1.5 transition-colors border border-slate-200 group-hover:border-brand-500">
                        <span>পণ্যসমূহ দেখুন</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-slate-400">
                    <span class="material-symbols-outlined text-5xl mb-2 text-slate-300">category</span>
                    <p class="text-sm font-semibold">কোনো ক্যাটাগরি তৈরি করা হয়নি</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
