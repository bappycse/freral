<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteSettingDetails extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function siteSetting():BelongsTo
    {
        return $this->belongsTo(SiteSetting::class,'site_setting_id');
    }

}
