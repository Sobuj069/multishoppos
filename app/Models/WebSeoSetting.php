<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WebSeoSetting extends Model
{
    use HasFactory;

    protected $table = 'web_seo_settings';

    protected $guarded = [];

    protected $casts = [
        'schema_enabled'  => 'boolean',
        'sitemap_enabled' => 'boolean',
    ];

    public function webContent()
    {
        return $this->belongsTo(WebContent::class, 'web_content_id');
    }

    /**
     * Self-healing table creation so SEO management works immediately without manual artisan migrate.
     */
    public static function ensureTableExists(): void
    {
        try {
            if (!Schema::hasTable('web_seo_settings')) {
                Schema::create('web_seo_settings', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('tenant_id')->nullable()->index();
                    $table->unsignedBigInteger('web_content_id')->nullable()->index();

                    $table->string('meta_title')->nullable();
                    $table->text('meta_description')->nullable();
                    $table->text('meta_keywords')->nullable();
                    $table->string('canonical_url')->nullable();
                    $table->string('robots_meta')->default('index, follow');
                    $table->string('author')->nullable();
                    $table->string('theme_color', 20)->default('#020617');

                    $table->string('og_title')->nullable();
                    $table->text('og_description')->nullable();
                    $table->string('og_image')->nullable();
                    $table->string('og_type')->default('website');
                    $table->string('og_locale')->default('en_US');

                    $table->string('twitter_card')->default('summary_large_image');
                    $table->string('twitter_title')->nullable();
                    $table->text('twitter_description')->nullable();
                    $table->string('twitter_image')->nullable();
                    $table->string('twitter_site')->nullable();

                    $table->string('google_site_verification')->nullable();
                    $table->string('bing_site_verification')->nullable();
                    $table->string('facebook_domain_verification')->nullable();
                    $table->string('google_analytics_id')->nullable();
                    $table->string('google_tag_manager_id')->nullable();
                    $table->string('meta_pixel_id')->nullable();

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
        } catch (\Throwable $e) {
            // Safe fallback
        }
    }

    /**
     * Default SEO values built dynamically from WebContent.
     */
    public static function getDefaults(?WebContent $content = null): array
    {
        $brand = $content ? $content->getSection('brand_settings') : [];
        $hero  = $content ? $content->getSection('hero_section') : [];
        $companyName = $brand['company_name'] ?? 'TriEdge Ventures Ltd.';
        $metaTitle = $brand['meta_title'] ?? ($companyName . ' | Solar EPC, BESS & Industrial Energy');
        $metaDesc  = $brand['meta_description'] ?? 'Integrated Energy, Solar EPC, BESS & Industrial Development Platform connecting global OEM technology with Bangladesh\'s clean energy transition.';
        $heroImage = $hero['hero_image'] ?? 'images/webcontent/solar/hero-solar-plant.jpg';

        return [
            'meta_title'                   => $metaTitle,
            'meta_description'             => $metaDesc,
            'meta_keywords'                => 'Solar EPC Bangladesh, LONGi Solar Bangladesh, Haier Energy Inverter, Vestwoods LFP BESS, HiTHIUM BESS, C&I Solar Dhaka, SREDA Approved Solar',
            'canonical_url'                => '',
            'robots_meta'                  => 'index, follow',
            'author'                       => $companyName,
            'theme_color'                  => '#020617',
            'og_title'                     => $metaTitle,
            'og_description'               => $metaDesc,
            'og_image'                     => $heroImage,
            'og_type'                      => 'website',
            'og_locale'                    => 'en_US',
            'twitter_card'                 => 'summary_large_image',
            'twitter_title'                => $metaTitle,
            'twitter_description'          => $metaDesc,
            'twitter_image'                => $heroImage,
            'twitter_site'                 => '',
            'google_site_verification'     => '',
            'bing_site_verification'       => '',
            'facebook_domain_verification' => '',
            'google_analytics_id'          => '',
            'google_tag_manager_id'        => '',
            'meta_pixel_id'                => '',
            'schema_enabled'               => true,
            'schema_type'                  => 'Organization',
            'schema_price_range'           => '$$$',
            'schema_custom_json'           => '',
            'sitemap_enabled'              => true,
            'robots_txt'                   => "User-agent: *\nAllow: /\nDisallow: /dashboard\nDisallow: /website-content\nDisallow: /saas-admin\n",
            'custom_head_scripts'          => '',
            'custom_body_scripts'          => '',
        ];
    }

    /**
     * Resolve or auto-create the active WebSeoSetting record.
     */
    public static function getActive($tenantId = null, ?WebContent $content = null): self
    {
        self::ensureTableExists();

        $record = null;
        if ($content) {
            $record = self::where('web_content_id', $content->id)->first();
        }
        if (!$record && $tenantId) {
            $record = self::where('tenant_id', $tenantId)->first();
        }
        if (!$record) {
            $record = self::whereNull('tenant_id')->first() ?: self::first();
        }
        if (!$record) {
            $defaults = self::getDefaults($content);
            $record = self::create(array_merge([
                'tenant_id'      => $tenantId ?: ($content?->tenant_id ?: null),
                'web_content_id' => $content?->id,
            ], $defaults));
        }

        return $record;
    }
}
