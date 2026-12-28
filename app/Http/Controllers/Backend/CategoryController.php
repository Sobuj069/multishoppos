<?php

namespace App\Http\Controllers\Backend;

use App\Models\Branch;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\BranchCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $categoryIds = BranchCategory::where('branch_id', $filterBranchId)->pluck('category_id');
                $categories = Category::whereIn('id', $categoryIds)->orderBy('id', 'desc')->paginate(20);
            } else {
                $categories = Category::orderBy('id', 'desc')->paginate(20);
            }
        } else {
            $categoryIds = BranchCategory::where('branch_id', $userBranchId)->pluck('category_id');
            $categories = Category::whereIn('id', $categoryIds)->orderBy('id', 'desc')->paginate(20);
        }
        $categoryIds = BranchCategory::where('branch_id', $userBranchId)->pluck('category_id');

        $branchs = Branch::all();
        return view('backend.pages.category.index',  compact('categories', 'branchs', 'filterBranchId','categoryIds'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'branch_id' => auth()->user()->branch_id == 1 ? 'required|array' : 'nullable',
        ]);

        $category = new Category();
        $category->name = $request->name;

        DB::transaction(function () use ($request, $category) {
            if ($category->save()) {
                if(auth()->user()->branch_id == 1){
                    foreach ($request->branch_id as $key => $branch_id) {
                        $branch_category = new BranchCategory();
                        $branch_category->category_id = $category->id;
                        $branch_category->branch_id = $branch_id;
                        $branch_category->save();
                    }
                }else{
                    $branch_category = new BranchCategory();
                    $branch_category->category_id = $category->id;
                    $branch_category->branch_id = auth()->user()->branch_id;
                    $branch_category->save();
                }
            }
        });

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('Category created successfully'),
                'category' => $category,
            ]);
        }

        session()->flash('success', __('Category created successfully'));
        return back();
    }

    private function authorizeCategoryAccess(Category $category): array
    {
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds)) {
            $owns = BranchCategory::where('category_id', $category->id)
                ->whereIn('branch_id', $scopedBranchIds)
                ->exists();
            if (!$owns) {
                abort(403, __('Unauthorized access to this category.'));
            }
        }
        return $scopedBranchIds;
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $scopedBranchIds = $this->authorizeCategoryAccess($category);
        $category->name = $request->name;
        DB::transaction(function () use ($request, $category, $scopedBranchIds) {
            if ($category->save()) {
                if ($request->branch_id != null) {
                    $targetBranches = array_map('intval', (array) $request->branch_id);
                    if (!empty($scopedBranchIds)) {
                        $targetBranches = array_values(array_intersect($targetBranches, $scopedBranchIds));
                    }
                    $existingBranchIds = BranchCategory::where('category_id', $category->id)
                        ->pluck('branch_id')
                        ->map(fn ($b) => (int) $b)
                        ->toArray();

                    foreach ($targetBranches as $branch_id) {
                        if (!in_array($branch_id, $existingBranchIds, true)) {
                            BranchCategory::create([
                                'category_id' => $category->id,
                                'branch_id' => $branch_id,
                            ]);
                        }
                    }
                    $delQ = BranchCategory::where('category_id', $category->id)
                        ->whereNotIn('branch_id', $targetBranches);
                    if (!empty($scopedBranchIds)) {
                        $delQ->whereIn('branch_id', $scopedBranchIds);
                    }
                    $delQ->delete();
                }
            }
        });

        session()->flash('success', __('Category updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $scopedBranchIds = $this->authorizeCategoryAccess($category);
        if (!empty($scopedBranchIds)) {
            $sharedElsewhere = BranchCategory::where('category_id', $category->id)
                ->whereNotIn('branch_id', $scopedBranchIds)
                ->exists();
            if ($sharedElsewhere) {
                BranchCategory::where('category_id', $category->id)
                    ->whereIn('branch_id', $scopedBranchIds)
                    ->delete();
                session()->flash('success', __('Category removed from your branch successfully'));
                return back();
            }
        }
        $category->delete();
        session()->flash('success', __('Category deleted successfully'));
        return back();
    }
}
