<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('customer_blacklists')) {
            Schema::create('customer_blacklists', function (Blueprint $table) {
                $table->id();
                $table->string('phone', 50)->unique()->index();
                $table->string('ip_address', 50)->nullable()->index();
                $table->string('customer_name', 150)->nullable();
                $table->text('address')->nullable();
                $table->text('reason')->nullable();
                $table->integer('risk_score')->default(100);
                $table->unsignedBigInteger('reported_by')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('fraud_rules')) {
            Schema::create('fraud_rules', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('rule_type', 50); // return_rate_threshold, duplicate_order_window, max_order_amount, ip_rate_limit
                $table->decimal('threshold_value', 10, 2)->default(0);
                $table->string('action', 50)->default('flag'); // flag, block, require_advance
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('fraud_check_logs')) {
            Schema::create('fraud_check_logs', function (Blueprint $table) {
                $table->id();
                $table->string('customer_phone', 50)->index();
                $table->integer('total_parcels')->default(0);
                $table->integer('delivered_parcels')->default(0);
                $table->integer('cancelled_parcels')->default(0);
                $table->decimal('success_rate', 5, 2)->default(100.00);
                $table->string('risk_level', 30)->default('low_risk'); // low_risk, medium_risk, high_risk, blacklisted
                $table->json('sources_json')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fraud_check_logs');
        Schema::dropIfExists('fraud_rules');
        Schema::dropIfExists('customer_blacklists');
    }
};