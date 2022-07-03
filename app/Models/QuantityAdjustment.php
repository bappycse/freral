<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuantityAdjustment extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::deleted(function ($q) {
            $q->adjustment_items()->delete();
        });
    }
    public function adjustment_items(): HasMany
    {
        return $this->hasMany(QuantityAdjustmentItem::class);
    }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
}
