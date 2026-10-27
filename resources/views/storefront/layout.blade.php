<!DOCTYPE html>
<html lang="bn" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $storeName . ' — অনলাইন শপ')</title>
    <meta name="description" content="@yield('meta_description', 'Welcome to ' . $storeName . ' - Shop original products with Cash on Delivery.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Fonts & Tailwind CSS CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#1e1b4b',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Hind Siliguri', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Hind Siliguri', sans-serif; }
    </style>
    @stack('css')
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- Store Top Announcement Bar -->
    <div class="bg-brand-900 text-white text-xs py-2 px-4">
        <div class="max-w-[1240px] mx-auto flex items-center justify-between flex-wrap gap-2">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1 font-bold text-amber-300">
                    <span class="material-symbols-outlined text-[16px]">local_shipping</span>
                    <span>সারা বাংলাদেশে ক্যাশ অন ডেলিভারি</span>
                </span>
                <span class="hidden md:inline text-white/40">•</span>
                <span class="hidden md:inline text-white/80">১০০% অরিজিনাল পণ্য ও দ্রুত হোম ডেলিভারি</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:{{ $storePhone }}" class="flex items-center gap-1 hover:text-amber-300 transition-colors">
                    <span class="material-symbols-outlined text-[15px]">call</span>
                    <span>হেল্পলাইন: {{ $storePhone }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Store Main Navigation Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-[1240px] mx-auto px-4 py-3 flex items-center justify-between gap-4">
            
            <!-- Store Logo / Brand -->
            <a href="{{ route('store.home', $shopSlug) }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ $storeLogo }}" alt="{{ $storeName }}" class="h-10 w-auto max-w-[120px] object-contain rounded-md" onerror="this.src='{{ url('backend/images/logo.png') }}';">
                <div>
                    <span class="font-extrabold text-lg text-slate-900 tracking-tight block leading-tight">{{ $storeName }}</span>
                    <span class="text-[10px] text-brand-600 font-bold uppercase tracking-wider block">VERIFIED ONLINE STORE</span>
                </div>
            </a>

            <!-- Search Bar (Desktop) -->
            <div class="hidden md:flex flex-1 max-w-md mx-4">
                <div class="relative w-full">
                    <input type="text" placeholder="পণ্য খুঁজুন (নাম বা মডেল দিয়ে)..." class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm focus:outline-none focus:border-brand-600 focus:bg-white transition-all">
                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-[18px] text-slate-400">search</span>
                </div>
            </div>

            <!-- Header Actions: Cart & Contact -->
            <div class="flex items-center gap-3">
                <a href="{{ route('store.contact', $shopSlug) }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-slate-600 hover:text-brand-600 px-3 py-2 rounded-lg hover:bg-slate-50 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">support_agent</span>
                    <span>যোগাযোগ</span>
                </a>

                <a href="{{ route('store.cart', $shopSlug) }}" class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-brand-50 text-brand-700 hover:bg-brand-100 transition-colors border border-brand-200 shadow-xs">
                    <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                    <span class="text-xs font-bold hidden sm:inline">কার্ট</span>
                    <span class="w-5 h-5 rounded-full bg-brand-600 text-white text-[11px] font-extrabold flex items-center justify-center" id="store-cart-badge">1</span>
                </a>
            </div>

        </div>

        <!-- Store Category Quick Bar -->
        <nav class="bg-slate-50 border-t border-slate-200/80 px-4 py-2 overflow-x-auto whitespace-nowrap text-xs font-bold text-slate-600 flex items-center gap-6 max-w-[1240px] mx-auto">
            <a href="{{ route('store.home', $shopSlug) }}" class="hover:text-brand-600 transition-colors flex items-center gap-1 text-brand-700">
                <span class="material-symbols-outlined text-[16px]">home</span>
                <span>হোমপেজ</span>
            </a>
            <a href="{{ route('store.categories', $shopSlug) }}" class="hover:text-brand-600 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">category</span>
                <span>সকল ক্যাটাগরি</span>
            </a>
            <a href="{{ route('store.cart', $shopSlug) }}" class="hover:text-brand-600 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">shopping_bag</span>
                <span>শপিং ব্যাগ</span>
            </a>
            <a href="{{ route('store.checkout', $shopSlug) }}" class="hover:text-brand-600 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">credit_card</span>
                <span>চেকআউট</span>
            </a>
            <a href="{{ route('store.about', $shopSlug) }}" class="hover:text-brand-600 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">info</span>
                <span>আমাদের সম্পর্কে</span>
            </a>
            <a href="{{ route('store.contact', $shopSlug) }}" class="hover:text-brand-600 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">phone</span>
                <span>সাপোর্ট হেল্পলাইন</span>
            </a>
        </nav>
    </header>

    <!-- Main Content Container -->
    <main class="w-full flex-1">
        @if(session('success'))
            <div class="max-w-[1240px] mx-auto px-4 mt-4">
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Store Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-12 pb-6 border-t border-slate-800 mt-16">
        <div class="max-w-[1240px] mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 pb-8 border-b border-slate-800">
                
                <!-- Col 1: Store Bio -->
                <div class="space-y-3">
                    <div class="font-extrabold text-xl text-white tracking-tight">{{ $storeName }}</div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $storeAddress }}
                    </p>
                    <div class="text-xs text-slate-300">
                        <div><i class="fas fa-phone mr-1.5 text-brand-400"></i> হেল্পলাইন: {{ $storePhone }}</div>
                        <div class="mt-1"><i class="fas fa-envelope mr-1.5 text-brand-400"></i> ইমেইল: {{ $storeEmail }}</div>
                    </div>
                </div>

                <!-- Col 2: Store Quick Links -->
                <div>
                    <h4 class="font-bold text-white text-sm mb-3">দ্রুত লিংক</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('store.home', $shopSlug) }}" class="hover:text-white transition-colors">হোমপেজ</a></li>
                        <li><a href="{{ route('store.categories', $shopSlug) }}" class="hover:text-white transition-colors">প্রোডাক্ট ক্যাটাগরি</a></li>
                        <li><a href="{{ route('store.cart', $shopSlug) }}" class="hover:text-white transition-colors">শপিং কার্ট</a></li>
                        <li><a href="{{ route('store.checkout', $shopSlug) }}" class="hover:text-white transition-colors">চেকআউট</a></li>
                        <li><a href="{{ route('store.contact', $shopSlug) }}" class="hover:text-white transition-colors">যোগাযোগ</a></li>
                    </ul>
                </div>

                <!-- Col 3: Legal & Policies -->
                <div>
                    <h4 class="font-bold text-white text-sm mb-3">শর্তাবলি ও নীতি</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('store.privacy', $shopSlug) }}" class="hover:text-white transition-colors">গোপনীয়তা নীতি (Privacy Policy)</a></li>
                        <li><a href="{{ route('store.terms', $shopSlug) }}" class="hover:text-white transition-colors">শর্তাবলি ও রিটার্ন পলিসি</a></li>
                        <li><a href="{{ route('store.about', $shopSlug) }}" class="hover:text-white transition-colors">আমাদের সম্পর্কে</a></li>
                        <li><a href="{{ route('store.sitemap', $shopSlug) }}" class="hover:text-white transition-colors">সাইটম্যাপ</a></li>
                    </ul>
                </div>

                <!-- Col 4: Trust & Payment -->
                <div class="space-y-3">
                    <h4 class="font-bold text-white text-sm mb-3">নিরাপদ কেনাকাটা</h4>
                    <div class="p-3.5 rounded-xl bg-slate-800/80 border border-slate-700 text-xs space-y-2">
                        <div class="flex items-center gap-2 text-emerald-400 font-bold">
                            <span class="material-symbols-outlined text-[18px]">verified</span>
                            <span>১০০% ক্যাশ অন ডেলিভারি</span>
                        </div>
                        <div class="text-[11px] text-slate-400">পণ্য হাতে পেয়ে চেক করে মূল্য পরিশোধের সুযোগ।</div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 text-center sm:text-left">
                <div>© {{ date('Y') }} {{ $storeName }}. Powered by SM Cloud IT POS ERP.</div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('store.privacy', $shopSlug) }}" class="hover:text-slate-400">Privacy</a>
                    <span>•</span>
                    <a href="{{ route('store.terms', $shopSlug) }}" class="hover:text-slate-400">Terms</a>
                    <span>•</span>
                    <a href="{{ route('login') }}" class="hover:text-slate-400">Merchant Login</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
