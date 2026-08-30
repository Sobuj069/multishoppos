<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class GeminiService
{
    protected $apiUrl;
    protected $apiKey;
    protected $model;

    public function __construct()
    {
        $this->apiUrl = 'https://text.pollinations.ai/';
        $this->model = 'openai'; 
        $this->apiKey = env('AI_API_KEY', '');
    }

    public function analyzeDiscrepancy($auditData)
    {
        $prompt = $this->generatePrompt($auditData);
        return $this->generateResponse($prompt);
    }

    public function generateResponse($prompt)
    {
        $promptText = mb_strtolower(trim($prompt));
        
        // 1. Basic Greetings & Introduction
        if (preg_match('/^(hi|hello|hey|হ্যালো|হাই|সালাম|assalamu|asalamu|kemon|কেমন)/u', $promptText)) {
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

        // 2. Software Guide / Manual / Features
        if (str_contains($promptText, 'bebohar') || str_contains($promptText, 'guide') || str_contains($promptText, 'manual') || 
            str_contains($promptText, 'ব্যবহার') || str_contains($promptText, 'কিভাবে চালাব') || str_contains($promptText, 'help') || 
            str_contains($promptText, 'সাহায্য') || str_contains($promptText, 'solution') || str_contains($promptText, 'সমাধান')) {
            return "🚀 **SMCloudIT MultiShop POS গাইড ও সমাধান:**\n\n" .
                   "১. **পস সেল (POS / Invoice):** 'POS' বা 'Invoice' মেনু থেকে প্রোডাক্ট বারকোড স্ক্যান বা সিলেক্ট করে কাস্টমার ও পেমেন্ট মেথড দিয়ে সেল সম্পন্ন করুন।\n" .
                   "২. **পারচেজ ও স্টক (Purchase):** সাপ্লায়ার সিলেক্ট করে আইটেম রেট, কোয়ান্টিটি এবং প্রযোজ্য ক্ষেত্রে IMEI/সিরিয়াল ও ওয়ারেন্টি দিয়ে স্টক ইন করুন।\n" .
                   "৩. **কাস্টমার ডিউ কালেকশন:** Customer List থেকে কালেকশন বা Invoice এ গিয়ে আংশিক পেমেন্ট রিসিভ করতে পারেন। (নোট: Walking Customer এ বাকিতে সেল করা যায় না)।\n" .
                   "৪. **ব্যাংক ও ক্যাশ (Accounts):** ব্যাংক ডিপোজিট, উইথড্র ও ফান্ড ট্রান্সফারের হিসাব স্বয়ংক্রিয়ভাবে ব্যালেন্স শিটে যোগ হয়।\n" .
                   "৫. **রিপোর্টস (Reports):** Daily Summary, Profit & Loss, Item Sales, Stock Alert, VAT ও Expense রিপোর্ট যেকোনো সময় প্রিন্ট বা এক্সপোর্ট করা যায়।\n" .
                   "৬. **প্রিন্টার ও বারকোড:** Thermal Printer (80mm/58mm) ও A4 সাইজ ইনভয়েস প্রিন্ট সাপোর্ট করে।\n\n" .
                   "কোনো নির্দিষ্ট ফিচার বা সমস্যা সম্পর্কে জানতে সরাসরি লিখুন!";
        }

        // 3. Printer / Hardware Troubleshooting
        if (str_contains($promptText, 'printer') || str_contains($promptText, 'print') || str_contains($promptText, 'প্রিন্টার') || str_contains($promptText, 'প্রিন্ট') || str_contains($promptText, 'pos print')) {
            return "🖨️ **প্রিন্টার ও প্রিন্ট সমাধান টিপস:**\n\n" .
                   "১. **থার্মাল প্রিন্টার (80mm/58mm):** পেজের সাইজ '80mm' বা '58mm Roll' সিলেক্ট করুন এবং Print Settings এ 'Margins: None' এবং 'Headers/Footers: Off' করে দিন।\n" .
                   "২. **A4 ইনভয়েস প্রিন্ট:** ইনভয়েস ভিউ পেজে গিয়ে সরাসরি A4 Print বাটনে ক্লিক করুন।\n" .
                   "৩. **বারকোড স্টিকার প্রিন্ট:** 'Product -> Barcode Generate' মেনু থেকে লেবেল পেপার সাইজ (e.g. 38x25mm) অনুযায়ী স্টিকার প্রিন্ট করুন।\n" .
                   "৪. **প্রিন্ট ফাঁকা আসলে:** ড্রাইভার পেপার সাইজ এবং মার্জিন সেটিংস চেক করুন।";
        }

        // 4. Bank Balance & Cash Liquidity Query
        if (str_contains($promptText, 'bank') || str_contains($promptText, 'balance') || str_contains($promptText, 'ব্যাংক') || 
            str_contains($promptText, 'টাকা') || str_contains($promptText, 'ব্যালেন্স') || str_contains($promptText, 'cash') || str_contains($promptText, 'ক্যাশ')) {
            try {
                $accounts = \App\Models\BankAccount::get();
                $totalBalance = 0;
                $details = "";
                foreach ($accounts as $acc) {
                    $bal = current_balance($acc->id);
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

        // 5. Today's Sales Query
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

        // 6. This Month's Sales & Purchases Query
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

        // 7. Today's Purchases Query
        if (str_contains($promptText, 'purchase') || str_contains($promptText, 'ক্রয়') || str_contains($promptText, 'কেনা') || str_contains($promptText, 'পারচেজ')) {
            try {
                $todayPurchases = \App\Models\Purchase::whereDate('created_at', today())->sum('total_amount');
                $todayPaid = \App\Models\Purchase::whereDate('created_at', today())->sum('total_paid');
                $todayDue = \App\Models\Purchase::whereDate('created_at', today())->sum('total_due');
                $todayCount = \App\Models\Purchase::whereDate('created_at', today())->count();

                return "📦 **আজকের পারচেজ সামারি:**\n\n" .
                       "• মোট পারচেজ চালান: {$todayCount} টি\n" .
                       "• মোট পারচেজ অ্যামাউন্ট: " . number_format($todayPurchases, 2) . " টাকা\n" .
                       "• সাপ্লায়ারকে পেইড: " . number_format($todayPaid, 2) . " টাকা\n" .
                       "• সাপ্লায়ার ডিউ: " . number_format($todayDue, 2) . " টাকা";
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 8. Expenses Today / Breakdown Query
        if (str_contains($promptText, 'expense') || str_contains($promptText, 'khoroch') || str_contains($promptText, 'খরচ') || str_contains($promptText, 'ব্যয়')) {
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

        // 9. Customer Due & Receivables Query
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

        // 10. Supplier Due & Payables Query
        if (str_contains($promptText, 'supplier due') || str_contains($promptText, 'সাপ্লায়ার ডিউ') || str_contains($promptText, 'দেনা') || str_contains($promptText, 'মহাজন')) {
            try {
                $totalSupplierDue = \App\Models\Supplier::sum('due_amount') + \App\Models\Purchase::sum('total_due');
                $topDueSuppliers = \App\Models\Supplier::where('due_amount', '>', 0)->orderBy('due_amount', 'desc')->take(5)->get();

                $msg = "🏭 **সাপ্লায়ারদের মোট প্রদেয় (Payables / Due):** " . number_format($totalSupplierDue, 2) . " টাকা।\n";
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

        // 11. Out of Stock Items Query
        if (str_contains($promptText, 'stock out') || str_contains($promptText, 'stok out') || str_contains($promptText, 'আউট অব স্টক') || 
            str_contains($promptText, 'স্টক শেষ') || (str_contains($promptText, 'স্টক') && str_contains($promptText, 'নেই'))) {
            try {
                $outOfStockItems = \App\Models\Product::where('main_qty', '<=', 0)->take(15)->get(['name', 'barcode']);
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
                return "🎉 মাশাল্লাহ! বর্তমানে আপনার সব প্রোডাক্টের স্টক সচল আছে, কোনো প্রোডাক্টই আউট-অফ-স্টক নেই।";
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 12. Low Stock Alert Query
        if (str_contains($promptText, 'low stock') || str_contains($promptText, 'কম স্টক') || str_contains($promptText, 'অল্প স্টক')) {
            try {
                $lowStock = \App\Models\Product::where('main_qty', '>', 0)->where('main_qty', '<=', 5)->take(10)->get();
                if ($lowStock->count() > 0) {
                    $msg = "🔔 **লো-স্টক অ্যালার্ট (৫ বা তার কম কোয়ান্টিটি):**\n\n";
                    foreach($lowStock as $p) {
                        $msg .= "• {$p->name}: মাত্র {$p->main_qty} পিস বাকি।\n";
                    }
                    return $msg;
                }
                return "বর্তমানে কোনো প্রোডাক্টে লো-স্টক সতর্কবার্তা নেই।";
            } catch (\Exception $e) {
                // fall through
            }
        }

        // 13. General Stock Summary Query
        if (str_contains($promptText, 'stock summary') || str_contains($promptText, 'stock') || str_contains($promptText, 'inventory') || 
            str_contains($promptText, 'স্টক') || str_contains($promptText, 'ইনভেন্টরি') || str_contains($promptText, 'মালামাল')) {
            return "📦 **আপনার বর্তমান ইনভেন্টরি ও স্টক সামারি:**\n\n" . $this->getInventorySummary();
        }

        // 14. Activity Log / Deletes Query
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

        // 15. Specific Product Live Search Query
        if (preg_match('/(stock of|about|product|স্টক|দাম|কোথায়|price of|price|কত) (.+)/u', $promptText, $matches) || 
            preg_match('/(.+) (stock|price|দাম|স্টক|কোথায়|দর|কত)/u', $promptText, $matches)) {
            $searchKeyword = trim($matches[2] ?? $matches[1]);
            $ignoreWords = ['of', 'the', 'is', 'what', 'show', 'me', 'please', 'product', 'about', 'কত', 'দাম', 'স্টক', 'এর', 'আজকের'];
            if (!in_array($searchKeyword, $ignoreWords) && mb_strlen($searchKeyword) >= 2) {
                $product = \App\Models\Product::where('name', 'LIKE', '%' . $searchKeyword . '%')
                    ->orWhere('barcode', 'LIKE', '%' . $searchKeyword . '%')
                    ->first();
                if ($product) {
                    $rackName = $product->racks->pluck('name')->implode(', ') ?: 'N/A';
                    $hasImei = ($product->imei == 1 || $product->imei == '1') ? 'হ্যাঁ (IMEI Enabled)' : 'না';
                    return "🏷️ **'{$product->name}' এর বিস্তারিত তথ্য:**\n\n" .
                           "• বারকোড: {$product->barcode}\n" .
                           "• বর্তমান স্টক: {$product->main_qty} পিস\n" .
                           "• বিক্রয় মূল্য: " . number_format($product->price ?? 0, 2) . " টাকা\n" .
                           "• ক্রয় মূল্য (Cost): " . number_format($product->purchase_price ?? 0, 2) . " টাকা\n" .
                           "• রেক (Rack): {$rackName}\n" .
                           "• সিরিয়াল/IMEI: {$hasImei}";
                }
            }
        }

        // Fallback default
        return "দুঃখিত, আমি প্রশ্নটি সম্পূর্ণ বুঝতে পারিনি। আমি SMCloudIT AI অ্যাসিস্ট্যান্ট—স্টক, সেলস, ব্যাংক ব্যালেন্স, কাস্টমার/সাপ্লায়ার ডিউ ও সফটওয়্যার ব্যবহারের যেকোনো সমাধানে সাহায্য করতে পারি। (যেমন: 'আজকের সেলস', 'ল্যাপটপের স্টক কত', 'ব্যাংক ব্যালেন্স', বা 'প্রিন্টার সমস্যা')।";
    }

    public function getInventorySummary()
    {
        try {
            $totalProducts = \App\Models\Product::count();
            $totalQuantity = \App\Models\Product::sum('main_qty');
            $outOfStockCount = \App\Models\Product::where('main_qty', '<=', 0)->count();
            $lowStockProducts = \App\Models\Product::where('main_qty', '>', 0)->where('main_qty', '<=', 5)->take(5)->get(['name', 'main_qty']);
            $topStockItems = \App\Models\Product::orderBy('main_qty', 'desc')->take(5)->get(['name', 'main_qty', 'price']);
            
            $totalPurchaseValue = \App\Models\Product::sum(DB::raw('main_qty * purchase_price'));
            $totalSalesValue = \App\Models\Product::sum(DB::raw('main_qty * price'));
            
            $summary = "• মোট ইউনিক প্রোডাক্ট: {$totalProducts} টি\n";
            $summary .= "• মোট মজুত স্টক: " . number_format($totalQuantity) . " ইউনিট\n";
            $summary .= "• মোট ইনভেন্টরি মূল্য (ক্রয়মূল্যে): " . number_format($totalPurchaseValue, 2) . " টাকা\n";
            $summary .= "• সম্ভাব্য বিক্রয় মূল্য: " . number_format($totalSalesValue, 2) . " টাকা\n";
            $summary .= "• আউট-অব-স্টক আইটেম: {$outOfStockCount} টি\n";
            
            if ($lowStockProducts->count() > 0) {
                $summary .= "\n🔔 লো-স্টক আইটেম (শীর্ষ ৫টি):\n";
                foreach($lowStockProducts as $p) {
                    $summary .= "  - {$p->name}: {$p->main_qty} পিস\n";
                }
            }
            
            if ($topStockItems->count() > 0) {
                $summary .= "\n🔝 সর্বোচ্চ মজুত প্রোডাক্ট (শীর্ষ ৫টি):\n";
                foreach($topStockItems as $p) {
                    $summary .= "  - {$p->name}: {$p->main_qty} পিস (দাম: " . number_format($p->price, 2) . ")\n";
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
            
            // 1. Inventory & Products
            $totalProducts = \App\Models\Product::count();
            $totalQuantity = \App\Models\Product::sum('main_qty');
            $outOfStock = \App\Models\Product::where('main_qty', '<=', 0)->get(['name']);
            $totalStockValue = \App\Models\Product::sum(DB::raw('main_qty * purchase_price'));
            $totalSaleValue = \App\Models\Product::sum(DB::raw('main_qty * price'));
            $summary .= "Inventory: Total {$totalProducts} unique items, {$totalQuantity} units in stock. Valuation (Purchase): " . number_format($totalStockValue, 2) . ", Valuation (Sale): " . number_format($totalSaleValue, 2) . "\n";
            if ($outOfStock->count() > 0) {
                $summary .= "Out of Stock Items: " . implode(', ', $outOfStock->pluck('name')->toArray()) . "\n";
            }
            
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
                $bal = current_balance($acc->id);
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
}
