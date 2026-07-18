<?php

namespace App\Livewire\Room;

use App\Services\RoomService;
use Livewire\Attributes\Rule;
use Livewire\Component;

class JoinRoom extends Component
{
    /**
     * Kode room yang diinput oleh pemain.
     */
    #[Rule('required|string|size:6', message: [
        'required' => 'Kode room wajib diisi.',
        'size'     => 'Kode room harus tepat 6 karakter.',
    ])]
    public string $roomCode = '';

    /**
     * Nickname yang diinput oleh pemain.
     */
    #[Rule('required|string|max:20', message: [
        'required' => 'Nickname wajib diisi.',
        'max'      => 'Nickname maksimal 20 karakter.',
    ])]
    public string $nickname = '';

    /**
     * Pesan error dari service jika room tidak ditemukan atau penuh.
     */
    public string $errorMessage = '';

    /**
     * Proses bergabung ke room.
     */
    public function joinRoom(RoomService $roomService): void
    {
        // Validasi input
        $this->validate();

        try {
            // Bergabung ke room dan simpan player ke session
            $result = $roomService->joinRoom(trim($this->roomCode), trim($this->nickname));

            // Simpan informasi player ke session untuk diidentifikasi di waiting room
            session([
                'player_id' => $result['player']->id,
                'room_id'   => $result['room']->id,
            ]);

            // Redirect ke waiting room
            $this->redirect(route('room.waiting', ['room' => $result['room']->room_code]));

        } catch (\RuntimeException $e) {
            // Tampilkan pesan error jika room tidak ditemukan atau penuh
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.room.join-room');
    }
}
