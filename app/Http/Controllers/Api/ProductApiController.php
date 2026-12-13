<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Product::query()
            ->select('id', 'name', 'category', 'barcode', 'price_per_kg', 'stock_kg')
            ->orderBy('name')
            ->get());
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'category' => $product->category,
            'barcode' => $product->barcode,
            'price_per_kg' => $product->price_per_kg,
            'stock_kg' => $product->stock_kg,
            'minimum_stock_kg' => $product->minimum_stock_kg,
            'created_at' => $product->created_at,
        ]);
    }
}
