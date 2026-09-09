<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\CourierCodReconciliation;
use App\Models\BankAccount;
use App\Services\EcomDrive\CodReconciliationService;
use Illuminate\Http\Request;

class CodReconciliationController extends Controller
{
    use AutoMigratesEcomDrive;

    protected $reconciliationService;

    public function __construct(CodReconciliationService $reconciliationService)
    {
        $this->reconciliationService = $reconciliationService;
    }

    public function index()
    {
        $this->ensureEcomDriveMigrated();

        $reconciliations = CourierCodReconciliation::with(['bankAccount', 'creator', 'entries'])->latest()->paginate(20);
        return view('backend.pages.ecomdrive.reconciliation.index', compact('reconciliations'));
    }

    public function create()
    {
        $this->ensureEcomDriveMigrated();

        $bankAccounts = BankAccount::all();
        return view('backend.pages.ecomdrive.reconciliation.create', compact('bankAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'courier_name' => 'required|string',
            'settlement_date' => 'required|date',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'entries' => 'required|array|min:1',
        ]);

        $reconciliation = $this->reconciliationService->processSettlement(
            $request->courier_name,
            $request->statement_ref ?: 'STMT-' . time(),
            $request->settlement_date,
            $request->entries,
            $request->bank_account_id
        );

        return redirect()->route('ecomdrive.reconciliation.index')->with('success', 'Courier Remittance Reconciled successfully! Net payout deposited to bank account.');
    }
}