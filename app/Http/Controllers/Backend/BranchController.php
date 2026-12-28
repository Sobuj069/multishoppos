<?php

namespace App\Http\Controllers\Backend;

use App\Models\Branch;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branchs = Branch::forCurrentTenant()->orderBy('id', 'desc')->get();
        return view('backend.pages.branch.index', compact('branchs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $branch = new Branch();
        $branch->tenant_id = $user->tenant_id;
        $branch->name = $request->name;
        $branch->address = $request->address;
        $branch->email = $request->email;
        $branch->phone = $request->phone;
        $branch->shop_name = $request->shop_name;
        $branch->status = 1;
        $branch->created_by = $user->id;

        if ($user->isSuperAdmin() || $user->id == 1) {
            $branch->ssl_permission = $request->has('ssl_permission') ? 1 : 0;
            $branch->ssl_store_id = $request->ssl_store_id;
            $branch->ssl_store_password = $request->ssl_store_password;
            $branch->ssl_mode = $request->ssl_mode ?: 'sandbox';
        }

        $image = $request->file('logo');
        $branch->save();
        if ($image && $image->isValid()) {
            $ext = strtolower($image->getClientOriginalExtension());
            $mime = strtolower((string) $image->getMimeType());
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) && str_starts_with($mime, 'image/')) {
                $imgName = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $image->move(public_path('uploads/logo/'), $imgName);
                $branch->logo = $imgName;
                $branch->save();
            }
        }

        Branch::ensureDefaultsForBranch($branch->id);

        session()->flash('success', __('Branch created successfully'));
        logActivity('Create Branch', "Branch '{$branch->name}' created", $branch);
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = auth()->user();
        $branch = Branch::findOrFail($id);
        if ($user->tenant_id && (int)$branch->tenant_id !== (int)$user->tenant_id) {
            abort(403);
        }
        $branch->name = $request->name;
        $branch->address = $request->address;
        $branch->email = $request->email;
        $branch->phone = $request->phone;
        $branch->shop_name = $request->shop_name;

        if ($user->isSuperAdmin() || $user->id == 1) {
            $branch->ssl_permission = $request->has('ssl_permission') ? 1 : 0;
            $branch->ssl_store_id = $request->ssl_store_id;
            $branch->ssl_store_password = $request->ssl_store_password;
            $branch->ssl_mode = $request->ssl_mode ?: 'sandbox';
        }

        $image = $request->file('logo');
        if ($image && $image->isValid()) {
            $ext = strtolower($image->getClientOriginalExtension());
            $mime = strtolower((string) $image->getMimeType());
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) && str_starts_with($mime, 'image/')) {
                $imgName = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $image->move(public_path('uploads/logo/'), $imgName);
                $branch->logo = $imgName;
            }
        }
        $branch->save();

        session()->flash('success', __('Branch updated successfully'));
        logActivity('Update Branch', "Branch '{$branch->name}' updated", $branch);
        return back();
    }

    /**
     * Toggle SSLCommerz Gateway Permission (SuperAdmin Only)
     */
    public function toggleSsl(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->id != 1) {
            abort(403, 'Only SuperAdmin can manage SSL payment gateway permission.');
        }

        $branch = Branch::withoutGlobalScopes()->findOrFail($id);
        $branch->ssl_permission = $branch->ssl_permission ? 0 : 1;
        $branch->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'ssl_permission' => (int)$branch->ssl_permission,
                'message' => $branch->ssl_permission 
                    ? "SSLCommerz enabled for {$branch->name}" 
                    : "SSLCommerz disabled for {$branch->name}"
            ]);
        }

        return back()->with('success', $branch->ssl_permission 
            ? "SSLCommerz payment gateway enabled for {$branch->name}" 
            : "SSLCommerz payment gateway disabled for {$branch->name}");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = auth()->user();
        $branch = Branch::findOrFail($id);
        if ($user->tenant_id && (int)$branch->tenant_id !== (int)$user->tenant_id) {
            abort(403);
        }
        logActivity('Delete Branch', "Branch '{$branch->name}' deleted", $branch);
        $branch->delete();
        session()->flash('success', __('Branch deleted successfully'));
        return back();
    }

    // public function switch(Request $request)
    // {
    //     $request->validate([
    //         'branch_id' => 'required|exists:branches,id'
    //     ]);

    //     Session::put('branch_id', $request->branch_id);

    //     return back()->with('success', 'Branch switched successfully!');
    // }

    public function switch(Request $request)
    {
        if (!is_branch_switch_enabled() || !check_permission('switch.branch')) {
            session()->flash('error', __('Branch switching has been disabled by administrator.'));
            return back();
        }

        $user = auth()->user();
        if ($request->branch_id) {
            $branch = \App\Models\Branch::find($request->branch_id);
            if (!$branch) {
                session()->flash('error', __('Branch not found.'));
                return back();
            }

            // If user is a tenant, ensure branch belongs to their tenant
            if ($user && $user->tenant_id && (int)$branch->tenant_id !== (int)$user->tenant_id) {
                session()->flash('error', __('Unauthorized branch.'));
                return back();
            }

            session([
                'branch_id' => $branch->id,
                'branch_name' => $branch->name,
                'branch_filter_id' => $branch->id,
            ]);
        } else {
            session()->forget('branch_filter_id');
        }
        return back();
    }
}
