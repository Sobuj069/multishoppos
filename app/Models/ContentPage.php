<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ContentPage extends Model
{
    use HasFactory;

    protected $table = 'content_pages';
    protected $guarded = ['id'];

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
        }

        return $page;
    }

    /**
     * Standard default definitions for all 12 dynamic pages
     */
    public static function getDefaultDefinitions(): array
    {
        return [
            'landing' => [
                'title' => 'Home / Landing Page',
                'slug' => '/',
                'badge' => 'Home',
                'subtitle' => 'আধুনিক ও প্রিমিয়াম ক্লাউড পিওএস ও হার্ডওয়্যার সলিউশন প্ল্যাটফর্ম।',
                'content' => 'ব্যবসা পরিচালনার আধুনিক সফটওয়্যার, পিওএস মেশিন, বারকোড স্ক্যানার ও রসিদ প্রিন্টার।',
                'settings_json' => [
                    'hero_title' => 'স্মার্ট বিজনেসের জন্য ক্লাউড পিওএস ও পূর্ণাঙ্গ রিটেইল সলিউশন',
                    'hero_subtitle' => 'আপনার দোকানের বিক্রি, স্টক, হিসাব ও অনলাইন ডেলিভারি নিয়ন্ত্রণ করুন মোবাইল ও কম্পিউটারে এক সাথে।',
                    'hero_cta_text' => '১৪ দিনের ফ্রি ট্রায়াল শুরু করুন',
                    'hero_cta_url' => '/register-shop',
                    'secondary_cta_text' => 'লাইভ ডেমো দেখুন',
                    'secondary_cta_url' => '/contact',
                    'show_featured_products' => true,
                    'show_plans' => true,
                    'show_hardware' => true,
                    'show_contact_section' => true,
                ],
                'meta_title' => 'SM Cloud POS - সেরা রিটেইল ও হোলসেল পিওএস সফটওয়্যার',
                'meta_description' => 'বাংলাদেশের যেকোনো দোকানের জন্য ক্লাউড পিওএস, ইনভেন্টরি, বারকোড এবং অ্যাকাউন্টস ম্যানেজমেন্ট সফটওয়্যার।',
                'is_active' => true,
            ],
            'category' => [
                'title' => 'Category Showcase Page',
                'slug' => '/categories',
                'badge' => 'Catalog',
                'subtitle' => 'ক্যাটাগরি অনুযায়ী আমাদের সকল পণ্য, ডিভাইস ও এক্সেসরিজ এক্সপ্লোর করুন।',
                'content' => 'আপনার দোকানের জন্য প্রয়োজনীয় সকল পিওএস হার্ডওয়্যার ও সফটওয়্যার পণ্য সহজে খুঁজে পেতে নির্দিষ্ট ক্যাটাগরি ব্রাউজ করুন।',
                'settings_json' => [
                    'banner_headline' => 'প্রোডাক্ট ক্যাটাগরি ও কালেকশন',
                    'banner_tagline' => 'সেরা মানের পিওএস মেশিন, স্ক্যানার ও প্রিন্টার ক্যাটাগরি অনুযায়ী নির্বাচন করুন',
                    'layout_style' => 'grid_modern',
                    'items_per_page' => 12,
                    'show_product_count' => true,
                    'show_subcategories_inline' => true,
                ],
                'meta_title' => 'সকল ক্যাটাগরি - SM Cloud POS & Hardware',
                'meta_description' => 'পিওএস ডিভাইস ও রিটেইল হার্ডওয়্যারের সকল ক্যাটাগরি ব্রাউজ করুন।',
                'is_active' => true,
            ],
            'subcategory' => [
                'title' => 'Subcategory & Filter Page',
                'slug' => '/categories/{category}/{subcategory}',
                'badge' => 'Subcategory',
                'subtitle' => 'নির্দিষ্ট সাব-ক্যাটাগরি ফিল্টার করে পছন্দমতো পণ্য ও ডিভাইস অর্ডার করুন।',
                'content' => 'নির্দিষ্ট ব্র্যান্ড ও মডেল ফিল্টার করে আপনার ব্যবসার উপযোগী ডিভাইস সিলেক্ট করুন।',
                'settings_json' => [
                    'show_price_filter' => true,
                    'show_brand_filter' => true,
                    'show_stock_badge' => true,
                    'enable_quick_order' => true,
                ],
                'meta_title' => 'সাব-ক্যাটাগরি ফিল্টার - SM Cloud Store',
                'meta_description' => 'ফিল্টার করে দ্রুত আপনার পছন্দের পিওএস পণ্য খুঁজুন।',
                'is_active' => true,
            ],
            'product_detail' => [
                'title' => 'Product Details & Quick Order Page',
                'slug' => '/hardware/{slug}',
                'badge' => 'Product Page',
                'subtitle' => 'প্রোডাক্টের স্পেসিফিকেশন, ইমেজ গ্যালারি, ওয়ারেন্টি ও ১-ক্লিক ক্যাশ অন ডেলিভারি ফর্ম।',
                'content' => '১০০% অরিজিনাল পণ্য, ফ্রি ডেলিভারি ও অফিসিয়াল ওয়ারেন্টি সুবিধা।',
                'settings_json' => [
                    'show_cod_form' => true,
                    'show_warranty_badge' => true,
                    'warranty_text' => '১ বছরের অফিসিয়াল রিপ্লেসমেন্ট ওয়ারেন্টি',
                    'delivery_note' => 'সারা বাংলাদেশে ২-৩ দিনের মধ্যে হোম ডেলিভারি',
                    'show_whatsapp_order' => true,
                    'whatsapp_number' => '01721551970',
                    'whatsapp_message' => 'আমি এই পণ্যটি অর্ডার করতে আগ্রহী:',
                    'show_related_products' => true,
                ],
                'meta_title' => 'প্রোডাক্ট বিস্তারিত ও অর্ডার - SM Cloud POS',
                'meta_description' => 'অরিজিনাল পিওএস হার্ডওয়্যার ডিভাইস কিনুন সেরা মূল্যে ওয়ারেন্টি সহ।',
                'is_active' => true,
            ],
            'cart' => [
                'title' => 'Shopping Cart Page',
                'slug' => '/cart',
                'badge' => 'Cart',
                'subtitle' => 'নির্বাচিত পণ্যসমূহ রিভিউ করুন, পরিমাণ পরিবর্তন করুন এবং কুপন ডিসকাউন্ট উপভোগ করুন।',
                'content' => 'আপনার শপিং ব্যাগের পণ্যসমূহ চেক করে দ্রুত চেকআউট সম্পন্ন করুন।',
                'settings_json' => [
                    'free_delivery_threshold' => 5000,
                    'free_delivery_text' => '৳ ৫০০০ বা তার বেশি অর্ডারে সারা বাংলাদেশে ফ্রি ডেলিভারি!',
                    'empty_cart_title' => 'আপনার শপিং কার্ট খালি রয়েছে',
                    'empty_cart_subtitle' => 'পছন্দের পণ্য যোগ করতে আমাদের প্রোডাক্ট গ্যালারি ব্রাউজ করুন।',
                    'empty_cart_button_text' => 'প্রোডাক্ট দেখুন',
                    'empty_cart_button_url' => '/hardware',
                    'show_coupon_box' => true,
                    'allow_order_notes' => true,
                ],
                'meta_title' => 'শপিং কার্ট - SM Cloud Store',
                'meta_description' => 'আপনার কার্টের পণ্যসমূহ দেখে চেকআউট করুন।',
                'is_active' => true,
            ],
            'checkout' => [
                'title' => 'Checkout Page',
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
                'meta_title' => 'নিরাপদ চেকআউট - SM Cloud Store',
                'meta_description' => 'ক্যাশ অন ডেলিভারিতে নিরাপদ চেকআউট সম্পন্ন করুন।',
                'is_active' => true,
            ],
            'order_confirmation' => [
                'title' => 'Order Confirmation & Tracking Page',
                'slug' => '/order-confirmation',
                'badge' => 'Success',
                'subtitle' => 'অর্ডার সফলভাবে গ্রহণ করা হয়েছে। অর্ডার নম্বর এবং ডেলিভারি ট্র্যাকিং স্ট্যাটাস।',
                'content' => 'ধন্যবাদ! আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। আমাদের প্রতিনিধি দ্রুত আপনার সাথে যোগাযোগ করবে।',
                'settings_json' => [
                    'thank_you_title' => 'অভিনন্দন! আপনার অর্ডারটি সফল হয়েছে 🎉',
                    'thank_you_subtitle' => 'আমাদের কাস্টমার কেয়ার প্রতিনিধি শীঘ্রই আপনার নাম্বারে কল করে অর্ডার কনফার্ম করবেন।',
                    'support_phone' => '01721551970, 01575424059',
                    'support_whatsapp' => '01721551970',
                    'show_tracking_box' => true,
                    'continue_shopping_url' => '/',
                    'continue_shopping_text' => 'হোমপেজে ফিরে যান',
                ],
                'meta_title' => 'অর্ডার কনফার্মেশন - SM Cloud Store',
                'meta_description' => 'আপনার অর্ডার নিশ্চিত হয়েছে। ডেলিভারি ট্র্যাকিং ও বিস্তারিত দেখুন।',
                'is_active' => true,
            ],
            'contact' => [
                'title' => 'Contact Us Page',
                'slug' => '/contact',
                'badge' => 'Contact',
                'subtitle' => 'আমাদের সাথে সরাসরি কথা বলতে কল করুন, মেসেজ পাঠান অথবা অফিসে আসুন।',
                'content' => 'যেকোনো জিজ্ঞাসা, ডেমো বা টেকনিক্যাল সাপোর্টের জন্য আমাদের ডেডিকেটেড টিম সবসময় আপনার পাশে আছে।',
                'settings_json' => [
                    'contact_headline' => 'আমাদের সাথে যোগাযোগ করুন',
                    'contact_tagline' => '২৪/৭ কাস্টমার সাপোর্ট ও ফ্রি সফটওয়্যার ডেমো সহায়তা',
                    'phone_1' => '01721551970',
                    'phone_2' => '01575424059',
                    'email' => 'info@smcloudit.top',
                    'address' => 'ঢাকা, বাংলাদেশ',
                    'working_hours' => 'শনিবার - বৃহস্পতিবার (সকাল ৯টা - রাত ৮টা)',
                    'whatsapp_support' => '01721551970',
                    'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d233668.38703692693!2d90.27298687796592!3d23.78057325804595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b087026b81%3A0x8fa563bbdd5904c2!2sDhaka!5e0!3m2!1sen!2sbd!4v1716382900000!5m2!1sen!2sbd',
                    'enable_contact_form' => true,
                ],
                'meta_title' => 'যোগাযোগ - SM Cloud POS',
                'meta_description' => 'সফটওয়্যার ডেমো ও পণ্য ক্রয়ের জন্য যোগাযোগ করুন। ফোন: 01721551970',
                'is_active' => true,
            ],
            'privacy_policy' => [
                'title' => 'Privacy Policy Page',
                'slug' => '/privacy-policy',
                'badge' => 'Legal',
                'subtitle' => 'আমাদের ওয়েবসাইট ও সফটওয়্যার ব্যবহারে আপনার তথ্যের সর্বোচ্চ নিরাপত্তা নীতি।',
                'content' => "## গোপনীয়তা নীতি (Privacy Policy)\n\nআমরা আপনার তথ্যের সুরক্ষাকে সর্বোচ্চ প্রাধান্য দিই। আমাদের ওয়েবসাইট এবং ক্লাউড পিওএস সফটওয়্যার ব্যবহারের সময় আপনার সংগৃহীত তথ্যের গোপনীয়তা কীভাবে রক্ষা করা হয় তা নিচে বিস্তারিত দেওয়া হলো।\n\n### ১. সংগৃহীত তথ্যসমূহ:\n- গ্রাহকের নাম, মোবাইল নম্বর এবং ডেলিভারি ঠিকানা।\n- পণ্য ক্রয়ের ইতিহাস এবং ইনভয়েস সংক্রান্ত তথ্য।\n\n### ২. তথ্যের ব্যবহার:\n- অর্ডার প্রসেসিং ও কুরিয়ার ডেলিভারি সফল করার জন্য।\n- বিক্রয়োত্তর সেবা এবং ওয়ারেন্টি সাপোর্ট প্রদানের উদ্দেশ্যে।\n\n### ৩. তথ্য সুরক্ষা:\nআমরা কোনো অবস্থাতেই গ্রাহকদের ব্যক্তিগত তথ্য কোনো তৃতীয় পক্ষের কাছে বিক্রয় বা হস্তান্তর করি না।",
                'settings_json' => [
                    'last_updated' => 'October 2026',
                    'contact_email_for_privacy' => 'privacy@smcloudit.top',
                ],
                'meta_title' => 'গোপনীয়তা নীতি - Privacy Policy | SM Cloud POS',
                'meta_description' => 'আমাদের ক্লাউড পিওএস প্ল্যাটফর্মের অফিসিয়াল গোপনীয়তা নীতি।',
                'is_active' => true,
            ],
            'terms' => [
                'title' => 'Terms & Conditions & Return Policy',
                'slug' => '/terms-conditions',
                'badge' => 'Legal',
                'subtitle' => 'পণ্য ক্রয়, ব্যবহার, ডেলিভারি, রিফান্ড ও রিপ্লেসমেন্ট সংক্রান্ত সাধারণ শর্তাবলি।',
                'content' => "## ব্যবহারের সাধারণ শর্তাবলি ও রিটার্ন পলিসি\n\nআমাদের প্ল্যাটফর্ম থেকে পণ্য বা সার্ভিস অর্ডার করার মাধ্যমে আপনি নিম্নলিখিত শর্তাবলিতে সম্মত হচ্ছেন:\n\n### ১. অর্ডার ও ডেলিভারি পলিসি:\n- ঢাকা সিটির ভিতরে সাধারণত ২৪ থেকে ৪৮ ঘণ্টার মধ্যে ডেলিভারি সম্পন্ন হয়।\n- ঢাকার বাইরে সারা বাংলাদেশে কুরিয়ার সার্ভিসের মাধ্যমে ২ থেকে ৩ কার্যদিবসের মধ্যে ডেলিভারি দেওয়া হয়।\n\n### ২. ওয়ারেন্টি ও রিপ্লেসমেন্ট পলিসি:\n- প্রতিটি হার্ডওয়্যার ডিভাইসে নির্ধারিত ম্যানুফ্যাকচারার ওয়ারেন্টি প্রযোজ্য।\n- ডেলিভারির সময় পণ্য ক্ষতিগ্রস্ত থাকলে তাৎক্ষণিকভাবে কুরিয়ার ডেলিভারিম্যানের সামনে চেক করে আমাদের হেল্পলাইনে কল করতে হবে।\n\n### ৩. রিফান্ড ও রিটার্ন:\n- পণ্য অপ্রাপ্তি বা ত্রুটিযুক্ত প্রমাণিত হলে ৭ দিনের মধ্যে সহজ রিটার্ন ও পরিবর্তন সুবিধা।",
                'settings_json' => [
                    'return_days' => 7,
                    'warranty_support_phone' => '01721551970',
                ],
                'meta_title' => 'শর্তাবলি ও রিটার্ন পলিসি - Terms & Conditions',
                'meta_description' => 'অর্ডার, ডেলিভারি, ওয়ারেন্টি ও রিপ্লেসমেন্ট সংক্রান্ত অফিসিয়াল শর্তাবলি।',
                'is_active' => true,
            ],
            'sitemap' => [
                'title' => 'Sitemap & SEO Page',
                'slug' => '/sitemap',
                'badge' => 'SEO',
                'subtitle' => 'ওয়েবসাইটের সকল পেজ, ক্যাটাগরি ও পণ্যের ভিজুয়াল সাইটম্যাপ ও সার্চ ইঞ্জিন ইনডেক্সিং।',
                'content' => 'সার্চ ইঞ্জিনে ওয়েবসাইট ইনডেক্সিং এবং সকল পেজ সহজে খুঁজে পাওয়ার সম্পূর্ণ সাইটম্যাপ।',
                'settings_json' => [
                    'google_site_verification' => '',
                    'google_analytics_id' => '',
                    'facebook_pixel_id' => '',
                    'custom_header_scripts' => '',
                    'enable_xml_sitemap' => true,
                ],
                'meta_title' => 'সাইটম্যাপ - Sitemap | SM Cloud POS',
                'meta_description' => 'ওয়েবসাইটের সকল পেজ, লিংক ও ক্যাটাগরির সাইটম্যাপ।',
                'is_active' => true,
            ],
            'about' => [
                'title' => 'About Us Page',
                'slug' => '/about-us',
                'badge' => 'Company',
                'subtitle' => 'আমাদের মিশন, ভিশন ও বাংলাদেশের সেরা ক্লাউড পিওএস প্রযুক্তি সেবাদানকারী প্রতিষ্ঠান।',
                'content' => "## আমাদের সম্পর্কে (About Us)\n\n**SM Cloud POS** বাংলাদেশের খুচরা ও পাইকারি ব্যবসা প্রতিষ্ঠানগুলোর জন্য তৈরি একটি আধুনিক, নির্ভরযোগ্য ও নিরাপদ ক্লাউড পিওএস সফটওয়্যার ও হার্ডওয়্যার সলিউশন প্রদানকারী প্রতিষ্ঠান।\n\n### আমাদের লক্ষ্য:\nবাংলাদেশের প্রতিটি দোকান, সুপারশপ ও রিটেইল ব্র্যান্ডকে ডিজিটাল রূপান্তরের মাধ্যমে স্বয়ংক্রিয় ও লাভজনক ব্যবসায় পরিণত করা।",
                'settings_json' => [
                    'established_year' => '2020',
                    'happy_clients' => '2,500+',
                    'cities_covered' => '64 Districts',
                ],
                'meta_title' => 'আমাদের সম্পর্কে - About SM Cloud POS',
                'meta_description' => 'বাংলাদেশের বিশ্বস্ত ক্লাউড পিওএস ও বিজনেস অটোমেশন প্ল্যাটফর্ম।',
                'is_active' => true,
            ],
        ];
    }
}
