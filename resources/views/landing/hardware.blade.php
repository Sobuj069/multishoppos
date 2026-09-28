@extends('landing.layout')

@section('title', 'POS Hardware & Devices Marketplace — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', '100% authentic POS Thermal Printers, 2D Barcode Scanners, Cash Drawers, and Paper Rolls with 1-year replacement warranty and Cash on Delivery in Bangladesh.')

@section('content')
    <!-- Page Header Hero -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-fixed text-secondary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">shopping_bag</span>
                <span>AUTHENTIC POS HARDWARE &amp; ACCESSORIES</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                সুপারশপ ও রিটেইল <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">পিওএস হার্ডওয়্যার ও ডিভাইস</span>
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                ১০০% অরিজিনাল ব্র্যান্ডের পিওএস প্রিন্টার, বারকোড স্ক্যানার, টাচ টার্মিনাল, ক্যাশ ড্রয়ার ও রোল পেপার কিনুন সরাসরি ওয়ারেন্টি ও সারা দেশে ক্যাশ অন ডেলিভারি সুবিধায়।
            </p>
        </div>
    </section>

    <!-- ================= POS HARDWARE & ACCESSORIES STORE MARKETPLACE ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface" id="hardware-section">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Trust Badges Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 mb-8 sm:mb-12">
                <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                    <span class="material-symbols-outlined text-primary text-[20px] sm:text-[28px] shrink-0">verified</span>
                    <div>
                        <p class="text-[11px] sm:text-sm font-bold text-on-surface">১০০% অরিজিনাল</p>
                        <p class="text-[9px] sm:text-xs text-on-surface-variant">ব্র্যান্ড নিউ অফিসিয়াল পণ্য</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                    <span class="material-symbols-outlined text-tertiary text-[20px] sm:text-[28px] shrink-0">local_shipping</span>
                    <div>
                        <p class="text-[11px] sm:text-sm font-bold text-on-surface">ক্যাশ অন ডেলিভারি</p>
                        <p class="text-[9px] sm:text-xs text-on-surface-variant">সারা দেশে হোম ডেলিভারি</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                    <span class="material-symbols-outlined text-secondary-container text-[20px] sm:text-[28px] shrink-0">shield</span>
                    <div>
                        <p class="text-[11px] sm:text-sm font-bold text-on-surface">১ বছর ওয়ারেন্টি</p>
                        <p class="text-[9px] sm:text-xs text-on-surface-variant">অফিসিয়াল রিপ্লেসমেন্ট</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 p-2.5 sm:p-4 rounded-xl bg-surface-card border border-border-subtle shadow-xs">
                    <span class="material-symbols-outlined text-indigo-electric text-[20px] sm:text-[28px] shrink-0">settings_suggest</span>
                    <div>
                        <p class="text-[11px] sm:text-sm font-bold text-on-surface">ফ্রি সেটআপ সাপোর্ট</p>
                        <p class="text-[9px] sm:text-xs text-on-surface-variant">প্লাগ অ্যান্ড প্লে গাইড</p>
                    </div>
                </div>
            </div>

            <!-- Hardware Products Dynamic Responsive Grid (2 cols on mobile, 4 on desktop) -->
            @php
                $hardwareProducts = $products ?? get_landing_hardware_products();
                $cleanPhone = preg_replace('/[^0-9]/', '', $primaryPhone ?? '01721551970');
            @endphp
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-6">
                @foreach($hardwareProducts as $item)
                @if($item['is_active'] ?? true)
                @php
                    $salePrice = (float)($item['price'] ?? 0);
                    $regPrice = (float)($item['regular_price'] ?? ($salePrice * 1.2));
                    $saveAmt = max(0, $regPrice - $salePrice);
                    $imgSrc = (!empty($item['image']) && file_exists(public_path($item['image'])))
                        ? asset($item['image'])
                        : asset('backend/images/hardware/pos_thermal_printer.jpg');
                @endphp
                <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group">
                    <div>
                        <div class="relative overflow-hidden rounded-lg sm:rounded-xl bg-white border border-slate-100 mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3 shadow-xs">
                            @if(!empty($item['badge_left']))
                                <div class="absolute top-1.5 sm:top-2 left-1.5 sm:left-2 w-8 h-8 sm:w-11 sm:h-11 rounded-full aspect-square bg-gradient-to-tr from-orange-600 to-amber-500 text-white flex flex-col items-center justify-center text-center p-0.5 shadow-md border border-white/80 z-10">
                                    <span class="text-[7px] sm:text-[9px] font-extrabold leading-[1.05] line-clamp-2 px-0.5 drop-shadow-xs">{{ $item['badge_left'] }}</span>
                                </div>
                            @endif
                            @if(!empty($item['badge_right']))
                                @php
                                    $badgeRight = trim($item['badge_right']);
                                    $isPreOrder = str_contains(mb_strtolower($badgeRight), 'প্রি') || str_contains(strtolower($badgeRight), 'pre');
                                @endphp
                                @if($isPreOrder)
                                    <div class="absolute top-1.5 sm:top-2 right-1.5 sm:right-2 w-8 h-8 sm:w-11 sm:h-11 rounded-full aspect-square bg-gradient-to-tr from-amber-500 to-yellow-400 text-slate-900 flex flex-col items-center justify-center text-center p-0.5 shadow-md border border-white/80 z-10">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-900 animate-ping mb-0.5 hidden sm:block"></span>
                                        <span class="text-[7px] sm:text-[9px] font-extrabold leading-[1.05] line-clamp-2 px-0.5">{{ $badgeRight }}</span>
                                    </div>
                                @else
                                    <div class="absolute top-1.5 sm:top-2 right-1.5 sm:right-2 w-8 h-8 sm:w-11 sm:h-11 rounded-full aspect-square bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex flex-col items-center justify-center text-center p-0.5 shadow-md border border-white/80 z-10">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse mb-0.5 hidden sm:block"></span>
                                        <span class="text-[7px] sm:text-[9px] font-extrabold leading-[1.05] line-clamp-2 px-0.5 drop-shadow-xs">{{ $badgeRight }}</span>
                                    </div>
                                @endif
                            @endif
                            <img alt="{{ $item['name_bn'] }}" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ $imgSrc }}" loading="lazy"/>
                        </div>
                        <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">{{ $item['category_bn'] ?? 'পিওএস হার্ডওয়্যার' }}</p>
                        <h3 class="text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 h-8 sm:h-auto">{{ $item['name_bn'] }}</h3>
                        <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">{{ $item['specs_bn'] ?? '' }}</p>
                        <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                            <span class="text-xs sm:text-lg font-bold text-primary">৳ {{ number_format($salePrice, 0) }}</span>
                            @if($regPrice > $salePrice)
                                <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ {{ number_format($regPrice, 0) }}</span>
                                <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ {{ number_format($saveAmt, 0) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                        <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity" onclick="openOrderModal('{{ addslashes($item['name_bn']) }}', '{{ (int)$salePrice }}')">
                            অর্ডার করুন
                        </button>
                        <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-surface-container transition-colors" href="https://wa.me/{{ $cleanPhone }}?text=আমি%20{{ urlencode($item['name_bn']) }}%20অর্ডার%20করতে%20চাই" target="_blank">
                            <span class="material-symbols-outlined text-[13px] sm:text-[16px] text-tertiary">chat</span> WhatsApp
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            <!-- Hardware Consultation CTA Bar -->
            <div class="mt-8 sm:mt-12 p-4 sm:p-6 lg:p-8 rounded-2xl bg-surface-container-low border border-border-subtle flex flex-col md:flex-row items-center justify-between gap-5 sm:gap-6">
                <div class="flex items-center gap-3.5 sm:gap-4 text-center md:text-left flex-col md:flex-row">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-primary text-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[28px] sm:text-[32px]">headset_mic</span>
                    </div>
                    <div>
                        <h4 class="text-base sm:text-lg lg:text-xl text-on-surface font-bold font-headline">
                            আপনার দোকানের জন্য কোন হার্ডওয়্যারটি উপযুক্ত বুঝতে পারছেন না?
                        </h4>
                        <p class="text-xs sm:text-sm text-on-surface-variant mt-1">
                            আমাদের পিওএস বিশেষজ্ঞ টিমের সাথে সরাসরি কথা বলে আপনার বাজেটের সেরা প্যাকেজটি বেছে নিন।
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0 flex-col sm:flex-row w-full md:w-auto">
                    <a class="w-full sm:w-auto justify-center px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-tertiary text-on-tertiary text-xs sm:text-sm font-bold flex items-center gap-2 hover:bg-tertiary-container transition-colors shadow-xs" href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20পিওএস%20হার্ডওয়্যার%20প্যাকেজ%20সম্পর্কে%20জানতে%20চাই" target="_blank">
                        <span class="material-symbols-outlined text-[18px]">chat</span> WhatsApp কনসালটেশন
                    </a>
                    <a class="w-full sm:w-auto justify-center px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl bg-surface-card text-on-surface text-xs sm:text-sm font-bold flex items-center gap-2 shadow-xs border border-border-subtle hover:bg-surface-container-high transition-colors" href="tel:{{ $cleanPhone }}">
                        <span class="material-symbols-outlined text-[18px] text-primary">call</span> কল: {{ $primaryPhone }}
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= FINAL HIGH-CONVERSION CTA BANNER ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-gradient-to-r from-primary via-indigo-electric to-primary-container text-on-primary">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6">
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight font-headline">
                Complete POS Hardware Bundle with 1-Year Warranty
            </h2>
            <p class="text-sm sm:text-base md:text-lg max-w-2xl mx-auto opacity-90 leading-relaxed px-2">
                Order full hardware setup today and receive free remote installation &amp; courier doorstep delivery.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4">
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface-card text-primary font-bold text-sm sm:text-base hover:bg-surface transition-colors shadow-lg hover:shadow-2xl" href="{{ route('saas.signup') }}">
                    Start 14-Day Free Trial
                </a>
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-secondary-container text-on-secondary font-bold text-sm sm:text-base hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20order%20hardware" target="_blank">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection
