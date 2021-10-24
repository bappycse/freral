<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Newsleter extends Model
{
    use HasFactory;
    protected $fillable = [
        'email',
    ];
}
