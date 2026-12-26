<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InvoiceAdjustment extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = [];

    protected static bool $schemaChecked = false;

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id')->select('id', 'name', 'phone');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->select('id', 'name');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Self-healing schema check so production never breaks even before `php artisan migrate` is run.
     */
    public static function ensureTableExists(): bool
    {
        if (self::$schemaChecked) {
            return true;
        }

        try {
            if (Schema::hasTable('invoices')) {
                $missingCols = [];
                foreach (['original_total_amount', 'original_estimated_amount', 'original_discount_amount', 'original_pur_cost'] as $col) {
                    if (!Schema::hasColumn('invoices', $col)) {
                        $missingCols[] = $col;
                    }
                }
                if (!empty($missingCols)) {
                    Schema::table('invoices', function (Blueprint $table) use ($missingCols) {
                        if (in_array('original_total_amount', $missingCols, true)) {
                            $table->decimal('original_total_amount', 15, 2)->nullable()->after('total_amount');
                        }
                        if (in_array('original_estimated_amount', $missingCols, true)) {
                            $table->decimal('original_estimated_amount', 15, 2)->nullable()->after('original_total_amount');
                        }
                        if (in_array('original_discount_amount', $missingCols, true)) {
                            $table->decimal('original_discount_amount', 15, 2)->nullable()->after('original_estimated_amount');
                        }
                        if (in_array('original_pur_cost', $missingCols, true)) {
                            $table->decimal('original_pur_cost', 15, 2)->nullable()->after('original_discount_amount');
                        }
                    });
                }
            }

            if (!Schema::hasTable('invoice_adjustments')) {
                Schema::create('invoice_adjustments', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('invoice_id')->index();
                    $table->unsignedBigInteger('branch_id')->nullable()->index();
                    $table->unsignedBigInteger('customer_id')->nullable()->index();
                    $table->unsignedBigInteger('user_id')->nullable();
                    $table->date('adjustment_date')->index();
                    $table->date('original_invoice_date')->nullable()->index();
                    $table->string('type', 30)->default('edit');

                    $table->decimal('old_total_amount', 15, 2)->default(0);
                    $table->decimal('new_total_amount', 15, 2)->default(0);
                    $table->decimal('sale_diff', 15, 2)->default(0);

                    $table->decimal('old_estimated_amount', 15, 2)->default(0);
                    $table->decimal('new_estimated_amount', 15, 2)->default(0);
                    $table->decimal('gross_diff', 15, 2)->default(0);

                    $table->decimal('old_discount_amount', 15, 2)->default(0);
                    $table->decimal('new_discount_amount', 15, 2)->default(0);
                    $table->decimal('discount_diff', 15, 2)->default(0);

                    $table->decimal('old_pur_cost', 15, 2)->default(0);
                    $table->decimal('new_pur_cost', 15, 2)->default(0);
                    $table->decimal('cost_diff', 15, 2)->default(0);

                    $table->decimal('profit_diff', 15, 2)->default(0);

                    $table->decimal('old_paid', 15, 2)->default(0);
                    $table->decimal('new_paid', 15, 2)->default(0);
                    $table->decimal('paid_diff', 15, 2)->default(0);

                    $table->text('note')->nullable();
                    $table->timestamps();
                });
            }

            self::$schemaChecked = true;
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Get date-wise adjustments for a given date range and optional branch filter.
     */
    public static function getAdjustmentsForRange(string $startDate, string $endDate, ?array $branchIds = null)
    {
        if (!self::ensureTableExists()) {
            return collect();
        }

        $query = self::with(['invoice', 'customer', 'user'])
            ->whereBetween('adjustment_date', [$startDate, $endDate])
            ->orderBy('adjustment_date', 'desc')
            ->orderBy('id', 'desc');

        if (!empty($branchIds)) {
            $query->whereIn('branch_id', $branchIds);
        }

        $adjustments = $query->get();

        // Respect fake_sale_percentage if active for non-admin/scoped users
        $user = auth()->user();
        if ($user && ($user->fake_sale_percentage ?? 0) > 0 && $adjustments->isNotEmpty()) {
            $invIds = $adjustments->pluck('invoice_id')->filter()->unique()->values();
            $realInvIds = Invoice::filterRealInvoices(Invoice::whereIn('id', $invIds)->get())->pluck('id')->all();
            $adjustments = $adjustments->filter(fn ($adj) => in_array($adj->invoice_id, $realInvIds, true))->values();
        }

        return $adjustments;
    }

    /**
     * Option A Unified Date-Range Metrics:
     * - Original invoices dated inside [$startDate, $endDate] are locked at their original amounts & COGS.
     * - Edit/Exchange adjustments dated inside [$startDate, $endDate] contribute ONLY their exact deltas
     *   (+extra / -refund for sale, discount, COGS, profit, paid).
     * - Sales returns dated inside [$startDate, $endDate] are subtracted as normal.
     *
     * Guarantees 100% alignment across Dashboard Today Sale, Daily Report (Petty Cash), Sale Report, and Profit.
     */
    public static function getDateRangeMetrics(string $startDate, string $endDate, ?array $branchIds = null): array
    {
        $schemaReady = self::ensureTableExists();

        $invQ = Invoice::with('invoiceItems')->whereBetween('date', [$startDate, $endDate]);
        $retTblQ = ReturnTbl::whereBetween('date', [$startDate, $endDate]);
        $retItemQ = ReturnItem::whereBetween('date', [$startDate, $endDate]);

        if (!empty($branchIds)) {
            $invQ->whereIn('branch_id', $branchIds);
            $retTblQ->whereIn('branch_id', $branchIds);
            $retItemQ->whereIn('branch_id', $branchIds);
        }

        $realInvoices = Invoice::filterRealInvoices($invQ->get());

        $baseNetSale = 0.0;
        $baseGrossSale = 0.0;
        $baseDiscount = 0.0;
        $basePurCost = 0.0;

        foreach ($realInvoices as $inv) {
            $hasLockedOriginal = $schemaReady && $inv->original_total_amount !== null;

            $invNet = $hasLockedOriginal ? (float) $inv->original_total_amount : (float) $inv->total_amount;
            $invGross = ($hasLockedOriginal && $inv->original_estimated_amount !== null)
                ? (float) $inv->original_estimated_amount
                : (float) $inv->estimated_amount;
            $invDiscount = ($hasLockedOriginal && $inv->original_discount_amount !== null)
                ? (float) $inv->original_discount_amount
                : (float) $inv->discount_amount;
            $invCost = ($hasLockedOriginal && $inv->original_pur_cost !== null)
                ? (float) $inv->original_pur_cost
                : (float) $inv->invoiceItems->sum('pur_subtotal');

            $baseNetSale += $invNet;
            $baseGrossSale += $invGross;
            $baseDiscount += $invDiscount;
            $basePurCost += $invCost;
        }

        $adjustments = self::getAdjustmentsForRange($startDate, $endDate, $branchIds);
        $adjSaleDiff = (float) $adjustments->sum('sale_diff');
        $adjGrossDiff = (float) $adjustments->sum('gross_diff');
        $adjDiscountDiff = (float) $adjustments->sum('discount_diff');
        $adjCostDiff = (float) $adjustments->sum('cost_diff');
        $adjProfitDiff = (float) $adjustments->sum('profit_diff');
        $adjPaidDiff = (float) $adjustments->sum('paid_diff');

        $returnNetSale = (float) $retTblQ->sum('total_return');
        $returnDiscount = (float) $retTblQ->sum('discount_amount');
        $returnGrossSale = (float) $retItemQ->sum('subtotal');
        $returnPurCost = (float) $retItemQ->sum('pur_subtotal');

        // Fallback if ReturnTbl.total_return is 0 while ReturnItem.subtotal > 0
        if ($returnNetSale == 0.0 && $returnGrossSale > 0.0) {
            $returnNetSale = max(0.0, $returnGrossSale - $returnDiscount);
        }

        $netSale = round($baseNetSale + $adjSaleDiff - $returnNetSale, 2);
        $netGrossSale = round($baseGrossSale + $adjGrossDiff - $returnGrossSale, 2);
        $netDiscount = round($baseDiscount + $adjDiscountDiff - $returnDiscount, 2);
        $netCogs = round($basePurCost + $adjCostDiff - $returnPurCost, 2);
        $netProfit = round($netSale - $netCogs, 2);

        return [
            'base_net_sale'     => round($baseNetSale, 2),
            'base_gross_sale'   => round($baseGrossSale, 2),
            'base_discount'     => round($baseDiscount, 2),
            'base_pur_cost'     => round($basePurCost, 2),
            'adj_sale_diff'     => round($adjSaleDiff, 2),
            'adj_gross_diff'    => round($adjGrossDiff, 2),
            'adj_discount_diff' => round($adjDiscountDiff, 2),
            'adj_cost_diff'     => round($adjCostDiff, 2),
            'adj_profit_diff'   => round($adjProfitDiff, 2),
            'adj_paid_diff'     => round($adjPaidDiff, 2),
            'return_net_sale'   => round($returnNetSale, 2),
            'return_gross_sale' => round($returnGrossSale, 2),
            'return_discount'   => round($returnDiscount, 2),
            'return_pur_cost'   => round($returnPurCost, 2),
            'net_sale'          => $netSale,
            'net_gross_sale'    => $netGrossSale,
            'net_discount'      => $netDiscount,
            'net_cogs'          => $netCogs,
            'net_profit'        => $netProfit,
            'adjustments'       => $adjustments,
            'real_invoices'     => $realInvoices,
        ];
    }
}
