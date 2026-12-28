@php
    $variant = $variant ?? 'catalog';
    $thumbUrl = $product->store_thumb;
    $hasDiscount = $product->store_discount_pct > 0;
@endphp

<article class="group bg-white rounded border border-neutral-200 hover:border-[#72BF44] hover:shadow-md transition-all flex flex-col overflow-hidden relative">
    {{-- Top-Left Stock & Discount Badges --}}
    <div class="absolute top-2 left-2 z-10 flex flex-col gap-1 pointer-events-none">
        @if($hasDiscount)
            <span class="px-1.5 py-0.5 rounded bg-[#DC3545] text-white text-[10px] font-extrabold tracking-wide shadow-xs">
                -{{ $product->store_discount_pct }}%
            </span>
        @endif
        @if($product->store_in_stock)
            <span class="px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 text-[9.5px] font-bold">
                In Stock
            </span>
        @else
            <span class="px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200 text-amber-800 text-[9.5px] font-bold">
                Pre-Order
            </span>
        @endif
    </div>

    {{-- Top-Right Always-Visible Favorite & Compare Action Icons (Exact Ryans Pattern) --}}
    <div class="absolute top-2 right-2 z-10 flex flex-col gap-1.5">
        <button
            type="button"
            @click.prevent="$store.shop.toggleWishlist({{ $product->id }})"
            :class="$store.shop.hasWishlist({{ $product->id }}) ? 'bg-[#DC3545] text-white border-[#DC3545]' : 'bg-white/95 text-neutral-500 hover:text-[#DC3545] border-neutral-200'"
            title="Save to Favorites"
            aria-label="Favorite"
            class="w-7 h-7 rounded-full border shadow-xs flex items-center justify-center transition cursor-pointer"
        >
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <button
            type="button"
            @click.prevent="$store.shop.toggleCompare({{ $product->id }})"
            :class="$store.shop.hasCompare({{ $product->id }}) ? 'bg-[#72BF44] text-white border-[#72BF44]' : 'bg-white/95 text-neutral-500 hover:text-[#72BF44] border-neutral-200'"
            title="Compare Product"
            aria-label="Compare"
            class="w-7 h-7 rounded-full border shadow-xs flex items-center justify-center transition cursor-pointer"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
        </button>
    </div>

    {{-- Clean Centered Product Image Container --}}
    <a href="{{ $product->store_url }}" class="block bg-white {{ $variant === 'home' ? 'h-40 p-3' : 'h-48 p-4' }} flex items-center justify-center overflow-hidden border-b border-neutral-100">
        @if($thumbUrl)
            <img
                src="{{ $thumbUrl }}"
                alt="{{ $product->name }}"
                loading="lazy"
                onerror="this.onerror=null; this.src='{{ asset('images/techstore/products/nt-ap-mba13m4.jpg') }}';"
                class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300"
            >
            <div style="display:none;" class="w-full h-full flex-col items-center justify-center text-neutral-300 gap-1">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">{{ $product->brand?->name ?: 'SM Cloud IT' }}</span>
            </div>
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-neutral-300 gap-1">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">{{ $product->brand?->name ?: ($product->category?->name ?: 'SM Cloud IT') }}</span>
            </div>
        @endif
    </a>

    {{-- Product Info Body --}}
    <div class="p-3 flex-1 flex flex-col">
        @if($product->brand || $product->category)
            <p class="text-[10px] font-semibold uppercase tracking-wide text-neutral-400 truncate">
                {{ $product->brand?->name ?: $product->category?->name }}
                @if($product->store_sku) &bull; {{ $product->store_sku }} @endif
            </p>
        @endif

        <a href="{{ $product->store_url }}" class="mt-1 text-[12.5px] font-bold text-neutral-900 hover:text-[#72BF44] leading-snug line-clamp-2 min-h-[2.2rem] transition">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-2.5">
            @if($product->store_price > 0)
                <div class="flex items-baseline gap-1.5 flex-wrap">
                    <span class="text-[15px] font-extrabold text-[#0B1F13]">
                        Tk {{ number_format($product->store_price, 0) }}
                    </span>
                    @if($product->store_compare)
                        <span class="text-[11px] text-neutral-400 line-through">
                            Tk {{ number_format($product->store_compare, 0) }}
                        </span>
                    @endif
                </div>
                @if($product->store_savings > 0)
                    <p class="text-[10.5px] font-semibold text-emerald-700 mt-0.5">
                        Save Tk {{ number_format($product->store_savings, 0) }} on Cash Price
                    </p>
                @else
                    <p class="text-[10.5px] text-neutral-500 mt-0.5 truncate">
                        {{ $product->store_warranty }}
                    </p>
                @endif
            @else
                <span class="text-xs font-extrabold text-[#72BF44]">Call for Best Price</span>
            @endif

            {{-- Add to Cart Button --}}
            <button
                type="button"
                @click="$store.shop.addToCart({{ $product->id }}, 1)"
                :disabled="$store.shop.busy"
                class="mt-2.5 w-full h-8 rounded text-[11.5px] font-bold transition flex items-center justify-center gap-1.5 cursor-pointer bg-[#0B1F13] hover:bg-[#72BF44] text-white"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9"/></svg>
                <span>{{ $product->store_in_stock ? 'Add to Cart' : 'Order Now' }}</span>
            </button>
        </div>
    </div>
</article>
