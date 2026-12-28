<?php

namespace App\Http\Controllers\Backend;

use App\Models\Unit;
use App\Models\Brand;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Variation;
use App\Models\BranchBrand;
use App\Models\Rack;
use App\Models\BranchRack;
use App\Models\ProductSize;
use App\Models\ProductColor;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use App\Models\BranchProduct;
use App\Models\BranchCategory;
use App\Models\BusinessSetting;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);
        $data['product_id'] = $request->product_id;
        $data['category_id'] = $request->category_id;
        $data['sub_category_id'] = $request->sub_category_id;
        $data['barcode'] = $request->barcode;
        $data['subCategories'] = $request->filled('category_id') ? SubCategory::where('category_id', $request->category_id)->orderBy('name', 'asc')->get() : SubCategory::orderBy('name', 'asc')->get();

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        $scopedProductQuery = Product::where('is_service', 0);
        $query = Product::with([
            'brand',
            'category',
            'subCategory',
            'unit.related_unit',
            'product_variations.size',
            'product_variations.color',
            'branch_products.branch'
        ])->withCount(['invoiceItems', 'purchaseItems'])->where('is_service', 0);

        if (!$isGlobalSuperAdmin) {
            $productIds = BranchProduct::whereIn('branch_id', $scopedBranchIds)->pluck('product_id');
            $categoryds = BranchCategory::whereIn('branch_id', $scopedBranchIds)->pluck('category_id');
            $query->whereIn('id', $productIds);
            $scopedProductQuery->whereIn('id', $productIds);
            $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('name', 'asc')->get();
        } else {
            if ($filterBranchId) {
                $productIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $categoryds = BranchCategory::where('branch_id', $filterBranchId)->pluck('category_id');
                $query->whereIn('id', $productIds);
                $scopedProductQuery->whereIn('id', $productIds);
                $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('name', 'asc')->get();
            } else {
                $data['categories'] = Category::orderBy('name', 'asc')->get();
            }
        }

        // Dropdown list of products for filter: limit to 100 to prevent browser crash on 50,000+ products
        $producList = $scopedProductQuery->orderBy('name', 'asc')->limit(100)->get(['id', 'name']);
        if ($request->filled('product_id') && !$producList->contains('id', $request->product_id)) {
            $selProd = Product::where('id', $request->product_id)->select('id', 'name')->first();
            if ($selProd) {
                $producList->prepend($selProd);
            }
        }
        $data['produc'] = $producList;
        $data['com'] = BusinessSetting::where('id', 6)->first();

        // Filters
        if ($request->filled('product_id')) {
            $query->where('id', $request->product_id);
        }

        if ($request->filled('barcode')) {
            $barcodeVal = trim($request->barcode);
            $resolved = function_exists('resolveProductAndVariationFromBarcode') ? resolveProductAndVariationFromBarcode($barcodeVal) : ['product_id' => null];
            if (!empty($resolved['product_id'])) {
                $query->where('id', $resolved['product_id']);
            } else {
                $query->where(function($q) use ($barcodeVal) {
                    $q->where('barcode', $barcodeVal)
                      ->orWhere('barcode', 'like', "%{$barcodeVal}%")
                      ->orWhere('name', 'like', "%{$barcodeVal}%")
                      ->orWhereHas('product_variations', function($vq) use ($barcodeVal) {
                          $vq->where('barcode', $barcodeVal)->orWhere('barcode', 'like', "%{$barcodeVal}%");
                      });
                });
            }
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('sub_category_id')) {
            $query->where('sub_category_id', $request->sub_category_id);
        }

        $perPage = 20;
        $products = $query->orderBy('created_at', 'DESC')
                          ->orderBy('id', 'DESC')
                          ->paginate($perPage)
                          ->appends($request->all());

        // Batch-preload stock & unit costs for current page (eliminates N+1 queries per product row!)
        if (function_exists('preload_product_stock_batch') && $products->count() > 0) {
            $activeBranchForStock = !$isGlobalSuperAdmin ? ($scopedBranchIds[0] ?? null) : $filterBranchId;
            preload_product_stock_batch($products->pluck('id')->all(), $activeBranchForStock, false);
        }

        $data['products'] = $products;

        if ($request->ajax() || $request->wantsJson() || $request->has('ajax_rows')) {
            $html = view('backend.pages.product.partials.product_rows', [
                'products' => $products,
                'com' => $data['com'],
            ])->render();

            return response()->json([
                'success' => true,
                'html' => $html,
                'current_page' => $products->currentPage(),
                'has_more' => $products->hasMorePages(),
                'next_page' => $products->currentPage() + 1,
                'total' => $products->total(),
                'count' => $products->count(),
                'from' => $products->firstItem() ?? 0,
                'to' => $products->lastItem() ?? 0,
            ]);
        }

        return view('backend.pages.product.index', $data);
    }

    public function create()
    {

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $productIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $categoryds = BranchCategory::where('branch_id', $filterBranchId)->pluck('category_id');
                $brandids = BranchBrand::where('branch_id', $filterBranchId)->pluck('brand_id');
                $data['products'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->paginate(20);
                $data['allProduct'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->get();
                $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
                $data['brands'] = Brand::whereIn('id', $brandids)->orderBy('id', 'desc')->get();
            } else {
                $data['allProduct'] = Product::orderBy('id', 'desc')->get();
                $data['products']  = Product::orderBy('id', 'desc')->paginate(20);
                $data['categories'] = Category::orderBy('id', 'desc')->get();
                $data['brands'] = Brand::orderBy('id', 'desc')->get();
            }
        } else {
            $categoryds = BranchCategory::where('branch_id', $userBranchId)->pluck('category_id');
            $brandids = BranchBrand::where('branch_id', $userBranchId)->pluck('brand_id');
            $productIds = BranchProduct::where('branch_id', $userBranchId)->pluck('product_id');
            $data['products']  = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->paginate(20);
            $data['allProduct'] = Product::whereIn('id', $productIds)->orderBy('id', 'desc')->get();
            $data['categories'] = Category::whereIn('id', $categoryds)->orderBy('id', 'desc')->get();
            $data['brands'] = Brand::whereIn('id', $brandids)->orderBy('id', 'desc')->get();
        }

        // $brands = Brand::all();
        // $categories = Category::all();
        $data['subCategories'] = SubCategory::orderBy('name', 'asc')->get();
        $data['warranties'] = \App\Models\Warranty::where('status', 1)->orderBy('id', 'asc')->get();
        $variations = Variation::all();
        $sizes = ProductSize::all();
        $colors = ProductColor::all();
        $units = Unit::all();
        $suppliers = Supplier::all();
        $allBranch = Branch::forCurrentTenant()->get();
        $warranties = $data['warranties'];
        return view('backend.pages.product.create', $data, compact('allBranch', 'sizes', 'colors', 'variations', 'units', 'suppliers', 'warranties'));
    }

    function generateUniqueBarcode()
    {
        do {
            // always 6 digit (leading zero সহ)
            $barcode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

            $exists = \App\Models\Product::where('barcode', $barcode)->exists();
        } while ($exists);

        return $barcode;
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate(
            [
                'name' => 'required',
                'barcode' => 'nullable|unique:products',
                'category_id' => 'required',
                'unit_id' => is_unit_enabled() ? 'required' : 'nullable',
                'purchase_price' => 'required',
                'selling_price' => 'required',
                'status' => 'required',
            ],
            [
                'barcode.unique' => 'The product barcode has already been taken !',
            ]
        );

        $product = new Product();
        $product->name = $request->name;
        $product->date = date('Y-m-d');
        if (empty($request->barcode)) {
            $product->barcode = $this->generateUniqueBarcode();
        } else {
            $product->barcode = $request->barcode;
        }

        $product->is_service = 0;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->brand_id = $request->brand_id;
        $product->unit_id = $request->unit_id ?? (is_unit_enabled() ? null : \App\Models\Unit::first()?->id);
        $product->main_qty = $request->main_qty;
        $product->has_serial = $request->has_serial;
        $product->purchase_price = $request->purchase_price !== null ? (float) $request->purchase_price : 0;
        $dis_selling_price = $request->dis_selling_price !== null ? (float) $request->dis_selling_price : 0;
        $product->dis_selling_price = $dis_selling_price;
        $discount = $request->discount;
        if (!empty($discount) && str_contains($discount, '%')) {
            $percent = (float) str_replace('%', '', $discount);
            $discount = ($dis_selling_price * $percent) / 100;
        } elseif ($discount !== null && $discount !== '') {
            $discount = (float) $discount;
        } else {
            $discount = 0;
        }
        $product->discount = $discount;
        $product->selling_price = $request->selling_price !== null ? (float) $request->selling_price : ($dis_selling_price - $discount);
        $product->status = $request->status;
        $product->description = $request->description;
        $product->imei = $request->imei;

        // Warranty configuration
        $product->warranty_id = $request->warranty_id ?? null;
        if ($request->filled('warranty_id')) {
            $selectedWarranty = \App\Models\Warranty::find($request->warranty_id);
            if ($selectedWarranty) {
                $product->has_warranty = 1;
                $product->warranty_value = $request->filled('warranty_value') ? $request->warranty_value : $selectedWarranty->duration;
                $product->warranty_unit = $request->filled('warranty_unit') ? $request->warranty_unit : $selectedWarranty->period;
            }
        } elseif ($request->filled('warranty_value') || $request->has_warranty == 1) {
            $product->has_warranty = 1;
            $product->warranty_value = $request->warranty_value ?? null;
            $product->warranty_unit = $request->warranty_unit ?? 'Month';
        } else {
            $product->has_warranty = 0;
            $product->warranty_value = null;
            $product->warranty_unit = null;
        }
        $product->created_by = Auth::user()->id;

        if ($product->save()) {
            // Upload color images if provided (strictly validated)
            $colorImageMap = [];
            if ($request->hasFile('color_images')) {
                foreach ($request->file('color_images') as $cId => $cFile) {
                    $cName = $this->safeMoveProductImage($cFile, 'col_' . (int) $cId);
                    if ($cName) {
                        $colorImageMap[$cId] = $cName;
                    }
                }
            }

            if ($request->size != null || $request->color != null) {
                $sizes = $request->size ?? [null];
                $colors = $request->color ?? [null];
                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        $colorImg = ($color && isset($colorImageMap[$color])) ? $colorImageMap[$color] : null;
                        $product->product_variations()->create([
                            'product_id' => $product->id,
                            'size_id' => $size,
                            'color_id' => $color,
                            'image' => $colorImg,
                        ]);
                    }
                }
            }
        }

        // Primary Featured Image (strictly validated)
        $image = $request->file('images');
        if ($image && $image->isValid()) {
            $imgName = $this->safeMoveProductImage($image);
            if ($imgName) {
                $product->images = $imgName;
            }
        }

        // Multiple Gallery Images (strictly validated)
        if ($request->hasFile('gallery_images')) {
            $galleryList = [];
            foreach ($request->file('gallery_images') as $gFile) {
                $gName = $this->safeMoveProductImage($gFile, 'gal');
                if ($gName) {
                    $galleryList[] = $gName;
                }
            }
            if (!empty($galleryList)) {
                $product->gallery_images = $galleryList;
            }
        }

        DB::transaction(function () use ($request, $product) {
            if (auth()->user()->branch_id == 1) {
                foreach ($request->branch_id as $branch_id) {
                    // Ensure the category exists in the branch
                    $categoryExists = DB::table('branch_categories')
                        ->where('branch_id', $branch_id)
                        ->where('category_id', $product->category_id)
                        ->exists();

                    if (!$categoryExists) {
                        DB::table('branch_categories')->insert([
                            'branch_id' => $branch_id,
                            'category_id' => $product->category_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Ensure the brand exists in the branch
                    if ($product->brand_id) {
                        $brandExists = DB::table('branch_brands')
                            ->where('branch_id', $branch_id)
                            ->where('brand_id', $product->brand_id)
                            ->exists();

                        if (!$brandExists) {
                            DB::table('branch_brands')->insert([
                                'branch_id' => $branch_id,
                                'brand_id' => $product->brand_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    // Save product to the branch
                    BranchProduct::create([
                        'product_id' => $product->id,
                        'branch_id' => $branch_id,
                    ]);
                }
            } else {
                $branch_id = auth()->user()->branch_id;

                // Ensure the category exists in the user's branch
                $categoryExists = DB::table('branch_categories')
                    ->where('branch_id', $branch_id)
                    ->where('category_id', $product->category_id)
                    ->exists();

                if (!$categoryExists) {
                    DB::table('branch_categories')->insert([
                        'branch_id' => $branch_id,
                        'category_id' => $product->category_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Ensure the brand exists in the user's branch
                if ($product->brand_id) {
                    $brandExists = DB::table('branch_brands')
                        ->where('branch_id', $branch_id)
                        ->where('brand_id', $product->brand_id)
                        ->exists();

                    if (!$brandExists) {
                        DB::table('branch_brands')->insert([
                            'branch_id' => $branch_id,
                            'brand_id' => $product->brand_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                // Save product to the user's branch
                BranchProduct::create([
                    'product_id' => $product->id,
                    'branch_id' => $branch_id,
                ]);
            }
        });

        $product->save();
        $product->load('category', 'brand');
        session()->flash('success', __('Product created successfully!'));
        logActivity('Create Product', "Product '{$product->name}' created", $product);
        return Redirect()->route('product.index');
    }

    /**
     * Safely validate and move uploaded product images (blocks PHP/script uploads).
     */
    private function safeMoveProductImage($file, string $prefix = ''): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }
        $ext = strtolower($file->getClientOriginalExtension());
        $mime = strtolower((string) $file->getMimeType());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) || !str_starts_with($mime, 'image/')) {
            return null;
        }
        $name = date('YmdHis') . ($prefix !== '' ? '_' . $prefix : '') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move(public_path('uploads/products/'), $name);
        return $name;
    }

    /**
     * Enforce strict multi-tenant and branch ownership for single-product actions (edit, update, delete, racks, description).
     */
    private function authorizeProductAccess(Product $product): void
    {
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (empty($scopedBranchIds)) {
            return; // Global Platform SuperAdmin
        }

        $belongsToBranch = BranchProduct::where('product_id', $product->id)
            ->whereIn('branch_id', $scopedBranchIds)
            ->exists();

        if (!$belongsToBranch) {
            $validIds = function_exists('get_valid_branch_product_ids') ? get_valid_branch_product_ids() : [];
            if (!in_array((int) $product->id, $validIds, true)) {
                abort(403, __('Unauthorized access to this product.'));
            }
        }
    }

    public function edit(string $id)
    {
        $product = Product::with(['brand', 'category', 'unit.related_unit', 'warranty', 'product_variations.color', 'product_variations.size'])
            ->where('id', $id)
            ->firstOrFail();
        $this->authorizeProductAccess($product);

        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds)) {
            $brandIds = BranchBrand::whereIn('branch_id', $scopedBranchIds)->pluck('brand_id');
            $categoryIds = BranchCategory::whereIn('branch_id', $scopedBranchIds)->pluck('category_id');
            $data['brands'] = Brand::whereIn('id', $brandIds)->orderBy('name', 'asc')->get();
            $data['categories'] = Category::whereIn('id', $categoryIds)->orderBy('name', 'asc')->get();
            $data['subCategories'] = SubCategory::whereIn('category_id', $categoryIds)->orderBy('name', 'asc')->get();
            $data['allBranch'] = Branch::whereIn('id', $scopedBranchIds)->get();
        } else {
            $data['brands'] = Brand::all();
            $data['categories'] = Category::all();
            $data['subCategories'] = SubCategory::orderBy('name', 'asc')->get();
            $data['allBranch'] = Branch::get();
        }
        $data['sizes'] = ProductSize::all();
        $data['colors'] = ProductColor::all();
        $data['units'] = Unit::all();
        $selectedVariations = ProductVariation::where('product_id', $id)->get();
        $data['selectedColorIds'] = $selectedVariations->pluck('color_id')->unique()->toArray();
        $data['selectedSizeIds'] = $selectedVariations->pluck('size_id')->unique()->toArray();
        
        $lockedSizeIds = [];
        $lockedColorIds = [];
        foreach ($selectedVariations as $pv) {
            if ($pv->hasTransactions()) {
                if ($pv->size_id) {
                    $lockedSizeIds[] = $pv->size_id;
                }
                if ($pv->color_id) {
                    $lockedColorIds[] = $pv->color_id;
                }
            }
        }
        $data['lockedSizeIds'] = array_unique($lockedSizeIds);
        $data['lockedColorIds'] = array_unique($lockedColorIds);

        $data['data'] = $product;
        $data['warranties'] = \App\Models\Warranty::where('status', 1)->orderBy('id', 'asc')->get();
        $data['colorImages'] = $data['data'] ? $data['data']->color_images : [];
        $data['galleryImages'] = $data['data'] ? ($data['data']->gallery_images ?? []) : [];

        return view('backend.pages.product.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'barcode' => 'nullable|unique:products,barcode,' . $id,
            'category_id' => 'required',
            'purchase_price' => 'required',
            'selling_price' => 'required',
            'status' => 'required',
        ], [
            'barcode.unique' => 'The product barcode has already been taken !',
        ]);

        $product = Product::findorfail($id);
        $this->authorizeProductAccess($product);

        if ($request->has('unit_id') && $request->unit_id != $product->unit_id) {
            if ($product->hasTransactions()) {
                session()->flash('error', __('Cannot change product unit because this product already has transaction history.'));
                return back();
            }
        }

        // Check if any variation being deleted has transactions/stock
        $existing = ProductVariation::where('product_id', $product->id)->get();
        $sizes = $request->size ?? [];
        $colors = $request->color ?? [];

        // Ensure locked/transaction size & color IDs are preserved even if omitted by browser due to disabled attribute
        foreach ($existing as $old) {
            if ($old->hasTransactions()) {
                if ($old->size_id && !in_array($old->size_id, $sizes)) {
                    $sizes[] = (string)$old->size_id;
                }
                if ($old->color_id && !in_array($old->color_id, $colors)) {
                    $colors[] = (string)$old->color_id;
                }
            }
        }

        $new = collect();
        if (!empty($sizes) && !empty($colors)) {
            foreach ($sizes as $size) {
                foreach ($colors as $color) {
                    $new->push([$size, $color]);
                }
            }
        } elseif (!empty($sizes) && empty($colors)) {
            foreach ($sizes as $size) {
                $new->push([$size, null]);
            }
        } elseif (empty($sizes) && !empty($colors)) {
            foreach ($colors as $color) {
                $new->push([null, $color]);
            }
        }

        $cannotDelete = [];
        foreach ($existing as $old) {
            $exists = $new->contains(function ($v) use ($old) {
                return $v[0] == $old->size_id && $v[1] == $old->color_id;
            });

            if (!$exists && $old->hasTransactions()) {
                $sizeName = $old->size->size ?? '';
                $colorName = $old->color->color ?? '';
                $comb = [];
                if ($sizeName) $comb[] = "Size: $sizeName";
                if ($colorName) $comb[] = "Color: $colorName";
                $cannotDelete[] = implode(', ', $comb) ?: 'Default Variation';
            }
        }

        if (!empty($cannotDelete)) {
            session()->flash('error', __('Cannot remove variation(s) (:variations) because they have stock or purchase history.', ['variations' => implode(' | ', $cannotDelete)]));
            return back();
        }
        $product->name = $request->name;
        $numberBarcode = rand(000000, 999999);
        if ($product->barcode == NULL) {
            $product->barcode = $numberBarcode;
        } else {
            $product->barcode = $request->barcode;
        }
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->brand_id = $request->brand_id;
        $product->unit_id = $request->unit_id ?? $product->unit_id;
        $product->main_qty = $request->main_qty;
        $product->purchase_price = $request->purchase_price !== null ? (float) $request->purchase_price : 0;
        $discount = $request->discount;
        $dis_selling_price = $request->dis_selling_price !== null ? (float) $request->dis_selling_price : 0;
        if (!empty($discount) && str_contains($discount, '%')) {
            $percent = (float) str_replace('%', '', $discount);
            $discount = ($dis_selling_price * $percent) / 100;
        } elseif ($discount !== null && $discount !== '') {
            $discount = (float) $discount;
        } else {
            $discount = 0;
        }
        $product->discount = $discount;
        $product->dis_selling_price = $dis_selling_price;
        $product->selling_price = $request->selling_price !== null ? (float) $request->selling_price : ($dis_selling_price - $discount);
        $product->status = $request->status;
        $product->description = $request->description;
        $product->imei = $request->imei;

        // Warranty configuration
        $product->warranty_id = $request->warranty_id ?? null;
        if ($request->filled('warranty_id')) {
            $selectedWarranty = \App\Models\Warranty::find($request->warranty_id);
            if ($selectedWarranty) {
                $product->has_warranty = 1;
                $product->warranty_value = $request->filled('warranty_value') ? $request->warranty_value : $selectedWarranty->duration;
                $product->warranty_unit = $request->filled('warranty_unit') ? $request->warranty_unit : $selectedWarranty->period;
            }
        } elseif ($request->filled('warranty_value') || $request->has_warranty == 1) {
            $product->has_warranty = 1;
            $product->warranty_value = $request->warranty_value ?? null;
            $product->warranty_unit = $request->warranty_unit ?? 'Month';
        } else {
            $product->has_warranty = 0;
            $product->warranty_value = null;
            $product->warranty_unit = null;
        }

        if ($product->save()) {

            $sizes = $request->size ?? [];
            $colors = $request->color ?? [];

            $existing = ProductVariation::where('product_id', $product->id)->get();

            // Color images handling
            $existingColorImages = $request->input('existing_color_images', []);
            $colorImageMap = is_array($existingColorImages) ? $existingColorImages : [];

            if ($request->hasFile('color_images')) {
                foreach ($request->file('color_images') as $cId => $cFile) {
                    $cName = $this->safeMoveProductImage($cFile, 'col_' . (int) $cId);
                    if ($cName) {
                        if (!empty($colorImageMap[$cId]) && file_exists(public_path('uploads/products/' . $colorImageMap[$cId]))) {
                            @unlink(public_path('uploads/products/' . $colorImageMap[$cId]));
                        }
                        $colorImageMap[$cId] = $cName;
                    }
                }
            }

            foreach ($existing as $old) {
                if ($old->hasTransactions()) {
                    if ($old->size_id && !in_array($old->size_id, $sizes)) {
                        $sizes[] = (string)$old->size_id;
                    }
                    if ($old->color_id && !in_array($old->color_id, $colors)) {
                        $colors[] = (string)$old->color_id;
                    }
                }
            }

            $new = collect();

            // CASE 1: Size + Color Both Provided
            if (!empty($sizes) && !empty($colors)) {
                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        $new->push([$size, $color]);
                        $colorImg = ($color && isset($colorImageMap[$color])) ? $colorImageMap[$color] : null;

                        ProductVariation::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'size_id' => $size,
                                'color_id' => $color
                            ],
                            [
                                'image' => $colorImg
                            ]
                        );
                    }
                }
            }

            // CASE 2: Only Size Provided
            if (!empty($sizes) && empty($colors)) {
                foreach ($sizes as $size) {
                    $new->push([$size, null]);

                    ProductVariation::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size_id' => $size,
                            'color_id' => null
                        ],
                        []
                    );
                }
            }

            // CASE 3: Only Color Provided
            if (empty($sizes) && !empty($colors)) {
                foreach ($colors as $color) {
                    $new->push([null, $color]);
                    $colorImg = ($color && isset($colorImageMap[$color])) ? $colorImageMap[$color] : null;

                    ProductVariation::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'size_id' => null,
                            'color_id' => $color
                        ],
                        [
                            'image' => $colorImg
                        ]
                    );
                }
            }

            // DELETE MISSING VARIATIONS
            foreach ($existing as $old) {
                $exists = $new->contains(function ($v) use ($old) {
                    return $v[0] == $old->size_id && $v[1] == $old->color_id;
                });

                if (!$exists) {
                    if (!empty($old->image) && file_exists(public_path('uploads/products/' . $old->image))) {
                        $isUsedElsewhere = ProductVariation::where('image', $old->image)->where('id', '!=', $old->id)->exists();
                        if (!$isUsedElsewhere) {
                            @unlink(public_path('uploads/products/' . $old->image));
                        }
                    }
                    $old->delete();
                }
            }
        }

        DB::transaction(function () use ($request, $product) {
            if ($product->save()) {
                if (auth()->user()->branch_id == 1) {
                    $selectedBranchIds = array_map('intval', (array) ($request->branch_id ?? []));
                    $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
                    if (!empty($scopedBranchIds)) {
                        $selectedBranchIds = array_values(array_intersect($selectedBranchIds, $scopedBranchIds));
                        if (empty($selectedBranchIds)) {
                            $selectedBranchIds = [$scopedBranchIds[0]];
                        }
                    }
                    $delQ = BranchProduct::where('product_id', $product->id)
                        ->whereNotIn('branch_id', $selectedBranchIds);
                    if (!empty($scopedBranchIds)) {
                        $delQ->whereIn('branch_id', $scopedBranchIds);
                    }
                    $delQ->delete();
                    foreach ($selectedBranchIds as $branch_id) {
                        // Ensure the category exists in the branch
                        $categoryExists = DB::table('branch_categories')
                            ->where('branch_id', $branch_id)
                            ->where('category_id', $product->category_id)
                            ->exists();

                        if (!$categoryExists) {
                            DB::table('branch_categories')->insert([
                                'branch_id' => $branch_id,
                                'category_id' => $product->category_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }

                        // Ensure the brand exists in the branch
                        if ($product->brand_id) {
                            $brandExists = DB::table('branch_brands')
                                ->where('branch_id', $branch_id)
                                ->where('brand_id', $product->brand_id)
                                ->exists();

                            if (!$brandExists) {
                                DB::table('branch_brands')->insert([
                                    'branch_id' => $branch_id,
                                    'brand_id' => $product->brand_id,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }
                        }

                        BranchProduct::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'branch_id' => $branch_id,
                            ]
                        );
                    }
                } else {
                    $branch_id = auth()->user()->branch_id;

                    // Ensure the category exists in the user's branch
                    $categoryExists = DB::table('branch_categories')
                        ->where('branch_id', $branch_id)
                        ->where('category_id', $product->category_id)
                        ->exists();

                    if (!$categoryExists) {
                        DB::table('branch_categories')->insert([
                            'branch_id' => $branch_id,
                            'category_id' => $product->category_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Ensure the brand exists in the user's branch
                    if ($product->brand_id) {
                        $brandExists = DB::table('branch_brands')
                            ->where('branch_id', $branch_id)
                            ->where('brand_id', $product->brand_id)
                            ->exists();

                        if (!$brandExists) {
                            DB::table('branch_brands')->insert([
                                'branch_id' => $branch_id,
                                'brand_id' => $product->brand_id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    BranchProduct::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'branch_id' => $branch_id,
                        ]
                    );
                }
            }
        });

        // Primary Image (strictly validated)
        $image = $request->file('images');
        if ($image && $image->isValid()) {
            $imgName = $this->safeMoveProductImage($image);
            if ($imgName) {
                if (file_exists(public_path('uploads/products/' . $product->images)) && !empty($product->images)) {
                    @unlink(public_path('uploads/products/' . $product->images));
                }
                $product->images = $imgName;
            } else {
                $product->images = $request->old_image;
            }
        } else {
            $product->images = $request->old_image;
        }

        // Multiple Gallery Images
        $currentGallery = $product->gallery_images ?? [];
        $deletedGallery = $request->input('deleted_gallery_images', []);
        if (!empty($deletedGallery) && is_array($deletedGallery)) {
            foreach ($deletedGallery as $delImg) {
                if (!empty($delImg) && file_exists(public_path('uploads/products/' . $delImg))) {
                    @unlink(public_path('uploads/products/' . $delImg));
                }
            }
            $currentGallery = array_values(array_diff($currentGallery, $deletedGallery));
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $gFile) {
                $gName = $this->safeMoveProductImage($gFile, 'gal');
                if ($gName) {
                    $currentGallery[] = $gName;
                }
            }
        }
        $product->gallery_images = array_values($currentGallery);
        
        $product->save();
        $product->load('category', 'brand');
        logActivity('Update Product', "Product '{$product->name}' updated", $product);

        session()->flash('success', __('Product update successfully!'));
        return Redirect()->route('product.index');
    }

    public function updateRacks(Request $request, $id)
    {
        $product = Product::with('racks')->findOrFail($id);
        $this->authorizeProductAccess($product);
        $rackIds = $request->rack_ids ?? [];
        $product->racks()->sync($rackIds);
        $updatedRacks = $product->racks()->get(['racks.id', 'racks.name']);

        return response()->json([
            'success' => true,
            'message' => __('Rack updated successfully for :name', ['name' => $product->name]),
            'product_id' => $product->id,
            'racks' => $updatedRacks,
        ]);
    }

    public function destroy(string $id)
    {
        $product = Product::findorfail($id);
        $this->authorizeProductAccess($product);

        if ($product->hasTransactions()) {
            session()->flash('error', __('Cannot delete product because it has purchase or sales transaction history.'));
            return back();
        }
        
        // Capture info BEFORE delete
        $product->load('category', 'brand');
        logActivity('Delete Product', "Product '{$product->name}' deleted", $product);

        if (file_exists(public_path('uploads/products/' . $product->images)) and !empty($product->images)) {
            unlink(public_path('uploads/products/' . $product->images));
        }
        $product->delete();
        session()->flash('success', __('Successfully Product Delete!'));
        return back();
    }

    public function multipleBarcode()
    {
        return view('backend.pages.product.multiple-barcode');
    }

    public function print(Request $request)
    {
        $productIds = $request->products;   // product id array
        $variationIds = $request->variation; // variation id array
        $qtys = $request->qty;              // qty array

        $settings = [
            'b_company' => $request->has('b_company'),
            'b_category' => $request->has('b_category'),
            'b_name' => $request->has('b_name'),
            'b_variation' => $request->has('b_variation'),
            'b_price' => $request->has('b_price'),
            'b_vat' => $request->has('b_vat'),
        ];

        $printItems = [];

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);
            if (!$product) {
                continue;
            }
            $this->authorizeProductAccess($product);
            $variationId = $variationIds[$index] ?? null;
            $qty = (int)($qtys[$index] ?? 1);
            $company = get_setting('com_name');
            $currency = get_setting('com_currency');
            // Variation info load
            $variation = null;
            if ($variationId) {
                $variation = \App\Models\ProductVariation::find($variationId);
            }

            $printItems[] = [
                'company'   => $company,
                'currency'   => $currency,
                'product'   => $product,
                'variation' => $variation,
                'qty'       => $qty,
            ];
        }
        return view('backend.pages.product.print-barcode', compact('printItems', 'settings'));
    }


    public function search(Request $request)
    {
        $data['product_id'] = $request->product_id;
        $data['category_id'] = $request->category_id;
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $validProductIds = !empty($scopedBranchIds)
            ? (function_exists('get_valid_branch_product_ids') ? get_valid_branch_product_ids() : [0])
            : null;

        if ($request->product_id != null) {
            $q = Product::with(['brand', 'category', 'unit.related_unit'])
                ->where('id', $request->product_id);
            if ($validProductIds !== null) {
                $q->whereIn('id', !empty($validProductIds) ? $validProductIds : [0]);
            }
            $data['products'] = $q->paginate(10);
        }
        if ($request->category_id != null) {
            $q = Product::with(['brand', 'category', 'unit.related_unit'])
                ->where('category_id', $request->category_id);
            if ($validProductIds !== null) {
                $q->whereIn('id', !empty($validProductIds) ? $validProductIds : [0]);
            }
            $data['products'] = $q->paginate(10);
        }
        return view('backend.pages.product.index', $data);
    }

    public function updateDescription(Request $request, $id)
    {
        $request->validate([
            'description' => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);
        $this->authorizeProductAccess($product);
        $product->description = $request->description;
        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => __('Product description updated successfully'),
            'description' => $product->description
        ]);
    }
}