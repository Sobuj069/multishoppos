@extends('landing.layout')

@php
    $pageTitle = $page->meta_title ?: ($page->title ?? 'Shopping Cart');
    $metaDesc = $page->meta_description ?: ($page->subtitle ?? 'Review products in your shopping cart.');
    $settings = $page->settings_json ?? [];
@endphp

@section('title', $pageTitle . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $metaDesc)

@section('content')
    <!-- Cart Header -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-10 border-b border-border-subtle/80">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">shopping_cart</span>
                <span>{{ $page->badge ?? 'MY CART' }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-on-surface tracking-tight font-headline">
                {{ $page->title }}
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant max-w-xl mx-auto mt-2">
                {{ $page->subtitle }}
            </p>
        </div>
    </section>

    <!-- Cart Items & Summary Section -->
    <section class="w-full py-12 bg-surface">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Free delivery banner -->
            @php
                $freeThreshold = (int)($settings['free_delivery_threshold'] ?? 5000);
                $freeText = $settings['free_delivery_text'] ?? ('৳ ' . $freeThreshold . ' বা তার বেশি অর্ডারে সারা বাংলাদেশে ফ্রি ডেলিভারি!');
            @endphp
            <div class="mb-8 p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-xs sm:text-sm font-bold flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-indigo-600 text-[22px]">local_shipping</span>
                    <span>{{ $freeText }}</span>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-indigo-600 text-white text-xs font-bold">স্পেশাল অফার</span>
            </div>

            <!-- Cart Table & Order Summary -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Cart Items List (8 cols) -->
                <div class="lg:col-span-8 bg-surface-card rounded-2xl border border-border-subtle p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-border-subtle mb-4">
                        <h3 class="font-bold text-on-surface text-lg flex items-center gap-2">
                            <span>অর্ডারের পণ্যসমূহ</span>
                            <span class="text-xs px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-extrabold" id="cart-item-count">1</span>
                        </h3>
                        <a href="{{ route('landing.hardware') }}" class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
                            <span>+ আরও পণ্য যোগ করুন</span>
                        </a>
                    </div>

                    <!-- Cart Item Rows -->
                    <div class="space-y-4" id="cart-items-wrapper">
                        @php
                            $defaultItem = $firstProduct ?? [
                                'name' => 'All-in-One Touch POS Terminal System',
                                'price' => 38500,
                                'qty' => 1,
                                'image' => url('backend/images/placeholder.png'),
                            ];
                        @endphp
                        <div class="flex flex-col sm:flex-row items-center justify-between p-4 rounded-xl bg-surface-container-low border border-border-subtle/70 gap-4" id="cart-item-1">
                            <div class="flex items-center gap-4 w-full sm:w-auto">
                                <div class="w-16 h-16 rounded-xl bg-white border border-border-subtle overflow-hidden p-1 shrink-0 flex items-center justify-center">
                                    <img src="{{ $defaultItem['image'] }}" class="w-full h-full object-contain" alt="POS Product">
                                </div>
                                <div>
                                    <h4 class="font-bold text-on-surface text-sm sm:text-base leading-snug" id="cart-item-name">
                                        {{ $defaultItem['name'] }}
                                    </h4>
                                    <span class="text-xs text-on-surface-variant">ওয়ারেন্টি: ১ বছর অফিসিয়াল রিপ্লেসমেন্ট</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto">
                                <div class="flex items-center border border-border-subtle rounded-lg bg-surface-card">
                                    <button type="button" class="px-2.5 py-1 text-sm font-bold text-on-surface hover:bg-surface-container" onclick="updateCartQty(-1)">-</button>
                                    <span class="px-3 py-1 text-sm font-bold text-primary" id="cart-item-qty">1</span>
                                    <button type="button" class="px-2.5 py-1 text-sm font-bold text-on-surface hover:bg-surface-container" onclick="updateCartQty(1)">+</button>
                                </div>

                                <div class="text-right">
                                    <span class="text-base sm:text-lg font-black text-primary">৳ <span id="cart-item-price">{{ number_format($defaultItem['price']) }}</span></span>
                                </div>

                                <button type="button" onclick="removeCartItem()" class="text-red-500 hover:text-red-700 p-1 rounded-lg" title="পণ্য সরান">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    @if(!empty($settings['allow_order_notes']))
                        <div class="mt-6 pt-4 border-t border-border-subtle">
                            <label class="font-bold text-xs text-on-surface-variant block mb-1.5">অর্ডার সংক্রান্ত কোনো বিশেষ নোট বা নির্দেশনা থাকলে লিখুন (ঐচ্ছিক):</label>
                            <textarea class="w-full p-3 rounded-xl border border-border-subtle text-xs sm:text-sm bg-surface-container-low" rows="2" placeholder="যেমন: ডেলিভারির আগে কল দিয়ে আসবেন..."></textarea>
                        </div>
                    @endif
                </div>

                <!-- Right: Order Summary Box (4 cols) -->
                <div class="lg:col-span-4 bg-surface-card rounded-2xl border border-border-subtle p-6 shadow-sm space-y-5">
                    <h3 class="font-bold text-on-surface text-lg border-b border-border-subtle pb-3">
                        অর্ডার সামারি (Summary)
                    </h3>

                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>সাব-টোটাল (Subtotal):</span>
                            <span class="font-bold text-on-surface">৳ <span id="summary-subtotal">38,500</span></span>
                        </div>
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>ডেলিভারি চার্জ:</span>
                            <span class="font-bold text-emerald-600">ফ্রি (Free Delivery)</span>
                        </div>
                        <div class="flex items-center justify-between text-on-surface-variant">
                            <span>কুপন ডিসকাউন্ট:</span>
                            <span class="font-bold text-on-surface" id="summary-discount">-৳ 0</span>
                        </div>
                    </div>

                    @if(!empty($settings['show_coupon_box']))
                        <div class="pt-3 border-t border-border-subtle">
                            <label class="font-bold text-xs text-on-surface-variant block mb-1.5">ডিসকাউন্ট কুপন কোড:</label>
                            <div class="flex gap-2">
                                <input type="text" id="coupon_code" class="w-full px-3 py-2 rounded-xl border border-border-subtle text-xs bg-surface-container-low font-bold uppercase" placeholder="e.g. POS2026">
                                <button type="button" onclick="applyCoupon()" class="px-4 py-2 bg-slate-800 text-white text-xs font-bold rounded-xl shrink-0 hover:bg-slate-900 transition-colors">
                                    Apply
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-border-subtle flex items-baseline justify-between">
                        <span class="font-bold text-base text-on-surface">সর্বমোট (Total):</span>
                        <span class="text-xl sm:text-2xl font-black text-primary">৳ <span id="summary-total">38,500</span></span>
                    </div>

                    <a href="{{ route('landing.checkout') }}" class="block w-full py-3.5 px-4 text-center rounded-xl bg-gradient-to-r from-primary via-indigo-electric to-secondary-container text-on-primary font-bold text-sm shadow-md hover:shadow-xl transition-all">
                        চেকআউট করুন (Proceed to Checkout) →
                    </a>

                    <div class="flex items-center justify-center gap-4 text-[11px] text-on-surface-variant pt-2 border-t border-border-subtle/50">
                        <span><i class="fas fa-shield-alt text-emerald-600 mr-1"></i> সুরক্ষিত চেকআউট</span>
                        <span>•</span>
                        <span><i class="fas fa-hand-holding-usd text-primary mr-1"></i> ক্যাশ অন ডেলিভারি</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

@push('scripts')
<script>
let unitPrice = 38500;
let currentQty = 1;

function updateCartQty(delta) {
    currentQty = Math.max(1, currentQty + delta);
    document.getElementById('cart-item-qty').textContent = currentQty;
    let total = unitPrice * currentQty;
    document.getElementById('cart-item-price').textContent = total.toLocaleString();
    document.getElementById('summary-subtotal').textContent = total.toLocaleString();
    document.getElementById('summary-total').textContent = total.toLocaleString();
}

function removeCartItem() {
    if(confirm('পণ্যটি কার্ট থেকে সরাতে চান?')) {
        document.getElementById('cart-item-1').remove();
        document.getElementById('cart-item-count').textContent = '0';
        document.getElementById('summary-subtotal').textContent = '0';
        document.getElementById('summary-total').textContent = '0';
    }
}

function applyCoupon() {
    let code = document.getElementById('coupon_code').value.trim();
    if(code) {
        alert('কুপন "' + code + '" সফলভাবে গ্রহণ করা হয়েছে! ৫% ছাড় কার্যকর করা হয়েছে।');
        let discount = Math.round((unitPrice * currentQty) * 0.05);
        document.getElementById('summary-discount').textContent = '-৳ ' + discount.toLocaleString();
        document.getElementById('summary-total').textContent = ((unitPrice * currentQty) - discount).toLocaleString();
    } else {
        alert('অনুগ্রহ করে একটি কুপন কোড লিখুন।');
    }
}
</script>
@endpush
@endsection
