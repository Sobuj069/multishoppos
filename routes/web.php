<?php

use App\Models\Customer;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\OthersController;
use App\Http\Controllers\PathaoController;
use App\Http\Controllers\OwnershipController;
use App\Http\Controllers\Backend\PDFController;
use App\Http\Controllers\Backend\SmsController;
use App\Http\Controllers\Backend\SizeController;
use App\Http\Controllers\Backend\UnitController;
use App\Http\Controllers\Backend\UsedController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\RackController;
use App\Http\Controllers\Backend\PlatformController;
use App\Http\Controllers\Backend\MarketingController;
use App\Http\Controllers\Backend\ColorController;
use App\Http\Controllers\Backend\BranchController;
use App\Http\Controllers\Backend\DamageController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\ExpenseController;
use App\Http\Controllers\Backend\AssetController;
use App\Http\Controllers\Backend\InvoiceController;
use App\Http\Controllers\Backend\QuotationController;
use App\Http\Controllers\Backend\PaymentController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\ServiceReceiveController;
use App\Http\Controllers\Backend\ServiceInvoiceController;
use App\Http\Controllers\Backend\ServiceCenterController;
use App\Http\Controllers\Backend\WarrantyController;
use App\Http\Controllers\Backend\WarrantyClaimController;
use App\Http\Controllers\Backend\WarrantyDeliveryController;
use App\Http\Controllers\Backend\SupplierClaimController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\DiscountGroupController;
use App\Http\Controllers\Backend\EmployeeController;
use App\Http\Controllers\Backend\PurchaseController;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\BusinessSettingsController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\VariationController;
use App\Http\Controllers\Backend\ReturnSaleController;
use App\Http\Controllers\Backend\BankAccountController;
use App\Http\Controllers\Backend\StockAdjustController;
use App\Http\Controllers\Backend\StockAuditController;
use App\Http\Controllers\Backend\UsedProductController;
use App\Http\Controllers\Backend\UserProfileController;
use App\Http\Controllers\Backend\StockTransferController;
use App\Http\Controllers\Backend\ReturnPurchaseController;
use App\Http\Controllers\Backend\BankTransactionController;
use App\Http\Controllers\Backend\RolesPermissionController;
use App\Http\Controllers\Backend\ActivityLogController;
use App\Http\Controllers\Backend\UsedProductPurchaseController;
use App\Http\Controllers\Backend\AIStockAuditorController;
use App\Http\Controllers\Backend\AIChatbotController;
use App\Http\Controllers\Backend\GlobalSearchController;
use App\Http\Controllers\Backend\PayrollController;
use App\Http\Controllers\Backend\DepartmentController;
use App\Http\Controllers\Backend\DesignationController;
use App\Http\Controllers\Backend\LeaveTypeController;
use App\Http\Controllers\Backend\LeaveApplicationController;
use App\Http\Controllers\Backend\AttendanceController;
use App\Http\Controllers\Backend\SuperAdminSettingsController;
use App\Http\Controllers\Backend\PreOrderController;
use App\Http\Controllers\Backend\CRM\CrmDashboardController;
use App\Http\Controllers\Backend\CRM\CrmLeadController;
use App\Http\Controllers\Backend\CRM\CrmDealController;
use App\Http\Controllers\Backend\CRM\CrmActivityController;
use App\Http\Controllers\Backend\CRM\CrmTicketController;
use App\Http\Controllers\Backend\CRM\CrmSegmentController;
use App\Http\Controllers\Backend\CRM\CrmLoyaltyController;
use App\Http\Controllers\Backend\CRM\CrmGreetingController;
use App\Http\Controllers\Backend\CRM\CrmWhatsappController;
use App\Http\Controllers\Backend\CRM\CrmDueRecoveryController;
use App\Http\Controllers\Backend\CRM\CrmFeedbackController;
use App\Http\Controllers\Backend\CRM\CrmSalesTargetController;
use App\Http\Controllers\Backend\CRM\CrmClvController;
use App\Http\Controllers\Backend\CRM\CrmCampaignRoiController;
use App\Http\Controllers\Backend\Retail\PromotionController;
use App\Http\Controllers\Backend\Retail\CouponController;
use App\Http\Controllers\Backend\Retail\CashierShiftController;
use App\Http\Controllers\Backend\Retail\PurchaseRequisitionController;
use App\Http\Controllers\Frontend\DigitalReceiptController;
use App\Http\Controllers\Backend\FinancialStatementController;


// =========================================================================
// PUBLIC MULTI-PAGE LANDING & MARKETING ROUTES
// =========================================================================
Route::get('/', [\App\Http\Controllers\Frontend\LandingController::class, 'index'])->name('landing');
Route::get('/solutions', [\App\Http\Controllers\Frontend\LandingController::class, 'solutions'])->name('landing.solutions');
Route::get('/features', [\App\Http\Controllers\Frontend\LandingController::class, 'features'])->name('landing.features');
Route::get('/projects', [\App\Http\Controllers\Frontend\LandingController::class, 'projects'])->name('landing.projects');
Route::get('/hardware', [\App\Http\Controllers\Frontend\LandingController::class, 'hardware'])->name('landing.hardware');
Route::get('/hardware/{slug}', [\App\Http\Controllers\Frontend\LandingController::class, 'hardwareDetail'])->name('landing.hardware.detail');
Route::get('/pricing', [\App\Http\Controllers\Frontend\LandingController::class, 'pricing'])->name('landing.pricing');
Route::get('/contact', [\App\Http\Controllers\Frontend\LandingController::class, 'contact'])->name('landing.contact');
Route::post('/contact-submit', [\App\Http\Controllers\Frontend\LandingController::class, 'submitContact'])->name('landing.contact.submit');

// Dynamic Storefront & E-commerce Content Routes (SaaS Platform Default)
Route::get('/categories', [\App\Http\Controllers\Frontend\LandingController::class, 'categories'])->name('landing.categories');
Route::get('/categories/{category}/{subcategory?}', [\App\Http\Controllers\Frontend\LandingController::class, 'subcategory'])->name('landing.subcategory');
Route::get('/cart', [\App\Http\Controllers\Frontend\LandingController::class, 'cart'])->name('landing.cart');
Route::get('/checkout', [\App\Http\Controllers\Frontend\LandingController::class, 'checkout'])->name('landing.checkout');
Route::post('/checkout', [\App\Http\Controllers\Frontend\LandingController::class, 'processCheckout'])->name('landing.checkout.process');
Route::get('/order-confirmation/{order_id?}', [\App\Http\Controllers\Frontend\LandingController::class, 'orderConfirmation'])->name('landing.order.confirmation');
Route::get('/privacy-policy', [\App\Http\Controllers\Frontend\LandingController::class, 'privacyPolicy'])->name('landing.privacy');
Route::get('/terms-conditions', [\App\Http\Controllers\Frontend\LandingController::class, 'termsConditions'])->name('landing.terms');
Route::get('/about-us', [\App\Http\Controllers\Frontend\LandingController::class, 'aboutUs'])->name('landing.about');
Route::get('/sitemap', [\App\Http\Controllers\Frontend\LandingController::class, 'sitemap'])->name('landing.sitemap');
Route::get('/sitemap.xml', [\App\Http\Controllers\Frontend\LandingController::class, 'sitemapXml'])->name('landing.sitemap.xml');

