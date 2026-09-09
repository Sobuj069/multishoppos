<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('courier_cod_reconciliations')) {
            Schema::create('courier_cod_reconciliations', function (Blueprint $table) {
                $table->id();
                $table->string('courier_name', 50)->index();
                $table->string('statement_ref', 100)->nullable()->index();
                $table->date('settlement_date')->index();
                $table->integer('total_parcels')->default(0);
                $table->decimal('total_cod_amount', 14, 2)->default(0);
                $table->decimal('total_delivery_fee', 12, 2)->default(0);
                $table->decimal('total_cod_fee', 12, 2)->default(0);
                $table->decimal('total_return_fee', 12, 2)->default(0);
                $table->decimal('net_settlement_amount', 14, 2)->default(0);
                $table->unsignedBigInteger('bank_account_id')->nullable()->index();
                $table->string('status', 30)->default('pending'); // pending, reconciled, disputed
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('courier_cod_entries')) {
            Schema::create('courier_cod_entries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('reconciliation_id')->index();
                $table->unsignedBigInteger('invoice_id')->nullable()->index();
                $table->string('tracking_id', 100)->index();
                $table->decimal('cod_amount', 12, 2)->default(0);
                $table->decimal('delivery_fee', 10, 2)->default(0);
                $table->decimal('cod_fee', 10, 2)->default(0);
                $table->decimal('return_fee', 10, 2)->default(0);
                $table->decimal('net_amount', 12, 2)->default(0);
                $table->string('status', 30)->default('matched'); // matched, unmatched, disputed
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_cod_entries');
        Schema::dropIfExists('courier_cod_reconciliations');
    }
};