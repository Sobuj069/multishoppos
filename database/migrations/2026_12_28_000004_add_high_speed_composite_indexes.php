<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * High-speed composite indexes for hot POS, Dashboard, Stock Report, and Financial queries.
     * Each index is checked before creation so running on existing databases is 100% idempotent.
     */
    private array $indexes = [
        'invoices' => [
            ['idx_inv_branch_date', ['branch_id', 'date']],
            ['idx_inv_branch_customer', ['branch_id', 'customer_id']],
            ['idx_inv_branch_status', ['branch_id', 'status']],
            ['idx_inv_unique_id', ['unique_id']],
        ],
        'invoice_items' => [
            ['idx_invitem_inv_prod', ['invoice_id', 'product_id']],
            ['idx_invitem_branch_date', ['branch_id', 'date']],
            ['idx_invitem_branch_prod', ['branch_id', 'product_id']],
        ],
        'purchase_items' => [
            ['idx_puritem_branch_prod_stock', ['branch_id', 'product_id', 'stock_qty']],
            ['idx_puritem_pur_prod', ['purchase_id', 'product_id']],
            ['idx_puritem_branch_var', ['branch_id', 'product_variation_id']],
        ],
        'purchases' => [
            ['idx_pur_branch_date', ['branch_id', 'date']],
            ['idx_pur_transfer_id', ['transfer_id']],
        ],
        'bank_transactions' => [
            ['idx_bt_branch_date_type', ['branch_id', 'date', 'pay_type']],
            ['idx_bt_branch_bank_trans', ['branch_id', 'bank_id', 'trans_type']],
            ['idx_bt_invoice_id', ['invoice_id']],
        ],
        'transactions' => [
            ['idx_tx_branch_customer', ['branch_id', 'customer_id']],
            ['idx_tx_branch_supplier', ['branch_id', 'supplier_id']],
            ['idx_tx_invoice_id', ['invoice_id']],
        ],
        'return_items' => [
            ['idx_retitem_branch_date', ['branch_id', 'date']],
            ['idx_retitem_branch_prod', ['branch_id', 'product_id']],
        ],
        'return_tbls' => [
            ['idx_rettbl_branch_date', ['branch_id', 'date']],
        ],
        'expenses' => [
            ['idx_exp_branch_date', ['branch_id', 'date']],
        ],
        'transfers' => [
            ['idx_tr_from_status', ['from_branch_id', 'status']],
            ['idx_tr_to_status', ['to_branch_id', 'status']],
        ],
        'transfer_items' => [
            ['idx_tritem_tr_prod', ['transfer_id', 'product_id']],
            ['idx_tritem_to_status_prod', ['to_branch_id', 'status', 'product_id']],
            ['idx_tritem_from_prod', ['from_branch_id', 'product_id']],
        ],
        'adjust_stock_items' => [
            ['idx_adj_branch_prod_status', ['branch_id', 'product_id', 'stock_status']],
        ],
        'damage_items' => [
            ['idx_dmg_branch_prod', ['branch_id', 'product_id']],
        ],
        'branch_products' => [
            ['idx_bp_branch_prod', ['branch_id', 'product_id']],
            ['idx_bp_prod_branch', ['product_id', 'branch_id']],
        ],
        'branch_categories' => [
            ['idx_bc_branch_cat', ['branch_id', 'category_id']],
        ],
        'branch_brands' => [
            ['idx_bb_branch_brand', ['branch_id', 'brand_id']],
        ],
    ];

    private function indexExists(string $table, string $indexName): bool
    {
        try {
            $rows = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            return !empty($rows);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function up(): void
    {
        foreach ($this->indexes as $tableName => $idxList) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($idxList as [$indexName, $columns]) {
                $allColsExist = true;
                foreach ($columns as $col) {
                    if (!Schema::hasColumn($tableName, $col)) {
                        $allColsExist = false;
                        break;
                    }
                }
                if (!$allColsExist || $this->indexExists($tableName, $indexName)) {
                    continue;
                }
                try {
                    Schema::table($tableName, function (Blueprint $table) use ($columns, $indexName) {
                        $table->index($columns, $indexName);
                    });
                } catch (\Throwable $e) {
                    // Ignore duplicate/incompatible index safely
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $tableName => $idxList) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($idxList as [$indexName, $columns]) {
                if (!$this->indexExists($tableName, $indexName)) {
                    continue;
                }
                try {
                    Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                        $table->dropIndex($indexName);
                    });
                } catch (\Throwable $e) {}
            }
        }
    }
};
