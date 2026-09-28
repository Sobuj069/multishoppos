@extends('landing.layout')

@section('title', 'ফিচার ও মডিউলসমূহ — ' . $comName)
@section('meta_description', 'মাল্টিশপ পিওএস এর সকল শক্তিশালী ফিচার ও মডিউল: কাউন্টার সেলস, ইনভেন্টরি, ব্রাঞ্চ সিন্ক, কুরিয়ার অটোমেশন ও একাউন্টিং।')

@section('content')

<!-- Header Banner -->
<section class="bg-gradient-to-b from-orange-50 via-white to-slate-50 pt-12 pb-16 border-b border-slate-200 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
            Powerful Modules
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 mt-4 mb-4 tracking-tight">
            ব্যবসার প্রতিটি ধাপের জন্য <br class="hidden sm:inline"/>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-600 to-amber-600">
                শক্তিশালী ও স্বয়ংক্রিয় মডিউল
            </span>
        </h1>
        <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
            সহজ ইন্টারফেস, বিদ্যুৎ গতির বিলিং এবং স্বয়ংক্রিয় হিসাব-নিকাশ যা আপনার ব্যবসার দক্ষতা বহুগুণ বাড়িয়ে দেবে।
        </p>
    </div>
</section>

<!-- Modules Deep Dive Grid -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

        <!-- Module 1: POS Billing -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-orange-100 text-orange-700 font-bold text-xs">
                    <i class="fas fa-cash-register"></i> মডিউল ১: আল্ট্রা-ফাস্ট সেলস
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    কাউন্টার পিওএস বিলিং ও রিসিপ্ট প্রিন্টিং
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    মাত্র ০.২ সেকেন্ডে দ্রুত প্রোডাক্ট সার্চ বা বারকোড স্ক্যান করে ক্যাশ, বিকাশ/নগদ, কার্ড অথবা বাকিতে সেল সম্পন্ন করুন। সাথে সাথে ৮০মিমি/৫৮মিমি থার্মাল অথবা A4 সাইজে মেমো প্রিন্ট ও কাস্টমারকে ডিজিটাল ই-রিসিপ্ট SMS/WhatsApp-এ পাঠানোর সুবিধা।
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm font-semibold text-slate-700">
                    <div class="flex items-center gap-2"><i class="fas fa-bolt text-orange-500"></i> কিবোর্ড শর্টকাট বিলিং</div>
                    <div class="flex items-center gap-2"><i class="fas fa-print text-orange-500"></i> অটো কাটার থার্মাল প্রিন্ট</div>
                    <div class="flex items-center gap-2"><i class="fas fa-qrcode text-orange-500"></i> কিউআর কোড ডিজিটাল রিসিপ্ট</div>
                    <div class="flex items-center gap-2"><i class="fas fa-tag text-orange-500"></i> আইটেম ভিত্তিক ডিসকাউন্ট ও ভ্যাট</div>
                </div>
            </div>
            <div class="bg-slate-900 p-3 rounded-2xl shadow-xl border border-slate-800">
                <div class="rounded-xl overflow-hidden bg-slate-950">
                    <img src="{{ asset('backend/images/preview_pos.png') }}" 
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1556742049-0a67c5574f73?w=800&q=80';" 
                         alt="POS Billing Interface" 
                         class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>
        </div>

        <!-- Module 2: Multi-Branch Sync -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1 bg-slate-900 p-3 rounded-2xl shadow-xl border border-slate-800">
                <div class="rounded-xl overflow-hidden bg-slate-950">
                    <img src="{{ asset('backend/images/preview_branches.png') }}" 
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=800&q=80';" 
                         alt="Multi Branch Sync" 
                         class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>
            <div class="order-1 lg:order-2 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-blue-100 text-blue-700 font-bold text-xs">
                    <i class="fas fa-network-wired"></i> মডিউল ২: মাল্টি-আউটলেট
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    সেন্ট্রালাইজড স্টক ও ইন্টার-ব্রাঞ্চ ট্রান্সফার
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    আপনার প্রধান শোরুম বা একাধিক শাখার স্টক এক জায়গা থেকেই পর্যবেক্ষণ করুন। এক ব্রাঞ্চ থেকে অন্য ব্রাঞ্চে ১-ক্লিকে স্টক ট্রান্সফার, রিসিভ এবং ব্রাঞ্চ ভিত্তিক বিক্রির লাভ-ক্ষতির আলাদা হিসাব রাখুন।
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm font-semibold text-slate-700">
                    <div class="flex items-center gap-2"><i class="fas fa-sync text-blue-500"></i> লাইভ ক্লাউড স্টক সিঙ্ক</div>
                    <div class="flex items-center gap-2"><i class="fas fa-truck text-blue-500"></i> ওয়ান-ক্লিক ব্রাঞ্চ ট্রান্সফার</div>
                    <div class="flex items-center gap-2"><i class="fas fa-user-shield text-blue-500"></i> ব্রাঞ্চ ভিত্তিক ডাটা লক</div>
                    <div class="flex items-center gap-2"><i class="fas fa-chart-pie text-blue-500"></i> সম্মিলিত কনসোলিডেটেড রিপোর্ট</div>
                </div>
            </div>
        </div>

        <!-- Module 3: Courier & Fraud Checker -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs">
                    <i class="fas fa-shipping-fast"></i> মডিউল ৩: স্মার্ট কুরিয়ার
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    কুরিয়ার API ও অটোমেটেড ফ্রড ডিটেকশন
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    পাঠাও, স্টেডফাস্ট ও রেডএক্স কুরিয়ার সরাসরি ইন্টিগ্রেটেড। কোনো কাস্টমারের ফোন নম্বর দেওয়ার সাথে সাথে সিস্টেম পূর্বের ডেলিভারি সাকসেস রেট এবং ফ্রড হিস্টোরি এনালাইসিস করে রিটার্ন ঝুঁকি কমিয়ে দেবে।
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm font-semibold text-slate-700">
                    <div class="flex items-center gap-2"><i class="fas fa-shield-alt text-emerald-500"></i> এআই ফ্রড অ্যালার্ট</div>
                    <div class="flex items-center gap-2"><i class="fas fa-paper-plane text-emerald-500"></i> ১-ক্লিকে পার্সেল বুকিং</div>
                    <div class="flex items-center gap-2"><i class="fas fa-hand-holding-usd text-emerald-500"></i> সিওডি ব্যালেন্স রিকনসিলিয়েশন</div>
                    <div class="flex items-center gap-2"><i class="fas fa-sms text-emerald-500"></i> অটোমেটেড ট্র্যাকিং SMS</div>
                </div>
            </div>
            <div class="bg-slate-900 p-3 rounded-2xl shadow-xl border border-slate-800">
                <div class="rounded-xl overflow-hidden bg-slate-950">
                    <img src="{{ asset('backend/images/preview_courier.png') }}" 
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=800&q=80';" 
                         alt="Courier Hub & Fraud Checker" 
                         class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>
        </div>

        <!-- Module 4: Cloud Accounting -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1 bg-slate-900 p-3 rounded-2xl shadow-xl border border-slate-800">
                <div class="rounded-xl overflow-hidden bg-slate-950">
                    <img src="{{ asset('backend/images/preview_accounts.png') }}" 
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=800&q=80';" 
                         alt="Accounts & Profit Loss" 
                         class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>
            <div class="order-1 lg:order-2 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-purple-100 text-purple-700 font-bold text-xs">
                    <i class="fas fa-calculator"></i> মডিউল ৪: হিসাব ও ফাইন্যান্স
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    কাস্টমার বাকির খাতা, ব্যাংক ও লাভ-ক্ষতি
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    কাস্টমারের বাকির হিসাব, সাপ্লায়ারের পাওনা, ব্যাংকের জমা-উত্তোলন, দোকানের খরচ এবং দৈনিক ও মাসিক লাভ-ক্ষতির নির্ভুল ব্যালেন্স শিট স্বয়ংক্রিয়ভাবে তৈরি হয়।
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm font-semibold text-slate-700">
                    <div class="flex items-center gap-2"><i class="fas fa-file-invoice text-purple-500"></i> কাস্টমার লেজার ও SMS তাগাদা</div>
                    <div class="flex items-center gap-2"><i class="fas fa-university text-purple-500"></i> ব্যাংক ও ক্যাশ ব্যালেন্স ট্র্যাকিং</div>
                    <div class="flex items-center gap-2"><i class="fas fa-chart-line text-purple-500"></i> রিয়েলটাইম লাভ-ক্ষতি সামারি</div>
                    <div class="flex items-center gap-2"><i class="fas fa-receipt text-purple-500"></i> ক্যাটাগরি অনুযায়ী খরচের ভাউচার</div>
                </div>
            </div>
        </div>

        <!-- Module 5: Barcode & Label -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-amber-100 text-amber-700 font-bold text-xs">
                    <i class="fas fa-barcode"></i> মডিউল ৫: বারকোড ও লেবেল
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                    বারকোড ও প্রাইস ট্যাগ স্টিকার জেনারেটর
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    যেকোনো সাইজের বারকোড স্টিকার পেপারে (৩৮x২৫মিমি, ৫০x৩০মিমি ইত্যাদি) দোকানের নাম, প্রোডাক্টের নাম, মূল্য, সাইজ এবং কালার সহ এক ক্লিকে শত শত স্টিকার প্রিন্ট করুন।
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm font-semibold text-slate-700">
                    <div class="flex items-center gap-2"><i class="fas fa-print text-amber-500"></i> সকল লেবেল প্রিন্টার সাপোর্ট</div>
                    <div class="flex items-center gap-2"><i class="fas fa-barcode text-amber-500"></i> অটো SKU কোড জেনারেশন</div>
                    <div class="flex items-center gap-2"><i class="fas fa-columns text-amber-500"></i> কাস্টম সাইজ ও কলাম লেআউট</div>
                    <div class="flex items-center gap-2"><i class="fas fa-layer-group text-amber-500"></i> বাল্ক পারচেজ স্টক স্টিকার</div>
                </div>
            </div>
            <div class="bg-slate-900 p-3 rounded-2xl shadow-xl border border-slate-800">
                <div class="rounded-xl overflow-hidden bg-slate-950">
                    <img src="{{ asset('backend/images/preview_barcode.png') }}" 
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1526738549149-8e07eca6c147?w=800&q=80';" 
                         alt="Barcode Generator" 
                         class="w-full h-auto object-cover max-h-[380px]">
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-16 bg-slate-900 text-white text-center border-t border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-4xl font-extrabold mb-4">
            নিজের দোকানে চালিয়ে দেখতে চান?
        </h2>
        <p class="text-slate-400 text-sm sm:text-base mb-8 max-w-xl mx-auto">
            কোনো ইন্সটলেশন ঝামেলা নেই। ব্রাউজার বা মোবাইল থেকেই ১৪ দিন সম্পূর্ণ ফ্রিতে ট্রায়াল দিন।
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('saas.signup') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl font-extrabold text-white bg-orange-600 hover:bg-orange-700 shadow-lg transition-all">
                {{ __('১৪ দিনের ফ্রি ট্রায়াল শুরু করুন') }}
            </a>
            <a href="{{ route('landing.pricing') }}" class="w-full sm:w-auto px-7 py-4 rounded-xl font-bold text-slate-300 border border-slate-700 hover:bg-slate-800 transition-all">
                {{ __('প্যাকেজ ও মূল্য তালিকা দেখুন') }}
            </a>
        </div>
    </div>
</section>

@endsection
