<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('web_visits')) {
            Schema::create('web_visits', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
                $table->string('session_id', 100)->nullable()->index();
                $table->string('ip_address', 45)->nullable()->index();
                $table->string('country', 80)->nullable();
                $table->string('device_type', 30)->default('Desktop');
                $table->string('browser', 50)->default('Other');
                $table->string('os', 50)->default('Other');
                $table->boolean('is_bot')->default(false)->index();
                $table->string('bot_name', 60)->nullable();
                $table->string('source_channel', 40)->default('Direct')->index();
                $table->string('source_name', 80)->default('Direct');
                $table->text('referrer_url')->nullable();
                $table->string('referrer_domain', 150)->nullable();
                $table->string('landing_path', 255)->default('/');
                $table->string('search_keyword', 255)->nullable();
                $table->string('utm_source', 100)->nullable();
                $table->string('utm_medium', 100)->nullable();
                $table->string('utm_campaign', 120)->nullable();
                $table->text('user_agent')->nullable();
                $table->boolean('is_unique_today')->default(true)->index();
                $table->date('visited_date')->index();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('web_enquiries')) {
            Schema::table('web_enquiries', function (Blueprint $table) {
                if (!Schema::hasColumn('web_enquiries', 'source_channel')) {
                    $table->string('source_channel', 40)->nullable()->after('status');
                }
                if (!Schema::hasColumn('web_enquiries', 'source_name')) {
                    $table->string('source_name', 80)->nullable()->after('source_channel');
                }
                if (!Schema::hasColumn('web_enquiries', 'referrer_domain')) {
                    $table->string('referrer_domain', 150)->nullable()->after('source_name');
                }
                if (!Schema::hasColumn('web_enquiries', 'utm_source')) {
                    $table->string('utm_source', 100)->nullable()->after('referrer_domain');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('web_visits');
    }
};
