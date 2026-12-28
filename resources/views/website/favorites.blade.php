@extends('website.layouts.tech')

@section('title', 'My Favorites — ' . ($brand['company_name'] ?? 'SM Cloud IT'))

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">My Favorites ({{ $favProducts->count() }})</h1>
            <a href="{{ route('store.shop') }}" class="text-xs font-bold smc-text-primary hover:underline pb-1.5">Browse All Products &rsaquo;</a>
        </div>

        @if($favProducts->isEmpty())
            <div class="bg-white rounded border border-neutral-200 p-12 text-center">
                <h2 class="text-lg font-extrabold text-neutral-900">No favorite products saved yet</h2>
                <p class="text-xs text-neutral-500 mt-1">Click the heart icon on any product card to bookmark it here.</p>
                <a href="{{ route('store.shop') }}" class="inline-flex mt-4 px-5 py-2 rounded smc-btn-primary text-xs font-bold">Explore Store</a>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach($favProducts as $product)
                    @include('website.partials.product-card', ['product' => $product, 'variant' => 'home'])
                @endforeach
            </div>
        @endif
    </div>
@endsection
