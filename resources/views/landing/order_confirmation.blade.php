@extends('landing.layout')

@php
    $pageTitle = $page->meta_title ?: ($page->title ?? 'Order Confirmation');
    $metaDesc = $page->meta_description ?: ($page->subtitle ?? 'Your order has been confirmed successfully.');
    $settings = $page->settings_json ?? [];
    $orderNumber = $orderId ?? ('POS-' . date('Ymd') . '-' . rand(1000, 9999));
@endphp

@section('title', $pageTitle . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $metaDesc)

@section('content')
    <section class="w-full py-12 sm:py-20 bg-surface min-h-[75vh] flex items-center justify-center">
        <div class="max-w-[700px] w-full mx-auto px-4 sm:px-6">
            
            <div class="bg-surface-card rounded-3xl border border-border-subtle p-6 sm:p-10 shadow-xl text-center space-y-6">
                
                <!-- Success Animated Icon -->
                <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto shadow-inner animate-bounce">
                    <span class="material-symbols-outlined text-[48px]">check_circle</span>
                </div>

                <!-- Thank You Headline & Subtitle -->
                <div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary-fixed text-primary border border-primary/20 uppercase tracking-wider">
                        ORDER CONFIRMED
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight mt-3">
                        {{ $settings['thank_you_title'] ?? 'অভিনন্দন! আপনার অর্ডারটি সফল হয়েছে 🎉' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-on-surface-variant max-w-lg mx-auto mt-2 leading-relaxed">
                        {{ $settings['thank_you_subtitle'] ?? 'আমাদের কাস্টমার কেয়ার প্রতিনিধি শীঘ্রই আপনার নাম্বারে কল করে অর্ডার কনফার্ম করবেন।' }}
                    </p>
                </div>

                <!-- Order Reference Number -->
                <div class="p-4 rounded-2xl bg-surface-container-low border border-border-subtle inline-block max-w-md w-full">
                    <div class="text-xs text-on-surface-variant font-medium">আপনার অর্ডার ট্র্যাকিং নাম্বার (Order ID):</div>
                    <div class="text-xl sm:text-2xl font-black text-primary font-mono tracking-wider mt-1">
                        {{ $orderNumber }}
                    </div>
                    <div class="text-[11px] text-emerald-700 font-bold mt-1">
                        <i class="fas fa-check mr-1"></i> ক্যাশ অন ডেলিভারি মোড সক্রিয়
                    </div>
                </div>

                <!-- Tracking Steps Timeline -->
                <div class="text-left pt-4 border-t border-border-subtle">
                    <div class="text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-4 text-center">অর্ডার ডেলিভারি অগ্রগতি:</div>
                    
                    <div class="grid grid-cols-4 gap-2 text-center text-[10px] sm:text-xs">
                        <div class="space-y-1">
                            <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center mx-auto text-xs font-bold">1</div>
                            <div class="font-bold text-emerald-700">অর্ডার গৃহীত</div>
                            <div class="text-[9px] text-on-surface-variant">সম্পন্ন</div>
                        </div>
                        <div class="space-y-1">
                            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center mx-auto text-xs font-bold">2</div>
                            <div class="font-bold text-primary">প্যাকিং</div>
                            <div class="text-[9px] text-primary">চলমান</div>
                        </div>
                        <div class="space-y-1">
                            <div class="w-8 h-8 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center mx-auto text-xs font-bold">3</div>
                            <div class="font-bold text-on-surface-variant">কুরিয়ার হস্তান্তর</div>
                            <div class="text-[9px] text-on-surface-variant">অপেক্ষমান</div>
                        </div>
                        <div class="space-y-1">
                            <div class="w-8 h-8 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center mx-auto text-xs font-bold">4</div>
                            <div class="font-bold text-on-surface-variant">হোম ডেলিভারি</div>
                            <div class="text-[9px] text-on-surface-variant">২-৩ দিন</div>
                        </div>
                    </div>
                </div>

                <!-- Support Channels -->
                <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <div class="text-left">
                        <div class="font-bold text-on-surface">কোনো তথ্য পরিবর্তনের প্রয়োজন হলে:</div>
                        <div class="text-on-surface-variant">হেল্পলাইন: {{ $settings['support_phone'] ?? '01721551970' }}</div>
                    </div>
                    @php
                        $waNum = $settings['support_whatsapp'] ?? '01721551970';
                        $cleanWa = preg_replace('/[^0-9]/', '', $waNum);
                        if (!str_starts_with($cleanWa, '880') && str_starts_with($cleanWa, '0')) {
                            $cleanWa = '88' . $cleanWa;
                        }
                    @endphp
                    <a href="https://wa.me/{{ $cleanWa }}?text={{ urlencode('হ্যালো, আমার অর্ডার নম্বর: ' . $orderNumber) }}" target="_blank" class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold flex items-center gap-1.5 shrink-0 hover:bg-emerald-700 transition-colors">
                        <i class="fab fa-whatsapp text-sm"></i>
                        <span>WhatsApp এ যোগাযোগ</span>
                    </a>
                </div>

                <!-- Back to Shop Button -->
                <div class="pt-2">
                    <a href="{{ $settings['continue_shopping_url'] ?? '/' }}" class="inline-block px-8 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm shadow-md hover:opacity-95 transition-opacity">
                        {{ $settings['continue_shopping_text'] ?? 'হোমপেজে ফিরে যান' }}
                    </a>
                </div>

            </div>

        </div>
    </section>
@endsection
