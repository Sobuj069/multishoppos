@extends('landing.layout')

@php
    $salePrice = (float)($product['price'] ?? 0);
    $regPrice = (float)($product['regular_price'] ?? ($salePrice * 1.2));
    $saveAmt = max(0, $regPrice - $salePrice);
    $discountPercent = $regPrice > 0 ? round(($saveAmt / $regPrice) * 100) : 0;
    
    $mainImg = (!empty($product['image']) && file_exists(public_path($product['image'])))
        ? asset($product['image'])
        : asset('backend/images/hardware/pos_thermal_printer.jpg');

    // Build gallery images list (supports main image + dynamic angles/views)
    $galleryImages = [];
    if (!empty($product['gallery_images']) && is_array($product['gallery_images'])) {
        foreach ($product['gallery_images'] as $gImg) {
            if (!empty($gImg)) {
                $galleryImages[] = str_starts_with($gImg, 'http') ? $gImg : asset($gImg);
            }
        }
    }
    if (empty($galleryImages)) {
        $galleryImages[] = $mainImg;
    }

    $productNameBn = $product['name_bn'] ?? 'পিওএস হার্ডওয়্যার';
    $productNameEn = $product['name_en'] ?? $productNameBn;
    $categoryBn = $product['category_bn'] ?? 'পিওএস হার্ডওয়্যার';
    $specsBn = $product['specs_bn'] ?? '';
    $badgeLeft = $product['badge_left'] ?? 'বেস্ট সেলার';
    $badgeRight = $product['badge_right'] ?? 'ইন স্টক';
    $productSlug = $product['slug'] ?? ($product['id'] ?? 'pos-hardware');
    $currentUrl = url()->current();
@endphp

@section('title', $productNameBn . ' — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', $productNameBn . ' (' . $productNameEn . ') — ' . ($specsBn ?: 'সরাসরি অফিসিয়াল ১ বছরের রিপ্লেসমেন্ট ওয়ারেন্টি ও সারা দেশে ক্যাশ অন ডেলিভারি সুবিধায় কিনুন।'))

