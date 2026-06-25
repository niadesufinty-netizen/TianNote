<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('pengguna')->onDelete('cascade');
            $table->string('judul');
            $table->text('isi');
            $table->string('tema')->default('default'); 
            $table->timestamps(); // Ini sudah otomatis meng-handle created_at dan updated_a
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan');
    }
};