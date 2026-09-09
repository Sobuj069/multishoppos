<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmWhatsappTemplate;
use App\Models\Customer;
use Illuminate\Http\Request;

class CrmWhatsappController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        // Seed default templates if empty
        if (CrmWhatsappTemplate::count() === 0) {
            $this->seedDefaults();
        }

        $templates = CrmWhatsappTemplate::when($branchId, fn($q) => $q->where('branch_id', $branchId)->orWhereNull('branch_id'))
            ->latest()
            ->get();

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->whereNotNull('phone')
            ->orderBy('name')
            ->get();

        return view('backend.pages.crm.whatsapp.index', compact('templates', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'template_text' => 'required|string',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        CrmWhatsappTemplate::create([
            'branch_id'     => $branchId,
            'title'         => $request->title,
            'category'      => $request->category ?: 'General',
            'template_text' => $request->template_text,
        ]);

        return redirect()->back()->with('success', __('WhatsApp template created successfully!'));
    }

    public function update(Request $request, $id)
    {
        $template = CrmWhatsappTemplate::findOrFail($id);

        $request->validate([
            'title'         => 'required|string|max:255',
            'template_text' => 'required|string',
        ]);

        $template->update([
            'title'         => $request->title,
            'category'      => $request->category,
            'template_text' => $request->template_text,
        ]);

        return redirect()->back()->with('success', __('WhatsApp template updated successfully!'));
    }

    public function destroy($id)
    {
        $template = CrmWhatsappTemplate::findOrFail($id);
        $template->delete();

        return redirect()->back()->with('success', __('WhatsApp template deleted successfully!'));
    }

    private function seedDefaults()
    {
        $comName = get_setting('com_name') ?: 'MultiShop POS';
        $defaults = [
            [
                'title' => '🧾 Invoice & Receipt Copy',
                'category' => 'Invoice Receipt',
                'template_text' => "প্রিয় {customer_name},\n{$comName}-এ কেনাকাটা করার জন্য ধন্যবাদ! আপনার ইনভয়েস নং #{invoice_no} সফলভাবে তৈরি হয়েছে।\nযেকোনো সহযোগিতায় আমরা সর্বদা প্রস্তুত।\n- {$comName}",
            ],
            [
                'title' => '🔔 Polite Due Payment Reminder',
                'category' => 'Due Reminder',
                'template_text' => "আসসালামু আলাইকুম {customer_name},\n{$comName}-এ আপনার পূর্বের কেনাকাটায় ৳{due_amount} বকেয়া রয়েছে। অনুগ্রহ করে বকেয়া পরিশোধে সহযোগিতা করবেন।\nধন্যবাদ,\n{$comName}",
            ],
            [
                'title' => '🎁 VIP Exclusive Offer Voucher',
                'category' => 'VIP Promo',
                'template_text' => "অভিনন্দন {customer_name}!\n{$comName}-এর বিশেষ VIP কাস্টমার হিসেবে আপনার জন্য পরবর্তী কেনাকাটায় ১০% বিশেষ ছাড় কুপন 'VIP10' প্রযোজ্য।\nআজই ভিজিট করুন আমাদের আউটলেটে!",
            ],
            [
                'title' => '🎂 Birthday Greeting & Gift Offer',
                'category' => 'Birthday Wish',
                'template_text' => "শুভ জন্মদিন {customer_name}! 🎂\n{$comName} পরিবারের পক্ষ থেকে আপনার জীবনের প্রতিটি দিন হোক আনন্দময়। আপনার জন্মদিনের বিশেষ উপহার হিসেবে পরবর্তী কেনাকাটায় থাকছে বিশেষ সারপ্রাইজ ডিসকাউন্ট!",
            ]
        ];

        foreach ($defaults as $d) {
            CrmWhatsappTemplate::create($d);
        }
    }
}
