<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_id')
                  ->constrained('kategori_layanan')
                  ->cascadeOnDelete();

            $table->string('nama_layanan', 150);
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->longText('deskripsi_lengkap')->nullable();

            // fixed = harga tetap, estimasi = harga ditentukan admin
            $table->enum('tipe_harga', ['fixed', 'estimasi'])
                  ->default('fixed');

            $table->decimal('harga', 12, 2)->default(0);
            $table->unsignedInteger('estimasi_durasi')->nullable();

            $table->string('foto')->nullable();
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
