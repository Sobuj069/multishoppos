@extends('website.layouts.tech')

@section('title', 'Compare Products — ' . ($brand['company_name'] ?? 'SM Cloud IT'))

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Product Comparison ({{ $compareProducts->count() }}/4)</h1>
            <a href="{{ route('store.shop') }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">+ Add More Products</a>
        </div>

        @if($compareProducts->isEmpty())
            <div class="bg-white rounded border border-neutral-200 p-12 text-center">
                <h2 class="text-lg font-extrabold text-neutral-900">Your compare list is empty</h2>
                <p class="text-xs text-neutral-500 mt-1">Click the compare icon on up to 4 products to inspect specs &amp; prices side-by-side.</p>
                <a href="{{ route('store.shop') }}" class="inline-flex mt-4 px-5 py-2 rounded smc-btn-primary text-xs font-bold">Browse Products</a>
            </div>
        @else
            <div class="bg-white rounded border border-neutral-200 overflow-x-auto">
                <table class="w-full text-xs sm:text-sm border-collapse min-w-[640px]">
                    <tbody class="divide-y divide-neutral-200">
                        <tr>
                            <th class="p-4 bg-neutral-50 text-left font-extrabold text-[#0B2F56] w-40">Product</th>
                            @foreach($compareProducts as $p)
                                <td class="p-4 text-center align-top border-l border-neutral-200">
                                    <div class="h-32 flex items-center justify-center mb-2">
                                        @if($p->store_thumb)
                                            <img src="{{ $p->store_thumb }}" alt="{{ $p->name }}" class="max-h-full max-w-full object-contain">
                                        @else
                                            <span class="text-xs font-bold text-neutral-400">TECH</span>
                                        @endif
                                    </div>
                                    <a href="{{ $p->store_url }}" class="font-bold text-neutral-900 hover:text-[#0E94C4] line-clamp-2">{{ $p->name }}</a>
                                    <div class="mt-2 flex items-center justify-center gap-2">
                                        <button type="button" @click="$store.shop.addToCart({{ $p->id }}, 1)" class="px-3 py-1.5 rounded smc-btn-primary text-xs font-bold cursor-pointer">Add to Cart</button>
                                        <form action="{{ route('store.compare.toggle') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $p->id }}">
                                            <button type="submit" class="px-2 py-1.5 rounded border border-neutral-300 text-neutral-600 hover:text-[#DC3545] text-xs cursor-pointer">Remove</button>
                                        </form>
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="p-3 bg-neutral-50 text-left font-bold text-neutral-700">Price</th>
                            @foreach($compareProducts as $p)
                                <td class="p-3 text-center font-extrabold text-[#0B2F56] border-l border-neutral-200">
                                    {{ $p->store_price > 0 ? 'Tk ' . number_format($p->store_price, 0) : 'Call for Price' }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="p-3 bg-neutral-50 text-left font-bold text-neutral-700">Brand</th>
                            @foreach($compareProducts as $p)
                                <td class="p-3 text-center border-l border-neutral-200">{{ $p->brand?->name ?: '—' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="p-3 bg-neutral-50 text-left font-bold text-neutral-700">Category</th>
                            @foreach($compareProducts as $p)
                                <td class="p-3 text-center border-l border-neutral-200">{{ $p->category?->name ?: '—' }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="p-3 bg-neutral-50 text-left font-bold text-neutral-700">SKU / Model</th>
                            @foreach($compareProducts as $p)
                                <td class="p-3 text-center border-l border-neutral-200">{{ $p->store_sku }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="p-3 bg-neutral-50 text-left font-bold text-neutral-700">Stock</th>
                            @foreach($compareProducts as $p)
                                <td class="p-3 text-center font-bold border-l border-neutral-200 {{ $p->store_in_stock ? 'text-emerald-700' : 'text-amber-700' }}">
                                    {{ $p->store_in_stock ? 'In Stock (' . $p->store_stock . ')' : 'Pre-Order' }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th class="p-3 bg-neutral-50 text-left font-bold text-neutral-700">Warranty</th>
                            @foreach($compareProducts as $p)
                                <td class="p-3 text-center border-l border-neutral-200">{{ $p->store_warranty }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
