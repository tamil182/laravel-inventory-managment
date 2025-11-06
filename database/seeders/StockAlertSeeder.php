<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockAlert;
use App\Models\Product;

class StockAlertSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $product) {
            if ($product->stock < 10) {
                StockAlert::updateOrCreate(
                    ['product_id' => $product->id, 'alert_type' => 'low_stock'],
                    ['message' => $product->name . ' is running low in stock!', 'status' => 'active']
                );
            }
        }
    }
}

