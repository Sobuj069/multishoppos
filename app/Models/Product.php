<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $guarded = [];

    public function product_variations()
    {
        return $this->hasMany(ProductVariation::class);
    }
    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }
    public function branch_products()
    {
        return $this->hasMany(BranchProduct::class, 'product_id');
    }
    public function branchProducts()
    {
        return $this->hasMany(BranchProduct::class, 'product_id');
    }
    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_products', 'product_id', 'branch_id');
    }

    public function size()
    {
        return $this->belongsTo('App\Models\ProductSize','size_id','id');
    }

    public function color()
    {
        return $this->belongsTo('App\Models\ProductColor','color_id','id');
    }

    public function product_variation()
    {
        return $this->belongsTo(ProductVariation::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warranty()
    {
        return $this->belongsTo(Warranty::class, 'warranty_id');
    }

    public function racks()
    {
        return $this->belongsToMany(Rack::class, 'product_rack', 'product_id', 'rack_id');
    }

    public function hasTransactions()
    {
        return \App\Models\PurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\InvoiceItem::where('product_id', $this->id)->exists() ||
               \App\Models\TransferItem::where('product_id', $this->id)->exists() ||
               \App\Models\AdjustStockItem::where('product_id', $this->id)->exists() ||
               \App\Models\ReturnPurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\ReturnItem::where('product_id', $this->id)->exists() ||
               \App\Models\UsedPurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\UsedItem::where('product_id', $this->id)->exists() ||
               \App\Models\DamageItem::where('product_id', $this->id)->exists();
    }

    public function getGalleryImagesAttribute($value)
    {
        if (empty($value)) {
            return [];
        }
        if (is_array($value)) {
            return $value;
        }
        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return $decoded;
        }
        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }

    public function setGalleryImagesAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['gallery_images'] = json_encode(array_values($value));
        } else {
            $this->attributes['gallery_images'] = $value;
        }
    }

    public function getColorImage($colorId)
    {
        if (!$colorId) {
            return null;
        }
        $pv = $this->product_variations()->where('color_id', $colorId)->whereNotNull('image')->where('image', '!=', '')->first();
        return $pv?->image;
    }

    public function getColorImagesAttribute()
    {
        $map = [];
        if ($this->relationLoaded('product_variations')) {
            foreach ($this->product_variations as $pv) {
                if ($pv->color_id && !empty($pv->image)) {
                    $map[$pv->color_id] = $pv->image;
                }
            }
        } else {
            $variations = $this->product_variations()->whereNotNull('image')->where('image', '!=', '')->get(['color_id', 'image']);
            foreach ($variations as $pv) {
                if ($pv->color_id && !empty($pv->image)) {
                    $map[$pv->color_id] = $pv->image;
                }
            }
        }
        return $map;
    }

    public function getAllImagesAttribute()
    {
        $images = [];
        if (!empty($this->images)) {
            $images[] = $this->images;
        }
        foreach ($this->gallery_images as $gImg) {
            if (!empty($gImg) && !in_array($gImg, $images)) {
                $images[] = $gImg;
            }
        }
        foreach ($this->color_images as $cImg) {
            if (!empty($cImg) && !in_array($cImg, $images)) {
                $images[] = $cImg;
            }
        }
        return $images;
    }
}
