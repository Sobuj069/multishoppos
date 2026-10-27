@extends('landing.layout')

@php
    $pageTitle = $page->meta_title ?: ($page->title ?? 'Checkout');
    $metaDesc = $page->meta_description ?: ($page->subtitle ?? 'Complete your Cash on Delivery order.');
    $settings = $page->settings_json ?? [];
    $insideDhaka = (int)($settings['inside_dhaka_delivery_fee'] ?? 60);
    $outsideDhaka = (int)($settings['outside_dhaka_delivery_fee'] ?? 120);
@endphp

@section('title', $pageTitle . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $metaDesc)

@section('content')
    <!-- Checkout Header -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-10 border-b border-border-subtle/80">
        <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">lock</span>
                <span>{{ $settings['checkout_title'] ?? 'CASH ON DELIVERY CHECKOUT' }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-on-surface tracking-tight font-headline">
                {{ $page->title }}
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant max-w-xl mx-auto mt-2">
                {{ $page->subtitle }}
            </p>
        </div>
    </section>

    <!-- Checkout Main Form -->
    <section class="w-full py-12 bg-surface">
        <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('landing.checkout.process') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- Left: Delivery & Customer Info (7 cols) -->
                    <div class="lg:col-span-7 bg-surface-card rounded-2xl border border-border-subtle p-6 sm:p-8 shadow-sm space-y-6">
                        <h3 class="font-bold text-on-surface text-lg border-b border-border-subtle pb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">local_shipping</span>
                            <span>ডেলিভারি ও যোগাযোগের ঠিকানা</span>
                        </h3>

                        <div class="space-y-4 text-xs sm:text-sm">
                            <div>
                                <label class="font-bold text-on-surface block mb-1">আপনার পূর্ণ নাম <span class="text-primary">*</span></label>
                                <input type="text" name="customer_name" required class="w-full p-3 rounded-xl border border-border-subtle bg-surface-container-low text-xs sm:text-sm" placeholder="যেমন: মো: রফিকুল ইসলাম">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="font-bold text-on-surface block mb-1">মোবাইল নাম্বার <span class="text-primary">*</span></label>
                                    <input type="tel" name="customer_phone" required class="w-full p-3 rounded-xl border border-border-subtle bg-surface-container-low text-xs sm:text-sm" placeholder="017XXXXXXXX">
                                </div>
                                <div>
                                    <label class="font-bold text-on-surface block mb-1">দোকান / প্রতিষ্ঠানের নাম</label>
                                    <input type="text" name="shop_name" class="w-full p-3 rounded-xl border border-border-subtle bg-surface-container-low text-xs sm:text-sm" placeholder="যেমন: রফিক জেনারেল স্টোর">
                                </div>
                            </div>

                            <div>
                                <label class="font-bold text-on-surface block mb-1">পূর্ণ ডেলিভারি ঠিকানা <span class="text-primary">*</span></label>
                                <textarea name="delivery_address" required rows="3" class="w-full p-3 rounded-xl border border-border-subtle bg-surface-container-low text-xs sm:text-sm" placeholder="দোকান/বাসা নম্বর, রোড, এলাকা, থানা ও জেলা..."></textarea>
                            </div>

                            <!-- Delivery Area Selection -->
                            <div>
                                <label class="font-bold text-on-surface block mb-2">ডেলিভারি এরিয়া নির্বাচন করুন:</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label class="p-3.5 rounded-xl border border-border-subtle bg-surface-container-low flex items-center justify-between cursor-pointer hover:border-primary transition-colors">
                                        <div class="flex items-center gap-2.5">
                                            <input type="radio" name="delivery_zone" value="inside" checked onchange="updateDeliveryFee({{ $insideDhaka }})" class="text-primary">
                                            <span class="font-bold text-on-surface">ঢাকা সিটির ভিতরে</span>
                                        </div>
                                        <span class="font-bold text-primary">৳ {{ $insideDhaka }}</span>
                                    </label>
                                    <label class="p-3.5 rounded-xl border border-border-subtle bg-surface-container-low flex items-center justify-between cursor-pointer hover:border-primary transition-colors">
                                        <div class="flex items-center gap-2.5">
                                            <input type="radio" name="delivery_zone" value="outside" onchange="updateDeliveryFee({{ $outsideDhaka }})" class="text-primary">
                                            <span class="font-bold text-on-surface">ঢাকার বাইরে (সারা দেশ)</span>
                                        </div>
                                        <span class="font-bold text-primary">৳ {{ $outsideDhaka }}</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Payment Method Selection -->
                            <div>
                                <label class="font-bold text-on-surface block mb-2">পেমেন্ট পদ্ধতি:</label>
                                <div class="p-4 rounded-xl border-2 border-primary bg-primary/5 flex items-center gap-3">
                                    <span class="material-symbols-outlined text-primary text-[24px]">payments</span>
                                    <div>
                                        <div class="font-bold text-on-surface">ক্যাশ অন ডেলিভারি (Cash on Delivery)</div>
                                        <div class="text-xs text-on-surface-variant">পণ্য হাতে পেয়ে চেক করে মূল্য পরিশোধ করবেন। কোনো অগ্রিম চার্জ নেই।</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Order Summary & Trust Badges (5 cols) -->
                    <div class="lg:col-span-5 bg-surface-card rounded-2xl border border-border-subtle p-6 sm:p-8 shadow-sm space-y-6">
                        <h3 class="font-bold text-on-surface text-lg border-b border-border-subtle pb-3">
                            অর্ডার বিবরণী (Order Summary)
                        </h3>

                        <!-- Product preview -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle/70 flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg bg-white border border-border-subtle p-1 shrink-0 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-[24px]">point_of_sale</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-on-surface text-xs sm:text-sm truncate">All-in-One POS Solution</div>
                                <div class="text-[11px] text-on-surface-variant">পরিমাণ: ১ টি</div>
                            </div>
                            <div class="text-right font-black text-primary text-sm sm:text-base">
                                ৳ 38,500
                            </div>
                        </div>

                        <!-- Price calculation -->
                        <div class="space-y-3 text-xs sm:text-sm pt-2">
                            <div class="flex items-center justify-between text-on-surface-variant">
                                <span>পণ্যের মূল্য:</span>
                                <span class="font-bold text-on-surface">৳ 38,500</span>
                            </div>
                            <div class="flex items-center justify-between text-on-surface-variant">
                                <span>ডেলিভারি চার্জ:</span>
                                <span class="font-bold text-on-surface">৳ <span id="checkout-deliv-fee">{{ $insideDhaka }}</span></span>
                            </div>
                            <div class="pt-3 border-t border-border-subtle flex items-baseline justify-between">
                                <span class="font-bold text-base text-on-surface">সর্বমোট পরিশোধযোগ্য:</span>
                                <span class="text-2xl font-black text-primary">৳ <span id="checkout-grand-total">{{ number_format(38500 + $insideDhaka) }}</span></span>
                            </div>
                        </div>

                        <!-- Trust Badges from settings -->
                        <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle/60 space-y-2 text-xs">
                            <div class="flex items-center gap-2 text-emerald-700 font-bold">
                                <span class="material-symbols-outlined text-[18px]">verified</span>
                                <span>{{ $settings['trust_badge_1'] ?? '১০০% অরিজিনাল ব্র্যান্ড নিউ পণ্য' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-indigo-700 font-bold">
                                <span class="material-symbols-outlined text-[18px]">handshake</span>
                                <span>{{ $settings['trust_badge_2'] ?? 'ক্যাশ অন ডেলিভারিতে নিরাপদ কেনাকাটা' }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-blue-700 font-bold">
                                <span class="material-symbols-outlined text-[18px]">sync</span>
                                <span>{{ $settings['trust_badge_3'] ?? '৭ দিনের সহজ রিটার্ন ও পরিবর্তন গ্যারান্টি' }}</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-4 px-4 text-center rounded-xl bg-gradient-to-r from-primary via-indigo-electric to-secondary-container text-on-primary font-bold text-base shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                            <span>{{ $settings['order_button_text'] ?? 'অর্ডার নিশ্চিত করুন (Confirm Order)' }}</span>
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </section>

@push('scripts')
<script>
let basePrice = 38500;
function updateDeliveryFee(fee) {
    document.getElementById('checkout-deliv-fee').textContent = fee;
    let total = basePrice + fee;
    document.getElementById('checkout-grand-total').textContent = total.toLocaleString();
}
</script>
@endpush
@endsection
