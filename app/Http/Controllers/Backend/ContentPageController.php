<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContentPage;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContentPageController extends Controller
{
    /**
     * Resolve active tenant ID (scoped per tenant/merchant)
     */
    protected function getActiveTenantId(): ?int
    {
        if (auth()->check() && !empty(auth()->user()->tenant_id)) {
            return (int)auth()->user()->tenant_id;
        }

        if (class_exists(\App\Services\TenantManager::class)) {
            $t = \App\Services\TenantManager::getTenant();
            if ($t && $t->id != 1) {
                return (int)$t->id;
            }
        }

        return null;
    }

    /**
     * Storefront Dynamic Pages Hub
     */
    public function index()
    {
        ContentPage::ensureTableExists();

        $tenantId = $this->getActiveTenantId();
        $definitions = ContentPage::getDefaultDefinitions();

        $pages = [];
        foreach ($definitions as $key => $def) {
            $pages[$key] = ContentPage::getPage($key, $tenantId);
        }

        $totalPages = count($pages);
        $activePages = collect($pages)->filter(fn($p) => $p && $p->is_active)->count();
        $shopSlug = get_active_shop_slug();

        return view('backend.pages.content_module.index', compact('pages', 'totalPages', 'activePages', 'definitions', 'shopSlug'));
    }

    /**
     * Edit / Customize specific storefront page
     */
    public function edit($pageKey)
    {
        ContentPage::ensureTableExists();

        $definitions = ContentPage::getDefaultDefinitions();
        if (!isset($definitions[$pageKey])) {
            return redirect()->route('content.index')->with('error', 'অনুরোধকৃত পেজটি খুঁজে পাওয়া যায়নি।');
        }

        $tenantId = $this->getActiveTenantId();
        $page = ContentPage::getPage($pageKey, $tenantId);

        $categories = Category::all();
        $products = Product::where('status', 1)->take(50)->get();
        $shopSlug = get_active_shop_slug();

        return view('backend.pages.content_module.edit', compact('page', 'pageKey', 'definitions', 'categories', 'products', 'shopSlug'));
    }

    /**
     * Update dynamic page content and settings
     */
    public function update(Request $request, $pageKey)
    {
        ContentPage::ensureTableExists();

        $definitions = ContentPage::getDefaultDefinitions();
        if (!isset($definitions[$pageKey])) {
            return redirect()->route('content.index')->with('error', 'অবৈধ পেজ কী।');
        }

        $tenantId = $this->getActiveTenantId();
        $page = ContentPage::getPage($pageKey, $tenantId);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:1000',
            'badge' => 'nullable|string|max:50',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'banner_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
        ]);

        $bannerPath = $page->banner_image;
        if ($request->hasFile('banner_image_file')) {
            $file = $request->file('banner_image_file');
            $fileName = 'page_' . $pageKey . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/content_pages/'), $fileName);
            $bannerPath = 'uploads/content_pages/' . $fileName;
        } elseif ($request->filled('banner_image_url')) {
            $bannerPath = $request->input('banner_image_url');
        }

        // Collect custom JSON settings
        $settings = (array)$request->input('settings', []);
        $existingSettings = $page->settings_json ?: ($definitions[$pageKey]['settings_json'] ?? []);
        $mergedSettings = array_merge($existingSettings, $settings);

        // Handle boolean toggles inside settings
        if ($pageKey === 'landing') {
            $mergedSettings['show_featured_products'] = $request->has('settings.show_featured_products');
            $mergedSettings['show_categories'] = $request->has('settings.show_categories');
            $mergedSettings['show_trust_badges'] = $request->has('settings.show_trust_badges');
            $mergedSettings['show_hot_deals'] = $request->has('settings.show_hot_deals');
        } elseif ($pageKey === 'product_detail') {
            $mergedSettings['show_cod_form'] = $request->has('settings.show_cod_form');
            $mergedSettings['show_whatsapp_order'] = $request->has('settings.show_whatsapp_order');
            $mergedSettings['show_warranty_badge'] = $request->has('settings.show_warranty_badge');
            $mergedSettings['show_related_products'] = $request->has('settings.show_related_products');
        } elseif ($pageKey === 'checkout') {
            $mergedSettings['enable_cash_on_delivery'] = $request->has('settings.enable_cash_on_delivery');
            $mergedSettings['enable_bkash_nagad'] = $request->has('settings.enable_bkash_nagad');
        } elseif ($pageKey === 'cart') {
            $mergedSettings['show_coupon_box'] = $request->has('settings.show_coupon_box');
            $mergedSettings['allow_order_notes'] = $request->has('settings.allow_order_notes');
        } elseif ($pageKey === 'contact') {
            $mergedSettings['enable_contact_form'] = $request->has('settings.enable_contact_form');
        }

        $page->title = $request->input('title', $page->title);
        $page->subtitle = $request->input('subtitle');
        $page->badge = $request->input('badge');
        $page->content = $request->input('content');
        $page->banner_image = $bannerPath;
        $page->settings_json = $mergedSettings;
        $page->meta_title = $request->input('meta_title');
        $page->meta_description = $request->input('meta_description');
        $page->meta_keywords = $request->input('meta_keywords');
        $page->is_active = $request->has('is_active');
        $page->save();

        Cache::forget("content_page_{$tenantId}_{$pageKey}");
        Cache::forget("content_page_all_{$tenantId}");

        return redirect()->route('content.edit', $pageKey)->with('success', "{$page->title} পেজের কনটেন্ট ও সেটিংস সফলভাবে আপডেট হয়েছে!");
    }

    /**
     * Reset specific page to default values
     */
    public function resetDefault(Request $request, $pageKey)
    {
        ContentPage::ensureTableExists();

        $definitions = ContentPage::getDefaultDefinitions();
        if (!isset($definitions[$pageKey])) {
            return redirect()->route('content.index')->with('error', 'অবৈধ পেজ কী।');
        }

        $tenantId = $this->getActiveTenantId();
        $page = ContentPage::getPage($pageKey, $tenantId);

        $default = $definitions[$pageKey];
        $page->title = $default['title'];
        $page->subtitle = $default['subtitle'];
        $page->content = $default['content'] ?? null;
        $page->settings_json = $default['settings_json'] ?? [];
        $page->meta_title = $default['meta_title'] ?? null;
        $page->meta_description = $default['meta_description'] ?? null;
        $page->is_active = true;
        $page->save();

        Cache::forget("content_page_{$tenantId}_{$pageKey}");

        return redirect()->route('content.edit', $pageKey)->with('success', "{$page->title} সফলভাবে ডিফল্ট অবস্থায় ফিরিয়ে আনা হয়েছে!");
    }
}