// =========================================================================
// DEDICATED MERCHANT / CLIENT STOREFRONT ROUTES (Scoped per Merchant / Shop)
// e.g. /store/{shop_slug}, /store/{shop_slug}/categories, /store/{shop_slug}/checkout, etc.
// =========================================================================
Route::prefix('store/{shop_slug}')->name('store.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Frontend\StorefrontController::class, 'home'])->name('home');
    Route::get('/categories', [\App\Http\Controllers\Frontend\StorefrontController::class, 'categories'])->name('categories');
    Route::get('/category/{category_slug}', [\App\Http\Controllers\Frontend\StorefrontController::class, 'categoryProducts'])->name('category.products');
    Route::get('/product/{id}', [\App\Http\Controllers\Frontend\StorefrontController::class, 'productDetail'])->name('product.detail');
    Route::get('/cart', [\App\Http\Controllers\Frontend\StorefrontController::class, 'cart'])->name('cart');
    Route::get('/checkout', [\App\Http\Controllers\Frontend\StorefrontController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [\App\Http\Controllers\Frontend\StorefrontController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/order-confirmation/{order_id}', [\App\Http\Controllers\Frontend\StorefrontController::class, 'orderConfirmation'])->name('order.confirmation');
    Route::get('/contact', [\App\Http\Controllers\Frontend\StorefrontController::class, 'contact'])->name('contact');
    Route::post('/contact', [\App\Http\Controllers\Frontend\StorefrontController::class, 'submitContact'])->name('contact.submit');
    Route::get('/privacy-policy', [\App\Http\Controllers\Frontend\StorefrontController::class, 'privacyPolicy'])->name('privacy');
    Route::get('/terms-conditions', [\App\Http\Controllers\Frontend\StorefrontController::class, 'termsConditions'])->name('terms');
    Route::get('/about-us', [\App\Http\Controllers\Frontend\StorefrontController::class, 'aboutUs'])->name('about');
    Route::get('/sitemap', [\App\Http\Controllers\Frontend\StorefrontController::class, 'sitemap'])->name('sitemap');
});

Route::get('/system-preview/{page}', [\App\Http\Controllers\Backend\SystemPreviewController::class, 'preview'])->name('system.preview');

// Google Play Store Submission Kit & Documentation
Route::get('/playstore-kit', function () {
    return view('saas.playstore_kit');
})->name('playstore.kit');

Route::get('/downloads/PlayStore_Submission_Kit.html', function () {
    return view('saas.playstore_kit');
});

Route::get('/downloads/SM-Cloud-POS.aab', function () {
    $path = public_path('downloads/SM-Cloud-POS.aab');
    if (file_exists($path)) {
        return response()->download($path, 'SM-Cloud-POS.aab', [
            'Content-Type' => 'application/octet-stream'
        ]);
    }
    abort(404, 'AAB package file not found');
});

Route::get('/downloads/SM-Cloud-POS.apk', function () {
    $path = public_path('downloads/SM-Cloud-POS.apk');
    if (file_exists($path)) {
        return response()->download($path, 'SM-Cloud-POS.apk', [
            'Content-Type' => 'application/vnd.android.package-archive'
        ]);
    }
    abort(404, 'APK package file not found');
});

Route::get('/.well-known/assetlinks.json', function () {
    $path = public_path('.well-known/assetlinks.json');
    if (file_exists($path)) {
        return response()->file($path, ['Content-Type' => 'application/json']);
    }
    return response()->json([
        [
            "relation" => ["delegate_permission/common.handle_all_urls"],
            "target" => [
                "namespace" => "android_app",
                "package_name" => "top.smcloudit.demopos.twa",
                "sha256_cert_fingerprints" => [
                    "14:67:82:17:16:D5:85:4E:5F:97:EB:EB:02:EB:6E:9E:07:40:54:1A:A2:B6:02:2C:13:05:4B:CF:E2:07:F0:8A"
                ]
            ]
        ]
    ]);
});

// Diagnostics for Product list and error log
Route::get('/debug-product', function () {
    try {
        $user = \App\Models\User::where('email', 'demopos@smcloud.com')->first() ?: \App\Models\User::first();
        if ($user) {
            auth()->login($user);
        }
        $request = request();
        $controller = new \App\Http\Controllers\Backend\ProductController();
        $res = $controller->index($request);
        if ($res instanceof \Illuminate\View\View) {
            $html = $res->render();
            return "SUCCESS: Rendered " . strlen($html) . " bytes";
        }
        return response()->json(['status' => 'success', 'data' => $res]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'ERROR',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => array_slice(explode("\n", $e->getTraceAsString()), 0, 12),
        ], 200);
    }
});

Route::get('/debug-log', function () {
    $file = storage_path('logs/laravel.log');
    if (!file_exists($file)) return "No log file found.";
    $lines = file($file);
    return "<pre>" . htmlspecialchars(implode("", array_slice($lines, -150))) . "</pre>";
});

// Clear & Self-Healing Sync

// Automated Database Migration Web Runner
Route::get('/migrate', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $output = \Illuminate\Support\Facades\Artisan::output();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        return "<h2>Database Migrations Run Successfully!</h2><pre>{$output}</pre><p><a href='/ecomdrive/courier'>Go to Courier Hub</a> | <a href='/dashboard'>Go to Dashboard</a></p>";
    } catch (\Exception $e) {
        return "<h2>Migration Error:</h2><p style='color:red;'>" . $e->getMessage() . "</p>";
    }
});

Route::get('/clear', function () {
    try { \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]); } catch (\Exception $e) {}
    // 1. Delete any leftover legacy files
    $legacyFiles = [
        public_path('uploads/logo/20260728162148_142.png'),
        public_path('uploads/logo/20260728162148_559.ico'),
        public_path('backend/images/fastLogo.jpeg'),
        public_path('uploads/products/202606141320fastLogo.jpeg'),
    ];
    foreach ($legacyFiles as $lf) {
        if (file_exists($lf)) {
            @unlink($lf);
        }
    }

    // 2. Ensure business settings are SM Cloud POS branding
    \Illuminate\Support\Facades\DB::table('business_settings')->updateOrInsert(
        ['type' => 'system_logo'], ['value' => '20260830222054_523.png']
    );
    \Illuminate\Support\Facades\DB::table('business_settings')->updateOrInsert(
        ['type' => 'system_icon'], ['value' => '20260831013203_175.png']
    );
    \Illuminate\Support\Facades\DB::table('business_settings')->updateOrInsert(
        ['type' => 'com_name'], ['value' => 'SM Cloud POS']
    );
    \Illuminate\Support\Facades\DB::table('business_settings')->updateOrInsert(
        ['type' => 'com_email'], ['value' => 'info@smcloudit.top']
    );
    \Illuminate\Support\Facades\DB::table('business_settings')->updateOrInsert(
        ['type' => 'com_address'], ['value' => 'Dhaka, Bangladesh']
    );

    // 3. Ensure Super Admin, Admin, and Salesman users exist and have correct credentials
    try {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        // Ensure roles exist
        if (\Illuminate\Support\Facades\Schema::hasTable('roles')) {
            if (!\Illuminate\Support\Facades\DB::table('roles')->where('id', 2)->exists()) {
                \Illuminate\Support\Facades\DB::table('roles')->insertOrIgnore([
                    'id' => 2, 'name' => 'Super Admin', 'slug' => 'superadmin', 'status' => 1, 'created_at' => now(), 'updated_at' => now()
                ]);
            }
            if (!\Illuminate\Support\Facades\DB::table('roles')->where('id', 1)->exists()) {
                \Illuminate\Support\Facades\DB::table('roles')->insertOrIgnore([
                    'id' => 1, 'name' => 'Admin', 'slug' => 'admin', 'status' => 1, 'created_at' => now(), 'updated_at' => now()
                ]);
            }
        }

        // Super Admin (Role 2)
        foreach (['johirulsobuj03@gmail.com', 'superadmin@smcloud.com'] as $saEmail) {
            $existing = \Illuminate\Support\Facades\DB::table('users')->where('email', $saEmail)->first();
            if ($existing) {
                \Illuminate\Support\Facades\DB::table('users')->where('email', $saEmail)->update([
                    'name' => 'Super Admin', 'role_id' => 2, 'branch_id' => 1, 'phone' => '01721551970',
                    'password' => \Illuminate\Support\Facades\Hash::make('12345678'), 'status' => 1, 'updated_at' => now()
                ]);
            } else {
                \Illuminate\Support\Facades\DB::table('users')->insert([
                    'name' => 'Super Admin', 'email' => $saEmail, 'role_id' => 2, 'branch_id' => 1, 'phone' => '01721551970',
                    'password' => \Illuminate\Support\Facades\Hash::make('12345678'), 'status' => 1, 'created_at' => now(), 'updated_at' => now()
                ]);
            }
        }

        // Admin (Role 1)
        $admin = \Illuminate\Support\Facades\DB::table('users')->where('email', 'demopos@smcloud.com')->first();
        if ($admin) {
            \Illuminate\Support\Facades\DB::table('users')->where('email', 'demopos@smcloud.com')->update([
                'name' => 'Admin', 'role_id' => 1, 'branch_id' => 1, 'phone' => '01721551970',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'), 'status' => 1, 'updated_at' => now()
            ]);
        } else {
            \Illuminate\Support\Facades\DB::table('users')->insert([
                'id' => 1, 'name' => 'Admin', 'email' => 'demopos@smcloud.com', 'role_id' => 1, 'branch_id' => 1, 'phone' => '01721551970',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'), 'status' => 1, 'created_at' => now(), 'updated_at' => now()
            ]);
        }

        // Salesman (Role 3)
        $salesman = \Illuminate\Support\Facades\DB::table('users')->where('email', 'johirulsobuj341@gmail.com')->first();
        if ($salesman) {
            \Illuminate\Support\Facades\DB::table('users')->where('email', 'johirulsobuj341@gmail.com')->update([
                'name' => 'Salesman', 'role_id' => 3, 'branch_id' => 1, 'phone' => '01575424059',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'), 'status' => 1, 'updated_at' => now()
            ]);
        } else {
            \Illuminate\Support\Facades\DB::table('users')->insert([
                'name' => 'Salesman', 'email' => 'johirulsobuj341@gmail.com', 'role_id' => 3, 'branch_id' => 1, 'phone' => '01575424059',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'), 'status' => 1, 'created_at' => now(), 'updated_at' => now()
            ]);
        }
    } finally {
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
    }

    try {
        \App\Models\ContentPage::ensureTableExists();
    } catch (\Throwable $e) {}

    \Illuminate\Support\Facades\Cache::flush();
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');

    return redirect('/')->with('success', 'System cache cleared & branding synced!');
});



Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    // Branch Selection Routes
    Route::get('/select-branch', [App\Http\Controllers\Backend\BranchSelectionController::class, 'index'])->name('branch.select');
    Route::post('/set-branch',  [App\Http\Controllers\Backend\BranchSelectionController::class, 'select'])->name('branch.set');

    // Frontend SaaS / Subdomain Login Mode Toggle (Admin / Super Admin 1-Click Action)
    Route::match(['get', 'post'], '/super-admin/toggle-frontend', [\App\Http\Controllers\Backend\SuperAdminSettingsController::class, 'toggleFrontendMode'])->name('super-admin.toggle-frontend');

    // Content Module (Dynamic Storefront Page Builder)
    Route::prefix('content-module')->name('content.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Backend\ContentPageController::class, 'index'])->name('index');
        Route::get('/edit/{pageKey}', [\App\Http\Controllers\Backend\ContentPageController::class, 'edit'])->name('edit');
        Route::post('/update/{pageKey}', [\App\Http\Controllers\Backend\ContentPageController::class, 'update'])->name('update');
        Route::post('/reset/{pageKey}', [\App\Http\Controllers\Backend\ContentPageController::class, 'resetDefault'])->name('reset');
    });
});

