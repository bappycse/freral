<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResellerInvoice extends Model
{

    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class,'reseller_id');
    }
    public function resellerpayment(): BelongsTo
    {
        return $this->belongsTo(ResellerPayment::class,'reseller_invoice_id');
    }
}
