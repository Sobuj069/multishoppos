<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ContentPage extends Model
{
    use BelongsToTenant;

    public static $allowSharedTenantNull = true;
    protected $table = 'content_pages';

    protected $fillable = [
        'tenant_id',
        'page_key',
        'title',
        'slug',
        'badge',
        'subtitle',
        'banner_image',
        'content',
        'settings_json',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_active',
    ];

    protected $casts = [
        'settings_json' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Ensure table exists automatically on query (self-healing)
     */
    public static function ensureTableExists(): void
    {
        try {
            if (!Schema::hasTable('content_pages')) {
                Schema::create('content_pages', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('tenant_id')->nullable()->index();
                    $table->string('page_key', 64)->index();
                    $table->string('title');
                    $table->string('slug')->nullable();
                    $table->string('badge')->nullable();
                    $table->text('subtitle')->nullable();
                    $table->string('banner_image')->nullable();
                    $table->longText('content')->nullable();
                    $table->json('settings_json')->nullable();
                    $table->string('meta_title')->nullable();
                    $table->text('meta_description')->nullable();
                    $table->text('meta_keywords')->nullable();
                    $table->boolean('is_active')->default(true);
                    $table->timestamps();

                    $table->index(['tenant_id', 'page_key']);
                });
            }

            // AUTO-UPGRADE OLD SAAS TEXTS TO E-COMMERCE STORE TEXTS
            $hasOldSaaSData = \Illuminate\Support\Facades\DB::table('content_pages')
                ->where(function($q) {
                    $q->where('subtitle', 'LIKE', '%ক্লাউড পিওএস%')
                      ->orWhere('subtitle', 'LIKE', '%হার্ডওয়্যার সলিউশন%')
                      ->orWhere('title', 'Home / Landing Page')
                      ->orWhere('title', 'LIKE', '%SM Cloud%');
                })
                ->exists();

            if ($hasOldSaaSData) {
                $defaults = static::getDefaultDefinitions();
                foreach ($defaults as $key => $def) {
                    \Illuminate\Support\Facades\DB::table('content_pages')
                        ->where('page_key', $key)
                        ->where(function($q) {
                            $q->where('subtitle', 'LIKE', '%ক্লাউড পিওএস%')
                              ->orWhere('subtitle', 'LIKE', '%হার্ডওয়্যার%')
                              ->orWhere('title', 'LIKE', '%SM Cloud%')
                              ->orWhere('title', 'Home / Landing Page');
                        })
                        ->update([
                            'title' => $def['title'],
                            'badge' => $def['badge'],
                            'subtitle' => $def['subtitle'],
                            'content' => $def['content'],
                            'settings_json' => json_encode($def['settings_json']),
                            'meta_title' => $def['meta_title'],
                            'meta_description' => $def['meta_description'],
                            'updated_at' => now(),
                        ]);
                }
            }
        } catch (\Throwable $e) {}
    }

    /**
     * Get setting value from settings_json with default fallback
     */
    public function getSetting(string $key, $default = null)
    {
        $settings = $this->settings_json ?? [];
        return $settings[$key] ?? $default;
    }

    /**
     * Get or create a page for the given key and tenant
     */
    public static function getPage(string $pageKey, $tenantId = null): ?self
    {
        static::ensureTableExists();

        $query = static::where('page_key', $pageKey);
        if ($tenantId !== null) {
            $query->where('tenant_id', $tenantId);
        } else {
            $query->whereNull('tenant_id');
        }

        $page = $query->first();

        // If not found for tenant, fallback to default platform page
        if (!$page && $tenantId !== null) {
            $page = static::where('page_key', $pageKey)->whereNull('tenant_id')->first();
        }

        if (!$page) {
            $default = static::getDefaultDefinitions()[$pageKey] ?? null;
            if ($default) {
                try {
                    $page = static::create(array_merge($default, [
                        'tenant_id' => $tenantId,
                        'page_key' => $pageKey,
                    ]));
                } catch (\Throwable $e) {
                    $page = new static(array_merge($default, [
                        'tenant_id' => $tenantId,
                        'page_key' => $pageKey,
                    ]));
                }
            }
        } else {
            // Auto-heal legacy SaaS text if present on this model instance
            if (str_contains($page->subtitle ?? '', 'ক্লাউড পিওএস') || str_contains($page->subtitle ?? '', 'হার্ডওয়্যার সলিউশন') || $page->title === 'Home / Landing Page') {
                $default = static::getDefaultDefinitions()[$pageKey] ?? null;
                if ($default) {
                    $page->title = $default['title'];
                    $page->badge = $default['badge'];
                    $page->subtitle = $default['subtitle'];
                    $page->content = $default['content'];
                    $page->settings_json = $default['settings_json'];
                    $page->meta_title = $default['meta_title'];
                    $page->meta_description = $default['meta_description'];
                    try { $page->save(); } catch (\Throwable $e) {}
                }
            }
        }

        return $page;
    }

    /**
     * Standard default definitions for all 12 dynamic storefront pages
     */
    public static function getDefaultDefinitions(): array
    {
        return [
            'landing' => [
                'title' => 'অনলাইন স্টোর হোমপেজ',
                'slug' => '/',
                'badge' => 'Storefront Home',
                'subtitle' => 'আমাদের অনলাইন স্টোরে আপনাকে স্বাগতম! আসল পণ্য কিনুন ঘরে বসে ক্যাশ অন ডেলিভারিতে।',
                'content' => '১০০% অরিজিনাল পণ্য, দ্রুততম হোম ডেলিভারি এবং সহজ রিটার্ন সুবিধা।',
                'settings_json' => [
                    'hero_title' => 'সেরা দামে পছন্দের পণ্য অর্ডার করুন ঘরে বসেই',
                    'hero_subtitle' => 'সারা বাংলাদেশে দ্রুত ক্যাশ অন ডেলিভারি সুবিধা। পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন।',
                    'hero_cta_text' => 'পণ্যসমূহ দেখুন ও অর্ডার করুন',
                    'hero_cta_url' => '#products-section',
                    'secondary_cta_text' => 'ক্যাটাগরি ব্রাউজ করুন',
                    'secondary_cta_url' => '/categories',
                    'show_featured_products' => true,
                    'show_categories' => true,
                    'show_trust_badges' => true,
                    'show_hot_deals' => true,
                ],
                'meta_title' => 'অনলাইন শপ — ক্যাশ অন ডেলিভারিতে শপিং করুন',
                'meta_description' => '১০০% জেনুইন পণ্য সেরা মূল্যে হোম ডেলিভারিতে কিনতে এখনই আমাদের স্টোর ব্রাউজ করুন।',
                'is_active' => true,
            ],
            'category' => [
                'title' => 'প্রোডাক্ট ক্যাটাগরি ও কালেকশন',
                'slug' => '/categories',
                'badge' => 'Catalog',
                'subtitle' => 'ক্যাটাগরি অনুযায়ী আমাদের সকল পণ্য ও কালেকশন এক্সপ্লোর করুন।',
                'content' => 'আপনার প্রয়োজনীয় পণ্য দ্রুত খুঁজে পেতে নির্দিষ্ট ক্যাটাগরি ব্রাউজ করুন।',
                'settings_json' => [
                    'banner_headline' => 'প্রোডাক্ট ক্যাটাগরি ও কালেকশন',
                    'banner_tagline' => 'সেরা মানের পণ্য ক্যাটাগরি অনুযায়ী সহজে নির্বাচন করুন',
                    'layout_style' => 'grid_modern',
                    'items_per_page' => 12,
                    'show_product_count' => true,
                    'show_subcategories_inline' => true,
                ],
                'meta_title' => 'সকল ক্যাটাগরি ও কালেকশন — অনলাইন স্টোর',
                'meta_description' => 'ক্যাটাগরি অনুযায়ী আমাদের অনলাইন স্টোরের সকল পণ্য ব্রাউজ করুন।',
                'is_active' => true,
            ],
            'subcategory' => [
                'title' => 'সাব-ক্যাটাগরি ও প্রোডাক্ট ফিল্টার পেজ',
                'slug' => '/category/{slug}',
                'badge' => 'Subcategory',
                'subtitle' => 'নির্দিষ্ট সাব-ক্যাটাগরি ফিল্টার করে পছন্দমতো পণ্য অর্ডার করুন।',
                'content' => 'নির্দিষ্ট ক্যাটাগরি ও ব্র্যান্ডের পণ্য ফিল্টার করে সহজে অর্ডার করুন।',
                'settings_json' => [
                    'show_price_filter' => true,
                    'show_brand_filter' => true,
                    'show_stock_badge' => true,
                    'enable_quick_order' => true,
                ],
                'meta_title' => 'সাব-ক্যাটাগরি ও প্রোডাক্ট তালিকা',
                'meta_description' => 'ফিল্টার করে দ্রুত আপনার পছন্দের পণ্য খুঁজুন ও অর্ডার করুন।',
                'is_active' => true,
            ],
            'product_detail' => [
                'title' => 'প্রোডাক্ট বিস্তারিত ও ১-ক্লিক অর্ডার পেজ',
                'slug' => '/product/{id}',
                'badge' => 'Product Details',
                'subtitle' => 'পণ্যের বিস্তারিত বিবরণ, ছবি, ওয়ারেন্টি ও ১-ক্লিক ক্যাশ অন ডেলিভারি ফর্ম।',
                'content' => '১০০% আসল পণ্য, দ্রুত ডেলিভারি ও সহজ রিটার্ন পলিসি সুবিধা।',
                'settings_json' => [
                    'show_cod_form' => true,
                    'show_warranty_badge' => true,
                    'warranty_text' => '১০০% অরিজিনাল পণ্য ও অফিসিয়াল গ্যারান্টি',
                    'delivery_note' => 'সারা বাংলাদেশে ২-৩ দিনের মধ্যে হোম ডেলিভারি',
                    'show_whatsapp_order' => true,
                    'whatsapp_number' => '01721551970',
                    'whatsapp_message' => 'আমি এই পণ্যটি অর্ডার করতে আগ্রহী:',
                    'show_related_products' => true,
                ],
                'meta_title' => 'প্রোডাক্ট বিস্তারিত ও ক্যাশ অন ডেলিভারি অর্ডার',
                'meta_description' => 'অরিজিনাল পণ্য কিনুন সেরা মূল্যে ক্যাশ অন ডেলিভারি সুবিধা সহ।',
                'is_active' => true,
            ],
            'cart' => [
                'title' => 'শপিং কার্ট পেজ',
                'slug' => '/cart',
                'badge' => 'Cart',
                'subtitle' => 'নির্বাচিত পণ্যসমূহ রিভিউ করুন, পরিমাণ পরিবর্তন করুন এবং চেকআউটে এগিয়ে যান।',
                'content' => 'আপনার শপিং ব্যাগের পণ্যসমূহ চেক করে দ্রুত চেকআউট সম্পন্ন করুন।',
                'settings_json' => [
                    'free_delivery_threshold' => 5000,
                    'free_delivery_text' => '৳ ৫০০০ বা তার বেশি অর্ডারে সারা বাংলাদেশে ফ্রি ডেলিভারি!',
                    'empty_cart_title' => 'আপনার শপিং কার্ট খালি রয়েছে',
                    'empty_cart_subtitle' => 'পছন্দের পণ্য যোগ করতে আমাদের প্রোডাক্ট গ্যালারি ব্রাউজ করুন।',
                    'empty_cart_button_text' => 'পণ্যসমূহ দেখুন',
                    'empty_cart_button_url' => '/categories',
                    'show_coupon_box' => true,
                    'allow_order_notes' => true,
                ],
                'meta_title' => 'শপিং কার্ট — অনলাইন শপ',
                'meta_description' => 'আপনার কার্টের পণ্যসমূহ দেখে চেকআউট করুন।',
                'is_active' => true,
            ],
            'checkout' => [
                'title' => 'ক্যাশ অন ডেলিভারি চেকআউট পেজ',
                'slug' => '/checkout',
                'badge' => 'Checkout',
                'subtitle' => 'ডেলিভারি ঠিকানা ও যোগাযোগের তথ্য দিয়ে ক্যাশ অন ডেলিভারিতে দ্রুত অর্ডার করুন।',
                'content' => 'সহজ ও সুরক্ষিত চেকআউট। কোনো অগ্রিম পেমেন্ট ছাড়াই পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন।',
                'settings_json' => [
                    'checkout_title' => 'ক্যাশ অন ডেলিভারি চেকআউট',
                    'checkout_subtitle' => 'অর্ডার কনফার্ম করতে নিচের তথ্যগুলো সঠিকভাবে পূরণ করুন',
                    'enable_cash_on_delivery' => true,
                    'enable_bkash_nagad' => true,
                    'inside_dhaka_delivery_fee' => 60,
                    'outside_dhaka_delivery_fee' => 120,
                    'trust_badge_1' => '১০০% অরিজিনাল পণ্য',
                    'trust_badge_2' => 'ক্যাশ অন ডেলিভারি সুবিধা',
                    'trust_badge_3' => '৭ দিনের সহজ রিটার্ন',
                    'order_button_text' => 'অর্ডার নিশ্চিত করুন (Confirm Order)',
                ],
                'meta_title' => 'নিরাপদ চেকআউট — ক্যাশ অন ডেলিভারি',
                'meta_description' => 'ক্যাশ অন ডেলিভারিতে নিরাপদ চেকআউট সম্পন্ন করুন।',
                'is_active' => true,
            ],
            'order_confirmation' => [
                'title' => 'অর্ডার কনফার্মেশন ও ট্র্যাকিং পেজ',
                'slug' => '/order-confirmation',
                'badge' => 'Order Success',
                'subtitle' => 'অর্ডার সফলভাবে গ্রহণ করা হয়েছে। অর্ডার নম্বর এবং ডেলিভারি ট্র্যাকিং স্ট্যাটাস।',
                'content' => 'ধন্যবাদ! আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। আমাদের প্রতিনিধি দ্রুত আপনার সাথে যোগাযোগ করবে।',
                'settings_json' => [
                    'thank_you_title' => 'অভিনন্দন! আপনার অর্ডারটি সফল হয়েছে 🎉',
                    'thank_you_subtitle' => 'আমাদের কাস্টমার কেয়ার প্রতিনিধি শীঘ্রই আপনার নাম্বারে কল করে অর্ডার কনফার্ম করবেন।',
                    'support_phone' => '01721551970',
                    'support_whatsapp' => '01721551970',
                    'show_tracking_box' => true,
                    'continue_shopping_url' => '/',
                    'continue_shopping_text' => 'হোমপেজে ফিরে যান',
                ],
                'meta_title' => 'অর্ডার কনফার্মেশন — অনলাইন স্টোর',
                'meta_description' => 'আপনার অর্ডার নিশ্চিত হয়েছে। ডেলিভারি ট্র্যাকিং ও বিস্তারিত দেখুন।',
                'is_active' => true,
            ],
            'contact' => [
                'title' => 'যোগাযোগ ও সাপোর্ট পেজ',
                'slug' => '/contact',
                'badge' => 'Contact',
                'subtitle' => 'আমাদের সাথে সরাসরি কথা বলতে কল করুন, মেসেজ পাঠান অথবা অফিসে আসুন।',
                'content' => 'যেকোনো জিজ্ঞাসা বা সাপোর্টের জন্য আমাদের ডেডিকেটেড টিম সবসময় আপনার পাশে আছে।',
                'settings_json' => [
                    'contact_headline' => 'আমাদের সাথে যোগাযোগ করুন',
                    'contact_tagline' => '২৪/৭ কাস্টমার সাপোর্ট ও যেকোনো অর্ডারের দ্রুত সহায়তা',
                    'phone_1' => '01721551970',
                    'phone_2' => '',
                    'email' => 'info@example.com',
                    'address' => 'ঢাকা, বাংলাদেশ',
                    'working_hours' => 'প্রতিদিন সকাল ৯টা - রাত ১০টা',
                    'whatsapp_support' => '01721551970',
                    'google_maps_embed' => '',
                    'enable_contact_form' => true,
                ],
                'meta_title' => 'যোগাযোগ — কাস্টমার কেয়ার হেল্পলাইন',
                'meta_description' => 'পণ্য ক্রয় ও অর্ডারের যেকোনো সহায়তায় আমাদের সাথে যোগাযোগ করুন।',
                'is_active' => true,
            ],
            'privacy_policy' => [
                'title' => 'গোপনীয়তা নীতি (Privacy Policy)',
                'slug' => '/privacy-policy',
                'badge' => 'Legal',
                'subtitle' => 'আমাদের ওয়েবসাইট ব্যবহারে গ্রাহকদের তথ্যের সর্বোচ্চ নিরাপত্তা ও গোপনীয়তা নীতি।',
                'content' => "## গোপনীয়তা নীতি (Privacy Policy)\n\nআমরা আপনার তথ্যের সুরক্ষাকে সর্বোচ্চ প্রাধান্য দিই। আমাদের ওয়েবসাইট থেকে কেনাকাটা করার সময় আপনার সংগৃহীত তথ্যের গোপনীয়তা কীভাবে রক্ষা করা হয় তা নিচে বিস্তারিত দেওয়া হলো।\n\n### ১. সংগৃহীত তথ্যসমূহ:\n- গ্রাহকের নাম, মোবাইল নম্বর এবং সম্পূর্ণ ডেলিভারি ঠিকানা।\n- পণ্য ক্রয়ের ইতিহাস এবং অর্ডার সংক্রান্ত তথ্য।\n\n### ২. তথ্যের ব্যবহার:\n- অর্ডার প্রসেসিং ও ঠিকানায় পার্সেল দ্রুত পৌঁছে দেওয়ার জন্য।\n- অর্ডার আপডেট ও বিক্রয়োত্তর সেবা প্রদানের উদ্দেশ্যে।\n\n### ৩. তথ্য সুরক্ষা:\nআমরা কোনো অবস্থাতেই গ্রাহকদের ব্যক্তিগত তথ্য কোনো তৃতীয় পক্ষের কাছে বিক্রয় বা হস্তান্তর করি না।",
                'settings_json' => [
                    'last_updated' => 'October 2026',
                    'contact_email_for_privacy' => 'support@example.com',
                ],
                'meta_title' => 'গোপনীয়তা নীতি — Privacy Policy',
                'meta_description' => 'আমাদের অনলাইন স্টোরের অফিসিয়াল গোপনীয়তা নীতি।',
                'is_active' => true,
            ],
            'terms' => [
                'title' => 'শর্তাবলি ও রিটার্ন পলিসি',
                'slug' => '/terms-conditions',
                'badge' => 'Legal',
                'subtitle' => 'পণ্য ক্রয়, ব্যবহার, ডেলিভারি, রিফান্ড ও রিপ্লেসমেন্ট সংক্রান্ত সহজ শর্তাবলি।',
                'content' => "## ব্যবহারের সাধারণ শর্তাবলি ও রিটার্ন পলিসি\n\nআমাদের প্ল্যাটফর্ম থেকে পণ্য অর্ডার করার মাধ্যমে আপনি নিম্নলিখিত শর্তাবলিতে সম্মত হচ্ছেন:\n\n### ১. অর্ডার ও ডেলিভারি পলিসি:\n- ঢাকা সিটির ভেতরে সাধারণত ২৪ থেকে ৪৮ ঘণ্টার মধ্যে ডেলিভারি সম্পন্ন হয়।\n- ঢাকার বাইরে সারা দেশে কুরিয়ার সার্ভিসের মাধ্যমে ২ থেকে ৩ কার্যদিবসের মধ্যে ডেলিভারি দেওয়া হয়।\n\n### ২. পণ্য চেক ও পেমেন্ট:\n- ক্যাশ অন ডেলিভারিতে পার্সেল চেক করে মূল্য পরিশোধ করার সুবিধা রয়েছে।\n\n### ৩. রিফান্ড ও রিটার্ন:\n- পণ্য ত্রুটিযুক্ত প্রমাণিত হলে ৭ দিনের মধ্যে সহজ রিটার্ন ও পরিবর্তন সুবিধা প্রদান করা হবে।",
                'settings_json' => [
                    'return_days' => 7,
                    'warranty_support_phone' => '01721551970',
                ],
                'meta_title' => 'শর্তাবলি ও রিটার্ন পলিসি — Terms & Conditions',
                'meta_description' => 'অর্ডার, ডেলিভারি, ও রিটার্ন সংক্রান্ত অফিসিয়াল শর্তাবলি।',
                'is_active' => true,
            ],
            'sitemap' => [
                'title' => 'স্টোর সাইটম্যাপ (Sitemap)',
                'slug' => '/sitemap',
                'badge' => 'SEO',
                'subtitle' => 'ওয়েবসাইটের সকল পেজ, ক্যাটাগরি ও পণ্যের ভিজুয়াল সাইটম্যাপ।',
                'content' => 'সার্চ ইঞ্জিন ও গ্রাহকদের সহজে পেজ খুঁজে পাওয়ার জন্য সম্পূর্ণ সাইটম্যাপ।',
                'settings_json' => [
                    'google_site_verification' => '',
                    'google_analytics_id' => '',
                    'facebook_pixel_id' => '',
                    'custom_header_scripts' => '',
                    'enable_xml_sitemap' => true,
                ],
                'meta_title' => 'সাইটম্যাপ — Sitemap',
                'meta_description' => 'ওয়েবসাইটের সকল পেজ, লিংক ও ক্যাটাগরির সাইটম্যাপ।',
                'is_active' => true,
            ],
            'about' => [
                'title' => 'আমাদের সম্পর্কে (About Us)',
                'slug' => '/about-us',
                'badge' => 'Company',
                'subtitle' => 'আমাদের পরিচিতি, বিশ্বস্ততা ও গ্রাহকদের সেরা শপিং অভিজ্ঞতা দেওয়ার অঙ্গীকার।',
                'content' => "## আমাদের সম্পর্কে (About Us)\n\nআমাদের অনলাইন স্টোরে আপনাকে আন্তরিক স্বাগতম। আমরা সেরা মানের আসল পণ্য সুলভ মূল্যে গ্রাহকের দোড়গোড়ায় পৌঁছে দিতে প্রতিশ্রুতিবদ্ধ।\n\n### আমাদের লক্ষ্য:\nসরাসরি আসল পণ্য ঝামেলামুক্ত ক্যাশ অন ডেলিভারি সেবার মাধ্যমে গ্রাহকদের হাতে পৌঁছে দেওয়া।",
                'settings_json' => [
                    'established_year' => '2024',
                    'happy_clients' => '5,000+',
                    'cities_covered' => '64 Districts',
                ],
                'meta_title' => 'আমাদের সম্পর্কে — About Us',
                'meta_description' => 'আমাদের অনলাইন স্টোরের পরিচিতি ও মিশন।',
                'is_active' => true,
            ],
        ];
    }
}
