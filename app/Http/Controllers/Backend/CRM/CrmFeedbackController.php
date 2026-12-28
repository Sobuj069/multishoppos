<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmFeedback;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class CrmFeedbackController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = CrmFeedback::with('customer', 'staff', 'branch')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));

        if ($request->filled('rating') && $request->rating != 'all') {
            $query->where('rating', $request->rating);
        }

        $feedbacks = (clone $query)->latest()->paginate(25)->appends($request->all());

        // NPS & Satisfaction Metrics
        $allFeedbacks = (clone $query)->get();
        $totalReviews = $allFeedbacks->count();
        $avgRating = $totalReviews > 0 ? round($allFeedbacks->avg('rating'), 1) : 5.0;

        $promoters = $allFeedbacks->whereIn('rating', [4, 5])->count();
        $detractors = $allFeedbacks->whereIn('rating', [1, 2])->count();
        $npsScore = $totalReviews > 0 ? round((($promoters - $detractors) / $totalReviews) * 100, 1) : 100;

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();
        $staffMembers = User::scopedStaff();

        return view('backend.pages.crm.feedback.index', compact(
            'feedbacks',
            'totalReviews',
            'avgRating',
            'npsScore',
            'customers',
            'staffMembers'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rating'      => 'required|integer|min:1|max:5',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        $rating = (int)$request->rating;
        $npsCategory = $rating >= 4 ? 'Promoter' : ($rating === 3 ? 'Passive' : 'Detractor');

        CrmFeedback::create([
            'branch_id'    => $branchId,
            'customer_id'  => $request->customer_id,
            'staff_id'     => $request->staff_id ?: auth()->id(),
            'rating'       => $rating,
            'nps_category' => $npsCategory,
            'comments'     => $request->comments,
        ]);

        return redirect()->back()->with('success', __('Customer feedback logged successfully!'));
    }

    public function destroy($id)
    {
        $feedback = CrmFeedback::findOrFail($id);
        $feedback->delete();

        return redirect()->back()->with('success', __('Feedback entry deleted successfully!'));
    }
}
