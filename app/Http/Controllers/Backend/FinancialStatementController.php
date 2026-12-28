<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AdCost;
use App\Models\Asset;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\DamageItem;
use App\Models\EmployeePayments;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\OwnerShip;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\ReturnItem;
use App\Models\ReturnPurchase;
use App\Models\Supplier;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialStatementController extends Controller
{
    /**
     * Common helper to resolve branch context and date filters
     */
    private function getFilterContext(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $sessionFilterBranchId = session('branch_filter_id', null);

        // Requested branch filter (superadmin can filter specifically)
        if ($userBranchId == 1) {
            $branchId = $request->filled('branch_id') ? $request->branch_id : $sessionFilterBranchId;
        } else {
            $branchId = $userBranchId;
        }

        // Date interval
        $rawFilter = strtolower($request->get('quick_filter', '30d'));
        $filterMap = [
            'today'        => '1d',
            '1d'           => '1d',
            'yesterday'    => '2d',
            '2d'           => '2d',
            'this_week'    => '7d',
            '7d'           => '7d',
            'this_month'   => '30d',
            '30d'          => '30d',
            'last_month'   => 'last_month',
            'this_quarter' => '90d',
            '90d'          => '90d',
            'this_year'    => '365d',
            '365d'         => '365d',
            'all_time'     => 'all',
            'all'          => 'all',
        ];
        $quickFilter = $filterMap[$rawFilter] ?? '30d';
        $now = Carbon::now();

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay()->toDateString();
            $endDate   = Carbon::parse($request->end_date)->endOfDay()->toDateString();
            $quickFilter = 'custom';
        } else {
            switch ($quickFilter) {
                case '1d':
                    $startDate = $now->toDateString();
                    $endDate   = $now->toDateString();
                    break;
                case '2d':
                    $startDate = $now->copy()->subDay()->toDateString();
                    $endDate   = $now->toDateString();
                    break;
                case '7d':
                    $startDate = $now->copy()->subDays(6)->toDateString();
                    $endDate   = $now->toDateString();
                    break;
                case '30d':
                    $startDate = $now->copy()->startOfMonth()->toDateString();
                    $endDate   = $now->copy()->endOfMonth()->toDateString();
                    break;
                case 'last_month':
                    $startDate = $now->copy()->subMonth()->startOfMonth()->toDateString();
                    $endDate   = $now->copy()->subMonth()->endOfMonth()->toDateString();
                    break;
                case '90d':
                    $startDate = $now->copy()->firstOfQuarter()->toDateString();
                    $endDate   = $now->copy()->lastOfQuarter()->toDateString();
                    break;
                case '365d':
                    $startDate = $now->copy()->startOfYear()->toDateString();
                    $endDate   = $now->copy()->endOfYear()->toDateString();
                    break;
                case 'all':
                    $startDate = '2000-01-01';
                    $endDate   = $now->copy()->endOfDay()->toDateString();
                    break;
                default:
                    $startDate = $now->copy()->startOfMonth()->toDateString();
                    $endDate   = $now->copy()->endOfMonth()->toDateString();
                    break;
            }
        }

        $allBranches = Branch::orderBy('name', 'asc')->get();

        return [
            'branchId'     => $branchId,
            'userBranchId' => $userBranchId,
            'startDate'    => $startDate,
            'endDate'      => $endDate,
            'quickFilter'  => $quickFilter,
            'allBranches'  => $allBranches,
        ];
    }

    /**
     * Compute Core Financial Ledger Balances across the system
     */
    private function computeFinancialMetrics($branchId, $startDate, $endDate)
    {
        // 1. REVENUE (SALES) & 2. COST OF GOODS SOLD (COGS) — Option A Unified Formula
        $branchScope = $branchId ? [(int) $branchId] : null;
        $optMetrics = \App\Models\InvoiceAdjustment::getDateRangeMetrics($startDate, $endDate, $branchScope);

        $grossSales = (float) ($optMetrics['base_net_sale'] + $optMetrics['adj_sale_diff']);
        $salesReturns = (float) $optMetrics['return_net_sale'];
        $netSales = (float) $optMetrics['net_sale'];

        // VAT Collected
        $vatQuery = Invoice::whereBetween('date', [$startDate, $endDate])
            ->where('status', '!=', 2)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $totalVat = (float) $vatQuery->sum('vat_amount');

        // Damages / Lost Stock
        $damageCost = (float) DamageItem::whereBetween('date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->sum('subtotal');

        $totalCogs = max(0, (float) $optMetrics['net_cogs'] + $damageCost);

        // 3. GROSS PROFIT
        $grossProfit = $netSales - $totalCogs;
        $grossMarginPercent = $netSales > 0 ? ($grossProfit / $netSales) * 100 : 0;

        // 4. OPERATING EXPENSES
        $generalExpensesQuery = Expense::whereBetween('date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $generalExpensesTotal = (float) $generalExpensesQuery->sum('amount');

        // Categorized Expenses breakdown
        $expensesByCategory = Expense::whereBetween('expenses.date', [$startDate, $endDate])
            ->when($branchId, fn($q) => $q->where('expenses.branch_id', $branchId))
            ->leftJoin('expense_categories', 'expenses.category_id', '=', 'expense_categories.id')
            ->select('expense_categories.name as category_name', DB::raw('SUM(expenses.amount) as total_amount'))
            ->groupBy('expense_categories.name')
            ->orderBy('total_amount', 'desc')
            ->get();

        // Marketing / Ad Costs
        $adCostsTotal = 0;
        if (class_exists(AdCost::class)) {
            $adCostsTotal = (float) AdCost::whereBetween('date', [$startDate, $endDate])->sum('amount');
        }

        // Staff Payroll Disbursements
        $payrollTotal = 0;
        if (class_exists(EmployeePayments::class)) {
            $payrollTotal = (float) EmployeePayments::whereBetween('date', [$startDate, $endDate])
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
                ->sum('payment');
        }

        $totalOperatingExpenses = $generalExpensesTotal + $adCostsTotal + $payrollTotal;

        // 5. NET PROFIT / LOSS
        $netProfit = $grossProfit - $totalOperatingExpenses;
        $netMarginPercent = $netSales > 0 ? ($netProfit / $netSales) * 100 : 0;

        // 6. ASSETS VALUATION (As of $endDate)
        // A. Cash & Bank balances
        $bankAccounts = BankAccount::where('status', 1)->get();
        $totalBankCash = 0;
        foreach ($bankAccounts as $acc) {
            $totalBankCash += (float) (function_exists('bank_balance') ? bank_balance($acc->id) : $acc->balance);
        }

        // B. Accounts Receivable (Customer Net Dues)
        $customerDuesQuery = Customer::where('id', '!=', 1);
        if ($branchId) {
            $customerDuesQuery->where('branch_id', $branchId);
        }
        $totalReceivables = (float) $customerDuesQuery->sum('due_amount');

        // C. Merchandise Inventory Asset Value (strictly branch-scoped & unit-factor accurate)
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $productsQuery = Product::with('unit.related_unit')->where('status', 1)->where('is_service', 0);
        if ($branchId) {
            $validPIds = function_exists('get_valid_branch_product_ids') ? get_valid_branch_product_ids($branchId) : [];
            $productsQuery->whereIn('id', !empty($validPIds) ? $validPIds : [0]);
        } elseif (!empty($scopedBranchIds)) {
            $validPIds = function_exists('get_valid_branch_product_ids') ? get_valid_branch_product_ids() : [];
            $productsQuery->whereIn('id', !empty($validPIds) ? $validPIds : [0]);
        }
        $totalInventoryValue = 0;
        $products = $productsQuery->get();
        if (function_exists('preload_product_stock_batch') && $products->isNotEmpty()) {
            preload_product_stock_batch($products->pluck('id')->all(), $branchId, false);
        }
        foreach ($products as $p) {
            $qty = (float) (function_exists('product_fake_stock_val') ? product_fake_stock_val($p, $branchId) : ($p->main_qty ?? 0));
            if ($qty > 0) {
                $unitCost = function_exists('product_purchase_unit_cost')
                    ? (float) product_purchase_unit_cost($p, $branchId)
                    : (float) ($p->purchase_price ?? 0);
                $totalInventoryValue += ($qty * $unitCost);
            }
        }

        // D. Fixed Assets (Property, Plant, Equipment)
        $fixedAssetsQuery = Asset::query();
        if ($branchId) {
            $fixedAssetsQuery->where('branch_id', $branchId);
        }
        $totalFixedAssets = (float) $fixedAssetsQuery->selectRaw('SUM(purchase_cost * quantity) as total_asset')->value('total_asset');

        $totalCurrentAssets = $totalBankCash + $totalReceivables + $totalInventoryValue;
        $totalAssets = $totalCurrentAssets + $totalFixedAssets;

        // 7. LIABILITIES (As of $endDate)
        // A. Accounts Payable (Supplier Net Dues)
        $supplierDuesQuery = Supplier::query();
        if ($branchId) {
            $supplierDuesQuery->where('branch_id', $branchId);
        }
        $totalPayables = (float) $supplierDuesQuery->sum('due_amount');

        $totalCurrentLiabilities = $totalPayables + $totalVat;
        $totalLiabilities = $totalCurrentLiabilities;

        // 8. EQUITY
        $ownerEquity = (float) OwnerShip::selectRaw('SUM(deposit - withdraw) as total_equity')->value('total_equity');
        if ($ownerEquity <= 0) {
            // Standard baseline initial capital if not explicitly logged
            $ownerEquity = max(0, $totalAssets - $totalLiabilities - $netProfit);
        }

        $retainedEarnings = $netProfit;
        $totalEquity = $ownerEquity + $retainedEarnings;

        return [
            'grossSales'             => $grossSales,
            'salesReturns'           => $salesReturns,
            'netSales'               => $netSales,
            'totalVat'               => $totalVat,
            'grossCogs'              => $grossCogs,
            'returnsCogs'            => $returnsCogs,
            'damageCost'             => $damageCost,
            'totalCogs'              => $totalCogs,
            'grossProfit'            => $grossProfit,
            'grossMarginPercent'     => $grossMarginPercent,
            'generalExpensesTotal'   => $generalExpensesTotal,
            'expensesByCategory'     => $expensesByCategory,
            'adCostsTotal'           => $adCostsTotal,
            'payrollTotal'           => $payrollTotal,
            'totalOperatingExpenses' => $totalOperatingExpenses,
            'operatingProfit'        => $grossProfit - $totalOperatingExpenses,
            'taxAmount'              => 0,
            'netProfit'              => $netProfit,
            'netMarginPercent'       => $netMarginPercent,
            'bankAccounts'           => $bankAccounts,
            'totalBankCash'          => $totalBankCash,
            'totalReceivables'       => $totalReceivables,
            'totalInventoryValue'    => $totalInventoryValue,
            'totalFixedAssets'       => $totalFixedAssets,
            'totalCurrentAssets'     => $totalCurrentAssets,
            'totalAssets'            => $totalAssets,
            'totalPayables'          => $totalPayables,
            'totalCurrentLiabilities'=> $totalCurrentLiabilities,
            'totalLiabilities'       => $totalLiabilities,
            'ownerEquity'            => $ownerEquity,
            'retainedEarnings'       => $retainedEarnings,
            'totalEquity'            => $totalEquity,
        ];
    }

    /**
     * 1. Chart of Accounts
     */
    public function chartOfAccounts(Request $request)
    {
        $ctx = $this->getFilterContext($request);
        $m = $this->computeFinancialMetrics($ctx['branchId'], $ctx['startDate'], $ctx['endDate']);

        // Build Standard 5-Tier Chart of Accounts list
        $accounts = [
            // ASSETS (1000s)
            [
                'code'           => '1010',
                'name'           => __('Cash & Bank Accounts'),
                'type'           => 'Asset',
                'category'       => 'Current Asset',
                'normal_balance' => 'Debit',
                'balance'        => $m['totalBankCash'],
                'notes'          => __('Combined liquid cash and all active bank balances'),
            ],
            [
                'code'           => '1020',
                'name'           => __('Accounts Receivable (Customer Dues)'),
                'type'           => 'Asset',
                'category'       => 'Current Asset',
                'normal_balance' => 'Debit',
                'balance'        => $m['totalReceivables'],
                'notes'          => __('Outstanding customer balances from credit sales'),
            ],
            [
                'code'           => '1030',
                'name'           => __('Merchandise Inventory Asset'),
                'type'           => 'Asset',
                'category'       => 'Current Asset',
                'normal_balance' => 'Debit',
                'balance'        => $m['totalInventoryValue'],
                'notes'          => __('Current stock value based on purchase cost'),
            ],
            [
                'code'           => '1510',
                'name'           => __('Property, Equipment & Fixed Assets'),
                'type'           => 'Asset',
                'category'       => 'Fixed Asset',
                'normal_balance' => 'Debit',
                'balance'        => $m['totalFixedAssets'],
                'notes'          => __('Office furniture, IT machinery, and hardware assets'),
            ],

            // LIABILITIES (2000s)
            [
                'code'           => '2010',
                'name'           => __('Accounts Payable (Supplier Dues)'),
                'type'           => 'Liability',
                'category'       => 'Current Liability',
                'normal_balance' => 'Credit',
                'balance'        => $m['totalPayables'],
                'notes'          => __('Outstanding credit balances payable to suppliers'),
            ],
            [
                'code'           => '2020',
                'name'           => __('VAT & Tax Payable'),
                'type'           => 'Liability',
                'category'       => 'Current Liability',
                'normal_balance' => 'Credit',
                'balance'        => $m['totalVat'],
                'notes'          => __('Collected VAT & government taxes payable'),
            ],

            // EQUITY (3000s)
            [
                'code'           => '3010',
                'name'           => __("Owner's Capital & Partner Equity"),
                'type'           => 'Equity',
                'category'       => 'Equity',
                'normal_balance' => 'Credit',
                'balance'        => $m['ownerEquity'],
                'notes'          => __('Capital invested by business partners/owners'),
            ],
            [
                'code'           => '3020',
                'name'           => __('Retained Earnings (Net Profit/Loss)'),
                'type'           => 'Equity',
                'category'       => 'Equity',
                'normal_balance' => 'Credit',
                'balance'        => $m['retainedEarnings'],
                'notes'          => __('Net accumulated profit/loss for the period'),
            ],

            // REVENUE (4000s)
            [
                'code'           => '4010',
                'name'           => __('Gross Sales Revenue'),
                'type'           => 'Revenue',
                'category'       => 'Operating Revenue',
                'normal_balance' => 'Credit',
                'balance'        => $m['grossSales'],
                'notes'          => __('Total product sales invoices before returns'),
            ],
            [
                'code'           => '4020',
                'name'           => __('Sales Returns & Allowances'),
                'type'           => 'Revenue',
                'category'       => 'Contra-Revenue',
                'normal_balance' => 'Debit',
                'balance'        => $m['salesReturns'],
                'notes'          => __('Returned sales deductable from gross revenue'),
            ],

            // EXPENSES (5000s)
            [
                'code'           => '5010',
                'name'           => __('Cost of Goods Sold (COGS)'),
                'type'           => 'Expense',
                'category'       => 'Cost of Sales',
                'normal_balance' => 'Debit',
                'balance'        => $m['totalCogs'],
                'notes'          => __('Direct product purchase cost for invoiced items'),
            ],
            [
                'code'           => '5020',
                'name'           => __('Operating & General Expenses'),
                'type'           => 'Expense',
                'category'       => 'Operating Expense',
                'normal_balance' => 'Debit',
                'balance'        => $m['generalExpensesTotal'],
                'notes'          => __('Rent, utilities, office stationery, and bill expenses'),
            ],
            [
                'code'           => '5030',
                'name'           => __('Marketing & Ad Spend'),
                'type'           => 'Expense',
                'category'       => 'Operating Expense',
                'normal_balance' => 'Debit',
                'balance'        => $m['adCostsTotal'],
                'notes'          => __('Digital ads, campaign, and marketing spend'),
            ],
            [
                'code'           => '5040',
                'name'           => __('Salaries & Payroll Wages'),
                'type'           => 'Expense',
                'category'       => 'Operating Expense',
                'normal_balance' => 'Debit',
                'balance'        => $m['payrollTotal'],
                'notes'          => __('Employee salary payments and payroll bonuses'),
            ],
        ];

        return view('backend.pages.financial.chart_of_accounts', array_merge($ctx, [
            'metrics'  => $m,
            'accounts' => $accounts,
        ]));
    }

    /**
     * 2. Profit & Loss Statement (Income Statement)
     */
    public function profitLoss(Request $request)
    {
        $ctx = $this->getFilterContext($request);
        $m = $this->computeFinancialMetrics($ctx['branchId'], $ctx['startDate'], $ctx['endDate']);

        return view('backend.pages.financial.profit_loss', array_merge($ctx, $m, [
            'metrics' => $m,
            'expenseCategories' => $m['expensesByCategory'] ?? [],
        ]));
    }

    /**
     * 3. Trial Balance
     */
    public function trialBalance(Request $request)
    {
        $ctx = $this->getFilterContext($request);
        $m = $this->computeFinancialMetrics($ctx['branchId'], $ctx['startDate'], $ctx['endDate']);

        // Build list of all active ledger balances
        $rows = [
            // Assets (Debit)
            ['code' => '1010', 'name' => __('Cash & Bank Accounts'), 'type' => 'Asset', 'debit' => $m['totalBankCash'], 'credit' => 0],
            ['code' => '1020', 'name' => __('Accounts Receivable (Customer Dues)'), 'type' => 'Asset', 'debit' => $m['totalReceivables'], 'credit' => 0],
            ['code' => '1030', 'name' => __('Merchandise Inventory Asset'), 'type' => 'Asset', 'debit' => $m['totalInventoryValue'], 'credit' => 0],
            ['code' => '1510', 'name' => __('Property, Plant & Equipment (Assets)'), 'type' => 'Asset', 'debit' => $m['totalFixedAssets'], 'credit' => 0],
            
            // Contra-revenue & Expenses (Debit)
            ['code' => '4020', 'name' => __('Sales Returns & Deductions'), 'type' => 'Contra-Revenue', 'debit' => $m['salesReturns'], 'credit' => 0],
            ['code' => '5010', 'name' => __('Cost of Goods Sold (COGS)'), 'type' => 'Expense', 'debit' => $m['totalCogs'], 'credit' => 0],
            ['code' => '5020', 'name' => __('General Operating Expenses'), 'type' => 'Expense', 'debit' => $m['generalExpensesTotal'], 'credit' => 0],
            ['code' => '5030', 'name' => __('Marketing & Advertising Costs'), 'type' => 'Expense', 'debit' => $m['adCostsTotal'], 'credit' => 0],
            ['code' => '5040', 'name' => __('Employee Salaries & Payroll'), 'type' => 'Expense', 'debit' => $m['payrollTotal'], 'credit' => 0],

            // Liabilities & Revenues (Credit)
            ['code' => '2010', 'name' => __('Accounts Payable (Supplier Dues)'), 'type' => 'Liability', 'debit' => 0, 'credit' => $m['totalPayables']],
            ['code' => '2020', 'name' => __('VAT & Tax Payable'), 'type' => 'Liability', 'debit' => 0, 'credit' => $m['totalVat']],
            ['code' => '3010', 'name' => __("Owner's Equity & Partner Capital"), 'type' => 'Equity', 'debit' => 0, 'credit' => $m['ownerEquity']],
            ['code' => '4010', 'name' => __('Gross Sales Revenue'), 'type' => 'Revenue', 'debit' => 0, 'credit' => $m['grossSales']],
        ];

        // Sum Debits and Credits
        $totalDebit = 0;
        $totalCredit = 0;
        foreach ($rows as $row) {
            $totalDebit  += $row['debit'];
            $totalCredit += $row['credit'];
        }

        // Difference / Balancing audit
        $difference = round(abs($totalDebit - $totalCredit), 2);
        $isBalanced = ($difference <= 1.0); // Within minor rounding tolerance

        return view('backend.pages.financial.trial_balance', array_merge($ctx, [
            'metrics'     => $m,
            'rows'        => $rows,
            'totalDebit'  => $totalDebit,
            'totalCredit' => $totalCredit,
            'difference'  => $difference,
            'isBalanced'  => $isBalanced,
        ]));
    }

    /**
     * 4. Balance Sheet
     */
    public function balanceSheet(Request $request)
    {
        $ctx = $this->getFilterContext($request);
        $m = $this->computeFinancialMetrics($ctx['branchId'], $ctx['startDate'], $ctx['endDate']);

        $totalLiabilitiesAndEquity = $m['totalLiabilities'] + $m['totalEquity'];
        $balanceDiff = round(abs($m['totalAssets'] - $totalLiabilitiesAndEquity), 2);
        $isBalanced = ($balanceDiff <= 1.0);

        return view('backend.pages.financial.balance_sheet', array_merge($ctx, [
            'metrics'                   => $m,
            'totalLiabilitiesAndEquity' => $totalLiabilitiesAndEquity,
            'balanceDiff'               => $balanceDiff,
            'isBalanced'                => $isBalanced,
        ]));
    }

    /**
     * 5. Financial Analytics & Visual Dashboard
     */
    public function analytics(Request $request)
    {
        $ctx = $this->getFilterContext($request);
        $m = $this->computeFinancialMetrics($ctx['branchId'], $ctx['startDate'], $ctx['endDate']);

        // Monthly 6-Month Trend Data for Charts
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthObj = Carbon::now()->subMonths($i);
            $mStart = $monthObj->copy()->startOfMonth()->toDateString();
            $mEnd   = $monthObj->copy()->endOfMonth()->toDateString();
            $monthLabel = $monthObj->format('M Y');

            $mInvQuery = InvoiceItem::whereBetween('date', [$mStart, $mEnd])
                ->when($ctx['branchId'], fn($q) => $q->where('branch_id', $ctx['branchId']));
            $mSales = (float) InvoiceItem::getFakeSum($mInvQuery, 'inv_subtotal');

            $mRetQuery = ReturnItem::whereBetween('date', [$mStart, $mEnd])
                ->when($ctx['branchId'], fn($q) => $q->where('branch_id', $ctx['branchId']));
            $mReturns = (float) $mRetQuery->sum('subtotal');
            $mNetSales = max(0, $mSales - $mReturns);

            $mExpQuery = Expense::whereBetween('date', [$mStart, $mEnd])
                ->when($ctx['branchId'], fn($q) => $q->where('branch_id', $ctx['branchId']));
            $mExpenses = (float) $mExpQuery->sum('amount');

            $monthlyTrend[] = [
                'month'    => $monthLabel,
                'sales'    => round($mNetSales, 2),
                'expenses' => round($mExpenses, 2),
                'profit'   => round($mNetSales - $mExpenses, 2),
            ];
        }

        // Branch-wise comparative performance (if multiple branches exist)
        $branchPerformance = [];
        if ($ctx['userBranchId'] == 1) {
            foreach ($ctx['allBranches'] as $branch) {
                $bSalesQuery = InvoiceItem::whereBetween('date', [$ctx['startDate'], $ctx['endDate']])
                    ->where('branch_id', $branch->id);
                $bSales = (float) InvoiceItem::getFakeSum($bSalesQuery, 'inv_subtotal');

                $bExpQuery = Expense::whereBetween('date', [$ctx['startDate'], $ctx['endDate']])
                    ->where('branch_id', $branch->id);
                $bExp = (float) $bExpQuery->sum('amount');

                $branchPerformance[] = [
                    'name'     => $branch->name,
                    'sales'    => $bSales,
                    'expenses' => $bExp,
                    'profit'   => $bSales - $bExp,
                ];
            }
        }

        // Financial Ratios
        $currentRatio = $m['totalCurrentLiabilities'] > 0 ? round($m['totalCurrentAssets'] / $m['totalCurrentLiabilities'], 2) : $m['totalCurrentAssets'];
        $expenseToRevenueRatio = $m['netSales'] > 0 ? round(($m['totalOperatingExpenses'] / $m['netSales']) * 100, 1) : 0;
        $inventoryTurnover = $m['totalInventoryValue'] > 0 ? round($m['totalCogs'] / $m['totalInventoryValue'], 2) : 0;

        return view('backend.pages.financial.analytics', array_merge($ctx, [
            'metrics'               => $m,
            'monthlyTrend'          => $monthlyTrend,
            'branchPerformance'     => $branchPerformance,
            'currentRatio'          => $currentRatio,
            'expenseToRevenueRatio' => $expenseToRevenueRatio,
            'inventoryTurnover'     => $inventoryTurnover,
        ]));
    }
}
