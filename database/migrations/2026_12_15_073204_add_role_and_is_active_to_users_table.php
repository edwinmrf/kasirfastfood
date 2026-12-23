
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan role hanya jika belum tersedia.
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('kasir');
            }

            // Tambahkan status akun hanya jika belum tersedia.
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(false);
            }
        });

        // Jadikan akun admin aktif.
        DB::table('users')
            ->where('email', config('app.admin_seed.email'))
            ->update([
                'role' => 'admin',
                'is_active' => true,
            ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom role tidak dihapus karena sudah ada sebelumnya.
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
