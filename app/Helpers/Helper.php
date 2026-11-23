<?php

use App\Models\Damage;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\UsedItem;
use App\Models\DamageItem;
use App\Models\ReturnItem;
use App\Models\AdjustStock;
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\InvoiceItem;
use App\Models\PurchaseItem;
use App\Models\TransferItem;
use App\Models\AdjustStockItem;
use App\Models\BankTransaction;
use App\Models\BusinessSetting;
use App\Models\UsedPurchaseItem;
use App\Models\ReturnPurchaseItem;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Picqer\Barcode\BarcodeGeneratorSVG;

function slugify($text)
{
    // replace non letter or digits by -
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);

    // transliterate
    $text = iconv('utf-8', 'utf-8//IGNORE', $text);

    // remove unwanted characters
    $text = preg_replace('~[^-\w]+~', '', $text);

    // trim
    $text = trim($text, '-');

    // remove duplicate -
    $text = preg_replace('~-+~', '-', $text);

    // lowercase
    $text = strtolower($text);

    if (empty($text)) {
        return 'n-a';
    }

    return $text;
}

if (!function_exists('get_dashboard_sections_list')) {
    /**
     * Complete registry of all dashboard sections, widgets and tabs
     * that can be dynamically controlled via permissions.
     */
    function get_dashboard_sections_list(): array
    {
        return [
            'kpi_metrics' => [
                'name' => 'KPI Metric Cards',
                'label' => 'মূল ৪টি কেপিআই মেট্রিক্স (বিক্রি, ক্রয়, খরচ ও নিট লাভ)',
                'icon' => 'feather icon-trending-up',
                'group' => 'Main KPI & Stats',
            ],
            'quick_services' => [
                'name' => 'Quick Services & Direct Actions',
                'label' => 'কোর সার্ভিসেস ও ডিরেক্ট অ্যাকশন গ্রিড (POS, Stock, Bank, Settings)',
                'icon' => 'feather icon-grid',
                'group' => 'Quick Navigation',
            ],
            'order_status_chart' => [
                'name' => 'Order Status Breakdown Donut',
                'label' => 'অর্ডার স্ট্যাটাস ব্রেকডাউন চার্ট (ডেলিভারি, পেন্ডিং, বাতিল ইত্যাদি)',
                'icon' => 'feather icon-pie-chart',
                'group' => 'Visual Charts',
            ],
            'order_sources_chart' => [
                'name' => 'Orders by Source (Web vs POS)',
                'label' => 'অর্ডার সোর্স অ্যানালিটিক্স (ওয়েব বনাম পিওএস কাউন্টার চার্ট ও টেবিল)',
                'icon' => 'feather icon-share-2',
                'group' => 'Visual Charts',
            ],
            'online_orders_pipeline' => [
                'name' => 'Online Fulfillment Pipeline Counters',
                'label' => 'অনলাইন ফুলফিলমেন্ট পাইপলাইন কাউন্টার্স (Pending, Shipped, Delivered)',
                'icon' => 'feather icon-truck',
                'group' => 'Orders & Pipeline',
            ],
            'sales_purchase_trend' => [
                'name' => 'Sales & Purchase Monthly Trend',
                'label' => 'মাসিক সেলস ও পারচেজ পারফরম্যান্স বার চার্ট',
                'icon' => 'feather icon-bar-chart-2',
                'group' => 'Visual Charts',
            ],
            'overall_snapshot' => [
                'name' => 'Overall Info Snapshot & Stock Valuation',
                'label' => 'ওভারঅল ইনফো স্ন্যাপশট ও স্টক ভ্যালুয়েশন (Cost vs Sale Value)',
                'icon' => 'feather icon-layers',
                'group' => 'Financial Metrics',
            ],
            'summary_operations' => [
                'name' => 'Operations Intelligence Hub',
                'label' => 'অপারেশনস ইন্টেলিজেন্স হাব ও মেট্রিক গ্রিড (কাস্টমার ডিউ, সাপ্লায়ার ডিউ)',
                'icon' => 'feather icon-activity',
                'group' => 'Financial Metrics',
            ],
            'top_selling_products' => [
                'name' => 'Top Selling Products List',
                'label' => 'টপ সেলিং প্রোডাক্টস তালিকা (সর্বোচ্চ বিক্রিত পণ্যসমূহ)',
                'icon' => 'feather icon-award',
                'group' => 'Product Feeds',
            ],
            'low_stock_alert' => [
                'name' => 'Low Stock & Stockout Alerts',
                'label' => 'লো স্টক ও স্টকআউট সতর্কতা তালিকা (ঘাটতি পণ্য)',
                'icon' => 'feather icon-alert-triangle',
                'group' => 'Product Feeds',
            ],
            'recent_sales_orders' => [
                'name' => 'Recent Sales Orders (Invoices)',
                'label' => 'সাম্প্রতিক সেলস অর্ডার্স / ইনভয়েস তালিকা',
                'icon' => 'feather icon-file-text',
                'group' => 'Orders & Pipeline',
            ],
            'quick_launchers' => [
                'name' => 'Quick Operation Launchers & Interactive Drawer',
                'label' => 'কুইক অপারেশন লঞ্চার ও লাইভ অ্যানালিটিক্স ড্রয়ার',
                'icon' => 'feather icon-zap',
                'group' => 'Launchers & Tools',
            ],
            'storefront_banner' => [
                'name' => 'Online Store & Website Builder Banner',
                'label' => 'অনলাইন শপ ও ওয়েবসাইট বিল্ডার ব্যানার (স্টোর লিংক ও কাস্টমাইজেশন)',
                'icon' => 'feather icon-globe',
                'group' => 'Storefront & Online',
            ],
            'tab_overview' => [
                'name' => 'Tab: Overview (Financial Valuation)',
                'label' => 'ট্যাব: ওভারভিউ (স্টক পারচেজ ভ্যালু, এক্সপেক্টেড সেল ভ্যালু, সাপ্লায়ার ডিউ)',
                'icon' => 'feather icon-eye',
                'group' => 'Sub-Navigation Tabs',
            ],
            'tab_decision' => [
                'name' => 'Tab: Decision (AI Strategic Insights)',
                'label' => 'ট্যাব: ডিসিশন (এআই স্ট্র্যাটেজিক বিজনেস ইনসাইটস)',
                'icon' => 'feather icon-cpu',
                'group' => 'Sub-Navigation Tabs',
            ],
            'tab_operations' => [
                'name' => 'Tab: Operations (Counter & Cashier)',
                'label' => 'ট্যাব: অপারেশনস (কাউন্টার ও ক্যাশিয়ার অপারেশনস)',
                'icon' => 'feather icon-sliders',
                'group' => 'Sub-Navigation Tabs',
            ],
            'tab_products' => [
                'name' => 'Tab: Products (Top Categories)',
                'label' => 'ট্যাব: প্রোডাক্টস (টপ প্রোডাক্ট ক্যাটাগরি কালেকশন)',
                'icon' => 'feather icon-box',
                'group' => 'Sub-Navigation Tabs',
            ],
            'tab_marketing' => [
                'name' => 'Tab: Marketing (SMS & Loyalty)',
                'label' => 'ট্যাব: মার্কেটিং (কাস্টমার এসএমএস, ডিসকাউন্ট গ্রুপ)',
                'icon' => 'feather icon-message-circle',
                'group' => 'Sub-Navigation Tabs',
            ],
            'tab_customers' => [
                'name' => 'Tab: Customers & Team (Top Spenders)',
                'label' => 'ট্যাব: কাস্টমারস (টপ স্পেন্ডিং কাস্টমার্স টেবিল)',
                'icon' => 'feather icon-users',
                'group' => 'Sub-Navigation Tabs',
            ],
            'tab_activity' => [
                'name' => 'Tab: Activity (System Audit Trail)',
                'label' => 'ট্যাব: অ্যাক্টিভিটি (লাইভ সিস্টেম অডিট ট্রেইল)',
                'icon' => 'feather icon-clock',
                'group' => 'Sub-Navigation Tabs',
            ],
        ];
    }
}

if (!function_exists('get_dashboard_section_info')) {
    function get_dashboard_section_info(string $key): ?array
    {
        $list = get_dashboard_sections_list();
        return $list[$key] ?? null;
    }
}

if (!function_exists('check_dashboard_permission')) {
    /**
     * Check if a user has permission to view a specific dashboard section or tab.
     *
     * @param string $sectionKey
     * @param \App\Models\User|null $user
     * @return bool
     */
    function check_dashboard_permission(string $sectionKey, $user = null): bool
    {
        if (!$user) {
            if (!auth()->check()) {
                return false;
            }
            $user = auth()->user();
        }

        // 1. SuperAdmin and User ID 1 have unconditional full access
        if ($user->isSuperAdmin() || $user->id == 1) {
            return true;
        }

        // 2. Get user's effective permissions (custom_permissions prioritized over role)
        $perms = $user->getEffectivePermissions();

        // 3. Direct check in 'dashboard' module
        if (isset($perms['dashboard']) && is_array($perms['dashboard'])) {
            if (array_key_exists($sectionKey, $perms['dashboard'])) {
                $val = $perms['dashboard'][$sectionKey];
                return ($val === true || $val === 'true' || $val === 1 || $val === '1');
            }
        }

        // 4. Default for Admin role (role_id 1 or slug 'admin') if section is not explicitly set in permissions
        if ($user->isAdmin() || ($user->role && in_array(strtolower($user->role->slug ?? ''), ['admin', 'administrator']))) {
            return true;
        }

        // 5. Default for other roles if 'dashboard' permissions haven't been saved yet (backward compatibility)
        if (!isset($perms['dashboard'])) {
            return in_array($sectionKey, ['quick_services', 'top_selling_products', 'recent_sales_orders']);
        }

        return false;
    }
}

if (!function_exists('get_permission_friendly_label')) {
    function get_permission_friendly_label(string $group, string $action): string
    {
        $custom = [
            'return' => [
                'sale'     => __('Sale Return (List / Sidebar)'),
                'create'   => __('Create Return (Action Button)'),
                'insert'   => __('Submit Return'),
                'delete'   => __('Delete Return'),
                'purchase' => __('Purchase Return'),
            ],
            'invoice' => [
                'index'        => __('Sales History / List'),
                'create'       => __('Create Invoice (New Sale)'),
                'store'        => __('Save Invoice'),
                'return'       => __('Sale Return Authorization'),
                'pay'          => __('Collect Payment / Pay Due'),
                'print'        => __('Print Invoice'),
                'show'         => __('View Invoice Details'),
                'edit'         => __('Edit Invoice'),
                'up'           => __('Update Invoice'),
                'destroy'      => __('Delete Invoice'),
                'online'       => __('Online Sale / Orders'),
                'exchange'     => __('Exchange Product'),
                'ex'           => __('Exchange Update'),
                'hold'         => __('Hold Invoice (POS)'),
                'offline-data' => __('Offline Data Sync'),
            ],
        ];

        if (isset($custom[$group][$action])) {
            return $custom[$group][$action];
        }

        return str_replace(['-', '_'], ' ', ucfirst($action));
    }
}

//get all route list
function get_route_list()
{
    //get all routes
    $routes = Route::getRoutes();
    $routeList = [];
    foreach ($routes as $route) {
        $name = $route->getName();
        if (!empty($name)) {
            $routeName = explode('.', $name);
            if (isset($routeName[1])) {
                $routeList[$routeName[0]][] = $routeName[1];
            }
        }
    }
    //remove duplicate routes
    foreach ($routeList as $key => $value) {
        $routeList[$key] = array_unique($value);
    }
    // return response()->json($routeList);

    // Inject dynamic Dashboard Sections permissions
    $dashboardSections = array_keys(get_dashboard_sections_list());
    $existingDashboard = isset($routeList['dashboard']) ? (array)$routeList['dashboard'] : [];
    $routeList['dashboard'] = array_values(array_unique(array_merge($dashboardSections, $existingDashboard)));

    //remove unnecessary routes
    unset($routeList['login']);
    unset($routeList['logout']);
    unset($routeList['register']);
    unset($routeList['password']);
    unset($routeList['verification']);
    unset($routeList['password']);
    unset($routeList['user-profile-information']);
    unset($routeList['user-password']);
    unset($routeList['two-factor']);
    unset($routeList['profile']);
    unset($routeList['sanctum']);
    unset($routeList['livewire']);
    unset($routeList['ignition']);
    unset($routeList['store']);
    unset($routeList['get']);
    unset($routeList['expense-category']);
    unset($routeList['user-role']);
    unset($routeList['branch']);
    unset($routeList['switch']);
    //sort ascending
    ksort($routeList);


    //set all routes to false
    foreach ($routeList as $key => $value) {
        $routeList[$key] = array_fill_keys($value, false);
    }

    return $routeList;
}

function check_permission($routeName)
{
    if (!auth()->check()) {
        return false;
    }

    $user = auth()->user();

    // If branch switching is globally disabled, block switch.branch for all users
    if ($routeName === 'switch.branch' || $routeName === 'switch') {
        if (!is_branch_switch_enabled()) {
            return false;
        }
    }

    // Bypass for frontend toggle mode
    if ($routeName === 'super-admin.toggle-frontend') {
        return can_manage_frontend_mode();
    }

    // 1. Only Super Admin and Primary Owner have unconditional bypass across all modules/models
    if ($user->isSuperAdmin() || $user->id == 1) {
        return true;
    }

    $parts = is_array($routeName) ? $routeName : explode('.', (string)$routeName);
    if (!isset($parts[1])) return true;

    $module = $parts[0];
    $action = $parts[1];

    // Public/basic modules and utilities that do not require explicit role permissions
    $publicModules = [
        'login', 'logout', 'register', 'password', 'verification',
        'user-profile-information', 'user-password', 'two-factor',
        'profile', 'sanctum', 'livewire', 'ignition', 'store', 'get',
        'expense-category', 'user-role', 'branch', 'switch',
        'customer_quick_history', 'product-search', 'search-product-id',
        'sc-product-search', 'sc-search-product-id', 'sc-pos-product-id',
        'posProducts', 'barcode', 'global'
    ];

    if (in_array($module, $publicModules)) {
        if ($module === 'switch' && !is_branch_switch_enabled()) {
            return false;
        }
        return true;
    }

    // Get effective permissions (custom_permissions prioritized over role)
    $authUserPermissions = $user->getEffectivePermissions();
    if (!is_array($authUserPermissions) || empty($authUserPermissions)) {
        return false;
    }

    // 1. Check direct [module][action]
    if (isset($authUserPermissions[$module][$action])) {
        $val = $authUserPermissions[$module][$action];
        if ($val === true || $val === 'true' || $val === 1 || $val === '1') {
            return true;
        }
    }

    // 2. Check full sub-action if route has 3 or more parts (e.g. invoice.hold.store -> hold or store)
    if (isset($parts[2])) {
        $subAction = $parts[2];
        if (isset($authUserPermissions[$module][$subAction])) {
            $val = $authUserPermissions[$module][$subAction];
            if ($val === true || $val === 'true' || $val === 1 || $val === '1') {
                return true;
            }
        }
    }

    // 3. Fallback for related invoice sub-routes (hold, offline-data, barcode, pay, exchange)
    if ($module === 'invoice' && in_array($action, ['hold', 'offline-data', 'barcode', 'pay', 'exchange'])) {
        if (!empty($authUserPermissions['invoice']['create']) || !empty($authUserPermissions['invoice']['index']) || !empty($authUserPermissions['invoice']['store'])) {
            return true;
        }
    }

    // 4. Return & Sale Return synchronization:
    // When invoice.return or full invoice access is granted, allow return.sale, return.create, return.insert
    if ($module === 'return' && in_array($action, ['sale', 'create', 'insert'])) {
        if (!empty($authUserPermissions['return'][$action]) ||
            !empty($authUserPermissions['return']['sale']) ||
            !empty($authUserPermissions['return']['create']) ||
            !empty($authUserPermissions['invoice']['return']) ||
            (!empty($authUserPermissions['invoice']['index']) && !empty($authUserPermissions['invoice']['create']))) {
            return true;
        }
    }

    if ($module === 'invoice' && $action === 'return') {
        if (!empty($authUserPermissions['invoice']['return']) ||
            !empty($authUserPermissions['return']['sale']) ||
            !empty($authUserPermissions['return']['create'])) {
            return true;
        }
    }

    return false;
}

