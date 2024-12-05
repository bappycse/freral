<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResellerStore extends Model
{
    use SoftDeletes, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'reseller_id',
        'store_name',
        'store_type',
        'store_url',
        'store_phone',
        'store_address',
        'store_owner_nid',
        'trade_license',
        'store_zip_code',
        'store_country_id',
        'store_district_id',
        'store_division_id',
        'approve_by',
        'logo',
        'status',
    ];

    /**
     * Define the relationship with the Reseller model (many-to-one).
     */
    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class, 'reseller_id', 'id');
    }

    /**
     * Define the relationship with the Division model (many-to-one).
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'store_division_id', 'id');
    }

    /**
     * Define the relationship with the District model (many-to-one).
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'store_district_id', 'id');
    }

    /**
     * Define the relationship with the Area model (many-to-one).
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id', 'id');
    }
}
