<?php

namespace App\Services;

use App\Models\Player;
use App\Models\Room;
use Illuminate\Support\Str;

class RoomService
{
    /**
     * Buat room baru dengan host sebagai pemain pertama.
     *
     * @param  string  $nickname  Nama tampil host
     * @return array{room: Room, player: Player}
     */
    public function createRoom(string $nickname): array
    {
        // Generate room code unik 6 karakter (huruf kapital + angka)
        $roomCode = $this->generateUniqueRoomCode();

        // Buat room baru dengan status waiting
        $room = Room::create([
            'room_code' => $roomCode,
            'status'    => 'waiting',
        ]);

        // Daftarkan host sebagai pemain dengan simbol X
        $player = Player::create([
            'room_id'  => $room->id,
            'nickname' => $nickname,
            'symbol'   => 'X',
            'is_host'  => true,
        ]);

        return compact('room', 'player');
    }

    /**
     * Gabungkan pemain ke room yang sudah ada.
     *
     * @param  string  $roomCode  Kode room 6 karakter
     * @param  string  $nickname  Nama tampil pemain
     * @return array{room: Room, player: Player}
     *
     * @throws \RuntimeException Jika room tidak ditemukan, penuh, atau tidak bisa dimasuki
     */
    public function joinRoom(string $roomCode, string $nickname): array
    {
        // Cari room berdasarkan kode (case-insensitive)
        $room = Room::where('room_code', strtoupper($roomCode))->first();

        if (! $room) {
            throw new \RuntimeException('Room tidak ditemukan. Periksa kembali kode room kamu.');
        }

        if ($room->isFull()) {
            throw new \RuntimeException('Room sudah penuh. Tidak bisa bergabung.');
        }

        if (! $room->isJoinable()) {
            throw new \RuntimeException('Room sudah tidak bisa dimasuki.');
        }

        // Daftarkan pemain kedua dengan simbol O
        $player = Player::create([
            'room_id'  => $room->id,
            'nickname' => $nickname,
            'symbol'   => 'O',
            'is_host'  => false,
        ]);

        return compact('room', 'player');
    }

    /**
     * Generate kode room unik sepanjang 6 karakter (huruf kapital + angka).
     */
    private function generateUniqueRoomCode(): string
    {
        do {
            // Generate string acak 6 karakter, lalu jadikan kapital
            $code = strtoupper(Str::random(6));
        } while (Room::where('room_code', $code)->exists());

        return $code;
    }
}
