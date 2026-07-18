<?php

namespace App\Events;

use App\Models\Room;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GameMoved implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    /**
     * Buat instance event baru.
     * Room code digunakan sebagai nama channel agar unik per room.
     */
    public function __construct(
        public readonly Room $room,
    ) {}

    /**
     * Channel publik berdasarkan room code.
     * Tidak menggunakan private channel karena aplikasi ini tidak memiliki autentikasi Laravel.
     * Room code (6 karakter unik) berfungsi sebagai "secret" akses.
     */
    public function broadcastOn(): Channel
    {
        return new Channel("game.{$this->room->room_code}");
    }

    /**
     * Nama event yang akan diterima oleh Echo di frontend.
     */
    public function broadcastAs(): string
    {
        return 'GameMoved';
    }

    /**
     * Data yang dikirim bersama event.
     * Minimal — Livewire akan fetch ulang state lengkap dari server.
     */
    public function broadcastWith(): array
    {
        return [
            'room_code' => $this->room->room_code,
        ];
    }
}
