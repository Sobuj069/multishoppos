<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProduct;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SaasTenant;
use App\Models\SubCategory;
use App\Models\WebContent;
use App\Models\WebEnquiry;
use App\Models\WebSeoSetting;
use App\Models\WebVisit;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WebsiteController extends Controller
{
    /**
     * All 12 studio-grade tech product images stored locally in public/images/techstore/products/.
     */
    private const FALLBACK_PRODUCT_IMAGES = [
        'images/techstore/products/nt-ap-mba13m4.jpg',
        'images/techstore/products/nt-as-zg14oled.jpg',
        'images/techstore/products/nt-as-pa279crv.jpg',
        'images/techstore/products/nt-sm-odg627.jpg',
        'images/techstore/products/nt-ap-ip16p256.jpg',
        'images/techstore/products/nt-sm-s25u512.jpg',
        'images/techstore/products/nt-amd-9800x3d.jpg',
        'images/techstore/products/nt-sm-990p2t.jpg',
        'images/techstore/products/nt-lg-mxm3s.jpg',
        'images/techstore/products/nt-lg-mxmech.jpg',
        'images/techstore/products/nt-sn-xm5blk.jpg',
        'images/techstore/products/nt-ap-app2usbc.jpg',
    ];

    /**
     * Resolve which tenant's storefront is being requested.
     * Priority:
     * 1. Explicit /store/{slug} or ?store={slug}
     * 2. Custom domain or subdomain matched via SaasTenant
     * 3. Active public store session (when browsing /shop*, /shop/product/*, /shop/cart, /shop/checkout after entering /store/{slug})
     * 4. Impersonated tenant or logged-in merchant user's tenant_id
     * 5. null -> Global Platform Root Store (SM Cloud IT)
     */
    private function resolvePublicTenant(Request $request, ?string $explicitSlug = null, bool $allowSessionStore = true): array
    {
        $tenant = null;

        // 1. Explicit slug (/store/{slug} or ?store={slug})
        $slug = trim((string) ($explicitSlug ?: $request->query('store', '')));
        if ($slug !== '') {
            $tenant = SaasTenant::where('domain_slug', $slug)->first();
            if ($tenant) {
                if ($request->hasSession()) {
                    $request->session()->put('public_store_tenant_id', (int) $tenant->id);
                    $request->session()->put('public_store_slug', $tenant->domain_slug);
                }
                return ['tenant_id' => (int) $tenant->id, 'tenant' => $tenant, 'explicit_invalid' => false];
            }
            return ['tenant_id' => null, 'tenant' => null, 'explicit_invalid' => true];
        }

        // 2. Host / Custom Domain / Subdomain resolution
        try {
            $host = strtolower((string) $request->getHost());
            $appHost = strtolower((string) (parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST) ?? 'localhost'));
            if ($host !== '' && $host !== $appHost && $host !== 'localhost' && $host !== '127.0.0.1') {
                $hostTenant = SaasTenant::where('custom_domain', $host)->first();
                if (!$hostTenant && str_contains($host, '.' . $appHost)) {
                    $sub = str_replace('.' . $appHost, '', $host);
                    $hostTenant = SaasTenant::where('domain_slug', $sub)->first();
                }
                if ($hostTenant) {
                    return ['tenant_id' => (int) $hostTenant->id, 'tenant' => $hostTenant, 'explicit_invalid' => false];
                }
            }
        } catch (\Throwable $e) {
        }

        // 3. Session-locked merchant storefront (while navigating /shop, /shop/cart, /shop/checkout)
        if ($allowSessionStore && $request->hasSession() && $request->session()->has('public_store_tenant_id')) {
            $sTid = (int) $request->session()->get('public_store_tenant_id');
            if ($sTid > 0) {
                $sTenant = SaasTenant::find($sTid);
                if ($sTenant) {
                    return ['tenant_id' => (int) $sTenant->id, 'tenant' => $sTenant, 'explicit_invalid' => false];
                }
            }
        }

        // 4. Logged-in merchant or SuperAdmin impersonating a merchant
        if (TenantManager::isImpersonating() && session('saas_active_tenant_id')) {
            $impTenant = SaasTenant::find((int) session('saas_active_tenant_id'));
            if ($impTenant) {
                return ['tenant_id' => (int) $impTenant->id, 'tenant' => $impTenant, 'explicit_invalid' => false];
            }
        }
        if (auth()->check()) {
            $u = auth()->user();
            $uTid = !empty($u->tenant_id) ? (int) $u->tenant_id : null;
            if (!$uTid && !($u->isSuperAdmin() || (int) $u->id === 1)) {
                $rawBid = $u->getRawOriginal('branch_id');
                if ($rawBid) {
                    $bTid = DB::table('branches')->where('id', $rawBid)->value('tenant_id');
                    if (!empty($bTid)) {
                        $uTid = (int) $bTid;
                    }
                }
            }
            if ($uTid) {
                $uTenant = SaasTenant::find($uTid);
                if ($uTenant) {
                    return ['tenant_id' => (int) $uTenant->id, 'tenant' => $uTenant, 'explicit_invalid' => false];
                }
            }
        }

        return ['tenant_id' => null, 'tenant' => null, 'explicit_invalid' => false];
    }

    /**
     * Gatekeeper: verifies SuperAdmin Merchant Website Permission AND merchant's own ON/OFF website switch.
     */
    private function checkWebsiteAccess(Request $request, ?SaasTenant $tenant, WebContent $content)
    {
        // 1. If this request targets a specific SaaS Merchant, SuperAdmin MUST have granted Website Permission!
        if ($tenant !== null) {
            if (!$tenant->hasWebsitePermission() || in_array($tenant->status, ['suspended', 'cancelled'], true)) {
                return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
            }
        }

        // 2. Check the store's own ON/OFF live switch
        if (!$content->is_website_enabled) {
            $canPreview = false;
            if ($request->has('preview') && auth()->check()) {
                $u = auth()->user();
                if ($u->isSuperAdmin() || (int) $u->id === 1) {
                    $canPreview = true;
                } elseif ($tenant !== null && (int) $u->tenant_id === (int) $tenant->id && (int) $u->role_id === 1) {
                    $canPreview = true;
                }
            }
            if (!$canPreview) {
                return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
            }
        }

        return null;
    }

    /**
     * Resolve active tenant branches & scoped product IDs strictly for multi-tenant isolation.
     */
    private function resolveStoreScope(?int $tenantId): array
    {
        $branchIds = [];
        try {
            $branchIds = Branch::withoutGlobalScopes()
                ->when(!empty($tenantId), fn ($q) => $q->where('tenant_id', $tenantId))
                ->when(empty($tenantId), fn ($q) => $q->where(fn ($sq) => $sq->whereNull('tenant_id')->orWhere('tenant_id', 1)))
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->toArray();
        } catch (\Throwable $e) {
            $branchIds = [];
        }

        $primaryBranchId = $branchIds[0] ?? 1;
        $productIds = null;

        try {
            if (!empty($branchIds)) {
                $bpIds = BranchProduct::whereIn('branch_id', $branchIds)
                    ->pluck('product_id')
                    ->unique()
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->toArray();

                if (!empty($bpIds)) {
                    $productIds = $bpIds;
                } elseif (!empty($tenantId)) {
                    $productIds = [0];
                }
            } elseif (!empty($tenantId)) {
                $productIds = [0];
            }
        } catch (\Throwable $e) {
            $productIds = !empty($tenantId) ? [0] : null;
        }

        return [
            'tenant_id'         => $tenantId,
            'branch_ids'        => $branchIds,
            'primary_branch_id' => $primaryBranchId,
            'product_ids'       => $productIds,
        ];
    }

    /**
     * Base Eloquent query for storefront-visible products in the current tenant scope.
     */
    private function baseProductQuery(array $scope)
    {
        $q = Product::with(['category', 'subCategory', 'brand', 'warranty', 'product_variations.color', 'product_variations.size'])
            ->where(function ($sq) {
                $sq->where('status', 1)->orWhereNull('status');
            })
            ->where(function ($sq) {
                $sq->where('is_service', 0)->orWhereNull('is_service');
            });

        if (is_array($scope['product_ids'])) {
            $q->whereIn('id', !empty($scope['product_ids']) ? $scope['product_ids'] : [0]);
        }

        return $q;
    }

    /**
     * Resolve product image URL ONLY if an actual valid image file exists on disk (or external URL).
     */
    private function resolveExistingProductImage(?string $image): ?string
    {
        $image = trim((string) $image);
        if ($image === '' || stripos($image, 'no-image') !== false || stripos($image, 'no_image') !== false || stripos($image, 'default') !== false) {
            return null;
        }
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, 'data:')) {
            return $image;
        }
        $clean = ltrim($image, '/');
        $candidates = [
            'uploads/products/' . $clean,
            'uploads/product/' . $clean,
            'uploads/variations/' . $clean,
            'storage/' . $clean,
            $clean,
        ];
        foreach ($candidates as $rel) {
            if (is_file(public_path($rel))) {
                return asset($rel);
            }
        }
        return null;
    }

    /**
     * Smart studio fallback image picker: matches product name/category/brand to crisp local tech photos
     * so ZERO product cards ever appear blank or broken!
     */
    private function smartFallbackProductImage(int $productId, string $name = '', string $category = '', string $brand = ''): string
    {
        $hay = strtolower($name . ' ' . $category . ' ' . $brand);

        if (preg_match('/macbook|thinkpad|ideapad|vivobook|zenbook|laptop|notebook|probook|elitebook|inspiron|pavilion|nitro|rog|zephyrus/', $hay)) {
            return asset(($productId % 2 === 0) ? 'images/techstore/products/nt-ap-mba13m4.jpg' : 'images/techstore/products/nt-as-zg14oled.jpg');
        }
        if (preg_match('/\btv\b|smart\s*tv|led\s*tv|oled|monitor|display|screen|32"|43"|50"|55"|24"|27"|m32|m43|m24/', $hay)) {
            return asset(($productId % 2 === 0) ? 'images/techstore/products/nt-as-pa279crv.jpg' : 'images/techstore/products/nt-sm-odg627.jpg');
        }
        if (preg_match('/iphone|galaxy|redmi|xiaomi|oppo|vivo|realme|oneplus|pixel|phone|mobile|smartphone|tab|ipad/', $hay)) {
            return asset(($productId % 2 === 0) ? 'images/techstore/products/nt-ap-ip16p256.jpg' : 'images/techstore/products/nt-sm-s25u512.jpg');
        }
        if (preg_match('/mouse|logitech|mx\s*master|touchpad/', $hay)) {
            return asset('images/techstore/products/nt-lg-mxm3s.jpg');
        }
        if (preg_match('/keyboard|mechanical|keycap|pos|barcode|printer|scanner/', $hay)) {
            return asset('images/techstore/products/nt-lg-mxmech.jpg');
        }
        if (preg_match('/headphone|headset|speaker|soundbar|sony|xm5|mic|audio/', $hay)) {
            return asset('images/techstore/products/nt-sn-xm5blk.jpg');
        }
        if (preg_match('/airpod|earbud|tws|watch|smartwatch|charger|adapter|cable|powerbank/', $hay)) {
            return asset('images/techstore/products/nt-ap-app2usbc.jpg');
        }
        if (preg_match('/ssd|nvme|hdd|ram|memory|storage|pendrive|router|switch|wifi|modem/', $hay)) {
            return asset('images/techstore/products/nt-sm-990p2t.jpg');
        }
        if (preg_match('/ryzen|intel|core\s*i|cpu|processor|motherboard|gpu|rtx|gtx|vga|desktop|pc|casing|ups|fridge|refrigerator|ac|inverter/', $hay)) {
            return asset('images/techstore/products/nt-amd-9800x3d.jpg');
        }

        // Deterministic spread across all 12 crisp studio photos so catalog always looks vibrant & varied
        $idx = abs($productId) % count(self::FALLBACK_PRODUCT_IMAGES);
        return asset(self::FALLBACK_PRODUCT_IMAGES[$idx]);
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
     * Hydrate a collection of Product models with O(1) batch stock, normalized pricing, badges & guaranteed crisp images.
     */
    private function hydrateProducts(Collection $products, array $scope, array $productsCfg = []): Collection
    {
        if ($products->isEmpty()) {
            return collect();
        }

        $ids = $products->pluck('id')->all();
        $branchId = $scope['primary_branch_id'] ?? 1;

        if (function_exists('preload_product_stock_batch')) {
            try {
                preload_product_stock_batch($ids, $branchId);
            } catch (\Throwable $e) {
            }
        }

        $emiMonths = max(3, (int) ($productsCfg['emi_months'] ?? 12));

        return $products->map(function (Product $p) use ($branchId, $emiMonths) {
            $stock = 0;
            try {
                if (function_exists('product_fake_stock_val')) {
                    $stock = (int) round((float) product_fake_stock_val($p, $branchId));
                }
            } catch (\Throwable $e) {
                $stock = 0;
            }
            if ($stock <= 0 && (int) ($p->main_qty ?? 0) > 0) {
                $stock = (int) $p->main_qty;
            }

            $regularPrice = max(0, (float) ($p->selling_price ?? 0));
            $disPrice     = max(0, (float) ($p->dis_selling_price ?? 0));

            if ($disPrice > 0 && $regularPrice > 0 && $disPrice < $regularPrice) {
                $salePrice    = $disPrice;
                $comparePrice = $regularPrice;
                $discountPct  = (int) round((($regularPrice - $disPrice) / $regularPrice) * 100);
                $savings      = round($regularPrice - $disPrice);
            } else {
                $salePrice    = $regularPrice > 0 ? $regularPrice : $disPrice;
                $comparePrice = null;
                $discountPct  = 0;
                $savings      = 0;
            }

            $thumb = $this->resolveExistingProductImage($p->images);
            $gallery = [];
            if ($thumb) {
                $gallery[] = $thumb;
            }
            foreach ((array) ($p->gallery_images ?? []) as $gImg) {
                $u = $this->resolveExistingProductImage(is_string($gImg) ? $gImg : '');
                if ($u && !in_array($u, $gallery, true)) {
                    $gallery[] = $u;
                }
            }
            if ($p->relationLoaded('product_variations')) {
                foreach ($p->product_variations as $pv) {
                    if (!empty($pv->image)) {
                        $u = $this->resolveExistingProductImage($pv->image);
                        if ($u && !in_array($u, $gallery, true)) {
                            $gallery[] = $u;
                        }
                    }
                }
            }

            // Guarantee EVERY product has a crisp studio product image!
            if (!$thumb) {
                $thumb = !empty($gallery)
                    ? $gallery[0]
                    : $this->smartFallbackProductImage(
                        (int) $p->id,
                        (string) ($p->name ?? ''),
                        (string) ($p->category?->name ?? ''),
                        (string) ($p->brand?->name ?? '')
                    );
            }
            if (empty($gallery)) {
                $gallery[] = $thumb;
            }

            $warrantyText = 'Official Brand Warranty';
            if ($p->relationLoaded('warranty') && $p->warranty && !empty($p->warranty->name)) {
                $warrantyText = $p->warranty->name;
            } elseif (!empty($p->has_warranty) && !empty($p->warranty_value)) {
                $warrantyText = trim($p->warranty_value . ' ' . ($p->warranty_unit ?? 'Months') . ' Warranty');
            }

            $sku = trim((string) ($p->code ?: ($p->barcode ?: ('SMC-' . $p->id))));
            $descPlain = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($p->description ?? ''))));

            $p->store_stock        = $stock;
            $p->store_in_stock     = $stock > 0;
            $p->store_price        = $salePrice;
            $p->store_compare      = $comparePrice;
            $p->store_discount_pct = $discountPct;
            $p->store_savings      = $savings;
            $p->store_emi_monthly  = $salePrice > 0 ? (int) ceil($salePrice / $emiMonths) : 0;
            $p->store_emi_months   = $emiMonths;
            $p->store_thumb        = $thumb;
            $p->store_gallery      = $gallery;
            $p->store_sku          = $sku;
            $p->store_warranty     = $warrantyText;
            $p->store_excerpt      = Str::limit($descPlain ?: ($p->name . ' — authentic hardware with official warranty & fast nationwide delivery.'), 160);
            $p->store_url          = route('store.product', $p->id);

            return $p;
        });
    }

    /**
     * Build shared storefront layout data (strictly partitioned per merchant).
     */
    private function buildSharedStoreData(Request $request, WebContent $content, array $scope, ?SaasTenant $activeTenant = null): array
    {
        $seo         = WebSeoSetting::getActive($content->tenant_id, $content);
        $brand       = $content->getSection('brand_settings');
        $hero        = $content->getSection('hero_section');
        $partners    = $content->getSection('partners_section');
        $productsCfg = $content->getSection('products_section');
        $solutions   = $content->getSection('solutions_section');
        $leadership  = $content->getSection('leadership_section');
        $contact     = $content->getSection('contact_section');
        $footer      = $content->getSection('footer_section');

        // Resolve logo URL: Merchant's WebContent logo -> Merchant's Branch logo -> (Root only) System logo
        $logoUrl = $this->resolveAssetUrl($brand['logo_path'] ?? '');
        if ($logoUrl === '' && empty($scope['tenant_id']) && function_exists('get_setting')) {
            try {
                $sysLogo = trim((string) get_setting('system_logo'));
                if ($sysLogo !== '' && is_file(public_path('uploads/logo/' . $sysLogo))) {
                    $logoUrl = asset('uploads/logo/' . $sysLogo);
                }
            } catch (\Throwable $e) {
            }
        }
        $brand['logo_url'] = $logoUrl;

        // Store Home URL (points back to /store/{slug} for merchant stores, or / for root/custom domain)
        $storeHomeUrl = $activeTenant ? $activeTenant->storefront_url : route('home');

        // Build real DB navigation categories strictly scoped to THIS merchant's products
        $navCategories = collect();
        try {
            $scopedQuery = Product::query()
                ->where(fn ($q) => $q->where('status', 1)->orWhereNull('status'))
                ->where(fn ($q) => $q->where('is_service', 0)->orWhereNull('is_service'));

            if (is_array($scope['product_ids'])) {
                $scopedQuery->whereIn('id', !empty($scope['product_ids']) ? $scope['product_ids'] : [0]);
            }

            $catProductRows = $scopedQuery
                ->select('id', 'name', 'category_id', 'sub_category_id', 'brand_id', 'images')
                ->get();

            $catCounts = [];
            $catBrandIds = [];
            $catSampleImg = [];
            $catSampleName = [];
            foreach ($catProductRows as $row) {
                $cid = (int) ($row->category_id ?? 0);
                if ($cid <= 0) {
                    continue;
                }
                $catCounts[$cid] = ($catCounts[$cid] ?? 0) + 1;
                if (!empty($row->brand_id)) {
                    $catBrandIds[$cid][(int) $row->brand_id] = true;
                }
                if (empty($catSampleName[$cid])) {
                    $catSampleName[$cid] = (string) ($row->name ?? '');
                }
                if (empty($catSampleImg[$cid]) && !empty($row->images)) {
                    $img = $this->resolveExistingProductImage($row->images);
                    if ($img) {
                        $catSampleImg[$cid] = $img;
                    }
                }
            }

            $activeCatIds = array_keys($catCounts);
            if (!empty($activeCatIds)) {
                $allSubs = SubCategory::whereIn('category_id', $activeCatIds)->get()->groupBy('category_id');
                $allBrandIds = [];
                foreach ($catBrandIds as $bMap) {
                    foreach (array_keys($bMap) as $bid) {
                        $allBrandIds[$bid] = true;
                    }
                }
                $brandMap = !empty($allBrandIds)
                    ? Brand::whereIn('id', array_keys($allBrandIds))->get()->keyBy('id')
                    : collect();

                $navCategories = Category::whereIn('id', $activeCatIds)
                    ->orderBy('name')
                    ->get()
                    ->map(function (Category $cat) use ($catCounts, $catBrandIds, $catSampleImg, $catSampleName, $allSubs, $brandMap) {
                        $cat->store_count = $catCounts[$cat->id] ?? 0;
                        $cat->store_subs  = $allSubs->get($cat->id, collect());
                        $cat->store_brands = collect(array_keys($catBrandIds[$cat->id] ?? []))
                            ->map(fn ($bid) => $brandMap->get($bid))
                            ->filter()
                            ->values();
                        $cat->store_thumb = $catSampleImg[$cat->id]
                            ?? $this->smartFallbackProductImage((int) $cat->id, $catSampleName[$cat->id] ?? '', (string) $cat->name);
                        return $cat;
                    })
                    ->sortByDesc('store_count')
                    ->values();
            }
        } catch (\Throwable $e) {
            $navCategories = collect();
        }

        $cartData    = $this->buildCartPayload($request, $scope, $brand, $productsCfg);
        $wishlistIds = array_values(array_map('intval', (array) $request->session()->get($this->sessionKey($scope, 'wishlist'), [])));
        $compareIds  = array_values(array_map('intval', (array) $request->session()->get($this->sessionKey($scope, 'compare'), [])));

        $ogImageUrl      = $this->resolveAssetUrl($seo->og_image ?? '') ?: asset('images/techstore/banners/hero-gaming.jpg');
        $twitterImageUrl = $this->resolveAssetUrl($seo->twitter_image ?? '') ?: $ogImageUrl;

        return compact(
            'content',
            'activeTenant',
            'storeHomeUrl',
            'seo',
            'ogImageUrl',
            'twitterImageUrl',
            'brand',
            'hero',
            'partners',
            'productsCfg',
            'solutions',
            'leadership',
            'contact',
            'footer',
            'navCategories',
            'cartData',
            'wishlistIds',
            'compareIds'
        );
    }

    private function sessionKey(array $scope, string $suffix): string
    {
        $tid = $scope['tenant_id'] ?: 'root';
        return "smcloud_store_{$tid}_{$suffix}";
    }

    private function buildCartPayload(Request $request, array $scope, array $brand, array $productsCfg): array
    {
        $rawCart = (array) $request->session()->get($this->sessionKey($scope, 'cart'), []);
        if (empty($rawCart)) {
            return [
                'count'            => 0,
                'subtotal'         => 0,
                'shipping'         => 0,
                'total'            => 0,
                'free_threshold'   => (float) ($brand['free_shipping_threshold'] ?? 50000),
                'shipping_dhaka'   => (float) ($brand['shipping_dhaka'] ?? 120),
                'shipping_outside' => (float) ($brand['shipping_outside'] ?? 250),
                'items'            => [],
            ];
        }

        $productIds = array_map('intval', array_keys($rawCart));
        $products = $this->baseProductQuery($scope)
            ->whereIn('id', $productIds)
            ->get();
        $hydrated = $this->hydrateProducts($products, $scope, $productsCfg)->keyBy('id');

        $items = [];
        $subtotal = 0.0;
        $totalQty = 0;

        foreach ($rawCart as $pid => $entry) {
            $pid = (int) $pid;
            $p = $hydrated->get($pid);
            if (!$p) {
                continue;
            }
            $qty = max(1, (int) (is_array($entry) ? ($entry['qty'] ?? 1) : $entry));
            $variantLabel = is_array($entry) ? trim((string) ($entry['variant'] ?? '')) : '';
            $unitPrice = (float) $p->store_price;
            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;
            $totalQty += $qty;

            $items[] = [
                'id'         => $p->id,
                'name'       => $p->name,
                'variant'    => $variantLabel,
                'sku'        => $p->store_sku,
                'price'      => $unitPrice,
                'quantity'   => $qty,
                'stock'      => max($p->store_stock, $qty),
                'line_total' => $lineTotal,
                'thumbnail'  => $p->store_thumb,
                'url'        => $p->store_url,
            ];
        }

        $freeThreshold = (float) ($brand['free_shipping_threshold'] ?? 50000);
        $dhakaShip     = (float) ($brand['shipping_dhaka'] ?? 120);
        $outsideShip   = (float) ($brand['shipping_outside'] ?? 250);
        $shipping      = ($subtotal > 0 && ($freeThreshold <= 0 || $subtotal < $freeThreshold)) ? $dhakaShip : 0.0;

        return [
            'count'            => $totalQty,
            'subtotal'         => $subtotal,
            'shipping'         => $shipping,
            'total'            => $subtotal + $shipping,
            'free_threshold'   => $freeThreshold,
            'shipping_dhaka'   => $dhakaShip,
            'shipping_outside' => $outsideShip,
            'items'            => $items,
        ];
    }

    /**
     * Root entry point (/).
     */
    public function home(Request $request)
    {
        WebContent::ensureTableExists();
        // On root '/', do not reuse another merchant's session store unless explicitly requested via ?store=
        if (!$request->filled('store') && $request->hasSession()) {
            $request->session()->forget(['public_store_tenant_id', 'public_store_slug']);
        }
        $resolved = $this->resolvePublicTenant($request, null, false);
        if ($resolved['explicit_invalid']) {
            abort(404, 'Store not found.');
        }

        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);

        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        if (!$request->has('preview')) {
            WebVisit::recordVisit($request, $tenantId, '/');
        }

        return $this->renderHome($request, $content, $tenantId, $tenant);
    }

    /**
     * Direct preview route (/website).
     */
    public function preview(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        if ($resolved['explicit_invalid']) {
            abort(404, 'Store not found.');
        }

        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);

        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        if (!$request->has('preview')) {
            WebVisit::recordVisit($request, $tenantId, '/website');
        }

        return $this->renderHome($request, $content, $tenantId, $tenant);
    }

    /**
     * Dedicated isolated per-merchant storefront URL (/store/{slug}).
     */
    public function merchantStore(Request $request, string $slug)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, $slug, false);
        if ($resolved['explicit_invalid'] || !$resolved['tenant']) {
            abort(404, 'Merchant storefront not found.');
        }

        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);

        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        if (!$request->has('preview')) {
            WebVisit::recordVisit($request, $tenantId, '/store/' . $slug);
        }

        return $this->renderHome($request, $content, $tenantId, $tenant);
    }

    private function renderHome(Request $request, WebContent $content, ?int $tenantId, ?SaasTenant $activeTenant = null)
    {
        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $activeTenant);
        $productsCfg = $shared['productsCfg'];
        $perSection  = max(6, min(24, (int) ($productsCfg['products_per_section'] ?? 12)));

        $heroSlides = [];
        foreach (($shared['hero']['slides'] ?? []) as $slide) {
            $slide['image_url'] = $this->resolveAssetUrl($slide['image'] ?? '') ?: asset('images/techstore/banners/hero-gaming.jpg');
            $heroSlides[] = $slide;
        }
        $promoCards = [];
        foreach (($shared['hero']['promo_cards'] ?? []) as $pc) {
            $pc['image_url'] = $this->resolveAssetUrl($pc['image'] ?? '') ?: asset('images/techstore/banners/promo-monitor.jpg');
            $promoCards[] = $pc;
        }

        $featuredProducts = collect();
        $newArrivals      = collect();
        $dealProducts     = collect();
        $allCatalog       = collect();

        try {
            $latestRaw = $this->baseProductQuery($scope)
                ->orderByDesc('id')
                ->take(max(36, $perSection * 3))
                ->get();

            $allCatalog = $this->hydrateProducts($latestRaw, $scope, $productsCfg);

            if (empty($productsCfg['show_out_of_stock'])) {
                $inStockOnly = $allCatalog->filter(fn ($p) => $p->store_in_stock)->values();
                if ($inStockOnly->isNotEmpty()) {
                    $allCatalog = $inStockOnly;
                }
            }

            $featuredProducts = $allCatalog
                ->sortByDesc(fn ($p) => ($p->store_in_stock ? 5 : 0) + ($p->store_discount_pct > 0 ? 3 : 0))
                ->take($perSection)
                ->values();

            $newArrivals = $allCatalog->take($perSection)->values();

            $discounted = $allCatalog->filter(fn ($p) => $p->store_discount_pct > 0)->sortByDesc('store_discount_pct')->values();
            $dealProducts = $discounted->isNotEmpty()
                ? $discounted->take($perSection)
                : $allCatalog->skip(min(6, max(0, $allCatalog->count() - 6)))->take($perSection)->values();
        } catch (\Throwable $e) {
        }

        $topCategories = $shared['navCategories']->take(6);

        // Brands Marquee strictly scoped to THIS merchant's products (+ SVG fallback)
        $brandItems = [];
        if (!empty($shared['partners']['use_db_brands'])) {
            try {
                $dbBrandIds = $allCatalog->pluck('brand_id')->filter()->unique()->values()->toArray();
                $dbBrands = !empty($dbBrandIds)
                    ? Brand::whereIn('id', $dbBrandIds)->orderBy('name')->take(20)->get()
                    : collect();

                foreach ($dbBrands as $br) {
                    $bLogo = '';
                    if (!empty($br->image) && is_file(public_path('uploads/brands/' . ltrim($br->image, '/')))) {
                        $bLogo = asset('uploads/brands/' . ltrim($br->image, '/'));
                    }
                    $brandItems[] = [
                        'id'   => $br->id,
                        'name' => $br->name,
                        'logo' => $bLogo,
                        'url'  => route('store.shop', ['brand' => $br->id]),
                    ];
                }
            } catch (\Throwable $e) {
            }
        }
        if (count($brandItems) < 6) {
            foreach (($shared['partners']['fallback_items'] ?? []) as $fb) {
                $brandItems[] = [
                    'id'   => null,
                    'name' => $fb['name'] ?? 'Brand',
                    'logo' => $this->resolveAssetUrl($fb['logo'] ?? ''),
                    'url'  => route('store.shop', ['q' => $fb['name'] ?? '']),
                ];
            }
        }

        // Showrooms strictly scoped to THIS merchant's branches (+ CMS fallback)
        $showrooms = [];
        if (!empty($shared['leadership']['use_db_branches']) && !empty($scope['branch_ids'])) {
            try {
                $dbBranches = Branch::withoutGlobalScopes()
                    ->whereIn('id', $scope['branch_ids'])
                    ->where(fn ($q) => $q->where('status', 1)->orWhereNull('status'))
                    ->take(6)
                    ->get();
                foreach ($dbBranches as $br) {
                    $showrooms[] = [
                        'name'    => $br->shop_name ?: $br->name,
                        'address' => $br->address ?: ($shared['contact']['address'] ?? 'Dhaka, Bangladesh'),
                        'phone'   => $br->phone ?: ($shared['contact']['hotline'] ?? ''),
                        'hours'   => $shared['contact']['working_hours'] ?? 'Sat – Thu: 10:00 AM – 8:30 PM',
                    ];
                }
            } catch (\Throwable $e) {
            }
        }
        if (empty($showrooms)) {
            $showrooms = (array) ($shared['leadership']['showrooms'] ?? []);
        }

        return view('website.index', array_merge($shared, [
            'heroSlides'       => $heroSlides,
            'promoCards'       => $promoCards,
            'topCategories'    => $topCategories,
            'featuredProducts' => $featuredProducts,
            'newArrivals'      => $newArrivals,
            'dealProducts'     => $dealProducts,
            'allCatalog'       => $allCatalog->take(18),
            'brandItems'       => $brandItems,
            'showrooms'        => $showrooms,
        ]));
    }

    /**
     * Full Ryans-style Shop Catalog with sidebar filters (/shop).
     */
    public function shop(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        if ($resolved['explicit_invalid']) {
            abort(404);
        }
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);

        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        WebVisit::recordVisit($request, $tenantId, '/shop');

        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $tenant);

        $query = $this->baseProductQuery($scope);

        $selectedCategoryId = $request->filled('category') ? (int) $request->input('category') : null;
        $selectedSubCatId   = $request->filled('subcategory') ? (int) $request->input('subcategory') : null;
        $selectedBrandId    = $request->filled('brand') ? (int) $request->input('brand') : null;
        $search             = trim((string) $request->input('q', ''));
        $minPrice           = $request->filled('min_price') ? (float) $request->input('min_price') : null;
        $maxPrice           = $request->filled('max_price') ? (float) $request->input('max_price') : null;
        $inStockOnly        = $request->boolean('in_stock');
        $sort               = (string) $request->input('sort', 'featured');

        $activeCategory = null;
        if ($selectedCategoryId) {
            $query->where('category_id', $selectedCategoryId);
            $activeCategory = Category::find($selectedCategoryId);
        }
        if ($selectedSubCatId) {
            $query->where('sub_category_id', $selectedSubCatId);
        }
        $activeBrand = null;
        if ($selectedBrandId) {
            $query->where('brand_id', $selectedBrandId);
            $activeBrand = Brand::find($selectedBrandId);
        }
        if ($search !== '') {
            $query->where(function ($sq) use ($search) {
                $sq->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('code', 'LIKE', "%{$search}%")
                    ->orWhere('barcode', 'LIKE', "%{$search}%")
                    ->orWhere('model_no', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        if ($minPrice !== null) {
            $query->whereRaw('COALESCE(NULLIF(dis_selling_price, 0), selling_price) >= ?', [$minPrice]);
        }
        if ($maxPrice !== null) {
            $query->whereRaw('COALESCE(NULLIF(dis_selling_price, 0), selling_price) <= ?', [$maxPrice]);
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderByRaw('COALESCE(NULLIF(dis_selling_price, 0), selling_price) ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('COALESCE(NULLIF(dis_selling_price, 0), selling_price) DESC');
                break;
            case 'deals':
                $query->orderByRaw('CASE WHEN dis_selling_price > 0 AND dis_selling_price < selling_price THEN 0 ELSE 1 END, id DESC');
                break;
            case 'latest':
            default:
                $query->orderByDesc('id');
                break;
        }

        $paginator = $query->paginate(24)->withQueryString();
        $hydratedCollection = $this->hydrateProducts($paginator->getCollection(), $scope, $shared['productsCfg']);
        if ($inStockOnly) {
            $hydratedCollection = $hydratedCollection->filter(fn ($p) => $p->store_in_stock)->values();
        }
        $paginator->setCollection($hydratedCollection);

        $sidebarBrands = collect();
        try {
            $bIds = Product::query()
                ->where(fn ($q) => $q->where('status', 1)->orWhereNull('status'))
                ->when(is_array($scope['product_ids']), fn ($q) => $q->whereIn('id', !empty($scope['product_ids']) ? $scope['product_ids'] : [0]))
                ->whereNotNull('brand_id')
                ->distinct()
                ->pluck('brand_id')
                ->toArray();
            if (!empty($bIds)) {
                $sidebarBrands = Brand::whereIn('id', $bIds)->orderBy('name')->get();
            }
        } catch (\Throwable $e) {
        }

        return view('website.shop', array_merge($shared, [
            'products'       => $paginator,
            'sidebarBrands'  => $sidebarBrands,
            'activeCategory' => $activeCategory,
            'activeBrand'    => $activeBrand,
            'search'         => $search,
            'sort'           => $sort,
        ]));
    }

    /**
     * Product Detail page (/shop/product/{id}).
     */
    public function productDetail(Request $request, $id)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        if ($resolved['explicit_invalid']) {
            abort(404);
        }
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);

        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $tenant);

        $rawProduct = $this->baseProductQuery($scope)->where('id', (int) $id)->firstOrFail();
        $product = $this->hydrateProducts(collect([$rawProduct]), $scope, $shared['productsCfg'])->first();

        WebVisit::recordVisit($request, $tenantId, '/shop/product/' . $product->id);

        $relatedRaw = $this->baseProductQuery($scope)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->orderByDesc('id')
            ->take(6)
            ->get();

        if ($relatedRaw->count() < 4) {
            $moreRaw = $this->baseProductQuery($scope)
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $relatedRaw->pluck('id')->all())
                ->orderByDesc('id')
                ->take(6 - $relatedRaw->count())
                ->get();
            $relatedRaw = $relatedRaw->concat($moreRaw);
        }

        $relatedProducts = $this->hydrateProducts($relatedRaw, $scope, $shared['productsCfg']);

        $variations = collect();
        if ($product->relationLoaded('product_variations')) {
            $variations = $product->product_variations->map(function ($pv) {
                $parts = array_filter([
                    $pv->color?->color ?? $pv->color?->name ?? null,
                    $pv->size?->size ?? $pv->size?->name ?? null,
                ]);
                return [
                    'id'    => $pv->id,
                    'label' => !empty($parts) ? implode(' / ', $parts) : ('Variant #' . $pv->id),
                    'image' => !empty($pv->image) ? $this->resolveExistingProductImage($pv->image) : null,
                ];
            })->unique('label')->values();
        }

        return view('website.product', array_merge($shared, [
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
            'variations'      => $variations,
        ]));
    }

    public function cart(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);
        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $tenant);

        return view('website.cart', $shared);
    }

    public function cartAdd(Request $request)
    {
        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $content  = WebContent::getActive($tenantId);
        $scope    = $this->resolveStoreScope($tenantId);
        $brand    = $content->getSection('brand_settings');
        $prodCfg  = $content->getSection('products_section');

        $productId = (int) $request->input('product_id');
        $qty       = max(1, min(99, (int) $request->input('quantity', 1)));
        $variant   = trim((string) $request->input('variant', ''));

        $product = $this->baseProductQuery($scope)->where('id', $productId)->first();
        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        $key = $this->sessionKey($scope, 'cart');
        $cart = (array) $request->session()->get($key, []);
        $existingQty = isset($cart[$productId]) ? (int) (is_array($cart[$productId]) ? ($cart[$productId]['qty'] ?? 0) : $cart[$productId]) : 0;
        $cart[$productId] = [
            'qty'     => min(99, $existingQty + $qty),
            'variant' => $variant ?: (is_array($cart[$productId] ?? null) ? ($cart[$productId]['variant'] ?? '') : ''),
        ];
        $request->session()->put($key, $cart);

        $payload = $this->buildCartPayload($request, $scope, $brand, $prodCfg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => $product->name . ' added to cart!',
                'cart'    => $payload,
            ]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('store.checkout');
        }

        return back()->with('success', $product->name . ' added to your cart.');
    }

    public function cartUpdate(Request $request, $productId)
    {
        $resolved  = $this->resolvePublicTenant($request, null, true);
        $tenantId  = $resolved['tenant_id'];
        $content   = WebContent::getActive($tenantId);
        $scope     = $this->resolveStoreScope($tenantId);
        $brand     = $content->getSection('brand_settings');
        $prodCfg   = $content->getSection('products_section');
        $productId = (int) $productId;
        $qty       = (int) $request->input('quantity', 1);

        $key  = $this->sessionKey($scope, 'cart');
        $cart = (array) $request->session()->get($key, []);
        if ($qty <= 0) {
            unset($cart[$productId]);
        } elseif (isset($cart[$productId])) {
            $variant = is_array($cart[$productId]) ? ($cart[$productId]['variant'] ?? '') : '';
            $cart[$productId] = ['qty' => min(99, $qty), 'variant' => $variant];
        }
        $request->session()->put($key, $cart);

        $payload = $this->buildCartPayload($request, $scope, $brand, $prodCfg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['cart' => $payload]);
        }
        return back()->with('success', 'Cart updated.');
    }

    public function cartRemove(Request $request, $productId)
    {
        $resolved  = $this->resolvePublicTenant($request, null, true);
        $tenantId  = $resolved['tenant_id'];
        $content   = WebContent::getActive($tenantId);
        $scope     = $this->resolveStoreScope($tenantId);
        $brand     = $content->getSection('brand_settings');
        $prodCfg   = $content->getSection('products_section');
        $productId = (int) $productId;

        $key  = $this->sessionKey($scope, 'cart');
        $cart = (array) $request->session()->get($key, []);
        unset($cart[$productId]);
        $request->session()->put($key, $cart);

        $payload = $this->buildCartPayload($request, $scope, $brand, $prodCfg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['cart' => $payload]);
        }
        return back()->with('success', 'Item removed from cart.');
    }

    public function cartClear(Request $request)
    {
        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $content  = WebContent::getActive($tenantId);
        $scope    = $this->resolveStoreScope($tenantId);
        $brand    = $content->getSection('brand_settings');
        $prodCfg  = $content->getSection('products_section');

        $request->session()->forget($this->sessionKey($scope, 'cart'));
        $payload = $this->buildCartPayload($request, $scope, $brand, $prodCfg);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['cart' => $payload]);
        }
        return back()->with('success', 'Cart cleared.');
    }

    public function checkout(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);
        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $tenant);

        if (empty($shared['cartData']['items'])) {
            return redirect()->route('store.shop')->with('error', 'Your cart is empty. Please add a product first.');
        }

        return view('website.checkout', $shared);
    }

    public function placeOrder(Request $request)
    {
        WebContent::ensureTableExists();
        WebEnquiry::ensureTableExists();

        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);
        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        $scope    = $this->resolveStoreScope($tenantId);
        $brand    = $content->getSection('brand_settings');
        $prodCfg  = $content->getSection('products_section');
        $cartData = $this->buildCartPayload($request, $scope, $brand, $prodCfg);

        if (empty($cartData['items'])) {
            return redirect()->route('store.shop')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name'    => 'required|string|max:150',
            'customer_phone'   => 'required|string|max:40',
            'customer_email'   => 'nullable|email|max:150',
            'city'             => 'required|string|max:80',
            'shipping_address' => 'required|string|max:500',
            'payment_method'   => 'required|string|in:cod,bkash,nagad,bank',
            'order_notes'      => 'nullable|string|max:1000',
        ]);

        $subtotal = (float) $cartData['subtotal'];
        $isDhaka  = strtolower(trim($validated['city'])) === 'dhaka';
        $freeThr  = (float) ($brand['free_shipping_threshold'] ?? 50000);
        $shipping = ($isDhaka && $freeThr > 0 && $subtotal >= $freeThr)
            ? 0.0
            : ($isDhaka ? (float) ($brand['shipping_dhaka'] ?? 120) : (float) ($brand['shipping_outside'] ?? 250));
        $grandTotal = $subtotal + $shipping;

        $orderRef = 'SMC-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $itemLines = [];
        foreach ($cartData['items'] as $idx => $item) {
            $v = $item['variant'] !== '' ? " [{$item['variant']}]" : '';
            $itemLines[] = ($idx + 1) . ". {$item['name']}{$v} (SKU: {$item['sku']}) x {$item['quantity']} = Tk " . number_format($item['line_total'], 0);
        }

        $payLabels = [
            'cod'   => 'Cash on Delivery',
            'bkash' => 'bKash Payment',
            'nagad' => 'Nagad Payment',
            'bank'  => 'Bank / Card / EMI',
        ];
        $payLabel = $payLabels[$validated['payment_method']] ?? 'Cash on Delivery';

        $orderSummaryText = "ORDER REF: {$orderRef}\n"
            . "Payment: {$payLabel}\n"
            . "Delivery City: {$validated['city']}\n"
            . "Address: {$validated['shipping_address']}\n"
            . (!empty($validated['order_notes']) ? "Note: {$validated['order_notes']}\n" : '')
            . "--- ITEMS ---\n"
            . implode("\n", $itemLines) . "\n"
            . "--- TOTALS ---\n"
            . 'Subtotal: Tk ' . number_format($subtotal, 0)
            . ' | Shipping: ' . ($shipping == 0 ? 'Free' : 'Tk ' . number_format($shipping, 0))
            . ' | Grand Total: Tk ' . number_format($grandTotal, 0);

        $attribution = $request->hasSession() ? ($request->session()->get('web_visit_attribution') ?: []) : [];

        WebEnquiry::create([
            'tenant_id'          => $tenantId,
            'interest'           => 'Online Order #' . $orderRef,
            'estimated_capacity' => 'Tk ' . number_format($grandTotal, 0) . ' (' . $payLabel . ')',
            'name'               => $validated['customer_name'],
            'email'              => $validated['customer_email'] ?: ('order+' . preg_replace('/[^0-9]/', '', $validated['customer_phone']) . '@smcloudit.com'),
            'company'            => $validated['city'],
            'phone'              => $validated['customer_phone'],
            'message'            => $orderSummaryText,
            'status'             => 'new',
            'source_channel'     => $attribution['source_channel'] ?? 'Direct',
            'source_name'        => $attribution['source_name'] ?? 'Online Store',
            'referrer_domain'    => $attribution['referrer_domain'] ?? null,
            'utm_source'         => $attribution['utm_source'] ?? null,
        ]);

        $request->session()->forget($this->sessionKey($scope, 'cart'));

        $storeName = $brand['company_name'] ?? 'SM Cloud IT';
        return redirect()
            ->route('store.track', ['order_number' => $orderRef])
            ->with('order_placed', $orderRef)
            ->with('success', "Order {$orderRef} placed successfully! {$storeName} support will call you shortly to confirm delivery.");
    }

    public function toggleFavorite(Request $request)
    {
        $resolved  = $this->resolvePublicTenant($request, null, true);
        $scope     = $this->resolveStoreScope($resolved['tenant_id']);
        $productId = (int) $request->input('product_id');

        $key = $this->sessionKey($scope, 'wishlist');
        $ids = array_values(array_map('intval', (array) $request->session()->get($key, [])));

        if (in_array($productId, $ids, true)) {
            $ids = array_values(array_diff($ids, [$productId]));
            $msg = 'Removed from Favorites.';
        } else {
            $ids[] = $productId;
            $ids = array_values(array_unique($ids));
            $msg = 'Saved to Favorites!';
        }
        $request->session()->put($key, $ids);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ids' => $ids, 'message' => $msg]);
        }
        return back()->with('success', $msg);
    }

    public function favorites(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);
        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $tenant);

        $ids = $shared['wishlistIds'];
        $favProducts = !empty($ids)
            ? $this->hydrateProducts($this->baseProductQuery($scope)->whereIn('id', $ids)->get(), $scope, $shared['productsCfg'])
            : collect();

        return view('website.favorites', array_merge($shared, ['favProducts' => $favProducts]));
    }

    public function toggleCompare(Request $request)
    {
        $resolved  = $this->resolvePublicTenant($request, null, true);
        $scope     = $this->resolveStoreScope($resolved['tenant_id']);
        $productId = (int) $request->input('product_id');

        $key = $this->sessionKey($scope, 'compare');
        $ids = array_values(array_map('intval', (array) $request->session()->get($key, [])));

        if (in_array($productId, $ids, true)) {
            $ids = array_values(array_diff($ids, [$productId]));
            $msg = 'Removed from Compare list.';
        } else {
            if (count($ids) >= 4) {
                array_shift($ids);
            }
            $ids[] = $productId;
            $ids = array_values(array_unique($ids));
            $msg = 'Added to Compare list!';
        }
        $request->session()->put($key, $ids);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ids' => $ids, 'message' => $msg]);
        }
        return back()->with('success', $msg);
    }

    public function compare(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);
        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $tenant);

        $ids = $shared['compareIds'];
        $compareProducts = !empty($ids)
            ? $this->hydrateProducts($this->baseProductQuery($scope)->whereIn('id', $ids)->get(), $scope, $shared['productsCfg'])
            : collect();

        return view('website.compare', array_merge($shared, ['compareProducts' => $compareProducts]));
    }

    public function trackOrder(Request $request)
    {
        WebContent::ensureTableExists();
        WebEnquiry::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);
        if ($redirect = $this->checkWebsiteAccess($request, $tenant, $content)) {
            return $redirect;
        }

        $scope  = $this->resolveStoreScope($tenantId);
        $shared = $this->buildSharedStoreData($request, $content, $scope, $tenant);

        $queryStr = trim((string) $request->input('order_number', ''));
        $orders = collect();

        if ($queryStr !== '') {
            $q = WebEnquiry::orderByDesc('id');
            if ($tenantId !== null) {
                $q->where('tenant_id', $tenantId);
            } else {
                $q->whereNull('tenant_id');
            }
            $q->where(function ($sq) use ($queryStr) {
                $sq->where('interest', 'LIKE', "%{$queryStr}%")
                    ->orWhere('phone', 'LIKE', "%{$queryStr}%")
                    ->orWhere('message', 'LIKE', "%{$queryStr}%");
            });
            $orders = $q->take(10)->get();
        }

        return view('website.track-order', array_merge($shared, [
            'queryStr' => $queryStr,
            'orders'   => $orders,
        ]));
    }

    public function sitemapXml(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, false);
        $tenantId = $resolved['tenant_id'];
        $tenant   = $resolved['tenant'];
        $content  = WebContent::getActive($tenantId);
        if ($tenant !== null && !$tenant->hasWebsitePermission()) {
            abort(404);
        }
        $seo = WebSeoSetting::getActive($tenantId, $content);

        if (!$seo->sitemap_enabled) {
            abort(404);
        }

        WebVisit::recordVisit($request, $tenantId, '/sitemap.xml');

        $baseUrl = rtrim($seo->canonical_url ?: url('/'), '/');
        $lastmod = ($content->updated_at ?? now())->toAtomString();
        $heroImg = asset('images/techstore/banners/hero-gaming.jpg');

        $urls = [
            ['loc' => $baseUrl . '/',                 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/shop',             'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/shop?sort=deals',  'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => $baseUrl . '/shop/track-order', 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        try {
            $scope = $this->resolveStoreScope($tenantId);
            $topIds = $this->baseProductQuery($scope)->orderByDesc('id')->take(100)->pluck('id');
            foreach ($topIds as $pid) {
                $urls[] = ['loc' => $baseUrl . '/shop/product/' . $pid, 'priority' => '0.8', 'changefreq' => 'weekly'];
            }
        } catch (\Throwable $e) {
        }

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

    public function robotsTxt(Request $request)
    {
        WebContent::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, false);
        $tenantId = $resolved['tenant_id'];
        $content  = WebContent::getActive($tenantId);
        $seo      = WebSeoSetting::getActive($tenantId, $content);

        $txt = trim((string) ($seo->robots_txt ?: "User-agent: *\nAllow: /"));
        if ($seo->sitemap_enabled && !str_contains($txt, 'Sitemap:')) {
            $txt .= "\nSitemap: " . url('/sitemap.xml');
        }

        return response($txt . "\n", 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function submitEnquiry(Request $request)
    {
        WebEnquiry::ensureTableExists();
        $resolved = $this->resolvePublicTenant($request, null, true);

        $validated = $request->validate([
            'interest'           => 'nullable|string|max:120',
            'estimated_capacity' => 'nullable|string|max:120',
            'name'               => 'required|string|max:150',
            'email'              => 'nullable|email|max:150',
            'company'            => 'nullable|string|max:180',
            'phone'              => 'nullable|string|max:50',
            'message'            => 'required|string|max:3000',
        ]);

        $attribution = $request->hasSession() ? ($request->session()->get('web_visit_attribution') ?: []) : [];

        $enquiry = WebEnquiry::create([
            'tenant_id'          => $resolved['tenant_id'],
            'interest'           => $validated['interest'] ?? 'Store Enquiry',
            'estimated_capacity' => $validated['estimated_capacity'] ?? '',
            'name'               => $validated['name'],
            'email'              => $validated['email'] ?? 'guest@smcloudit.com',
            'company'            => $validated['company'] ?? null,
            'phone'              => $validated['phone'] ?? null,
            'message'            => $validated['message'],
            'status'             => 'new',
            'source_channel'     => $attribution['source_channel'] ?? 'Direct',
            'source_name'        => $attribution['source_name'] ?? 'Direct',
            'referrer_domain'    => $attribution['referrer_domain'] ?? null,
            'utm_source'         => $attribution['utm_source'] ?? null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'id'      => $enquiry->id,
                'message' => 'Thank you! Your message has been received.',
            ]);
        }

        return back()->with('success', 'Thank you! Your inquiry has been sent.');
    }
}
