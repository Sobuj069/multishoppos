@extends('landing.layout')

@php
    $pageTitle = $page->meta_title ?: ($page->title ?? 'Sitemap');
    $metaDesc = $page->meta_description ?: ($page->subtitle ?? 'Visual sitemap of all pages, categories and products.');
@endphp

@section('title', $pageTitle . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $metaDesc)

@section('content')
    <!-- Sitemap Header -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-10 border-b border-border-subtle/80">
        <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">sitemap</span>
                <span>WEBSITE DIRECTORY</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-on-surface tracking-tight font-headline">
                {{ $page->title }}
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant max-w-xl mx-auto mt-2">
                {{ $page->subtitle }}
            </p>
        </div>
    </section>

    <!-- Sitemap Tree Grid -->
    <section class="w-full py-12 bg-surface">
        <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                
                <!-- 1. Main Navigation Pages -->
                <div class="bg-surface-card rounded-2xl border border-border-subtle p-6 shadow-sm">
                    <h3 class="font-bold text-on-surface text-base pb-3 border-b border-border-subtle flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-primary">navigation</span>
                        <span>প্রধান পেজসমূহ</span>
                    </h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm">
                        <li><a href="{{ route('landing') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> হোম / ল্যান্ডিং পেজ</a></li>
                        <li><a href="{{ route('landing.categories') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> প্রোডাক্ট ক্যাটাগরি</a></li>
                        <li><a href="{{ route('landing.hardware') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> পিওএস হার্ডওয়্যার ডিভাইস</a></li>
                        <li><a href="{{ route('landing.solutions') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> সলিউশনসমূহ</a></li>
                        <li><a href="{{ route('landing.features') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> ফিচার ও সুবিধাসমূহ</a></li>
                        <li><a href="{{ route('landing.pricing') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> সফটওয়্যার প্যাকেজ ও প্রাইসিং</a></li>
                        <li><a href="{{ route('landing.contact') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> যোগাযোগ ও সাপোর্ট</a></li>
                    </ul>
                </div>

                <!-- 2. Store & Ordering Flow -->
                <div class="bg-surface-card rounded-2xl border border-border-subtle p-6 shadow-sm">
                    <h3 class="font-bold text-on-surface text-base pb-3 border-b border-border-subtle flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-primary">shopping_bag</span>
                        <span>স্টোর ও কেনাকাটা পেজ</span>
                    </h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm">
                        <li><a href="{{ route('landing.cart') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> শপিং কার্ট (Shopping Cart)</a></li>
                        <li><a href="{{ route('landing.checkout') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> ক্যাশ অন ডেলিভারি চেকআউট</a></li>
                        <li><a href="{{ route('landing.order.confirmation') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> অর্ডার কনফার্মেশন ও ট্র্যাকিং</a></li>
                        <li><a href="{{ route('saas.signup') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> ১৪ দিনের ফ্রি ট্রায়াল রেজিস্ট্রেশন</a></li>
                        <li><a href="{{ route('login') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> মার্চেন্ট / ক্লায়েন্ট লগইন</a></li>
                    </ul>
                </div>

                <!-- 3. Legal & Company Policies -->
                <div class="bg-surface-card rounded-2xl border border-border-subtle p-6 shadow-sm">
                    <h3 class="font-bold text-on-surface text-base pb-3 border-b border-border-subtle flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-primary">policy</span>
                        <span>নীতিমালা ও প্রতিষ্ঠান</span>
                    </h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm">
                        <li><a href="{{ route('landing.privacy') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> গোপনীয়তা নীতি (Privacy Policy)</a></li>
                        <li><a href="{{ route('landing.terms') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> ব্যবহারের শর্তাবলি ও রিটার্ন পলিসি</a></li>
                        <li><a href="{{ route('landing.about') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-primary"></i> আমাদের সম্পর্কে (About Us)</a></li>
                        <li><a href="{{ url('/sitemap.xml') }}" target="_blank" class="text-primary font-bold hover:underline flex items-center gap-2"><i class="fas fa-code text-[10px]"></i> XML Sitemap (Search Engines) ↗</a></li>
                    </ul>
                </div>

            </div>

        </div>
    </section>
@endsection
