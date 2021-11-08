<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductOrder extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    public function product_cart_lists(): HasMany
    {
        return $this->hasMany(ProductCartList::class);
    }
    
}
