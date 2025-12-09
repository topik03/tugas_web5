<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'original_price',
        'discount',
        'category',
        'icon',
        'stock',
        'is_promo'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'is_promo' => 'boolean',
    ];

    public function getPriceFormatted()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getOriginalPriceFormatted()
    {
        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }
}
