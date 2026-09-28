@extends('landing.layout')

@section('title', 'পিওএস হার্ডওয়্যার ও ডিভাইস ক্যাটালগ — ' . $comName)
@section('meta_description', 'সেরা মূল্যে পিওএস থার্মাল প্রিন্টার, বারকোড স্ক্যানার, ক্যাশ ড্রয়ার, টাচ টার্মিনাল ও ডিজিটাল স্কেল কিনুন ১ বছরের রিপ্লেসমেন্ট ওয়ারেন্টি সহ।')

@section('content')

<!-- Header Banner -->
<section class="bg-gradient-to-b from-orange-50 via-white to-slate-50 pt-12 pb-14 border-b border-slate-200 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
            Official Hardware Store
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 mt-4 mb-4 tracking-tight">
            অফিসিয়াল পিওএস হার্ডওয়্যার <br class="hidden sm:inline"/>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-600 to-amber-600">
                ও প্রিমিয়াম ডিভাইসসমূহ
            </span>
        </h1>
        <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
            ১ বছরের অফিসিয়াল রিপ্লেসমেন্ট গ্যারান্টি, প্রিমিয়াম কোয়ালিটি এবং আমাদের সফটওয়্যারের সাথে ১০০% প্লাগ-অ্যান্ড-প্লে কম্প্যাটিবিলিটি।
        </p>

        <!-- Trust Features Strip -->
        <div class="flex items-center justify-center gap-6 mt-6 text-xs sm:text-sm font-semibold text-slate-700 flex-wrap">
            <div class="flex items-center gap-1.5"><i class="fas fa-shield-alt text-orange-500"></i> ১ বছর অফিসিয়াল ওয়ারেন্টি</div>
            <div class="flex items-center gap-1.5"><i class="fas fa-truck text-orange-500"></i> সারাদেশে দ্রুত হোম ডেলিভারি</div>
            <div class="flex items-center gap-1.5"><i class="fas fa-tools text-orange-500"></i> ফ্রি সেটআপ ও কানেকশন গাইড</div>
        </div>
    </div>
</section>

