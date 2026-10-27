@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $warrantyText = $settings['warranty_text'] ?? '১ বছরের অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি';
    $deliveryNote = $settings['delivery_note'] ?? 'সারা বাংলাদেশে ২-৩ দিনের মধ্যে হোম ডেলিভারি';
    $whatsappNumber = $settings['whatsapp_number'] ?? $storePhone;
    $whatsappMsg = $settings['whatsapp_message'] ?? 'আমি এই পণ্যটি কিনতে আগ্রহী:';

    $regularPrice = $product->selling_price ?: 0;
    $discountPrice = $product->dis_selling_price ?: $regularPrice;
    $hasDiscount = $product->dis_selling_price && $product->dis_selling_price < $regularPrice;
    $saveAmount = $hasDiscount ? ($regularPrice - $discountPrice) : 0;

    $productImg = !empty($product->images) 
        ? (file_exists(public_path('uploads/products/' . $product->images)) ? url('uploads/products/' . $product->images) : (filter_var($product->images, FILTER_VALIDATE_URL) ? $product->images : url('backend/images/placeholder.png')))
        : url('backend/images/placeholder.png');

    $whatsappUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsappNumber) . '?text=' . urlencode($whatsappMsg . ' ' . $product->name . ' (' . url()->current() . ')');
@endphp

@section('title', $product->name . ' — ' . $storeName)
@section('meta_description', Str::limit(strip_tags($product->details ?: $product->name), 160))

