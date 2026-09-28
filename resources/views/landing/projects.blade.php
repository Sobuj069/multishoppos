@extends('landing.layout')

@section('title', 'Live Projects & Specialized Cloud Ecosystem — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', 'Test drive live eCommerce stores, restaurant POS & KDS kitchen systems, and corporate enterprise cloud portals built on our platform.')

@section('content')
    <!-- Page Header Hero -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>OUR LIVE ECOSYSTEM &amp; SPECIALIZED SOLUTIONS</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                আমাদের জনপ্রিয় <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">লাইভ প্রজেক্ট ও ক্লাউড সিস্টেমসমূহ</span>
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                বিভিন্ন সেক্টর ও বিজনেসের জন্য আমাদের ডেভেলপ করা আধুনিক রেডিমেড সফটওয়্যার ও প্ল্যাটফর্মগুলো সরাসরি লাইভ টেস্ট করে দেখুন।
            </p>
        </div>
    </section>

    <!-- ================= FEATURED PROJECTS & LIVE ECOSYSTEM ================= -->
    <section class="w-full py-14 sm:py-20 lg:py-24 bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low border-t border-border-subtle/80 relative overflow-hidden" id="projects">
        <!-- Decorative Ambient Glows -->
        <div class="absolute top-1/4 -left-20 w-80 h-80 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 -right-20 w-80 h-80 bg-secondary-container/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Category Filter Tabs -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-10 sm:mb-14">
                <button type="button" onclick="filterProjects('all')" data-project-filter="all" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-primary text-white shadow-md transition-all">
                    🌟 All Projects (3)
                </button>
                <button type="button" onclick="filterProjects('ecommerce')" data-project-filter="ecommerce" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-surface-card text-on-surface-variant hover:text-primary border border-border-subtle hover:bg-surface-container-low transition-all">
                    🛍️ eCommerce &amp; Online Store
                </button>
                <button type="button" onclick="filterProjects('restaurant')" data-project-filter="restaurant" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-surface-card text-on-surface-variant hover:text-secondary-container border border-border-subtle hover:bg-surface-container-low transition-all">
                    🍽️ Restaurant POS &amp; KDS
                </button>
                <button type="button" onclick="filterProjects('corporate')" data-project-filter="corporate" class="project-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-surface-card text-on-surface-variant hover:text-tertiary border border-border-subtle hover:bg-surface-container-low transition-all">
                    🏢 Corporate IT &amp; Cloud Portal
                </button>
            </div>

            <!-- 3-Column Responsive Project Showcase Grid -->
            <div id="projects-grid" class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch">
                
                <!-- ================= PROJECT 1: E-COMMERCE PLATFORM ================= -->
                <div data-category="ecommerce" class="project-card-item project-card-3d project-reveal relative rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-border-subtle hover:border-primary/60 shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden group cursor-default" style="transition-delay: 0ms;">
                    <!-- Dynamic 3D Glare Light Effect -->
                    <div class="project-card-glare"></div>
                    
                    <div class="project-card-inner flex flex-col justify-between h-full">
                        <!-- Card Content Top -->
                        <div class="p-5 sm:p-6 pb-4">
                            
                            <!-- Device View Switcher Header -->
                            <div class="flex items-center justify-between gap-2 mb-2 px-1">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500">
                                    <span class="material-symbols-outlined text-[15px] text-primary">devices</span>
                                    <span>Live Mockup Frame</span>
                                </div>
                                <div class="inline-flex p-0.5 rounded-lg bg-slate-100 border border-slate-200 text-[10px] font-bold">
                                    <button type="button" onclick="toggleProjectDevice('proj-frame-1', 'desktop', this)" class="px-2 py-0.5 rounded-md bg-white text-primary shadow-2xs">🖥️ Desktop</button>
                                    <button type="button" onclick="toggleProjectDevice('proj-frame-1', 'mobile', this)" class="px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800">📱 Mobile</button>
                                </div>
                            </div>

                            <!-- Live Browser Preview Mockup Frame with Auto-Scroll -->
                            <div class="relative rounded-xl sm:rounded-2xl overflow-hidden bg-slate-900 border border-slate-200/90 shadow-sm mb-5 group/preview">
                                <!-- Browser Top Bar -->
                                <div class="flex items-center justify-between px-3 py-1.5 bg-slate-100/95 border-b border-slate-200">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f56]"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#ffbd2e]"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#27c93f]"></span>
                                    </div>
                                    <div class="px-2.5 py-0.5 rounded-md bg-white text-[10px] text-slate-600 font-mono flex items-center gap-1 shadow-2xs border border-slate-200 max-w-[190px] truncate">
                                        <span class="material-symbols-outlined text-[12px] text-emerald-600">lock</span>
                                        <span class="truncate">e-commerce.smcloudit.top</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-[9px] font-bold text-emerald-600 uppercase">Live</span>
                                    </div>
                                </div>
                                
                                <!-- Auto-scrolling Screenshot Screen with Hotspots -->
                                <div id="proj-frame-1" class="project-frame-screen transition-all duration-300">
                                    <img src="{{ asset('backend/images/projects/ecommerce_preview.png') }}" alt="SM Cloud eCommerce Live Project Screenshot" class="project-scroll-img" loading="lazy"/>
                                    
                                    <!-- Hotspot Pin 1: Instant Checkout -->
                                    <div class="hotspot-pin top-1/4 left-1/3 group/pin" title="1-Click Fast Checkout">
                                        <span class="material-symbols-outlined text-[12px]">shopping_cart</span>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                            ⚡ ১-ক্লিক ইনস্ট্যান্ট চেকআউট
                                        </div>
                                    </div>

                                    <!-- Hotspot Pin 2: bKash Gateway -->
                                    <div class="hotspot-pin top-2/3 right-1/4 group/pin" title="Multi Payment Gateways">
                                        <span class="material-symbols-outlined text-[12px]">credit_card</span>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                            💳 বিকাশ/নগদ/কার্ড অটো পেমেন্ট
                                        </div>
                                    </div>

                                    <!-- Interactive Badge: Hover to Auto-Scroll -->
                                    <div class="project-scan-badge flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/80 text-white text-[9px] font-semibold backdrop-blur-xs shadow-xs">
                                        <span class="material-symbols-outlined text-[11px] animate-bounce">south</span>
                                        <span>Hover to Auto-Scroll</span>
                                    </div>
                                    
                                    <!-- Hover Action Overlay -->
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover/preview:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2 backdrop-blur-[1px] pointer-events-none group-hover/preview:pointer-events-auto">
                                        <button type="button" onclick="openLivePreviewModal('SM Cloud eCommerce Store', 'https://e-commerce.smcloudit.top/', 'eCommerce')" class="px-3 py-2 rounded-xl bg-primary text-white font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-primary-dark transition-all transform hover:scale-105">
                                            <span class="material-symbols-outlined text-[15px]">visibility</span>
                                            <span>Quick Preview</span>
                                        </button>
                                        <a href="https://e-commerce.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-slate-100 transition-all transform hover:scale-105">
                                            <span>Live Tab</span>
                                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Speed & Performance Badges -->
                            <div class="flex items-center justify-between gap-1.5 mb-3 px-2 py-1 rounded-lg bg-slate-50 border border-slate-200/70 text-[10px] text-slate-600 font-semibold">
                                <span class="flex items-center gap-0.5 text-emerald-700 font-bold"><span class="material-symbols-outlined text-[13px]">speed</span> 0.4s Fast Load</span>
                                <span class="flex items-center gap-0.5 text-indigo-700 font-bold"><span class="material-symbols-outlined text-[13px]">lock</span> SSL 256-bit</span>
                                <span class="flex items-center gap-0.5 text-blue-700 font-bold"><span class="material-symbols-outlined text-[13px]">cloud_done</span> 99.9% Uptime</span>
                            </div>

                            <!-- Card Header Info -->
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0 shadow-xs">
                                        <span class="material-symbols-outlined text-[22px]">shopping_bag</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-primary font-caption block">
                                            Online Store &amp; Multi-Vendor
                                        </span>
                                        <h3 class="text-lg sm:text-xl font-bold text-on-surface group-hover:text-primary transition-colors font-headline leading-tight">
                                            SM Cloud eCommerce
                                        </h3>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Live
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-on-surface-variant font-medium mt-0.5">
                                স্মার্ট অনলাইন ই-কমার্স শপ ও কাস্টমার পোর্টাল
                            </p>

                            <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                                রেসপনসিভ অনলাইন শপ, ড্রপডাউন ক্যাটাগরি ক্যাটালগ, ১-ক্লিক কার্ট &amp; চেকআউট, পেমেন্ট গেটওয়ে এবং কুরিয়ার ট্র্যাকিং সমন্বিত আধুনিক ই-কমার্স প্ল্যাটফর্ম।
                            </p>

                            <!-- Key Highlights -->
                            <div class="mt-4 pt-3.5 border-t border-border-subtle/70 space-y-2">
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>১-ক্লিক ইনস্ট্যান্ট চেকআউট ও কার্ট ম্যানেজমেন্ট</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>বিকাশ, নগদ, কার্ড ও ক্যাশ অন ডেলিভারি (COD)</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>স্টিডফাস্ট ও পাঠাও অটো কুরিয়ার কনসাইনমেন্ট</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-primary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>মোবাইল ও ট্যাবলেট ফ্রেন্ডলি আল্ট্রা-ফাস্ট লোডিং</span>
                                </div>
                            </div>

                            <!-- Feature Pills -->
                            <div class="flex flex-wrap gap-1.5 mt-4">
                                <span class="px-2.5 py-1 rounded-lg bg-primary-fixed text-primary text-[10px] sm:text-[11px] font-semibold">eCommerce Store</span>
                                <span class="px-2.5 py-1 rounded-lg bg-primary-fixed text-primary text-[10px] sm:text-[11px] font-semibold">Payment Gateway</span>
                                <span class="px-2.5 py-1 rounded-lg bg-primary-fixed text-primary text-[10px] sm:text-[11px] font-semibold">Courier API</span>
                                <span class="px-2.5 py-1 rounded-lg bg-primary-fixed text-primary text-[10px] sm:text-[11px] font-semibold">Live Stock</span>
                            </div>
                        </div>

                        <!-- Card Footer & Action Buttons -->
                        <div class="p-5 sm:p-6 pt-3.5 bg-surface-container-lowest/50 border-t border-border-subtle/80 space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" onclick="openLivePreviewModal('SM Cloud eCommerce Store', 'https://e-commerce.smcloudit.top/', 'eCommerce')" class="py-2.5 px-3 rounded-xl bg-surface-container text-on-surface text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-surface-container-high transition-all">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    <span>Quick View</span>
                                </button>
                                <a href="https://e-commerce.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-primary-container text-on-primary text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-primary shadow-sm hover:shadow-md transition-all">
                                    <span>লাইভ সাইট</span>
                                    <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                </a>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-on-surface-variant px-1 font-mono pt-1">
                                <span class="truncate">https://e-commerce.smcloudit.top/</span>
                                <a href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20eCommerce%20প্রজেক্টটি%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="text-tertiary font-bold hover:underline shrink-0 ml-2">WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= PROJECT 2: RESTAURANT POS ================= -->
                <div data-category="restaurant" class="project-card-item project-card-3d project-reveal relative rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-orange-200 hover:border-secondary-container shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden group cursor-default" style="transition-delay: 150ms;">
                    <!-- Dynamic 3D Glare Light Effect -->
                    <div class="project-card-glare"></div>
                    
                    <div class="project-card-inner flex flex-col justify-between h-full">
                        <!-- Card Content Top -->
                        <div class="p-5 sm:p-6 pb-4">
                            
                            <!-- Device View Switcher Header -->
                            <div class="flex items-center justify-between gap-2 mb-2 px-1">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500">
                                    <span class="material-symbols-outlined text-[15px] text-orange-600">devices</span>
                                    <span>Live Mockup Frame</span>
                                </div>
                                <div class="inline-flex p-0.5 rounded-lg bg-orange-50 border border-orange-200 text-[10px] font-bold">
                                    <button type="button" onclick="toggleProjectDevice('proj-frame-2', 'desktop', this)" class="px-2 py-0.5 rounded-md bg-white text-secondary-container shadow-2xs">🖥️ Desktop</button>
                                    <button type="button" onclick="toggleProjectDevice('proj-frame-2', 'mobile', this)" class="px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800">📱 Mobile</button>
                                </div>
                            </div>

                            <!-- Live Browser Preview Mockup Frame with Auto-Scroll -->
                            <div class="relative rounded-xl sm:rounded-2xl overflow-hidden bg-slate-900 border border-orange-200/90 shadow-sm mb-5 group/preview">
                                <!-- Browser Top Bar -->
                                <div class="flex items-center justify-between px-3 py-1.5 bg-orange-50/95 border-b border-orange-200">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f56]"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#ffbd2e]"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#27c93f]"></span>
                                    </div>
                                    <div class="px-2.5 py-0.5 rounded-md bg-white text-[10px] text-slate-600 font-mono flex items-center gap-1 shadow-2xs border border-orange-200 max-w-[190px] truncate">
                                        <span class="material-symbols-outlined text-[12px] text-emerald-600">lock</span>
                                        <span class="truncate">resturentpos.smcloudit.top</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></span>
                                        <span class="text-[9px] font-bold text-orange-600 uppercase">Live</span>
                                    </div>
                                </div>
                                
                                <!-- Auto-scrolling Screenshot Screen with Hotspots -->
                                <div id="proj-frame-2" class="project-frame-screen transition-all duration-300">
                                    <img src="{{ asset('backend/images/projects/restaurantpos_preview.png') }}" alt="SM Cloud Restaurant POS Live Project Screenshot" class="project-scroll-img" loading="lazy"/>
                                    
                                    <!-- Hotspot Pin 1: Kitchen Display KDS -->
                                    <div class="hotspot-pin top-1/4 left-1/4 !bg-orange-600 group/pin" title="Kitchen KDS Display">
                                        <span class="material-symbols-outlined text-[12px]">soup_kitchen</span>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                            👨‍🍳 রিয়েল-টাইম কিচেন KDS ডিসপ্লে
                                        </div>
                                    </div>

                                    <!-- Hotspot Pin 2: Table Layout -->
                                    <div class="hotspot-pin top-1/2 right-1/3 !bg-orange-600 group/pin" title="Table Management">
                                        <span class="material-symbols-outlined text-[12px]">table_bar</span>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                            🪑 ডাইন-ইন টেবিল সিলেকশন ও বিলিং
                                        </div>
                                    </div>

                                    <!-- Interactive Badge: Hover to Auto-Scroll -->
                                    <div class="project-scan-badge flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/80 text-white text-[9px] font-semibold backdrop-blur-xs shadow-xs">
                                        <span class="material-symbols-outlined text-[11px] animate-bounce">south</span>
                                        <span>Hover to Auto-Scroll</span>
                                    </div>
                                    
                                    <!-- Hover Action Overlay -->
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover/preview:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2 backdrop-blur-[1px] pointer-events-none group-hover/preview:pointer-events-auto">
                                        <button type="button" onclick="openLivePreviewModal('SM Cloud Restaurant POS & Kitchen KDS', 'https://resturentpos.smcloudit.top/', 'Restaurant POS')" class="px-3 py-2 rounded-xl bg-secondary-container text-white font-bold text-xs shadow-xl flex items-center gap-1 hover:opacity-90 transition-all transform hover:scale-105">
                                            <span class="material-symbols-outlined text-[15px]">visibility</span>
                                            <span>Quick Preview</span>
                                        </button>
                                        <a href="https://resturentpos.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-slate-100 transition-all transform hover:scale-105">
                                            <span>Live Tab</span>
                                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Speed & Performance Badges -->
                            <div class="flex items-center justify-between gap-1.5 mb-3 px-2 py-1 rounded-lg bg-orange-50/60 border border-orange-200/70 text-[10px] text-slate-600 font-semibold">
                                <span class="flex items-center gap-0.5 text-emerald-700 font-bold"><span class="material-symbols-outlined text-[13px]">speed</span> 0.3s Fast KDS</span>
                                <span class="flex items-center gap-0.5 text-indigo-700 font-bold"><span class="material-symbols-outlined text-[13px]">receipt</span> Auto Slip</span>
                                <span class="flex items-center gap-0.5 text-blue-700 font-bold"><span class="material-symbols-outlined text-[13px]">cloud_sync</span> Cloud Sync</span>
                            </div>

                            <!-- Card Header Info -->
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0 shadow-xs">
                                        <span class="material-symbols-outlined text-[22px]">restaurant</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-secondary-container font-caption block">
                                            Restaurant POS &amp; KDS Display
                                        </span>
                                        <h3 class="text-lg sm:text-xl font-bold text-on-surface group-hover:text-secondary-container transition-colors font-headline leading-tight">
                                            SM Cloud Restaurant POS
                                        </h3>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-orange-50 text-orange-700 border border-orange-200 text-[10px] font-bold shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></span>
                                    Live
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-on-surface-variant font-medium mt-0.5">
                                রেস্টুরেন্ট বিলিং, কিচেন ডিসপ্লে (KDS) ও টেবিল ম্যানেজমেন্ট
                            </p>

                            <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                                ডাইন-ইন টেবিল লেআউট, কিচেন টোকেন ও KDS ডিসপ্লে স্ক্রিন, ওয়েটার অর্ডার, ফাস্ট কাউন্টার বিলিং এবং ফুড রেসিপি স্টক খরচ নিয়ন্ত্রণের পূর্ণাঙ্গ সিস্টেম।
                            </p>

                            <!-- Key Highlights -->
                            <div class="mt-4 pt-3.5 border-t border-border-subtle/70 space-y-2">
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>ডাইন-ইন টেবিল সিলেকশন, টেক-অ্যাওয়ে ও হোম ডেলিভারি</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>রিয়েল-টাইম কিচেন ডিসপ্লে সিস্টেম (KDS) ও কিচেন স্লিপ</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>ফুড কম্বো, অ্যাড-অন মডিফায়ার ও উপাদান রেসিপি ইনভেন্টরি</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-secondary-container text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>ক্যাশিয়ার শিফট ক্লোজিং, ভ্যাট ও থার্মাল রিসিপ্ট প্রিন্টিং</span>
                                </div>
                            </div>

                            <!-- Feature Pills -->
                            <div class="flex flex-wrap gap-1.5 mt-4">
                                <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Restaurant POS</span>
                                <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Kitchen KDS</span>
                                <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Table Layout</span>
                                <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-800 text-[10px] sm:text-[11px] font-semibold">Recipe Costing</span>
                            </div>
                        </div>

                        <!-- Card Footer & Action Buttons -->
                        <div class="p-5 sm:p-6 pt-3.5 bg-surface-container-lowest/50 border-t border-border-subtle/80 space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" onclick="openLivePreviewModal('SM Cloud Restaurant POS & Kitchen KDS', 'https://resturentpos.smcloudit.top/', 'Restaurant POS')" class="py-2.5 px-3 rounded-xl bg-orange-100 text-orange-800 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-orange-200 transition-all">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    <span>Quick View</span>
                                </button>
                                <a href="https://resturentpos.smcloudit.top/" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-gradient-to-r from-secondary-container to-amber-600 text-white text-xs font-bold flex items-center justify-center gap-1.5 hover:opacity-95 shadow-sm hover:shadow-md transition-all">
                                    <span>লাইভ সাইট</span>
                                    <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                </a>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-on-surface-variant px-1 font-mono pt-1">
                                <span class="truncate">https://resturentpos.smcloudit.top/</span>
                                <a href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20Restaurant%20POS%20প্রজেক্টটি%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="text-tertiary font-bold hover:underline shrink-0 ml-2">WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= PROJECT 3: SM CLOUD IT CORPORATE HUB ================= -->
                <div data-category="corporate" class="project-card-item project-card-3d project-reveal relative rounded-2xl sm:rounded-3xl bg-surface-card border-2 border-emerald-200 hover:border-tertiary-container shadow-md hover:shadow-2xl transition-all duration-300 flex flex-col justify-between overflow-hidden group cursor-default" style="transition-delay: 300ms;">
                    <!-- Dynamic 3D Glare Light Effect -->
                    <div class="project-card-glare"></div>
                    
                    <div class="project-card-inner flex flex-col justify-between h-full">
                        <!-- Card Content Top -->
                        <div class="p-5 sm:p-6 pb-4">
                            
                            <!-- Device View Switcher Header -->
                            <div class="flex items-center justify-between gap-2 mb-2 px-1">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500">
                                    <span class="material-symbols-outlined text-[15px] text-tertiary">devices</span>
                                    <span>Live Mockup Frame</span>
                                </div>
                                <div class="inline-flex p-0.5 rounded-lg bg-emerald-50 border border-emerald-200 text-[10px] font-bold">
                                    <button type="button" onclick="toggleProjectDevice('proj-frame-3', 'desktop', this)" class="px-2 py-0.5 rounded-md bg-white text-tertiary shadow-2xs">🖥️ Desktop</button>
                                    <button type="button" onclick="toggleProjectDevice('proj-frame-3', 'mobile', this)" class="px-2 py-0.5 rounded-md text-slate-500 hover:text-slate-800">📱 Mobile</button>
                                </div>
                            </div>

                            <!-- Live Browser Preview Mockup Frame with Auto-Scroll -->
                            <div class="relative rounded-xl sm:rounded-2xl overflow-hidden bg-slate-900 border border-emerald-200/90 shadow-sm mb-5 group/preview">
                                <!-- Browser Top Bar -->
                                <div class="flex items-center justify-between px-3 py-1.5 bg-emerald-50/95 border-b border-emerald-200">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f56]"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#ffbd2e]"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#27c93f]"></span>
                                    </div>
                                    <div class="px-2.5 py-0.5 rounded-md bg-white text-[10px] text-slate-600 font-mono flex items-center gap-1 shadow-2xs border border-emerald-200 max-w-[190px] truncate">
                                        <span class="material-symbols-outlined text-[12px] text-emerald-600">lock</span>
                                        <span class="truncate">smcloudit.top</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-[9px] font-bold text-emerald-600 uppercase">Portal</span>
                                    </div>
                                </div>
                                
                                <!-- Auto-scrolling Screenshot Screen with Hotspots -->
                                <div id="proj-frame-3" class="project-frame-screen transition-all duration-300">
                                    <img src="{{ asset('backend/images/projects/smcloudit_preview.png') }}" alt="SM Cloud IT Corporate Portal Live Project Screenshot" class="project-scroll-img" loading="lazy"/>
                                    
                                    <!-- Hotspot Pin 1: Cloud Server Infra -->
                                    <div class="hotspot-pin top-1/4 left-1/3 !bg-emerald-600 group/pin" title="Enterprise Cloud Server">
                                        <span class="material-symbols-outlined text-[12px]">dns</span>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                            ☁️ হাই-পারফরম্যান্স ক্লাউড সার্ভার
                                        </div>
                                    </div>

                                    <!-- Hotspot Pin 2: Custom API Gateway -->
                                    <div class="hotspot-pin top-2/3 right-1/4 !bg-emerald-600 group/pin" title="Custom Software & ERP">
                                        <span class="material-symbols-outlined text-[12px]">integration_instructions</span>
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 hidden group-hover/pin:block px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-semibold whitespace-nowrap shadow-xl z-30">
                                            ⚙️ কাস্টম ERP ও API সলিউশন
                                        </div>
                                    </div>

                                    <!-- Interactive Badge: Hover to Auto-Scroll -->
                                    <div class="project-scan-badge flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-900/80 text-white text-[9px] font-semibold backdrop-blur-xs shadow-xs">
                                        <span class="material-symbols-outlined text-[11px] animate-bounce">south</span>
                                        <span>Hover to Auto-Scroll</span>
                                    </div>
                                    
                                    <!-- Hover Action Overlay -->
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover/preview:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2 backdrop-blur-[1px] pointer-events-none group-hover/preview:pointer-events-auto">
                                        <button type="button" onclick="openLivePreviewModal('SM Cloud IT Official Corporate Portal', 'https://smcloudit.top/', 'Corporate IT')" class="px-3 py-2 rounded-xl bg-tertiary-container text-white font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-tertiary transition-all transform hover:scale-105">
                                            <span class="material-symbols-outlined text-[15px]">visibility</span>
                                            <span>Quick Preview</span>
                                        </button>
                                        <a href="https://smcloudit.top/" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-xl bg-white text-slate-900 font-bold text-xs shadow-xl flex items-center gap-1 hover:bg-slate-100 transition-all transform hover:scale-105">
                                            <span>Live Tab</span>
                                            <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Speed & Performance Badges -->
                            <div class="flex items-center justify-between gap-1.5 mb-3 px-2 py-1 rounded-lg bg-emerald-50/60 border border-emerald-200/70 text-[10px] text-slate-600 font-semibold">
                                <span class="flex items-center gap-0.5 text-emerald-700 font-bold"><span class="material-symbols-outlined text-[13px]">speed</span> 0.3s Fast Uptime</span>
                                <span class="flex items-center gap-0.5 text-indigo-700 font-bold"><span class="material-symbols-outlined text-[13px]">shield_person</span> ISO Standard</span>
                                <span class="flex items-center gap-0.5 text-blue-700 font-bold"><span class="material-symbols-outlined text-[13px]">support_agent</span> 24/7 SLA</span>
                            </div>

                            <!-- Card Header Info -->
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 shadow-xs">
                                        <span class="material-symbols-outlined text-[22px]">cloud_sync</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-tertiary font-caption block">
                                            Enterprise IT Hub &amp; Solutions
                                        </span>
                                        <h3 class="text-lg sm:text-xl font-bold text-on-surface group-hover:text-tertiary transition-colors font-headline leading-tight">
                                            SM Cloud IT Official Portal
                                        </h3>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-[10px] font-bold shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-600 animate-pulse"></span>
                                    Portal
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-on-surface-variant font-medium mt-0.5">
                                এসএম ক্লাউড আইটি কর্পোরেট হাব ও ক্লাউড সার্ভিসেস
                            </p>

                            <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                                কাস্টম ওয়েব ও এন্টারপ্রাইজ সফটওয়্যার ডেভেলপমেন্ট, হাই-পারফরম্যান্স ক্লাউড সার্ভার, কাস্টম এপিআই ইন্টিগ্রেশন এবং বিজনেস অটোমেশন সার্ভিস হাব।
                            </p>

                            <!-- Key Highlights -->
                            <div class="mt-4 pt-3.5 border-t border-border-subtle/70 space-y-2">
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>কাস্টম ওয়েব সফটওয়্যার ও বিজনেস ERP ডেভেলপমেন্ট</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>ক্লাউড সার্ভার, ডোমেন হোস্টিং ও ডেটাবেজ ম্যানেজমেন্ট</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>পেমেন্ট গেটওয়ে, এসএমএস ও কাস্টম মোবাইল অ্যাপ এপিআই</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs text-on-surface font-medium">
                                    <span class="material-symbols-outlined text-tertiary text-[17px] shrink-0 mt-0.5">check_circle</span>
                                    <span>২৪/৭ ডেডিকেটেড এক্সপার্ট টেকনিক্যাল সাপোর্ট ও মেইনটেনেন্স</span>
                                </div>
                            </div>

                            <!-- Feature Pills -->
                            <div class="flex flex-wrap gap-1.5 mt-4">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">Custom Software</span>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">Cloud Infrastructure</span>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">API Integrations</span>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] sm:text-[11px] font-semibold">24/7 Support</span>
                            </div>
                        </div>

                        <!-- Card Footer & Action Buttons -->
                        <div class="p-5 sm:p-6 pt-3.5 bg-surface-container-lowest/50 border-t border-border-subtle/80 space-y-2">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" onclick="openLivePreviewModal('SM Cloud IT Official Corporate Portal', 'https://smcloudit.top/', 'Corporate IT')" class="py-2.5 px-3 rounded-xl bg-emerald-100 text-emerald-900 text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-emerald-200 transition-all">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    <span>Quick View</span>
                                </button>
                                <a href="https://smcloudit.top/" target="_blank" rel="noopener noreferrer" class="py-2.5 px-3 rounded-xl bg-tertiary-container text-on-tertiary text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-tertiary shadow-sm hover:shadow-md transition-all">
                                    <span>লাইভ সাইট</span>
                                    <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                </a>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-on-surface-variant px-1 font-mono pt-1">
                                <span class="truncate">https://smcloudit.top/</span>
                                <a href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20SM%20Cloud%20IT%20সার্ভিস%20সম্পর্কে%20জানতে%20চাই" target="_blank" class="text-tertiary font-bold hover:underline shrink-0 ml-2">WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Custom Project & Consultation Strip -->
            <div class="mt-8 sm:mt-12 p-5 sm:p-7 rounded-2xl bg-surface-card border border-border-subtle shadow-sm flex flex-col md:flex-row items-center justify-between gap-5">
                <div class="flex items-center gap-4 text-center md:text-left flex-col md:flex-row">
                    <div class="w-12 h-12 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[28px]">handshake</span>
                    </div>
                    <div>
                        <h4 class="text-base sm:text-lg text-on-surface font-bold font-headline">
                            আপনার ব্যবসার জন্য কাস্টমাইজড সফটওয়্যার বা ইউনিক প্রজেক্ট তৈরি করতে চান?
                        </h4>
                        <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                            আমাদের এক্সপার্ট সফটওয়্যার আর্কিটেক্টদের সাথে আলোচনা করে আপনার প্রতিষ্ঠানের স্পেসিফিক রিকোয়ারমেন্ট অনুযায়ী সলিউশন নিন।
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0 flex-col sm:flex-row w-full md:w-auto">
                    <a class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl bg-primary-container text-on-primary text-xs sm:text-sm font-bold flex items-center gap-2 hover:bg-primary transition-all shadow-xs" href="https://wa.me/{{ $cleanPhone }}?text=আসসালামু%20আলাইকুম,%20আমি%20কাস্টম%20সফটওয়্যার%20প্রজেক্ট%20তৈরি%20করতে%20চাই" target="_blank">
                        <span class="material-symbols-outlined text-[18px]">chat</span> WhatsApp আলোচনা
                    </a>
                    <a class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl bg-surface-container-low text-on-surface text-xs sm:text-sm font-bold flex items-center gap-2 border border-border-subtle hover:bg-surface-container-high transition-colors" href="tel:{{ $cleanPhone }}">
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
                Want to Launch Your Custom Solution?
            </h2>
            <p class="text-sm sm:text-base md:text-lg max-w-2xl mx-auto opacity-90 leading-relaxed px-2">
                Let our engineering team build and deploy your ideal business cloud platform. Get in touch today.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4">
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface-card text-primary font-bold text-sm sm:text-base hover:bg-surface transition-colors shadow-lg hover:shadow-2xl" href="{{ route('saas.signup') }}">
                    Start 14-Day Free Trial
                </a>
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-secondary-container text-on-secondary font-bold text-sm sm:text-base hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20know%20more%20about%20your%20projects" target="_blank">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection
