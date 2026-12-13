<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id', 'product_id', 'weight_kg', 'price_per_kg', 'subtotal',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
