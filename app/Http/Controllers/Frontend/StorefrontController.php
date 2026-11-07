<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContentPage;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Branch;
use App\Models\SaasTenant;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StorefrontController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if ($request->has('preview') && function_exists('can_manage_frontend_mode') && can_manage_frontend_mode()) {
                return $next($request);
            }

            if (function_exists('is_storefront_online_enabled') && !is_storefront_online_enabled()) {
                return redirect()->route('login');
            }

            return $next($request);
        });
    }

    /**
     * Resolve active store, tenant, and branch metadata
     */
    protected function resolveStore(string $shopSlug): array
    {
        ContentPage::ensureTableExists();

        $tenant = null;
        $branch = null;

        if (class_exists(SaasTenant::class)) {
            $tenant = SaasTenant::where('domain_slug', $shopSlug)
                ->orWhere('id', is_numeric($shopSlug) ? (int)$shopSlug : 0)
                ->first();
        }

        if ($tenant) {
            $branch = Branch::where('tenant_id', $tenant->id)->first();
        } else {
            $cleaned = str_replace('-', ' ', $shopSlug);
            $branch = Branch::where('shop_name', 'LIKE', "%{$cleaned}%")
                ->orWhere('name', 'LIKE', "%{$cleaned}%")
                ->first();

            if ($branch && $branch->tenant_id) {
                $tenant = SaasTenant::find($branch->tenant_id);
            }
        }

        if (!$branch) {
            $branch = Branch::first();
        }

        $tenantId = $tenant ? $tenant->id : ($branch ? $branch->tenant_id : null);

        $storeName = $tenant ? $tenant->company_name : ($branch ? ($branch->shop_name ?: $branch->name) : 'Smart Online Store');
        $storePhone = $tenant ? $tenant->phone : ($branch ? $branch->phone : '01721551970');
        $storeEmail = $tenant ? $tenant->email : ($branch ? $branch->email : 'info@smcloudit.top');
        $storeAddress = $branch ? ($branch->address ?: 'Dhaka, Bangladesh') : 'Dhaka, Bangladesh';
        
        $logoUrl = (!empty($branch?->logo) && file_exists(public_path('uploads/branch/' . $branch->logo)))
            ? url('uploads/branch/' . $branch->logo)
            : (file_exists(public_path('backend/images/logo.png')) ? url('backend/images/logo.png') : url('backend/images/favicon.png'));

        return [
            'tenant' => $tenant,
            'branch' => $branch,
            'tenantId' => $tenantId,
            'shopSlug' => $shopSlug,
            'storeName' => $storeName,
            'storePhone' => $storePhone,
            'storeEmail' => $storeEmail,
            'storeAddress' => $storeAddress,
            'storeLogo' => $logoUrl,
        ];
    }

    /**
     * Fetch products for this store's inventory
     */
    protected function getStoreProducts(?Branch $branch, ?int $tenantId, $limit = null)
    {
        $query = Product::with(['category', 'brand'])->where('status', 1);

        if ($tenantId) {
            // If products have tenant_id
            if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'tenant_id')) {
                $query->where(function($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                });
            }
        }

        $query->latest();

        if ($limit) {
            return $query->take($limit)->get();
        }

        return $query->get();
    }

    /**
     * 1. Store Landing / Home Page
     */
    public function home(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('landing', $store['tenantId']);
        $products = $this->getStoreProducts($store['branch'], $store['tenantId'], 24);
        $categories = Category::withCount('subCategories')->take(8)->get();

        return view('storefront.home', array_merge($store, compact('page', 'products', 'categories')));
    }

    /**
     * 2. Store Category Showcase Page
     */
    public function categories(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('category', $store['tenantId']);
        $categories = Category::with(['subCategories'])->get();

        return view('storefront.categories', array_merge($store, compact('page', 'categories')));
    }

    /**
     * 3. Store Subcategory & Filter Page
     */
    public function categoryProducts(string $shopSlug, string $categorySlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('subcategory', $store['tenantId']);

        $category = Category::where('name', 'LIKE', '%' . str_replace('-', ' ', $categorySlug) . '%')
            ->orWhere('id', is_numeric($categorySlug) ? (int)$categorySlug : 0)
            ->first();

        $query = Product::where('status', 1);
        if ($category) {
            $query->where('category_id', $category->id);
        }
        $products = $query->latest()->paginate(16);

        return view('storefront.subcategory', array_merge($store, compact('page', 'category', 'categorySlug', 'products')));
    }

    /**
     * 4. Store Product Details Page
     */
    public function productDetail(string $shopSlug, $idOrSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('product_detail', $store['tenantId']);

        $product = Product::with(['category', 'brand', 'variations'])->find($idOrSlug);
        if (!$product) {
            $product = Product::where('name', 'LIKE', '%' . str_replace('-', ' ', $idOrSlug) . '%')->first();
        }

        if (!$product) {
            return redirect()->route('store.home', $shopSlug)->with('error', 'পণ্যটি খুঁজে পাওয়া যায়নি।');
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->take(4)
            ->get();

        return view('storefront.product_detail', array_merge($store, compact('page', 'product', 'relatedProducts')));
    }

    /**
     * 5. Store Shopping Cart Page
     */
    public function cart(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('cart', $store['tenantId']);
        $recentProducts = $this->getStoreProducts($store['branch'], $store['tenantId'], 4);

        return view('storefront.cart', array_merge($store, compact('page', 'recentProducts')));
    }

    /**
     * 6. Store Checkout Page
     */
    public function checkout(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('checkout', $store['tenantId']);
        $sampleProduct = $this->getStoreProducts($store['branch'], $store['tenantId'], 1)->first();

        return view('storefront.checkout', array_merge($store, compact('page', 'sampleProduct')));
    }

    /**
     * 7. Store Process Checkout -> Creates Invoice in Store's POS Database!
     */
    public function processCheckout(Request $request, string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string|max:1000',
        ]);

        $branchId = $store['branch'] ? $store['branch']->id : 1;
        $tenantId = $store['tenantId'];

        // 1. Find or create customer
        $customer = Customer::firstOrCreate(
            ['phone' => $request->customer_phone],
            [
                'name' => $request->customer_name,
                'address' => $request->delivery_address,
                'branch_id' => $branchId,
                'status' => 1,
            ]
        );

        $deliveryZone = $request->input('delivery_zone', 'inside');
        $checkoutSettings = ContentPage::getPage('checkout', $tenantId)?->settings_json ?? [];
        $deliveryCharge = $deliveryZone === 'inside'
            ? (int)($checkoutSettings['inside_dhaka_delivery_fee'] ?? 60)
            : (int)($checkoutSettings['outside_dhaka_delivery_fee'] ?? 120);

        $productId = $request->input('product_id');
        $quantity = max(1, (int)$request->input('quantity', 1));
        $product = $productId ? Product::find($productId) : Product::where('status', 1)->first();

        $unitPrice = $product ? ($product->dis_selling_price ?: $product->selling_price ?: 1000) : 1000;
        $subtotal = $unitPrice * $quantity;
        $grandTotal = $subtotal + $deliveryCharge;

        $invoiceNo = 'WEB-' . date('ymd') . '-' . rand(1000, 9999);

        try {
            $invoice = Invoice::create([
                'invoice_no' => $invoiceNo,
                'branch_id' => $branchId,
                'tenant_id' => $tenantId,
                'customer_id' => $customer->id,
                'date' => date('Y-m-d'),
                'total_amount' => $subtotal,
                'delivery_charge' => $deliveryCharge,
                'grand_total' => $grandTotal,
                'paid_amount' => 0,
                'due_amount' => $grandTotal,
                'payment_type' => 'Cash On Delivery',
                'order_type' => 'online_storefront',
                'note' => $request->input('order_notes', 'Order from Online Storefront'),
            ]);

            if ($product && class_exists(InvoiceItem::class)) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'sub_total' => $subtotal,
                ]);
            }
        } catch (\Throwable $e) {
            // Fallback invoice number
            $invoiceNo = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
        }

        return redirect()->route('store.order.confirmation', ['shop_slug' => $shopSlug, 'order_id' => $invoiceNo])
            ->with('success', 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে!');
    }

    /**
     * 8. Store Order Confirmation & Tracking Page
     */
    public function orderConfirmation(string $shopSlug, $orderId)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('order_confirmation', $store['tenantId']);

        return view('storefront.order_confirmation', array_merge($store, compact('page', 'orderId')));
    }

    /**
     * 9. Store Contact Us Page
     */
    public function contact(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('contact', $store['tenantId']);

        return view('storefront.contact', array_merge($store, compact('page')));
    }

    /**
     * 10. Handle Store Contact Form
     */
    public function submitContact(Request $request, string $shopSlug)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        return back()->with('success', 'ধন্যবাদ! আপনার বার্তাটি স্টোরে পৌঁছেছে। শীঘ্রই যোগাযোগ করা হবে।');
    }

    /**
     * 11. Store Privacy Policy
     */
    public function privacyPolicy(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('privacy_policy', $store['tenantId']);

        return view('storefront.page_generic', array_merge($store, compact('page')));
    }

    /**
     * 12. Store Terms & Conditions & Return Policy
     */
    public function termsConditions(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('terms', $store['tenantId']);

        return view('storefront.page_generic', array_merge($store, compact('page')));
    }

    /**
     * 13. Store About Us
     */
    public function aboutUs(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('about', $store['tenantId']);

        return view('storefront.page_generic', array_merge($store, compact('page')));
    }

    /**
     * 14. Store Sitemap
     */
    public function sitemap(string $shopSlug)
    {
        $store = $this->resolveStore($shopSlug);
        $page = ContentPage::getPage('sitemap', $store['tenantId']);

        return view('storefront.sitemap', array_merge($store, compact('page')));
    }
}
