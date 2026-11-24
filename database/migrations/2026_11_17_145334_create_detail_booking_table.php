<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_booking', function (Blueprint $table) {
            $table->id();

            // Relasi ke booking
            $table->foreignId('booking_id')
                  ->constrained('booking')
                  ->cascadeOnDelete();

            // Relasi ke layanan
            $table->foreignId('layanan_id')
                  ->constrained('layanan')
                  ->restrictOnDelete();

            // Snapshot informasi layanan saat dipesan
            $table->string('nama_layanan', 150);
            $table->integer('jumlah')->default(1);

            // Harga tetap atau estimasi
            $table->enum('tipe_harga', [
                'tetap',
                'estimasi'
            ]);

            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->decimal('harga_penawaran', 12, 2)->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);

            // Catatan khusus layanan
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_booking');
    }
};
