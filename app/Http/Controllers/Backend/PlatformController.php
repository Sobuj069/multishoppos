<?php

namespace App\Http\Controllers\Backend;

use App\Models\Platform;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PlatformController extends Controller
{
    public function index()
    {
        $platforms = Platform::orderBy('id', 'desc')->paginate(20);
        return view('backend.pages.platform.index', compact('platforms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $platform = new Platform();
        $platform->name = $request->name;
        $platform->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->name)));
        $platform->status = 1;
        $platform->save();

        session()->flash('success', __('Platform created successfully'));
        return back();
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $platform = Platform::findOrFail($id);
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds) && (empty($platform->branch_id) || !in_array((int) $platform->branch_id, $scopedBranchIds, true))) {
            abort(403, __('System default platforms or other organizations\' platforms cannot be modified.'));
        }

        $platform->name = $request->name;
        $platform->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->name)));
        $platform->save();

        session()->flash('success', __('Platform updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $platform = Platform::findOrFail($id);
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds) && (empty($platform->branch_id) || !in_array((int) $platform->branch_id, $scopedBranchIds, true))) {
            abort(403, __('System default platforms or other organizations\' platforms cannot be deleted.'));
        }

        $platform->delete();
        session()->flash('success', __('Platform deleted successfully'));
        return back();
    }
}
