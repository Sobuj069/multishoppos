<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use BelongsToBranch;
    use HasFactory;
    protected $guarded = [];
    //supplier relation
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    //user who created this purchase
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    //purchase items relation
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class, 'purchase_id', 'id');
    }

    /**
     * Generate the next guaranteed unique purchase number
     *
     * @param int|null $branchId
     * @return string
     */
    public static function generatePurchaseNo($branchId = null)
    {
        // Extract all existing purchase numbers with PUR prefix to find max numeric suffix
        $allPurchaseNos = self::where('is_transfer', 0)
            ->where('purchase_no', 'LIKE', 'PUR%')
            ->pluck('purchase_no')
            ->toArray();

        $maxNum = 0;
        foreach ($allPurchaseNos as $pNo) {
            if (preg_match('/^PUR(\d+)$/i', trim($pNo), $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $nextNum = $maxNum + 1;
        $candidate = 'PUR' . str_pad($nextNum, 5, '0', STR_PAD_LEFT);

        // Guarantee collision-free uniqueness across the database
        while (self::where('purchase_no', $candidate)->exists()) {
            $nextNum++;
            $candidate = 'PUR' . str_pad($nextNum, 5, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }
}