// ইনভয়েস বারকোড জেনারেট করার জন্য আলাদা রাউট
Route::get('/invoice-barcode/{code}', function ($code) {
    $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
    $barcode = $generator->getBarcode($code, $generator::TYPE_CODE_128);
    return response($barcode)->header('Content-Type', 'image/png');
})->name('invoice.barcode');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'permission', 'branch.check'])->group(function () {
    // Route::controller(DashboardController::class)->group(function (){

    //     Route::get('/dashboard', 'index')->name('dashboard');
    //     Route::get('/dashboard/today', 'today')->name('dashboard.dashboard');
    // });
    Route::controller(DashboardController::class)->group(function () {

        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/dashboard/today', 'today')->name('dashboard.dashboard');

        Route::get('/dashboard/filter', 'filterData')->name('dashboard.filter');
        Route::get('/dashboard/product-sales-summary', 'productSalesSummary')->name('dashboard.product-sales-summary');
        Route::get('/dashboard/product-sales-summary/print', 'printProductSalesSummary')->name('dashboard.product-sales-summary.print');
        Route::get('/dashboard/product-sales-summary/pdf', 'downloadProductSalesSummaryPDF')->name('dashboard.product-sales-summary.pdf');

    });
    Route::post('/download-note', [DashboardController::class, 'downloadPDF'])->name('note.download');
    Route::post('/ai-chatbot/chat', [\App\Http\Controllers\Backend\AIChatbotController::class, 'chat'])->name('ai.chat');
    Route::post('/ai-chatbot/clear', [\App\Http\Controllers\Backend\AIChatbotController::class, 'clearHistory'])->name('ai.clear');

    // --------------------- POS ---------------------
    Route::controller(InvoiceController::class)->group(function () {
        Route::post('/invoice/log/store',  'storeInvoiceLog')->name('storeInvoiceLog');
        Route::get('/invoice/pay/{id}', 'invoicePay')->name('invoice.pay');
        Route::get('/invoice/eedit/{id}', 'invoiceEdit')->name('inv.edit');
        Route::post('/invoice/update/{id}', 'invoiceUpdate')->name('invoice.up');
        Route::get('/invoice/exchange/{id}', 'invoiceExchange')->name('invoice.exchange');
        Route::get('/print/invoice/{id}', 'printInvoice')->name('invoice.print');
        Route::get('/print/invoice/due/{id}', 'dueInvoicePrint')->name('due.invoice.print');
        Route::post('/invoice/return/{id}', 'returnInvoice')->name('invoice.return');
        Route::post('/invoice/return/amount/{id}', 'returnAmount')->name('invoice.return.amount');
        Route::post('/invoice/exchange/update', 'updateExchangeInvoice')->name('invoice.ex.update');
        Route::get('/invoice/online/sale', 'onlineSale')->name('invoice.online.sale');
        Route::post('/invoice/online/clear-selected-dues', 'clearSelectedDues')->name('invoice.online.clear-selected-dues');
        Route::get('/invoice/offline-data', 'getOfflineData')->name('invoice.offline-data');
        // POS Hold System
        Route::post('/invoice/hold/store', 'holdStore')->name('invoice.hold.store');
        Route::get('/invoice/hold/list', 'holdList')->name('invoice.hold.list');
        Route::match(['post', 'delete'], '/invoice/hold/delete/{id}', 'holdDelete')->name('invoice.hold.delete');
        Route::get('/invoice/hold/get/{id}', 'holdGet')->name('invoice.hold.get');
        // Route::get('/invoice/due/print/{id}', 'dueInvoicePrint')->name('due.invoice.print');

    });
    Route::resource('invoice', InvoiceController::class);

    // --------------------> Pre-Order System (APP_ONLINE == 'yes') <--------------------
    Route::controller(PreOrderController::class)->group(function () {
        Route::get('/pre-orders', 'index')->name('pre-orders.index');
        Route::get('/pre-order/show/{id}', 'show')->name('pre-orders.show');
        Route::post('/pre-order/store', 'store')->name('pre-orders.store');
        Route::get('/pre-order/edit/{id}', 'edit')->name('pre-orders.edit');
        Route::post('/pre-order/update/{id}', 'update')->name('pre-orders.update');
        Route::post('/pre-order/convert/{id}', 'convertToSale')->name('pre-orders.convert');
        Route::post('/pre-order/cancel/{id}', 'cancel')->name('pre-orders.cancel');
        Route::delete('/pre-order/delete/{id}', 'destroy')->name('pre-orders.destroy');
    });
    Route::get('/print/quotation/{id}', [QuotationController::class, 'printQuotation'])->name('quotation.print');
    Route::resource('quotation', QuotationController::class);

    // --------------------> Purchase <--------------------
    Route::controller(PurchaseController::class)->group(function () {
        Route::post('/purchase/log/store',  'storePurchaseLog')->name('storePurchaseLog');
        Route::get('/purchase/pay/{id}', 'purchasePay')->name('purchase.pay');
        Route::get('/purchase/edit/{id}', 'purchaseEdit')->name('purchase.edit');
        Route::post('/purchase/update/{id}', 'purchaseUpdate')->name('purchase.updat');
        Route::get('/print/purchase/{id}', 'printPurchase')->name('purchase.print');
        Route::get('/print/return/purchase/{id}', 'printReturnPurchase')->name('purchase.return.print');
        Route::get('/imei-print/purchase/{id}', 'imeiPrintPurchase')->name('purchase.imei-print');

        Route::get('/purchase/search', 'search')->name('purchase.search');
    });
    Route::resource('purchase', PurchaseController::class);
    Route::get('/get-purchase-no', [PurchaseController::class, 'getPurchaseNo'])->name('get.purchase.no');


    // ----------------->  used product section <----------------
    Route::resource('usedProduct', UsedProductController::class);
    Route::resource('usedPurchase', UsedProductPurchaseController::class);
    Route::resource('used', UsedController::class);

    // --------------------> customers & discount groups <--------------------
    Route::resource('customer', CustomerController::class)->except(['show', 'edit', 'create']);
    Route::resource('discount-group', DiscountGroupController::class);
    Route::get('/customer/upcoming-wishlist', [CustomerController::class, 'upcomingWishlist'])->name('customer.upcoming-wishlist');
    Route::get('/customer/previous-due', [CustomerController::class, 'getPreviousDue'])->name('customer.previous.due');
    Route::get('/get-suppliers-by-branch', [SupplierController::class, 'getSuppliersByBranch'])->name('get.suppliers.by.branch');
    Route::get('/get-customer-by-branch', [CustomerController::class, 'getCustomersByBranch'])->name('get.customers.by.branch');

    // --------------------> installments --------------------
    Route::controller(\App\Http\Controllers\Backend\InstallmentController::class)->group(function () {
        Route::get('/installments', 'index')->name('installments.index');
        Route::get('/installments/today-due', 'todayDue')->name('installments.today-due');
        Route::get('/installments/today-collection', 'todayCollection')->name('installments.today-collection');
        Route::get('/installments/overdue', 'overdueList')->name('installments.overdue');
        Route::get('/installments/completed', 'completed')->name('installments.completed');
        Route::get('/installments/{id}', 'show')->name('installments.show');
        Route::post('/installments/schedule/{id}/collect', 'collectPayment')->name('installments.collect');
        Route::get('/installments/receipt/{scheduleId}', 'printReceipt')->name('installments.receipt.print');
    });


    // --------------------> branch <--------------------
    Route::resource('branch', BranchController::class);
    Route::post('/branch/{id}/toggle-ssl', [BranchController::class, 'toggleSsl'])->name('branch.toggle.ssl');

    Route::post('/switch-branch', [BranchController::class, 'switch'])->name('switch.branch');

    // --------------------> transfer <--------------------
    Route::resource('transfer', StockTransferController::class);
    Route::resource('stock-adjust', StockAdjustController::class);

    // --------------------> Stock Audit <--------------------
    Route::controller(StockAuditController::class)->prefix('stock-audit')->name('stock-audit.')->group(function () {
        Route::get('/product-scan', 'productScan')->name('product-scan');
        Route::get('/product-suggestions', 'productSuggestions')->name('product-suggestions');
        Route::get('/load-category-products', 'loadCategoryProducts')->name('load-category-products');
        Route::get('/print/{id}', 'print')->name('print');
    });
    Route::resource('stock-audit', StockAuditController::class);

    Route::controller(StockTransferController::class)->group(function () {
        Route::post('transfer/receive/{id}', 'transferReceive')->name('transfer.receive');
        Route::post('transfer/cancel/{id}', 'transferCancel')->name('transfer.cancel');
        Route::get('transfer/product/print/{id}', 'transferPrint')->name('transfer.print');
    });
    Route::controller(EmployeeController::class)->group(function () {
        Route::get('employee/salary/details/{id}', 'salaryDetails')->name('employee.salary.details');
        Route::post('employee/payment/{id}', 'PaymentStore')->name('employee.payment.store');
    });

    Route::get('/customer/points/{id}', function ($id) {
        if (!function_exists('is_loyalty_enabled') || !is_loyalty_enabled()) {
            return response()->json(['total_point' => 0, 'point_rate' => 0, 'point_value' => 0, 'status' => 'disabled']);
        }
        $loyalty = function_exists('get_loyalty_settings') ? get_loyalty_settings() : ['point_value' => 0.75, 'status' => 'active', 'min_redeem' => 0, 'max_percent' => 100];
        if ($loyalty['status'] === 'inactive') {
            return response()->json(['total_point' => 0, 'point_rate' => 0, 'point_value' => 0, 'status' => 'inactive']);
        }
        $customer = Customer::find($id);
        $points = ($customer && $customer->id != 1) ? (float)$customer->total_point : 0;
        $rate = (float)($loyalty['point_value'] ?? 0.75);
        $value = round($points * $rate, 2);
        return response()->json([
            'total_point'  => $points,
            'point_rate'   => $rate,
            'point_value'  => $value,
            'min_redeem'   => (float)($loyalty['min_redeem'] ?? 0),
            'max_percent'  => (float)($loyalty['max_percent'] ?? 100),
            'spend_amount' => (float)($loyalty['spend_amount'] ?? 100),
            'earn_points'  => (float)($loyalty['earn_points'] ?? 1),
            'status'       => 'active',
        ]);
    });

    // Customer Quick History for POS
    Route::get('/customer/quick-history/{id}', [CustomerController::class, 'quickHistory'])->name('customer_quick_history');
    Route::get('/customer/fraud-check/{identifier}', [\App\Http\Controllers\Backend\CustomerFraudCheckController::class, 'check'])->name('customer.fraud-check');

    // --------------------> employee <--------------------
    Route::resource('employee', EmployeeController::class);

    // --------------------> Payroll Module <--------------------
    Route::group(['prefix' => 'payroll', 'as' => 'payroll.'], function () {
        // Department
        Route::resource('department', DepartmentController::class);
        
        // Designation
        Route::resource('designation', DesignationController::class);

        // Leave Type
        Route::resource('leave-type', LeaveTypeController::class);

        // Leave Application
        Route::resource('leave-application', LeaveApplicationController::class);
        Route::post('leave-application/status/{id}', [LeaveApplicationController::class, 'updateStatus'])->name('leave-application.status');

        // Attendance
        Route::resource('attendance', AttendanceController::class);
        
        // Salary Sheet
        Route::controller(PayrollController::class)->prefix('salary-sheet')->as('salary-sheet.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/generate', 'generate')->name('generate');
            Route::post('/pay/{id}', 'pay')->name('pay');
            Route::post('/update/{id}', 'update')->name('update');
        });
    });

    // --------------------> ownership <--------------------
    Route::resource('ownership', OwnershipController::class);

    // --------------------> suppliers <--------------------
    Route::resource('supplier', SupplierController::class)->except(['show', 'edit', 'create']);

    // --------------------> units <--------------------
    Route::resource('unit', UnitController::class)->except(['show', 'edit', 'create']);

    // --------------------> category <--------------------
    Route::resource('category', CategoryController::class)->except(['show', 'edit', 'create']);

    // --------------------> subcategory <--------------------
    Route::get('/get-subcategories-by-category', [SubCategoryController::class, 'getByCategory'])->name('sub-category.by-category');
    Route::resource('sub-category', SubCategoryController::class)->except(['show', 'edit', 'create']);

    // --------------------> color <--------------------
    Route::resource('color', ColorController::class);
    Route::post('/color/ajax-store', [ColorController::class, 'ajaxStore'])->name('color.ajaxStore');

    // --------------------> color <--------------------
    Route::resource('size', SizeController::class);
    Route::post('/size/ajax-store', [SizeController::class, 'ajaxStore'])->name('size.ajaxStore');

    // --------------------> variation <--------------------
    Route::resource('variation', VariationController::class);

    // --------------------> brands <--------------------
    Route::resource('brand', BrandController::class)->except(['show', 'edit', 'create']);

    // --------------------> rack --------------------
    Route::resource('rack', RackController::class)->except(['show', 'edit', 'create']);
    Route::post('/rack/ajax-store', [RackController::class, 'ajaxStore'])->name('rack.ajaxStore');
    Route::post('/product/{id}/update-racks', [ProductController::class, 'updateRacks'])->name('product.update-racks');

    // --------------------> platforms <--------------------
    Route::resource('platform', PlatformController::class)->except(['show', 'edit', 'create']);

    // --------------------> marketing & ad costs <--------------------
    Route::controller(MarketingController::class)->group(function () {
        Route::get('ad-cost', 'index')->name('ad-cost.index');
        Route::get('ad-cost/create', 'create')->name('ad-cost.create');
        Route::post('ad-cost', 'store')->name('ad-cost.store');
        Route::delete('ad-cost/{id}', 'destroy')->name('ad-cost.destroy');
        Route::get('roi-tracking', 'roi')->name('roi.tracking');
        Route::get('courier-tracking', 'courierTracking')->name('courier.tracking');
    });

    // --------------------> sms <--------------------
    Route::resource('sms', SmsController::class)->except(['show', 'edit', 'create']);

    Route::get('/generate-variations', [VariationController::class, 'generateVariations']);
    Route::get('/variations', [VariationController::class, 'getVariations']);

    // --------------------> products <--------------------
    // Route::resource('product', ProductController::class);
    Route::controller(ProductController::class)->group(function () {
        Route::get('/product', 'index')->name('product.index');
        Route::get('/product/create', 'create')->name('product.create');
        Route::post('/product/store', 'store')->name('product.store');
        // Route::get('/product/edit/{}','edit/')->name('product.edit/');
        Route::get('/product/edit/{id}', 'edit')->name('product.edit');
        Route::post('/product/update/{id}', 'update')->name('product.update');
        Route::post('/product/destroy/{id}', 'destroy')->name('product.destroy');
        Route::get('/product/search', 'search')->name('product.search');
        Route::get('/multiple/barcode', 'multipleBarcode')->name('multiple.barcode');
        Route::post('/multiple/barcode/print', 'print')->name('multiple.barcode-print')->withoutMiddleware('permission');
        Route::post('/product/update-description/{id}', 'updateDescription')->name('product.update-description');
    });

    // --------------------> Service controller <--------------------
    Route::resource('service', ServiceController::class);
    Route::resource('service-receive', ServiceReceiveController::class);
    Route::resource('service-invoice', ServiceInvoiceController::class);

    // --------------------> Warranty Management <--------------------
    Route::get('warranty/get-all', [WarrantyController::class, 'getWarranties'])->name('warranty.get-all');
    Route::resource('warranty', WarrantyController::class);
    Route::resource('service-center', ServiceCenterController::class);
    Route::get('warranty-claim/ajax-search', [WarrantyClaimController::class, 'ajaxSearch'])->name('warranty-claim.ajax-search');
    Route::resource('warranty-claim', WarrantyClaimController::class);
    Route::get('warranty-claim/check/{id}', [WarrantyClaimController::class, 'check'])->name('warranty-claim.check');
    Route::post('warranty-claim/check/{id}', [WarrantyClaimController::class, 'updateChecking'])->name('warranty-claim.update-check');
    
    Route::resource('warranty-delivery', WarrantyDeliveryController::class);
    Route::resource('supplier-claim', SupplierClaimController::class);

    // --------------------> Bank Account <--------------------
    Route::resource('bank-account', BankAccountController::class);

    // --------------------> Bank Transaction <--------------------
    Route::controller(BankTransactionController::class)->group(function () {
        // --------------------> Deposit <--------------------
        Route::get('/deposit', 'deposit')->name('deposit-create');
        Route::post('/deposit', 'depositStore')->name('deposit-store');

        // --------------------> Withdraw <--------------------
        Route::get('/withdraw', 'withdraw')->name('withdraw-create');
        Route::post('/withdraw', 'withdrawStore')->name('withdraw-store');

        // --------------------> Bank Transfer <--------------------
        Route::get('/bank-transfer-index', 'bankTransferIndex')->name('bank-transfer-index');
        Route::post('/bank-transfer', 'bankTransferStore')->name('bank-transfer-store');

        // --------------------> Transaction <--------------------
        Route::get('/transaction-history', 'transactionHistory')->name('transaction-history');
    });

    // --------------------> Payment <--------------------
    Route::controller(PaymentController::class)->prefix('payment')->name('payment.')->group(function () {
        // --------------------> Deposit <--------------------
        Route::get('/customer', 'payCustomer')->name('pay-customer');
        Route::post('/customer/store', 'payCustomerStore')->name('pay-customer-store');

        // --------------------> Deposit <--------------------
        Route::get('/supplier', 'paySupplier')->name('pay-supplier');
        Route::post('/supplier/store', 'paySupplierStore')->name('pay-supplier-store');

        // --------------------> destroy <--------------------
        Route::match(['get', 'post', 'delete'], '/customer/destroy/{id}', 'customerDestroy')->name('customer-destroy');
        Route::match(['get', 'post', 'delete'], '/supplier/destroy/{id}', 'supplierDestroy')->name('supplier-destroy');
    });

    // --------------------> expense <--------------------
    Route::resource('expense', ExpenseController::class);
    Route::controller(ExpenseController::class)->prefix('expense')->name('expense.')->group(function () {
        // --------------------> category <--------------------
        Route::get('/category/index', 'categoryIndex')->name('category-index');
        Route::post('/category/store', 'categoryStore')->name('category-store');
        Route::post('/category/update/{id}', 'categoryUpdate')->name('category-update');
        Route::delete('/category/destroy/{id}', 'categoryDestroy')->name('category-destroy');
    });

    // --------------------> asset <--------------------
    Route::resource('asset', AssetController::class)->except(['show', 'edit', 'update']);

    // --------------------> Reports <--------------------
    Route::controller(ReportController::class)->prefix('report')->name('report.')->group(function () {
        Route::get('/stock', 'stock')->name('stock');
        Route::get('used/stock', 'usedStock')->name('used-stock');
        Route::get('/daily', 'daily')->name('daily');
        Route::get('/sale', 'sale')->name('sale');
        Route::get('/item-sale', 'itemSale')->name('item-sale');
        Route::get('/service', 'service')->name('service');
        Route::get('/product-sale', 'productSale')->name('product.sale');
        Route::get('/purchase', 'purchase')->name('purchase');
        Route::get('/supplier/ledger', 'supplierLedger')->name('supplier-ledger');
        Route::get('/customer/ledger', 'customerLedger')->name('customer-ledger');
        Route::get('/ownership/ledger', 'ownerShipLedger')->name('ownership-ledger');
        Route::get('/account/ledger', 'accountLedger')->name('account-ledger');
        Route::get('/profit-loss', 'profitLoss')->name('profit-loss');
        Route::get('/supplier/due', 'supplierDue')->name('supplier-due');
        Route::get('/customer/due', 'customerDue')->name('customer-due');
        Route::get('/customer/full-report', 'customerFullReport')->name('customer.full-report');
        Route::get('/low-stock', 'low_stock')->name('low.stock');
        Route::get('/user/sell', 'user_sell')->name('user.sell');
        Route::get('/daily/stock', 'dailyStock')->name('daily.stock');
        Route::get('/inventory/register', 'inventoryRegister')->name('inventory.register');
        Route::get('/vat', 'vat')->name('vat');
        Route::get('/discount', 'discount')->name('discount');
        Route::get('/top-selling', 'topSelling')->name('top-selling');
        Route::get('/summary', 'summary')->name('summary');
    });
    // --------------------> Financial Statements --------------------
    Route::controller(FinancialStatementController::class)->prefix('financial')->name('financial.')->group(function () {
        Route::get('/chart-of-accounts', 'chartOfAccounts')->name('chart-of-accounts');
        Route::get('/profit-loss', 'profitLoss')->name('profit-loss');
        Route::get('/trial-balance', 'trialBalance')->name('trial-balance');
        Route::get('/balance-sheet', 'balanceSheet')->name('balance-sheet');
        Route::get('/analytics', 'analytics')->name('analytics');
    });

    //------------------------- pdf ------------------
    Route::controller(PDFController::class)->prefix('report')->name('report.')->group(function () {
        Route::get('/stock/pdf', 'stock_pdf')->name('stock.pdf');
        Route::get('/daily/pdf', 'daily_pdf')->name('daily.pdf');
        Route::get('/user/sell/pdf', 'pdf')->name('user.sell.pdf');
    });

    // ----------------------- AI Stock Auditor ---------------------
    Route::controller(AIStockAuditorController::class)->prefix('ai-auditor')->name('ai-auditor.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/audit/{id}', 'audit')->name('audit');
        Route::get('/fix/{id}', 'fix')->name('fix');
    });

    // ----------------------- AI Chatbot ---------------------
    Route::controller(AIChatbotController::class)->prefix('ai-chatbot')->name('ai-chatbot.')->group(function () {
        Route::post('/chat', 'chat')->name('chat');
        Route::post('/clear', 'clearHistory')->name('clear');
    });

    // ----------------------- BotMan Chatbot ---------------------
    Route::match(['get', 'post'], '/botman', [\App\Http\Controllers\Backend\BotManController::class, 'handle'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
    Route::get('/botman/chat', function () {
        return view('backend.layouts.includes.chatbot-frame');
    });

    // ----------------------- Activity Log ---------------------
    Route::group(['prefix' => 'activity-log', 'as' => 'activity-log.'], function () {
        Route::get('/', [ActivityLogController::class, 'index'])->name('index');
        Route::get('/{id}/details', [ActivityLogController::class, 'getDetails'])->name('details');
        Route::delete('/clear', [ActivityLogController::class, 'destroyAll'])->name('clear');
    });

    // --------------------> User Custom Permissions <--------------------
    Route::get('/user/{id}/permissions', [UserController::class, 'permissions'])->name('user.permissions');
    Route::put('/user/{id}/permissions', [UserController::class, 'updatePermissions'])->name('user.permissions.update');
    Route::post('/user/{id}/permissions/reset', [UserController::class, 'resetPermissions'])->name('user.permissions.reset');

    // --------------------> users <--------------------
    Route::resource('user', UserController::class);

    // Managers Route ARE HERE...
    Route::controller(BusinessSettingsController::class)->prefix('setting')->name('setting.')->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/update', 'update')->name('update');
        Route::post('/quick-template-update', 'quickTemplateUpdate')->name('quick_template_update');
        Route::post('/save-template-customization', 'saveTemplateCustomization')->name('save_template_customization');
    });

    // Super Admin Settings
    Route::controller(SuperAdminSettingsController::class)->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/settings', 'index')->name('settings');
        Route::get('/settings/env', fn() => redirect()->route('super-admin.settings'))->name('settings.env.get');
        Route::post('/settings/env', 'updateEnv')->name('settings.env');
        Route::post('/settings/sidebar', 'updateSidebar')->name('settings.sidebar');
        Route::post('/settings/upload-apk', 'uploadMobileApk')->name('settings.upload-apk');
    });

    // --------------------> Mobile & PC App Download <--------------------
    Route::get('/mobile-app/download', [\App\Http\Controllers\Backend\MobileAppController::class, 'download'])->name('mobile-app.download');
    Route::get('/pc-app/download', [\App\Http\Controllers\Backend\MobileAppController::class, 'downloadPc'])->name('pc-app.download');

    // --------------------> roles & permission <--------------------
    Route::controller(RolesPermissionController::class)->group(function () {
        Route::get('roles-permission', 'index')->name('roles-permission.index');
        Route::get('roles-permission/create', 'create')->name('roles-permission.create');
        Route::post('roles-permission', 'store')->name('roles-permission.store');
        Route::get('roles-permission/{id}/edit', 'edit')->name('roles-permission.edit');
        Route::put('roles-permission/{id}', 'update')->name('roles-permission.update');
    });

    // Universal Global Spotlight Search
    Route::get('/global-search', [GlobalSearchController::class, 'search'])->name('global.search');

    // --------------------> others <--------------------
    Route::controller(OthersController::class)->group(function () {
        Route::get('/status-update', 'statusUpdate')->name('status.update');
        Route::get('/get/product-by-supplier/{supplier_id}', 'getProductBySupplier')->name('get.productBySupplier');
        Route::get('/get/product-search', 'productSearch')->name('product-search');
        Route::get('/get/sc-product-search', 'scProductSearch')->name('sc-product-search');
        Route::get('/get/used/product-search', 'usedProductSearch')->name('used-product-search');
        Route::get('/get/search-product-id/{my_id}', 'productSearchDetails')->name('search-product-id');
        Route::get('/get/sc-search-product-id/{my_id}', 'scproductSearchDetails')->name('sc-search-product-id');
        Route::get('/get/used/search-product-id/{my_id}', 'usedProductSearchDetails')->name('used-search-product-id');
        Route::get('/get/trans/search-product-id/{product_id}/{branch_id}', 'transProductSearchDetails')->name('trans-search-product-id');
        Route::get('/get/product-barcode/{code}', 'productBarcode')->name('product-barcode');
        Route::get('/get/product/unit/{my_id}', 'productUnit')->name('product-unit');
        Route::get('/get/pos-products', 'posProducts')->name('posProducts');
        Route::get('/get/pos/product-id/{my_id}', 'productPosDetails')->name('pos-product-id');
        Route::get('/get/pos/sc-product-id/{my_id}', 'productScPosDetails')->name('sc-pos-product-id');
        Route::get('/get/serial-search', 'serialSearch')->name('serial-search');
        Route::get('/get/search-serial-id/{my_id}', 'serialSearchDetails')->name('search-serial-id');
        Route::post('/get/check-imei-duplicates', 'checkImeiDuplicates')->name('check-imei-duplicates');
        Route::get('/get/invoice-item-candidate-imeis', 'getInvoiceItemCandidateImeis')->name('get-invoice-item-candidate-imeis');
        //transfer
        Route::get('/get/to/account', 'getToAccount')->name('get-to-account');
        Route::get('get/account/balance', 'getAccountBalance')->name('get-account-balance');

        Route::get('/customer/previous/due', 'findCustomerDue')->name('customer.previous.due');
        Route::get('/customer/vehicles', 'getCustomerVehicles')->name('customer.vehicles');
        // payment
        Route::get('customer/account/balance/{my_id}', 'getCustomerAccountBalance')->name('customer-account-balance');
        Route::get('supplier/account/balance/{my_id}', 'getSupplierAccountBalance')->name('supplier-account-balance');
        // download.backup
        Route::get('/download/backup', 'downloadBackup')->name('status.download.backup');
    });
    Route::controller(UserProfileController::class)->group(function () {
        Route::get('/user/profile', 'index')->name('profile');
        Route::post('/user/profile/update', 'update')->name('profile.update');
        Route::post('/user/profile/change/password', 'changePassword')->name('profile.password');
        Route::post('/user/profile/password/send-otp', 'sendPasswordOtp')->name('profile.password.sendOtp');
    });

    Route::resource('pathao', PathaoController::class);
    Route::post('/pathao/order', [PathaoController::class, 'placeOrder'])->name('pathao.order');
    Route::get('/pathao/order/status/{id}', [PathaoController::class, 'checkOrderStatus']);
    Route::get('/fetch-zones', [PathaoController::class, 'getZonesByCity'])->name('pathao.zones');
    Route::get('/fetch-areas', [PathaoController::class, 'getAreasByCity'])->name('pathao.areas');


    // ----------------------- return ---------------------
    Route::controller(ReturnSaleController::class)->group(function () {
        Route::get('return/sale', 'index')->name('return.sale');
        Route::get('return/sale/{id}', 'create')->name('return.create');
        Route::post('return/sale/submit', 'insert')->name('return.insert');
        Route::get('return/sale/delete/{id}', 'delete')->name('return.delete');
    });

    Route::controller(ReturnPurchaseController::class)->group(function () {
        Route::get('return/purchase/delete/{id}', 'destroy')->name('return.purchase.delete');
    });

    Route::resource('rtnPurchase', ReturnPurchaseController::class);
    // ----------------------- damage ---------------------
    Route::controller(DamageController::class)->group(function () {
        Route::get('damage', 'index')->name('damage.index');
        Route::get('damage/create', 'create')->name('damage.create');
        Route::post('damage/create/submit', 'insert')->name('damage.insert');
        Route::post('damage/delete/{id}', 'softDelete')->name('damage.delete');
    });

    // ----------------------- CRM Suite ---------------------
    Route::prefix('crm')->name('crm.')->group(function () {
        Route::get('/dashboard', [CrmDashboardController::class, 'index'])->name('dashboard');

        // Leads & Pipeline
        Route::resource('leads', CrmLeadController::class);
        Route::post('/leads/update-status/{id}', [CrmLeadController::class, 'updateStatus'])->name('leads.status');
        Route::post('/leads/convert/{id}', [CrmLeadController::class, 'convertToCustomer'])->name('leads.convert');

        // Deals & Opportunities
        Route::resource('deals', CrmDealController::class);

        // Customer Interactions & Follow-ups
        Route::resource('activities', CrmActivityController::class);
        Route::post('/activities/toggle/{id}', [CrmActivityController::class, 'toggleComplete'])->name('activities.toggle');

        // Support Tickets & Complaint Desk
        Route::resource('tickets', CrmTicketController::class);
        Route::post('/tickets/status/{id}', [CrmTicketController::class, 'updateStatus'])->name('tickets.updateStatus');

        // RFM Customer Segments
        Route::get('/segments', [CrmSegmentController::class, 'index'])->name('segments.index');

        // Loyalty Points & Rewards
        Route::get('/loyalty', [CrmLoyaltyController::class, 'index'])->name('loyalty.index');
        Route::post('/loyalty/settings', [CrmLoyaltyController::class, 'updateSettings'])->name('loyalty.settings.update');
        Route::post('/loyalty/adjust/{id}', [CrmLoyaltyController::class, 'adjust'])->name('loyalty.adjust');

        // Birthday & Anniversary Greetings
        Route::get('/greetings', [CrmGreetingController::class, 'index'])->name('greetings.index');

        // 1-Click WhatsApp Quick Templates & Chat Dispatcher
        Route::get('/whatsapp', [CrmWhatsappController::class, 'index'])->name('whatsapp.index');
        Route::post('/whatsapp', [CrmWhatsappController::class, 'store'])->name('whatsapp.store');
        Route::put('/whatsapp/{id}', [CrmWhatsappController::class, 'update'])->name('whatsapp.update');
        Route::delete('/whatsapp/{id}', [CrmWhatsappController::class, 'destroy'])->name('whatsapp.destroy');

        // Due & Credit Recovery Manager
        Route::get('/due-recovery', [CrmDueRecoveryController::class, 'index'])->name('due_recovery.index');

        // Customer Feedback & NPS Service Quality
        Route::get('/feedback', [CrmFeedbackController::class, 'index'])->name('feedback.index');
        Route::post('/feedback', [CrmFeedbackController::class, 'store'])->name('feedback.store');
        Route::delete('/feedback/{id}', [CrmFeedbackController::class, 'destroy'])->name('feedback.destroy');

        // Sales Rep Targets & Leaderboard
        Route::get('/sales-targets', [CrmSalesTargetController::class, 'index'])->name('sales_targets.index');
        Route::post('/sales-targets', [CrmSalesTargetController::class, 'store'])->name('sales_targets.store');

        // Customer Lifetime Value (CLV) & Cross-sell Intelligence
        Route::get('/clv', [CrmClvController::class, 'index'])->name('clv.index');

        // Marketing Campaign & Lead Source ROI
        Route::get('/campaign-roi', [CrmCampaignRoiController::class, 'index'])->name('campaign_roi.index');
    });

    // ----------------------- Smart Retail & Supershop Suite ---------------------
    Route::prefix('retail')->name('retail.')->group(function () {
        // Promotions (BOGO, Combos, Flash Deals)
        Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
        Route::post('/promotions', [PromotionController::class, 'store'])->name('promotions.store');
        Route::post('/promotions/toggle/{id}', [PromotionController::class, 'toggle'])->name('promotions.toggle');
        Route::delete('/promotions/{id}', [PromotionController::class, 'destroy'])->name('promotions.destroy');

        // Discount Coupons & Promo Vouchers
        Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
        Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
        Route::delete('/coupons/{id}', [CouponController::class, 'destroy'])->name('coupons.destroy');
        Route::post('/coupons/apply', [CouponController::class, 'applyCoupon'])->name('coupons.apply');

        // Cashier Shift & Cash Drawer Control (X/Z Reports)
        Route::get('/shifts', [CashierShiftController::class, 'index'])->name('shifts.index');
        Route::post('/shifts/start', [CashierShiftController::class, 'startShift'])->name('shifts.start');
        Route::post('/shifts/close/{id}', [CashierShiftController::class, 'closeShift'])->name('shifts.close');
        Route::get('/shifts/x-report/{id}', [CashierShiftController::class, 'xReport'])->name('shifts.x_report');
        Route::get('/shifts/z-report/{id}', [CashierShiftController::class, 'zReport'])->name('shifts.z_report');

        // Low-Stock Auto Purchase Requisitions
        Route::get('/requisitions', [PurchaseRequisitionController::class, 'index'])->name('requisitions.index');
        Route::post('/requisitions/auto', [PurchaseRequisitionController::class, 'generateAutoRequisition'])->name('requisitions.auto');
        Route::get('/requisitions/data/{idOrNo}', [PurchaseRequisitionController::class, 'getRequisitionData'])->name('requisitions.data');
        Route::get('/requisitions/{id}', [PurchaseRequisitionController::class, 'show'])->name('requisitions.show');
        Route::post('/requisitions/status/{id}', [PurchaseRequisitionController::class, 'updateStatus'])->name('requisitions.status');
        Route::delete('/requisitions/{id}', [PurchaseRequisitionController::class, 'destroy'])->name('requisitions.destroy');
    });
});
Route::get('/customer/invoice/copy/{id}', [InvoiceController::class,'customerPrintInvoice'])->name('printNewInvoice');

