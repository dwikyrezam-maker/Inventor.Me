<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Item;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Users
        $users = [
            [
                'name' => 'Admin Toko',
                'email' => 'admin@toko.com',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'position' => 'Admin',
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Kasir 1',
                'email' => 'kasir@toko.com',
                'password' => Hash::make('password'),
                'phone' => '081987654321',
                'position' => 'Kasir',
                'role' => 'kasir',
                'is_active' => true,
            ],
            [
                'name' => 'Owner',
                'email' => 'owner@toko.com',
                'password' => Hash::make('password'),
                'phone' => '081112223334',
                'position' => 'Pemilik',
                'role' => 'owner',
                'is_active' => true,
            ],
        ];
        
        foreach ($users as $user) {
            User::create($user);
        }

        // Create Categories
        $categories = [
            ['name' => 'Semen & Pasir', 'type' => 'semen', 'slug' => 'semen-pasir'],
            ['name' => 'Cat & Thinner', 'type' => 'cat', 'slug' => 'cat-thinner'],
            ['name' => 'Besi & Baja', 'type' => 'besi', 'slug' => 'besi-baja'],
            ['name' => 'Kayu & Triplek', 'type' => 'kayu', 'slug' => 'kayu-triplek'],
            ['name' => 'Pipa & Fitting', 'type' => 'pipa', 'slug' => 'pipa-fitting'],
            ['name' => 'Alat Kerja', 'type' => 'alat', 'slug' => 'alat-kerja'],
            ['name' => 'Listrik & Lampu', 'type' => 'listrik', 'slug' => 'listrik-lampu'],
            ['name' => 'Sanitari & Kloset', 'type' => 'sanitary', 'slug' => 'sanitari-kloset'],
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Suppliers
        $suppliers = [
            [
                'name' => 'PT. Semen Tiga Roda',
                'contact_person' => 'Budi Santoso',
                'phone' => '021-1234567',
                'email' => 'info@tigaroda.com',
                'address' => 'Jl. Industri No. 1, Jakarta',
                'is_active' => true,
            ],
            [
                'name' => 'CV. Cat Indo',
                'contact_person' => 'Sari Wijaya',
                'phone' => '021-7654321',
                'email' => 'sales@catindo.com',
                'address' => 'Jl. Pangeran No. 10, Bandung',
                'is_active' => true,
            ],
            [
                'name' => 'UD. Besi Jaya',
                'contact_person' => 'Joko Susanto',
                'phone' => '0812345678',
                'email' => 'besijaya@gmail.com',
                'address' => 'Jl. Besi Raya No. 5, Surabaya',
                'is_active' => true,
            ],
        ];
        
        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create Items
        $items = [
            [
                'code' => 'BRG-001',
                'name' => 'Semen Tiga Roda 50kg',
                'description' => 'Semen Portland Type I kemasan 50kg',
                'category_id' => 1,
                'supplier_id' => 1,
                'unit' => 'sak',
                'stock' => 100,
                'min_stock' => 20,
                'max_stock' => 200,
                'cost_price' => 60000,
                'selling_price' => 70000,
                'wholesale_price' => 65000,
                'material' => 'semen',
                'brand' => 'Tiga Roda',
                'is_active' => true,
            ],
            [
                'code' => 'BRG-002',
                'name' => 'Cat Vinilex Putih 5kg',
                'description' => 'Cat tembok Vinilex 5kg warna putih',
                'category_id' => 2,
                'supplier_id' => 2,
                'unit' => 'kaleng',
                'stock' => 50,
                'min_stock' => 10,
                'max_stock' => 100,
                'cost_price' => 85000,
                'selling_price' => 100000,
                'wholesale_price' => 90000,
                'material' => 'cat',
                'brand' => 'Vinilex',
                'color' => 'Putih',
                'is_active' => true,
            ],
            [
                'code' => 'BRG-003',
                'name' => 'Besi Beton 8mm per batang',
                'description' => 'Besi beton polos diameter 8mm panjang 12m',
                'category_id' => 3,
                'supplier_id' => 3,
                'unit' => 'batang',
                'stock' => 200,
                'min_stock' => 50,
                'max_stock' => 500,
                'cost_price' => 75000,
                'selling_price' => 85000,
                'wholesale_price' => 80000,
                'material' => 'besi',
                'size' => '8mm',
                'brand' => 'Besi Jaya',
                'is_active' => true,
            ],
            [
                'code' => 'BRG-004',
                'name' => 'Kayu Kamper 2x3x400cm',
                'description' => 'Kayu kamper kualitas A ukuran 2x3cm panjang 4m',
                'category_id' => 4,
                'supplier_id' => 1,
                'unit' => 'batang',
                'stock' => 150,
                'min_stock' => 30,
                'max_stock' => 300,
                'cost_price' => 45000,
                'selling_price' => 55000,
                'wholesale_price' => 50000,
                'material' => 'kayu',
                'size' => '2x3x400',
                'brand' => 'Kayu Kita',
                'is_active' => true,
            ],
            [
                'code' => 'BRG-005',
                'name' => 'Pipa PVC AW 3/4"',
                'description' => 'Pipa PVC AW diameter 3/4" panjang 4m',
                'category_id' => 5,
                'supplier_id' => 2,
                'unit' => 'batang',
                'stock' => 120,
                'min_stock' => 25,
                'max_stock' => 250,
                'cost_price' => 35000,
                'selling_price' => 45000,
                'wholesale_price' => 40000,
                'material' => 'pvc',
                'size' => '3/4"',
                'brand' => 'Wavin',
                'is_active' => true,
            ],
        ];
        
        foreach ($items as $item) {
            Item::create($item);
        }
        
        $this->command->info('Seeder berhasil dijalankan!');
        $this->command->info('Admin: admin@toko.com / password');
        $this->command->info('Kasir: kasir@toko.com / password');
        $this->command->info('Owner: owner@toko.com / password');
    }
}