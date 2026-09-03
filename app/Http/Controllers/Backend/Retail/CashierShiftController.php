<?php

namespace App\Http\Controllers\Backend\Retail;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Expense;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CashierShiftController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $activeShift = CashierShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest()
            ->first();

        $shifts = CashierShift::with(['user', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()
            ->paginate(20);

        // Compute live values for active shift
        if ($activeShift) {
            $this->recalculateShiftMetrics($activeShift);
        }

        $totalShiftsCount = CashierShift::count();
        $totalOverDiscrepancy = CashierShift::where('cash_difference', '>', 0)->sum('cash_difference');
        $totalShortDiscrepancy = CashierShift::where('cash_difference', '<', 0)->sum('cash_difference');

        return view('backend.pages.retail.shifts.index', compact(
            'shifts',
            'activeShift',
            'totalShiftsCount',
            'totalOverDiscrepancy',
            'totalShortDiscrepancy'
        ));
    }

    public function startShift(Request $request)
    {
        $request->validate([
            'opening_float' => 'required|numeric|min:0',
        ]);

        $userId = auth()->id();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        // Check if there is already an open shift
        $existing = CashierShift::where('user_id', $userId)->where('status', 'open')->first();
        if ($existing) {
            return redirect()->back()->with('warning', __('You already have an active open shift!'));
        }

        CashierShift::create([
            'user_id'          => $userId,
            'branch_id'        => $branchId,
            'opening_time'     => Carbon::now(),
            'opening_float'    => $request->opening_float,
            'expected_cash'    => $request->opening_float,
            'opening_note'     => $request->opening_note,
            'status'           => 'open',
        ]);

        return redirect()->back()->with('success', __('Cashier Shift started successfully!'));
    }

    public function closeShift(Request $request, $id)
    {
        $request->validate([
            'closing_cash_actual' => 'required|numeric|min:0',
        ]);

        $shift = CashierShift::findOrFail($id);
        if ($shift->status === 'closed') {
            return redirect()->back()->with('warning', __('This shift is already closed.'));
        }

        $this->recalculateShiftMetrics($shift);

        $actualCash = (float)$request->closing_cash_actual;
        $expectedCash = $shift->calculateExpectedCash();
        $diff = round($actualCash - $expectedCash, 2);

        $shift->update([
            'closing_time'        => Carbon::now(),
            'closing_cash_actual' => $actualCash,
            'expected_cash'       => $expectedCash,
            'cash_difference'     => $diff,
            'closing_note'        => $request->closing_note,
            'status'              => 'closed',
        ]);

        return redirect()->route('retail.shifts.z_report', $shift->id)
            ->with('success', __('Shift closed successfully! Printed Z-Report generated.'));
    }

    public function xReport($id)
    {
        $shift = CashierShift::with(['user', 'branch'])->findOrFail($id);
        $this->recalculateShiftMetrics($shift);

        return view('backend.pages.retail.shifts.x_report', compact('shift'));
    }

    public function zReport($id)
    {
        $shift = CashierShift::with(['user', 'branch'])->findOrFail($id);

        return view('backend.pages.retail.shifts.z_report', compact('shift'));
    }

    private function recalculateShiftMetrics(CashierShift $shift)
    {
        $startTime = $shift->opening_time;
        $endTime = $shift->closing_time ?: Carbon::now();

        $invoices = Invoice::where('user_id', $shift->user_id)
            ->whereBetween('created_at', [$startTime, $endTime])
            ->get();

        $cashSales = (float)$invoices->sum('cash_paid_amount') ?: (float)$invoices->sum('total_paid');
        $bankSales = (float)$invoices->sum('bank_paid_amount');
        $totalSales = (float)$invoices->sum('total_amount');
        $txnCount = $invoices->count();

        // Calculate expenses paid from cashier
        $expenses = Expense::where('user_id', $shift->user_id)
            ->whereBetween('created_at', [$startTime, $endTime])
            ->sum('amount');

        $shift->total_cash_sales = $cashSales;
        $shift->total_bank_sales = $bankSales;
        $shift->total_other_sales = max(0, $totalSales - $cashSales - $bankSales);
        $shift->total_expense_paid = (float)$expenses;
        $shift->total_transactions_count = $txnCount;
        $shift->expected_cash = $shift->calculateExpectedCash();
        $shift->save();
    }
}
