@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $thankTitle = $settings['thank_you_title'] ?? 'অভিনন্দন! আপনার অর্ডারটি সফল হয়েছে 🎉';
    $thankSubtitle = $settings['thank_you_subtitle'] ?? 'আমাদের কাস্টমার কেয়ার প্রতিনিধি শীঘ্রই আপনার নাম্বারে কল করে অর্ডার কনফার্ম করবেন।';
    $supportPhone = $settings['support_phone'] ?? $storePhone;
    $supportWa = $settings['support_whatsapp'] ?? $storePhone;
@endphp

@section('title', 'অর্ডার কনফার্মেশন — ' . $storeName)

@section('content')
    <div class="max-w-[760px] mx-auto px-4 py-12 sm:py-16">
        
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 text-center space-y-6 shadow-sm">
            
            <!-- Success Animated/Styled Icon -->
            <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-inner">
                <span class="material-symbols-outlined text-[44px]">check_circle</span>
            </div>

            <!-- Title & Subtitle -->
            <div class="space-y-2">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    {{ $thankTitle }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto">
                    {{ $thankSubtitle }}
                </p>
            </div>

            <!-- Order Tracking ID Box -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 inline-block text-left max-w-md w-full">
                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">আপনার অর্ডার আইডি (Order ID):</div>
                <div class="flex items-center justify-between gap-3">
                    <span class="font-mono text-xl sm:text-2xl font-black text-brand-700 select-all">{{ $orderId }}</span>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $orderId }}'); alert('অর্ডার নম্বর কপি করা হয়েছে!');" class="px-3 py-1 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 transition-colors shadow-2xs">
                        কপি করুন
                    </button>
                </div>
            </div>

            <!-- 4-Step Delivery Status Tracker -->
            <div class="pt-4 border-t border-slate-100 text-left">
                <h4 class="font-extrabold text-slate-900 text-sm mb-4 text-center">পরবর্তী ডেলিভারি ধাপসমূহ:</h4>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-center">
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                        <div class="w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center mx-auto mb-1.5 text-xs font-bold">✓</div>
                        <div class="font-bold text-xs text-emerald-900">অর্ডার গ্রহণ সম্পন্ন</div>
                        <div class="text-[10px] text-emerald-700">সিস্টেমে এন্ট্রি হয়েছে</div>
                    </div>
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200">
                        <div class="w-7 h-7 rounded-full bg-amber-500 text-white flex items-center justify-center mx-auto mb-1.5 text-xs font-bold">২</div>
                        <div class="font-bold text-xs text-amber-900">ফোন কল কনফার্মেশন</div>
                        <div class="text-[10px] text-amber-700">শীঘ্রই কল পাবেন</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="w-7 h-7 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center mx-auto mb-1.5 text-xs font-bold">৩</div>
                        <div class="font-bold text-xs text-slate-700">প্যাকিং ও কুরিয়ার</div>
                        <div class="text-[10px] text-slate-500">পার্সেল হ্যান্ডওভার</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="w-7 h-7 rounded-full bg-slate-300 text-slate-700 flex items-center justify-center mx-auto mb-1.5 text-xs font-bold">৪</div>
                        <div class="font-bold text-xs text-slate-700">ক্যাশ অন ডেলিভারি</div>
                        <div class="text-[10px] text-slate-500">হাতে পেয়ে পেমেন্ট</div>
                    </div>
                </div>
            </div>

            <!-- Customer Support Contact Box -->
            <div class="p-4 rounded-2xl bg-indigo-50/70 border border-indigo-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-left">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[28px] text-brand-600">headset_mic</span>
                    <div>
                        <div class="font-bold text-xs text-slate-900">জরুরি প্রয়োজনে বা ঠিকানা পরিবর্তনে কল করুন:</div>
                        <div class="text-xs text-slate-600 font-semibold">{{ $supportPhone }}</div>
                    </div>
                </div>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $supportWa) }}" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition-colors flex items-center gap-1.5 shadow-xs shrink-0">
                    <i class="fab fa-whatsapp"></i>
                    <span>হোয়াটসঅ্যাপ সাপোর্ট</span>
                </a>
            </div>

            <!-- Back to Home Action -->
            <div class="pt-2">
                <a href="{{ route('store.home', $shopSlug) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-md transition-all">
                    <span class="material-symbols-outlined text-[16px]">home</span>
                    <span>আরও কেনাকাটা করুন (Back to Store)</span>
                </a>
            </div>

        </div>

    </div>
@endsection
