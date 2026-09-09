<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('meta_capi_settings')) {
            Schema::create('meta_capi_settings', function (Blueprint $table) {
                $table->id();
                $table->string('pixel_id', 100);
                $table->text('access_token');
                $table->string('test_event_code', 100)->nullable();
                $table->boolean('is_active')->default(false);
                $table->json('events_tracked_json')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('meta_capi_events')) {
            Schema::create('meta_capi_events', function (Blueprint $table) {
                $table->id();
                $table->string('event_name', 50)->index();
                $table->string('event_id', 100)->unique()->index();
                $table->timestamp('event_time')->useCurrent();
                $table->unsignedBigInteger('invoice_id')->nullable()->index();
                $table->string('utm_source', 100)->nullable();
                $table->string('utm_medium', 100)->nullable();
                $table->string('utm_campaign', 150)->nullable();
                $table->json('payload_json')->nullable();
                $table->json('response_json')->nullable();
                $table->string('status', 30)->default('sent'); // sent, failed, queued
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('utm_attributions')) {
            Schema::create('utm_attributions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('invoice_id')->unique()->index();
                $table->string('utm_source', 100)->nullable()->index();
                $table->string('utm_medium', 100)->nullable()->index();
                $table->string('utm_campaign', 150)->nullable()->index();
                $table->string('utm_content', 150)->nullable();
                $table->string('utm_term', 150)->nullable();
                $table->string('referrer_url', 500)->nullable();
                $table->string('ip_address', 50)->nullable();
                $table->string('fbp', 100)->nullable();
                $table->string('fbc', 100)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('utm_attributions');
        Schema::dropIfExists('meta_capi_events');
        Schema::dropIfExists('meta_capi_settings');
    }
};