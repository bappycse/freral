<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseReturn extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function purchase_return_item(): HasMany
    {
        return $this->hasMany(PurchaseReturnItem::class);
    }
    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class,'order_id');
    }
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'biller_id');
    }
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class,'purchase_id');
    }
    public function scopeWithFilters($query, $keyword, $column_name)
    {
        // if ($column_name == 'id') {
        //     $lenth = strlen($keyword);
        //     if ($lenth == 19) {
        //         $rest = str_replace('ORD-', '', $keyword);
        //         $rest = substr($rest, 9);
        //     } else {
        //         $remove_number = $lenth - 7;
        //         $rest = substr($keyword, $remove_number);
        //     }
        //     $keyword = $rest;
        // } else {
        // }

        return $query->when($keyword, function ($query) use ($keyword, $column_name) {
            $query->orWhere("$column_name", 'LIKE', "%$keyword%");
        });
    }

}
