<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmTicket;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmTicketController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = CrmTicket::with('customer', 'assignedUser')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));

        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority') && $request->priority != 'all') {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('ticket_no', 'like', "%$s%")
                  ->orWhere('subject', 'like', "%$s%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%"));
            });
        }

        $tickets = (clone $query)->latest()->paginate(25)->appends($request->all());

        $openCount = (clone $query)->whereIn('status', ['Open', 'In Progress'])->count();
        $criticalCount = (clone $query)->whereIn('status', ['Open', 'In Progress'])->where('priority', 'Critical')->count();
        $resolvedCount = (clone $query)->where('status', 'Resolved')->count();

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();
        $users = User::scopedStaff();

        return view('backend.pages.crm.tickets.index', compact(
            'tickets',
            'openCount',
            'criticalCount',
            'resolvedCount',
            'customers',
            'users'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        $ticketNo = 'TCK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        CrmTicket::create([
            'ticket_no'    => $ticketNo,
            'branch_id'    => $branchId,
            'customer_id'  => $request->customer_id,
            'assigned_to'  => $request->assigned_to ?: auth()->id(),
            'subject'      => $request->subject,
            'description'  => $request->description,
            'priority'     => $request->priority ?: 'Medium',
            'status'       => 'Open',
        ]);

        return redirect()->back()->with('success', __('Support Ticket #' . $ticketNo . ' created successfully!'));
    }

    public function updateStatus(Request $request, $id)
    {
        $ticket = CrmTicket::findOrFail($id);

        $data = [
            'status'           => $request->status,
            'resolution_notes' => $request->resolution_notes ?: $ticket->resolution_notes,
        ];

        if ($request->status == 'Resolved' || $request->status == 'Closed') {
            $data['resolved_at'] = Carbon::now();
        }

        $ticket->update($data);

        return redirect()->back()->with('success', __('Ticket status updated successfully!'));
    }

    public function destroy($id)
    {
        $ticket = CrmTicket::findOrFail($id);
        $ticket->delete();

        return redirect()->back()->with('success', __('Ticket deleted successfully!'));
    }

    public function create()
    {
        return redirect()->route('crm.tickets.index');
    }

}
