@extends('backend.layouts.master')
@section('section-title', __('Storefront CMS'))
@section('page-title', __('Customize: ') . ($page->title ?? 'Page'))

@push('css')
<style>
.editor-card {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
}
.editor-nav-pills .nav-link {
    border-radius: 12px;
    padding: 10px 18px;
    font-weight: 700;
    font-size: 13px;
    color: #475569;
    border: 1px solid transparent;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}
.editor-nav-pills .nav-link.active {
    background: #4f46e5;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}
.editor-nav-pills .nav-link:hover:not(.active) {
    background: #f1f5f9;
    color: #0f172a;
}
.form-section-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 8px;
    border-bottom: 2px solid #f1f5f9;
}
.google-preview-box {
    background: #ffffff;
    border: 1px solid #dfe1e5;
    border-radius: 12px;
    padding: 16px;
    font-family: Arial, sans-serif;
    max-width: 600px;
}
.google-preview-title {
    color: #1a0dab;
    font-size: 18px;
    line-height: 1.3;
    cursor: pointer;
    text-decoration: underline;
}
.google-preview-url {
    color: #202124;
    font-size: 12px;
    margin-top: 2px;
}
.google-preview-desc {
    color: #4d5156;
    font-size: 13px;
    line-height: 1.4;
    margin-top: 4px;
}
</style>
@endpush

