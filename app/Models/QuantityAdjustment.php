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
    public function scopeWithAdjustmentFilters($query, $start_date,$end_date,$reference_no, $warehouse_id, $created_by)
    {
        // \Log::info($price);

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('date', '<=', $end_date);
            })
            ->when($reference_no, function ($query) use ($reference_no) {

                $query->where('reference_no', $reference_no);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            })
            ->when($created_by, function ($query) use ($created_by) {

                $query->where('created_by', $created_by);
            }) ;
    }
}
