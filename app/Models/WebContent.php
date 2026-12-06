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
     * Default A-to-Z TriEdge Ventures Ltd. configuration using the exact original local images & content.
     */
    public static function getDefaults(): array
    {
        return [
            'is_website_enabled' => true,
            'brand_settings' => [
                'company_name'       => 'TriEdge Ventures Ltd.',
                'tagline'            => 'Built to Perform. Built to Scale.',
                'meta_title'         => 'TriEdge Ventures Ltd. | Solar EPC, BESS & Industrial Energy',
                'meta_description'   => 'Integrated Energy, Solar EPC, BESS & Industrial Development Platform connecting global OEM technology with Bangladesh\'s clean energy transition.',
                'logo_path'          => 'images/webcontent/logo.png',
                'primary_color'      => '#020617',
                'accent_color'       => '#d97706',
                'secondary_accent'   => '#059669',
                'show_preloader'     => true,
                'header_cta_label'   => 'Get Quote',
                'header_cta_anchor'  => '#contact',
                'nav_items'          => [
                    ['label' => 'Products',   'anchor' => '#products'],
                    ['label' => 'Solutions',  'anchor' => '#solutions'],
                    ['label' => '3D Model',   'anchor' => '#solar-twin'],
                    ['label' => 'Leadership', 'anchor' => '#leadership'],
                    ['label' => 'Contact',    'anchor' => '#contact'],
                ],
            ],
            'hero_section' => [
                'enabled'              => true,
                'eyebrow'              => 'SREDA & BREB Approved • Dhaka',
                'headline_prefix'      => 'Solar Power.',
                'typewriter_phrases'   => [
                    'Built for Industry.',
                    'Built to Perform.',
                    'Built to Scale.',
                ],
                'subtitle'             => 'C&I Solar EPC, LONGi PV & Haier Energy BESS.',
                'hero_image'           => 'images/webcontent/solar/hero-solar-plant.jpg',
                'primary_cta_label'    => 'Explore Products',
                'primary_cta_anchor'   => '#products',
                'secondary_cta_label'  => 'View 3D Model',
                'secondary_cta_anchor' => '#solar-twin',
            ],
            'partners_section' => [
                'enabled' => true,
                'items'   => [
                    ['name' => 'LONGi',     'sub_tag' => '',       'icon_type' => 'sun',    'accent_color' => '#dc2626'],
                    ['name' => 'Haier',     'sub_tag' => 'ENERGY', 'icon_type' => 'pill',   'accent_color' => '#005aaa'],
                    ['name' => 'HiTHIUM',   'sub_tag' => '',       'icon_type' => 'bolt',   'accent_color' => '#059669'],
                    ['name' => 'VESTWOODS', 'sub_tag' => '',       'icon_type' => 'dot',    'accent_color' => '#10b981'],
                    ['name' => 'SREDA',     'sub_tag' => '',       'icon_type' => 'pin',    'accent_color' => '#059669'],
                    ['name' => 'BREB',      'sub_tag' => '',       'icon_type' => 'shield', 'accent_color' => '#d97706'],
                ],
            ],
            'products_section' => [
                'enabled'          => true,
                'eyebrow'          => 'Products',
                'title'            => 'Solar Hardware',
                'source_mode'      => 'custom', // 'custom', 'inventory', 'both'
                'show_price'       => true,
                'show_stock_badge' => true,
                'categories'       => [
                    'Solar PV Modules',
                    'Inverters',
                    'Lithium BESS',
                    'Balance of System',
                ],
                'items' => [
                    [
                        'id'               => 1,
                        'name'             => 'LONGi Hi-MO 7 Bifacial Module',
                        'model_code'       => 'LR8-66HGD 620W',
                        'brand'            => 'LONGi',
                        'partnership_tier' => 'Strategic Partner',
                        'category'         => 'Solar PV Modules',
                        'power_rating'     => '620W Peak Output',
                        'summary'          => 'Next-generation HPDC bifacial monocrystalline module engineered for utility-scale, commercial, and industrial solar plants with superior low-irradiance and high-temperature yield.',
                        'image'            => 'images/webcontent/solar/product-panel.jpg',
                        'quote_solution'   => 'LONGi PV',
                        'specs'            => [
                            ['label' => 'Max Power',        'value' => '620 W'],
                            ['label' => 'Cell Tech',        'value' => 'HPDC Bifacial'],
                            ['label' => 'Product Warranty', 'value' => '12 Years'],
                            ['label' => 'Power Warranty',   'value' => '30 Years Linear'],
                        ],
                    ],
                    [
                        'id'               => 2,
                        'name'             => 'LONGi 615W High-Efficiency PV Module',
                        'model_code'       => 'Hi-MO Series 615W',
                        'brand'            => 'LONGi',
                        'partnership_tier' => 'Strategic Partner',
                        'category'         => 'Solar PV Modules',
                        'power_rating'     => '615W • 22.8% Efficiency',
                        'summary'          => 'High-density Tier-1 solar PV module delivering 22.8% module conversion efficiency, optimized for maximum kWp capacity on constrained commercial and residential rooftops.',
                        'image'            => 'images/webcontent/solar/banner-solar-cells.jpg',
                        'quote_solution'   => 'LONGi PV',
                        'specs'            => [
                            ['label' => 'Rated Output',      'value' => '615 W'],
                            ['label' => 'Module Efficiency', 'value' => '22.8%'],
                            ['label' => 'Tier Rating',       'value' => 'Tier-1 Global'],
                            ['label' => 'Deployment',        'value' => 'C&I & Residential'],
                        ],
                    ],
                    [
                        'id'               => 3,
                        'name'             => 'Haier Energy HS3P Three-Phase Inverter',
                        'model_code'       => 'HS3P-15KA / 20KA / 25KA',
                        'brand'            => 'Haier Energy',
                        'partnership_tier' => 'Exclusive Distributor',
                        'category'         => 'Inverters',
                        'power_rating'     => '15kW • 20kW • 25kW',
                        'summary'          => 'Three-phase on-grid string inverter delivering up to 98.8% efficiency, 1100V max DC input, IP66 weatherproofing, AFCI arc protection, and intelligent I-V curve string diagnostics.',
                        'image'            => 'images/webcontent/solar/product-hs3p-inverter.jpg',
                        'quote_solution'   => 'Haier & BESS',
                        'specs'            => [
                            ['label' => 'Models',         'value' => '15 / 20 / 25 kW'],
                            ['label' => 'Max Efficiency', 'value' => '98.8%'],
                            ['label' => 'Max DC Input',   'value' => '1100 V'],
                            ['label' => 'Protection',     'value' => 'IP66 + AFCI + SPD'],
                        ],
                    ],
                    [
                        'id'               => 4,
                        'name'             => 'Haier Real Inverter Smart Energy Series',
                        'model_code'       => 'Real Inverter Series',
                        'brand'            => 'Haier Energy',
                        'partnership_tier' => 'Exclusive Distributor',
                        'category'         => 'Inverters',
                        'power_rating'     => 'Smart Commercial & Farm',
                        'summary'          => 'Intelligent inverter platform engineered for commercial buildings, manufacturing plants, solar farms, and residential installations with cloud telemetry and comprehensive grid protection.',
                        'image'            => 'images/webcontent/solar/product-inverter.jpg',
                        'quote_solution'   => 'Haier & BESS',
                        'specs'            => [
                            ['label' => 'Monitoring', 'value' => 'Smart Cloud IoT'],
                            ['label' => 'Safety',     'value' => 'Multi-Layer Surge'],
                            ['label' => 'Grid Sync',  'value' => 'Auto Voltage Match'],
                            ['label' => 'Support',    'value' => 'Local EPC Service'],
                        ],
                    ],
                    [
                        'id'               => 5,
                        'name'             => 'Haier Energy Vestwoods L Series Battery',
                        'model_code'       => 'VE51100L / VE51200L / VE51314L',
                        'brand'            => 'Haier Energy',
                        'partnership_tier' => 'Exclusive Distributor',
                        'category'         => 'Lithium BESS',
                        'power_rating'     => '5.12 / 10.24 / 16.07 kWh',
                        'summary'          => 'Modular 51.2V LiFePO4 (LFP) lithium battery energy storage featuring 6,000 cycles @ 80% DOD, 15+ year design life, self-developed BMS, CAN/RS485 comms, and up to 15 parallel units.',
                        'image'            => 'images/webcontent/solar/product-bess.jpg',
                        'quote_solution'   => 'Haier & BESS',
                        'specs'            => [
                            ['label' => 'Capacities',     'value' => '100 / 200 / 314 Ah'],
                            ['label' => 'Cycle Life',     'value' => '6,000 @ 80% DOD'],
                            ['label' => 'Scalability',    'value' => 'Up to 15 Parallel'],
                            ['label' => 'Certifications', 'value' => 'UN38.3, IEC62619, CE'],
                        ],
                    ],
                    [
                        'id'               => 6,
                        'name'             => 'HiTHIUM Utility & C&I BESS Storage',
                        'model_code'       => 'C&I Grid Constraint BESS',
                        'brand'            => 'HiTHIUM',
                        'partnership_tier' => 'Strategic Partner',
                        'category'         => 'Lithium BESS',
                        'power_rating'     => 'Commercial & Utility Scale',
                        'summary'          => 'High-capacity Battery Energy Storage System for industrial grid constraint management — executing automated morning PV charging, midday reserve building, and peak demand support.',
                        'image'            => 'images/webcontent/solar/banner-bess-park.jpg',
                        'quote_solution'   => 'HiTHIUM BESS',
                        'specs'            => [
                            ['label' => 'Architecture', 'value' => '5-Stage Smart EMS'],
                            ['label' => 'Use Case',     'value' => 'Peak Shaving & Backup'],
                            ['label' => 'Chemistry',    'value' => 'Utility-Grade LFP'],
                            ['label' => 'Integration',  'value' => 'Turnkey EPC + O&M'],
                        ],
                    ],
                    [
                        'id'               => 7,
                        'name'             => 'VFD Drives, DC Cables & IoT Monitoring',
                        'model_code'       => 'Complete BOS Suite',
                        'brand'            => 'TriEdge EPC',
                        'partnership_tier' => 'Turnkey Supply',
                        'category'         => 'Balance of System',
                        'power_rating'     => 'Industrial BOS Package',
                        'summary'          => 'Complete solar balance-of-system components including Variable Frequency Drives (VFD) for industrial motors, UV-resistant solar DC & electrical cables, hybrid controllers, and IoT telemetry.',
                        'image'            => 'images/webcontent/solar/product-bos.jpg',
                        'quote_solution'   => 'Solar EPC',
                        'specs'            => [
                            ['label' => 'Cabling',      'value' => 'TÜV Solar DC & AC'],
                            ['label' => 'Motor Drives', 'value' => 'Solar / Industrial VFD'],
                            ['label' => 'Control',      'value' => 'Hybrid Controller'],
                            ['label' => 'Telemetry',    'value' => 'IoT Cloud SCADA'],
                        ],
                    ],
                ],
            ],
            'solutions_section' => [
                'enabled' => true,
                'banners' => [
                    [
                        'badge'       => 'Turnkey EPC',
                        'badge_theme' => 'amber',
                        'title'       => 'Rooftop Solar EPC',
                        'cta_label'   => 'Book Site Audit',
                        'cta_anchor'  => '#contact',
                        'image'       => 'images/webcontent/solar/showcase-rooftop.jpg',
                        'alignment'   => 'left',
                    ],
                    [
                        'badge'       => 'Haier Energy & HiTHIUM',
                        'badge_theme' => 'emerald',
                        'title'       => 'C&I Energy Storage',
                        'cta_label'   => 'View BESS Models',
                        'cta_anchor'  => '#products',
                        'image'       => 'images/webcontent/solar/banner-bess-park.jpg',
                        'alignment'   => 'right',
                    ],
                ],
                'pillars_banner' => [
                    'eyebrow' => 'Integrated Platform',
                    'title'   => 'Six Industrial Pillars',
                    'image'   => 'images/webcontent/solar/banner-solar-farm.jpg',
                ],
                'pillars' => [
                    ['number' => '01', 'title' => 'Energy & Oil & Gas',                  'subtitle' => 'Crude, refined petroleum & LNG/LPG',   'anchor' => '#contact'],
                    ['number' => '02', 'title' => 'Renewable Energy & BESS',             'subtitle' => 'Utility solar, C&I rooftops & BESS',   'anchor' => '#contact'],
                    ['number' => '03', 'title' => 'Infrastructure & Industry',           'subtitle' => 'Industrial zones & logistics hubs',    'anchor' => '#contact'],
                    ['number' => '04', 'title' => 'Solar EPC Solutions',                 'subtitle' => 'Turnkey engineering, grid tie & O&M',  'anchor' => '#contact'],
                    ['number' => '05', 'title' => 'International Trade & Procurement',   'subtitle' => 'Global OEM sourcing & freight',        'anchor' => '#contact'],
                    ['number' => '06', 'title' => 'Strategic Partnerships & Investment', 'subtitle' => 'Joint ventures & strategic alliances', 'anchor' => '#contact'],
                ],
            ],
            'three_d_section' => [
                'enabled'   => true,
                'eyebrow'   => 'Interactive 3D Model',
                'title'     => 'Solar Plant & Centrifugal Irrigation',
                'hint_text' => 'Drag to rotate 360°',
            ],
            'leadership_section' => [
                'enabled' => true,
                'eyebrow' => 'Leadership',
                'title'   => 'Executive Team',
                'stats'   => [
                    ['value' => '175.7M', 'label' => 'Population (2025)'],
                    ['value' => '$50B+',  'label' => 'Merchandise Exports'],
                    ['value' => '~41%',   'label' => 'Urban Population'],
                    ['value' => '20%',    'label' => 'Clean Energy Target'],
                ],
                'leaders' => [
                    [
                        'id'           => 1,
                        'name'         => 'Shaikh Md. Ruhul Amin',
                        'role'         => 'Chairman',
                        'photo'        => 'images/webcontent/chairman.jpg',
                        'email'        => 'ruhul.amin@triedge-ventures.com',
                        'linkedin_url' => '',
                        'education'    => 'B.A. & M.A. in History',
                        'bio'          => 'Mr. Shaikh Md. Ruhul Amin serves as Chairman of TriEdge Ventures Ltd., combining academic depth, institutional governance, and diversified business leadership. Beyond TriEdge, he is Chairman of Sandton Ltd., Proprietor of RSB International (customs clearance & freight forwarding), and Director of Swift Freight International — an international multimodal logistics company operating across Asia, Europe, and North America since 1999. He also serves as President of Dhaka Women’s College and is a member of Uttara Club Limited.',
                        'highlights'   => [
                            'Chairman, TriEdge Ventures Ltd. & Sandton Ltd.',
                            'Director, Swift Freight International (Global Multimodal Logistics since 1999)',
                            'President, Dhaka Women’s College & Member, Uttara Club Limited',
                            'Cross-border cargo & customs governance across Asia, Europe & North America',
                        ],
                    ],
                    [
                        'id'           => 2,
                        'name'         => 'Provas Chandra Das',
                        'role'         => 'Managing Director',
                        'photo'        => 'images/webcontent/md.jpg',
                        'email'        => 'provas.das@triedge-ventures.com',
                        'linkedin_url' => 'https://www.linkedin.com/in/provas-das/',
                        'education'    => 'B.Sc. in Electrical & Electronics Engineering • MBA (Finance)',
                        'bio'          => 'Mr. Provas Chandra Das is the Managing Director of TriEdge Ventures Ltd., bringing over 22 years of progressive leadership experience in multinational industrial and manufacturing environments, notably holding senior leadership and Manufacturing Director roles with British multinational Coats, leading multi-site operations of over 1,800 employees. He specializes in end-to-end manufacturing management, Lean Six Sigma productivity, Industry 4.0 digital transformation, and ESG integration — including an international strategic engineering advisory assignment in Thailand.',
                        'highlights'   => [
                            '22+ years senior multinational leadership (Former Manufacturing Director, Coats)',
                            'Managed large-scale multi-site operations with 1,800+ workforce',
                            'B.Sc. in Electrical & Electronics Engineering & MBA in Finance',
                            'Certified in Lean Six Sigma & NEBOSH International Health & Safety',
                            'International engineering restructuring advisory experience in Thailand',
                        ],
                    ],
                    [
                        'id'           => 3,
                        'name'         => 'Vojon Kumar Saha',
                        'role'         => 'Director',
                        'photo'        => 'images/webcontent/director.jpg',
                        'email'        => 'saha@triedge-ventures.com',
                        'linkedin_url' => '',
                        'education'    => 'B.S.S. & M.S.S. in Economics',
                        'bio'          => 'Mr. Vojon Kumar Saha serves as Director of TriEdge Ventures Ltd., bringing a strong entrepreneurial foundation in apparel accessories, packaging manufacturing, and end-to-end supply chain operations. He is the Founder and Managing Director of R.B. Packaging & Printers Ltd., holds BSS and MSS degrees in Economics, and is an active member of BGAPMEA as well as Army Golf Club (Dhaka Cantonment), Uttara Club Limited, and Dhaka Boat Club Limited.',
                        'highlights'   => [
                            'Founder & MD, R.B. Packaging & Printers Ltd.',
                            'BSS & MSS in Economics — strategic & financial governance',
                            'Active Member of BGAPMEA export manufacturing ecosystem',
                            'Member: Army Golf Club, Uttara Club Ltd. & Dhaka Boat Club Ltd.',
                        ],
                    ],
                ],
            ],
            'contact_section' => [
                'enabled'             => true,
                'hq_badge'            => 'Uttara HQ • Dhaka-1230',
                'title'               => 'Get a Solar Quote.',
                'subtitle'            => 'Share your facility capacity or equipment needs — our Dhaka engineering desk responds promptly.',
                'sales_label'         => 'Corporate & Solar Sales',
                'phones'              => '+880 1755 521596 • +880 1891-748859',
                'email_label'         => 'Email',
                'email'               => 'info@triedge-ventures.com',
                'secondary_email'     => 'provas.das@triedge-ventures.com',
                'address_short'       => 'House # 5, Road # 20, Sector # 03, Uttara',
                'address_full'        => 'House # 5 (6th & 7th Floor), Road # 20, Sector # 03, Uttara, Dhaka-1230, Bangladesh',
                'office_hours'        => 'Sun – Thu • 9:30 AM – 6:00 PM (BST)',
                'map_embed_url'       => 'https://www.google.com/maps?q=House+5+Road+20+Sector+3+Uttara+Dhaka+1230+Bangladesh&output=embed',
                'map_directions_url'  => 'https://www.google.com/maps/search/?api=1&query=TriEdge+Ventures+House+5+Road+No+20+Uttara+Dhaka+1230',
                'solution_chips'      => ['Solar EPC', 'LONGi PV', 'Haier & BESS', 'HiTHIUM BESS', 'Partnerships', 'Oil & Gas'],
                'capacity_tiers'      => ['< 100 kW', '100–500 kW', '500 kW – 2 MW', '2 MW+ Utility'],
                'submit_button_label' => 'Send Project Brief →',
            ],
            'footer_section' => [
                'summary' => 'Integrated Energy, Solar EPC, BESS & Industrial Development Platform connecting global OEM technology with Bangladesh\'s clean energy transition.',
                'badges'  => [
                    ['text' => 'SREDA Approved', 'theme' => 'slate'],
                    ['text' => 'BREB Partner',   'theme' => 'slate'],
                    ['text' => '5.0★ Uttara HQ', 'theme' => 'amber'],
                ],
                'social_links' => [
                    'facebook' => 'https://www.facebook.com/triedgeventuresltd',
                    'linkedin' => 'https://www.linkedin.com/in/provas-das/',
                    'whatsapp' => 'https://wa.me/8801755521596',
                    'email'    => 'mailto:info@triedge-ventures.com',
                ],
                'col1_title' => 'Solar Hardware',
                'col1_links' => [
                    ['label' => 'LONGi Hi-MO 7 (620W Bifacial)', 'url' => '#products'],
                    ['label' => 'LONGi 615W PV Module',          'url' => '#products'],
                    ['label' => 'Haier Energy HS3P Inverters',   'url' => '#products'],
                    ['label' => 'Haier Vestwoods L Series BESS', 'url' => '#products'],
                    ['label' => 'HiTHIUM C&I Energy Storage',    'url' => '#products'],
                    ['label' => 'VFD, DC Cables & IoT SCADA',    'url' => '#products'],
                ],
                'col2_title' => 'Platform',
                'col2_links' => [
                    ['label' => 'Rooftop Solar EPC',     'url' => '#solutions'],
                    ['label' => 'C&I Energy Storage',    'url' => '#solutions'],
                    ['label' => '3D Solar Plant Model',  'url' => '#solar-twin'],
                    ['label' => 'Executive Leadership',  'url' => '#leadership'],
                    ['label' => 'Request Project Quote', 'url' => '#contact'],
                ],
                'copyright_text' => '© ' . date('Y') . ' TriEdge Ventures Ltd. All rights reserved.',
                'vision_text'    => 'Partnership Before Projects • 2035 Vision',
            ],
        ];
    }

    /**
     * Resolve or auto-create the WebContent record for the active tenant (or global default).
     * Automatically upgrades any old Unsplash placeholder links or empty default photos to exact local Solersystem images.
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

        $record->upgradeLegacyPlaceholderAssets();

        return $record;
    }

    /**
     * Seamlessly replace any earlier Unsplash placeholder URLs or missing default photos with the exact local original images.
     */
    public function upgradeLegacyPlaceholderAssets(): void
    {
        $defaults = self::getDefaults();
        $dirty = false;

        // 1. Logo
        $brand = is_array($this->brand_settings) ? $this->brand_settings : $defaults['brand_settings'];
        if (empty($brand['logo_path'])) {
            $brand['logo_path'] = $defaults['brand_settings']['logo_path'];
            $this->brand_settings = $brand;
            $dirty = true;
        }

        // 2. Hero Image
        $hero = is_array($this->hero_section) ? $this->hero_section : $defaults['hero_section'];
        $heroImg = (string) ($hero['hero_image'] ?? '');
        if ($heroImg === '' || str_contains($heroImg, 'unsplash.com')) {
            $hero['hero_image'] = $defaults['hero_section']['hero_image'];
            $this->hero_section = $hero;
            $dirty = true;
        }

        // 3. Product Images & Legacy Source Mode Reset (removes blank POS inventory rows unless user explicitly enabled them)
        $products = is_array($this->products_section) ? $this->products_section : $defaults['products_section'];
        $defaultProducts = $defaults['products_section']['items'];
        $changedProd = false;
        if (empty($products['source_mode_locked']) && ($products['source_mode'] ?? 'both') !== 'custom') {
            $products['source_mode'] = 'custom';
            $products['source_mode_locked'] = true;
            $changedProd = true;
        }
        if (!empty($products['items']) && is_array($products['items'])) {
            foreach ($products['items'] as $idx => &$item) {
                $pImg = (string) ($item['image'] ?? '');
                if ($pImg === '' || str_contains($pImg, 'unsplash.com')) {
                    $fallback = $defaultProducts[$idx]['image'] ?? 'images/webcontent/solar/hero-solar-plant.jpg';
                    $item['image'] = $fallback;
                    $changedProd = true;
                }
            }
            unset($item);
        } else {
            $products['items'] = $defaultProducts;
            $changedProd = true;
        }
        if ($changedProd) {
            $this->products_section = $products;
            $dirty = true;
        }

        // 4. Solutions Banners & Pillars Banner
        $solutions = is_array($this->solutions_section) ? $this->solutions_section : $defaults['solutions_section'];
        $changedSol = false;
        if (!empty($solutions['banners']) && is_array($solutions['banners'])) {
            foreach ($solutions['banners'] as $idx => &$b) {
                $bImg = (string) ($b['image'] ?? '');
                if ($bImg === '' || str_contains($bImg, 'unsplash.com')) {
                    $b['image'] = $defaults['solutions_section']['banners'][$idx]['image'] ?? 'images/webcontent/solar/showcase-rooftop.jpg';
                    $changedSol = true;
                }
            }
            unset($b);
        }
        $pbImg = (string) ($solutions['pillars_banner']['image'] ?? '');
        if ($pbImg === '' || str_contains($pbImg, 'unsplash.com')) {
            $solutions['pillars_banner']['image'] = $defaults['solutions_section']['pillars_banner']['image'];
            $changedSol = true;
        }
        if ($changedSol) {
            $this->solutions_section = $solutions;
            $dirty = true;
        }

        // 5. Leadership Photos & Full Original Bios
        $leadership = is_array($this->leadership_section) ? $this->leadership_section : $defaults['leadership_section'];
        $defaultLeaders = $defaults['leadership_section']['leaders'];
        if (!empty($leadership['leaders']) && is_array($leadership['leaders'])) {
            $changedLead = false;
            foreach ($leadership['leaders'] as $idx => &$ld) {
                $lPhoto = (string) ($ld['photo'] ?? '');
                if ($lPhoto === '' && isset($defaultLeaders[$idx])) {
                    $ld['photo'] = $defaultLeaders[$idx]['photo'];
                    $ld['education'] = $defaultLeaders[$idx]['education'];
                    $ld['bio'] = $defaultLeaders[$idx]['bio'];
                    $ld['highlights'] = $defaultLeaders[$idx]['highlights'];
                    if (!empty($defaultLeaders[$idx]['linkedin_url']) && (empty($ld['linkedin_url']) || $ld['linkedin_url'] === 'https://www.linkedin.com')) {
                        $ld['linkedin_url'] = $defaultLeaders[$idx]['linkedin_url'];
                    }
                    $changedLead = true;
                }
            }
            unset($ld);
            if ($changedLead) {
                $this->leadership_section = $leadership;
                $dirty = true;
            }
        }

        if ($dirty) {
            try {
                $this->save();
            } catch (\Throwable $e) {
                // Keep in-memory upgraded values even if DB is read-only
            }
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