function main_menu_permission($menuName)
{
    if (!auth()->check()) {
        return false;
    }

    $user = auth()->user();
    if ($user->isSuperAdmin()) {
        return true;
    }

    $authUserPermissions = $user->getEffectivePermissions();
    if (!is_array($authUserPermissions) || empty($authUserPermissions)) {
        return false;
    }

    // Fallback: If checking 'return' menu, allow if user has return permissions OR invoice.return / full invoice
    if ($menuName === 'return' && (!empty($authUserPermissions['invoice']['return']) || (!empty($authUserPermissions['invoice']['index']) && !empty($authUserPermissions['invoice']['create'])))) {
        return true;
    }

    if (isset($authUserPermissions[$menuName]) && is_array($authUserPermissions[$menuName])) {
        foreach ($authUserPermissions[$menuName] as $key => $value) {
            if ($value === true || $value === 'true' || $value === 1 || $value === '1') {
                return true;
            }
        }
        return false;
    }

    return false;
}


if (!function_exists('get_current_merchant_info')) {
    /**
     * Resolves the current tenant merchant / active branch business profile.
     * Guaranteed to return tenant merchant company name, address, phone, email, and logo
     * instead of global platform defaults whenever a merchant is logged in.
     */
    function get_current_merchant_info(): array
    {
        $user = auth()->user();
        $branch = null;
        $tenant = null;

        if ($user) {
            $activeBranchId = session('branch_filter_id', $user->branch_id);
            if ($activeBranchId) {
                $branch = \App\Models\Branch::withoutGlobalScopes()->find($activeBranchId);
            }
            if (!$branch) {
                $rawBranchId = $user->getRawOriginal('branch_id');
                if ($rawBranchId) {
                    $branch = \App\Models\Branch::withoutGlobalScopes()->find($rawBranchId);
                }
            }

            $tenantId = !empty($user->tenant_id) ? $user->tenant_id : ($branch?->tenant_id ?? null);
            if (!empty($tenantId)) {
                $tenant = \App\Models\SaasTenant::find($tenantId);
            }
        }

        // Company Name resolution:
        $companyName = '';
        if ($branch && !empty(trim($branch->shop_name))) {
            $companyName = trim($branch->shop_name);
        } elseif ($tenant && !empty(trim($tenant->company_name))) {
            $companyName = trim($tenant->company_name);
        } elseif ($branch && !empty(trim($branch->name)) && !in_array(strtolower(trim($branch->name)), ['admin branch', 'default branch'])) {
            $companyName = trim($branch->name);
        } elseif ($tenant && !empty(trim($tenant->name))) {
            $companyName = trim($tenant->name);
        } else {
            $companyName = 'SM Cloud POS';
        }

        // Phone resolution:
        $phone = '';
        if ($branch && !empty(trim($branch->phone))) {
            $phone = trim($branch->phone);
        } elseif ($tenant && !empty(trim($tenant->phone))) {
            $phone = trim($tenant->phone);
        }

        // Address resolution:
        $address = '';
        if ($branch && !empty(trim($branch->address))) {
            $address = trim($branch->address);
        } elseif ($tenant && !empty($tenant->settings_json['company_address'] ?? null)) {
            $address = trim($tenant->settings_json['company_address']);
        }

        // Email resolution:
        $email = '';
        if ($branch && !empty(trim($branch->email))) {
            $email = trim($branch->email);
        } elseif ($tenant && !empty(trim($tenant->email))) {
            $email = trim($tenant->email);
        }

        // Logo resolution:
        $logo = '';
        if ($branch && !empty($branch->logo)) {
            if (file_exists(public_path('uploads/logo/' . $branch->logo))) {
                $logo = asset('uploads/logo/' . $branch->logo);
            } elseif (file_exists(public_path('uploads/branch/' . $branch->logo))) {
                $logo = asset('uploads/branch/' . $branch->logo);
            }
        } elseif ($tenant && !empty($tenant->settings_json['company_logo'] ?? null)) {
            $logo = asset($tenant->settings_json['company_logo']);
        }

        return [
            'name'       => $companyName,
            'phone'      => $phone,
            'address'    => $address,
            'email'      => $email,
            'logo'       => $logo,
            'branch'     => $branch?->name,
            'is_tenant'  => !empty($tenant) || ($branch && $branch->id > 1),
        ];
    }
}

if (!function_exists('get_setting')) {
    function get_setting($key)
    {
        // 1. Multi-Tenant Merchant Override:
        // When a SaaS tenant or merchant branch is logged in, return their specific profile
        if (in_array($key, ['com_name', 'com_phone', 'com_address', 'com_email', 'system_logo'])) {
            try {
                $merchant = get_current_merchant_info();
                if (!empty($merchant['is_tenant'])) {
                    if ($key === 'com_name' && !empty($merchant['name']) && $merchant['name'] !== 'SM Cloud POS') {
                        return $merchant['name'];
                    }
                    if ($key === 'com_phone' && !empty($merchant['phone'])) {
                        return $merchant['phone'];
                    }
                    if ($key === 'com_address' && !empty($merchant['address'])) {
                        return $merchant['address'];
                    }
                    if ($key === 'com_email' && !empty($merchant['email'])) {
                        return $merchant['email'];
                    }
                    if ($key === 'system_logo' && !empty($merchant['logo'])) {
                        return $merchant['logo'];
                    }
                }
            } catch (\Throwable $t) {
                // Ignore and fall back to global
            }
        }

        try {
            $settings = Cache::remember('business_settings', 86400, function () {
                return BusinessSetting::all();
            });
            $setting = $settings ? $settings->where('type', $key)->first() : null;
            $val = $setting?->value ?? "";
        } catch (\Throwable $e) {
            $val = "";
        }

        // Filter out legacy / deleted Fast IT logo files and return SMCloud IT defaults
        if ($key === 'system_logo') {
            if (empty($val) || in_array($val, ['20260728162148_142.png', '20260713003518_826.jpg', 'no_images.png']) || !file_exists(public_path('uploads/logo/' . $val))) {
                return '20260830222054_523.png';
            }
        }
        if ($key === 'system_icon') {
            if (empty($val) || in_array($val, ['20260728162148_559.ico', '20260416102540_454.png', 'no_images.png']) || !file_exists(public_path('uploads/logo/' . $val))) {
                return '20260831013203_175.png';
            }
        }
        if ($key === 'com_name' && (empty($val) || strtolower(trim($val)) === 'pos')) {
            return 'SM Cloud POS';
        }
        if ($key === 'com_phone' && (empty($val) || in_array(trim($val), ['01901166580', '01901166581', '01784159071', '01888714428', '01234567890', '01575424059']))) {
            return '01721551970, 01575424059';
        }

        return $val;
    }
}

if (!function_exists('default_landing_hardware_products')) {
    function default_landing_hardware_products(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'thermal-printer-80mm',
                'name_bn' => '৮০মিমি থার্মাল পিওএস প্রিন্টার (অটো-কাটার)',
                'name_en' => '80mm Thermal POS Receipt Printer (Auto-Cutter)',
                'category_bn' => 'থার্মাল পিওএস প্রিন্টার',
                'specs_bn' => 'USB + LAN ডুয়াল পোর্ট • ২০০ মিমি/সেকেন্ড আল্ট্রা ফাস্ট প্রিন্ট',
                'price' => 6950,
                'regular_price' => 8500,
                'badge_left' => 'বেস্ট সেলার',
                'badge_right' => 'ইন স্টক',
                'image' => 'backend/images/hardware/pos_thermal_printer.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'id' => 2,
                'slug' => 'handheld-barcode-scanner',
                'name_bn' => 'হ্যান্ডহেল্ড ১ডি/২ডি বারকোড স্ক্যানার (স্ট্যান্ড সহ)',
                'name_en' => 'Handheld 1D/2D Barcode & QR Scanner with Stand',
                'category_bn' => 'বারকোড ও কিউআর স্ক্যানার',
                'specs_bn' => 'অটো-সেন্স ডিটেকশন • প্লাগ অ্যান্ড প্লে USB • রাবারাইজড বডি',
                'price' => 2850,
                'regular_price' => 3800,
                'badge_left' => 'হট ডিল -২৫%',
                'badge_right' => 'ইন স্টক',
                'image' => 'backend/images/hardware/pos_handheld_scanner.jpg',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'id' => 3,
                'slug' => 'cash-drawer-metal',
                'name_bn' => 'হেভি-ডিউটি মেটাল ক্যাশ ড্রয়ার (৫ নোট + ৮ কয়েন)',
                'name_en' => 'Heavy Duty Metal POS Cash Drawer (5 Bills / 8 Coins)',
                'category_bn' => 'ক্যাশ ড্রয়ার',
                'specs_bn' => 'আরজে১১ অটো পপ-আপ পোর্ট • ৩-পজিশন লক • অ্যালয় স্টিল বডি',
                'price' => 4250,
                'regular_price' => 5200,
                'badge_left' => 'হেভি ডিউটি',
                'badge_right' => 'ইন স্টক',
                'image' => 'backend/images/hardware/pos_cash_drawer.jpg',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'id' => 4,
                'slug' => 'omni-desktop-scanner',
                'name_bn' => 'অমনি-ডিরেকশনাল হ্যান্ডস-ফ্রি টেবিল স্ক্যানার',
                'name_en' => 'Omnidirectional Hands-free Desktop 2D Barcode Scanner',
                'category_bn' => 'সুপারশপ টেবিল স্ক্যানার',
                'specs_bn' => '২০-লাইন লেজার ম্যাট্রিক্স • হাই স্পিড রিডিং • মোবাইল স্ক্রিন স্ক্যান',
                'price' => 5950,
                'regular_price' => 7500,
                'badge_left' => 'সুপারশপ চয়েস',
                'badge_right' => 'ইন স্টক',
                'image' => 'backend/images/hardware/pos_omni_scanner.jpg',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'id' => 5,
                'slug' => 'touch-pos-terminal',
                'name_bn' => 'ডুয়াল ডিসপ্লে অল-ইন-ওয়ান টাচ পিওএস টার্মিনাল',
                'name_en' => 'Dual Display All-in-One Touch POS Cashier Terminal',
                'category_bn' => 'টাচ টার্মিনাল মেশিন',
                'specs_bn' => '১৫.৬" ক্যাপাসিটিভ টাচ + কাস্টমার ডিসপ্লে • ইন্টেল কোর i5 / 8GB / 128GB',
                'price' => 38500,
                'regular_price' => 45000,
                'badge_left' => 'ফ্ল্যাগশিপ সেট',
                'badge_right' => 'প্রি-অর্ডার',
                'image' => 'backend/images/hardware/pos_touch_terminal.jpg',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'id' => 6,
                'slug' => 'digital-weighing-scale',
                'name_bn' => 'ডিজিটাল ওয়েইং স্কেল (পিওএস সিরিয়াল কেবল সিঙ্ক)',
                'name_en' => 'Commercial Digital POS Weighing Scale with Serial Sync',
                'category_bn' => 'ওয়েট স্কেল মেশিন',
                'specs_bn' => '৩০ কেজি ক্যাপাসিটি • ৫ গ্রাম অ্যাকুরেসি • সরাসরি পিওএস বিলিং সিঙ্ক',
                'price' => 7450,
                'regular_price' => 8900,
                'badge_left' => 'গ্রোসারি স্পেশাল',
                'badge_right' => 'ইন স্টক',
                'image' => 'backend/images/hardware/pos_weight_scale.jpg',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'id' => 7,
                'slug' => 'barcode-label-printer',
                'name_bn' => 'হাই-স্পিড বারকোড লেবেল স্টিকার প্রিন্টার',
                'name_en' => 'High Speed Thermal Barcode Label Sticker Printer',
                'category_bn' => 'লেবেল স্টিকার প্রিন্টার',
                'specs_bn' => 'সরাসরি থার্মাল লেবেল প্রিন্ট • সাইজ ২০-১০৮ মিমি • রিবন ছাড়া ফ্রি প্রিন্ট',
                'price' => 8950,
                'regular_price' => 10500,
                'badge_left' => 'গার্মেন্টস / জুয়েলারি',
                'badge_right' => 'ইন স্টক',
                'image' => 'backend/images/hardware/pos_label_printer.jpg',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'id' => 8,
                'slug' => 'thermal-paper-rolls',
                'name_bn' => 'থার্মাল পেপার রোল প্যাক (৫০ পিস বক্স)',
                'name_en' => 'Thermal Receipt Paper Rolls Pack (50 Rolls Box)',
                'category_bn' => 'রোল পেপার বান্ডেল',
                'specs_bn' => '৭৯মিমি × ৭০মিমি হাই-গ্রেড পেপার • ডার্ক ও লং-লাস্টিং প্রিন্ট রেজাল্ট',
                'price' => 3750,
                'regular_price' => 4500,
                'badge_left' => '৫০ পিস বক্স',
                'badge_right' => 'ইন স্টক',
                'image' => 'backend/images/hardware/pos_thermal_paper.jpg',
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];
    }
}

if (!function_exists('get_landing_hardware_products')) {
    function get_landing_hardware_products(): array
    {
        try {
            $raw = get_setting('landing_hardware_products');
            if (!empty($raw)) {
                $decoded = is_string($raw) ? json_decode($raw, true) : (array)$raw;
                if (!empty($decoded) && is_array($decoded)) {
                    usort($decoded, fn($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));
                    return $decoded;
                }
            }
        } catch (\Throwable $e) {
            // fallback
        }
        return default_landing_hardware_products();
    }
}

if (!function_exists('get_single_landing_hardware_product')) {
    function get_single_landing_hardware_product($slugOrId): ?array
    {
        $products = get_landing_hardware_products();
        $slugOrIdStr = (string)$slugOrId;

        // 1. Exact match on slug
        foreach ($products as $p) {
            if (isset($p['slug']) && (string)$p['slug'] === $slugOrIdStr) {
                return $p;
            }
        }

        // 2. Exact match on id
        foreach ($products as $p) {
            if (isset($p['id']) && (string)$p['id'] === $slugOrIdStr) {
                return $p;
            }
        }

        // 3. Match slug ending with ID (e.g. hp-monitor-12) or slugified name
        $slugParam = \Illuminate\Support\Str::slug($slugOrIdStr);
        foreach ($products as $p) {
            if (isset($p['slug']) && \Illuminate\Support\Str::slug($p['slug']) === $slugParam) {
                return $p;
            }
            if (isset($p['name_en']) && \Illuminate\Support\Str::slug($p['name_en']) === $slugParam) {
                return $p;
            }
            if (isset($p['id']) && str_ends_with($slugOrIdStr, '-' . $p['id'])) {
                return $p;
            }
        }

        // 4. Loose substring match
        foreach ($products as $p) {
            if (isset($p['slug']) && (str_contains($p['slug'], $slugOrIdStr) || str_contains($slugOrIdStr, $p['slug']))) {
                return $p;
            }
        }

        return !empty($products) ? $products[0] : null;
    }
}


