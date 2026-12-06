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
     * Default A-to-Z TriEdge Ventures Ltd. configuration.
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
                'logo_path'          => '',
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
                'hero_image'           => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1920&q=85',
                'primary_cta_label'    => 'Explore Products',
                'primary_cta_anchor'   => '#products',
                'secondary_cta_label'  => 'View 3D Model',
                'secondary_cta_anchor' => '#solar-twin',
            ],
            'partners_section' => [
                'enabled' => true,
                'items'   => [
                    ['name' => 'LONGi',        'sub_tag' => '',       'icon_type' => 'sun',    'accent_color' => '#dc2626'],
                    ['name' => 'Haier',        'sub_tag' => 'ENERGY', 'icon_type' => 'pill',   'accent_color' => '#005aaa'],
                    ['name' => 'HiTHIUM',      'sub_tag' => '',       'icon_type' => 'bolt',   'accent_color' => '#059669'],
                    ['name' => 'VESTWOODS',    'sub_tag' => '',       'icon_type' => 'dot',    'accent_color' => '#10b981'],
                    ['name' => 'SREDA',        'sub_tag' => '',       'icon_type' => 'pin',    'accent_color' => '#059669'],
                    ['name' => 'BREB',         'sub_tag' => '',       'icon_type' => 'shield', 'accent_color' => '#d97706'],
                ],
            ],
            'products_section' => [
                'enabled'          => true,
                'eyebrow'          => 'Products',
                'title'            => 'Solar Hardware',
                'source_mode'      => 'both', // 'custom', 'inventory', 'both'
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
                        'image'            => 'https://images.unsplash.com/photo-1508514177221-188b1cf16e9d?auto=format&fit=crop&w=900&q=80',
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
                        'summary'          => 'High-efficiency Tier-1 solar PV panel tailored for commercial rooftops, garment factories, and industrial energy generation across Bangladesh.',
                        'image'            => 'https://images.unsplash.com/photo-1559302504-64aae6ca6b6d?auto=format&fit=crop&w=900&q=80',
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
                        'partnership_tier' => 'Authorized Partner',
                        'category'         => 'Inverters',
                        'power_rating'     => '15kW • 20kW • 25kW',
                        'summary'          => 'Industrial-grade three-phase string inverter delivering up to 98.8% peak conversion efficiency, IP66 weatherproof enclosure, AFCI arc protection, and intelligent cloud telemetry.',
                        'image'            => 'https://images.unsplash.com/photo-1620714223084-8fcacc6dfd8d?auto=format&fit=crop&w=900&q=80',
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
                        'partnership_tier' => 'Authorized Partner',
                        'category'         => 'Inverters',
                        'power_rating'     => 'Smart Commercial & Farm',
                        'summary'          => 'Adaptive smart inverter engineered for commercial roofs, cold storage, and agricultural solar pumping with automated grid-voltage synchronization.',
                        'image'            => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=900&q=80',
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
                        'partnership_tier' => 'Authorized Partner',
                        'category'         => 'Lithium BESS',
                        'power_rating'     => '5.12 / 10.24 / 16.07 kWh',
                        'summary'          => 'Modular LiFePO4 battery energy storage built for 6,000+ deep cycles, supporting up to 15 parallel units for continuous backup and peak-shaving power.',
                        'image'            => 'https://images.unsplash.com/photo-1613665813446-82a78c468a1d?auto=format&fit=crop&w=900&q=80',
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
                        'partnership_tier' => 'BESS Partner',
                        'category'         => 'Lithium BESS',
                        'power_rating'     => 'Commercial & Utility Scale',
                        'summary'          => 'Containerized utility-grade LFP energy storage engineered for factory peak shaving, diesel generator offset, and 5-stage Smart EMS dispatch.',
                        'image'            => 'https://images.unsplash.com/photo-1592833159155-c62df1b65634?auto=format&fit=crop&w=900&q=80',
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
                        'partnership_tier' => 'Turnkey EPC',
                        'category'         => 'Balance of System',
                        'power_rating'     => 'Industrial BOS Package',
                        'summary'          => 'Complete Balance of System package including TÜV-certified solar DC/AC cabling, solar pumping VFD motor drives, hybrid controllers, and IoT SCADA telemetry.',
                        'image'            => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=900&q=80',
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
                        'image'       => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1600&q=80',
                        'alignment'   => 'left',
                    ],
                    [
                        'badge'       => 'Haier Energy & HiTHIUM',
                        'badge_theme' => 'emerald',
                        'title'       => 'C&I Energy Storage',
                        'cta_label'   => 'View BESS Models',
                        'cta_anchor'  => '#products',
                        'image'       => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1600&q=80',
                        'alignment'   => 'right',
                    ],
                ],
                'pillars_banner' => [
                    'eyebrow' => 'Integrated Platform',
                    'title'   => 'Six Industrial Pillars',
                    'image'   => 'https://images.unsplash.com/photo-1466611653911-95081537e5b7?auto=format&fit=crop&w=1600&q=80',
                ],
                'pillars' => [
                    ['number' => '01', 'title' => 'Energy & Oil & Gas',                  'subtitle' => 'Crude, refined petroleum & LNG/LPG',      'anchor' => '#contact'],
                    ['number' => '02', 'title' => 'Renewable Energy & BESS',             'subtitle' => 'Utility solar, C&I rooftops & BESS',      'anchor' => '#contact'],
                    ['number' => '03', 'title' => 'Infrastructure & Industry',           'subtitle' => 'Industrial zones & logistics hubs',       'anchor' => '#contact'],
                    ['number' => '04', 'title' => 'Solar EPC Solutions',                 'subtitle' => 'Turnkey engineering, grid tie & O&M',     'anchor' => '#contact'],
                    ['number' => '05', 'title' => 'International Trade & Procurement',   'subtitle' => 'Global OEM sourcing & freight',           'anchor' => '#contact'],
                    ['number' => '06', 'title' => 'Strategic Partnerships & Investment', 'subtitle' => 'Joint ventures & strategic alliances',    'anchor' => '#contact'],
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
                        'photo'        => '',
                        'email'        => 'ruhul.amin@triedge-ventures.com',
                        'linkedin_url' => '',
                        'education'    => 'Executive Leadership & Strategic Governance',
                        'bio'          => 'Provides overarching strategic governance, institutional relationships, and long-term industrial vision across energy, infrastructure, and global trade initiatives.',
                        'highlights'   => [
                            'Guides board-level strategy & corporate governance',
                            'Leads sovereign, regulatory & institutional alliances',
                            'Champions sustainable industrial energy transition',
                        ],
                    ],
                    [
                        'id'           => 2,
                        'name'         => 'Provas Chandra Das',
                        'role'         => 'Managing Director',
                        'photo'        => '',
                        'email'        => 'provas.das@triedge-ventures.com',
                        'linkedin_url' => 'https://www.linkedin.com',
                        'education'    => 'Industrial Engineering & Energy Systems Management',
                        'bio'          => 'Directs operations, global OEM partnerships with LONGi, Haier Energy, and HiTHIUM, and turnkey C&I Solar EPC & BESS project execution nationwide.',
                        'highlights'   => [
                            'Spearheads C&I Solar EPC & BESS project delivery',
                            'Directs global OEM procurement & technical partnerships',
                            'Oversees engineering standards, SREDA & BREB compliance',
                        ],
                    ],
                    [
                        'id'           => 3,
                        'name'         => 'Vojon Kumar Saha',
                        'role'         => 'Director',
                        'photo'        => '',
                        'email'        => 'saha@triedge-ventures.com',
                        'linkedin_url' => '',
                        'education'    => 'Commercial Operations & Financial Structuring',
                        'bio'          => 'Oversees commercial structuring, supply-chain logistics, international procurement, and financial execution for large-scale industrial and energy deployments.',
                        'highlights'   => [
                            'Manages commercial execution & industrial financing',
                            'Leads international trade & OEM logistics operations',
                            'Builds long-term enterprise & manufacturing partnerships',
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
                'map_embed_url'       => 'https://www.google.com/maps?q=Sector+3+Uttara+Dhaka+1230+Bangladesh&output=embed',
                'map_directions_url'  => 'https://www.google.com/maps/search/?api=1&query=House+5+Road+20+Sector+3+Uttara+Dhaka+1230',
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
                    'facebook' => 'https://facebook.com',
                    'linkedin' => 'https://linkedin.com',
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
     */
    public static function getActive($tenantId = null): self
    {
        self::ensureTableExists();

        $query = self::query();
        if ($tenantId) {
            $record = (clone $query)->where('tenant_id', $tenantId)->first();
            if ($record) {
                return $record;
            }
        }

        $record = self::whereNull('tenant_id')->first() ?: self::first();
        if (!$record) {
            $defaults = self::getDefaults();
            $record = self::create(array_merge(['tenant_id' => $tenantId ?: null], $defaults));
        }

        return $record;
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
