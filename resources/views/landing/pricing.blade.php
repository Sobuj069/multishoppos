@extends('landing.layout')

@section('title', 'প্যাকেজ ও মূল্য তালিকা — ' . $comName)
@section('meta_description', 'আপনার ব্যবসার সাইজ অনুযায়ী সেরা ক্লাউড পিওএস প্যাকেজ বেছে নিন। ১৪ দিনের ফ্রি ট্রায়াল সহ মাসিক ও বাৎসরিক সাশ্রয়ী মূল্য।')

@section('content')

<!-- Header Banner -->
<section class="bg-gradient-to-b from-orange-50 via-white to-slate-50 pt-12 pb-14 border-b border-slate-200 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
            Transparent Pricing
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 mt-4 mb-4 tracking-tight">
            সহজ ও সাশ্রয়ী প্যাকেজ <br class="hidden sm:inline"/>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-600 to-amber-600">
                কোনো লুকানো খরচ ছাড়া
            </span>
        </h1>
        <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
            আপনার দোকান বা আউটলেটের প্রয়োজন অনুযায়ী সেরা প্ল্যানটি বেছে নিন। ১৪ দিনের ফ্রি ট্রায়ালে সব ফিচার চালিয়ে দেখার সুযোগ।
        </p>
    </div>
</section>

<!-- Pricing Plans Grid -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @forelse($plans as $plan)
            @php
                $isPopular = ($loop->iteration == 2);
            @endphp
            <div class="bg-white rounded-2xl p-8 border {{ $isPopular ? 'border-2 border-orange-500 shadow-2xl relative' : 'border-slate-200 shadow-sm' }} flex flex-col justify-between hover:shadow-xl transition-all">
                <div>
                    @if($isPopular)
                        <div class="absolute -top-3.5 right-6 bg-orange-600 text-white font-extrabold text-[11px] px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                            Most Popular
                        </div>
                    @endif

                    <span class="text-xs font-bold uppercase tracking-wider text-orange-600 bg-orange-50 px-2.5 py-1 rounded-md">
                        {{ $plan->slug ?? 'Plan' }}
                    </span>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-3">{{ $plan->name }}</h3>
                    <p class="text-slate-500 text-xs mt-1 leading-relaxed">{{ $plan->description ?? 'ছোট ও মাঝারি ব্যবসার জন্য সম্পূর্ণ রিটেইল ফিচার' }}</p>

                    <div class="my-6 pb-6 border-b border-slate-100">
                        <div class="flex items-baseline gap-1">
                            <span class="text-4xl font-extrabold text-slate-900">৳ {{ number_format((float)($plan->price ?? 0), 0) }}</span>
                            <span class="text-slate-500 text-xs font-semibold">/ {{ $plan->billing_period ?? 'মাস' }}</span>
                        </div>
                        <div class="text-xs text-emerald-600 font-semibold mt-1">
                            ✓ ১৪ দিনের সম্পূর্ণ ফ্রি ট্রায়াল অন্তর্ভুক্ত
                        </div>
                    </div>

                    <!-- Features Checklist -->
                    <ul class="space-y-3 text-xs sm:text-sm text-slate-700 font-medium">
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-emerald-500 text-base"></i> 
                            <span><b>{{ $plan->max_branches ?? 1 }}</b> টি আউটলেট / শোরুম ব্রাঞ্চ</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-emerald-500 text-base"></i> 
                            <span><b>{{ $plan->max_users ?? 5 }}</b> জন সেলসম্যান ও ইউজার এক্সেস</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-emerald-500 text-base"></i> 
                            <span>আনলিমিটেড প্রোডাক্ট ও ইনভয়েস বিলিং</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-emerald-500 text-base"></i> 
                            <span>থার্মাল ও A4 রিসিপ্ট প্রিন্টিং</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-emerald-500 text-base"></i> 
                            <span>কাস্টমার বাকির খাতা ও অটো SMS এলার্ট</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-emerald-500 text-base"></i> 
                            <span>কুরিয়ার ও পাঠাও API ইন্টিগ্রেশন</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-check-circle text-emerald-500 text-base"></i> 
                            <span>ক্লাউড অটো ব্যাকআপ ও ফ্রি ২৪/৭ সাপোর্ট</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-8 pt-4">
                    <a href="{{ route('saas.signup', ['plan' => $plan->slug]) }}" 
                       class="w-full py-3.5 text-center rounded-xl font-bold text-sm {{ $isPopular ? 'bg-orange-600 text-white hover:bg-orange-700 shadow-md' : 'bg-slate-900 text-white hover:bg-orange-600' }} transition-colors block">
                        {{ __('১৪ দিনের ফ্রি ট্রায়াল শুরু করুন') }}
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 text-slate-500">প্যাকেজ লোড হচ্ছে...</div>
            @endforelse
        </div>

    </div>
