<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transfer extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function transfer_items(): HasMany
    {
        return $this->hasMany(TransferItem::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function biller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
	public function updateuser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

	public function biller2(): BelongsTo
    {
		return $this->belongsTo(User::class, 'updated_by');
	}
}
