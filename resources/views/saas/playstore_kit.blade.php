<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Play Store Submission Kit — SM Cloud IT POS</title>
    <link rel="shortcut icon" href="{{ url('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased p-4 sm:p-8">

    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
        
        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-red-700 via-rose-600 to-amber-600 text-white p-6 sm:p-10">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-bold tracking-wider uppercase mb-2">
                        Official Google Play Store Ready Kit
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">SM Cloud IT POS</h1>
                    <p class="text-white/90 text-sm sm:text-base mt-1">গুগল প্লে স্টোরে অ্যাপ পাবলিশ করার জন্য প্রয়োজনীয় সকল তথ্য, ফাইল ও নির্দেশিকা</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center">
                    <span class="text-xs text-white/80 uppercase font-semibold">Web Portal</span>
                    <div class="text-sm font-bold text-white">{{ request()->getHost() }}</div>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-10 space-y-10">

            <!-- Section 1: The AAB File -->
            <section class="border border-amber-200 bg-amber-50/60 rounded-2xl p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-xl shrink-0 shadow-md">
                        ১
                    </div>
                    <div class="flex-grow">
                        <h2 class="text-xl font-bold text-slate-900">গুগল প্লে স্টোর অ্যাপ ফাইল (.aab) তৈরি করার নিয়ম</h2>
                        <p class="text-sm text-slate-600 mt-1">প্লে স্টোরে সাবমিট করার জন্য <b>.aab (Android App Bundle)</b> ফাইল দিতে হবে। নিচের ৩টি ক্লিকে এটি ডাউনলোড করে নিন:</p>
                        
                        <div class="mt-4 bg-white rounded-xl p-4 border border-amber-200 space-y-2 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center">১</span>
                                <span>ব্রাউজারে যান: <a href="https://www.pwabuilder.com" target="_blank" class="text-blue-600 font-bold underline hover:text-blue-800">https://www.pwabuilder.com</a></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center">২</span>
                                <span>বক্সে লিংক দিন: <code class="bg-slate-100 text-red-600 px-2 py-0.5 rounded font-mono font-bold">{{ url('/') }}</code> এবং <b>Start</b> চাপুন।</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center">৩</span>
                                <span><b>"Package for Store"</b> &rarr; <b>Android</b> সিলেক্ট করে <b>"Generate Package"</b> চাপুন।</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">&check;</span>
                                <span class="text-emerald-700 font-semibold">ZIP ফাইল ডাউনলোড হবে। আনজিপ করলেই ভেতরে <b class="font-mono text-slate-900">app-release.aab</b> ফাইলটি পাবেন — যা বন্ধুকে দিতে হবে!</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 2: Copy-Paste Listing Information -->
            <section class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold">২</div>
                    <h2 class="text-xl font-bold text-slate-900">গুগল প্লে স্টোর লিস্টিং তথ্য (Play Store Listing Text)</h2>
                </div>

                <div class="grid grid-cols-1 gap-4 text-sm">
                    <!-- App Name -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-slate-700 uppercase text-xs tracking-wider">App Name (সর্বোচ্চ ৩০ অক্ষর)</span>
                            <span class="text-xs text-slate-400">Title</span>
                        </div>
                        <div class="text-base font-extrabold text-slate-900 font-mono select-all bg-white p-2.5 rounded-lg border border-slate-200">
                            SM Cloud IT POS
                        </div>
                    </div>

                    <!-- Short Description -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-slate-700 uppercase text-xs tracking-wider">Short Description (সর্বোচ্চ ৮০ অক্ষর)</span>
                            <span class="text-xs text-slate-400">Short Summary</span>
                        </div>
                        <div class="text-sm font-semibold text-slate-800 select-all bg-white p-2.5 rounded-lg border border-slate-200">
                            Smart Cloud POS, Inventory, Billing & Retail E-Commerce Management Software
                        </div>
                    </div>

                    <!-- Full Description -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-slate-700 uppercase text-xs tracking-wider">Full Description (বিস্তারিত বিবরণ)</span>
                            <span class="text-xs text-slate-400">Store Body</span>
                        </div>
                        <div class="text-xs sm:text-sm text-slate-700 select-all bg-white p-3 rounded-lg border border-slate-200 whitespace-pre-line leading-relaxed font-sans">
SM Cloud IT POS হলো আধুনিক রিটেল শপ, ডিপার্টমেন্টাল স্টোর, সুপারশপ এবং ই-কমার্স ব্যবসার জন্য একটি সমন্বিত ক্লাউড পয়েন্ট অব সেল (POS) ও ইনভেন্টরি ম্যানেজমেন্ট সিস্টেম।

