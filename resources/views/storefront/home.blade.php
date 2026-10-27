@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $heroTitle = $settings['hero_title'] ?? ('Welcome to ' . $storeName);
    $heroSubtitle = $settings['hero_subtitle'] ?? 'অনলাইন শপ থেকে আপনার পছন্দের আসল পণ্য অর্ডার করুন সহজে। ক্যাশ অন ডেলিভারি সুবিধা।';
    $ctaText = $settings['hero_cta_text'] ?? 'পণ্যসমূহ দেখুন';
    $ctaUrl = $settings['hero_cta_url'] ?? '#products-section';
@endphp

@section('title', ($page?->meta_title ?: $page?->title) . ' — ' . $storeName)
@section('meta_description', $page?->meta_description ?: $heroSubtitle)

@section('content')
    <!-- Storefront Hero Section -->
    <section class="bg-gradient-to-br from-brand-900 via-indigo-950 to-slate-900 text-white py-12 sm:py-20 px-4 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1240px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            
            <div class="lg:col-span-8 space-y-4 text-center lg:text-left">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-amber-300 text-xs font-bold border border-white/15">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    <span>অফিসিয়াল স্টোর • ক্যাশ অন ডেলিভারি</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    {{ $heroTitle }}
                </h1>
                <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                    {{ $heroSubtitle }}
                </p>
                <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                    <a href="{{ $ctaUrl }}" class="px-6 py-3 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm shadow-lg transition-all flex items-center gap-2">
                        <span>{{ $ctaText }}</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_downward</span>
                    </a>
                    <a href="{{ route('store.contact', $shopSlug) }}" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-sm border border-white/20 transition-all">
                        যোগাযোগ করুন
                    </a>
                </div>
            </div>

            <!-- Right Hero Card / Badge -->
            <div class="lg:col-span-4 hidden lg:block">
                <div class="p-6 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $storeLogo }}" class="w-12 h-12 rounded-xl object-contain bg-white p-1" alt="{{ $storeName }}">
                        <div>
                            <div class="font-bold text-white text-base">{{ $storeName }}</div>
                            <div class="text-xs text-emerald-400 font-semibold"><i class="fas fa-check-circle mr-1"></i> ভেরিফাইড অনলাইন শপ</div>
                        </div>
                    </div>
                    <div class="p-3 rounded-xl bg-black/20 text-xs text-slate-300 space-y-2">
                        <div><i class="fas fa-truck text-amber-400 mr-2"></i> হোম ডেলিভারি: ২-৩ দিন</div>
                        <div><i class="fas fa-money-bill-wave text-emerald-400 mr-2"></i> পেমেন্ট: ক্যাশ অন ডেলিভারি</div>
                        <div><i class="fas fa-headset text-blue-400 mr-2"></i> হেল্পলাইন: {{ $storePhone }}</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Categories Strip -->
    @if(count($categories) > 0)
        <section class="max-w-[1240px] mx-auto px-4 py-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-slate-900 text-lg sm:text-xl flex items-center gap-2">
                    <span class="material-symbols-outlined text-brand-600">category</span>
                    <span>ক্যাটাগরি ব্রাউজ করুন</span>
                </h3>
                <a href="{{ route('store.categories', $shopSlug) }}" class="text-xs font-bold text-brand-600 hover:underline">সকল ক্যাটাগরি দেখুন →</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
                @foreach($categories as $cat)
                    <a href="{{ route('store.category.products', ['shop_slug' => $shopSlug, 'category_slug' => Str::slug($cat->name)]) }}" class="p-3.5 rounded-xl bg-white border border-slate-200 text-center hover:border-brand-500 hover:shadow-md transition-all group">
                        <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">category</span>
                        </div>
                        <div class="font-bold text-xs text-slate-800 truncate group-hover:text-brand-600">{{ $cat->name }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Store Real Products Section -->
    <section class="max-w-[1240px] mx-auto px-4 py-8" id="products-section">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="font-extrabold text-slate-900 text-xl sm:text-2xl">আমাদের পণ্যসমূহ (All Products)</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">আসল পণ্য সেরা মূল্যে এখনই ক্যাশ অন ডেলিভারিতে অর্ডার করুন</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $p)
                @php
                    $regularPrice = $p->selling_price ?: 0;
                    $discountPrice = $p->dis_selling_price ?: $regularPrice;
                    $hasDiscount = $p->dis_selling_price && $p->dis_selling_price < $regularPrice;
                    
                    $productImg = !empty($p->images) 
                        ? (file_exists(public_path('uploads/products/' . $p->images)) ? url('uploads/products/' . $p->images) : (filter_var($p->images, FILTER_VALIDATE_URL) ? $p->images : url('backend/images/placeholder.png')))
                        : url('backend/images/placeholder.png');
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-4 hover:shadow-xl hover:border-brand-500 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Product Image -->
                        <div class="w-full aspect-[4/3] rounded-xl bg-slate-50 overflow-hidden relative mb-3 flex items-center justify-center">
                            <img src="{{ $productImg }}" alt="{{ $p->name }}" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform" onerror="this.src='{{ url('backend/images/placeholder.png') }}';">
                            @if($hasDiscount)
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white shadow-xs">
                                    অফার
                                </span>
                            @endif
                        </div>

                        <!-- Category -->
                        @if($p->category)
                            <div class="text-[10px] font-bold text-brand-600 mb-1 uppercase tracking-wide">
                                {{ $p->category->name }}
                            </div>
                        @endif

                        <!-- Product Title -->
                        <h4 class="font-bold text-slate-800 text-sm line-clamp-2 leading-snug group-hover:text-brand-600 transition-colors">
                            <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $p->id]) }}">
                                {{ $p->name }}
                            </a>
                        </h4>
                    </div>

                    <!-- Price & Buy Actions -->
                    <div class="pt-3 border-t border-slate-100 mt-4">
                        <div class="flex items-baseline justify-between mb-3">
                            <div>
                                <span class="text-base sm:text-lg font-black text-brand-600">৳{{ number_format($discountPrice) }}</span>
                                @if($hasDiscount)
                                    <span class="text-xs text-slate-400 line-through ml-1.5">৳{{ number_format($regularPrice) }}</span>
                                @endif
                            </div>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                ইন স্টক
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $p->id]) }}" class="py-2 px-3 text-center rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                                বিস্তারিত
                            </a>
                            <a href="{{ route('store.checkout', $shopSlug) }}?product_id={{ $p->id }}" class="py-2 px-3 text-center rounded-xl bg-brand-600 text-white text-xs font-bold shadow-xs hover:bg-brand-700 transition-colors">
                                অর্ডার করুন
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-slate-400">
                    <span class="material-symbols-outlined text-5xl mb-2">inventory_2</span>
                    <h4 class="font-bold text-slate-700 text-base">এই স্টোরে এখনো পণ্য যুক্ত করা হয়নি</h4>
                    <p class="text-xs mt-1">পিওএস ড্যাশবোর্ড থেকে ইনভেন্টরি ও প্রোডাক্ট যুক্ত করুন।</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Storefront Trust Badges -->
    <section class="max-w-[1240px] mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-5 rounded-2xl bg-white border border-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[26px]">local_shipping</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-slate-800">ক্যাশ অন ডেলিভারি</h4>
                    <p class="text-xs text-slate-500">পণ্য হাতে পেয়ে চেক করে টাকা দিন</p>
                </div>
            </div>
            <div class="p-5 rounded-2xl bg-white border border-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[26px]">verified</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-slate-800">১০০% আসল পণ্য</h4>
                    <p class="text-xs text-slate-500">প্রিমিয়াম কোয়ালিটি ও সঠিক ওয়ারেন্টি</p>
                </div>
            </div>
            <div class="p-5 rounded-2xl bg-white border border-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[26px]">support_agent</span>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-slate-800">সহজ কাস্টমার সাপোর্ট</h4>
                    <p class="text-xs text-slate-500">যেকোনো প্রশ্নে কল করুন: {{ $storePhone }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
