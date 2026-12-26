<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (!Schema::hasColumn('invoices', 'original_total_amount')) {
                    $table->decimal('original_total_amount', 15, 2)->nullable()->after('total_amount');
                }
                if (!Schema::hasColumn('invoices', 'original_estimated_amount')) {
                    $table->decimal('original_estimated_amount', 15, 2)->nullable()->after('original_total_amount');
                }
                if (!Schema::hasColumn('invoices', 'original_discount_amount')) {
                    $table->decimal('original_discount_amount', 15, 2)->nullable()->after('original_estimated_amount');
                }
                if (!Schema::hasColumn('invoices', 'original_pur_cost')) {
                    $table->decimal('original_pur_cost', 15, 2)->nullable()->after('original_discount_amount');
                }
            });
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
                $table->string('type', 30)->default('edit'); // 'edit' | 'exchange'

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
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_adjustments');

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                $cols = [];
                foreach (['original_total_amount', 'original_estimated_amount', 'original_discount_amount', 'original_pur_cost'] as $col) {
                    if (Schema::hasColumn('invoices', $col)) {
                        $cols[] = $col;
                    }
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