// Public Contactless Digital E-Receipt via QR Code
Route::get('/receipt/{invoice_no}', [DigitalReceiptController::class, 'show'])->name('receipt.digital');

// ==========================================
// SSLCommerz Payment Gateway Routes (bKash / Nagad / Cards)
// ==========================================
Route::prefix('payment/sslcommerz')->name('payment.sslcommerz.')->group(function () {
    Route::get('/checkout/{id}', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'checkout'])->name('checkout');
    Route::match(['get', 'post'], '/initiate/{id}', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'initiate'])->name('initiate');
    Route::get('/pay/{id}', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'initiate'])->name('pay');
    Route::post('/success', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'success'])->name('success');
    Route::post('/fail', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'fail'])->name('fail');
    Route::post('/cancel', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'cancel'])->name('cancel');
    Route::post('/ipn', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'ipn'])->name('ipn');
    Route::get('/status/{tran_id}', [\App\Http\Controllers\Backend\SSLCommerzController::class, 'checkStatus'])->name('status');
});

Route::get('lang/{lang}', [App\Http\Controllers\LanguageController::class, 'switchLang'])->name('lang.switch');

// Maintenance & Cache Clear Route

// Automated Database Migration Web Runner
Route::get('/migrate', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $output = \Illuminate\Support\Facades\Artisan::output();
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        return "<h2>Database Migrations Run Successfully!</h2><pre>{$output}</pre><p><a href='/ecomdrive/courier'>Go to Courier Hub</a> | <a href='/dashboard'>Go to Dashboard</a></p>";
    } catch (\Exception $e) {
        return "<h2>Migration Error:</h2><p style='color:red;'>" . $e->getMessage() . "</p>";
    }
});

