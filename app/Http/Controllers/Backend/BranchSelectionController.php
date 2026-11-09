<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BranchSelectionController extends Controller
{
    /**
     * Show the branch selection interface (bypassed to dashboard).
     */
    public function index()
    {
        $user = Auth::user();
        if ($user && !session()->has('branch_id')) {
            $userBranchId = $user->getRawOriginal('branch_id') ?: 1;
            $branch = Branch::find($userBranchId) ?: Branch::first();
            if ($branch) {
                session([
                    'branch_id'        => $branch->id,
                    'branch_name'      => $branch->name,
                    'branch_filter_id' => $branch->id
                ]);
            }
        }

        return redirect()->route('dashboard');
    }

    /**
     * Set the selected branch in session.
     */
    public function select(Request $request)
    {
        // Security check: only Admins or Super Admins can set/switch branches manually
        if (auth()->user()->role_id != 1 && !auth()->user()->isSuperAdmin()) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'branch_id' => 'required|exists:branches,id'
        ]);

        $scopedBranchIds = get_scoped_branch_ids();
        if (!empty($scopedBranchIds) && !in_array((int)$request->branch_id, $scopedBranchIds, true)) {
            return redirect()->route('dashboard')->with('error', __('Unauthorized branch selection.'));
        }

        // Save branch ID and Name in session
        $branch = Branch::find($request->branch_id);
        if (!$branch) {
            return redirect()->route('dashboard')->with('error', __('Branch not found or unauthorized.'));
        }
        session(['branch_id' => $branch->id]);
        session(['branch_name' => $branch->name]);
        session(['branch_filter_id' => $branch->id]);

        return redirect()->route('dashboard')->with('success', 'Branch selected successfully!');
    }
}
