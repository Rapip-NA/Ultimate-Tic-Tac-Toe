<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();

            // Relasi ke room
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            // Nama tampil pemain (tanpa akun)
            $table->string('nickname', 20);

            // Simbol yang digunakan pemain: X atau O
            $table->enum('symbol', ['X', 'O'])->nullable();

            // Apakah pemain ini yang membuat room
            $table->boolean('is_host')->default(false);

            // Waktu pemain bergabung ke room
            $table->timestamp('joined_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
