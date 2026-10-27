@extends('storefront.layout')

@section('title', ($page?->meta_title ?: 'সাইটম্যাপ (Sitemap)') . ' — ' . $storeName)
@section('meta_description', $page?->meta_description ?: 'ওয়েবসাইটের সকল পেজ, ক্যাটালগ ও লিংকের পূর্ণাঙ্গ সাইটম্যাপ।')

@section('content')
    <div class="bg-gradient-to-r from-slate-900 via-brand-900 to-indigo-950 text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-[1240px] mx-auto text-center space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-amber-300 text-xs font-bold border border-white/15">
                <span class="material-symbols-outlined text-[16px]">account_tree</span>
                <span>সাইট ডিরেক্টরি</span>
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">স্টোর সাইটম্যাপ (Website Sitemap)</h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto">আমাদের স্টোরের সকল পেজ ও প্রোডাক্ট ক্যাটালগের সরাসরি লিংক তালিকা।</p>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Col 1: Store Main Pages -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                    <span class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[18px]">home</span>
                    </span>
                    <h3 class="font-extrabold text-slate-900 text-base">প্রধান পেজসমূহ (Main)</h3>
                </div>
                <ul class="space-y-3 text-xs font-semibold text-slate-600">
                    <li>
                        <a href="{{ route('store.home', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>স্টোর হোমপেজ</span>
                            <span class="text-slate-400 font-mono text-[10px]">/store/{{ $shopSlug }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('store.categories', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>সকল ক্যাটাগরি তালিকা</span>
                            <span class="text-slate-400 font-mono text-[10px]">/categories</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('store.cart', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>শপিং কার্ট পেজ</span>
                            <span class="text-slate-400 font-mono text-[10px]">/cart</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('store.checkout', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>ক্যাশ অন ডেলিভারি চেকআউট</span>
                            <span class="text-slate-400 font-mono text-[10px]">/checkout</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 2: Support & Company -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[18px]">support_agent</span>
                    </span>
                    <h3 class="font-extrabold text-slate-900 text-base">সাপোর্ট ও পরিচিতি</h3>
                </div>
                <ul class="space-y-3 text-xs font-semibold text-slate-600">
                    <li>
                        <a href="{{ route('store.about', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>আমাদের সম্পর্কে</span>
                            <span class="text-slate-400 font-mono text-[10px]">/about-us</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('store.contact', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>যোগাযোগ ও হেল্পলাইন</span>
                            <span class="text-slate-400 font-mono text-[10px]">/contact</span>
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ $storePhone }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>সরাসরি কল: {{ $storePhone }}</span>
                            <span class="text-emerald-600 font-bold text-[10px]">Active</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 3: Legal & Policies -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[18px]">gavel</span>
                    </span>
                    <h3 class="font-extrabold text-slate-900 text-base">আইনি ও পলিসি</h3>
                </div>
                <ul class="space-y-3 text-xs font-semibold text-slate-600">
                    <li>
                        <a href="{{ route('store.privacy', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>গোপনীয়তা নীতি (Privacy Policy)</span>
                            <span class="text-slate-400 font-mono text-[10px]">/privacy-policy</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('store.terms', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors">
                            <span>শর্তাবলি ও রিটার্ন পলিসি</span>
                            <span class="text-slate-400 font-mono text-[10px]">/terms-conditions</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('store.sitemap', $shopSlug) }}" class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 hover:text-brand-600 transition-colors text-brand-600 font-bold">
                            <span>ওয়েবসাইট সাইটম্যাপ</span>
                            <span class="text-brand-600 font-mono text-[10px]">/sitemap</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
@endsection
