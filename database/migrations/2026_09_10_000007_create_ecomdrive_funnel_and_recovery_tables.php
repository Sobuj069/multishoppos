<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('landing_pages')) {
            Schema::create('landing_pages', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->string('slug', 200)->unique()->index();
                $table->unsignedBigInteger('product_id')->index();
                $table->json('additional_product_ids')->nullable();
                $table->string('headline', 255)->nullable();
                $table->text('subheadline')->nullable();
                $table->string('video_url', 255)->nullable();
                $table->string('banner_image', 255)->nullable();
                $table->json('features_json')->nullable();
                $table->json('reviews_json')->nullable();
                $table->string('theme_color', 30)->default('#872c00');
                $table->decimal('delivery_inside_dhaka', 10, 2)->default(60.00);
                $table->decimal('delivery_outside_dhaka', 10, 2)->default(120.00);
                $table->boolean('is_active')->default(true);
                $table->integer('visits_count')->default(0);
                $table->integer('orders_count')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('abandoned_carts')) {
            Schema::create('abandoned_carts', function (Blueprint $table) {
                $table->id();
                $table->string('session_id', 100)->index();
                $table->string('customer_name', 150)->nullable();
                $table->string('customer_phone', 50)->index();
                $table->text('customer_address')->nullable();
                $table->string('district', 100)->nullable();
                $table->json('cart_items_json')->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('shipping_cost', 10, 2)->default(0);
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->string('status', 30)->default('abandoned'); // abandoned, recovered, lost
                $table->unsignedBigInteger('recovered_invoice_id')->nullable()->index();
                $table->timestamp('recovered_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cart_recovery_logs')) {
            Schema::create('cart_recovery_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('abandoned_cart_id')->index();
                $table->string('action_type', 30); // sms, whatsapp, call
                $table->text('message_sent')->nullable();
                $table->unsignedBigInteger('sent_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_recovery_logs');
        Schema::dropIfExists('abandoned_carts');
        Schema::dropIfExists('landing_pages');
    }
};