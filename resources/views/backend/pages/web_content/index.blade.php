@extends('backend.layouts.master')
@section('page-title', 'Website Content CMS')

@push('css')
<style>
    .wc-hero-bar {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 65%, #334155 100%);
        color: #fff;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 20px;
        box-shadow: 0 10px 30px -15px rgba(15, 23, 42, 0.35);
    }
    .wc-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        background: #fff;
        padding: 10px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }
    .wc-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        text-decoration: none !important;
        transition: all .15s ease;
    }
    .wc-tab-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .wc-tab-btn.active {
        background: #0f172a;
        color: #fff;
        border-color: #0f172a;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }
    .wc-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.06);
    }
    .wc-card-title {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .wc-item-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 12px;
        position: relative;
    }
    .wc-thumb {
        width: 68px;
        height: 48px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f1f5f9;
    }
    .wc-form-label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 4px;
        display: block;
    }
    /* Dark Executive Analytics Cards & Chart Panels */
    .wc-kpi-dark {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
        padding: 18px 18px 14px;
        color: #f8fafc;
        border: 1px solid rgba(148, 163, 184, 0.18);
        box-shadow: 0 12px 28px -12px rgba(2, 6, 23, 0.55);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .wc-kpi-dark:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px -12px rgba(2, 6, 23, 0.72);
    }
    .wc-kpi-slate   { background: linear-gradient(145deg, #090d16 0%, #162032 100%); border-color: rgba(56, 189, 248, 0.25); }
    .wc-kpi-indigo  { background: linear-gradient(145deg, #13112e 0%, #241b54 100%); border-color: rgba(167, 139, 250, 0.28); }
    .wc-kpi-amber   { background: linear-gradient(145deg, #1c1003 0%, #3b1d06 100%); border-color: rgba(251, 191, 36, 0.32); }
    .wc-kpi-emerald { background: linear-gradient(145deg, #031d17 0%, #063b2f 100%); border-color: rgba(52, 211, 153, 0.30); }
    .wc-kpi-blue    { background: linear-gradient(145deg, #091326 0%, #13254a 100%); border-color: rgba(96, 165, 250, 0.28); }
    .wc-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: rgba(226, 232, 240, 0.78);
    }
    .wc-kpi-val {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.15;
        margin: 6px 0 4px;
        color: #ffffff;
    }
    .wc-kpi-sub {
        font-size: 11.5px;
        font-weight: 600;
        color: rgba(203, 213, 225, 0.85);
    }
    .wc-kpi-spark {
        display: block;
        width: 100%;
        height: 28px;
        margin-top: 10px;
        opacity: 0.92;
    }
    .wc-dark-panel {
        background: linear-gradient(180deg, #0b1120 0%, #111827 100%);
        border: 1px solid #1e293b;
        border-radius: 16px;
        padding: 18px 20px;
        color: #f8fafc;
        box-shadow: 0 12px 30px -14px rgba(2, 6, 23, 0.6);
    }
    .wc-filter-bar {
        background: #0f172a;
        border: 1px solid #1e293b;
        border-radius: 14px;
        padding: 10px 14px;
        color: #e2e8f0;
    }
    .wc-filter-bar input[type="date"] {
        background: #1e293b;
        border: 1px solid #334155;
        color: #f8fafc;
        border-radius: 8px;
        font-size: 12px;
        padding: 4px 8px;
        color-scheme: dark;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-3">

    {{-- Top Command Bar --}}
    <div class="wc-hero-bar d-flex flex-wrap align-items-center justify-content-between" style="gap: 14px;">
        <div>
            <div class="d-flex align-items-center" style="gap: 10px;">
                <h4 class="mb-0 font-weight-bold text-white">
                    <i class="feather icon-globe mr-1 text-warning"></i> {{ __('Website Content (WebContent CMS)') }}
                </h4>
                <span class="badge {{ $content->is_website_enabled ? 'badge-success' : 'badge-secondary' }} px-2 py-1" style="border-radius: 20px; font-size: 11px;">
                    {{ $content->is_website_enabled ? '● LIVE ON HOME (/)' : '○ PREVIEW MODE (/website)' }}
                </span>
            </div>
            <p class="mb-0 mt-1 text-light" style="opacity: 0.8; font-size: 13px;">
                আপনার ইনভেন্টরি সফটওয়্যারের ভেতর থেকেই সম্পূর্ণ ডায়নামিক ওয়েবসাইট পরিচালনা ও কাস্টমাইজ করুন — প্রতিটা সেকশন, প্রোডাক্ট, ছবি, টেক্সট ও কোটেশন রিকোয়েস্ট এখান থেকেই পরিবর্তন করা যাবে।
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <a href="{{ url('/website?preview=1') }}" target="_blank" class="btn btn-warning btn-sm font-weight-bold px-3 py-2" style="border-radius: 10px;">
                <i class="feather icon-external-link mr-1"></i> {{ __('Visit Live Website ↗') }}
            </a>
            <form action="{{ route('webcontent.toggle-status') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm font-weight-bold px-3 py-2 {{ $content->is_website_enabled ? 'btn-outline-light' : 'btn-success' }}" style="border-radius: 10px;">
                    <i class="feather {{ $content->is_website_enabled ? 'icon-pause-circle' : 'icon-play-circle' }} mr-1"></i>
                    {{ $content->is_website_enabled ? 'Home (/) Login Only করুন' : 'Home (/) এ Website চালু করুন' }}
                </button>
            </form>
            <form action="{{ route('webcontent.reset') }}" method="POST" class="d-inline" onsubmit="return confirm('সব Website Content ডিফল্ট TriEdge ডিজাইনে রিসেট করতে চান?');">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm font-weight-bold px-3 py-2" style="border-radius: 10px;">
                    <i class="feather icon-rotate-ccw mr-1"></i> {{ __('Reset Defaults') }}
                </button>
            </form>
        </div>
    </div>

    {{-- Section Navigation Tabs --}}
    <div class="wc-tabs">
        @php
            $tabs = [
                'brand'      => ['icon' => 'icon-sliders',    'label' => 'Brand & Header'],
                'hero'       => ['icon' => 'icon-image',      'label' => 'Hero & Partners'],
                'products'   => ['icon' => 'icon-box',        'label' => 'Products Catalog'],
                'solutions'  => ['icon' => 'icon-layers',     'label' => 'Solutions & 6 Pillars'],
                'three_d'    => ['icon' => 'icon-codepen',    'label' => '3D Model'],
                'leadership' => ['icon' => 'icon-users',      'label' => 'Leadership & Stats'],
                'contact'    => ['icon' => 'icon-phone-call', 'label' => 'Contact & Quote Form'],
                'footer'     => ['icon' => 'icon-layout',     'label' => 'Footer & Socials'],
                'seo'        => ['icon' => 'icon-search',     'label' => 'SEO Management'],
                'analytics'  => ['icon' => 'icon-bar-chart-2','label' => 'Website Analytics (' . ($analytics['today_visits'] ?? 0) . ' Today)'],
                'enquiries'  => ['icon' => 'icon-inbox',      'label' => 'Received Quotes (' . $newEnquiriesCount . ' New)'],
            ];
        @endphp
        @foreach($tabs as $tKey => $tMeta)
            <a href="{{ route('webcontent.index', ['tab' => $tKey]) }}" class="wc-tab-btn {{ $activeTab === $tKey ? 'active' : '' }}">
                <i class="feather {{ $tMeta['icon'] }}"></i>
                <span>{{ $tMeta['label'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- ===================================================================== --}}
    {{-- TAB 1: BRAND, HEADER & GENERAL SETTINGS                               --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'brand')
    <form action="{{ route('webcontent.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="section" value="brand">

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-award mr-1 text-primary"></i> Brand Identity & General Status</span>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="is_website_enabled" name="is_website_enabled" value="1" {{ $content->is_website_enabled ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold text-success" for="is_website_enabled">Website Live on Root URL (/)</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Company / Website Name *</label>
                    <input type="text" name="company_name" class="form-control" value="{{ $brand['company_name'] ?? '' }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Header Tagline (Below Company Name)</label>
                    <input type="text" name="tagline" class="form-control" value="{{ $brand['tagline'] ?? '' }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Browser Tab Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="{{ $brand['meta_title'] ?? '' }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="wc-form-label">SEO Meta Description</label>
                    <textarea name="meta_description" rows="2" class="form-control">{{ $brand['meta_description'] ?? '' }}</textarea>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Upload Custom Logo (PNG/SVG/JPG)</label>
                    <input type="file" name="logo_file" class="form-control-file border rounded p-1">
                    <input type="hidden" name="logo_path" value="{{ $brand['logo_path'] ?? '' }}">
                    @if(!empty($brand['logo_path']))
                        <div class="mt-2 d-flex align-items-center" style="gap:8px;">
                            <img src="{{ str_starts_with($brand['logo_path'], 'http') ? $brand['logo_path'] : asset($brand['logo_path']) }}" class="wc-thumb" alt="Logo">
                            <small class="text-muted">Current Logo</small>
                        </div>
                    @endif
                </div>
                <div class="col-md-2 mb-3">
                    <label class="wc-form-label">Primary Ink Color</label>
                    <input type="color" name="primary_color" class="form-control" style="height: 38px;" value="{{ $brand['primary_color'] ?? '#020617' }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="wc-form-label">Amber Accent Color</label>
                    <input type="color" name="accent_color" class="form-control" style="height: 38px;" value="{{ $brand['accent_color'] ?? '#d97706' }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="wc-form-label">Secondary Accent</label>
                    <input type="color" name="secondary_accent" class="form-control" style="height: 38px;" value="{{ $brand['secondary_accent'] ?? '#059669' }}">
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <div class="custom-control custom-checkbox mb-2">
                        <input type="checkbox" class="custom-control-input" id="show_preloader" name="show_preloader" value="1" {{ !empty($brand['show_preloader']) ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="show_preloader">Show Preloader</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-menu mr-1 text-primary"></i> Header Navigation & CTA Button</span>
                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="addNavRow()">+ Add Menu Link</button>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="wc-form-label">Header Dark Pill CTA Label</label>
                    <input type="text" name="header_cta_label" class="form-control" value="{{ $brand['header_cta_label'] ?? 'Get Quote' }}">
                </div>
                <div class="col-md-6">
                    <label class="wc-form-label">Header CTA Target Anchor / URL</label>
                    <input type="text" name="header_cta_anchor" class="form-control" value="{{ $brand['header_cta_anchor'] ?? '#contact' }}">
                </div>
            </div>
            <div id="navRowsWrap">
                @foreach(($brand['nav_items'] ?? []) as $nav)
                <div class="row mb-2 align-items-center nav-row">
                    <div class="col-md-5">
                        <input type="text" name="nav_label[]" class="form-control form-control-sm" placeholder="Menu Label (e.g. Products)" value="{{ $nav['label'] ?? '' }}">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="nav_anchor[]" class="form-control form-control-sm" placeholder="#products" value="{{ $nav['anchor'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.nav-row').remove()">Remove</button>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-right mt-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save Brand & Header</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 2: HERO & PARTNERS MARQUEE                                        --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'hero')
    <form action="{{ route('webcontent.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="section" value="hero">

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-image mr-1 text-primary"></i> Hero Banner & Typewriter Animation</span>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="hero_enabled" name="hero_enabled" value="1" {{ !empty($hero['enabled']) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="hero_enabled">Show Hero Section</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Eyebrow Badge (Uppercase Amber)</label>
                    <input type="text" name="eyebrow" class="form-control" value="{{ $hero['eyebrow'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Headline First Line (Static)</label>
                    <input type="text" name="headline_prefix" class="form-control" value="{{ $hero['headline_prefix'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Animated Typewriter Phrases (One phrase per line)</label>
                    <textarea name="typewriter_phrases" rows="4" class="form-control">{{ implode("\n", $hero['typewriter_phrases'] ?? []) }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Hero Subtitle</label>
                    <textarea name="subtitle" rows="4" class="form-control">{{ $hero['subtitle'] ?? '' }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Hero Background Image URL</label>
                    <input type="text" name="hero_image" class="form-control" value="{{ $hero['hero_image'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Or Upload Hero Image (Overrides URL)</label>
                    <input type="file" name="hero_image_file" class="form-control-file border rounded p-1">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Primary CTA Label</label>
                    <input type="text" name="primary_cta_label" class="form-control" value="{{ $hero['primary_cta_label'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Primary CTA Link</label>
                    <input type="text" name="primary_cta_anchor" class="form-control" value="{{ $hero['primary_cta_anchor'] ?? '#products' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Secondary CTA Label</label>
                    <input type="text" name="secondary_cta_label" class="form-control" value="{{ $hero['secondary_cta_label'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Secondary CTA Link</label>
                    <input type="text" name="secondary_cta_anchor" class="form-control" value="{{ $hero['secondary_cta_anchor'] ?? '#solar-twin' }}">
                </div>
            </div>
        </div>

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-repeat mr-1 text-primary"></i> Strategic Partners & Approvals Marquee</span>
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="partners_enabled" name="partners_enabled" value="1" {{ !empty($partners['enabled']) ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="partners_enabled">Show Marquee</label>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="addPartnerRow()">+ Add Partner</button>
                </div>
            </div>
            <div id="partnerRowsWrap">
                @foreach(($partners['items'] ?? []) as $p)
                <div class="row mb-2 align-items-center partner-row">
                    <div class="col-md-3">
                        <input type="text" name="partner_name[]" class="form-control form-control-sm" placeholder="Brand Name" value="{{ $p['name'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="partner_sub_tag[]" class="form-control form-control-sm" placeholder="Sub Pill (optional)" value="{{ $p['sub_tag'] ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <select name="partner_icon_type[]" class="form-control form-control-sm">
                            @foreach(['sun' => 'Sun Icon (LONGi)', 'pill' => 'Blue Pill (Haier)', 'bolt' => 'Bolt Icon (HiTHIUM)', 'dot' => 'Square Dot', 'pin' => 'Pin Icon (SREDA)', 'shield' => 'Shield Icon (BREB)'] as $ik => $il)
                                <option value="{{ $ik }}" {{ ($p['icon_type'] ?? 'dot') === $ik ? 'selected' : '' }}>{{ $il }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="color" name="partner_accent_color[]" class="form-control form-control-sm" style="height: 31px;" value="{{ $p['accent_color'] ?? '#059669' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.partner-row').remove()">Remove</button>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-right mt-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save Hero & Partners</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 3: PRODUCTS / HARDWARE CATALOG (CUSTOM + LIVE INVENTORY SYNC)     --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'products')
    <form action="{{ route('webcontent.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="section" value="products">

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-box mr-1 text-primary"></i> Products Showcase Settings (Live Inventory Connected: {{ $inventoryProductCount }} Active Products)</span>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="products_enabled" name="products_enabled" value="1" {{ !empty($products['enabled']) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="products_enabled">Show Products Section</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Section Eyebrow</label>
                    <input type="text" name="products_eyebrow" class="form-control" value="{{ $products['eyebrow'] ?? 'Products' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Section Title</label>
                    <input type="text" name="products_title" class="form-control" value="{{ $products['title'] ?? 'Solar Hardware' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Product Source Mode</label>
                    <select name="source_mode" class="form-control">
                        <option value="both" {{ ($products['source_mode'] ?? 'both') === 'both' ? 'selected' : '' }}>Both (Showcase + Live Inventory)</option>
                        <option value="inventory" {{ ($products['source_mode'] ?? '') === 'inventory' ? 'selected' : '' }}>Live POS Inventory Only</option>
                        <option value="custom" {{ ($products['source_mode'] ?? '') === 'custom' ? 'selected' : '' }}>Custom Showcase Items Only</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3 d-flex flex-column justify-content-end">
                    <div class="custom-control custom-checkbox mb-1">
                        <input type="checkbox" class="custom-control-input" id="show_price" name="show_price" value="1" {{ !empty($products['show_price']) ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="show_price">Show Selling Price (Inventory)</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="show_stock_badge" name="show_stock_badge" value="1" {{ !empty($products['show_stock_badge']) ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="show_stock_badge">Show Stock Status Badge</label>
                    </div>
                </div>
                <div class="col-md-12 mb-2">
                    <label class="wc-form-label">Category Filter Tabs (Comma-separated)</label>
                    <input type="text" name="categories_list" class="form-control" value="{{ implode(', ', $products['categories'] ?? []) }}" placeholder="Solar PV Modules, Inverters, Lithium BESS, Balance of System">
                </div>
            </div>
        </div>

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-grid mr-1 text-primary"></i> Custom Showcase Products (Specs Modal + Quote Pre-fill)</span>
                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="addProductCard()">+ Add Showcase Product</button>
            </div>
            <div id="productCardsWrap">
                @foreach(($products['items'] ?? []) as $pIdx => $item)
                @php $specs = $item['specs'] ?? []; @endphp
                <div class="wc-item-box product-card-row">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-dark px-2 py-1">Showcase Product #{{ $pIdx + 1 }}</span>
                        <button type="button" class="btn btn-xs btn-outline-danger font-weight-bold" onclick="$(this).closest('.product-card-row').remove()"><i class="feather icon-trash-2"></i> Remove</button>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="wc-form-label">Product Title *</label>
                            <input type="text" name="prod_name[]" class="form-control form-control-sm" value="{{ $item['name'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Model Code / SKU</label>
                            <input type="text" name="prod_model_code[]" class="form-control form-control-sm" value="{{ $item['model_code'] ?? '' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">Brand Badge</label>
                            <input type="text" name="prod_brand[]" class="form-control form-control-sm" value="{{ $item['brand'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Category Tab</label>
                            <input type="text" name="prod_category[]" class="form-control form-control-sm" value="{{ $item['category'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Power / Rating Line (Mono Amber)</label>
                            <input type="text" name="prod_power_rating[]" class="form-control form-control-sm" value="{{ $item['power_rating'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Partnership Tier</label>
                            <input type="text" name="prod_partnership_tier[]" class="form-control form-control-sm" value="{{ $item['partnership_tier'] ?? 'Strategic Partner' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">Quote Solution Chip</label>
                            <input type="text" name="prod_quote_solution[]" class="form-control form-control-sm" value="{{ $item['quote_solution'] ?? 'Solar EPC' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">Image URL</label>
                            <input type="text" name="prod_image[]" class="form-control form-control-sm" value="{{ $item['image'] ?? '' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">Or Upload Photo</label>
                            <input type="file" name="prod_image_file[]" class="form-control-file" style="font-size: 11px;">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="wc-form-label">Summary Description (Specs Modal)</label>
                            <textarea name="prod_summary[]" rows="2" class="form-control form-control-sm">{{ $item['summary'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" name="prod_spec1_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 1 Label" value="{{ $specs[0]['label'] ?? '' }}">
                            <input type="text" name="prod_spec1_value[]" class="form-control form-control-sm" placeholder="Spec 1 Value" value="{{ $specs[0]['value'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" name="prod_spec2_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 2 Label" value="{{ $specs[1]['label'] ?? '' }}">
                            <input type="text" name="prod_spec2_value[]" class="form-control form-control-sm" placeholder="Spec 2 Value" value="{{ $specs[1]['value'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" name="prod_spec3_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 3 Label" value="{{ $specs[2]['label'] ?? '' }}">
                            <input type="text" name="prod_spec3_value[]" class="form-control form-control-sm" placeholder="Spec 3 Value" value="{{ $specs[2]['value'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-1">
                            <input type="text" name="prod_spec4_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 4 Label" value="{{ $specs[3]['label'] ?? '' }}">
                            <input type="text" name="prod_spec4_value[]" class="form-control form-control-sm" placeholder="Spec 4 Value" value="{{ $specs[3]['value'] ?? '' }}">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-right mt-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save Products Catalog</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 4: SOLUTIONS BANNERS & SIX INDUSTRIAL PILLARS                     --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'solutions')
    <form action="{{ route('webcontent.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="section" value="solutions">

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-layers mr-1 text-primary"></i> Featured Solution Banners</span>
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="solutions_enabled" name="solutions_enabled" value="1" {{ !empty($solutions['enabled']) ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="solutions_enabled">Show Solutions Section</label>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="addSolutionBanner()">+ Add Banner</button>
                </div>
            </div>
            <div id="solutionBannersWrap">
                @foreach(($solutions['banners'] ?? []) as $bIdx => $b)
                <div class="wc-item-box sol-banner-row">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge badge-primary">Banner #{{ $bIdx + 1 }}</span>
                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="$(this).closest('.sol-banner-row').remove()">Remove</button>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Badge Text</label>
                            <input type="text" name="banner_badge[]" class="form-control form-control-sm" value="{{ $b['badge'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Banner Title *</label>
                            <input type="text" name="banner_title[]" class="form-control form-control-sm" value="{{ $b['title'] ?? '' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">CTA Label</label>
                            <input type="text" name="banner_cta_label[]" class="form-control form-control-sm" value="{{ $b['cta_label'] ?? '' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">CTA Target</label>
                            <input type="text" name="banner_cta_anchor[]" class="form-control form-control-sm" value="{{ $b['cta_anchor'] ?? '#contact' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">Panel Alignment</label>
                            <select name="banner_alignment[]" class="form-control form-control-sm">
                                <option value="left" {{ ($b['alignment'] ?? 'left') === 'left' ? 'selected' : '' }}>Bottom Left</option>
                                <option value="right" {{ ($b['alignment'] ?? '') === 'right' ? 'selected' : '' }}>Bottom Right</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Badge Theme</label>
                            <select name="banner_theme[]" class="form-control form-control-sm">
                                <option value="amber" {{ ($b['badge_theme'] ?? 'amber') === 'amber' ? 'selected' : '' }}>Amber Gold</option>
                                <option value="emerald" {{ ($b['badge_theme'] ?? '') === 'emerald' ? 'selected' : '' }}>Emerald Green</option>
                            </select>
                        </div>
                        <div class="col-md-5 mb-2">
                            <label class="wc-form-label">Banner Image URL</label>
                            <input type="text" name="banner_image[]" class="form-control form-control-sm" value="{{ $b['image'] ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="wc-form-label">Or Upload Banner Image</label>
                            <input type="file" name="banner_image_file[]" class="form-control-file" style="font-size: 11px;">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-grid mr-1 text-primary"></i> Industrial Pillars Banner & 6-Grid Items</span>
                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="addPillarRow()">+ Add Pillar</button>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="wc-form-label">Pillars Banner Eyebrow</label>
                    <input type="text" name="pillars_banner_eyebrow" class="form-control form-control-sm" value="{{ $solutions['pillars_banner']['eyebrow'] ?? 'Integrated Platform' }}">
                </div>
                <div class="col-md-3">
                    <label class="wc-form-label">Pillars Banner Title</label>
                    <input type="text" name="pillars_banner_title" class="form-control form-control-sm" value="{{ $solutions['pillars_banner']['title'] ?? 'Six Industrial Pillars' }}">
                </div>
                <div class="col-md-3">
                    <label class="wc-form-label">Pillars Banner Image URL</label>
                    <input type="text" name="pillars_banner_image" class="form-control form-control-sm" value="{{ $solutions['pillars_banner']['image'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="wc-form-label">Or Upload Image</label>
                    <input type="file" name="pillars_banner_file" class="form-control-file" style="font-size: 11px;">
                </div>
            </div>
            <div id="pillarRowsWrap">
                @foreach(($solutions['pillars'] ?? []) as $pl)
                <div class="row mb-2 align-items-center pillar-row">
                    <div class="col-md-1">
                        <input type="text" name="pillar_number[]" class="form-control form-control-sm" value="{{ $pl['number'] ?? '01' }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="pillar_title[]" class="form-control form-control-sm" placeholder="Pillar Title" value="{{ $pl['title'] ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="pillar_subtitle[]" class="form-control form-control-sm" placeholder="Short subtitle" value="{{ $pl['subtitle'] ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="pillar_anchor[]" class="form-control form-control-sm" value="{{ $pl['anchor'] ?? '#contact' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.pillar-row').remove()">Remove</button>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-right mt-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save Solutions & Pillars</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 5: INTERACTIVE 3D MODEL                                           --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'three_d')
    <form action="{{ route('webcontent.update') }}" method="POST">
        @csrf
        <input type="hidden" name="section" value="three_d">
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-codepen mr-1 text-primary"></i> Interactive Three.js 3D Solar Plant & Centrifugal Irrigation Model</span>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="three_d_enabled" name="three_d_enabled" value="1" {{ !empty($threeD['enabled']) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="three_d_enabled">Enable 3D Model Section</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Section Eyebrow</label>
                    <input type="text" name="three_d_eyebrow" class="form-control" value="{{ $threeD['eyebrow'] ?? 'Interactive 3D Model' }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Section Title</label>
                    <input type="text" name="three_d_title" class="form-control" value="{{ $threeD['title'] ?? 'Solar Plant & Centrifugal Irrigation' }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Right Interaction Hint</label>
                    <input type="text" name="three_d_hint_text" class="form-control" value="{{ $threeD['hint_text'] ?? 'Drag to rotate 360°' }}">
                </div>
            </div>
            <div class="alert alert-info mb-3" style="border-radius: 10px;">
                <i class="feather icon-info mr-1"></i> ওয়েবসাইটে লাইভ Three.js WebGL 3D সোলার প্ল্যান্ট, বিইএসএস কন্টেইনার, সেন্ট্রিফিউগাল ওয়াটার পাম্প, অ্যানিমেটেড পানির ফ্লো ও সেচ ক্ষেত্র ৩৬০° ড্র্যাগ রোটেশনসহ স্বয়ংক্রিয়ভাবে রেন্ডার হবে।
            </div>
            <div class="text-right">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save 3D Model Settings</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 6: LEADERSHIP & MARKET STATS                                      --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'leadership')
    <form action="{{ route('webcontent.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="section" value="leadership">

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-bar-chart-2 mr-1 text-primary"></i> Leadership Header & 4 Count-Up Market Metrics</span>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="leadership_enabled" name="leadership_enabled" value="1" {{ !empty($leadership['enabled']) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="leadership_enabled">Show Leadership Section</label>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="wc-form-label">Eyebrow</label>
                    <input type="text" name="leadership_eyebrow" class="form-control" value="{{ $leadership['eyebrow'] ?? 'Leadership' }}">
                </div>
                <div class="col-md-6">
                    <label class="wc-form-label">Section Title</label>
                    <input type="text" name="leadership_title" class="form-control" value="{{ $leadership['title'] ?? 'Executive Team' }}">
                </div>
            </div>
            <div class="row">
                @foreach(($leadership['stats'] ?? []) as $sIdx => $st)
                <div class="col-md-3 mb-2">
                    <div class="p-2 border rounded bg-light">
                        <label class="wc-form-label">Metric #{{ $sIdx + 1 }} Value</label>
                        <input type="text" name="stat_value[]" class="form-control form-control-sm mb-1 font-weight-bold" value="{{ $st['value'] ?? '' }}">
                        <label class="wc-form-label">Metric Label</label>
                        <input type="text" name="stat_label[]" class="form-control form-control-sm" value="{{ $st['label'] ?? '' }}">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-users mr-1 text-primary"></i> Executive Team Cards & Bio Modals</span>
                <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="addLeaderCard()">+ Add Executive</button>
            </div>
            <div id="leaderCardsWrap">
                @foreach(($leadership['leaders'] ?? []) as $lIdx => $ld)
                <div class="wc-item-box leader-card-row">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge badge-dark">Leader #{{ $lIdx + 1 }}</span>
                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="$(this).closest('.leader-card-row').remove()">Remove</button>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="wc-form-label">Full Name *</label>
                            <input type="text" name="leader_name[]" class="form-control form-control-sm" value="{{ $ld['name'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Designation / Role</label>
                            <input type="text" name="leader_role[]" class="form-control form-control-sm" value="{{ $ld['role'] ?? '' }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="wc-form-label">Email</label>
                            <input type="email" name="leader_email[]" class="form-control form-control-sm" value="{{ $ld['email'] ?? '' }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="wc-form-label">LinkedIn URL</label>
                            <input type="text" name="leader_linkedin[]" class="form-control form-control-sm" value="{{ $ld['linkedin_url'] ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="wc-form-label">Education / Qualification</label>
                            <input type="text" name="leader_education[]" class="form-control form-control-sm" value="{{ $ld['education'] ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="wc-form-label">Photo URL</label>
                            <input type="text" name="leader_photo[]" class="form-control form-control-sm" value="{{ $ld['photo'] ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="wc-form-label">Or Upload Headshot Photo</label>
                            <input type="file" name="leader_photo_file[]" class="form-control-file" style="font-size: 11px;">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="wc-form-label">Executive Bio (Modal)</label>
                            <textarea name="leader_bio[]" rows="3" class="form-control form-control-sm">{{ $ld['bio'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="wc-form-label">Key Highlights (One bullet per line)</label>
                            <textarea name="leader_highlights[]" rows="3" class="form-control form-control-sm">{{ implode("\n", $ld['highlights'] ?? []) }}</textarea>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-right mt-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save Leadership & Stats</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 7: CONTACT, GOOGLE MAP & QUOTE FORM                               --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'contact')
    <form action="{{ route('webcontent.update') }}" method="POST">
        @csrf
        <input type="hidden" name="section" value="contact">
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-phone-call mr-1 text-primary"></i> Contact Desk, Map & Quote Form Configuration</span>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="contact_enabled" name="contact_enabled" value="1" {{ !empty($contact['enabled']) ? 'checked' : '' }}>
                    <label class="custom-control-label font-weight-bold" for="contact_enabled">Show Contact Section</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">HQ Status Pill Badge</label>
                    <input type="text" name="hq_badge" class="form-control" value="{{ $contact['hq_badge'] ?? '' }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Heading Title</label>
                    <input type="text" name="contact_title" class="form-control" value="{{ $contact['title'] ?? '' }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Submit Button Text</label>
                    <input type="text" name="submit_button_label" class="form-control" value="{{ $contact['submit_button_label'] ?? 'Send Project Brief →' }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="wc-form-label">Subtitle</label>
                    <textarea name="contact_subtitle" rows="2" class="form-control">{{ $contact['subtitle'] ?? '' }}</textarea>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Sales Label</label>
                    <input type="text" name="sales_label" class="form-control" value="{{ $contact['sales_label'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Phone Numbers</label>
                    <input type="text" name="phones" class="form-control" value="{{ $contact['phones'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Primary Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $contact['email'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Secondary Email (Footer)</label>
                    <input type="email" name="secondary_email" class="form-control" value="{{ $contact['secondary_email'] ?? '' }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Short Address (Below Map)</label>
                    <input type="text" name="address_short" class="form-control" value="{{ $contact['address_short'] ?? '' }}">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="wc-form-label">Full Corporate Office Address (Footer)</label>
                    <input type="text" name="address_full" class="form-control" value="{{ $contact['address_full'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Office Hours</label>
                    <input type="text" name="office_hours" class="form-control" value="{{ $contact['office_hours'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Google Maps Embed iframe URL</label>
                    <input type="text" name="map_embed_url" class="form-control" value="{{ $contact['map_embed_url'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Google Maps Directions Link</label>
                    <input type="text" name="map_directions_url" class="form-control" value="{{ $contact['map_directions_url'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">1. Select Solution Chips (Comma-separated)</label>
                    <input type="text" name="solution_chips" class="form-control" value="{{ implode(', ', $contact['solution_chips'] ?? []) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">2. Estimated Capacity Tiers (Comma-separated)</label>
                    <input type="text" name="capacity_tiers" class="form-control" value="{{ implode(', ', $contact['capacity_tiers'] ?? []) }}">
                </div>
            </div>
            <div class="text-right">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save Contact Settings</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 8: FOOTER & SOCIAL LINKS                                          --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'footer')
    <form action="{{ route('webcontent.update') }}" method="POST">
        @csrf
        <input type="hidden" name="section" value="footer">
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-layout mr-1 text-primary"></i> Footer Summary, Badges & Social Media Links</span>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="wc-form-label">Footer Company Summary</label>
                    <textarea name="footer_summary" rows="2" class="form-control">{{ $footer['summary'] ?? '' }}</textarea>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Facebook URL</label>
                    <input type="text" name="social_facebook" class="form-control" value="{{ $footer['social_links']['facebook'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">LinkedIn URL</label>
                    <input type="text" name="social_linkedin" class="form-control" value="{{ $footer['social_links']['linkedin'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">WhatsApp Link (https://wa.me/...)</label>
                    <input type="text" name="social_whatsapp" class="form-control" value="{{ $footer['social_links']['whatsapp'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Email Link (mailto:...)</label>
                    <input type="text" name="social_email" class="form-control" value="{{ $footer['social_links']['email'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Bottom Copyright Line</label>
                    <input type="text" name="copyright_text" class="form-control" value="{{ $footer['copyright_text'] ?? '' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Bottom Center Vision Tagline</label>
                    <input type="text" name="vision_text" class="form-control" value="{{ $footer['vision_text'] ?? '' }}">
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="wc-form-label mb-0">Certification / HQ Badges</label>
                <button type="button" class="btn btn-xs btn-outline-primary font-weight-bold" onclick="addFooterBadge()">+ Add Badge</button>
            </div>
            <div id="footerBadgesWrap" class="mb-3">
                @foreach(($footer['badges'] ?? []) as $fb)
                <div class="row mb-2 footer-badge-row">
                    <div class="col-md-6"><input type="text" name="footer_badge_text[]" class="form-control form-control-sm" value="{{ $fb['text'] ?? '' }}"></div>
                    <div class="col-md-4">
                        <select name="footer_badge_theme[]" class="form-control form-control-sm">
                            <option value="slate" {{ ($fb['theme'] ?? 'slate') === 'slate' ? 'selected' : '' }}>Neutral Slate Pill</option>
                            <option value="amber" {{ ($fb['theme'] ?? '') === 'amber' ? 'selected' : '' }}>Warm Amber Highlight</option>
                        </select>
                    </div>
                    <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.footer-badge-row').remove()">Remove</button></div>
                </div>
                @endforeach
            </div>

            <hr>
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <input type="text" name="col1_title" class="form-control form-control-sm font-weight-bold w-50" value="{{ $footer['col1_title'] ?? 'Solar Hardware' }}">
                        <button type="button" class="btn btn-xs btn-outline-primary" onclick="addFooterColLink('col1')">+ Link</button>
                    </div>
                    <div id="col1LinksWrap">
                        @foreach(($footer['col1_links'] ?? []) as $lk)
                        <div class="row mb-1 col1-link-row">
                            <div class="col-6"><input type="text" name="col1_label[]" class="form-control form-control-sm" value="{{ $lk['label'] ?? '' }}"></div>
                            <div class="col-4"><input type="text" name="col1_url[]" class="form-control form-control-sm" value="{{ $lk['url'] ?? '#products' }}"></div>
                            <div class="col-2"><button type="button" class="btn btn-xs btn-outline-danger btn-block" onclick="$(this).closest('.col1-link-row').remove()">×</button></div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <input type="text" name="col2_title" class="form-control form-control-sm font-weight-bold w-50" value="{{ $footer['col2_title'] ?? 'Platform' }}">
                        <button type="button" class="btn btn-xs btn-outline-primary" onclick="addFooterColLink('col2')">+ Link</button>
                    </div>
                    <div id="col2LinksWrap">
                        @foreach(($footer['col2_links'] ?? []) as $lk)
                        <div class="row mb-1 col2-link-row">
                            <div class="col-6"><input type="text" name="col2_label[]" class="form-control form-control-sm" value="{{ $lk['label'] ?? '' }}"></div>
                            <div class="col-4"><input type="text" name="col2_url[]" class="form-control form-control-sm" value="{{ $lk['url'] ?? '#solutions' }}"></div>
                            <div class="col-2"><button type="button" class="btn btn-xs btn-outline-danger btn-block" onclick="$(this).closest('.col2-link-row').remove()">×</button></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="text-right mt-3">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save Footer Settings</button>
            </div>
        </div>
    </form>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 9: SEO MANAGEMENT (WebSeoSetting MODEL)                           --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'seo')
    <form action="{{ route('webcontent.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="section" value="seo">

        {{-- Live Google SERP Preview --}}
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-search mr-1 text-primary"></i> Live Google Search &amp; Social Preview</span>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <a href="{{ route('website.sitemap') }}" target="_blank" class="btn btn-xs btn-outline-success font-weight-bold">
                        <i class="feather icon-map mr-1"></i> View sitemap.xml ↗
                    </a>
                    <a href="{{ route('website.robots') }}" target="_blank" class="btn btn-xs btn-outline-secondary font-weight-bold">
                        <i class="feather icon-file-text mr-1"></i> View robots.txt ↗
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-7 mb-2">
                    <div class="p-3 border rounded" style="background: #ffffff; border-radius: 12px !important;">
                        <div class="small text-muted mb-1" id="serpUrlPreview">{{ $seo->canonical_url ?: url('/') }}</div>
                        <div id="serpTitlePreview" style="color: #1a0dab; font-size: 18px; font-weight: 500; line-height: 1.3;">
                            {{ $seo->meta_title ?: ($brand['meta_title'] ?? '') }}
                        </div>
                        <div id="serpDescPreview" class="mt-1" style="color: #4d5156; font-size: 13px; line-height: 1.45;">
                            {{ $seo->meta_description ?: ($brand['meta_description'] ?? '') }}
                        </div>
                    </div>
                </div>
                <div class="col-md-5 mb-2">
                    <div class="p-3 border rounded bg-light" style="border-radius: 12px !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small font-weight-bold text-dark">SEO Health Indicators</span>
                            <span class="badge badge-success">{{ $seo->robots_meta ?: 'index, follow' }}</span>
                        </div>
                        <div class="small mb-1">
                            Title Length: <strong id="seoTitleLen">{{ mb_strlen((string)$seo->meta_title) }}</strong> chars
                            <span class="text-muted">(Optimal: 50–60)</span>
                        </div>
                        <div class="small mb-1">
                            Description Length: <strong id="seoDescLen">{{ mb_strlen((string)$seo->meta_description) }}</strong> chars
                            <span class="text-muted">(Optimal: 140–160)</span>
                        </div>
                        <div class="small">
                            Schema.org JSON-LD: <strong>{{ $seo->schema_enabled ? 'Enabled (' . ($seo->schema_type ?: 'Organization') . ')' : 'Disabled' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Core Meta & Indexing --}}
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-tag mr-1 text-primary"></i> Core Meta Tags, Canonical &amp; Search Indexing</span>
            </div>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="wc-form-label">Meta Title (Browser Tab &amp; Google Headline)</label>
                    <input type="text" name="meta_title" id="seoMetaTitleInput" class="form-control" value="{{ $seo->meta_title }}" oninput="updateSerpPreview()">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Robots Indexing Directive</label>
                    <select name="robots_meta" class="form-control">
                        @foreach(['index, follow' => 'index, follow (Recommended)', 'noindex, follow' => 'noindex, follow', 'index, nofollow' => 'index, nofollow', 'noindex, nofollow' => 'noindex, nofollow (Hide from Google)'] as $rk => $rl)
                            <option value="{{ $rk }}" {{ ($seo->robots_meta ?? 'index, follow') === $rk ? 'selected' : '' }}>{{ $rl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="wc-form-label">Meta Description</label>
                    <textarea name="meta_description" id="seoMetaDescInput" rows="2" class="form-control" oninput="updateSerpPreview()">{{ $seo->meta_description }}</textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="wc-form-label">Meta Keywords (Comma-separated)</label>
                    <input type="text" name="meta_keywords" class="form-control" value="{{ $seo->meta_keywords }}" placeholder="Solar EPC Bangladesh, LONGi Solar, Haier BESS...">
                </div>
                <div class="col-md-5 mb-3">
                    <label class="wc-form-label">Canonical URL (Leave blank to auto-use current URL)</label>
                    <input type="text" name="canonical_url" id="seoCanonicalInput" class="form-control" value="{{ $seo->canonical_url }}" placeholder="{{ url('/') }}" oninput="updateSerpPreview()">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Author / Publisher</label>
                    <input type="text" name="author" class="form-control" value="{{ $seo->author }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Browser Theme Color</label>
                    <input type="color" name="theme_color" class="form-control" style="height: 38px;" value="{{ $seo->theme_color ?: '#020617' }}">
                </div>
            </div>
        </div>

        {{-- Open Graph & Twitter Card --}}
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-share-2 mr-1 text-primary"></i> Social Share (Open Graph / Facebook / LinkedIn / WhatsApp &amp; X Card)</span>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">OG Title (Facebook / WhatsApp Share Title)</label>
                    <input type="text" name="og_title" class="form-control" value="{{ $seo->og_title }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">OG Type</label>
                    <select name="og_type" class="form-control">
                        @foreach(['website', 'business.business', 'product', 'article'] as $ot)
                            <option value="{{ $ot }}" {{ ($seo->og_type ?? 'website') === $ot ? 'selected' : '' }}>{{ $ot }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">OG Locale</label>
                    <input type="text" name="og_locale" class="form-control" value="{{ $seo->og_locale ?: 'en_US' }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="wc-form-label">OG Description</label>
                    <textarea name="og_description" rows="2" class="form-control">{{ $seo->og_description }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">OG Share Image Path / URL (1200×630 recommended)</label>
                    <input type="text" name="og_image" class="form-control" value="{{ $seo->og_image }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Or Upload OG Share Image</label>
                    <input type="file" name="og_image_file" class="form-control-file border rounded p-1">
                </div>

                <div class="col-md-12"><hr class="my-2"></div>

                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Twitter / X Card Type</label>
                    <select name="twitter_card" class="form-control">
                        <option value="summary_large_image" {{ ($seo->twitter_card ?? 'summary_large_image') === 'summary_large_image' ? 'selected' : '' }}>summary_large_image</option>
                        <option value="summary" {{ ($seo->twitter_card ?? '') === 'summary' ? 'selected' : '' }}>summary</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Twitter / X Title</label>
                    <input type="text" name="twitter_title" class="form-control" value="{{ $seo->twitter_title }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Twitter @Handle (Optional)</label>
                    <input type="text" name="twitter_site" class="form-control" value="{{ $seo->twitter_site }}" placeholder="@triedgeventures">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Twitter Description</label>
                    <input type="text" name="twitter_description" class="form-control" value="{{ $seo->twitter_description }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Twitter Image Path / URL</label>
                    <input type="text" name="twitter_image" class="form-control" value="{{ $seo->twitter_image }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="wc-form-label">Or Upload Twitter Image</label>
                    <input type="file" name="twitter_image_file" class="form-control-file border rounded p-1">
                </div>
            </div>
        </div>

        {{-- Analytics, Pixel & Site Verifications --}}
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-activity mr-1 text-primary"></i> Google Analytics, Tag Manager, Meta Pixel &amp; Search Console Verification</span>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Google Analytics 4 (Measurement ID)</label>
                    <input type="text" name="google_analytics_id" class="form-control" value="{{ $seo->google_analytics_id }}" placeholder="G-XXXXXXXXXX">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Google Tag Manager (Container ID)</label>
                    <input type="text" name="google_tag_manager_id" class="form-control" value="{{ $seo->google_tag_manager_id }}" placeholder="GTM-XXXXXXX">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Meta / Facebook Pixel ID</label>
                    <input type="text" name="meta_pixel_id" class="form-control" value="{{ $seo->meta_pixel_id }}" placeholder="123456789012345">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Google Search Console Verification Code</label>
                    <input type="text" name="google_site_verification" class="form-control" value="{{ $seo->google_site_verification }}" placeholder="google-site-verification content">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Bing Webmaster Verification Code</label>
                    <input type="text" name="bing_site_verification" class="form-control" value="{{ $seo->bing_site_verification }}" placeholder="msvalidate.01 content">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Facebook Domain Verification Code</label>
                    <input type="text" name="facebook_domain_verification" class="form-control" value="{{ $seo->facebook_domain_verification }}" placeholder="facebook-domain-verification">
                </div>
            </div>
        </div>

        {{-- Schema.org JSON-LD, Sitemap, Robots.txt & Custom Scripts --}}
        <div class="wc-card">
            <div class="wc-card-title">
                <span><i class="feather icon-code mr-1 text-primary"></i> Structured Data (Schema.org JSON-LD), Sitemap, Robots.txt &amp; Custom Scripts</span>
                <div class="d-flex align-items-center" style="gap: 16px;">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="schema_enabled" name="schema_enabled" value="1" {{ $seo->schema_enabled ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="schema_enabled">Auto JSON-LD Schema</label>
                    </div>
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="sitemap_enabled" name="sitemap_enabled" value="1" {{ $seo->sitemap_enabled ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold" for="sitemap_enabled">Enable /sitemap.xml</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="wc-form-label">Primary Schema.org Entity Type</label>
                    <select name="schema_type" class="form-control">
                        @foreach(['Organization', 'LocalBusiness', 'Corporation', 'Store', 'ProfessionalService'] as $st)
                            <option value="{{ $st }}" {{ ($seo->schema_type ?? 'Organization') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="wc-form-label">Price Range</label>
                    <input type="text" name="schema_price_range" class="form-control" value="{{ $seo->schema_price_range ?: '$$$' }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Robots.txt Rules (Auto-syncs with /robots.txt)</label>
                    <textarea name="robots_txt" rows="3" class="form-control font-monospace" style="font-size: 12px;">{{ $seo->robots_txt }}</textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="wc-form-label">Additional Custom JSON-LD Schema (Optional valid JSON)</label>
                    <textarea name="schema_custom_json" rows="3" class="form-control font-monospace" style="font-size: 12px;" placeholder='{"@context": "https://schema.org", "@type": "FAQPage", ...}'>{{ $seo->schema_custom_json }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Custom &lt;head&gt; Scripts / Verification Tags (HTML)</label>
                    <textarea name="custom_head_scripts" rows="4" class="form-control font-monospace" style="font-size: 12px;" placeholder="<!-- Custom meta or tracking script inside <head> -->">{{ $seo->custom_head_scripts }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="wc-form-label">Custom &lt;body&gt; Scripts (Chat widgets, custom analytics, etc.)</label>
                    <textarea name="custom_body_scripts" rows="4" class="form-control font-monospace" style="font-size: 12px;" placeholder="<!-- Script injected before </body> -->">{{ $seo->custom_body_scripts }}</textarea>
                </div>
            </div>
            <div class="text-right mt-2">
                <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="feather icon-save mr-1"></i> Save SEO Settings</button>
            </div>
        </div>
    </form>

    {{-- Live SEO Traffic & Analytics Snapshot directly below SEO Model --}}
    <div class="wc-dark-panel mt-3" style="border-left: 4px solid #38bdf8;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
            <div>
                <h6 class="font-weight-bold text-white mb-0">
                    <i class="feather icon-bar-chart-2 mr-1 text-info"></i> Live SEO Traffic &amp; Visitor Analytics Overview
                    <span class="badge badge-dark border border-secondary ml-2 px-2 py-1" style="font-size: 11px;">{{ $analytics['range_label'] }}</span>
                </h6>
                <small class="text-muted">ওয়েবসাইটের রিয়েল-টাইম ভিজিটর, অর্গানিক SEO সার্চ ট্রাফিক ও কনভার্সন সামারি</small>
            </div>
            <a href="{{ route('webcontent.index', ['tab' => 'analytics']) }}" class="btn btn-sm btn-info font-weight-bold px-3">
                Open Full Analytics Dashboard →
            </a>
        </div>
        <div class="row">
            <div class="col-md-3 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-slate h-100">
                    <div class="wc-kpi-label">Total Website Visits</div>
                    <div class="wc-kpi-val" style="color: #38bdf8;">{{ number_format($analytics['total_visits_all']) }}</div>
                    <div class="wc-kpi-sub" style="color: #4ade80;">Today: +{{ number_format($analytics['today_visits']) }} visits</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#38bdf8" stroke-width="2" points="0,22 20,20 40,21 60,16 80,18 100,11 120,6"/>
                    </svg>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-amber h-100">
                    <div class="wc-kpi-label" style="color: #fde68a;">Organic SEO Traffic</div>
                    <div class="wc-kpi-val" style="color: #fbbf24;">{{ number_format($analytics['seo_visits_period']) }}</div>
                    <div class="wc-kpi-sub" style="color: #fcd34d;">{{ $analytics['seo_share_percent'] }}% of {{ $analytics['range_label'] }}</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#fbbf24" stroke-width="2" points="0,23 20,19 40,20 60,14 80,12 100,8 120,5"/>
                    </svg>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-emerald h-100">
                    <div class="wc-kpi-label" style="color: #a7f3d0;">SEO Leads &amp; Quotes</div>
                    <div class="wc-kpi-val" style="color: #34d399;">{{ number_format($analytics['seo_leads']) }} <span style="font-size:15px; opacity:0.65;">/ {{ number_format($analytics['total_leads']) }}</span></div>
                    <div class="wc-kpi-sub">Quotes from SEO Search / Total</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#34d399" stroke-width="2" points="0,21 20,21 40,17 60,17 80,11 100,9 120,4"/>
                    </svg>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-blue h-100">
                    <div class="wc-kpi-label" style="color: #bfdbfe;">Google/Bing Bot Crawls</div>
                    <div class="wc-kpi-val" style="color: #60a5fa;">{{ number_format($analytics['bot_crawls_period']) }}</div>
                    <div class="wc-kpi-sub">All-time crawls: {{ number_format($analytics['bot_crawls_total']) }}</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#60a5fa" stroke-width="2" points="0,20 20,16 40,18 60,12 80,14 100,8 120,7"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 10: WEBSITE ANALYTICS & SEO TRAFFIC DASHBOARD                     --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'analytics')
    @php
        $sparkPoints = collect($analytics['daily_trend'])->slice(-10)->values();
        $sparkMax = max(1, (int) $sparkPoints->max('total'));
        $buildSpark = function ($field) use ($sparkPoints, $sparkMax) {
            if ($sparkPoints->isEmpty()) return '0,22 120,22';
            $count = max(1, $sparkPoints->count() - 1);
            $pts = [];
            foreach ($sparkPoints as $idx => $p) {
                $x = round(($idx / $count) * 120, 1);
                $val = (int) ($p[$field] ?? 0);
                $y = $val > 0 ? round(22 - (($val / $sparkMax) * 18), 1) : 22;
                $pts[] = "{$x},{$y}";
            }
            if (count($pts) === 1) {
                $pts[] = '120,' . explode(',', $pts[0])[1];
            }
            return implode(' ', $pts);
        };
    @endphp

    <div class="wc-card" style="background: #070b14; border-color: #1e293b; color: #f8fafc;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3 border-bottom" style="border-color: #1e293b !important; gap: 12px;">
            <div>
                <h5 class="mb-1 font-weight-bold text-white">
                    <i class="feather icon-bar-chart-2 mr-1 text-info"></i> Website Visitor &amp; SEO Traffic Analytics Dashboard
                </h5>
                <div class="small" style="color: #94a3b8;">
                    Active Filter: <strong class="text-warning">{{ $analytics['range_label'] }}</strong>
                    ({{ \Carbon\Carbon::parse($analytics['range_start'])->format('d M Y') }} → {{ \Carbon\Carbon::parse($analytics['range_end'])->format('d M Y') }})
                </div>
            </div>
            <form action="{{ route('webcontent.analytics.clear') }}" method="POST" class="d-inline" onsubmit="return confirm('সব ভিজিটর ও অ্যানালিটিক্স লগ মুছে ফেলতে চান?');">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold">
                    <i class="feather icon-trash-2 mr-1"></i> Clear Logs
                </button>
            </form>
        </div>

        {{-- Custom Date Range & Quick Presets Filter Bar --}}
        <div class="wc-filter-bar d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px;">
            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                <span class="small font-weight-bold mr-1" style="color: #94a3b8;"><i class="feather icon-clock mr-1"></i>Quick Range:</span>
                @foreach([1 => 'Today', 7 => '7 Days', 30 => '30 Days', 90 => '90 Days'] as $dVal => $dLbl)
                    @php $isPresetActive = !$analytics['is_custom_range'] && $analyticsDays === $dVal; @endphp
                    <a href="{{ route('webcontent.index', ['tab' => 'analytics', 'days' => $dVal]) }}"
                       class="btn btn-sm {{ $isPresetActive ? 'btn-warning text-dark font-weight-bold' : 'btn-outline-secondary text-light' }}"
                       style="border-radius: 8px;">
                        {{ $dLbl }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('webcontent.index') }}" method="GET" class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <input type="hidden" name="tab" value="analytics">
                <div class="d-flex align-items-center" style="gap: 6px;">
                    <label class="small mb-0 font-weight-bold" style="color: #94a3b8;">From:</label>
                    <input type="date" name="start_date" value="{{ $filterStartDate }}" max="{{ date('Y-m-d') }}" required>
                </div>
                <div class="d-flex align-items-center" style="gap: 6px;">
                    <label class="small mb-0 font-weight-bold" style="color: #94a3b8;">To:</label>
                    <input type="date" name="end_date" value="{{ $filterEndDate }}" max="{{ date('Y-m-d') }}" required>
                </div>
                <button type="submit" class="btn btn-sm btn-info font-weight-bold px-3" style="border-radius: 8px;">
                    <i class="feather icon-filter mr-1"></i> Apply Date
                </button>
                @if($analytics['is_custom_range'])
                    <a href="{{ route('webcontent.index', ['tab' => 'analytics', 'days' => 30]) }}" class="btn btn-sm btn-outline-light" style="border-radius: 8px;">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- 5 Dark Executive KPI Cards with Dynamic Sparklines --}}
        <div class="row mb-4">
            <div class="col-xl col-md-4 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-slate h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="wc-kpi-label">Total Page Visits</div>
                        <span class="badge badge-dark border border-secondary" style="font-size: 10px;">Period: {{ number_format($analytics['total_visits_period']) }}</span>
                    </div>
                    <div class="wc-kpi-val" style="color: #38bdf8;">{{ number_format($analytics['total_visits_all']) }}</div>
                    <div class="wc-kpi-sub" style="color: #4ade80;">Today: +{{ number_format($analytics['today_visits']) }} visits</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="{{ $buildSpark('total') }}"/>
                    </svg>
                </div>
            </div>
            <div class="col-xl col-md-4 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-indigo h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="wc-kpi-label" style="color: #ddd6fe;">Unique Visitors</div>
                        <span class="badge badge-dark border border-secondary" style="font-size: 10px;">Period: {{ number_format($analytics['unique_visits_period']) }}</span>
                    </div>
                    <div class="wc-kpi-val" style="color: #c4b5fd;">{{ number_format($analytics['total_unique_all']) }}</div>
                    <div class="wc-kpi-sub" style="color: #e9d5ff;">Today Unique: {{ number_format($analytics['today_unique']) }}</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#a78bfa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="{{ $buildSpark('unique') }}"/>
                    </svg>
                </div>
            </div>
            <div class="col-xl col-md-4 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-amber h-100">
                    <div class="wc-kpi-label" style="color: #fde68a;">Organic SEO Traffic</div>
                    <div class="wc-kpi-val" style="color: #fbbf24;">{{ number_format($analytics['seo_visits_period']) }}</div>
                    <div class="wc-kpi-sub" style="color: #fcd34d;">{{ $analytics['seo_share_percent'] }}% Share of Human Visits</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#fbbf24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="{{ $buildSpark('seo') }}"/>
                    </svg>
                </div>
            </div>
            <div class="col-xl col-md-6 col-6 mb-2">
                <div class="wc-kpi-dark wc-kpi-emerald h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="wc-kpi-label" style="color: #a7f3d0;">Leads / Quote Conversions</div>
                        <span class="badge badge-dark border border-secondary" style="font-size: 10px;">Period: {{ number_format($analytics['total_leads_period']) }}</span>
                    </div>
                    <div class="wc-kpi-val" style="color: #34d399;">{{ number_format($analytics['total_leads']) }}</div>
                    <div class="wc-kpi-sub" style="color: #6ee7b7;">From SEO Search: <strong>{{ number_format($analytics['seo_leads']) }}</strong> (Period: {{ number_format($analytics['seo_leads_period']) }})</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#34d399" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="0,22 30,22 60,18 90,15 120,10"/>
                    </svg>
                </div>
            </div>
            <div class="col-xl col-md-6 col-12 mb-2">
                <div class="wc-kpi-dark wc-kpi-blue h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="wc-kpi-label" style="color: #bfdbfe;">Search Engine Crawler Hits</div>
                        <span class="badge badge-dark border border-secondary" style="font-size: 10px;">Total: {{ number_format($analytics['bot_crawls_total']) }}</span>
                    </div>
                    <div class="wc-kpi-val" style="color: #60a5fa;">{{ number_format($analytics['bot_crawls_period']) }}</div>
                    <div class="wc-kpi-sub" style="color: #93c5fd;">Googlebot / Bingbot / Social Bots</div>
                    <svg class="wc-kpi-spark" viewBox="0 0 120 26" preserveAspectRatio="none">
                        <polyline fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" points="0,20 25,18 50,21 75,14 100,16 120,9"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Primary Multi-Series Area Trend Chart + Channel & Device Graphs --}}
        <div class="row mb-4">
            <div class="col-lg-8 mb-3">
                <div class="wc-dark-panel h-100">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 8px;">
                        <div>
                            <h6 class="font-weight-bold text-white mb-0">
                                <i class="feather icon-trending-up mr-1 text-info"></i> Traffic Trend Graph ({{ $analytics['range_label'] }})
                            </h6>
                            <small style="color: #94a3b8;">Total Visits, Unique Visitors &amp; Organic SEO Growth Curve</small>
                        </div>
                        <div class="d-flex flex-wrap align-items-center small" style="gap: 12px; color: #cbd5e1;">
                            <span><span style="display:inline-block;width:10px;height:10px;background:#38bdf8;border-radius:3px;"></span> Total Visits</span>
                            <span><span style="display:inline-block;width:10px;height:10px;background:#a78bfa;border-radius:3px;"></span> Unique</span>
                            <span><span style="display:inline-block;width:10px;height:10px;background:#fbbf24;border-radius:3px;"></span> Organic SEO</span>
                        </div>
                    </div>
                    <div style="position: relative; height: 270px;">
                        <canvas id="analyticsTrendChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-3">
                <div class="wc-dark-panel h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="font-weight-bold text-white mb-1">
                            <i class="feather icon-pie-chart mr-1 text-warning"></i> Traffic Channels Mix
                        </h6>
                        <small style="color: #94a3b8;">Organic SEO vs Direct, Social &amp; Referral</small>
                    </div>
                    <div style="position: relative; height: 210px; margin: 10px 0;">
                        <canvas id="analyticsChannelChart"></canvas>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center small" style="gap: 8px;">
                        @forelse($analytics['channel_rows'] as $ch)
                            @php $pct = $analytics['total_visits_period'] > 0 ? round(($ch->total / $analytics['total_visits_period']) * 100, 1) : 0; @endphp
                            <span class="badge badge-dark border border-secondary px-2 py-1">{{ $ch->source_channel }}: {{ $ch->total }} ({{ $pct }}%)</span>
                        @empty
                            <span class="text-muted small">এই তারিখে এখনো কোনো ভিজিট রেকর্ড হয়নি</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Device Chart + Top Sources + Locations --}}
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="wc-dark-panel h-100">
                    <h6 class="font-weight-bold text-white mb-2"><i class="feather icon-smartphone mr-1 text-success"></i> Devices &amp; Browsers Graph</h6>
                    <div style="position: relative; height: 155px;" class="mb-3">
                        <canvas id="analyticsDeviceChart"></canvas>
                    </div>
                    <div class="d-flex flex-wrap" style="gap: 6px;">
                        @forelse($analytics['browser_stats'] as $br)
                            <span class="badge badge-dark border border-secondary px-2 py-1">{{ $br->browser }}: {{ $br->total }}</span>
                        @empty
                            <span class="small" style="color: #64748b;">Waiting for browser metrics...</span>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Top Sources (Google, Facebook, Direct, Bing...) --}}
            <div class="col-md-4 mb-3">
                <div class="wc-dark-panel h-100">
                    <h6 class="font-weight-bold text-white mb-3"><i class="feather icon-globe mr-1 text-info"></i> Top Sources &amp; Search Engines</h6>
                    @forelse($analytics['top_sources'] as $src)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: #1e293b !important; font-size: 12.5px;">
                            <div>
                                <span class="font-weight-bold text-white">{{ $src->source_name }}</span>
                                <span class="badge badge-dark border border-secondary ml-1" style="font-size: 10px;">{{ $src->source_channel }}</span>
                            </div>
                            <span class="font-weight-bold" style="color: #38bdf8;">{{ number_format($src->total) }}</span>
                        </div>
                    @empty
                        <p class="small mb-0" style="color: #94a3b8;">Waiting for website visitors in selected date range...</p>
                    @endforelse
                </div>
            </div>

            {{-- Channel Progress Bars & Visitor Locations --}}
            <div class="col-md-4 mb-3">
                <div class="wc-dark-panel h-100">
                    <h6 class="font-weight-bold text-white mb-3"><i class="feather icon-compass mr-1 text-warning"></i> Channels &amp; Visitor Locations</h6>
                    @foreach($analytics['channel_rows'] as $ch)
                        @php
                            $pct = $analytics['total_visits_period'] > 0 ? round(($ch->total / $analytics['total_visits_period']) * 100, 1) : 0;
                            $barColor = match($ch->source_channel) {
                                'Organic SEO' => '#fbbf24',
                                'Social'      => '#38bdf8',
                                'Paid / UTM'  => '#34d399',
                                'Referral'    => '#a78bfa',
                                default       => '#94a3b8',
                            };
                        @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small font-weight-bold text-light">
                                <span>{{ $ch->source_channel }}</span>
                                <span>{{ $ch->total }} ({{ $pct }}%)</span>
                            </div>
                            <div class="progress mt-1" style="height: 6px; border-radius: 99px; background: #1e293b;">
                                <div class="progress-bar" style="width: {{ $pct }}%; background: {{ $barColor }};"></div>
                            </div>
                        </div>
                    @endforeach

                    <h6 class="font-weight-bold text-white mt-3 mb-2"><i class="feather icon-map-pin mr-1 text-danger"></i> Top Locations</h6>
                    <div class="d-flex flex-wrap" style="gap: 6px;">
                        @forelse($analytics['country_stats'] as $ct)
                            <span class="badge badge-dark border border-secondary px-2 py-1">{{ $ct->country ?: 'Unknown' }} ({{ $ct->total }})</span>
                        @empty
                            <span class="small" style="color: #94a3b8;">No location data yet</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Live Recent Visitors Log Table --}}
        <h6 class="font-weight-bold text-white mb-2"><i class="feather icon-users mr-1 text-info"></i> Recent Website Visitors (কারা ভিজিট করেছে ও কোথা থেকে এসেছে)</h6>
        <div class="table-responsive mb-4" style="border-radius: 12px; overflow: hidden; border: 1px solid #1e293b;">
            <table class="table table-sm table-dark table-hover mb-0" style="font-size: 12.5px; background: #0f172a;">
                <thead style="background: #1e293b;">
                    <tr>
                        <th>Time</th>
                        <th>IP &amp; Country</th>
                        <th>Device / Browser / OS</th>
                        <th>Traffic Channel</th>
                        <th>Source / Keyword / Referrer</th>
                        <th>Landing Page</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($analytics['recent_visitors'] as $vis)
                    <tr>
                        <td class="text-nowrap">
                            <div>{{ $vis->created_at?->format('d M, h:i A') }}</div>
                            @if($vis->is_unique_today)<span class="badge badge-success" style="font-size: 9px;">Unique</span>@endif
                        </td>
                        <td>
                            <div class="font-weight-bold font-monospace">{{ $vis->ip_address }}</div>
                            <small style="color: #94a3b8;">{{ $vis->country }}</small>
                        </td>
                        <td>
                            <span class="font-weight-bold text-white">{{ $vis->device_type }}</span>
                            <div class="small" style="color: #94a3b8;">{{ $vis->browser }} • {{ $vis->os }}</div>
                        </td>
                        <td>
                            @php
                                $chBadge = match($vis->source_channel) {
                                    'Organic SEO' => 'badge-warning text-dark',
                                    'Social'      => 'badge-primary',
                                    'Paid / UTM'  => 'badge-success',
                                    'Referral'    => 'badge-info',
                                    default       => 'badge-secondary',
                                };
                            @endphp
                            <span class="badge {{ $chBadge }} px-2 py-1">{{ $vis->source_channel }}</span>
                        </td>
                        <td style="max-width: 260px;">
                            <div class="font-weight-bold text-white">{{ $vis->source_name }}</div>
                            @if($vis->search_keyword)
                                <div class="small text-success">Keyword: "{{ $vis->search_keyword }}"</div>
                            @endif
                            @if($vis->utm_campaign)
                                <div class="small text-info">Campaign: {{ $vis->utm_campaign }}</div>
                            @endif
                            @if($vis->referrer_url)
                                <div class="small text-truncate" style="color: #94a3b8;" title="{{ $vis->referrer_url }}">{{ $vis->referrer_url }}</div>
                            @endif
                        </td>
                        <td class="font-monospace small">{{ $vis->landing_path }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4" style="color: #94a3b8;">নির্বাচিত তারিখে কোনো ভিজিটর রেকর্ড পাওয়া যায়নি। লাইভ ওয়েবসাইট (<a href="{{ url('/') }}" target="_blank" class="text-warning">/</a> বা <a href="{{ route('website.live') }}" target="_blank" class="text-warning">/website</a>) ভিজিট করলেই এখানে রিয়েল-টাইম ডেটা দেখা যাবে।</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Search Engine Crawler Log --}}
        @if($analytics['recent_bots']->count() > 0)
        <h6 class="font-weight-bold text-white mb-2"><i class="feather icon-cpu mr-1 text-warning"></i> Search Engine Crawler Hits (Googlebot / Bingbot / Social Crawlers)</h6>
        <div class="table-responsive" style="border-radius: 12px; overflow: hidden; border: 1px solid #1e293b;">
            <table class="table table-sm table-dark mb-0" style="font-size: 12px; background: #0f172a;">
                <thead style="background: #1e293b;">
                    <tr>
                        <th>Time</th>
                        <th>Bot / Crawler Name</th>
                        <th>IP Address</th>
                        <th>Crawled URL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($analytics['recent_bots'] as $bot)
                    <tr>
                        <td>{{ $bot->created_at?->format('d M Y, h:i A') }}</td>
                        <td><span class="badge badge-warning text-dark">{{ $bot->bot_name ?: $bot->source_name }}</span></td>
                        <td class="font-monospace">{{ $bot->ip_address }}</td>
                        <td class="font-monospace">{{ $bot->landing_path }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 11: RECEIVED QUOTES & PROJECT ENQUIRIES                           --}}
    {{-- ===================================================================== --}}
    @if($activeTab === 'enquiries')
    <div class="wc-card">
        <div class="wc-card-title">
            <span><i class="feather icon-inbox mr-1 text-success"></i> Received Website Quote Requests & Project Briefs ({{ $enquiries->count() }})</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0" style="font-size: 13px;">
                <thead class="thead-light">
                    <tr>
                        <th>Date</th>
                        <th>Client / Company</th>
                        <th>Solution & Capacity</th>
                        <th>Project Brief / Message</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquiries as $eq)
                    <tr>
                        <td class="text-nowrap">{{ $eq->created_at?->format('d M Y, h:i A') }}</td>
                        <td>
                            <div class="font-weight-bold text-dark">{{ $eq->name }}</div>
                            @if($eq->company)<div class="text-muted small">{{ $eq->company }}</div>@endif
                            <div class="small"><i class="feather icon-mail mr-1"></i>{{ $eq->email }}</div>
                            @if($eq->phone)<div class="small text-success font-weight-bold"><i class="feather icon-phone mr-1"></i>{{ $eq->phone }}</div>@endif
                        </td>
                        <td>
                            <span class="badge badge-dark px-2 py-1">{{ $eq->interest ?: 'General' }}</span>
                            @if($eq->estimated_capacity)
                                <div class="mt-1"><span class="badge badge-warning text-dark">{{ $eq->estimated_capacity }}</span></div>
                            @endif
                            @if(!empty($eq->source_channel))
                                <div class="mt-1"><span class="badge badge-info" style="font-size: 10px;">Source: {{ $eq->source_channel }}{{ $eq->source_name && $eq->source_name !== $eq->source_channel ? ' (' . $eq->source_name . ')' : '' }}</span></div>
                            @endif
                        </td>
                        <td style="max-width: 340px; white-space: pre-wrap;">{{ $eq->message }}</td>
                        <td>
                            <form action="{{ route('webcontent.enquiries.status', $eq->id) }}" method="POST">
                                @csrf
                                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                    <option value="new" {{ $eq->status === 'new' ? 'selected' : '' }}>New</option>
                                    <option value="contacted" {{ $eq->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="quoted" {{ $eq->status === 'quoted' ? 'selected' : '' }}>Quoted</option>
                                    <option value="closed" {{ $eq->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('webcontent.enquiries.destroy', $eq->id) }}" method="POST" onsubmit="return confirm('এই Enquiry টি ডিলিট করতে চান?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-outline-danger"><i class="feather icon-trash-2"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">এখনো কোনো Quote বা Project Brief জমা পড়েনি। ওয়েবসাইটের Contact ফর্ম থেকে কেউ সাবমিট করলে এখানে চলে আসবে।</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection

@push('js')
<script>
function addNavRow() {
    $('#navRowsWrap').append(`
        <div class="row mb-2 align-items-center nav-row">
            <div class="col-md-5"><input type="text" name="nav_label[]" class="form-control form-control-sm" placeholder="Menu Label"></div>
            <div class="col-md-5"><input type="text" name="nav_anchor[]" class="form-control form-control-sm" placeholder="#section"></div>
            <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.nav-row').remove()">Remove</button></div>
        </div>
    `);
}
function addPartnerRow() {
    $('#partnerRowsWrap').append(`
        <div class="row mb-2 align-items-center partner-row">
            <div class="col-md-3"><input type="text" name="partner_name[]" class="form-control form-control-sm" placeholder="Brand Name"></div>
            <div class="col-md-2"><input type="text" name="partner_sub_tag[]" class="form-control form-control-sm" placeholder="Sub Pill"></div>
            <div class="col-md-3">
                <select name="partner_icon_type[]" class="form-control form-control-sm">
                    <option value="sun">Sun Icon</option><option value="pill">Pill Tag</option><option value="bolt">Bolt Icon</option>
                    <option value="dot" selected>Square Dot</option><option value="pin">Pin Icon</option><option value="shield">Shield Icon</option>
                </select>
            </div>
            <div class="col-md-2"><input type="color" name="partner_accent_color[]" class="form-control form-control-sm" style="height:31px;" value="#059669"></div>
            <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.partner-row').remove()">Remove</button></div>
        </div>
    `);
}
function addProductCard() {
    $('#productCardsWrap').append(`
        <div class="wc-item-box product-card-row">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge badge-success px-2 py-1">New Showcase Product</span>
                <button type="button" class="btn btn-xs btn-outline-danger font-weight-bold" onclick="$(this).closest('.product-card-row').remove()">Remove</button>
            </div>
            <div class="row">
                <div class="col-md-4 mb-2"><label class="wc-form-label">Product Title *</label><input type="text" name="prod_name[]" class="form-control form-control-sm"></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Model Code</label><input type="text" name="prod_model_code[]" class="form-control form-control-sm"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">Brand</label><input type="text" name="prod_brand[]" class="form-control form-control-sm"></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Category Tab</label><input type="text" name="prod_category[]" class="form-control form-control-sm" value="Solar PV Modules"></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Power / Rating</label><input type="text" name="prod_power_rating[]" class="form-control form-control-sm"></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Partnership Tier</label><input type="text" name="prod_partnership_tier[]" class="form-control form-control-sm" value="Strategic Partner"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">Quote Solution</label><input type="text" name="prod_quote_solution[]" class="form-control form-control-sm" value="Solar EPC"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">Image URL</label><input type="text" name="prod_image[]" class="form-control form-control-sm"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">Upload Photo</label><input type="file" name="prod_image_file[]" class="form-control-file" style="font-size:11px;"></div>
                <div class="col-md-12 mb-2"><label class="wc-form-label">Summary</label><textarea name="prod_summary[]" rows="2" class="form-control form-control-sm"></textarea></div>
                <div class="col-md-3"><input type="text" name="prod_spec1_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 1 Label"><input type="text" name="prod_spec1_value[]" class="form-control form-control-sm" placeholder="Spec 1 Value"></div>
                <div class="col-md-3"><input type="text" name="prod_spec2_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 2 Label"><input type="text" name="prod_spec2_value[]" class="form-control form-control-sm" placeholder="Spec 2 Value"></div>
                <div class="col-md-3"><input type="text" name="prod_spec3_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 3 Label"><input type="text" name="prod_spec3_value[]" class="form-control form-control-sm" placeholder="Spec 3 Value"></div>
                <div class="col-md-3"><input type="text" name="prod_spec4_label[]" class="form-control form-control-sm mb-1" placeholder="Spec 4 Label"><input type="text" name="prod_spec4_value[]" class="form-control form-control-sm" placeholder="Spec 4 Value"></div>
            </div>
        </div>
    `);
}
function addSolutionBanner() {
    $('#solutionBannersWrap').append(`
        <div class="wc-item-box sol-banner-row">
            <div class="d-flex justify-content-between mb-2">
                <span class="badge badge-success">New Banner</span>
                <button type="button" class="btn btn-xs btn-outline-danger" onclick="$(this).closest('.sol-banner-row').remove()">Remove</button>
            </div>
            <div class="row">
                <div class="col-md-3 mb-2"><label class="wc-form-label">Badge</label><input type="text" name="banner_badge[]" class="form-control form-control-sm"></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Title *</label><input type="text" name="banner_title[]" class="form-control form-control-sm"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">CTA Label</label><input type="text" name="banner_cta_label[]" class="form-control form-control-sm" value="Learn More"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">CTA Anchor</label><input type="text" name="banner_cta_anchor[]" class="form-control form-control-sm" value="#contact"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">Align</label><select name="banner_alignment[]" class="form-control form-control-sm"><option value="left">Left</option><option value="right">Right</option></select></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Theme</label><select name="banner_theme[]" class="form-control form-control-sm"><option value="amber">Amber</option><option value="emerald">Emerald</option></select></div>
                <div class="col-md-5 mb-2"><label class="wc-form-label">Image URL</label><input type="text" name="banner_image[]" class="form-control form-control-sm"></div>
                <div class="col-md-4 mb-2"><label class="wc-form-label">Upload Image</label><input type="file" name="banner_image_file[]" class="form-control-file" style="font-size:11px;"></div>
            </div>
        </div>
    `);
}
function addPillarRow() {
    $('#pillarRowsWrap').append(`
        <div class="row mb-2 align-items-center pillar-row">
            <div class="col-md-1"><input type="text" name="pillar_number[]" class="form-control form-control-sm" value="07"></div>
            <div class="col-md-3"><input type="text" name="pillar_title[]" class="form-control form-control-sm" placeholder="Pillar Title"></div>
            <div class="col-md-4"><input type="text" name="pillar_subtitle[]" class="form-control form-control-sm" placeholder="Subtitle"></div>
            <div class="col-md-2"><input type="text" name="pillar_anchor[]" class="form-control form-control-sm" value="#contact"></div>
            <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.pillar-row').remove()">Remove</button></div>
        </div>
    `);
}
function addLeaderCard() {
    $('#leaderCardsWrap').append(`
        <div class="wc-item-box leader-card-row">
            <div class="d-flex justify-content-between mb-2">
                <span class="badge badge-success">New Leader</span>
                <button type="button" class="btn btn-xs btn-outline-danger" onclick="$(this).closest('.leader-card-row').remove()">Remove</button>
            </div>
            <div class="row">
                <div class="col-md-4 mb-2"><label class="wc-form-label">Full Name *</label><input type="text" name="leader_name[]" class="form-control form-control-sm"></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Role</label><input type="text" name="leader_role[]" class="form-control form-control-sm"></div>
                <div class="col-md-3 mb-2"><label class="wc-form-label">Email</label><input type="email" name="leader_email[]" class="form-control form-control-sm"></div>
                <div class="col-md-2 mb-2"><label class="wc-form-label">LinkedIn</label><input type="text" name="leader_linkedin[]" class="form-control form-control-sm"></div>
                <div class="col-md-4 mb-2"><label class="wc-form-label">Education</label><input type="text" name="leader_education[]" class="form-control form-control-sm"></div>
                <div class="col-md-4 mb-2"><label class="wc-form-label">Photo URL</label><input type="text" name="leader_photo[]" class="form-control form-control-sm"></div>
                <div class="col-md-4 mb-2"><label class="wc-form-label">Upload Photo</label><input type="file" name="leader_photo_file[]" class="form-control-file" style="font-size:11px;"></div>
                <div class="col-md-6 mb-2"><label class="wc-form-label">Bio</label><textarea name="leader_bio[]" rows="3" class="form-control form-control-sm"></textarea></div>
                <div class="col-md-6 mb-2"><label class="wc-form-label">Highlights (1 per line)</label><textarea name="leader_highlights[]" rows="3" class="form-control form-control-sm"></textarea></div>
            </div>
        </div>
    `);
}
function addFooterBadge() {
    $('#footerBadgesWrap').append(`
        <div class="row mb-2 footer-badge-row">
            <div class="col-md-6"><input type="text" name="footer_badge_text[]" class="form-control form-control-sm" placeholder="Badge Text"></div>
            <div class="col-md-4"><select name="footer_badge_theme[]" class="form-control form-control-sm"><option value="slate">Neutral Slate</option><option value="amber">Amber Highlight</option></select></div>
            <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger btn-block" onclick="$(this).closest('.footer-badge-row').remove()">Remove</button></div>
        </div>
    `);
}
function addFooterColLink(col) {
    $('#' + col + 'LinksWrap').append(`
        <div class="row mb-1 ${col}-link-row">
            <div class="col-6"><input type="text" name="${col}_label[]" class="form-control form-control-sm" placeholder="Label"></div>
            <div class="col-4"><input type="text" name="${col}_url[]" class="form-control form-control-sm" value="#products"></div>
            <div class="col-2"><button type="button" class="btn btn-xs btn-outline-danger btn-block" onclick="$(this).closest('.${col}-link-row').remove()">×</button></div>
        </div>
    `);
}
function updateSerpPreview() {
    var titleEl = document.getElementById('seoMetaTitleInput');
    var descEl = document.getElementById('seoMetaDescInput');
    var canEl = document.getElementById('seoCanonicalInput');
    if (titleEl) {
        document.getElementById('serpTitlePreview').innerText = titleEl.value || 'Website Title';
        document.getElementById('seoTitleLen').innerText = titleEl.value.length;
    }
    if (descEl) {
        document.getElementById('serpDescPreview').innerText = descEl.value || 'Website description preview...';
        document.getElementById('seoDescLen').innerText = descEl.value.length;
    }
    if (canEl) {
        document.getElementById('serpUrlPreview').innerText = canEl.value || '{{ url("/") }}';
    }
}
</script>

@if($activeTab === 'analytics')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    var trendData = {{ \Illuminate\Support\Js::from($analytics['daily_trend']) }};
    var channelRows = {{ \Illuminate\Support\Js::from($analytics['channel_rows']) }};
    var deviceRows = {{ \Illuminate\Support\Js::from($analytics['device_stats']) }};

    // 1. Multi-Series Gradient Area Chart (Traffic Trend)
    var trendCtx = document.getElementById('analyticsTrendChart');
    if (trendCtx) {
        var ctx2d = trendCtx.getContext('2d');
        var gradTotal = ctx2d.createLinearGradient(0, 0, 0, 260);
        gradTotal.addColorStop(0, 'rgba(56, 189, 248, 0.38)');
        gradTotal.addColorStop(1, 'rgba(56, 189, 248, 0.01)');

        var gradSeo = ctx2d.createLinearGradient(0, 0, 0, 260);
        gradSeo.addColorStop(0, 'rgba(251, 191, 36, 0.35)');
        gradSeo.addColorStop(1, 'rgba(251, 191, 36, 0.01)');

        new Chart(ctx2d, {
            type: 'line',
            data: {
                labels: trendData.map(function (d) { return d.date; }),
                datasets: [
                    {
                        label: 'Total Visits',
                        data: trendData.map(function (d) { return d.total; }),
                        borderColor: '#38bdf8',
                        backgroundColor: gradTotal,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.38,
                        pointRadius: 3,
                        pointBackgroundColor: '#38bdf8'
                    },
                    {
                        label: 'Unique Visitors',
                        data: trendData.map(function (d) { return d.unique; }),
                        borderColor: '#a78bfa',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        borderDash: [4, 4],
                        fill: false,
                        tension: 0.38,
                        pointRadius: 2.5,
                        pointBackgroundColor: '#a78bfa'
                    },
                    {
                        label: 'Organic SEO',
                        data: trendData.map(function (d) { return d.seo; }),
                        borderColor: '#fbbf24',
                        backgroundColor: gradSeo,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.38,
                        pointRadius: 3,
                        pointBackgroundColor: '#fbbf24'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#020617',
                        borderColor: '#334155',
                        borderWidth: 1,
                        titleColor: '#f8fafc',
                        bodyColor: '#cbd5e1',
                        padding: 10
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(148, 163, 184, 0.08)' },
                        ticks: { color: '#94a3b8', font: { size: 11 }, maxTicksLimit: 12 }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 5,
                        grid: { color: 'rgba(148, 163, 184, 0.12)' },
                        ticks: { color: '#94a3b8', precision: 0, font: { size: 11 } }
                    }
                }
            }
        });
    }

    // 2. Traffic Channels Doughnut Chart
    var chCtx = document.getElementById('analyticsChannelChart');
    if (chCtx) {
        var hasChannels = channelRows && channelRows.length > 0;
        var chLabels = hasChannels ? channelRows.map(function (c) { return c.source_channel; }) : ['Awaiting Visits'];
        var chData   = hasChannels ? channelRows.map(function (c) { return Number(c.total); }) : [1];
        var chColors = hasChannels
            ? channelRows.map(function (c) {
                switch (c.source_channel) {
                    case 'Organic SEO': return '#fbbf24';
                    case 'Social':      return '#38bdf8';
                    case 'Paid / UTM':  return '#34d399';
                    case 'Referral':    return '#a78bfa';
                    default:            return '#64748b';
                }
            })
            : ['#1e293b'];

        new Chart(chCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: chLabels,
                datasets: [{
                    data: chData,
                    backgroundColor: chColors,
                    borderColor: '#0b1120',
                    borderWidth: 3,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#cbd5e1', boxWidth: 10, padding: 10, font: { size: 11 } }
                    },
                    tooltip: {
                        enabled: hasChannels,
                        backgroundColor: '#020617',
                        borderColor: '#334155',
                        borderWidth: 1
                    }
                }
            }
        });
    }

    // 3. Devices Horizontal Bar Chart
    var dvCtx = document.getElementById('analyticsDeviceChart');
    if (dvCtx) {
        var hasDevices = deviceRows && deviceRows.length > 0;
        var dvLabels = hasDevices ? deviceRows.map(function (d) { return d.device_type || 'Unknown'; }) : ['Desktop', 'Mobile', 'Tablet'];
        var dvData   = hasDevices ? deviceRows.map(function (d) { return Number(d.total); }) : [0, 0, 0];

        new Chart(dvCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: dvLabels,
                datasets: [{
                    label: 'Visits',
                    data: dvData,
                    backgroundColor: ['#38bdf8', '#34d399', '#a78bfa', '#fbbf24'],
                    borderRadius: 6,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        beginAtZero: true,
                        suggestedMax: 5,
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: { color: '#94a3b8', precision: 0, font: { size: 10 } }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: '#e2e8f0', font: { size: 11, weight: 'bold' } }
                    }
                }
            }
        });
    }
})();
</script>
@endif
@endpush
