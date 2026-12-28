<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class WebContent extends Model
{
    use HasFactory;

    protected $table = 'web_contents';

    protected $guarded = [];

    protected $casts = [
        'is_website_enabled' => 'boolean',
        'brand_settings'     => 'array',
        'hero_section'       => 'array',
        'partners_section'   => 'array',
        'products_section'   => 'array',
        'solutions_section'  => 'array',
        'three_d_section'    => 'array',
        'leadership_section' => 'array',
        'contact_section'    => 'array',
        'footer_section'     => 'array',
    ];

    public const THEME_PRESET = 'smcloud_tech_ryans_green_v2';

    public function seoSetting()
    {
        return $this->hasOne(WebSeoSetting::class, 'web_content_id');
    }

    /**
     * Self-healing table creation so the module works out-of-the-box even before manual migrate.
     */
    public static function ensureTableExists(): void
    {
        try {
            if (!Schema::hasTable('web_contents')) {
                Schema::create('web_contents', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('tenant_id')->nullable()->index();
                    $table->boolean('is_website_enabled')->default(true);
                    $table->string('site_slug')->nullable()->index();
                    $table->json('brand_settings')->nullable();
                    $table->json('hero_section')->nullable();
                    $table->json('partners_section')->nullable();
                    $table->json('products_section')->nullable();
                    $table->json('solutions_section')->nullable();
                    $table->json('three_d_section')->nullable();
                    $table->json('leadership_section')->nullable();
                    $table->json('contact_section')->nullable();
                    $table->json('footer_section')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Safe fallback
        }
    }

    /**
     * Default Ryans-Style Green Tech Storefront configuration.
     * Automatically personalizes company name, phone & email for a specific merchant tenant when provided.
     */
    public static function getDefaults(?SaasTenant $tenant = null): array
    {
        $companyName = 'SM Cloud IT';
        $sysPhone    = '';
        $sysEmail    = '';
        $sysAddress  = '';

        if ($tenant) {
            $companyName = trim((string) ($tenant->company_name ?: $tenant->name)) ?: 'SM Cloud IT';
            $sysPhone    = trim((string) ($tenant->phone ?? ''));
            $sysEmail    = trim((string) ($tenant->email ?? ''));
            try {
                $firstBranch = Branch::withoutGlobalScopes()->where('tenant_id', $tenant->id)->first();
                if ($firstBranch) {
                    $sysPhone   = $sysPhone ?: trim((string) ($firstBranch->phone ?? ''));
                    $sysEmail   = $sysEmail ?: trim((string) ($firstBranch->email ?? ''));
                    $sysAddress = trim((string) ($firstBranch->address ?? ''));
                }
            } catch (\Throwable $e) {
            }
        } else {
            try {
                if (function_exists('get_setting')) {
                    $sysPhone   = trim((string) get_setting('com_phone'));
                    $sysEmail   = trim((string) get_setting('com_email'));
                    $sysAddress = trim((string) get_setting('com_address'));
                }
            } catch (\Throwable $e) {
            }
        }

        $hotline = $sysPhone !== '' ? $sysPhone : '01721-551970';
        $email   = $sysEmail !== '' ? $sysEmail : 'support@smcloudit.com';
        $address = $sysAddress !== '' ? $sysAddress : ($companyName . ' Flagship Store & Support Desk, Dhaka, Bangladesh');
        $waDigits = preg_replace('/[^0-9]/', '', $hotline);
        if (strlen($waDigits) === 11 && str_starts_with($waDigits, '0')) {
            $waDigits = '88' . $waDigits;
        }
        if ($waDigits === '') {
            $waDigits = '8801721551970';
        }

        return [
            'is_website_enabled' => true,
            'site_slug'          => $tenant?->domain_slug,
            'brand_settings' => [
                'theme_preset'            => self::THEME_PRESET,
                'company_name'            => $companyName,
                'tagline'                 => 'Trusted Tech, Laptops, Gadgets & Smart Electronics in Bangladesh',
                'meta_title'              => $companyName . ' | Trusted Tech, Laptops, Gadgets & Electronics Store',
                'meta_description'        => 'Shop genuine laptops, desktops, monitors, smartphones, electronics, and IT hardware at ' . $companyName . ' with official warranty, 0% EMI, and fast nationwide delivery.',
                'logo_path'               => '',
                'primary_color'           => '#72BF44',
                'primary_dark'            => '#5EA632',
                'header_bg'               => '#0B1F13',
                'footer_bg'               => '#0B1F13',
                'accent_color'            => '#FFD700',
                'free_shipping_threshold' => 50000,
                'shipping_dhaka'          => 120,
                'shipping_outside'        => 250,
                'show_cookie_banner'      => true,
                'quick_cta_label'         => 'Hot Deals',
                'quick_cta_url'           => '/shop?sort=deals',
            ],
            'hero_section' => [
                'enabled' => true,
                'slides' => [
                    [
                        'badge'     => 'OFFICIAL WARRANTY • ' . strtoupper($companyName),
                        'title'     => 'Next-Gen Laptops, Desktops & Pro Tech Gear',
                        'subtitle'  => '100% genuine products direct from live inventory with instant invoice & official brand warranty.',
                        'cta_label' => 'Shop Now',
                        'cta_url'   => '/shop',
                        'image'     => 'images/techstore/banners/hero-gaming.jpg',
                    ],
                    [
                        'badge'     => 'CREATOR & PRO DISPLAYS',
                        'title'     => '4K UltraSharp & High-Refresh Monitors & TVs',
                        'subtitle'  => 'Color-accurate displays, smart TVs, and workstations ready for fast nationwide delivery.',
                        'cta_label' => 'Explore Displays',
                        'cta_url'   => '/shop?sort=featured',
                        'image'     => 'images/techstore/banners/promo-monitor.jpg',
                    ],
                    [
                        'badge'     => strtoupper($companyName) . ' TECH FEST',
                        'title'     => 'Save Extra on Cash Price & 0% EMI Deals',
                        'subtitle'  => 'Exclusive online discount on laptops, smartphones, electronics & accessories.',
                        'cta_label' => 'View Best Deals',
                        'cta_url'   => '/shop?sort=deals',
                        'image'     => 'images/techstore/banners/promo-sale.jpg',
                    ],
                ],
                'promo_cards' => [
                    [
                        'eyebrow' => 'PRO DISPLAYS',
                        'title'   => '4K Monitors & Smart Gear',
                        'cta'     => 'Explore ›',
                        'url'     => '/shop?sort=featured',
                        'image'   => 'images/techstore/banners/promo-monitor.jpg',
                        'accent'  => '#72BF44',
                    ],
                    [
                        'eyebrow' => 'FLASH OFFERS',
                        'title'   => 'Best Cash Price Deals',
                        'cta'     => 'Shop Deals ›',
                        'url'     => '/shop?sort=deals',
                        'image'   => 'images/techstore/banners/promo-sale.jpg',
                        'accent'  => '#FFD700',
                    ],
                ],
            ],
            'partners_section' => [
                'enabled'        => true,
                'title'          => 'Top Tech Brands',
                'use_db_brands'  => true,
                'fallback_items' => [
                    ['name' => 'Apple',    'logo' => 'images/techstore/brands/apple.svg'],
                    ['name' => 'ASUS',     'logo' => 'images/techstore/brands/asus.svg'],
                    ['name' => 'Samsung',  'logo' => 'images/techstore/brands/samsung.svg'],
                    ['name' => 'AMD',      'logo' => 'images/techstore/brands/amd.svg'],
                    ['name' => 'Logitech', 'logo' => 'images/techstore/brands/logitech.svg'],
                    ['name' => 'Sony',     'logo' => 'images/techstore/brands/sony.svg'],
                ],
            ],
            'products_section' => [
                'enabled'              => true,
                'show_top_categories'  => true,
                'top_categories_title' => 'Top Categories',
                'show_featured_row'    => true,
                'featured_title'       => 'Featured Products',
                'show_new_arrivals'    => true,
                'new_arrivals_title'   => 'New Arrivals',
                'show_best_deals'      => true,
                'best_deals_title'     => 'Best Deals & Offers',
                'show_collections'     => true,
                'collections_title'    => 'All Collections',
                'show_out_of_stock'    => true,
                'products_per_section' => 12,
                'emi_months'           => 12,
            ],
            'solutions_section' => [
                'enabled' => true,
                'usp_items' => [
                    [
                        'icon'        => 'shield',
                        'title'       => '100% Official Warranty',
                        'description' => 'Authentic products with verified serials & brand warranty support',
                    ],
                    [
                        'icon'        => 'truck',
                        'title'       => 'Nationwide Express Delivery',
                        'description' => 'Fast delivery across Dhaka & all 64 districts of Bangladesh',
                    ],
                    [
                        'icon'        => 'card',
                        'title'       => '0% EMI & Easy Payment',
                        'description' => 'Cash on Delivery, bKash, Nagad, SSLCommerz & bank EMI options',
                    ],
                    [
                        'icon'        => 'headset',
                        'title'       => $companyName . ' Support Desk',
                        'description' => 'Dedicated specialists ready via Hotline & WhatsApp support',
                    ],
                ],
            ],
            'three_d_section' => [
                'enabled' => false,
            ],
            'leadership_section' => [
                'enabled'         => true,
                'use_db_branches' => true,
                'seo_heading'     => $companyName . ' — Your Trusted Tech & Electronics Store in Bangladesh',
                'seo_body'        => $companyName . ' delivers genuine laptops, desktops, monitors, smartphones, smart electronics, and accessories synced directly with live inventory. Enjoy transparent special cash pricing, easy EMI facilities, verified warranty coverage, and rapid nationwide delivery.',
                'showrooms' => [
                    [
                        'name'    => $companyName . ' — Flagship Outlet',
                        'address' => $address,
                        'phone'   => $hotline,
                        'hours'   => 'Sat – Thu: 10:00 AM – 8:30 PM',
                    ],
                    [
                        'name'    => $companyName . ' — Corporate & B2B Desk',
                        'address' => 'Dhaka, Bangladesh (Wholesale & Enterprise Supply)',
                        'phone'   => $hotline,
                        'hours'   => 'Sat – Thu: 9:30 AM – 7:00 PM',
                    ],
                    [
                        'name'    => $companyName . ' — Online Express Hub',
                        'address' => '64 Districts Home Delivery & Warranty Support',
                        'phone'   => $hotline,
                        'hours'   => '24/7 Online Order Processing',
                    ],
                ],
            ],
            'contact_section' => [
                'enabled'       => true,
                'hotline'       => $hotline,
                'whatsapp'      => $waDigits,
                'email'         => $email,
                'address'       => $address,
                'working_hours' => 'Sat – Thu • 10:00 AM – 8:30 PM',
            ],
            'footer_section' => [
                'summary' => $companyName . ' is your trusted destination for genuine laptops, desktops, smartphones, monitors, accessories, and electronics in Bangladesh.',
                'social_links' => [
                    'facebook'  => 'https://www.facebook.com/smcloudit',
                    'youtube'   => '',
                    'instagram' => '',
                    'linkedin'  => '',
                    'whatsapp'  => 'https://wa.me/' . $waDigits,
                ],
                'col1_title' => 'Shop Categories',
                'col1_links' => [
                    ['label' => 'All Products',  'url' => '/shop'],
                    ['label' => 'New Arrivals',  'url' => '/shop?sort=latest'],
                    ['label' => 'Best Deals',    'url' => '/shop?sort=deals'],
                    ['label' => 'Compare Items', 'url' => '/shop/compare'],
                    ['label' => 'My Favorites',  'url' => '/shop/favorites'],
                ],
                'col2_title' => 'Customer Care',
                'col2_links' => [
                    ['label' => 'Track Your Order',   'url' => '/shop/track-order'],
                    ['label' => 'Shopping Cart',      'url' => '/shop/cart'],
                    ['label' => 'Express Checkout',   'url' => '/shop/checkout'],
                    ['label' => 'Showrooms & Pickup', 'url' => '/#showrooms'],
                    ['label' => 'POS / Admin Login',  'url' => '/login'],
                ],
                'copyright_text' => '© ' . date('Y') . ' ' . $companyName . '. All rights reserved. Genuine Tech & Official Warranty.',
            ],
        ];
    }

    /**
     * STRICT PER-MERCHANT PARTITIONING:
     * - When $tenantId is provided: ONLY returns or creates THAT merchant's isolated WebContent row (NEVER falls back to root or another tenant!).
     * - When $tenantId is null: ONLY returns or creates the global platform root row (tenant_id IS NULL).
     */
    public static function getActive($tenantId = null): self
    {
        self::ensureTableExists();

        $tenantId = !empty($tenantId) ? (int) $tenantId : null;
        $tenantModel = null;

        if ($tenantId !== null) {
            $record = self::where('tenant_id', $tenantId)->first();
            if (!$record) {
                $tenantModel = SaasTenant::find($tenantId);
                $defaults = self::getDefaults($tenantModel);
                return self::create(array_merge(['tenant_id' => $tenantId], $defaults));
            }
        } else {
            $record = self::whereNull('tenant_id')->first();
            if (!$record) {
                $defaults = self::getDefaults(null);
                return self::create(array_merge(['tenant_id' => null], $defaults));
            }
        }

        $record->upgradeLegacyThemeIfNeeded();

        return $record;
    }

    /**
     * Upgrades legacy Solar/TriEdge rows OR v1 blue rows to the Ryans Green theme automatically.
     */
    public function upgradeLegacyThemeIfNeeded(): void
    {
        $brand = is_array($this->brand_settings) ? $this->brand_settings : [];
        $currentPreset = (string) ($brand['theme_preset'] ?? '');

        if ($currentPreset === self::THEME_PRESET) {
            return;
        }

        // Case 1: Upgrade v1 Navy-Cyan theme to v2 Ryans Green theme while keeping user's custom texts/slides!
        if ($currentPreset === 'smcloud_tech_ryans_v1') {
            $brand['theme_preset']  = self::THEME_PRESET;
            $brand['primary_color'] = '#72BF44';
            $brand['primary_dark']  = '#5EA632';
            $brand['header_bg']     = '#0B1F13';
            $brand['footer_bg']     = '#0B1F13';
            $brand['accent_color']  = '#FFD700';
            $this->brand_settings = $brand;

            $hero = is_array($this->hero_section) ? $this->hero_section : [];
            if (!empty($hero['promo_cards'][0]) && ($hero['promo_cards'][0]['accent'] ?? '') === '#0E94C4') {
                $hero['promo_cards'][0]['accent'] = '#72BF44';
                $this->hero_section = $hero;
            }

            try {
                $this->save();
            } catch (\Throwable $e) {
            }
            return;
        }

        // Case 2: Legacy Solar / TriEdge row -> full clean replacement
        $tenantModel = $this->tenant_id ? SaasTenant::find($this->tenant_id) : null;
        $defaults = self::getDefaults($tenantModel);
        $preserveEnabled = $this->is_website_enabled;

        $this->site_slug          = $tenantModel?->domain_slug ?: $this->site_slug;
        $this->brand_settings     = $defaults['brand_settings'];
        $this->hero_section       = $defaults['hero_section'];
        $this->partners_section   = $defaults['partners_section'];
        $this->products_section   = $defaults['products_section'];
        $this->solutions_section  = $defaults['solutions_section'];
        $this->three_d_section    = $defaults['three_d_section'];
        $this->leadership_section = $defaults['leadership_section'];
        $this->contact_section    = $defaults['contact_section'];
        $this->footer_section     = $defaults['footer_section'];
        $this->is_website_enabled = $preserveEnabled;

        try {
            $this->save();
        } catch (\Throwable $e) {
        }
    }

    /**
     * Merge stored section array with defaults so no key is ever missing.
     */
    public function getSection(string $column): array
    {
        $defaults = self::getDefaults()[$column] ?? [];
        $stored = $this->{$column};
        if (!is_array($stored)) {
            return $defaults;
        }
        return array_replace($defaults, $stored);
    }
}
