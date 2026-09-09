<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\MetaCapiSetting;
use App\Models\MetaCapiEvent;
use App\Models\UtmAttribution;
use App\Services\EcomDrive\MetaCapiService;
use Illuminate\Http\Request;

class MetaCapiController extends Controller
{
    use AutoMigratesEcomDrive;

    protected $capiService;

    public function __construct(MetaCapiService $capiService)
    {
        $this->capiService = $capiService;
    }

    public function settings()
    {
        $this->ensureEcomDriveMigrated();

        $setting = MetaCapiSetting::firstOrCreate([], [
            'pixel_id' => '',
            'access_token' => '',
            'is_active' => false,
        ]);

        $recentEvents = MetaCapiEvent::latest()->take(20)->get();

        return view('backend.pages.ecomdrive.marketing.capi_settings', compact('setting', 'recentEvents'));
    }

    public function updateSettings(Request $request)
    {
        $setting = MetaCapiSetting::first();
        $setting->pixel_id = $request->pixel_id;
        $setting->access_token = $request->access_token;
        $setting->test_event_code = $request->test_event_code;
        $setting->is_active = $request->has('is_active');
        $setting->save();

        return redirect()->back()->with('success', 'Meta CAPI settings updated successfully!');
    }

    public function testDispatch(Request $request)
    {
        $res = $this->capiService->sendEvent('PageView', null, ['value' => 0], [
            'phone' => '01700000000',
            'email' => 'test@ecomdrive.com',
        ]);

        return response()->json($res);
    }

    public function roasReport()
    {
        $this->ensureEcomDriveMigrated();

        $attributions = UtmAttribution::with('invoice')->latest()->paginate(25);
        return view('backend.pages.ecomdrive.marketing.roas_report', compact('attributions'));
    }
}