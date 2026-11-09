<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('sslcommerz_payments')) {
            Schema::create('sslcommerz_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->unsignedBigInteger('invoice_id')->index();
                $table->unsignedBigInteger('customer_id')->nullable()->index();
                $table->string('tran_id', 100)->unique();
                $table->string('val_id', 100)->nullable()->index();
                $table->decimal('amount', 12, 2)->default(0.00);
                $table->string('currency', 10)->default('BDT');
                $table->string('card_type', 100)->nullable();
                $table->string('card_brand', 100)->nullable();
                $table->string('card_issuer', 150)->nullable();
                $table->string('bank_tran_id', 150)->nullable();
                $table->string('status', 30)->default('PENDING')->index();
                $table->string('payment_channel', 50)->default('sslcommerz');
                $table->timestamp('validated_at')->nullable();
                $table->longText('raw_init_response')->nullable();
                $table->longText('raw_payload')->nullable();
                $table->text('error_message')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sslcommerz_payments');
    }
};
