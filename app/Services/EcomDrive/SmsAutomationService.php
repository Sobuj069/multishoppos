<?php

namespace App\Services\EcomDrive;

use App\Models\SmsAutomationRule;
use App\Models\SmsLog;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsAutomationService
{
    /**
     * Trigger an automated SMS based on event name and invoice.
     */
    public function triggerEvent($eventTrigger, Invoice $invoice)
    {
        $rules = SmsAutomationRule::where('event_trigger', $eventTrigger)->where('is_active', true)->get();

        foreach ($rules as $rule) {
            $message = $this->renderTemplate($rule->template_text, $invoice);
            $phone = $invoice->customer?->phone;

            if ($phone && strlen($phone) >= 11) {
                $this->sendSms($phone, $message);
            }
        }
    }

    /**
     * Direct SMS sender with gateway fallback
     */
    public function sendSms($phone, $message)
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) === 10 && str_starts_with($cleanPhone, '1')) {
            $cleanPhone = '0' . $cleanPhone;
        }

        // 1. Check if global custom send_sms() helper exists in system
        if (function_exists('send_sms')) {
            try {
                $res = send_sms($cleanPhone, $message);
                SmsLog::create([
                    'recipient_phone' => $cleanPhone,
                    'message_text' => $message,
                    'gateway' => 'Global_Helper',
                    'status' => 'sent',
                    'response_body' => json_encode($res),
                ]);
                return true;
            } catch (\Exception $e) {
                Log::warning("send_sms() helper failed: " . $e->getMessage());
            }
        }

        // 2. Default Steadfast SMS / Greenweb / Generic SMS Gateway
        $apiKey = get_setting('sms_api_key') ?: env('SMS_API_KEY');
        $senderId = get_setting('sms_sender_id') ?: env('SMS_SENDER_ID', 'SMS4BD');

        if ($apiKey) {
            try {
                $response = Http::timeout(6)->get("http://api.greenweb.com.bd/api.php", [
                    'token' => $apiKey,
                    'to' => $cleanPhone,
                    'message' => $message,
                ]);

                SmsLog::create([
                    'recipient_phone' => $cleanPhone,
                    'message_text' => $message,
                    'gateway' => 'Greenweb',
                    'status' => $response->successful() ? 'sent' : 'failed',
                    'response_body' => $response->body(),
                ]);
                return $response->successful();
            } catch (\Exception $e) {
                Log::error("SMS Gateway Exception: " . $e->getMessage());
            }
        }

        return false;
    }

    /**
     * Replace dynamic tags in template text
     */
    public function renderTemplate($template, Invoice $invoice)
    {
        $customer = $invoice->customer;
        $tags = [
            '{customer_name}' => $customer ? $customer->name : 'Customer',
            '{customer_phone}' => $customer ? $customer->phone : '',
            '{invoice_no}' => $invoice->invoice_no,
            '{total_amount}' => number_format($invoice->total_amount, 2),
            '{paid_amount}' => number_format($invoice->paid_amount ?? 0, 2),
            '{due_amount}' => number_format(max(0, $invoice->total_amount - ($invoice->paid_amount ?? 0)), 2),
            '{tracking_code}' => $invoice->tracking_id ?: 'Pending',
            '{courier_name}' => $invoice->courier_type ?: 'Courier',
            '{company_name}' => get_setting('company_name') ?: 'Our Store',
        ];

        return str_replace(array_keys($tags), array_values($tags), $template);
    }
}