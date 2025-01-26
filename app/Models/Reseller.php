<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reseller extends Authenticatable
{
    use SoftDeletes, HasApiTokens, HasFactory, Notifiable;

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function resellerStores(): HasMany
    {
        return $this->hasMany(ResellerStore::class, 'reseller_id', 'id');
    }

    public function resellerInvoices(): HasMany
    {
        return $this->hasMany(ResellerInvoice::class, 'reseller_id', 'id');
    }

    public function getAuthPassword()
    {
        return $this->password;
    }
}