</section>

<!-- Frequently Asked Questions (FAQ) Section -->
<section class="py-16 bg-white border-t border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
                FAQ
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3 mb-3">
                সাধারণ জিজ্ঞাসা ও উত্তর
            </h2>
            <p class="text-slate-600 text-sm">সফটওয়্যার ও সাবস্ক্রিপশন সংক্রান্ত সাধারণ প্রশ্নাবলী</p>
        </div>

        <div class="space-y-4">
            
            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50">
                <h4 class="font-bold text-slate-900 text-base flex items-center justify-between cursor-pointer">
                    <span>১. ১৪ দিনের ফ্রি ট্রায়াল কিভাবে কাজ করে?</span>
                    <i class="fas fa-chevron-down text-xs text-orange-600"></i>
                </h4>
                <p class="text-slate-600 text-sm mt-3 leading-relaxed">
                    সাইন আপ করার সাথে সাথেই আপনার জন্য সম্পূর্ণ সফটওয়্যারটি ১৪ দিনের জন্য আনলক হয়ে যাবে। কোনো ক্রেডিট কার্ড বা অগ্রিম পেমেন্টের প্রয়োজন নেই। ট্রায়াল শেষে আপনি পছন্দমতো যেকোনো প্যাকেজে আপগ্রেড করতে পারবেন।
                </p>
            </div>

            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50">
                <h4 class="font-bold text-slate-900 text-base flex items-center justify-between cursor-pointer">
                    <span>২. আমার পুরানো দোকানের ডাটা বা এক্সেল ফাইল কি সফটওয়্যারে ইম্পোর্ট করা যাবে?</span>
                    <i class="fas fa-chevron-down text-xs text-orange-600"></i>
                </h4>
                <p class="text-slate-600 text-sm mt-3 leading-relaxed">
                    হ্যাঁ! আমাদের এআই এক্সেল ইম্পোর্টার দিয়ে আপনি এক ক্লিকে হাজার হাজার প্রোডাক্টের নাম, বারকোড, দাম ও স্টক সরাসরি সিস্টেমে আপলোড করতে পারবেন। আমাদের টেকনিক্যাল টিমও আপনাকে এতে সাহায্য করবে।
                </p>
            </div>

            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50">
                <h4 class="font-bold text-slate-900 text-base flex items-center justify-between cursor-pointer">
                    <span>৩. সফটওয়্যারটি কি মোবাইল বা ট্যাবলেট থেকে চালানো যাবে?</span>
                    <i class="fas fa-chevron-down text-xs text-orange-600"></i>
                </h4>
                <p class="text-slate-600 text-sm mt-3 leading-relaxed">
                    হ্যাঁ! সফটওয়্যারটি ক্লাউড-বেজড এবং ফুল রেসপনসিভ। কম্পিউটার, ল্যাপটপ, ট্যাবলেট বা যেকোনো স্মার্টফোনের ব্রাউজার থেকে নিরবচ্ছিন্নভাবে সেলস এবং রিপোর্ট দেখতে পারবেন।
                </p>
            </div>

            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50">
                <h4 class="font-bold text-slate-900 text-base flex items-center justify-between cursor-pointer">
                    <span>৪. পেমেন্ট মেথড হিসেবে কি কি গ্রহণ করা হয়?</span>
                    <i class="fas fa-chevron-down text-xs text-orange-600"></i>
                </h4>
                <p class="text-slate-600 text-sm mt-3 leading-relaxed">
                    বিকাশ (bKash), নগদ (Nagad), রকেট (Rocket), ডেবিট/ক্রেডিট কার্ড এবং যেকোনো ব্যাংক ট্রান্সফারের মাধ্যমে সাবস্ক্রিপশন ফি পরিশোধ করা যায়।
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-16 bg-slate-900 text-white text-center border-t border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-4xl font-extrabold mb-4">
            আপনার দোকানকে ডিজিটালাইজ করতে আজই শুরু করুন
        </h2>
        <p class="text-slate-400 text-sm sm:text-base mb-8 max-w-xl mx-auto">
            কোনো ঝুঁকি নেই, কোনো চুক্তি নেই। যেকোনো সময় আপনার প্ল্যান পরিবর্তন বা বাতিল করতে পারবেন।
        </p>
        <a href="{{ route('saas.signup') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-extrabold text-white bg-orange-600 hover:bg-orange-700 shadow-lg transition-all">
            <i class="fas fa-rocket"></i>
            <span>{{ __('১৪ দিনের ফ্রি ট্রায়াল শুরু করুন') }}</span>
        </a>
    </div>
</section>

@endsection
