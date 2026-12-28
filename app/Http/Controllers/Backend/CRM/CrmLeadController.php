<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmLead;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Toastr;

class CrmLeadController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        try {
            $userBranchId = auth()->user()->branch_id ?? null;
            $filterBranchId = session('branch_filter_id', null);
            $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

            $query = CrmLead::with('assignedUser', 'convertedCustomer')
                ->when($branchId, fn($q) => $q->where('branch_id', $branchId));

            if ($request->filled('status') && $request->status != 'all') {
                $query->where('status', $request->status);
            }

            if ($request->filled('source') && $request->source != 'all') {
                $query->where('source', $request->source);
            }

            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function($q) use ($s) {
                    $q->where('name', 'like', "%$s%")
                      ->orWhere('phone', 'like', "%$s%")
                      ->orWhere('email', 'like', "%$s%")
                      ->orWhere('company', 'like', "%$s%");
                });
            }

            $leads = (clone $query)->latest()->paginate(25)->appends($request->all());
            $allLeads = (clone $query)->latest()->get();
        } catch (\Throwable $e) {
            $leads = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 25);
            $allLeads = collect();
        }

        // For Kanban view
        $kanban = [
            'New'        => $allLeads->where('status', 'New'),
            'Contacted'  => $allLeads->where('status', 'Contacted'),
            'Qualified'  => $allLeads->where('status', 'Qualified'),
            'Proposal'   => $allLeads->where('status', 'Proposal'),
            'Won'        => $allLeads->where('status', 'Won'),
            'Lost'       => $allLeads->where('status', 'Lost'),
        ];

        try {
            $users = User::scopedStaff();
        } catch (\Throwable $e) {
            $users = collect();
        }

        return view('backend.pages.crm.leads.index', compact('leads', 'kanban', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        CrmLead::create([
            'branch_id'        => $branchId,
            'assigned_to'      => $request->assigned_to ?: auth()->id(),
            'name'             => $request->name,
            'phone'            => $request->phone,
            'email'            => $request->email,
            'company'          => $request->company,
            'source'           => $request->source ?: 'Walk-in',
            'status'           => $request->status ?: 'New',
            'estimated_value'  => $request->estimated_value ?: 0,
            'notes'            => $request->notes,
        ]);

        return redirect()->back()->with('success', __('Lead created successfully!'));
    }

    public function update(Request $request, $id)
    {
        $lead = CrmLead::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $lead->update([
            'assigned_to'      => $request->assigned_to,
            'name'             => $request->name,
            'phone'            => $request->phone,
            'email'            => $request->email,
            'company'          => $request->company,
            'source'           => $request->source,
            'status'           => $request->status,
            'estimated_value'  => $request->estimated_value ?: 0,
            'notes'            => $request->notes,
        ]);

        return redirect()->back()->with('success', __('Lead updated successfully!'));
    }

    public function updateStatus(Request $request, $id)
    {
        $lead = CrmLead::findOrFail($id);
        $lead->update(['status' => $request->status]);

        return response()->json(['success' => true, 'message' => __('Status updated!')]);
    }

    public function convertToCustomer(Request $request, $id)
    {
        $lead = CrmLead::findOrFail($id);

        // Check if customer with same phone already exists
        $existing = Customer::where('phone', $lead->phone)->first();
        if ($existing) {
            $lead->update([
                'status' => 'Won',
                'converted_customer_id' => $existing->id,
                'converted_at' => Carbon::now(),
            ]);
            return redirect()->back()->with('success', __('Lead linked to existing customer #' . $existing->name . '!'));
        }

        // Create new Customer
        $customer = Customer::create([
            'branch_id'     => $lead->branch_id ?: auth()->user()->branch_id,
            'name'          => $lead->name,
            'phone'         => $lead->phone,
            'email'         => $lead->email,
            'address'       => $lead->company ? 'Company: ' . $lead->company : 'Lead Conversion',
            'date'          => Carbon::today()->toDateString(),
            'customer_type' => 'Retail',
            'status'        => 1,
        ]);

        $lead->update([
            'status' => 'Won',
            'converted_customer_id' => $customer->id,
            'converted_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', __('Lead successfully converted to Customer!'));
    }

    public function destroy($id)
    {
        $lead = CrmLead::findOrFail($id);
        $lead->delete();

        return redirect()->back()->with('success', __('Lead deleted successfully!'));
    }

    public function create()
    {
        return redirect()->route('crm.leads.index');
    }

}
