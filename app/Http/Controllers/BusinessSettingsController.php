<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessSetting;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class BusinessSettingsController extends Controller
{
    private function resolveActiveTenantId(): ?int
    {
        $user = auth()->user();
        if (!$user) {
            return null;
        }
        $tenantId = $user->tenant_id ?? session('saas_active_tenant_id');
        return !empty($tenantId) ? (int) $tenantId : null;
    }

    private function hasTenantColumn(): bool
    {
        static $hasCol = null;
        if ($hasCol === null) {
            try {
                $hasCol = Schema::hasColumn('business_settings', 'tenant_id');
            } catch (\Throwable $e) {
                $hasCol = false;
            }
        }
        return $hasCol;
    }

    private function upsertSetting(string $type, $value, ?int $tenantId): void
    {
        $query = BusinessSetting::where('type', $type);
        if ($this->hasTenantColumn()) {
            if ($tenantId !== null) {
                $query->where('tenant_id', $tenantId);
            } else {
                $query->whereNull('tenant_id');
            }
        }

        $setting = $query->first();
        if ($setting !== null) {
            $setting->value = $value;
            $setting->save();
        } else {
            $data = [
                'type' => $type,
                'value' => $value,
            ];
            if ($this->hasTenantColumn() && $tenantId !== null) {
                $data['tenant_id'] = $tenantId;
            }
            BusinessSetting::create($data);
        }
    }

    private function clearSettingsCache(?int $tenantId): void
    {
        Cache::forget('business_settings');
        Cache::forget('business_settings_t0');
        if ($tenantId !== null) {
            Cache::forget('business_settings_t' . $tenantId);
        }
    }

    public function index()
    {
        return view('backend.pages.setting');
    }

    public function update(Request $request)
    {
        $tenantId = $this->resolveActiveTenantId();

        // Guard: If DB migration hasn't added tenant_id yet, prevent tenant from overwriting global settings
        if ($tenantId !== null && !$this->hasTenantColumn()) {
            abort(403, __('Per-tenant settings migration is pending. Please contact the platform administrator.'));
        }

        if ($request->has('types') && is_array($request->types)) {
            foreach ($request->types as $type) {
                $this->upsertSetting((string) $type, $request[$type], $tenantId);
            }
        }

        // Handle System Icon Upload
        if ($request->hasFile('system_icon')) {
            $this->uploadAndResizeImage($request->file('system_icon'), 'system_icon', 556, 244, $tenantId);
        }

        // Handle System Logo Upload
        if ($request->hasFile('system_logo')) {
            $this->uploadAndResizeImage($request->file('system_logo'), 'system_logo', 556, 244, $tenantId);
        }

        // Handle Login Background Upload
        if ($request->hasFile('login_bg')) {
            $this->uploadAndResizeImage($request->file('login_bg'), 'login_bg', 1920, 1080, $tenantId);
        }

        $this->clearSettingsCache($tenantId);

        session()->flash('success', 'Successfully System Settings Updated!');
        return redirect()->back();
    }

    /**
     * Upload and resize an image safely with strict extension whitelist (blocks PHP/script uploads).
     */
    private function uploadAndResizeImage($image, $type, $width, $height, ?int $tenantId = null)
    {
        if (!$image || !$image->isValid()) {
            return;
        }

        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'ico'];
        $ext = strtolower($image->getClientOriginalExtension());
        if (!in_array($ext, $allowedExt, true)) {
            session()->flash('error', __('Invalid image format. Only JPG, PNG, WEBP, GIF, and ICO files are allowed.'));
            return;
        }

        // Verify MIME type for non-ico uploads
        if ($ext !== 'ico') {
            $mime = strtolower((string) $image->getMimeType());
            if (!str_starts_with($mime, 'image/')) {
                session()->flash('error', __('Invalid image file uploaded.'));
                return;
            }
        }

        $query = BusinessSetting::where('type', $type);
        if ($this->hasTenantColumn()) {
            $tenantId !== null ? $query->where('tenant_id', $tenantId) : $query->whereNull('tenant_id');
        }
        $business_settings = $query->first();

        $imgName = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destinationPath = public_path('uploads/logo/');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        if ($ext === 'ico') {
            $image->move($destinationPath, $imgName);
        } else {
            try {
                $resizedImage = Image::make($image->getRealPath());
                $resizedImage->resize($width, $height, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($destinationPath . $imgName);
            } catch (\Throwable $e) {
                // Only move validated image MIME files on GD fallback
                $image->move($destinationPath, $imgName);
            }
        }

        // Delete old tenant-owned image if exists
        if ($business_settings && !empty($business_settings->value) && file_exists($destinationPath . $business_settings->value)) {
            @unlink($destinationPath . $business_settings->value);
        }

        $this->upsertSetting($type, $imgName, $tenantId);
    }

    public function quickTemplateUpdate(Request $request)
    {
        $type = $request->input('type'); // e.g. inv_design, shipping_label_design, pro_barcode
        $value = $request->input('value');

        if (!$type || !$value) {
            return response()->json(['success' => false, 'message' => 'Invalid parameters'], 400);
        }

        $tenantId = $this->resolveActiveTenantId();
        if ($tenantId !== null && !$this->hasTenantColumn()) {
            return response()->json(['success' => false, 'message' => 'Per-tenant settings migration pending.'], 403);
        }

        $this->upsertSetting((string) $type, $value, $tenantId);
        $this->clearSettingsCache($tenantId);

        return response()->json([
            'success' => true,
            'message' => 'Template selected and saved instantly!',
            'type' => $type,
            'value' => $value,
        ]);
    }

    public function saveTemplateCustomization(Request $request)
    {
        $tenantId = $this->resolveActiveTenantId();
        if ($tenantId !== null && !$this->hasTenantColumn()) {
            return response()->json(['success' => false, 'message' => 'Per-tenant settings migration pending.'], 403);
        }

        $options = $request->except(['_token']);
        foreach ($options as $key => $val) {
            $this->upsertSetting((string) $key, is_array($val) ? json_encode($val) : $val, $tenantId);
        }

        $this->clearSettingsCache($tenantId);

        return response()->json([
            'success' => true,
            'message' => 'Template customizations updated successfully!',
        ]);
    }
}
