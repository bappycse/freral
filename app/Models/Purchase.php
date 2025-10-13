<?php

namespace App\Models;

use App\Models\Common\StockHistory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];


    public function purchase_items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function purchase_return(): HasOne
    {
        return $this->hasOne(PurchaseReturn::class);
    }
    public function supplier_payment(): HasOne
    {
        return $this->hasOne(SupplierPayment::class);
    }
    public function purchase_returns(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class);
    }
    public function biller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'biller_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function scopeWithFilters($query, $keyword, $warehouse_id, $supplier_id,$start_date,$end_date)
    {
        $result = substr($keyword, 0, 4);

        if ($result == 'PRS-') {
            $lenth = strlen($keyword);
            if ($lenth == 19) {
                $rest = str_replace('PRS-', '', $keyword);
                $rest = substr($rest, 9);
            } else {
                $remove_number = $lenth - 7;
                $rest = substr($keyword, $remove_number);
            }
            $keyword = $rest;
            return $query->when($keyword, function ($query) use ($keyword) {
                $query->where("id", $keyword);
            });
        } else {
            return $query->when($keyword, function ($query) use ($keyword) {
                $query->orWhere("purchase_date", 'LIKE', "%$keyword%");
                $query->orWhere("reference_no", 'LIKE', "%$keyword%");
            })
            ->when($start_date, function ($query) use ($start_date) {
                $query->where("purchase_date", '>=', $start_date);
            })
            ->when($end_date, function ($query) use ($end_date) {
                $query->where("purchase_date", '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where("warehouse_id", 'LIKE', "$warehouse_id");
            })
            ->when($supplier_id, function ($query) use ($supplier_id) {
                $query->where("supplier_id", 'LIKE', "$supplier_id");
            });
        }
    }
    public function scopeWithPurchaseFilters($query, $start_date, $end_date, $warehouse_id, $status)
    {
        // \Log::info($price);
        /*
        when status 0 then not run status Query for when filter
        thats why change status value
        */

        if ($status == 0 && $status != null) {
            $status = -1;
        }

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('purchase_date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('purchase_date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            })
            ->when($status, function ($query) use ($status) {

                if ($status == -1) {
                    $query->where('status', 0);
                } else {
                    $query->where('status', $status);
                }
            });
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class, 'reference_id')
            ->where('reference_type', 'purchase');
    }
}
