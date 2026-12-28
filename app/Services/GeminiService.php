<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class GeminiService
{
    protected $apiUrl;
    protected ?string $apiKey;
    protected string $model = 'gemini-3.6-flash';
    protected array $candidateModels = [
        'gemini-3.6-flash',
        'gemini-3.5-flash',
        'gemini-3.5-flash-lite',
        'gemini-3.1-flash-lite',
        'gemini-flash-lite-latest',
        'gemini-3-flash-preview',
    ];

    public function __construct(?string $apiKey = null)
    {
        $this->apiUrl = 'https://text.pollinations.ai/';
        $this->apiKey = $apiKey ?: config('services.gemini.key', env('GEMINI_API_KEY', env('AI_API_KEY', '')));
    }

    protected function scopedProductQuery()
    {
        $query = \App\Models\Product::query();
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $filterBranchId = session('branch_filter_id', null);
        if (!empty($scopedBranchIds) || $filterBranchId) {
            $validIds = function_exists('get_valid_branch_product_ids')
                ? get_valid_branch_product_ids($filterBranchId ?: null)
                : [];
            $query->whereIn('id', !empty($validIds) ? $validIds : [0]);
        }
        return $query;
    }

    public function analyzeDiscrepancy($auditData)
    {
        $prompt = $this->generatePrompt($auditData);
        return $this->generateResponse($prompt);
    }

    public function generateResponse($prompt)
    {
        $promptText = mb_strtolower(trim($prompt));
        
        // 1. Basic Greetings & Introduction (exact or starting with greeting)
        if (preg_match('/^(hi|hello|hey|হ্যালো|হাই|সালাম|assalamu|asalamu|kemon|কেমন)\b/u', $promptText)) {
            return "হ্যালো! আমি SMCloudIT AI (এসএম ক্লাউড আইটি এআই) অ্যাসিস্ট্যান্ট।\n" .
                   "আমি আপনার মাল্টিশপ POS এর স্টক, আজকের সেলস, লাভ-ক্ষতি, ব্যাংক ব্যালেন্স, কাস্টমার ডিউ এবং যেকোনো সমস্যার সমাধান দিতে প্রস্তুত।\n\n" .
                   "💡 আপনি নিচের যেকোনো বিষয়ে প্রশ্ন করতে পারেন:\n" .
                   "• 'আজকের সেলস কত?'\n" .
                   "• 'স্টক সামারি দেখাও'\n" .
                   "• 'ব্যাংক ব্যালেন্স কত?'\n" .
                   "• 'কোন প্রোডাক্টের স্টক শেষ?'\n" .
                   "• '[প্রোডাক্টের নাম] এর স্টক ও দাম কত?'\n" .
                   "• 'সফটওয়্যার ব্যবহার ও সমাধানের নিয়ম'";
        }

        // 2. Specific Product Match Check FIRST (e.g. "38mm sticker koto stock asy", "laptop price", etc.)
        $matchedProduct = $this->findProductMatch($promptText);
        if ($matchedProduct) {
            return $matchedProduct;
        }

        // 3. Software Guide / Manual / Features
        if (str_contains($promptText, 'bebohar') || str_contains($promptText, 'guide') || str_contains($promptText, 'manual') || 
            str_contains($promptText, 'ব্যবহার') || str_contains($promptText, 'কিভাবে চালাব') || str_contains($promptText, 'help') || 
            str_contains($promptText, 'সাহায্য') || str_contains($promptText, 'solution') || str_contains($promptText, 'সমাধান')) {
            return "🚀 **SMCloudIT MultiShop POS গাইড ও সমাধান:**\n\n" .
                   "১. **পস সেল (POS / Invoice):** 'POS' বা 'Invoice' মেনু থেকে প্রোডাক্ট বারকোড স্ক্যান বা সিলেক্ট করে কাস্টমার ও পেমেন্ট মেথড দিয়ে সেল সম্পন্ন করুন।\n" .
                   "২. **পারচেজ ও স্টক (Purchase):** সাপ্লায়ার সিলেক্ট করে আইটেম রেট, কোয়ান্টিটি এবং প্রযোজ্য ক্ষেত্রে IMEI/সিরিয়াল ও ওয়ারেন্টি দিয়ে স্টক ইন করুন।\n" .
                   "৩. **কাস্টমার ডিউ কালেকশন:** Customer List থেকে কালেকশন বা Invoice এ গিয়ে আংশিক পেমেন্ট রিসিভ করতে পারেন। (নোট: Unknown Customer এ বাকিতে সেল করা যায় না)।\n" .
                   "৪. **ব্যাংক ও ক্যাশ (Accounts):** ব্যাংক ডিপোজিট, উইথড্র ও ফান্ড ট্রান্সফারের হিসাব স্বয়ংক্রিয়ভাবে ব্যালেন্স শিটে যোগ হয়।\n" .
                   "৫. **রিপোর্টস (Reports):** Daily Summary, Profit & Loss, Item Sales, Stock Alert, VAT ও Expense রিপোর্ট যেকোনো সময় প্রিন্ট বা এক্সপোর্ট করা যায়।\n" .
                   "৬. **প্রিন্টার ও বারকোড:** Thermal Printer (80mm/58mm) ও A4 সাইজ ইনভয়েস প্রিন্ট সাপোর্ট করে।\n\n" .
                   "কোনো নির্দিষ্ট ফিচার বা সমস্যা সম্পর্কে জানতে সরাসরি লিখুন!";
        }

        // 4. Printer / Hardware Troubleshooting
        if (str_contains($promptText, 'printer') || str_contains($promptText, 'print') || str_contains($promptText, 'প্রিন্টার') || str_contains($promptText, 'প্রিন্ট') || str_contains($promptText, 'pos print')) {
            return "🖨️ **প্রিন্টার ও প্রিন্ট সমাধান টিপস:**\n\n" .
                   "১. **থার্মাল প্রিন্টার (80mm/58mm):** পেজের সাইজ '80mm' বা '58mm Roll' সিলেক্ট করুন এবং Print Settings এ 'Margins: None' এবং 'Headers/Footers: Off' করে দিন।\n" .
                   "২. **A4 ইনভয়েস প্রিন্ট:** ইনভয়েস ভিউ পেজে গিয়ে সরাসরি A4 Print বাটনে ক্লিক করুন।\n" .
                   "৩. **বারকোড স্টিকার প্রিন্ট:** 'Product -> Barcode Generate' মেনু থেকে লেবেল পেপার সাইজ (e.g. 38x25mm) অনুযায়ী স্টিকার প্রিন্ট করুন।\n" .
                   "৪. **প্রিন্ট ফাঁকা আসলে:** ড্রাইভার পেপার সাইজ এবং মার্জিন সেটিংস চেক করুন।";
        }

        // 5. Bank Balance & Cash Liquidity Query
        if (str_contains($promptText, 'bank') || str_contains($promptText, 'balance') || str_contains($promptText, 'ব্যাংক') || 
            str_contains($promptText, 'টাকা') || str_contains($promptText, 'ব্যালেন্স') || str_contains($promptText, 'cash') || str_contains($promptText, 'ক্যাশ')) {
            try {
                $accounts = \App\Models\BankAccount::get();
                $totalBalance = 0;
                $details = "";
                foreach ($accounts as $acc) {
                    $bal = (function_exists('current_balance') && auth()->check()) 
                        ? current_balance($acc->id) 
                        : ($acc->opening_balance + \App\Models\BankTransaction::where('bank_id', $acc->id)->where('trans_type', 'deposit')->sum('amount') - \App\Models\BankTransaction::where('bank_id', $acc->id)->where('trans_type', 'withdraw')->sum('amount'));
                    $totalBalance += $bal;
                    $details .= "• {$acc->bank_name}: " . number_format($bal, 2) . " টাকা\n";
                }
                return "🏦 **ব্যাংক ও ক্যাশ ব্যালেন্স সামারি:**\n\n" .
                       $details . "\n" .
                       "💰 **সর্বমোট লিকুইড ব্যালেন্স:** " . number_format($totalBalance, 2) . " টাকা।";
            } catch (\Exception $e) {
                return "ব্যাংক ব্যালেন্স ডাটা লোড করতে সমস্যা হয়েছে: " . $e->getMessage();
            }
        }

        // 6. Today's Sales Query
        if (!str_contains($promptText, 'kivaby') && !str_contains($promptText, 'how to') && 
            (str_contains($promptText, 'today sale') || str_contains($promptText, 'ajker sale') || str_contains($promptText, 'আজকের সেল') || 
             str_contains($promptText, 'আজকে কত বিক্রি') || str_contains($promptText, 'daily sale') || str_contains($promptText, 'বিক্রি'))) {
            try {
                $todaySales = \App\Models\Invoice::whereDate('created_at', today())->sum('total_amount');
                $todayPaid = \App\Models\Invoice::whereDate('created_at', today())->sum('total_paid');
                $todayDue = \App\Models\Invoice::whereDate('created_at', today())->sum('total_due');
                $todayCount = \App\Models\Invoice::whereDate('created_at', today())->count();
                $todayDiscount = \App\Models\Invoice::whereDate('created_at', today())->sum('discount_amount');

                return "📊 **আজকের সেলস রিপোর্ট (" . date('d M, Y') . "):**\n\n" .
                       "• মোট ইনভয়েস: {$todayCount} টি\n" .
                       "• মোট বিক্রয় মূল্য: " . number_format($todaySales, 2) . " টাকা\n" .
                       "• ক্যাশ/ব্যাংক রিসিভ: " . number_format($todayPaid, 2) . " টাকা\n" .
                       "• আজকের বাকী/ডিউ: " . number_format($todayDue, 2) . " টাকা\n" .
                       "• মোট ডিসকাউন্ট: " . number_format($todayDiscount, 2) . " টাকা";
            } catch (\Exception $e) {
                return "সেলস ডাটা আনতে সমস্যা হয়েছে।";
            }
        }

        // 7. This Month's Sales & Purchases Query
        if (str_contains($promptText, 'mash') || str_contains($promptText, 'month') || str_contains($promptText, 'মাসিক') || str_contains($promptText, 'চলতি মাস')) {
            try {
                $monthSales = \App\Models\Invoice::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_amount');
                $monthInvoices = \App\Models\Invoice::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
                $monthPurchases = \App\Models\Purchase::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_amount');
                $monthExpenses = \App\Models\Expense::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount');

                return "📅 **চলতি মাসের (" . date('F Y') . ") বিজনেস সামারি:**\n\n" .
                       "• মোট সেলস: " . number_format($monthSales, 2) . " টাকা ({$monthInvoices} টি ইনভয়েস)\n" .
                       "• মোট পারচেজ: " . number_format($monthPurchases, 2) . " টাকা\n" .
                       "• মোট খরচ (Expense): " . number_format($monthExpenses, 2) . " টাকা";
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 8. Today's Purchases Query
        if (str_contains($promptText, 'purchase') || str_contains($promptText, 'ক্রয়') || str_contains($promptText, 'কেনা') || str_contains($promptText, 'পারচেজ')) {
            try {
                $todayPurchases = \App\Models\Purchase::whereDate('created_at', today())->sum('total_amount');
                $todayPaid = \App\Models\Purchase::whereDate('created_at', today())->sum('total_paid');
                $todayDue = \App\Models\Purchase::whereDate('created_at', today())->sum('total_due');
                $todayCount = \App\Models\Purchase::whereDate('created_at', today())->count();

                return "📦 **আজকের পারচেজ সামারি:**\n\n" .
                       "• মোট পারচেজ চালান: {$todayCount} টি\n" .
                       "• মোট পারচেজ অ্যামাউন্ট: " . number_format($todayPurchases, 2) . " টাকা\n" .
                       "• সাপ্লায়ারকে পেইড: " . number_format($todayPaid, 2) . " টাকা\n" .
                       "• সাপ্লায়ার ডিউ: " . number_format($todayDue, 2) . " টাকা";
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 9. Expenses Today / Breakdown Query
        if (str_contains($promptText, 'expense') || str_contains($promptText, 'khoroch') || str_contains($promptText, 'খরচ') || str_contains($promptText, 'ব্যয়')) {
            try {
                $todayExpenses = \App\Models\Expense::whereDate('created_at', today())->sum('amount');
                $recentExpenses = \App\Models\Expense::whereDate('created_at', today())->latest()->take(5)->get();
                
                $msg = "💸 **আজকের মোট খরচ (Expense):** " . number_format($todayExpenses, 2) . " টাকা।\n";
                if ($recentExpenses->count() > 0) {
                    $msg .= "\nবিবরণ:\n";
                    foreach($recentExpenses as $exp) {
                        $msg .= "• " . ($exp->purpose ?? $exp->name ?? 'Expense') . ": " . number_format($exp->amount, 2) . " টাকা\n";
                    }
                }
                return $msg;
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 10. Customer Due & Receivables Query
        if (str_contains($promptText, 'customer due') || str_contains($promptText, 'bakir taka') || str_contains($promptText, 'বাকী') || 
            str_contains($promptText, 'কাস্টমার ডিউ') || str_contains($promptText, 'পাওনা')) {
            try {
                $totalCustomerDue = \App\Models\Customer::sum('due_amount') + \App\Models\Invoice::sum('total_due');
                $topDueCustomers = \App\Models\Customer::where('due_amount', '>', 0)->orderBy('due_amount', 'desc')->take(5)->get();

                $msg = "👥 **কাস্টমার মোট বাকী (Due / Receivables):** " . number_format($totalCustomerDue, 2) . " টাকা।\n";
                if ($topDueCustomers->count() > 0) {
                    $msg .= "\nসর্বোচ্চ বাকী থাকা কাস্টমারগণ:\n";
                    foreach ($topDueCustomers as $c) {
                        $msg .= "• {$c->name} ({$c->phone}): " . number_format($c->due_amount, 2) . " টাকা\n";
                    }
                }
                return $msg;
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 11. Supplier Due & Payables Query
        if (str_contains($promptText, 'supplier due') || str_contains($promptText, 'সাপ্লায়ার ডিউ') || str_contains($promptText, 'দেনা') || str_contains($promptText, 'মহাজন')) {
            try {
                $totalSupplierDue = \App\Models\Supplier::sum('due_amount') + \App\Models\Purchase::sum('total_due');
                $topDueSuppliers = \App\Models\Supplier::where('due_amount', '>', 0)->orderBy('due_amount', 'desc')->take(5)->get();

                $msg = "🏬 **সাপ্লায়ারদের মোট প্রদেয় (Payables / Due):** " . number_format($totalSupplierDue, 2) . " টাকা।\n";
                if ($topDueSuppliers->count() > 0) {
                    $msg .= "\nশীর্ষ প্রদেয় সাপ্লায়ারগণ:\n";
                    foreach ($topDueSuppliers as $s) {
                        $msg .= "• {$s->name} ({$s->phone}): " . number_format($s->due_amount, 2) . " টাকা\n";
                    }
                }
                return $msg;
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 12. Out of Stock Items Query
        if (str_contains($promptText, 'stock out') || str_contains($promptText, 'stok out') || str_contains($promptText, 'আউট অব স্টক') || 
            str_contains($promptText, 'স্টক শেষ') || (str_contains($promptText, 'স্টক') && str_contains($promptText, 'নেই'))) {
            try {
                $outOfStockItems = $this->scopedProductQuery()->where('main_qty', '<=', 0)->take(15)->get(['name', 'barcode']);
                if ($outOfStockItems->count() > 0) {
                    $msg = "⚠️ **বর্তমানে এই প্রোডাক্টগুলোর স্টক শূন্য (0):**\n\n";
                    foreach ($outOfStockItems as $item) {
                        $msg .= "• {$item->name} (" . ($item->barcode ?? 'N/A') . ")\n";
                    }
                    if ($outOfStockItems->count() == 15) {
                        $msg .= "\n...এবং আরও আইটেম রয়েছে। দ্রুত পারচেজ করে স্টক রিলোড করুন।";
                    }
                    return $msg;
                }
                return "🎉 মাশাল্লাহ! বর্তমানে আপনার সব প্রোডাক্টের স্টক সচল আছে, কোনো প্রোডাক্টই আউট-অব-স্টক নেই।";
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 13. Low Stock Alert Query
        if (str_contains($promptText, 'low stock') || str_contains($promptText, 'কম স্টক') || str_contains($promptText, 'অল্প স্টক')) {
            try {
                $lowStock = $this->scopedProductQuery()->where('main_qty', '>', 0)->where('main_qty', '<=', 5)->take(10)->get();
                if ($lowStock->count() > 0) {
                    $msg = "🔔 **লো-স্টক অ্যালার্ট (৫ বা তার কম কোয়ান্টিটি):**\n\n";
                    foreach($lowStock as $p) {
                        $msg .= "• {$p->name}: মাত্র {$p->main_qty} পিস বাকী।\n";
                    }
                    return $msg;
                }
                return "বর্তমানে কোনো প্রোডাক্টে লো-স্টক সতর্কবার্তা নেই।";
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 14. General Stock Summary Query
        if (str_contains($promptText, 'stock summary') || str_contains($promptText, 'inventory') || 
            str_contains($promptText, 'স্টক সামারি') || str_contains($promptText, 'ইনভেন্টরি') || str_contains($promptText, 'মালামাল')) {
            return "📦 **আপনার বর্তমান ইনভেন্টরি ও স্টক সামারি:**\n\n" . $this->getInventorySummary();
        }

        // 15. Activity Log / Deletes Query
        if (str_contains($promptText, 'delete') || str_contains($promptText, 'মুছে') || str_contains($promptText, 'activity') || 
            str_contains($promptText, 'অ্যাক্টিভিটি') || str_contains($promptText, 'history') || str_contains($promptText, 'কে কি করেছে')) {
            try {
                $query = \App\Models\ActivityLog::whereDate('created_at', today())->latest();
                if (str_contains($promptText, 'delete') || str_contains($promptText, 'মুছে')) {
                    $query->where('action', 'LIKE', '%delete%');
                    $label = "আজকের ডিলিট হওয়া রেকর্ডসমূহ";
                } else {
                    $label = "আজকের সাম্প্রতিক সিস্টেম অ্যাক্টিভিটি";
                }

                $recentLogs = $query->take(10)->get();
                if ($recentLogs->count() > 0) {
                    $logMsg = "📋 **{$label}:**\n\n";
                    foreach($recentLogs as $log) {
                        $logMsg .= "• " . ($log->description ?? $log->action) . " (" . $log->created_at->format('h:i A') . ")\n";
                    }
                    return $logMsg;
                }
                return "আজকে কোনো অ্যাক্টিভিটি বা ডিলিট রেকর্ড পাওয়া যায়নি।";
            } catch (\Exception $e) {
                return "অ্যাক্টিভিটি লগ চেক করতে সমস্যা হচ্ছে।";
            }
        }

        // Fallback default
        return "দুঃখিত, আমি প্রশ্নটি সম্পূর্ণ বুঝতে পারিনি। আমি SMCloudIT AI অ্যাসিস্ট্যান্ট—স্টক, সেলস, ব্যাংক ব্যালেন্স, কাস্টমার/সাপ্লায়ার ডিউ ও সফটওয়্যার ব্যবহারের যেকোনো সমাধানে সাহায্য করতে পারি। (যেমন: 'আজকের সেলস', 'ল্যাপটপের স্টক কত', 'ব্যাংক ব্যালেন্স', বা 'প্রিন্টার সমস্যা')।";
    }

    public function findProductMatch($promptText)
    {
        try {
            $clean = preg_replace('/[^\p{L}\p{N}\s\.\-]/u', ' ', $promptText);
            $words = preg_split('/\s+/', trim($clean));
            
            $stopWords = [
                'koto', 'kotu', 'stock', 'stok', 'asy', 'ase', 'er', 'dam', 'price', 'rate', 'koita', 
                'how', 'much', 'is', 'the', 'what', 'about', 'of', 'please', 'dekhao', 'bolo', 'ache',
                'কত', 'আছে', 'দাম', 'দর', 'এর', 'স্টক', 'কয়টা', 'আইটেম', 'প্রোডাক্ট', 'পণ্য', 'টি', 'পিস',
                'details', 'info', 'show', 'check', 'khoj', 'khujo', 'lagbe', 'ase ni', 'koi'
            ];
            
            $searchTerms = array_values(array_filter($words, function($w) use ($stopWords) {
                return mb_strlen($w) >= 2 && !in_array(mb_strtolower($w), $stopWords);
            }));

            if (empty($searchTerms)) {
                return null;
            }

            // 1. Try finding product where name or barcode matches multiple terms (strictly tenant/branch scoped)
            $query = $this->scopedProductQuery();
            foreach ($searchTerms as $term) {
                $query->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%')
                      ->orWhere('barcode', 'LIKE', '%' . $term . '%');
                });
            }
            $product = $query->first();

            // 2. If not matched, try searching with top terms
            if (!$product && count($searchTerms) >= 1) {
                $product = $this->scopedProductQuery()->where('name', 'LIKE', '%' . $searchTerms[0] . '%')->first();
            }

            if ($product) {
                $rackName = $product->racks->pluck('name')->implode(', ') ?: 'N/A';
                $stockText = function_exists('product_stock') ? product_stock($product) : ($product->main_qty . ' ' . ($product->unit->name ?? 'pcs'));
                $hasImei = ($product->imei == 1 || $product->imei == '1' || $product->has_serial == 1) ? 'হ্যাঁ (IMEI/Serial Tracking Enabled)' : 'না';
                $warrantyText = $product->has_warranty ? ($product->warranty_value . ' ' . $product->warranty_unit) : 'ওয়ারেন্টি নেই';

                return "🏷️ **'{$product->name}' এর বিস্তারিত তথ্য:**\n\n" .
                       "• **বর্তমান স্টক:** {$stockText}\n" .
                       "• **বিক্রয় মূল্য:** " . number_format($product->selling_price ?? 0, 2) . " টাকা\n" .
                       "• **ক্রয় মূল্য (Cost):** " . number_format($product->purchase_price ?? 0, 2) . " টাকা\n" .
                       "• **বারকোড:** " . ($product->barcode ?? 'N/A') . "\n" .
                       "• **রেক (Rack):** {$rackName}\n" .
                       "• **ওয়ারেন্টি:** {$warrantyText}\n" .
                       "• **সিরিয়াল/IMEI:** {$hasImei}";
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getInventorySummary()
    {
        try {
            $totalProducts = $this->scopedProductQuery()->where('is_service', 0)->count();
            $topStockItems = $this->scopedProductQuery()->where('is_service', 0)->take(5)->get();
            
            $totalPurchaseValue = $this->scopedProductQuery()->where('is_service', 0)->sum(DB::raw('purchase_price'));
            $totalSalesValue = $this->scopedProductQuery()->where('is_service', 0)->sum(DB::raw('selling_price'));
            
            $summary = "• **মোট ইউনিক প্রোডাক্ট:** {$totalProducts} টি\n";
            $summary .= "• **গড় ক্যাটালগ ক্রয়মূল্য:** " . number_format($totalPurchaseValue, 2) . " টাকা\n";
            $summary .= "• **গড় ক্যাটালগ বিক্রয়মূল্য:** " . number_format($totalSalesValue, 2) . " টাকা\n\n";
            
            if ($topStockItems->count() > 0) {
                $summary .= "🔝 **কয়েকটি প্রোডাক্ট ও বর্তমান লাইভ স্টক:**\n";
                foreach($topStockItems as $p) {
                    $stock = function_exists('product_stock') ? product_stock($p) : ($p->main_qty . ' pcs');
                    $summary .= "  • {$p->name}: **{$stock}** (বিক্রয় মূল্য: " . number_format($p->selling_price, 2) . " টাকা)\n";
                }
            }
            
            return $summary;
        } catch (\Exception $e) {
            return "ইনভেন্টরি সামারি লোড করতে ব্যর্থ: " . $e->getMessage();
        }
    }

    public function getGlobalSummary()
    {
        try {
            $summary = "=== SMCloudIT MULTISHOP POS REAL-TIME BUSINESS DATA SNAPSHOT ===\n";
            
            // 1. Inventory & Products (strictly scoped)
            $totalProducts = $this->scopedProductQuery()->where('is_service', 0)->count();
            $summary .= "Inventory: Total {$totalProducts} unique items in catalog.\n";
            
            // 2. Sales Today & This Month
            $todaySales = \App\Models\Invoice::whereDate('created_at', today())->sum('total_amount');
            $todayPaid = \App\Models\Invoice::whereDate('created_at', today())->sum('total_paid');
            $todayDue = \App\Models\Invoice::whereDate('created_at', today())->sum('total_due');
            $todayInvoices = \App\Models\Invoice::whereDate('created_at', today())->count();
            $monthSales = \App\Models\Invoice::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_amount');
            $summary .= "Sales Today: Total " . number_format($todaySales, 2) . " BDT ({$todayInvoices} invoices), Cash Received: " . number_format($todayPaid, 2) . ", Due: " . number_format($todayDue, 2) . "\n";
            $summary .= "Sales This Month: " . number_format($monthSales, 2) . " BDT\n";
            
            // 3. Purchases Today & This Month
            $todayPurchases = \App\Models\Purchase::whereDate('created_at', today())->sum('total_amount');
            $monthPurchases = \App\Models\Purchase::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_amount');
            $summary .= "Purchases Today: " . number_format($todayPurchases, 2) . " BDT | This Month: " . number_format($monthPurchases, 2) . " BDT\n";
            
            // 4. Expenses Today & This Month
            $todayExpenses = \App\Models\Expense::whereDate('created_at', today())->sum('amount');
            $monthExpenses = \App\Models\Expense::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount');
            $summary .= "Expenses Today: " . number_format($todayExpenses, 2) . " BDT | This Month: " . number_format($monthExpenses, 2) . " BDT\n";
            
            // 5. Financials (Live Bank Accounts)
            $accounts = \App\Models\BankAccount::get();
            $totalLiquid = 0;
            $bankStr = [];
            foreach ($accounts as $acc) {
                $bal = (function_exists('current_balance') && auth()->check()) 
                    ? current_balance($acc->id) 
                    : ($acc->opening_balance + \App\Models\BankTransaction::where('bank_id', $acc->id)->where('trans_type', 'deposit')->sum('amount') - \App\Models\BankTransaction::where('bank_id', $acc->id)->where('trans_type', 'withdraw')->sum('amount'));
                $totalLiquid += $bal;
                $bankStr[] = "{$acc->bank_name}: " . number_format($bal, 2);
            }
            $summary .= "Bank Accounts: " . implode(', ', $bankStr) . " | Total Liquid Balance: " . number_format($totalLiquid, 2) . " BDT\n";
            
            // 6. Customers & Suppliers Receivables/Payables
            $customerCount = \App\Models\Customer::count();
            $totalCustomerDue = \App\Models\Customer::sum('due_amount') + \App\Models\Invoice::sum('total_due');
            $supplierCount = \App\Models\Supplier::count();
            $totalSupplierDue = \App\Models\Supplier::sum('due_amount') + \App\Models\Purchase::sum('total_due');
            $summary .= "Network: {$customerCount} customers (Total Receivables/Due: " . number_format($totalCustomerDue, 2) . " BDT) | {$supplierCount} suppliers (Total Payables: " . number_format($totalSupplierDue, 2) . " BDT)\n";
            
            // 7. Recent System Activity
            $recentLogs = \App\Models\ActivityLog::whereDate('created_at', today())->latest()->take(8)->get();
            if ($recentLogs->count() > 0) {
                $summary .= "Recent Activity Logs (Today):\n";
                foreach($recentLogs as $log) {
                    $summary .= "- " . ($log->description ?? $log->action) . " (" . $log->created_at->format('h:i A') . ")\n";
                }
            }
            
            return $summary;
        } catch (\Exception $e) {
            return "Data summary currently unavailable: " . $e->getMessage();
        }
    }

    private function generatePrompt($data)
    {
        $logSummary = "";
        if (isset($data['logs'])) {
            foreach ($data['logs'] as $log) {
                $logSummary .= "- [{$log->created_at}] {$log->action}: {$log->description}\n";
            }
        }

        $productName = $data['product']->name ?? 'Product';
        $theor = $data['theoretical_stock'] ?? 0;
        $actual = $data['actual_stock'] ?? 0;

        return "You are an expert Inventory Auditor powered by SMCloudIT AI.
        Product: {$productName}.
        Theoretical: {$theor}, Actual: {$actual}.
        Analyze this inventory discrepancy and provide a clear solution in Bengali.";
    }

    /**
     * Intelligently map Excel headers to POS product attributes
     * using Gemini AI with fallback heuristic matching.
     *
     * @param array $headers
     * @param array $sampleRows
     * @param string|null $userPrompt
     * @return array
     */
    public function mapColumns(array $headers, array $sampleRows = [], ?string $userPrompt = null): array
    {
        $aiMapping = null;
        if (!empty($this->apiKey)) {
            try {
                $aiMapping = $this->callGeminiMapping($headers, $sampleRows, $userPrompt);
            } catch (\Throwable $e) {
                Log::warning('Gemini AI mapping error: ' . $e->getMessage());
            }
        }

        // Fallback / merge with fuzzy heuristic matching
        $heuristicMapping = $this->heuristicMapping($headers);

        if (!empty($aiMapping) && is_array($aiMapping)) {
            // Keep AI mappings that actually match available headers
            $sanitized = [];
            foreach ($heuristicMapping as $field => $fallbackCol) {
                if (isset($aiMapping[$field]) && in_array($aiMapping[$field], $headers, true)) {
                    $sanitized[$field] = $aiMapping[$field];
                } else {
                    $sanitized[$field] = $fallbackCol;
                }
            }
            return $sanitized;
        }

        return $heuristicMapping;
    }

    /**
     * Query Gemini API for mapping
     */
    protected function callGeminiMapping(array $headers, array $sampleRows, ?string $userPrompt): ?array
    {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $this->model . ':generateContent?key=' . urlencode($this->apiKey);

        $promptText = "You are an intelligent data migration assistant for a multi-tenant Point of Sale (POS) system.\n";
        $promptText .= "The uploaded spreadsheet has these columns:\n";
        $promptText .= json_encode($headers, JSON_INVALID_UTF8_SUBSTITUTE) . "\n\n";

        if (!empty($sampleRows)) {
            $promptText .= "Here are the first few rows of data from the file:\n";
            $promptText .= json_encode(array_slice($sampleRows, 0, 3), JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE) . "\n\n";
        }

        if (!empty($userPrompt)) {
            $promptText .= "IMPORTANT - The user gave the following explicit instructions on how to map the columns:\n";
            $promptText .= "\"" . trim($userPrompt) . "\"\n\n";
        }

        $promptText .= "Map the Excel column headers to these standard product fields:\n";
        $promptText .= "- name: Product or item title / description (Required)\n";
        $promptText .= "- category: Product category or department name\n";
        $promptText .= "- brand: Brand or manufacturer name\n";
        $promptText .= "- purchase_price: Cost price / buying rate / wholesale price\n";
        $promptText .= "- selling_price: Retail price / sales price / MRP\n";
        $promptText .= "- main_qty: Opening stock / quantity / inventory balance\n";
        $promptText .= "- barcode: Product barcode / SKU / Item code\n";
        $promptText .= "- unit: Unit of measurement (e.g. Pcs, Kg, Box)\n";
        $promptText .= "- description: Detailed description or notes\n\n";
        $promptText .= "Return ONLY a valid, raw JSON object where keys are the field names above and values are the exact matching Excel column header string, or null if no appropriate column exists. Do not wrap in markdown quotes if possible, or use standard ```json block.";

        $payload = [
            'contents' => [
                ['parts' => [['text' => $promptText]]]
            ],
            'generationConfig' => [
                'temperature' => 0.1,
            ]
        ];

        foreach ($this->candidateModels as $candidateModel) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $candidateModel . ':generateContent?key=' . urlencode($this->apiKey);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE));

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200 && !empty($response)) {
                $data = json_decode($response, true);
                $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                if (!empty($rawText)) {
                    $cleanJson = preg_replace('/^```(?:json)?\s*/i', '', trim($rawText));
                    $cleanJson = preg_replace('/\s*```$/', '', $cleanJson);
                    $parsed = json_decode(trim($cleanJson), true);
                    if (is_array($parsed)) {
                        $this->model = $candidateModel;
                        return $parsed;
                    }
                }
            }

            if ($httpCode === 503) {
                continue; // Fast failover to next candidate model
            }

            if ($httpCode === 429) {
                sleep(2);
                continue;
            }
        }

        return null;
    }

    /**
     * Robust heuristic rule-based mapping fallback
     */
    public function heuristicMapping(array $headers): array
    {
        $mapping = [
            'name' => null,
            'category' => null,
            'brand' => null,
            'purchase_price' => null,
            'selling_price' => null,
            'main_qty' => null,
            'barcode' => null,
            'unit' => null,
            'description' => null,
        ];

        $fieldPatterns = [
            'name' => ['product', 'name', 'item', 'title', 'description', 'particular'],
            'category' => ['category', 'cat', 'group', 'type', 'class'],
            'brand' => ['brand', 'manufacturer', 'make', 'company'],
            'purchase_price' => ['purchase', 'cost', 'buy', 'buying', 'wholesale', 'p_price', 'c_price', 'cp'],
            'selling_price' => ['selling', 'sale', 'sales', 'retail', 'mrp', 'price', 'rate', 's_price', 'sp'],
            'main_qty' => ['stock', 'qty', 'quantity', 'balance', 'opening', 'count', 'inventory'],
            'barcode' => ['barcode', 'code', 'sku', 'upc', 'ean', 'item_code', 'id'],
            'unit' => ['unit', 'uom', 'measure', 'pcs'],
            'description' => ['detail', 'remarks', 'spec', 'info', 'note'],
        ];

        foreach ($fieldPatterns as $field => $patterns) {
            foreach ($headers as $h) {
                $hClean = strtolower(trim((string)$h));
                foreach ($patterns as $pat) {
                    if (str_contains($hClean, $pat)) {
                        $mapping[$field] = $h;
                        break 2;
                    }
                }
            }
        }

        return $mapping;
    }

    protected ?string $lastError = null;

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    /**
     * Extract product data directly from a PDF file using Gemini Multimodal AI
     */
    public function extractProductsFromPdf(string $pdfPath, ?string $userPrompt = null): ?array
    {
        $this->lastError = null;

        if (empty($this->apiKey)) {
            $this->lastError = 'Gemini API key is not configured. Please enter your Gemini API key.';
            return null;
        }

        if (!file_exists($pdfPath)) {
            $this->lastError = 'Uploaded PDF file was not found on the server.';
            return null;
        }

        $fileSize = filesize($pdfPath);
        if ($fileSize === 0) {
            $this->lastError = 'Uploaded PDF file is 0 bytes (empty).';
            return null;
        }

        $promptText = "You are an expert data migration assistant for a Point of Sale (POS) system.\n";
        $promptText .= "Analyze this PDF document (which may be an invoice, price list, quotation, catalog, or stock sheet).\n";
        $promptText .= "CRITICAL COMPLETENESS INSTRUCTION: You MUST extract EVERY SINGLE product and line item from the document from page 1 to the very last page. DO NOT STOP at 20 or 30 items! Do not summarize or sample. Even if there are hundreds of products, extract every item completely.\n";

        if (!empty($userPrompt)) {
            $promptText .= "Special User Instructions: " . trim($userPrompt) . "\n";
        }

        $promptText .= "\nReturn a compact JSON array of objects without extra indentation. Each object should have keys:\n";
        $promptText .= '{"name":"Required Product Name","category":"Category or null","brand":"Brand or null","purchase_price":0.00,"selling_price":0.00,"main_qty":1,"barcode":"Barcode/SKU or null","unit":"Pcs","description":null}' . "\n\n";
        $promptText .= "Return ONLY the raw JSON array starting with [ and ending with ]. No markdown formatting, code fences, or commentary. Capture ALL items from the entire document!";

        // Fast Path: Try extracting raw text from PDF streams first (0.01s vs 30s base64)
        $rawPdfText = $this->extractRawTextFromPdf($pdfPath);
        $useTextFastPath = (!empty($rawPdfText) && mb_strlen(trim($rawPdfText)) > 30);

        $payload = null;
        if ($useTextFastPath) {
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $promptText . "\n\n=== PDF DOCUMENT CONTENT ===\n" . mb_substr($rawPdfText, 0, 800000)
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'maxOutputTokens' => 8192,
                ]
            ];
        }

        // Validate JSON encoding of fast-path text
        $jsonPayload = $payload ? json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE) : false;

        // Fallback to multimodal inline_data if no text or if text cannot be cleanly encoded
        if (!$jsonPayload || empty($jsonPayload) || $jsonPayload === 'false') {
            $pdfBytes = file_get_contents($pdfPath);
            if (empty($pdfBytes)) {
                $this->lastError = 'Could not read PDF contents.';
                return null;
            }
            $base64Data = base64_encode($pdfBytes);
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'inline_data' => [
                                    'mime_type' => 'application/pdf',
                                    'data' => $base64Data,
                                ]
                            ],
                            [
                                'text' => $promptText,
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'maxOutputTokens' => 8192,
                ]
            ];
            $jsonPayload = json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE);
        }

        if (empty($jsonPayload) || $jsonPayload === 'false') {
            $this->lastError = 'Unable to prepare request payload for Gemini AI (JSON encoding error: ' . json_last_error_msg() . ').';
            return null;
        }

        $response = null;
        $httpCode = 0;
        $curlErr = null;
        $lastApiMsg = null;

        foreach ($this->candidateModels as $candidateModel) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $candidateModel . ':generateContent?key=' . urlencode($this->apiKey);

            for ($attempt = 1; $attempt <= 2; $attempt++) {
                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 120);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr = curl_error($ch);
                curl_close($ch);

                Log::info("Gemini Model Attempt: {$candidateModel} (attempt {$attempt}) -> HTTP {$httpCode}");

                if ($httpCode === 200 && !empty($response)) {
                    $this->model = $candidateModel;
                    break 2;
                }

                if ($httpCode === 503) {
                    $errData = json_decode((string)$response, true);
                    $lastApiMsg = $errData['error']['message'] ?? substr((string)$response, 0, 200);
                    // Fast failover: immediately try next candidate model instead of blocking on overloaded model
                    break;
                }

                if ($httpCode === 429) {
                    $errData = json_decode((string)$response, true);
                    $lastApiMsg = $errData['error']['message'] ?? substr((string)$response, 0, 200);
                    $sleepSeconds = 2;
                    if (preg_match('/retry in ([0-9]+(?:\.[0-9]+)?)s/i', (string)$lastApiMsg, $m)) {
                        $sleepSeconds = max(1, ceil((float)$m[1]));
                    }
                    sleep($sleepSeconds);
                    continue;
                }

                // Non-retryable error on this model (e.g. 404), try next model
                break;
            }
        }

        if (!empty($curlErr)) {
            $this->lastError = "Connection error to Gemini AI: " . $curlErr;
            Log::error("Gemini PDF cURL Error: " . $curlErr);
            return null;
        }

        if ($httpCode !== 200 || empty($response)) {
            $errData = json_decode((string)$response, true);
            $apiMsg = $errData['error']['message'] ?? $lastApiMsg ?? substr((string)$response, 0, 200);
            if ($httpCode === 503) {
                $this->lastError = "Google Gemini AI servers are currently experiencing high traffic (503 Service Unavailable). Please click Analyze again in a few seconds, or try entering an alternate Gemini API key.";
            } elseif ($httpCode === 400) {
                $this->lastError = "Gemini API rejected request (400): " . $apiMsg;
            } elseif ($httpCode === 429) {
                $this->lastError = "Google Gemini free quota / rate limit reached (429). Google limits free requests per minute. Please wait 15-30 seconds and try again, or enter another Gemini API key in the form.";
            } else {
                $this->lastError = "Gemini API error (HTTP {$httpCode}): " . $apiMsg;
            }
            Log::warning("Gemini PDF extraction failed with HTTP {$httpCode}: " . $apiMsg);
            return null;
        }

        $data = json_decode($response, true);
        $rawText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (empty($rawText)) {
            $this->lastError = "Gemini AI returned an empty response. The PDF may not contain recognizable text or table data.";
            return null;
        }

        // Robust JSON extraction
        $parsed = $this->parseJsonArrayFromText($rawText);
        if (empty($parsed)) {
            $this->lastError = "Gemini AI could not find product items in the PDF. Response snippet: " . substr(strip_tags($rawText), 0, 200);
            return null;
        }

        return $parsed;
    }

    /**
     * Extract array of product objects from text even if surrounded by commentary
     */
    protected function parseJsonArrayFromText(string $text): ?array
    {
        // 1. Direct decode if already pure JSON
        $trimmed = trim($text);
        $direct = json_decode($trimmed, true);
        if (is_array($direct)) {
            return $this->normalizeProductList($direct);
        }

        // 2. Strip code fences
        $clean = preg_replace('/```(?:json)?\s*/i', '', $trimmed);
        $clean = preg_replace('/\s*```/', '', $clean);
        $direct = json_decode(trim($clean), true);
        if (is_array($direct)) {
            return $this->normalizeProductList($direct);
        }

        // 3. Extract bracketed array [ ... ]
        if (preg_match('/\[\s*\{.*\}\s*\]/s', $trimmed, $m)) {
            $bracketed = json_decode($m[0], true);
            if (is_array($bracketed)) {
                return $this->normalizeProductList($bracketed);
            }
        }

        // 4. Extract wrapped object { "products": [ ... ] } or { "items": [ ... ] }
        if (preg_match('/\{.*\}/s', $trimmed, $m)) {
            $obj = json_decode($m[0], true);
            if (is_array($obj)) {
                return $this->normalizeProductList($obj);
            }
        }

        // 5. Truncated array repair: If JSON ends abruptly before closing bracket
        $cleanBracket = preg_replace('/```(?:json)?\s*/i', '', $trimmed);
        $cleanBracket = preg_replace('/\s*```/', '', $cleanBracket);
        $cleanBracket = trim($cleanBracket);
        $firstBracket = strpos($cleanBracket, '[');
        if ($firstBracket !== false) {
            $slice = substr($cleanBracket, $firstBracket);
            $lastBrace = strrpos($slice, '}');
            if ($lastBrace !== false) {
                $repaired = substr($slice, 0, $lastBrace + 1) . ']';
                $repairedArr = json_decode($repaired, true);
                if (is_array($repairedArr)) {
                    return $this->normalizeProductList($repairedArr);
                }
            }
        }

        return null;
    }

    /**
     * Normalize extracted list into a flat list of products
     */
    protected function normalizeProductList(array $data): ?array
    {
        // If data is keyed like ['products' => [...]] or ['items' => [...]]
        if (isset($data['products']) && is_array($data['products'])) {
            $data = $data['products'];
        } elseif (isset($data['items']) && is_array($data['items'])) {
            $data = $data['items'];
        } elseif (isset($data['data']) && is_array($data['data'])) {
            $data = $data['data'];
        }

        // Filter valid objects that have at least a name
        $valid = [];
        foreach ($data as $item) {
            if (is_array($item) && !empty($item['name'])) {
                $valid[] = $item;
            }
        }

        return !empty($valid) ? $valid : null;
    }

    /**
     * Ultra-fast native extraction of text from PDF stream objects
     */
    public function extractRawTextFromPdf(string $pdfPath): string
    {
        if (!file_exists($pdfPath)) return '';
        $content = @file_get_contents($pdfPath);
        if (empty($content)) return '';

        $text = '';
        // Look for stream ... endstream blocks
        if (preg_match_all('/stream[\r\n]+(.*?)[\r\n]+endstream/s', $content, $matches)) {
            foreach ($matches[1] as $stream) {
                $uncompressed = @gzuncompress($stream);
                if ($uncompressed === false) {
                    $uncompressed = @gzinflate($stream);
                }
                $data = ($uncompressed !== false) ? $uncompressed : $stream;

                // Extract text from (text) Tj
                if (preg_match_all('/\((.*?)\)\s*Tj/s', $data, $m)) {
                    $text .= implode(" ", $m[1]) . "\n";
                }
                // Extract text from [(text) ...] TJ
                if (preg_match_all('/\[(.*?)\]\s*TJ/s', $data, $m)) {
                    foreach ($m[1] as $item) {
                        if (preg_match_all('/\((.*?)\)/s', $item, $sub)) {
                            $text .= implode("", $sub[1]) . " ";
                        }
                    }
                    $text .= "\n";
                }
            }
        }

        // Unescape PDF characters
        $text = str_replace(['\\(', '\\)', '\\\\', '\\r', '\\n', '\\t'], ['(', ')', '\\', "\r", "\n", "\t"], $text);

        // Ensure valid UTF-8 encoding
        if (function_exists('mb_convert_encoding')) {
            $text = @mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        }

        // Strip non-printable ASCII / binary control characters (preserve tabs and newlines)
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', ' ', $text);
        // Collapse excessive whitespace
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/(\r?\n){3,}/', "\n\n", $text);

        return trim($text);
    }
}
