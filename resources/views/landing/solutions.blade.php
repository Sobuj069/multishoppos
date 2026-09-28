@extends('landing.layout')

@section('title', 'Retail Solutions & Omnichannel Architecture — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', 'Complete cloud POS solutions for Single Shops, Multi-Outlet Chains, Native Mobile eCommerce Apps, and double-entry ERP accounting.')

@section('content')
    <!-- Page Header Hero -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span>ENGINEERED FOR EVERY RETAIL MODEL</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                Modern Solutions Tailored for <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">Every Business Scale</span>
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                সিঙ্গেল শপ কাউন্টার বিলিং থেকে শুরু করে ৫০+ আউটলেট চেইন এবং অনলাইন মোবাইল স্টোর — সব পরিচালনা করুন এক ক্লাউড প্ল্যাটফর্ম থেকে।
            </p>
        </div>
    </section>

    <!-- ================= CORE SOLUTIONS ARCHITECTURE ================= -->
    <section class="w-full py-14 sm:py-20 bg-surface" id="solutions">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-12 gap-3 sm:gap-4">
                <div>
                    <span class="font-label-sm text-xs sm:text-sm uppercase tracking-wider text-primary font-bold">Engineered For Every Retail Model</span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl text-on-surface font-bold tracking-tight mt-1 font-headline">
                        Complete Omnichannel Operating Modules
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-on-surface-variant max-w-md leading-relaxed">
                    Modular cloud architecture tailored for single counters, 50+ outlet branch chains, and automated mobile stores.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <!-- Card 1 -->
                <div id="single-shop" class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[24px] sm:text-[28px]">point_of_sale</span>
                        </div>
                        <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Single Shop &amp; Retail POS</h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                            Lightning fast barcode counter billing, instant thermal receipt slip, custom VAT calculation, and cash drawer auto-kick.
                        </p>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="pt-3 sm:pt-4 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                        <span>Explore Counter POS</span>
                        <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                    </a>
                </div>

                <!-- Card 2 -->
                <div id="multi-shop" class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-primary-container mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[24px] sm:text-[28px]">hub</span>
                        </div>
                        <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Multi-Shop Outlets Chain</h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                            Manage central warehouse transfers, inter-branch requisition, cashier day-shifts, and consolidated live profit/loss.
                        </p>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="pt-3 sm:pt-4 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                        <span>Multi-Outlet Setup</span>
                        <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                    </a>
                </div>

                <!-- Card 3: Mobile Apps with Mockup -->
                <div id="mobile-app" class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[24px] sm:text-[28px]">phone_iphone</span>
                        </div>
                        <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Native Mobile Store App</h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                            Real-time catalog sync, direct push notifications for flash discounts, and 1-tap customer checkout on iOS &amp; Android.
                        </p>
                        <div class="overflow-hidden rounded-xl bg-surface-canvas p-2 mb-2 border border-border-subtle/60">
                            <img alt="Native Mobile eCommerce App interface" class="w-full h-32 sm:h-36 object-contain rounded-lg" src="{{ asset('backend/images/landing/solution_mobile.png') }}"/>
                        </div>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="pt-2 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                        <span>Get Native App</span>
                        <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                    </a>
                </div>

                <!-- Card 4: Accounting Sync with Balance Sheet Preview -->
                <div id="erp-sync" class="p-5 sm:p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary mb-4 sm:mb-5 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-[24px] sm:text-[28px]">account_balance</span>
                        </div>
                        <h3 class="text-lg sm:text-xl text-on-surface font-bold mb-2">Full ERP &amp; Due Ledger</h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant mb-4 leading-relaxed">
                            Real-time Double-Entry Balance Sheet, automated ledger reconciliation, due customer SMS reminders, and vendor payables.
                        </p>
                        <div class="overflow-hidden rounded-xl bg-surface-canvas p-2 mb-2 border border-border-subtle/60">
                            <img alt="Real-time Balance Sheet &amp; ERP Accounting module" class="w-full h-32 sm:h-36 object-cover object-top rounded-lg" src="{{ asset('backend/images/landing/erp_sync.png') }}"/>
                        </div>
                    </div>
                    <a href="{{ route('saas.signup') }}" class="pt-2 flex items-center justify-between text-primary text-xs sm:text-sm font-semibold group-hover:translate-x-1 transition-transform border-t border-border-subtle/50">
                        <span>Accounting Docs</span>
                        <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                    </a>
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

    <!-- ================= SECTION: INTERACTIVE ROI & SAVINGS CALCULATOR ================= -->
    <section class="w-full py-14 sm:py-20 lg:py-24 bg-surface relative overflow-hidden" id="roi-calculator">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">calculate</span>
                    <span>FINANCIAL IMPACT CALCULATOR</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                    হিসেব করুন আপনার দোকানে <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">মাসিক কত টাকা ও সময় বাঁচবে</span>
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-3 leading-relaxed max-w-2xl mx-auto">
                    আপনার দোকানের আনুমানিক দৈনিক অর্ডার ও শাখা নির্বাচন করে সরাসরি ফলাফল দেখে নিন।
                </p>
            </div>

            <!-- Interactive ROI Calculator Card (2 Columns) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                
                <!-- Left: Interactive Input Sliders (7 cols) -->
                <div class="lg:col-span-7 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-md space-y-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">tune</span>
                            <span>আপনার বর্তমান ব্যবসার পরিসংখ্যান সেট করুন:</span>
                        </h3>

                        <div class="space-y-6">
                            <!-- Slider 1: Daily Orders -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <label for="roi-orders-slider" class="text-xs sm:text-sm font-bold text-slate-700">
                                        দৈনিক গড় ইনভয়েস / বিল সংখ্যা:
                                    </label>
                                    <span class="px-3 py-1 rounded-lg bg-indigo-50 text-primary font-bold text-sm font-mono">
                                        <span id="val-orders">80</span> টি বিল/দিন
                                    </span>
                                </div>
                                <input type="range" id="roi-orders-slider" min="10" max="800" step="10" value="80" class="modern-slider w-full" oninput="calculateROI()"/>
                                <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                                    <span>১০ টি</span>
                                    <span>৪০০ টি</span>
                                    <span>৮০০+ টি</span>
                                </div>
                            </div>

                            <!-- Slider 2: Outlets Count -->
                            <div class="space-y-2 pt-2">
                                <div class="flex items-center justify-between">
                                    <label for="roi-outlets-slider" class="text-xs sm:text-sm font-bold text-slate-700">
                                        মোট আউটলেট / ব্রাঞ্চ ও কাউন্টার সংখ্যা:
                                    </label>
                                    <span class="px-3 py-1 rounded-lg bg-orange-100 text-secondary-container font-bold text-sm font-mono">
                                        <span id="val-outlets">1</span> টি ব্রাঞ্চ
                                    </span>
                                </div>
                                <input type="range" id="roi-outlets-slider" min="1" max="15" step="1" value="1" class="modern-slider w-full" oninput="calculateROI()"/>
                                <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                                    <span>১ টি (সিঙ্গেল শপ)</span>
                                    <span>৫ টি</span>
                                    <span>১৫+ টি চেইন শপ</span>
                                </div>
                            </div>

                            <!-- Slider 3: Average Order Value -->
                            <div class="space-y-2 pt-2">
                                <div class="flex items-center justify-between">
                                    <label for="roi-aov-slider" class="text-xs sm:text-sm font-bold text-slate-700">
                                        গড় ইনভয়েস মূল্য (Average Order Value):
                                    </label>
                                    <span class="px-3 py-1 rounded-lg bg-emerald-100 text-tertiary font-bold text-sm font-mono">
                                        ৳ <span id="val-aov">850</span> BDT
                                    </span>
                                </div>
                                <input type="range" id="roi-aov-slider" min="150" max="4000" step="50" value="850" class="modern-slider w-full" oninput="calculateROI()"/>
                                <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                                    <span>৳ ১৫০</span>
                                    <span>৳ ২,০০০</span>
                                    <span>৳ ৪,০০০+</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-primary text-[20px] shrink-0">info</span>
                        <span>অ্যালগরিদম ক্যালকুলেশন: ইনভেন্টরি লস প্রতিরোধ (৩.৫%), কাউন্টার দ্রুততা সাশ্রয় ও ম্যানুয়াল ভুল কমানোর পরিসংখ্যানের ওপর ভিত্তি করে হিসেবকৃত।</span>
                    </div>
                </div>

                <!-- Right: Live Output Display Card (5 cols) -->
                <div class="lg:col-span-5 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white shadow-2xl flex flex-col justify-between relative overflow-hidden border border-indigo-900/50">
                    <!-- Background glow -->
                    <div class="absolute top-0 right-0 w-60 h-60 bg-primary/20 rounded-full blur-3xl pointer-events-none"></div>

                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-indigo-800/60 mb-6">
                            <span class="text-xs uppercase font-bold tracking-wider text-indigo-300">আনুমানিক আর্থিক রিটার্ন (ROI)</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[10px] font-bold">Live Computed</span>
                        </div>

                        <!-- Big Main Metric: Monthly Savings -->
                        <div class="text-center py-4 bg-white/5 rounded-2xl border border-white/10 mb-6 backdrop-blur-xs">
                            <p class="text-xs text-slate-300 uppercase tracking-wider font-semibold">মাসিক আনুমানিক লাভ ও সাশ্রয়</p>
                            <p class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-emerald-400 mt-2 font-mono">
                                ৳ <span id="roi-monthly-savings">34,680</span>
                            </p>
                            <p class="text-[11px] text-slate-400 mt-1 font-medium">ইনভেন্টরি লস প্রতিরোধ + ওভারহেড কমানো</p>
                        </div>

                        <!-- Sub-metrics Grid -->
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                                <p class="text-[11px] text-indigo-200">মাসিক বাঁচানো সময়</p>
                                <p class="text-xl sm:text-2xl font-bold text-white mt-1">
                                    <span id="roi-hours-saved">54</span> ঘণ্টা
                                </p>
                                <p class="text-[9px] text-slate-400 mt-0.5">অটো অডিট ও বিলিং</p>
                            </div>
                            <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                                <p class="text-[11px] text-indigo-200">কাউন্টার গতি বৃদ্ধি</p>
                                <p class="text-xl sm:text-2xl font-bold text-amber-400 mt-1">
                                    <span id="roi-speed-boost">10x</span> গুণ
                                </p>
                                <p class="text-[9px] text-slate-400 mt-0.5">ফাস্ট বারকোড বিলিং</p>
                            </div>
                        </div>
                    </div>

                    <!-- CTA in ROI card -->
                    <div class="space-y-2.5 pt-4 border-t border-indigo-800/60">
                        <a href="{{ route('saas.signup') }}" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-primary-container via-indigo-600 to-secondary-container text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 hover:opacity-95 shadow-lg transition-all">
                            <span>এই লাভ উপভোগ করুন — 14-Day Free Trial</span>
                            <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                        </a>
                        <a id="roi-whatsapp-btn" href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20ROI%20ক্যালকুলেটর%20দেখে%20কাস্টমাইজড%20প্যাকেজ%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center justify-center gap-2 transition-all">
                            <span class="material-symbols-outlined text-[16px] text-emerald-400">chat</span>
                            <span>ক্যালকুলেশন সহ WhatsApp-এ পরামর্শ নিন</span>
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- ================= SECTION: INTERACTIVE WHATSAPP PROPOSAL & QUOTATION BUILDER ================= -->
    <section class="w-full py-14 sm:py-20 lg:py-24 bg-surface-canvas border-t border-border-subtle/80 relative overflow-hidden" id="quote-builder">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-orange-50 border border-orange-200 text-orange-800 text-xs sm:text-sm font-bold uppercase mb-3 shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">request_quote</span>
                    <span>INSTANT QUOTATION BUILDER</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl text-on-surface font-extrabold tracking-tight font-headline leading-tight">
                    আপনার পছন্দের মডিউল দিয়ে <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">ইনস্ট্যান্ট প্রপোজাল তৈরি করুন</span>
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-on-surface-variant mt-3 leading-relaxed max-w-2xl mx-auto">
                    আপনার প্রয়োজনীয় সফটওয়্যার মডিউল ও হার্ডওয়্যার ডিভাইসগুলো সিলেক্ট করুন, সাথে সাথে স্বয়ংক্রিয় প্রপোজাল জেনারেট করে WhatsApp-এ পাঠান।
                </p>
            </div>

            <!-- Quotation Builder Form & Summary (2 Columns) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
                
                <!-- Left: Modular Checkboxes (8 cols) -->
                <div class="lg:col-span-8 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-md space-y-6">
                    
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">apps</span>
                            <span>১. ক্লাউড সফটওয়্যার ফিচার ও অ্যাড-অন মডিউল</span>
                        </h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Module: Core POS (Always Selected) -->
                            <label class="p-3.5 rounded-xl bg-slate-50 border-2 border-primary/40 flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" checked disabled class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs sm:text-sm font-bold text-slate-900">Cloud POS Core Engine</span>
                                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">ইনক্লুডেড</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">ইনভেন্টরি, বারকোড বিলিং, কাস্টমার বাকি ও দৈনিক সেলস রিপোর্ট</p>
                                </div>
                            </label>

                            <!-- Module: Multi-Outlet -->
                            <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-primary/60 flex items-start gap-3 cursor-pointer transition-all">
                                <input type="checkbox" id="mod-multioutlet" data-price-monthly="500" data-name="Multi-Outlet Sync" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs sm:text-sm font-bold text-slate-900">মাল্টি-আউটলেট সিঙ্ক</span>
                                        <span class="text-[11px] font-bold text-primary font-mono">+৳ ৫০০/মাস</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">একাধিক শাখা ও সেন্ট্রাল ওয়্যারহাউস স্টক ট্র্যান্সফার</p>
                                </div>
                            </label>

                            <!-- Module: eCommerce Store -->
                            <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-primary/60 flex items-start gap-3 cursor-pointer transition-all">
                                <input type="checkbox" id="mod-ecommerce" data-price-monthly="1000" data-name="Online eCommerce Web Store" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs sm:text-sm font-bold text-slate-900">অনলাইন ই-কমার্স শপ</span>
                                        <span class="text-[11px] font-bold text-primary font-mono">+৳ ১,০০০/মাস</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">কাস্টম ডোমেন, কার্ট, বিকাশ গেটওয়ে ও অনলাইন ক্যাটালগ</p>
                                </div>
                            </label>

                            <!-- Module: Restaurant KDS -->
                            <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-orange-400 flex items-start gap-3 cursor-pointer transition-all">
                                <input type="checkbox" id="mod-restaurant" data-price-monthly="500" data-name="Restaurant KDS & Table Layout" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-orange-600 rounded focus:ring-orange-500"/>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs sm:text-sm font-bold text-slate-900">রেস্টুরেন্ট KDS ও টেবিল</span>
                                        <span class="text-[11px] font-bold text-secondary-container font-mono">+৳ ৫০০/মাস</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">কিচেন ডিসপ্লে স্ক্রিন, ডাইন-ইন টেবিল ও ওয়েটার অর্ডারিং</p>
                                </div>
                            </label>

                            <!-- Module: SMS Gateway -->
                            <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-primary/60 flex items-start gap-3 cursor-pointer transition-all">
                                <input type="checkbox" id="mod-sms" data-price-monthly="300" data-name="SMS & WhatsApp Automation" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-primary rounded focus:ring-primary"/>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs sm:text-sm font-bold text-slate-900">অটো এসএমএস ও অ্যালার্ট</span>
                                        <span class="text-[11px] font-bold text-primary font-mono">+৳ ৩০০/মাস</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">ইনভয়েস কনফার্মেশন ও বকেয়া তাগাদা এসএমএস</p>
                                </div>
                            </label>

                            <!-- Module: Courier Integration -->
                            <label class="p-3.5 rounded-xl bg-surface-card border border-border-subtle hover:border-emerald-500 flex items-start gap-3 cursor-pointer transition-all">
                                <input type="checkbox" id="mod-courier" data-price-monthly="300" data-name="Courier API Auto-Booking" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500"/>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs sm:text-sm font-bold text-slate-900">অটো কুরিয়ার এপিআই</span>
                                        <span class="text-[11px] font-bold text-tertiary font-mono">+৳ ৩০০/মাস</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">স্টিডফাস্ট ও পাঠাও ১-ক্লিক পার্সেল এন্ট্রি</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Hardware Devices Section -->
                    <div class="pt-4 border-t border-border-subtle">
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary-container">print</span>
                            <span>২. পিওএস হার্ডওয়্যার ও ডিভাইস (ঐচ্ছিক - এককালীন ক্রয়)</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="p-3 rounded-xl bg-surface-card border border-border-subtle hover:border-secondary-container/60 flex items-start gap-2.5 cursor-pointer transition-all">
                                <input type="checkbox" id="hw-printer" data-price-onetime="6950" data-name="80mm Thermal POS Printer" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-secondary-container rounded focus:ring-secondary-container"/>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">৮০মিমি থার্মাল প্রিন্টার</span>
                                    <span class="text-[11px] text-secondary-container font-bold font-mono">৳ ৬,৯৫০</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">অটো-কাটার সহ</span>
                                </div>
                            </label>

                            <label class="p-3 rounded-xl bg-surface-card border border-border-subtle hover:border-secondary-container/60 flex items-start gap-2.5 cursor-pointer transition-all">
                                <input type="checkbox" id="hw-scanner" data-price-onetime="2850" data-name="2D Handheld Barcode Scanner" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-secondary-container rounded focus:ring-secondary-container"/>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">বারকোড স্ক্যানার</span>
                                    <span class="text-[11px] text-secondary-container font-bold font-mono">৳ ২,৮৫০</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">1D/2D কিউআর রিডার</span>
                                </div>
                            </label>

                            <label class="p-3 rounded-xl bg-surface-card border border-border-subtle hover:border-secondary-container/60 flex items-start gap-2.5 cursor-pointer transition-all">
                                <input type="checkbox" id="hw-drawer" data-price-onetime="4250" data-name="Heavy Duty Cash Drawer" onchange="updateQuotation()" class="mt-1 w-4 h-4 text-secondary-container rounded focus:ring-secondary-container"/>
                                <div>
                                    <span class="text-xs font-bold text-slate-900 block">হেভি ডিউটি ক্যাশ ড্রয়ার</span>
                                    <span class="text-[11px] text-secondary-container font-bold font-mono">৳ ৪,২৫০</span>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">৫-নোট মেটাল ট্রে</span>
                                </div>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Right: Real-time Quotation Summary Box (4 cols) -->
                <div class="lg:col-span-4 p-6 rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-primary/20 shadow-xl flex flex-col justify-between">
                    
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-border-subtle mb-4">
                            <h3 class="text-base font-bold text-on-surface flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-primary text-[20px]">receipt</span>
                                <span>কোটেশন সারাংশ</span>
                            </h3>
                            <span class="px-2 py-0.5 rounded bg-primary-fixed text-primary text-[10px] font-bold">ইনস্ট্যান্ট এস্টিমেট</span>
                        </div>

                        <!-- Cost Summary Cards -->
                        <div class="space-y-3 mb-5">
                            <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                                <p class="text-[11px] text-slate-500 font-medium">মাসিক সফটওয়্যার সাবস্ক্রিপশন:</p>
                                <p class="text-2xl font-bold text-primary mt-0.5 font-mono">
                                    ৳ <span id="quote-monthly-total">1,200</span> <span class="text-xs text-slate-500 font-sans font-normal">/ মাস</span>
                                </p>
                            </div>

                            <div class="p-3.5 rounded-xl bg-surface-container-low border border-border-subtle">
                                <p class="text-[11px] text-slate-500 font-medium">হার্ডওয়্যার ডিভাইস (এককালীন):</p>
                                <p class="text-xl font-bold text-secondary-container mt-0.5 font-mono">
                                    ৳ <span id="quote-hardware-total">0</span> <span class="text-xs text-slate-500 font-sans font-normal">BDT</span>
                                </p>
                            </div>
                        </div>

                        <!-- Customer Details Inputs -->
                        <div class="space-y-2.5 mb-4">
                            <div>
                                <label for="quote-name" class="text-[11px] font-bold text-slate-700 block mb-1">আপনার নাম:</label>
                                <input type="text" id="quote-name" placeholder="যেমন: মো: করিম আহমেদ" class="w-full px-3 py-2 rounded-lg border border-border-subtle text-xs focus:ring-2 focus:ring-primary/40 focus:outline-none"/>
                            </div>
                            <div>
                                <label for="quote-business" class="text-[11px] font-bold text-slate-700 block mb-1">প্রতিষ্ঠানের নাম ও ধরণ:</label>
                                <input type="text" id="quote-business" placeholder="যেমন: আল-মদিনা সুপারশপ, ঢাকা" class="w-full px-3 py-2 rounded-lg border border-border-subtle text-xs focus:ring-2 focus:ring-primary/40 focus:outline-none"/>
                            </div>
                        </div>
                    </div>

                    <!-- Dispatch Buttons -->
                    <div class="space-y-2 pt-3 border-t border-border-subtle">
                        <button type="button" onclick="sendWhatsAppQuotation()" class="w-full py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all transform hover:scale-[1.02]">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>WhatsApp-এ প্রপোজাল পাঠান</span>
                        </button>
                        <p class="text-[10px] text-center text-slate-400">
                            ক্লিক করলে আপনার সিলেক্টেড ফিচারসহ রেডিমেড মেসেজ তৈরি হবে
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- ================= FINAL HIGH-CONVERSION CTA BANNER ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-gradient-to-r from-primary via-indigo-electric to-primary-container text-on-primary">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6">
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight font-headline">
                Ready to Upgrade Your Retail Operations?
            </h2>
            <p class="text-sm sm:text-base md:text-lg max-w-2xl mx-auto opacity-90 leading-relaxed px-2">
                Join 150+ retail stores and multi-branch chains scaling with {{ $comName }}. Start your free 14-day trial today.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4">
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface-card text-primary font-bold text-sm sm:text-base hover:bg-surface transition-colors shadow-lg hover:shadow-2xl" href="{{ route('saas.signup') }}">
                    Start 14-Day Free Trial
                </a>
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-secondary-container text-on-secondary font-bold text-sm sm:text-base hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20discuss%20POS%20solutions" target="_blank">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection
