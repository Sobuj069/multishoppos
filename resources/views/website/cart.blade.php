@extends('website.layouts.tech')

@section('title', 'Shopping Cart — ' . ($brand['company_name'] ?? 'SM Cloud IT'))

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Shopping Cart</h1>
            @if(!empty($cartData['items']))
                <form action="{{ route('store.cart.clear') }}" method="POST" class="pb-1.5">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-[#DC3545] hover:underline cursor-pointer">Clear Cart</button>
                </form>
            @endif
        </div>

        @if(empty($cartData['items']))
            <div class="bg-white rounded border border-neutral-200 p-12 text-center">
                <h2 class="text-xl font-extrabold text-neutral-900">Your cart is empty</h2>
                <p class="text-sm text-neutral-500 mt-1.5">Explore genuine laptops, monitors, smartphones, and IT gear.</p>
                <a href="{{ route('store.shop') }}" class="inline-flex mt-5 px-6 py-2.5 rounded smc-btn-primary text-sm font-bold transition">
                    Start Shopping
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-8 space-y-3">
                    @foreach($cartData['items'] as $item)
                        <div class="bg-white rounded border border-neutral-200 p-4 flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="w-24 h-20 rounded border border-neutral-100 bg-neutral-50 flex items-center justify-center shrink-0 overflow-hidden p-1.5">
                                @if(!empty($item['thumbnail']))
                                    <img src="{{ $item['thumbnail'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-contain">
                                @else
                                    <span class="text-[10px] font-bold text-neutral-400">TECH</span>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <a href="{{ $item['url'] }}" class="font-bold text-sm text-neutral-900 hover:text-[#72BF44] transition line-clamp-1">
                                    {{ $item['name'] }}
                                </a>
                                <p class="text-xs text-neutral-500 mt-0.5">
                                    SKU: {{ $item['sku'] }} @if(!empty($item['variant'])) &bull; {{ $item['variant'] }} @endif &bull; Tk {{ number_format((float) $item['price'], 0) }} each
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <form action="{{ route('store.cart.update', $item['id']) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" class="w-16 h-8 rounded border border-neutral-300 text-center text-xs font-bold">
                                    <button type="submit" class="h-8 px-3 rounded bg-[#0B1F13] hover:bg-[#72BF44] text-white text-xs font-bold transition cursor-pointer">
                                        Update
                                    </button>
                                </form>

                                <div class="text-right min-w-[96px]">
                                    <p class="font-extrabold text-sm text-neutral-950">Tk {{ number_format((float) $item['line_total'], 0) }}</p>
                                </div>

                                <form action="{{ route('store.cart.remove', $item['id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Remove item" class="w-7 h-7 rounded border border-neutral-200 hover:border-[#DC3545] text-neutral-500 hover:text-[#DC3545] font-bold flex items-center justify-center cursor-pointer transition">&times;</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="lg:col-span-4">
                    <div class="bg-white rounded border border-neutral-200 p-5 sticky top-36">
                        <h2 class="text-base font-extrabold text-[#0B1F13] pb-3 mb-4 border-b border-neutral-100">Order Summary</h2>
                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-neutral-600">Subtotal</dt>
                                <dd class="font-bold text-neutral-900">Tk {{ number_format((float) $cartData['subtotal'], 0) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-neutral-600">Est. Shipping (Dhaka)</dt>
                                <dd class="font-bold text-emerald-700">
                                    {{ $cartData['shipping'] == 0 ? 'Free' : 'Tk ' . number_format((float) $cartData['shipping'], 0) }}
                                </dd>
                            </div>
                            <div class="border-t border-neutral-200 pt-3 flex justify-between text-base">
                                <dt class="font-extrabold text-neutral-950">Total</dt>
                                <dd class="font-extrabold text-[#0B1F13]">Tk {{ number_format((float) $cartData['total'], 0) }}</dd>
                            </div>
                        </dl>
                        <a href="{{ route('store.checkout') }}" class="mt-5 w-full h-11 rounded smc-btn-primary font-bold text-sm flex items-center justify-center transition">
                            Proceed to Checkout &rarr;
                        </a>
                        <a href="{{ route('store.shop') }}" class="mt-2.5 w-full h-9 rounded border border-neutral-300 text-neutral-700 hover:bg-neutral-50 font-semibold text-xs flex items-center justify-center transition">
                            Continue Shopping
                        </a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
