<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya bikin admin & kasir
        User::updateOrCreate(
            ['email' => 'admin@inventor.me'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'position' => 'Administrator',
                'is_active' => 1
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@inventor.me'],
            [
                'name' => 'Kasir',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '089876543210',
                'position' => 'Kasir',
                'is_active' => 1
            ]
        );
    }
}