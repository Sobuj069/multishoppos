@extends('website.layouts.tech')

@section('title', ($activeCategory ? $activeCategory->name . ' — ' : ($activeBrand ? $activeBrand->name . ' — ' : 'Shop All Products — ')) . ($brand['company_name'] ?? 'SM Cloud IT'))

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-5">
        {{-- Breadcrumb --}}
        <nav class="text-xs text-neutral-500 mb-3 flex flex-wrap items-center gap-1.5">
            <a href="{{ ($storeHomeUrl ?? route('home')) }}" class="hover:text-[#72BF44] font-medium">Home</a>
            <span>/</span>
            <a href="{{ route('store.shop') }}" class="hover:text-[#72BF44] font-medium">Shop</a>
            @if($activeCategory)
                <span>/</span>
                <span class="text-neutral-900 font-bold">{{ $activeCategory->name }}</span>
            @endif
            @if($activeBrand)
                <span>/</span>
                <span class="text-neutral-900 font-bold">{{ $activeBrand->name }}</span>
            @endif
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Left Ryans Filter Sidebar --}}
            <aside class="lg:col-span-3 space-y-3" x-data="{ mobileOpen: false }">
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="lg:hidden w-full h-10 rounded bg-[#0B1F13] text-white text-xs font-bold flex items-center justify-between px-4 cursor-pointer"
                >
                    <span>Filter Products (Price, Category, Brand)</span>
                    <span x-text="mobileOpen ? '▲' : '▼'">▼</span>
                </button>

                <div :class="mobileOpen ? 'block' : 'hidden lg:block'" class="space-y-3">
                    {{-- Price & Availability Filter --}}
                    <form action="{{ route('store.shop') }}" method="GET" class="bg-white rounded border border-neutral-200 p-4 space-y-3">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('subcategory')) <input type="hidden" name="subcategory" value="{{ request('subcategory') }}"> @endif
                        @if(request('brand')) <input type="hidden" name="brand" value="{{ request('brand') }}"> @endif
                        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F13] pb-2 border-b border-neutral-100">
                            Price Range (BDT)
                        </h3>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min Tk" min="0" class="w-full h-9 px-2.5 rounded border border-neutral-300 text-xs focus:outline-none focus:border-[#72BF44]">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Tk" min="0" class="w-full h-9 px-2.5 rounded border border-neutral-300 text-xs focus:outline-none focus:border-[#72BF44]">
                        </div>
                        <label class="flex items-center gap-2 text-xs font-semibold text-neutral-700 cursor-pointer pt-1">
                            <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded border-neutral-300 accent-[#72BF44]">
                            <span>In Stock Only</span>
                        </label>
                        <div class="flex gap-2 pt-1">
                            <button type="submit" class="flex-1 h-8 rounded smc-btn-primary text-xs font-bold transition cursor-pointer">Apply</button>
                            <a href="{{ route('store.shop') }}" class="h-8 px-3 rounded border border-neutral-300 text-neutral-600 hover:bg-neutral-50 text-xs font-semibold flex items-center">Reset</a>
                        </div>
                    </form>

                    {{-- Categories List --}}
                    @if($navCategories->isNotEmpty())
                    <div class="bg-white rounded border border-neutral-200 p-4">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F13] pb-2 mb-2 border-b border-neutral-100">
                            Categories
                        </h3>
                        <ul class="space-y-1 text-xs max-h-72 overflow-y-auto pr-1">
                            <li>
                                <a href="{{ route('store.shop', request()->except(['category', 'subcategory', 'page'])) }}" class="flex items-center justify-between py-1.5 px-2 rounded transition {{ !request('category') ? 'bg-[#0B1F13] text-white font-bold' : 'text-neutral-700 hover:bg-emerald-50 hover:text-[#72BF44]' }}">
                                    <span>All Categories</span>
                                </a>
                            </li>
                            @foreach($navCategories as $cat)
                                @php $isActiveCat = (int) request('category') === (int) $cat->id; @endphp
                                <li>
                                    <a href="{{ route('store.shop', array_merge(request()->except(['subcategory', 'page']), ['category' => $cat->id])) }}" class="flex items-center justify-between py-1.5 px-2 rounded transition {{ $isActiveCat ? 'bg-[#72BF44] text-white font-bold' : 'text-neutral-700 hover:bg-emerald-50 hover:text-[#72BF44]' }}">
                                        <span class="truncate">{{ $cat->name }}</span>
                                        <span class="text-[10px] {{ $isActiveCat ? 'text-white/90' : 'text-neutral-400' }}">({{ $cat->store_count }})</span>
                                    </a>
                                    @if($isActiveCat && $cat->store_subs->isNotEmpty())
                                        <ul class="ml-3 mt-1 space-y-0.5 border-l-2 border-emerald-200 pl-2">
                                            @foreach($cat->store_subs as $sub)
                                                <li>
                                                    <a href="{{ route('store.shop', array_merge(request()->except('page'), ['category' => $cat->id, 'subcategory' => $sub->id])) }}" class="block py-1 text-[11px] {{ (int) request('subcategory') === (int) $sub->id ? 'text-[#72BF44] font-bold' : 'text-neutral-600 hover:text-[#72BF44]' }}">
                                                        {{ $sub->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Brands List --}}
                    @if($sidebarBrands->isNotEmpty())
                    <div class="bg-white rounded border border-neutral-200 p-4">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F13] pb-2 mb-2 border-b border-neutral-100">
                            Brands
                        </h3>
                        <div class="flex flex-wrap gap-1.5 max-h-60 overflow-y-auto">
                            @foreach($sidebarBrands as $br)
                                @php $isActiveBr = (int) request('brand') === (int) $br->id; @endphp
                                <a href="{{ route('store.shop', array_merge(request()->except('page'), ['brand' => $isActiveBr ? null : $br->id])) }}" class="px-2.5 py-1 rounded text-[11px] font-semibold border transition {{ $isActiveBr ? 'bg-[#0B1F13] text-white border-[#0B1F13]' : 'bg-neutral-50 text-neutral-700 border-neutral-200 hover:border-[#72BF44] hover:text-[#72BF44]' }}">
                                    {{ $br->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </aside>

            {{-- Right Product Catalog --}}
            <div class="lg:col-span-9">
                {{-- Top Toolbar --}}
                <div class="bg-white rounded border border-neutral-200 px-4 py-3 mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h1 class="text-base sm:text-lg font-extrabold text-[#0B1F13]">
                            @if($activeCategory)
                                {{ $activeCategory->name }}
                            @elseif($activeBrand)
                                {{ $activeBrand->name }} Products
                            @elseif($search !== '')
                                Search Results for &ldquo;{{ $search }}&rdquo;
                            @else
                                All Tech Products
                            @endif
                        </h1>
                        <p class="text-xs text-neutral-500">Showing {{ $products->count() }} of {{ $products->total() }} live inventory items</p>
                    </div>

                    <form action="{{ route('store.shop') }}" method="GET" class="flex items-center gap-2">
                        @foreach(request()->except(['sort', 'page']) as $k => $v)
                            @if(is_scalar($v))
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <label for="shopSort" class="text-xs font-semibold text-neutral-600 whitespace-nowrap">Sort by:</label>
                        <select id="shopSort" name="sort" onchange="this.form.submit()" class="h-8 px-2.5 rounded border border-neutral-300 bg-white text-xs font-semibold text-neutral-800 focus:outline-none focus:border-[#72BF44]">
                            <option value="featured" @selected($sort === 'featured')>Featured / Latest</option>
                            <option value="deals" @selected($sort === 'deals')>Best Deals</option>
                            <option value="latest" @selected($sort === 'latest')>Newest Arrivals</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                        </select>
                    </form>
                </div>

                @if($products->isEmpty())
                    <div class="bg-white rounded border border-neutral-200 p-12 text-center">
                        <h2 class="text-base font-extrabold text-neutral-900">No matching products found</h2>
                        <p class="text-xs text-neutral-500 mt-1">Try clearing filters or searching with a different keyword.</p>
                        <a href="{{ route('store.shop') }}" class="inline-flex mt-4 px-5 py-2 rounded smc-btn-primary text-xs font-bold">Reset Filters</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                        @foreach($products as $product)
                            @include('website.partials.product-card', ['product' => $product, 'variant' => 'catalog'])
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="mt-6 flex justify-center">
                            <div class="bg-white rounded border border-neutral-200 px-3 py-2 flex items-center gap-1.5 text-xs">
                                @if($products->onFirstPage())
                                    <span class="px-3 py-1.5 rounded bg-neutral-100 text-neutral-400 font-semibold">&lsaquo; Prev</span>
                                @else
                                    <a href="{{ $products->previousPageUrl() }}" class="px-3 py-1.5 rounded bg-[#0B1F13] text-white font-semibold hover:bg-[#72BF44]">&lsaquo; Prev</a>
                                @endif
                                <span class="px-3 py-1.5 font-bold text-neutral-700">Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>
                                @if($products->hasMorePages())
                                    <a href="{{ $products->nextPageUrl() }}" class="px-3 py-1.5 rounded bg-[#0B1F13] text-white font-semibold hover:bg-[#72BF44]">Next &rsaquo;</a>
                                @else
                                    <span class="px-3 py-1.5 rounded bg-neutral-100 text-neutral-400 font-semibold">Next &rsaquo;</span>
                                @endif
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
