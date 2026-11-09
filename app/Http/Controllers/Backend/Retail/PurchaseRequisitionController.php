<?php

namespace App\Http\Controllers\Backend\Retail;

use App\Http\Controllers\Controller;
use App\Models\BranchProduct;
use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionItem;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PurchaseRequisitionController extends Controller
{
    public function index(Request $request)
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        // Requisitions strictly scoped to current tenant's branches
        $requisitionsQuery = PurchaseRequisition::with(['supplier', 'creator', 'items.product', 'branch']);
        if (!$isGlobalSuperAdmin) {
            $requisitionsQuery->whereIn('branch_id', $scopedBranchIds);
        } else {
            if ($filterBranchId) {
                $requisitionsQuery->where('branch_id', $filterBranchId);
            }
        }
        $requisitions = $requisitionsQuery->latest()->paginate(15);

        // Scan Low Stock Products (main_qty <= 5) strictly isolated by tenant branch products
        $lowStockQuery = Product::where('status', 1)
            ->where('is_service', 0)
            ->where('main_qty', '<=', 5);

        if (!$isGlobalSuperAdmin) {
            $tenantProductIds = BranchProduct::whereIn('branch_id', $scopedBranchIds)->pluck('product_id');
            $lowStockQuery->whereIn('id', $tenantProductIds);
        } else {
            if ($filterBranchId) {
                $tenantProductIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $lowStockQuery->whereIn('id', $tenantProductIds);
            }
        }
        $lowStockProducts = $lowStockQuery->orderBy('main_qty', 'asc')->get();

        // Suppliers strictly scoped to current tenant's branches
        $suppliersQuery = Supplier::orderByRaw("CASE WHEN LOWER(name) LIKE '%walking%' OR id = 1 THEN 0 ELSE 1 END")->orderBy('name', 'asc');
        if (!$isGlobalSuperAdmin) {
            $suppliersQuery->whereIn('branch_id', $scopedBranchIds);
        } else {
            if ($filterBranchId) {
                $suppliersQuery->where('branch_id', $filterBranchId);
            }
        }
        $suppliers = $suppliersQuery->get();

        // Requisition counts strictly scoped to tenant
        $countQuery = PurchaseRequisition::query();
        if (!$isGlobalSuperAdmin) {
            $countQuery->whereIn('branch_id', $scopedBranchIds);
        } else {
            if ($filterBranchId) {
                $countQuery->where('branch_id', $filterBranchId);
            }
        }
        $totalDraftRequisitions = (clone $countQuery)->where('status', 'Draft')->count();
        $totalApprovedRequisitions = (clone $countQuery)->where('status', 'Approved')->count();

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

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);
        $filterBranchId = session('branch_filter_id', null);

        // Determine destination branch for this tenant
        $targetBranchId = null;
        if (!$isGlobalSuperAdmin) {
            $userBranchId = auth()->user()->branch_id;
            if ($userBranchId && in_array((int)$userBranchId, $scopedBranchIds, true)) {
                $targetBranchId = (int)$userBranchId;
            } else {
                $targetBranchId = (int)($scopedBranchIds[0] ?? 1);
            }
        } else {
            $targetBranchId = (int)($filterBranchId ?: (auth()->user()->branch_id ?: 1));
        }

        // Query low-stock products strictly filtered by merchant tenant branch products
        $query = Product::where('status', 1)
            ->where('is_service', 0)
            ->where('main_qty', '<=', $threshold);

        if (!$isGlobalSuperAdmin) {
            $tenantProductIds = BranchProduct::whereIn('branch_id', $scopedBranchIds)->pluck('product_id');
            $query->whereIn('id', $tenantProductIds);
        } else {
            if ($filterBranchId) {
                $tenantProductIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $query->whereIn('id', $tenantProductIds);
            }
        }

        if (!empty($supplierId)) {
            // Find products previously purchased from this supplier within this tenant's branches
            $supplierProductQuery = PurchaseItem::join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
                ->where('purchases.supplier_id', $supplierId);

            if (!$isGlobalSuperAdmin) {
                $supplierProductQuery->whereIn('purchases.branch_id', $scopedBranchIds);
            } elseif ($filterBranchId) {
                $supplierProductQuery->where('purchases.branch_id', $filterBranchId);
            }

            $supplierProductIds = $supplierProductQuery->distinct()->pluck('purchase_items.product_id')->toArray();
            $query->whereIn('id', $supplierProductIds);
        }

        $lowStockItems = $query->get();

        if ($lowStockItems->isEmpty()) {
            return redirect()->back()->with('warning', __('No low-stock products found below threshold :t units.', ['t' => $threshold]));
        }

        // Auto-split by Supplier: Group products by supplier_id
        if (!empty($supplierId)) {
            $groups = [$supplierId => $lowStockItems];
        } else {
            $productIds = $lowStockItems->pluck('id')->toArray();

            // Single fast query: map each low stock product to its most recent supplier from purchases (tenant-scoped)
            $latestSuppliersQuery = PurchaseItem::whereIn('purchase_items.product_id', $productIds)
                ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
                ->whereNotNull('purchases.supplier_id')
                ->where('purchases.supplier_id', '>', 0);

            if (!$isGlobalSuperAdmin) {
                $latestSuppliersQuery->whereIn('purchases.branch_id', $scopedBranchIds);
            } elseif ($filterBranchId) {
                $latestSuppliersQuery->where('purchases.branch_id', $filterBranchId);
            }

            $latestSuppliers = $latestSuppliersQuery->orderBy('purchase_items.id', 'desc')
                ->select('purchase_items.product_id', 'purchases.supplier_id')
                ->get()
                ->unique('product_id')
                ->pluck('supplier_id', 'product_id');

            $groups = $lowStockItems->groupBy(function($item) use ($latestSuppliers) {
                if (!empty($item->supplier_id)) {
                    return (int)$item->supplier_id;
                }
                return (int)($latestSuppliers[$item->id] ?? 0);
            });
        }

        $createdSummary = [];
        $todayStr = date('Ymd');

        foreach ($groups as $suppKey => $items) {
            $supplier = $suppKey > 0 ? Supplier::find($suppKey) : null;
            $suppPrefix = 'GEN';
            if ($supplier) {
                $clean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', substr($supplier->name, 0, 8)));
                $suppPrefix = !empty($clean) ? $clean : 'SUP' . $suppKey;
            }

            $existingCountQuery = PurchaseRequisition::where('requisition_no', 'LIKE', "REQ-{$suppPrefix}-{$todayStr}-%");
            if (!$isGlobalSuperAdmin) {
                $existingCountQuery->whereIn('branch_id', $scopedBranchIds);
            } elseif ($filterBranchId) {
                $existingCountQuery->where('branch_id', $filterBranchId);
            }

            $existingCount = $existingCountQuery->count();
            $seqNo = sprintf('%02d', $existingCount + 1);
            $reqNo = "REQ-{$suppPrefix}-{$todayStr}-{$seqNo}";

            $req = PurchaseRequisition::create([
                'requisition_no'          => $reqNo,
                'branch_id'               => $targetBranchId,
                'supplier_id'             => $supplier ? $supplier->id : null,
                'created_by'              => auth()->id(),
                'status'                  => 'Draft',
                'requisition_date'        => Carbon::today(),
                'total_estimated_amount'  => 0,
                'notes'                   => "Auto-generated Requisition PO for " . ($supplier ? $supplier->name : 'General / Multiple Suppliers') . " ({$items->count()} items).",
            ]);

            $totalEstimated = 0;
            foreach ($items as $p) {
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
            $suppTitle = $supplier ? $supplier->name : __('General / Local');
            $createdSummary[] = "<strong>{$reqNo}</strong> ({$suppTitle}: {$items->count()} " . __('items') . ")";
        }

        $summaryMsg = count($createdSummary) === 1
            ? __('Auto Requisition created:') . ' ' . $createdSummary[0]
            : count($createdSummary) . ' ' . __('supplier-specific requisitions created successfully!') . '<br>' . implode('<br>', $createdSummary);

        return redirect()->back()->with('success', $summaryMsg);
    }

    public function getRequisitionData($idOrNo)
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        $query = PurchaseRequisition::with(['supplier', 'items.product.unit'])
            ->where(function($q) use ($idOrNo) {
                if (is_numeric($idOrNo)) {
                    $q->where('id', $idOrNo)->orWhere('requisition_no', $idOrNo);
                } else {
                    $q->where('requisition_no', $idOrNo);
                }
            });

        if (!$isGlobalSuperAdmin) {
            $query->whereIn('branch_id', $scopedBranchIds);
        }

        $requisition = $query->first();

        if (!$requisition) {
            return response()->json(['success' => false, 'message' => __('Requisition not found.')], 404);
        }

        $items = $requisition->items->map(function($item) {
            return [
                'product_id'       => $item->product_id,
                'name'             => $item->product?->name ?? 'Unknown',
                'barcode'          => $item->product?->barcode ?? '',
                'purchase_price'   => (float)($item->estimated_unit_cost ?: ($item->product?->purchase_price ?: 0)),
                'reorder_quantity' => (float)$item->reorder_quantity,
                'current_stock'    => (float)$item->current_stock,
                'unit_name'        => $item->product?->unit?->name ?? 'pcs',
                'imei'             => $item->product?->imei ?? 0,
            ];
        });

        return response()->json([
            'success' => true,
            'requisition' => [
                'id'                     => $requisition->id,
                'requisition_no'         => $requisition->requisition_no,
                'supplier_id'            => $requisition->supplier_id,
                'supplier_name'          => $requisition->supplier?->name ?? __('General / Walking Supplier'),
                'status'                 => $requisition->status,
                'total_estimated_amount' => (float)$requisition->total_estimated_amount,
                'items_count'            => $items->count(),
                'items'                  => $items,
            ]
        ]);
    }

    public function show($id)
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        $requisition = PurchaseRequisition::with(['supplier', 'creator', 'items.product', 'branch'])->findOrFail($id);

        if (!$isGlobalSuperAdmin && !in_array((int)$requisition->branch_id, $scopedBranchIds, true)) {
            abort(403, __('Unauthorized requisition access.'));
        }

        return view('backend.pages.retail.requisitions.show', compact('requisition'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Draft,Pending,Approved,Ordered,Rejected']);
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        $req = PurchaseRequisition::findOrFail($id);
        if (!$isGlobalSuperAdmin && !in_array((int)$req->branch_id, $scopedBranchIds, true)) {
            abort(403, __('Unauthorized action.'));
        }

        $req->update(['status' => $request->status]);

        return redirect()->back()->with('success', __('Requisition status updated to :s!', ['s' => $request->status]));
    }

    public function destroy($id)
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        $req = PurchaseRequisition::findOrFail($id);
        if (!$isGlobalSuperAdmin && !in_array((int)$req->branch_id, $scopedBranchIds, true)) {
            abort(403, __('Unauthorized action.'));
        }

        $req->items()->delete();
        $req->delete();

        return redirect()->back()->with('success', __('Requisition deleted successfully!'));
    }
}
