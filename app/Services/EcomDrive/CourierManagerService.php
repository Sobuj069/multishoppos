<?php

namespace App\Services\EcomDrive;

use App\Models\CourierSetting;
use App\Models\CourierBooking;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CourierManagerService
{
    /**
     * Dispatch an invoice to a specific or default courier.
     */
    public function bookParcel(Invoice $invoice, $courierName = null, $customParams = [])
    {
        $courierName = strtolower($courierName ?: $this->getDefaultCourier());
        $setting = CourierSetting::where('courier_name', $courierName)->first();

        if (!$setting || !$setting->is_active) {
            return [
                'success' => false,
                'message' => "Courier '{$courierName}' is not configured or active.",
            ];
        }

        switch ($courierName) {
            case 'steadfast':
                return $this->bookSteadfast($invoice, $setting, $customParams);
            case 'pathao':
                return $this->bookPathao($invoice, $setting, $customParams);
            case 'redx':
                return $this->bookRedx($invoice, $setting, $customParams);
            case 'paperfly':
                return $this->bookPaperfly($invoice, $setting, $customParams);
            case 'ecourier':
                return $this->bookEcourier($invoice, $setting, $customParams);
            default:
                return [
                    'success' => false,
                    'message' => "Unsupported courier driver: {$courierName}",
                ];
        }
    }

    /**
     * Get default active courier name
     */
    public function getDefaultCourier()
    {
        $def = CourierSetting::where('is_active', true)->where('is_default', true)->first();
        if ($def) return $def->courier_name;

        $any = CourierSetting::where('is_active', true)->first();
        return $any ? $any->courier_name : 'steadfast';
    }

    /**
     * Steadfast Courier Booking API Driver
     */
    protected function bookSteadfast(Invoice $invoice, CourierSetting $setting, $customParams = [])
    {
        $apiKey = $setting->api_key ?: env('STEADFAST_API_KEY');
        $secretKey = $setting->secret_key ?: env('STEADFAST_SECRET_KEY');
        $baseUrl = rtrim($setting->base_url ?: 'https://portal.packzy.com/api/v1', '/');

        $codAmount = $invoice->total_amount - ($invoice->paid_amount ?? 0);
        if ($codAmount < 0) $codAmount = 0;

        $customer = $invoice->customer;
        $recipientName = $customer ? $customer->name : 'Customer';
        $recipientPhone = $customer ? $customer->phone : '';
        $recipientAddress = $customer ? $customer->address : 'Address';

        $payload = [
            'invoice' => $invoice->invoice_no,
            'recipient_name' => $recipientName,
            'recipient_phone' => $recipientPhone,
            'recipient_address' => $recipientAddress ?: 'Dhaka, Bangladesh',
            'cod_amount' => (int)$codAmount,
            'note' => $invoice->description ?: 'E-Commerce Order #' . $invoice->invoice_no,
        ];

        try {
            $response = Http::withHeaders([
                'Api-Key' => $apiKey,
                'Secret-Key' => $secretKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(12)->post("{$baseUrl}/create_order", $payload);

            $resData = $response->json();

            if ($response->successful() && isset($resData['consignment'])) {
                $consignment = $resData['consignment'];
                $trackingCode = $consignment['tracking_code'] ?? null;
                $consignmentId = $consignment['consignment_id'] ?? null;

                $booking = CourierBooking::updateOrCreate(
                    ['invoice_id' => $invoice->id],
                    [
                        'branch_id' => $invoice->branch_id,
                        'courier_name' => 'steadfast',
                        'tracking_id' => $trackingCode,
                        'consignment_id' => $consignmentId,
                        'status' => 'placed',
                        'cod_amount' => $codAmount,
                        'recipient_name' => $recipientName,
                        'recipient_phone' => $recipientPhone,
                        'recipient_address' => $recipientAddress,
                        'raw_response' => $resData,
                        'booked_at' => now(),
                    ]
                );

                $invoice->update([
                    'tracking_id' => $trackingCode,
                    'courier_type' => 'Steadfast',
                    'order_status' => 'Shipped',
                ]);

                return [
                    'success' => true,
                    'tracking_id' => $trackingCode,
                    'consignment_id' => $consignmentId,
                    'message' => 'Successfully booked with Steadfast Courier!',
                    'booking' => $booking,
                ];
            }

            return [
                'success' => false,
                'message' => $resData['message'] ?? 'Steadfast API returned an error response.',
                'raw' => $resData,
            ];
        } catch (\Exception $e) {
            Log::error("Steadfast Booking Exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Steadfast connection error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Pathao Courier Booking Driver
     */
    protected function bookPathao(Invoice $invoice, CourierSetting $setting, $customParams = [])
    {
        $token = function_exists('getPathaoAccessToken') ? getPathaoAccessToken() : null;
        $baseUrl = rtrim($setting->base_url ?: 'https://api-hermes.pathao.com/albatross/api/v1', '/');

        $codAmount = max(0, $invoice->total_amount - ($invoice->paid_amount ?? 0));
        $customer = $invoice->customer;

        $payload = [
            'store_id' => (int)($setting->store_id ?: 1),
            'merchant_order_id' => $invoice->invoice_no,
            'recipient_name' => $customer ? $customer->name : 'Customer',
            'recipient_phone' => $customer ? $customer->phone : '',
            'recipient_address' => $customer ? $customer->address : 'Dhaka, Bangladesh',
            'recipient_city' => (int)($customParams['city_id'] ?? 1),
            'recipient_zone' => (int)($customParams['zone_id'] ?? 1),
            'delivery_type' => 48,
            'item_type' => 2,
            'special_instruction' => $invoice->description ?: 'E-Commerce Order',
            'item_quantity' => $invoice->items ? $invoice->items->sum('main_qty') : 1,
            'item_weight' => 0.5,
            'amount_to_collect' => (int)$codAmount,
        ];

        try {
            $req = Http::timeout(12)->withHeaders(['Accept' => 'application/json']);
            if ($token) {
                $req->withToken($token);
            }

            $response = $req->post("{$baseUrl}/orders", $payload);
            $resData = $response->json();

            if ($response->successful() && (isset($resData['data']['consignment_id']) || isset($resData['consignment_id']))) {
                $cId = $resData['data']['consignment_id'] ?? $resData['consignment_id'];

                $booking = CourierBooking::updateOrCreate(
                    ['invoice_id' => $invoice->id],
                    [
                        'branch_id' => $invoice->branch_id,
                        'courier_name' => 'pathao',
                        'tracking_id' => $cId,
                        'consignment_id' => $cId,
                        'status' => 'placed',
                        'cod_amount' => $codAmount,
                        'recipient_name' => $customer?->name,
                        'recipient_phone' => $customer?->phone,
                        'recipient_address' => $customer?->address,
                        'raw_response' => $resData,
                        'booked_at' => now(),
                    ]
                );

                $invoice->update([
                    'tracking_id' => $cId,
                    'courier_type' => 'Pathao',
                    'order_status' => 'Shipped',
                ]);

                return [
                    'success' => true,
                    'tracking_id' => $cId,
                    'consignment_id' => $cId,
                    'message' => 'Successfully booked with Pathao Courier!',
                    'booking' => $booking,
                ];
            }

            return [
                'success' => false,
                'message' => $resData['message'] ?? 'Pathao API returned an error.',
                'raw' => $resData,
            ];
        } catch (\Exception $e) {
            Log::error("Pathao Booking Exception: " . $e->getMessage());
            return ['success' => false, 'message' => 'Pathao connection error: ' . $e->getMessage()];
        }
    }

    /**
     * RedX Courier Booking Driver
     */
    protected function bookRedx(Invoice $invoice, CourierSetting $setting, $customParams = [])
    {
        $token = $setting->api_key;
        $baseUrl = rtrim($setting->base_url ?: 'https://openapi.redx.com.bd/v1.0.0-beta', '/');
        $codAmount = max(0, $invoice->total_amount - ($invoice->paid_amount ?? 0));
        $customer = $invoice->customer;

        $payload = [
            'customer_name' => $customer ? $customer->name : 'Customer',
            'customer_phone' => $customer ? $customer->phone : '',
            'delivery_area' => $customer ? $customer->address : 'Dhaka',
            'customer_address' => $customer ? $customer->address : 'Dhaka, Bangladesh',
            'merchant_invoice_id' => $invoice->invoice_no,
            'cash_collection_amount' => (int)$codAmount,
            'parcel_weight' => 500,
            'instruction' => $invoice->description ?: 'Ecom Parcel',
        ];

        try {
            $response = Http::withHeaders([
                'API-ACCESS-TOKEN' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->timeout(12)->post("{$baseUrl}/parcels", $payload);

            $resData = $response->json();

            if ($response->successful() && isset($resData['tracking_id'])) {
                $trackingId = $resData['tracking_id'];
                $booking = CourierBooking::updateOrCreate(
                    ['invoice_id' => $invoice->id],
                    [
                        'branch_id' => $invoice->branch_id,
                        'courier_name' => 'redx',
                        'tracking_id' => $trackingId,
                        'consignment_id' => $trackingId,
                        'status' => 'placed',
                        'cod_amount' => $codAmount,
                        'recipient_name' => $customer?->name,
                        'recipient_phone' => $customer?->phone,
                        'recipient_address' => $customer?->address,
                        'raw_response' => $resData,
                        'booked_at' => now(),
                    ]
                );

                $invoice->update([
                    'tracking_id' => $trackingId,
                    'courier_type' => 'RedX',
                    'order_status' => 'Shipped',
                ]);

                return ['success' => true, 'tracking_id' => $trackingId, 'message' => 'Booked with RedX Courier!'];
            }

            return ['success' => false, 'message' => $resData['message'] ?? 'RedX API error', 'raw' => $resData];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'RedX error: ' . $e->getMessage()];
        }
    }

    /**
     * Paperfly Courier Booking Driver
     */
    protected function bookPaperfly(Invoice $invoice, CourierSetting $setting, $customParams = [])
    {
        return ['success' => false, 'message' => 'Paperfly driver configured. Connect API credentials in Settings.'];
    }

    /**
     * eCourier Booking Driver
     */
    protected function bookEcourier(Invoice $invoice, CourierSetting $setting, $customParams = [])
    {
        return ['success' => false, 'message' => 'eCourier driver configured. Connect API credentials in Settings.'];
    }
}