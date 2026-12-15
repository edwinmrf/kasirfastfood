
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('status')->default('pending');
            });
        }

        // Sinkronkan status akun kasir yang sudah ada.
        DB::table('users')
            ->where('role', 'kasir')
            ->where('is_active', true)
            ->update(['status' => 'active']);

        DB::table('users')
            ->where('role', 'kasir')
            ->where('is_active', false)
            ->update(['status' => 'pending']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