Route::get('/clear', function () {
    try { \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]); } catch (\Exception $e) {}
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);

    // Ensure branding & demo user
    $settings = [
        'system_logo' => '20260830222054_523.png',
        'system_icon' => '20260831013203_175.png',
        'com_name' => 'SM Cloud POS',
        'com_email' => 'info@smcloudit.top',
        'com_phone' => '01721551970, 01575424059',
        'com_address' => 'Dhaka, Bangladesh',
    ];

    foreach ($settings as $type => $value) {
        \Illuminate\Support\Facades\DB::table('business_settings')->updateOrInsert(
            ['type' => $type],
            ['value' => $value, 'updated_at' => now()]
        );
    }

    \Illuminate\Support\Facades\DB::table('branches')->update([
        'phone' => '01721551970, 01575424059'
    ]);

    $demoEmails = [
        'demopos@smcloud.com',
        'demouser@gmail.com',
        'dreampos@smcloud.com',
        'admin@smcloud.com',
        'demopos@smcloudit.top',
    ];

    \Illuminate\Support\Facades\DB::table('users')->where('id', 1)->update([
        'name' => 'Admin',
        'email' => 'demopos@smcloud.com',
        'role_id' => 1,
        'phone' => '01721551970',
        'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
        'status' => 1,
    ]);

    foreach ($demoEmails as $email) {
        $existing = \Illuminate\Support\Facades\DB::table('users')->where('email', $email)->first();
        if ($existing) {
            \Illuminate\Support\Facades\DB::table('users')->where('email', $email)->update([
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
                'role_id' => 1,
                'status' => 1,
                'phone' => '01721551970',
            ]);
        } else {
            \Illuminate\Support\Facades\DB::table('users')->insert([
                'name' => 'Admin',
                'email' => $email,
                'role_id' => 1,
                'branch_id' => 1,
                'phone' => '01721551970',
                'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    \Illuminate\Support\Facades\DB::table('users')->where('id', '!=', 1)->whereNotNull('phone')->where('phone', '!=', '')->update([
        'phone' => '01575424059'
    ]);

    \Illuminate\Support\Facades\DB::table('customers')->where('name', 'LIKE', '%fast%')->update([
        'name' => 'Walk-in Customer',
        'email' => null,
        'address' => 'Dhaka, Bangladesh'
    ]);

    \Illuminate\Support\Facades\Cache::forget('business_settings');

    return response('<h2>System Cache Cleared & Branding Synchronized Successfully!</h2><p>Admin Login: <b>demopos@smcloud.com</b> / <b>12345678</b></p><p>(Also supports: demouser@gmail.com, dreampos@smcloud.com)</p><p>Phone: 01721551970, 01575424059</p><p><a href="/login">Go to Login</a></p>');
});


