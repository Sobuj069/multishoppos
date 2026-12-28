<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function ($invoice) {
            if (empty($invoice->unique_id)) {
                $invoice->unique_id = bin2hex(random_bytes(8));
            }
        });
    }
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class)->select('id', 'name', 'phone', 'email', 'address', 'total_point');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'invoice_id');
    }

    public function bankTransactions()
    {
        return $this->hasMany(BankTransaction::class, 'invoice_id')->orderBy('date', 'asc');
    }

    //created by
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by')->select('id', 'name');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by')->select('id', 'name');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function installment()
    {
        return $this->hasOne(Installment::class);
    }

    public function editLogs()
    {
        return $this->hasMany(InvoiceEditLog::class, 'invoice_id')->orderBy('created_at', 'desc');
    }

    public function adjustments()
    {
        return $this->hasMany(InvoiceAdjustment::class, 'invoice_id')->orderBy('adjustment_date', 'desc')->orderBy('id', 'desc');
    }

    public function lockedTotalAmount(): float
    {
        return $this->original_total_amount !== null ? (float) $this->original_total_amount : (float) $this->total_amount;
    }

    public function lockedEstimatedAmount(): float
    {
        return $this->original_estimated_amount !== null ? (float) $this->original_estimated_amount : (float) $this->estimated_amount;
    }

    public function lockedDiscountAmount(): float
    {
        return $this->original_discount_amount !== null ? (float) $this->original_discount_amount : (float) $this->discount_amount;
    }

    public function sslcommerzPayments()
    {
        return $this->hasMany(SslcommerzPayment::class, 'invoice_id');
    }

    /**
     * Check if this invoice was billed or paid online (SSLCommerz / Web / Online Sale).
     */
    public function isOnlineBilled(): bool
    {
        // 1. Sale type is explicitly Online
        if (strtolower(trim($this->sale_type ?? '')) === 'online') {
            return true;
        }

        // 2. Verified SSLCommerz / Online Gateway payment exists
        $hasSsl = SslcommerzPayment::where('invoice_id', $this->id)
            ->whereIn('status', ['VALID', 'SUCCESS', 'VALIDATED'])
            ->exists();
        if ($hasSsl) {
            return true;
        }

        // 3. Bank transactions contain online payment gateway
        if ($this->relationLoaded('bankTransactions')) {
            $hasOnlineTx = $this->bankTransactions->contains(function ($tx) {
                return in_array(strtolower($tx->pay_type ?? ''), ['sslcommerz', 'online', 'bkash_online', 'nagad_online']);
            });
            if ($hasOnlineTx) {
                return true;
            }
        } else {
            $hasOnlineTx = BankTransaction::where('invoice_id', $this->id)
                ->whereIn('pay_type', ['sslcommerz', 'online', 'bkash_online', 'nagad_online'])
                ->exists();
            if ($hasOnlineTx) {
                return true;
            }
        }

        return false;
    }




    public static function getFakeSum($query, $column = 'total_amount')
    {
        // যদি কোয়েরি বিল্ডার হয়, তাহলে তা এক্সিকিউট করবেন, কিন্তু ফিল্টারিং পরে করবেন
        if ($query instanceof \Illuminate\Database\Eloquent\Builder) {
            $invoices = $query->get();
        } elseif ($query instanceof \Illuminate\Support\Collection) {
            $invoices = $query;
        } else {
            return 0;
        }

        // শুধু আসল (নন-ফেক) ইনভয়েস রাখুন
        $realInvoices = self::filterRealInvoices($invoices);

        return $realInvoices->sum($column);
    }

    /**
     * একটি কালেকশন থেকে শুধু আসল ইনভয়েস রিটার্ন করে (ফেক বাদ দিয়ে)
     */
    public static function filterRealInvoices($invoices)
    {
        if ($invoices instanceof \Illuminate\Database\Eloquent\Builder) {
            $invoices = $invoices->get();
        }

        $user = auth()->user();
        if (!$user || $user->fake_sale_percentage <= 0) {
            // ফেক সেল নেই, সব ইনভয়েস আসল
            return $invoices;
        }

        // ব্রাঞ্চ অনুযায়ী গ্রুপ করুন
        $grouped = $invoices->groupBy('branch_id');
        $real = collect();

        foreach ($grouped as $branchId => $branchInvoices) {
            // ব্রাঞ্চের ইনভয়েসগুলো সর্বশেষ ক্রমে সাজান (তারিখ অনুযায়ী)
            $sorted = $branchInvoices->sortByDesc('created_at');
            $total = $sorted->count();
            $fakeCount = ceil(($total * $user->fake_sale_percentage) / 100);

            // সর্বশেষ $fakeCount টি হলো ফেক – সেগুলো বাদ দিন, বাকিগুলো রাখুন
            $realInvoicesForBranch = $sorted->slice($fakeCount); // প্রথম fakeCount টি বাদ

            $real = $real->merge($realInvoicesForBranch);
        }

        return $real;
    }

    public static function filterByFakeSale($invoices)
    {
        if ($invoices instanceof \Illuminate\Database\Eloquent\Builder) {
            $invoices = $invoices->orderBy('created_at', 'desc')->get();
        } else if ($invoices instanceof \Illuminate\Support\Collection) {
            $invoices = $invoices->sortByDesc('created_at');
        }

        $user = auth()->user();
        if (!$user) {
            return $invoices;
        }

        $grouped = $invoices->groupBy('branch_id');
        $filtered = collect();

        foreach ($grouped as $branchId => $branchInvoices) {
            if ($user->fake_sale_percentage > 0) {
                $count = $branchInvoices->count();
                $limit = ceil(($count * $user->fake_sale_percentage) / 100);
                // skip() দিয়ে সর্বশেষ $limit টি ফেক ইনভয়েস বাদ দিন
                $filtered = $filtered->merge($branchInvoices->skip($limit));
            } else {
                $filtered = $filtered->merge($branchInvoices);
            }
        }
        return $filtered;
    }
}
