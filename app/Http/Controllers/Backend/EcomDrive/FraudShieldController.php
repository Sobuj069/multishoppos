<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\CustomerBlacklist;
use App\Models\FraudRule;
use App\Models\FraudCheckLog;
use App\Services\CourierFraudCheckerService;
use Illuminate\Http\Request;

class FraudShieldController extends Controller
{
    use AutoMigratesEcomDrive;

    protected $fraudChecker;

    public function __construct(CourierFraudCheckerService $fraudChecker)
    {
        $this->fraudChecker = $fraudChecker;
    }

    public function index()
    {
        $this->ensureEcomDriveMigrated();

        $blacklistsCount = CustomerBlacklist::where('is_active', true)->count();
        $recentLogs = FraudCheckLog::latest()->take(25)->get();
        $rules = FraudRule::all();

        return view('backend.pages.ecomdrive.fraud.index', compact('blacklistsCount', 'recentLogs', 'rules'));
    }

    public function blacklist()
    {
        $this->ensureEcomDriveMigrated();

        $blacklists = CustomerBlacklist::with('reporter')->latest()->paginate(20);
        return view('backend.pages.ecomdrive.fraud.blacklist', compact('blacklists'));
    }

    public function storeBlacklist(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:50',
            'reason' => 'nullable|string',
        ]);

        $phone = $this->fraudChecker->normalizePhone($request->phone);

        CustomerBlacklist::updateOrCreate(
            ['phone' => $phone],
            [
                'customer_name' => $request->customer_name,
                'address' => $request->address,
                'reason' => $request->reason ?: 'Flagged as High Risk / Fraudulent COD return',
                'risk_score' => 100,
                'reported_by' => auth()->id(),
                'is_active' => true,
            ]
        );

        return redirect()->back()->with('success', 'Customer added to Fraud Blacklist!');
    }

    public function removeBlacklist($id)
    {
        $item = CustomerBlacklist::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Phone number removed from Blacklist.');
    }

    public function checkAjax($phone)
    {
        $isBlacklisted = CustomerBlacklist::where('phone', 'LIKE', "%{$phone}%")->where('is_active', true)->first();
        if ($isBlacklisted) {
            return response()->json([
                'success' => true,
                'phone' => $phone,
                'risk_level' => 'blacklisted',
                'risk_label' => '🚫 BLACKLISTED FRAUD',
                'badge_class' => 'badge-danger',
                'badge_bg' => '#dc2626',
                'overall_success_rate' => 0,
                'warning_message' => "🚨 DANGER: This customer is in your Fraud Blacklist! (Reason: {$isBlacklisted->reason})",
            ]);
        }

        $result = $this->fraudChecker->checkFraud($phone);

        FraudCheckLog::create([
            'customer_phone' => $result['phone'],
            'total_parcels' => $result['total_parcels'],
            'delivered_parcels' => $result['total_delivered'],
            'cancelled_parcels' => $result['total_cancelled'],
            'success_rate' => $result['overall_success_rate'],
            'risk_level' => $result['risk_level'],
            'sources_json' => $result['sources'],
        ]);

        return response()->json($result);
    }
}