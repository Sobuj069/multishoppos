<?php

namespace App\Services\EcomDrive;

use App\Models\MetaCapiSetting;
use App\Models\MetaCapiEvent;
use App\Models\UtmAttribution;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaCapiService
{
    /**
     * Send Conversion Event to Meta Graph API
     */
    public function sendEvent($eventName, Invoice $invoice = null, array $customData = [], array $userData = [])
    {
        $setting = MetaCapiSetting::where('is_active', true)->first();
        if (!$setting || empty($setting->pixel_id) || empty($setting->access_token)) {
            return ['success' => false, 'message' => 'Meta CAPI is not configured or active.'];
        }

        $eventId = 'evt_' . time() . '_' . rand(1000, 9999);
        $customer = $invoice?->customer;

        // Hash User Data per Meta Specifications (SHA-256)
        $phone = $userData['phone'] ?? $customer?->phone ?? '';
        $email = $userData['email'] ?? $customer?->email ?? '';
        $clientIp = $userData['client_ip'] ?? request()->ip();
        $userAgent = $userData['client_user_agent'] ?? request()->userAgent();

        $formattedUserData = [
            'client_ip_address' => $clientIp,
            'client_user_agent' => $userAgent,
        ];

        if ($phone) {
            $formattedUserData['ph'] = [hash('sha256', $this->normalizePhone($phone))];
        }
        if ($email) {
            $formattedUserData['em'] = [hash('sha256', strtolower(trim($email)))];
        }

        // UTM Attribution Data
        $utm = $invoice ? UtmAttribution::where('invoice_id', $invoice->id)->first() : null;
        if ($utm && $utm->fbp) {
            $formattedUserData['fbp'] = $utm->fbp;
        }
        if ($utm && $utm->fbc) {
            $formattedUserData['fbc'] = $utm->fbc;
        }

        $eventPayload = [
            'event_name' => $eventName,
            'event_time' => time(),
            'event_id' => $eventId,
            'event_source_url' => url()->current(),
            'action_source' => 'website',
            'user_data' => $formattedUserData,
            'custom_data' => array_merge([
                'currency' => 'BDT',
                'value' => (float)($invoice?->total_amount ?? ($customData['value'] ?? 0)),
                'content_type' => 'product',
                'order_id' => $invoice?->invoice_no,
            ], $customData),
        ];

        $requestBody = [
            'data' => [$eventPayload],
        ];

        if ($setting->test_event_code) {
            $requestBody['test_event_code'] = $setting->test_event_code;
        }

        try {
            $url = "https://graph.facebook.com/v19.0/{$setting->pixel_id}/events?access_token={$setting->access_token}";
            $response = Http::timeout(10)->post($url, $requestBody);
            $resJson = $response->json();

            MetaCapiEvent::create([
                'event_name' => $eventName,
                'event_id' => $eventId,
                'event_time' => now(),
                'invoice_id' => $invoice?->id,
                'utm_source' => $utm?->utm_source,
                'utm_medium' => $utm?->utm_medium,
                'utm_campaign' => $utm?->utm_campaign,
                'payload_json' => $eventPayload,
                'response_json' => $resJson,
                'status' => $response->successful() ? 'sent' : 'failed',
            ]);

            return [
                'success' => $response->successful(),
                'event_id' => $eventId,
                'response' => $resJson,
            ];
        } catch (\Exception $e) {
            Log::error("Meta CAPI Dispatch Exception: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    protected function normalizePhone($phone)
    {
        $clean = preg_replace('/[^0-9]/', '', (string)$phone);
        if (str_starts_with($clean, '8801')) {
            return $clean;
        }
        if (str_starts_with($clean, '01')) {
            return '88' . $clean;
        }
        return '880' . $clean;
    }
}