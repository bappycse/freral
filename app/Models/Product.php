<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\belongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
  use HasFactory, SoftDeletes;

  protected $guarded = [];

  protected $casts = [
    'hide_shop' => 'boolean',
    'hide_pos' => 'boolean',
  ];

  protected static function boot()
  {
    parent::boot();

    static::deleted(function ($product) {
      $product->productImages()->where('web_id',1)->delete();
    });
    static::deleted(function ($product) {
      $product->productPrices()->delete();
    });
    static::deleted(function ($product) {
      $product->wishlistProduct()->delete();
    });
  }


  public function categories(): belongsToMany
  {
    return $this->belongsToMany(Category::class);
  }

  public function productImages(): HasMany
  {
    return $this->hasMany(ProductImage::class)->where('web_id',1);
  }
  public function productImage(): HasOne
  {
    return $this->hasOne(ProductImage::class)->where('web_id',1);
  }

  public function brand(): BelongsTo
  {
    return $this->belongsTo(Brand::class, 'brand_id');
  }

  public function productPrices(): HasMany
  {
    return $this->hasMany(ProductPrice::class);
  }

  public function productPrice(): HasOne
  {
    return $this->hasOne(ProductPrice::class);
  }

    public function price()
    {
        return $this->hasOne(ProductPrice::class, 'product_id')
            ->whereColumn('product_prices.warehouse_id', 'product_orders.warehouse_id');
    }

  public function productColor(): BelongsTo
  {
    return $this->belongsTo(ProductColor::class, 'product_color_id');
  }

  public function productSize(): BelongsTo
  {
    return $this->belongsTo(ProductSize::class, 'product_size_id');
  }

  public function productRelateds(): HasMany
  {
    return $this->hasMany(RelatedProduct::class, 'product_id');
  }

  public function groupProducts(): HasMany
  {
    return $this->hasMany(GroupProduct::class, 'group_product_id');
  }

  public function comboProducts(): HasMany
  {
    return $this->hasMany(ComboProduct::class, 'combo_product_id');
  }

  public function wishlistProduct(): HasMany
  {
    return $this->hasMany(ProductWishlist::class);
  }

  public function manufactureCountry(): BelongsTo
  {
    return $this->belongsTo(ManufactureCountry::class, 'manufacture_country_id');
  }

  public function productAvailability(): BelongsTo
  {
    return $this->belongsTo(ProductAvailability::class, 'product_availability_id');
  }

  public function productReceiveds(): HasMany
  {
    return $this->hasMany(ProductReceived::class);
  }

  public function product_order_details(): HasMany
  {
    return $this->hasMany(ProductOrderDetails::class);
  }

  public function purchase_item(): HasMany
  {
    return $this->hasMany(PurchaseItem::class);
  }
  public function order_item(): HasMany
  {
    return $this->hasMany(ProductOrderItem::class);
  }
  // For Product Report
  public function prs_item(): HasOne
  {
    return $this->hasOne(PurchaseItem::class);
  }
  public function ord_item(): HasOne
  {
    return $this->hasOne(ProductOrderItem::class);
  }

  public function return_items(): HasMany
 {
    return $this->hasMany(ProductReturnItem::class);
 }

  public function unit(): BelongsTo
  {
    return $this->belongsTo(ProductUnit::class, 'product_unit_id');
  }

  public function scopeWithFilters($query, $keyword)
  {
    return $query->when($keyword, function ($query) use ($keyword) {
      $query->where('sku', 'LIKE', "%$keyword%")
        ->orWhere('name', 'LIKE', "%$keyword%");
    });
  }

  public function scopeWithProductFilters($query,$product_id,$brand_id)
  {
      // \Log::info($price);

          return $query->when($product_id, function ($query) use ($product_id) {

              $query->where('id', $product_id);
          })
          ->when($brand_id, function ($query) use ($brand_id) {

            $query->where('brand_id', $brand_id);
        });
  }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeCombo($query)
    {
        return $query->where('product_type', 3);
    }

    public function comboItems()
    {
        return $this->belongsToMany(
            Product::class,
            'combo_products',
            'combo_product_id', // parent combo
            'product_id'        // child product
        )
            ->whereNull('combo_products.deleted_at')
            ->withPivot(['status', 'created_at', 'updated_at']);
    }

    public function prices()
    {
        return $this->hasMany(ProductPrice::class)
            ->where('warehouse_id', 1)
            ->whereNull('deleted_at');
    }

    public function isCombo(): bool
    {
        return $this->product_type === 3;
    }
}
