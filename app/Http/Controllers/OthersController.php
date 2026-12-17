<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Brand;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\InvoiceItem;
use App\Models\Supplier;
use App\Models\Variation;
use App\Models\BankAccount;
use App\Models\UsedProduct;
use App\Models\SerialNumber;
use Illuminate\Http\Request;
use App\Models\BranchProduct;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorSVG;

class OthersController extends Controller
{
    
     public function customerPrintInvoice($id)
    {

        $invoice = Invoice::with('customer', 'user', 'invoiceItems')
                            ->where('unique_id', $id)->first();
        return view('backend.pages.invoice.online-invoice',compact('invoice'));
    }
    
    public function statusUpdate(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required',
            'status' => 'required',
            'model' => 'required',
        ]);

        $allowedModels = [
            'Product',
            'Customer',
            'Supplier',
            'Category',
            'SubCategory',
            'Brand',
            'Unit',
            'ProductColor',
            'ProductSize',
            'Variation',
            'Department',
            'Designation',
            'DiscountGroup',
            'ExpenseCategory',
            'FraudRule',
            'LandingPage',
            'Platform',
            'ServiceCenter',
            'SmsAutomationRule',
            'Warranty',
            'Rack',
            'Asset',
            'RetailCoupon',
            'RetailPromotion',
        ];

        $cleanModelName = class_basename($request->model);
        if (!in_array($cleanModelName, $allowedModels, true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized model specified for status update.',
            ], 403);
        }

        $modelClass = "\\App\\Models\\" . $cleanModelName;
        if (!class_exists($modelClass)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Model does not exist.',
            ], 404);
        }

        $data = $modelClass::find($request->id);
        if (!$data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Record not found or access denied.',
            ], 404);
        }

        $authUser = auth()->user();
        if ($authUser && $authUser->tenant_id) {
            if (isset($data->tenant_id) && (int)$data->tenant_id !== (int)$authUser->tenant_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized access to record.',
                ], 403);
            }
        }

        $data->status = $request->status;
        $data->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Status updated successfully',
        ]);
    }

    public function getProductBySupplier($supplier_id)
    {
        $products = Product::where('supplier_id', $supplier_id)
            ->with('unit.related_unit')
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();
        return response()->json($products);
    }

    public function productSearch(Request $request)
    {
        $user = auth()->user();
        $userBranchId = $user ? (int)$user->branch_id : 1;
        $rawReqBranch = $request->input('branch_id');
        if (!empty($rawReqBranch) && is_numeric($rawReqBranch)) {
            $activeBranchId = (int)$rawReqBranch;
        } elseif (session()->has('branch_filter_id') && !empty(session('branch_filter_id'))) {
            $activeBranchId = (int)session('branch_filter_id');
        } else {
            $activeBranchId = (int)($userBranchId ?: 1);
        }

        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? get_scoped_branch_ids() : [];
        if (!empty($scopedBranchIds) && !in_array($activeBranchId, array_map('intval', $scopedBranchIds), true)) {
            $activeBranchId = (int)$scopedBranchIds[0];
        }

        $query = trim((string)request('req'));
        $validProductIds = get_valid_branch_product_ids($activeBranchId);

        if (empty($validProductIds)) {
            return response()->json([]);
        }

        // --- Variation barcode resolution ---
        // If the scanned code matches a concatenated variation barcode (product_barcode + variation_id)
        // return only that parent product with matched_variation_id set.
        $resolved = resolveProductAndVariationFromBarcode($query);
        if ($resolved['product_id']) {
            $product = Product::where('id', $resolved['product_id'])
                ->whereIn('id', $validProductIds)
                ->with('unit.related_unit')
                ->where('status', 1)
                ->where('is_service', 0)
                ->first();

            if ($product) {
                $product->stock_qty_text       = product_stock($product, $activeBranchId);
                $product->stock_qty            = (float) product_fake_stock_val($product, $activeBranchId);
                $product->matched_variation_id = $resolved['variation_id'];
                return response()->json([$product]);
            }
        }

        // Fast-path: Exact barcode match (Indexed lookup < 0.5ms for 50,000+ items)
        if (!empty($query)) {
            $exactProduct = Product::where('barcode', $query)
                ->whereIn('id', $validProductIds)
                ->where('status', 1)
                ->where('is_service', 0)
                ->with('unit.related_unit')
                ->first();

            if ($exactProduct) {
                $exactProduct->stock_qty_text = product_stock($exactProduct, $activeBranchId);
                $exactProduct->stock_qty      = (float) product_fake_stock_val($exactProduct, $activeBranchId);
                return response()->json([$exactProduct]);
            }
        }

        $matchingProductIds = [];
        if (!empty($query) && strlen($query) >= 2) {
            $cleanQuery = trim($query);
            $serialProductIds = SerialNumber::where('serial', 'LIKE', "%{$cleanQuery}%")
                ->where(function($q) use ($activeBranchId) {
                    $q->where('branch_id', $activeBranchId)->orWhereNull('branch_id');
                })
                ->pluck('product_id')->toArray();

            $purchaseProductIds = [];
            $invoiceProductIds  = [];
            if (preg_match('/[0-9]{3,}/', $cleanQuery)) {
                $purchaseProductIds = PurchaseItem::where('imei', 'LIKE', "%{$cleanQuery}%")
                    ->where('branch_id', $activeBranchId)
                    ->pluck('product_id')->toArray();
                $invoiceProductIds  = InvoiceItem::where('imei', 'LIKE', "%{$cleanQuery}%")
                    ->where('branch_id', $activeBranchId)
                    ->pluck('product_id')->toArray();
            }

            $productImeiIds = Product::where('imei', 'LIKE', "%{$cleanQuery}%")
                ->whereIn('id', $validProductIds)
                ->pluck('id')->toArray();

            $matchingProductIds = array_intersect(
                array_unique(array_merge($serialProductIds, $purchaseProductIds, $invoiceProductIds, $productImeiIds)),
                $validProductIds
            );
        }

        $productBaseQuery = Product::with('unit.related_unit')
            ->where('status', 1)
            ->whereIn('id', $validProductIds);

        if (strtolower($query) == 'out of stock') {
            $products = (clone $productBaseQuery)->where('is_service', 0)
                ->get()
                ->filter(fn ($p) => (float) product_fake_stock_val($p, $activeBranchId) <= 0)
                ->take(10)
                ->map(function ($product) use ($activeBranchId) {
                    $product->stock_qty_text = product_stock($product, $activeBranchId);
                    $product->stock_qty      = (float) product_fake_stock_val($product, $activeBranchId);
                    return $product;
                });
        } else {
            $products = (clone $productBaseQuery)
                ->where(function ($q) use ($query, $matchingProductIds) {
                    $q->where('name', 'LIKE', "%$query%")
                        ->orWhere('barcode', 'LIKE', "$query%");
                    if (!empty($matchingProductIds)) {
                        $q->orWhereIn('id', $matchingProductIds);
                    }
                })
                ->limit(10)
                ->get()
                ->map(function ($product) use ($activeBranchId) {
                    $product->stock_qty_text = ($product->is_service == 1) ? __('Service Item') : product_stock($product, $activeBranchId);
                    $product->stock_qty      = ($product->is_service == 1) ? 999999 : (float) product_fake_stock_val($product, $activeBranchId);
                    return $product;
                });
        }

        return response()->json($products);
    }
    
    public function transProductSearchDetails($my_id, $branch_id)
    {
        $data['product'] = Product::where('id', $my_id)->with('unit.related_unit')->where('status', 1)->limit(10)->first();
        $product = Product::with('unit.related_unit')->where('status', 1)->where('is_service', 0)->where('id', $my_id)->first();
        $data['variations'] = Variation::where('product_id', $my_id)->get();
        $data['imeis'] = SerialNumber::where('product_id', $my_id)->where('status', 1)->pluck('serial');
        $data['brand'] = Brand::find($data['product']->brand_id);

        return response()->json($data);
    }

    public function scProductSearch(Request $request)
    {
        $user = auth()->user();
        $userBranchId = $user ? (int)$user->branch_id : 1;
        $rawReqBranch = $request->input('branch_id');
        if (!empty($rawReqBranch) && is_numeric($rawReqBranch)) {
            $activeBranchId = (int)$rawReqBranch;
        } elseif (session()->has('branch_filter_id') && !empty(session('branch_filter_id'))) {
            $activeBranchId = (int)session('branch_filter_id');
        } else {
            $activeBranchId = (int)($userBranchId ?: 1);
        }

        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? get_scoped_branch_ids() : [];
        if (!empty($scopedBranchIds) && !in_array($activeBranchId, array_map('intval', $scopedBranchIds), true)) {
            $activeBranchId = (int)$scopedBranchIds[0];
        }

        $query = trim((string)request('req'));
        $validProductIds = get_valid_branch_product_ids($activeBranchId);

        if (empty($validProductIds)) {
            return response()->json([]);
        }

        // --- Variation barcode resolution ---
        $resolved = resolveProductAndVariationFromBarcode($query);
        if ($resolved['product_id']) {
            $product = Product::where('id', $resolved['product_id'])
                ->whereIn('id', $validProductIds)
                ->with('unit.related_unit')
                ->where('status', 1)
                ->first();

            if ($product) {
                $product->stock_qty_text       = ($product->is_service == 1) ? __('Service Item') : product_stock($product, $activeBranchId);
                $product->stock_qty            = ($product->is_service == 1) ? 999999 : (float) product_fake_stock_val($product, $activeBranchId);
                $product->matched_variation_id = $resolved['variation_id'];
                return response()->json([$product]);
            }
        }

        // --- Digital Weighing Scale Barcode Resolution (11-13 digits: 6 digits product code + 5 digits weight in grams) ---
        if (preg_match('/^(\d{6})(\d{5,7})$/', $query, $scaleMatches)) {
            $scaleBarcode = $scaleMatches[1];
            $scaleGrams   = (float) substr($scaleMatches[2], 0, 5);
            $scaleProduct = Product::where('barcode', $scaleBarcode)
                ->whereIn('id', $validProductIds)
                ->with('unit.related_unit')
                ->where('status', 1)
                ->first();

            if ($scaleProduct) {
                $scaleProduct->stock_qty_text = ($scaleProduct->is_service == 1) ? __('Service Item') : product_stock($scaleProduct, $activeBranchId);
                $scaleProduct->stock_qty      = ($scaleProduct->is_service == 1) ? 999999 : (float) product_fake_stock_val($scaleProduct, $activeBranchId);
                $scaleProduct->scale_weight   = $scaleGrams;
                return response()->json([$scaleProduct]);
            }
        }

        // Fast-path: Exact barcode match (Indexed lookup < 0.5ms for 50,000+ items)
        if (!empty($query)) {
            $exactProduct = Product::where('barcode', $query)
                ->whereIn('id', $validProductIds)
                ->where('status', 1)
                ->with('unit.related_unit')
                ->first();

            if ($exactProduct) {
                $exactProduct->stock_qty_text = ($exactProduct->is_service == 1) ? __('Service Item') : product_stock($exactProduct, $activeBranchId);
                $exactProduct->stock_qty      = ($exactProduct->is_service == 1) ? 999999 : (float) product_fake_stock_val($exactProduct, $activeBranchId);
                return response()->json([$exactProduct]);
            }
        }

        $matchingProductIds = [];
        if (!empty($query) && strlen($query) >= 2) {
            $cleanQuery = trim($query);
            $serialProductIds = SerialNumber::where('serial', 'LIKE', "%{$cleanQuery}%")
                ->where(function($q) use ($activeBranchId) {
                    $q->where('branch_id', $activeBranchId)->orWhereNull('branch_id');
                })
                ->pluck('product_id')->toArray();

            $purchaseProductIds = [];
            $invoiceProductIds  = [];
            if (preg_match('/[0-9]{3,}/', $cleanQuery)) {
                $purchaseProductIds = PurchaseItem::where('imei', 'LIKE', "%{$cleanQuery}%")
                    ->where('branch_id', $activeBranchId)
                    ->pluck('product_id')->toArray();
                $invoiceProductIds  = InvoiceItem::where('imei', 'LIKE', "%{$cleanQuery}%")
                    ->where('branch_id', $activeBranchId)
                    ->pluck('product_id')->toArray();
            }

            $productImeiIds = Product::where('imei', 'LIKE', "%{$cleanQuery}%")
                ->whereIn('id', $validProductIds)
                ->pluck('id')->toArray();

            $matchingProductIds = array_intersect(
                array_unique(array_merge($serialProductIds, $purchaseProductIds, $invoiceProductIds, $productImeiIds)),
                $validProductIds
            );
        }

        $productQuery = Product::with('unit.related_unit')
            ->where('status', 1)
            ->whereIn('id', $validProductIds);

        if (strtolower($query) == 'out of stock') {
            $products = $productQuery->where('is_service', 0)->get()
                ->filter(function ($product) use ($activeBranchId) {
                    return (float) product_fake_stock_val($product, $activeBranchId) <= 0;
                })
                ->take(10)
                ->map(function ($product) use ($activeBranchId) {
                    $product->stock_qty_text = product_stock($product, $activeBranchId);
                    $product->stock_qty = (float) product_fake_stock_val($product, $activeBranchId);
                    return $product;
                });
            return response()->json($products);
        } else {
            $products = $productQuery
                ->where(function ($q) use ($query, $matchingProductIds) {
                    $q->where('name', 'LIKE', "%$query%")
                        ->orWhere('barcode', 'LIKE', "$query%");
                    if (!empty($matchingProductIds)) {
                        $q->orWhereIn('id', $matchingProductIds);
                    }
                })
                ->limit(10)
                ->get()
                ->map(function ($product) use ($activeBranchId) {
                    $product->stock_qty_text = ($product->is_service == 1) ? __('Service Item') : product_stock($product, $activeBranchId);
                    $product->stock_qty = ($product->is_service == 1) ? 999999 : (float) product_fake_stock_val($product, $activeBranchId);
                    return $product;
                });

            // Search active Retail Promotions / Combos / BOGO offers matching the query
            $promotions = collect();
            if (!empty($query) && strlen($query) >= 2) {
                $today = date('Y-m-d');
                $promotions = \App\Models\RetailPromotion::with(['items.product.unit.related_unit', 'branch'])
                    ->where('is_active', 1)
                    ->where(function($q) use ($activeBranchId) {
                        $q->where('branch_id', $activeBranchId);
                    })
                    ->where(function($q) use ($today) {
                        $q->whereNull('start_date')->orWhere('start_date', '<=', $today);
                    })
                    ->where(function($q) use ($today) {
                        $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
                    })
                    ->where(function($q) use ($query) {
                        $q->where('title', 'LIKE', "%{$query}%")
                          ->orWhere('description', 'LIKE', "%{$query}%");
                    })
                    ->limit(5)
                    ->get()
                    ->map(function($promo) use ($activeBranchId) {
                        $allInStock = true;
                        $itemsDetail = [];
                        $totalBundlePrice = 0;

                        foreach ($promo->items as $pi) {
                            if (!$pi->product) continue;
                            $prodStock = ($pi->product->is_service == 1) ? 999999 : (float) product_fake_stock_val($pi->product, $activeBranchId);
                            $reqQty = (float)($pi->role === 'get_free' ? ($pi->reward_qty ?: 1) : ($pi->required_qty ?: 1));
                            if ($pi->product->is_service == 0 && $prodStock < $reqQty) {
                                $allInStock = false;
                            }
                            $price = (float)$pi->product->selling_price;
                            $totalBundlePrice += ($price * $reqQty);

                            $itemsDetail[] = [
                                'item_id'       => $pi->id,
                                'product_id'    => $pi->product_id,
                                'name'          => $pi->product->name,
                                'barcode'       => $pi->product->barcode,
                                'role'          => $pi->role,
                                'qty'           => $reqQty,
                                'selling_price' => $price,
                                'discount_pct'  => (float)($pi->discount_pct ?: 0),
                                'stock_qty'     => $prodStock,
                                'stock_text'    => ($pi->product->is_service == 1) ? __('Service') : product_stock($pi->product, $activeBranchId),
                                'is_service'    => $pi->product->is_service
                            ];
                        }

                        $typeLabel = strtoupper(str_replace('_', ' ', $promo->type));
                        return [
                            'id'                   => 'promo_' . $promo->id,
                            'is_promotion'         => true,
                            'promotion_id'         => $promo->id,
                            'promotion_title'      => $promo->title,
                            'promotion_type'       => $promo->type,
                            'discount_type'        => $promo->discount_type,
                            'discount_value'       => (float)$promo->discount_value,
                            'name'                 => '🎁 [' . $typeLabel . '] ' . $promo->title,
                            'barcode'              => 'OFFER-' . $promo->id,
                            'selling_price'        => $totalBundlePrice,
                            'stock_qty'            => $allInStock ? 1 : 0,
                            'stock_qty_text'       => $allInStock ? __('Offer In Stock') : __('Offer Out of Stock'),
                            'is_service'           => 0,
                            'promo_items'          => $itemsDetail
                        ];
                    });
            }

            $combinedResults = $promotions->concat($products)->values();
            return response()->json($combinedResults);
        }
    }

    public function serialSearch(Request $request)
    {
        $query = request('req');
        $query = trim($query);
        $imeis = SerialNumber::where('status', 1)->where('serial', 'LIKE', "%$query%")->get();
        return response()->json($imeis);
    }


    public function serialSearchDetails($my_id)
    {
        $imeis_first = SerialNumber::where('serial', 'LIKE', "%$my_id%")->orderBy('status', 'DESC')->orderBy('id', 'DESC')->first();
        if (!$imeis_first) {
            $pi = PurchaseItem::where('imei', 'LIKE', "%$my_id%")->first();
            if ($pi) {
                $data['product'] = Product::where('id', $pi->product_id)->with('unit.related_unit')->first();
            }
        } else {
            $data['product'] = Product::where('is_service', 0)->where('id', $imeis_first->product_id)->with('unit.related_unit')->first();
        }

        if (isset($data['product'])) {
            $data['imeis'] = $this->getProductImeis($data['product']->id);
            $data['stock_qty'] = product_stock_check($data['product']);
            
            // Set specific serial warranty if found
            if ($imeis_first) {
                $data['product']->warranty_value = $imeis_first->warranty_value;
                $data['product']->warranty_unit = $imeis_first->warranty_unit;
            }

            return response()->json($data);
        }
        
        return response()->json(['error' => 'Product not found'], 404);
    }

    private function getProductImeis($product_id)
    {
        $userBranchId = auth()->user() ? auth()->user()->branch_id : 1;
        $filterBranchId = session('branch_filter_id', $userBranchId);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        // 1. Query available IMEIs directly from SerialNumber table (status = 1)
        $serialQuery = SerialNumber::where('product_id', $product_id)
            ->where('status', 1);

        if ($branchId) {
            $serialQuery->where(function ($q) use ($branchId) {
                $q->where('branch_id', $branchId)->orWhereNull('branch_id');
            });
        }

        $serialRecords = $serialQuery->get();
        $resultList = [];
        $seenSerials = [];

        foreach ($serialRecords as $sr) {
            $serialStr = trim((string) $sr->serial);
            if ($serialStr === '') continue;

            if (!isset($seenSerials[$serialStr])) {
                $seenSerials[$serialStr] = true;
                $resultList[] = (object) [
                    'serial' => $serialStr,
                    'warranty_value' => $sr->warranty_value ?? '',
                    'warranty_unit'  => $sr->warranty_unit ?? 'Month',
                ];
            }
        }

        // 2. Fallback to PurchaseItem only if SerialNumber table has NO records for this product
        if (empty($resultList) && !SerialNumber::where('product_id', $product_id)->exists()) {
            $soldImeisRaw = InvoiceItem::where('product_id', $product_id)
                ->whereHas('invoice', function ($q) {
                    $q->where('status', '!=', 2);
                })
                ->pluck('imei')
                ->toArray();

            $soldMap = [];
            foreach ($soldImeisRaw as $raw) {
                if (empty($raw)) continue;
                $parts = preg_split('/[,\s\r\n\/]+/', (string) $raw);
                foreach ($parts as $p) {
                    $p = trim($p);
                    if ($p !== '') {
                        $soldMap[$p] = true;
                    }
                }
            }

            $purchaseItemsQuery = PurchaseItem::where('product_id', $product_id)
                ->whereNotNull('imei');

            if ($branchId) {
                $purchaseItemsQuery->where(function ($q) use ($branchId) {
                    $q->where('branch_id', $branchId)->orWhereNull('branch_id');
                });
            }

            $purchaseItems = $purchaseItemsQuery->get();

            foreach ($purchaseItems as $pi) {
                $lines = preg_split('/[\r\n]+/', (string) $pi->imei);
                foreach ($lines as $line) {
                    $serialStr = trim($line);
                    if ($serialStr === '') continue;

                    $subParts = preg_split('/[,\s\r\n\/]+/', $serialStr);
                    $isSold = false;
                    foreach ($subParts as $sp) {
                        $sp = trim($sp);
                        if ($sp !== '' && isset($soldMap[$sp])) {
                            $isSold = true;
                            break;
                        }
                    }

                    if (!$isSold && !isset($seenSerials[$serialStr])) {
                        $seenSerials[$serialStr] = true;
                        $resultList[] = (object) [
                            'serial' => $serialStr,
                            'warranty_value' => $pi->warranty_value ?? '',
                            'warranty_unit'  => $pi->warranty_unit ?? 'Month',
                        ];
                    }
                }
            }
        }

        return collect($resultList);
    }

    public function productExchange(Request $request)
    {
        $query = request('req');
        $products = Product::where('name', 'LIKE', "%$query%")->orWhere('barcode', 'LIKE', "%$query%")->get();
        return response()->json($products);
    }

    public function usedProductSearch(Request $request)
    {
        $query = request('req');
        $products = UsedProduct::where('name', 'LIKE', "%$query%")->orWhere('barcode', 'LIKE', "%$query%")->where('status', 1)->limit(10)->get();
        return response()->json($products);
    }

    public function productSearchDetails($my_id)
    {
        $user = auth()->user();
        $userBranchId   = $user ? (int)$user->branch_id : 1;
        $rawReqBranch   = request('branch_id');
        if (!empty($rawReqBranch) && is_numeric($rawReqBranch)) {
            $activeBranchId = (int)$rawReqBranch;
        } elseif (session()->has('branch_filter_id') && !empty(session('branch_filter_id'))) {
            $activeBranchId = (int)session('branch_filter_id');
        } else {
            $activeBranchId = (int)($userBranchId ?: 1);
        }

        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? get_scoped_branch_ids() : [];
        if (!empty($scopedBranchIds) && !in_array($activeBranchId, array_map('intval', $scopedBranchIds), true)) {
            $activeBranchId = (int)$scopedBranchIds[0];
        }

        $validProductIds = get_valid_branch_product_ids($activeBranchId);

        $data['product'] = Product::where('id', $my_id)
            ->whereIn('id', $validProductIds)
            ->with('unit.related_unit')
            ->where('status', 1)
            ->first();

        if (!$data['product']) {
            return response()->json(['error' => __('Product not found in this branch.')], 404);
        }

        $data['stock_qty'] = product_stock($data['product'], $activeBranchId);
        $data['pure_stock'] = product_fake_stock_val($data['product'], $activeBranchId);
        $data['brand'] = Brand::find($data['product']->brand_id);

        $data['imeis'] = $this->getProductImeis($my_id);

        // Warranty default: Product's set warranty first, or latest purchase warranty
        if (!empty($data['product']->warranty_value)) {
            $data['warranty_value'] = $data['product']->warranty_value;
            $data['warranty_unit'] = $data['product']->warranty_unit ?? 'Month';
        } else {
            $latestPurchase = PurchaseItem::where('product_id', $my_id)
                ->orderBy('id', 'desc')
                ->first();
            
            if ($latestPurchase && !empty($latestPurchase->warranty_value)) {
                $data['warranty_value'] = $latestPurchase->warranty_value;
                $data['warranty_unit'] = $latestPurchase->warranty_unit;
                $data['product']->warranty_value = $latestPurchase->warranty_value;
                $data['product']->warranty_unit = $latestPurchase->warranty_unit;
            }
        }

        return response()->json($data);
    }

    public function scproductSearchDetails($my_id)
    {
        $request = request();
        $user = auth()->user();
        $userBranchId   = $user ? (int)$user->branch_id : 1;
        $rawReqBranch   = $request->input('branch_id');
        if (!empty($rawReqBranch) && is_numeric($rawReqBranch)) {
            $activeBranchId = (int)$rawReqBranch;
        } elseif (session()->has('branch_filter_id') && !empty(session('branch_filter_id'))) {
            $activeBranchId = (int)session('branch_filter_id');
        } else {
            $activeBranchId = (int)($userBranchId ?: 1);
        }

        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? get_scoped_branch_ids() : [];
        if (!empty($scopedBranchIds) && !in_array($activeBranchId, array_map('intval', $scopedBranchIds), true)) {
            $activeBranchId = (int)$scopedBranchIds[0];
        }

        $validProductIds = get_valid_branch_product_ids($activeBranchId);

        $data['product'] = Product::where('id', $my_id)
            ->whereIn('id', $validProductIds)
            ->with(['unit.related_unit', 'racks'])
            ->first();

        if (!$data['product']) {
            return response()->json(['error' => __('Product not found in this branch.')], 404);
        }

        $data['rack_ids'] = $data['product']->racks->pluck('id')->toArray();

        $data['stock_qty'] = product_stock($data['product'], $activeBranchId);
        $data['pure_stock'] = product_fake_stock_val($data['product'], $activeBranchId);

        // Variation গুলো size name অনুযায়ী sort হবে
        $variations = $data['product']->product_variations()
            ->with(['size', 'color'])
            ->leftJoin('product_sizes', 'product_variations.size_id', '=', 'product_sizes.id')
            ->select('product_variations.*')
            ->orderBy('product_sizes.size', 'asc')
            ->get();

        $dataa = [];

        foreach ($variations as $variation) {
            $dataa[] = [
                'id' => $variation->id,
                'name' => $variation->product->name,
                'size' => $variation->size->size ?? '',
                'color' => $variation->color->color ?? '',
                'stock' => variation_stock($variation->id),
            ];
        }

        $data['variations'] = $dataa;
        $data['imeis'] = $this->getProductImeis($my_id);
        if ($request->has('scale_weight')) {
            $data['scale_weight'] = (float) $request->scale_weight;
        }

        // Warranty default: Product's set warranty first, or latest purchase warranty
        if (!empty($data['product']->warranty_value)) {
            $data['warranty_value'] = $data['product']->warranty_value;
            $data['warranty_unit'] = $data['product']->warranty_unit ?? 'Month';
        } else {
            $latestPurchase = PurchaseItem::where('product_id', $my_id)
                ->orderBy('id', 'desc')
                ->first();
            
            if ($latestPurchase && !empty($latestPurchase->warranty_value)) {
                $data['warranty_value'] = $latestPurchase->warranty_value;
                $data['warranty_unit'] = $latestPurchase->warranty_unit;
                $data['product']->warranty_value = $latestPurchase->warranty_value;
                $data['product']->warranty_unit = $latestPurchase->warranty_unit;
            }
        }

        return response()->json($data);
    }




    public function usedProductSearchDetails($my_id)
    {
        $data['product'] = UsedProduct::where('id', $my_id)->with('unit.related_unit')->where('status', 1)->limit(10)->first();
        $product = Product::with('unit.related_unit')->where('status', 1)->where('is_service', 0)->where('id', $my_id)->first();
        $data['stock_qty'] = used_product_stock_check($data['product']);
        // $data['brand'] = Brand::find($data['product']->brand_id);

        return response()->json($data);
    }

    public function productBarcode($code)
    {
        if (empty($code)) {
            $code = '00000000';
        }
        try {
            $generatorSVG = new BarcodeGeneratorSVG();
            $barcode = $generatorSVG->getBarcode($code, $generatorSVG::TYPE_CODE_128, 1.3, 20);
            return response()->json($barcode);
        } catch (\Exception $e) {
            return response()->json('');
        }
    }

    public function productUnit($my_id)
    {
        $unit = Unit::where('id', $my_id)->with('related_unit')->first();
        if ($unit->related_unit != NULL) {
            return response()->json($unit);
        }
    }

    /**
     * Collect an exact batch of in-stock POS products (default 10 per scroll load)
     * without loading the entire catalog into memory.
     */
    public static function fetchPosProductBatch($query, ?int $effectiveBranchId = null, int $page = 1, int $perPage = 10): array
    {
        $page    = max(1, $page);
        $perPage = max(1, min(50, $perPage));
        $offset  = ($page - 1) * $perPage;
        $needed  = $offset + $perPage + 1;

        $baseQuery = (clone $query);
        if (env('APP_IMEI') == 'no') {
            $baseQuery->where(function ($q) {
                $q->whereNull('imei')->orWhere('imei', '!=', 1);
            });
        }
        $baseQuery->orderBy('name', 'ASC')->orderBy('id', 'ASC');

        $matched   = [];
        $chunkSize = 40;
        $dbOffset  = 0;

        while (count($matched) < $needed) {
            $chunk = (clone $baseQuery)->skip($dbOffset)->take($chunkSize)->get();
            if ($chunk->isEmpty()) {
                break;
            }
            $dbOffset += $chunk->count();

            foreach ($chunk as $product) {
                $pureStock = (float) product_fake_stock_val($product, $effectiveBranchId);
                if ($product->is_service == 0 && $pureStock <= 0) {
                    continue;
                }
                $product->pos_pure_stock = $pureStock;
                $product->pos_stock_qty  = product_stock($product, $effectiveBranchId);
                $matched[] = $product;

                if (count($matched) >= $needed) {
                    break;
                }
            }

            if ($chunk->count() < $chunkSize) {
                break;
            }
        }

        $items   = array_slice($matched, $offset, $perPage);
        $hasMore = count($matched) > ($offset + $perPage);

        return [
            'products'       => collect($items),
            'posCurrentPage' => $page,
            'posHasMore'     => $hasMore,
            'posNextPage'    => $hasMore ? ($page + 1) : null,
        ];
    }

    public function posProducts(Request $request)
    {
        $userBranchId   = auth()->user()->branch_id;
        $filterBranchId = $request->filled('branch_id')
            ? (int) $request->branch_id
            : session('branch_filter_id', null);
        $activeBranchId = ($userBranchId == 1 && $filterBranchId) ? (int) $filterBranchId : (int) $userBranchId;
        $isGlobalAdmin  = ($userBranchId == 1 && !$filterBranchId);
        $effectiveBranchId = $isGlobalAdmin ? null : $activeBranchId;

        $assignedProductIds  = \App\Models\BranchProduct::where('branch_id', $activeBranchId)->pluck('product_id')->toArray();
        $purchasedProductIds = \App\Models\PurchaseItem::where('branch_id', $activeBranchId)->pluck('product_id')->toArray();
        $productIds = array_values(array_unique(array_merge($assignedProductIds, $purchasedProductIds)));

        $query = Product::where('status', 1)
            ->where('is_service', 0)
            ->with('unit:id,name,related_unit_id,related_value', 'unit.related_unit:id,name');

        if (!$isGlobalAdmin) {
            $query->whereIn('id', $productIds);
        }

        if ($request->filled('cat_id')) {
            $query->where('category_id', $request->cat_id);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'LIKE', '%' . $term . '%')
                  ->orWhere('barcode', 'LIKE', '%' . $term . '%');
            });
        }

        $page = max(1, (int) $request->get('page', 1));
        $data = self::fetchPosProductBatch($query, $effectiveBranchId, $page, 10);

        return view('backend.pages.invoice.scat-products', $data);
    }

    public function productPosDetails($my_id)
    {
        $userBranchId   = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);
        $activeBranchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;
        $effectiveBranchId = ($userBranchId == 1 && !session('branch_filter_id')) ? null : $activeBranchId;

        $data['product'] = Product::where('id', $my_id)->with('unit.related_unit')->first();
        $data['stock_qty'] = product_stock($data['product'], $effectiveBranchId);
        $data['pure_stock'] = product_fake_stock_val($data['product'], $effectiveBranchId);
        $data['brand'] = Brand::find($data['product']->brand_id);
        $data['imeis'] = $this->getProductImeis($my_id);
        
        // Warranty default: Product's set warranty first, or latest purchase warranty
        if (!empty($data['product']->warranty_value)) {
            $data['warranty_value'] = $data['product']->warranty_value;
            $data['warranty_unit'] = $data['product']->warranty_unit ?? 'Month';
        } else {
            $latestPurchase = PurchaseItem::where('product_id', $my_id)
                ->orderBy('id', 'desc')
                ->first();
            
            if ($latestPurchase && !empty($latestPurchase->warranty_value)) {
                $data['warranty_value'] = $latestPurchase->warranty_value;
                $data['warranty_unit'] = $latestPurchase->warranty_unit;
                $data['product']->warranty_value = $latestPurchase->warranty_value;
                $data['product']->warranty_unit = $latestPurchase->warranty_unit;
            }
        }

        return response()->json($data);
    }
    public function productScPosDetails($my_id)
    {
        try {
            $request = request();
            $userBranchId   = auth()->user()->branch_id;
            $filterBranchId = $request->branch_id ?? session('branch_filter_id', auth()->user()->branch_id);
            $activeBranchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;
            $effectiveBranchId = ($userBranchId == 1 && !session('branch_filter_id') && !$request->branch_id) ? null : $activeBranchId;

            $data['product'] = Product::where('id', $my_id)->with('unit.related_unit')->first();
            $data['stock_qty'] = product_stock($data['product'], $effectiveBranchId);
            $data['pure_stock'] = product_fake_stock_val($data['product'], $effectiveBranchId);
            $variations = $data['product']->product_variations()->with(['size', 'color'])->orderBy('variation_id')->get();
            $dataa = [];
     
            foreach ($variations as $variation) {
                $dataa[] = [
                    'id' => $variation->id,
                    'name' => $variation->product->name ?? $data['product']->name,
                    'size' => $variation->size->size ?? '',
                    'color' => $variation->color->color ?? '',
                    'stock' => variation_stock($variation->id)
                ];
            }
            $data['variations'] = $dataa;
            $data['imeis'] = $this->getProductImeis($my_id);
    
            // Warranty default: Product's set warranty first, or latest purchase warranty
            if (!empty($data['product']->warranty_value)) {
                $data['warranty_value'] = $data['product']->warranty_value;
                $data['warranty_unit'] = $data['product']->warranty_unit ?? 'Month';
            } else {
                $latestPurchase = PurchaseItem::where('product_id', $my_id)
                    ->orderBy('id', 'desc')
                    ->first();
                
                if ($latestPurchase && !empty($latestPurchase->warranty_value)) {
                    $data['warranty_value'] = $latestPurchase->warranty_value;
                    $data['warranty_unit'] = $latestPurchase->warranty_unit;
                    $data['product']->warranty_value = $latestPurchase->warranty_value;
                    $data['product']->warranty_unit = $latestPurchase->warranty_unit;
                }
            }
    
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getToAccount(Request $request)
    {
        $from_bank_id = $request->from_bank_id;
        $data = BankAccount::whereNot('id', $from_bank_id)->get();
        return response()->json($data);
    }

    public function getAccountBalance(Request $request)
    {
        $bank_id = $request->bank_id;
        $data['balance'] = current_balance($bank_id);
        return response()->json($data);
    }

    public function getCustomerAccountBalance($my_id)
    {
        $customer = Customer::where('id', $my_id)->first();
        $due_invoice = Invoice::where('customer_id', $my_id)->where('status', 0)->count('id');
        $invoice_due = Invoice::where('customer_id', $my_id)->where('status', 0)->sum('total_due');
        $data['customer_name'] = $customer->name;
        $data['due_invoice'] = $due_invoice;
        $data['invoice_due'] = $invoice_due;
        $data['walletBalance'] = open_balance_customer($my_id, $customer->due_amount);
        $data['total_due'] = $data['invoice_due'] + $data['walletBalance'];
        return response()->json($data);
    }

    public function getSupplierAccountBalance($my_id)
    {
        $supplier = Supplier::where('id', $my_id)->first();
        $due_purchase = Purchase::where('supplier_id', $my_id)->where('status', 0)->count('id');
        $purchase_due = Purchase::where('supplier_id', $my_id)->where('status', 0)->sum('total_due');
        $data['supplier_name'] = $supplier->name;
        $data['due_purchase'] = $due_purchase;
        $data['purchase_due'] = $purchase_due;
        $data['walletBalance'] = open_balance_supplier($my_id, $supplier->due_amount, $supplier->advance_amount);
        return response()->json($data);
    }
    public function findCustomerDue(Request $request)
    {
        $customerId = $request->customer_id;
        $customer = Customer::where('id', $customerId)->first();
        $openingDue =  open_balance_customer($customerId, $customer->open_receivable, $customer->open_payable);
        $invDue = Invoice::where('customer_id', $customerId)->where('status', 0)->sum('total_due');

        $totalDue = $openingDue + $invDue;

        return response()->json(['total_due' => $totalDue]);
    }

    public function getCustomerVehicles(Request $request)
    {
        $customerId = $request->customer_id;
        $vehicles = \App\Models\Vehicle::where('customer_id', $customerId)
            ->whereNotNull('reg_no')
            ->where('reg_no', '!=', '')
            ->select('id', 'vehicle_name', 'reg_no', 'model')
            ->get();
        return response()->json(['vehicles' => $vehicles]);
    }

    public function downloadBackup(Request $request)
    {
        $authUser = auth()->user();
        if (!$authUser || !$authUser->isSuperAdmin() || !empty($authUser->tenant_id)) {
            abort(403, 'Unauthorized. Database backups can only be downloaded by the platform SuperAdmin.');
        }

        if (env('APP_MODE') == 'demo') {
            session()->flash('error', 'This Feature is not available in Demo');
            return back();
        }
        $files = Storage::files(config('app.name'));
        foreach ($files as $file) {
            Storage::delete($file);
        }

        Artisan::call('backup:run', ['--only-db' => true]);
        $files = Storage::files(config('app.name'));
        if ($files != null) {
            logActivity('Download Backup', "Database backup file downloaded: " . $files[0]);
            return Storage::download($files[0]);
        } else {
            session()->flash('warning', 'Database not backed up');
            return back();
        }
    }

    public function checkImeiDuplicates(Request $request)
    {
        $imeis = $request->imeis;
        if (!is_array($imeis)) {
            $imeis = [];
        }
        $excludePurchaseId = $request->exclude_purchase_id;

        // Only check IMEIs that are currently active in stock (status = 1)
        // Sold IMEIs (status = 0) can be repurchased when customers sell back or exchange
        $query = \App\Models\SerialNumber::where('status', 1);
        if ($excludePurchaseId) {
            $query->where('purchase_id', '!=', $excludePurchaseId);
        }

        $allSerials = $query->pluck('serial')->toArray();
        $duplicates = [];

        foreach ($imeis as $token) {
            $token = trim($token);
            if (empty($token)) continue;
            foreach ($allSerials as $serialStr) {
                $existingTokens = array_filter(array_map('trim', preg_split('/[\s,\/]+/', $serialStr)));
                if (in_array($token, $existingTokens)) {
                    $duplicates[] = $token;
                    break;
                }
            }
        }

        return response()->json(['duplicates' => array_values(array_unique($duplicates))]);
    }

    public function getInvoiceItemCandidateImeis(Request $request)
    {
        $productId = $request->product_id;
        $invoiceId = $request->invoice_id;

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        if ($invoiceId) {
            $invoice = \App\Models\Invoice::find($invoiceId);
            if ($invoice) {
                $branchId = $invoice->branch_id;
            }
        }

        // 1. Get currently selected IMEIs for this invoice and product
        $currentImeis = [];
        if ($invoiceId) {
            $invoiceItem = \App\Models\InvoiceItem::where('invoice_id', $invoiceId)
                ->where('product_id', $productId)
                ->first();
            if ($invoiceItem && !empty($invoiceItem->imei)) {
                $currentImeis = array_filter(array_map('trim', preg_split('/[\n,]+/', $invoiceItem->imei)));
            }
        }

        // 2. Get available IMEIs (status = 1) in the current branch
        $availableImeis = \App\Models\SerialNumber::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->where('status', 1)
            ->pluck('serial')
            ->toArray();

        return response()->json([
            'current' => $currentImeis,
            'available' => $availableImeis
        ]);
    }

    public function getQuotationItemCandidateImeis(Request $request)
    {
        $productId = $request->product_id;
        $quotationId = $request->quotation_id;

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        if ($quotationId) {
            $quotation = \App\Models\Quotation::find($quotationId);
            if ($quotation) {
                $branchId = $quotation->branch_id;
            }
        }

        // 1. Get currently selected IMEIs for this quotation and product
        $currentImeis = [];
        if ($quotationId) {
            $quotationItem = \App\Models\QuotationItem::where('quotation_id', $quotationId)
                ->where('product_id', $productId)
                ->first();
            if ($quotationItem && !empty($quotationItem->imei)) {
                $currentImeis = array_filter(array_map('trim', preg_split('/[\n,]+/', $quotationItem->imei)));
            }
        }

        // 2. Get available IMEIs (status = 1) in the current branch
        $availableImeis = \App\Models\SerialNumber::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->where('status', 1)
            ->pluck('serial')
            ->toArray();

        return response()->json([
            'current' => $currentImeis,
            'available' => $availableImeis
        ]);
    }
}


