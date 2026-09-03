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
        // 1. Customer Feedback & NPS Table
        if (!Schema::hasTable('crm_feedback')) {
            Schema::create('crm_feedback', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->unsignedBigInteger('invoice_id')->nullable();
                $table->unsignedBigInteger('staff_id')->nullable(); // Attended by User
                $table->integer('rating')->default(5); // 1 to 5 Stars
                $table->string('nps_category')->default('Promoter'); // Promoter (4-5), Passive (3), Detractor (1-2)
                $table->text('comments')->nullable();
                $table->timestamps();
            });
        }

        // 2. Sales Rep Targets & Incentives Table
        if (!Schema::hasTable('crm_sales_targets')) {
            Schema::create('crm_sales_targets', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('user_id'); // Sales Rep
                $table->integer('month'); // 1-12
                $table->integer('year'); // e.g. 2026
                $table->decimal('target_amount', 15, 2)->default(0);
                $table->integer('target_deals')->default(0);
                $table->decimal('commission_rate', 5, 2)->default(2.0); // % commission on won target
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 3. WhatsApp Quick Templates Table
        if (!Schema::hasTable('crm_whatsapp_templates')) {
            Schema::create('crm_whatsapp_templates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->string('title');
                $table->string('category')->default('General'); // Due Reminder, Invoice Receipt, VIP Promo, Birthday Wish, Service Ready
                $table->text('template_text');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_whatsapp_templates');
        Schema::dropIfExists('crm_sales_targets');
        Schema::dropIfExists('crm_feedback');
    }
};
