<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

	public function product_order(): HasMany
	{
	    return $this->hasmany(ProductOrder::class);
	}

	public function district(): BelongsTo
	{
	    return $this->belongsTo(District::class, 'district_id');
	}

}
