<?php

namespace App\Http\Controllers\Backend;

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Category;
use App\Models\Purchase;
use App\Models\Transfer;
use App\Models\BankAccount;
use App\Models\Transaction;
use App\Models\PurchaseItem;
use App\Models\TransferItem;
use Illuminate\Http\Request;
use App\Models\BranchProduct;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class StockTransferController extends Controller
{
    /**
     * Enforce strict tenant/branch ownership on Transfer actions (receive, cancel, print, delete).
     */
    private function authorizeTransferAccess(Transfer $transfer): void
    {
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (empty($scopedBranchIds)) {
            return; // Global SuperAdmin
        }

        if (
            !in_array((int) $transfer->from_branch_id, $scopedBranchIds, true) &&
            !in_array((int) $transfer->to_branch_id, $scopedBranchIds, true)
        ) {
            abort(403, __('Unauthorized access to this stock transfer.'));
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data['invoice_no'] = $request->invoice_no;
        $data['startDate'] = $request->startDate;
        $data['endDate'] = $request->endDate;
        $data['product_id'] = $request->product_id;

        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

        $query = Transfer::with(['fromBranch', 'toBranch', 'user']);

        if (!empty($scopedBranchIds)) {
            $query->where(function ($q) use ($scopedBranchIds) {
                $q->whereIn('from_branch_id', $scopedBranchIds)
                  ->orWhereIn('to_branch_id', $scopedBranchIds);
            });
            if ($filterBranchId && in_array((int) $filterBranchId, $scopedBranchIds, true)) {
                $query->where(function ($q) use ($filterBranchId) {
                    $q->where('from_branch_id', (int) $filterBranchId)
                      ->orWhere('to_branch_id', (int) $filterBranchId);
                });
            }
        } elseif ($filterBranchId) {
            $query->where(function ($q) use ($filterBranchId) {
                $q->where('from_branch_id', (int) $filterBranchId)
                  ->orWhere('to_branch_id', (int) $filterBranchId);
            });
        }

        if ($request->filled('startDate') && $request->filled('endDate')) {
            $sdate = Carbon::parse($request->startDate)->toDateString();
            $edate = Carbon::parse($request->endDate)->toDateString();
            $query->whereBetween('date', [$sdate, $edate]);
        }

        $barcode = $request->barcode ?? $request->invoice_no;
        $data['barcode'] = $barcode;
        if (!empty($barcode)) {
            $barcodeVal = trim($barcode);
            $query->where(function ($q) use ($barcodeVal) {
                $q->where('transfer_no', 'like', "%{$barcodeVal}%")
                  ->orWhereHas('transferItems.product', function ($subQ) use ($barcodeVal) {
                      $subQ->where('barcode', $barcodeVal)
                           ->orWhere('barcode', 'like', "%{$barcodeVal}%")
                           ->orWhere('name', 'like', "%{$barcodeVal}%");
                  });
            });
        }

        if ($request->filled('product_id')) {
            $productId = $request->product_id;
            $query->whereHas('transferItems', function ($subQ) use ($productId) {
                $subQ->where('product_id', $productId);
            });
        }

        $data['transfers'] = $query->orderBy('created_at', 'DESC')->paginate(20)->appends($request->all());
        return view('backend.pages.stock-transfer.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['products'] = Product::with('unit.related_unit')->orderBy('name', 'ASC')->paginate(8);
        $data['categories'] = Category::orderBy('name', 'ASC')->get();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);
        $currentFromBranchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;
        $data['allBranch'] = Branch::where('id', '!=', $currentFromBranchId)->get();
        $data['bank_accounts'] = BankAccount::where('status', 1)->get();

        return view('backend.pages.stock-transfer.create', $data, compact('userBranchId', 'filterBranchId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'to_branch_id' => 'required',
            'product_id'   => 'required|array|min:1',
            'main_qty'     => 'required|array|min:1',
        ]);

        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $allowedBranches = !empty($scopedBranchIds)
            ? $scopedBranchIds
            : Branch::pluck('id')->map(fn ($id) => (int) $id)->toArray();

        if (!in_array((int) $request->to_branch_id, $allowedBranches, true)) {
            return back()->withInput()->with('error', __('Invalid destination branch selected. You can only transfer stock between branches in your organization.'));
        }

        $userBranchId = auth()->user()->branch_id;
        $fromBranchId = ($userBranchId == 1 && $request->filled('from_branch_id'))
            ? (int) $request->from_branch_id
            : (int) $userBranchId;

        if (!empty($scopedBranchIds) && !in_array($fromBranchId, $scopedBranchIds, true)) {
            return back()->withInput()->with('error', __('Unauthorized source branch selected.'));
        }

        if ($fromBranchId === (int) $request->to_branch_id) {
            return back()->withInput()->with('error', __('Source branch and destination branch cannot be the same.'));
        }

        $last_transfer_id = Transfer::orderBy('id', 'DESC')->select('transfer_no')->first();
        if ($last_transfer_id == null) {
            $transfer_no = "TNO-0000001";
        } else {
            $transfer_no = $last_transfer_id->transfer_no;
            $transfer_no++;
        }

        $transfer = new Transfer();
        $transfer->date = $request->date ?: date('Y-m-d');
        $transfer->transfer_no = $transfer_no;
        $transfer->from_branch_id = $fromBranchId;
        $transfer->to_branch_id = (int) $request->to_branch_id;
        $transfer->transfer_by = auth()->user()->id;
        $transfer->total_amount = $request->estimated_amount ?? 0;
        $transfer->note = $request->note;

        try {
            DB::transaction(function () use ($request, $transfer, $fromBranchId) {

                if ($transfer->save()) {

                    foreach ($request->product_id as $key => $product_id) {

                        // Ensure product exists in to-branch
                        $productBranchExists = BranchProduct::where('product_id', $product_id)
                            ->where('branch_id', $request->to_branch_id)
                            ->exists();

                        if (!$productBranchExists) {
                            $productBranch = new BranchProduct();
                            $productBranch->product_id = $product_id;
                            $productBranch->branch_id = $request->to_branch_id;
                            $productBranch->save();
                        }

                        $find_unit = Product::with('unit.related_unit')->find($product_id);

                        $mainQty = (float) ($request->main_qty[$key] ?? 0);
                        $subQty = (float) ($request->sub_qty[$key] ?? 0);

                        // Total quantity in base/sub unit
                        if ($find_unit && $find_unit->is_service == 0 && $find_unit->unit && $find_unit->unit->related_unit != null) {
                            $totalQty = ($mainQty * (float) $find_unit->unit->related_value) + $subQty;
                        } else {
                            $totalQty = $mainQty;
                        }

                        if ($totalQty <= 0) {
                            throw new \Exception('Transfer quantity must be greater than zero for ' . ($find_unit?->name ?? "Product #{$product_id}"));
                        }

                        $variation_id = $request->variation_id[$key] ?? null;

                        // Reduce stock in from-branch using FIFO
                        $cost = reduceStockFIFO($product_id, $totalQty, $variation_id, $fromBranchId);

                        // Create transfer item
                        $transferItem = new TransferItem();
                        $transferItem->transfer_id = $transfer->id;
                        $transferItem->from_branch_id = $fromBranchId;
                        $transferItem->to_branch_id = $request->to_branch_id;
                        $transferItem->product_id = $product_id;
                        $transferItem->product_variation_id = $variation_id;
                        $transferItem->main_qty = $mainQty;
                        $transferItem->sub_qty = $subQty;
                        $transferItem->total_qty = $totalQty;
                        $transferItem->rate = $request->rate[$key] ?? 0;

                        $imeis = $request->imei[$key] ?? [];
                        $transferItem->imei = is_array($imeis) ? implode(',', $imeis) : $imeis;

                        $transferItem->sub_total = $request->sub_total[$key] ?? 0;
                        $transferItem->date = $transfer->date;
                        $transferItem->save();

                        if (!empty($imeis)) {
                            $imeiList = is_array($imeis) ? $imeis : array_filter(array_map('trim', explode(',', $imeis)));
                            if (!empty($imeiList)) {
                                \App\Models\SerialNumber::where('product_id', $product_id)
                                    ->whereIn('serial', $imeiList)
                                    ->update(['status' => 3]);
                            }
                        }
                    }
                }
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $transfer->load('fromBranch', 'toBranch', 'transferItems.product');
        session()->flash('success', 'Transfer Created Successfully');
        logActivity('Create Transfer', "Transfer #{$transfer->transfer_no} created from branch {$transfer->fromBranch?->name} to {$transfer->toBranch?->name}", $transfer);
        return redirect()->route('transfer.index');
    }

    public function transferReceive(Request $request, $id)
    {
        $transferCheck = Transfer::findOrFail($id);
        $this->authorizeTransferAccess($transferCheck);
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (!empty($scopedBranchIds) && !in_array((int) $transferCheck->to_branch_id, $scopedBranchIds, true)) {
            abort(403, __('Only the destination branch or tenant administrator can receive this transfer.'));
        }

        $received = false;

        DB::transaction(function () use ($id, &$received) {
            $transfer = Transfer::where('id', $id)->lockForUpdate()->first();
            // Only pending (status == 0) transfers can be received (prevents double-receive and receiving cancelled transfers)
            if (!$transfer || (int) $transfer->status !== 0) {
                return;
            }

            $transfer->update([
                'transfer_receive_by' => auth()->user()->id,
                'status' => 1,
            ]);

            // Create purchase for to-branch
            $purchase_no = Purchase::where('is_transfer', 1)->orderBy('id', 'desc')->value('purchase_no');
            $purchase_no = $purchase_no ? 'TR-' . str_pad((int) filter_var($purchase_no, FILTER_SANITIZE_NUMBER_INT) + 1, 3, '0', STR_PAD_LEFT) : 'TR-001';

            $purchase = new Purchase();
            $purchase->date = $transfer->date;
            $purchase->transfer_id = $transfer->id;
            $purchase->purchase_no = $purchase_no;
            $purchase->estimated_amount = $transfer->total_amount;
            $purchase->discount = 0;
            $purchase->total_amount = $transfer->total_amount;
            $purchase->total_paid = $transfer->total_amount;
            $purchase->note = $transfer->note;
            $purchase->is_transfer = 1;
            $purchase->created_by = auth()->user()->id;
            $purchase->branch_id = $transfer->to_branch_id;
            $purchase->status = 1;
            $purchase->save();

            $transfer_items = TransferItem::where('transfer_id', $id)->get();
            foreach ($transfer_items as $item) {
                $item->update([
                    'status' => 1,
                ]);

                // Update IMEI branch_id to Destination Branch and status back to 1
                if ($item->imei) {
                    $imeis = array_filter(array_map('trim', explode(',', $item->imei)));
                    if (!empty($imeis)) {
                        \App\Models\SerialNumber::whereIn('serial', $imeis)
                            ->where('product_id', $item->product_id)
                            ->update([
                                'branch_id' => $transfer->to_branch_id,
                                'status' => 1
                            ]);
                    }
                }

                // Add to Purchase Item (with actual_main & actual_sub populated for FIFO restore capacity)
                $find_unit = Product::with('unit.related_unit')->find($item->product_id);
                $purchase_item = new PurchaseItem();
                $purchase_item->purchase_id = $purchase->id;
                $purchase_item->product_id = $item->product_id;
                $purchase_item->branch_id = $transfer->to_branch_id;
                $purchase_item->product_variation_id = $item->product_variation_id;
                $purchase_item->rate = $item->rate;
                $purchase_item->main_qty = $item->main_qty;
                $purchase_item->sub_qty = $item->sub_qty ?? 0;
                $purchase_item->actual_main = $item->main_qty;
                $purchase_item->actual_sub = $item->sub_qty ?? 0;

                if ($find_unit && $find_unit->unit && $find_unit->unit->related_unit != null) {
                    $purchase_item->stock_qty = ($item->main_qty * (float) $find_unit->unit->related_value) + ($item->sub_qty ?? 0);
                } else {
                    $purchase_item->stock_qty = $item->main_qty;
                }

                $purchase_item->imei = $item->imei;
                $purchase_item->subtotal = $item->sub_total;
                $purchase_item->date = $transfer->date;
                $purchase_item->save();
            }

            // Transaction
            $transaction = new Transaction();
            $transaction->branch_id = $transfer->to_branch_id;
            $transaction->transaction_type = 'Transfer';
            $transaction->date = $transfer->date;
            $transaction->purchase_id = $purchase->id;
            $transaction->transfer_id = $transfer->id;
            $transaction->debit = null;
            $transaction->credit = $transfer->total_amount;
            $transaction->created_by = auth()->user()->id;
            $transaction->save();

            $received = true;
        });

        $transfer = Transfer::with('fromBranch', 'toBranch')->where('id', $id)->first();
        if (!$received || !$transfer) {
            return back()->with('error', __('This transfer is already received, cancelled, or not found.'));
        }

        session()->flash('success', 'Transfer Product Receive Successfully');
        logActivity('Receive Transfer', "Transfer #{$transfer->transfer_no} received", $transfer);
        return back();
    }

    public function transferCancel(Request $request, $id)
    {
        $transfer = Transfer::with('fromBranch', 'toBranch')->where('id', $id)->first();
        if (!$transfer) {
            return back()->with('error', __('Transfer record not found.'));
        }
        $this->authorizeTransferAccess($transfer);
        if ((int) $transfer->status === 2) {
            return back()->with('error', __('This transfer is already cancelled.'));
        }

        // Guard: If already received, verify no received stock has been consumed/sold at destination branch
        if ((int) $transfer->status === 1) {
            $receivedPurchase = Purchase::where('transfer_id', $id)->first();
            if ($receivedPurchase) {
                $receivedItems = PurchaseItem::with('product.unit.related_unit')->where('purchase_id', $receivedPurchase->id)->get();
                foreach ($receivedItems as $pItem) {
                    $factor = ($pItem->product && $pItem->product->unit && $pItem->product->unit->related_unit && $pItem->product->unit->related_value > 0)
                        ? (float) $pItem->product->unit->related_value
                        : 1;
                    $expectedQty = ((float) ($pItem->actual_main ?? $pItem->main_qty) * $factor) + (float) ($pItem->actual_sub ?? $pItem->sub_qty ?? 0);
                    if ((float) $pItem->stock_qty + 0.0001 < $expectedQty) {
                        return back()->with('error', __('Cannot cancel this transfer because part of the received stock has already been sold or transferred out from the destination branch.'));
                    }
                }
            }
        }

        DB::transaction(function () use ($id) {
            $transfer = Transfer::where('id', $id)->lockForUpdate()->first();
            if (!$transfer || (int) $transfer->status === 2) {
                return;
            }

            $transfer_items = TransferItem::where('transfer_id', $id)->get();
            foreach ($transfer_items as $item) {
                // Restore regular stock to From Branch using FIFO/LIFO restore
                restoreToFIFO($item->product_id, $item->total_qty, $item->product_variation_id, $item->from_branch_id);

                // Move IMEIs back to From Branch and status back to 1
                if ($item->imei) {
                    $imeis = array_filter(array_map('trim', explode(',', $item->imei)));
                    if (!empty($imeis)) {
                        \App\Models\SerialNumber::whereIn('serial', $imeis)
                            ->where('product_id', $item->product_id)
                            ->update([
                                'branch_id' => $item->from_branch_id,
                                'status' => 1
                            ]);
                    }
                }

                $item->update(['status' => 2]);
            }

            // Remove Purchase records from To Branch
            $purchase = Purchase::where('transfer_id', $id)->first();
            if ($purchase) {
                PurchaseItem::where('purchase_id', $purchase->id)->delete();
                Transaction::where('purchase_id', $purchase->id)->delete();
                $purchase->delete();
            }

            // Delete direct transfer transactions
            Transaction::where('transfer_id', $id)->delete();

            $transfer->update([
                'transfer_receive_by' => auth()->user()->id,
                'status' => 2,
            ]);
        });

        session()->flash('success', 'Transfer Product cancelled Successfully and stock restored.');
        logActivity('Cancel Transfer', "Transfer #{$transfer->transfer_no} cancelled and stock restored", $transfer);
        return back();
    }

    public function transferPrint(Request $request, $id)
    {
        $transfer = Transfer::with('transferItems')
            ->where('id', $id)->firstOrFail();
        $this->authorizeTransferAccess($transfer);
        return view('backend.pages.stock-transfer.print', compact('transfer'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Capture info BEFORE delete
        $transfer = Transfer::find($id);
        if (!$transfer) {
            return back()->with('error', __('Transfer record not found.'));
        }
        $this->authorizeTransferAccess($transfer);

        // Guard: If received, prevent deleting when destination stock was already sold/used
        if ((int) $transfer->status === 1) {
            $receivedPurchase = Purchase::where('transfer_id', $id)->first();
            if ($receivedPurchase) {
                $receivedItems = PurchaseItem::with('product.unit.related_unit')->where('purchase_id', $receivedPurchase->id)->get();
                foreach ($receivedItems as $pItem) {
                    $factor = ($pItem->product && $pItem->product->unit && $pItem->product->unit->related_unit && $pItem->product->unit->related_value > 0)
                        ? (float) $pItem->product->unit->related_value
                        : 1;
                    $expectedQty = ((float) ($pItem->actual_main ?? $pItem->main_qty) * $factor) + (float) ($pItem->actual_sub ?? $pItem->sub_qty ?? 0);
                    if ((float) $pItem->stock_qty + 0.0001 < $expectedQty) {
                        return back()->with('error', __('Cannot delete this transfer because part of the received stock has already been sold or transferred out from the destination branch.'));
                    }
                }
            }
        }

        $transfer->load('fromBranch', 'toBranch', 'transferItems.product');
        logActivity('Delete Transfer', "Transfer #{$transfer->transfer_no} from {$transfer->fromBranch?->name} to {$transfer->toBranch?->name} deleted", $transfer);

        DB::transaction(function () use ($id) {
            $transfer = Transfer::where('id', $id)->lockForUpdate()->first();
            if (!$transfer) return;

            $transfer_items = TransferItem::where('transfer_id', $id)->get();

            foreach ($transfer_items as $item) {
                // Restore regular stock to From Branch (only if not already cancelled)
                if ((int) $transfer->status !== 2) {
                    restoreToFIFO($item->product_id, $item->total_qty, $item->product_variation_id, $item->from_branch_id);

                    // Move IMEIs back to From Branch and status back to 1
                    if ($item->imei) {
                        $imeis = array_filter(array_map('trim', explode(',', $item->imei)));
                        if (!empty($imeis)) {
                            \App\Models\SerialNumber::whereIn('serial', $imeis)
                                ->where('product_id', $item->product_id)
                                ->update([
                                    'branch_id' => $item->from_branch_id,
                                    'status' => 1
                                ]);
                        }
                    }
                }
                $item->delete();
            }

            // Remove Purchase records from To Branch
            $purchase = Purchase::where('transfer_id', $id)->first();
            if ($purchase) {
                PurchaseItem::where('purchase_id', $purchase->id)->delete();
                Transaction::where('purchase_id', $purchase->id)->delete();
                $purchase->delete();
            }

            // Delete direct transfer transactions
            Transaction::where('transfer_id', $id)->delete();

            $transfer->delete();
        });

        session()->flash('success', 'Transfer Product deleted Successfully and stock restored.');
        return back();
    }
}
