<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCartList extends Model
{
    use HasFactory;
    protected $guarded = [];

    // public function product_price(): HasMany
    // {
    //     return $this->hasMany(ProductCartList::class);
    // }
}
