<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Brand extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function categories(): belongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
    // ---brand report--- //
    public function product_order_item(): HasOne
    {
        return $this->hasOne(ProductOrderItem::class);
    }
    public function product_purchase_item(): HasOne
    {
        return $this->hasOne(PurchaseItem::class);
    }

}
