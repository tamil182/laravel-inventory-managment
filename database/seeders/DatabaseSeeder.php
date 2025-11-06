<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Register::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
