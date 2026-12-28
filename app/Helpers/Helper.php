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
            $activeTenantId = null;
            if (auth()->check()) {
                $tId = auth()->user()->tenant_id ?? session('saas_active_tenant_id');
                if (!empty($tId)) {
                    $activeTenantId = (int) $tId;
                }
            }

            static $bsHasTenantCol = null;
            if ($bsHasTenantCol === null) {
                try {
                    $bsHasTenantCol = \Illuminate\Support\Facades\Schema::hasColumn('business_settings', 'tenant_id');
                } catch (\Throwable $e) {
                    $bsHasTenantCol = false;
                }
            }

            $val = "";
            if ($bsHasTenantCol) {
                if ($activeTenantId !== null) {
                    $tenantSettings = Cache::remember('business_settings_t' . $activeTenantId, 86400, function () use ($activeTenantId) {
                        return BusinessSetting::where('tenant_id', $activeTenantId)->get();
                    });
                    $tSetting = $tenantSettings ? $tenantSettings->where('type', $key)->first() : null;
                    if ($tSetting !== null && $tSetting->value !== null && $tSetting->value !== '') {
                        $val = $tSetting->value;
                    }
                }
                if ($val === "") {
                    $globalSettings = Cache::remember('business_settings_t0', 86400, function () {
                        return BusinessSetting::whereNull('tenant_id')->get();
                    });
                    $gSetting = $globalSettings ? $globalSettings->where('type', $key)->first() : null;
                    $val = $gSetting?->value ?? "";
                }
            } else {
                $settings = Cache::remember('business_settings', 86400, function () {
                    return BusinessSetting::all();
                });
                $setting = $settings ? $settings->where('type', $key)->first() : null;
                $val = $setting?->value ?? "";
            }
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

