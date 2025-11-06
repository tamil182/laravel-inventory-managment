<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'category' => 'Electronics', 'description' => 'High-performance laptop.', 'price' => 65000, 'stock' => 10],
            ['name' => 'Mobile', 'category' => 'Electronics', 'description' => '5G smartphone.', 'price' => 30000, 'stock' => 25],
            ['name' => 'Mouse', 'category' => 'Accessories', 'description' => 'Wireless optical mouse.', 'price' => 800, 'stock' => 50],
            ['name' => 'Keyboard', 'category' => 'Accessories', 'description' => 'Mechanical keyboard.', 'price' => 2500, 'stock' => 15],
            ['name' => 'Headphones', 'category' => 'Audio', 'description' => 'Noise-cancelling Bluetooth headphones.', 'price' => 4000, 'stock' => 20],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
