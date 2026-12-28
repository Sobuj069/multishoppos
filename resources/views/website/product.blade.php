@extends('website.layouts.tech')

@section('title', $product->name . ' — ' . ($brand['company_name'] ?? 'SM Cloud IT'))
@section('meta_description', $product->store_excerpt)
@if($product->store_thumb)
    @section('og_image', $product->store_thumb)
@endif

@section('content')
    @php
        $gallery = !empty($product->store_gallery) ? $product->store_gallery : [];
        $siteHotline = trim((string) ($contact['hotline'] ?? '01721-551970'));
        $waDigits = preg_replace('/[^0-9]/', '', (string) ($contact['whatsapp'] ?? '8801721551970'));
        $waText = urlencode("Hello, I want to order: {$product->name} (SKU: {$product->store_sku}) - Price: Tk " . number_format($product->store_price, 0) . " | Link: " . $product->store_url);
        $waOrderUrl = $waDigits !== '' ? "https://wa.me/{$waDigits}?text={$waText}" : '#';
    @endphp

    <div
        class="max-w-[1380px] mx-auto px-3 sm:px-5 py-5"
        x-data="{
            activeImage: @js($gallery[0] ?? ''),
            qty: 1,
            selectedVariant: @js($variations->first()['label'] ?? ''),
            selectVariant(label, img) {
                this.selectedVariant = label;
                if (img) this.activeImage = img;
            }
        }"
    >
        {{-- Breadcrumb --}}
        <nav class="text-xs text-neutral-500 mb-4 flex flex-wrap items-center gap-1.5">
            <a href="{{ ($storeHomeUrl ?? route('home')) }}" class="hover:text-[#72BF44]">Home</a>
            <span>/</span>
            <a href="{{ route('store.shop') }}" class="hover:text-[#72BF44]">Shop</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('store.shop', ['category' => $product->category->id]) }}" class="hover:text-[#72BF44]">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span class="text-neutral-900 font-semibold truncate max-w-xs">{{ $product->name }}</span>
        </nav>

        {{-- Main Ryans 2-Column Product Panel --}}
        <div class="bg-white rounded-md border border-neutral-200 p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-7">
            {{-- Left Column: Image Gallery --}}
            <div class="lg:col-span-5 space-y-3">
                <div class="relative rounded-md border border-neutral-200 bg-white h-[310px] sm:h-[390px] flex items-center justify-center p-5 overflow-hidden">
                    @if($product->store_discount_pct > 0)
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-[#DC3545] text-white text-xs font-extrabold">
                            -{{ $product->store_discount_pct }}% OFF
                        </span>
                    @endif
                    <template x-if="activeImage">
                        <img :src="activeImage" alt="{{ $product->name }}" x-on:error="activeImage = @js(asset('images/techstore/products/nt-ap-mba13m4.jpg'))" class="max-h-full max-w-full object-contain transition-all duration-300">
                    </template>
                    <template x-if="!activeImage">
                        <div class="flex flex-col items-center justify-center text-neutral-300 gap-2">
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-bold uppercase tracking-widest text-neutral-400">{{ $brand['company_name'] ?? 'SM Cloud IT' }}</span>
                        </div>
                    </template>
                </div>

                @if(count($gallery) > 1)
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        @foreach($gallery as $gImg)
                            <button
                                type="button"
                                @click="activeImage = @js($gImg)"
                                :class="activeImage === @js($gImg) ? 'border-[#72BF44] ring-2 ring-emerald-100' : 'border-neutral-200 hover:border-neutral-400'"
                                class="w-16 h-16 rounded border bg-white p-1 shrink-0 flex items-center justify-center cursor-pointer transition"
                            >
                                <img src="{{ $gImg }}" alt="Thumbnail" class="max-h-full max-w-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Column: Details, Dual Ryans Cash/EMI Pricing & Actions --}}
            <div class="lg:col-span-7 flex flex-col">
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#0B1F13] leading-snug">
                    {{ $product->name }}
                </h1>

                {{-- Meta Pills --}}
                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                    @if($product->brand)
                        <span class="px-2.5 py-1 rounded-full bg-neutral-100 text-neutral-700">Brand: <strong class="text-neutral-900">{{ $product->brand->name }}</strong></span>
                    @endif
                    <span class="px-2.5 py-1 rounded-full bg-neutral-100 text-neutral-700">Product Code: <strong class="text-neutral-900">{{ $product->store_sku }}</strong></span>
                    @if($product->store_in_stock)
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold">In Stock ({{ $product->store_stock }} pcs)</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold">Pre-Order / Call to Confirm</span>
                    @endif
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#0B1F13] font-semibold">{{ $product->store_warranty }}</span>
                </div>

                {{-- Dual Ryans Price Cards (Special Cash Price vs Regular / EMI Price) --}}
                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="rounded-md border-2 border-[#72BF44] bg-emerald-50/50 p-3.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#72BF44]">Special Cash Price</p>
                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="text-2xl font-black text-[#0B1F13]">
                                {{ $product->store_price > 0 ? 'Tk ' . number_format($product->store_price, 0) : 'Call for Price' }}
                            </span>
                            @if($product->store_compare)
                                <span class="text-sm text-neutral-400 line-through">Tk {{ number_format($product->store_compare, 0) }}</span>
                            @endif
                        </div>
                        @if($product->store_savings > 0)
                            <p class="text-[11px] font-semibold text-emerald-700 mt-0.5">Save Tk {{ number_format($product->store_savings, 0) }} on direct cash/online payment</p>
                        @else
                            <p class="text-[11px] text-neutral-500 mt-0.5">Official invoice &amp; verified warranty included</p>
                        @endif
                    </div>

                    @if($product->store_price > 0)
                    <div class="rounded-md border border-neutral-200 bg-neutral-50 p-3.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-neutral-500">0% EMI Facility</p>
                        <p class="mt-1 text-xl font-extrabold text-neutral-900">
                            Tk {{ number_format($product->store_emi_monthly, 0) }}<span class="text-xs font-semibold text-neutral-500">/month</span>
                        </p>
                        <p class="text-[11px] text-neutral-500 mt-0.5">Up to {{ $product->store_emi_months }} months installment available</p>
                    </div>
                    @endif
                </div>

                {{-- Variant Selector (Color / Size from DB ProductVariations) --}}
                @if($variations->isNotEmpty())
                    <div class="mt-5">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-neutral-700 mb-2">
                            Available Options: <span class="text-[#72BF44]" x-text="selectedVariant"></span>
                        </p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($variations as $var)
                                <button
                                    type="button"
                                    @click="selectVariant(@js($var['label']), @js($var['image'] ?? ''))"
                                    :class="selectedVariant === @js($var['label']) ? 'border-[#72BF44] bg-emerald-50 text-[#0B1F13] font-bold' : 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-400'"
                                    class="px-3 py-1.5 rounded border text-xs transition cursor-pointer"
                                >
                                    {{ $var['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Key Highlights --}}
                <div class="mt-5 pt-4 border-t border-neutral-100">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F13] mb-2">Quick Overview</h2>
                    <ul class="space-y-1.5 text-xs text-neutral-700 list-disc list-inside">
                        <li><strong>Model / SKU:</strong> {{ $product->model_no ?: $product->store_sku }}</li>
                        @if($product->category)
                            <li><strong>Category:</strong> {{ $product->category->name }}{{ $product->subCategory ? ' / ' . $product->subCategory->name : '' }}</li>
                        @endif
                        <li><strong>Warranty:</strong> {{ $product->store_warranty }}</li>
                        <li><strong>Delivery:</strong> Same-day Dhaka Express &amp; 64 Districts Courier</li>
                    </ul>
                </div>

                {{-- Quantity Stepper + Action Buttons --}}
                <div class="mt-6 pt-4 border-t border-neutral-100 flex flex-wrap items-center gap-3">
                    <div class="inline-flex items-center h-11 rounded border border-neutral-300 overflow-hidden bg-white">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-10 h-full bg-neutral-50 hover:bg-neutral-200 font-bold text-base cursor-pointer">&minus;</button>
                        <input type="number" x-model.number="qty" min="1" max="99" class="w-12 h-full text-center text-sm font-extrabold focus:outline-none">
                        <button type="button" @click="qty = Math.min(99, qty + 1)" class="w-10 h-full bg-neutral-50 hover:bg-neutral-200 font-bold text-base cursor-pointer">+</button>
                    </div>

                    <button
                        type="button"
                        @click="$store.shop.addToCart({{ $product->id }}, qty, selectedVariant)"
                        :disabled="$store.shop.busy"
                        class="flex-1 min-w-[160px] h-11 px-6 rounded smc-btn-primary text-sm font-extrabold shadow-sm transition cursor-pointer flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9"/></svg>
                        <span>Add to Cart</span>
                    </button>

                    <form action="{{ route('store.cart.add') }}" method="POST" class="inline-flex">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" :value="qty">
                        <input type="hidden" name="variant" :value="selectedVariant">
                        <input type="hidden" name="buy_now" value="1">
                        <button type="submit" class="h-11 px-6 rounded bg-[#0B1F13] hover:bg-neutral-900 text-[#FFD700] text-sm font-extrabold transition cursor-pointer">
                            Buy Now
                        </button>
                    </form>
                </div>

                {{-- Secondary Actions: Favorite, Compare, WhatsApp Quick Order --}}
                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                    <button type="button" @click="$store.shop.toggleWishlist({{ $product->id }})" class="px-3.5 py-2 rounded border border-neutral-200 hover:border-[#DC3545] text-neutral-700 font-semibold transition cursor-pointer">
                        <span x-text="$store.shop.hasWishlist({{ $product->id }}) ? '♥ Saved in Favorites' : '♡ Save to Favorites'"></span>
                    </button>
                    <button type="button" @click="$store.shop.toggleCompare({{ $product->id }})" class="px-3.5 py-2 rounded border border-neutral-200 hover:border-[#72BF44] text-neutral-700 font-semibold transition cursor-pointer">
                        <span x-text="$store.shop.hasCompare({{ $product->id }}) ? '✓ In Compare List' : '⇄ Add to Compare'"></span>
                    </button>
                    <a href="{{ $waOrderUrl }}" target="_blank" rel="noopener" class="px-3.5 py-2 rounded bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold transition">
                        Order via WhatsApp
                    </a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteHotline) }}" class="px-3.5 py-2 rounded bg-neutral-100 hover:bg-neutral-200 text-neutral-800 font-bold transition">
                        Call: {{ $siteHotline }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Full Specifications & Description Section --}}
        <div class="mt-6 bg-white rounded-md border border-neutral-200 p-5 sm:p-6">
            <div class="ryans-section-bar">
                <h2 class="ryans-section-tag">Specifications &amp; Details</h2>
            </div>

            <div class="overflow-x-auto mb-5">
                <table class="w-full text-xs sm:text-sm border-collapse">
                    <tbody class="divide-y divide-neutral-200">
                        <tr><th class="py-2.5 px-3 bg-neutral-50 text-left font-bold text-neutral-700 w-44">Product Name</th><td class="py-2.5 px-3 text-neutral-900">{{ $product->name }}</td></tr>
                        <tr><th class="py-2.5 px-3 bg-neutral-50 text-left font-bold text-neutral-700">SKU / Code</th><td class="py-2.5 px-3 text-neutral-900">{{ $product->store_sku }}</td></tr>
                        @if($product->model_no)<tr><th class="py-2.5 px-3 bg-neutral-50 text-left font-bold text-neutral-700">Model No</th><td class="py-2.5 px-3 text-neutral-900">{{ $product->model_no }}</td></tr>@endif
                        @if($product->brand)<tr><th class="py-2.5 px-3 bg-neutral-50 text-left font-bold text-neutral-700">Brand</th><td class="py-2.5 px-3 text-neutral-900">{{ $product->brand->name }}</td></tr>@endif
                        @if($product->category)<tr><th class="py-2.5 px-3 bg-neutral-50 text-left font-bold text-neutral-700">Category</th><td class="py-2.5 px-3 text-neutral-900">{{ $product->category->name }}</td></tr>@endif
                        <tr><th class="py-2.5 px-3 bg-neutral-50 text-left font-bold text-neutral-700">Warranty</th><td class="py-2.5 px-3 text-neutral-900">{{ $product->store_warranty }}</td></tr>
                        <tr><th class="py-2.5 px-3 bg-neutral-50 text-left font-bold text-neutral-700">Availability</th><td class="py-2.5 px-3 font-semibold {{ $product->store_in_stock ? 'text-emerald-700' : 'text-amber-700' }}">{{ $product->store_in_stock ? 'In Stock (' . $product->store_stock . ' available)' : 'Pre-Order' }}</td></tr>
                    </tbody>
                </table>
            </div>

            @if(!empty($product->description))
                <div class="prose prose-sm max-w-none text-neutral-700 leading-relaxed pt-3 border-t border-neutral-100">
                    {!! nl2br(e(strip_tags($product->description))) !!}
                </div>
            @endif
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->isNotEmpty())
            <section class="mt-8">
                <div class="ryans-section-bar">
                    <h2 class="ryans-section-tag">Related Products</h2>
                    <a href="{{ route('store.shop', ['category' => $product->category_id]) }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">View More &rsaquo;</a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    @foreach($relatedProducts as $rel)
                        @include('website.partials.product-card', ['product' => $rel, 'variant' => 'home'])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
