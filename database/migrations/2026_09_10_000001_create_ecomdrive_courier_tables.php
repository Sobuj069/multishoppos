<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('courier_settings')) {
            Schema::create('courier_settings', function (Blueprint $table) {
                $table->id();
                $table->string('courier_name', 50)->unique();
                $table->string('display_name', 100);
                $table->string('api_key', 255)->nullable();
                $table->string('secret_key', 255)->nullable();
                $table->string('client_id', 255)->nullable();
                $table->string('store_id', 100)->nullable();
                $table->string('base_url', 255)->nullable();
                $table->string('webhook_secret', 255)->nullable();
                $table->boolean('is_active')->default(false);
                $table->boolean('is_default')->default(false);
                $table->json('config_json')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('courier_bookings')) {
            Schema::create('courier_bookings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('invoice_id')->index();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->string('courier_name', 50)->index();
                $table->string('tracking_id', 100)->nullable()->index();
                $table->string('consignment_id', 100)->nullable()->index();
                $table->string('status', 50)->default('pending')->index();
                $table->decimal('cod_amount', 12, 2)->default(0);
                $table->decimal('delivery_charge', 10, 2)->default(0);
                $table->decimal('cod_fee', 10, 2)->default(0);
                $table->decimal('return_fee', 10, 2)->default(0);
                $table->string('recipient_name', 150)->nullable();
                $table->string('recipient_phone', 50)->nullable()->index();
                $table->text('recipient_address')->nullable();
                $table->string('district', 100)->nullable();
                $table->string('thana', 100)->nullable();
                $table->json('raw_response')->nullable();
                $table->json('tracking_history_json')->nullable();
                $table->timestamp('booked_at')->nullable();
                $table->timestamp('delivered_at')->nullable();
                $table->timestamp('returned_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('courier_webhook_logs')) {
            Schema::create('courier_webhook_logs', function (Blueprint $table) {
                $table->id();
                $table->string('courier_name', 50)->index();
                $table->string('tracking_id', 100)->nullable()->index();
                $table->string('event_type', 100)->nullable();
                $table->json('payload_json')->nullable();
                $table->string('status', 30)->default('received');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_webhook_logs');
        Schema::dropIfExists('courier_bookings');
        Schema::dropIfExists('courier_settings');
    }
};