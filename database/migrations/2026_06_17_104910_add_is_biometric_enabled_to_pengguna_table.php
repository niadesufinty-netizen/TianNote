<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->boolean('is_biometric_enabled')->default(false)->after('warna');
        });
    }

   
    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            // Menghapus kolom jika database di-rollback
            $table->dropColumn('is_biometric_enabled');
        });
    }
};
