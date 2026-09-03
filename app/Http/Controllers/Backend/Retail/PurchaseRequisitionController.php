<?php

namespace App\Http\Controllers\Backend\Retail;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionItem;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PurchaseRequisitionController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $requisitions = PurchaseRequisition::with(['supplier', 'creator', 'items.product', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->latest()
            ->paginate(15);

        // Scan Low Stock Products (main_qty <= 5)
        $lowStockProducts = Product::where('status', 1)
            ->where('is_service', 0)
            ->where('main_qty', '<=', 5)
            ->orderBy('main_qty', 'asc')
            ->get();

        $suppliers = Supplier::orderBy('name', 'asc')->get();

        $totalDraftRequisitions = PurchaseRequisition::where('status', 'Draft')->count();
        $totalApprovedRequisitions = PurchaseRequisition::where('status', 'Approved')->count();

        return view('backend.pages.retail.requisitions.index', compact(
            'requisitions',
            'lowStockProducts',
            'suppliers',
            'totalDraftRequisitions',
            'totalApprovedRequisitions'
        ));
    }

    public function generateAutoRequisition(Request $request)
    {
        $threshold = (int)($request->get('threshold', 5));
        $reorderQty = (int)($request->get('reorder_qty', 10));
        $supplierId = $request->get('supplier_id', null);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        $lowStockItems = Product::where('status', 1)
            ->where('is_service', 0)
            ->where('main_qty', '<=', $threshold)
            ->get();

        if ($lowStockItems->isEmpty()) {
            return redirect()->back()->with('warning', __('No low-stock products found below threshold :t units.', ['t' => $threshold]));
        }

        $reqNo = 'REQ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $req = PurchaseRequisition::create([
            'requisition_no'          => $reqNo,
            'branch_id'               => $branchId,
            'supplier_id'             => $supplierId ?: null,
            'created_by'              => auth()->id(),
            'status'                  => 'Draft',
            'requisition_date'        => Carbon::today(),
            'total_estimated_amount'  => 0,
            'notes'                   => "Auto-generated Requisition PO Draft for {$lowStockItems->count()} low-stock items.",
        ]);

        $totalEstimated = 0;
        foreach ($lowStockItems as $p) {
            $cost = (float)($p->purchase_price ?: 0);
            $qty = $reorderQty;
            $lineTotal = $cost * $qty;
            $totalEstimated += $lineTotal;

            PurchaseRequisitionItem::create([
                'purchase_requisition_id' => $req->id,
                'product_id'              => $p->id,
                'current_stock'           => (float)($p->main_qty ?? 0),
                'reorder_quantity'        => $qty,
                'estimated_unit_cost'     => $cost,
                'total_estimated_cost'    => $lineTotal,
            ]);
        }

        $req->update(['total_estimated_amount' => $totalEstimated]);

        return redirect()->back()->with('success', __('Auto Purchase Requisition :no created with :count items!', ['no' => $reqNo, 'count' => $lowStockItems->count()]));
    }

    public function show($id)
    {
        $requisition = PurchaseRequisition::with(['supplier', 'creator', 'items.product', 'branch'])->findOrFail($id);

        return view('backend.pages.retail.requisitions.show', compact('requisition'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Draft,Pending,Approved,Ordered,Rejected']);
        $req = PurchaseRequisition::findOrFail($id);
        $req->update(['status' => $request->status]);

        return redirect()->back()->with('success', __('Requisition status updated to :s!', ['s' => $request->status]));
    }

    public function destroy($id)
    {
        $req = PurchaseRequisition::findOrFail($id);
        $req->items()->delete();
        $req->delete();

        return redirect()->back()->with('success', __('Requisition deleted successfully!'));
    }
}
