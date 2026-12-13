<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'category', 'barcode', 'price_per_kg',
        'stock_kg', 'minimum_stock_kg',
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
        'stock_kg' => 'decimal:3',
        'minimum_stock_kg' => 'decimal:3',
    ];
}
