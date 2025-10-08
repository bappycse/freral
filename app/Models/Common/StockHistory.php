<?php

namespace App\Models\Common;

use App\Models\Customer;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function customer()
    {
        // Only valid when reference_type = 'customer'
        return $this->belongsTo(Customer::class, 'reference_id');
    }

    public function biller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