<!-- Hardware Catalog Grid -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Category Filter Tabs (Interactive JS Filtering) -->
        <div class="flex items-center justify-center gap-2 mb-12 flex-wrap" id="categoryFilterBar">
            <button type="button" onclick="filterHardware('all', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-orange-600 text-white shadow-sm transition-all">
                সকল পণ্য (All)
            </button>
            <button type="button" onclick="filterHardware('printer', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
                থার্মাল প্রিন্টার
            </button>
            <button type="button" onclick="filterHardware('scanner', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
                বারকোড স্ক্যানার
            </button>
            <button type="button" onclick="filterHardware('drawer', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
                ক্যাশ ড্রয়ার
            </button>
            <button type="button" onclick="filterHardware('terminal', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
                টাচ টার্মিনাল ও স্কেল
            </button>
            <button type="button" onclick="filterHardware('accessories', this)" class="hw-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-white text-slate-700 border border-slate-200 hover:border-orange-400 transition-all">
                লেবেল ও এক্সেসরিজ
            </button>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="hardwareProductGrid">
            @forelse($products as $item)
            @php
                $regularPrice = (float)($item['regular_price'] ?? ($item['price'] * 1.2));
                $salePrice = (float)($item['price'] ?? 0);
                $savings = max(0, $regularPrice - $salePrice);
                $imageUrl = (!empty($item['image']) && file_exists(public_path($item['image']))) 
                    ? asset($item['image']) 
                    : asset('backend/images/hardware/pos_thermal_printer.jpg');
                
                // Categorization tag for JS filter
                $catLower = mb_strtolower(($item['category_bn'] ?? '') . ' ' . ($item['name_bn'] ?? '') . ' ' . ($item['name_en'] ?? ''));
                $filterTag = 'accessories';
                if (str_contains($catLower, 'printer') || str_contains($catLower, 'প্রিন্টার')) {
                    if (str_contains($catLower, 'label') || str_contains($catLower, 'লেবেল') || str_contains($catLower, 'sticker')) {
                        $filterTag = 'accessories';
                    } else {
                        $filterTag = 'printer';
                    }
                } elseif (str_contains($catLower, 'scanner') || str_contains($catLower, 'স্ক্যানার') || str_contains($catLower, 'barcode')) {
                    $filterTag = 'scanner';
                } elseif (str_contains($catLower, 'drawer') || str_contains($catLower, 'ড্রয়ার') || str_contains($catLower, 'cash')) {
                    $filterTag = 'drawer';
                } elseif (str_contains($catLower, 'terminal') || str_contains($catLower, 'টার্মিনাল') || str_contains($catLower, 'scale') || str_contains($catLower, 'স্কেল') || str_contains($catLower, 'touch')) {
                    $filterTag = 'terminal';
                }
            @endphp
            <div class="hw-card bg-white rounded-2xl p-5 border border-slate-200 hover:border-orange-400 hover:shadow-xl transition-all flex flex-col justify-between group" data-category="{{ $filterTag }}">
                <div>
                    <!-- Studio Image Box -->
                    <div class="w-full h-52 rounded-xl bg-white border border-slate-100 flex items-center justify-center p-4 mb-4 relative overflow-hidden">
                        <img src="{{ $imageUrl }}" alt="{{ $item['name_bn'] }}" class="max-h-44 max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                        @if(!empty($item['badge_left']))
                            <span class="absolute top-2.5 left-2.5 bg-orange-600 text-white font-extrabold text-[10px] px-2 py-0.5 rounded shadow-xs">
                                {{ $item['badge_left'] }}
                            </span>
                        @endif
                        <span class="absolute top-2.5 right-2.5 bg-emerald-50 text-emerald-700 font-bold text-[10px] px-2 py-0.5 rounded border border-emerald-200">
                            {{ $item['badge_right'] ?? 'ইন স্টক' }}
                        </span>
                    </div>

                    <!-- Category & Title -->
                    <span class="text-[11px] font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded border border-orange-100">
                        {{ $item['category_bn'] ?? 'পিওএস হার্ডওয়্যার' }}
                    </span>
                    <h3 class="font-bold text-slate-900 text-base mt-2 line-clamp-2 leading-snug">{{ $item['name_bn'] }}</h3>
                    @if(!empty($item['name_en']) && $item['name_en'] !== $item['name_bn'])
                        <div class="text-slate-400 text-xs font-medium italic mt-0.5 line-clamp-1">{{ $item['name_en'] }}</div>
                    @endif

                    <!-- Specs -->
                    <p class="text-xs text-slate-600 mt-2.5 line-clamp-2 leading-relaxed bg-slate-50 p-2 rounded-lg border border-slate-100">
                        <i class="fas fa-microchip text-orange-500 mr-1"></i> {{ $item['specs_bn'] ?? '১০০% কম্প্যাটিবল ও দীর্ঘস্থায়ী' }}
                    </p>
                </div>

                <!-- Price & Order Action -->
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <div class="flex items-baseline justify-between mb-3">
                        <div>
                            <span class="text-xs text-slate-400 line-through">৳ {{ number_format($regularPrice, 0) }}</span>
                            <div class="text-xl font-extrabold text-orange-600">৳ {{ number_format($salePrice, 0) }}</div>
                        </div>
                        @if($savings > 0)
                            <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded">
                                সেভ ৳ {{ number_format($savings, 0) }}
                            </span>
                        @endif
                    </div>

                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello, I want to order/inquire about: ' . $item['name_bn'] . ' (Price: ৳' . $salePrice . ')') }}" 
                       target="_blank" 
                       class="w-full py-2.5 rounded-xl bg-slate-900 text-white font-bold text-xs sm:text-sm hover:bg-emerald-600 transition-colors flex items-center justify-center gap-2 shadow-xs group-hover:bg-orange-600">
                        <i class="fab fa-whatsapp text-sm"></i>
                        <span>{{ __('অর্ডার / ইনকোয়ারি করুন') }}</span>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-12 text-slate-500">
                <i class="fas fa-box-open text-4xl mb-3 text-slate-300"></i>
                <p>কোনো হার্ডওয়্যার পণ্য পাওয়া যায়নি।</p>
            </div>
            @endforelse
        </div>

    </div>
</section>

