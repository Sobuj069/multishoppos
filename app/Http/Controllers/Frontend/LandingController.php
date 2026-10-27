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
            // SuperAdmin can ALWAYS view and preview the frontend anytime!
            if (auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->id == 1)) {
                return $next($request);
            }

            // For regular clients and unauthenticated visitors:
            if (is_frontend_landing_disabled()) {
                if (auth()->check()) {
                    return redirect()->route('dashboard');
                }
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
}
