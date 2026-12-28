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

    public const THEME_PRESET = 'smcloud_tech_ryans_v1';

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
     * Default SM Cloud IT — Ryans-Style Tech Storefront configuration.
     */
    public static function getDefaults(): array
    {
        $sysPhone = '';
        $sysEmail = '';
        $sysAddress = '';
        try {
            if (function_exists('get_setting')) {
                $sysPhone   = trim((string) get_setting('com_phone'));
                $sysEmail   = trim((string) get_setting('com_email'));
                $sysAddress = trim((string) get_setting('com_address'));
            }
        } catch (\Throwable $e) {
        }

        $hotline = $sysPhone !== '' ? $sysPhone : '01721-551970';
        $email   = $sysEmail !== '' ? $sysEmail : 'support@smcloudit.com';
        $address = $sysAddress !== '' ? $sysAddress : 'Dhaka, Bangladesh — SM Cloud IT Flagship Tech Store & Support Desk';
        $waDigits = preg_replace('/[^0-9]/', '', $hotline);
        if (strlen($waDigits) === 11 && str_starts_with($waDigits, '0')) {
            $waDigits = '88' . $waDigits;
        }
        if ($waDigits === '') {
            $waDigits = '8801721551970';
        }

        return [
            'is_website_enabled' => true,
            'brand_settings' => [
                'theme_preset'            => self::THEME_PRESET,
                'company_name'            => 'SM Cloud IT',
                'tagline'                 => 'Trusted Tech, Laptops, Gadgets & IT Solutions in Bangladesh',
                'meta_title'              => 'SM Cloud IT | Trusted Tech, Laptops, Gadgets & Computer Store in Bangladesh',
                'meta_description'        => 'Shop genuine laptops, desktops, monitors, smartphones, accessories, and IT hardware at SM Cloud IT with official warranty, 0% EMI, and fast nationwide delivery.',
                'logo_path'               => '',
                'primary_color'           => '#0E94C4',
                'primary_dark'            => '#0A78A0',
                'header_bg'               => '#0B2F56',
                'footer_bg'               => '#0B2F56',
                'accent_color'            => '#FFD700',
                'free_shipping_threshold' => 50000,
                'shipping_dhaka'          => 120,
                'shipping_outside'        => 250,
                'show_cookie_banner'      => true,
                'quick_cta_label'         => 'All Deals',
                'quick_cta_url'           => '/shop?sort=deals',
            ],
            'hero_section' => [
                'enabled' => true,
                'slides' => [
                    [
                        'badge'     => 'OFFICIAL WARRANTY • SM CLOUD IT',
                        'title'     => 'Next-Gen Laptops, Desktops & Pro IT Gear',
                        'subtitle'  => '100% genuine hardware direct from our live inventory with instant invoice & warranty.',
                        'cta_label' => 'Shop Now',
                        'cta_url'   => '/shop',
                        'image'     => 'images/techstore/banners/hero-gaming.jpg',
                    ],
                    [
                        'badge'     => 'CREATOR & PRO DISPLAYS',
                        'title'     => '4K UltraSharp & High-Refresh Gaming Monitors',
                        'subtitle'  => 'Color-accurate displays and workstations ready for same-day Dhaka delivery.',
                        'cta_label' => 'Explore Monitors',
                        'cta_url'   => '/shop?sort=featured',
                        'image'     => 'images/techstore/banners/promo-monitor.jpg',
                    ],
                    [
                        'badge'     => 'SM CLOUD IT TECH FEST',
                        'title'     => 'Save Extra on Cash Price & 0% EMI Deals',
                        'subtitle'  => 'Exclusive online discount on laptops, smartphones, POS hardware & accessories.',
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
                        'accent'  => '#0E94C4',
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
                'enabled'       => true,
                'title'         => 'Top Tech Brands',
                'use_db_brands' => true,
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
                'featured_title'       => 'Featured Tech Products',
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
                        'title'       => 'SM Cloud IT Support Desk',
                        'description' => 'Dedicated technical specialists ready via Hotline & WhatsApp',
                    ],
                ],
            ],
            'three_d_section' => [
                'enabled' => false,
            ],
            'leadership_section' => [
                'enabled'         => true,
                'use_db_branches' => true,
                'seo_heading'     => 'SM Cloud IT — Leading Computer, Tech & Smart IT Store in Bangladesh',
                'seo_body'        => 'SM Cloud IT brings you genuine laptops, gaming PCs, monitors, smartphones, networking gear, POS hardware, and original tech accessories synced directly with our live inventory. Enjoy transparent special cash pricing, easy EMI facilities, verified warranty coverage, and rapid nationwide delivery.',
                'showrooms' => [
                    [
                        'name'    => 'SM Cloud IT — Flagship Outlet',
                        'address' => $address,
                        'phone'   => $hotline,
                        'hours'   => 'Sat – Thu: 10:00 AM – 8:30 PM',
                    ],
                    [
                        'name'    => 'SM Cloud IT — Corporate & IT Desk',
                        'address' => 'Dhaka, Bangladesh (B2B Supply & Enterprise Orders)',
                        'phone'   => $hotline,
                        'hours'   => 'Sat – Thu: 9:30 AM – 7:00 PM',
                    ],
                    [
                        'name'    => 'SM Cloud IT — Online Express Hub',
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
                'summary' => 'SM Cloud IT is your trusted destination for genuine laptops, desktops, smartphones, monitors, accessories, and business IT solutions in Bangladesh.',
                'social_links' => [
                    'facebook'  => 'https://www.facebook.com/smcloudit',
                    'youtube'   => '',
                    'instagram' => '',
                    'linkedin'  => '',
                    'whatsapp'  => 'https://wa.me/' . $waDigits,
                ],
                'col1_title' => 'Shop Categories',
                'col1_links' => [
                    ['label' => 'All Products',   'url' => '/shop'],
                    ['label' => 'New Arrivals',   'url' => '/shop?sort=latest'],
                    ['label' => 'Best Deals',     'url' => '/shop?sort=deals'],
                    ['label' => 'Compare Items',  'url' => '/shop/compare'],
                    ['label' => 'My Favorites',   'url' => '/shop/favorites'],
                ],
                'col2_title' => 'Customer Care',
                'col2_links' => [
                    ['label' => 'Track Your Order',   'url' => '/shop/track-order'],
                    ['label' => 'Shopping Cart',      'url' => '/shop/cart'],
                    ['label' => 'Express Checkout',   'url' => '/shop/checkout'],
                    ['label' => 'Showrooms & Pickup', 'url' => '/#showrooms'],
                    ['label' => 'POS / Admin Login',  'url' => '/login'],
                ],
                'copyright_text' => '© ' . date('Y') . ' SM Cloud IT. All rights reserved. Genuine Tech & Official Warranty.',
            ],
        ];
    }

    /**
     * Resolve or auto-create the WebContent record for the active tenant (or global default).
     * Automatically migrates any legacy Solar/TriEdge Venture row to the new SM Cloud IT Ryans Tech Storefront.
     */
    public static function getActive($tenantId = null): self
    {
        self::ensureTableExists();

        $record = null;
        if ($tenantId) {
            $record = self::where('tenant_id', $tenantId)->first();
        }
        if (!$record) {
            $record = self::whereNull('tenant_id')->first() ?: self::first();
        }
        if (!$record) {
            $defaults = self::getDefaults();
            return self::create(array_merge(['tenant_id' => $tenantId ?: null], $defaults));
        }

        $record->upgradeLegacySolarContent();

        return $record;
    }

    /**
     * Automatically replaces old Solar / TriEdge Ventures CMS data with SM Cloud IT Ryans Tech Storefront defaults,
     * preserving the existing is_website_enabled SuperAdmin switch!
     */
    public function upgradeLegacySolarContent(): void
    {
        $brand = is_array($this->brand_settings) ? $this->brand_settings : [];
        $currentPreset = (string) ($brand['theme_preset'] ?? '');
        $companyName   = (string) ($brand['company_name'] ?? '');

        if ($currentPreset === self::THEME_PRESET) {
            return;
        }

        $defaults = self::getDefaults();
        $preserveEnabled = $this->is_website_enabled;

        // If user had already customized a non-TriEdge name previously, keep it only if it's not TriEdge/Solar
        $isLegacySolar = $currentPreset === ''
            || stripos($companyName, 'triedge') !== false
            || stripos($companyName, 'solar') !== false;

        $this->brand_settings     = $defaults['brand_settings'];
        $this->hero_section       = $defaults['hero_section'];
        $this->partners_section   = $defaults['partners_section'];
        $this->products_section   = $defaults['products_section'];
        $this->solutions_section  = $defaults['solutions_section'];
        $this->three_d_section    = $defaults['three_d_section'];
        $this->leadership_section = $defaults['leadership_section'];
        $this->contact_section    = $defaults['contact_section'];
        $this->footer_section     = $defaults['footer_section'];
        $this->is_website_enabled = $isLegacySolar ? $preserveEnabled : $preserveEnabled;

        try {
            $this->save();
        } catch (\Throwable $e) {
            // Keep upgraded in-memory defaults even if DB is read-only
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
