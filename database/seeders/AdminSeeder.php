<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    // Membuat akun Admin awal untuk Crave House
    public function run(): void
    {
        // Memeriksa apakah akun Admin sudah tersedia
        User::firstOrCreate(
            ['email' => 'admin@cravehouse.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
