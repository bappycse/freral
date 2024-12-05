<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reseller extends Authenticatable
{
    use SoftDeletes, HasApiTokens, HasFactory, Notifiable, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'nid',
        'password',
        'status',
        'admin_status',
        'reseller_percentage',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Define the relationship with the ResellerStore model (one-to-many).
     */
    public function resellerStores(): HasMany
    {
        return $this->hasMany(ResellerStore::class, 'reseller_id', 'id');
    }

    /**
     * Custom password accessor for authentication.
     */
    public function getAuthPassword()
    {
        return $this->password; // Ensure this matches your `password` column
    }

    /**
     * Relationship with ProductOrder (one-to-many).
     */
    public function productOrders(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }

    /**
     * Relationship with ProductReturn (one-to-many).
     */
    public function productReturns(): HasMany
    {
        return $this->hasMany(ProductReturn::class);
    }

    /**
     * Relationship with Coupon (one-to-many).
     */
    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }
}
