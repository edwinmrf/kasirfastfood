<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan kolom role dan is_active pada tabel users
    public function up(): void
    {
// Menambahkan kolom role hanya jika belum tersedia
    if (!Schema::hasColumn('users', 'role')) {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('kasir');
        });
    }

    // Menambahkan kolom is_active hanya jika belum tersedia
    if (!Schema::hasColumn('users', 'is_active')) {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(false);
        });
    }
}

    // Menghapus kedua kolom jika migration dibatalkan
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
