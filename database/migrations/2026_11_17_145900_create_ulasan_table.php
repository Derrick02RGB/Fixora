<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();

            // 1 ulasan per booking
            $table->foreignId('booking_id')
                  ->unique()
                  ->constrained('booking')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('petugas_id')
                  ->nullable()
                  ->constrained('petugas')
                  ->nullOnDelete();

            $table->unsignedTinyInteger('rating')->default(5); // 1 - 5
            $table->text('komentar')->nullable();
            $table->string('foto')->nullable();
            $table->text('balasan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