<!-- Hardware Combo Package Deals -->
<section class="py-16 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
                Value Combos
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 mb-3">
                স্পেশাল হার্ডওয়্যার কম্বো প্যাকেজ
            </h2>
            <p class="text-slate-600 text-sm sm:text-base">নতুন শপ ওপেনিং বা সুপারশপের জন্য এক সাথে সব ডিভাইসে আকর্ষণীয় ডিসকাউন্ট</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Combo 1 -->
            <div class="bg-slate-50 rounded-2xl p-7 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-orange-300 hover:shadow-lg transition-all">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider bg-slate-200 text-slate-800 px-2.5 py-1 rounded-full mb-3 inline-block">Starter Setup</span>
                    <h3 class="text-xl font-bold text-slate-900">রিটেইল স্টার্টার কম্বো</h3>
                    <p class="text-slate-500 text-xs mt-1">ছোট ও মাঝারি কাপড়ের দোকান, ফার্মেসি ও জেনারেল স্টোর</p>
                    
                    <div class="my-6">
                        <div class="text-xs text-slate-400 line-through">৳ ১৬,৫০০</div>
                        <div class="text-3xl font-extrabold text-orange-600">৳ ১৩,৯৫০</div>
                    </div>

                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ৮০মিমি থার্মাল রিসিপ্ট প্রিন্টার (অটো কাটার)</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ১ডি/২ডি লেজার বারকোড স্ক্যানার উইথ স্ট্যান্ড</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ৫ রোল প্রিমিয়াম থার্মাল পেপার</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ১ বছরের রিপ্লেসমেন্ট ওয়ারেন্টি</li>
                    </ul>
                </div>

                <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello, I am interested in Retail Starter Hardware Combo (৳13,950)') }}" target="_blank" class="mt-8 w-full py-3 text-center rounded-xl font-bold text-sm bg-slate-900 text-white hover:bg-orange-600 transition-colors shadow-sm flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp"></i> কম্বো অর্ডার করুন
                </a>
            </div>

            <!-- Combo 2 -->
            <div class="bg-white rounded-2xl p-7 border-2 border-orange-500 shadow-xl flex flex-col justify-between relative">
                <div class="absolute -top-3.5 right-6 bg-orange-600 text-white font-extrabold text-[11px] px-3 py-1 rounded-full uppercase tracking-wider">
                    Most Popular
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider bg-orange-100 text-orange-800 px-2.5 py-1 rounded-full mb-3 inline-block">Complete POS</span>
                    <h3 class="text-xl font-bold text-slate-900">সুপারশপ প্রফেশনাল কম্বো</h3>
                    <p class="text-slate-500 text-xs mt-1">সুপারমার্কেট, গ্রোসারি, চেইন শপ ও শোরুম</p>
                    
                    <div class="my-6">
                        <div class="text-xs text-slate-400 line-through">৳ ২৫,৫০০</div>
                        <div class="text-3xl font-extrabold text-orange-600">৳ ২১,৯৫০</div>
                    </div>

                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-orange-500"></i> ৮০মিমি হাই-স্পিড থার্মাল প্রিন্টার (LAN+USB)</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-orange-500"></i> ওমনিডাইরেকশনাল হ্যান্ডস-ফ্রি সুপারশপ স্ক্যানার</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-orange-500"></i> হেভি-ডিউটি মেটাল ক্যাশ ড্রয়ার (RJ11 অটো)</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-orange-500"></i> ১০ রোল ৮০মিমি পেপার + ফ্রি ডেলিভারি</li>
                    </ul>
                </div>

                <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello, I am interested in Supershop Professional Hardware Combo (৳21,950)') }}" target="_blank" class="mt-8 w-full py-3 text-center rounded-xl font-bold text-sm bg-orange-600 text-white hover:bg-orange-700 transition-colors shadow-sm flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp"></i> কম্বো অর্ডার করুন
                </a>
            </div>

            <!-- Combo 3 -->
            <div class="bg-slate-50 rounded-2xl p-7 border border-slate-200 shadow-sm flex flex-col justify-between hover:border-orange-300 hover:shadow-lg transition-all">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider bg-slate-200 text-slate-800 px-2.5 py-1 rounded-full mb-3 inline-block">Full Enterprise</span>
                    <h3 class="text-xl font-bold text-slate-900">টাচ টার্মিনাল মাস্টার কম্বো</h3>
                    <p class="text-slate-500 text-xs mt-1">রেস্তোরাঁ, লাক্সারি বুটিক ও ফ্যাশন ব্র্যান্ড</p>
                    
                    <div class="my-6">
                        <div class="text-xs text-slate-400 line-through">৳ ৬৫,০০০</div>
                        <div class="text-3xl font-extrabold text-orange-600">৳ ৫৪,৫০০</div>
                    </div>

                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ১৫.৬" ডুয়াল-স্ক্রিন টাচ পিওএস টার্মিনাল</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> অটো কাটার বিল্ট-ইন থার্মাল প্রিন্টার</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> হেভি মেটাল ক্যাশ ড্রয়ার + স্ক্যানার</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ফুল সেটআপ ও অন-সাইট সাপোর্ট</li>
                    </ul>
                </div>

                <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello, I am interested in Touch Terminal Master Combo (৳54,500)') }}" target="_blank" class="mt-8 w-full py-3 text-center rounded-xl font-bold text-sm bg-slate-900 text-white hover:bg-orange-600 transition-colors shadow-sm flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp"></i> কম্বো অর্ডার করুন
                </a>
            </div>

        </div>
    </div>
</section>

@push('js')
<script>
    function filterHardware(category, btnElement) {
        // Toggle active button style
        document.querySelectorAll('.hw-filter-btn').forEach(btn => {
            btn.classList.remove('bg-orange-600', 'text-white');
            btn.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200');
        });
        btnElement.classList.remove('bg-white', 'text-slate-700', 'border', 'border-slate-200');
        btnElement.classList.add('bg-orange-600', 'text-white');

        // Filter cards
        const cards = document.querySelectorAll('.hw-card');
        cards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            if (category === 'all' || cardCat === category) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endpush

@endsection
