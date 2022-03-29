<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function productReceiveds(): HasMany
    {
        return $this->hasMany(ProductReceived::class);
    }

    public function supplier_payment(): HasMany
    {
        return $this->hasMany(SupplierPayment::class);
    }
}
