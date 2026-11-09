<?php

namespace App\Http\Controllers\Backend;

use App\Models\Branch;
use App\Models\OwnerShip;
use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\BankTransaction;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class BankTransactionController extends Controller
{
    public function deposit()
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        // All active bank accounts
        $bank_accounts = BankAccount::where('status', 1)->get();
        foreach ($bank_accounts as $acc) {
            $acc->current_balance = (float) current_balance($acc->id);
        }

        $owners = OwnerShip::where('status', 1)->get();
        $allBranch = Branch::forCurrentTenant()->orderBy('id', 'asc')->get();

        $recentDepositsQuery = BankTransaction::with(['bank_account', 'user', 'branch'])
            ->where('trans_type', 'deposit')
            ->latest('id')
            ->take(5);

        if (!$isGlobalSuperAdmin) {
            $recentDepositsQuery->whereIn('branch_id', $scopedBranchIds);
        } elseif ($filterBranchId) {
            $recentDepositsQuery->where('branch_id', $filterBranchId);
        }
        $recent_deposits = $recentDepositsQuery->get();

        return view('backend.pages.account.deposit', compact('bank_accounts', 'owners', 'allBranch', 'recent_deposits'));
    }

    public function depositStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'bank_id' => 'required',
            'owner_id' => 'required',
            'deposit_amount' => 'required|numeric|min:0.01',
        ]);

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        $branchId = null;
        if (!$isGlobalSuperAdmin) {
            $branchId = auth()->user()->branch_id;
            if (!$branchId || !in_array((int)$branchId, $scopedBranchIds, true)) {
                $branchId = (int)($scopedBranchIds[0] ?? 1);
            }
        } else {
            $branchId = (int)($request->branch_id ?: ($filterBranchId ?: (auth()->user()->branch_id ?: 1)));
        }

        $bank_transaction = new BankTransaction();
        $bank_transaction->trans_type = 'deposit';
        $bank_transaction->pay_type = 'ownpay';
        $bank_transaction->owner_id = $request->owner_id;
        $bank_transaction->branch_id = $branchId;
        $bank_transaction->date = $request->date;
        $bank_transaction->bank_id = $request->bank_id;
        $bank_transaction->amount = (float)$request->deposit_amount;
        $bank_transaction->note = $request->note;
        $bank_transaction->status = 1;
        $bank_transaction->created_by = auth()->user()->id;
        $bank_transaction->save();

        DB::transaction(function () use ($request, $branchId) {
            $transaction = new Transaction();
            $transaction->branch_id = $branchId;
            $transaction->transaction_type = 'Owner Deposit';
            $transaction->date = $request->date ?: Carbon::now()->format('Y-m-d');
            $transaction->owner_id = $request->owner_id;
            $transaction->bank_id = $request->bank_id;
            $transaction->debit = (float)$request->deposit_amount;
            $transaction->credit = null;
            $transaction->created_by = auth()->user()->id;
            $transaction->save();
        });

        session()->flash('success', __('Deposit successfully credited to account.'));
        return redirect()->route('bank-account.index');
    }

    public function withdraw()
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        // All active bank accounts
        $bank_accounts = BankAccount::where('status', 1)->get();
        foreach ($bank_accounts as $acc) {
            $acc->current_balance = (float) current_balance($acc->id);
        }

        $owners = OwnerShip::where('status', 1)->get();
        $allBranch = Branch::forCurrentTenant()->orderBy('id', 'asc')->get();

        $recentWithdrawalsQuery = BankTransaction::with(['bank_account', 'user', 'branch'])
            ->where('trans_type', 'withdraw')
            ->latest('id')
            ->take(5);

        if (!$isGlobalSuperAdmin) {
            $recentWithdrawalsQuery->whereIn('branch_id', $scopedBranchIds);
        } elseif ($filterBranchId) {
            $recentWithdrawalsQuery->where('branch_id', $filterBranchId);
        }
        $recent_withdrawals = $recentWithdrawalsQuery->get();

        return view('backend.pages.account.withdraw', compact('bank_accounts', 'owners', 'allBranch', 'recent_withdrawals'));
    }

    public function withdrawStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'bank_id' => 'required',
            'withdraw_amount' => 'required|numeric|min:0.01',
        ]);

        $availableBalance = (float) current_balance($request->bank_id);
        $withdrawAmount = (float) $request->withdraw_amount;

        if ($withdrawAmount > $availableBalance) {
            session()->flash('error', __('Withdrawal amount (:amount) exceeds current available balance (:balance).', [
                'amount' => number_format($withdrawAmount, 2),
                'balance' => number_format($availableBalance, 2)
            ]));
            return back()->withInput();
        }

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        $branchId = null;
        if (!$isGlobalSuperAdmin) {
            $branchId = auth()->user()->branch_id;
            if (!$branchId || !in_array((int)$branchId, $scopedBranchIds, true)) {
                $branchId = (int)($scopedBranchIds[0] ?? 1);
            }
        } else {
            $branchId = (int)($request->branch_id ?: ($filterBranchId ?: (auth()->user()->branch_id ?: 1)));
        }

        $bank_transaction = new BankTransaction();
        $bank_transaction->trans_type = 'withdraw';
        $bank_transaction->pay_type = 'ownwith';
        $bank_transaction->date = $request->date;
        $bank_transaction->bank_id = $request->bank_id;
        $bank_transaction->owner_id = $request->owner_id;
        $bank_transaction->amount = $withdrawAmount;
        $bank_transaction->note = $request->note;
        $bank_transaction->branch_id = $branchId;
        $bank_transaction->status = 1;
        $bank_transaction->created_by = auth()->user()->id;
        $bank_transaction->save();

        DB::transaction(function () use ($request, $branchId, $withdrawAmount) {
            $transaction = new Transaction();
            $transaction->transaction_type = 'Owner Withdraw';
            $transaction->date = $request->date ?: Carbon::now()->format('Y-m-d');
            $transaction->branch_id = $branchId;
            $transaction->owner_id = $request->owner_id;
            $transaction->bank_id = $request->bank_id;
            $transaction->debit = null;
            $transaction->credit = $withdrawAmount;
            $transaction->created_by = auth()->user()->id;
            $transaction->save();
        });

        session()->flash('success', __('Withdrawal successfully debited from account.'));
        return redirect()->route('bank-account.index');
    }

    public function bankTransferIndex()
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        $query = BankTransaction::with(['from_bank_account', 'to_bank_account', 'user', 'branch'])
            ->where('trans_type', 'transfer');

        if (!$isGlobalSuperAdmin) {
            $query->whereIn('branch_id', $scopedBranchIds);
        } elseif ($filterBranchId) {
            $query->where('branch_id', $filterBranchId);
        }

        $totalTransfersSum = (float) (clone $query)->sum('amount');
        $transfersCount = (clone $query)->count();

        $bank_transfers = $query->orderBy('id', 'DESC')->paginate(15);

        $all_accounts = BankAccount::where('status', 1)->get();
        foreach ($all_accounts as $acc) {
            $acc->current_balance = (float) current_balance($acc->id);
        }

        $allBranch = Branch::forCurrentTenant()->orderBy('id', 'asc')->get();

        return view('backend.pages.account.transfer.index', compact(
            'bank_transfers',
            'all_accounts',
            'allBranch',
            'totalTransfersSum',
            'transfersCount'
        ));
    }

    public function bankTransferStore(Request $request)
    {
        $request->validate([
            'from_bank_id' => 'required',
            'to_bank_id' => 'required|different:from_bank_id',
            'date' => 'required|date',
            'transfer_amount' => 'required|numeric|min:0.01',
        ]);

        $availableBalance = (float) current_balance($request->from_bank_id);
        $transferAmount = (float) $request->transfer_amount;

        if ($transferAmount > $availableBalance) {
            session()->flash('error', __('Transfer amount (:amount) exceeds current available balance (:balance).', [
                'amount' => number_format($transferAmount, 2),
                'balance' => number_format($availableBalance, 2)
            ]));
            return back()->withInput();
        }

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        $branchId = null;
        if (!$isGlobalSuperAdmin) {
            $branchId = auth()->user()->branch_id;
            if (!$branchId || !in_array((int)$branchId, $scopedBranchIds, true)) {
                $branchId = (int)($scopedBranchIds[0] ?? 1);
            }
        } else {
            $branchId = (int)($request->branch_id ?: ($filterBranchId ?: (auth()->user()->branch_id ?: 1)));
        }

        $bank_transaction = new BankTransaction();
        $bank_transaction->trans_type = 'transfer';
        $bank_transaction->pay_type = 'transfer';
        $bank_transaction->date = $request->date;
        $bank_transaction->branch_id = $branchId;
        $bank_transaction->from_bank_id = $request->from_bank_id;
        $bank_transaction->to_bank_id = $request->to_bank_id;
        $bank_transaction->amount = $transferAmount;
        $bank_transaction->note = $request->note;
        $bank_transaction->status = 1;
        $bank_transaction->created_by = auth()->user()->id;
        $bank_transaction->save();

        session()->flash('success', __('Bank Transfer completed successfully.'));
        return back();
    }

    public function transactionHistory(Request $request)
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        $query = BankTransaction::with(['bank_account', 'from_bank_account', 'to_bank_account', 'user', 'branch']);

        if (!$isGlobalSuperAdmin) {
            $query->whereIn('branch_id', $scopedBranchIds);
        } else {
            if ($filterBranchId) {
                $query->where('branch_id', $filterBranchId);
            }
        }

        if ($request->filled('bank_id')) {
            $bankId = $request->bank_id;
            $query->where(function($q) use ($bankId) {
                $q->where('bank_id', $bankId)
                  ->orWhere('from_bank_id', $bankId)
                  ->orWhere('to_bank_id', $bankId);
            });
        }

        if ($request->filled('trans_type')) {
            $query->where('trans_type', $request->trans_type);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $totalDepositSum = (float) (clone $query)->where('trans_type', 'deposit')->sum('amount');
        $totalWithdrawSum = (float) (clone $query)->where('trans_type', 'withdraw')->sum('amount');
        $totalTransferSum = (float) (clone $query)->where('trans_type', 'transfer')->sum('amount');

        $data['bank_transactions'] = $query->orderBy('date', 'DESC')->orderBy('id', 'DESC')->paginate(20);
        $data['totalDepositSum'] = $totalDepositSum;
        $data['totalWithdrawSum'] = $totalWithdrawSum;
        $data['totalTransferSum'] = $totalTransferSum;
        $data['all_bank_accounts'] = BankAccount::where('status', 1)->get();
        $data['sdate'] = $request->start_date;
        $data['edate'] = $request->end_date;

        return view('backend.pages.account.transaction', $data);
    }
}
