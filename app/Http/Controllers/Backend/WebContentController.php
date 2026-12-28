<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\WebContent;
use App\Models\WebEnquiry;
use App\Models\WebSeoSetting;
use App\Models\WebVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebContentController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if ($user && ((function_exists('can_manage_frontend_mode') && can_manage_frontend_mode()) || (int) $user->role_id === 1 || $user->isSuperAdmin())) {
                return $next($request);
            }
            abort(403, __('Only administrators are authorized to manage Website Content, SEO, and Analytics.'));
        });
    }
    private function resolveTenantId(): ?int
    {
        if (auth()->check() && !empty(auth()->user()->tenant_id)) {
            return (int) auth()->user()->tenant_id;
        }
        return null;
    }

    private function uploadImage($file, string $prefix = 'wc'): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        $dir = public_path('uploads/webcontent');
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

        return 'uploads/webcontent/' . $filename;
    }

    public function index(Request $request)
    {
        WebContent::ensureTableExists();
        WebEnquiry::ensureTableExists();
        WebSeoSetting::ensureTableExists();

        $tenantId = $this->resolveTenantId();
        $content = WebContent::getActive($tenantId);
        $seo     = WebSeoSetting::getActive($tenantId, $content);

        $brand      = $content->getSection('brand_settings');
        $hero       = $content->getSection('hero_section');
        $partners   = $content->getSection('partners_section');
        $products   = $content->getSection('products_section');
        $solutions  = $content->getSection('solutions_section');
        $threeD     = $content->getSection('three_d_section');
        $leadership = $content->getSection('leadership_section');
        $contact    = $content->getSection('contact_section');
        $footer     = $content->getSection('footer_section');

        $enquiryQuery = WebEnquiry::orderBy('id', 'desc');
        if ($tenantId) {
            $enquiryQuery->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            });
        }
        $enquiries = $enquiryQuery->take(100)->get();
        $newEnquiriesCount = $enquiries->where('status', 'new')->count();

        $inventoryProductCount = 0;
        try {
            $inventoryProductCount = Product::where('status', 1)->count();
        } catch (\Throwable $e) {}

        $activeTab = $request->get('tab', 'brand');
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');
        $rawDays   = (int) $request->get('days', 30);
        $analyticsDays = in_array($rawDays, [1, 7, 30, 90], true) ? $rawDays : 30;
        $analytics = WebVisit::getDashboardMetrics($tenantId, $analyticsDays, $startDate, $endDate);
        $filterStartDate = $analytics['range_start'];
        $filterEndDate   = $analytics['range_end'];

        return view('backend.pages.web_content.index', compact(
            'content',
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
            'threeD',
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
            ? 'লাইভ ওয়েবসাইট চালু করা হয়েছে! এখন হোম URL (/) ভিজিট করলে আপনার ওয়েবসাইট দেখাবে।'
            : 'ওয়েবসাইট বন্ধ করা হয়েছে (Login Only মোড)! এখন ভিজিটররা সরাসরি Login পেজ দেখতে পাবে।';

        return back()->with('success', $msg);
    }

    public function update(Request $request)
    {
        $tenantId = $this->resolveTenantId();
        $content = WebContent::getActive($tenantId);
        $section = $request->input('section');

        switch ($section) {
            case 'brand':
                $current = $content->getSection('brand_settings');
                $logoPath = $request->input('logo_path', $current['logo_path'] ?? '');
                if ($request->hasFile('logo_file')) {
                    $uploaded = $this->uploadImage($request->file('logo_file'), 'logo');
                    if ($uploaded) {
                        $logoPath = $uploaded;
                    }
                }

                $navLabels  = $request->input('nav_label', []);
                $navAnchors = $request->input('nav_anchor', []);
                $navItems = [];
                foreach ($navLabels as $idx => $lbl) {
                    $lbl = trim((string) $lbl);
                    if ($lbl !== '') {
                        $navItems[] = [
                            'label'  => $lbl,
                            'anchor' => trim((string) ($navAnchors[$idx] ?? '#hero')) ?: '#hero',
                        ];
                    }
                }

                $content->is_website_enabled = $request->has('is_website_enabled');
                $content->brand_settings = [
                    'company_name'      => trim((string) $request->input('company_name', $current['company_name'])),
                    'tagline'           => trim((string) $request->input('tagline', $current['tagline'])),
                    'meta_title'        => trim((string) $request->input('meta_title', $current['meta_title'])),
                    'meta_description'  => trim((string) $request->input('meta_description', $current['meta_description'])),
                    'logo_path'         => $logoPath,
                    'primary_color'     => trim((string) $request->input('primary_color', '#020617')),
                    'accent_color'      => trim((string) $request->input('accent_color', '#d97706')),
                    'secondary_accent'  => trim((string) $request->input('secondary_accent', '#059669')),
                    'show_preloader'    => $request->has('show_preloader'),
                    'header_cta_label'  => trim((string) $request->input('header_cta_label', 'Get Quote')),
                    'header_cta_anchor' => trim((string) $request->input('header_cta_anchor', '#contact')),
                    'nav_items'         => !empty($navItems) ? $navItems : ($current['nav_items'] ?? []),
                ];
                $content->save();
                return redirect()->route('webcontent.index', ['tab' => 'brand'])
                    ->with('success', 'Brand, Header ও Website Settings সফলভাবে আপডেট হয়েছে!');

            case 'hero':
                $current = $content->getSection('hero_section');
                $heroImage = trim((string) $request->input('hero_image', $current['hero_image'] ?? ''));
                if ($request->hasFile('hero_image_file')) {
                    $uploaded = $this->uploadImage($request->file('hero_image_file'), 'hero');
                    if ($uploaded) {
                        $heroImage = $uploaded;
                    }
                }

                $phrasesRaw = (string) $request->input('typewriter_phrases', '');
                $phrases = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $phrasesRaw))));

                $content->hero_section = [
                    'enabled'              => $request->has('hero_enabled'),
                    'eyebrow'              => trim((string) $request->input('eyebrow', '')),
                    'headline_prefix'      => trim((string) $request->input('headline_prefix', '')),
                    'typewriter_phrases'   => !empty($phrases) ? $phrases : ['Built to Perform.', 'Built to Scale.'],
                    'subtitle'             => trim((string) $request->input('subtitle', '')),
                    'hero_image'           => $heroImage,
                    'primary_cta_label'    => trim((string) $request->input('primary_cta_label', 'Explore Products')),
                    'primary_cta_anchor'   => trim((string) $request->input('primary_cta_anchor', '#products')),
                    'secondary_cta_label'  => trim((string) $request->input('secondary_cta_label', 'View 3D Model')),
                    'secondary_cta_anchor' => trim((string) $request->input('secondary_cta_anchor', '#solar-twin')),
                ];

                // Partners Marquee
                $pNames   = $request->input('partner_name', []);
                $pTags    = $request->input('partner_sub_tag', []);
                $pIcons   = $request->input('partner_icon_type', []);
                $pColors  = $request->input('partner_accent_color', []);
                $partnerItems = [];
                foreach ($pNames as $i => $name) {
                    $name = trim((string) $name);
                    if ($name !== '') {
                        $partnerItems[] = [
                            'name'         => $name,
                            'sub_tag'      => trim((string) ($pTags[$i] ?? '')),
                            'icon_type'    => trim((string) ($pIcons[$i] ?? 'dot')),
                            'accent_color' => trim((string) ($pColors[$i] ?? '#059669')),
                        ];
                    }
                }

                $content->partners_section = [
                    'enabled' => $request->has('partners_enabled'),
                    'items'   => $partnerItems,
                ];

                $content->save();
                return redirect()->route('webcontent.index', ['tab' => 'hero'])
                    ->with('success', 'Hero Section ও Partners Marquee সফলভাবে আপডেট হয়েছে!');

            case 'products':
                $catsRaw = (string) $request->input('categories_list', '');
                $categories = array_values(array_filter(array_map('trim', explode(',', $catsRaw))));

                $names    = $request->input('prod_name', []);
                $models   = $request->input('prod_model_code', []);
                $brands   = $request->input('prod_brand', []);
                $tiers    = $request->input('prod_partnership_tier', []);
                $cats     = $request->input('prod_category', []);
                $ratings  = $request->input('prod_power_rating', []);
                $sums     = $request->input('prod_summary', []);
                $imgs     = $request->input('prod_image', []);
                $qSols    = $request->input('prod_quote_solution', []);
                $specL1   = $request->input('prod_spec1_label', []);
                $specV1   = $request->input('prod_spec1_value', []);
                $specL2   = $request->input('prod_spec2_label', []);
                $specV2   = $request->input('prod_spec2_value', []);
                $specL3   = $request->input('prod_spec3_label', []);
                $specV3   = $request->input('prod_spec3_value', []);
                $specL4   = $request->input('prod_spec4_label', []);
                $specV4   = $request->input('prod_spec4_value', []);
                $files    = $request->file('prod_image_file', []);

                $items = [];
                $counter = 1;
                foreach ($names as $i => $name) {
                    $name = trim((string) $name);
                    if ($name === '') {
                        continue;
                    }
                    $imgPath = trim((string) ($imgs[$i] ?? ''));
                    if (isset($files[$i]) && $files[$i]) {
                        $uploaded = $this->uploadImage($files[$i], 'prod');
                        if ($uploaded) {
                            $imgPath = $uploaded;
                        }
                    }

                    $specs = [];
                    $pairs = [
                        [$specL1[$i] ?? '', $specV1[$i] ?? ''],
                        [$specL2[$i] ?? '', $specV2[$i] ?? ''],
                        [$specL3[$i] ?? '', $specV3[$i] ?? ''],
                        [$specL4[$i] ?? '', $specV4[$i] ?? ''],
                    ];
                    foreach ($pairs as [$sl, $sv]) {
                        $sl = trim((string) $sl);
                        $sv = trim((string) $sv);
                        if ($sl !== '' || $sv !== '') {
                            $specs[] = ['label' => $sl ?: 'Spec', 'value' => $sv ?: '-'];
                        }
                    }

                    $items[] = [
                        'id'               => $counter++,
                        'name'             => $name,
                        'model_code'       => trim((string) ($models[$i] ?? '')),
                        'brand'            => trim((string) ($brands[$i] ?? '')),
                        'partnership_tier' => trim((string) ($tiers[$i] ?? 'Strategic Partner')),
                        'category'         => trim((string) ($cats[$i] ?? 'General')),
                        'power_rating'     => trim((string) ($ratings[$i] ?? '')),
                        'summary'          => trim((string) ($sums[$i] ?? '')),
                        'image'            => $imgPath,
                        'quote_solution'   => trim((string) ($qSols[$i] ?? 'Solar EPC')),
                        'specs'            => $specs,
                    ];
                }

                $content->products_section = [
                    'enabled'            => $request->has('products_enabled'),
                    'eyebrow'            => trim((string) $request->input('products_eyebrow', 'Products')),
                    'title'              => trim((string) $request->input('products_title', 'Solar Hardware')),
                    'source_mode'        => in_array($request->input('source_mode'), ['custom', 'inventory', 'both']) ? $request->input('source_mode') : 'custom',
                    'source_mode_locked' => true,
                    'show_price'         => $request->has('show_price'),
                    'show_stock_badge'   => $request->has('show_stock_badge'),
                    'categories'         => $categories,
                    'items'              => $items,
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'products'])
                    ->with('success', 'Products ও Hardware Catalog সফলভাবে আপডেট হয়েছে!');

            case 'solutions':
                $bBadges  = $request->input('banner_badge', []);
                $bThemes  = $request->input('banner_theme', []);
                $bTitles  = $request->input('banner_title', []);
                $bCtas    = $request->input('banner_cta_label', []);
                $bAnchors = $request->input('banner_cta_anchor', []);
                $bAligns  = $request->input('banner_alignment', []);
                $bImgs    = $request->input('banner_image', []);
                $bFiles   = $request->file('banner_image_file', []);

                $banners = [];
                foreach ($bTitles as $i => $title) {
                    $title = trim((string) $title);
                    if ($title === '') {
                        continue;
                    }
                    $imgPath = trim((string) ($bImgs[$i] ?? ''));
                    if (isset($bFiles[$i]) && $bFiles[$i]) {
                        $uploaded = $this->uploadImage($bFiles[$i], 'banner');
                        if ($uploaded) {
                            $imgPath = $uploaded;
                        }
                    }
                    $banners[] = [
                        'badge'       => trim((string) ($bBadges[$i] ?? '')),
                        'badge_theme' => ($bThemes[$i] ?? 'amber') === 'emerald' ? 'emerald' : 'amber',
                        'title'       => $title,
                        'cta_label'   => trim((string) ($bCtas[$i] ?? 'Learn More')),
                        'cta_anchor'  => trim((string) ($bAnchors[$i] ?? '#contact')),
                        'image'       => $imgPath,
                        'alignment'   => ($bAligns[$i] ?? 'left') === 'right' ? 'right' : 'left',
                    ];
                }

                $pillarsBannerImg = trim((string) $request->input('pillars_banner_image', ''));
                if ($request->hasFile('pillars_banner_file')) {
                    $uploaded = $this->uploadImage($request->file('pillars_banner_file'), 'pillars');
                    if ($uploaded) {
                        $pillarsBannerImg = $uploaded;
                    }
                }

                $pNums    = $request->input('pillar_number', []);
                $pTitles  = $request->input('pillar_title', []);
                $pSubs    = $request->input('pillar_subtitle', []);
                $pAnchors = $request->input('pillar_anchor', []);
                $pillars = [];
                foreach ($pTitles as $i => $pTitle) {
                    $pTitle = trim((string) $pTitle);
                    if ($pTitle === '') {
                        continue;
                    }
                    $pillars[] = [
                        'number'   => trim((string) ($pNums[$i] ?? sprintf('%02d', $i + 1))),
                        'title'    => $pTitle,
                        'subtitle' => trim((string) ($pSubs[$i] ?? '')),
                        'anchor'   => trim((string) ($pAnchors[$i] ?? '#contact')),
                    ];
                }

                $content->solutions_section = [
                    'enabled' => $request->has('solutions_enabled'),
                    'banners' => $banners,
                    'pillars_banner' => [
                        'eyebrow' => trim((string) $request->input('pillars_banner_eyebrow', 'Integrated Platform')),
                        'title'   => trim((string) $request->input('pillars_banner_title', 'Six Industrial Pillars')),
                        'image'   => $pillarsBannerImg,
                    ],
                    'pillars' => $pillars,
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'solutions'])
                    ->with('success', 'Solutions Banners ও Industrial Pillars সফলভাবে আপডেট হয়েছে!');

            case 'three_d':
                $content->three_d_section = [
                    'enabled'   => $request->has('three_d_enabled'),
                    'eyebrow'   => trim((string) $request->input('three_d_eyebrow', 'Interactive 3D Model')),
                    'title'     => trim((string) $request->input('three_d_title', 'Solar Plant & Centrifugal Irrigation')),
                    'hint_text' => trim((string) $request->input('three_d_hint_text', 'Drag to rotate 360°')),
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'three_d'])
                    ->with('success', 'Interactive 3D Model সেকশন সফলভাবে আপডেট হয়েছে!');

            case 'leadership':
                $sVals   = $request->input('stat_value', []);
                $sLabels = $request->input('stat_label', []);
                $stats = [];
                foreach ($sVals as $i => $val) {
                    $val = trim((string) $val);
                    if ($val !== '') {
                        $stats[] = [
                            'value' => $val,
                            'label' => trim((string) ($sLabels[$i] ?? '')),
                        ];
                    }
                }

                $lNames     = $request->input('leader_name', []);
                $lRoles     = $request->input('leader_role', []);
                $lPhotos    = $request->input('leader_photo', []);
                $lEmails    = $request->input('leader_email', []);
                $lLinkedins = $request->input('leader_linkedin', []);
                $lEdus      = $request->input('leader_education', []);
                $lBios      = $request->input('leader_bio', []);
                $lHighs     = $request->input('leader_highlights', []);
                $lFiles     = $request->file('leader_photo_file', []);

                $leaders = [];
                $lid = 1;
                foreach ($lNames as $i => $name) {
                    $name = trim((string) $name);
                    if ($name === '') {
                        continue;
                    }
                    $photoPath = trim((string) ($lPhotos[$i] ?? ''));
                    if (isset($lFiles[$i]) && $lFiles[$i]) {
                        $uploaded = $this->uploadImage($lFiles[$i], 'leader');
                        if ($uploaded) {
                            $photoPath = $uploaded;
                        }
                    }
                    $highlights = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($lHighs[$i] ?? '')))));

                    $leaders[] = [
                        'id'           => $lid++,
                        'name'         => $name,
                        'role'         => trim((string) ($lRoles[$i] ?? '')),
                        'photo'        => $photoPath,
                        'email'        => trim((string) ($lEmails[$i] ?? '')),
                        'linkedin_url' => trim((string) ($lLinkedins[$i] ?? '')),
                        'education'    => trim((string) ($lEdus[$i] ?? '')),
                        'bio'          => trim((string) ($lBios[$i] ?? '')),
                        'highlights'   => $highlights,
                    ];
                }

                $content->leadership_section = [
                    'enabled' => $request->has('leadership_enabled'),
                    'eyebrow' => trim((string) $request->input('leadership_eyebrow', 'Leadership')),
                    'title'   => trim((string) $request->input('leadership_title', 'Executive Team')),
                    'stats'   => $stats,
                    'leaders' => $leaders,
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'leadership'])
                    ->with('success', 'Leadership ও Market Stats সফলভাবে আপডেট হয়েছে!');

            case 'contact':
                $solChips = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('solution_chips', '')))));
                $capTiers = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('capacity_tiers', '')))));

                $content->contact_section = [
                    'enabled'             => $request->has('contact_enabled'),
                    'hq_badge'            => trim((string) $request->input('hq_badge', '')),
                    'title'               => trim((string) $request->input('contact_title', '')),
                    'subtitle'            => trim((string) $request->input('contact_subtitle', '')),
                    'sales_label'         => trim((string) $request->input('sales_label', '')),
                    'phones'              => trim((string) $request->input('phones', '')),
                    'email_label'         => trim((string) $request->input('email_label', 'Email')),
                    'email'               => trim((string) $request->input('email', '')),
                    'secondary_email'     => trim((string) $request->input('secondary_email', '')),
                    'address_short'       => trim((string) $request->input('address_short', '')),
                    'address_full'        => trim((string) $request->input('address_full', '')),
                    'office_hours'        => trim((string) $request->input('office_hours', '')),
                    'map_embed_url'       => trim((string) $request->input('map_embed_url', '')),
                    'map_directions_url'  => trim((string) $request->input('map_directions_url', '')),
                    'solution_chips'      => !empty($solChips) ? $solChips : ['Solar EPC', 'LONGi PV', 'Haier & BESS'],
                    'capacity_tiers'      => !empty($capTiers) ? $capTiers : ['< 100 kW', '100–500 kW', '500 kW – 2 MW', '2 MW+ Utility'],
                    'submit_button_label' => trim((string) $request->input('submit_button_label', 'Send Project Brief →')),
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'contact'])
                    ->with('success', 'Contact, Map ও Quote Form সেটিংস সফলভাবে আপডেট হয়েছে!');

            case 'footer':
                $fBadgeTexts  = $request->input('footer_badge_text', []);
                $fBadgeThemes = $request->input('footer_badge_theme', []);
                $badges = [];
                foreach ($fBadgeTexts as $i => $bt) {
                    $bt = trim((string) $bt);
                    if ($bt !== '') {
                        $badges[] = [
                            'text'  => $bt,
                            'theme' => ($fBadgeThemes[$i] ?? 'slate') === 'amber' ? 'amber' : 'slate',
                        ];
                    }
                }

                $c1Labels = $request->input('col1_label', []);
                $c1Urls   = $request->input('col1_url', []);
                $col1Links = [];
                foreach ($c1Labels as $i => $lbl) {
                    $lbl = trim((string) $lbl);
                    if ($lbl !== '') {
                        $col1Links[] = ['label' => $lbl, 'url' => trim((string) ($c1Urls[$i] ?? '#products'))];
                    }
                }

                $c2Labels = $request->input('col2_label', []);
                $c2Urls   = $request->input('col2_url', []);
                $col2Links = [];
                foreach ($c2Labels as $i => $lbl) {
                    $lbl = trim((string) $lbl);
                    if ($lbl !== '') {
                        $col2Links[] = ['label' => $lbl, 'url' => trim((string) ($c2Urls[$i] ?? '#solutions'))];
                    }
                }

                $content->footer_section = [
                    'summary' => trim((string) $request->input('footer_summary', '')),
                    'badges'  => $badges,
                    'social_links' => [
                        'facebook' => trim((string) $request->input('social_facebook', '')),
                        'linkedin' => trim((string) $request->input('social_linkedin', '')),
                        'whatsapp' => trim((string) $request->input('social_whatsapp', '')),
                        'email'    => trim((string) $request->input('social_email', '')),
                    ],
                    'col1_title'     => trim((string) $request->input('col1_title', 'Solar Hardware')),
                    'col1_links'     => $col1Links,
                    'col2_title'     => trim((string) $request->input('col2_title', 'Platform')),
                    'col2_links'     => $col2Links,
                    'copyright_text' => trim((string) $request->input('copyright_text', '')),
                    'vision_text'    => trim((string) $request->input('vision_text', '')),
                ];
                $content->save();

                return redirect()->route('webcontent.index', ['tab' => 'footer'])
                    ->with('success', 'Footer ও Social Links সফলভাবে আপডেট হয়েছে!');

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
                    'theme_color'                  => trim((string) $request->input('theme_color', '#020617')),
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
                    'schema_type'                  => trim((string) $request->input('schema_type', 'Organization')),
                    'schema_price_range'           => trim((string) $request->input('schema_price_range', '$$$')),
                    'schema_custom_json'           => trim((string) $request->input('schema_custom_json', '')),
                    'sitemap_enabled'              => $sitemapEnabled,
                    'robots_txt'                   => $robotsTxt,
                    'custom_head_scripts'          => trim((string) $request->input('custom_head_scripts', '')),
                    'custom_body_scripts'          => trim((string) $request->input('custom_body_scripts', '')),
                ]);
                $seo->save();

                // Sync core meta_title and meta_description back into brand_settings so both stay unified
                $brandSettings = $content->getSection('brand_settings');
                if ($seo->meta_title !== '') {
                    $brandSettings['meta_title'] = $seo->meta_title;
                }
                if ($seo->meta_description !== '') {
                    $brandSettings['meta_description'] = $seo->meta_description;
                }
                $content->brand_settings = $brandSettings;
                $content->save();

                // Sync public/robots.txt for global single-tenant root deployments
                if ($tenantId === null && trim($robotsTxt) !== '') {
                    try {
                        $robotsContent = rtrim($robotsTxt) . "\n";
                        if ($sitemapEnabled && !str_contains($robotsContent, 'Sitemap:')) {
                            $robotsContent .= 'Sitemap: ' . url('/sitemap.xml') . "\n";
                        }
                        file_put_contents(public_path('robots.txt'), $robotsContent);
                    } catch (\Throwable $e) {}
                }

                return redirect()->route('webcontent.index', ['tab' => 'seo'])
                    ->with('success', 'SEO Management সেটিংস সফলভাবে আপডেট ও সিঙ্ক হয়েছে!');
        }

        return back()->with('error', 'অবৈধ সেকশন নির্বাচন করা হয়েছে।');
    }

    public function resetDefaults()
    {
        $tenantId = $this->resolveTenantId();
        $content = WebContent::getActive($tenantId);
        $content->update(WebContent::getDefaults());

        $seo = WebSeoSetting::getActive($tenantId, $content);
        $seo->update(WebSeoSetting::getDefaults($content));

        return redirect()->route('webcontent.index')
            ->with('success', 'সমস্ত Website Content ও SEO Settings ডিফল্ট অবস্থায় রিসেট করা হয়েছে!');
    }

    public function updateEnquiryStatus(Request $request, $id)
    {
        WebEnquiry::ensureTableExists();
        $enquiry = WebEnquiry::findOrFail($id);
        $status = in_array($request->input('status'), ['new', 'contacted', 'quoted', 'closed'])
            ? $request->input('status')
            : 'contacted';
        $enquiry->status = $status;
        $enquiry->save();

        return redirect()->route('webcontent.index', ['tab' => 'enquiries'])
            ->with('success', 'Enquiry স্ট্যাটাস আপডেট করা হয়েছে!');
    }

    public function destroyEnquiry($id)
    {
        WebEnquiry::ensureTableExists();
        WebEnquiry::where('id', $id)->delete();

        return redirect()->route('webcontent.index', ['tab' => 'enquiries'])
            ->with('success', 'Enquiry টি ডিলিট করা হয়েছে।');
    }

    public function clearAnalytics()
    {
        WebVisit::ensureTableExists();
        $tenantId = $this->resolveTenantId();
        $q = WebVisit::query();
        if ($tenantId) {
            $q->where('tenant_id', $tenantId);
        }
        $q->delete();

        return redirect()->route('webcontent.index', ['tab' => 'analytics'])
            ->with('success', 'Website Analytics ভিজিটর লগ পরিষ্কার করা হয়েছে!');
    }
}