@section('content')
<div class="container-fluid px-3 px-md-4 py-3">

    <!-- Top Action Bar -->
    <div class="d-flex align-items-center justify-content-between flex-wrap mb-4 pb-2 border-bottom" style="gap: 15px;">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('content.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" title="{{ __('Back to Content Hub') }}">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h3 class="font-weight-bold text-dark mb-0" style="font-size: 1.35rem;">
                        {{ $page->title }}
                    </h3>
                    <span class="badge badge-primary px-2.5 py-1" style="border-radius: 8px; font-size: 11px;">
                        {{ $pageKey }}
                    </span>
                    @if($page->is_active)
                        <span class="badge badge-success px-2.5 py-1" style="border-radius: 8px; font-size: 11px;">
                            <i class="fas fa-check-circle mr-1"></i> {{ __('Live') }}
                        </span>
                    @else
                        <span class="badge badge-danger px-2.5 py-1" style="border-radius: 8px; font-size: 11px;">
                            <i class="fas fa-ban mr-1"></i> {{ __('Disabled') }}
                        </span>
                    @endif
                </div>
                <div class="text-muted" style="font-size: 0.8rem; margin-top: 2px;">
                    <i class="fas fa-link mr-1"></i> /store/{{ $shopSlug }}{{ $definitions[$pageKey]['slug'] === '/' ? '' : $definitions[$pageKey]['slug'] }}
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            @php
                $previewUrls = [
                    'landing' => route('store.home', $shopSlug),
                    'category' => route('store.categories', $shopSlug),
                    'subcategory' => route('store.category.products', [$shopSlug, 'all']),
                    'product_detail' => route('store.home', $shopSlug),
                    'cart' => route('store.cart', $shopSlug),
                    'checkout' => route('store.checkout', $shopSlug),
                    'order_confirmation' => route('store.order.confirmation', [$shopSlug, 'ORD-DEMO']),
                    'contact' => route('store.contact', $shopSlug),
                    'privacy_policy' => route('store.privacy', $shopSlug),
                    'terms' => route('store.terms', $shopSlug),
                    'sitemap' => route('store.sitemap', $shopSlug),
                    'about' => route('store.about', $shopSlug),
                ];
                $previewUrl = $previewUrls[$pageKey] ?? route('store.home', $shopSlug);
            @endphp
            <a href="{{ $previewUrl }}" target="_blank" class="btn btn-outline-primary font-weight-bold d-inline-flex align-items-center gap-1.5 px-3 py-2" style="border-radius: 10px;">
                <i class="fas fa-external-link-alt"></i>
                <span>{{ __('Live View') }}</span>
            </a>

            <form action="{{ route('content.reset', $pageKey) }}" method="POST" onsubmit="return confirm('ডিফল্ট তথ্যে ফিরিয়ে আনতে চান? আপনার বর্তমান পরিবর্তন মুছে যাবে।');" class="m-0 p-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2 font-weight-bold" style="border-radius: 10px;" title="{{ __('Reset to original default settings') }}">
                    <i class="fas fa-undo mr-1"></i> {{ __('Reset Defaults') }}
                </button>
            </form>
        </div>
    </div>

    <!-- Main Customization Form -->
    <form action="{{ route('content.update', $pageKey) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Tabs Navigation Strip -->
        <ul class="nav nav-pills editor-nav-pills mb-4 flex-wrap" id="pageEditorTabs" role="tablist" style="gap: 8px;">
            <li class="nav-item">
                <a class="nav-link active" id="tab-general" data-toggle="pill" href="#pane-general" role="tab">
                    <i class="fas fa-info-circle"></i> {{ __('১. সাধারণ তথ্য ও টাইটেল') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-settings" data-toggle="pill" href="#pane-settings" role="tab">
                    <i class="fas fa-cogs"></i> {{ __('২. পেজ স্পেসিফিক ডাইনামিক সেটিংস') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-content" data-toggle="pill" href="#pane-content" role="tab">
                    <i class="fas fa-align-left"></i> {{ __('৩. বিস্তারিত কনটেন্ট ও বডি') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-seo" data-toggle="pill" href="#pane-seo" role="tab">
                    <i class="fas fa-search"></i> {{ __('৪. এসইও ও সার্চ মেটা') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="tab-media" data-toggle="pill" href="#pane-media" role="tab">
                    <i class="fas fa-image"></i> {{ __('৫. ব্যানার ও মিডিয়া') }}
                </a>
            </li>
        </ul>

        <!-- Tab Panes -->
        <div class="tab-content mb-4" id="pageEditorContent">

            <!-- TAB 1: GENERAL INFO -->
            <div class="tab-pane fade show active" id="pane-general" role="tabpanel">
                <div class="editor-card p-4">
                    <div class="form-section-title">
                        <i class="fas fa-pencil-alt text-primary"></i> {{ __('পেজের মূল পরিচিতি ও হেডিং') }}
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-8 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('পেজের প্রধান শিরোনাম (Page Title)') }} <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-lg font-weight-bold" value="{{ old('title', $page->title) }}" required>
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('টপ ব্যাজ টেক্সট (Top Badge Tag)') }}</label>
                            <input type="text" name="badge" class="form-control form-control-lg" value="{{ old('badge', $page->badge) }}" placeholder="e.g. Featured, Official, Legal">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('সাব-টাইটেল / সংক্ষিপ্ত বর্ণনা (Subtitle / Tagline)') }}</label>
                            <textarea name="subtitle" rows="3" class="form-control" placeholder="এই পেজটির মূল উদ্দেশ্য বা সংক্ষিপ্ত পরিচিতি...">{{ old('subtitle', $page->subtitle) }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded-lg border bg-light d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="font-weight-bold text-dark">{{ __('পেজ স্ট্যাটাস (Active / Live)') }}</div>
                                    <div class="text-muted" style="font-size: 12px;">{{ __('অন থাকলে ওয়েবসাইটে এই পেজটি সরাসরি অ্যাক্সেসযোগ্য থাকবে।') }}</div>
                                </div>
                                <div class="custom-control custom-switch custom-switch-lg">
                                    <input type="checkbox" class="custom-control-input" id="pageActiveSwitch" name="is_active" value="1" {{ $page->is_active ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="pageActiveSwitch"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PAGE-SPECIFIC DYNAMIC SETTINGS -->
            <div class="tab-pane fade" id="pane-settings" role="tabpanel">
                <div class="editor-card p-4">
                    <div class="form-section-title">
                        <i class="fas fa-sliders-h text-primary"></i> {{ __('পেজের বিশেষ ডাইনামিক কন্ট্রোল ও কনফিগারেশন') }}
                    </div>

                    @php
                        $settings = $page->settings_json ?: ($definitions[$pageKey]['settings_json'] ?? []);
                    @endphp

                    {{-- Dynamic Settings according to Page Key --}}
                    @if($pageKey === 'landing')
                        <div class="row g-3">
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">{{ __('হিরো সেকশনের মূল হেডলাইন (Hero Headline)') }}</label>
                                <input type="text" name="settings[hero_title]" class="form-control" value="{{ $settings['hero_title'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">{{ __('হিরো সেকশনের সাব-হেডলাইন (Hero Subtitle)') }}</label>
                                <textarea name="settings[hero_subtitle]" rows="2" class="form-control">{{ $settings['hero_subtitle'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('প্রাইমারি বাটন টেক্সট') }}</label>
                                <input type="text" name="settings[hero_cta_text]" class="form-control" value="{{ $settings['hero_cta_text'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('প্রাইমারি বাটন লিংক (URL)') }}</label>
                                <input type="text" name="settings[hero_cta_url]" class="form-control" value="{{ $settings['hero_cta_url'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('সেকেন্ডারি বাটন টেক্সট') }}</label>
                                <input type="text" name="settings[secondary_cta_text]" class="form-control" value="{{ $settings['secondary_cta_text'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('সেকেন্ডারি বাটন লিংক (URL)') }}</label>
                                <input type="text" name="settings[secondary_cta_url]" class="form-control" value="{{ $settings['secondary_cta_url'] ?? '' }}">
                            </div>
                            
                            <div class="col-12">
                                <label class="font-weight-bold mb-2">{{ __('স্টোরফ্রন্ট সেকশন ডিসপ্লে টগলস:') }}</label>
                                <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded-lg">
                                    <div class="custom-control custom-checkbox mr-4">
                                        <input type="checkbox" class="custom-control-input" id="sec_feat" name="settings[show_featured_products]" value="1" {{ !empty($settings['show_featured_products']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="sec_feat">{{ __('ফিচার্ড / সকল প্রোডাক্ট গ্রিড') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mr-4">
                                        <input type="checkbox" class="custom-control-input" id="sec_cat" name="settings[show_categories]" value="1" {{ !empty($settings['show_categories']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="sec_cat">{{ __('টপ ক্যাটাগরি কালেকশন') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mr-4">
                                        <input type="checkbox" class="custom-control-input" id="sec_trust" name="settings[show_trust_badges]" value="1" {{ !empty($settings['show_trust_badges']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="sec_trust">{{ __('ক্যাশ অন ডেলিভারি ও দ্রুত শিপিং সুবিধা') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="sec_hot" name="settings[show_hot_deals]" value="1" {{ !empty($settings['show_hot_deals']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="sec_hot">{{ __('হট ডিল ও ডিসকাউন্ট অফার') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif($pageKey === 'category')
                        <div class="row g-3">
                            <div class="col-12 col-md-8 mb-3">
                                <label class="font-weight-bold">{{ __('ক্যাটাগরি পেজের ব্যানার হেডলাইন') }}</label>
                                <input type="text" name="settings[banner_headline]" class="form-control" value="{{ $settings['banner_headline'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="font-weight-bold">{{ __('লেআউট স্টাইল') }}</label>
                                <select name="settings[layout_style]" class="form-control">
                                    <option value="grid_modern" {{ ($settings['layout_style'] ?? '') === 'grid_modern' ? 'selected' : '' }}>Modern Card Grid</option>
                                    <option value="compact" {{ ($settings['layout_style'] ?? '') === 'compact' ? 'selected' : '' }}>Compact Tiles</option>
                                    <option value="list" {{ ($settings['layout_style'] ?? '') === 'list' ? 'selected' : '' }}>Detailed List</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">{{ __('ব্যানার ট্যাগলাইন / ক্যাপশন') }}</label>
                                <input type="text" name="settings[banner_tagline]" class="form-control" value="{{ $settings['banner_tagline'] ?? '' }}">
                            </div>
                        </div>

                    @elseif($pageKey === 'product_detail')
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('ওয়ারেন্টি ব্যাজ টেক্সট') }}</label>
                                <input type="text" name="settings[warranty_text]" class="form-control" value="{{ $settings['warranty_text'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('ডেলিভারি নোট টেক্সট') }}</label>
                                <input type="text" name="settings[delivery_note]" class="form-control" value="{{ $settings['delivery_note'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('হোয়াটসঅ্যাপ অর্ডার নাম্বার') }}</label>
                                <input type="text" name="settings[whatsapp_number]" class="form-control" value="{{ $settings['whatsapp_number'] ?? '' }}" placeholder="88017xxxxxxxx">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('হোয়াটসঅ্যাপ মেসেজ প্রাক-প্রস্তুতি টেক্সট') }}</label>
                                <input type="text" name="settings[whatsapp_message]" class="form-control" value="{{ $settings['whatsapp_message'] ?? '' }}">
                            </div>
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded-lg">
                                    <div class="custom-control custom-checkbox mr-4">
                                        <input type="checkbox" class="custom-control-input" id="show_cod" name="settings[show_cod_form]" value="1" {{ !empty($settings['show_cod_form']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="show_cod">{{ __('১-ক্লিক ক্যাশ অন ডেলিভারি ফর্ম চালু রাখুন') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mr-4">
                                        <input type="checkbox" class="custom-control-input" id="show_wa" name="settings[show_whatsapp_order]" value="1" {{ !empty($settings['show_whatsapp_order']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="show_wa">{{ __('হোয়াটসঅ্যাপ অর্ডার বাটন প্রদর্শন করুন') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="show_rel" name="settings[show_related_products]" value="1" {{ !empty($settings['show_related_products']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="show_rel">{{ __('সম্পর্কিত পণ্য (Related Products) দেখান') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif($pageKey === 'cart')
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('ফ্রি ডেলিভারি নূন্যতম টাকার পরিমাণ (Threshold)') }}</label>
                                <input type="number" name="settings[free_delivery_threshold]" class="form-control" value="{{ $settings['free_delivery_threshold'] ?? 5000 }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('ফ্রি ডেলিভারি নোটিস টেক্সট') }}</label>
                                <input type="text" name="settings[free_delivery_text]" class="form-control" value="{{ $settings['free_delivery_text'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('কার্ট খালি থাকার শিরোনাম') }}</label>
                                <input type="text" name="settings[empty_cart_title]" class="form-control" value="{{ $settings['empty_cart_title'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('কার্ট খালি থাকলে বাটন লিংক') }}</label>
                                <input type="text" name="settings[empty_cart_button_url]" class="form-control" value="{{ $settings['empty_cart_button_url'] ?? '/hardware' }}">
                            </div>
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded-lg">
                                    <div class="custom-control custom-checkbox mr-4">
                                        <input type="checkbox" class="custom-control-input" id="show_coupon" name="settings[show_coupon_box]" value="1" {{ !empty($settings['show_coupon_box']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="show_coupon">{{ __('কুপন ডিসকাউন্ট বক্স প্রদর্শন করুন') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="allow_notes" name="settings[allow_order_notes]" value="1" {{ !empty($settings['allow_order_notes']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="allow_notes">{{ __('গ্রাহকের নোট দেওয়ার অপশন চালু রাখুন') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif($pageKey === 'checkout')
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('ঢাকা সিটির ভিতরে ডেলিভারি চার্জ (৳)') }}</label>
                                <input type="number" name="settings[inside_dhaka_delivery_fee]" class="form-control" value="{{ $settings['inside_dhaka_delivery_fee'] ?? 60 }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('ঢাকার বাইরে ডেলিভারি চার্জ (৳)') }}</label>
                                <input type="number" name="settings[outside_dhaka_delivery_fee]" class="form-control" value="{{ $settings['outside_dhaka_delivery_fee'] ?? 120 }}">
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="font-weight-bold">{{ __('ট্রাস্ট ব্যাজ ১') }}</label>
                                <input type="text" name="settings[trust_badge_1]" class="form-control" value="{{ $settings['trust_badge_1'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="font-weight-bold">{{ __('ট্রাস্ট ব্যাজ ২') }}</label>
                                <input type="text" name="settings[trust_badge_2]" class="form-control" value="{{ $settings['trust_badge_2'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label class="font-weight-bold">{{ __('ট্রাস্ট ব্যাজ ৩') }}</label>
                                <input type="text" name="settings[trust_badge_3]" class="form-control" value="{{ $settings['trust_badge_3'] ?? '' }}">
                            </div>
                            <div class="col-12">
                                <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded-lg">
                                    <div class="custom-control custom-checkbox mr-4">
                                        <input type="checkbox" class="custom-control-input" id="enable_cod" name="settings[enable_cash_on_delivery]" value="1" {{ !empty($settings['enable_cash_on_delivery']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="enable_cod">{{ __('ক্যাশ অন ডেলিভারি (COD) পেমেন্ট চালু রাখুন') }}</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="enable_bkash" name="settings[enable_bkash_nagad]" value="1" {{ !empty($settings['enable_bkash_nagad']) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="enable_bkash">{{ __('বিকাশ / নগদ মোবাইল পেমেন্ট নির্দেশিকা দেখান') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif($pageKey === 'order_confirmation')
                        <div class="row g-3">
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">{{ __('অর্ডার সাফল্যের শুভেচ্ছা হেডলাইন') }}</label>
                                <input type="text" name="settings[thank_you_title]" class="form-control" value="{{ $settings['thank_you_title'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">{{ __('পরবর্তী পদক্ষেপের বার্তা') }}</label>
                                <textarea name="settings[thank_you_subtitle]" rows="2" class="form-control">{{ $settings['thank_you_subtitle'] ?? '' }}</textarea>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('সাপোর্ট হেল্পলাইন নাম্বার') }}</label>
                                <input type="text" name="settings[support_phone]" class="form-control" value="{{ $settings['support_phone'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('সাপোর্ট হোয়াটসঅ্যাপ নাম্বার') }}</label>
                                <input type="text" name="settings[support_whatsapp]" class="form-control" value="{{ $settings['support_whatsapp'] ?? '' }}">
                            </div>
                        </div>

                    @elseif($pageKey === 'contact')
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('হেল্পলাইন ফোন ১') }}</label>
                                <input type="text" name="settings[phone_1]" class="form-control" value="{{ $settings['phone_1'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('হেল্পলাইন ফোন ২') }}</label>
                                <input type="text" name="settings[phone_2]" class="form-control" value="{{ $settings['phone_2'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('অফিসিয়াল ইমেইল') }}</label>
                                <input type="email" name="settings[email]" class="form-control" value="{{ $settings['email'] ?? '' }}">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('কাস্টমার সার্ভিস সময় (Working Hours)') }}</label>
                                <input type="text" name="settings[working_hours]" class="form-control" value="{{ $settings['working_hours'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">{{ __('অফিস ঠিকানা') }}</label>
                                <input type="text" name="settings[address]" class="form-control" value="{{ $settings['address'] ?? '' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">{{ __('Google Maps Embed URL (Iframe src link)') }}</label>
                                <input type="text" name="settings[google_maps_embed]" class="form-control" value="{{ $settings['google_maps_embed'] ?? '' }}">
                            </div>
                            <div class="col-12">
                                <div class="custom-control custom-checkbox p-3 bg-light rounded-lg">
                                    <input type="checkbox" class="custom-control-input" id="enable_contact_form" name="settings[enable_contact_form]" value="1" {{ !empty($settings['enable_contact_form']) ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="enable_contact_form">{{ __('ভিজিটরদের জন্য মেসেজ সেন্ড / যোগাযোগ ফর্ম সক্রিয় রাখুন') }}</label>
                                </div>
                            </div>
                        </div>

                    @elseif($pageKey === 'sitemap')
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('Google Site Verification Code') }}</label>
                                <input type="text" name="settings[google_site_verification]" class="form-control" value="{{ $settings['google_site_verification'] ?? '' }}" placeholder="google-site-verification=...">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('Google Analytics Measurement ID') }}</label>
                                <input type="text" name="settings[google_analytics_id]" class="form-control" value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="G-XXXXXXXXXX">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('Facebook Meta Pixel ID') }}</label>
                                <input type="text" name="settings[facebook_pixel_id]" class="form-control" value="{{ $settings['facebook_pixel_id'] ?? '' }}" placeholder="1234567890">
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('XML সাইটম্যাপ লিংক') }}</label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light" value="{{ url('/sitemap.xml') }}" readonly>
                                    <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn btn-outline-secondary">Open</a>
                                </div>
                            </div>
                        </div>

                    @else
                        {{-- Fallback / General Settings --}}
                        <div class="row g-3">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="font-weight-bold">{{ __('সর্বশেষ আপডেট তারিখ (Last Updated Notice)') }}</label>
                                <input type="text" name="settings[last_updated]" class="form-control" value="{{ $settings['last_updated'] ?? date('F Y') }}">
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- TAB 3: DETAILED CONTENT & BODY -->
            <div class="tab-pane fade" id="pane-content" role="tabpanel">
                <div class="editor-card p-4">
                    <div class="form-section-title">
                        <i class="fas fa-file-alt text-primary"></i> {{ __('মূল বডি কনটেন্ট (Detailed Text / Policies / Articles)') }}
                    </div>

                    <div class="mb-3">
                        <label class="font-weight-bold" style="font-size: 13px;">{{ __('পেজের মূল টেক্সট কনটেন্ট (Markdown / HTML সমর্থিত):') }}</label>
                        <textarea name="content" rows="14" class="form-control" style="font-family: inherit; font-size: 14px; line-height: 1.6;" placeholder="পেজের মূল টেক্সট, শর্তাবলি বা নীতিমালা এখানে লিখুন...">{{ old('content', $page->content) }}</textarea>
                        <small class="form-text text-muted">
                            <i class="fas fa-lightbulb text-warning mr-1"></i> আপনি সাধারণ টেক্সটের পাশাপাশি হেডিং (<code># Heading</code>), লিস্ট (<code>- List item</code>) অথবা সাধারণ প্যারাগ্রাফ ব্যবহার করতে পারবেন।
                        </small>
                    </div>
                </div>
            </div>

            <!-- TAB 4: SEO & META -->
            <div class="tab-pane fade" id="pane-seo" role="tabpanel">
                <div class="editor-card p-4">
                    <div class="form-section-title">
                        <i class="fas fa-chart-line text-primary"></i> {{ __('সার্চ ইঞ্জিন অপ্টিমাইজেশন (SEO & Social Sharing)') }}
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('SEO Meta Title') }}</label>
                            <input type="text" name="meta_title" id="metaTitleInput" class="form-control" value="{{ old('meta_title', $page->meta_title) }}" placeholder="Google-এ প্রদর্শিত শিরোনাম...">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('SEO Keywords (কমা দিয়ে লিখুন)') }}</label>
                            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $page->meta_keywords) }}" placeholder="pos, barcode scanner, retail software">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('SEO Meta Description') }}</label>
                            <textarea name="meta_description" id="metaDescInput" rows="3" class="form-control" placeholder="Google সার্চ রেজাল্টে প্রদর্শিত সংক্ষিপ্ত বর্ণনা...">{{ old('meta_description', $page->meta_description) }}</textarea>
                        </div>

                        <!-- Live Google Snippet Preview -->
                        <div class="col-12 mt-2">
                            <label class="font-weight-bold text-muted" style="font-size: 12px;"><i class="fab fa-google text-danger mr-1"></i> {{ __('Google Search রেজাল্ট প্রিভিউ:') }}</label>
                            <div class="google-preview-box">
                                <div class="google-preview-url">{{ url('/') }}{{ $definitions[$pageKey]['slug'] ?? '' }}</div>
                                <div class="google-preview-title" id="googlePreviewTitle">{{ $page->meta_title ?: $page->title }}</div>
                                <div class="google-preview-desc" id="googlePreviewDesc">{{ $page->meta_description ?: ($page->subtitle ?: 'Discover the best POS and retail solutions in Bangladesh.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 5: BANNER MEDIA -->
            <div class="tab-pane fade" id="pane-media" role="tabpanel">
                <div class="editor-card p-4">
                    <div class="form-section-title">
                        <i class="fas fa-image text-primary"></i> {{ __('পেজ ব্যানার ও মিডিয়া ইমেজ') }}
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('কম্পিউটার থেকে ব্যানার আপলোড করুন') }}</label>
                            <input type="file" name="banner_image_file" class="form-control" accept="image/*">
                            <small class="form-text text-muted">{{ __('অনুমোদিত ফরম্যাট: PNG, JPG, WEBP, SVG (সর্বোচ্চ ৪ মেগাবাইট)') }}</small>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold text-dark" style="font-size: 13px;">{{ __('অথবা ইমেজ লিংক (Image URL)') }}</label>
                            <input type="text" name="banner_image_url" class="form-control" value="{{ filter_var($page->banner_image, FILTER_VALIDATE_URL) ? $page->banner_image : '' }}" placeholder="https://example.com/banner.jpg">
                        </div>

                        @if(!empty($page->banner_image))
                            <div class="col-12 mt-2">
                                <label class="font-weight-bold text-muted mb-2" style="font-size: 12px;">{{ __('বর্তমান ব্যানার প্রিভিউ:') }}</label>
                                <div class="p-2 border rounded-lg bg-light" style="max-width: 480px;">
                                    <img src="{{ filter_var($page->banner_image, FILTER_VALIDATE_URL) ? $page->banner_image : asset($page->banner_image) }}" class="img-fluid rounded" alt="Page Banner" style="max-height: 200px; object-fit: cover;">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- Sticky Save Action Footer -->
        <div class="p-3 bg-white border rounded-xl shadow-sm d-flex align-items-center justify-content-between flex-wrap" style="gap: 15px; border-radius: 14px;">
            <div class="text-muted" style="font-size: 13px;">
                <i class="fas fa-info-circle text-primary mr-1"></i>
                {{ __('পরিবর্তনগুলো সেভ করার সাথে সাথে লাইভ ওয়েবসাইটে কার্যকর হবে।') }}
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('content.index') }}" class="btn btn-outline-secondary font-weight-bold px-4 py-2" style="border-radius: 10px;">
                    {{ __('বাতিল') }}
                </a>
                <button type="submit" class="btn btn-primary font-weight-bold px-5 py-2.5 shadow-sm d-inline-flex align-items-center gap-2" style="border-radius: 10px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);">
                    <i class="fas fa-save"></i>
                    <span>{{ __('পরিবর্তন সংরক্ষণ করুন (Save Changes)') }}</span>
                </button>
            </div>
        </div>

    </form>
</div>

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('metaTitleInput');
    const descInput = document.getElementById('metaDescInput');
    const previewTitle = document.getElementById('googlePreviewTitle');
    const previewDesc = document.getElementById('googlePreviewDesc');

    if (titleInput && previewTitle) {
        titleInput.addEventListener('input', function() {
            previewTitle.textContent = this.value || '{{ $page->title }}';
        });
    }

    if (descInput && previewDesc) {
        descInput.addEventListener('input', function() {
            previewDesc.textContent = this.value || '{{ $page->subtitle }}';
        });
    }
});
</script>
@endpush
@endsection