// =========================================================================
// ECOMDRIVE 360° E-COMMERCE OPERATING SUITE ROUTES
// =========================================================================

// Public 1-Page Express Checkout Funnel Routes
Route::get('/offer/{slug}', [\App\Http\Controllers\Frontend\FunnelCheckoutController::class, 'show'])->name('funnel.checkout');
Route::post('/offer/{slug}/order', [\App\Http\Controllers\Frontend\FunnelCheckoutController::class, 'submitOrder'])->name('funnel.submit');
Route::get('/order-success', [\App\Http\Controllers\Frontend\FunnelCheckoutController::class, 'success'])->name('funnel.success');
Route::post('/funnel/keystroke-capture', [\App\Http\Controllers\Frontend\FunnelCheckoutController::class, 'captureKeystroke'])->name('funnel.keystroke');

// Protected Backend EcomDrive Management Routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->prefix('ecomdrive')->name('ecomdrive.')->group(function () {
    // 1. Multi-Courier Logistics Hub
    Route::get('/courier', [\App\Http\Controllers\Backend\EcomDrive\CourierHubController::class, 'index'])->name('courier.index');
    Route::get('/courier/settings', [\App\Http\Controllers\Backend\EcomDrive\CourierHubController::class, 'settings'])->name('courier.settings');
    Route::post('/courier/settings/{id}', [\App\Http\Controllers\Backend\EcomDrive\CourierHubController::class, 'updateSettings'])->name('courier.settings.update');
    Route::post('/courier/book-single/{invoiceId}', [\App\Http\Controllers\Backend\EcomDrive\CourierHubController::class, 'bookSingle'])->name('courier.book_single');
    Route::post('/courier/bulk-book', [\App\Http\Controllers\Backend\EcomDrive\CourierHubController::class, 'bulkBook'])->name('courier.bulk_book');
    Route::get('/courier/label-print', [\App\Http\Controllers\Backend\EcomDrive\CourierHubController::class, 'printLabel'])->name('courier.label_print');

    // 2. Fake Order Shield & Fraud Protection
    Route::get('/fraud', [\App\Http\Controllers\Backend\EcomDrive\FraudShieldController::class, 'index'])->name('fraud.index');
    Route::get('/fraud/blacklist', [\App\Http\Controllers\Backend\EcomDrive\FraudShieldController::class, 'blacklist'])->name('fraud.blacklist');
    Route::post('/fraud/blacklist/store', [\App\Http\Controllers\Backend\EcomDrive\FraudShieldController::class, 'storeBlacklist'])->name('fraud.blacklist.store');
    Route::delete('/fraud/blacklist/{id}', [\App\Http\Controllers\Backend\EcomDrive\FraudShieldController::class, 'removeBlacklist'])->name('fraud.blacklist.remove');
    Route::get('/fraud/check-ajax/{phone}', [\App\Http\Controllers\Backend\EcomDrive\FraudShieldController::class, 'checkAjax'])->name('fraud.check_ajax');

    // 3. Integrated Call Center & Order Verification Pipeline
    Route::get('/callcenter/pipeline', [\App\Http\Controllers\Backend\EcomDrive\CallCenterController::class, 'pipeline'])->name('callcenter.pipeline');
    Route::post('/callcenter/log', [\App\Http\Controllers\Backend\EcomDrive\CallCenterController::class, 'logCall'])->name('callcenter.log');
    Route::get('/callcenter/logs', [\App\Http\Controllers\Backend\EcomDrive\CallCenterController::class, 'agentLogs'])->name('callcenter.logs');

    // 4. Meta Conversion API (CAPI) & Ad Attribution
    Route::get('/capi/settings', [\App\Http\Controllers\Backend\EcomDrive\MetaCapiController::class, 'settings'])->name('capi.settings');
    Route::post('/capi/settings/update', [\App\Http\Controllers\Backend\EcomDrive\MetaCapiController::class, 'updateSettings'])->name('capi.settings.update');
    Route::post('/capi/test', [\App\Http\Controllers\Backend\EcomDrive\MetaCapiController::class, 'testDispatch'])->name('capi.test');
    Route::get('/capi/roas', [\App\Http\Controllers\Backend\EcomDrive\MetaCapiController::class, 'roasReport'])->name('capi.roas');

    // 5. Courier COD Reconciliation & Settlements
    Route::get('/reconciliation', [\App\Http\Controllers\Backend\EcomDrive\CodReconciliationController::class, 'index'])->name('reconciliation.index');
    Route::get('/reconciliation/create', [\App\Http\Controllers\Backend\EcomDrive\CodReconciliationController::class, 'create'])->name('reconciliation.create');
    Route::post('/reconciliation/store', [\App\Http\Controllers\Backend\EcomDrive\CodReconciliationController::class, 'store'])->name('reconciliation.store');

    // 6. Automated SMS & Notification Workflows
    Route::get('/sms', [\App\Http\Controllers\Backend\EcomDrive\SmsAutomationController::class, 'index'])->name('sms.index');
    Route::post('/sms/rule/{id}', [\App\Http\Controllers\Backend\EcomDrive\SmsAutomationController::class, 'updateRule'])->name('sms.update_rule');
    Route::post('/sms/test', [\App\Http\Controllers\Backend\EcomDrive\SmsAutomationController::class, 'sendQuickTest'])->name('sms.test');

    // 7. Abandoned Cart Recovery Hub
    Route::get('/abandoned-cart', [\App\Http\Controllers\Backend\EcomDrive\AbandonedCartController::class, 'index'])->name('abandoned_cart.index');
    Route::post('/abandoned-cart/{id}/log', [\App\Http\Controllers\Backend\EcomDrive\AbandonedCartController::class, 'logAction'])->name('abandoned_cart.log');

    // 8. 1-Page Landing Funnel Builder
    Route::get('/landing', [\App\Http\Controllers\Backend\EcomDrive\LandingPageController::class, 'index'])->name('landing.index');
    Route::get('/landing/create', [\App\Http\Controllers\Backend\EcomDrive\LandingPageController::class, 'create'])->name('landing.create');
    Route::post('/landing/store', [\App\Http\Controllers\Backend\EcomDrive\LandingPageController::class, 'store'])->name('landing.store');
});

