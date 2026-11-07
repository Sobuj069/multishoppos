<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * High-Performance Database Indexes for catalogs with 50,000+ products.
     */
    public function up(): void
    {
        // 1. PRODUCTS TABLE
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $this->addIndexIfNotExists('products', 'barcode', ['barcode']);
                $this->addIndexIfNotExists('products', 'name', ['name']);
                $this->addIndexIfNotExists('products', 'status', ['status']);
                $this->addIndexIfNotExists('products', 'is_service', ['is_service']);
                $this->addIndexIfNotExists('products', 'created_at', ['created_at']);
                $this->addIndexIfNotExists('products', 'idx_prod_status_service_name', ['status', 'is_service', 'name']);
                $this->addIndexIfNotExists('products', 'idx_prod_status_service_id', ['status', 'is_service', 'id']);
            });
        }

        // 2. PURCHASE ITEMS TABLE (Stock calculations)
        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $this->addIndexIfNotExists('purchase_items', 'idx_pur_prod_branch', ['product_id', 'branch_id']);
                $this->addIndexIfNotExists('purchase_items', 'idx_pur_prod_created', ['product_id', 'created_at']);
            });
        }

        // 3. INVOICE ITEMS TABLE (Sales calculations)
        if (Schema::hasTable('invoice_items')) {
            Schema::table('invoice_items', function (Blueprint $table) {
                $this->addIndexIfNotExists('invoice_items', 'idx_inv_prod_branch', ['product_id', 'branch_id']);
                $this->addIndexIfNotExists('invoice_items', 'idx_inv_prod_created', ['product_id', 'created_at']);
            });
        }

        // 4. BRANCH PRODUCTS TABLE (Branch mapping)
        if (Schema::hasTable('branch_products')) {
            Schema::table('branch_products', function (Blueprint $table) {
                $this->addIndexIfNotExists('branch_products', 'idx_bp_branch_prod', ['branch_id', 'product_id']);
            });
        }

        // 5. TRANSFER ITEMS TABLE
        if (Schema::hasTable('transfer_items')) {
            Schema::table('transfer_items', function (Blueprint $table) {
                $this->addIndexIfNotExists('transfer_items', 'idx_trans_prod_to_status', ['product_id', 'to_branch_id', 'status']);
            });
        }

        // 6. ADJUST STOCK ITEMS TABLE
        if (Schema::hasTable('adjust_stock_items')) {
            Schema::table('adjust_stock_items', function (Blueprint $table) {
                $this->addIndexIfNotExists('adjust_stock_items', 'idx_adj_prod_branch_status', ['product_id', 'branch_id', 'stock_status']);
            });
        }

        // 7. RETURN ITEMS TABLE
        if (Schema::hasTable('return_items')) {
            Schema::table('return_items', function (Blueprint $table) {
                $this->addIndexIfNotExists('return_items', 'idx_ret_prod_branch', ['product_id', 'branch_id']);
            });
        }

        // 8. PRODUCT VARIATIONS TABLE
        if (Schema::hasTable('product_variations')) {
            Schema::table('product_variations', function (Blueprint $table) {
                $this->addIndexIfNotExists('product_variations', 'idx_pv_barcode', ['barcode']);
                $this->addIndexIfNotExists('product_variations', 'idx_pv_prod_size_color', ['product_id', 'size_id', 'color_id']);
            });
        }

        // 9. SERIAL NUMBERS TABLE
        if (Schema::hasTable('serial_numbers')) {
            Schema::table('serial_numbers', function (Blueprint $table) {
                $this->addIndexIfNotExists('serial_numbers', 'idx_sn_serial', ['serial']);
            });
        }
    }

    /**
     * Helper to safely add an index only if it does not already exist.
     */
    protected function addIndexIfNotExists(string $table, string $indexName, array $columns): void
    {
        try {
            if (method_exists(Schema::class, 'hasIndex') && Schema::hasIndex($table, $indexName)) {
                return;
            }
            Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
                $blueprint->index($columns, $indexName);
            });
        } catch (\Throwable $e) {
            // Ignore if index already exists or cannot be created
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Safe down migration
    }
};
