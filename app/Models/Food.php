<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'offerPrice',
        'image',
        'category',
        'status',
        'is_featured',
        'is_available',
        'is_popular',
        'stock',
        'customizeOption',
        'ingredients',
    ];

    protected $casts = [
        'customizeOption' => 'array',
        'ingredients' => 'array',
        'price' => 'decimal:2',
        'offerPrice' => 'decimal:2',
    ];

    public function menuCategory()
    {
        return $this->belongsTo(MenuCategory::class, 'category', 'id');
    }
}
