<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan', function (Blueprint $table) {
            $table->id();

            // Relasi ke booking
            $table->foreignId('booking_id')
                  ->constrained('booking')
                  ->cascadeOnDelete();

            // Relasi ke petugas/teknisi
            $table->foreignId('petugas_id')
                  ->constrained('petugas')
                  ->cascadeOnDelete();

            // Admin yang menugaskan
            $table->foreignId('ditugaskan_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->dateTime('tanggal_penugasan')->useCurrent();

            // Status progres pekerjaan oleh teknisi
            $table->enum('status_tugas', [
                'ditugaskan',
                'diterima',
                'menuju_lokasi',
                'sedang_dikerjakan',
                'selesai',
                'dibatalkan'
            ])->default('ditugaskan');

            $table->text('catatan_admin')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->timestamp('waktu_mulai')->nullable();
            $table->timestamp('waktu_selesai')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan');
    }
};