@section('content')
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-slate-200 py-4 px-4">
        <div class="max-w-[1240px] mx-auto flex items-center gap-2 text-xs font-semibold text-slate-500 overflow-x-auto whitespace-nowrap">
            <a href="{{ route('store.home', $shopSlug) }}" class="hover:text-brand-600">হোম</a>
            <span>/</span>
            @if($product->category)
                <a href="{{ route('store.category.products', ['shop_slug' => $shopSlug, 'category_slug' => Str::slug($product->category->name)]) }}" class="hover:text-brand-600">
                    {{ $product->category->name }}
                </a>
                <span>/</span>
            @endif
            <span class="text-slate-800 font-bold truncate max-w-xs">{{ $product->name }}</span>
        </div>
    </div>

    <!-- Product Showcase & Quick Order -->
    <div class="max-w-[1240px] mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Col: Product Image Gallery -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 p-6 flex flex-col items-center justify-center sticky top-24">
                <div class="w-full aspect-square rounded-2xl bg-slate-50 flex items-center justify-center relative overflow-hidden">
                    <img src="{{ $productImg }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-4" onerror="this.src='{{ url('backend/images/placeholder.png') }}';">
                    @if($hasDiscount)
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-extrabold bg-rose-500 text-white shadow-sm">
                            ৳{{ number_format($saveAmount) }} ছাড়
                        </span>
                    @endif
                </div>
                
                <div class="w-full mt-4 grid grid-cols-3 gap-2 text-center text-[11px] text-slate-500 font-semibold">
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fas fa-truck text-brand-600 mb-1 block text-base"></i> দ্রুত ডেলিভারি
                    </div>
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fas fa-money-bill-wave text-emerald-600 mb-1 block text-base"></i> ক্যাশ অন ডেলিভারি
                    </div>
                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                        <i class="fas fa-shield-alt text-amber-600 mb-1 block text-base"></i> জেনুইন প্রডাক্ট
                    </div>
                </div>
            </div>

            <!-- Right Col: Product Details & Order Form -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- Product Basic Info -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-4">
                    @if($product->category)
                        <span class="inline-block px-3 py-1 rounded-lg bg-brand-50 text-brand-700 font-bold text-xs">
                            {{ $product->category->name }}
                        </span>
                    @endif

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug">
                        {{ $product->name }}
                    </h1>

                    @if(!empty($product->brand))
                        <div class="text-xs text-slate-500">
                            ব্র্যান্ড: <span class="font-bold text-slate-800">{{ $product->brand->name ?? 'Official' }}</span>
                        </div>
                    @endif

                    <!-- Price Card -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between flex-wrap gap-3">
                        <div>
                            <div class="text-xs text-slate-500 font-semibold">মূল্য (Price):</div>
                            <div class="flex items-baseline gap-2">
                                <span class="text-3xl font-black text-brand-600">৳{{ number_format($discountPrice) }}</span>
                                @if($hasDiscount)
                                    <span class="text-base text-slate-400 line-through">৳{{ number_format($regularPrice) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                                <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                <span>ইন স্টক (অর্ডার গ্রহণ চলছে)</span>
                            </span>
                        </div>
                    </div>

                    <!-- Warranty & Delivery Highlights -->
                    <div class="space-y-2 text-xs text-slate-600 pt-1">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-amber-500">verified_user</span>
                            <span class="font-semibold">{{ $warrantyText }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-blue-500">local_shipping</span>
                            <span>{{ $deliveryNote }}</span>
                        </div>
                    </div>

                    <!-- WhatsApp Order Button -->
                    <div class="pt-2">
                        <a href="{{ $whatsappUrl }}" target="_blank" class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm flex items-center justify-center gap-2 transition-colors shadow-sm">
                            <i class="fab fa-whatsapp text-lg"></i>
                            <span>হোয়াটসঅ্যাপে সরাসরি অর্ডার করুন (WhatsApp Order)</span>
                        </a>
                    </div>
                </div>

                <!-- 1-Click Cash on Delivery Checkout Form -->
                <div class="bg-gradient-to-br from-indigo-50/60 to-white rounded-3xl border-2 border-brand-500/30 p-6 sm:p-8 space-y-4 shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-brand-600 text-white flex items-center justify-center font-bold text-sm">
                            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                        </span>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-lg">১-ক্লিক ক্যাশ অন ডেলিভারি অর্ডার ফর্ম</h3>
                            <p class="text-xs text-slate-500">অর্ডার নিশ্চিত করতে নিচের তথ্য দিন। কোনো অগ্রিম টাকা লাগবে না।</p>
                        </div>
                    </div>

                    <form action="{{ route('store.checkout.process', $shopSlug) }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">আপনার নাম *</label>
                                <input type="text" name="customer_name" required placeholder="যেমন: মোঃ সাকিব হাসান" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">মোবাইল নম্বর *</label>
                                <input type="tel" name="customer_phone" required placeholder="যেমন: 017XXXXXXXX" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">সম্পূর্ণ ডেলিভারি ঠিকানা *</label>
                            <textarea name="delivery_address" rows="2" required placeholder="বাড়ি নং, রোড নং, এলাকা, থানা ও জেলা..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-white"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">পরিমাণ (Quantity)</label>
                                <select name="quantity" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-white font-bold">
                                    <option value="1">১ টি (1 Pcs)</option>
                                    <option value="2">২ টি (2 Pcs)</option>
                                    <option value="3">৩ টি (3 Pcs)</option>
                                    <option value="5">৫ টি (5 Pcs)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">ডেলিভারি এরিয়া</label>
                                <select name="delivery_zone" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-white font-semibold">
                                    <option value="inside">ঢাকার ভেতরে (৬০ টাকা)</option>
                                    <option value="outside">ঢাকার বাইরে সারা বাংলাদেশ (১২০ টাকা)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-base shadow-lg shadow-brand-500/30 flex items-center justify-center gap-2 transition-all">
                            <span class="material-symbols-outlined">verified</span>
                            <span>অর্ডার কনফার্ম করুন — ক্যাশ অন ডেলিভারি</span>
                        </button>
                    </form>
                </div>

                <!-- Product Description / Details -->
                @if(!empty($product->details) || !empty($product->description))
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-3">
                        <h3 class="font-extrabold text-slate-900 text-lg border-b border-slate-100 pb-2">পণ্যের বিবরণ (Description)</h3>
                        <div class="prose prose-sm max-w-none text-slate-700 leading-relaxed">
                            {!! nl2br(e($product->details ?: $product->description)) !!}
                        </div>
                    </div>
                @endif

            </div>

        </div>

        <!-- Related Products Section -->
        @if(count($relatedProducts) > 0)
            <div class="mt-16 pt-8 border-t border-slate-200">
                <h3 class="font-extrabold text-slate-900 text-xl mb-6">সম্পর্কিত অন্যান্য পণ্য (Related Products)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $rel)
                        @php
                            $relPrice = $rel->selling_price ?: 0;
                            $relDiscount = $rel->dis_selling_price ?: $relPrice;
                            $relImg = !empty($rel->images) 
                                ? (file_exists(public_path('uploads/products/' . $rel->images)) ? url('uploads/products/' . $rel->images) : (filter_var($rel->images, FILTER_VALIDATE_URL) ? $rel->images : url('backend/images/placeholder.png')))
                                : url('backend/images/placeholder.png');
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 hover:shadow-lg transition-all flex flex-col justify-between">
                            <div>
                                <div class="w-full aspect-[4/3] rounded-xl bg-slate-50 flex items-center justify-center overflow-hidden mb-3">
                                    <img src="{{ $relImg }}" alt="{{ $rel->name }}" class="w-full h-full object-contain p-2" onerror="this.src='{{ url('backend/images/placeholder.png') }}';">
                                </div>
                                <h4 class="font-bold text-slate-800 text-xs line-clamp-2 mb-2">
                                    <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $rel->id]) }}" class="hover:text-brand-600">
                                        {{ $rel->name }}
                                    </a>
                                </h4>
                            </div>
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="font-black text-brand-600 text-sm">৳{{ number_format($relDiscount) }}</span>
                                <a href="{{ route('store.product.detail', ['shop_slug' => $shopSlug, 'id' => $rel->id]) }}" class="px-2.5 py-1 rounded-lg bg-brand-50 text-brand-700 text-xs font-bold hover:bg-brand-100">
                                    দেখুন
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
@endsection
