<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('web_seo_settings')) {
            Schema::create('web_seo_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
                $table->unsignedBigInteger('web_content_id')->nullable()->index();

                // Core Meta & Indexing
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->string('canonical_url')->nullable();
                $table->string('robots_meta')->default('index, follow');
                $table->string('author')->nullable();
                $table->string('theme_color', 20)->default('#020617');

                // Open Graph (Facebook / LinkedIn / WhatsApp)
                $table->string('og_title')->nullable();
                $table->text('og_description')->nullable();
                $table->string('og_image')->nullable();
                $table->string('og_type')->default('website');
                $table->string('og_locale')->default('en_US');

                // Twitter / X Card
                $table->string('twitter_card')->default('summary_large_image');
                $table->string('twitter_title')->nullable();
                $table->text('twitter_description')->nullable();
                $table->string('twitter_image')->nullable();
                $table->string('twitter_site')->nullable();

                // Search Console Verifications & Analytics
                $table->string('google_site_verification')->nullable();
                $table->string('bing_site_verification')->nullable();
                $table->string('facebook_domain_verification')->nullable();
                $table->string('google_analytics_id')->nullable();
                $table->string('google_tag_manager_id')->nullable();
                $table->string('meta_pixel_id')->nullable();

                // Structured Data (Schema.org JSON-LD) & Technical SEO
                $table->boolean('schema_enabled')->default(true);
                $table->string('schema_type')->default('Organization');
                $table->string('schema_price_range')->default('$$$');
                $table->longText('schema_custom_json')->nullable();
                $table->boolean('sitemap_enabled')->default(true);
                $table->text('robots_txt')->nullable();
                $table->longText('custom_head_scripts')->nullable();
                $table->longText('custom_body_scripts')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('web_seo_settings');
    }
};
