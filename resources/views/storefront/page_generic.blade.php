@extends('storefront.layout')

@section('title', ($page?->meta_title ?: $page?->title) . ' — ' . $storeName)
@section('meta_description', $page?->meta_description ?: $page?->subtitle)

@section('content')
    <!-- Page Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-brand-900 to-indigo-950 text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-[900px] mx-auto text-center space-y-3">
            @if($page?->badge)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-amber-300 text-xs font-bold border border-white/15">
                    <span class="material-symbols-outlined text-[16px]">info</span>
                    <span>{{ $page->badge }}</span>
                </span>
            @endif
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">{{ $page?->title }}</h1>
            @if($page?->subtitle)
                <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto leading-relaxed">{{ $page->subtitle }}</p>
            @endif
        </div>
    </div>

    <!-- Content Card -->
    <div class="max-w-[900px] mx-auto px-4 py-12">
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-12 shadow-sm space-y-6">
            
            <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed text-sm sm:text-base space-y-4">
                @if(!empty($page?->content))
                    {!! \Illuminate\Support\Str::markdown($page->content) !!}
                @else
                    <p class="text-slate-400">এই পেজের কোনো কনটেন্ট এখনও যুক্ত করা হয়নি। ড্যাশবোর্ডের কনটেন্ট মডিউল থেকে কনটেন্ট যুক্ত করুন।</p>
                @endif
            </div>

            <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <div>সর্বশেষ আপডেট: {{ $page?->updated_at ? $page->updated_at->format('d M, Y') : date('d M, Y') }}</div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('store.contact', $shopSlug) }}" class="text-brand-600 font-bold hover:underline">যোগাযোগ করুন</a>
                    <span>•</span>
                    <a href="{{ route('store.home', $shopSlug) }}" class="text-brand-600 font-bold hover:underline">স্টোর হোমপেজ</a>
                </div>
            </div>

        </div>
    </div>
@endsection
