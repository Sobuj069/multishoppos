<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\OrderCallLog;
use App\Models\OrderFollowUp;
use Illuminate\Http\Request;

class CallCenterController extends Controller
{
    use AutoMigratesEcomDrive;

    public function pipeline(Request $request)
    {
        $this->ensureEcomDriveMigrated();

        $query = Invoice::where('sale_type', 'Online')->with(['customer', 'items.product'])->latest();

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('invoice_no', 'LIKE', "%{$s}%")
                  ->orWhereHas('customer', function($cq) use ($s) {
                      $cq->where('name', 'LIKE', "%{$s}%")->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        $orders = $query->paginate(25);

        $counts = [
            'pending' => Invoice::where('sale_type', 'Online')->whereIn('order_status', ['Pending', 'pending'])->count(),
            'callback' => Invoice::where('sale_type', 'Online')->where('order_status', 'Call Later')->count(),
            'confirmed' => Invoice::where('sale_type', 'Online')->where('order_status', 'Confirmed')->count(),
            'fake' => Invoice::where('sale_type', 'Online')->where('order_status', 'Fake / Cancelled')->count(),
        ];

        return view('backend.pages.ecomdrive.callcenter.pipeline', compact('orders', 'counts'));
    }

    public function logCall(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'call_status' => 'required|string',
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);

        $callLog = OrderCallLog::create([
            'invoice_id' => $invoice->id,
            'user_id' => auth()->id(),
            'customer_phone' => $invoice->customer?->phone ?: '',
            'call_status' => $request->call_status,
            'duration_seconds' => (int)($request->duration_seconds ?? 0),
            'notes' => $request->notes,
            'followup_date' => $request->followup_date,
        ]);

        // Map call disposition to Invoice status
        $statusMap = [
            'confirmed' => 'Confirmed',
            'callback' => 'Call Later',
            'busy' => 'Pending Call',
            'no_answer' => 'Pending Call',
            'fake_order' => 'Fake / Cancelled',
            'cancelled' => 'Cancelled',
        ];

        if (isset($statusMap[$request->call_status])) {
            $invoice->order_status = $statusMap[$request->call_status];
            $invoice->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Call log recorded & order status updated successfully!',
            'log' => $callLog,
        ]);
    }

    public function agentLogs()
    {
        $logs = OrderCallLog::with(['invoice.customer', 'agent'])->latest()->paginate(25);
        return view('backend.pages.ecomdrive.callcenter.agent_logs', compact('logs'));
    }
}