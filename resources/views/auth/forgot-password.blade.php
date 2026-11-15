<!DOCTYPE html>
<html class="h-full bg-white" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>{{ get_setting('com_name') ?: 'SM Cloud IT POS' }} — Reset Password</title>
    
    <!-- Favicon & PWA -->
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ url('backend/images/pwa-icon-192-v3.png') }}?v={{ time() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}?v={{ time() }}">
    <meta name="theme-color" content="#872C00">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fff1f1',
                            100: '#ffe1e1',
                            400: '#ff6262',
                            500: '#eb4444',
                            600: '#e53e3e',
                            700: '#c53030'
                        }
                    },
                    boxShadow: {
                        'soft': '0 10px 30px -5px rgba(235, 68, 68, 0.25)',
                    }
                }
            }
        };
    </script>
    
    <!-- ToastMagic CSS -->
    {!! ToastMagic::styles() !!}

    <style>
        @layer base {
            html, body {
                margin: 0;
                padding: 0;
                height: 100%;
                width: 100%;
            }
            body {
                overscroll-behavior: none;
            }
        }
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-thumb {
            background-color: #e2e8f0;
            border-radius: 9999px;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .hero-slide {
            transition: opacity 0.8s ease-in-out;
        }
        .hero-slide.active {
            opacity: 1;
            pointer-events: auto;
            z-index: 10;
        }
        .hero-slide.inactive {
            opacity: 0;
            pointer-events: none;
            z-index: 1;
        }
    </style>
</head>

<body class="bg-white font-sans text-slate-800 antialiased h-screen w-full selection:bg-brand-500 selection:text-white overflow-x-hidden lg:overflow-hidden m-0 p-0">
@include('backend.layouts.includes.preloader')

@php
    $sysLogo = get_setting('system_logo');
    $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
        ? url('uploads/logo/' . $sysLogo) 
        : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
    
    $comName = get_setting('com_name') ?: 'SM Cloud IT POS';

    $slides = [
        'https://images.unsplash.com/photo-1578916171728-46686eac8d58?q=80&w=1600&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1550009158-9ebf69173e03?q=80&w=1600&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=1600&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1600&auto=format&fit=crop',
    ];
@endphp

<!-- Full-Screen Split Layout -->
<main class="w-full h-full min-h-screen grid grid-cols-1 lg:grid-cols-12 m-0 p-0 bg-white">
    
    <!-- LEFT HALF: Reset Password Form -->
    <section class="col-span-1 lg:col-span-5 xl:col-span-5 2xl:col-span-4 flex flex-col justify-center px-6 sm:px-12 md:px-16 lg:px-12 xl:px-16 py-10 z-10 bg-white overflow-y-auto min-h-screen">
        <div class="w-full max-w-md mx-auto my-auto">
            
            <!-- Brand Logo -->
            <div class="mb-8 flex justify-center">
                <a href="{{ route('login') }}" class="inline-block transition-transform duration-200 hover:scale-105">
                    <img alt="{{ $comName }}" class="h-14 sm:h-16 w-auto object-contain mx-auto" src="{{ $systemLogo }}">
                </a>
            </div>

            <!-- Page Title & Guidance -->
            <div class="text-center mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    RESET PASSWORD
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 font-medium">
                    Enter your authentic G-mail to receive a secure password reset link.
                </p>
            </div>

            <!-- Success Status Alert (Prominently shows: Please check your verified G-mail) -->
            @if (session('status'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-400 text-emerald-900 shadow-sm flex items-start gap-3 animate-pulse">
                    <span class="text-2xl mt-0.5">✉️</span>
                    <div>
                        <div class="font-black text-sm sm:text-base text-emerald-950">
                            Please check your verified G-mail
                        </div>
                        <div class="text-xs text-emerald-800 mt-1 font-semibold leading-relaxed">
                            {{ session('status') }}
                        </div>
                        <div class="text-[11.5px] text-emerald-700 mt-1.5 font-bold">
                            💡 জিমেইলের ইনবক্স অথবা স্প্যাম (Spam) ফোল্ডার চেক করুন।
                        </div>
                    </div>
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <span>❌</span>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Reset Request Form -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Authentic Gmail Input -->
                <div class="space-y-1.5">
                    <label class="block text-xs sm:text-sm font-bold text-slate-700" for="email">
                        Authentic G-mail / আসল জিমেইল এড্রেস <span class="text-brand-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <span class="material-symbols-outlined text-[20px]">mail</span>
                        </div>
                        <input class="block w-full pl-10 pr-4 py-3 sm:py-3.5 bg-slate-50/70 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition shadow-sm font-medium" 
                               id="email" 
                               name="email" 
                               placeholder="johirulislams341@gmail.com" 
                               required 
                               type="email" 
                               value="{{ old('email') }}" 
                               autofocus 
                               autocomplete="username">
                    </div>
                    <p class="text-[11px] text-amber-600 font-semibold mt-1">
                        🔒 আপনার একাউন্টের সক্রিয় জিমেইল আইডি দিন।
                    </p>
                </div>

                <!-- Submit Button -->
                <button class="w-full mt-2 py-3.5 px-4 bg-gradient-to-r from-[#872c00] to-[#ff6b00] hover:from-[#6d2400] hover:to-[#e65c00] text-white text-sm sm:text-base font-bold rounded-xl shadow-lg shadow-orange-500/25 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-all duration-200 transform active:scale-[0.98] flex items-center justify-center gap-2" 
                        type="submit">
                    <span class="material-symbols-outlined text-[20px]">send</span>
                    <span>Send Password Reset Link</span>
                </button>

                <!-- Navigation Links -->
                <div class="pt-4 text-center space-y-2 border-t border-slate-100">
                    <div>
                        <a class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-brand-500 hover:text-brand-600 hover:underline transition" href="{{ route('login') }}">
                            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                            <span>Back to Sign In</span>
                        </a>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">
                            Don't have an account? 
                            <a class="font-bold text-brand-500 hover:text-brand-600 hover:underline transition ml-1" href="{{ route('register') }}">
                                Register Now
                            </a>
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- RIGHT HALF: Full-Bleed Clean Image Slider -->
    <section class="hidden lg:block lg:col-span-7 xl:col-span-7 2xl:col-span-8 relative h-full min-h-screen w-full overflow-hidden bg-slate-100 select-none group m-0 p-0" id="hero-carousel-container">
        @foreach($slides as $index => $imageUrl)
            <div class="hero-slide absolute inset-0 w-full h-full {{ $index === 0 ? 'active' : 'inactive' }}" data-slide-index="{{ $index }}">
                <img alt="Store Preview" 
                     class="w-full h-full object-cover" 
                     src="{{ $imageUrl }}" 
                     loading="eager"
                     onerror="this.src='{{ url('backend/images/default_login_bg.png') }}'; this.onerror=null;">
            </div>
        @endforeach
    </section>

</main>

<!-- Scripts -->
<script src="{{ asset('backend') }}/js/jquery.min.js"></script>
{!! ToastMagic::scripts() !!}

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('.hero-slide');
        if (slides.length <= 1) return;

        let currentIdx = 0;
        setInterval(() => {
            slides[currentIdx].classList.remove('active');
            slides[currentIdx].classList.add('inactive');
            currentIdx = (currentIdx + 1) % slides.length;
            slides[currentIdx].classList.remove('inactive');
            slides[currentIdx].classList.add('active');
        }, 5000);
    });
</script>
</body>
</html>
