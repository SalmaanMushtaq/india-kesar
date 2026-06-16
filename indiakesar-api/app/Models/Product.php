<?php

/**
 * India Kesar
 *
 * Built by Eonyx Infotech LLP
 * @link https://eonyx.io
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'weight',
        'original_price',
        'price',
        'benefits',
        'images',
        'is_active',
    ];

    protected $casts = [
        'benefits' => 'array',
        'images' => 'array',
        'original_price' => 'decimal:2',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
