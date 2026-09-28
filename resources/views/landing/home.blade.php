@extends('landing.layout')

@section('title', $comName . ' — All-in-One Cloud POS, Multi-Outlet & Retail Management')

@section('content')

<!-- ================= HERO SECTION ================= -->
<section class="relative overflow-hidden bg-gradient-to-b from-orange-50/60 via-white to-slate-50 pt-10 pb-20 lg:pt-16 lg:pb-28">
    
    <!-- Background subtle glow elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[400px] bg-gradient-to-tr from-orange-200/30 to-amber-200/30 rounded-full blur-3xl -z-10 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            
            <!-- Top Tag -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-orange-100 border border-orange-200 text-orange-800 font-bold text-xs sm:text-sm mb-6 shadow-xs">
                <span class="flex h-2 w-2 rounded-full bg-orange-600 pulse-ring"></span>
                <span>{{ __('Next-Generation Cloud POS & Multi-Outlet ERP Platform') }}</span>
            </div>

            <!-- Headline -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight sm:leading-none mb-6">
                আপনার ব্যবসার সম্পূর্ণ নিয়ন্ত্রণ <br class="hidden sm:inline"/>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-600 via-amber-600 to-orange-700">
                    একটি আধুনিক ক্লাউড সিস্টেমে
                </span>
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg lg:text-xl text-slate-600 leading-relaxed mb-8">
                সিঙ্গেল শপ বা মাল্টি-আউটলেট রিটেইল—কাউন্টার সেলস, ইনভেন্টরি স্টক সিনক্রোনাইজেশন, কুরিয়ার ট্র্যাকিং, বারকোড এবং লাভ-ক্ষতির সম্পূর্ণ অটোমেশন।
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('saas.signup') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl font-bold text-base text-white bg-gradient-to-r from-orange-600 to-amber-600 shadow-lg hover:shadow-orange-500/25 hover:from-orange-700 hover:to-amber-700 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <i class="fas fa-rocket text-sm"></i>
                    <span>{{ __('১৪ দিনের ফ্রি ট্রায়াল শুরু করুন') }}</span>
                </a>
                <a href="{{ route('landing.features') }}" class="w-full sm:w-auto px-7 py-4 rounded-xl font-bold text-base text-slate-700 bg-white border border-slate-300 shadow-xs hover:border-orange-400 hover:text-orange-600 hover:bg-orange-50/50 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-play-circle text-orange-500"></i>
                    <span>{{ __('সফটওয়্যার ফিচারসমূহ দেখুন') }}</span>
                </a>
            </div>

            <!-- Trust Pills -->
            <div class="flex items-center justify-center gap-6 mt-8 text-xs sm:text-sm font-semibold text-slate-500 flex-wrap">
                <div class="flex items-center gap-1.5">
                    <i class="fas fa-check-circle text-emerald-500"></i> <span>কোনো ক্রেডিট কার্ড লাগবে না</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <i class="fas fa-check-circle text-emerald-500"></i> <span>১ মিনিটে সেটআপ</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <i class="fas fa-check-circle text-emerald-500"></i> <span>২৪/৭ বাংলা কাস্টমার সাপোর্ট</span>
                </div>
            </div>
        </div>

        <!-- Live Dashboard Mockup Preview -->
        <div class="relative max-w-5xl mx-auto mt-4 rounded-2xl shadow-2xl border border-slate-200/80 bg-slate-900 p-2 sm:p-3 overflow-hidden">
            <div class="flex items-center justify-between px-3 py-2 bg-slate-800/80 rounded-t-xl mb-2 text-xs text-slate-400">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-yellow-500 inline-block"></span>
                    <span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>
                    <span class="ml-2 font-mono text-[11px] text-slate-300">https://{{ parse_url(url('/'), PHP_URL_HOST) }}/pos</span>
                </div>
                <div class="flex items-center gap-2 font-semibold text-emerald-400">
                    <i class="fas fa-signal"></i> <span>Live Cloud Sync</span>
                </div>
            </div>
            
            <div class="rounded-xl overflow-hidden bg-slate-950 border border-slate-800 relative group">
                <img src="{{ asset('backend/images/preview_dashboard.png') }}" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1556742049-0a67c5574f73?w=1200&q=80';" 
                     alt="MultiShop POS Dashboard" 
                     class="w-full h-auto object-cover max-h-[520px]">
                
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-40"></div>
                
                <!-- Overlay Quick Badges -->
                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between flex-wrap gap-2 text-xs">
                    <span class="bg-slate-900/90 backdrop-blur-md text-white font-bold px-3 py-1.5 rounded-lg border border-slate-700">
                        ⚡ 0.2s Ultra Fast Thermal Billing
                    </span>
                    <span class="bg-orange-600/90 backdrop-blur-md text-white font-bold px-3 py-1.5 rounded-lg">
                        🔄 Multi-Outlet Auto Stock Transfer
                    </span>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ================= STATS STRIP ================= -->
