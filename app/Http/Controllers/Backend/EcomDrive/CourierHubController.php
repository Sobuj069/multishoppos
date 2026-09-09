<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\CourierSetting;
use App\Models\CourierBooking;
use App\Models\Invoice;
use App\Services\EcomDrive\CourierManagerService;
use Illuminate\Http\Request;

class CourierHubController extends Controller
{
    use AutoMigratesEcomDrive;

    protected $courierManager;

    public function __construct(CourierManagerService $courierManager)
    {
        $this->courierManager = $courierManager;
    }

    public function index(Request $request)
    {
        $this->ensureEcomDriveMigrated();

        $query = CourierBooking::with(['invoice', 'branch'])->latest();

        if ($request->filled('courier')) {
            $query->where('courier_name', $request->courier);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('tracking_id', 'LIKE', "%{$s}%")
                  ->orWhere('consignment_id', 'LIKE', "%{$s}%")
                  ->orWhere('recipient_phone', 'LIKE', "%{$s}%")
                  ->orWhere('recipient_name', 'LIKE', "%{$s}%");
            });
        }

        $bookings = $query->paginate(20);
        $settings = CourierSetting::all()->keyBy('courier_name');

        $statusCounts = [
            'total' => CourierBooking::count(),
            'placed' => CourierBooking::where('status', 'placed')->count(),
            'in_transit' => CourierBooking::where('status', 'in_transit')->count(),
            'delivered' => CourierBooking::where('status', 'delivered')->count(),
            'returned' => CourierBooking::where('status', 'returned')->count(),
        ];

        return view('backend.pages.ecomdrive.courier.index', compact('bookings', 'settings', 'statusCounts'));
    }

    public function settings()
    {
        $this->ensureEcomDriveMigrated();

        $couriers = ['steadfast', 'pathao', 'redx', 'paperfly', 'ecourier'];
        foreach ($couriers as $c) {
            CourierSetting::firstOrCreate(
                ['courier_name' => $c],
                ['display_name' => ucfirst($c) . ' Courier', 'is_active' => false]
            );
        }

        $settings = CourierSetting::all();
        return view('backend.pages.ecomdrive.courier.settings', compact('settings'));
    }

    public function updateSettings(Request $request, $id)
    {
        $setting = CourierSetting::findOrFail($id);
        $setting->api_key = $request->api_key;
        $setting->secret_key = $request->secret_key;
        $setting->client_id = $request->client_id;
        $setting->store_id = $request->store_id;
        $setting->base_url = $request->base_url;
        $setting->is_active = $request->has('is_active');
        $setting->is_default = $request->has('is_default');

        if ($setting->is_default) {
            CourierSetting::where('id', '!=', $setting->id)->update(['is_default' => false]);
        }

        $setting->save();

        return redirect()->back()->with('success', "{$setting->display_name} settings updated successfully!");
    }

    public function bookSingle(Request $request, $invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);
        $courierName = $request->input('courier_name');

        $res = $this->courierManager->bookParcel($invoice, $courierName, $request->all());

        if ($res['success']) {
            return response()->json(['success' => true, 'message' => $res['message'], 'tracking_id' => $res['tracking_id']]);
        }

        return response()->json(['success' => false, 'message' => $res['message']], 422);
    }

    public function bulkBook(Request $request)
    {
        $invoiceIds = $request->input('invoice_ids', []);
        $courierName = $request->input('courier_name');

        if (empty($invoiceIds)) {
            return response()->json(['success' => false, 'message' => 'No orders selected.'], 400);
        }

        $successCount = 0;
        $failedCount = 0;
        $messages = [];

        foreach ($invoiceIds as $invId) {
            $invoice = Invoice::find($invId);
            if ($invoice) {
                $res = $this->courierManager->bookParcel($invoice, $courierName);
                if ($res['success']) {
                    $successCount++;
                } else {
                    $failedCount++;
                    $messages[] = "#{$invoice->invoice_no}: " . $res['message'];
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Successfully booked {$successCount} orders. (Failed: {$failedCount})",
            'errors' => $messages,
        ]);
    }

        public function printLabel(Request $request)
    {
        $bookingIds = explode(',', $request->query('ids', ''));
        $bookings = CourierBooking::with(['invoice.items.product', 'invoice.customer'])->whereIn('id', $bookingIds)->get();

        $labelDesign = get_setting('shipping_label_design', 'sticker_7');

        if (view()->exists("backend.pages.ecomdrive.courier.labels.{$labelDesign}")) {
            return view("backend.pages.ecomdrive.courier.labels.{$labelDesign}", compact('bookings'));
        }

        if ($labelDesign == 'mini_3x2') {
            return view('backend.pages.ecomdrive.courier.label_print_mini', compact('bookings'));
        } elseif ($labelDesign == 'a4_grid') {
            return view('backend.pages.ecomdrive.courier.label_print_a4', compact('bookings'));
        }

        return view('backend.pages.ecomdrive.courier.label_print', compact('bookings'));
    }
}
        return view('backend.pages.ecomdrive.courier.label_print', compact('bookings'));
    }
}