//invoiced_qty
if (!function_exists('invoiced_qty')) {
    function invoiced_qty($product)
    {
        if ($product->is_service == 0) {
            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);
            if ($product->unit->related_unit  == null) {
                $query = InvoiceItem::with('invoice')
                    ->where('product_id', $product->id);

                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $query->where('branch_id', $filterBranchId);
                    }
                } else {
                    $query->where('branch_id', $userBranchId);
                }
                
                $inv_stock = InvoiceItem::filterByFakeSale($query)->sum('actual_main');
                $total_stock = $inv_stock;
                $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
            } else {
                //invoice
                $query = InvoiceItem::with('invoice')
                    ->where('product_id', $product->id);

                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $query->where('branch_id', $filterBranchId);
                    }
                } else {
                    $query->where('branch_id', $userBranchId);
                }

                $filteredItems = InvoiceItem::filterByFakeSale($query);
                $inv_stock_main = $filteredItems->sum('actual_main');
                $inv_total_sub = $filteredItems->sum('actual_sub');
                
                $inv_total_main = (float)($inv_stock_main * $product->unit->related_value);

                $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
                $total_stock = $inv_total_stock;
                $check = $total_stock / $product->unit->related_value;
                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_stock - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }
            return $data['stock_qty'];
        }
    }
}
//used product qty
if (!function_exists('used_qty')) {
    function used_qty($product)
    {
        if ($product->unit->related_unit  == null) {
            $inv_stock = UsedItem::where('product_id', $product->id)
                ->sum('main_qty');
            $total_stock = $inv_stock;
            $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
        } else {
            //invoice
            $inv_stock_main = UsedItem::with('invoice')
                ->where('product_id', $product->id)
                ->sum('main_qty');
            $inv_total_main = (float)($inv_stock_main * $product->unit->related_value);
            $inv_total_sub = UsedItem::with('invoice')
                ->where('product_id', $product->id)
                ->sum('sub_qty');
            $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
            $total_stock = $inv_total_stock;
            $check = $total_stock / $product->unit->related_value;
            if (is_integer($check)) {
                $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
            } else {
                $main_value = floor($check) * $product->unit->related_value;
                $sub_value = $total_stock - $main_value;
                $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
            }
        }
        return $data['stock_qty'];
    }
}

//returned_qty
if (!function_exists('returned_qty')) {
    function returned_qty($product)
    {
        if ($product->is_service == 0) {
            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);

            $query = ReturnItem::with('return.invoice')
                ->where('product_id', $product->id);

            if ($userBranchId == 1) {
                if ($filterBranchId) {
                    $query->where('branch_id', $filterBranchId);
                }
            } else {
                $query->where('branch_id', $userBranchId);
            }

            if ($product->unit->related_unit  == null) {
                $inv_stock = ReturnItem::filterByFakeSale($query)->sum('main_qty');
                $total_stock = $inv_stock;
                $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
            } else {
                //return
                $filteredItems = ReturnItem::filterByFakeSale($query);
                $inv_stock_main = $filteredItems->sum('main_qty');
                $inv_total_sub = $filteredItems->sum('sub_qty');

                $inv_total_main = (float)($inv_stock_main * $product->unit->related_value);
                $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
                $total_stock = $inv_total_stock;
                $check = $total_stock / $product->unit->related_value;
                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_stock - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }
            return $data['stock_qty'];
        }
    }
}

if (!function_exists('return_pur_qty')) {
    function return_pur_qty($product)
    {
        if ($product->is_service == 0) {

            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);
            if ($product->unit->related_unit  == null) {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $pur_stock = ReturnPurchaseItem::where('branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                    } else {
                        $pur_stock = ReturnPurchaseItem::where('product_id', $product->id)
                            ->sum('main_qty');
                    }
                } else {
                    $pur_stock = ReturnPurchaseItem::where('branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                }
                $total_stock = $pur_stock;
                $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
            } else {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $inv_stock_main = ReturnPurchaseItem::where('branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = ReturnPurchaseItem::where('branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('sub_qty');
                    } else {
                        $inv_stock_main = ReturnPurchaseItem::where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = ReturnPurchaseItem::where('product_id', $product->id)
                            ->sum('sub_qty');
                    }
                } else {
                    $inv_stock_main = ReturnPurchaseItem::where('branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                    $inv_total_sub = ReturnPurchaseItem::where('branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('sub_qty');
                }
                //return

                $inv_total_main = (float)($inv_stock_main * $product->unit->related_value);
                $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
                $total_stock = $inv_total_stock;
                $check = $total_stock / $product->unit->related_value;
                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_stock - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }
            return $data['stock_qty'];
        }
    }
}

// transfer quantity
if (!function_exists('stock_transfer_qty')) {
    function stock_transfer_qty($product)
    {
        if ($product->is_service == 0) {

            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);

            if ($product->unit->related_unit  == null) {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $transfer_stock = TransferItem::where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                    } else {
                        $transfer_stock = TransferItem::where('product_id', $product->id)
                            ->sum('main_qty');
                    }
                } else {
                    $transfer_stock = TransferItem::where('from_branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                }
                $total_stock = $transfer_stock;
                $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
            } else {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $inv_stock_main = TransferItem::where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = TransferItem::where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('sub_qty');
                    } else {
                        $inv_stock_main = TransferItem::where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = TransferItem::where('product_id', $product->id)
                            ->sum('sub_qty');
                    }
                } else {
                    $inv_stock_main = TransferItem::where('from_branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                    $inv_total_sub = TransferItem::where('from_branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('sub_qty');
                }
                //return

                $inv_total_main = (float)($inv_stock_main * $product->unit->related_value);
                $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
                $total_stock = $inv_total_stock;
                $check = $total_stock / $product->unit->related_value;
                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_stock - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }
            return $data['stock_qty'];
        }
    }
}

// transfer receive quantity
if (!function_exists('stock_receive_qty')) {
    function stock_receive_qty($product)
    {
        if ($product->is_service == 0) {

            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);

            if ($product->unit->related_unit  == null) {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $transfer_stock = TransferItem::where('status', 1)->where('to_branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                    } else {
                        $transfer_stock = TransferItem::where('status', 1)->where('product_id', $product->id)
                            ->sum('main_qty');
                    }
                } else {
                    $transfer_stock = TransferItem::where('status', 1)->where('to_branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                }
                $total_stock = $transfer_stock;
                $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
            } else {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $inv_stock_main = TransferItem::where('status', 1)->where('to_branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = TransferItem::where('status', 1)->where('to_branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('sub_qty');
                    } else {
                        $inv_stock_main = TransferItem::where('status', 1)->where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = TransferItem::where('status', 1)->where('product_id', $product->id)
                            ->sum('sub_qty');
                    }
                } else {
                    $inv_stock_main = TransferItem::where('status', 1)->where('to_branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                    $inv_total_sub = TransferItem::where('status', 1)->where('to_branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('sub_qty');
                }
                //return

                $inv_total_main = (float)($inv_stock_main * $product->unit->related_value);
                $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
                $total_stock = $inv_total_stock;
                $check = $total_stock / $product->unit->related_value;
                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_stock - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }
            return $data['stock_qty'];
        }
    }
}

//damaged_qty
if (!function_exists('damaged_qty')) {
    function damaged_qty($product)
    {
        if ($product->is_service == 0) {

            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);

            if ($product->unit->related_unit  == null) {

                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $damage_stock = DamageItem::where('branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                    } else {
                        $damage_stock = DamageItem::where('product_id', $product->id)
                            ->sum('main_qty');
                    }
                } else {
                    $damage_stock = DamageItem::where('branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                }


                $total_stock = $damage_stock;
                $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
            } else {

                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $damage_stock_main = DamageItem::where('branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = DamageItem::where('branch_id', $filterBranchId)->where('product_id', $product->id)
                            ->sum('sub_qty');
                    } else {
                        $damage_stock_main = DamageItem::where('product_id', $product->id)
                            ->sum('main_qty');
                        $inv_total_sub = DamageItem::where('product_id', $product->id)
                            ->sum('sub_qty');
                    }
                } else {
                    $damage_stock_main = DamageItem::where('branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('main_qty');
                    $inv_total_sub = DamageItem::where('branch_id', $userBranchId)->where('product_id', $product->id)
                        ->sum('sub_qty');
                }

                $inv_total_main = (float)($damage_stock_main * $product->unit->related_value);
                $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
                $total_stock = $inv_total_stock;
                $check = $total_stock / $product->unit->related_value;
                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_stock - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }
            return $data['stock_qty'];
        }
    }
}
if (!function_exists('adjust_in')) {
    function adjust_in($product)
    {
        if ($product->is_service == 0) {

            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);

            // Stock query builder
            $query = AdjustStockItem::where('product_id', $product->id)
                ->where('stock_status', 1); // ✅ শুধু stock_status=1

            // Branch filter
            if ($userBranchId != 1) {
                $query->where('branch_id', $userBranchId);
            } elseif ($filterBranchId) {
                $query->where('branch_id', $filterBranchId);
            }

            if ($product->unit->related_unit == null) {
                // Sub unit নেই → normal
                $total_stock = $query->sum('main_qty');
                $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
            } else {
                // Sub unit আছে → main + sub convert
                $damage_stock_main = $query->sum('main_qty');
                $damage_stock_sub = $query->sum('sub_qty');

                $total_main_qty = $damage_stock_main * $product->unit->related_value;
                $total_qty = $total_main_qty + $damage_stock_sub;

                $check = $total_qty / $product->unit->related_value;

                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_qty - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }

            return $data['stock_qty'];
        }
    }
}

if (!function_exists('adjust_out')) {
    function adjust_out($product)
    {
        if ($product->is_service == 0) {

            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);

            // Stock query builder
            $query = AdjustStockItem::where('product_id', $product->id)
                ->where('stock_status', 0); // ✅ শুধু stock_status=1

            // Branch filter
            if ($userBranchId != 1) {
                $query->where('branch_id', $userBranchId);
            } elseif ($filterBranchId) {
                $query->where('branch_id', $filterBranchId);
            }

            if ($product->unit->related_unit == null) {
                // Sub unit নেই → normal
                $total_stock_out = $query->sum('main_qty');
                $data['stock_qty'] = $total_stock_out . ' ' . $product->unit->name;
            } else {
                // Sub unit আছে → main + sub convert
                $total_main = $query->sum('main_qty') * $product->unit->related_value;
                $total_sub = $query->sum('sub_qty');
                $total_qty = $total_main + $total_sub;

                $check = $total_qty / $product->unit->related_value;

                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_qty - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }

            return $data['stock_qty'];
        }
    }
}

//purchased_qty
if (!function_exists('purchased_qty')) {
    function purchased_qty($product)
    {
        if ($product->is_service == 0) {

            $userBranchId = auth()->user()->branch_id;
            $filterBranchId = session('branch_filter_id', null);

            if ($product->unit->related_unit  == null) {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $pur_stock = PurchaseItem::with('purchase')
                            ->where('branch_id', $filterBranchId)
                            ->where('product_id', $product->id)
                            ->sum('main_qty');
                        $total_stock = (float)($pur_stock);
                        $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
                    } else {
                        $pur_stock = PurchaseItem::with('purchase')
                            ->where('product_id', $product->id)
                            ->sum('main_qty');
                        $total_stock = (float)($pur_stock);
                        $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
                    }
                } else {
                    $pur_stock = PurchaseItem::with('purchase')
                        ->where('branch_id', $userBranchId)
                        ->where('product_id', $product->id)
                        ->sum('main_qty');
                    $total_stock = (float)($pur_stock);
                    $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
                }
            } else {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $pur_stock_main = PurchaseItem::with('purchase')
                            ->where('branch_id', $filterBranchId)
                            ->where('product_id', $product->id)
                            ->sum('main_qty');
                        $pur_stock_sub = PurchaseItem::with('purchase')
                            ->where('branch_id', $filterBranchId)
                            ->where('product_id', $product->id)
                            ->sum('sub_qty');
                    } else {
                        $pur_stock_main = PurchaseItem::with('purchase')
                            ->where('product_id', $product->id)
                            ->sum('main_qty');
                        $pur_stock_sub = PurchaseItem::with('purchase')
                            ->where('product_id', $product->id)
                            ->sum('sub_qty');
                    }
                } else {
                    $pur_stock_main = PurchaseItem::with('purchase')
                        ->where('branch_id', $userBranchId)
                        ->where('product_id', $product->id)
                        ->sum('main_qty');
                    $pur_stock_sub = PurchaseItem::with('purchase')
                        ->where('branch_id', $userBranchId)
                        ->where('product_id', $product->id)
                        ->sum('sub_qty');
                }

                $main_pro =  $pur_stock_main;
                $pur_total_main = (float)($main_pro * $product->unit->related_value);

                $pur_total_stock = (float)($pur_total_main  + $pur_stock_sub);
                $total_stock = $pur_total_stock;
                $check = $total_stock / $product->unit->related_value;
                if (is_integer($check)) {
                    $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
                } else {
                    $main_value = floor($check) * $product->unit->related_value;
                    $sub_value = $total_stock - $main_value;
                    $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
                }
            }
            return $data['stock_qty'];
        }
        // if ($product->is_service == 0) {
        //     if ($product->unit->related_unit  == null) {
        //         $pur_stock = PurchaseItem::with('purchase')
        //             ->where('product_id', $product->id)
        //             ->sum('main_qty');
        //         // $open_pro_stock = Product::where('id', $product->id)->first()->main_qty;
        //         $total_stock = $pur_stock;
        //         $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
        //     } else {
        //         //purchase
        //         $pur_stock_main = PurchaseItem::with('purchase')
        //             ->where('product_id', $product->id)
        //             ->sum('main_qty');
        //         // $open_main_pro_stock = Product::where('id', $product->id)->first()->main_qty;
        //         $main_pro =  $pur_stock_main;
        //         $pur_total_main = (float)($main_pro * $product->unit->related_value);
        //         $pur_stock_sub = PurchaseItem::with('purchase')
        //             ->where('product_id', $product->id)
        //             ->sum('sub_qty');
        //         // $open_main_pro_stock = Product::where('id', $product->id)->first()->sub_qty;
        //         $pur_total_stock = (float)($pur_total_main  + $pur_stock_sub);
        //         $total_stock = $pur_total_stock;
        //         $check = $total_stock / $product->unit->related_value;
        //         if (is_integer($check)) {
        //             $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
        //         } else {
        //             $main_value = floor($check) * $product->unit->related_value;
        //             $sub_value = $total_stock - $main_value;
        //             $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
        //         }
        //     }
        //     return $data['stock_qty'];
        // }
    }
}

//used product purchased_qty
if (!function_exists('used_purchased_qty')) {
    function used_purchased_qty($product)
    {
        if ($product->unit->related_unit  == null) {
            $pur_stock = UsedPurchaseItem::where('product_id', $product->id)
                ->sum('main_qty');
            $total_stock = $pur_stock;
            $data['stock_qty'] = $total_stock . ' ' . $product->unit->name;
        } else {
            $pur_stock_main = UsedPurchaseItem::where('product_id', $product->id)
                ->sum('main_qty');
            $main_pro =  $pur_stock_main;
            $pur_total_main = (float)($main_pro * $product->unit->related_value);
            $pur_stock_sub = UsedPurchaseItem::where('product_id', $product->id)
                ->sum('sub_qty');
            $pur_total_stock = (float)($pur_total_main  + $pur_stock_sub);
            $total_stock = $pur_total_stock;
            $check = $total_stock / $product->unit->related_value;
            if (is_integer($check)) {
                $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
            } else {
                $main_value = floor($check) * $product->unit->related_value;
                $sub_value = $total_stock - $main_value;
                $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
            }
        }
        return $data['stock_qty'];
    }
}

if (!function_exists('product_stock')) {
    function product_stock($product, $branchId = null)
    {
        if (!$product || $product->is_service == 1) {
            return 'Service Product';
        }

        $fakeStock = product_fake_stock_val($product, $branchId);
        $factor = ($product->unit && $product->unit->related_value) ? (float)$product->unit->related_value : 1;

        // Case 1: No sub-unit (just unit)
        if (!$product->unit || $product->unit->related_unit == null) {
            return (float) $fakeStock . ' ' . ($product->unit->name ?? 'pcs');
        }

        // Case 2: Has sub-unit
        $main_qty = floor($fakeStock / $factor);
        $sub_qty  = fmod($fakeStock, $factor);

        if ($sub_qty == 0) {
            return $main_qty . ' ' . $product->unit->name;
        } else {
            return $main_qty . ' ' . $product->unit->name . ' ' .
                $sub_qty . ' ' . $product->unit->related_unit->name;
        }
    }
}

