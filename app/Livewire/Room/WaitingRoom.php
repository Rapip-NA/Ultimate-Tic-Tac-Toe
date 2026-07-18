<?php

namespace App\Livewire\Room;

use App\Models\Player;
use App\Models\Room;
use App\Services\GameService;
use Livewire\Attributes\Poll;
use Livewire\Component;

class WaitingRoom extends Component
{
    /**
     * Data room yang sedang dibuka.
     */
    public Room $room;

    /**
     * Player yang sedang login (dari session).
     */
    public ?Player $currentPlayer = null;

    /**
     * Inisialisasi component dengan data room.
     */
    public function mount(Room $room): void
    {
        $this->room = $room;

        // Ambil player dari session
        $playerId = session('player_id');

        if ($playerId) {
            $this->currentPlayer = Player::find($playerId);
        }

        // Jika tidak ada session player atau player bukan bagian dari room ini,
        // redirect ke home
        if (! $this->currentPlayer || $this->currentPlayer->room_id !== $this->room->id) {
            $this->redirect(route('home'));
        }
    }

    /**
     * Polling setiap 2 detik:
     * - Cek apakah player kedua sudah bergabung
     * - Cek apakah host sudah memulai game (untuk redirect player kedua)
     */
    #[Poll(2000)]
    public function refreshRoom(): void
    {
        // Refresh data room dari database
        $this->room->refresh();

        // Jika host sudah memulai game, redirect semua player ke game board
        if ($this->room->status === 'playing') {
            $this->redirect(route('game.board', ['room' => $this->room->room_code]));
        }
    }

    /**
     * Mulai game — hanya bisa dilakukan oleh host jika room sudah penuh.
     * Menginisialisasi state game kosong melalui GameService.
     */
    public function startGame(GameService $gameService): void
    {
        // Pastikan yang menekan tombol adalah host
        if (! $this->currentPlayer?->is_host) {
            return;
        }

        // Pastikan room sudah memiliki 2 pemain
        if (! $this->room->isFull()) {
            return;
        }

        // Inisialisasi game state kosong di database
        $gameService->initGame($this->room);

        // Update status room menjadi playing
        $this->room->update(['status' => 'playing']);

        // Redirect host ke game board
        $this->redirect(route('game.board', ['room' => $this->room->room_code]));
    }

    public function render()
    {
        // Ambil semua player dalam room, diurutkan: host dulu
        $players = $this->room->players()->orderByDesc('is_host')->get();

        return view('livewire.room.waiting-room', [
            'players'     => $players,
            'playerCount' => $players->count(),
            'isHost'      => $this->currentPlayer?->is_host ?? false,
            'isFull'      => $this->room->isFull(),
        ]);
    }
}
