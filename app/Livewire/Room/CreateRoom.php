<?php

namespace App\Livewire\Room;

use App\Http\Requests\CreateRoomRequest;
use App\Services\RoomService;
use Livewire\Attributes\Rule;
use Livewire\Component;

class CreateRoom extends Component
{
    /**
     * Nickname yang diinput oleh host.
     */
    #[Rule('required|string|max:20', message: [
        'required' => 'Nickname wajib diisi.',
        'max'      => 'Nickname maksimal 20 karakter.',
    ])]
    public string $nickname = '';

    /**
     * Pesan error dari service jika terjadi kendala.
     */
    public string $errorMessage = '';

    /**
     * Proses pembuatan room baru.
     */
    public function createRoom(RoomService $roomService): void
    {
        // Validasi input
        $this->validate();

        try {
            // Buat room dan simpan player ke session
            $result = $roomService->createRoom(trim($this->nickname));

            // Simpan informasi player ke session untuk diidentifikasi di waiting room
            session([
                'player_id' => $result['player']->id,
                'room_id'   => $result['room']->id,
            ]);

            // Redirect ke waiting room
            $this->redirect(route('room.waiting', ['room' => $result['room']->room_code]));

        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.room.create-room');
    }
}
