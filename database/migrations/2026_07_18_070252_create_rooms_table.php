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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            // Kode unik 6 karakter untuk bergabung ke room (contoh: AB12CD)
            $table->string('room_code', 6)->unique();

            // Status room: waiting (menunggu player), playing (sedang bermain), finished (selesai)
            $table->enum('status', ['waiting', 'playing', 'finished'])->default('waiting');

            // Giliran saat ini: menyimpan player_id yang sedang bergiliran
            $table->unsignedBigInteger('current_turn')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
