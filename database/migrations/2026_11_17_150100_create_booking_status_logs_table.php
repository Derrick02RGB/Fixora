<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_status_logs', function (Blueprint $table) {
            $table->id();

            // Relasi ke booking
            $table->foreignId('booking_id')
                  ->constrained('booking')
                  ->cascadeOnDelete();

            // Pengguna yang memicu perubahan (Admin, Customer, Teknisi, atau null jika sistem)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('status_sebelumnya', 50)->nullable();
            $table->string('status_terbaru', 50);
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_status_logs');
    }
};
