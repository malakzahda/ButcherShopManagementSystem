<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_all_products_with_main_attributes(): void
    {
        $product = Product::create([
            'name' => 'Lamb',
            'category' => 'Meat',
            'barcode' => '12345',
            'price_per_kg' => 42.50,
            'stock_kg' => 8.250,
            'minimum_stock_kg' => 2.000,
        ]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $product->id)
            ->assertJsonPath('0.name', 'Lamb')
            ->assertJsonPath('0.category', 'Meat')
            ->assertJsonPath('0.barcode', '12345')
            ->assertJsonPath('0.price_per_kg', '42.50')
            ->assertJsonPath('0.stock_kg', '8.250')
            ->assertJsonMissingPath('0.minimum_stock_kg');
    }

    public function test_show_returns_full_product_details_and_unknown_ids_return_404(): void
    {
        $product = Product::create([
            'name' => 'Chicken',
            'category' => 'Poultry',
            'barcode' => null,
            'price_per_kg' => 15.00,
            'stock_kg' => 12.000,
            'minimum_stock_kg' => 3.000,
        ]);

        $this->getJson('/api/products/' . $product->id)
            ->assertOk()
            ->assertJsonPath('id', $product->id)
            ->assertJsonPath('name', 'Chicken')
            ->assertJsonPath('minimum_stock_kg', '3.000')
            ->assertJsonStructure(['created_at']);

        $this->getJson('/api/products/999999')->assertNotFound();
    }
}
