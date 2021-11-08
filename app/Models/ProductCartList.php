<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductCartList extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    // public function product_price(): HasMany
    // {
    //     return $this->hasMany(ProductCartList::class);
    // }
}
