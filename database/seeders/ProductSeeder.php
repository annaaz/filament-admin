<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear the products table first
        DB::table('products')->truncate();

        $products = [
            [
                'name' => 'Laptop Pro',
                'description' => 'High-performance laptop with latest processor and 16GB RAM',
                'price' => 1299.99,
                'stock' => 50,
                'image' => 'products/laptop-pro.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Wireless Earbuds',
                'description' => 'Noise-cancelling wireless earbuds with 24h battery life',
                'price' => 199.99,
                'stock' => 100,
                'image' => 'products/earbuds.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Smartphone X',
                'description' => 'Latest smartphone with 5G and triple camera system',
                'price' => 899.99,
                'stock' => 75,
                'image' => 'products/smartphone-x.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB mechanical keyboard with blue switches',
                'price' => 149.99,
                'stock' => 30,
                'image' => 'products/keyboard.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gaming Mouse',
                'description' => 'High-precision gaming mouse with customizable buttons',
                'price' => 79.99,
                'stock' => 60,
                'image' => 'products/gaming-mouse.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