//invoiced_qty
if (!function_exists('invoiced_qty')) {
    function invoiced_qty($product)
    {
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['invoiced'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['invoiced'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['returned'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['returned'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['return_pur'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['return_pur'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['transfer_out'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['transfer_out'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['transfer_in'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['transfer_in'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['damaged'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['damaged'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['adjust_in'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['adjust_in'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['adjust_out'][(int) $product->id])) {
                [$m, $s] = $GLOBALS['__stock_batch_cache'][$bKey]['adjust_out'][(int) $product->id];
                return format_product_qty_from_sums($product, $m, $s);
            }
        }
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
        if ($product && $product->is_service == 0) {
            $user = auth()->user();
            $bId = ($user && $user->branch_id == 1) ? session('branch_filter_id', null) : ($user?->branch_id ?? null);
            $bKey = $bId ? (string) (int) $bId : 'all';
            if ((!$user || ($user->fake_sale_percentage ?? 0) <= 0) && isset($GLOBALS['__stock_batch_cache'][$bKey]['purchase'][(int) $product->id])) {
                $row = $GLOBALS['__stock_batch_cache'][$bKey]['purchase'][(int) $product->id];
                return format_product_qty_from_sums($product, (float) $row->pur_main, (float) $row->pur_sub);
            }
        }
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

if (!function_exists('format_product_qty_from_sums')) {
    function format_product_qty_from_sums($product, float $mainSum, float $subSum): string
    {
        if (!$product || $product->is_service != 0) {
            return 'Service Product';
        }
        $unit = $product->unit;
        if (!$unit || $unit->related_unit == null) {
            return (float) $mainSum . ' ' . ($unit->name ?? 'pcs');
        }
        $factor = ($unit->related_value && $unit->related_value > 0) ? (float) $unit->related_value : 1;
        $totalSub = ($mainSum * $factor) + $subSum;
        $mQty = floor($totalSub / $factor);
        $sQty = fmod($totalSub, $factor);
        if ($sQty == 0) {
            return $mQty . ' ' . $unit->name;
        }
        return $mQty . ' ' . $unit->name . ' ' . $sQty . ' ' . $unit->related_unit->name;
    }
}

if (!function_exists('preload_product_stock_batch')) {
    /**
     * Batch-preload stock, unit cost, variation stock, and optional movement stats for many products
     * in ~4-10 grouped SQL queries total instead of N+1 queries per product row.
     */
    function preload_product_stock_batch(array $productIds, $branchId = null, bool $includeMovementStats = false): void
    {
        $productIds = array_values(array_unique(array_filter(array_map('intval', $productIds))));
        if (empty($productIds)) {
            return;
        }

        $user = auth()->user();
        // When fake_sale_percentage > 0, let per-row fake-sale filtering run as designed
        if ($user && ($user->fake_sale_percentage ?? 0) > 0) {
            return;
        }

        if ($branchId === null) {
            $userBranchId = $user ? $user->branch_id : null;
            $filterBranchId = session('branch_filter_id', null);
            $branchId = ($userBranchId == 1) ? $filterBranchId : $userBranchId;
        }
        $bKey = $branchId ? (string) (int) $branchId : 'all';

        if (!isset($GLOBALS['__stock_batch_cache'])) {
            $GLOBALS['__stock_batch_cache'] = [];
        }
        if (!isset($GLOBALS['__stock_batch_cache'][$bKey])) {
            $GLOBALS['__stock_batch_cache'][$bKey] = [
                'purchase' => [],
                'transfer_in_legacy' => [],
                'adjust_in' => [],
                'adjust_out' => [],
                'variations' => [],
                'movements_loaded' => false,
                'invoiced' => [],
                'returned' => [],
                'return_pur' => [],
                'transfer_out' => [],
                'transfer_in' => [],
                'damaged' => [],
            ];
        }

        $cache = &$GLOBALS['__stock_batch_cache'][$bKey];

        // 1. Purchase Items (active stock + FIFO unit cost + total purchased qty in 1 query!)
        $purQ = \Illuminate\Support\Facades\DB::table('purchase_items')
            ->selectRaw('product_id, SUM(stock_qty) as stock_sum, SUM(CASE WHEN stock_qty > 0 THEN stock_qty ELSE 0 END) as active_stock, SUM(CASE WHEN stock_qty > 0 THEN stock_qty * rate ELSE 0 END) as active_rate_val, SUM(main_qty) as all_main, SUM(COALESCE(sub_qty, 0)) as all_sub, SUM(COALESCE(actual_main, main_qty)) as pur_main, SUM(COALESCE(actual_sub, sub_qty, 0)) as pur_sub, SUM(subtotal) as all_subtotal')
            ->whereIn('product_id', $productIds)
            ->groupBy('product_id');
        if ($branchId) {
            $purQ->where('branch_id', (int) $branchId);
        }
        foreach ($productIds as $pid) {
            if (!isset($cache['purchase'][$pid])) {
                $cache['purchase'][$pid] = (object) ['stock_sum' => 0, 'active_stock' => 0, 'active_rate_val' => 0, 'all_main' => 0, 'all_sub' => 0, 'pur_main' => 0, 'pur_sub' => 0, 'all_subtotal' => 0];
            }
        }
        foreach ($purQ->get() as $row) {
            $cache['purchase'][(int) $row->product_id] = $row;
        }

        // 2. Legacy received transfers without Purchase row (1 query)
        $trLegQ = \Illuminate\Support\Facades\DB::table('transfer_items')
            ->selectRaw('product_id, SUM(main_qty) as m, SUM(COALESCE(sub_qty, 0)) as s')
            ->whereIn('product_id', $productIds)
            ->where('status', 1)
            ->whereNotExists(function ($sub) {
                $sub->select(\Illuminate\Support\Facades\DB::raw(1))
                    ->from('purchases')
                    ->whereColumn('purchases.transfer_id', 'transfer_items.transfer_id');
            })
            ->groupBy('product_id');
        if ($branchId) {
            $trLegQ->where('to_branch_id', (int) $branchId);
        }
        foreach ($productIds as $pid) {
            if (!isset($cache['transfer_in_legacy'][$pid])) {
                $cache['transfer_in_legacy'][$pid] = [0.0, 0.0];
            }
        }
        foreach ($trLegQ->get() as $row) {
            $cache['transfer_in_legacy'][(int) $row->product_id] = [(float) $row->m, (float) $row->s];
        }

        // 3. Adjust Stock In & Out (1 query for both!)
        $adjQ = \Illuminate\Support\Facades\DB::table('adjust_stock_items')
            ->selectRaw('product_id, SUM(CASE WHEN stock_status = 1 THEN main_qty ELSE 0 END) as in_m, SUM(CASE WHEN stock_status = 1 THEN COALESCE(sub_qty, 0) ELSE 0 END) as in_s, SUM(CASE WHEN stock_status = 0 THEN main_qty ELSE 0 END) as out_m, SUM(CASE WHEN stock_status = 0 THEN COALESCE(sub_qty, 0) ELSE 0 END) as out_s')
            ->whereIn('product_id', $productIds)
            ->groupBy('product_id');
        if ($branchId) {
            $adjQ->where('branch_id', (int) $branchId);
        }
        foreach ($productIds as $pid) {
            if (!isset($cache['adjust_in'][$pid])) {
                $cache['adjust_in'][$pid] = [0.0, 0.0];
                $cache['adjust_out'][$pid] = [0.0, 0.0];
            }
        }
        foreach ($adjQ->get() as $row) {
            $cache['adjust_in'][(int) $row->product_id] = [(float) $row->in_m, (float) $row->in_s];
            $cache['adjust_out'][(int) $row->product_id] = [(float) $row->out_m, (float) $row->out_s];
        }

        // 4. Variation stock (1 query)
        $varQ = \Illuminate\Support\Facades\DB::table('purchase_items')
            ->selectRaw('product_variation_id, SUM(stock_qty) as s')
            ->whereIn('product_id', $productIds)
            ->whereNotNull('product_variation_id')
            ->groupBy('product_variation_id');
        if ($branchId) {
            $varQ->where('branch_id', (int) $branchId);
        }
        foreach ($varQ->get() as $row) {
            $cache['variations'][(int) $row->product_variation_id] = (float) $row->s;
        }

        // 5. Optional Movement Stats for Stock Report (1 grouped query per table)
        if ($includeMovementStats) {
            $tables = [
                'invoiced'     => ['invoice_items', 'actual_main', 'actual_sub', 'branch_id', null],
                'returned'     => ['return_items', 'main_qty', 'sub_qty', 'branch_id', null],
                'return_pur'   => ['return_purchase_items', 'main_qty', 'sub_qty', 'branch_id', null],
                'damaged'      => ['damage_items', 'main_qty', 'sub_qty', 'branch_id', null],
                'transfer_out' => ['transfer_items', 'main_qty', 'sub_qty', 'from_branch_id', null],
                'transfer_in'  => ['transfer_items', 'main_qty', 'sub_qty', 'to_branch_id', ['status', 1]],
            ];

            foreach ($tables as $tKey => [$tbl, $mCol, $sCol, $bCol, $extraCond]) {
                foreach ($productIds as $pid) {
                    if (!isset($cache[$tKey][$pid])) {
                        $cache[$tKey][$pid] = [0.0, 0.0];
                    }
                }
                $q = \Illuminate\Support\Facades\DB::table($tbl)
                    ->selectRaw("product_id, SUM(COALESCE({$mCol}, 0)) as m, SUM(COALESCE({$sCol}, 0)) as s")
                    ->whereIn('product_id', $productIds)
                    ->groupBy('product_id');
                if ($branchId) {
                    $q->where($bCol, (int) $branchId);
                }
                if ($extraCond) {
                    $q->where($extraCond[0], $extraCond[1]);
                }
                foreach ($q->get() as $row) {
                    $cache[$tKey][(int) $row->product_id] = [(float) $row->m, (float) $row->s];
                }
            }
            $cache['movements_loaded'] = true;
        }
    }
}

if (!function_exists('product_fake_stock_val')) {
    function product_fake_stock_val($product, $branchId = null)
    {
        if (!$product || $product->is_service == 1) {
            return 0;
        }

        $user = auth()->user();
        if ($branchId === null) {
            $userBranchId   = $user ? $user->branch_id : null;
            $filterBranchId = session('branch_filter_id', null);
            $branchId = ($userBranchId == 1) ? $filterBranchId : $userBranchId;
        }

        $factor = ($product->unit && $product->unit->related_value) ? (float)$product->unit->related_value : 1;
        if ($factor <= 0) $factor = 1;

        $hasFakeSale = $user && ($user->fake_sale_percentage ?? 0) > 0;
        $bKey = $branchId ? (string) (int) $branchId : 'all';
        $pid = (int) $product->id;

        // O(1) Fast-path from preloaded batch cache (0 SQL queries!)
        if (!$hasFakeSale && isset($GLOBALS['__stock_batch_cache'][$bKey]['purchase'][$pid])) {
            $c = $GLOBALS['__stock_batch_cache'][$bKey];
            $actualStock = (float) $c['purchase'][$pid]->stock_sum;
            [$trM, $trS] = $c['transfer_in_legacy'][$pid] ?? [0.0, 0.0];
            [$inM, $inS] = $c['adjust_in'][$pid] ?? [0.0, 0.0];
            [$outM, $outS] = $c['adjust_out'][$pid] ?? [0.0, 0.0];
            $transInQty = ($trM * $factor) + $trS;
            $adjInQty = ($inM * $factor) + $inS;
            $adjOutQty = ($outM * $factor) + $outS;
            return max(0, (float) ($actualStock + $transInQty + $adjInQty - $adjOutQty));
        }

        // 1. Purchase Items
        $query = PurchaseItem::where('product_id', $product->id);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        $actualStock = (float) $query->sum('stock_qty');

        // 2. Transfer In (legacy received transfers that did NOT create a Purchase record — prevents double-counting)
        $transInQuery = TransferItem::where('product_id', $product->id)
            ->where('status', 1)
            ->whereNotExists(function ($sub) {
                $sub->select(\Illuminate\Support\Facades\DB::raw(1))
                    ->from('purchases')
                    ->whereColumn('purchases.transfer_id', 'transfer_items.transfer_id');
            });
        if ($branchId) {
            $transInQuery->where('to_branch_id', $branchId);
        }
        $transInItems = $transInQuery->get();
        $transInQty = $transInItems->sum(function ($item) use ($factor) {
            return ($item->main_qty * $factor) + ($item->sub_qty ?? 0);
        });

        // 3. Adjust In & Out (combined in 1 SQL query instead of 2)
        $adjRow = \Illuminate\Support\Facades\DB::table('adjust_stock_items')
            ->selectRaw('SUM(CASE WHEN stock_status = 1 THEN main_qty ELSE 0 END) as in_m, SUM(CASE WHEN stock_status = 1 THEN COALESCE(sub_qty, 0) ELSE 0 END) as in_s, SUM(CASE WHEN stock_status = 0 THEN main_qty ELSE 0 END) as out_m, SUM(CASE WHEN stock_status = 0 THEN COALESCE(sub_qty, 0) ELSE 0 END) as out_s')
            ->where('product_id', $product->id)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->first();
        $adjInQty = (((float) ($adjRow->in_m ?? 0)) * $factor) + (float) ($adjRow->in_s ?? 0);
        $adjOutQty = (((float) ($adjRow->out_m ?? 0)) * $factor) + (float) ($adjRow->out_s ?? 0);

        // 5. Invoices & Returns with Fake Sales — SKIP completely when fake_sale_percentage <= 0!
        $fakeDelta = 0.0;
        if ($hasFakeSale) {
            $invQuery = InvoiceItem::with('invoice')->where('product_id', $product->id);
            $retQuery = ReturnItem::with('return.invoice')->where('product_id', $product->id);
            if ($branchId) {
                $invQuery->where('branch_id', $branchId);
                $retQuery->where('branch_id', $branchId);
            }

            $allInvoices = $invQuery->get();
            $actualInvoiced = $allInvoices->sum(fn ($item) => ($item->main_qty * $factor) + ($item->sub_qty ?? 0));
            $fakeInvoiced = InvoiceItem::filterByFakeSale($allInvoices)->sum(fn ($item) => ($item->main_qty * $factor) + ($item->sub_qty ?? 0));

            $allReturns = $retQuery->get();
            $actualReturned = $allReturns->sum(fn ($item) => ($item->main_qty * $factor) + ($item->sub_qty ?? 0));
            $fakeReturned = ReturnItem::filterByFakeSale($allReturns)->sum(fn ($item) => ($item->main_qty * $factor) + ($item->sub_qty ?? 0));

            $fakeDelta = ($actualInvoiced - $fakeInvoiced) - ($actualReturned - $fakeReturned);
        }

        $fakeStock = $actualStock + $transInQty + $adjInQty - $adjOutQty + $fakeDelta;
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

        // O(1) Fast-path from preloaded batch cache (0 SQL queries!)
        $user = auth()->user();
        $effBranch = $branchId;
        if ($effBranch === null && $user) {
            $effBranch = ($user->branch_id == 1) ? session('branch_filter_id', null) : $user->branch_id;
        }
        $bKey = $effBranch ? (string) (int) $effBranch : 'all';
        $pid = (int) $product->id;
        if (isset($GLOBALS['__stock_batch_cache'][$bKey]['purchase'][$pid])) {
            $row = $GLOBALS['__stock_batch_cache'][$bKey]['purchase'][$pid];
            if ((float) $row->active_stock > 0) {
                return ((float) $row->active_rate_val / $factor) / (float) $row->active_stock;
            }
            $totalPurQty = (float) $row->all_main + ((float) $row->all_sub / $factor);
            if ($totalPurQty > 0 && (float) $row->all_subtotal > 0) {
                return ((float) $row->all_subtotal / $totalPurQty) / $factor;
            }
            return ((float) ($product->purchase_price ?? 0)) / $factor;
        }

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
        $user = auth()->user();
        $userBranchId = $user ? (int) $user->branch_id : 1;
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $filterBranchId = session('branch_filter_id', null);

        $account = BankAccount::find($bank_id);
        if (!$account) {
            return 0.0;
        }

        $txBranchIds = [];
        if (!empty($scopedBranchIds)) {
            $txBranchIds = ($filterBranchId && in_array((int) $filterBranchId, $scopedBranchIds, true))
                ? [(int) $filterBranchId]
                : $scopedBranchIds;
        } elseif ($filterBranchId) {
            $txBranchIds = [(int) $filterBranchId];
        }

        // Prevent shared default account (branch_id = NULL) opening balance from leaking into other tenants' branches
        $open_balance = 0.0;
        if (!empty($account->branch_id)) {
            if (empty($txBranchIds) || in_array((int) $account->branch_id, $txBranchIds, true)) {
                $open_balance = (float) $account->opening_balance;
            }
        } else {
            if (empty($txBranchIds) || in_array(1, $txBranchIds, true)) {
                $open_balance = (float) $account->opening_balance;
            }
        }

        $depQ = BankTransaction::where('trans_type', 'deposit')->where('bank_id', $bank_id);
        $witQ = BankTransaction::where('trans_type', 'withdraw')->where('bank_id', $bank_id);
        $fromQ = BankTransaction::where('trans_type', 'transfer')->where('from_bank_id', $bank_id);
        $toQ = BankTransaction::where('trans_type', 'transfer')->where('to_bank_id', $bank_id);

        if (!empty($txBranchIds)) {
            $depQ->whereIn('branch_id', $txBranchIds);
            $witQ->whereIn('branch_id', $txBranchIds);
            $fromQ->whereIn('branch_id', $txBranchIds);
            $toQ->whereIn('branch_id', $txBranchIds);
        }

        $deposit = (float) $depQ->sum('amount');
        $withdraw = (float) $witQ->sum('amount');
        $from_transfer = (float) $fromQ->sum('amount');
        $to_transfer = (float) $toQ->sum('amount');

        return (float) ($open_balance + $to_transfer + $deposit) - (float) ($withdraw + $from_transfer);
    }
}

if (!function_exists('date_current_balance')) {
    function date_current_balance($bank_id, $date)
    {
        $user = auth()->user();
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $filterBranchId = session('branch_filter_id', null);

        $account = BankAccount::find($bank_id);
        if (!$account) {
            return 0.0;
        }

        $txBranchIds = [];
        if (!empty($scopedBranchIds)) {
            $txBranchIds = ($filterBranchId && in_array((int) $filterBranchId, $scopedBranchIds, true))
                ? [(int) $filterBranchId]
                : $scopedBranchIds;
        } elseif ($filterBranchId) {
            $txBranchIds = [(int) $filterBranchId];
        }

        $open_balance = 0.0;
        if (!empty($account->branch_id)) {
            if (empty($txBranchIds) || in_array((int) $account->branch_id, $txBranchIds, true)) {
                $open_balance = (float) $account->opening_balance;
            }
        } else {
            if (empty($txBranchIds) || in_array(1, $txBranchIds, true)) {
                $open_balance = (float) $account->opening_balance;
            }
        }

        $depQ = BankTransaction::where('trans_type', 'deposit')->where('bank_id', $bank_id)->where('date', '=', $date);
        $witQ = BankTransaction::where('trans_type', 'withdraw')->where('bank_id', $bank_id)->where('date', '=', $date);
        $fromQ = BankTransaction::where('trans_type', 'transfer')->where('from_bank_id', $bank_id)->where('date', '=', $date);
        $toQ = BankTransaction::where('trans_type', 'transfer')->where('to_bank_id', $bank_id)->where('date', '=', $date);

        if (!empty($txBranchIds)) {
            $depQ->whereIn('branch_id', $txBranchIds);
            $witQ->whereIn('branch_id', $txBranchIds);
            $fromQ->whereIn('branch_id', $txBranchIds);
            $toQ->whereIn('branch_id', $txBranchIds);
        }

        $deposit = (float) $depQ->sum('amount');
        $withdraw = (float) $witQ->sum('amount');
        $from_transfer = (float) $fromQ->sum('amount');
        $to_transfer = (float) $toQ->sum('amount');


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
    $user = auth()->user();
    $userBranchId = $user ? $user->branch_id : 1;
    $filterBranchId = session('branch_filter_id', $userBranchId);
    $effBranch = ($userBranchId == 1) ? $filterBranchId : $userBranchId;
    $bKey = $effBranch ? (string) (int) $effBranch : 'all';
    if (isset($GLOBALS['__stock_batch_cache'][$bKey]['variations']) && array_key_exists((int) $variation, $GLOBALS['__stock_batch_cache'][$bKey]['variations'])) {
        return (float) $GLOBALS['__stock_batch_cache'][$bKey]['variations'][(int) $variation];
    }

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
    $user = auth()->user();
    $tenantKey = $user && !empty($user->tenant_id)
        ? ('t' . (int) $user->tenant_id)
        : ('b' . (int) (session('branch_filter_id') ?: ($user?->branch_id ?: 1)));
    return Cache::remember('pathao_access_token_' . $tenantKey, 3600, function () {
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
