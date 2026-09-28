@extends('landing.layout')

@section('title', ($comName ?? 'SM Cloud POS') . ' — All-in-One Cloud POS, Single Shop, Multi-Outlet & eCommerce Platform')

@section('content')
    <!-- ================= HERO SECTION ================= -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-6 pb-16 sm:pt-10 sm:pb-20 lg:pt-14 lg:pb-28">
        <!-- Ambient Specular Glow Elements -->
        <div class="absolute top-0 right-1/4 w-72 sm:w-96 h-72 sm:h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none -z-0"></div>
        <div class="absolute bottom-10 left-10 w-60 sm:w-80 h-60 sm:h-80 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none -z-0"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Announcement Eyebrow Pill -->
            <div class="flex justify-center mb-4 sm:mb-6">
                <div class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-1.5 rounded-full bg-surface-card/90 shadow-sm border border-border-subtle/50 max-w-full text-center">
                    <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full bg-tertiary animate-pulse shrink-0"></span>
                    <span class="font-label-sm text-[11px] sm:text-xs text-primary font-bold tracking-wide uppercase truncate">
                        ⚡ Bangladesh's #1 Cloud POS &amp; eCommerce Operating System
                    </span>
                    <span class="material-symbols-outlined text-[14px] sm:text-[16px] text-primary shrink-0">arrow_forward</span>
                </div>
            </div>

            <!-- Main Headline & Bilingual Subtitle -->
            <div class="text-center max-w-4xl mx-auto space-y-3 sm:space-y-4 mb-8 sm:mb-10">
                <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-6xl text-on-surface font-extrabold tracking-tight leading-[1.2] font-headline">
                    Build &amp; Scale Your Single Shop, <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">Multi-Shop Chain</span> &amp; Online Store
                </h1>
                <p class="text-sm sm:text-base md:text-lg text-on-surface-variant font-medium max-w-3xl mx-auto leading-relaxed px-2">
                    কাউন্টার পিওএস বিলিং, মাল্টি-আউটলেট স্টক সিন্ক, কুরিয়ার অটোমেশন ও সম্পূর্ণ হিসাব রাখুন এক ক্লিকে। {{ $comName }} brings zero-latency billing, warehouse transfers &amp; bKash direct checkout.
                </p>
            </div>

            <!-- Hero Call-To-Actions (Stack nicely on mobile) -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-4 max-w-md sm:max-w-none mx-auto mb-10 sm:mb-14">
                <a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-label-md text-label-md text-on-primary bg-primary-container shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-all text-center" href="{{ route('saas.signup') }}">
                    <span>Start 14-Day Free Trial</span>
                    <span class="material-symbols-outlined text-[18px]">rocket_launch</span>
                </a>
                <button class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl font-label-md text-label-md text-on-surface bg-surface-card shadow-sm hover:bg-surface-container-high transition-all text-center border border-border-subtle" onclick="document.getElementById('demo-modal').classList.remove('hidden')">
                    <span class="material-symbols-outlined text-primary text-[20px]">play_circle</span>
                    <span>Book Live Demo</span>
                </button>
                <a class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl font-label-md text-label-md text-on-tertiary bg-tertiary-container hover:bg-tertiary shadow-sm transition-all text-center" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20would%20like%20a%20consultation" target="_blank">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    <span>WhatsApp ({{ $primaryPhone }})</span>
                </a>
            </div>

            <!-- Trust Metrics Pills -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4 max-w-3xl mx-auto mb-12 sm:mb-16">
                <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                    <p class="text-xl sm:text-2xl lg:text-3xl text-primary font-bold">150+</p>
                    <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Active Retailers</p>
                </div>
                <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                    <p class="text-xl sm:text-2xl lg:text-3xl text-secondary-container font-bold">10x</p>
                    <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Faster Counter Sales</p>
                </div>
                <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                    <p class="text-xl sm:text-2xl lg:text-3xl text-tertiary font-bold">99.9%</p>
                    <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Cloud Uptime SLA</p>
                </div>
                <div class="p-3 sm:p-4 rounded-xl bg-surface-card shadow-sm text-center border border-border-subtle/60">
                    <p class="text-xl sm:text-2xl lg:text-3xl text-indigo-electric font-bold">Zero</p>
                    <p class="text-[10px] sm:text-xs text-on-surface-variant uppercase tracking-wider mt-0.5 font-semibold">Hardware Lock-in</p>
                </div>
            </div>

            <!-- Hero Visual Showcase Mockup Container with Floating Micro-Cards -->
            <div class="relative max-w-5xl mx-auto mt-2 sm:mt-4">
                <!-- Ambient decorative glow -->
                <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-full h-72 bg-primary/10 blur-3xl rounded-full pointer-events-none -z-0"></div>
                
                <!-- Main Desktop Command Center Mockup Window -->
                <div class="relative rounded-xl sm:rounded-2xl p-1.5 sm:p-3 bg-surface-card/90 backdrop-blur-md shadow-2xl border border-border-subtle overflow-hidden z-10">
                    <div class="flex items-center justify-between px-2.5 sm:px-3 py-1.5 sm:py-2 border-b border-border-subtle bg-surface-container-low rounded-t-lg sm:rounded-t-xl mb-1 sm:mb-1.5">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-error/70"></span>
                            <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-secondary-container/70"></span>
                            <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-tertiary/70"></span>
                        </div>
                        <span class="text-[10px] sm:text-xs text-on-surface-variant font-medium flex items-center gap-1">
                            <span class="material-symbols-outlined text-[12px] sm:text-[14px] text-tertiary">lock</span>
                            {{ url('/admin/dashboard') }}
                        </span>
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-tertiary animate-pulse"></span>
                            <span class="text-[10px] sm:text-xs text-tertiary font-bold">Live Sync</span>
                        </div>
                    </div>
                    <img alt="{{ $comName }} Command Center Dashboard" class="w-full h-auto object-cover rounded-md sm:rounded-lg shadow-inner" src="{{ asset('backend/images/landing/dashboard_hero.png') }}"/>
                </div>

                <!-- Overlapping Mobile Phone Mockup (Visible on all devices) -->
                <div class="absolute -bottom-4 sm:-bottom-10 -right-1 sm:-right-6 md:-right-8 w-28 sm:w-52 md:w-60 z-20 rounded-[1.2rem] sm:rounded-[2.2rem] p-1 sm:p-2 bg-inverse-surface shadow-[0_15px_35px_-8px_rgba(0,0,0,0.5)] sm:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.4)] border sm:border-4 border-slate-subtle/30 transform hover:scale-105 transition-all duration-300 block">
                    <div class="relative rounded-[1rem] sm:rounded-[1.8rem] overflow-hidden bg-surface-canvas shadow-inner border border-surface-card/20">
                        <div class="absolute top-1 sm:top-1.5 left-1/2 -translate-x-1/2 w-8 sm:w-16 h-2 sm:h-3.5 bg-inverse-surface rounded-full z-30 flex items-center justify-center">
                            <div class="w-1 sm:w-2 h-1 sm:h-2 rounded-full bg-surface-variant/30"></div>
                        </div>
                        <img alt="{{ $comName }} Mobile App &amp; Fast Cashier Terminal" class="w-full h-auto object-cover" src="{{ asset('backend/images/landing/solution_mobile.png') }}"/>
                    </div>
                    <!-- Mobile Badge Pill -->
                    <div class="absolute -bottom-2 sm:-bottom-3 left-1/2 -translate-x-1/2 px-2 py-0.5 sm:px-3 sm:py-1 bg-primary text-on-primary rounded-full shadow-lg text-[8px] sm:text-xs font-bold flex items-center gap-1 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[10px] sm:text-[13px]">phone_iphone</span>
                        <span>Mobile POS</span>
                    </div>
                </div>

                <!-- Floating Glassmorphism Metric Badges (Desktop Only) -->
                <div class="hidden md:flex items-center gap-3 absolute -top-5 -left-6 bg-surface-card/95 backdrop-blur-md p-3.5 rounded-xl shadow-lg border border-border-subtle z-30 animate-bounce" style="animation-duration: 4s;">
                    <div class="w-9 h-9 rounded-lg bg-tertiary-container flex items-center justify-center text-on-tertiary shrink-0">
                        <span class="material-symbols-outlined text-[20px]">sync_saved_locally</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-tertiary font-bold uppercase tracking-wide">Live Multi-Branch Sync</p>
                        <p class="text-xs sm:text-sm text-on-surface font-bold">50+ Counters Connected</p>
                    </div>
                </div>

                <div class="hidden lg:flex items-center gap-3 absolute top-1/2 -left-8 -translate-y-1/2 bg-surface-card/95 backdrop-blur-md p-3.5 rounded-xl shadow-lg border border-border-subtle z-30">
                    <div class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center text-on-primary shrink-0">
                        <span class="material-symbols-outlined text-[20px]">devices</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-on-surface-variant uppercase font-semibold">Unified Engine</p>
                        <p class="text-xs sm:text-sm text-on-surface font-bold">Mobile &amp; Counter Unified</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-3 absolute bottom-4 left-6 bg-surface-card/95 backdrop-blur-md p-3.5 rounded-xl shadow-lg border border-border-subtle z-30">
                    <div class="w-9 h-9 rounded-lg bg-secondary-container flex items-center justify-center text-on-secondary shrink-0">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-on-surface-variant uppercase font-semibold">Instant Reconciliation</p>
                        <p class="text-xs sm:text-sm text-on-surface font-bold">bKash &amp; Courier 1-Click</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= TRUSTED INTEGRATIONS & LOGO MARQUEE ================= -->
    <section class="w-full bg-surface-card py-8 sm:py-10 shadow-xs border-y border-border-subtle/80">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-[10px] sm:text-xs text-on-surface-variant font-bold tracking-widest uppercase mb-6 sm:mb-8">
                Integrated Local Gateways, Automated Couriers &amp; Scalable Tech Stack
            </p>
            <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-4 lg:gap-8">
                <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-secondary-container shrink-0"></span> bKash Direct Merchant
                </div>
                <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-secondary shrink-0"></span> Nagad API
                </div>
                <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary shrink-0"></span> SSLCommerz
                </div>
                <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-electric shrink-0"></span> Stripe Cards
                </div>
                <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-tertiary shrink-0"></span> SteadFast Logistics
                </div>
                <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-error shrink-0"></span> Pathao Courier
                </div>
                <div class="flex items-center gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg bg-surface-container-low text-xs sm:text-sm text-on-surface font-bold shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary-container shrink-0"></span> Flutter iOS &amp; Android
                </div>
            </div>
        </div>
    </section>

    <!-- ================= UNIFIED ARCHITECTURE FLOW (STOREA STYLE) ================= -->
    <section class="relative overflow-hidden bg-white py-14 sm:py-20 lg:py-28 text-slate-800 border-y border-slate-200/80" id="unified-system">
        <!-- Background Subtle Warm Grid & Ambient Glows -->
        <div class="pointer-events-none absolute inset-0 opacity-[0.4] [mask-image:radial-gradient(70%_70%_at_50%_35%,black,transparent)]" style="background-image: linear-gradient(to right, rgba(234,88,12,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(234,88,12,0.08) 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-10 -left-20 h-80 w-80 rounded-full bg-orange-500/10 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-10 -right-20 h-80 w-80 rounded-full bg-amber-500/10 blur-3xl"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Heading -->
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-orange-50 border border-orange-200 text-[11px] font-bold uppercase tracking-wider text-orange-700 mb-3 sm:mb-4 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-600 animate-ping"></span>
                    The Unified Engine
                </div>
                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight font-headline">
                    One system runs your <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-amber-600">whole business</span>
                </h2>
                <p class="mt-3 sm:mt-4 text-xs sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed px-2">
                    কাউন্টার সেলস, অনলাইন স্টোর, মাল্টি-আউটলেট ওয়্যারহাউজ বা কুরিয়ার ট্র্যাকিং — <span class="text-orange-700 font-bold">{{ $comName }}</span> সব এক জায়গায় পরিচালনা করে। কোনো আলাদা সফটওয়্যার বা সাবস্ক্রিপশন জট নেই।
                </p>
            </div>

            <!-- Responsive 3-Column Horizontal Architecture Flow -->
            <div class="mt-6 sm:mt-10 max-w-4xl mx-auto overflow-hidden">
                
                <!-- Comparison Track: The Old Way vs The Automated Way -->
                <div class="flex items-center gap-1.5 sm:gap-4 max-w-4xl mx-auto mb-5 sm:mb-8">
                    <div class="w-20 sm:w-48 shrink-0 text-right text-[8px] sm:text-xs font-semibold text-slate-500 leading-tight">
                        <span>The old way · <span class="hidden sm:inline">৫+ আলাদা </span>সফটওয়্যার</span>
                    </div>
                    <div class="relative flex-1 h-px bg-gradient-to-r from-slate-200 via-rose-300 to-slate-200">
                        <span class="sst-dot-blocked bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.8)]"></span>
                        <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 rounded-full border border-rose-200 bg-rose-50 px-1.5 sm:px-2.5 py-0.5 text-[7px] sm:text-[10px] font-bold text-rose-700 shadow-xs flex items-center gap-0.5 sm:gap-1 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[9px] sm:text-xs">close</span>
                            <span>Data Conflicts · <span class="hidden sm:inline">৫টি বিল · </span>Out of Sync</span>
                        </span>
                    </div>
                    <div class="w-20 sm:w-48 shrink-0 text-[8px] sm:text-xs font-semibold text-emerald-600 flex items-center gap-1 sm:gap-1.5 leading-tight">
                        <span class="w-1.5 sm:w-2 h-1.5 sm:h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                        <span>A store that runs itself</span>
                    </div>
                </div>

                <!-- Interactive Animated 3-Column Architecture Flow -->
                <div class="flex items-center justify-between gap-1 sm:gap-4">
                    
                    <!-- Left: Your Store / Source -->
                    <div class="w-[78px] xs:w-[88px] sm:w-48 shrink-0 flex flex-col items-center text-center p-1.5 sm:p-5 border sm:border-2 border-slate-200 bg-white shadow-sm sm:shadow-lg rounded-xl sm:rounded-2xl transition-all hover:border-orange-500/60 hover:shadow-xl">
                        <span class="flex items-center justify-center w-7 h-7 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl bg-orange-50 text-orange-600 border border-orange-200 shadow-xs mb-1 sm:mb-2.5">
                            <span class="material-symbols-outlined text-base sm:text-2xl">storefront</span>
                        </span>
                        <div class="text-[9px] sm:text-base font-bold text-slate-900 font-headline leading-tight">Your Store</div>
                        <div class="text-[6.5px] sm:text-[11px] text-slate-500 mt-0.5 font-medium leading-tight">Physical · Online · Multi-Branch</div>
                    </div>

                    <!-- Flow Connector: Left -> Center Core -->
                    <div class="relative flex-1 mx-0.5 sm:mx-0 h-0.5 bg-gradient-to-r from-orange-300 via-orange-400 to-orange-500 rounded-full">
                        <span class="sst-dot bg-orange-600 shadow-[0_0_8px_#ea580c]" style="animation-delay: 0s;"></span>
                        <span class="sst-dot bg-orange-600 shadow-[0_0_8px_#ea580c]" style="animation-delay: 0.8s;"></span>
                        <span class="sst-dot bg-orange-600 shadow-[0_0_8px_#ea580c]" style="animation-delay: 1.6s;"></span>
                    </div>

                    <!-- Center: SM Cloud POS Core Engine (Dark Orange Gradient + Glowing Pulse) -->
                    <div class="w-[90px] xs:w-[102px] sm:w-52 shrink-0 flex flex-col items-center text-center p-1.5 sm:p-5 border sm:border-2 border-orange-400 bg-gradient-to-br from-orange-600 via-orange-600 to-amber-700 shadow-lg sm:shadow-2xl shadow-orange-500/25 rounded-xl sm:rounded-2xl sst-core text-white">
                        <span class="flex items-center justify-center w-7 h-7 sm:w-14 sm:h-14 rounded-lg sm:rounded-2xl bg-white text-orange-600 shadow-sm sm:shadow-md mb-1 sm:mb-3">
                            <span class="material-symbols-outlined text-base sm:text-3xl font-bold">hub</span>
                        </span>
                        <div class="text-[9px] sm:text-base font-extrabold font-headline tracking-wide leading-tight">
                            {{ $comName }}
                        </div>
                        <div class="text-[6.5px] sm:text-[11px] text-orange-100 mt-0.5 sm:mt-1 font-semibold bg-orange-800/40 px-1 sm:px-2.5 py-0.2 sm:py-0.5 rounded-full border border-orange-300/40 whitespace-nowrap leading-tight">
                            1 unified database
                        </div>
                    </div>

                    <!-- Right: 5 Staggered Modules Flowing from Core with Live Connectors -->
                    <div class="flex-1 ml-0.5 sm:ml-0 space-y-1 sm:space-y-3">
                        
                        <!-- Module 1: POS & Receipts -->
                        <div class="flex items-center gap-1 sm:gap-3">
                            <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(234, 88, 12, 0.35));">
                                <span class="sst-dot" style="background: #ea580c; box-shadow: 0 0 6px #ea580c; animation-delay: 0s;"></span>
                            </div>
                            <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-orange-500 transition-all" style="animation-delay: 0.15s;">
                                <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-orange-50 text-orange-600 border border-orange-100 shrink-0">
                                    <span class="material-symbols-outlined text-[13px] sm:text-lg">point_of_sale</span>
                                </span>
                                <div class="text-left min-w-0">
                                    <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">POS &amp; Thermal Receipts</div>
                                    <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">Barcode, 80mm/58mm</div>
                                </div>
                            </div>
                        </div>

                        <!-- Module 2: Inventory & Stock -->
                        <div class="flex items-center gap-1 sm:gap-3">
                            <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(217, 119, 6, 0.35));">
                                <span class="sst-dot" style="background: #d97706; box-shadow: 0 0 6px #d97706; animation-delay: 0.45s;"></span>
                            </div>
                            <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-amber-500 transition-all" style="animation-delay: 0.27s;">
                                <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-amber-50 text-amber-600 border border-amber-100 shrink-0">
                                    <span class="material-symbols-outlined text-[13px] sm:text-lg">inventory_2</span>
                                </span>
                                <div class="text-left min-w-0">
                                    <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">Inventory &amp; Batch Stock</div>
                                    <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">Multi-warehouse &amp; Alerts</div>
                                </div>
                            </div>
                        </div>

                        <!-- Module 3: Courier Automation -->
                        <div class="flex items-center gap-1 sm:gap-3">
                            <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(194, 65, 12, 0.35));">
                                <span class="sst-dot" style="background: #c2410c; box-shadow: 0 0 6px #c2410c; animation-delay: 0.9s;"></span>
                            </div>
                            <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-orange-600 transition-all" style="animation-delay: 0.39s;">
                                <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-orange-50 text-orange-700 border border-orange-200 shrink-0">
                                    <span class="material-symbols-outlined text-[13px] sm:text-lg">local_shipping</span>
                                </span>
                                <div class="text-left min-w-0">
                                    <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">SteadFast &amp; Couriers</div>
                                    <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">1-Click Booking &amp; Sync</div>
                                </div>
                            </div>
                        </div>

                        <!-- Module 4: SMS & Customer Engagements -->
                        <div class="flex items-center gap-1 sm:gap-3">
                            <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(225, 29, 72, 0.35));">
                                <span class="sst-dot" style="background: #e11d48; box-shadow: 0 0 6px #e11d48; animation-delay: 1.35s;"></span>
                            </div>
                            <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-rose-500 transition-all" style="animation-delay: 0.51s;">
                                <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-rose-50 text-rose-600 border border-rose-100 shrink-0">
                                    <span class="material-symbols-outlined text-[13px] sm:text-lg">sms</span>
                                </span>
                                <div class="text-left min-w-0">
                                    <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">SMS &amp; Due Reminders</div>
                                    <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">Auto Invoice &amp; OTP</div>
                                </div>
                            </div>
                        </div>

                        <!-- Module 5: Real-time Profit & Reports -->
                        <div class="flex items-center gap-1 sm:gap-3">
                            <div class="relative w-3 sm:flex-1 h-0.5 rounded-full shrink-0" style="background: linear-gradient(to right, rgba(234, 88, 12, 0.7), rgba(16, 185, 129, 0.35));">
                                <span class="sst-dot" style="background: #10b981; box-shadow: 0 0 6px #10b981; animation-delay: 1.8s;"></span>
                            </div>
                            <div class="sst-feature flex items-center gap-1 sm:gap-3 rounded-lg sm:rounded-xl border border-slate-200 bg-white p-1 sm:px-4 sm:py-2.5 w-full sm:w-60 shadow-2xs sm:shadow-xs hover:shadow-md hover:border-emerald-500 transition-all" style="animation-delay: 0.63s;">
                                <span class="flex items-center justify-center w-5 h-5 sm:w-8 sm:h-8 rounded sm:rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0">
                                    <span class="material-symbols-outlined text-[13px] sm:text-lg">trending_up</span>
                                </span>
                                <div class="text-left min-w-0">
                                    <div class="text-[8px] sm:text-sm font-bold text-slate-900 truncate sm:whitespace-normal">Live Profit &amp; Reports</div>
                                    <div class="text-[6px] sm:text-[10px] text-slate-500 font-medium truncate sm:whitespace-normal">P&amp;L, Loss &amp; Expense</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= SECTION: BEFORE VS AFTER TRANSFORMATION ================= -->
    <section class="w-full py-14 sm:py-20 bg-surface-container-low border-t border-border-subtle/80 relative overflow-hidden" id="before-after">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">compare_arrows</span>
                    <span>BUSINESS TRANSFORMATION</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                    ম্যানুয়াল ব্যবসার ঝামেলা বনাম <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">{{ $comName }} এর আধুনিক রূপান্তর</span>
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-3 leading-relaxed max-w-2xl mx-auto">
                    দেখুন কীভাবে সনাতন খাতা-কলমের হিসাব ও অফলাইন ক্যাশ রেজিস্টার বদলে দিয়ে {{ $comName }} আপনার ব্যবসা পরিচালনাকে সহজ ও শতভাগ ঝামেলামুক্ত করে।
                </p>
            </div>

            <!-- 2-Column Side-by-Side Comparison Card -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 items-stretch">
                
                <!-- Left: Old Manual Way (Red / Warning Tone) -->
                <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-white border-2 border-red-200/80 shadow-md flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-red-100/50 rounded-full blur-2xl pointer-events-none"></div>
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-red-100 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[26px]">cancel</span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold text-red-600 uppercase tracking-wider">পুরনো সনাতন পদ্ধতি</span>
                                    <h3 class="text-lg sm:text-xl font-bold text-slate-900">ম্যানুয়াল খাতা ও স্লো সফটওয়্যার</h3>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold">ঝামেলাপূর্ণ</span>
                        </div>

                        <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700">
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                <span><strong>ক্যাশ ও হিসাবের গরমিল:</strong> দিনশেষে খাতার হিসাব মেলাতে ঘণ্টার পর ঘণ্টা সময় নষ্ট ও ক্যাশ ঘাটতি।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                <span><strong>স্টক চুরি ও লস:</strong> কোন পণ্য কত পিস বিক্রি হলো আর গোডাউনে কত আছে তার সঠিক তথ্য না থাকা।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                <span><strong>ধীরগতির কাউন্টার বিলিং:</strong> কাস্টমারের দীর্ঘ লাইন এবং পেমেন্ট রিসিভ করতে অপ্রয়োজনীয় বিলম্ব।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                <span><strong>ম্যানুয়াল কুরিয়ার এন্ট্রি:</strong> কাস্টমারের নাম-ঠিকানা আবার কুরিয়ার ওয়েবসাইটে টাইপ করার বাড়তি যন্ত্রণা।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-red-500 text-[20px] shrink-0 mt-0.5">close</span>
                                <span><strong>দোকানের বাইরে হিসাব দেখার উপায় নেই:</strong> মালিক দোকানে না থাকলে সেলসের সঠিক রিপোর্ট জানার সুযোগ নেই।</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-4 border-t border-red-100 flex items-center justify-between text-xs text-red-600 font-semibold">
                        <span>❌ দৈনিক ২-৩ ঘণ্টা অতিরিক্ত শ্রম ও ঝুঁকি</span>
                        <span class="material-symbols-outlined text-[18px]">trending_down</span>
                    </div>
                </div>

                <!-- Right: Modern Cloud Way (Emerald / Primary Green Tone) -->
                <div class="p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-white border-2 border-emerald-300 shadow-xl flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-emerald-100/60 rounded-full blur-2xl pointer-events-none"></div>
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-emerald-100 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 shadow-xs">
                                    <span class="material-symbols-outlined text-[26px]">check_circle</span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">আধুনিক স্বয়ংক্রিয় সমাধান</span>
                                    <h3 class="text-lg sm:text-xl font-bold text-slate-900">{{ $comName }} ক্লাউড পিওএস</h3>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> ১০০% নির্ভুল
                            </span>
                        </div>

                        <ul class="space-y-3.5 text-xs sm:text-sm text-slate-800">
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                <span><strong>অটো ক্যাশ ও প্রফিট রিপোর্ট:</strong> প্রতি ক্লিকেই লাভ-ক্ষতি, ক্যাশ ক্লোজিং এবং বকেয়া হিসাবের লাইভ ব্যালেন্স শীট।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                <span><strong>জিরো ইনভেন্টরি লস:</strong> বারকোড স্ক্যান, আইএমইআই ও সিরিয়াল ট্র্যাকিং এবং লো-স্টক অটো নোটিফিকেশন।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                <span><strong>১ সেকেন্ডে বিল ও ক্যাশ রিসিভ:</strong> বারকোড স্ক্যান থেকে থার্মাল প্রিন্ট ও ক্যাশ ড্রয়ার ওপেন হয় পলকেই।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                <span><strong>১-ক্লিক স্টিডফাস্ট ও পাঠাও বুকিং:</strong> বিল করার সাথে সাথেই কুরিয়ার শিপিং লেবেল ও কনসাইনমেন্ট কোড জেনারেট।</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                                <span><strong>মোবাইল থেকেই লাইভ মনিটরিং:</strong> পৃথিবীর যেকোনো প্রান্ত থেকে আপনার সকল দোকানের সেলস লাইভ দেখুন।</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-4 border-t border-emerald-100 flex items-center justify-between text-xs text-emerald-700 font-bold">
                        <span>✨ ১০০% সময় সাশ্রয়, দ্রুত ব্যবসা বৃদ্ধি</span>
                        <a href="{{ route('saas.signup') }}" class="inline-flex items-center gap-1 text-primary hover:underline">
                            <span>ট্রায়াল শুরু করুন</span>
                            <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= INTERACTIVE PLATFORM DEMO BANNER ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface-canvas overflow-hidden" id="demo">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl sm:rounded-3xl bg-inverse-surface text-inverse-on-surface p-5 sm:p-8 lg:p-14 relative overflow-hidden shadow-2xl">
                <div class="absolute -right-20 -bottom-20 w-72 sm:w-96 h-72 sm:h-96 bg-primary-container/20 rounded-full blur-3xl pointer-events-none"></div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center relative z-10">
                    <div class="lg:col-span-6 space-y-4 sm:space-y-6">
                        <span class="inline-block px-3 sm:px-3.5 py-1 sm:py-1.5 rounded-full bg-surface-card/10 text-on-tertiary-container text-[11px] sm:text-xs font-bold uppercase tracking-wider">
                            Interactive System Walkthrough
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-on-primary leading-tight font-headline">
                            Experience the Cloud POS Command Center in Real-Time
                        </h2>
                        <p class="text-xs sm:text-sm md:text-base text-surface-variant leading-relaxed">
                            Explore responsive counter checkout, automated cash drawers, customer CRM, balance sheets, and real-time SteadFast courier dispatching.
                        </p>
                        <div class="space-y-2 sm:space-y-3 pt-1 sm:pt-2">
                            <div class="flex items-center gap-2.5 sm:gap-3 text-xs sm:text-sm">
                                <span class="material-symbols-outlined text-tertiary-fixed-dim text-[18px] sm:text-[20px] shrink-0">check_circle</span>
                                <span>Zero-Installation: Runs directly on Chrome, Edge, Safari &amp; Android</span>
                            </div>
                            <div class="flex items-center gap-2.5 sm:gap-3 text-xs sm:text-sm">
                                <span class="material-symbols-outlined text-tertiary-fixed-dim text-[18px] sm:text-[20px] shrink-0">check_circle</span>
                                <span>Multi-branch stock transfer with audit trail approval</span>
                            </div>
                            <div class="flex items-center gap-2.5 sm:gap-3 text-xs sm:text-sm">
                                <span class="material-symbols-outlined text-tertiary-fixed-dim text-[18px] sm:text-[20px] shrink-0">check_circle</span>
                                <span>1-Click PDF &amp; Thermal Esc/POS slip generator</span>
                            </div>
                        </div>
                        <div class="pt-2 sm:pt-4 flex flex-col sm:flex-row gap-3 sm:gap-4">
                            <button class="w-full sm:w-auto justify-center px-5 sm:px-6 py-3 sm:py-3.5 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-bold flex items-center gap-2 hover:bg-primary-container transition-all" onclick="document.getElementById('demo-modal').classList.remove('hidden')">
                                <span class="material-symbols-outlined text-[18px]">play_arrow</span> Open Live Demo
                            </button>
                            <a class="w-full sm:w-auto justify-center px-5 sm:px-6 py-3 sm:py-3.5 rounded-xl bg-surface-card/10 text-inverse-on-surface text-xs sm:text-sm font-bold hover:bg-surface-card/20 transition-all flex items-center gap-2 border border-surface-card/20" href="{{ route('login') }}">
                                <span class="material-symbols-outlined text-[18px]">key</span> Merchant Login
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-6 mt-4 lg:mt-0">
                        <div class="rounded-xl sm:rounded-2xl p-1.5 sm:p-2 bg-surface-card/10 backdrop-blur-md shadow-2xl overflow-hidden border border-surface-card/20">
                            <img alt="Interactive POS Terminal Preview" class="w-full h-auto object-cover rounded-lg" src="{{ asset('backend/images/landing/pos_dashboard.png') }}"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= SOCIAL PROOF & TESTIMONIALS ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12 lg:mb-16">
                <span class="text-xs sm:text-sm uppercase tracking-wider text-primary font-bold font-label-sm">Trusted Merchants Across Bangladesh</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl text-on-surface font-bold tracking-tight mt-1 sm:mt-2 font-headline">
                    Powering 150+ Outlets &amp; Retail Stores
                </h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs flex flex-col justify-between">
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex text-secondary-container">
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                        </div>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface italic leading-relaxed">
                            "{{ $comName }} scaled our multi-branch retail operation seamlessly. The courier automation and instant daily profit &amp; loss reporting saved us hours of daily manual paperwork."
                        </p>
                    </div>
                    <div class="pt-4 sm:pt-6 mt-4 flex items-center gap-3 border-t border-border-subtle/40">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-primary-container text-on-primary font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                            TH
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-bold text-on-surface">Tanvir Hossain</p>
                            <p class="text-[10px] sm:text-xs text-on-surface-variant">Owner, TechXpert Gadget Store (Dhaka)</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs flex flex-col justify-between">
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex text-secondary-container">
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                        </div>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface italic leading-relaxed">
                            "কাউন্টারের জন্য এদের ৮০মিমি থার্মাল প্রিন্টার আর অমনি স্ক্যানার নিয়েছিলাম। বিলিং এখন আগের চেয়ে ৫ গুণ দ্রুত হয়। আর কাস্টমার ডিউ এসএমএস অপশনটা টাকা আদায়ে দারুণ কাজ করে।"
                        </p>
                    </div>
                    <div class="pt-4 sm:pt-6 mt-4 flex items-center gap-3 border-t border-border-subtle/40">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-tertiary-container text-on-tertiary font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                            RK
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-bold text-on-surface">Rafiqul Karim</p>
                            <p class="text-[10px] sm:text-xs text-on-surface-variant">Managing Director, Green Mart Superstore</p>
                        </div>
                    </div>
                </div>

                <div class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs flex flex-col justify-between">
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex text-secondary-container">
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                            <span class="material-symbols-outlined text-[20px]">star</span>
                        </div>
                        <p class="text-xs sm:text-sm md:text-base text-on-surface italic leading-relaxed">
                            "The SteadFast and Pathao courier API integration alone saved us 2 staff members. Invoices are booked and barcodes are printed in just one click right from the POS sales window."
                        </p>
                    </div>
                    <div class="pt-4 sm:pt-6 mt-4 flex items-center gap-3 border-t border-border-subtle/40">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-secondary text-on-secondary font-bold flex items-center justify-center text-xs sm:text-sm shrink-0">
                            SN
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-bold text-on-surface">Sayeda Naznin</p>
                            <p class="text-[10px] sm:text-xs text-on-surface-variant">Founder, Modest Fashion Hub</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FINAL HIGH-CONVERSION CTA BANNER ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-gradient-to-r from-primary via-indigo-electric to-primary-container text-on-primary" id="contact-us">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6">
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight font-headline">
                Ready to Upgrade Your Retail Business?
            </h2>
            <p class="text-sm sm:text-base md:text-lg max-w-2xl mx-auto opacity-90 leading-relaxed px-2">
                Join 150+ thriving retail merchants and multi-branch chains scaling with {{ $comName }}. Start free today — no credit card needed.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4">
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface-card text-primary font-bold text-sm sm:text-base hover:bg-surface transition-colors shadow-lg hover:shadow-2xl" href="{{ route('saas.signup') }}">
                    Start 14-Day Free Trial
                </a>
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-secondary-container text-on-secondary font-bold text-sm sm:text-base hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20know%20more%20about%20your%20POS%20software" target="_blank">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection
