@extends('backend.layouts.master')
@section('section-title', __('Storefront CMS'))
@section('page-title', __('Content Module & Website Builder'))

@push('css')
<style>
.cms-hub-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);
    border-radius: 20px;
    padding: 28px 32px;
    color: #ffffff;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.2);
}
.cms-hub-banner::after {
    content: '';
    position: absolute;
    top: -40%;
    right: -10%;
    width: 320px;
    height: 320px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.3) 0%, transparent 70%);
    pointer-events: none;
}
.cms-page-card {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
.cms-page-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
    border-color: #6366f1;
}
.cms-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.cms-badge-live {
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
}
.cms-badge-draft {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
}
</style>
@endpush

@section('content')
<div class="container-fluid px-3 px-md-4 py-3">

    <!-- 1. Header Banner -->
    <div class="cms-hub-banner">
        <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 20px; position: relative; z-index: 2;">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.18); font-size: 12px; font-weight: 700;">
                    <i class="fas fa-layer-group text-warning"></i>
                    <span>{{ __('Dynamic Storefront & Page Customizer') }}</span>
                </div>
                <h2 class="font-weight-extrabold mb-1" style="font-size: 1.75rem; letter-spacing: -0.5px;">
                    {{ __('Content Module (ওয়েবসাইট পেজ ও কনটেন্ট বিল্ডার)') }}
                </h2>
                <p class="text-white-50 mb-0" style="max-width: 650px; font-size: 0.92rem; line-height: 1.5;">
                    {{ __('আপনার অনলাইন স্টোরের প্রতিটি পেজ (হোম, ক্যাটাগরি, সাব-ক্যাটাগরি, প্রোডাক্ট, কার্ট, চেকআউট, অর্ডার কনফার্মেশন, প্রাইভেসি ও শর্তাবলি) নিজের ইচ্ছামতো ডাইনামিকভাবে কাস্টমাইজ করুন।') }}
                </p>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="text-right d-none d-md-block mr-3">
                    <div style="font-size: 1.6rem; font-weight: 800; color: #a5b4fc;">{{ $activePages }} / {{ $totalPages }}</div>
                    <div class="text-white-50" style="font-size: 11px; font-weight: 600;">{{ __('সক্রিয় স্টোরফ্রন্ট পেজ') }}</div>
                </div>
                <a href="{{ url('/store/' . $shopSlug) }}" target="_blank" class="btn btn-warning font-weight-bold d-inline-flex align-items-center gap-2 px-4 py-2.5 shadow-sm" style="border-radius: 12px;">
                    <i class="fas fa-store"></i>
                    <span>{{ __('আমার অনলাইন শপ ↗') }}</span>
                </a>
            </div>
        </div>

        <!-- Store URL & Quick Controls Bar -->
        <div class="mt-3 p-3 rounded-lg d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); position: relative; z-index: 2;">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 11px;">আপনার স্টোরের লিংক:</span>
                <code class="text-warning font-weight-bold" style="font-size: 13px;">{{ url('/store/' . $shopSlug) }}</code>
                <button type="button" class="btn btn-sm btn-outline-light font-weight-bold py-0 px-2" onclick="navigator.clipboard.writeText('{{ url('/store/' . $shopSlug) }}'); alert('স্টোর লিংক কপি করা হয়েছে!');" style="border-radius: 6px; font-size: 11px;">
                    <i class="fas fa-copy mr-1"></i> কপি করুন
                </button>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ url('/store/' . $shopSlug) }}" target="_blank" class="btn btn-sm btn-warning font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-store mr-1"></i> {{ __('আমার অনলাইন শপ ↗') }}
                </a>
                @if(can_manage_frontend_mode())
                    @php
                        $isFrontendDisabled = is_frontend_landing_disabled();
                    @endphp
                    <a href="{{ $isFrontendDisabled ? url('/?preview=1') : url('/') }}" target="_blank" class="btn btn-sm btn-light font-weight-bold" style="border-radius: 8px;" title="{{ $isFrontendDisabled ? __('Admin Preview Website (Login Only Active)') : __('View Live Website') }}">
                        <i class="fas fa-external-link-alt mr-1 text-primary"></i> {{ $isFrontendDisabled ? __('ওয়েবসাইট প্রিভিউ') : __('ওয়েবসাইট দেখুন') }}
                    </a>
                    <a href="{{ route('super-admin.toggle-frontend') }}" class="btn btn-sm font-weight-bold {{ $isFrontendDisabled ? 'btn-danger' : 'btn-success' }}" style="border-radius: 8px;" title="{{ $isFrontendDisabled ? 'Login Only মোড চালু আছে। ক্লিক করলে Frontend চালু হবে।' : 'Frontend চালু আছে। ক্লিক করলে Frontend বন্ধ হয়ে Login Only মোড চালু হবে।' }}">
                        <i class="fas {{ $isFrontendDisabled ? 'fa-lock' : 'fa-globe' }} mr-1"></i>
                        <span>{{ $isFrontendDisabled ? __('Login Only মোড (অন করতে ক্লিক করুন)') : __('Frontend: ON (বন্ধ করতে ক্লিক করুন)') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. Storefront Pages Grid -->
    <div class="row g-4">
        @php
            $pageMeta = [
                'landing' => ['icon' => 'fa-home', 'color' => '#6366f1', 'bg' => '#e0e7ff', 'cat' => 'Main', 'url' => route('store.home', $shopSlug), 'path' => '/store/' . $shopSlug],
                'category' => ['icon' => 'fa-th-large', 'color' => '#8b5cf6', 'bg' => '#ede9fe', 'cat' => 'Shop', 'url' => route('store.categories', $shopSlug), 'path' => '/store/' . $shopSlug . '/categories'],
                'subcategory' => ['icon' => 'fa-filter', 'color' => '#ec4899', 'bg' => '#fce7f3', 'cat' => 'Shop', 'url' => route('store.categories', $shopSlug), 'path' => '/store/' . $shopSlug . '/category/{slug}'],
                'product_detail' => ['icon' => 'fa-box-open', 'color' => '#f97316', 'bg' => '#ffedd5', 'cat' => 'Shop', 'url' => route('store.home', $shopSlug), 'path' => '/store/' . $shopSlug . '/product/{id}'],
                'cart' => ['icon' => 'fa-shopping-cart', 'color' => '#10b981', 'bg' => '#d1fae5', 'cat' => 'Checkout Flow', 'url' => route('store.cart', $shopSlug), 'path' => '/store/' . $shopSlug . '/cart'],
                'checkout' => ['icon' => 'fa-credit-card', 'color' => '#06b6d4', 'bg' => '#cffafe', 'cat' => 'Checkout Flow', 'url' => route('store.checkout', $shopSlug), 'path' => '/store/' . $shopSlug . '/checkout'],
                'order_confirmation' => ['icon' => 'fa-check-circle', 'color' => '#14b8a6', 'bg' => '#ccfbf1', 'cat' => 'Checkout Flow', 'url' => route('store.order.confirmation', [$shopSlug, 'ORD-DEMO']), 'path' => '/store/' . $shopSlug . '/order-confirmation'],
                'contact' => ['icon' => 'fa-phone-alt', 'color' => '#3b82f6', 'bg' => '#dbeafe', 'cat' => 'Support', 'url' => route('store.contact', $shopSlug), 'path' => '/store/' . $shopSlug . '/contact'],
                'privacy_policy' => ['icon' => 'fa-shield-alt', 'color' => '#64748b', 'bg' => '#f1f5f9', 'cat' => 'Legal', 'url' => route('store.privacy', $shopSlug), 'path' => '/store/' . $shopSlug . '/privacy-policy'],
                'terms' => ['icon' => 'fa-file-contract', 'color' => '#78716c', 'bg' => '#f5f5f4', 'cat' => 'Legal', 'url' => route('store.terms', $shopSlug), 'path' => '/store/' . $shopSlug . '/terms-conditions'],
                'sitemap' => ['icon' => 'fa-sitemap', 'color' => '#0284c7', 'bg' => '#e0f2fe', 'cat' => 'SEO & Tools', 'url' => route('store.sitemap', $shopSlug), 'path' => '/store/' . $shopSlug . '/sitemap'],
                'about' => ['icon' => 'fa-info-circle', 'color' => '#a855f7', 'bg' => '#f3e8ff', 'cat' => 'Company', 'url' => route('store.about', $shopSlug), 'path' => '/store/' . $shopSlug . '/about-us'],
            ];
        @endphp

        @foreach($definitions as $key => $def)
            @php
                $page = $pages[$key] ?? null;
                $meta = $pageMeta[$key] ?? ['icon' => 'fa-file', 'color' => '#6366f1', 'bg' => '#e0e7ff', 'cat' => 'Page', 'url' => url('/')];
                $isActive = $page ? $page->is_active : true;
                $title = $page && !empty($page->title) ? $page->title : $def['title'];
                $subtitle = $page && !empty($page->subtitle) ? $page->subtitle : $def['subtitle'];
            @endphp

            <div class="col-12 col-md-6 col-xl-4 mb-4">
                <div class="cms-page-card p-4">
                    <div>
                        <!-- Top Row: Icon + Badge + Status -->
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="cms-icon-box" style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }};">
                                <i class="fas {{ $meta['icon'] }}"></i>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-light text-muted font-weight-bold" style="font-size: 10px; border-radius: 8px;">
                                    {{ $meta['cat'] }}
                                </span>
                                @if($isActive)
                                    <span class="cms-badge-live d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-circle text-success" style="font-size: 6px;"></i> {{ __('Active') }}
                                    </span>
                                @else
                                    <span class="cms-badge-draft d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-circle text-danger" style="font-size: 6px;"></i> {{ __('Disabled') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Title & Description -->
                        <h5 class="font-weight-bold text-dark mb-1" style="font-size: 1.12rem;">
                            {{ $title }}
                        </h5>
                        <p class="text-muted" style="font-size: 0.85rem; line-height: 1.45; min-height: 48px;">
                            {{ \Illuminate\Support\Str::limit($subtitle, 110) }}
                        </p>
                    </div>

                    <!-- Bottom Row: Route info + Actions -->
                    <div class="pt-3 border-top mt-2">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted" style="font-size: 11px; font-weight: 600;">
                                <i class="fas fa-link mr-1 text-primary"></i> 
                                <code>{{ $meta['path'] ?? $def['slug'] }}</code>
                            </span>
                            <a href="{{ $meta['url'] }}" target="_blank" class="text-primary font-weight-bold" style="font-size: 12px; text-decoration: none;" title="{{ __('Open live page in new tab') }}">
                                {{ __('Preview') }} <i class="fas fa-external-link-alt ml-1" style="font-size: 10px;"></i>
                            </a>
                        </div>

                        <div class="d-grid">
                            <a href="{{ route('content.edit', $key) }}" class="btn btn-primary btn-block font-weight-bold d-flex align-items-center justify-content-center gap-2 py-2" style="border-radius: 10px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);">
                                <i class="fas fa-sliders-h"></i>
                                <span>{{ __('কাস্টমাইজ ও কনটেন্ট এডিট করুন') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
