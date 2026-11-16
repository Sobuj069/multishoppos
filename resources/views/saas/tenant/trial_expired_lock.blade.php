<!DOCTYPE html>
<html lang="bn" class="h-full bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
    <title>ট্রায়ালের মেয়াদ সমাপ্ত | {{ get_setting('com_name') ?: 'MultiShop' }}</title>
    
    <!-- Favicon & PWA -->
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('backend/images/favicon.png') }}?v={{ time() }}">
    <meta name="theme-color" content="#dc2626">

    <!-- Google Font & Tailwind -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    <style>
        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 0 25px rgba(239, 68, 68, 0.4), 0 0 60px rgba(239, 68, 68, 0.2);
            }
            50% {
                box-shadow: 0 0 40px rgba(239, 68, 68, 0.7), 0 0 80px rgba(239, 68, 68, 0.35);
            }
        }
        .pulse-card {
            animation: pulseGlow 3s infinite ease-in-out;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .floating-icon {
            animation: float 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="h-full min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-red-950/40 text-slate-100 font-sans flex items-center justify-center p-4 sm:p-6 select-none">

    <!-- Background Ambient Glows -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-red-600/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-amber-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-xl mx-auto z-10">
        
        <!-- Main Security Card -->
        <div class="bg-slate-900/90 backdrop-blur-2xl border border-red-500/30 rounded-3xl p-6 sm:p-10 shadow-2xl pulse-card text-center">
            
            <!-- Floating Lock & Hourglass Icon -->
            <div class="floating-icon inline-flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 rounded-3xl bg-gradient-to-tr from-red-600 to-amber-500 text-white shadow-xl shadow-red-600/30 mb-6 border border-white/20">
                <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>

            <!-- Title -->
            <div class="inline-block px-3 py-1 bg-red-500/10 border border-red-500/30 rounded-full text-red-400 text-xs font-bold uppercase tracking-wider mb-3">
                14-Day Trial Period Ended
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-snug">
                আপনার ১৪ দিনের ফ্রি ট্রায়ালের মেয়াদ শেষ হয়েছে!
            </h1>
            <p class="text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                সুপারঅ্যাডমিন থেকে অনুমোদন (<span class="text-amber-400 font-bold">Approve</span>) না পাওয়া পর্যন্ত অ্যাপ ব্যবহার সাময়িকভাবে বন্ধ থাকবে। সফটওয়্যারটি সক্রিয় করতে দয়া করে নিচে দেওয়া নম্বরে হোয়াটসঅ্যাপে যোগাযোগ করুন।
            </p>

            <!-- Store Details Box -->
            <div class="mt-6 bg-slate-950/60 border border-slate-800 rounded-2xl p-4 text-left space-y-2 text-xs sm:text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-400 font-medium">প্রতিষ্ঠান / শপ:</span>
                    <span class="text-white font-bold">{{ $storeName }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400 font-medium">রেজিস্টার্ড জিমেইল:</span>
                    <span class="text-slate-300 font-semibold">{{ $userEmail }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-400 font-medium">অ্যাকাউন্ট স্ট্যাটাস:</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-500/20 text-red-400 border border-red-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-ping"></span>
                        অনুমোদনের অপেক্ষায় (Approval Pending)
                    </span>
                </div>
            </div>

            <!-- WhatsApp Dedicated Contact Box -->
            <div class="mt-6 bg-gradient-to-br from-emerald-950/50 via-slate-950/70 to-emerald-900/30 border border-emerald-500/40 rounded-2xl p-5 sm:p-6 text-center">
                <div class="flex items-center justify-center gap-2 text-emerald-400 text-xs sm:text-sm font-bold uppercase tracking-wider mb-2">
                    <svg class="w-5 h-5 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.158.572 4.183 1.572 5.937l-1.644 6.003 6.179-1.621c1.704.93 3.655 1.458 5.731 1.458 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    সুপারঅ্যাডমিন / প্ল্যাটফর্ম ওনারের সাথে যোগাযোগ করুন
                </div>

                <div class="text-2xl sm:text-3xl font-black text-white tracking-widest my-2 select-all font-mono">
                    {{ $whatsappNumber }}
                </div>
                
                <p class="text-xs text-slate-400 mb-4">
                    হোয়াটসঅ্যাপে আপনার প্রতিষ্ঠানের নাম জানালেই সুপারঅ্যাডমিন তাৎক্ষণিক অ্যাকাউন্ট সচল করে দেবেন।
                </p>

                <!-- WhatsApp Direct Action Button -->
                <a href="{{ $waUrl }}" target="_blank" class="w-full py-3.5 px-6 rounded-2xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-extrabold text-sm sm:text-base flex items-center justify-center gap-3 shadow-lg shadow-emerald-500/30 transition transform hover:scale-[1.02] active:scale-[0.99] mb-3">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.158.572 4.183 1.572 5.937l-1.644 6.003 6.179-1.621c1.704.93 3.655 1.458 5.731 1.458 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    <span>হোয়াটসঅ্যাপে যোগাযোগ করুন (Chat on WhatsApp)</span>
                </a>

                <!-- Direct Call Button -->
                <a href="tel:{{ $whatsappNumber }}" class="w-full py-2.5 px-4 rounded-xl bg-slate-900/80 hover:bg-slate-800 text-slate-200 border border-slate-700/60 font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 transition">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <span>সরাসরি কল করুন ({{ $whatsappNumber }})</span>
                </a>
            </div>

            <!-- Bottom Actions: Refresh Status & Logout -->
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-slate-800/80">
                
                <!-- Refresh Status Button -->
                <button onclick="window.location.reload();" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs sm:text-sm font-semibold transition border border-slate-700">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>অনুমোদন চেক করুন (Refresh)</span>
                </button>

                <!-- Clean Sign Out Form -->
                <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-red-950/40 hover:bg-red-900/50 text-red-300 text-xs sm:text-sm font-semibold transition border border-red-800/40">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>লগআউট (Sign Out)</span>
                    </button>
                </form>

            </div>

        </div>

        <!-- Footer Copyright / Branding -->
        <div class="mt-6 text-center text-xs text-slate-500 font-medium">
            &copy; {{ date('Y') }} {{ get_setting('com_name') ?: 'SM Cloud IT' }} &bull; All Rights Reserved.
        </div>

    </div>

</body>
</html>
