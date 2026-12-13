<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'مدير المحل',
            'email' => 'manager@butcher.test',
            'password' => 'password',
            'role' => 'manager',
        ]);

        User::factory()->create([
            'name' => 'عامل الكاشير',
            'email' => 'worker@butcher.test',
            'password' => 'password',
            'role' => 'worker',
        ]);

        Product::insert([
            ['name' => 'لحم خروف طازج', 'category' => 'خروف', 'barcode' => '1001', 'price_per_kg' => 55, 'stock_kg' => 42, 'minimum_stock_kg' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'لحم عجل طازج', 'category' => 'عجل', 'barcode' => '1002', 'price_per_kg' => 48, 'stock_kg' => 35, 'minimum_stock_kg' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'دجاج طازج', 'category' => 'دجاج', 'barcode' => '1003', 'price_per_kg' => 12, 'stock_kg' => 28, 'minimum_stock_kg' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'لحم مفروم', 'category' => 'مفروم', 'barcode' => '1004', 'price_per_kg' => 38, 'stock_kg' => 4, 'minimum_stock_kg' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'سجق بلدي', 'category' => 'سجق', 'barcode' => '1005', 'price_per_kg' => 32, 'stock_kg' => 3, 'minimum_stock_kg' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
