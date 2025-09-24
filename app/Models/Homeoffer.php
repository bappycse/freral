<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homeoffer extends Model
{
    use HasFactory;
    protected $fillable=[
        'title',
        'description',
        'product_ids',
        'price_text',
        'start_date_time',
        'end_date_time',
        'button_text',
        'button_link',
        'banner_image',
        'banner_thumb',
        'status',
    ];
}
