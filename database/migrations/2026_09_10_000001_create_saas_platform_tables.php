<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. SaaS Subscription Plans
        if (!Schema::hasTable('saas_plans')) {
            Schema::create('saas_plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->decimal('price_monthly', 12, 2)->default(0);
                $table->decimal('price_yearly', 12, 2)->default(0);
                $table->integer('max_branches')->default(1);
                $table->integer('max_products')->default(100);
                $table->integer('max_invoices_per_month')->default(500);
                $table->integer('max_users')->default(3);
                $table->boolean('has_online_store')->default(false);
                $table->boolean('has_courier_booking')->default(false);
                $table->boolean('has_crm')->default(false);
                $table->boolean('has_fraud_check')->default(false);
                $table->boolean('has_custom_domain')->default(false);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 2. SaaS Tenants / Merchants
        if (!Schema::hasTable('saas_tenants')) {
            Schema::create('saas_tenants', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('company_name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->string('domain_slug')->unique();
                $table->string('custom_domain')->nullable()->unique();
                $table->unsignedBigInteger('plan_id')->nullable();
                $table->enum('status', ['trial', 'active', 'suspended', 'expired', 'cancelled'])->default('trial');
                $table->dateTime('trial_ends_at')->nullable();
                $table->dateTime('subscription_ends_at')->nullable();
                $table->string('db_name')->nullable();
                $table->string('db_host')->nullable();
                $table->string('db_username')->nullable();
                $table->string('db_password')->nullable();
                $table->json('settings_json')->nullable();
                $table->timestamps();

                $table->foreign('plan_id')->references('id')->on('saas_plans')->onDelete('set null');
            });
        }

        // 3. SaaS Subscriptions
        if (!Schema::hasTable('saas_subscriptions')) {
            Schema::create('saas_subscriptions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->unsignedBigInteger('plan_id');
                $table->dateTime('starts_at');
                $table->dateTime('ends_at');
                $table->enum('billing_cycle', ['monthly', 'yearly', 'trial'])->default('monthly');
                $table->decimal('amount', 12, 2)->default(0);
                $table->enum('payment_status', ['paid', 'pending', 'failed', 'refunded'])->default('pending');
                $table->string('payment_method')->nullable();
                $table->string('transaction_id')->nullable();
                $table->string('invoice_no')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('saas_tenants')->onDelete('cascade');
                $table->foreign('plan_id')->references('id')->on('saas_plans')->onDelete('cascade');
            });
        }

        // 4. SaaS Payments
        if (!Schema::hasTable('saas_payments')) {
            Schema::create('saas_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id');
                $table->unsignedBigInteger('subscription_id')->nullable();
                $table->decimal('amount', 12, 2);
                $table->string('payment_method');
                $table->string('gateway_trx_id')->nullable();
                $table->enum('status', ['success', 'pending', 'failed'])->default('pending');
                $table->dateTime('paid_at')->nullable();
                $table->json('response_data')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('saas_tenants')->onDelete('cascade');
                $table->foreign('subscription_id')->references('id')->on('saas_subscriptions')->onDelete('set null');
            });
        }

        // 5. SaaS Activity Logs
        if (!Schema::hasTable('saas_activity_logs')) {
            Schema::create('saas_activity_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('action');
                $table->text('description')->nullable();
                $table->string('ip_address')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('saas_activity_logs');
        Schema::dropIfExists('saas_payments');
        Schema::dropIfExists('saas_subscriptions');
        Schema::dropIfExists('saas_tenants');
        Schema::dropIfExists('saas_plans');
    }
};