@extends('website.layouts.tech')

@section('title', 'Express Checkout — ' . ($brand['company_name'] ?? 'SM Cloud IT'))

@section('content')
    @php
        $districts = [
            'Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Barishal', 'Rangpur', 'Mymensingh',
            'Gazipur', 'Narayanganj', 'Cumilla', 'Bogura', "Cox's Bazar", 'Jessore', 'Dinajpur', 'Tangail',
            'Faridpur', 'Noakhali', 'Feni', 'Brahmanbaria', 'Narsingdi', 'Pabna', 'Sirajganj', 'Kushtia',
        ];
    @endphp

    <div
        class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6"
        x-data="{
            subtotal: {{ (float) $cartData['subtotal'] }},
            shippingDhaka: {{ (float) $cartData['shipping_dhaka'] }},
            shippingOutside: {{ (float) $cartData['shipping_outside'] }},
            freeThreshold: {{ (float) $cartData['free_threshold'] }},
            city: @js(old('city', 'Dhaka')),
            paymentMethod: @js(old('payment_method', 'cod')),
            get shippingCost() {
                if (this.subtotal <= 0) return 0;
                const isDhaka = this.city.toLowerCase() === 'dhaka';
                if (isDhaka && this.freeThreshold > 0 && this.subtotal >= this.freeThreshold) return 0;
                return isDhaka ? this.shippingDhaka : this.shippingOutside;
            },
            get grandTotal() {
                return this.subtotal + this.shippingCost;
            },
            formatTk(v) {
                return 'Tk ' + Math.round(v).toLocaleString('en-US');
            }
        }"
    >
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Express Checkout</h1>
            <a href="{{ route('store.cart') }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">&larr; Back to Cart</a>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded border border-[#DC3545] bg-red-50 px-4 py-3 text-xs text-red-800">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('store.checkout.place') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            @csrf
            <div class="lg:col-span-7 space-y-4">
                {{-- Step 1: Customer Details --}}
                <section class="bg-white rounded-md border border-neutral-200 p-5">
                    <div class="flex items-center gap-2.5 pb-3 mb-4 border-b border-neutral-100">
                        <span class="w-6 h-6 rounded-full bg-[#0B1F13] text-[#FFD700] text-xs font-extrabold flex items-center justify-center">1</span>
                        <h2 class="text-base font-extrabold text-[#0B1F13]">Customer &amp; Delivery Information</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-neutral-700 mb-1">Full Name <span class="text-[#DC3545]">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required placeholder="Your full name" class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1">Mobile Number <span class="text-[#DC3545]">*</span></label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="01XXXXXXXXX" class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1">Email Address (optional)</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" placeholder="you@example.com" class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1">District / City <span class="text-[#DC3545]">*</span></label>
                            <select name="city" x-model="city" required class="w-full h-10 px-3 rounded border border-neutral-300 bg-white text-sm focus:outline-none focus:border-[#72BF44]">
                                @foreach($districts as $dist)
                                    <option value="{{ $dist }}">{{ $dist }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1">Order Notes (optional)</label>
                            <input type="text" name="order_notes" value="{{ old('order_notes') }}" placeholder="Delivery timing or special request" class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-neutral-700 mb-1">Full Delivery Address <span class="text-[#DC3545]">*</span></label>
                            <textarea name="shipping_address" rows="2" required placeholder="House, Road, Area / Thana" class="w-full p-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">{{ old('shipping_address') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- Step 2: Payment Method --}}
                <section class="bg-white rounded-md border border-neutral-200 p-5">
                    <div class="flex items-center gap-2.5 pb-3 mb-4 border-b border-neutral-100">
                        <span class="w-6 h-6 rounded-full bg-[#0B1F13] text-[#FFD700] text-xs font-extrabold flex items-center justify-center">2</span>
                        <h2 class="text-base font-extrabold text-[#0B1F13]">Payment Method</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach([
                            ['id' => 'cod',   'title' => 'Cash on Delivery', 'sub' => 'Pay cash when your product arrives'],
                            ['id' => 'bkash', 'title' => 'bKash Payment',    'sub' => 'Instant mobile banking confirmation'],
                            ['id' => 'nagad', 'title' => 'Nagad Payment',    'sub' => 'Fast Nagad merchant payment'],
                            ['id' => 'bank',  'title' => 'Card / Bank / EMI','sub' => 'Visa, Mastercard, Bank Transfer & 0% EMI'],
                        ] as $pm)
                            <label
                                :class="paymentMethod === '{{ $pm['id'] }}' ? 'border-[#72BF44] bg-emerald-50/60' : 'border-neutral-200 hover:border-neutral-300'"
                                class="flex items-start gap-2.5 p-3 rounded border-2 cursor-pointer transition"
                            >
                                <input type="radio" name="payment_method" value="{{ $pm['id'] }}" x-model="paymentMethod" class="mt-1 accent-[#72BF44]">
                                <div>
                                    <span class="block text-xs font-extrabold text-neutral-900">{{ $pm['title'] }}</span>
                                    <span class="block text-[11px] text-neutral-500 mt-0.5">{{ $pm['sub'] }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Right Column: Order Summary --}}
            <aside class="lg:col-span-5">
                <div class="bg-white rounded-md border border-neutral-200 p-5 sticky top-36">
                    <h2 class="text-base font-extrabold text-[#0B1F13] pb-3 mb-4 border-b border-neutral-100">
                        Order Summary ({{ $cartData['count'] }} items)
                    </h2>

                    <div class="space-y-3 max-h-64 overflow-y-auto pr-1 mb-4">
                        @foreach($cartData['items'] as $item)
                            <div class="flex items-center justify-between gap-3 text-xs pb-2.5 border-b border-neutral-100">
                                <div class="min-w-0">
                                    <p class="font-bold text-neutral-900 line-clamp-1">{{ $item['name'] }}</p>
                                    <p class="text-neutral-500">Qty: {{ $item['quantity'] }} &times; Tk {{ number_format($item['price'], 0) }}</p>
                                </div>
                                <span class="font-extrabold text-neutral-900 whitespace-nowrap">Tk {{ number_format($item['line_total'], 0) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-neutral-600">Subtotal</dt><dd class="font-bold text-neutral-900" x-text="formatTk(subtotal)"></dd></div>
                        <div class="flex justify-between">
                            <dt class="text-neutral-600">Delivery (<span x-text="city"></span>)</dt>
                            <dd class="font-bold text-emerald-700" x-text="shippingCost === 0 ? 'Free' : formatTk(shippingCost)"></dd>
                        </div>
                        <div class="border-t border-neutral-200 pt-3 flex justify-between text-base">
                            <dt class="font-extrabold text-neutral-950">Grand Total</dt>
                            <dd class="font-black text-[#0B1F13]" x-text="formatTk(grandTotal)"></dd>
                        </div>
                    </dl>

                    <button type="submit" class="mt-5 w-full h-12 rounded smc-btn-primary text-sm font-extrabold shadow-md transition cursor-pointer">
                        Confirm &amp; Place Order &rarr;
                    </button>
                    <p class="mt-3 text-[11px] text-neutral-500 text-center">
                        Your order will be verified by {{ $brand['company_name'] ?? 'SM Cloud IT' }} support desk before dispatch.
                    </p>
                </div>
            </aside>
        </form>
    </div>
@endsection
