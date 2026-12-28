<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Product;
use App\Models\SaasTenant;
use App\Models\WebContent;
use App\Models\WebEnquiry;
use App\Models\WebSeoSetting;
use App\Models\WebVisit;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WebContentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user) {
                abort(403);
            }

            $tenantId = $this->resolveTenantId();

            // 1. Platform SuperAdmin on root (not impersonating any merchant) always has access
            if ($tenantId === null && ($user->isSuperAdmin() || (int) $user->id === 1)) {
                return $next($request);
            }

            // 2. Merchant / Tenant account: MUST have SuperAdmin Website Permission granted!
            if ($tenantId !== null) {
                $tenant = SaasTenant::find($tenantId);
                if (!$tenant || !$tenant->hasWebsitePermission()) {
                    abort(403, __('আপনার মার্চেন্ট অ্যাকাউন্টে Website & CMS অ্যাক্সেসের পারমিশন দেওয়া হয়নি। অনুগ্রহ করে SuperAdmin-এর সাথে যোগাযোগ করুন।'));
                }

                // Inside the authorized merchant, only merchant admin / superadmin (or frontend-mode managers) can edit CMS
                if ((int) $user->role_id === 1 || $user->isSuperAdmin() || (function_exists('can_manage_frontend_mode') && can_manage_frontend_mode())) {
                    return $next($request);
                }
            }

            abort(403, __('Only authorized administrators can manage Website Content, SEO, and Analytics.'));
        });
    }

    /**
     * Resolve exact active merchant tenant ID (supports impersonation, user.tenant_id, and branch.tenant_id).
     * Returns null ONLY for Platform SuperAdmin managing the root SM Cloud IT store.
     */
    private function resolveTenantId(): ?int
    {
        if (TenantManager::isImpersonating() && session('saas_active_tenant_id')) {
            return (int) session('saas_active_tenant_id');
        }
        $user = auth()->user();
        if (!$user) {
            return null;
        }
        if (!empty($user->tenant_id)) {
            return (int) $user->tenant_id;
        }
        $rawBranchId = $user->getRawOriginal('branch_id');
        if ($rawBranchId && !($user->isSuperAdmin() || (int) $user->id === 1)) {
            $bTenant = DB::table('branches')->where('id', $rawBranchId)->value('tenant_id');
            if (!empty($bTenant)) {
                return (int) $bTenant;
            }
        }
        return null;
    }

    private function uploadImage($file, string $prefix = 'wc'): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        $tenantId = $this->resolveTenantId();
        $subDir = $tenantId ? ('uploads/webcontent/tenant_' . $tenantId) : 'uploads/webcontent';
        $dir = public_path($subDir);
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }
        $mime = strtolower((string) $file->getMimeType());
        if (!str_starts_with($mime, 'image/')) {
            return null;
        }

        $filename = $prefix . '_' . time() . '_' . Str::random(6) . '.' . $ext;
        $file->move($dir, $filename);

        return $subDir . '/' . $filename;
    }

    public function index(Request $request)
    {
        WebContent::ensureTableExists();
        WebEnquiry::ensureTableExists();
        WebSeoSetting::ensureTableExists();

        $tenantId = $this->resolveTenantId();
        $activeTenant = $tenantId ? SaasTenant::find($tenantId) : null;
        $content  = WebContent::getActive($tenantId);
        $seo      = WebSeoSetting::getActive($tenantId, $content);

        $brand      = $content->getSection('brand_settings');
        $hero       = $content->getSection('hero_section');
        $partners   = $content->getSection('partners_section');
        $products   = $content->getSection('products_section');
        $solutions  = $content->getSection('solutions_section');
        $leadership = $content->getSection('leadership_section');
        $contact    = $content->getSection('contact_section');
        $footer     = $content->getSection('footer_section');

        // Strictly partitioned orders / enquiries for THIS merchant only
        $enquiryQuery = WebEnquiry::orderBy('id', 'desc');
        if ($tenantId !== null) {
            $enquiryQuery->where('tenant_id', $tenantId);
        } else {
            $enquiryQuery->whereNull('tenant_id');
        }
        $enquiries = $enquiryQuery->take(100)->get();
        $newEnquiriesCount = $enquiries->where('status', 'new')->count();

        // Strictly partitioned product count for THIS merchant's branches only
        $inventoryProductCount = 0;
        try {
            $branchIds = Branch::withoutGlobalScopes()
                ->when($tenantId !== null, fn ($q) => $q->where('tenant_id', $tenantId))
                ->when($tenantId === null, fn ($q) => $q->where(fn ($sq) => $sq->whereNull('tenant_id')->orWhere('tenant_id', 1)))
                ->pluck('id')
                ->toArray();

            if (!empty($branchIds)) {
                $pIds = BranchProduct::whereIn('branch_id', $branchIds)->pluck('product_id')->unique()->toArray();
                if (!empty($pIds)) {
                    $inventoryProductCount = Product::whereIn('id', $pIds)
                        ->where(fn ($q) => $q->where('status', 1)->orWhereNull('status'))
                        ->count();
                } elseif ($tenantId === null) {
                    $inventoryProductCount = Product::where(fn ($q) => $q->where('status', 1)->orWhereNull('status'))->count();
                }
            } elseif ($tenantId === null) {
                $inventoryProductCount = Product::where(fn ($q) => $q->where('status', 1)->orWhereNull('status'))->count();
            }
        } catch (\Throwable $e) {
        }

        $allowedTabs = ['brand', 'banners', 'homepage', 'footer', 'seo', 'analytics', 'enquiries'];
        $reqTab = (string) $request->get('tab', 'brand');
        $activeTab = in_array($reqTab, $allowedTabs, true) ? $reqTab : 'brand';

        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');
        $rawDays   = (int) $request->get('days', 30);
        $analyticsDays = in_array($rawDays, [1, 7, 30, 90], true) ? $rawDays : 30;
        $analytics = WebVisit::getDashboardMetrics($tenantId, $analyticsDays, $startDate, $endDate);
        $filterStartDate = $analytics['range_start'];
        $filterEndDate   = $analytics['range_end'];

        // Live storefront URL specific to this merchant (or root store for SuperAdmin)
        $liveWebsiteUrl = $activeTenant ? $activeTenant->storefront_url : url('/website?preview=1');

        return view('backend.pages.web_content.index', compact(
            'content',
            'activeTenant',
            'liveWebsiteUrl',
            'seo',
            'analytics',
            'analyticsDays',
            'startDate',
            'endDate',
            'filterStartDate',
            'filterEndDate',
            'brand',
            'hero',
            'partners',
            'products',
            'solutions',
            'leadership',
            'contact',
            'footer',
            'enquiries',
            'newEnquiriesCount',
            'inventoryProductCount',
            'activeTab'
        ));
    }

    public function toggleStatus(Request $request)
    {
        $tenantId = $this->resolveTenantId();
        $content = WebContent::getActive($tenantId);
        $content->is_website_enabled = !$content->is_website_enabled;
        $content->save();

        if ($tenantId === null) {
            WebContent::whereNull('tenant_id')->update(['is_website_enabled' => $content->is_website_enabled]);
        }

        $msg = $content->is_website_enabled
            ? 'আপনার লাইভ টেক ওয়েবসাইট চালু করা হয়েছে!'
            : 'আপনার ওয়েবসাইট বন্ধ করা হয়েছে (Login Only মোড)! এখন ভিজিটররা শুধু Login পেজ দেখতে পাবে।';

        return back()->with('success', $msg);
    }

    public function update(Request $request)
    {
        $tenantId = $this->resolveTenantId();
        $content  = WebContent::getActive($tenantId);
        $section  = $request->input('section');

        switch ($section) {
            case 'brand':
                $current = $content->getSection('brand_settings');
                $logoPath = trim((string) $request->input('logo_path', $current['logo_path'] ?? ''));
                if ($request->hasFile('logo_file')) {
                    $uploaded = $this->uploadImage($request->file('logo_file'), 'logo');
                    if ($uploaded) {
                        $logoPath = $uploaded;
                    }
                }

                $content->is_website_enabled = $request->has('is_website_enabled');
                $content->brand_settings = [
                    'theme_preset'            => WebContent::THEME_PRESET,
                    'company_name'            => trim((string) $request->input('company_name', 'SM Cloud IT')),
                    'tagline'                 => trim((string) $request->input('tagline', '')),
                    'meta_title'              => trim((string) $request->input('meta_title', $current['meta_title'] ?? '')),
                    'meta_description'        => trim((string) $request->input('meta_description', $current['meta_description'] ?? '')),
                    'logo_path'               => $logoPath,
                    'primary_color'           => trim((string) $request->input('primary_color', '#72BF44')),
                    'primary_dark'            => trim((string) $request->input('primary_dark', '#5EA632')),
                    'header_bg'               => trim((string) $request->input('header_bg', '#0B1F13')),
                    'footer_bg'               => trim((string) $request->input('footer_bg', '#0B1F13')),
                    'accent_color'            => trim((string) $request->input('accent_color', '#FFD700')),
                    'free_shipping_threshold' => max(0, (float) $request->input('free_shipping_threshold', 50000)),
                    'shipping_dhaka'          => max(0, (float) $request->input('shipping_dhaka', 120)),
                    'shipping_outside'        => max(0, (float) $request->input('shipping_outside', 250)),
                    'show_cookie_banner'      => $request->has('show_cookie_banner'),
                    'quick_cta_label'         => trim((string) $request->input('quick_cta_label', 'Hot Deals')),
                    'quick_cta_url'           => trim((string) $request->input('quick_cta_url', '/shop?sort=deals')),
                ];

                $content->contact_section = [
                    'enabled'       => true,
                    'hotline'       => trim((string) $request->input('hotline', '01721-551970')),
                    'whatsapp'      => trim((string) $request->input('whatsapp', '8801721551970')),
                    'email'         => trim((string) $request->input('email', 'support@smcloudit.com')),
                    'address'       => trim((string) $request->input('address', 'Dhaka, Bangladesh')),
                    'working_hours' => trim((string) $request->input('working_hours', 'Sat – Thu • 10:00 AM – 8:30 PM')),
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'brand'])
                    ->with('success', 'Brand, Theme, Shipping ও Contact সেটিংস সফলভাবে আপডেট হয়েছে!');

            case 'banners':
                $sBadges   = $request->input('slide_badge', []);
                $sTitles   = $request->input('slide_title', []);
                $sSubs     = $request->input('slide_subtitle', []);
                $sCtas     = $request->input('slide_cta_label', []);
                $sUrls     = $request->input('slide_cta_url', []);
                $sImgs     = $request->input('slide_image', []);
                $sFiles    = $request->file('slide_image_file', []);

                $slides = [];
                foreach ($sTitles as $i => $title) {
                    $title = trim((string) $title);
                    if ($title === '') {
                        continue;
                    }
                    $imgPath = trim((string) ($sImgs[$i] ?? 'images/techstore/banners/hero-gaming.jpg'));
                    if (isset($sFiles[$i]) && $sFiles[$i]) {
                        $uploaded = $this->uploadImage($sFiles[$i], 'slide');
                        if ($uploaded) {
                            $imgPath = $uploaded;
                        }
                    }
                    $slides[] = [
                        'badge'     => trim((string) ($sBadges[$i] ?? '')),
                        'title'     => $title,
                        'subtitle'  => trim((string) ($sSubs[$i] ?? '')),
                        'cta_label' => trim((string) ($sCtas[$i] ?? 'Shop Now')),
                        'cta_url'   => trim((string) ($sUrls[$i] ?? '/shop')),
                        'image'     => $imgPath,
                    ];
                }

                $pEyebrows = $request->input('promo_eyebrow', []);
                $pTitles   = $request->input('promo_title', []);
                $pCtas     = $request->input('promo_cta', []);
                $pUrls     = $request->input('promo_url', []);
                $pAccents  = $request->input('promo_accent', []);
                $pImgs     = $request->input('promo_image', []);
                $pFiles    = $request->file('promo_image_file', []);

                $promos = [];
                foreach ($pTitles as $i => $pTitle) {
                    $pTitle = trim((string) $pTitle);
                    if ($pTitle === '') {
                        continue;
                    }
                    $imgPath = trim((string) ($pImgs[$i] ?? 'images/techstore/banners/promo-monitor.jpg'));
                    if (isset($pFiles[$i]) && $pFiles[$i]) {
                        $uploaded = $this->uploadImage($pFiles[$i], 'promo');
                        if ($uploaded) {
                            $imgPath = $uploaded;
                        }
                    }
                    $promos[] = [
                        'eyebrow' => trim((string) ($pEyebrows[$i] ?? '')),
                        'title'   => $pTitle,
                        'cta'     => trim((string) ($pCtas[$i] ?? 'Shop Now ›')),
                        'url'     => trim((string) ($pUrls[$i] ?? '/shop')),
                        'accent'  => trim((string) ($pAccents[$i] ?? '#72BF44')),
                        'image'   => $imgPath,
                    ];
                }

                $content->hero_section = [
                    'enabled'     => $request->has('hero_enabled'),
                    'slides'      => $slides,
                    'promo_cards' => $promos,
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'banners'])
                    ->with('success', 'Hero Slider Banners ও Promo Cards সফলভাবে আপডেট হয়েছে!');

            case 'homepage':
                $content->products_section = [
                    'enabled'              => true,
                    'show_top_categories'  => $request->has('show_top_categories'),
                    'top_categories_title' => trim((string) $request->input('top_categories_title', 'Top Categories')),
                    'show_featured_row'    => $request->has('show_featured_row'),
                    'featured_title'       => trim((string) $request->input('featured_title', 'Featured Products')),
                    'show_best_deals'      => $request->has('show_best_deals'),
                    'best_deals_title'     => trim((string) $request->input('best_deals_title', 'Best Deals & Offers')),
                    'show_new_arrivals'    => $request->has('show_new_arrivals'),
                    'new_arrivals_title'   => trim((string) $request->input('new_arrivals_title', 'New Arrivals')),
                    'show_out_of_stock'    => $request->has('show_out_of_stock'),
                    'products_per_section' => max(6, min(24, (int) $request->input('products_per_section', 12))),
                    'emi_months'           => max(3, min(36, (int) $request->input('emi_months', 12))),
                ];

                $uIcons  = $request->input('usp_icon', []);
                $uTitles = $request->input('usp_title', []);
                $uDescs  = $request->input('usp_desc', []);
                $usps = [];
                foreach ($uTitles as $i => $ut) {
                    $ut = trim((string) $ut);
                    if ($ut !== '') {
                        $usps[] = [
                            'icon'        => trim((string) ($uIcons[$i] ?? 'shield')),
                            'title'       => $ut,
                            'description' => trim((string) ($uDescs[$i] ?? '')),
                        ];
                    }
                }
                $content->solutions_section = [
                    'enabled'   => $request->has('usp_enabled'),
                    'usp_items' => $usps,
                ];

                $currentPartners = $content->getSection('partners_section');
                $content->partners_section = [
                    'enabled'        => $request->has('brands_enabled'),
                    'title'          => trim((string) $request->input('brands_title', 'Top Tech Brands')),
                    'use_db_brands'  => $request->has('use_db_brands'),
                    'fallback_items' => $currentPartners['fallback_items'] ?? WebContent::getDefaults()['partners_section']['fallback_items'],
                ];

                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'homepage'])
                    ->with('success', 'Homepage Sections, USP Trust Strip ও Brand Marquee সফলভাবে আপডেট হয়েছে!');

            case 'footer':
                $srNames  = $request->input('showroom_name', []);
                $srAddrs  = $request->input('showroom_address', []);
                $srPhones = $request->input('showroom_phone', []);
                $srHours  = $request->input('showroom_hours', []);
                $showrooms = [];
                foreach ($srNames as $i => $sn) {
                    $sn = trim((string) $sn);
                    if ($sn !== '') {
                        $showrooms[] = [
                            'name'    => $sn,
                            'address' => trim((string) ($srAddrs[$i] ?? '')),
                            'phone'   => trim((string) ($srPhones[$i] ?? '')),
                            'hours'   => trim((string) ($srHours[$i] ?? '')),
                        ];
                    }
                }

                $content->leadership_section = [
                    'enabled'         => $request->has('showrooms_enabled'),
                    'use_db_branches' => $request->has('use_db_branches'),
                    'seo_heading'     => trim((string) $request->input('seo_heading', '')),
                    'seo_body'        => trim((string) $request->input('seo_body', '')),
                    'showrooms'       => $showrooms,
                ];

                $c1Labels = $request->input('col1_label', []);
                $c1Urls   = $request->input('col1_url', []);
                $col1Links = [];
                foreach ($c1Labels as $i => $lbl) {
                    $lbl = trim((string) $lbl);
                    if ($lbl !== '') {
                        $col1Links[] = ['label' => $lbl, 'url' => trim((string) ($c1Urls[$i] ?? '/shop'))];
                    }
                }

                $c2Labels = $request->input('col2_label', []);
                $c2Urls   = $request->input('col2_url', []);
                $col2Links = [];
                foreach ($c2Labels as $i => $lbl) {
                    $lbl = trim((string) $lbl);
                    if ($lbl !== '') {
                        $col2Links[] = ['label' => $lbl, 'url' => trim((string) ($c2Urls[$i] ?? '/shop/track-order'))];
                    }
                }

                $content->footer_section = [
                    'summary' => trim((string) $request->input('footer_summary', '')),
                    'social_links' => [
                        'facebook'  => trim((string) $request->input('social_facebook', '')),
                        'youtube'   => trim((string) $request->input('social_youtube', '')),
                        'instagram' => trim((string) $request->input('social_instagram', '')),
                        'linkedin'  => trim((string) $request->input('social_linkedin', '')),
                        'whatsapp'  => trim((string) $request->input('social_whatsapp', '')),
                    ],
                    'col1_title'     => trim((string) $request->input('col1_title', 'Shop Categories')),
                    'col1_links'     => $col1Links,
                    'col2_title'     => trim((string) $request->input('col2_title', 'Customer Care')),
                    'col2_links'     => $col2Links,
                    'copyright_text' => trim((string) $request->input('copyright_text', '')),
                ];

                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'footer'])
                    ->with('success', 'Showrooms, SEO Intro ও Footer সফলভাবে আপডেট হয়েছে!');

            case 'seo':
                $seo = WebSeoSetting::getActive($tenantId, $content);

                $ogImage = trim((string) $request->input('og_image', $seo->og_image ?? ''));
                if ($request->hasFile('og_image_file')) {
                    $uploaded = $this->uploadImage($request->file('og_image_file'), 'og');
                    if ($uploaded) {
                        $ogImage = $uploaded;
                    }
                }

                $twitterImage = trim((string) $request->input('twitter_image', $seo->twitter_image ?? ''));
                if ($request->hasFile('twitter_image_file')) {
                    $uploaded = $this->uploadImage($request->file('twitter_image_file'), 'tw');
                    if ($uploaded) {
                        $twitterImage = $uploaded;
                    }
                }

                $robotsTxt = (string) $request->input('robots_txt', '');
                $sitemapEnabled = $request->has('sitemap_enabled');

                $seo->fill([
                    'meta_title'                   => trim((string) $request->input('meta_title', '')),
                    'meta_description'             => trim((string) $request->input('meta_description', '')),
                    'meta_keywords'                => trim((string) $request->input('meta_keywords', '')),
                    'canonical_url'                => trim((string) $request->input('canonical_url', '')),
                    'robots_meta'                  => trim((string) $request->input('robots_meta', 'index, follow')),
                    'author'                       => trim((string) $request->input('author', '')),
                    'theme_color'                  => trim((string) $request->input('theme_color', '#0B1F13')),
                    'og_title'                     => trim((string) $request->input('og_title', '')),
                    'og_description'               => trim((string) $request->input('og_description', '')),
                    'og_image'                     => $ogImage,
                    'og_type'                      => trim((string) $request->input('og_type', 'website')),
                    'og_locale'                    => trim((string) $request->input('og_locale', 'en_US')),
                    'twitter_card'                 => trim((string) $request->input('twitter_card', 'summary_large_image')),
                    'twitter_title'                => trim((string) $request->input('twitter_title', '')),
                    'twitter_description'          => trim((string) $request->input('twitter_description', '')),
                    'twitter_image'                => $twitterImage,
                    'twitter_site'                 => trim((string) $request->input('twitter_site', '')),
                    'google_site_verification'     => trim((string) $request->input('google_site_verification', '')),
                    'bing_site_verification'       => trim((string) $request->input('bing_site_verification', '')),
                    'facebook_domain_verification' => trim((string) $request->input('facebook_domain_verification', '')),
                    'google_analytics_id'          => trim((string) $request->input('google_analytics_id', '')),
                    'google_tag_manager_id'        => trim((string) $request->input('google_tag_manager_id', '')),
                    'meta_pixel_id'                => trim((string) $request->input('meta_pixel_id', '')),
                    'schema_enabled'               => $request->has('schema_enabled'),
                    'schema_type'                  => trim((string) $request->input('schema_type', 'Store')),
                    'schema_price_range'           => trim((string) $request->input('schema_price_range', '$$')),
                    'schema_custom_json'           => trim((string) $request->input('schema_custom_json', '')),
                    'sitemap_enabled'              => $sitemapEnabled,
                    'robots_txt'                   => $robotsTxt,
                    'custom_head_scripts'          => trim((string) $request->input('custom_head_scripts', '')),
                    'custom_body_scripts'          => trim((string) $request->input('custom_body_scripts', '')),
                ]);
                $seo->save();

                $brandSettings = $content->getSection('brand_settings');
                if ($seo->meta_title !== '') {
                    $brandSettings['meta_title'] = $seo->meta_title;
                }
                if ($seo->meta_description !== '') {
                    $brandSettings['meta_description'] = $seo->meta_description;
                }
                $content->brand_settings = $brandSettings;
                $content->save();

                if ($tenantId === null && trim($robotsTxt) !== '') {
                    try {
                        $robotsContent = rtrim($robotsTxt) . "\n";
                        if ($sitemapEnabled && !str_contains($robotsContent, 'Sitemap:')) {
                            $robotsContent .= 'Sitemap: ' . url('/sitemap.xml') . "\n";
                        }
                        file_put_contents(public_path('robots.txt'), $robotsContent);
                    } catch (\Throwable $e) {
                    }
                }

                return redirect()->route('webcontent.index', ['tab' => 'seo'])
                    ->with('success', 'SEO Management সেটিংস সফলভাবে আপডেট ও সিঙ্ক হয়েছে!');
        }

        return back()->with('error', 'অবৈধ সেকশন নির্বাচন করা হয়েছে।');
    }

    public function resetDefaults()
    {
        $tenantId = $this->resolveTenantId();
        $tenant   = $tenantId ? SaasTenant::find($tenantId) : null;
        $content  = WebContent::getActive($tenantId);
        $content->update(WebContent::getDefaults($tenant));

        $seo = WebSeoSetting::getActive($tenantId, $content);
        $seo->update(WebSeoSetting::getDefaults($content));

        return redirect()->route('webcontent.index')
            ->with('success', 'আপনার স্টোরের সমস্ত কনটেন্ট ও SEO Settings ডিফল্ট গ্রিন থিমে রিসেট করা হয়েছে!');
    }

    public function updateEnquiryStatus(Request $request, $id)
    {
        WebEnquiry::ensureTableExists();
        $tenantId = $this->resolveTenantId();
        $q = WebEnquiry::where('id', $id);
        if ($tenantId !== null) {
            $q->where('tenant_id', $tenantId);
        } else {
            $q->whereNull('tenant_id');
        }
        $enquiry = $q->firstOrFail();

        $status = in_array($request->input('status'), ['new', 'contacted', 'quoted', 'closed'], true)
            ? $request->input('status')
            : 'contacted';
        $enquiry->status = $status;
        $enquiry->save();

        return redirect()->route('webcontent.index', ['tab' => 'enquiries'])
            ->with('success', 'Order / Enquiry স্ট্যাটাস আপডেট করা হয়েছে!');
    }

    public function destroyEnquiry($id)
    {
        WebEnquiry::ensureTableExists();
        $tenantId = $this->resolveTenantId();
        $q = WebEnquiry::where('id', $id);
        if ($tenantId !== null) {
            $q->where('tenant_id', $tenantId);
        } else {
            $q->whereNull('tenant_id');
        }
        $q->delete();

        return redirect()->route('webcontent.index', ['tab' => 'enquiries'])
            ->with('success', 'Order / Enquiry টি ডিলিট করা হয়েছে।');
    }

    public function clearAnalytics()
    {
        WebVisit::ensureTableExists();
        $tenantId = $this->resolveTenantId();
        $q = WebVisit::query();
        if ($tenantId !== null) {
            $q->where('tenant_id', $tenantId);
        } else {
            $q->whereNull('tenant_id');
        }
        $q->delete();

        return redirect()->route('webcontent.index', ['tab' => 'analytics'])
            ->with('success', 'Website Analytics ভিজিটর লগ পরিষ্কার করা হয়েছে!');
    }
}