// =========================================================================
// SAAS MULTI-TENANT PLATFORM ROUTES
// =========================================================================

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    // Tenant-Facing Subscription Management & 14-Day Trial Lock
    Route::get('/subscription-expired', [\App\Http\Controllers\Saas\SaasTenantSubscriptionController::class, 'trialExpiredLock'])->name('saas.trial.lock');
    Route::get('/my-subscription', [\App\Http\Controllers\Saas\SaasTenantSubscriptionController::class, 'index'])->name('saas.tenant.subscription');
    Route::post('/my-subscription/upgrade', [\App\Http\Controllers\Saas\SaasTenantSubscriptionController::class, 'upgradePlan'])->name('saas.tenant.subscription.upgrade');

    // SaaS SuperAdmin Platform Owner Routes (Strictly SuperAdmin Only)
    Route::prefix('saas-admin')->name('saas.')->middleware(['superadmin'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Saas\SaasDashboardController::class, 'index'])->name('dashboard');
        
        // Tenant Management & Impersonation
        Route::resource('tenants', \App\Http\Controllers\Saas\SaasTenantController::class);
        Route::post('tenants/{tenant}/approve', [\App\Http\Controllers\Saas\SaasTenantController::class, 'approveTenant'])->name('tenants.approve');
        Route::post('tenants/{tenant}/extend-trial', [\App\Http\Controllers\Saas\SaasTenantController::class, 'extendTrial'])->name('tenants.extend-trial');
        Route::post('tenants/{tenant}/toggle-status', [\App\Http\Controllers\Saas\SaasTenantController::class, 'toggleStatus'])->name('tenants.toggle-status');
        Route::post('tenants/{tenant}/toggle-ssl', [\App\Http\Controllers\Saas\SaasTenantController::class, 'toggleSsl'])->name('tenants.toggle-ssl');
        Route::post('tenants/{tenant}/reset-password', [\App\Http\Controllers\Saas\SaasTenantController::class, 'resetPassword'])->name('tenants.reset-password');
        Route::get('tenants/{tenant}/impersonate', [\App\Http\Controllers\Saas\SaasTenantController::class, 'impersonate'])->name('tenants.impersonate');
        Route::get('stop-impersonation', [\App\Http\Controllers\Saas\SaasTenantController::class, 'stopImpersonation'])->name('tenants.stop-impersonate');

        // Subscription Plans Builder
        Route::resource('plans', \App\Http\Controllers\Saas\SaasPlanController::class);

        // Billing & Invoices
        Route::get('billing', [\App\Http\Controllers\Saas\SaasBillingController::class, 'index'])->name('billing.index');
        Route::post('billing/{payment}/approve', [\App\Http\Controllers\Saas\SaasBillingController::class, 'approveManualPayment'])->name('billing.approve');
        Route::post('billing/{payment}/reject', [\App\Http\Controllers\Saas\SaasBillingController::class, 'rejectManualPayment'])->name('billing.reject');

        // AI Excel Product Importer (SuperAdmin Multi-Tenant Provisioner)
        Route::get('product-importer', [\App\Http\Controllers\Saas\SaasProductImportController::class, 'index'])->name('product-importer.index');
        Route::match(['get', 'post'], 'product-importer/analyze', [\App\Http\Controllers\Saas\SaasProductImportController::class, 'analyze'])->name('product-importer.analyze');
        Route::get('product-importer/mapping', [\App\Http\Controllers\Saas\SaasProductImportController::class, 'mapping'])->name('product-importer.mapping');
        Route::post('product-importer/process', [\App\Http\Controllers\Saas\SaasProductImportController::class, 'process'])->name('product-importer.process');
        Route::post('product-importer/import-api', [\App\Http\Controllers\Saas\SaasProductImportController::class, 'importViaApi'])->name('product-importer.import-api');

        // Landing Page Hardware & Dynamic Price Manager (Strictly SuperAdmin Only)
        Route::get('landing-products', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'index'])->name('landing-products.index');
        Route::post('landing-products/ai-extract', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'aiExtract'])->name('landing-products.ai-extract');
        Route::post('landing-products/store-batch', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'storeBatch'])->name('landing-products.store-batch');
        Route::post('landing-products/auto-fix-all-images', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'autoFixAllImages'])->name('landing-products.auto-fix-all-images');
        Route::post('landing-products/auto-fetch-photo', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'autoFetchSinglePhoto'])->name('landing-products.auto-fetch-photo');
        Route::post('landing-products', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'store'])->name('landing-products.store');
        Route::post('landing-products/quick-price', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'quickPriceUpdate'])->name('landing-products.quick-price');
        Route::post('landing-products/{id}', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'update'])->name('landing-products.update');
        Route::delete('landing-products/{id}', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'destroy'])->name('landing-products.destroy');
        Route::post('landing-products-reset', [\App\Http\Controllers\Saas\SaasLandingProductController::class, 'resetDefaults'])->name('landing-products.reset');
    });
});