if (!function_exists('product_fake_stock_val')) {
    function product_fake_stock_val($product, $branchId = null)
    {
        if (!$product || $product->is_service == 1) {
            return 0;
        }

        if ($branchId === null) {
            $user = auth()->user();
            $userBranchId   = $user ? $user->branch_id : null;
            $filterBranchId = session('branch_filter_id', null);
            if ($userBranchId == 1) {
                $branchId = $filterBranchId;
            } else {
                $branchId = $userBranchId;
            }
        }

        $factor = ($product->unit && $product->unit->related_value) ? (float)$product->unit->related_value : 1;
        if ($factor <= 0) $factor = 1;

        // 1. Purchase Items
        $query = PurchaseItem::where('product_id', $product->id);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        $actualStock = (float) $query->sum('stock_qty');

        // 2. Transfer In (received transfers)
        $transInQuery = TransferItem::where('product_id', $product->id)->where('status', 1);
        if ($branchId) {
            $transInQuery->where('to_branch_id', $branchId);
        }
        $transInItems = $transInQuery->get();
        $transInQty = $transInItems->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        // 3. Adjust In
        $adjInQuery = AdjustStockItem::where('product_id', $product->id)->where('stock_status', 1);
        if ($branchId) {
            $adjInQuery->where('branch_id', $branchId);
        }
        $adjInItems = $adjInQuery->get();
        $adjInQty = $adjInItems->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        // 4. Adjust Out
        $adjOutQuery = AdjustStockItem::where('product_id', $product->id)->where('stock_status', 0);
        if ($branchId) {
            $adjOutQuery->where('branch_id', $branchId);
        }
        $adjOutItems = $adjOutQuery->get();
        $adjOutQty = $adjOutItems->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        // 5. Invoices & Returns with Fake Sales
        $invQuery = InvoiceItem::with('invoice')->where('product_id', $product->id);
        $retQuery = ReturnItem::with('return.invoice')->where('product_id', $product->id);
        if ($branchId) {
            $invQuery->where('branch_id', $branchId);
            $retQuery->where('branch_id', $branchId);
        }

        $allInvoices = $invQuery->get();
        $actualInvoiced = $allInvoices->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        $fakeInvoices = InvoiceItem::filterByFakeSale($allInvoices);
        $fakeInvoiced = $fakeInvoices->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        $allReturns = $retQuery->get();
        $actualReturned = $allReturns->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        $fakeReturns = ReturnItem::filterByFakeSale($allReturns);
        $fakeReturned = $fakeReturns->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        $fakeStock = $actualStock + $transInQty + $adjInQty - $adjOutQty + ($actualInvoiced - $fakeInvoiced) - ($actualReturned - $fakeReturned);
        return max(0, (float) $fakeStock);
    }
}

if (!function_exists('product_purchase_unit_cost')) {
    function product_purchase_unit_cost($product, $branchId = null)
    {
        if (!$product || $product->is_service == 1) {
            return 0;
        }

        $factor = ($product->unit && $product->unit->related_value) ? (float)$product->unit->related_value : 1;
        if ($factor <= 0) $factor = 1;

        // 1. Check active remaining stock batches in PurchaseItem (FIFO / remaining stock batches)
        $activeBatches = \App\Models\PurchaseItem::where('product_id', $product->id)
            ->when($branchId, function($q) use ($branchId) {
                return $q->where('branch_id', $branchId);
            })
            ->where('stock_qty', '>', 0)
            ->get();

        $activeStockSum = $activeBatches->sum('stock_qty');
        if ($activeStockSum > 0) {
            $activeVal = $activeBatches->sum(function($b) use ($factor) {
                return (float)$b->stock_qty * ((float)$b->rate / $factor);
            });
            return $activeVal / $activeStockSum;
        }

        // 2. If no active batches remaining, check weighted average of all purchases
        $allPurchases = \App\Models\PurchaseItem::where('product_id', $product->id)
            ->when($branchId, function($q) use ($branchId) {
                return $q->where('branch_id', $branchId);
            })
            ->get();

        $totalPurQty = $allPurchases->sum(function($item) use ($factor) {
            return (float)$item->main_qty + (((float)($item->sub_qty ?? 0)) / $factor);
        });
        $totalPurSubtotal = $allPurchases->sum('subtotal');

        if ($totalPurQty > 0 && $totalPurSubtotal > 0) {
            return ($totalPurSubtotal / $totalPurQty) / $factor;
        }

        // 3. Fallback to product table purchase_price
        return ((float)$product->purchase_price) / $factor;
    }
}

// //gets stock check
// if (!function_exists('product_stock_check')) {
//     function product_stock_check($product)
//     {
//         $product = App\Models\Product::where('id', $product->id)->first();
//         if ($product->is_service == 0) {

//             $userBranchId = auth()->user()->branch_id;
//             $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

//             if ($product->unit->related_unit  == null) {
//                 if ($userBranchId == 1) {
//                     if ($filterBranchId) {
//                         $pur_stock = App\Models\PurchaseItem::with('purchase')->where('branch_id', $filterBranchId)
//                             ->where('product_id', $product->id)
//                             ->sum('stock_qty');
//                         $transfer_from_stock = TransferItem::where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $transfer_to_stock = TransferItem::where('status', 1)->where('to_branch_id', $filterBranchId)->where('product_id', $product->id)
//                             ->sum('main_qty');
//                     } else {
//                         $pur_stock = App\Models\PurchaseItem::with('purchase')
//                             ->where('product_id', $product->id)
//                             ->sum('stock_qty');
//                         $transfer_from_stock = TransferItem::where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $transfer_to_stock = TransferItem::where('status', 1)->where('product_id', $product->id)
//                             ->sum('main_qty');
//                     }
//                 } else {
//                     $pur_stock = App\Models\PurchaseItem::with('purchase')->where('branch_id', $userBranchId)
//                         ->where('product_id', $product->id)
//                         ->sum('stock_qty');
//                     $transfer_from_stock = TransferItem::where('from_branch_id', $userBranchId)->where('product_id', $product->id)
//                         ->sum('main_qty');
//                     $transfer_to_stock = TransferItem::where('status', 1)->where('to_branch_id', $userBranchId)->where('product_id', $product->id)
//                         ->sum('main_qty');
//                 }
//                 $total_stock =
//                     (float) ($pur_stock);
//                 $data['stock_qty'] = $total_stock;
//             } else {
//                 if ($userBranchId == 1) {
//                     if ($filterBranchId) {
//                         $inv_stock_main = InvoiceItem::with('invoice')
//                             ->where('branch_id', $filterBranchId)
//                             ->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $inv_total_sub = InvoiceItem::with('invoice')
//                             ->where('branch_id', $filterBranchId)
//                             ->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         $rtn_stock_main = ReturnItem::with('return')
//                             ->where('branch_id', $filterBranchId)
//                             ->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $rtn_total_sub = ReturnItem::with('return')
//                             ->where('branch_id', $filterBranchId)
//                             ->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         $rtn_pur_main = ReturnPurchaseItem::where('product_id', $product->id)
//                             ->where('branch_id', $filterBranchId)
//                             ->sum('main_qty');
//                         $rtn_pur_total_sub = ReturnPurchaseItem::where('product_id', $product->id)
//                             ->where('branch_id', $filterBranchId)
//                             ->sum('sub_qty');
//                         $damage_stock_main = DamageItem::where('product_id', $product->id)
//                             ->where('branch_id', $filterBranchId)
//                             ->sum('main_qty');
//                         $damage_total_sub = DamageItem::where('product_id', $product->id)
//                             ->where('branch_id', $filterBranchId)
//                             ->sum('sub_qty');
//                         $pur_stock_main = PurchaseItem::with('purchase')
//                             ->where('branch_id', $filterBranchId)
//                             ->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $pur_stock_sub = PurchaseItem::with('purchase')
//                             ->where('branch_id', $filterBranchId)
//                             ->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         //transfer 
//                         $transfer_from_main = TransferItem::where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $transfer_from_sub = TransferItem::where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         //transfer receive
//                         $transfer_to_main = TransferItem::where('status', 1)->where('to_branch_id', $filterBranchId)->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $transfer_to_sub = TransferItem::where('status', 1)->where('to_branch_id', $filterBranchId)->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         // $transfer_return_to_main = TransferItem::where('status', 2)->where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
//                         //     ->sum('main_qty');
//                         // $transfer_return_to_sub = TransferItem::where('status', 2)->where('from_branch_id', $filterBranchId)->where('product_id', $product->id)
//                         //     ->sum('sub_qty');
//                     } else {
//                         $inv_stock_main = InvoiceItem::with('invoice')
//                             ->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $inv_total_sub = InvoiceItem::with('invoice')
//                             ->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         $rtn_stock_main = ReturnItem::with('return')
//                             ->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $rtn_total_sub = ReturnItem::with('return')
//                             ->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         $rtn_pur_main = ReturnPurchaseItem::where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $rtn_pur_total_sub = ReturnPurchaseItem::where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         $damage_stock_main = DamageItem::where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $damage_total_sub = DamageItem::where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         $pur_stock_main = PurchaseItem::with('purchase')
//                             ->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $pur_stock_sub = PurchaseItem::with('purchase')
//                             ->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         //transfer 
//                         $transfer_from_main = TransferItem::where('status', 1)->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $transfer_from_sub = TransferItem::where('status', 1)->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                         //transfer receive
//                         $transfer_to_main = TransferItem::where('status', 1)->where('product_id', $product->id)
//                             ->sum('main_qty');
//                         $transfer_to_sub = TransferItem::where('status', 1)->where('product_id', $product->id)
//                             ->sum('sub_qty');
//                     }
//                 } else {
//                     $inv_stock_main = InvoiceItem::with('invoice')
//                         ->where('branch_id', $userBranchId)
//                         ->where('product_id', $product->id)
//                         ->sum('main_qty');
//                     $inv_total_sub = InvoiceItem::with('invoice')
//                         ->where('branch_id', $userBranchId)
//                         ->where('product_id', $product->id)
//                         ->sum('sub_qty');
//                     $rtn_stock_main = ReturnItem::with('return')
//                         ->where('branch_id', $userBranchId)
//                         ->where('product_id', $product->id)
//                         ->sum('main_qty');
//                     $rtn_total_sub = ReturnItem::with('return')
//                         ->where('branch_id', $userBranchId)
//                         ->where('product_id', $product->id)
//                         ->sum('sub_qty');
//                     $rtn_pur_main = ReturnPurchaseItem::where('product_id', $product->id)
//                         ->where('branch_id', $userBranchId)
//                         ->sum('main_qty');
//                     $rtn_pur_total_sub = ReturnPurchaseItem::where('product_id', $product->id)
//                         ->where('branch_id', $userBranchId)
//                         ->sum('sub_qty');
//                     $damage_stock_main = DamageItem::where('product_id', $product->id)
//                         ->where('branch_id', $userBranchId)
//                         ->sum('main_qty');
//                     $damage_total_sub = DamageItem::where('product_id', $product->id)
//                         ->where('branch_id', $userBranchId)
//                         ->sum('sub_qty');
//                     $pur_stock_main = PurchaseItem::with('purchase')
//                         ->where('branch_id', $userBranchId)
//                         ->where('product_id', $product->id)
//                         ->sum('main_qty');
//                     $pur_stock_sub = PurchaseItem::with('purchase')
//                         ->where('branch_id', $userBranchId)
//                         ->where('product_id', $product->id)
//                         ->sum('sub_qty');
//                     //transfer 
//                     //transfer return
//                     // $transfer_return_to_main = TransferItem::where('status', 2)->where('from_branch_id', $userBranchId)->where('product_id', $product->id)
//                     //     ->sum('main_qty');
//                     // $transfer_return_to_sub = TransferItem::where('status', 2)->where('from_branch_id', $userBranchId)->where('product_id', $product->id)
//                     //     ->sum('sub_qty');
//                 }
//                 //invoice
//                 $inv_total_main = (float)($inv_stock_main * $product->unit->related_value);
//                 $inv_total_stock = (float)($inv_total_main + $inv_total_sub);
//                 //return sale
//                 $rtn_total_main = (float)($rtn_stock_main * $product->unit->related_value);
//                 $rtn_total_stock = (float)($rtn_total_main + $rtn_total_sub);
//                 //return purchase
//                 $rtn_pur_total_main = (float)($rtn_pur_main * $product->unit->related_value);
//                 $rtn_total_pur = (float)($rtn_pur_total_main + $rtn_pur_total_sub);
//                 //damage
//                 $damage_total_main = (float)($damage_stock_main * $product->unit->related_value);
//                 $damage_total_stock = (float)($damage_total_main + $damage_total_sub);
//                 //transfer
//                 //transfer return
//                 // $transfer_return_to_main = (float)($transfer_return_to_main * $product->unit->related_value);
//                 // $transfer_return_total_stock = (float)($transfer_return_to_main + $transfer_return_to_sub);

//                 // $transfer_stock = StockTransferItem::where('product_id', $product->id)
//                 //     ->sum('main_qty');
//                 // $transfer_stock_sub = StockTransferItem::where('product_id', $product->id)
//                 //     ->sum('sub_qty');

//                 // $trans_total_stock = (float)($transfer_stock + $transfer_stock_sub);
//                 //purchase
//                 $main_pro =  $pur_stock_main;
//                 $pur_total_main = (float)($main_pro * $product->unit->related_value);
//                 // $open_main_pro_stock = Product::where('id', $product->id)->first()->sub_qty;
//                 $pur_total_stock = (float)($pur_total_main  + $pur_stock_sub + $rtn_total_stock);
//                 $total_stock = $pur_total_stock - ($inv_total_stock + $damage_total_stock + $rtn_total_pur);

//                 $check = $total_stock / $product->unit->related_value;
//                 if (is_integer($check)) {
//                     $data['stock_qty'] = $check . ' ' . $product->unit->name . ' 0 ' . $product->unit->related_unit->name;
//                 } else {
//                     $main_value = floor($check) * $product->unit->related_value;
//                     $sub_value = $total_stock - $main_value;
//                     $data['stock_qty'] = floor($check) . ' ' . $product->unit->name . ' ' . $sub_value . ' ' . $product->unit->related_unit->name;
//                 }
//             }

//             return $data['stock_qty'];
//         }
//     }
// }

// gets stock check
if (!function_exists('product_stock_check')) {
    function product_stock_check($product, $branchId = null)
    {
        return product_stock($product, $branchId);
    }
}

if (!function_exists('product_stock_check_sub')) {
    function product_stock_check_sub($product, $branchId = null)
    {
        return product_stock($product, $branchId);
    }
}

