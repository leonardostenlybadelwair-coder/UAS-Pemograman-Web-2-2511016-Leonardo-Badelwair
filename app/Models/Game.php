<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'category',
        'year',
        'rating',
        'platform',
        'cover_image',
        'cover_class',
        'desc',
        'full_desc',
    ];
}