<section class="py-10 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="p-4">
                <div class="text-3xl sm:text-4xl font-extrabold text-orange-600">১,৫০০+</div>
                <div class="text-sm font-semibold text-slate-600 mt-1">সক্রিয় রিটেইল ও আউটলেট শপ</div>
            </div>
            <div class="p-4">
                <div class="text-3xl sm:text-4xl font-extrabold text-slate-900">৯৯.৯%</div>
                <div class="text-sm font-semibold text-slate-600 mt-1">ক্লাউড সার্ভার আপটাইম</div>
            </div>
            <div class="p-4">
                <div class="text-3xl sm:text-4xl font-extrabold text-orange-600">১০M+</div>
                <div class="text-sm font-semibold text-slate-600 mt-1">ইনভয়েস সফলভাবে প্রিন্ট</div>
            </div>
            <div class="p-4">
                <div class="text-3xl sm:text-4xl font-extrabold text-slate-900">২৪/৭</div>
                <div class="text-sm font-semibold text-slate-600 mt-1">ডেডিকেটেড কাস্টমার সাপোর্ট</div>
            </div>
        </div>
    </div>
</section>

<!-- ================= 3 PILLARS SUMMARY ================= -->
<section class="py-16 lg:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-4">
                আপনার বিজনেসের উপযোগী সম্পূর্ণ সমাধান
            </h2>
            <p class="text-slate-600">ছোট রিটেইল দোকান থেকে শুরু করে বড় মাল্টি-আউটলেট চেইন পর্যন্ত সবকিছুর সমন্বয়</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Card 1 -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:border-orange-300 transition-all group">
                <div class="w-14 h-14 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-store"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">সিঙ্গেল শপ ও রিটেইল</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    দ্রুত কাউন্টার সেলস, কাস্টমার বাকির খাতা, সাপ্লায়ার পেমেন্ট, স্টক অ্যালার্ট এবং থার্মাল রিসিপ্ট প্রিন্টিং।
                </p>
                <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                    <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> দ্রুত বারকোড স্ক্যানিং সেলস</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> কাস্টমার ডিউ ও SMS এলার্ট</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> দৈনিক লাভ-ক্ষতির হিসাব</li>
                </ul>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl p-8 border-2 border-orange-500 shadow-lg relative group">
                <div class="absolute -top-3.5 right-6 bg-orange-600 text-white font-extrabold text-[11px] px-3 py-1 rounded-full uppercase tracking-wider">
                    Most Popular
                </div>
                <div class="w-14 h-14 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-network-wired"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">মাল্টি-আউটলেট ও ব্রাঞ্চ</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    একাধিক শাখা বা শোরুমের সেন্ট্রালাইজড স্টক ট্র্যাকিং, আন্তঃব্রাঞ্চ স্টক ট্রান্সফার এবং সমন্বিত রিপোর্ট।
                </p>
                <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                    <li class="flex items-center gap-2"><i class="fas fa-check text-orange-500"></i> রিয়েলটাইম ব্রাঞ্চ স্টক সিন্ক</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-orange-500"></i> ওয়ান-ক্লিক স্টক ট্রান্সফার</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-orange-500"></i> ব্রাঞ্চ ভিত্তিক সেলসম্যান পারমিশন</li>
                </ul>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm hover:shadow-xl hover:border-orange-300 transition-all group">
                <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-cloud"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">অনলাইন ও কুরিয়ার হাব</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    পাঠাও, রেডএক্স, স্টেডফাস্ট কুরিয়ার এপিআই ইন্টিগ্রেশন, অটো ফ্রড চেকার এবং পার্সেল ট্র্যাকিং।
                </p>
                <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                    <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ১-ক্লিক কুরিয়ার এন্ট্রি</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> অটো ফ্রড কাস্টমার ডিটেকশন</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> সিওডি ব্যালেন্স রিকনসিলিয়েশন</li>
                </ul>
            </div>

        </div>

        <div class="text-center mt-12">
            <a href="{{ route('landing.features') }}" class="inline-flex items-center gap-2 text-orange-600 font-bold hover:text-orange-700 transition-colors text-base">
                <span>{{ __('সকল মডিউল ও ফিচারের বিস্তারিত দেখুন') }}</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
    </div>
