<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BranchCategory;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    private function getAllowedCategoryIds(): ?array
    {
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (empty($scopedBranchIds)) {
            return null; // Global SuperAdmin
        }
        return BranchCategory::whereIn('branch_id', $scopedBranchIds)
            ->pluck('category_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->toArray();
    }

    public function index(Request $request)
    {
        $allowedCatIds = $this->getAllowedCategoryIds();
        $catQuery = Category::orderBy('name', 'asc');
        $query = SubCategory::with('category')->orderBy('id', 'desc');

        if ($allowedCatIds !== null) {
            $safeIds = !empty($allowedCatIds) ? $allowedCatIds : [0];
            $catQuery->whereIn('id', $safeIds);
            $query->whereIn('category_id', $safeIds);
        }

        $categories = $catQuery->get();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $subCategories = $query->paginate(20)->appends($request->all());

        return view('backend.pages.category.subcategory', compact('subCategories', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
        ]);

        $allowedCatIds = $this->getAllowedCategoryIds();
        if ($allowedCatIds !== null && !in_array((int) $request->category_id, $allowedCatIds, true)) {
            abort(403, __('Unauthorized category selected.'));
        }

        $subCategory = new SubCategory();
        $subCategory->category_id = $request->category_id;
        $subCategory->name = $request->name;
        $subCategory->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Subcategory created successfully'),
                'sub_category' => $subCategory,
            ]);
        }

        session()->flash('success', __('Subcategory created successfully'));
        return back();
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
        ]);

        $subCategory = SubCategory::findOrFail($id);
        $allowedCatIds = $this->getAllowedCategoryIds();
        if ($allowedCatIds !== null && (!in_array((int) $subCategory->category_id, $allowedCatIds, true) || !in_array((int) $request->category_id, $allowedCatIds, true))) {
            abort(403, __('Unauthorized access to this subcategory.'));
        }

        $subCategory->category_id = $request->category_id;
        $subCategory->name = $request->name;
        $subCategory->save();

        session()->flash('success', __('Subcategory updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $allowedCatIds = $this->getAllowedCategoryIds();
        if ($allowedCatIds !== null && !in_array((int) $subCategory->category_id, $allowedCatIds, true)) {
            abort(403, __('Unauthorized access to this subcategory.'));
        }
        $subCategory->delete();

        session()->flash('success', __('Subcategory deleted successfully'));
        return back();
    }

    public function getByCategory(Request $request)
    {
        $categoryId = $request->category_id;
        if (!$categoryId) {
            return response()->json([]);
        }

        $allowedCatIds = $this->getAllowedCategoryIds();
        if ($allowedCatIds !== null && !in_array((int) $categoryId, $allowedCatIds, true)) {
            return response()->json([]);
        }

        $subCategories = SubCategory::where('category_id', $categoryId)->orderBy('name', 'asc')->get();

        return response()->json($subCategories);
    }
}