প্রধান সুবিধাসমূহ:
• সুপার-ফাস্ট বারকোড স্ক্যানিং ও তাৎক্ষণিক ক্যাশ মেমো প্রিন্ট (Thermal / POS / A4)
• মাল্টি-ব্রাঞ্চ স্টক ও রিয়েল-টাইম প্রোডাক্ট ইনভেন্টরি ট্র্যাকিং
• কাস্টমার বাকি (Due Ledger) এবং সাপ্লায়ার পেমেন্ট হিসাব
• দৈনিক ও মাসিক স্বয়ংক্রিয় প্রফিট-লস (লাভ-ক্ষতি) রিপোর্ট
• রেডএক্স, স্টেডফাস্ট ও পাঠাও অটোমেটিক কুরিয়ার বুকিং ইন্টিগ্রেশন
• গ্রাহকদের জন্য স্বয়ংক্রিয় এসএমএস ইনভয়েস ও ডিসকাউন্ট অফার
• নিরাপদ ক্লাউড ডেটা ব্যাকআপ ও যেকোনো ডিভাইস থেকে এক্সেস
• ১৪ দিনের ফ্রি ট্রায়াল ও ২৪/৭ ডেডিকেটেড সাপোর্ট

আপনার খুচরা ও পাইকারি ব্যবসাকে ডিজিটাল ও স্মার্ট করতে এখনই ব্যবহার করুন SM Cloud IT POS!
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 3: Graphical Assets (Pre-Generated & Ready) -->
            <section class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold">৩</div>
                    <h2 class="text-xl font-bold text-slate-900">প্লে স্টোর গ্রাফিক্স ফাইল (আইকন, ব্যানার ও স্ক্রিনশট)</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <!-- 512x512 Icon -->
                    <div class="border border-slate-200 rounded-2xl p-4 flex items-center gap-4 bg-slate-50">
                        <img src="{{ asset('backend/images/pwa-icon-512-v3.png') }}" class="w-16 h-16 rounded-2xl border shadow-sm shrink-0 bg-white" alt="Icon">
                        <div>
                            <span class="font-bold text-slate-900 block text-sm">App Icon (512x512 PNG)</span>
                            <span class="text-xs text-slate-500 block">গুগল প্লে স্টোরের বাধ্যতামূলক হাই-রেজুলেশন আইকন</span>
                            <a href="{{ asset('backend/images/pwa-icon-512-v3.png') }}" download class="inline-block mt-2 text-xs font-bold text-blue-600 hover:underline">&darr; ডাউনলোড আইকন</a>
                        </div>
                    </div>

                    <!-- 1024x500 Feature Graphic -->
                    <div class="border border-slate-200 rounded-2xl p-4 flex items-center gap-4 bg-slate-50">
                        <img src="{{ asset('screenshots/playstore_feature_graphic_1024x500.png') }}" class="w-24 h-12 rounded-lg border shadow-sm object-cover shrink-0" alt="Banner">
                        <div>
                            <span class="font-bold text-slate-900 block text-sm">Feature Graphic (1024x500)</span>
                            <span class="text-xs text-slate-500 block">প্লে স্টোরের অফিসিয়াল হেডার ব্যানার</span>
                            <a href="{{ asset('screenshots/playstore_feature_graphic_1024x500.png') }}" download class="inline-block mt-2 text-xs font-bold text-blue-600 hover:underline">&darr; ডাউনলোড ব্যানার</a>
                        </div>
                    </div>

                </div>

                <!-- Screenshots Links -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">
                    <span class="font-bold text-slate-900 text-sm block mb-2">মোবাইল স্ক্রিনশটসমূহ (Mobile Screenshots):</span>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                        <div class="bg-white p-2 rounded-xl border">
                            <img src="{{ asset('screenshots/mobile_screenshot_pos.png') }}" class="w-full h-32 object-contain rounded" alt="POS">
                            <span class="text-xs text-slate-600 block mt-1 font-semibold">POS Terminal</span>
                            <a href="{{ asset('screenshots/mobile_screenshot_pos.png') }}" download class="text-[11px] text-blue-600 font-bold block hover:underline">&darr; Download</a>
                        </div>
                        <div class="bg-white p-2 rounded-xl border">
                            <img src="{{ asset('screenshots/mobile_screenshot_dash.png') }}" class="w-full h-32 object-contain rounded" alt="Dashboard">
                            <span class="text-xs text-slate-600 block mt-1 font-semibold">Dashboard</span>
                            <a href="{{ asset('screenshots/mobile_screenshot_dash.png') }}" download class="text-[11px] text-blue-600 font-bold block hover:underline">&darr; Download</a>
                        </div>
                        <div class="bg-white p-2 rounded-xl border">
                            <img src="{{ asset('screenshots/01_pos_terminal.png') }}" class="w-full h-32 object-cover rounded" alt="POS Wide">
                            <span class="text-xs text-slate-600 block mt-1 font-semibold">Billing Counter</span>
                            <a href="{{ asset('screenshots/01_pos_terminal.png') }}" download class="text-[11px] text-blue-600 font-bold block hover:underline">&darr; Download</a>
                        </div>
                        <div class="bg-white p-2 rounded-xl border">
                            <img src="{{ asset('screenshots/02_executive_dashboard.png') }}" class="w-full h-32 object-cover rounded" alt="Analytics">
                            <span class="text-xs text-slate-600 block mt-1 font-semibold">Analytics</span>
                            <a href="{{ asset('screenshots/02_executive_dashboard.png') }}" download class="text-[11px] text-blue-600 font-bold block hover:underline">&darr; Download</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 4: Policies, Support & Reviewer Credentials -->
            <section class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold">৪</div>
                    <h2 class="text-xl font-bold text-slate-900">গুগল পলিসি ও রিভিউয়ার ক্রেডেনশিয়াল (Google Review Info)</h2>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-3 text-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b pb-2 gap-1">
                        <span class="font-bold text-slate-600">Privacy Policy URL (বাধ্যতামূলক):</span>
                        <code class="bg-white px-2 py-1 rounded border text-slate-900 font-mono font-bold select-all">{{ url('/privacy-policy') }}</code>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b pb-2 gap-1">
                        <span class="font-bold text-slate-600">App Category:</span>
                        <span class="font-bold text-slate-900">Business / Productivity</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b pb-2 gap-1">
                        <span class="font-bold text-slate-600">Support Email:</span>
                        <code class="bg-white px-2 py-1 rounded border text-slate-900 font-mono font-bold select-all">demopos@smcloud.com</code>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b pb-2 gap-1">
                        <span class="font-bold text-slate-600">Support Phone / WhatsApp:</span>
                        <code class="bg-white px-2 py-1 rounded border text-slate-900 font-mono font-bold select-all">+88017121551970</code>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b pb-2 gap-1">
                        <span class="font-bold text-slate-600">Website URL:</span>
                        <code class="bg-white px-2 py-1 rounded border text-slate-900 font-mono font-bold select-all">{{ url('/') }}</code>
                    </div>
                    <div class="bg-amber-100/70 border border-amber-300 rounded-xl p-3">
                        <span class="font-bold text-amber-900 block text-xs uppercase mb-1">&bull; App Access / Google Reviewer Test Account:</span>
                        <div class="text-xs text-amber-800">
                            গুগল টিম রিভিউ করার জন্য অ্যাপে লগইন করতে চাইবে, তখন বন্ধুকে এই ক্রেডেনশিয়াল দিতে বলবেন:<br>
                            <b>Email:</b> <code class="font-mono bg-white px-1 py-0.5 rounded select-all font-bold">demouser@gmail.com</code> | 
                            <b>Password:</b> <code class="font-mono bg-white px-1 py-0.5 rounded select-all font-bold">12345678</code>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 5: Step-by-Step for the Friend -->
            <section class="border border-slate-200 rounded-2xl p-6 bg-slate-900 text-white">
                <h3 class="text-lg font-bold text-amber-400 mb-3">&bull; আপনার বন্ধু গুগল প্লে কনসোলে যা যা করবে:</h3>
                <ol class="list-decimal list-inside space-y-2 text-xs sm:text-sm text-slate-300 leading-relaxed">
                    <li>প্লে কনসোলে ঢুকে <b>"Create app"</b> ক্লিক করবে &rarr; নাম দেবে <b class="text-white">SM Cloud IT POS</b> &rarr; App & Free সিলেক্ট করবে।</li>
                    <li><b>App content</b> ট্যাবে গিয়ে <b>Privacy policy</b> লিংকে <b class="text-white">{{ url('/privacy-policy') }}</b> পেস্ট করবে।</li>
                    <li><b>App access</b> অপশনে টেস্ট লগইন <b class="text-white">demouser@gmail.com / 12345678</b> সেট করবে।</li>
                    <li><b>Target audience</b>: 18+ নির্বাচন করবে এবং Ads: No Ads দেবে।</li>
                    <li><b>Main store listing</b> সেকশনে উপরের নাম, ডেসক্রিপশন, ৫১২x৫১২ আইকন, ১০২৪x৫০০ ব্যানার ও স্ক্রিনশট আপলোড করবে।</li>
                    <li><b>Production</b> মেনুতে গিয়ে <b class="text-emerald-400">app-release.aab</b> ফাইলটি ড্রপ/আপলোড করবে।</li>
                    <li>সবশেষে <b>"Review and rollout"</b> &rarr; <b>"Send for review"</b> ক্লিক করলেই গুগলের কাছে সাবমিট হয়ে যাবে!</li>
                </ol>
            </section>

        </div>

        <!-- Footer -->
        <div class="bg-slate-100 p-6 text-center text-xs text-slate-500 border-t">
            SM Cloud IT POS &bull; All Rights Reserved &bull; Support: 017121551970
        </div>

    </div>

</body>
</html>