@section('content')
    <!-- ================= BREADCRUMB NAVIGATION ================= -->
    <div class="w-full bg-surface-container-low/60 border-b border-border-subtle py-3 sm:py-4">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-on-surface-variant flex-wrap">
                <a href="{{ route('landing') }}" class="hover:text-primary transition-colors flex items-center gap-1 font-medium">
                    <span class="material-symbols-outlined text-[16px]">home</span> হোম
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('landing.hardware') }}" class="hover:text-primary transition-colors font-medium">
                    পিওএস হার্ডওয়্যার মার্কেটপ্লেস
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-500 font-medium line-clamp-1">{{ $categoryBn }}</span>
                <span class="text-slate-300">/</span>
                <span class="text-primary font-bold line-clamp-1">{{ $productNameBn }}</span>
            </nav>
        </div>
    </div>

    <!-- ================= MAIN PRODUCT DETAIL HERO ================= -->
    <section class="w-full py-6 sm:py-10 lg:py-14 bg-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                <!-- ================= LEFT COLUMN: MULTI-IMAGE GALLERY & LIGHTBOX ================= -->
                <div class="lg:col-span-6 space-y-4">
                    <div class="sticky top-24">
                        <!-- Main Large High-Res Image Viewport -->
                        <div class="relative overflow-hidden rounded-2xl bg-white border border-border-subtle shadow-md p-4 sm:p-8 flex items-center justify-center min-h-[320px] sm:min-h-[440px] group cursor-zoom-in"
                             onclick="openImageLightbox()">
                            
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 sm:top-4 sm:left-4 flex flex-col gap-2 z-10">
                                @if(!empty($badgeLeft))
                                    <span class="px-3 py-1.5 rounded-full bg-gradient-to-r from-orange-600 to-amber-500 text-white text-[11px] sm:text-xs font-black shadow-md uppercase tracking-wider">
                                        {{ $badgeLeft }}
                                    </span>
                                @endif
                                @if($discountPercent > 0)
                                    <span class="px-3 py-1 rounded-full bg-secondary text-on-secondary text-[11px] sm:text-xs font-bold shadow-xs">
                                        {{ $discountPercent }}% ছাড়
                                    </span>
                                @endif
                            </div>

                            <div class="absolute top-3 right-3 sm:top-4 sm:right-4 z-10">
                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] sm:text-xs font-bold flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    {{ $badgeRight }}
                                </span>
                            </div>

                            <!-- Main Image with Smooth Zoom Transition -->
                            <img id="mainProductDisplayImg" 
                                 src="{{ $galleryImages[0] }}" 
                                 alt="{{ $productNameBn }}" 
                                 class="max-h-[280px] sm:max-h-[380px] w-auto object-contain transition-transform duration-300 group-hover:scale-105" />

                            <!-- Zoom hint icon -->
                            <div class="absolute bottom-3 right-3 p-2 rounded-xl bg-surface-card/80 backdrop-blur-xs border border-border-subtle text-on-surface-variant opacity-75 group-hover:opacity-100 transition-opacity flex items-center gap-1 text-[11px] font-semibold">
                                <span class="material-symbols-outlined text-[16px]">zoom_in</span>
                                <span>বড় করে দেখতে ক্লিক করুন</span>
                            </div>
                        </div>

                        <!-- Multi-Image Thumbnails Carousel / Selector -->
                        <div class="flex items-center gap-2.5 sm:gap-3.5 mt-3 sm:mt-4 overflow-x-auto pb-2 scrollbar-none" id="productThumbnailsWrapper">
                            @foreach($galleryImages as $index => $imgUrl)
                                <button type="button" 
                                        onclick="switchGalleryImage('{{ $imgUrl }}', this)"
                                        class="gallery-thumb-btn shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-white border-2 {{ $loop->first ? 'border-primary shadow-md ring-2 ring-primary/20' : 'border-border-subtle opacity-75 hover:opacity-100' }} p-1.5 flex items-center justify-center transition-all overflow-hidden">
                                    <img src="{{ $imgUrl }}" alt="Thumbnail {{ $index + 1 }}" class="max-h-full max-w-full object-contain pointer-events-none" />
                                </button>
                            @endforeach
                        </div>

                        <!-- Trust & Assurance Badges Below Gallery -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mt-6 pt-4 border-t border-border-subtle text-center">
                            <div class="p-2.5 rounded-xl bg-surface-container-low border border-border-subtle/50">
                                <span class="material-symbols-outlined text-primary text-[22px] mb-1">verified</span>
                                <p class="text-[11px] font-bold text-on-surface">১০০% আসল পণ্য</p>
                                <p class="text-[9px] text-on-surface-variant">ব্র্যান্ড গ্যারান্টি</p>
                            </div>
                            <div class="p-2.5 rounded-xl bg-surface-container-low border border-border-subtle/50">
                                <span class="material-symbols-outlined text-secondary text-[22px] mb-1">local_shipping</span>
                                <p class="text-[11px] font-bold text-on-surface">ক্যাশ অন ডেলিভারি</p>
                                <p class="text-[9px] text-on-surface-variant">সারা দেশে দ্রুত পৌঁছে দেওয়া</p>
                            </div>
                            <div class="p-2.5 rounded-xl bg-surface-container-low border border-border-subtle/50">
                                <span class="material-symbols-outlined text-tertiary text-[22px] mb-1">published_with_changes</span>
                                <p class="text-[11px] font-bold text-on-surface">১ বছর ওয়ারেন্টি</p>
                                <p class="text-[9px] text-on-surface-variant">অফিসিয়াল রিপ্লেসমেন্ট</p>
                            </div>
                            <div class="p-2.5 rounded-xl bg-surface-container-low border border-border-subtle/50">
                                <span class="material-symbols-outlined text-primary text-[22px] mb-1">support_agent</span>
                                <p class="text-[11px] font-bold text-on-surface">ফ্রি সেটআপ সাপোর্ট</p>
                                <p class="text-[9px] text-on-surface-variant">রিমোট ইনস্টলেশন</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ================= RIGHT COLUMN: PRODUCT DETAILS & PURCHASE CONTROLS ================= -->
                <div class="lg:col-span-6 space-y-5 sm:space-y-6">
                    
                    <!-- Category & Title Section -->
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider mb-2">
                            <span class="material-symbols-outlined text-[14px]">inventory_2</span>
                            <span>{{ $categoryBn }}</span>
                        </div>
                        <h1 class="text-xl sm:text-3xl lg:text-4xl font-black text-on-surface font-headline leading-snug tracking-tight">
                            {{ $productNameBn }}
                        </h1>
                        @if(!empty($productNameEn) && $productNameEn !== $productNameBn)
                            <p class="text-xs sm:text-base font-semibold text-slate-500 mt-1">
                                {{ $productNameEn }}
                            </p>
                        @endif

                        <!-- Rating & Social Proof -->
                        <div class="flex items-center gap-3 mt-3 text-xs text-on-surface-variant flex-wrap">
                            <div class="flex items-center text-amber-500 gap-0.5">
                                @for($i=0; $i<5; $i++)
                                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
                                @endfor
                                <span class="ml-1 font-bold text-on-surface">৪.৯</span>
                            </div>
                            <span class="text-slate-300">•</span>
                            <span class="font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">১২০+ সফল ডেলিভারি</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500">স্টক আইডি: #HW-{{ $product['id'] ?? '01' }}</span>
                        </div>
                    </div>

                    <!-- Price Card Box -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-surface-container-low border border-border-subtle shadow-xs">
                        <div class="flex flex-wrap items-baseline gap-3">
                            <span class="text-2xl sm:text-4xl font-extrabold text-primary font-headline">
                                ৳ {{ number_format($salePrice, 0) }}
                            </span>
                            @if($regPrice > $salePrice)
                                <span class="text-base sm:text-xl line-through text-slate-400 font-medium">
                                    ৳ {{ number_format($regPrice, 0) }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-secondary/15 text-secondary text-xs sm:text-sm font-bold ml-auto">
                                    সেভ ৳ {{ number_format($saveAmt, 0) }} ({{ $discountPercent }}% ছাড়)
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-on-surface-variant mt-2 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px] text-emerald-600">check_circle</span>
                            <span>ভ্যাট ও ট্যাক্স অন্তর্ভুক্ত • কোনো লুকানো চার্জ নেই</span>
                        </p>
                    </div>

                    <!-- Quick Bullet Highlights -->
                    @if(!empty($specsBn))
                    <div class="space-y-2">
                        <h4 class="text-xs sm:text-sm font-bold text-on-surface uppercase tracking-wider">প্রধান বৈশিষ্ট্যসমূহ:</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @php
                                $specItems = array_filter(array_map('trim', explode('•', $specsBn)));
                            @endphp
                            @foreach($specItems as $spec)
                                <div class="flex items-start gap-2 text-xs sm:text-sm text-on-surface-variant bg-surface-card p-2.5 rounded-xl border border-border-subtle/70">
                                    <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check</span>
                                    <span>{{ $spec }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Purchase & Quantity Action Box -->
                    <div class="p-4 sm:p-6 rounded-2xl bg-surface-card border-2 border-primary/20 shadow-md space-y-4">
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <span class="text-xs sm:text-sm font-bold text-on-surface">পরিমাণ নির্বাচন করুন (Quantity):</span>
                            
                            <!-- Counter -->
                            <div class="flex items-center border border-border-subtle rounded-xl bg-surface-container-low overflow-hidden shadow-xs">
                                <button type="button" onclick="updateDetailsQty(-1)" class="w-9 h-9 flex items-center justify-center text-on-surface hover:bg-surface-container font-bold text-lg transition-colors">−</button>
                                <span id="detailsQtyDisplay" class="w-12 text-center text-sm font-extrabold text-on-surface">1</span>
                                <button type="button" onclick="updateDetailsQty(1)" class="w-9 h-9 flex items-center justify-center text-on-surface hover:bg-surface-container font-bold text-lg transition-colors">+</button>
                            </div>
                        </div>

                        <!-- CTAs -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            <!-- Direct Order Button (Opens Modal) -->
                            <button type="button" 
                                    onclick="triggerDetailsOrderModal()"
                                    class="w-full py-3.5 px-4 rounded-xl bg-primary-container text-on-primary font-bold text-sm sm:text-base hover:opacity-95 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">shopping_cart_checkout</span>
                                <span>ক্যাশ অন ডেলিভারিতে অর্ডার</span>
                            </button>

                            <!-- WhatsApp Direct Order -->
                            <a id="detailsWhatsAppBtn" 
                               href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('আসসালামু আলাইকুম, আমি ' . $productNameBn . ' (৳ ' . number_format($salePrice, 0) . ') অর্ডার করতে চাই। লিঙ্ক: ' . $currentUrl) }}" 
                               target="_blank" 
                               class="w-full py-3.5 px-4 rounded-xl bg-surface-container-high text-on-surface font-bold text-sm sm:text-base hover:bg-surface-container transition-all border border-border-subtle flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[20px] text-tertiary">chat</span>
                                <span>WhatsApp-এ অর্ডার</span>
                            </a>
                        </div>

                        <!-- Hotline Call Button -->
                        <a href="tel:{{ $cleanPhone }}" class="w-full py-2.5 px-4 rounded-xl bg-surface-container-low text-on-surface text-xs sm:text-sm font-semibold hover:bg-surface-container transition-colors flex items-center justify-center gap-2 border border-border-subtle/80">
                            <span class="material-symbols-outlined text-[18px] text-primary">call</span>
                            <span>সরাসরি জানতে কল করুন: <strong>{{ $primaryPhone }}</strong></span>
                        </a>
                    </div>

                    <!-- Delivery & Warranty Banner -->
                    <div class="p-3.5 sm:p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-xs sm:text-sm flex items-start gap-3">
                        <span class="material-symbols-outlined text-[24px] text-blue-700 shrink-0">local_shipping</span>
                        <div class="space-y-0.5">
                            <p class="font-bold">সারা বাংলাদেশে দ্রুত হোম ও কুরিয়ার ডেলিভারি</p>
                            <p class="text-xs text-blue-800">অর্ডারের পর আমাদের প্রতিনিধি আপনাকে কল করে ডেলিভারি ও রিমোট সেটআপ নিশ্চিত করবেন।</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ================= COMPREHENSIVE TABBED SPECIFICATIONS & A-TO-Z DETAILS ================= -->
    <section class="w-full py-10 sm:py-16 bg-surface-container-low/40 border-t border-border-subtle">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Tab Buttons Header -->
            <div class="flex items-center gap-2 sm:gap-4 border-b border-border-subtle pb-px overflow-x-auto scrollbar-none">
                <button type="button" onclick="switchProductTab('overview', this)" class="product-tab-btn active px-4 sm:px-6 py-3 text-xs sm:text-sm font-bold border-b-2 border-primary text-primary transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px]">description</span>
                    <span>বিস্তারিত বিবরণ</span>
                </button>
                <button type="button" onclick="switchProductTab('specs', this)" class="product-tab-btn px-4 sm:px-6 py-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px]">tune</span>
                    <span>টেকনিক্যাল স্পেসিফিকেশন</span>
                </button>
                <button type="button" onclick="switchProductTab('box', this)" class="product-tab-btn px-4 sm:px-6 py-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px]">package_2</span>
                    <span>প্যাকেজে যা যা পাবেন</span>
                </button>
                <button type="button" onclick="switchProductTab('policy', this)" class="product-tab-btn px-4 sm:px-6 py-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    <span>ওয়ারেন্টি ও সাপোর্ট</span>
                </button>
                <button type="button" onclick="switchProductTab('faq', this)" class="product-tab-btn px-4 sm:px-6 py-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1.5 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[18px]">quiz</span>
                    <span>প্রশ্নোত্তর (FAQ)</span>
                </button>
            </div>

            <!-- Tab Content Containers -->
            <div class="py-6 sm:py-8 bg-surface-card rounded-2xl border border-border-subtle p-4 sm:p-8 mt-6 shadow-xs">
                
                <!-- TAB 1: DETAILED OVERVIEW -->
                <div id="tab-overview" class="product-tab-pane space-y-6">
                    <div>
                        <h3 class="text-lg sm:text-2xl font-bold text-on-surface font-headline mb-3">
                            {{ $productNameBn }} পরিচিতি ও সুবিধা
                        </h3>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface-variant leading-relaxed">
                            <strong>{{ $productNameBn }}</strong> আপনার সুপারশপ, রেস্তোরাঁ, ফার্মেসি, ডিপার্টমেন্টাল স্টোর, গ্রোসারি অথবা ফ্যাশন আউটলেটের কাউন্টার বিলিং ও অপারেশনকে করে তুলবে অত্যন্ত গতিশীল এবং নির্ভরযোগ্য। এটি আধুনিক ক্লাউড পিওএস ও অফলাইন সফটওয়্যারের সাথে শতভাগ সামঞ্জস্যপূর্ণ।
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                        <div class="p-4 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="material-symbols-outlined text-primary text-[28px] mb-2">bolt</span>
                            <h4 class="text-sm font-bold text-on-surface mb-1">হাই স্পিড পারফরম্যান্স</h4>
                            <p class="text-xs text-on-surface-variant">পিক আওয়ারে কাস্টমারের দীর্ঘ লাইন কমাতে দ্রুত ও নিরবচ্ছিন্ন অপারেশন নিশ্চিত করে।</p>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="material-symbols-outlined text-secondary text-[28px] mb-2">devices</span>
                            <h4 class="text-sm font-bold text-on-surface mb-1">ইউনিভার্সাল কম্প্যাটিবিলিটি</h4>
                            <p class="text-xs text-on-surface-variant">Windows, Android, Mac এবং যেকোনো স্ট্যান্ডার্ড পিওএস বিলিং সফটওয়্যারের সাথে অটো-কানেক্টেড।</p>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="material-symbols-outlined text-tertiary text-[28px] mb-2">security</span>
                            <h4 class="text-sm font-bold text-on-surface mb-1">লং-লাস্টিং ডিউরেবিলিটি</h4>
                            <p class="text-xs text-on-surface-variant">হেভি-ডিউটি ইন্ডাস্ট্রিয়াল গ্রেড মেটেরিয়াল ও হিটিং প্রোটেকশন প্রযুক্তিতে তৈরি।</p>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: TECHNICAL SPECIFICATIONS TABLE -->
                <div id="tab-specs" class="product-tab-pane hidden space-y-4">
                    <h3 class="text-base sm:text-xl font-bold text-on-surface mb-4">পূর্ণাঙ্গ টেকনিক্যাল স্পেসিফিকেশন</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs sm:text-sm text-left border-collapse">
                            <tbody>
                                <tr class="border-b border-border-subtle">
                                    <td class="py-3 px-4 font-bold bg-surface-container-low/60 w-1/3 text-on-surface">পণ্যের ধরন / ক্যাটাগরি</td>
                                    <td class="py-3 px-4 text-on-surface-variant">{{ $categoryBn }}</td>
                                </tr>
                                <tr class="border-b border-border-subtle">
                                    <td class="py-3 px-4 font-bold bg-surface-container-low/60 text-on-surface">ইংরেজি মডেল / ব্র্যান্ড</td>
                                    <td class="py-3 px-4 text-on-surface-variant">{{ $productNameEn }}</td>
                                </tr>
                                <tr class="border-b border-border-subtle">
                                    <td class="py-3 px-4 font-bold bg-surface-container-low/60 text-on-surface">ফিচার হাইলাইটস</td>
                                    <td class="py-3 px-4 text-on-surface-variant">{{ $specsBn ?: 'অফিসিয়াল হাই-গ্রেড পিওএস ডিভাইস' }}</td>
                                </tr>
                                <tr class="border-b border-border-subtle">
                                    <td class="py-3 px-4 font-bold bg-surface-container-low/60 text-on-surface">কানেক্টিভিটি ও ইন্টারফেস</td>
                                    <td class="py-3 px-4 text-on-surface-variant">USB Port, LAN Network, Cash Drawer RJ11/RJ12 Interface</td>
                                </tr>
                                <tr class="border-b border-border-subtle">
                                    <td class="py-3 px-4 font-bold bg-surface-container-low/60 text-on-surface">অপারেটিং সিস্টেম সাপোর্ট</td>
                                    <td class="py-3 px-4 text-on-surface-variant">Windows 11 / 10 / 8.1 / 7, Android POS, Linux, Mac OS</td>
                                </tr>
                                <tr class="border-b border-border-subtle">
                                    <td class="py-3 px-4 font-bold bg-surface-container-low/60 text-on-surface">সফটওয়্যার সাপোর্ট</td>
                                    <td class="py-3 px-4 text-on-surface-variant">{{ $comName }}, ESC/POS Drivers, ERP, SuperShop POS Software</td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 font-bold bg-surface-container-low/60 text-on-surface">ওয়ারেন্টি কভারেজ</td>
                                    <td class="py-3 px-4 text-on-surface-variant font-bold text-emerald-700">১ বছর অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: PACKAGE BOX CONTENTS -->
                <div id="tab-box" class="product-tab-pane hidden space-y-4">
                    <h3 class="text-base sm:text-xl font-bold text-on-surface mb-3">প্যাকেজে আপনি যা যা পাবেন</h3>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm text-on-surface-variant">
                        <li class="flex items-center gap-2.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
                            <span>১ × {{ $productNameBn }} মূল ইউনিট</span>
                        </li>
                        <li class="flex items-center gap-2.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
                            <span>১ × পাওয়ার অ্যাডাপ্টার ও অরিজিনাল ক্যাবল</span>
                        </li>
                        <li class="flex items-center gap-2.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
                            <span>১ × হাই-স্পিড ইউএসবি ইন্টারফেস ডাটা ক্যাবল</span>
                        </li>
                        <li class="flex items-center gap-2.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
                            <span>১ × ইউজার ম্যানুয়াল ও অফিসিয়াল ওয়ারেন্টি কার্ড</span>
                        </li>
                    </ul>
                </div>

                <!-- TAB 4: WARRANTY & RETURN POLICY -->
                <div id="tab-policy" class="product-tab-pane hidden space-y-4">
                    <h3 class="text-base sm:text-xl font-bold text-on-surface mb-3">ওয়ারেন্টি ও সাপোর্ট পলিসি</h3>
                    <div class="space-y-3 text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                        <p>
                            ১. <strong>১ বছরের অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি:</strong> কোনো প্রকার যান্ত্রিক ত্রুটি দেখা দিলে আমাদের কাস্টমার কেয়ারে যোগাযোগ করলে দ্রুত সমাধান বা ডিভাইস রিপ্লেসমেন্ট প্রদান করা হয়।
                        </p>
                        <p>
                            ২. <strong>ফ্রি রিমোট সেটআপ সাপোর্ট:</strong> ডিভাইস হাতে পাওয়ার পর AnyDesk বা TeamViewer এর মাধ্যমে আমাদের দক্ষ সাপোর্ট টিম আপনার কম্পিউটারে সফটওয়্যার ও ড্রাইভার সেটআপ করে দেবে।
                        </p>
                        <p>
                            ৩. <strong>চেক করে মূল্য পরিশোধ:</strong> ডেলিভারি ম্যানের সামনে প্রোডাক্ট যাচাই করে ক্যাশ অন ডেলিভারিতে পেমেন্ট করার সুযোগ রয়েছে।
                        </p>
                    </div>
                </div>

                <!-- TAB 5: FAQ -->
                <div id="tab-faq" class="product-tab-pane hidden space-y-3">
                    <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                        <h4 class="font-bold text-xs sm:text-sm text-on-surface mb-1">প্রশ্ন: আমি কি যেকোনো পিওএস সফটওয়্যারের সাথে এটি ব্যবহার করতে পারব?</h4>
                        <p class="text-xs text-on-surface-variant">উত্তর: হ্যাঁ, এটি যেকোনো স্ট্যান্ডার্ড ক্লাউড বা অফলাইন পিওএস সফটওয়্যার এবং উইন্ডোজ/অ্যান্ড্রয়েড ডিভাইসের সাথে সম্পূর্ণ সাপোর্ট করে।</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                        <h4 class="font-bold text-xs sm:text-sm text-on-surface mb-1">প্রশ্ন: ঢাকার বাইরে ডেলিভারি পেতে কত দিন সময় লাগে?</h4>
                        <p class="text-xs text-on-surface-variant">উত্তর: ঢাকার বাইরে যেকোনো জেলায় ৪৮ থেকে ৭২ ঘণ্টার মধ্যে কুরিয়ারের মাধ্যমে ক্যাশ অন ডেলিভারিতে পৌঁছে দেওয়া হয়।</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                        <h4 class="font-bold text-xs sm:text-sm text-on-surface mb-1">প্রশ্ন: ইনস্টলেশন করতে কি বাড়তি কোনো চার্জ দিতে হবে?</h4>
                        <p class="text-xs text-on-surface-variant">উত্তর: না, আমাদের টিম সম্পূর্ণ ফ্রিতে রিমোটলি ড্রাইভার ও সফটওয়্যার কানেকশন করে দেবে।</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= RELATED / RECOMMENDED HARDWARE PRODUCTS ================= -->
    @if(!empty($relatedProducts) && count($relatedProducts) > 0)
    <section class="w-full py-10 sm:py-16 bg-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6 sm:mb-8">
                <div>
                    <h2 class="text-lg sm:text-2xl font-bold text-on-surface font-headline">
                        আরও সম্পর্কিত পিওএস হার্ডওয়্যার ও প্যাকেজ
                    </h2>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1">আপনার ব্যবসার জন্য প্রয়োজনীয় অন্যান্য ডিভাইসগুলো দেখে নিন</p>
                </div>
                <a href="{{ route('landing.hardware') }}" class="text-xs sm:text-sm font-bold text-primary hover:underline flex items-center gap-1">
                    সব দেখুন <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach($relatedProducts as $rel)
                @php
                    $rSalePrice = (float)($rel['price'] ?? 0);
                    $rRegPrice = (float)($rel['regular_price'] ?? ($rSalePrice * 1.2));
                    $rImg = (!empty($rel['image']) && file_exists(public_path($rel['image'])))
                        ? asset($rel['image'])
                        : asset('backend/images/hardware/pos_thermal_printer.jpg');
                    $rSlug = $rel['slug'] ?? ($rel['id'] ?? 'pos-hardware');
                @endphp
                <div class="flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle p-2.5 sm:p-4 hover:shadow-lg transition-all group">
                    <div>
                        <a href="{{ route('landing.hardware.detail', $rSlug) }}" class="block relative overflow-hidden rounded-lg bg-white border border-slate-100 mb-3 h-28 sm:h-44 flex items-center justify-center p-2">
                            <img src="{{ $rImg }}" alt="{{ $rel['name_bn'] }}" class="max-h-24 sm:max-h-36 w-auto object-contain group-hover:scale-105 transition-transform" />
                        </a>
                        <p class="text-[9px] sm:text-xs text-primary font-bold uppercase">{{ $rel['category_bn'] ?? 'পিওএস ডিভাইস' }}</p>
                        <a href="{{ route('landing.hardware.detail', $rSlug) }}" class="block text-xs sm:text-sm font-bold text-on-surface mt-1 line-clamp-2 hover:text-primary transition-colors">
                            {{ $rel['name_bn'] }}
                        </a>
                        <div class="flex items-baseline gap-2 mt-2">
                            <span class="text-xs sm:text-base font-extrabold text-primary">৳ {{ number_format($rSalePrice, 0) }}</span>
                            @if($rRegPrice > $rSalePrice)
                                <span class="text-[10px] sm:text-xs line-through text-slate-400">৳ {{ number_format($rRegPrice, 0) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-border-subtle/50">
                        <a href="{{ route('landing.hardware.detail', $rSlug) }}" class="w-full py-1.5 sm:py-2 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-xs font-bold text-center block hover:bg-primary hover:text-white transition-colors">
                            বিস্তারিত দেখুন
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ================= FULLSCREEN IMAGE LIGHTBOX MODAL ================= -->
    <div id="productImageLightboxModal" class="fixed inset-0 z-50 bg-black/90 hidden backdrop-blur-md flex items-center justify-center p-4" onclick="closeImageLightbox()">
        <button type="button" onclick="closeImageLightbox()" class="absolute top-4 right-4 sm:top-6 sm:right-6 w-10 h-10 rounded-full bg-white/10 text-white hover:bg-white/20 flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[24px]">close</span>
        </button>
        <div class="max-w-4xl max-h-[85vh] p-2 flex items-center justify-center" onclick="event.stopPropagation()">
            <img id="lightboxModalImg" src="{{ $galleryImages[0] }}" alt="{{ $productNameBn }}" class="max-h-[80vh] max-w-full object-contain rounded-xl shadow-2xl" />
        </div>
    </div>

    <!-- ================= MOBILE STICKY BOTTOM ACTION BAR ================= -->
    <div class="fixed bottom-0 left-0 right-0 z-40 bg-surface-card border-t border-border-subtle p-3 lg:hidden shadow-2xl flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 overflow-hidden">
            <img src="{{ $galleryImages[0] }}" alt="{{ $productNameBn }}" class="w-10 h-10 rounded-lg object-contain bg-white border border-slate-200 shrink-0" />
            <div class="min-w-0">
                <p class="text-xs font-bold text-on-surface truncate">{{ $productNameBn }}</p>
                <p class="text-xs font-extrabold text-primary">৳ {{ number_format($salePrice, 0) }}</p>
            </div>
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
            <button type="button" onclick="triggerDetailsOrderModal()" class="px-3.5 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold shadow-md">
                অর্ডার করুন
            </button>
            <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('আমি ' . $productNameBn . ' অর্ডার করতে চাই') }}" target="_blank" class="w-9 h-9 rounded-xl bg-surface-container-high text-tertiary flex items-center justify-center border border-border-subtle">
                <span class="material-symbols-outlined text-[18px]">chat</span>
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentDetailsQty = 1;
    const baseUnitPrice = {{ (int)$salePrice }};
    const detailsProdTitle = '{{ addslashes($productNameBn) }}';
    const cleanPhoneNo = '{{ $cleanPhone }}';
    const pageUrlStr = '{{ $currentUrl }}';

    // Gallery Image Switcher
    function switchGalleryImage(newSrc, element) {
        const displayImg = document.getElementById('mainProductDisplayImg');
        const lightboxImg = document.getElementById('lightboxModalImg');
        if (displayImg) displayImg.src = newSrc;
        if (lightboxImg) lightboxImg.src = newSrc;

        document.querySelectorAll('.gallery-thumb-btn').forEach(btn => {
            btn.classList.remove('border-primary', 'shadow-md', 'ring-2', 'ring-primary/20');
            btn.classList.add('border-border-subtle', 'opacity-75');
        });

        if (element) {
            element.classList.add('border-primary', 'shadow-md', 'ring-2', 'ring-primary/20');
            element.classList.remove('border-border-subtle', 'opacity-75');
        }
    }

    // Lightbox modal
    function openImageLightbox() {
        const modal = document.getElementById('productImageLightboxModal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeImageLightbox() {
        const modal = document.getElementById('productImageLightboxModal');
        if (modal) modal.classList.add('hidden');
    }

    // Quantity update
    function updateDetailsQty(delta) {
        currentDetailsQty = Math.max(1, currentDetailsQty + delta);
        const qtyDisplay = document.getElementById('detailsQtyDisplay');
        if (qtyDisplay) qtyDisplay.innerText = currentDetailsQty;

        // Update WhatsApp URL
        const waBtn = document.getElementById('detailsWhatsAppBtn');
        if (waBtn) {
            const total = baseUnitPrice * currentDetailsQty;
            const msg = `আসসালামু আলাইকুম, আমি ${detailsProdTitle} অর্ডার করতে চাই:\nপরিমাণ: ${currentDetailsQty} টি\nমোট মূল্য: ৳ ${total.toLocaleString()} BDT\nলিঙ্ক: ${pageUrlStr}`;
            waBtn.href = `https://wa.me/${cleanPhoneNo}?text=${encodeURIComponent(msg)}`;
        }
    }

    // Trigger Order Modal with current quantity
    function triggerDetailsOrderModal() {
        if (typeof openOrderModal === 'function') {
            openOrderModal(detailsProdTitle, baseUnitPrice);
            if (currentDetailsQty > 1 && typeof adjustQty === 'function') {
                for (let i = 1; i < currentDetailsQty; i++) {
                    adjustQty(1);
                }
            }
        }
    }

    // Tab switcher
    function switchProductTab(tabId, element) {
        document.querySelectorAll('.product-tab-pane').forEach(pane => pane.classList.add('hidden'));
        document.querySelectorAll('.product-tab-btn').forEach(btn => {
            btn.classList.remove('active', 'border-primary', 'text-primary');
            btn.classList.add('border-transparent', 'text-on-surface-variant');
        });

        const activePane = document.getElementById('tab-' + tabId);
        if (activePane) activePane.classList.remove('hidden');

        if (element) {
            element.classList.add('active', 'border-primary', 'text-primary');
            element.classList.remove('border-transparent', 'text-on-surface-variant');
        }
    }
</script>
@endpush