//gets stock check
if (!function_exists('used_product_stock_check')) {
    function used_product_stock_check($product)
    {
        if ($product->unit->related_unit  == null) {
            $use_stock = App\Models\UsedItem::where('product_id', $product->id)
                ->sum('main_qty');
            $buy_stock = App\Models\UsedPurchaseItem::where('product_id', $product->id)
                ->sum('main_qty');
            $total_stock = (float) ($buy_stock) - ($use_stock);
            $data['stock_qty'] = $total_stock;
        } else {
            //invoice
            $inv_stock_main = App\Models\InvoiceItem::with('invoice')
                ->where('product_id', $product->id)
                ->sum('main_qty');
            $inv_total_main = (float) ($inv_stock_main * $product->unit->related_value);
            $inv_total_sub = App\Models\InvoiceItem::with('invoice')
                ->where('product_id', $product->id)
                ->sum('sub_qty');
            $inv_total_stock = (float) ($inv_total_main + $inv_total_sub);
            //return
            $rtn_stock_main = App\Models\ReturnItem::with('return')
                ->where('product_id', $product->id)
                ->sum('main_qty');
            $rtn_total_main = (float) ($rtn_stock_main * $product->unit->related_value);
            $rtn_total_sub = App\Models\ReturnItem::with('return')
                ->where('product_id', $product->id)
                ->sum('sub_qty');
            $rtn_total_stock = (float) ($rtn_total_main + $rtn_total_sub);
            //purchase
            $pur_stock_main = App\Models\PurchaseItem::with('purchase')
                ->where('product_id', $product->id)
                ->sum('main_qty');
            // $open_main_pro_stock = App\Models\Product::where('id', $product->id)->first()
            //     ->main_qty;
            $main_pro =  $pur_stock_main;
            $pur_total_main = (float) ($main_pro * $product->unit->related_value);
            $pur_stock_sub = App\Models\PurchaseItem::with('purchase')
                ->where('product_id', $product->id)
                ->sum('sub_qty');
            // $open_main_pro_stock = App\Models\Product::where('id', $product->id)->first()
            //     ->o_sub_qty;
            $pur_total_stock =
                (float) ($pur_total_main +  $pur_stock_sub);
            $total_stock = $pur_total_stock + $rtn_total_stock - $inv_total_stock;
            $p_value = $product->purchase_price / $product->unit->related_value;
            $s_value = $product->selling_price / $product->unit->related_value;
            $purchase_price = $total_stock * $p_value;
            $selling_price = $total_stock * $s_value;
            $data['stock_qty'] = (float)($total_stock);
        }
        return $data['stock_qty'];
    }
}

// stock amount
if (!function_exists('product_stock_balance')) {
    function product_stock_balance($product, $branchId = null)
    {
        if (!$product || $product->is_service == 1) {
            return 0;
        }

        $stock = (float) product_fake_stock_val($product, $branchId);
        if ($product->unit && $product->unit->related_unit != null && $product->unit->related_value > 0) {
            return $stock / (float) $product->unit->related_value;
        }
        return $stock;
    }
}

//gets current_balance
if (!function_exists('current_balance')) {
    function current_balance($bank_id)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $open_balance = BankAccount::where('id', $bank_id)->first()->opening_balance;
                $deposit = BankTransaction::where('branch_id', $filterBranchId)->where('trans_type', 'deposit')->where('bank_id', $bank_id)->sum('amount');
                $withdraw = BankTransaction::where('branch_id', $filterBranchId)->where('trans_type', 'withdraw')->where('bank_id', $bank_id)->sum('amount');
                $from_transfer = BankTransaction::where('branch_id', $filterBranchId)->where('trans_type', 'transfer')->where('from_bank_id', $bank_id)->sum('amount');
                $to_transfer = BankTransaction::where('branch_id', $filterBranchId)->where('trans_type', 'transfer')->where('to_bank_id', $bank_id)->sum('amount');
            } else {
                $open_balance = BankAccount::where('id', $bank_id)->first()->opening_balance;
                $deposit = BankTransaction::where('trans_type', 'deposit')->where('bank_id', $bank_id)->sum('amount');
                $withdraw = BankTransaction::where('trans_type', 'withdraw')->where('bank_id', $bank_id)->sum('amount');
                $from_transfer = BankTransaction::where('trans_type', 'transfer')->where('from_bank_id', $bank_id)->sum('amount');
                $to_transfer = BankTransaction::where('trans_type', 'transfer')->where('to_bank_id', $bank_id)->sum('amount');
            }
        } else {
            $open_balance = BankAccount::where('id', $bank_id)->first()->opening_balance;
            $deposit = BankTransaction::where('branch_id', $userBranchId)->where('trans_type', 'deposit')->where('bank_id', $bank_id)->sum('amount');
            $withdraw = BankTransaction::where('branch_id', $userBranchId)->where('trans_type', 'withdraw')->where('bank_id', $bank_id)->sum('amount');
            $from_transfer = BankTransaction::where('branch_id', $userBranchId)->where('trans_type', 'transfer')->where('from_bank_id', $bank_id)->sum('amount');
            $to_transfer = BankTransaction::where('branch_id', $userBranchId)->where('trans_type', 'transfer')->where('to_bank_id', $bank_id)->sum('amount');
        }
        $current_balance = (float)($open_balance + $to_transfer + $deposit) - (float)($withdraw + $from_transfer);
        return $current_balance;
    }
}

