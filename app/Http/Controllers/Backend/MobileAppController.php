<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MobileAppController extends Controller
{
    /**
     * Download the latest MultiShop POS Android APK file.
     * Accessible only by SuperAdmin or merchants with 'mobile-app.download' permission.
     */
    public function download()
    {
        if (!function_exists('can_download_mobile_app') || !can_download_mobile_app()) {
            abort(403, __('Unauthorized. You do not have permission to download the mobile application.'));
        }

        $filePath = public_path('downloads/SM-Cloud-IT-POS.apk');

        // Check alternate paths
        if (!file_exists($filePath)) {
            $altPaths = [
                public_path('downloads/MultiShopPOS.apk'),
                public_path('apk/MultiShopPOS.apk'),
                base_path('mobile_app/build/app/outputs/flutter-apk/app-release.apk'),
            ];
            foreach ($altPaths as $alt) {
                if (file_exists($alt)) {
                    $filePath = $alt;
                    break;
                }
            }
        }

        if (file_exists($filePath)) {
            return response()->download($filePath, 'SM-Cloud-IT-POS.apk', [
                'Content-Type' => 'application/vnd.android.package-archive',
            ]);
        }

        if (auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->id == 1)) {
            return redirect()->back()->with('error', __('APK file not found on server yet. Superadmin: Please upload the latest APK in SuperAdmin Settings (/super-admin/settings).'));
        }

        return redirect()->back()->with('error', __('Mobile app APK is currently being updated by administration. Please try again soon.'));
    }

    /**
     * Download the latest MultiShop POS Windows (.exe) desktop application.
     * Accessible by SuperAdmin or merchants with 'mobile-app.download' permission.
     */
    public function downloadPc()
    {
        if (!function_exists('can_download_mobile_app') || !can_download_mobile_app()) {
            abort(403, __('Unauthorized. You do not have permission to download the PC application.'));
        }

        $filePath = public_path('downloads/SM-Cloud-IT-POS-Setup.exe');

        if (!file_exists($filePath)) {
            $altPaths = [
                public_path('downloads/MultiShopPOS-Setup.exe'),
                public_path('downloads/MultiShopPOS.exe'),
                base_path('desktop_app/dist/SM-Cloud-IT-POS-Setup.exe'),
                base_path('desktop_app/dist/MultiShop POS Setup 1.0.0.exe'),
            ];
            foreach ($altPaths as $alt) {
                if (file_exists($alt)) {
                    $filePath = $alt;
                    break;
                }
            }
        }

        if (file_exists($filePath)) {
            return response()->download($filePath, 'SM-Cloud-IT-POS-Setup.exe', [
                'Content-Type' => 'application/vnd.microsoft.portable-executable',
                'Content-Disposition' => 'attachment; filename="SM-Cloud-IT-POS-Setup.exe"',
            ]);
        }

        if (auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->id == 1)) {
            return redirect()->back()->with('error', __('Windows PC installer (.exe) is currently building. Please wait a moment and try again.'));
        }

        return redirect()->back()->with('error', __('The PC Windows application is currently being updated by administration. Please try again soon.'));
    }
}
