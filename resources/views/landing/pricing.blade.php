@extends('landing.layout')

@section('title', 'Simple, Transparent Pricing Plans — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', 'Explore scalable subscription plans for single counters, retail shops, and multi-branch chains with zero setup fees and 14 days free trial.')

@section('content')
    <!-- Page Header Hero -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">price_check</span>
                <span>TRANSPARENT CLOUD PRICING</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                সহজ ও সাশ্রয়ী <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">সাবস্ক্রিপশন প্ল্যান</span>
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                কোনো লুকানো চার্জ নেই। ১৪ দিনের ফ্রি ট্রায়াল দিয়ে শুরু করুন। যেকোনো সময় প্ল্যান পরিবর্তন বা ক্যানসেল করার সুবিধা।
            </p>
        </div>
    </section>

    <!-- ================= DYNAMIC SAAS PLANS SECTION ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface" id="pricing-plans">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 items-stretch">
                @forelse($plans as $plan)
                @php
                    $isPopular = (bool)($plan->is_popular ?? false);
                @endphp
                <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border-2 {{ $isPopular ? 'border-primary shadow-2xl scale-[1.02]' : 'border-border-subtle shadow-md hover:shadow-xl' }} transition-all flex flex-col justify-between relative overflow-hidden group">
                    @if($isPopular)
                        <div class="absolute top-0 right-0 bg-primary text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-bl-xl shadow-xs">
                            Most Popular ⭐
                        </div>
                    @endif

                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-11 h-11 rounded-xl {{ $isPopular ? 'bg-primary text-white' : 'bg-primary-fixed text-primary' }} flex items-center justify-center font-bold">
                                <span class="material-symbols-outlined text-[24px]">verified</span>
                            </div>
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-on-surface">{{ $plan->name }}</h3>
                                <p class="text-xs text-on-surface-variant">{{ $plan->slug ?? 'Standard Retail Plan' }}</p>
                            </div>
                        </div>

                        <div class="my-5 p-4 rounded-xl bg-surface-container-low border border-border-subtle">
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl sm:text-4xl font-extrabold text-primary">৳ {{ number_format($plan->monthly_price, 0) }}</span>
                                <span class="text-xs text-slate-500 font-medium">/ মাস</span>
                            </div>
                            @if(!empty($plan->yearly_price) && $plan->yearly_price > 0)
                                <p class="text-[11px] text-tertiary font-bold mt-1">
                                    বার্ষিক বিলিংয়ে ৳ {{ number_format($plan->yearly_price, 0) }} / বছর (সাশ্রয়ী)
                                </p>
                            @endif
                        </div>

                        <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                            {{ $plan->description ?? 'Single & multi-store point of sale system with advanced inventory & automated SMS.' }}
                        </p>

                        <!-- Features Checklist -->
                        <div class="space-y-2.5 pt-3 border-t border-border-subtle/80 text-xs sm:text-sm text-slate-700">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                <span>সর্বোচ্চ আউটলেট: <strong>{{ $plan->max_branches ?? 1 }} টি</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                <span>সর্বোচ্চ ইউজার / ক্যাশিয়ার: <strong>{{ $plan->max_users ?? 3 }} জন</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                <span>সর্বোচ্চ পণ্য (SKU): <strong>{{ $plan->max_products ?? 1000 }} টি</strong></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                <span>১-ক্লিক কুরিয়ার কনসাইনমেন্ট ও প্রিন্ট</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                <span>২৪/৭ এক্সপার্ট ফোন ও WhatsApp সাপোর্ট</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-border-subtle">
                        <a href="{{ route('saas.signup') }}" class="w-full py-3 px-4 rounded-xl {{ $isPopular ? 'bg-primary text-white shadow-lg hover:bg-primary-container' : 'bg-surface-container-high text-primary hover:bg-primary hover:text-white' }} font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all">
                            <span>14-Day Free Trial শুরু করুন</span>
                            <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
                @empty
                <!-- Fallback Standard Static Cards if no DB plans configured -->
                <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-md hover:shadow-xl transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-primary-fixed text-primary flex items-center justify-center font-bold mb-3">
                            <span class="material-symbols-outlined text-[24px]">storefront</span>
                        </div>
                        <h3 class="text-xl font-bold text-on-surface">Starter Shop</h3>
                        <p class="text-xs text-on-surface-variant">ছোট রিটেইল দোকান ও কাউন্টারের জন্য</p>
                        <div class="my-4 p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="text-3xl font-bold text-primary">৳ ৮০০</span>
                            <span class="text-xs text-slate-500">/ মাস</span>
                        </div>
                        <ul class="space-y-2 text-xs text-slate-700">
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> ১টি শপ কাউন্টার</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> আনলিমিটেড সেলস ইনভয়েস</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> বারকোড ও থার্মাল রিসিপ্ট</li>
                        </ul>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="mt-6 py-2.5 px-4 rounded-xl bg-primary-container text-white text-xs font-bold text-center block">Start Free Trial</a>
                </div>
                <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-primary shadow-2xl scale-105 flex flex-col justify-between">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold uppercase">পপুলার</span>
                        <h3 class="text-xl font-bold text-on-surface mt-2">Growth Retailer</h3>
                        <p class="text-xs text-on-surface-variant">সুপারশপ ও গ্রোইং রিটেইলারের জন্য</p>
                        <div class="my-4 p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="text-3xl font-bold text-primary">৳ ১,৫০০</span>
                            <span class="text-xs text-slate-500">/ মাস</span>
                        </div>
                        <ul class="space-y-2 text-xs text-slate-700">
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> ৩টি আউটলেট সিঙ্ক</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> কুরিয়ার অটো বুকিং API</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> কাস্টমার ডিউ ও এসএমএস অ্যালার্ট</li>
                        </ul>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="mt-6 py-2.5 px-4 rounded-xl bg-primary text-white text-xs font-bold text-center block">Start Free Trial</a>
                </div>
                <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-md hover:shadow-xl transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-secondary-fixed text-secondary flex items-center justify-center font-bold mb-3">
                            <span class="material-symbols-outlined text-[24px]">corporate_fare</span>
                        </div>
                        <h3 class="text-xl font-bold text-on-surface">Enterprise Chain</h3>
                        <p class="text-xs text-on-surface-variant">মাল্টি-ব্রাঞ্চ ও সেন্ট্রাল ওয়্যারহাউজের জন্য</p>
                        <div class="my-4 p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                            <span class="text-3xl font-bold text-primary">৳ ৩,০০০</span>
                            <span class="text-xs text-slate-500">/ মাস</span>
                        </div>
                        <ul class="space-y-2 text-xs text-slate-700">
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> আনলিমিটেড ব্রাঞ্চ ও ওয়্যারহাউজ</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> পূর্ণাঙ্গ ডাবল-এন্ট্রি ERP</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[16px]">check_circle</span> ডেডিকেটেড সাপোর্ট ম্যানেজার</li>
                        </ul>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="mt-6 py-2.5 px-4 rounded-xl bg-primary-container text-white text-xs font-bold text-center block">Start Free Trial</a>
                </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- ================= SECTION: INTERACTIVE ROI & SAVINGS CALCULATOR ================= -->
    <section class="w-full py-14 sm:py-20 lg:py-24 bg-surface-canvas relative overflow-hidden" id="roi-calculator">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">calculate</span>
                    <span>FINANCIAL IMPACT CALCULATOR</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                    হিসেব করুন আপনার দোকানে <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">মাসিক কত টাকা ও সময় বাঁচবে</span>
                </h2>
            </div>

            <!-- Interactive ROI Calculator Card (2 Columns) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                <!-- Left: Sliders -->
                <div class="lg:col-span-7 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-md space-y-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">tune</span>
                            <span>আপনার বর্তমান ব্যবসার পরিসংখ্যান সেট করুন:</span>
                        </h3>
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label for="roi-orders-slider" class="text-xs sm:text-sm font-bold text-slate-700">দৈনিক গড় ইনভয়েস / বিল সংখ্যা:</label>
                                    <span class="px-3 py-1 rounded-lg bg-indigo-50 text-primary font-bold text-sm font-mono"><span id="val-orders">80</span> টি বিল/দিন</span>
                                </div>
                                <input type="range" id="roi-orders-slider" min="10" max="800" step="10" value="80" class="modern-slider w-full" oninput="calculateROI()"/>
                            </div>
                            <div class="space-y-2 pt-2">
                                <div class="flex items-center justify-between">
                                    <label for="roi-outlets-slider" class="text-xs sm:text-sm font-bold text-slate-700">মোট আউটলেট / ব্রাঞ্চ সংখ্যা:</label>
                                    <span class="px-3 py-1 rounded-lg bg-orange-100 text-secondary-container font-bold text-sm font-mono"><span id="val-outlets">1</span> টি ব্রাঞ্চ</span>
                                </div>
                                <input type="range" id="roi-outlets-slider" min="1" max="15" step="1" value="1" class="modern-slider w-full" oninput="calculateROI()"/>
                            </div>
                            <div class="space-y-2 pt-2">
                                <div class="flex items-center justify-between">
                                    <label for="roi-aov-slider" class="text-xs sm:text-sm font-bold text-slate-700">গড় ইনভয়েস মূল্য (AOV):</label>
                                    <span class="px-3 py-1 rounded-lg bg-emerald-100 text-tertiary font-bold text-sm font-mono">৳ <span id="val-aov">850</span> BDT</span>
                                </div>
                                <input type="range" id="roi-aov-slider" min="150" max="4000" step="50" value="850" class="modern-slider w-full" oninput="calculateROI()"/>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Output -->
                <div class="lg:col-span-5 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white shadow-2xl flex flex-col justify-between relative overflow-hidden border border-indigo-900/50">
                    <div class="text-center py-4 bg-white/5 rounded-2xl border border-white/10 mb-6 backdrop-blur-xs">
                        <p class="text-xs text-slate-300 uppercase tracking-wider font-semibold">মাসিক আনুমানিক লাভ ও সাশ্রয়</p>
                        <p class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-emerald-400 mt-2 font-mono">
                            ৳ <span id="roi-monthly-savings">34,680</span>
                        </p>
                    </div>
                    <div class="space-y-2.5 pt-4 border-t border-indigo-800/60">
                        <a href="{{ route('saas.signup') }}" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-primary-container via-indigo-600 to-secondary-container text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 hover:opacity-95 shadow-lg transition-all">
                            <span>14-Day Free Trial শুরু করুন</span>
                            <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= FINAL HIGH-CONVERSION CTA BANNER ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-gradient-to-r from-primary via-indigo-electric to-primary-container text-on-primary">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6">
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight font-headline">
                Start Scaling Your Retail Business Today
            </h2>
            <p class="text-sm sm:text-base md:text-lg max-w-2xl mx-auto opacity-90 leading-relaxed px-2">
                14-day free trial. No credit card required. Instant activation in 60 seconds.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4">
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface-card text-primary font-bold text-sm sm:text-base hover:bg-surface transition-colors shadow-lg hover:shadow-2xl" href="{{ route('saas.signup') }}">
                    Start 14-Day Free Trial
                </a>
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-secondary-container text-on-secondary font-bold text-sm sm:text-base hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20know%20about%20pricing" target="_blank">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection
