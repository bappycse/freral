<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;
    protected $fillable=[
        'title',
        'slug',
        'meta_title',
        'image',
        'meta_keyword',
        'meta_description',
        'description',
        'web_id',
        'status',
    ];
}
