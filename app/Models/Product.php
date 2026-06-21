<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'watt',
        'price',
        'description',
        'specs',
        'image',
        'stock',
        'is_active',
        'is_flash_sale',
        'discount_price',
    ];

    protected $casts = [
        'specs' => 'array',
        'is_active' => 'boolean',
        'is_flash_sale' => 'boolean',
    ];

    public function getFinalPriceAttribute()
    {
        return $this->is_flash_sale && $this->discount_price > 0 
            ? $this->discount_price 
            : $this->price;
    }
}
