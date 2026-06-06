<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'weight',
        'original_price',
        'price',
        'benefits',
        'images',
    ];

    protected $casts = [
        'benefits' => 'array',
        'images' => 'array',
        'original_price' => 'decimal:2',
        'price' => 'decimal:2',
    ];
}