// Marcel Product Catalog Public JSON API
Route::get('/api/marcel-catalog', function () {
    $path = public_path('api/marcel_catalog.json');
    if (!file_exists($path)) {
        return response()->json(['status' => 'error', 'message' => 'Catalog not found'], 404);
    }
    return response(file_get_contents($path), 200, [
        'Content-Type' => 'application/json',
        'Access-Control-Allow-Origin' => '*',
    ]);
})->name('api.marcel-catalog');

// Public SaaS Onboarding & Pricing Routes (Unauthenticated)
Route::get('/plans', [\App\Http\Controllers\Frontend\LandingController::class, 'pricing'])->name('saas.pricing');
Route::get('/register-shop', [\App\Http\Controllers\Saas\SaasSignupController::class, 'showSignup'])->name('saas.signup');
Route::post('/register-shop', [\App\Http\Controllers\Saas\SaasSignupController::class, 'processSignup'])->name('saas.signup.process');

// Gmail OTP Verification & Auto Credentials Registration Routes
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register/send-otp', [\App\Http\Controllers\Auth\RegisterController::class, 'sendOtp'])->name('register.send-otp');
Route::post('/register/verify-otp', [\App\Http\Controllers\Auth\RegisterController::class, 'verifyOtp'])->name('register.verify-otp');



