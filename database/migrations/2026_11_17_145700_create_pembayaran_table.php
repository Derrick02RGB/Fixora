<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            // Relasi ke booking
            $table->foreignId('booking_id')
                  ->constrained('booking')
                  ->cascadeOnDelete();

            // Relasi ke pelanggan yang membayar
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('kode_pembayaran', 30)->unique();

            // Metode pembayaran: transfer_bank atau tunai (cash on service)
            $table->enum('metode_pembayaran', [
                'transfer_bank',
                'tunai'
            ]);

            // Data untuk transfer bank
            $table->string('nama_bank', 50)->nullable();
            $table->string('nomor_rekening_pengirim', 50)->nullable();
            $table->string('nama_pengirim', 100)->nullable();
            $table->string('bukti_transfer')->nullable();

            $table->decimal('jumlah_bayar', 12, 2)->default(0);

            // Status pembayaran
            $table->enum('status_pembayaran', [
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'lunas',
                'ditolak'
            ])->default('menunggu_pembayaran');

            // Admin yang memverifikasi
            $table->foreignId('diverifikasi_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('waktu_pembayaran')->nullable();
            $table->timestamp('waktu_verifikasi')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
