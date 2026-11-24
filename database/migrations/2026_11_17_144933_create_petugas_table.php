<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id();

            // Relasi ke akun teknisi pada tabel users
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Informasi teknisi
            $table->text('keahlian')->nullable();
            $table->text('alamat')->nullable();

            // Status ketersediaan teknisi
            $table->enum('status_ketersediaan', [
                'tersedia',
                'sibuk',
                'tidak_aktif'
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};
