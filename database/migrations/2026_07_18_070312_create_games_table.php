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
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            // Relasi ke room
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            // State lengkap papan permainan dalam format JSON
            // Akan berisi state 9 sub-board dan posisi tiap sel
            $table->json('game_state')->nullable();

            // Pemenang game: X, O, atau null jika belum selesai / seri
            $table->string('winner', 1)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
