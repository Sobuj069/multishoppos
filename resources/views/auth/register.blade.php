<!DOCTYPE html>
<html class="h-full bg-white" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>{{ $comName ?? 'SM Cloud IT POS' }} — Register Account</title>
    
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
        .otp-input {
            letter-spacing: 0.5em;
            font-size: 1.5rem;
            text-align: center;
            font-weight: 800;
        }
    </style>
</head>

<body class="bg-white font-sans text-slate-800 antialiased h-screen w-full selection:bg-brand-500 selection:text-white overflow-x-hidden lg:overflow-hidden m-0 p-0">
@include('backend.layouts.includes.preloader')

<!-- Full-Screen Split Layout -->
<main class="w-full h-full min-h-screen grid grid-cols-1 lg:grid-cols-12 m-0 p-0 bg-white">
    
    <!-- LEFT HALF: Registration Flow (~45% width on desktop) -->
    <section class="lg:col-span-5 xl:col-span-5 2xl:col-span-4 h-full min-h-screen overflow-y-auto px-8 sm:px-14 md:px-20 lg:px-12 xl:px-16 py-10 flex flex-col justify-between bg-white border-r border-slate-100 z-20">
        
        <div class="w-full">
            <!-- Brand Logo Header -->
            <header class="flex items-center justify-center text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center">
                    <img alt="{{ $comName }}" class="h-20 sm:h-24 md:h-28 w-auto max-w-[340px] sm:max-w-[380px] object-contain" src="{{ $systemLogo }}" onerror="this.src='{{ url('backend/images/logo.png') }}'; this.onerror=null;">
                </a>
            </header>

            <!-- STEP 1: Request Verification Code -->
            <div id="step-1-container">
                <div class="mt-8 text-center">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 uppercase">
                        CREATE ACCOUNT
                    </h1>
                    <p class="mt-2 text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                        Enter your authentic Gmail to receive a 6-digit verification code.
                    </p>
                </div>

                <form id="send-otp-form" class="mt-6 space-y-4">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1" for="name">Full Name / আপনার নাম</label>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <span class="material-symbols-outlined text-lg">person</span>
                            </div>
                            <input class="block w-full pl-11 pr-4 py-3 bg-slate-50/70 border border-slate-200 rounded-2xl text-slate-800 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition font-medium" 
                                   id="name" 
                                   name="name" 
                                   placeholder="e.g. Md. Rahim" 
                                   type="text">
                        </div>
                    </div>

                    <!-- Gmail Address (Mandatory & Authentic) -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1" for="email">
                            Authentic Gmail / আসল জিমেইল এড্রেস <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <span class="material-symbols-outlined text-lg">mail</span>
                            </div>
                            <input class="block w-full pl-11 pr-4 py-3 bg-slate-50/70 border border-slate-200 rounded-2xl text-slate-800 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition font-medium" 
                                   id="email" 
                                   name="email" 
                                   placeholder="example@gmail.com" 
                                   required 
                                   type="email">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs text-amber-500">info</span>
                            সক্রিয় জিমেইল দিন। ভেরিফিকেশন কোড ও লগইন পাসওয়ার্ড এতে পাঠানো হবে।
                        </p>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1" for="phone">Phone / মোবাইল নম্বর</label>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <span class="material-symbols-outlined text-lg">call</span>
                            </div>
                            <input class="block w-full pl-11 pr-4 py-3 bg-slate-50/70 border border-slate-200 rounded-2xl text-slate-800 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition font-medium" 
                                   id="phone" 
                                   name="phone" 
                                   placeholder="01XXXXXXXXX" 
                                   type="tel">
                        </div>
                    </div>

                    <!-- Shop / Business Name -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1" for="company_name">Shop / Business Name / প্রতিষ্ঠানের নাম</label>
                        <div class="relative rounded-2xl">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <span class="material-symbols-outlined text-lg">storefront</span>
                            </div>
                            <input class="block w-full pl-11 pr-4 py-3 bg-slate-50/70 border border-slate-200 rounded-2xl text-slate-800 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition font-medium" 
                                   id="company_name" 
                                   name="company_name" 
                                   placeholder="My Store" 
                                   type="text">
                        </div>
                    </div>

                    <!-- Send Code Button -->
                    <button class="w-full mt-4 py-3.5 px-6 rounded-2xl bg-gradient-to-r from-brand-500 to-rose-500 hover:from-brand-600 hover:to-rose-600 text-white font-semibold text-sm sm:text-base tracking-wide shadow-soft hover:shadow-brand-500/40 active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2 cursor-pointer" id="btn-send-otp" type="submit">
                        <span id="btn-send-text">Send Verification Code</span>
                        <svg id="btn-send-loader" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- STEP 2: Enter Verification Code (Hidden initially) -->
            <div id="step-2-container" class="hidden">
                <div class="mt-8 text-center">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl mx-auto flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined text-2xl">mark_email_read</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 uppercase">
                        VERIFY YOUR GMAIL
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-500 font-normal leading-relaxed">
                        We sent a 6-digit verification code to:<br>
                        <strong id="display-target-email" class="text-slate-800 font-bold"></strong>
                        <button type="button" id="btn-change-email" class="text-xs text-brand-500 hover:underline font-semibold ml-2">Edit</button>
                    </p>
                </div>

                <div id="dev-otp-banner" class="hidden mt-3 p-3 rounded-xl bg-amber-50 border border-amber-300 text-xs text-amber-900 text-center shadow-sm">
                    🔔 <strong>আপনার ভেরিফিকেশন কোড (OTP):</strong> 
                    <span id="dev-otp-code" class="text-lg font-bold text-rose-600 font-mono tracking-widest bg-white px-2 py-0.5 rounded border border-rose-200 ml-1"></span>
                    <div class="text-[11px] text-amber-700 mt-1">
                        (সার্ভারে SMTP মেইল সার্ভার যুক্ত না থাকলে উপরের এই কোডটি নিচের ঘরে বসিয়ে ভেরিফাই করুন)
                    </div>
                </div>

                <form id="verify-otp-form" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2 text-center" for="otp">
                            Enter 6-Digit Code / ভেরিফিকেশন কোড
                        </label>
                        <input class="otp-input block w-full py-3.5 bg-slate-50/70 border border-slate-200 rounded-2xl text-slate-900 placeholder-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition font-mono" 
                               id="otp" 
                               name="otp" 
                               maxlength="6" 
                               placeholder="••••••" 
                               required 
                               type="text" 
                               autocomplete="one-time-code">
                    </div>

                    <!-- Verify Button -->
                    <button class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-semibold text-sm sm:text-base tracking-wide shadow-soft active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2 cursor-pointer" id="btn-verify-otp" type="submit">
                        <span id="btn-verify-text">Verify & Complete Registration</span>
                        <svg id="btn-verify-loader" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>

                    <!-- Resend OTP -->
                    <div class="text-center pt-2">
                        <button type="button" id="btn-resend-otp" class="text-xs sm:text-sm font-semibold text-slate-400 transition" disabled>
                            Resend code in <span id="countdown">60</span>s
                        </button>
                    </div>
                </form>
            </div>

            <!-- STEP 3: Registration Success & Instant Credentials (Hidden initially) -->
            <div id="step-3-container" class="hidden">
                <div class="mt-8 text-center">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full mx-auto flex items-center justify-center mb-3 shadow-md animate-bounce">
                        <span class="material-symbols-outlined text-3xl">check_circle</span>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-900 uppercase">
                        REGISTRATION SUCCESSFUL!
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
                        আপনার একাউন্ট তৈরি সম্পন্ন হয়েছে। লগইন তথ্য আপনার জিমেইলে পাঠানো হয়েছে।
                    </p>
                </div>

                <!-- Credentials Card -->
                <div class="mt-6 p-5 rounded-2xl bg-slate-50 border border-slate-200 text-left space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Username / ব্যবহারকারীর নাম</label>
                        <div class="flex items-center justify-between p-2.5 bg-white border border-slate-200 rounded-xl">
                            <span id="created-username" class="font-mono font-extrabold text-slate-900 text-base"></span>
                            <button type="button" onclick="copyText('created-username')" class="px-2.5 py-1 text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition">Copy</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Auto Password / পাসওয়ার্ড</label>
                        <div class="flex items-center justify-between p-2.5 bg-white border border-slate-200 rounded-xl">
                            <span id="created-password" class="font-mono font-extrabold text-rose-600 text-base"></span>
                            <button type="button" onclick="copyText('created-password')" class="px-2.5 py-1 text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition">Copy</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Registered Gmail</label>
                        <div class="p-2.5 bg-white border border-slate-200 rounded-xl">
                            <span id="created-email" class="font-semibold text-slate-700 text-sm"></span>
                        </div>
                    </div>
                </div>

                <div class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-200 text-left">
                    <p class="text-xs text-amber-800 leading-relaxed">
                        💡 <strong>টিপস:</strong> আপনি এই ইউজারনেম ও পাসওয়ার্ড দিয়ে সরাসরি লগইন করতে পারবেন। পরবর্তীতে আপনার <strong>Profile</strong> সেটিংসে গিয়ে যেকোনো সময় আপনার পছন্দমতো ইউজারনেম ও পাসওয়ার্ড পরিবর্তন করে নিতে পারবেন।
                    </p>
                </div>

                <a id="btn-proceed-login" href="{{ route('login') }}" class="w-full mt-5 py-3.5 px-6 rounded-2xl bg-gradient-to-r from-brand-500 to-rose-500 hover:from-brand-600 hover:to-rose-600 text-white font-semibold text-sm sm:text-base tracking-wide shadow-soft active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2">
                    Proceed to Sign In / সরাসরি লগইন করুন
                </a>
            </div>

            <!-- Already have an account link -->
            <div class="pt-6 text-center border-t border-slate-100 mt-6">
                <p class="text-xs sm:text-sm text-slate-600 font-medium">
                    Already have an account? 
                    <a class="font-bold text-brand-500 hover:text-brand-600 hover:underline transition ml-1" href="{{ route('login') }}">
                        Sign in
                    </a>
                </p>
            </div>
        </div>

    </section>

    <!-- RIGHT HALF: Full-Bleed Clean Auto Image Slider (0 Radius, NO indicators, NO arrows) -->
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
    (function() {
        const toast = new ToastMagic();
        let targetEmail = '';
        let countdownTimer = null;

        // Auto Slider without indicators/arrows
        const slides = document.querySelectorAll('.hero-slide');
        if (slides.length > 0) {
            let currentIndex = 0;
            setInterval(() => {
                currentIndex = (currentIndex + 1) % slides.length;
                slides.forEach((slide, i) => {
                    if (i === currentIndex) {
                        slide.classList.remove('inactive');
                        slide.classList.add('active');
                    } else {
                        slide.classList.remove('active');
                        slide.classList.add('inactive');
                    }
                });
            }, 5000);
        }

        // STEP 1: Send OTP
        const sendOtpForm = document.getElementById('send-otp-form');
        const btnSendOtp = document.getElementById('btn-send-otp');
        const btnSendText = document.getElementById('btn-send-text');
        const btnSendLoader = document.getElementById('btn-send-loader');

        sendOtpForm.addEventListener('submit', function(e) {
            e.preventDefault();
            btnSendOtp.disabled = true;
            btnSendText.textContent = 'Sending Verification Code...';
            btnSendLoader.classList.remove('hidden');

            const formData = {
                _token: '{{ csrf_token() }}',
                email: document.getElementById('email').value.trim(),
                name: document.getElementById('name').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                company_name: document.getElementById('company_name').value.trim(),
            };

            fetch('{{ route("register.send-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(formData)
            })
            .then(res => res.json())
            .then(data => {
                btnSendOtp.disabled = false;
                btnSendText.textContent = 'Send Verification Code';
                btnSendLoader.classList.add('hidden');

                if (data.status === 'success') {
                    targetEmail = data.email;
                    document.getElementById('display-target-email').textContent = targetEmail;
                    
                    if (data.dev_otp) {
                        const devBanner = document.getElementById('dev-otp-banner');
                        document.getElementById('dev-otp-code').textContent = data.dev_otp;
                        devBanner.classList.remove('hidden');
                        document.getElementById('otp').value = data.dev_otp;
                    }

                    toast.success(data.message);
                    document.getElementById('step-1-container').classList.add('hidden');
                    document.getElementById('step-2-container').classList.remove('hidden');
                    document.getElementById('otp').focus();
                    startCountdown();
                } else {
                    toast.error(data.message || 'Error sending code.');
                }
            })
            .catch(err => {
                btnSendOtp.disabled = false;
                btnSendText.textContent = 'Send Verification Code';
                btnSendLoader.classList.add('hidden');
                toast.error('Network error. Please try again.');
            });
        });

        // STEP 2: Verify OTP
        const verifyOtpForm = document.getElementById('verify-otp-form');
        const btnVerifyOtp = document.getElementById('btn-verify-otp');
        const btnVerifyText = document.getElementById('btn-verify-text');
        const btnVerifyLoader = document.getElementById('btn-verify-loader');

        verifyOtpForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const otpCode = document.getElementById('otp').value.trim();
            if (otpCode.length !== 6) {
                toast.error('Please enter the complete 6-digit code.');
                return;
            }

            btnVerifyOtp.disabled = true;
            btnVerifyText.textContent = 'Verifying & Creating Account...';
            btnVerifyLoader.classList.remove('hidden');

            fetch('{{ route("register.verify-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    _token: '{{ csrf_token() }}',
                    email: targetEmail,
                    otp: otpCode
                })
            })
            .then(res => res.json())
            .then(data => {
                btnVerifyOtp.disabled = false;
                btnVerifyText.textContent = 'Verify & Complete Registration';
                btnVerifyLoader.classList.add('hidden');

                if (data.status === 'success') {
                    toast.success(data.message);
                    document.getElementById('step-2-container').classList.add('hidden');
                    document.getElementById('step-3-container').classList.remove('hidden');

                    document.getElementById('created-username').textContent = data.username;
                    document.getElementById('created-password').textContent = data.password;
                    document.getElementById('created-email').textContent = data.email;
                } else {
                    toast.error(data.message || 'Verification failed.');
                }
            })
            .catch(err => {
                btnVerifyOtp.disabled = false;
                btnVerifyText.textContent = 'Verify & Complete Registration';
                btnVerifyLoader.classList.add('hidden');
                toast.error('Error verifying code. Please try again.');
            });
        });

        // Change Email button
        document.getElementById('btn-change-email').addEventListener('click', function() {
            document.getElementById('step-2-container').classList.add('hidden');
            document.getElementById('step-1-container').classList.remove('hidden');
            if (countdownTimer) clearInterval(countdownTimer);
        });

        // Countdown for resend
        function startCountdown() {
            let timeLeft = 60;
            const resendBtn = document.getElementById('btn-resend-otp');
            const countdownSpan = document.getElementById('countdown');
            resendBtn.disabled = true;
            resendBtn.classList.remove('text-brand-500', 'hover:underline', 'cursor-pointer');
            resendBtn.classList.add('text-slate-400');

            if (countdownTimer) clearInterval(countdownTimer);
            countdownTimer = setInterval(() => {
                timeLeft--;
                countdownSpan.textContent = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(countdownTimer);
                    resendBtn.disabled = false;
                    resendBtn.innerHTML = 'Resend Verification Code';
                    resendBtn.classList.remove('text-slate-400');
                    resendBtn.classList.add('text-brand-500', 'hover:underline', 'cursor-pointer');
                }
            }, 1000);
        }

        // Resend OTP click
        document.getElementById('btn-resend-otp').addEventListener('click', function() {
            if (this.disabled) return;
            toast.info('Resending verification code...');
            sendOtpForm.dispatchEvent(new Event('submit'));
        });

        // Helper to copy text to clipboard
        window.copyText = function(elementId) {
            const text = document.getElementById(elementId).textContent;
            navigator.clipboard.writeText(text).then(() => {
                toast.success('Copied to clipboard!');
            }).catch(() => {
                toast.info('Please select and copy manually: ' + text);
            });
        };
    })();
</script>
</body>
</html>
