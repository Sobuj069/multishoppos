@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $checkoutTitle = $settings['checkout_title'] ?? 'ক্যাশ অন ডেলিভারি চেকআউট';
    $checkoutSubtitle = $settings['checkout_subtitle'] ?? 'অর্ডার কনফার্ম করতে নিচের তথ্যগুলো সঠিকভাবে পূরণ করুন';
    $feeInside = (int)($settings['inside_dhaka_delivery_fee'] ?? 60);
    $feeOutside = (int)($settings['outside_dhaka_delivery_fee'] ?? 120);
    $orderBtnText = $settings['order_button_text'] ?? 'অর্ডার নিশ্চিত করুন (Confirm Order)';

    $productId = request('product_id');
    $activeProduct = $productId ? \App\Models\Product::find($productId) : $sampleProduct;
    $unitPrice = $activeProduct ? ($activeProduct->dis_selling_price ?: $activeProduct->selling_price ?: 1000) : 1000;
@endphp

@section('title', $checkoutTitle . ' — ' . $storeName)

@section('content')
    <div class="bg-white border-b border-slate-200 py-6 px-4">
        <div class="max-w-[1240px] mx-auto text-center space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                <span class="material-symbols-outlined text-[16px]">lock</span>
                <span>১০০% নিরাপদ এনক্রিপ্টেড চেকআউট</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $checkoutTitle }}</h1>
            <p class="text-xs sm:text-sm text-slate-500">{{ $checkoutSubtitle }}</p>
        </div>
    </div>

    <div class="max-w-[1000px] mx-auto px-4 py-8">
        
        <form action="{{ route('store.checkout.process', $shopSlug) }}" method="POST" id="store-checkout-form">
            @csrf
            <input type="hidden" name="product_id" value="{{ $activeProduct?->id }}">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Customer & Delivery Details -->
                <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white flex items-center justify-center font-bold text-xs">১</span>
                        <h3 class="font-extrabold text-slate-900 text-base">আপনার যোগাযোগের তথ্য ও ঠিকানা</h3>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">আপনার পূর্ণ নাম *</label>
                            <input type="text" name="customer_name" required placeholder="যেমন: মোঃ সাকিব হোসেন" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-slate-50 focus:bg-white transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">সচল মোবাইল নম্বর * (১১ ডিজিট)</label>
                            <input type="tel" name="customer_phone" required placeholder="যেমন: 01712345678" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-slate-50 focus:bg-white transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">পূর্ণ ডেলিভারি ঠিকানা *</label>
                            <textarea name="delivery_address" rows="3" required placeholder="বাড়ি নং, রোড বা গলি, গ্রাম/এলাকা, থানা এবং জেলা লিখুন..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-slate-50 focus:bg-white transition-all"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">অর্ডার সংক্রান্ত বিশেষ কোনো নোট (ঐচ্ছিক)</label>
                            <input type="text" name="order_notes" placeholder="যেমন: সন্ধ্যার পরে ডেলিভারি দিলে ভালো হয়" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-brand-600 bg-slate-50">
                        </div>
                    </div>

                    <!-- Delivery Zone Selection -->
                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        <label class="block text-xs font-bold text-slate-800">ডেলিভারি এরিয়া সিলেক্ট করুন *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="p-3.5 rounded-2xl border-2 border-brand-500 bg-brand-50/40 flex items-center justify-between cursor-pointer delivery-zone-card" id="zone-inside-card">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="delivery_zone" value="inside" checked class="text-brand-600 focus:ring-0" onchange="updateDelivery(this.value)">
                                    <span class="text-xs font-bold text-slate-800">ঢাকার ভেতরে</span>
                                </div>
                                <span class="text-xs font-black text-brand-700">৳{{ $feeInside }}</span>
                            </label>

                            <label class="p-3.5 rounded-2xl border border-slate-200 bg-white flex items-center justify-between cursor-pointer delivery-zone-card" id="zone-outside-card">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="delivery_zone" value="outside" class="text-brand-600 focus:ring-0" onchange="updateDelivery(this.value)">
                                    <span class="text-xs font-bold text-slate-800">ঢাকার বাইরে (সারা দেশ)</span>
                                </div>
                                <span class="text-xs font-black text-slate-700">৳{{ $feeOutside }}</span>
                            </label>
                        </div>
                    </div>

                    <!-- Payment Mode -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="block text-xs font-bold text-slate-800 mb-2">পেমেন্ট মেথড</label>
                        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center gap-3">
                            <span class="material-symbols-outlined text-emerald-600 text-[24px]">payments</span>
                            <div>
                                <div class="font-extrabold text-xs text-emerald-900">ক্যাশ অন ডেলিভারি (Cash On Delivery)</div>
                                <div class="text-[11px] text-emerald-700">পণ্য হাতে পাওয়ার পর চেক করে মূল্য পরিশোধ করবেন।</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary & Confirmation Button -->
                <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-6 sticky top-24">
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white flex items-center justify-center font-bold text-xs">২</span>
                        <h3 class="font-extrabold text-slate-900 text-base">অর্ডার বিবরণী</h3>
                    </div>

                    @if($activeProduct)
                        @php
                            $pImg = !empty($activeProduct->images) 
                                ? (file_exists(public_path('uploads/products/' . $activeProduct->images)) ? url('uploads/products/' . $activeProduct->images) : (filter_var($activeProduct->images, FILTER_VALIDATE_URL) ? $activeProduct->images : url('backend/images/placeholder.png')))
                                : url('backend/images/placeholder.png');
                        @endphp
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                            <img src="{{ $pImg }}" class="w-14 h-14 rounded-xl object-contain bg-white border border-slate-200 p-1 shrink-0" alt="{{ $activeProduct->name }}">
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 text-xs truncate">{{ $activeProduct->name }}</h4>
                                <div class="text-xs font-black text-brand-600 mt-0.5">৳<span id="display-unit-price">{{ number_format($unitPrice) }}</span></div>
                            </div>
                        </div>

                        <!-- Quantity Stepper -->
                        <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span>পরিমাণ (Quantity):</span>
                            <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                <button type="button" onclick="adjustQty(-1)" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold">-</button>
                                <input type="number" name="quantity" id="checkout-qty" value="1" min="1" max="50" readonly class="w-10 text-center text-xs font-bold bg-transparent text-slate-800 focus:outline-none">
                                <button type="button" onclick="adjustQty(1)" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold">+</button>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-3 text-xs text-slate-600 border-t border-slate-100 pt-4">
                        <div class="flex justify-between">
                            <span>পণ্যের সাবটোটাল:</span>
                            <span class="font-bold text-slate-900">৳<span id="summary-subtotal">{{ number_format($unitPrice) }}</span></span>
                        </div>
                        <div class="flex justify-between">
                            <span>ডেলিভারি চার্জ:</span>
                            <span class="font-bold text-slate-900">৳<span id="summary-delivery">{{ $feeInside }}</span></span>
                        </div>
                        <div class="flex justify-between border-t border-slate-100 pt-3 text-sm font-black text-slate-900">
                            <span>মোট প্রদেয় বিল:</span>
                            <span class="text-brand-600 text-lg">৳<span id="summary-grandtotal">{{ number_format($unitPrice + $feeInside) }}</span></span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-black text-base shadow-xl shadow-brand-500/30 flex items-center justify-center gap-2 transition-all">
                        <span class="material-symbols-outlined">check_circle</span>
                        <span>{{ $orderBtnText }}</span>
                    </button>

                    <!-- Trust Points -->
                    <div class="space-y-2 text-[11px] text-slate-500 pt-2 border-t border-slate-100">
                        <div class="flex items-center gap-1.5 text-emerald-700 font-bold">
                            <span class="material-symbols-outlined text-[15px]">verified</span>
                            <span>{{ $settings['trust_badge_1'] ?? '১০০% অরিজিনাল পণ্য' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                            <span class="material-symbols-outlined text-[15px] text-brand-600">local_shipping</span>
                            <span>{{ $settings['trust_badge_2'] ?? 'ক্যাশ অন ডেলিভারি সুবিধা' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                            <span class="material-symbols-outlined text-[15px] text-amber-600">sync</span>
                            <span>{{ $settings['trust_badge_3'] ?? '৭ দিনের সহজ রিটার্ন' }}</span>
                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>

    @push('scripts')
    <script>
        const unitPrice = {{ (float)$unitPrice }};
        const feeInside = {{ $feeInside }};
        const feeOutside = {{ $feeOutside }};
        let currentFee = feeInside;

        function updateDelivery(zone) {
            const insideCard = document.getElementById('zone-inside-card');
            const outsideCard = document.getElementById('zone-outside-card');

            if (zone === 'outside') {
                currentFee = feeOutside;
                outsideCard.classList.add('border-brand-500', 'bg-brand-50/40');
                outsideCard.classList.remove('border-slate-200', 'bg-white');
                insideCard.classList.remove('border-brand-500', 'bg-brand-50/40');
                insideCard.classList.add('border-slate-200', 'bg-white');
            } else {
                currentFee = feeInside;
                insideCard.classList.add('border-brand-500', 'bg-brand-50/40');
                insideCard.classList.remove('border-slate-200', 'bg-white');
                outsideCard.classList.remove('border-brand-500', 'bg-brand-50/40');
                outsideCard.classList.add('border-slate-200', 'bg-white');
            }
            document.getElementById('summary-delivery').innerText = currentFee;
            recalculate();
        }

        function adjustQty(diff) {
            const input = document.getElementById('checkout-qty');
            let val = parseInt(input.value) || 1;
            val = Math.max(1, Math.min(50, val + diff));
            input.value = val;
            recalculate();
        }

        function recalculate() {
            const qty = parseInt(document.getElementById('checkout-qty')?.value) || 1;
            const sub = unitPrice * qty;
            const total = sub + currentFee;
            document.getElementById('summary-subtotal').innerText = sub.toLocaleString('en-US');
            document.getElementById('summary-grandtotal').innerText = total.toLocaleString('en-US');
        }
    </script>
    @endpush
@endsection
