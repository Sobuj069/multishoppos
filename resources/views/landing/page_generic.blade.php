@extends('landing.layout')

@php
    $pageTitle = $page->meta_title ?: ($page->title ?? 'Legal Information');
    $metaDesc = $page->meta_description ?: ($page->subtitle ?? 'Official information and policies.');
@endphp

@section('title', $pageTitle . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $metaDesc)

@section('content')
    <!-- Page Header Hero -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            @if(!empty($page->badge))
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    <span>{{ $page->badge }}</span>
                </div>
            @endif
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                {{ $page->title }}
            </h1>
            @if(!empty($page->subtitle))
                <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                    {{ $page->subtitle }}
                </p>
            @endif
            
            <div class="flex items-center justify-center gap-4 mt-4 text-xs text-on-surface-variant">
                <span><i class="far fa-calendar-alt mr-1"></i> সর্বশেষ আপডেট: {{ $page->getSetting('last_updated', date('F Y')) }}</span>
                <span>•</span>
                <span><i class="far fa-check-circle text-emerald-600 mr-1"></i> অফিসিয়াল সংস্করণ</span>
            </div>
        </div>
    </section>

    <!-- Main Content Body -->
    <section class="w-full py-12 sm:py-16 bg-surface">
        <div class="max-w-[900px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-surface-card p-6 sm:p-10 rounded-2xl border border-border-subtle shadow-sm prose prose-slate max-w-none">
                @if(!empty($page->content))
                    <div class="text-sm sm:text-base text-on-surface-variant leading-relaxed space-y-4">
                        {!! nl2br(e($page->content)) !!}
                    </div>
                @else
                    <p class="text-on-surface-variant text-center py-8">এই পেজের কোনো অতিরিক্ত কনটেন্ট এখনো যুক্ত করা হয়নি।</p>
                @endif
            </div>

            <!-- Back & Contact CTA -->
            <div class="mt-8 p-6 rounded-2xl bg-surface-container-low border border-border-subtle flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h4 class="font-bold text-on-surface text-base">কোনো প্রশ্ন বা জিজ্ঞাসা আছে?</h4>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-0">আমাদের সাপোর্ট টিম ২৪/৭ আপনাকে সহায়তা করতে প্রস্তুত।</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('landing') }}" class="px-4 py-2 rounded-xl border border-border-subtle text-xs sm:text-sm font-bold text-on-surface hover:bg-surface-card transition-colors">
                        হোমে ফিরে যান
                    </a>
                    <a href="{{ route('landing.contact') }}" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-bold shadow-sm hover:opacity-95 transition-opacity">
                        যোগাযোগ করুন
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
