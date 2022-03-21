<?php

namespace App\Models;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::deleted(function ($category) {
            $category->subcategories()->delete();
        });
    }

    public function subcategories(): HasMany
    {
        return $this->hasMany('App\Models\Category', 'parent_id');
    }
    public function parent() {
        return $this->belongsTo('App\Models\Category','parent_id');
    }
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(Brand::class);
    }

}
