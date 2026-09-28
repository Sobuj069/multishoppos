@extends('landing.layout')

@section('title', 'Contact Us & Book Demo — ' . ($comName ?? 'SM Cloud POS'))
@section('meta_description', 'Get in touch with our cloud POS specialist team, book a 1-on-1 walkthrough demo, or visit our office in Dhaka, Bangladesh.')

@section('content')
    <!-- Page Header Hero -->
    <section class="relative w-full bg-gradient-to-b from-surface-canvas via-surface to-surface-container-low overflow-hidden pt-8 pb-12 sm:pt-12 sm:pb-16 border-b border-border-subtle/80">
        <div class="absolute top-0 right-1/4 w-72 h-72 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-primary-fixed/80 border border-primary/20 text-primary text-xs sm:text-sm font-bold uppercase mb-4 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">support_agent</span>
                <span>24/7 CUSTOMER SUPPORT &amp; CONSULTATION</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight font-headline leading-tight">
                Get in Touch with Our <span class="bg-gradient-to-r from-primary via-indigo-electric to-secondary-container bg-clip-text text-transparent">POS Specialists</span>
            </h1>
            <p class="text-sm sm:text-base md:text-lg text-on-surface-variant max-w-2xl mx-auto mt-3 leading-relaxed">
                আপনার ব্যবসার ধরণ ও বাজেটের সেরা সমাধান পেতে সরাসরি আমাদের সাথে যোগাযোগ করুন বা একটি লাইভ ডেমো বুক করুন।
            </p>
        </div>
    </section>

    <!-- ================= CONTACT CHANNELS & FORM SECTION ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-20 bg-surface" id="contact-us">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-8 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-3">
                    <span class="material-symbols-outlined text-emerald-600 text-[24px]">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Contact Info & Direct Channels (5 cols) -->
                <div class="lg:col-span-5 space-y-6">
                    
                    <div class="p-6 rounded-2xl bg-surface-card border border-border-subtle shadow-md space-y-5">
                        <h3 class="text-lg font-bold text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">contacts</span>
                            <span>Direct Contact Channels</span>
                        </h3>

                        <div class="space-y-4 text-xs sm:text-sm">
                            <div class="flex items-start gap-3.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle/60">
                                <div class="w-10 h-10 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">call</span>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-500 font-semibold uppercase">Helpline Phone</p>
                                    <p class="font-bold text-on-surface mt-0.5">{{ $comPhone }}</p>
                                    <a href="tel:{{ $primaryPhone }}" class="text-primary font-bold hover:underline text-[11px] mt-1 inline-block">Direct Call Now →</a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle/60">
                                <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">chat</span>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-500 font-semibold uppercase">WhatsApp 24/7</p>
                                    <p class="font-bold text-on-surface mt-0.5">{{ $primaryPhone }}</p>
                                    <a href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20a%20consultation" target="_blank" class="text-emerald-600 font-bold hover:underline text-[11px] mt-1 inline-block">Start WhatsApp Chat →</a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle/60">
                                <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-500 font-semibold uppercase">Email Support</p>
                                    <p class="font-bold text-on-surface mt-0.5">{{ $comEmail }}</p>
                                    <a href="mailto:{{ $comEmail }}" class="text-indigo-600 font-bold hover:underline text-[11px] mt-1 inline-block">Send Email Inquiry →</a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3.5 p-3 rounded-xl bg-surface-container-low border border-border-subtle/60">
                                <div class="w-10 h-10 rounded-lg bg-amber-100 text-secondary-container flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">location_on</span>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-500 font-semibold uppercase">Office Address</p>
                                    <p class="font-bold text-on-surface mt-0.5">{{ $comAddress }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Open: Saturday - Thursday (9:00 AM - 9:00 PM)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 1-Click Instant Demo Credentials Card -->
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white shadow-xl border border-indigo-900/60 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs uppercase font-bold tracking-wider text-indigo-300">1-Click Live Demo Sandbox</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[10px] font-bold">Ready</span>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            কোনো রেজিস্ট্রেশনের প্রয়োজন নেই, সরাসরি লাইভ স্যান্ডবক্স টেস্ট করুন।
                        </p>
                        <div class="space-y-1.5 font-mono text-xs">
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white/10 border border-white/10">
                                <span class="text-slate-400 font-sans">Email:</span>
                                <span class="font-bold text-white select-all">admin@smcloudit.top</span>
                            </div>
                            <div class="flex items-center justify-between p-2 rounded-lg bg-white/10 border border-white/10">
                                <span class="text-slate-400 font-sans">Pass:</span>
                                <span class="font-bold text-white select-all">12345678</span>
                            </div>
                        </div>
                        <a href="{{ route('login') }}" class="w-full py-2.5 px-4 rounded-xl bg-primary text-white text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-primary-container transition-all">
                            <span>Open Demo Login</span>
                            <span class="material-symbols-outlined text-[16px]">login</span>
                        </a>
                    </div>

                </div>

                <!-- Right: Consultation / Message Submission Form (7 cols) -->
                <div class="lg:col-span-7 p-6 sm:p-8 rounded-2xl sm:rounded-3xl bg-surface-card border border-border-subtle shadow-xl">
                    <h3 class="text-xl sm:text-2xl font-bold text-on-surface mb-2 font-headline">
                        Send Us a Message or Schedule a Demo
                    </h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mb-6">
                        Fill in your details below and our team will get in touch within 30 minutes.
                    </p>

                    <form action="{{ route('landing.contact.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-bold text-on-surface block mb-1.5">Your Full Name *</label>
                                <input type="text" name="name" required placeholder="e.g. Tanvir Ahmed" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface focus:ring-2 focus:ring-primary focus:outline-none"/>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-on-surface block mb-1.5">Mobile / WhatsApp Number *</label>
                                <input type="tel" name="phone" required placeholder="017XXXXXXXX" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface focus:ring-2 focus:ring-primary focus:outline-none"/>
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-on-surface block mb-1.5">Shop / Business Name (Optional)</label>
                            <input type="text" name="shop_name" placeholder="e.g. Al-Madina Superstore, Dhaka" class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface focus:ring-2 focus:ring-primary focus:outline-none"/>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-on-surface block mb-1.5">Your Requirement / Message</label>
                            <textarea name="message" rows="4" placeholder="Tell us about your business type, number of outlets, or hardware requirements..." class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low border border-border-subtle text-xs sm:text-sm text-on-surface focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-primary via-indigo-electric to-secondary-container text-white font-bold text-sm shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                                <span>Send Consultation Request</span>
                                <span class="material-symbols-outlined text-[18px]">send</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= FREQUENTLY ASKED QUESTIONS (FAQ) ================= -->
    <section class="w-full py-12 sm:py-16 bg-surface-canvas border-t border-border-subtle/80">
        <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-xs font-bold uppercase text-primary tracking-wider">FREQUENTLY ASKED QUESTIONS</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-on-surface mt-1 font-headline">সাধারণ প্রশ্নোত্তর (FAQ)</h2>
            </div>

            <div class="space-y-4 text-xs sm:text-sm">
                <details class="p-4 rounded-xl bg-surface-card border border-border-subtle group cursor-pointer" open>
                    <summary class="font-bold text-on-surface flex items-center justify-between list-none">
                        <span>১. {{ $comName }} সফটওয়্যার ব্যবহার করতে কি কোনো ইনস্টলেশন বা স্পেশাল পিসি প্রয়োজন?</span>
                        <span class="material-symbols-outlined text-[18px] text-slate-400 group-open:rotate-180 transition-transform">expand_more</span>
                    </summary>
                    <p class="text-slate-600 mt-2.5 leading-relaxed">
                        না, কোনো জটিল ইনস্টলেশনের প্রয়োজন নেই। এটি ক্লাউড বেসড হওয়ায় যেকোনো কম্পিউটার, ল্যাপটপ, ট্যাবলেট বা স্মার্টফোনের ব্রাউজার দিয়ে নিমেষেই চালানো যায়।
                    </p>
                </details>

                <details class="p-4 rounded-xl bg-surface-card border border-border-subtle group cursor-pointer">
                    <summary class="font-bold text-on-surface flex items-center justify-between list-none">
                        <span>২. ইন্টারনেট ডিসকানেক্ট হলে কি সেলস বিল করা বন্ধ হয়ে যাবে?</span>
                        <span class="material-symbols-outlined text-[18px] text-slate-400 group-open:rotate-180 transition-transform">expand_more</span>
                    </summary>
                    <p class="text-slate-600 mt-2.5 leading-relaxed">
                        একদমই না! আমাদের সিস্টেমে অফলাইন ক্যাশিয়ার ক্যাশিং ইঞ্জিন রয়েছে, যার ফলে ইন্টারনেট চলে গেলেও কাউন্টারে বারকোড স্ক্যান ও স্লিপ প্রিন্ট চলতে থাকবে। ইন্টারনেট ফিরে আসলে ডাটা স্বয়ংক্রিয়ভাবে ক্লাউডে সিঙ্ক হবে।
                    </p>
                </details>

                <details class="p-4 rounded-xl bg-surface-card border border-border-subtle group cursor-pointer">
                    <summary class="font-bold text-on-surface flex items-center justify-between list-none">
                        <span>৩. কুরিয়ার অটোমেশন ও ক্যাশ অন ডেলিভারি (COD) কীভাবে কাজ করে?</span>
                        <span class="material-symbols-outlined text-[18px] text-slate-400 group-open:rotate-180 transition-transform">expand_more</span>
                    </summary>
                    <p class="text-slate-600 mt-2.5 leading-relaxed">
                        Steadfast ও Pathao কুরিয়ার এপিআই সরাসরি যুক্ত থাকায় ইনভয়েস থেকে ১-ক্লিকেই কনসাইনমেন্ট বুক হয় এবং ট্র্যাকিং আইডি ও শিপিং বারকোড প্রিন্ট হয়ে যায়।
                    </p>
                </details>
            </div>
        </div>
    </section>

    <!-- ================= FINAL HIGH-CONVERSION CTA BANNER ================= -->
    <section class="w-full py-12 sm:py-16 lg:py-24 bg-gradient-to-r from-primary via-indigo-electric to-primary-container text-on-primary">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 sm:space-y-6">
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight font-headline">
                Ready to Upgrade Your Retail Business?
            </h2>
            <p class="text-sm sm:text-base md:text-lg max-w-2xl mx-auto opacity-90 leading-relaxed px-2">
                Join 150+ thriving retail merchants and multi-branch chains scaling with {{ $comName }}. Start free today — no credit card needed.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 pt-2 sm:pt-4">
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface-card text-primary font-bold text-sm sm:text-base hover:bg-surface transition-colors shadow-lg hover:shadow-2xl" href="{{ route('saas.signup') }}">
                    Start 14-Day Free Trial
                </a>
                <a class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-secondary-container text-on-secondary font-bold text-sm sm:text-base hover:opacity-90 transition-opacity shadow-lg flex items-center justify-center gap-2" href="https://wa.me/{{ $cleanPhone }}?text=Hi%20{{ urlencode($comName) }},%20I%20want%20to%20know%20more%20about%20your%20POS%20software" target="_blank">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
@endsection
