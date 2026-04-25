<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <--- WAJIB ADA INI!

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Bersihkan data lama agar tidak duplikat
        User::query()->delete();

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@bloodconnect.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        
        // Tambahkan user lain jika perlu
        User::create([
            'name' => 'RS Harapan',
            'email' => 'faskes@bloodconnect.com',
            'password' => Hash::make('password123'),
            'role' => 'faskes',
        ]);
    }
}