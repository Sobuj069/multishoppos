@extends('storefront.layout')

@php
    $settings = $page?->settings_json ?? [];
    $phone1 = $settings['phone_1'] ?? $storePhone;
    $phone2 = $settings['phone_2'] ?? '';
    $email = $settings['email'] ?? $storeEmail;
    $address = $settings['address'] ?? $storeAddress;
    $hours = $settings['working_hours'] ?? 'শনিবার - বৃহস্পতিবার (সকাল ৯টা - রাত ৮টা)';
    $mapEmbed = $settings['google_maps_embed'] ?? '';
    $waPhone = $settings['whatsapp_support'] ?? $storePhone;
@endphp

@section('title', ($page?->meta_title ?: 'যোগাযোগ করুন') . ' — ' . $storeName)

@section('content')
    <div class="bg-gradient-to-r from-slate-900 via-brand-900 to-indigo-950 text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-[1240px] mx-auto text-center space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-amber-300 text-xs font-bold border border-white/15">
                <span class="material-symbols-outlined text-[16px]">support_agent</span>
                <span>কাস্টমার সাপোর্ট</span>
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">{{ $settings['contact_headline'] ?? 'আমাদের সাথে যোগাযোগ করুন' }}</h1>
            <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto">{{ $settings['contact_tagline'] ?? 'যেকোনো জিজ্ঞাসা বা অর্ডারের সহায়তায় আমাদের টিম সর্বদা প্রস্তুত।' }}</p>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Contact Details Cards -->
            <div class="lg:col-span-5 space-y-6">
                
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-6">
                    <h3 class="font-extrabold text-slate-900 text-lg border-b border-slate-100 pb-3">স্টোর যোগাযোগ তথ্য</h3>

                    <!-- Hotline -->
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">call</span>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 font-semibold">সাপোর্ট হেল্পলাইন</div>
                            <div class="font-bold text-slate-900 text-sm mt-0.5">
                                <a href="tel:{{ $phone1 }}" class="hover:text-brand-600">{{ $phone1 }}</a>
                                @if(!empty($phone2))
                                    , <a href="tel:{{ $phone2 }}" class="hover:text-brand-600">{{ $phone2 }}</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">mail</span>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 font-semibold">ইমেইল ঠিকানা</div>
                            <div class="font-bold text-slate-900 text-sm mt-0.5">
                                <a href="mailto:{{ $email }}" class="hover:text-brand-600">{{ $email }}</a>
                            </div>
                        </div>
                    </div>

                    <!-- Physical Address -->
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">location_on</span>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 font-semibold">দোকান / অফিসের ঠিকানা</div>
                            <div class="font-bold text-slate-900 text-sm mt-0.5 leading-relaxed">{{ $address }}</div>
                        </div>
                    </div>

                    <!-- Working Hours -->
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">schedule</span>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 font-semibold">কার্যসময় (Working Hours)</div>
                            <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $hours }}</div>
                        </div>
                    </div>

                    <!-- WhatsApp CTA -->
                    @if(!empty($waPhone))
                        <div class="pt-2">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waPhone) }}" target="_blank" class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center justify-center gap-2 transition-colors shadow-xs">
                                <i class="fab fa-whatsapp text-base"></i>
                                <span>হোয়াটসঅ্যাপে চ্যাট করুন</span>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Google Maps (if available) -->
                @if(!empty($mapEmbed))
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs h-64">
                        <iframe src="{{ $mapEmbed }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                @endif

            </div>

            <!-- Right: Send Message Form -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="font-extrabold text-slate-900 text-lg">আমাদের একটি বার্তা পাঠান</h3>
                    <p class="text-xs text-slate-500 mt-1">যেকোনো প্রশ্ন বা ফিডব্যাকের জন্য নিচের ফর্মটি পূরণ করুন</p>
                </div>

                <form action="{{ route('store.contact.submit', $shopSlug) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">আপনার নাম *</label>
                            <input type="text" name="name" required placeholder="আপনার নাম লিখুন" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-slate-50 focus:bg-white transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">মোবাইল নম্বর *</label>
                            <input type="tel" name="phone" required placeholder="01XXXXXXXXX" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-slate-50 focus:bg-white transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">বার্তা বা মন্তব্য *</label>
                        <textarea name="message" rows="5" required placeholder="আপনার জিজ্ঞাসা বিস্তারিত লিখুন..." class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-600 bg-slate-50 focus:bg-white transition-all"></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        <span>বার্তা পাঠান (Send Message)</span>
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
