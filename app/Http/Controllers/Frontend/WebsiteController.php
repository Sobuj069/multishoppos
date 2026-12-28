<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\WebContent;
use App\Models\WebEnquiry;
use App\Models\WebSeoSetting;
use App\Models\WebVisit;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    private function resolvePublicTenantId(): ?int
    {
        if (auth()->check() && !empty(auth()->user()->tenant_id)) {
            return (int) auth()->user()->tenant_id;
        }
        if (class_exists(\App\Services\TenantManager::class)) {
            try {
                $t = \App\Services\TenantManager::getTenant();
                if ($t && $t->id != 1) {
                    return (int) $t->id;
                }
            } catch (\Throwable $e) {}
        }
        return null;
    }

    /**
     * Root entry point (/): serves live website if enabled in WebContent, else redirects directly to Login (or Dashboard if logged in).
     */
    public function home(Request $request)
    {
        WebContent::ensureTableExists();
        $tenantId = $this->resolvePublicTenantId();
        $content = WebContent::getActive($tenantId);

        if (!$content->is_website_enabled) {
            if ($request->has('preview') && function_exists('can_manage_frontend_mode') && can_manage_frontend_mode()) {
                return $this->renderWebsite($content);
            }
            return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
        }

        WebVisit::recordVisit($request, $tenantId, '/');
        return $this->renderWebsite($content);
    }

    /**
     * Website direct route (/website): respects SuperAdmin ON/OFF switch (only Admin/SuperAdmin can preview with ?preview=1 when OFF).
     */
    public function preview(Request $request)
    {
        WebContent::ensureTableExists();
        $tenantId = $this->resolvePublicTenantId();
        $content = WebContent::getActive($tenantId);

        if (!$content->is_website_enabled) {
            if (!($request->has('preview') && function_exists('can_manage_frontend_mode') && can_manage_frontend_mode())) {
                return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
            }
        }

        if (!$request->has('preview')) {
            WebVisit::recordVisit($request, $tenantId, '/website');
        }
        return $this->renderWebsite($content);
    }

    private function renderWebsite(WebContent $content)
    {
        $seo        = WebSeoSetting::getActive($content->tenant_id, $content);
        $brand      = $content->getSection('brand_settings');
        $hero       = $content->getSection('hero_section');
        $partners   = $content->getSection('partners_section');
        $productsCfg = $content->getSection('products_section');
        $solutions  = $content->getSection('solutions_section');
        $threeD     = $content->getSection('three_d_section');
        $leadership = $content->getSection('leadership_section');
        $contact    = $content->getSection('contact_section');
        $footer     = $content->getSection('footer_section');

        // Build unified product catalog (Custom Showcase, Live Inventory, or Both)
        $sourceMode = $productsCfg['source_mode'] ?? 'both';
        $showPrice  = !empty($productsCfg['show_price']);
        $showStock  = !empty($productsCfg['show_stock_badge']);

        $catalogProducts = [];
        $categorySet = [];

        // 1. Custom showcase products from WebContent
        if (in_array($sourceMode, ['custom', 'both'])) {
            foreach (($productsCfg['items'] ?? []) as $idx => $item) {
                $cat = trim((string) ($item['category'] ?? 'General'));
                if ($cat !== '') {
                    $categorySet[$cat] = true;
                }
                $img = trim((string) ($item['image'] ?? ''));
                $imgUrl = $this->resolveAssetUrl($img);

                $catalogProducts[] = [
                    'id'               => 'custom_' . ($item['id'] ?? ($idx + 1)),
                    'slug'             => \Illuminate\Support\Str::slug(($item['name'] ?? 'product') . '-' . ($idx + 1)),
                    'name'             => $item['name'] ?? 'Product',
                    'model_code'       => $item['model_code'] ?? '',
                    'brand'            => $item['brand'] ?: ($brand['company_name'] ?? 'Official'),
                    'partnership_tier' => $item['partnership_tier'] ?? 'Strategic Partner',
                    'category'         => $cat ?: 'General',
                    'power_rating'     => $item['power_rating'] ?? '',
                    'summary'          => $item['summary'] ?? '',
                    'image'            => $imgUrl ?: asset('images/webcontent/solar/hero-solar-plant.jpg'),
                    'quote_solution'   => $item['quote_solution'] ?? ($contact['solution_chips'][0] ?? 'Solar EPC'),
                    'specs'            => is_array($item['specs'] ?? null) ? $item['specs'] : [],
                    'source'           => 'custom',
                ];
            }
        }

        // 2. Live Inventory Products from POS database (Strictly scoped to this website's tenant branches!)
        if (in_array($sourceMode, ['inventory', 'both'])) {
            try {
                $siteTenantId = $content->tenant_id;
                $siteBranchIds = \App\Models\Branch::withoutGlobalScopes()
                    ->when(!empty($siteTenantId), fn ($q) => $q->where('tenant_id', $siteTenantId))
                    ->when(empty($siteTenantId), fn ($q) => $q->where(fn ($sq) => $sq->whereNull('tenant_id')->orWhere('tenant_id', 1)))
                    ->pluck('id')
                    ->toArray();

                $siteProductIds = !empty($siteBranchIds)
                    ? \App\Models\BranchProduct::whereIn('branch_id', $siteBranchIds)->pluck('product_id')->unique()->toArray()
                    : [];

                $invQuery = Product::with(['category', 'brand', 'warranty'])
                    ->where('status', 1)
                    ->whereIn('id', !empty($siteProductIds) ? $siteProductIds : [0])
                    ->orderBy('id', 'desc')
                    ->take(24);

                $invProducts = $invQuery->get();
                foreach ($invProducts as $p) {
                    $catName = $p->category?->name ?: 'Inventory Hardware';
                    $brandName = $p->brand?->name ?: ($brand['company_name'] ?? 'In-Stock');
                    $categorySet[$catName] = true;

                    $imgUrl = '';
                    if (!empty($p->images) && file_exists(public_path('uploads/products/' . $p->images))) {
                        $imgUrl = asset('uploads/products/' . $p->images);
                    } elseif (!empty($p->images) && str_starts_with($p->images, 'http')) {
                        $imgUrl = $p->images;
                    }

                    $priceVal = (float) ($p->selling_price ?? 0);
                    $ratingLine = $showPrice && $priceVal > 0
                        ? '৳ ' . number_format($priceVal, 0) . ($p->code ? ' • ' . $p->code : '')
                        : ($p->code ?: 'In-Stock Hardware');

                    $specs = [
                        ['label' => 'SKU / Model', 'value' => $p->code ?: ('PRD-' . $p->id)],
                        ['label' => 'Category',    'value' => $catName],
                    ];
                    if ($showPrice && $priceVal > 0) {
                        $specs[] = ['label' => 'Unit Price', 'value' => '৳ ' . number_format($priceVal, 2)];
                    } else {
                        $specs[] = ['label' => 'Brand', 'value' => $brandName];
                    }
                    $specs[] = [
                        'label' => 'Warranty / Status',
                        'value' => $p->warranty?->name ?: ($showStock ? 'Available in Stock' : 'On Order'),
                    ];

                    $catalogProducts[] = [
                        'id'               => 'inv_' . $p->id,
                        'slug'             => \Illuminate\Support\Str::slug($p->name . '-' . $p->id),
                        'name'             => $p->name,
                        'model_code'       => $p->code ?: ('SKU-' . $p->id),
                        'brand'            => $brandName,
                        'partnership_tier' => $showStock ? 'Live Inventory' : 'Authorized Supply',
                        'category'         => $catName,
                        'power_rating'     => $ratingLine,
                        'summary'          => trim(strip_tags((string) ($p->description ?? ''))) ?: ($p->name . ' — available directly from our inventory warehouse with full support and supply guarantee.'),
                        'image'            => $imgUrl ?: asset('images/webcontent/solar/product-panel.jpg'),
                        'quote_solution'   => $contact['solution_chips'][0] ?? 'Solar EPC',
                        'specs'            => $specs,
                        'source'           => 'inventory',
                    ];
                }
            } catch (\Throwable $e) {
                // Keep custom products rendering safely if DB unavailable
            }
        }

        // Preserve user-configured category order first, then append any extra inventory categories
        $configuredCats = is_array($productsCfg['categories'] ?? null) ? $productsCfg['categories'] : [];
        $catalogCategories = [];
        foreach ($configuredCats as $cc) {
            if (isset($categorySet[$cc])) {
                $catalogCategories[] = $cc;
                unset($categorySet[$cc]);
            }
        }
        foreach (array_keys($categorySet) as $extraCat) {
            $catalogCategories[] = $extraCat;
        }

        // Resolve logo and section images cleanly
        $brand['logo_url'] = $this->resolveAssetUrl($brand['logo_path'] ?? '');
        $hero['hero_image_url'] = $this->resolveAssetUrl($hero['hero_image'] ?? '');

        if (!empty($solutions['banners']) && is_array($solutions['banners'])) {
            foreach ($solutions['banners'] as &$b) {
                $b['image_url'] = $this->resolveAssetUrl($b['image'] ?? '');
            }
            unset($b);
        }
        if (!empty($solutions['pillars_banner'])) {
            $solutions['pillars_banner']['image_url'] = $this->resolveAssetUrl($solutions['pillars_banner']['image'] ?? '');
        }
        if (!empty($leadership['leaders']) && is_array($leadership['leaders'])) {
            foreach ($leadership['leaders'] as &$l) {
                $l['slug'] = \Illuminate\Support\Str::slug($l['name'] ?? 'leader');
                $l['photo_url'] = $this->resolveAssetUrl($l['photo'] ?? '');
                $l['photo'] = $l['photo_url'] ?: asset('images/webcontent/logo.png');
            }
            unset($l);
        }

        $ogImageUrl = $this->resolveAssetUrl($seo->og_image ?? '') ?: ($hero['hero_image_url'] ?: asset('images/webcontent/solar/hero-solar-plant.jpg'));
        $twitterImageUrl = $this->resolveAssetUrl($seo->twitter_image ?? '') ?: $ogImageUrl;

        return view('website.index', compact(
            'content',
            'seo',
            'ogImageUrl',
            'twitterImageUrl',
            'brand',
            'hero',
            'partners',
            'productsCfg',
            'catalogProducts',
            'catalogCategories',
            'solutions',
            'threeD',
            'leadership',
            'contact',
            'footer'
        ));
    }

    /**
     * Dynamic XML Sitemap (/sitemap.xml) driven by WebSeoSetting & WebContent.
     */
    public function sitemapXml(Request $request)
    {
        WebContent::ensureTableExists();
        $tenantId = $this->resolvePublicTenantId();
        $content = WebContent::getActive($tenantId);
        $seo = WebSeoSetting::getActive($tenantId, $content);

        if (!$seo->sitemap_enabled) {
            abort(404);
        }

        WebVisit::recordVisit($request, $tenantId, '/sitemap.xml');

        $baseUrl = rtrim($seo->canonical_url ?: url('/'), '/');
        $lastmod = ($content->updated_at ?? now())->toAtomString();
        $hero = $content->getSection('hero_section');
        $heroImg = $this->resolveAssetUrl($hero['hero_image'] ?? '') ?: asset('images/webcontent/solar/hero-solar-plant.jpg');

        $urls = [
            ['loc' => $baseUrl . '/',           'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/#products',  'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/#solutions', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => $baseUrl . '/#solar-twin','priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/#leadership','priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => $baseUrl . '/#contact',   'priority' => '0.9', 'changefreq' => 'monthly'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . $lastmod . "</lastmod>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            if ($u['priority'] === '1.0') {
                $xml .= "    <image:image>\n";
                $xml .= '      <image:loc>' . e($heroImg) . "</image:loc>\n";
                $xml .= "    </image:image>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Dynamic robots.txt endpoint (/website/robots.txt and /robots.txt fallback).
     */
    public function robotsTxt()
    {
        WebContent::ensureTableExists();
        $tenantId = $this->resolvePublicTenantId();
        $content = WebContent::getActive($tenantId);
        $seo = WebSeoSetting::getActive($tenantId, $content);

        $txt = trim((string) ($seo->robots_txt ?: "User-agent: *\nAllow: /"));
        if ($seo->sitemap_enabled && !str_contains($txt, 'Sitemap:')) {
            $txt .= "\nSitemap: " . url('/sitemap.xml');
        }

        return response($txt . "\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    private function resolveAssetUrl(?string $path): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }
        return asset(ltrim($path, '/'));
    }

    /**
     * Handle Quote / Project Brief AJAX submission from #contact section.
     */
    public function submitEnquiry(Request $request)
    {
        WebEnquiry::ensureTableExists();

        $validated = $request->validate([
            'interest'           => 'nullable|string|max:120',
            'estimated_capacity' => 'nullable|string|max:120',
            'name'               => 'required|string|max:150',
            'email'              => 'required|email|max:150',
            'company'            => 'nullable|string|max:180',
            'phone'              => 'nullable|string|max:50',
            'message'            => 'required|string|max:3000',
        ]);

        $attribution = $request->hasSession() ? ($request->session()->get('web_visit_attribution') ?: []) : [];

        $enquiry = WebEnquiry::create([
            'tenant_id'          => $this->resolvePublicTenantId(),
            'interest'           => $validated['interest'] ?? 'General Inquiry',
            'estimated_capacity' => $validated['estimated_capacity'] ?? '',
            'name'               => $validated['name'],
            'email'              => $validated['email'],
            'company'            => $validated['company'] ?? null,
            'phone'              => $validated['phone'] ?? null,
            'message'            => $validated['message'],
            'status'             => 'new',
            'source_channel'     => $attribution['source_channel'] ?? 'Direct',
            'source_name'        => $attribution['source_name'] ?? 'Direct',
            'referrer_domain'    => $attribution['referrer_domain'] ?? null,
            'utm_source'         => $attribution['utm_source'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'id'      => $enquiry->id,
            'message' => 'Thank you! Your project brief has been received. Our engineering desk will contact you shortly.',
        ]);
    }
}
