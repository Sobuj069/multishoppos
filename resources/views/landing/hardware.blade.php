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
            
            <!-- ================= INTERACTIVE PRODUCT SEARCH & CATEGORY FILTER BAR ================= -->
            <div class="mb-8 sm:mb-12">
                <!-- Search Box Container -->
                <div class="max-w-2xl mx-auto mb-4 sm:mb-6">
                    <div class="relative flex items-center shadow-sm hover:shadow-md transition-shadow rounded-2xl bg-surface-card border-2 border-primary/25 focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/10 overflow-hidden">
                        <div class="pl-4 sm:pl-5 pr-2 text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px] sm:text-[26px]">search</span>
                        </div>
                        <input type="text" 
                               id="hardwareSearchInput" 
                               placeholder="প্রিন্টার, স্ক্যানার, ক্যাশ ড্রয়ার বা মডেল লিখে খুঁজুন... (e.g. 80mm, Honeywell, Xprinter)" 
                               class="w-full py-3 sm:py-4 pr-10 text-xs sm:text-base font-semibold text-on-surface bg-transparent border-0 outline-none placeholder:text-on-surface-variant/60"
                               autocomplete="off"
                               oninput="filterHardwareProducts()">
                        <button type="button" 
                                id="hardwareSearchClearBtn" 
                                class="absolute right-3 p-1.5 rounded-full text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors hidden"
                                onclick="clearHardwareSearch()"
                                title="সার্চ ক্লিয়ার করুন">
                            <span class="material-symbols-outlined text-[18px] sm:text-[20px]">close</span>
                        </button>
                    </div>
                </div>

                @php
                    $hardwareProducts = $products ?? get_landing_hardware_products();
                    $cleanPhone = preg_replace('/[^0-9]/', '', $primaryPhone ?? '01721551970');

                    // Compute dynamic category counts from the actual products
                    $categoriesCount = [];
                    foreach ($hardwareProducts as $p) {
                        if (!($p['is_active'] ?? true)) continue;
                        $cat = trim($p['category_bn'] ?? '');
                        if (empty($cat)) $cat = 'পিওএস হার্ডওয়্যার';
                        $categoriesCount[$cat] = ($categoriesCount[$cat] ?? 0) + 1;
                    }
                    arsort($categoriesCount);
                @endphp

                <!-- Category Quick Filter Pills (Dynamic from Database / Catalog) -->
                @php
                    $reqCategory = trim(request('category', ''));
                    $isCategoryRequested = !empty($reqCategory);
                @endphp
                <div class="relative mb-4">
                    <div class="flex items-center justify-start md:justify-center gap-1.5 sm:gap-2 overflow-x-auto pb-2 scrollbar-none px-1" id="hardwareCategoryPills">
                        <button type="button" 
                                class="hw-cat-btn {{ !$isCategoryRequested ? 'active bg-primary text-on-primary border-primary' : 'bg-surface-card text-on-surface hover:border-primary/40 border-border-subtle' }} shrink-0 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full text-[11px] sm:text-xs font-bold transition-all border shadow-2xs" 
                                data-category="all"
                                onclick="selectHardwareCategory('all', this)">
                            সব পণ্য ({{ count($hardwareProducts) }})
                        </button>
                        @foreach($categoriesCount as $catName => $count)
                        @php
                            $isThisCatActive = $isCategoryRequested && (
                                mb_strtolower($catName) === mb_strtolower($reqCategory) || 
                                str_contains(mb_strtolower($catName), mb_strtolower($reqCategory)) || 
                                str_contains(mb_strtolower($reqCategory), mb_strtolower($catName))
                            );
                        @endphp
                        <button type="button" 
                                class="hw-cat-btn {{ $isThisCatActive ? 'active bg-primary text-on-primary border-primary' : 'bg-surface-card text-on-surface hover:border-primary/40 border-border-subtle' }} shrink-0 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full text-[11px] sm:text-xs font-bold transition-all border shadow-2xs" 
                                data-category="{{ mb_strtolower($catName) }}"
                                onclick="selectHardwareCategory('{{ addslashes(mb_strtolower($catName)) }}', this)">
                            {{ $catName }} ({{ $count }})
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Active Filter, Count & Sort Bar -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5 mt-2 px-1 text-xs text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span id="hardwareResultsCountText">
                            মোট <strong class="text-primary font-bold" id="hardwareCountNumber">{{ count($hardwareProducts) }}</strong> টি পণ্য পাওয়া গেছে
                        </span>
                        <span id="hardwareActiveSearchNotice" class="hidden text-[11px] text-amber-800 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200 font-semibold">
                            ফিল্টার সক্রিয়
                        </span>
                    </div>
                    <!-- Sort by Dropdown -->
                    <div class="flex items-center gap-2 self-end sm:self-auto">
                        <label for="hardwareSortSelect" class="font-semibold text-slate-600">সাজান:</label>
                        <select id="hardwareSortSelect" onchange="sortHardwareProducts()" class="bg-surface-card border border-border-subtle rounded-lg px-2.5 py-1 text-xs font-semibold text-on-surface outline-none focus:border-primary">
                            <option value="default">⭐ ডিফল্ট ক্রমানুসারে</option>
                            <option value="price-asc">💰 দাম: কম থেকে বেশি</option>
                            <option value="price-desc">💎 দাম: বেশি থেকে কম</option>
                            <option value="discount-desc">🔥 সর্বোচ্চ ডিসকাউন্ট</option>
                            <option value="name-asc">🔤 নাম (A-Z)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Hardware Products Dynamic Responsive Grid (2 cols on mobile, 4 on desktop) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-6" id="hardwareProductsGrid">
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
                @php
                    $prodSlug = $item['slug'] ?? ($item['id'] ?? $loop->index);
                @endphp
                <div class="hardware-product-card flex flex-col justify-between rounded-xl sm:rounded-2xl bg-surface-card border border-border-subtle shadow-xs hover:shadow-xl transition-all p-2 sm:p-4 group"
                     data-index="{{ $loop->index }}"
                     data-name-bn="{{ mb_strtolower($item['name_bn'] ?? '') }}"
                     data-name-en="{{ strtolower($item['name_en'] ?? '') }}"
                     data-category-bn="{{ mb_strtolower($item['category_bn'] ?? '') }}"
                     data-specs-bn="{{ mb_strtolower($item['specs_bn'] ?? '') }}"
                     data-badge-left="{{ mb_strtolower($item['badge_left'] ?? '') }}"
                     data-price="{{ $salePrice }}"
                     data-discount="{{ $saveAmt }}"
                     data-sort-order="{{ (int)($item['sort_order'] ?? $loop->index) }}">
                    <div>
                        <a href="{{ route('landing.hardware.detail', $prodSlug) }}" class="block relative overflow-hidden rounded-lg sm:rounded-xl bg-white border border-slate-100 mb-2 sm:mb-4 h-28 sm:h-48 flex items-center justify-center p-1.5 sm:p-3 shadow-xs group-hover:border-primary/40 transition-colors">
                            @php
                                $badgeText = !empty($item['badge_left']) ? $item['badge_left'] : ($item['badge_right'] ?? '');
                            @endphp
                            @if(!empty($badgeText))
                                <div class="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 w-11 h-11 sm:w-16 sm:h-16 rounded-full aspect-square bg-gradient-to-tr from-orange-600 via-orange-500 to-amber-400 text-white flex flex-col items-center justify-center text-center p-1 sm:p-2 shadow-lg border-2 border-white ring-2 ring-orange-500/20 z-10 transition-transform group-hover:scale-105">
                                    <span class="text-[8.5px] sm:text-[11.5px] font-black leading-tight text-center max-w-[95%] drop-shadow-xs">{{ $badgeText }}</span>
                                </div>
                            @endif
                            <img alt="{{ $item['name_bn'] }}" class="object-contain max-h-24 sm:max-h-40 w-auto group-hover:scale-105 transition-transform" src="{{ $imgSrc }}" loading="lazy"/>
                        </a>
                        <p class="text-[9px] sm:text-xs text-primary font-bold uppercase tracking-wider line-clamp-1">{{ $item['category_bn'] ?? 'পিওএস হার্ডওয়্যার' }}</p>
                        <a href="{{ route('landing.hardware.detail', $prodSlug) }}" class="block text-xs sm:text-base font-bold text-on-surface mt-0.5 sm:mt-1 line-clamp-2 leading-snug hover:text-primary transition-colors">
                            {{ $item['name_bn'] }}
                        </a>
                        @if(!empty($item['name_en']) && $item['name_en'] !== $item['name_bn'])
                            <p class="text-[9px] sm:text-[11px] text-slate-500 font-medium tracking-tight mt-0.5 line-clamp-1">{{ $item['name_en'] }}</p>
                        @endif
                        <p class="text-[10px] sm:text-xs text-on-surface-variant mt-0.5 sm:mt-1 line-clamp-1 sm:line-clamp-2">{{ $item['specs_bn'] ?? '' }}</p>
                        <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-2 sm:mt-4">
                            <span class="text-xs sm:text-lg font-bold text-primary">৳ {{ number_format($salePrice, 0) }}</span>
                            @if($regPrice > $salePrice)
                                <span class="text-[10px] sm:text-sm line-through text-slate-subtle">৳ {{ number_format($regPrice, 0) }}</span>
                                <span class="text-[8px] sm:text-xs text-secondary font-bold ml-auto hidden xs:inline sm:inline">সেভ ৳ {{ number_format($saveAmt, 0) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-1.5 sm:gap-2 mt-2.5 sm:mt-4 pt-2 sm:pt-3 border-t border-border-subtle/50">
                        <button class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-primary-container text-on-primary text-[11px] sm:text-sm font-semibold text-center hover:opacity-90 transition-opacity flex items-center justify-center gap-1" onclick="openOrderModal('{{ addslashes($item['name_bn']) }}', '{{ (int)$salePrice }}')">
                            <span>অর্ডার করুন</span>
                        </button>
                        <a class="w-full px-2 sm:px-3 py-1.5 sm:py-2.5 rounded-lg bg-surface-container-high text-on-surface text-[11px] sm:text-sm font-semibold text-center flex items-center justify-center gap-1 hover:bg-primary hover:text-white transition-colors" href="{{ route('landing.hardware.detail', $prodSlug) }}">
                            <span>বিস্তারিত</span> <span class="material-symbols-outlined text-[13px] sm:text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            <!-- Auto Infinite Scroll Sentinel & Loader -->
            <div id="hardwareScrollSentinel" class="w-full text-center py-6 sm:py-8 my-2">
                <div id="hardwareLoadingIndicator" class="inline-flex items-center gap-2.5 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-surface-card border border-border-subtle shadow-xs text-xs sm:text-sm font-semibold text-primary">
                    <span class="w-4 h-4 border-2 border-primary border-t-transparent rounded-full animate-spin"></span>
                    <span>আরও ১০টি পণ্য স্বয়ংক্রিয়ভাবে লোড হচ্ছে...</span>
                </div>
                <div id="hardwareAllLoadedNotice" class="hidden inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-low text-on-surface-variant text-xs font-semibold">
                    <span class="material-symbols-outlined text-[16px] text-tertiary">check_circle</span>
                    <span>সকল পণ্য সফলভাবে প্রদর্শিত হয়েছে</span>
                </div>
            </div>

            <!-- Empty Search State -->
            <div id="hardwareEmptyState" class="hidden text-center py-12 px-4 bg-surface-card rounded-2xl border border-border-subtle shadow-xs my-6">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-3">
                    <span class="material-symbols-outlined text-[28px] sm:text-[32px]">search_off</span>
                </div>
                <h4 class="text-base sm:text-lg font-bold text-on-surface mb-1">কোনো পণ্য পাওয়া যায়নি!</h4>
                <p class="text-xs sm:text-sm text-on-surface-variant max-w-md mx-auto mb-4">আপনার খোঁজা কি-ওয়ার্ড অনুযায়ী কোনো হার্ডওয়্যার পাওয়া যায়নি। অন্য নাম বা ক্যাটাগরি দিয়ে চেষ্টা করুন।</p>
                <button type="button" onclick="clearHardwareSearch()" class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold hover:opacity-90 transition-opacity">
                    সব পণ্য পুনরায় দেখুন
                </button>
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

@push('scripts')
<script>
    let currentSelectedCategory = 'all';
    let currentSortOrder = 'default';
    let visibleItemLimit = 10;
    let isLoadingMore = false;
    let infiniteScrollObserver = null;

    function selectHardwareCategory(category, element) {
        currentSelectedCategory = category;
        document.querySelectorAll('.hw-cat-btn').forEach(btn => {
            btn.classList.remove('active', 'bg-primary', 'text-on-primary', 'border-primary');
            btn.classList.add('bg-surface-card', 'text-on-surface', 'border-border-subtle');
        });
        if (element) {
            element.classList.add('active', 'bg-primary', 'text-on-primary', 'border-primary');
            element.classList.remove('bg-surface-card', 'text-on-surface', 'border-border-subtle');
        }
        visibleItemLimit = 10;
        filterHardwareProducts();
    }

    function sortHardwareProducts() {
        const sortSelect = document.getElementById('hardwareSortSelect');
        currentSortOrder = sortSelect ? sortSelect.value : 'default';
        
        const grid = document.getElementById('hardwareProductsGrid');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('.hardware-product-card'));
        
        cards.sort((a, b) => {
            if (currentSortOrder === 'price-asc') {
                return (parseFloat(a.getAttribute('data-price')) || 0) - (parseFloat(b.getAttribute('data-price')) || 0);
            } else if (currentSortOrder === 'price-desc') {
                return (parseFloat(b.getAttribute('data-price')) || 0) - (parseFloat(a.getAttribute('data-price')) || 0);
            } else if (currentSortOrder === 'discount-desc') {
                return (parseFloat(b.getAttribute('data-discount')) || 0) - (parseFloat(a.getAttribute('data-discount')) || 0);
            } else if (currentSortOrder === 'name-asc') {
                return (a.getAttribute('data-name-bn') || '').localeCompare(b.getAttribute('data-name-bn') || '');
            } else {
                return (parseInt(a.getAttribute('data-sort-order')) || parseInt(a.getAttribute('data-index')) || 0) - (parseInt(b.getAttribute('data-sort-order')) || parseInt(b.getAttribute('data-index')) || 0);
            }
        });

        cards.forEach(card => grid.appendChild(card));
        visibleItemLimit = 10;
        filterHardwareProducts();
    }

    function filterHardwareProducts() {
        const searchInput = document.getElementById('hardwareSearchInput');
        const clearBtn = document.getElementById('hardwareSearchClearBtn');
        const countNumber = document.getElementById('hardwareCountNumber');
        const noticeEl = document.getElementById('hardwareActiveSearchNotice');
        const emptyState = document.getElementById('hardwareEmptyState');
        const sentinel = document.getElementById('hardwareScrollSentinel');
        const loadingIndicator = document.getElementById('hardwareLoadingIndicator');
        const allLoadedNotice = document.getElementById('hardwareAllLoadedNotice');
        const cards = document.querySelectorAll('.hardware-product-card');

        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        
        if (clearBtn) {
            if (query.length > 0) clearBtn.classList.remove('hidden');
            else clearBtn.classList.add('hidden');
        }

        if (noticeEl) {
            if (query.length > 0 || currentSelectedCategory !== 'all') noticeEl.classList.remove('hidden');
            else noticeEl.classList.add('hidden');
        }

        let matchingCards = [];

        cards.forEach(card => {
            const nameBn = card.getAttribute('data-name-bn') || '';
            const nameEn = card.getAttribute('data-name-en') || '';
            const catBn = card.getAttribute('data-category-bn') || '';
            const specs = card.getAttribute('data-specs-bn') || '';
            const badge = card.getAttribute('data-badge-left') || '';

            const combinedText = `${nameBn} ${nameEn} ${catBn} ${specs} ${badge}`;

            let matchesCategory = true;
            if (currentSelectedCategory !== 'all') {
                const targetCat = currentSelectedCategory.toLowerCase();
                matchesCategory = catBn.includes(targetCat) || targetCat.includes(catBn) || combinedText.includes(targetCat);
            }

            let matchesQuery = true;
            if (query.length > 0) {
                const words = query.split(/\s+/);
                matchesQuery = words.every(word => combinedText.includes(word));
            }

            if (matchesCategory && matchesQuery) {
                matchingCards.push(card);
            } else {
                card.style.display = 'none';
            }
        });

        const totalMatching = matchingCards.length;
        if (countNumber) countNumber.innerText = totalMatching;

        // Display up to visibleItemLimit
        matchingCards.forEach((card, index) => {
            if (index < visibleItemLimit) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });

        // Sentinel & Infinite Scroll State
        if (sentinel) {
            if (totalMatching === 0) {
                sentinel.classList.add('hidden');
            } else {
                sentinel.classList.remove('hidden');
                if (totalMatching > visibleItemLimit) {
                    if (loadingIndicator) loadingIndicator.classList.remove('hidden');
                    if (allLoadedNotice) allLoadedNotice.classList.add('hidden');
                } else {
                    if (loadingIndicator) loadingIndicator.classList.add('hidden');
                    if (allLoadedNotice) allLoadedNotice.classList.remove('hidden');
                }
            }
        }

        if (emptyState) {
            if (totalMatching === 0) emptyState.classList.remove('hidden');
            else emptyState.classList.add('hidden');
        }
    }

    function triggerAutoLoadMore() {
        if (isLoadingMore) return;
        const cards = document.querySelectorAll('.hardware-product-card');
        const query = (document.getElementById('hardwareSearchInput')?.value || '').trim().toLowerCase();

        let matchingCount = 0;
        cards.forEach(card => {
            const nameBn = card.getAttribute('data-name-bn') || '';
            const nameEn = card.getAttribute('data-name-en') || '';
            const catBn = card.getAttribute('data-category-bn') || '';
            const specs = card.getAttribute('data-specs-bn') || '';
            const badge = card.getAttribute('data-badge-left') || '';
            const combinedText = `${nameBn} ${nameEn} ${catBn} ${specs} ${badge}`;

            let matchesCategory = true;
            if (currentSelectedCategory !== 'all') {
                const targetCat = currentSelectedCategory.toLowerCase();
                matchesCategory = catBn.includes(targetCat) || targetCat.includes(catBn) || combinedText.includes(targetCat);
            }
            let matchesQuery = true;
            if (query.length > 0) {
                const words = query.split(/\s+/);
                matchesQuery = words.every(word => combinedText.includes(word));
            }
            if (matchesCategory && matchesQuery) matchingCount++;
        });

        if (matchingCount > visibleItemLimit) {
            isLoadingMore = true;
            setTimeout(() => {
                visibleItemLimit += 10;
                filterHardwareProducts();
                isLoadingMore = false;
            }, 180);
        }
    }

    function clearHardwareSearch() {
        const searchInput = document.getElementById('hardwareSearchInput');
        if (searchInput) searchInput.value = '';
        selectHardwareCategory('all', document.querySelector('.hw-cat-btn[data-category="all"]'));
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Read URL query parameters for category or search
        const urlParams = new URLSearchParams(window.location.search);
        const catParam = urlParams.get('category');
        const searchParam = urlParams.get('search');

        if (searchParam) {
            const searchInput = document.getElementById('hardwareSearchInput');
            if (searchInput) searchInput.value = searchParam;
        }

        if (catParam) {
            const cleanCat = decodeURIComponent(catParam).trim().toLowerCase();
            const catButtons = Array.from(document.querySelectorAll('.hw-cat-btn'));
            const matchingBtn = catButtons.find(b => {
                const bCat = (b.getAttribute('data-category') || '').trim().toLowerCase();
                return bCat === cleanCat || bCat.includes(cleanCat) || cleanCat.includes(bCat);
            });
            if (matchingBtn) {
                selectHardwareCategory(matchingBtn.getAttribute('data-category'), matchingBtn);
            } else {
                currentSelectedCategory = cleanCat;
                filterHardwareProducts();
            }
            // Smoothly scroll down to the hardware section
            setTimeout(() => {
                const sec = document.getElementById('hardware-section');
                if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 120);
        } else {
            filterHardwareProducts();
        }

        const sentinel = document.getElementById('hardwareScrollSentinel');
        if (sentinel && 'IntersectionObserver' in window) {
            infiniteScrollObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        triggerAutoLoadMore();
                    }
                });
            }, {
                rootMargin: '250px 0px',
                threshold: 0.05
            });
            infiniteScrollObserver.observe(sentinel);
        }

        // Scroll fallback
        window.addEventListener('scroll', () => {
            const sentinelEl = document.getElementById('hardwareScrollSentinel');
            if (sentinelEl && !sentinelEl.classList.contains('hidden')) {
                const rect = sentinelEl.getBoundingClientRect();
                if (rect.top <= (window.innerHeight + 250)) {
                    triggerAutoLoadMore();
                }
            }
        }, { passive: true });
    });
</script>
@endpush
