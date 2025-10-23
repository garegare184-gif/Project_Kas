<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan seeder admin dan kategori.
     */
    public function run(): void
    {
        // Buat admin (pakai updateOrCreate biar nggak duplicate)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin'),
                'role' => 'admin',
            ]
        );

        // Buat kategori default
        $categories = [
            ['name' => 'Mingguan', 'amount' => 10000],
            ['name' => 'Bulanan', 'amount' => 40000],
            ['name' => 'Tahunan', 'amount' => 480000],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['amount' => $category['amount']]
            );
        }
    }
}
