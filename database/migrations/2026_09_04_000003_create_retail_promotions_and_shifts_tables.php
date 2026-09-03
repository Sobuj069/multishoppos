<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Retail Promotions (BOGO, Combo, Volume, Flash Deals)
        if (!Schema::hasTable('retail_promotions')) {
            Schema::create('retail_promotions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->string('title');
                $table->enum('type', ['bogo', 'combo', 'volume', 'flash_deal'])->default('bogo');
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->time('start_time')->nullable();
                $table->time('end_time')->nullable();
                $table->json('days_of_week')->nullable();
                $table->decimal('min_spend', 12, 2)->default(0);
                $table->enum('discount_type', ['fixed', 'percent'])->default('percent');
                $table->decimal('discount_value', 12, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // 2. Promotion Items mapping
        if (!Schema::hasTable('retail_promotion_items')) {
            Schema::create('retail_promotion_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('promotion_id');
                $table->unsignedBigInteger('product_id');
                $table->enum('role', ['buy', 'get_free', 'bundle_item'])->default('buy');
                $table->decimal('required_qty', 10, 2)->default(1);
                $table->decimal('reward_qty', 10, 2)->default(1);
                $table->decimal('discount_pct', 5, 2)->default(100);
                $table->timestamps();
            });
        }

        // 3. Retail Coupons & Promo Vouchers
        if (!Schema::hasTable('retail_coupons')) {
            Schema::create('retail_coupons', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->string('code')->unique();
                $table->string('title');
                $table->enum('discount_type', ['fixed', 'percent'])->default('fixed');
                $table->decimal('discount_value', 12, 2)->default(0);
                $table->decimal('min_order_amount', 12, 2)->default(0);
                $table->decimal('max_discount_amount', 12, 2)->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->integer('usage_limit_total')->nullable();
                $table->integer('usage_limit_per_customer')->default(1);
                $table->integer('used_count')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 4. Cashier Shifts & Cash Drawer Control
        if (!Schema::hasTable('cashier_shifts')) {
            Schema::create('cashier_shifts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->timestamp('opening_time');
                $table->timestamp('closing_time')->nullable();
                $table->decimal('opening_float', 14, 2)->default(0);
                $table->decimal('closing_cash_actual', 14, 2)->nullable();
                $table->decimal('expected_cash', 14, 2)->default(0);
                $table->decimal('cash_difference', 14, 2)->default(0); // actual - expected (negative = short, positive = over)
                $table->decimal('total_cash_sales', 14, 2)->default(0);
                $table->decimal('total_bank_sales', 14, 2)->default(0);
                $table->decimal('total_other_sales', 14, 2)->default(0);
                $table->decimal('total_expense_paid', 14, 2)->default(0);
                $table->decimal('total_cash_refunds', 14, 2)->default(0);
                $table->integer('total_transactions_count')->default(0);
                $table->text('opening_note')->nullable();
                $table->text('closing_note')->nullable();
                $table->enum('status', ['open', 'closed'])->default('open');
                $table->timestamps();
            });
        }

        // 5. Purchase Requisitions (Low Stock Auto Reorder)
        if (!Schema::hasTable('purchase_requisitions')) {
            Schema::create('purchase_requisitions', function (Blueprint $table) {
                $table->id();
                $table->string('requisition_no')->unique();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('supplier_id')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->enum('status', ['Draft', 'Pending', 'Approved', 'Ordered', 'Rejected'])->default('Draft');
                $table->date('requisition_date');
                $table->decimal('total_estimated_amount', 14, 2)->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 6. Purchase Requisition Items
        if (!Schema::hasTable('purchase_requisition_items')) {
            Schema::create('purchase_requisition_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('purchase_requisition_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('current_stock', 12, 2)->default(0);
                $table->decimal('reorder_quantity', 12, 2)->default(1);
                $table->decimal('estimated_unit_cost', 12, 2)->default(0);
                $table->decimal('total_estimated_cost', 12, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_requisition_items');
        Schema::dropIfExists('purchase_requisitions');
        Schema::dropIfExists('cashier_shifts');
        Schema::dropIfExists('retail_coupons');
        Schema::dropIfExists('retail_promotion_items');
        Schema::dropIfExists('retail_promotions');
    }
};
