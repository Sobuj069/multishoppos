@extends('landing.layout')

@section('title', 'যোগাযোগ ও সাপোর্ট — ' . $comName)
@section('meta_description', 'আমাদের পিওএস এক্সপার্ট টিমের সাথে সরাসরি কথা বলুন বা ফ্রি ডেমোর জন্য যোগাযোগ করুন। হটলাইন: ' . $primaryPhone)

@section('content')

<!-- Header Banner -->
<section class="bg-gradient-to-b from-orange-50 via-white to-slate-50 pt-12 pb-14 border-b border-slate-200 text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
            24/7 Support & Consultation
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 mt-4 mb-4 tracking-tight">
            আমাদের সাথে সরাসরি <br class="hidden sm:inline"/>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-orange-600 to-amber-600">
                যোগাযোগ করুন
            </span>
        </h1>
        <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
            সফটওয়্যার ডেমো, হার্ডওয়্যার অর্ডার বা যেকোনো টেকনিক্যাল সাপোর্টের জন্য আমাদের বিশেষজ্ঞ টিম সার্বক্ষণিক প্রস্তুত।
        </p>
    </div>
</section>

<!-- Contact Cards & Form Section -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Feedback Alert -->
        @if(session('success'))
            <div class="max-w-4xl mx-auto mb-8 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
                <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left 4 Contact Quick Cards -->
            <div class="space-y-4">
                
                <!-- WhatsApp Card -->
                <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode('Hello, I am interested in ' . $comName . ' POS & Hardware. Please assist me.') }}" 
                   target="_blank" 
                   class="block p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:border-emerald-400 hover:shadow-lg transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Instant Chat</div>
                            <h4 class="text-lg font-bold text-slate-900">হোয়াটসঅ্যাপ চ্যাট</h4>
                            <p class="text-xs text-emerald-600 font-semibold mt-0.5">সবচেয়ে দ্রুত রেসপন্স পান →</p>
                        </div>
                    </div>
                </a>

                <!-- Phone Call Card -->
                <a href="tel:{{ $primaryPhone }}" 
                   class="block p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:border-blue-400 hover:shadow-lg transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Direct Hotline</div>
                            <h4 class="text-lg font-bold text-slate-900">{{ $primaryPhone }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">শনি - বৃহস্পতি (সকাল ৯টা - রাত ১০টা)</p>
                        </div>
                    </div>
                </a>

                <!-- Email Card -->
                <a href="mailto:{{ $comEmail }}" 
                   class="block p-6 rounded-2xl bg-white border border-slate-200 shadow-sm hover:border-purple-400 hover:shadow-lg transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Official Email</div>
                            <h4 class="text-sm sm:text-base font-bold text-slate-900 break-all">{{ $comEmail }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">অফিসিয়াল যোগাযোগ ও প্রপোজাল</p>
                        </div>
                    </div>
                </a>

                <!-- Office Address Card -->
                <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-2xl">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Head Office</div>
                            <h4 class="text-base font-bold text-slate-900">{{ $comName }}</h4>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $comAddress }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Consultation Form -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-8 sm:p-10 border border-slate-200 shadow-sm">
                <div class="mb-6">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-orange-600 bg-orange-50 px-2.5 py-1 rounded">
                        Request a Consultation
                    </span>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-2">ফ্রি ডেমো ও কনসালটেশনের জন্য লিখুন</h3>
                    <p class="text-slate-600 text-sm mt-1">নিচের ফর্মটি পূরণ করুন, আমাদের বিশেষজ্ঞ প্রতিনিধি দ্রুত আপনার সাথে যোগাযোগ করবেন।</p>
                </div>

                <form action="{{ route('landing.contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">আপনার নাম <span class="text-red-500">*</span></label>
                            <input type="text" name="name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:border-orange-500 text-sm font-medium" placeholder="যেমন: মো: রফিকুল ইসলাম" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">মোবাইল নম্বর <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:border-orange-500 text-sm font-medium" placeholder="যেমন: 017XXXXXXXX" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">দোকান / ব্যবসার নাম</label>
                        <input type="text" name="shop_name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:border-orange-500 text-sm font-medium" placeholder="যেমন: নিউ ফ্যাশন গ্যালারি">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">আপনার বার্তা বা প্রয়োজনীয়তা</label>
                        <textarea name="message" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:border-orange-500 text-sm font-medium" placeholder="আপনার কী ধরণের সফটওয়্যার ফিচার বা হার্ডওয়্যার প্রয়োজন তা সংক্ষেপে লিখুন..."></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl font-bold text-white bg-orange-600 hover:bg-orange-700 shadow-md transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane text-sm"></i>
                        <span>বার্তা পাঠান</span>
                    </button>
                </form>
            </div>

        </div>

    </div>
</section>

@endsection
