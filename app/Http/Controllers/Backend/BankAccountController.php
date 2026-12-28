<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function index()
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        $bank_accounts = BankAccount::orderBy('id', 'asc')->get();

        // Calculate treasury metrics
        $totalBalance = 0;
        $activeCount = 0;

        foreach ($bank_accounts as $account) {
            $bal = (float) current_balance($account->id);
            $account->current_balance = $bal;
            if ($account->status == 1) {
                $totalBalance += $bal;
                $activeCount++;
            }
        }

        // Monthly Inflow (Deposits) and Outflow (Withdrawals)
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $inflowQuery = BankTransaction::where('trans_type', 'deposit')
            ->whereBetween('date', [$startOfMonth, $endOfMonth]);
        $outflowQuery = BankTransaction::where('trans_type', 'withdraw')
            ->whereBetween('date', [$startOfMonth, $endOfMonth]);

        if (!$isGlobalSuperAdmin) {
            $inflowQuery->whereIn('branch_id', $scopedBranchIds);
            $outflowQuery->whereIn('branch_id', $scopedBranchIds);
        } elseif ($filterBranchId) {
            $inflowQuery->where('branch_id', $filterBranchId);
            $outflowQuery->where('branch_id', $filterBranchId);
        }

        $monthlyInflow = (float) $inflowQuery->sum('amount');
        $monthlyOutflow = (float) $outflowQuery->sum('amount');

        // Recent transactions for banking activity feed
        $recentTxQuery = BankTransaction::with(['bank_account', 'from_bank_account', 'to_bank_account', 'user'])
            ->latest('id')
            ->take(6);

        if (!$isGlobalSuperAdmin) {
            $recentTxQuery->whereIn('branch_id', $scopedBranchIds);
        } elseif ($filterBranchId) {
            $recentTxQuery->where('branch_id', $filterBranchId);
        }
        $recentTransactions = $recentTxQuery->get();

        return view('backend.pages.account.bank_account.index', compact(
            'bank_accounts',
            'totalBalance',
            'activeCount',
            'monthlyInflow',
            'monthlyOutflow',
            'recentTransactions'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:191',
            'account_number' => 'required|string|max:191',
        ]);

        $bank_account = new BankAccount();
        $bank_account->bank_name = $request->bank_name;
        $bank_account->account_number = $request->account_number;
        $bank_account->opening_balance = (float)($request->opening_balance ?? 0);
        $bank_account->status = 1;
        $bank_account->created_by = auth()->user()->id;
        $bank_account->save();

        session()->flash('success', __('Bank Account created successfully'));
        return back();
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'bank_name' => 'required|string|max:191',
            'account_number' => 'required|string|max:191',
        ]);

        $bank_account = BankAccount::findOrFail($id);
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds) && (empty($bank_account->branch_id) || !in_array((int) $bank_account->branch_id, $scopedBranchIds, true))) {
            abort(403, __('You cannot modify a system default or another organization\'s bank account.'));
        }

        $bank_account->bank_name = $request->bank_name;
        $bank_account->account_number = $request->account_number;
        $bank_account->save();

        session()->flash('success', __('Bank Account updated successfully'));
        return back();
    }

    public function destroy(string $id)
    {
        $bank_account = BankAccount::findOrFail($id);
        if ($bank_account->id == 1) {
            session()->flash('error', __('Default primary account cannot be deleted.'));
            return back();
        }
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds) && (empty($bank_account->branch_id) || !in_array((int) $bank_account->branch_id, $scopedBranchIds, true))) {
            abort(403, __('You cannot delete a system default or another organization\'s bank account.'));
        }

        $bank_account->delete();
        session()->flash('success', __('Bank Account deleted successfully'));
        return back();
    }

    public function create()
    {
        return redirect()->route('bank-account.index');
    }
}
