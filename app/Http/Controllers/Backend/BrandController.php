<?php

namespace App\Http\Controllers\Backend;

use App\Models\Brand;
use App\Models\Branch;
use App\Models\BranchBrand;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    public function index()
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if (session()->has('branch_filter_id')) {
                $brandIds = BranchBrand::where('branch_id', $filterBranchId)->pluck('brand_id');
                $brands = Brand::whereIn('id', $brandIds)->orderBy('id', 'desc')->paginate(20);
            } else {
                $brands = Brand::orderBy('id', 'desc')->paginate(20);
            }
        } else {
            $brandIds = BranchBrand::where('branch_id', $userBranchId)->pluck('brand_id');
            $brands = Brand::whereIn('id', $brandIds)->orderBy('id', 'desc')->paginate(20);
        }
        $brandIds = BranchBrand::where('branch_id', $userBranchId)->pluck('brand_id');

        $branchs = Branch::all();
        return view('backend.pages.brand.index', compact('brands', 'branchs', 'filterBranchId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'branch_id' => auth()->user()->branch_id == 1 ? 'required|array' : 'nullable',
        ]);

        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->name)));

        DB::transaction(function () use ($request, $brand) {
            if ($brand->save()) {
                if (auth()->user()->branch_id == 1) {
                    foreach ($request->branch_id as $key => $branch_id) {
                        $branch_brand = new BranchBrand();
                        $branch_brand->brand_id = $brand->id;
                        $branch_brand->branch_id = $branch_id;
                        $branch_brand->save();
                    }
                } else {
                    $branch_brand = new BranchBrand();
                    $branch_brand->brand_id = $brand->id;
                    $branch_brand->branch_id = auth()->user()->branch_id;
                    $branch_brand->save();
                }
            }
        });

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Brand created successfully'),
                'brand' => $brand,
            ]);
        }

        session()->flash('success', __('Brand created successfully'));
        return back();
    }

    private function authorizeBrandAccess(Brand $brand): array
    {
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds)) {
            $owns = BranchBrand::where('brand_id', $brand->id)
                ->whereIn('branch_id', $scopedBranchIds)
                ->exists();
            if (!$owns) {
                abort(403, __('Unauthorized access to this brand.'));
            }
        }
        return $scopedBranchIds;
    }

    public function update(Request $request, string $id)
    {
        $brand = Brand::findOrFail($id);
        $scopedBranchIds = $this->authorizeBrandAccess($brand);
        $brand->name = $request->name;
        //slug
        $brand->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->name)));

        DB::transaction(function () use ($request, $brand, $scopedBranchIds) {
            if ($brand->save()) {
                if ($request->branch_id != null) {
                    $targetBranches = array_map('intval', (array) $request->branch_id);
                    if (!empty($scopedBranchIds)) {
                        $targetBranches = array_values(array_intersect($targetBranches, $scopedBranchIds));
                    }
                    $existingBranchIds = BranchBrand::where('brand_id', $brand->id)
                        ->pluck('branch_id')
                        ->map(fn ($b) => (int) $b)
                        ->toArray();

                    foreach ($targetBranches as $branch_id) {
                        if (!in_array($branch_id, $existingBranchIds, true)) {
                            BranchBrand::create([
                                'brand_id' => $brand->id,
                                'branch_id' => $branch_id,
                            ]);
                        }
                    }
                    $delQ = BranchBrand::where('brand_id', $brand->id)
                        ->whereNotIn('branch_id', $targetBranches);
                    if (!empty($scopedBranchIds)) {
                        $delQ->whereIn('branch_id', $scopedBranchIds);
                    }
                    $delQ->delete();
                }
            }
        });

        $brand->save();
        session()->flash('success', __('Brand updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $brand = Brand::findOrFail($id);
        $scopedBranchIds = $this->authorizeBrandAccess($brand);
        if (!empty($scopedBranchIds)) {
            $sharedElsewhere = BranchBrand::where('brand_id', $brand->id)
                ->whereNotIn('branch_id', $scopedBranchIds)
                ->exists();
            if ($sharedElsewhere) {
                BranchBrand::where('brand_id', $brand->id)
                    ->whereIn('branch_id', $scopedBranchIds)
                    ->delete();
                session()->flash('success', __('Brand removed from your branch successfully'));
                return back();
            }
        }
        $brand->delete();
        session()->flash('success', __('Brand deleted successfully'));
        return back();
    }
}
