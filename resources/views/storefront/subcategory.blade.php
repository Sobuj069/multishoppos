@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $catTitle = $category ? $category->name : ucwords(str_replace('-', ' ', $categorySlug));
@endphp

@section('title', $catTitle . ' — ' . $storeName)
@section('meta_description', $page?->meta_description ?: ($catTitle . ' কালেকশনের সকল পণ্য ক্যাশ অন ডেলিভারিতে অর্ডার করুন।'))

@section('content')
    <!-- Category Breadcrumb & Header -->
    <div class="bg-white border-b border-slate-200 py-6 px-4">
        <div class="max-w-[1240px] mx-auto">
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-3">
                <a href="{{ route('store.home', $shopSlug) }}" class="hover:text-brand-600">হোম</a>
                <span>/</span>
                <a href="{{ route('store.categories', $shopSlug) }}" class="hover:text-brand-600">ক্যাটাগরি</a>
                <span>/</span>
                <span class="text-slate-800 font-bold">{{ $catTitle }}</span>
            </nav>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $catTitle }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">এই ক্যাটাগরিতে মোট {{ $products->total() }} টি পণ্য রয়েছে</p>
                </div>
                <a href="{{ route('store.categories', $shopSlug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:text-brand-700">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>অন্যান্য ক্যাটাগরি</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="max-w-[1240px] mx-auto px-4 py-8">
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
                        <div class="w-full aspect-[4/3] rounded-xl bg-slate-50 overflow-hidden relative mb-3 flex items-center justify-center">
                            <img src="{{ $productImg }}" alt="{{ $p->name }}" class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform" onerror="this.src='{{ url('backend/images/placeholder.png') }}';">
                            @if($hasDiscount)
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white shadow-xs">
                                    অফার
                                </span>
                            @endif
                        </div>

                        <h4 class="font-bold text-slate-800 text-sm line-clamp-2 leading-snug group-hover:text-brand-600 transition-colors">
                            <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $p->id]) }}">
                                {{ $p->name }}
                            </a>
                        </h4>
                    </div>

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
                    <span class="material-symbols-outlined text-5xl mb-2 text-slate-300">inventory_2</span>
                    <p class="text-sm font-semibold">এই ক্যাটাগরিতে বর্তমানে কোনো পণ্য নেই</p>
                    <a href="{{ route('store.home', $shopSlug) }}" class="inline-block mt-3 text-xs font-bold text-brand-600 hover:underline">সকল পণ্য দেখতে এখানে ক্লিক করুন</a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
