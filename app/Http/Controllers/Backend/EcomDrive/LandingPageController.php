<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    use AutoMigratesEcomDrive;

    public function index()
    {
        $this->ensureEcomDriveMigrated();

        $pages = LandingPage::with('mainProduct')->latest()->paginate(20);
        return view('backend.pages.ecomdrive.landing_page.index', compact('pages'));
    }

    public function create()
    {
        $this->ensureEcomDriveMigrated();

        $products = Product::where('status', 1)->get();
        return view('backend.pages.ecomdrive.landing_page.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'product_id' => 'required|exists:products,id',
        ]);

        $slug = Str::slug($request->slug ?: $request->title);
        $count = LandingPage::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        LandingPage::create([
            'title' => $request->title,
            'slug' => $slug,
            'product_id' => $request->product_id,
            'headline' => $request->headline,
            'subheadline' => $request->subheadline,
            'video_url' => $request->video_url,
            'theme_color' => $request->theme_color ?: '#872c00',
            'delivery_inside_dhaka' => $request->delivery_inside_dhaka ?? 60,
            'delivery_outside_dhaka' => $request->delivery_outside_dhaka ?? 120,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('ecomdrive.landing.index')->with('success', 'Landing Page created successfully!');
    }
}