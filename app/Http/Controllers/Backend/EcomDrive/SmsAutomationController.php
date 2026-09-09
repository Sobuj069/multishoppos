<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\SmsAutomationRule;
use App\Models\SmsLog;
use App\Services\EcomDrive\SmsAutomationService;
use Illuminate\Http\Request;

class SmsAutomationController extends Controller
{
    use AutoMigratesEcomDrive;

    protected $smsService;

    public function __construct(SmsAutomationService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function index()
    {
        $this->ensureEcomDriveMigrated();

        $logs = SmsLog::latest()->paginate(25);
        $rules = SmsAutomationRule::all();

        if ($rules->isEmpty()) {
            $defaultRules = [
                ['event_trigger' => 'order_created', 'channel' => 'sms', 'title' => 'New Order Confirmation', 'template_text' => 'Dear {customer_name}, your order #{invoice_no} has been received. Total: Tk {total_amount}. Thank you for shopping with {company_name}!'],
                ['event_trigger' => 'order_shipped', 'channel' => 'sms', 'title' => 'Courier Handover & Tracking', 'template_text' => 'Dear {customer_name}, your parcel has been handed to {courier_name}. Tracking ID: {tracking_code}. Keep Tk {due_amount} ready.'],
                ['event_trigger' => 'delivered', 'channel' => 'sms', 'title' => 'Delivered Thank You', 'template_text' => 'Thank you {customer_name} for receiving your order #{invoice_no}! We hope you enjoy your purchase with {company_name}.'],
            ];

            foreach ($defaultRules as $r) {
                SmsAutomationRule::create($r);
            }
            $rules = SmsAutomationRule::all();
        }

        return view('backend.pages.ecomdrive.sms.index', compact('logs', 'rules'));
    }

    public function updateRule(Request $request, $id)
    {
        $rule = SmsAutomationRule::findOrFail($id);
        $rule->template_text = $request->template_text;
        $rule->is_active = $request->has('is_active');
        $rule->save();

        return redirect()->back()->with('success', 'SMS trigger template updated successfully!');
    }

    public function sendQuickTest(Request $request)
    {
        $phone = $request->phone;
        $msg = $request->message ?: 'Test SMS from EcomDrive Engine';

        $res = $this->smsService->sendSms($phone, $msg);

        return response()->json(['success' => $res, 'message' => $res ? 'SMS sent successfully!' : 'SMS sending failed. Check gateway credentials.']);
    }
}