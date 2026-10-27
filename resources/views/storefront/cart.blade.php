@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $freeDeliveryText = $settings['free_delivery_text'] ?? '৳ ৫০০০ বা তার বেশি অর্ডারে সারা বাংলাদেশে ফ্রি ডেলিভারি!';
    $sampleProduct = $recentProducts->first();
    $samplePrice = $sampleProduct ? ($sampleProduct->dis_selling_price ?: $sampleProduct->selling_price ?: 1200) : 1200;
@endphp

@section('title', ($page?->meta_title ?: 'শপিং কার্ট') . ' — ' . $storeName)

@section('content')
    <div class="bg-white border-b border-slate-200 py-6 px-4">
        <div class="max-w-[1240px] mx-auto flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">আপনার শপিং কার্ট</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">পণ্য রিভিউ করুন এবং সরাসরি চেকআউটে এগিয়ে যান</p>
            </div>
            <a href="{{ route('store.categories', $shopSlug) }}" class="text-xs font-bold text-brand-600 hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>আরো কেনাকাটা করুন</span>
            </a>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 py-8">
        
        <!-- Free Delivery Announcement -->
        <div class="mb-6 p-3.5 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-xs sm:text-sm font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-indigo-600">local_shipping</span>
            <span>{{ $freeDeliveryText }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Col: Cart Items -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-slate-900 text-base">ব্যাগে থাকা পণ্যসমূহ (Items in Cart)</h3>
                    <span class="text-xs font-bold text-slate-500">১টি পণ্য নির্বাচিত</span>
                </div>

                @if($sampleProduct)
                    @php
                        $pImg = !empty($sampleProduct->images) 
                            ? (file_exists(public_path('uploads/products/' . $sampleProduct->images)) ? url('uploads/products/' . $sampleProduct->images) : (filter_var($sampleProduct->images, FILTER_VALIDATE_URL) ? $sampleProduct->images : url('backend/images/placeholder.png')))
                            : url('backend/images/placeholder.png');
                    @endphp
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 py-4 border-b border-slate-100">
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <img src="{{ $pImg }}" class="w-16 h-16 rounded-xl object-contain bg-slate-50 border border-slate-200 p-1 shrink-0" alt="{{ $sampleProduct->name }}">
                            <div>
                                <h4 class="font-bold text-slate-800 text-sm line-clamp-1">
                                    <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $sampleProduct->id]) }}" class="hover:text-brand-600">
                                        {{ $sampleProduct->name }}
                                    </a>
                                </h4>
                                <div class="text-xs text-brand-600 font-extrabold mt-0.5">৳{{ number_format($samplePrice) }}</div>
                                <div class="text-[11px] text-emerald-600 font-semibold mt-0.5">ক্যাশ অন ডেলিভারি প্রযোজ্য</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto">
                            <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                <button type="button" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold">-</button>
                                <span class="w-10 text-center text-xs font-bold text-slate-800">1</span>
                                <button type="button" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold">+</button>
                            </div>
                            <div class="text-right">
                                <div class="font-black text-slate-900 text-sm">৳{{ number_format($samplePrice) }}</div>
                                <button type="button" class="text-[11px] text-rose-500 hover:underline font-semibold mt-1">মুছে ফেলুন</button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="py-12 text-center text-slate-400">
                        <span class="material-symbols-outlined text-4xl mb-2">remove_shopping_cart</span>
                        <p class="text-sm font-bold">আপনার শপিং ব্যাগ খালি রয়েছে</p>
                    </div>
                @endif

                <!-- Coupon Box -->
                @if($settings['show_coupon_box'] ?? true)
                    <div class="pt-2 flex flex-col sm:flex-row gap-2">
                        <input type="text" placeholder="কুপন বা ডিসকাউন্ট কোড লিখুন" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-brand-600 bg-slate-50">
                        <button type="button" class="px-5 py-2.5 rounded-xl bg-slate-800 text-white font-bold text-xs hover:bg-slate-900 transition-colors">
                            কুপন প্রয়োগ করুন
                        </button>
                    </div>
                @endif
            </div>

            <!-- Right Col: Order Summary -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 p-6 space-y-5 sticky top-24">
                <h3 class="font-extrabold text-slate-900 text-base border-b border-slate-100 pb-3">অর্ডার সারাংশ (Summary)</h3>

                <div class="space-y-3 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>পণ্যের মোট মূল্য:</span>
                        <span class="font-bold text-slate-900">৳{{ number_format($samplePrice) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>ডেলিভারি চার্জ:</span>
                        <span class="font-bold text-emerald-600">৳৬০ (ঢাকার ভেতরে)</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-100 pt-3 text-sm font-black text-slate-900">
                        <span>সর্বমোট মূল্য:</span>
                        <span class="text-brand-600 text-base">৳{{ number_format($samplePrice + 60) }}</span>
                    </div>
                </div>

                <a href="{{ route('store.checkout', $shopSlug) }}@if($sampleProduct)?product_id={{ $sampleProduct->id }}@endif" class="w-full py-3.5 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-sm flex items-center justify-center gap-2 shadow-md transition-colors text-center block">
                    <span>চেকআউটে যান (Proceed to Checkout)</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>

                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 space-y-1">
                    <div class="flex items-center gap-1 text-slate-700 font-bold">
                        <span class="material-symbols-outlined text-[15px] text-emerald-600">verified</span>
                        <span>১০০% নিরাপদ শপিং</span>
                    </div>
                    <div>পণ্য দেখে টাকা পরিশোধের জন্য ক্যাশ অন ডেলিভারি সাপোর্ট।</div>
                </div>
            </div>

        </div>

        <!-- Recommended Products -->
        @if(count($recentProducts) > 0)
            <div class="mt-16 pt-8 border-t border-slate-200">
                <h3 class="font-extrabold text-slate-900 text-xl mb-6">অন্যান্য জনপ্রিয় পণ্য</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($recentProducts as $rp)
                        @php
                            $rpPrice = $rp->dis_selling_price ?: $rp->selling_price ?: 0;
                            $rpImg = !empty($rp->images) 
                                ? (file_exists(public_path('uploads/products/' . $rp->images)) ? url('uploads/products/' . $rp->images) : (filter_var($rp->images, FILTER_VALIDATE_URL) ? $rp->images : url('backend/images/placeholder.png')))
                                : url('backend/images/placeholder.png');
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 hover:shadow-lg transition-all flex flex-col justify-between">
                            <div>
                                <div class="w-full aspect-[4/3] rounded-xl bg-slate-50 flex items-center justify-center overflow-hidden mb-3">
                                    <img src="{{ $rpImg }}" alt="{{ $rp->name }}" class="w-full h-full object-contain p-2" onerror="this.src='{{ url('backend/images/placeholder.png') }}';">
                                </div>
                                <h4 class="font-bold text-slate-800 text-xs line-clamp-2 mb-2">
                                    <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $rp->id]) }}" class="hover:text-brand-600">
                                        {{ $rp->name }}
                                    </a>
                                </h4>
                            </div>
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="font-black text-brand-600 text-sm">৳{{ number_format($rpPrice) }}</span>
                                <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $rp->id]) }}" class="px-2.5 py-1 rounded-lg bg-brand-50 text-brand-700 text-xs font-bold hover:bg-brand-100">
                                    অর্ডার
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
@endsection
