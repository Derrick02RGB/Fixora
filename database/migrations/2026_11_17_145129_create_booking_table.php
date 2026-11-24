<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();

            // Kode unik booking
            $table->string('kode_booking', 30)->unique();

            // Relasi pelanggan
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Relasi alamat tersimpan (boleh kosong)
            $table->foreignId('address_id')
                  ->nullable()
                  ->constrained('addresses')
                  ->nullOnDelete();

            // Snapshot alamat saat booking dibuat
            $table->string('nama_penerima', 100);
            $table->string('telepon', 20);
            $table->text('alamat');
            $table->string('kota', 100);
            $table->string('provinsi', 100);
            $table->string('kode_pos', 10)->nullable();

            // Jadwal layanan
            $table->date('tanggal_booking');
            $table->time('jam_booking');

            // Informasi harga dan status
            $table->decimal('total_harga', 12, 2)->default(0);

            $table->enum('status', [
                'pending',
                'waiting_quote_approval',
                'confirmed',
                'assigned',
                'in_progress',
                'completed',
                'rejected',
                'cancelled'
            ])->default('pending');

            // Catatan tambahan pelanggan
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
