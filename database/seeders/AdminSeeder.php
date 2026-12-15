<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('app.admin_seed.email');

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = config('app.admin_seed.password');

        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException(
                'Set ADMIN_SEED_PASSWORD to a unique password of at least 12 characters before creating the initial admin account.'
            );
        }

        User::create([
            'name' => 'Administrator',
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
    }
}