if (!function_exists('date_current_balance')) {
    function date_current_balance($bank_id, $date)
    {
        $open_balance = BankAccount::where('id', $bank_id)->first()->opening_balance;
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $deposit = BankTransaction::where('trans_type', 'deposit')->where('branch_id', $filterBranchId)->where('bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
                $withdraw = BankTransaction::where('trans_type', 'withdraw')->where('branch_id', $filterBranchId)->where('bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
                $from_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $filterBranchId)->where('from_bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
                $to_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $filterBranchId)->where('to_bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
            } else {
                $deposit = BankTransaction::where('trans_type', 'deposit')->where('bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
                $withdraw = BankTransaction::where('trans_type', 'withdraw')->where('bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
                $from_transfer = BankTransaction::where('trans_type', 'transfer')->where('from_bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
                $to_transfer = BankTransaction::where('trans_type', 'transfer')->where('to_bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
            }
        } else {
            $deposit = BankTransaction::where('trans_type', 'deposit')->where('branch_id', $userBranchId)->where('bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
            $withdraw = BankTransaction::where('trans_type', 'withdraw')->where('branch_id', $userBranchId)->where('bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
            $from_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $userBranchId)->where('from_bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
            $to_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $userBranchId)->where('to_bank_id', $bank_id)->where('date', '=', $date)->sum('amount');
        }


        $date_current_balance = (float)($to_transfer + $deposit) - (float)($withdraw + $from_transfer);
        return $date_current_balance;
    }
}

if (!function_exists('previous_balance')) {
    function previous_balance($bank_id, $date)
    {
        $open_balance = 0;
        $open_balance = BankAccount::where('id', $bank_id)->first()->opening_balance ?? 0;
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $deposit = BankTransaction::where('trans_type', 'deposit')->where('branch_id', $filterBranchId)->where('bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
                $withdraw = BankTransaction::where('trans_type', 'withdraw')->where('branch_id', $filterBranchId)->where('bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
                $from_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $filterBranchId)->where('from_bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
                $to_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $filterBranchId)->where('to_bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
            } else {
                $deposit = BankTransaction::where('trans_type', 'deposit')->where('bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
                $withdraw = BankTransaction::where('trans_type', 'withdraw')->where('bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
                $from_transfer = BankTransaction::where('trans_type', 'transfer')->where('from_bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
                $to_transfer = BankTransaction::where('trans_type', 'transfer')->where('to_bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
            }
        } else {
            $deposit = BankTransaction::where('trans_type', 'deposit')->where('branch_id', $userBranchId)->where('bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
            $withdraw = BankTransaction::where('trans_type', 'withdraw')->where('branch_id', $userBranchId)->where('bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
            $from_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $userBranchId)->where('from_bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
            $to_transfer = BankTransaction::where('trans_type', 'transfer')->where('branch_id', $userBranchId)->where('to_bank_id', $bank_id)->where('date', '<', $date)->sum('amount');
        }
        $previous_balance = (float)($open_balance + $to_transfer + $deposit) - (float)($withdraw + $from_transfer);
        return $previous_balance;
    }
}

//gets open_balance_customer
if (!function_exists('open_balance_customer')) {
    function open_balance_customer($id, $open_receivable)
    {
        $received = App\Models\ActualPayment::with('transaction')
            ->where('account_type', 'Customer')
            ->where('wallet_type', 'Balance Adjust')
            ->where('pay_type', 'Money Received')
            ->whereHas('transaction', function ($query) use ($id) {
                $query->where('customer_id', $id);
            })
            ->sum('amount');
        $payable = App\Models\ActualPayment::with('transaction')
            ->where('account_type', 'Customer')
            ->where('wallet_type', 'Balance Adjust')
            ->where('pay_type', 'Money Payment')
            ->whereHas('transaction', function ($query) use ($id) {
                $query->where('customer_id', $id);
            })
            ->sum('amount');
        $open_balance = (float)($open_receivable + $payable) - (float)(+$received);
        return $open_balance;
    }
}

//gets current_balance_supplier
if (!function_exists('open_balance_supplier')) {
    function open_balance_supplier($id, $open_receivable, $open_payable)
    {
        $received = App\Models\ActualPayment::with('transaction')
            ->where('account_type', 'Supplier')
            ->where('wallet_type', 'Balance Adjust')
            ->where('pay_type', 'Money Received')
            ->whereHas('transaction', function ($query) use ($id) {
                $query->where('supplier_id', $id);
            })
            ->sum('amount');
        // dd($received);    
        $payable = App\Models\ActualPayment::with('transaction')
            ->where('account_type', 'Supplier')
            ->where('wallet_type', 'Balance Adjust')
            ->where('pay_type', 'Money Payment')
            ->whereHas('transaction', function ($query) use ($id) {
                $query->where('supplier_id', $id);
            })
            ->sum('amount');
        $open_balance = (float)($open_receivable + $received) - (float)($open_payable + $payable);
        return $open_balance;
    }
}

function rtn_profit($returns)
{
    $sum = 0;
    foreach ($returns as $key => $returnItem) {
        $product = Product::with('unit.related_unit')
            ->where('id', $returnItem->product_id)
            ->first();
        $purchase = PurchaseItem::where('product_id', $product->id)->first();

        if ($product->unit->related_unit == null) {
            $inv_stock = $returnItem->main_qty;
            $purchase_price = $inv_stock * $purchase?->rate;
            $selling_price = $inv_stock * $returnItem->rate;
            $profits = $selling_price - $purchase_price;
        } else {
            //return
            $inv_stock_main = $returnItem->main_qty;
            $inv_total_main = (float) ($inv_stock_main * $product->unit->related_value);
            $inv_total_sub = $returnItem->sub_qty;
            $inv_total_stock = (float) ($inv_total_main + $inv_total_sub);
            $total_stock = $inv_total_stock;
            $p_value = $purchase?->rate / $product->unit->related_value;
            $s_value = $returnItem->rate / $product->unit->related_value;
            $purchase_price = $total_stock * $p_value;
            $selling_price = $total_stock * $s_value;

            $profits = $selling_price - $purchase_price;
        }
        $sum += $profits;
    }

    return $sum;
}

function sendPromotionalSMS($contacts, $message)
{
    $url = env('SMS_API_URL');
    $apiKey = env('SMS_API_KEY');
    $senderId = env('SMS_SENDER_ID');

    $response = Http::post($url, [
        'api_key' => $apiKey,
        'type' => 'text',  // specify your content type
        'contacts' => $contacts,  // e.g., '88017xxxxxxxx+88018xxxxxxxx'
        'senderid' => $senderId,
        'purpose' => 'promotional',
        'msg' => $message,
    ]);

    return $response->json();
}

function sendSSLPromotionalSMS($contacts, $message)
{
    $url = env('SMS_API_URL');
    $apiToken = env('SMS_API_TOKEN');
    $sid = env('SMS_SID');
    $msisdn = env('SMS_MSISDN');

    $response = Http::post($url, [
        'api_token' => $apiToken,
        'sid' => $sid,
        'msisdn' => $contacts,
        'sms' => $message,
        'csms_id' => uniqid(), // unique id for each message
    ]);

    return $response->json();
}



function invoiceSMS($customer_id, $invoice_id)
{
    $customer = Customer::find($customer_id);
    $invoice = Invoice::find($invoice_id);
    if ($customer->id != 1) {
        $contacts = $customer->phone;
        $formattedDate = date_format($invoice->created_at, "d-m-Y");
        $formattedTime = date_format($invoice->created_at, 'h:i:s A');
        $comName = get_setting('com_name') ?: config('app.name', 'Shop');
        $copyUrl = url("/customer/invoice/copy/{$invoice->unique_id}");
        $message = "Dear {$customer->name}, Thanks for shopping at {$comName} at {$formattedTime} on {$formattedDate}. Total Paid: {$paid}, Invoice No: {$invoice->invoice_no}, Details: {$copyUrl}";

        sendPromotionalSMS($contacts, $message);
    }
}

function calculateUnitPriceUsingFIFO($productId, $requiredQty, $variationId = null, $branchId = null)
{
    $product = Product::find($productId);

    if ($product->is_service == 0) {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        // Base query for available stock
        $query = PurchaseItem::where('product_id', $productId)
            ->where('stock_qty', '>', 0)
            ->orderBy('date', 'asc')
            ->orderBy('id', 'asc');

        if ($variationId !== null && $variationId !== '') {
            $query->where('product_variation_id', $variationId);
        } else {
            $query->whereNull('product_variation_id'); // for products without variation
        }

        // Branch filter
        if ($branchId) {
            $query->where('branch_id', $branchId);
        } else {
            if ($userBranchId == 1) {
                if ($filterBranchId) {
                    $query->where('branch_id', $filterBranchId);
                }
            } else {
                $query->where('branch_id', $userBranchId);
            }
        }

        $purchaseItems = $query->get();

        $remainingQty = $requiredQty;
        $totalCost = 0;

        if ($purchaseItems->isNotEmpty()) {
            // FIFO deduction
            foreach ($purchaseItems as $item) {
                if ($remainingQty <= 0) break;

                $availableQty = $item->stock_qty;
                $usedQty = min($remainingQty, $availableQty);

                $item->update(['stock_qty' => $availableQty - $usedQty]);

                if ($product->unit->related_unit == null) {
                    $totalCost += $usedQty * $item->rate;
                } else {
                    $totalCost += ($usedQty / $product->unit->related_value) * $item->rate;
                }

                $remainingQty -= $usedQty;
            }
        } else {
            // 🔹 No stock available, use last purchase rate
            $lastPurchaseItemQuery = PurchaseItem::where('product_id', $productId);

            if ($variationId !== null && $variationId !== '') {
                $lastPurchaseItemQuery->where('product_variation_id', $variationId);
            } else {
                $lastPurchaseItemQuery->whereNull('product_variation_id');
            }

            if ($branchId) {
                $lastPurchaseItemQuery->where('branch_id', $branchId);
            } else {
                if ($userBranchId == 1) {
                    if ($filterBranchId) {
                        $lastPurchaseItemQuery->where('branch_id', $filterBranchId);
                    }
                } else {
                    $lastPurchaseItemQuery->where('branch_id', $userBranchId);
                }
            }

            $lastPurchaseItem = $lastPurchaseItemQuery->orderBy('id', 'desc')->first();

            if ($lastPurchaseItem) {
                if ($product->unit->related_unit == null) {
                    $totalCost = $requiredQty * $lastPurchaseItem->rate;
                } else {
                    $totalCost = ($requiredQty / $product->unit->related_value) * $lastPurchaseItem->rate;
                }
            } else {
                $totalCost = 0; // fallback if no purchase exists at all
            }
        }
    } else {
        $totalCost = 0;
    }

    return $totalCost;
}



// function calculateUnitPriceUsingFIFO($productId, $requiredQty, $variationId = null)
// {
//     $product = Product::find($productId);

//     if ($product->is_service == 0) {
//         $userBranchId = auth()->user()->branch_id;
//         $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

//         // Base query
//         $query = PurchaseItem::where('product_id', $productId)
//             ->where('stock_qty', '>', 0)
//             ->orderBy('id', 'asc');

//         if ($variationId !== null && $variationId !== '') {
//             $query->where('product_variation_id', $variationId);
//         } else {
//             $query->whereNull('product_variation_id'); // 🔹 explicitly include products without variation
//         }

//         // ✅ Branch filter
//         if ($userBranchId == 1) {
//             if ($filterBranchId) {
//                 $query->where('branch_id', $filterBranchId);
//             }
//         } else {
//             $query->where('branch_id', $userBranchId);
//         }

//         $purchaseItems = $query->get();

//         $remainingQty = $requiredQty;
//         $totalCost = 0;
//         $totalQtyConsidered = 0;

//         foreach ($purchaseItems as $item) {
//             if ($remainingQty <= 0) {
//                 break;
//             }

//             $availableQty = $item->stock_qty;
//             $usedQty = min($remainingQty, $availableQty);

//             $item->update(['stock_qty' => $availableQty - $usedQty]);

//             // 🔹 Unit-wise conversion
//             if ($product->unit->related_unit == null) {
//                 $totalCost += $usedQty * $item->rate;
//             } else {
//                 $totalCost += ($usedQty / $product->unit->related_value) * $item->rate;
//             }

//             $totalQtyConsidered += $usedQty;
//             $remainingQty -= $usedQty;
//         }
//     } else {
//         $totalCost = 0;
//     }

//     return $totalCost;
// }


function restoreToFIFO($productId, $qtyToRestore, $variationId = null, $branchId = null)
{
    $product = Product::find($productId);
    if (!$product || $product->is_service == 1) return;

    $userBranchId = auth()->user()->branch_id;
    $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

    $query = PurchaseItem::where('product_id', $productId)
        ->orderBy('id', 'desc'); // reverse order (LIFO restore to most recent stock first)

    if ($variationId) {
        $query->where('product_variation_id', $variationId);
    }

    if ($branchId) {
        $query->where('branch_id', $branchId);
    } else {
        if ($userBranchId == 1 && $filterBranchId) {
            $query->where('branch_id', $filterBranchId);
        } else {
            $query->where('branch_id', $userBranchId);
        }
    }

    $purchaseItems = $query->get();

    $remaining = (float) $qtyToRestore;
    foreach ($purchaseItems as $item) {
        if ($remaining <= 0) break;

        // Calculate capacity of this purchase item
        $related_value = 1.0;
        if ($product->unit) {
            $related_value = ($product->unit->related_value > 0) ? (float) $product->unit->related_value : 1.0;
        }
        $actual_sub = (float) ($item->actual_sub ?? 0);
        $actual_main = (float) $item->actual_main;
        $item_capacity = ($actual_main * $related_value) + $actual_sub;

        // Calculate how much stock can be restored to this item
        $can_restore = max(0.0, $item_capacity - (float)$item->stock_qty);
        $restore_to_this_item = min($remaining, $can_restore);

        if ($restore_to_this_item > 0) {
            $item->update(['stock_qty' => $item->stock_qty + $restore_to_this_item]);
            $remaining -= $restore_to_this_item;
        }
    }

    // Fallback: If there's still remaining quantity, add it to the first item (the most recent purchase item)
    if ($remaining > 0 && $purchaseItems->isNotEmpty()) {
        $firstItem = $purchaseItems->first();
        $firstItem->update(['stock_qty' => $firstItem->stock_qty + $remaining]);
    }
}




// function calculateUnitPriceUsingFIFO($productId, $requiredQty, $variationId = null)
// {
//     $product = Product::where('id', $productId)->first();
//     if ($product->is_service == 0) {
//         // Purchase query (variation থাকলে filter)
//         $purchaseItemsQuery = PurchaseItem::where('product_id', $productId)
//             ->where('stock_qty', '>', 0);

//         if ($variationId) {
//             $purchaseItemsQuery->where('product_variation_id', $variationId);
//         }

//         $purchaseItems = $purchaseItemsQuery->orderBy('id', 'asc')->get();

//         $remainingQty = $requiredQty;
//         $totalCost = 0;

//         foreach ($purchaseItems as $item) {
//             if ($remainingQty <= 0) break;

//             $availableQty = $item->stock_qty;
//             $usedQty = min($remainingQty, $availableQty);
//             $quantity = $availableQty - $usedQty;

//             $item->update(['stock_qty' => $quantity]);

//             if ($product->unit->related_unit == null) {
//                 $totalCost += $usedQty * $item->rate;
//             } else {
//                 $totalCost += ($usedQty / $product->unit->related_value) * $item->rate;
//             }

//             $remainingQty -= $usedQty;
//         }
//     } else {
//         $totalCost = 0;
//     }

//     return $totalCost;
// }


function reduceStockFIFO($productId, $requiredQty, $variationId = null, $branchId = null)
{
    $product = Product::find($productId);

    if (!$product || $product->is_service) {
        return 0;
    }

    $purchaseItemsQuery = PurchaseItem::where('product_id', $productId)
        ->where('stock_qty', '>', 0);

    if ($variationId) {
        $purchaseItemsQuery->where('product_variation_id', $variationId);
    }

    if ($branchId) {
        $purchaseItemsQuery->where('branch_id', $branchId);
    }

    $purchaseItems = $purchaseItemsQuery->orderBy('date', 'asc')->orderBy('id', 'asc')->get();

    $remainingQty = $requiredQty;
    $totalCost = 0;

    foreach ($purchaseItems as $item) {
        if ($remainingQty <= 0) break;

        $availableQty = $item->stock_qty;
        $usedQty = min($remainingQty, $availableQty);

        $item->stock_qty -= $usedQty;
        $item->save();

        if ($product->unit->related_unit == null) {
            $totalCost += $usedQty * $item->rate;
        } else {
            $totalCost += ($usedQty / $product->unit->related_value) * $item->rate;
        }

        $remainingQty -= $usedQty;
    }

    if ($remainingQty > 0) {
        throw new \Exception("Insufficient stock for product ID: {$productId}" . ($variationId ? " (Variation ID: $variationId)" : ""));
    }

    return $totalCost;
}



// function productStockUpdate($productId, $requiredQty)
// {
//     $product = Product::where('id', $productId)->first();
//     if ($product && $product->is_service == 0) {
//         $purchaseItems = PurchaseItem::where('product_id', $productId)
//             ->latest()
//             ->first();

//         if ($purchaseItems) {
//             $availableQty = $purchaseItems->stock_qty ?? 0;
//             $quantity = $availableQty + $requiredQty;
//             $purchaseItems->update(['stock_qty' => $quantity]);
//         } else {
//             // যদি কোনো purchase item না থাকে তাহলে নতুনভাবে যুক্ত করার চিন্তা করুন
//             PurchaseItem::create([
//                 'product_id' => $productId,
//                 'stock_qty' => $requiredQty,
//                 // অন্যান্য প্রয়োজনীয় ফিল্ড এখানে যুক্ত করুন
//             ]);
//         }
//     }
// }







function productStockUpdate($productId, $requiredQty, $variationId = null)
{
    $product = Product::find($productId);

    if (!$product || $product->is_service == 1) {
        return;
    }

    // 🔥 CASE 1: Product has variation
    if (!empty($variationId)) {

        $purchaseItem = PurchaseItem::where('product_id', $productId)
            ->where('product_variation_id', $variationId)
            ->latest()
            ->first();

        if ($purchaseItem) {
            $purchaseItem->update([
                'stock_qty' => $purchaseItem->stock_qty + $requiredQty
            ]);
        }
        // else {
        //     PurchaseItem::create([
        //         'product_id' => $productId,
        //         'product_variation_id' => $variationId,
        //         'stock_qty' => $requiredQty,
        //     ]);
        // }

    }
    // 🔥 CASE 2: Product without variation
    else {

        $purchaseItem = PurchaseItem::where('product_id', $productId)
            ->whereNull('product_variation_id')
            ->latest()
            ->first();

        if ($purchaseItem) {
            $purchaseItem->update([
                'stock_qty' => $purchaseItem->stock_qty + $requiredQty
            ]);
        }
        // else {
        // PurchaseItem::create([
        //     'product_id' => $productId,
        //     'stock_qty' => $requiredQty,
        // ]);
        // }
    }
}











function variation_stock($variation)
{
    $userBranchId = auth()->user()->branch_id;
    $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

    if ($userBranchId == 1) {
        // যদি super admin হয়
        if ($filterBranchId) {
            $stock = PurchaseItem::where('branch_id', $filterBranchId)
                ->where('product_variation_id', $variation)
                ->sum('stock_qty');
        } else {
            $stock = PurchaseItem::where('product_variation_id', $variation)
                ->sum('stock_qty');
        }
    } else {
        // normal user branch
        $stock = PurchaseItem::where('branch_id', $userBranchId)
            ->where('product_variation_id', $variation)
            ->sum('stock_qty');
    }

    return (float) $stock;
}



// stead fast courier
function placeOrder($invoice, $recipient_name, $recipient_phone, $recipient_address, $cod_amount, $note)
{
    try {
        $apiKey = get_setting('steadfast_api_key') ?: env('STEADFAST_API_KEY');
        $secretKey = get_setting('steadfast_secret_key') ?: env('STEADFAST_SECRET_KEY');
        $baseUrl = rtrim(env('STEADFAST_BASE_URL', 'https://portal.packzy.com/api/v1'), '/');
        if (str_contains($baseUrl, 'portal.steadfast.com.bd')) {
            $baseUrl = 'https://portal.packzy.com/api/v1';
        }

        $response = Http::withoutVerifying()->withHeaders([
            'Api-Key' => $apiKey,
            'Secret-Key' => $secretKey,
            'Content-Type' => 'application/json'
        ])->post($baseUrl . '/create_order', [
            'invoice' => $invoice,
            'recipient_name' => $recipient_name,
            'recipient_phone' => $recipient_phone,
            'recipient_address' => $recipient_address,
            'cod_amount' => $cod_amount,
            'note' => $note,
        ]);
        return $response->json();
    } catch (\Exception $e) {
        \Log::error('Steadfast Order Placement Error: ' . $e->getMessage());
        return [
            'status' => 500,
            'message' => $e->getMessage()
        ];
    }
}

// pathao courier
function getPathaoAccessToken()
{
    return Cache::remember('pathao_access_token', 3600, function () {
        try {
            $secretToken = get_setting('pathao_secret_token') ?: env('PATHAO_SECRET_TOKEN');
            if ($secretToken) {
                return $secretToken;
            }

            $clientId = get_setting('pathao_client_id') ?: env('PATHAO_CLIENT_ID');
            $clientSecret = get_setting('pathao_client_secret') ?: env('PATHAO_CLIENT_SECRET');
            $username = get_setting('pathao_username') ?: env('PATHAO_USERNAME');
            $password = get_setting('pathao_password') ?: env('PATHAO_PASSWORD');
            $baseUrl = rtrim(get_setting('pathao_base_url') ?: env('PATHAO_BASE_URL', 'https://api-hermes.pathao.com'), '/');

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($baseUrl . '/aladdin/api/v1/issue-token', [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'grant_type' => 'password',
                'username' => $username,
                'password' => $password,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['access_token'] ?? null;
            }
        } catch (\Exception $e) {
            \Log::error('Pathao Access Token Cache Error: ' . $e->getMessage());
        }
        return null;
    });
}

function getPathaoDefaultStoreId($token = null)
{
    $settingStoreId = get_setting('pathao_store_id') ?: env('PATHAO_STORE_ID');
    if (!empty($settingStoreId)) {
        return (int)$settingStoreId;
    }

    if (!$token) {
        $token = getPathaoAccessToken();
    }

    if ($token) {
        $stores = getStoreList($token);
        if (isset($stores['data'][0]['store_id'])) {
            return (int)$stores['data'][0]['store_id'];
        }
    }

    return 371574; // Fallback to merchant's main store ID
}

function placePathaoOrder($storeId, $merchantOrderId, $recipientName, $recipientPhone, $recipientAddress, $recipientCity, $recipientZone, $recipientArea, $deliveryType, $itemType, $specialInstruction, $itemQuantity, $itemWeight, $amountToCollect)
{
    try {
        $token = getPathaoAccessToken();
        if (!$token) {
            return [
                'status' => 500,
                'message' => 'Pathao access token could not be issued. Please check your Pathao API credentials.'
            ];
        }

        if (empty($storeId) || $storeId == 1 || $storeId == '1') {
            $storeId = getPathaoDefaultStoreId($token);
        }

        $baseUrl = rtrim(get_setting('pathao_base_url') ?: env('PATHAO_BASE_URL', 'https://api-hermes.pathao.com'), '/');

        $response = Http::withHeaders([
            'Content-Type' => 'application/json; charset=UTF-8',
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ])->post($baseUrl . '/aladdin/api/v1/orders', [
            'store_id' => (int)$storeId,
            'merchant_order_id' => (string)$merchantOrderId,
            'recipient_name' => $recipientName,
            'recipient_phone' => $recipientPhone,
            'recipient_address' => $recipientAddress,
            'recipient_city' => (int)($recipientCity ?: 1),
            'recipient_zone' => (int)($recipientZone ?: 1),
            'recipient_area' => (int)($recipientArea ?: 1),
            'delivery_type' => (int)($deliveryType ?: 48),
            'item_type' => (int)($itemType ?: 2),
            'special_instruction' => $specialInstruction,
            'item_quantity' => (int)($itemQuantity ?: 1),
            'item_weight' => (float)($itemWeight ?: 0.5),
            'amount_to_collect' => (int)$amountToCollect
        ]);

        return $response->json();
    } catch (\Exception $e) {
        \Log::error('Pathao Order Placement Error: ' . $e->getMessage());
        return [
            'status' => 500,
            'message' => $e->getMessage()
        ];
    }
}

function getStoreList($accessToken)
{
    $baseUrl = rtrim(get_setting('pathao_base_url') ?: env('PATHAO_BASE_URL', 'https://api-hermes.pathao.com'), '/');
    $response = Http::withHeaders([
        'Content-Type' => 'application/json; charset=UTF-8',
        'Authorization' => 'Bearer ' . $accessToken,
        'Accept' => 'application/json'
    ])->get($baseUrl . '/aladdin/api/v1/store-list', []);

    if ($response->successful()) {
        return $response->json(); // Returns store list
    }
    return $response->json(); // Returns error message
}
function getCityList($accessToken)
{
    $response = Http::withHeaders([
        'Content-Type' => 'application/json; charset=UTF-8',
        'Authorization' => 'Bearer ' . $accessToken,
    ])->get(env('PATHAO_BASE_URL') . '/aladdin/api/v1/city-list', []);

    if ($response->successful()) {
        return $response->json(); // Returns the city list
    }
    return $response->json(); // Returns error message
}
function getZoneList($cityId, $accessToken)
{
    $response = Http::withHeaders([
        'Content-Type' => 'application/json; charset=UTF-8',
        'Authorization' => 'Bearer ' . $accessToken,
    ])->get(env('PATHAO_BASE_URL') . "/aladdin/api/v1/cities/{$cityId}/zone-list", []);

    if ($response->successful()) {
        return $response->json(); // Returns zone list
    }
    return $response->json(); // Returns error message
}
function getAreaList($zoneId, $accessToken)
{
    $response = Http::withHeaders([
        'Content-Type' => 'application/json; charset=UTF-8',
        'Authorization' => 'Bearer ' . $accessToken,
    ])->get(env('PATHAO_BASE_URL') . "/aladdin/api/v1/zones/{$zoneId}/area-list", []);
    if ($response->successful()) {
        return $response->json(); // Returns area list
    }
    return $response->json(); // Returns error message
}

function getOrderSummary($consignmentId, $accessToken)
{
    try {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json; charset=UTF-8',
            'Authorization' => 'Bearer ' . $accessToken,
        ])->get(env('PATHAO_BASE_URL') . "/aladdin/api/v1/orders/{$consignmentId}/info");

        if ($response->successful()) {
            return $response->json();
        }
        return $response->json() ?? [];
    } catch (\Exception $e) {
        \Log::error('Pathao Get Order Summary Error: ' . $e->getMessage());
        return [];
    }
}

function status($consignmentId)
{
    try {
        $apiKey = get_setting('steadfast_api_key') ?: env('STEADFAST_API_KEY');
        $secretKey = get_setting('steadfast_secret_key') ?: env('STEADFAST_SECRET_KEY');
        $baseUrl = rtrim(env('STEADFAST_BASE_URL', 'https://portal.packzy.com/api/v1'), '/');
        if (str_contains($baseUrl, 'portal.steadfast.com.bd')) {
            $baseUrl = 'https://portal.packzy.com/api/v1';
        }

        $response = Http::withoutVerifying()->withHeaders([
            'Api-Key' => $apiKey,
            'Secret-Key' => $secretKey,
            'Content-Type' => 'application/json'
        ])->get($baseUrl . "/status_by_cid/{$consignmentId}");

        if ($response->successful()) {
            return $response->json();
        }
        return $response->json() ?? [];
    } catch (\Exception $e) {
        \Log::error('Steadfast Status Error: ' . $e->getMessage());
        return [];
    }
}


function barcodeNew($code)
{
    // dd($code);
    $generatorSVG = new BarcodeGeneratorSVG();
    $code = $generatorSVG->getBarcode($code, $generatorSVG::TYPE_CODE_128, 1.3, 33);
    return $code;
}

function logActivity($action, $description = null, $model = null, $data = null)
{
    try {
        $log = new \App\Models\ActivityLog();
        $log->user_id = auth()->id();
        $log->branch_id = session('branch_filter_id') ?? (auth()->check() ? auth()->user()->branch_id : null);
        $log->action = $action;
        $log->description = $description;
        if ($model) {
            if (is_object($model)) {
                $log->model_type = get_class($model);
                $log->model_id = $model->id ?? null;
                
                // Auto capture model data if not provided
                if (!$data) {
                    $data = $model->toArray();
                }
            } else if (is_array($model)) {
                if (!$data) {
                    $data = $model;
                }
            }
        }

        if ($data) {
            $log->data = is_array($data) ? json_encode($data) : $data;
        }

        $log->ip_address = request()->ip();
        $log->save();
    } catch (\Throwable $e) {
        \Log::error("Activity Log Error: " . $e->getMessage());
    }
}

function recalculateInvoiceProfit($productId, $branchId)
{
    $product = \App\Models\Product::find($productId);
    if (!$product || $product->is_service == 1) {
        return;
    }

    $purchaseItems = \App\Models\PurchaseItem::where('product_id', $productId)
        ->where('branch_id', $branchId)
        ->orderBy('date', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    $factor = ($product->unit && $product->unit->related_value) ? $product->unit->related_value : 1;
    foreach ($purchaseItems as $pi) {
        if ($product->unit && $product->unit->related_unit == null) {
            $pi->temp_qty = $pi->main_qty;
        } else {
            $pi->temp_qty = ($pi->main_qty * $factor) + $pi->sub_qty;
        }
    }

    $invoiceItems = \App\Models\InvoiceItem::where('product_id', $productId)
        ->where('branch_id', $branchId)
        ->orderBy('date', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    foreach ($invoiceItems as $ii) {
        if ($product->unit && $product->unit->related_unit == null) {
            $saleQty = $ii->main_qty;
        } else {
            $saleQty = ($ii->main_qty * $factor) + ($ii->sub_qty ?? 0);
        }

        $remainingQty = $saleQty;
        $totalCost = 0;

        foreach ($purchaseItems as $pi) {
            if ($remainingQty <= 0) break;

            $availableQty = $pi->temp_qty;
            if ($availableQty <= 0) continue;

            $usedQty = min($remainingQty, $availableQty);
            
            if ($product->unit && $product->unit->related_unit == null) {
                $totalCost += $usedQty * $pi->rate;
            } else {
                $totalCost += ($usedQty / $factor) * $pi->rate;
            }

            $pi->temp_qty -= $usedQty;
            $remainingQty -= $usedQty;
        }

        if ($remainingQty > 0 && $purchaseItems->isNotEmpty()) {
            $lastPi = $purchaseItems->last();
            if ($product->unit && $product->unit->related_unit == null) {
                $totalCost += $remainingQty * $lastPi->rate;
            } else {
                $totalCost += ($remainingQty / $factor) * $lastPi->rate;
            }
        }

        $ii->pur_subtotal = $totalCost;
        $ii->save();
    }
}

/**
 * Resolve a scanned barcode (which may be a variation barcode = product_barcode + variation_id)
 * back to the parent product ID and optional variation ID.
 *
 * Returns: ['product_id' => int|null, 'variation_id' => int|null, 'product' => Product|null]
 */
if (!function_exists('resolveProductAndVariationFromBarcode')) {
    function resolveProductAndVariationFromBarcode($scannedCode)
    {
        $scannedCode = trim($scannedCode);

        // 1. First try exact match on product barcode
        $product = \App\Models\Product::where('barcode', $scannedCode)->first();
        if ($product) {
            return [
                'product_id'   => $product->id,
                'variation_id' => null,
                'product'      => $product,
            ];
        }

        // 2. Try to parse as concatenated barcode: product_barcode + variation_id
        if (is_numeric($scannedCode) && strlen($scannedCode) >= 3) {
            $candidates = \App\Models\Product::whereNotNull('barcode')
                ->where('status', 1)
                ->whereRaw('? LIKE CONCAT(barcode, "%")', [$scannedCode])
                ->get(['id', 'barcode']);

            foreach ($candidates as $candidate) {
                $base = (string) $candidate->barcode;
                if ($base === '' || strpos($scannedCode, $base) !== 0) {
                    continue;
                }
                $suffix = substr($scannedCode, strlen($base));
                if (!is_numeric($suffix) || $suffix === '') {
                    continue;
                }
                $variationId = (int) $suffix;
                $variationExists = \App\Models\ProductVariation::where('id', $variationId)
                    ->where('product_id', $candidate->id)
                    ->exists();
                if ($variationExists) {
                    return [
                        'product_id'   => $candidate->id,
                        'variation_id' => $variationId,
                        'product'      => $candidate,
                    ];
                }
            }
        }

        return ['product_id' => null, 'variation_id' => null, 'product' => null];
    }
}

if (!function_exists('zatca_qr_code')) {
    /**
     * Generate ZATCA Phase-1 Base64 TLV string for QR Code
     *
     * @param string $sellerName Business Name
     * @param string $vatNumber 15-digit VAT Number
     * @param string|\DateTimeInterface $timestamp Invoice Timestamp
     * @param float|string $totalAmount Invoice Total (including VAT)
     * @param float|string $vatAmount VAT/Tax Amount
     * @return string Base64 string
     */
    function zatca_qr_code($sellerName, $vatNumber, $timestamp, $totalAmount, $vatAmount)
    {
        return \App\Services\ZatcaService::generateBase64Qr(
            $sellerName,
            $vatNumber,
            $timestamp,
            $totalAmount,
            $vatAmount
        );
    }
}

if (!function_exists('autoPayInvoiceDue')) {
    /**
     * Auto clear due for an invoice when courier delivers the product or when user clears due manually
     *
     * @param \App\Models\Invoice $invoice
     * @param int|null $bankId
     * @param string|null $paymentDate
     * @return bool
     */
    function autoPayInvoiceDue($invoice, $bankId = null, $paymentDate = null)
    {
        if (!$invoice || $invoice->total_due <= 0 || $invoice->status == 2) {
            return false;
        }

        if (!$bankId) {
            $defaultBank = \App\Models\BankAccount::where('status', 1)->first();
            $bankId = $defaultBank ? $defaultBank->id : 1;
        }

        $transDate = $paymentDate ?: \Illuminate\Support\Carbon::now()->format('Y-m-d');
        $dueAmount = (float) $invoice->total_due;

        $invoice->total_paid = (float) $invoice->total_paid + $dueAmount;
        $invoice->due_pay = (float) $invoice->due_pay + $dueAmount;
        $invoice->total_due = 0.00;
        $invoice->status = 1; // Mark as paid

        \Illuminate\Support\Facades\DB::transaction(function () use ($invoice, $dueAmount, $bankId, $transDate) {
            $invoice->save();

            // 1. Create Bank Transaction (Deposit)
            $bank_transaction = new \App\Models\BankTransaction();
            $bank_transaction->trans_type = 'deposit';
            $bank_transaction->pay_type = 'duepay';
            $bank_transaction->branch_id = $invoice->branch_id;
            $bank_transaction->date = $transDate;
            $bank_transaction->bank_id = $bankId;
            $bank_transaction->invoice_id = $invoice->id;
            $bank_transaction->amount = $dueAmount;
            $bank_transaction->created_by = auth()->id() ?? $invoice->created_by ?? 1;
            $bank_transaction->save();

            // 2. Create Customer Transaction (Received from Customer)
            $transaction = new \App\Models\Transaction();
            $transaction->transaction_type = 'Received from Customer';
            $transaction->branch_id = $invoice->branch_id;
            $transaction->date = $transDate;
            $transaction->bank_id = $bankId;
            $transaction->invoice_id = $invoice->id;
            $transaction->customer_id = $invoice->customer_id;
            $transaction->debit = null;
            $transaction->credit = $dueAmount;
            $transaction->created_by = auth()->id() ?? $invoice->created_by ?? 1;
            $transaction->save();
        });

        logActivity('Courier Due Payment', "Due paid {$dueAmount} for invoice #{$invoice->invoice_no}", $invoice);
        return true;
    }
}

if (!function_exists('syncInvoiceCourierStatusAndAutoPay')) {
    /**
     * Sync courier status for an invoice and auto pay due if delivered
     *
     * @param \App\Models\Invoice $invoice
     * @return bool Returns true if due was auto paid
     */
    function syncInvoiceCourierStatusAndAutoPay($invoice)
    {
        if (!$invoice || $invoice->total_due <= 0 || $invoice->status == 2) {
            return false;
        }

        $deliveredStatuses = [
            'delivered',
            'delivered approval pending',
            'delivered_approval_pending',
            'delivery completed',
            'delivery_completed',
            'completed'
        ];

        // 1. Check if DB order_status is already delivered
        if (!empty($invoice->order_status)) {
            $normalizedDbStatus = strtolower(trim(str_replace(['_', '-'], ' ', $invoice->order_status)));
            if (in_array($normalizedDbStatus, $deliveredStatuses) || str_contains($normalizedDbStatus, 'delivered')) {
                return autoPayInvoiceDue($invoice);
            }
        }

        // 2. Fetch live status if consignment_id is present
        if (!empty($invoice->consignment_id)) {
            $cType = strtolower(trim($invoice->courier_type ?? ''));
            $fetchedStatus = null;

            if ($cType == 'pathao') {
                $token = getPathaoAccessToken();
                if ($token) {
                    $summary = getOrderSummary($invoice->consignment_id, $token);
                    $fetchedStatus = $summary['data']['order_status'] ?? null;
                }
            } else {
                // Steadfast or default
                $summary = status($invoice->consignment_id);
                $fetchedStatus = $summary['delivery_status'] ?? null;
            }

            if ($fetchedStatus) {
                $invoice->order_status = $fetchedStatus;
                $invoice->save();

                $normalizedStatus = strtolower(trim(str_replace(['_', '-'], ' ', $fetchedStatus)));

                if (in_array($normalizedStatus, $deliveredStatuses) || str_contains($normalizedStatus, 'delivered')) {
                    return autoPayInvoiceDue($invoice);
                }
            }
        }

        return false;
    }
}

if (!function_exists('is_vat_enabled')) {
    /**
     * Check if VAT / Tax is enabled in Settings (Business Settings or SuperAdmin .env)
     *
     * @return bool
     */
    function is_vat_enabled()
    {
        $setting = function_exists('get_setting') ? get_setting('vat_include') : null;
        if ($setting !== null && $setting !== '') {
            return in_array(strtolower(trim($setting)), ['yes', '1', 'include', 'true', 'on']);
        }
        return in_array(strtolower(trim(env('APP_VAT', 'no'))), ['yes', '1', 'include', 'true', 'on']);
    }
}

if (!function_exists('is_warranty_enabled')) {
    /**
     * Check if Warranty is enabled
     *
     * @return bool
     */
    function is_warranty_enabled()
    {
        return in_array(strtolower(trim(env('APP_WARRANTY', 'no'))), ['yes', '1', 'true', 'on']);
    }
}

if (!function_exists('is_online_enabled')) {
    /**
     * Check if Online / E-Commerce Channel is enabled (Business Settings or SuperAdmin .env)
     *
     * @return bool
     */
    function is_online_enabled()
    {
        $env = env('APP_ONLINE');
        if ($env !== null && $env !== '') {
            return in_array(strtolower(trim((string)$env)), ['yes', '1', 'true', 'on']);
        }
        $setting = function_exists('get_setting') ? get_setting('app_online') : null;
        if ($setting !== null && $setting !== '') {
            return in_array(strtolower(trim((string)$setting)), ['yes', '1', 'true', 'on']);
        }
        return true;
    }
}


if (!function_exists('is_hide_customer_dates')) {
    /**
     * Check if Customer Birth Date and Anniversary Date should be hidden
     *
     * @return bool
     */
    function is_hide_customer_dates()
    {
        return strtolower(trim(env('HIDE_CUSTOMER_DATES', 'no'))) === 'yes';
    }
}

if (!function_exists('is_branch_switch_enabled')) {
    /**
     * Check if Branch Switching is enabled globally
     *
     * @return bool
     */
    function is_branch_switch_enabled()
    {
        $val = env('APP_BRANCH_SWITCH', 'yes');
        return strtolower(trim((string)$val)) !== 'no';
    }
}

if (!function_exists('get_active_shop_slug')) {
    /**
     * Get active shop slug for the current logged in merchant / tenant
     */
    function get_active_shop_slug(): string
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->tenant && !empty($user->tenant->domain_slug)) {
                return (string)$user->tenant->domain_slug;
            }
            if (!empty($user->tenant_id)) {
                $slug = \Illuminate\Support\Facades\DB::table('saas_tenants')->where('id', $user->tenant_id)->value('domain_slug');
                if (!empty($slug)) {
                    return (string)$slug;
                }
            }
            if ($user->branch && !empty($user->branch->name)) {
                return \Illuminate\Support\Str::slug($user->branch->name);
            }
            if (!empty($user->name)) {
                return \Illuminate\Support\Str::slug($user->name);
            }
        }

        return 'demo-store';
    }
}

if (!function_exists('get_content_page')) {
    /**
     * Get dynamic ContentPage model for the active tenant/storefront
     *
     * @param string $pageKey
     * @param int|null $tenantId
     * @return \App\Models\ContentPage|null
     */
    function get_content_page(string $pageKey, $tenantId = null)
    {
        try {
            if ($tenantId === null) {
                if (auth()->check() && !empty(auth()->user()->tenant_id)) {
                    $tenantId = auth()->user()->tenant_id;
                } elseif (class_exists(\App\Services\TenantManager::class)) {
                    $t = \App\Services\TenantManager::getTenant();
                    if ($t && $t->id != 1) {
                        $tenantId = $t->id;
                    }
                }
            }

            return \App\Models\ContentPage::getPage($pageKey, $tenantId);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

if (!function_exists('can_manage_frontend_mode')) {
    /**
     * Check if current user has permission to manage frontend landing mode (SuperAdmin, Admin, or User ID 1)
     */
    function can_manage_frontend_mode(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $user = auth()->user();

        // 1. Direct ID / Role ID checks (1 = Admin/Owner, 2 = Super Admin)
        if ($user->id == 1 || $user->role_id == 1 || $user->role_id == 2) {
            return true;
        }

        // 2. Model method checks
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return true;
        }
        if (method_exists($user, 'isAdminOrSuperAdmin') && $user->isAdminOrSuperAdmin()) {
            return true;
        }

        // 3. Role slug check
        if ($user->role && in_array(strtolower(trim((string)$user->role->slug)), ['superadmin', 'super-admin', 'super_admin', 'admin', 'administrator'])) {
            return true;
        }

        return false;
    }
}

if (!function_exists('is_frontend_landing_disabled')) {
    /**
     * Check if Public Frontend / SaaS Landing Page is disabled (Direct Login Only Mode for Subdomains/Clients)
     *
     * @return bool
     */
    function is_frontend_landing_disabled(): bool
    {
        // 1. Check session override if present (instant feedback)
        if (session()->has('frontend_landing_disabled_override')) {
            $val = session('frontend_landing_disabled_override');
            if ($val !== null && $val !== '') {
                return in_array(strtolower(trim((string)$val)), ['yes', '1', 'true', 'on', 'disabled']);
            }
        }

        try {
            $setting = \Illuminate\Support\Facades\DB::table('business_settings')
                ->where('type', 'disable_frontend_landing')
                ->value('value');

            if ($setting !== null && $setting !== '') {
                return in_array(strtolower(trim((string)$setting)), ['yes', '1', 'true', 'on', 'disabled']);
            }
        } catch (\Throwable $e) {}

        try {
            $setting = function_exists('get_setting') ? get_setting('disable_frontend_landing') : null;
            if ($setting !== null && $setting !== '') {
                return in_array(strtolower(trim((string)$setting)), ['yes', '1', 'true', 'on', 'disabled']);
            }
        } catch (\Throwable $e) {}

        $env = env('DISABLE_FRONTEND_LANDING', null);
        if ($env !== null && $env !== '') {
            return in_array(strtolower(trim((string)$env)), ['yes', '1', 'true', 'on', 'disabled']);
        }

        return false;
    }
}

if (!function_exists('is_rack_enabled')) {
    /**
     * Check if Rack Management System is enabled globally
     *
     * @return bool
     */
    function is_rack_enabled()
    {
        return strtolower(trim((string)env('APP_RACK', 'no'))) === 'yes';
    }
}

if (!function_exists('is_unit_enabled')) {
    /**
     * Check if Unit management is enabled.
     * Defaults to true ('yes') unless explicitly set to 'no'.
     *
     * @return bool
     */
    function is_unit_enabled()
    {
        return strtolower(trim((string)env('APP_UNIT', 'yes'))) !== 'no';
    }
}

if (!function_exists('is_invoice_qr_enabled')) {
    /**
     * Check if QR code on invoice printouts is enabled.
     * Defaults to true ('yes') unless explicitly set to 'no' in env (APP_QR_CODE) or business settings (inv_qr_code).
     *
     * @return bool
     */
    function is_invoice_qr_enabled()
    {
        $setting = function_exists('get_setting') ? get_setting('app_qr_code') : null;
        if ($setting !== null && $setting !== '') {
            return in_array(strtolower(trim((string)$setting)), ['yes', '1', 'true', 'on']);
        }

        $invQr = function_exists('get_setting') ? get_setting('inv_qr_code') : null;
        if ($invQr !== null && $invQr !== '') {
            return in_array(strtolower(trim((string)$invQr)), ['yes', '1', 'true', 'on']);
        }

        $env = env('APP_QR_CODE');
        if ($env !== null && $env !== '') {
            return in_array(strtolower(trim((string)$env)), ['yes', '1', 'true', 'on']);
        }

        return false;
    }
}

if (!function_exists('is_loyalty_enabled')) {
    /**
     * Check if Customer Loyalty Rewards module is enabled globally via SuperAdmin (.env / settings)
     *
     * @return bool
     */
    function is_loyalty_enabled()
    {
        $env = env('APP_LOYALTY');
        if ($env !== null && $env !== '') {
            return in_array(strtolower(trim((string)$env)), ['yes', '1', 'true', 'on']);
        }
        $setting = function_exists('get_setting') ? get_setting('app_loyalty') : null;
        if ($setting !== null && $setting !== '') {
            return in_array(strtolower(trim((string)$setting)), ['yes', '1', 'true', 'on']);
        }
        return false;
    }
}

if (!function_exists('get_loyalty_settings')) {
    /**
     * Get configured loyalty settings with defaults
     *
     * @return array
     */
    function get_loyalty_settings()
    {
        $spendAmount = (float)(get_setting('loyalty_spend_amount') ?: 100);
        $earnPoints  = (float)(get_setting('loyalty_earn_points') ?: 1);
        $pointValue  = (float)(get_setting('loyalty_point_value') ?: 0.75);
        $minRedeem   = (float)(get_setting('loyalty_min_redeem') ?: 0);
        $maxPercent  = (float)(get_setting('loyalty_max_percent') ?: 100);
        $status      = get_setting('loyalty_status') ?: 'active';

        return [
            'spend_amount' => $spendAmount > 0 ? $spendAmount : 100,
            'earn_points'  => $earnPoints > 0 ? $earnPoints : 1,
            'point_value'  => $pointValue > 0 ? $pointValue : 0.75,
            'min_redeem'   => $minRedeem >= 0 ? $minRedeem : 0,
            'max_percent'  => $maxPercent > 0 ? $maxPercent : 100,
            'status'       => $status === 'inactive' ? 'inactive' : 'active',
            'is_active'    => is_loyalty_enabled() && $status !== 'inactive',
        ];
    }
}

if (!function_exists('isImeiRepurchased')) {
    /**
     * Check if a sold IMEI for a product has been repurchased.
     *
     * An IMEI is considered repurchased if:
     * 1. It is currently active in stock (status = 1 in serial_numbers).
     * 2. Or there exists a serial_numbers / purchase entry for this IMEI created after the invoice was made.
     *
     * @param int $productId
     * @param string $imei
     * @param \App\Models\Invoice|int|null $invoice
     * @return bool
     */
    function isImeiRepurchased($productId, $imei, $invoice = null)
    {
        $imei = trim((string) $imei);
        if ($imei === '') {
            return false;
        }

        // 1. Is the IMEI currently in stock? (status = 1)
        $inStock = \App\Models\SerialNumber::where('product_id', $productId)
            ->where('serial', $imei)
            ->where('status', 1)
            ->exists();
        if ($inStock) {
            return true;
        }

        // 2. If an invoice is provided, check if a newer purchase or serial was created after this invoice
        if ($invoice) {
            if (is_numeric($invoice)) {
                $invoice = \App\Models\Invoice::find($invoice);
            }

            if ($invoice && $invoice->created_at) {
                // Check if any SerialNumber was created after this invoice
                $newerSerial = \App\Models\SerialNumber::where('product_id', $productId)
                    ->where('serial', $imei)
                    ->where('created_at', '>', $invoice->created_at)
                    ->exists();
                if ($newerSerial) {
                    return true;
                }

                // Check if any PurchaseItem was created after this invoice with this IMEI
                $newerPurchase = \App\Models\PurchaseItem::where('product_id', $productId)
                    ->where('created_at', '>', $invoice->created_at)
                    ->where(function ($q) use ($imei) {
                        $q->where('imei', $imei)
                          ->orWhere('imei', 'like', "%{$imei}%");
                    })
                    ->exists();
                if ($newerPurchase) {
                    return true;
                }
            }
        }

        return false;
    }
}

if (!function_exists('invoiceHasRepurchasedImeis')) {
    /**
     * Check if an invoice contains any IMEI that has been repurchased.
     *
     * @param \App\Models\Invoice|int $invoice
     * @return array Array of repurchased IMEI strings (empty if none)
     */
    function invoiceHasRepurchasedImeis($invoice)
    {
        if (is_numeric($invoice)) {
            $invoice = \App\Models\Invoice::with('invoiceItems.product')->find($invoice);
        }
        if (!$invoice) {
            return [];
        }

        $repurchased = [];
        $items = $invoice->invoiceItems ?? \App\Models\InvoiceItem::where('invoice_id', $invoice->id)->get();

        foreach ($items as $item) {
            if (empty($item->imei)) {
                continue;
            }
            $imeis = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $item->imei)));
            foreach ($imeis as $imei) {
                if (isImeiRepurchased($item->product_id, $imei, $invoice)) {
                    $repurchased[] = $imei;
                }
            }
        }

        return array_values(array_unique($repurchased));
    }
}

if (!function_exists('get_scoped_branch_ids')) {
    /**
     * Get array of branch IDs that the authenticated user is allowed to access.
     * Empty array means platform superadmin with unrestricted multi-branch visibility.
     */
    function get_scoped_branch_ids(): array
    {
        $user = auth()->user();
        if (!$user) {
            return [1];
        }
        return $user->getScopedBranchIds();
    }
}

if (!function_exists('get_valid_branch_product_ids')) {
    /**
     * Get all valid product IDs belonging strictly to a specific branch and its tenant/merchant.
     * Prevents cross-merchant and cross-branch product visibility leakage in POS and Inventory.
     *
     * @param int|null $branchId
     * @return array<int>
     */
    function get_valid_branch_product_ids($branchId = null): array
    {
        $user = auth()->user();
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? get_scoped_branch_ids() : [];
        $isGlobalSuperAdmin = empty($scopedBranchIds) && $user && ($user->isSuperAdmin() || (int)$user->id === 1);

        if (!$isGlobalSuperAdmin && !empty($scopedBranchIds)) {
            $targetBranchId = (int)($branchId ?: (session('branch_filter_id') ?: ($scopedBranchIds[0] ?? 1)));
            if (!in_array($targetBranchId, array_map('intval', $scopedBranchIds), true)) {
                $targetBranchId = (int)$scopedBranchIds[0];
            }
            $allowedBranchIds = $scopedBranchIds;
        } else {
            $userBranchId = $user ? (int)$user->branch_id : 1;
            $targetBranchId = (int)($branchId ?: (session('branch_filter_id') ?: ($userBranchId ?: 1)));
            $allowedBranchIds = $targetBranchId > 0 ? [$targetBranchId] : [1];
        }

        // 1. Products assigned to these authorized branches
        $assignedProductIds = \App\Models\BranchProduct::whereIn('branch_id', $allowedBranchIds)
            ->pluck('product_id')
            ->toArray();

        // 2. Products purchased in these authorized branches
        $purchasedProductIds = \App\Models\PurchaseItem::whereIn('branch_id', $allowedBranchIds)
            ->pluck('product_id')
            ->toArray();

        // 3. Products transferred to these authorized branches
        $transferredProductIds = \App\Models\TransferItem::whereIn('to_branch_id', $allowedBranchIds)
            ->where('status', 1)
            ->pluck('product_id')
            ->toArray();

        // 4. Products created within tenant or authorized branches
        $tenantId = $user?->tenant_id;
        $tenantUserIds = \App\Models\User::when(!empty($tenantId), function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId);
        })->when(empty($tenantId), function ($q) use ($allowedBranchIds) {
            $q->whereIn('branch_id', $allowedBranchIds);
        })->pluck('id')->toArray();

        $createdProductIds = !empty($tenantUserIds)
            ? \App\Models\Product::whereIn('created_by', $tenantUserIds)->pluck('id')->toArray()
            : [];

        $allProductIds = array_values(array_unique(array_filter(array_merge(
            $assignedProductIds,
            $purchasedProductIds,
            $transferredProductIds,
            $createdProductIds
        ))));

        // Enforce BelongsToTenant scope: strip out any product belonging to another tenant
        return \App\Models\Product::whereIn('id', $allProductIds)->pluck('id')->map(fn($id) => (int)$id)->toArray();
    }
}

if (!function_exists('is_weight_scale_enabled')) {
    /**
     * Determine if digital weighing scale barcode scanning is enabled.
     */
    function is_weight_scale_enabled(): bool
    {
        return env('APP_WEIGHT_SCALE') == 'yes' || get_setting('app_weight_scale') == 'yes';
    }
}

if (!function_exists('is_storefront_online_enabled')) {
    /**
     * Determine if online storefront / website channel is active and enabled.
     * Returns false if online is disabled, frontend is in login-only mode,
     * or content module is hidden in SuperAdmin settings.
     */
    function is_storefront_online_enabled(): bool
    {
        if (function_exists('is_online_enabled') && !is_online_enabled()) {
            return false;
        }

        if (function_exists('is_frontend_landing_disabled') && is_frontend_landing_disabled()) {
            return false;
        }

        $hiddenModules = json_decode(function_exists('get_setting') ? get_setting('hidden_sidebar_modules') : '[]', true) ?: [];
        if (in_array('content_module', $hiddenModules)) {
            return false;
        }

        return true;
    }
}

if (!function_exists('is_ssl_enabled_for_branch')) {
    /**
     * Check if SuperAdmin has granted SSLCommerz Payment Gateway permission for this merchant/branch.
     * Only merchants with explicit permission granted by SuperAdmin are allowed to use SSLCommerz.
     *
     * @param int|null $branchId
     * @return bool
     */
    function is_ssl_enabled_for_branch($branchId = null): bool
    {
        if (empty($branchId) && auth()->check()) {
            $branchId = auth()->user()->branch_id;
        }

        if (empty($branchId)) {
            $branchId = session('branch_filter_id') ?? 1;
        }

        if (empty($branchId)) {
            return false;
        }

        $branch = \App\Models\Branch::withoutGlobalScopes()->find($branchId);
        if (!$branch) {
            return false;
        }

        // 1. Direct branch-level permission granted by SuperAdmin
        if ((int)$branch->ssl_permission === 1) {
            return true;
        }

        // 2. Tenant-level permission (if branch belongs to a SaaS merchant company)
        if (!empty($branch->tenant_id)) {
            $tenant = \App\Models\SaasTenant::find($branch->tenant_id);
            if ($tenant && (int)$tenant->ssl_permission === 1) {
                return true;
            }
            return false;
        }

        // 3. Store Owner / Non-tenant branches (e.g. Supershop, Head Office):
        // Automatically enable if SSLCommerz credentials exist in branch or global .env
        $globalStore = config('sslcommerz.store_id');
        if (!empty($branch->ssl_store_id) || (!empty($globalStore) && $globalStore !== '')) {
            return true;
        }

        return false;
    }
}

if (!function_exists('get_ssl_config_for_branch')) {
    /**
     * Resolve SSLCommerz store credentials for a specific merchant branch.
     * Uses merchant's custom store credentials if provided; otherwise falls back to system global config.
     *
     * @param int|null $branchId
     * @return array
     */
    function get_ssl_config_for_branch($branchId = null): array
    {
        $branch = !empty($branchId) ? \App\Models\Branch::withoutGlobalScopes()->find($branchId) : null;
        $tenant = ($branch && !empty($branch->tenant_id)) ? \App\Models\SaasTenant::find($branch->tenant_id) : null;

        $storeId = !empty($branch?->ssl_store_id) ? $branch->ssl_store_id : (!empty($tenant?->ssl_store_id) ? $tenant->ssl_store_id : config('sslcommerz.store_id', 'testbox'));
        $storePassword = !empty($branch?->ssl_store_password) ? $branch->ssl_store_password : (!empty($tenant?->ssl_store_password) ? $tenant->ssl_store_password : config('sslcommerz.store_password', 'qwerty'));
        $mode = !empty($branch?->ssl_mode) ? $branch->ssl_mode : (!empty($tenant?->ssl_mode) ? $tenant->ssl_mode : config('sslcommerz.mode', 'sandbox'));

        return [
            'store_id' => trim($storeId),
            'store_password' => trim($storePassword),
            'mode' => in_array(strtolower(trim($mode)), ['live', 'production']) ? 'live' : 'sandbox',
        ];
    }
}

if (!function_exists('can_download_mobile_app')) {
    /**
     * Determine whether the currently authenticated user has permission to download the mobile app.
     * SuperAdmin and primary owner (id == 1) always have permission.
     * Other merchants/users require explicit 'mobile-app.download' permission assigned via Roles & Permissions or Custom Permissions.
     */
    function can_download_mobile_app(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $user = auth()->user();

        // 1. Super Admin and primary owner (id == 1) always have unconditional access
        if ($user->isSuperAdmin() || $user->id == 1) {
            return true;
        }

        // 2. Check if user or role has the 'mobile-app.download' permission
        return check_permission('mobile-app.download');
    }
}

if (!function_exists('is_pos_default_catalog_enabled')) {
    /**
     * Check if product visual catalog should be displayed by default on POS page load.
     * When true ('yes'), catalog displays by default on load.
     * When false ('no'), POS loads in full-width cart view, and catalog only shows when toggled on via button.
     *
     * @return bool
     */
    function is_pos_default_catalog_enabled(): bool
    {
        $db = function_exists('get_setting') ? get_setting('app_pos_default_catalog') : null;
        if ($db !== null && $db !== '') {
            return strtolower(trim((string)$db)) === 'yes';
        }
        return strtolower(trim((string)env('APP_POS_DEFAULT_CATALOG', 'no'))) === 'yes';
    }
}