</section>

<!-- ================= HARDWARE TEASER STRIP ================= -->
<section class="py-16 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-50 px-3 py-1 rounded-full">
                    Official Hardware
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-2">
                    অফিসিয়াল পিওএস হার্ডওয়্যার ও ডিভাইস
                </h2>
                <p class="text-slate-600 text-sm sm:text-base mt-1">স্টুডিও কোয়ালিটি সম্পন্ন ডিভাইসসমূহ, শতভাগ গ্যারান্টি সহ</p>
            </div>
            <a href="{{ route('landing.hardware') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm text-white bg-slate-900 hover:bg-orange-600 transition-colors self-start md:self-auto shadow-sm">
                <span>{{ __('সকল হার্ডওয়্যার ও দাম দেখুন') }}</span>
                <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- Top 4 Hardware Items Preview -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach(array_slice($products, 0, 4) as $item)
            @php
                $regularPrice = (float)($item['regular_price'] ?? ($item['price'] * 1.2));
                $salePrice = (float)($item['price'] ?? 0);
                $imageUrl = (!empty($item['image']) && file_exists(public_path($item['image']))) 
                    ? asset($item['image']) 
                    : asset('backend/images/hardware/pos_thermal_printer.jpg');
            @endphp
            <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200 hover:border-orange-300 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <div class="w-full h-44 rounded-xl bg-white border border-slate-100 flex items-center justify-center p-4 mb-4 overflow-hidden">
                        <img src="{{ $imageUrl }}" alt="{{ $item['name_bn'] }}" class="max-h-36 max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <span class="text-[11px] font-bold text-orange-600 bg-orange-100 px-2 py-0.5 rounded">
                        {{ $item['category_bn'] ?? 'হার্ডওয়্যার' }}
                    </span>
                    <h4 class="font-bold text-slate-900 text-base mt-2 line-clamp-1">{{ $item['name_bn'] }}</h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $item['specs_bn'] ?? '' }}</p>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-200 flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400 line-through">৳ {{ number_format($regularPrice, 0) }}</div>
                        <div class="text-lg font-extrabold text-orange-600">৳ {{ number_format($salePrice, 0) }}</div>
                    </div>
                    <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello, I want to order/inquire about: ' . $item['name_bn'] . ' (Price: ৳' . $salePrice . ')') }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-700 transition-colors flex items-center gap-1">
                        <i class="fab fa-whatsapp"></i> অর্ডার
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= PRICING TEASER STRIP ================= -->
<section class="py-16 lg:py-24 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
            Transparent Pricing
        </span>
        <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 mb-4">
            সহজ ও সাশ্রয়ী প্যাকেজ
        </h2>
        <p class="text-slate-600 max-w-xl mx-auto mb-10">কোনো লুকানো চার্জ নেই। আপনার প্রয়োজন মতো মাসিক বা বাৎসরিক প্যাকেজ বেছে নিন।</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto text-left">
            @forelse($plans as $plan)
            <div class="bg-white rounded-2xl p-7 border {{ $loop->iteration == 2 ? 'border-2 border-orange-500 shadow-xl' : 'border-slate-200 shadow-sm' }} flex flex-col justify-between">
                <div>
                    @if($loop->iteration == 2)
                        <span class="text-[10px] font-extrabold uppercase tracking-wider bg-orange-600 text-white px-2.5 py-1 rounded-full mb-3 inline-block">Best Value</span>
                    @endif
                    <h3 class="text-xl font-bold text-slate-900">{{ $plan->name }}</h3>
                    <p class="text-slate-500 text-xs mt-1">{{ $plan->description ?? 'সম্পূর্ণ রিটেইল ফিচার' }}</p>

                    <div class="my-6">
                        <span class="text-3xl font-extrabold text-slate-900">৳ {{ number_format((float)($plan->price ?? 0), 0) }}</span>
                        <span class="text-slate-500 text-xs">/ {{ $plan->billing_period ?? 'মাস' }}</span>
                    </div>

                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> {{ $plan->max_branches ?? 1 }} টি ব্রাঞ্চ / আউটলেট</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> {{ $plan->max_users ?? 5 }} জন ইউজার / সেলসম্যান</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> আনলিমিটেড প্রোডাক্ট ও ইনভয়েস</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-emerald-500"></i> ক্লাউড ব্যাকআপ ও সাপোর্ট</li>
                    </ul>
                </div>

                <a href="{{ route('saas.signup', ['plan' => $plan->slug]) }}" class="mt-8 w-full py-3 text-center rounded-xl font-bold text-sm {{ $loop->iteration == 2 ? 'bg-orange-600 text-white hover:bg-orange-700' : 'bg-slate-900 text-white hover:bg-orange-600' }} transition-colors shadow-sm">
                    {{ __('প্যাকেজটি বেছে নিন') }}
                </a>
            </div>
            @empty
            <div class="col-span-3 text-center py-6 text-slate-500">প্যাকেজ লোড হচ্ছে...</div>
            @endforelse
        </div>

        <div class="mt-10">
            <a href="{{ route('landing.pricing') }}" class="font-bold text-orange-600 hover:text-orange-700 transition-colors inline-flex items-center gap-1.5">
                <span>{{ __('সকল ফিচার তুলনা ও বাৎসরিক ছাড় দেখুন') }}</span>
                <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>

