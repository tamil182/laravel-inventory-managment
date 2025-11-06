<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Electronics',
                'description' => 'Devices like laptops, mobiles, headphones, and accessories.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // [
            //     'name' => 'Mobile',
            //     'description' => 'Smartphones and mobile accessories.',
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ],
            // [
            //     'name' => 'Laptop',
            //     'description' => 'Laptops of different brands and specs.',
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ],
            [
                'name' => 'Accessories',
                'description' => 'Computer accessories like mouse, keyboard, headphones.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
