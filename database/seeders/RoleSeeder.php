<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'Admin', 'description' => 'Has full access to system', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manager', 'description' => 'Can manage orders and stock', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'User', 'description' => 'Regular customer user', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
