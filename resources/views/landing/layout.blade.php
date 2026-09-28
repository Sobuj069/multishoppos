@php
    $sysLogo = get_setting('system_logo');
    $sysIcon = get_setting('system_icon');
    $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
    $systemIcon = (!empty($sysIcon) && file_exists(public_path('uploads/logo/' . $sysIcon)))
        ? url('uploads/logo/' . $sysIcon)
        : (file_exists(public_path('uploads/logo/' . $sysLogo)) ? url('uploads/logo/' . $sysLogo) : url('backend/images/favicon.png'));
    $favicon = $systemIcon;
    $comName = get_setting('com_name') ?: 'SM Cloud POS';
    $comPhone = get_setting('com_phone') ?: '01721551970, 01575424059';
    $comEmail = get_setting('com_email') ?: 'info@smcloudit.top';
    $comAddress = get_setting('com_address') ?: 'Dhaka, Bangladesh';
    $primaryPhone = explode(',', $comPhone)[0] ?? '01721551970';
    $cleanPhone = preg_replace('/[^0-9]/', '', $primaryPhone);
    if (!str_starts_with($cleanPhone, '880') && str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '88' . $cleanPhone;
    } elseif (!str_starts_with($cleanPhone, '880')) {
        $cleanPhone = '8801721551970';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', $comName . ' — All-in-One Cloud POS & ERP Platform')</title>
    <meta name="description" content="@yield('meta_description', 'Build, automate and scale your retail shop, supermarket, multi-outlet branches, counter POS billing, inventory & accounting with ' . $comName)" />
    <link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                            800: '#872c00',
                            900: '#7c2d12',
                        },
                        accent: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        };
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 88, 12, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 12px rgba(234, 88, 12, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(234, 88, 12, 0); }
        }
        .pulse-ring { animation: pulse-ring 2s infinite; }
    </style>
    @stack('css')
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-orange-500 selection:text-white flex flex-col min-h-screen">

    <!-- ================= STICKY HEADER ================= -->
    <header class="sticky top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Logo & Nav Links -->
            <div class="flex items-center gap-8">
                <a href="{{ route('landing') }}" class="flex items-center group py-1" title="{{ $comName }}">
                    <img src="{{ $systemLogo }}" alt="{{ $comName }}" class="h-11 md:h-12 w-auto object-contain transition-transform group-hover:scale-105">
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
                    <a href="{{ route('landing') }}" 
                       class="px-3.5 py-2 rounded-lg font-semibold text-sm transition-all {{ request()->routeIs('landing') ? 'text-orange-600 bg-orange-50' : 'text-slate-600 hover:text-orange-600 hover:bg-slate-50' }}">
                        <i class="fas fa-home mr-1.5 text-xs"></i> {{ __('Home') }}
                    </a>
                    
                    <a href="{{ route('landing.features') }}" 
                       class="px-3.5 py-2 rounded-lg font-semibold text-sm transition-all {{ request()->routeIs('landing.features') ? 'text-orange-600 bg-orange-50' : 'text-slate-600 hover:text-orange-600 hover:bg-slate-50' }}">
                        <i class="fas fa-layer-group mr-1.5 text-xs"></i> {{ __('Features & Modules') }}
                    </a>

                    <a href="{{ route('landing.hardware') }}" 
                       class="px-3.5 py-2 rounded-lg font-semibold text-sm transition-all {{ request()->routeIs('landing.hardware') ? 'text-orange-600 bg-orange-50' : 'text-slate-600 hover:text-orange-600 hover:bg-slate-50' }}">
                        <i class="fas fa-print mr-1.5 text-xs"></i> {{ __('POS Hardware') }}
                        <span class="ml-1 px-1.5 py-0.5 text-[10px] font-extrabold bg-orange-500 text-white rounded-full">New</span>
                    </a>

                    <a href="{{ route('landing.pricing') }}" 
                       class="px-3.5 py-2 rounded-lg font-semibold text-sm transition-all {{ request()->routeIs('landing.pricing') || request()->routeIs('saas.pricing') ? 'text-orange-600 bg-orange-50' : 'text-slate-600 hover:text-orange-600 hover:bg-slate-50' }}">
                        <i class="fas fa-tags mr-1.5 text-xs"></i> {{ __('Pricing & Plans') }}
                    </a>

                    <a href="{{ route('landing.contact') }}" 
                       class="px-3.5 py-2 rounded-lg font-semibold text-sm transition-all {{ request()->routeIs('landing.contact') ? 'text-orange-600 bg-orange-50' : 'text-slate-600 hover:text-orange-600 hover:bg-slate-50' }}">
                        <i class="fas fa-headset mr-1.5 text-xs"></i> {{ __('Contact') }}
                    </a>
                </nav>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-4 py-2 rounded-lg font-semibold text-sm text-slate-700 hover:text-orange-600 hover:bg-slate-100 transition-colors">
                    <i class="fas fa-sign-in-alt mr-1.5"></i> {{ __('Login') }}
                </a>
                
                <a href="{{ route('saas.signup') }}" class="inline-flex items-center px-4 sm:px-5 py-2.5 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-orange-600 to-amber-600 shadow-md hover:shadow-lg hover:from-orange-700 hover:to-amber-700 transition-all transform hover:-translate-y-0.5">
                    <i class="fas fa-rocket mr-1.5"></i> {{ __('Start 14-Day Free Trial') }}
                </a>

                @auth
                    <a href="{{ url('/dashboard') }}" class="w-9 h-9 rounded-full bg-slate-900 text-white flex items-center justify-center hover:bg-orange-600 transition-colors" title="{{ __('Go to Dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button type="button" onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-orange-600 hover:bg-slate-100">
                    <i class="fas fa-bars text-xl" id="menuIcon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-slate-200 px-4 pt-2 pb-4 space-y-1 shadow-lg">
            <a href="{{ route('landing') }}" class="block px-3 py-2 rounded-lg font-semibold text-sm {{ request()->routeIs('landing') ? 'text-orange-600 bg-orange-50' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-home w-5 text-orange-500"></i> {{ __('Home') }}
            </a>
            <a href="{{ route('landing.features') }}" class="block px-3 py-2 rounded-lg font-semibold text-sm {{ request()->routeIs('landing.features') ? 'text-orange-600 bg-orange-50' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-layer-group w-5 text-orange-500"></i> {{ __('Features & Modules') }}
            </a>
            <a href="{{ route('landing.hardware') }}" class="block px-3 py-2 rounded-lg font-semibold text-sm {{ request()->routeIs('landing.hardware') ? 'text-orange-600 bg-orange-50' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-print w-5 text-orange-500"></i> {{ __('POS Hardware & Devices') }}
            </a>
            <a href="{{ route('landing.pricing') }}" class="block px-3 py-2 rounded-lg font-semibold text-sm {{ request()->routeIs('landing.pricing') || request()->routeIs('saas.pricing') ? 'text-orange-600 bg-orange-50' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-tags w-5 text-orange-500"></i> {{ __('Pricing & Plans') }}
            </a>
            <a href="{{ route('landing.contact') }}" class="block px-3 py-2 rounded-lg font-semibold text-sm {{ request()->routeIs('landing.contact') ? 'text-orange-600 bg-orange-50' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-headset w-5 text-orange-500"></i> {{ __('Contact Us') }}
            </a>
            <div class="pt-2 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-lg border border-slate-300 font-semibold text-sm text-slate-700">
                    {{ __('Merchant Login') }}
                </a>
            </div>
        </div>
    </header>

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- ================= MODERN FOOTER ================= -->
    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-12">
                
                <!-- Company Info -->
                <div class="lg:col-span-2 space-y-4">
                    <img src="{{ $systemLogo }}" alt="{{ $comName }}" class="h-10 w-auto brightness-0 invert object-contain">
                    <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
                        {{ __('All-in-One Cloud Point of Sale (POS), Multi-Branch Retail Management, Inventory Synchronization, Automated Courier Integration & Accounts Platform in Bangladesh.') }}
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center hover:bg-emerald-500 transition-colors" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="tel:{{ $primaryPhone }}" class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-500 transition-colors" title="Call Hotline">
                            <i class="fas fa-phone-alt"></i>
                        </a>
                        <a href="mailto:{{ $comEmail }}" class="w-9 h-9 rounded-full bg-slate-700 text-white flex items-center justify-center hover:bg-slate-600 transition-colors" title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Navigation -->
                <div>
                    <h5 class="text-white font-bold text-sm uppercase tracking-wider mb-4">{{ __('Platform Pages') }}</h5>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('landing') }}" class="hover:text-orange-400 transition-colors">{{ __('Home Overview') }}</a></li>
                        <li><a href="{{ route('landing.features') }}" class="hover:text-orange-400 transition-colors">{{ __('Features & Modules') }}</a></li>
                        <li><a href="{{ route('landing.hardware') }}" class="hover:text-orange-400 transition-colors">{{ __('Hardware Devices') }}</a></li>
                        <li><a href="{{ route('landing.pricing') }}" class="hover:text-orange-400 transition-colors">{{ __('Pricing & Plans') }}</a></li>
                        <li><a href="{{ route('landing.contact') }}" class="hover:text-orange-400 transition-colors">{{ __('Contact & Support') }}</a></li>
                    </ul>
                </div>

                <!-- Features Breakdown -->
                <div>
                    <h5 class="text-white font-bold text-sm uppercase tracking-wider mb-4">{{ __('Key Capabilities') }}</h5>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><span>{{ __('Fast Counter POS Billing') }}</span></li>
                        <li><span>{{ __('Multi-Branch Stock Sync') }}</span></li>
                        <li><span>{{ __('Barcode & Sticker Print') }}</span></li>
                        <li><span>{{ __('Courier & Pathao API') }}</span></li>
                        <li><span>{{ __('Profit & Loss Statements') }}</span></li>
                    </ul>
                </div>

                <!-- Contact & Hotline -->
                <div>
                    <h5 class="text-white font-bold text-sm uppercase tracking-wider mb-4">{{ __('Contact Hotline') }}</h5>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start gap-2.5">
                            <i class="fas fa-phone-alt text-orange-400 mt-1"></i>
                            <div>
                                <div class="text-white font-semibold">{{ $primaryPhone }}</div>
                                <div class="text-slate-400 text-xs">Sat - Thu (9:00 AM - 10:00 PM)</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="fas fa-envelope text-orange-400 mt-1"></i>
                            <div class="text-slate-300 text-xs">{{ $comEmail }}</div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <i class="fas fa-map-marker-alt text-orange-400 mt-1"></i>
                            <div class="text-slate-400 text-xs">{{ $comAddress }}</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-slate-800 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <div>
                    &copy; {{ date('Y') }} <span class="text-slate-300 font-semibold">{{ $comName }}</span>. All rights reserved.
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('landing.pricing') }}" class="hover:text-slate-400 transition-colors">{{ __('Privacy Policy') }}</a>
                    <a href="{{ route('landing.pricing') }}" class="hover:text-slate-400 transition-colors">{{ __('Terms of Service') }}</a>
                    <a href="{{ route('landing.contact') }}" class="hover:text-slate-400 transition-colors">{{ __('Support') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Action Button -->
    <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello, I am interested in ' . $comName . ' POS & Hardware. Please share more details.') }}" 
       target="_blank" 
       class="fixed bottom-6 right-6 z-50 flex items-center gap-2 bg-emerald-500 text-white font-bold px-4 py-3 rounded-full shadow-2xl hover:bg-emerald-600 transition-all transform hover:scale-105"
       title="Chat on WhatsApp">
        <i class="fab fa-whatsapp text-2xl"></i>
        <span class="hidden sm:inline text-sm">{{ __('WhatsApp Chat') }}</span>
    </a>

    <!-- Scripts -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const icon = document.getElementById('menuIcon');
            menu.classList.toggle('hidden');
            if (menu.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        }
    </script>
    @stack('js')
</body>
</html>
