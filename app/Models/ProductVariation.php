<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    use HasFactory;

    protected $fillable = ['size_id', 'color_id', 'product_id', 'variation_id', 'image'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function size()
    {
        return $this->belongsTo('App\Models\ProductSize','size_id','id');
    }

    public function color()
    {
        return $this->belongsTo('App\Models\ProductColor','color_id','id');
    }

    public function getImageUrlAttribute()
    {
        if (!empty($this->image)) {
            return asset('public/uploads/products/' . $this->image);
        }
        return $this->product?->images ? asset('public/uploads/products/' . $this->product->images) : asset('backend/images/no_images.png');
    }

    public function hasTransactions()
    {
        return \App\Models\PurchaseItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\InvoiceItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\TransferItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\AdjustStockItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\ReturnPurchaseItem::where('product_variation_id', $this->id)->exists();
    }
}
