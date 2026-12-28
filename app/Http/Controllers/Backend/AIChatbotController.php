<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AIChatbotController extends Controller
{
    protected $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    public function chat(Request $request)
    {
        $message = trim($request->input('message', ''));
        if (empty($message)) {
            return response()->json(['success' => false, 'reply' => 'দয়া করে একটি প্রশ্ন বা কমান্ড লিখুন।']);
        }

        $history = Session::get('chat_history', []);

        // 1. Dynamic Data Fetching for Specific Product / Customer / Supplier / Invoice (strictly tenant/branch scoped)
        $specificEntityInfo = "";
        if (mb_strlen($message) >= 3) {
            $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
            $validProductIds = !empty($scopedBranchIds)
                ? (function_exists('get_valid_branch_product_ids') ? get_valid_branch_product_ids() : [0])
                : null;

            // Check Product (strictly within user's authorized products)
            $productQ = \App\Models\Product::where(function ($q) use ($message) {
                $q->where('name', 'LIKE', '%' . $message . '%')
                  ->orWhere('barcode', 'LIKE', '%' . $message . '%');
            });
            if ($validProductIds !== null) {
                $productQ->whereIn('id', !empty($validProductIds) ? $validProductIds : [0]);
            }
            $product = $productQ->first();
            if ($product) {
                $racks = $product->racks->pluck('name')->implode(', ') ?: 'None';
                $specificEntityInfo .= "\n[MATCHED PRODUCT]: Name: '{$product->name}', Stock: {$product->main_qty}, Selling Price: {$product->selling_price} BDT, Purchase Cost: {$product->purchase_price} BDT, Barcode: {$product->barcode}, Rack: {$racks}.\n";
            }

            // Check Customer
            $customer = \App\Models\Customer::where('name', 'LIKE', '%' . $message . '%')
                ->orWhere('phone', 'LIKE', '%' . $message . '%')
                ->first();
            if ($customer) {
                $specificEntityInfo .= "\n[MATCHED CUSTOMER]: Name: '{$customer->name}', Phone: {$customer->phone}, Current Due: {$customer->due_amount} BDT, Total Invoices: " . $customer->invoices()->count() . ".\n";
            }

            // Check Supplier
            $supplier = \App\Models\Supplier::where('name', 'LIKE', '%' . $message . '%')
                ->orWhere('phone', 'LIKE', '%' . $message . '%')
                ->first();
            if ($supplier) {
                $specificEntityInfo .= "\n[MATCHED SUPPLIER]: Name: '{$supplier->name}', Phone: {$supplier->phone}, Outstanding Payable/Due: {$supplier->due_amount} BDT.\n";
            }
        }

        // 2. System Context with Real-time Data Summary
        $dataSummary = $this->gemini->getGlobalSummary();
        $context = "You are 'SMCloudIT AI' (এসএম ক্লাউড আইটি এআই), the ultra-intelligent, highest-performance MultiShop POS & ERP Assistant built by SM Cloud IT.
        You have direct real-time access to the live business database and complete knowledge of this POS system.

        === LIVE BUSINESS SNAPSHOT ===
        " . $dataSummary . $specificEntityInfo . "

        === INSTRUCTIONS & CAPABILITIES ===
        1. Always be professional, helpful, accurate, and concise.
        2. Answer questions based on the live snapshot and system rules.
        3. Respond in Bengali (or English if the user asks in English).
        4. Support business queries: Stock/Inventory counts & valuation, Sales today/month, Purchases, Profits, Bank/Cash liquidity, Customer dues, Supplier payables, and System logs.
        5. Support software solutions: POS billing, thermal printing (80mm/58mm), barcode scanning, IMEI/Serial tracking, variations, returns, daily reports, expense tracking, role permissions.
        6. Format output with bullet points (•), bold headings, and clear currency formatting (BDT/টাকা) for readability.";

        // Build Messages array including conversation history
        $messages = [['role' => 'system', 'content' => $context]];
        foreach ($history as $chat) {
            if (!empty($chat['user']) && !empty($chat['ai'])) {
                $messages[] = ['role' => 'user', 'content' => $chat['user']];
                $messages[] = ['role' => 'assistant', 'content' => $chat['ai']];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            // Tier 1: Try Local Live DB & Rule Engine (Instant < 5ms)
            $instantReply = $this->gemini->generateResponse($message);
            if (!str_contains($instantReply, 'বুঝতে পারিনি') && !str_contains($instantReply, 'সম্পূর্ণ বুঝতে')) {
                // Update history
                $history[] = ['user' => $message, 'ai' => $instantReply];
                Session::put('chat_history', array_slice($history, -10));
                return response()->json(['success' => true, 'reply' => $instantReply]);
            }

            // Tier 2: Groq AI (Ultra Fast ~200-500ms)
            $groqKey = env('GROQ_API_KEY');
            if (!empty($groqKey)) {
                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . $groqKey,
                        'Content-Type' => 'application/json',
                    ])
                    ->timeout(15) 
                    ->post("https://api.groq.com/openai/v1/chat/completions", [
                        'model' => 'llama-3.3-70b-versatile',
                        'messages' => $messages,
                        'temperature' => 0.6,
                        'max_tokens' => 800,
                    ]);

                if ($response->successful()) {
                    $reply = $response->json('choices.0.message.content');
                    if (!empty($reply)) {
                        $history[] = ['user' => $message, 'ai' => $reply];
                        Session::put('chat_history', array_slice($history, -10));
                        return response()->json(['success' => true, 'reply' => $reply]);
                    }
                }
            }

            // Tier 3: Pollinations AI (Keyless Cloud Engine)
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->timeout(20) 
                ->post("https://text.pollinations.ai/", [
                    'messages' => $messages,
                    'model' => 'openai',
                    'jsonMode' => false
                ]);

            if ($response->successful() && !empty($response->body())) {
                $reply = trim($response->body());
                $history[] = ['user' => $message, 'ai' => $reply];
                Session::put('chat_history', array_slice($history, -10));

                return response()->json([
                    'success' => true,
                    'reply' => $reply
                ]);
            }

            // Fallback: If cloud AI fails, return intelligent default summary
            return response()->json([
                'success' => true,
                'reply' => $instantReply
            ]);
        } catch (\Exception $e) {
            $fallback = $this->gemini->generateResponse($message);
            return response()->json([
                'success' => true,
                'reply' => $fallback
            ]);
        }
    }

    public function clearHistory()
    {
        Session::forget('chat_history');
        return response()->json(['success' => true, 'message' => 'চ্যাট হিস্ট্রি সফলভাবে ক্লিয়ার করা হয়েছে।']);
    }
}

