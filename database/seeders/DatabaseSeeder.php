<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Menjalankan seeder yang dibutuhkan aplikasi
    public function run(): void
    {
        // Membuat akun Admin awal Crave House
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
