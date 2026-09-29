<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Services\LandingProductAiExtractorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaasLandingProductController extends Controller
{
    /**
     * Display all landing hardware products for SuperAdmin price management.
     */
    public function index()
    {
        $products = get_landing_hardware_products();
        return view('saas.admin.landing_products.index', compact('products'));
    }

    /**
     * Extract product data & photo automatically using Gemini AI from a URL or text.
     */
    public function aiExtract(Request $request, LandingProductAiExtractorService $extractor)
    {
        $request->validate([
            'url_or_text' => 'required|string|min:3',
            'mode' => 'nullable|string|in:auto,single,batch',
        ]);

        $input = trim($request->url_or_text);
        $mode = $request->input('mode', 'auto');
        $isBatch = ($mode === 'batch') || ($mode === 'auto' && $extractor->isBatchInput($input));

        try {
            if ($isBatch) {
                $result = $extractor->extractBatch($input);
                return response()->json([
                    'status' => 'success',
                    'is_batch' => true,
                    'message' => "AI সফলভাবে {$result['count']}টি প্রোডাক্টের সমস্ত তথ্য ও ছবি সংগ্রহ করেছে!",
                    'data' => $result
                ]);
            }

            $extracted = $extractor->extract($input);

            return response()->json([
                'status' => 'success',
                'is_batch' => false,
                'message' => 'AI সফলভাবে প্রোডাক্টের সমস্ত তথ্য এবং ছবি সংগ্রহ করেছে!',
                'data' => $extracted
            ]);
        } catch (\Throwable $e) {
            // Fallback: If batch extraction failed, attempt single extraction
            if ($isBatch && $mode === 'auto') {
                try {
                    $extracted = $extractor->extract($input);
                    return response()->json([
                        'status' => 'success',
                        'is_batch' => false,
                        'message' => 'AI সফলভাবে প্রোডাক্টের তথ্য সংগ্রহ করেছে!',
                        'data' => $extracted
                    ]);
                } catch (\Throwable $innerE) {
                    // fall through
                }
            }

            return response()->json([
                'status' => 'error',
                'message' => 'AI Extraction Failed: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Store multiple hardware products in bulk from AI batch extraction.
     */
    public function storeBatch(Request $request)
    {
        $request->validate([
            'products' => 'required|array|min:1',
            'products.*.name_bn' => 'required|string|max:255',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        $existingProducts = get_landing_hardware_products();
        
        $maxId = 0;
        foreach ($existingProducts as $p) {
            if (isset($p['id']) && (int)$p['id'] > $maxId) {
                $maxId = (int)$p['id'];
            }
        }

        $importedCount = 0;
        $newProducts = [];

        foreach ($request->products as $item) {
            if (isset($item['selected']) && !$item['selected']) {
                continue;
            }

            $maxId++;
            $price = (float)($item['price'] ?? 0);
            $regPrice = (float)($item['regular_price'] ?? ($price * 1.2));
            $nameEn = !empty($item['name_en']) ? $item['name_en'] : $item['name_bn'];

            $imagePath = 'backend/images/hardware/pos_thermal_printer.jpg';
            if (!empty($item['image_path']) && file_exists(public_path($item['image_path']))) {
                $imagePath = $item['image_path'];
            }

            $productRecord = [
                'id' => $maxId,
                'slug' => Str::slug($nameEn) . '-' . $maxId,
                'name_bn' => $item['name_bn'],
                'name_en' => $nameEn,
                'category_bn' => $item['category_bn'] ?? 'পিওএস হার্ডওয়্যার',
                'specs_bn' => $item['specs_bn'] ?? '',
                'price' => $price,
                'regular_price' => $regPrice,
                'badge_left' => !empty($item['badge_left']) ? $item['badge_left'] : 'বেস্ট সেলার',
                'badge_right' => 'ইন স্টক',
                'image' => $imagePath,
                'is_active' => true,
                'sort_order' => count($existingProducts) + $importedCount + 1,
            ];

            $existingProducts[] = $productRecord;
            $newProducts[] = $productRecord;
            $importedCount++;
        }

        if ($importedCount > 0) {
            $this->saveProducts($existingProducts);
        }

        return response()->json([
            'status' => 'success',
            'message' => "সফলভাবে {$importedCount}টি প্রোডাক্ট এক ক্লিকে যুক্ত করা হয়েছে!",
            'imported_count' => $importedCount,
            'products' => $newProducts,
        ]);
    }

    /**
     * Store a newly created landing hardware product.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_bn' => 'required|string|max:255',
            'category_bn' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'regular_price' => 'nullable|numeric|min:0',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $products = get_landing_hardware_products();
        
        // Generate new ID
        $maxId = 0;
        foreach ($products as $p) {
            if (isset($p['id']) && (int)$p['id'] > $maxId) {
                $maxId = (int)$p['id'];
            }
        }
        $newId = $maxId + 1;

        $imagePath = 'backend/images/hardware/pos_thermal_printer.jpg';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'pos_hw_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('backend/images/hardware'), $filename);
            $imagePath = 'backend/images/hardware/' . $filename;
        } elseif ($request->filled('ai_image_path')) {
            $candidatePath = trim($request->ai_image_path);
            if (file_exists(public_path($candidatePath))) {
                $imagePath = $candidatePath;
            }
        }

        $price = (float)$request->price;
        $regularPrice = (float)($request->regular_price ?: ($price * 1.2));

        $newProduct = [
            'id' => $newId,
            'slug' => Str::slug($request->name_en ?: $request->name_bn) . '-' . $newId,
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en ?: $request->name_bn,
            'category_bn' => $request->category_bn ?: 'পিওএস হার্ডওয়্যার',
            'specs_bn' => $request->specs_bn ?: '',
            'price' => $price,
            'regular_price' => $regularPrice,
            'badge_left' => $request->badge_left ?: 'অফিসিয়াল পণ্য',
            'badge_right' => $request->badge_right ?: 'ইন স্টক',
            'image' => $imagePath,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'sort_order' => (int)($request->sort_order ?? (count($products) + 1)),
        ];

        $products[] = $newProduct;
        $this->saveProducts($products);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'নতুন হার্ডওয়্যার পণ্য সফলভাবে যুক্ত করা হয়েছে!',
                'product' => $newProduct
            ]);
        }

        return redirect()->route('saas.landing-products.index')->with('success', 'নতুন হার্ডওয়্যার পণ্য সফলভাবে যুক্ত করা হয়েছে!');
    }

    /**
     * Update an existing landing hardware product.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name_bn' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'regular_price' => 'nullable|numeric|min:0',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $products = get_landing_hardware_products();
        $found = false;

        foreach ($products as &$product) {
            if ($product['id'] == $id) {
                $product['name_bn'] = $request->name_bn;
                $product['name_en'] = $request->name_en ?: ($product['name_en'] ?? $request->name_bn);
                $product['category_bn'] = $request->category_bn ?: ($product['category_bn'] ?? 'পিওএস হার্ডওয়্যার');
                $product['specs_bn'] = $request->specs_bn ?: ($product['specs_bn'] ?? '');
                $product['price'] = (float)$request->price;
                $product['regular_price'] = (float)($request->regular_price ?: ($product['price'] * 1.2));
                $product['badge_left'] = $request->badge_left ?: ($product['badge_left'] ?? '');
                $product['badge_right'] = $request->badge_right ?: ($product['badge_right'] ?? 'ইন স্টক');
                $product['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
                $product['sort_order'] = (int)($request->sort_order ?? ($product['sort_order'] ?? 1));

                if ($request->hasFile('image_file')) {
                    $file = $request->file('image_file');
                    $filename = 'pos_hw_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('backend/images/hardware'), $filename);
                    $product['image'] = 'backend/images/hardware/' . $filename;
                } elseif ($request->filled('ai_image_path')) {
                    $candidatePath = trim($request->ai_image_path);
                    if (file_exists(public_path($candidatePath))) {
                        $product['image'] = $candidatePath;
                    }
                }

                $found = true;
                break;
            }
        }

        if (!$found) {
            return redirect()->back()->with('error', 'পণ্যটি খুঁজে পাওয়া যায়নি!');
        }

        $this->saveProducts($products);

        return redirect()->route('saas.landing-products.index')->with('success', 'হার্ডওয়্যার পণ্যের বিবরণ ও মূল্য সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Quick AJAX / Inline update for pricing & stock.
     */
    public function quickPriceUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'price' => 'required|numeric|min:0',
            'regular_price' => 'nullable|numeric|min:0',
        ]);

        $products = get_landing_hardware_products();
        $found = false;

        foreach ($products as &$product) {
            if ($product['id'] == $request->id) {
                $product['price'] = (float)$request->price;
                if ($request->filled('regular_price')) {
                    $product['regular_price'] = (float)$request->regular_price;
                }
                if ($request->has('badge_right')) {
                    $product['badge_right'] = $request->badge_right;
                }
                if ($request->has('is_active')) {
                    $product['is_active'] = $request->boolean('is_active');
                }
                $found = true;
                break;
            }
        }

        if (!$found) {
            return response()->json(['status' => 'error', 'message' => 'Product not found.'], 404);
        }

        $this->saveProducts($products);

        return response()->json([
            'status' => 'success',
            'message' => 'পণ্যের মূল্য সফলভাবে আপডেট করা হয়েছে!',
            'price_formatted' => '৳ ' . number_format($request->price, 0)
        ]);
    }

    /**
     * Delete / Remove a landing product.
     */
    public function destroy($id)
    {
        $products = get_landing_hardware_products();
        $newProducts = [];

        foreach ($products as $p) {
            if ($p['id'] != $id) {
                $newProducts[] = $p;
            }
        }

        $this->saveProducts($newProducts);

        return redirect()->route('saas.landing-products.index')->with('success', 'পণ্যটি সফলভাবে রিমুভ করা হয়েছে!');
    }

    /**
     * Automatically scan and replace generic/broken/mismatched photos for all products.
     */
    public function autoFixAllImages(LandingProductAiExtractorService $extractor)
    {
        @ini_set('max_execution_time', 300);
        @set_time_limit(300);

        $products = get_landing_hardware_products();
        $updatedCount = 0;

        foreach ($products as &$product) {
            $currentImage = $product['image'] ?? '';
            $needsUpdate = false;

            // Conditions for requiring photo auto-fix:
            // 1. Missing or file doesn't exist on disk
            // 2. Uses default pos_thermal_printer.jpg but is not a thermal printer
            if (empty($currentImage) || !file_exists(public_path($currentImage))) {
                $needsUpdate = true;
            } elseif (str_contains($currentImage, 'pos_thermal_printer.jpg')) {
                $pName = strtolower(($product['name_en'] ?? '') . ' ' . ($product['name_bn'] ?? ''));
                if (!str_contains($pName, 'thermal') && !str_contains($pName, 'রিসিট') && !str_contains($pName, '৮০মিমি') && !str_contains($pName, '৫৮মিমি')) {
                    $needsUpdate = true;
                }
            }

            if ($needsUpdate) {
                $searchQuery = !empty($product['name_en']) ? $product['name_en'] : $product['name_bn'];
                $newImage = $extractor->searchProductPhotoOnline($searchQuery, $product['category_bn'] ?? '');
                if (!empty($newImage)) {
                    $product['image'] = $newImage;
                    $updatedCount++;
                }
            }
        }

        if ($updatedCount > 0) {
            $this->saveProducts($products);
        }

        return response()->json([
            'status' => 'success',
            'message' => "সফলভাবে {$updatedCount}টি পণ্যের সঠিক ছবি অটো ডাউনলোড ও আপডেট করা হয়েছে!",
            'updated_count' => $updatedCount,
            'total_products' => count($products)
        ]);
    }

    /**
     * Auto-fetch online photo for a single product.
     */
    public function autoFetchSinglePhoto(Request $request, LandingProductAiExtractorService $extractor)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $products = get_landing_hardware_products();
        $found = false;
        $updatedImage = null;

        foreach ($products as &$product) {
            if ($product['id'] == $request->id) {
                $searchQuery = !empty($product['name_en']) ? $product['name_en'] : $product['name_bn'];
                $newImage = $extractor->searchProductPhotoOnline($searchQuery, $product['category_bn'] ?? '');
                if (!empty($newImage)) {
                    $product['image'] = $newImage;
                    $updatedImage = $newImage;
                    $found = true;
                }
                break;
            }
        }

        if (!$found || empty($updatedImage)) {
            return response()->json([
                'status' => 'error',
                'message' => 'অনলাইনে সঠিক ছবি পাওয়া যায়নি। অনুগ্রহ করে ম্যানুয়ালি ছবি আপলোড করুন।'
            ], 422);
        }

        $this->saveProducts($products);

        return response()->json([
            'status' => 'success',
            'message' => 'পণ্যের আসল ছবি সফলভাবে আপডেট করা হয়েছে!',
            'image_url' => asset($updatedImage),
            'image_path' => $updatedImage
        ]);
    }

    /**
     * Reset all hardware products to original factory defaults.
     */
    public function resetDefaults()
    {
        $defaults = default_landing_hardware_products();
        $this->saveProducts($defaults);

        return redirect()->route('saas.landing-products.index')->with('success', 'হার্ডওয়্যার ক্যাটালগ ডিফল্ট তথ্যে রিসেট করা হয়েছে!');
    }

    /**
     * Persist products JSON into business_settings and clear cache.
     */
    private function saveProducts(array $products)
    {
        DB::table('business_settings')->updateOrInsert(
            ['type' => 'landing_hardware_products'],
            ['value' => json_encode(array_values($products), JSON_UNESCAPED_UNICODE), 'updated_at' => now()]
        );

        Cache::forget('business_settings');
    }
}