<!-- ================= CONVERSION BANNER ================= -->
<section class="py-16 bg-gradient-to-r from-orange-600 via-amber-600 to-orange-700 text-white text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-4xl font-extrabold mb-4">
            আজই আপনার ব্যবসাকে করুন সম্পূর্ণ ডিজিটাল ও অটোমেটেড
        </h2>
        <p class="text-orange-100 text-base sm:text-lg mb-8 max-w-2xl mx-auto">
            ১৪ দিনের ফ্রি ট্রায়ালে কোনো খরচ ছাড়াই সফটওয়্যারটি চালিয়ে দেখুন। আমাদের টিম আপনাকে সম্পূর্ণ সেটআপে সাহায্য করবে।
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('saas.signup') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl font-extrabold text-base text-orange-900 bg-white shadow-xl hover:bg-orange-50 transition-all">
                {{ __('ফ্রি ট্রায়াল শুরু করুন') }}
            </a>
            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="w-full sm:w-auto px-7 py-4 rounded-xl font-bold text-base text-white border-2 border-white/70 hover:bg-white/10 transition-all flex items-center justify-center gap-2">
                <i class="fab fa-whatsapp text-lg"></i>
                <span>{{ __('সরাসরি কথা বলুন') }}</span>
            </a>
        </div>
    </div>
</section>

@endsection
