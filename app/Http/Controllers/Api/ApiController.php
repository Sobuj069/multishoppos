<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BranchBrand;
use App\Models\BranchCategory;
use App\Models\BranchProduct;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    /**
     * Resolve and strictly enforce the authorized branch ID for the authenticated user.
     * Prevents cross-tenant / cross-branch IDOR via ?branch_id= manipulation.
     */
    protected function resolveAuthorizedBranchIds(Request $request): array
    {
        $user = $request->user();
        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        $scopedBranchIds = method_exists($user, 'getScopedBranchIds')
            ? array_map('intval', $user->getScopedBranchIds())
            : [(int) ($user->branch_id ?: 1)];

        $requestedBranchId = $request->filled('branch_id') ? (int) $request->get('branch_id') : null;

        // Global SuperAdmin (empty scopedBranchIds) may inspect any requested branch
        if (empty($scopedBranchIds) && $user->isSuperAdmin()) {
            return $requestedBranchId ? [$requestedBranchId] : [];
        }

        if ($requestedBranchId !== null) {
            if (!in_array($requestedBranchId, $scopedBranchIds, true)) {
                abort(403, 'Unauthorized branch access.');
            }
            return [$requestedBranchId];
        }

        return $scopedBranchIds;
    }

    /**
     * Get products strictly scoped to the authenticated user's authorized branch(es).
     */
    public function products(Request $request)
    {
        $branchIds = $this->resolveAuthorizedBranchIds($request);

        $query = Product::with(['category', 'brand', 'unit'])->where('is_service', 0);

        if (!empty($branchIds)) {
            $productIds = BranchProduct::whereIn('branch_id', $branchIds)->pluck('product_id')->toArray();
            $query->whereIn('id', !empty($productIds) ? $productIds : [0]);
        }

        $products = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Products retrieved successfully',
            'branch_ids' => $branchIds,
            'count' => $products->count(),
            'data' => $products,
        ]);
    }

    /**
     * Get categories strictly scoped to the authenticated user's authorized branch(es).
     */
    public function categories(Request $request)
    {
        $branchIds = $this->resolveAuthorizedBranchIds($request);

        $query = Category::query();

        if (!empty($branchIds)) {
            $categoryIds = BranchCategory::whereIn('branch_id', $branchIds)->pluck('category_id')->toArray();
            $query->whereIn('id', !empty($categoryIds) ? $categoryIds : [0]);
        }

        $categories = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Categories retrieved successfully',
            'branch_ids' => $branchIds,
            'count' => $categories->count(),
            'data' => $categories,
        ]);
    }

    /**
     * Get brands strictly scoped to the authenticated user's authorized branch(es).
     */
    public function brands(Request $request)
    {
        $branchIds = $this->resolveAuthorizedBranchIds($request);

        $query = Brand::query();

        if (!empty($branchIds)) {
            $brandIds = BranchBrand::whereIn('branch_id', $branchIds)->pluck('brand_id')->toArray();
            $query->whereIn('id', !empty($brandIds) ? $brandIds : [0]);
        }

        $brands = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Brands retrieved successfully',
            'branch_ids' => $branchIds,
            'count' => $brands->count(),
            'data' => $brands,
        ]);
    }

    /**
     * Get customers strictly scoped to the authenticated user's authorized branch(es).
     */
    public function customers(Request $request)
    {
        $branchIds = $this->resolveAuthorizedBranchIds($request);

        $query = Customer::query();
        if (!empty($branchIds)) {
            $query->whereIn('branch_id', $branchIds);
        }

        $customers = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Customers retrieved successfully',
            'branch_ids' => $branchIds,
            'count' => $customers->count(),
            'data' => $customers,
        ]);
    }

    /**
     * Get suppliers strictly scoped to the authenticated user's authorized branch(es).
     */
    public function suppliers(Request $request)
    {
        $branchIds = $this->resolveAuthorizedBranchIds($request);

        $query = Supplier::query();
        if (!empty($branchIds)) {
            $query->whereIn('branch_id', $branchIds);
        }

        $suppliers = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Suppliers retrieved successfully',
            'branch_ids' => $branchIds,
            'count' => $suppliers->count(),
            'data' => $suppliers,
        ]);
    }
}
