<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessSetting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class SuperAdminSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (can_manage_frontend_mode()) {
                return $next($request);
            }
            abort(403, 'Unauthorized action.');
        });
    }

    public function index()
    {
        $hiddenModules = json_decode(get_setting('hidden_sidebar_modules'), true) ?: [];
        
        $apkPath = public_path('downloads/MultiShopPOS.apk');
        $hasApk = file_exists($apkPath);
        $apkSize = $hasApk ? round(filesize($apkPath) / (1024 * 1024), 2) : 0;
        $apkModified = $hasApk ? date('d M Y, h:i A', filemtime($apkPath)) : null;
        $apkVersion = get_setting('apk_version') ?: '1.0.0';
        $webContent = \App\Models\WebContent::getActive(auth()->user()?->tenant_id ?: null);
        $isWebsiteEnabled = (bool) $webContent->is_website_enabled;

        return view('backend.pages.superadmin.settings', compact('hiddenModules', 'hasApk', 'apkSize', 'apkModified', 'apkVersion', 'isWebsiteEnabled'));
    }

    /**
     * 1-Click Master Switch for Live Website ON/OFF (When OFF, root / and /website show Login Only).
     */
    public function toggleWebsiteMode(Request $request)
    {
        if (!can_manage_frontend_mode()) {
            abort(403, 'Unauthorized action.');
        }

        $tenantId = auth()->check() && !empty(auth()->user()->tenant_id) ? (int) auth()->user()->tenant_id : null;
        $webContent = \App\Models\WebContent::getActive($tenantId);
        $webContent->is_website_enabled = !$webContent->is_website_enabled;
        $webContent->save();

        // Also sync global default row if SuperAdmin has no tenant_id
        if ($tenantId === null) {
            \App\Models\WebContent::whereNull('tenant_id')->update(['is_website_enabled' => $webContent->is_website_enabled]);
        }

        try {
            Cache::forget('business_settings');
            Artisan::call('cache:clear');
        } catch (\Throwable $e) {}

        $msg = $webContent->is_website_enabled
            ? 'লাইভ ওয়েবসাইট চালু করা হয়েছে! এখন ভিজিটররা হোমপেজে (/) ওয়েবসাইট দেখতে পারবে।'
            : 'ওয়েবসাইট বন্ধ করা হয়েছে (Login Only মোড চালু)! এখন ভিজিটররা সরাসরি Login পেজ দেখতে পাবে।';

        session()->flash('success', $msg);
        return back();
    }

    public function uploadMobileApk(Request $request)
    {
        $request->validate([
            'apk_file' => 'required|file|max:204800', // up to 200MB
        ]);

        $file = $request->file('apk_file');
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext !== 'apk') {
            return back()->with('error', __('Only .apk format files are allowed.'));
        }

        $destDir = public_path('downloads');
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $file->move($destDir, 'MultiShopPOS.apk');

        // Save metadata
        BusinessSetting::updateOrCreate(
            ['type' => 'apk_uploaded_at'],
            ['value' => now()->toDateTimeString()]
        );
        if ($request->filled('apk_version')) {
            BusinessSetting::updateOrCreate(
                ['type' => 'apk_version'],
                ['value' => trim($request->input('apk_version'))]
            );
        }

        Cache::forget('business_settings');

        session()->flash('success', __('Mobile App APK file uploaded and updated successfully! Permitted merchants can now download it.'));
        return back();
    }

    public function updateEnv(Request $request)
    {
        $keys = [
            'APP_SC', 'APP_IMEI', 'APP_WARRANTY', 'APP_VAT', 'APP_ONLINE', 'APP_REF_INV',
            'APP_SERVICE', 'HIDE_ADMIN_BRANCH', 'APP_INSTALLMENT', 'APP_AUTOMOBILE',
            'APP_AUTO_PRINT', 'APP_MOBILE_SCANNER', 'APP_LOYALTY', 'APP_COURIER_FRAUD_CHECK',
            'APP_ZATCA', 'APP_QR_CODE', 'APP_CUSTOMER_PHONE_ONLY', 'HIDE_CUSTOMER_DATES',
            'SHOW_COST_RATE_IN_POS', 'APP_POS_AUTO_FULL_VIEW', 'APP_POS_DEFAULT_CATALOG', 'APP_DISCOUNT_GROUP',
            'APP_SUB_CATEGORY', 'APP_INVOICE_NOTE', 'APP_BRANCH_SWITCH', 'APP_RACK',
            'APP_UNIT', 'APP_AUDITOR', 'APP_WEIGHT_SCALE'
        ];

        
        $envUpdates = [];
        foreach ($keys as $key) {
            $envUpdates[$key] = $request->has($key) ? 'yes' : 'no';
        }

        $this->updateEnvFileBatch($envUpdates);

        // Also persist in business_settings table for guaranteed runtime persistence
        try {
            BusinessSetting::updateOrCreate(
                ['type' => 'app_weight_scale'],
                ['value' => $request->has('APP_WEIGHT_SCALE') ? 'yes' : 'no']
            );
            BusinessSetting::updateOrCreate(
                ['type' => 'app_pos_default_catalog'],
                ['value' => $request->has('APP_POS_DEFAULT_CATALOG') ? 'yes' : 'no']
            );
            BusinessSetting::updateOrCreate(
                ['type' => 'app_qr_code'],
                ['value' => $request->has('APP_QR_CODE') ? 'yes' : 'no']
            );
        } catch (\Throwable $e) {}

        try {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
        } catch (\Exception $e) {
            // Ignore artisan clear error if dev server process reloads
        }

        session()->flash('success', 'Environment settings updated successfully.');
        return back();
    }

    public function updateSidebar(Request $request)
    {
        $hidden = $request->input('hidden_modules', []);
        
        $setting = BusinessSetting::where('type', 'hidden_sidebar_modules')->first();
        if ($setting != null) {
            $setting->value = json_encode($hidden);
        } else {
            $setting = new BusinessSetting;
            $setting->type = 'hidden_sidebar_modules';
            $setting->value = json_encode($hidden);
        }
        $setting->save();

        Cache::forget('business_settings');
        try {
            Artisan::call('cache:clear');
        } catch (\Exception $e) {}

        session()->flash('success', 'Sidebar customization updated successfully.');
        return back();
    }

    private function updateEnvFileBatch(array $updates)
    {
        $path = base_path('.env');

        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);

        foreach ($updates as $key => $value) {
            if (preg_match("/^{$key}=.*/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}=\"{$value}\"", $content);
            } else {
                $content .= "\n{$key}=\"{$value}\"";
            }
        }

        file_put_contents($path, $content);
    }
}
