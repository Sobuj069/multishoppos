@extends('landing.layout')

@section('title', 'Features & Enterprise Modules — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', 'Explore all 9 powerhouse modules: Barcode billing, multi-warehouse stock, courier automation, SMS alerts, warranty CRM, and accounting.')

@section('content')
    <!-- Page Header Hero -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span>ENTERPRISE POS FEATURES</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                Everything You Need to Power <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">Daily Store Operations</span>
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                কাউন্টার সেলস, ওয়্যারহাউজ স্টক, ১-ক্লিক কুরিয়ার বুকিং, এবং দ্বৈত খতিয়ান ব্যালেন্স শিট — সবকিছু একটি সিঙ্গেল সিস্টেমে।
            </p>
        </div>
    </section>

    <!-- ================= KEY FEATURES 9-GRID MODULE ================= -->
    <section class="w-full py-14 sm:py-20 bg-surface-canvas border-t border-border-subtle/60" id="modules-grid">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header Row -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-12 gap-3 sm:gap-4">
                <div>
                    <div class="inline-flex items-center px-3 py-1 rounded-md bg-surface-variant/40 border border-outline-variant/30 text-primary font-caption text-[11px] font-bold tracking-wider uppercase mb-2 sm:mb-3">
                        KEY FEATURES
                    </div>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl text-on-surface font-bold tracking-tight max-w-2xl leading-tight font-headline">
                        Everything you need to run and scale your retail business
                    </h2>
                </div>
                <a class="text-xs sm:text-sm text-secondary font-bold flex items-center gap-1.5 hover:text-secondary-container transition-colors shrink-0" href="{{ route('saas.signup') }}">
                    <span>Start Free Trial</span>
                    <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
                </a>
            </div>

            <!-- 3x3 Key Features Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                
                <!-- Card 1: Omnichannel POS & Dashboard -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                            <img alt="Omnichannel POS &amp; Dashboard" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/pos_dashboard.png') }}"/>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Omnichannel POS &amp; Dashboard
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Instant real-time sales overview, branch switches, cash counter shifts, and visual profit analytics.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('login') }}">
                        <span>ENTERPRISE ADMIN</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 2: Customizable Online Store -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80 p-2 flex items-center justify-center bg-gradient-to-br from-surface-canvas to-surface-container-high/40">
                            <img alt="Customizable Online Store" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/online_store.png') }}"/>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Customizable Online Store
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Modern web storefront optimized for super-fast browsing, mobile conversions, and customer checkout.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>MODULAR LAYOUTS</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 3: Product & Stock Management -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                            <img alt="Product &amp; Stock Management" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/product_management.png') }}"/>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Product &amp; Stock Management
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Add, edit, barcode scan, and manage product variations, batch numbers, serials, and low-stock alerts.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>BULK VARIANT &amp; BARCODE</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 4: Order Management & Invoicing -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                            <img alt="Order Management &amp; Invoicing" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/order_management.png') }}"/>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Order Management &amp; Invoicing
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Track and process POS sales, online orders, quotations, and returns with automated thermal &amp; A4 print.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>INSTANT POS INVOICING</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 5: Integrated Payment Gateways -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80 p-3 sm:p-4 flex flex-col justify-center bg-surface-card">
                            <div class="grid grid-cols-2 gap-2 sm:gap-2.5">
                                <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                    <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-secondary-container shrink-0"></span>
                                    <span class="text-[11px] sm:text-xs font-bold truncate">bKash Merchant</span>
                                </div>
                                <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                    <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-secondary shrink-0"></span>
                                    <span class="text-[11px] sm:text-xs font-bold truncate">Nagad API</span>
                                </div>
                                <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                    <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-primary shrink-0"></span>
                                    <span class="text-[11px] sm:text-xs font-bold truncate">SSLCommerz</span>
                                </div>
                                <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low flex items-center gap-1.5 sm:gap-2">
                                    <span class="w-2 sm:w-2.5 h-2 sm:h-2.5 rounded-full bg-tertiary shrink-0"></span>
                                    <span class="text-[11px] sm:text-xs font-bold truncate">Card POS</span>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Integrated Payment Gateways
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Accept payments via bKash, Nagad, SSLCommerz, Stripe, debit/credit cards, and multi-bank accounts.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>MULTI-METHOD SUPPORT</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 6: Easy OTP & SMS Notifications -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80 p-2.5 sm:p-3 flex flex-col justify-center space-y-1.5 sm:space-y-2 bg-surface-card">
                            <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low border border-border-subtle/60 flex items-center justify-between">
                                <div class="flex items-center gap-1.5 sm:gap-2">
                                    <span class="material-symbols-outlined text-primary text-[16px] sm:text-[18px]">sms</span>
                                    <span class="text-[11px] sm:text-xs font-semibold">Due Alert SMS</span>
                                </div>
                                <span class="text-[10px] sm:text-xs text-tertiary font-bold">Delivered</span>
                            </div>
                            <div class="p-2 sm:p-2.5 rounded-lg bg-surface-container-low border border-border-subtle/60 flex items-center justify-between">
                                <div class="flex items-center gap-1.5 sm:gap-2">
                                    <span class="material-symbols-outlined text-secondary-container text-[16px] sm:text-[18px]">lock</span>
                                    <span class="text-[11px] sm:text-xs font-semibold">Customer OTP</span>
                                </div>
                                <span class="text-[10px] sm:text-xs text-tertiary font-bold">Verified</span>
                            </div>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Easy OTP &amp; SMS Notifications
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Instant customer verification with secure one-time password and automatic SMS order status updates.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>INSTANT SMS ALERTS</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 7: CRM & Warranty Claim Management -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                            <img alt="CRM &amp; Warranty Claim Management" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/crm_warranty.png') }}"/>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            CRM &amp; Warranty Claim Management
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Centralize customer inquiries, repair service tracking, and supplier warranty replacements in one place.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>WARRANTY &amp; SUPPORT HUB</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 8: Customer & Due Ledger -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                            <img alt="Customer &amp; Due Ledger" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/customer_ledger.png') }}"/>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Customer &amp; Due Ledger
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            Complete customer purchase history, due balance ledger, installment payment schedules, and loyalty points.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>DUE RECOVERY &amp; RETENTION</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

                <!-- Card 9: Automated Courier Dispatch -->
                <div class="rounded-2xl bg-surface-card p-4 sm:p-5 border border-border-subtle shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="rounded-xl overflow-hidden bg-surface-container-low mb-3 sm:mb-4 h-36 sm:h-44 border border-border-subtle/80">
                            <img alt="Automated Courier Dispatch" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" src="{{ asset('backend/images/landing/courier_hub.png') }}"/>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">
                            Automated Courier Dispatch
                        </h3>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-3 sm:mb-4">
                            1-click order consignment to SteadFast, Pathao, and RedX with real-time parcel delivery tracking.
                        </p>
                    </div>
                    <a class="inline-flex items-center gap-1 text-[11px] sm:text-xs text-secondary font-bold tracking-wider uppercase group-hover:text-secondary-container transition-colors pt-2 border-t border-border-subtle/40" href="{{ route('saas.signup') }}">
                        <span>STEADFAST &amp; PATHAO API</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    </a>
                </div>

            </div>

            <!-- Bottom CTA Button -->
            <div class="flex justify-center mt-8 sm:mt-12">
                <a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-surface-container-high/60 border border-border-subtle hover:border-primary/40 text-xs sm:text-sm text-on-surface font-bold hover:bg-surface-card hover:text-primary transition-all shadow-xs hover:shadow-md w-full sm:w-auto text-center" href="{{ route('saas.signup') }}">
                    <span>Start Your Free Trial Now</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>

        </div>
    </section>

    <!-- ================= FEATURES DEEP DIVE WITH KPI PREVIEW ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface-canvas" id="features">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12 lg:mb-16">
                <span class="text-xs sm:text-sm uppercase tracking-wider text-secondary-container font-bold font-label-sm">Speed • Accuracy • Automation</span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl text-on-surface font-bold tracking-tight mt-1 sm:mt-2 font-headline">
                    Everything You Need to Power Daily Store Operations
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                <!-- Left: Feature Modules Grid -->
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                        <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">barcode_scanner</span>
                        </div>
                        <h4 class="text-base sm:text-lg text-on-surface font-bold">100% Offline-Ready Billing</h4>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            Internet disconnected? Cashiers can keep scanning and printing bills. Data auto-synchronizes once connection returns.
                        </p>
                    </div>
                    <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                        <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">inventory_2</span>
                        </div>
                        <h4 class="text-base sm:text-lg text-on-surface font-bold">Serial &amp; Batch Tracking</h4>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            Manage IMEI numbers, warranty dates, expiry alerts, and apparel variants (color, size) with zero inventory shrinkage.
                        </p>
                    </div>
                    <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                        <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-tertiary">
                            <span class="material-symbols-outlined text-[22px]">local_shipping</span>
                        </div>
                        <h4 class="text-base sm:text-lg text-on-surface font-bold">1-Click Courier Consignment</h4>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            Auto-generate shipping labels and book deliveries directly into SteadFast &amp; Pathao APIs without typing customer addresses.
                        </p>
                    </div>
                    <div class="p-4 sm:p-5 rounded-2xl bg-surface-card border border-border-subtle shadow-xs space-y-2">
                        <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary-container">
                            <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                        </div>
                        <h4 class="text-base sm:text-lg text-on-surface font-bold">Customer Due &amp; Installments</h4>
                        <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            Automatic customer ledgers, due payment schedules, instant collection receipts, and automated payment reminder SMS.
                        </p>
                    </div>
                </div>

                <!-- Right: Real-time UI Snapshot Mockup Frame -->
                <div class="lg:col-span-5 bg-surface-card border border-border-subtle p-4 sm:p-6 rounded-2xl shadow-xl space-y-4 sm:space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span>
                            <span class="text-xs sm:text-sm font-bold text-on-surface">Live Counter Terminal Status</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-surface-container-high text-[11px] sm:text-xs text-primary font-semibold">Active Shift</span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                        <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low">
                            <p class="text-[11px] sm:text-xs text-on-surface-variant font-medium">Daily Counter Sales</p>
                            <p class="text-lg sm:text-2xl font-bold text-primary mt-1">৳ 48,250</p>
                            <span class="text-[10px] sm:text-xs text-tertiary font-bold flex items-center gap-1 mt-1">
                                <span class="material-symbols-outlined text-[13px] sm:text-[14px]">arrow_upward</span> +18.4% vs yesterday
                            </span>
                        </div>
                        <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low">
                            <p class="text-[11px] sm:text-xs text-on-surface-variant font-medium">Transactions Count</p>
                            <p class="text-lg sm:text-2xl font-bold text-on-surface mt-1">142 Invoices</p>
                            <span class="text-[10px] sm:text-xs text-on-surface-variant font-medium mt-1">Avg ৳ 339 / order</span>
                        </div>
                    </div>

                    <!-- Mini Inline Bar Chart Preview -->
                    <div class="p-3 sm:p-4 rounded-xl bg-surface-container-low space-y-2">
                        <div class="flex justify-between items-center text-[11px] sm:text-xs text-on-surface-variant">
                            <span>Peak Hourly Billing Velocity</span>
                            <span class="font-bold text-on-surface">11:00 AM - 1:00 PM</span>
                        </div>
                        <div class="flex items-end gap-1.5 sm:gap-2 h-16 sm:h-20 pt-2">
                            <div class="flex-1 bg-primary/20 rounded-t h-[30%]"></div>
                            <div class="flex-1 bg-primary/30 rounded-t h-[45%]"></div>
                            <div class="flex-1 bg-primary/50 rounded-t h-[70%]"></div>
                            <div class="flex-1 bg-primary rounded-t h-[95%]"></div>
                            <div class="flex-1 bg-primary rounded-t h-[80%]"></div>
                            <div class="flex-1 bg-secondary-container rounded-t h-[60%]"></div>
                            <div class="flex-1 bg-primary/40 rounded-t h-[50%]"></div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 sm:p-3.5 rounded-xl bg-primary text-on-primary">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            <span class="material-symbols-outlined text-[20px] sm:text-[24px]">verified</span>
                            <div>
                                <p class="text-xs sm:text-sm font-bold">100% Tax &amp; NBR Ready</p>
                                <p class="text-[10px] sm:text-xs opacity-80">Compliant with Bangladesh VAT Acts</p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-[18px] sm:text-[20px]">arrow_forward</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= SECTION: BEFORE VS AFTER TRANSFORMATION ================= -->
    <section class="w-full py-14 sm:py-20 bg-surface-container-low border-t border-border-subtle/80 relative overflow-hidden">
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

    <!-- ================= FINAL HIGH-CONVERSION CTA BANNER ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-gradient-to-r from-primary via-indigo-electric to-primary-container text-on-primary">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6">
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight font-headline">
                Ready to Experience These Features in Action?
            </h2>
            <p class="text-sm sm:text-base md:text-lg max-w-2xl mx-auto opacity-90 leading-relaxed px-2">
                Join 150+ thriving retail merchants and multi-branch chains scaling with {{ $comName }}. Start your free 14-day trial today.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4">
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface-card text-primary font-bold text-sm sm:text-base hover:bg-surface transition-colors shadow-lg hover:shadow-2xl" href="{{ route('saas.signup') }}">
                    Start 14-Day Free Trial
                </a>
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-secondary-container text-on-secondary font-bold text-sm sm:text-base hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20know%20more%20about%20your%20POS%20features" target="_blank">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection
