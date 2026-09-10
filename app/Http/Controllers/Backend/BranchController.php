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
        $image = $request->file('logo');
        $branch->save();
        if ($image) {
            $imgName = date('YmdHi') . $image->getClientOriginalName();
            $image->move('uploads/logo/', $imgName);
            $branch->logo = $imgName;
            $branch->save();
        }

        \App\Models\Customer::firstOrCreate(
            ['name' => 'Walk-in Customer', 'branch_id' => $branch->id],
            [
                'phone' => $request->phone ?: '0000000000',
                'address' => $request->address ?: 'Dhaka, Bangladesh',
                'status' => 1,
            ]
        );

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
        $image = $request->file('logo');
        if ($image) {
            $imgName = date('YmdHi') . $image->getClientOriginalName();
            $image->move('uploads/logo/', $imgName);
            $branch->logo = $imgName;
        }
        $branch->save();

        session()->flash('success', __('Branch updated successfully'));
        logActivity('Update Branch', "Branch '{$branch->name}' updated", $branch);
        return back();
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
