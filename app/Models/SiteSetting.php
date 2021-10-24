<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiteSetting extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function siteSettingDetails(): HasMany
    {
        return $this->hasMany(SiteSettingDetails::class);
    }
}
