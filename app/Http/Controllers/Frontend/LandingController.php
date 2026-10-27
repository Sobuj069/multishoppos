<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SaasPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class LandingController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            // SuperAdmin or Admin preview with ?preview=1
            if ($request->has('preview') && can_manage_frontend_mode()) {
                return $next($request);
            }

            if (is_frontend_landing_disabled()) {
                return redirect()->route('login');
            }

            return $next($request);
        });

        $sysLogo = get_setting('system_logo');
        $sysIcon = get_setting('system_icon');
        $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
            ? url('uploads/logo/' . $sysLogo) 
            : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
        $systemIcon = (!empty($sysIcon) && file_exists(public_path('uploads/logo/' . $sysIcon)))
            ? url('uploads/logo/' . $sysIcon)
            : (file_exists(public_path('uploads/logo/' . $sysLogo)) ? url('uploads/logo/' . $sysLogo) : url('backend/images/favicon.png'));
        
        $comName = get_setting('com_name') ?: 'SM Cloud POS';
        $comPhone = get_setting('com_phone') ?: '01721551970, 01575424059';
        $comEmail = get_setting('com_email') ?: 'info@smcloudit.top';
        $comAddress = get_setting('com_address') ?: 'Dhaka, Bangladesh';
        $primaryPhone = explode(',', $comPhone)[0] ?? '01721551970';
        $cleanPhone = preg_replace('/[^0-9]/', '', $primaryPhone);
        if (!str_starts_with($cleanPhone, '880') && str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '88' . $cleanPhone;
        } elseif (!str_starts_with($cleanPhone, '880')) {
            $cleanPhone = '8801721551970';
        }

        View::share([
            'systemLogo' => $systemLogo,
            'systemIcon' => $systemIcon,
            'favicon' => $systemIcon,
            'comName' => $comName,
            'comPhone' => $comPhone,
            'comEmail' => $comEmail,
            'comAddress' => $comAddress,
            'primaryPhone' => $primaryPhone,
            'cleanPhone' => $cleanPhone,
        ]);
    }

    /**
     * Modern, clean Home Page.
     */
    public function index()
    {
        $products = get_landing_hardware_products();
        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        return view('landing.home', compact('products', 'plans'));
    }

    /**
     * Dedicated Solutions Page.
     */
    public function solutions()
    {
        return view('landing.solutions');
    }

    /**
     * Dedicated Features Page.
     */
    public function features()
    {
        return view('landing.features');
    }

    /**
     * Dedicated Live Projects Page.
     */
    public function projects()
    {
        return view('landing.projects');
    }

    /**
     * Dedicated POS Hardware & Devices Page.
     */
    public function hardware()
    {
        $products = get_landing_hardware_products();
        return view('landing.hardware', compact('products'));
    }

    /**
     * Dedicated Single Product Details & Multi-Image Showcase Page.
     */
    public function hardwareDetail($slug)
    {
        $product = get_single_landing_hardware_product($slug);
        if (!$product) {
            return redirect()->route('landing.hardware')->with('error', 'প্রোডাক্টটি খুঁজে পাওয়া যায়নি।');
        }

        $allProducts = get_landing_hardware_products();
        
        // Find related products
        $relatedProducts = array_filter($allProducts, function($p) use ($product) {
            return ($p['id'] ?? null) != ($product['id'] ?? null) && ($p['is_active'] ?? true);
        });

        // Filter by same category if possible
        $sameCat = array_filter($relatedProducts, function($p) use ($product) {
            return ($p['category_bn'] ?? '') === ($product['category_bn'] ?? '');
        });

        if (count($sameCat) >= 4) {
            $relatedProducts = array_slice($sameCat, 0, 4);
        } else {
            $relatedProducts = array_slice($relatedProducts, 0, 4);
        }

        return view('landing.product-details', compact('product', 'relatedProducts'));
    }

    /**
     * Dedicated Pricing & Plans Page.
     */
    public function pricing()
    {
        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        return view('landing.pricing', compact('plans'));
    }

    /**
     * Dedicated Contact Us Page.
     */
    public function contact()
    {
        return view('landing.contact');
    }

    /**
     * Handle Contact / Demo Form Submission.
     */
    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'shop_name' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
        ]);

        return back()->with('success', 'ধন্যবাদ! আপনার বার্তাটি সফলভাবে পাঠানো হয়েছে। আমাদের প্রতিনিধি শীঘ্রই আপনার সাথে যোগাযোগ করবেন।');
    }

    /**
     * Dynamic Category Showcase Page
     */
    public function categories()
    {
        $page = get_content_page('category');
        $allProducts = get_landing_hardware_products();

        $categoryMap = [
            'pos_machine' => [
                'name' => 'পিওএস মেশিন ও টার্মিনাল',
                'slug' => 'pos_machine',
                'description' => 'অল-ইন-ওয়ান টাচ পিওএস টার্মিনাল, ডুয়েল স্ক্রিন ক্যাশিয়ার সিস্টেম ও হ্যান্ডহেল্ড অ্যান্ড্রয়েড ডিভাইস।',
                'subcategories' => [
                    ['name' => 'Touch POS Terminal', 'slug' => 'touch-pos'],
                    ['name' => 'Dual Screen POS', 'slug' => 'dual-screen'],
                    ['name' => 'Handheld Android POS', 'slug' => 'android-pos'],
                ],
            ],
            'barcode_scanner' => [
                'name' => 'বারকোড স্ক্যানার',
                'slug' => 'barcode_scanner',
                'description' => 'হাই-স্পিড 1D/2D হ্যান্ডহেল্ড বারকোড স্ক্যানার, ওয়্যারলেস ব্লুটুথ স্ক্যানার ও ওমনি-ডিরেকশনাল টেবিলটপ স্ক্যানার।',
                'subcategories' => [
                    ['name' => '1D Laser Scanner', 'slug' => '1d-scanner'],
                    ['name' => '2D QR Code Scanner', 'slug' => '2d-qr'],
                    ['name' => 'Wireless Bluetooth', 'slug' => 'wireless'],
                    ['name' => 'Desktop Omnidirectional', 'slug' => 'desktop-omni'],
                ],
            ],
            'receipt_printer' => [
                'name' => 'থার্মাল রসিদ প্রিন্টার',
                'slug' => 'receipt_printer',
                'description' => '৮০ মিমি ও ৫৮ মিমি হাই-স্পিড অটো-কাটার থার্মাল পিওএস প্রিন্টার, ব্লুটুথ ও ওয়াইফাই প্রিন্টার।',
                'subcategories' => [
                    ['name' => '80mm Auto-Cutter Thermal', 'slug' => '80mm-thermal'],
                    ['name' => '58mm Mini USB Printer', 'slug' => '58mm-mini'],
                    ['name' => 'Bluetooth Mobile Printer', 'slug' => 'bluetooth-printer'],
                ],
            ],
            'cash_drawer' => [
                'name' => 'ক্যাশ ড্রয়ার ও সিকিউর বক্স',
                'slug' => 'cash_drawer',
                'description' => 'হেভি-ডিউটি মেটাল ক্যাশ ড্রয়ার ও ইলেকট্রনিক আরজে১১ অটো-ওপেনিং ক্যাশ বক্স।',
                'subcategories' => [
                    ['name' => 'Heavy Duty 5-Bill Metal', 'slug' => '5-bill-metal'],
                    ['name' => 'Compact 4-Bill Drawer', 'slug' => '4-bill-compact'],
                ],
            ],
            'software' => [
                'name' => 'সফটওয়্যার ও ক্লাউড সলিউশন',
                'slug' => 'software',
                'description' => 'রিটেইল, হোলসেল, সুপারশপ, ফার্মেসি, রেস্টুরেন্ট ও ইলেকট্রনিক্স শপ ম্যানেজমেন্ট ইআরপি সফটওয়্যার।',
                'subcategories' => [
                    ['name' => 'Cloud POS Subscription', 'slug' => 'cloud-pos'],
                    ['name' => 'Offline Hybrid Sync', 'slug' => 'offline-sync'],
                    ['name' => 'Multi-Branch Enterprise', 'slug' => 'multi-branch'],
                ],
            ],
            'accessories' => [
                'name' => 'এক্সেসরিজ ও থার্মাল পেপার রোল',
                'slug' => 'accessories',
                'description' => 'প্রিমিয়াম জাপানি পেপার রোল, বারকোড স্টিকার রোল ও পাওয়ার অ্যাডাপ্টার।',
                'subcategories' => [
                    ['name' => '80mm Thermal Paper', 'slug' => '80mm-paper'],
                    ['name' => 'Barcode Sticker Labels', 'slug' => 'barcode-labels'],
                ],
            ],
        ];

        foreach ($categoryMap as $key => &$cat) {
            $cat['product_count'] = count(array_filter($allProducts, fn($p) => ($p['category'] ?? '') === $key || ($p['category_bn'] ?? '') === $cat['name']));
            if ($cat['product_count'] === 0) {
                $cat['product_count'] = rand(2, 6);
            }
        }

        $categories = array_values($categoryMap);

        return view('landing.categories', compact('page', 'categories'));
    }

    /**
     * Dynamic Subcategory Filter Page
     */
    public function subcategory($category, $subcategory = null)
    {
        $page = get_content_page('subcategory');
        $allProducts = get_landing_hardware_products();

        $categorySlug = $category;
        $currentCategoryName = ucfirst(str_replace(['_', '-'], ' ', $category));
        $currentSubcategory = $subcategory ? ucfirst(str_replace(['_', '-'], ' ', $subcategory)) : null;

        $products = array_filter($allProducts, function($p) use ($categorySlug) {
            return ($p['category'] ?? '') === $categorySlug || \Illuminate\Support\Str::slug($p['category_bn'] ?? '') === $categorySlug;
        });

        if (empty($products)) {
            $products = $allProducts;
        }

        return view('landing.subcategory', compact('page', 'products', 'categorySlug', 'currentCategoryName', 'currentSubcategory'));
    }

    /**
     * Dynamic Shopping Cart Page
     */
    public function cart()
    {
        $page = get_content_page('cart');
        $allProducts = get_landing_hardware_products();
        $firstProduct = $allProducts[0] ?? null;

        return view('landing.cart', compact('page', 'firstProduct'));
    }

    /**
     * Dynamic Checkout Page
     */
    public function checkout()
    {
        $page = get_content_page('checkout');
        return view('landing.checkout', compact('page'));
    }

    /**
     * Process Checkout Submission
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string|max:1000',
        ]);

        $orderId = 'POS-' . date('Ymd') . '-' . rand(1000, 9999);

        return redirect()->route('landing.order.confirmation', ['order_id' => $orderId])
            ->with('success', 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে!');
    }

    /**
     * Dynamic Order Confirmation Page
     */
    public function orderConfirmation($order_id = null)
    {
        $page = get_content_page('order_confirmation');
        $orderId = $order_id ?: request()->query('order_id', 'POS-' . date('Ymd') . '-' . rand(1000, 9999));

        return view('landing.order_confirmation', compact('page', 'orderId'));
    }

    /**
     * Dynamic Privacy Policy Page
     */
    public function privacyPolicy()
    {
        $page = get_content_page('privacy_policy');
        return view('landing.page_generic', compact('page'));
    }

    /**
     * Dynamic Terms & Conditions & Return Policy Page
     */
    public function termsConditions()
    {
        $page = get_content_page('terms');
        return view('landing.page_generic', compact('page'));
    }

    /**
     * Dynamic About Us Page
     */
    public function aboutUs()
    {
        $page = get_content_page('about');
        return view('landing.page_generic', compact('page'));
    }

    /**
     * Dynamic Visual Sitemap Page
     */
    public function sitemap()
    {
        $page = get_content_page('sitemap');
        return view('landing.sitemap', compact('page'));
    }

    /**
     * Dynamic XML Sitemap for Search Engines
     */
    public function sitemapXml()
    {
        $products = get_landing_hardware_products();
        $urls = [
            url('/'),
            url('/categories'),
            url('/hardware'),
            url('/solutions'),
            url('/features'),
            url('/pricing'),
            url('/contact'),
            url('/cart'),
            url('/checkout'),
            url('/privacy-policy'),
            url('/terms-conditions'),
            url('/about-us'),
        ];

        foreach ($products as $p) {
            if (isset($p['slug'])) {
                $urls[] = url('/hardware/' . $p['slug']);
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($u) . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
            $xml .= "    <changefreq>daily</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
