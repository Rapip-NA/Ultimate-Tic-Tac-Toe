<?php

namespace App\Livewire\Game;

use App\Models\Player;
use App\Models\Room;
use App\Services\GameService;
use Livewire\Attributes\On;
use Livewire\Component;

class GameBoard extends Component
{
    /**
     * Data room permainan.
     */
    public Room $room;

    /**
     * Room code — digunakan oleh listener Echo untuk subscribe ke channel yang benar.
     */
    public string $roomCode = '';

    /**
     * Player yang sedang login (dari session).
     */
    public ?Player $currentPlayer = null;

    /**
     * Inisialisasi component.
     */
    public function mount(Room $room): void
    {
        $this->room     = $room;
        $this->roomCode = $room->room_code;

        // Ambil player dari session
        $playerId = session('player_id');

        if ($playerId) {
            $this->currentPlayer = Player::find($playerId);
        }

        // Jika tidak ada session atau player bukan bagian dari room ini, redirect ke home
        if (! $this->currentPlayer || $this->currentPlayer->room_id !== $this->room->id) {
            $this->redirect(route('home'));

            return;
        }

        // Pastikan room dalam status playing atau finished
        if (! in_array($this->room->status, ['playing', 'finished'])) {
            $this->redirect(route('room.waiting', ['room' => $this->room->room_code]));
        }
    }

    /**
     * Handler realtime: dipanggil setiap kali event GameMoved di-broadcast ke channel
     * game.{roomCode}. Menggantikan polling — tidak ada delay, langsung sinkron.
     */
    #[On('echo:game.{roomCode},GameMoved')]
    public function handleGameMoved(): void
    {
        // Refresh room dan relasi untuk mendapatkan state terbaru dari DB
        $this->room->refresh();
    }

    /**
     * Proses klik cell oleh pemain.
     *
     * @param  int  $boardIndex  Indeks sub-board (0-8)
     * @param  int  $cellIndex   Indeks cell dalam sub-board (0-8)
     */
    public function clickCell(int $boardIndex, int $cellIndex, GameService $gameService): void
    {
        // Refresh room untuk memastikan data terkini
        $this->room->refresh();

        // Validasi: hanya bisa bermain saat status playing
        if ($this->room->status !== 'playing') {
            return;
        }

        // Validasi: pastikan ini giliran pemain yang klik
        if ($this->room->current_turn !== $this->currentPlayer?->id) {
            return;
        }

        // Ambil game record
        $game = $this->room->game;

        if (! $game) {
            return;
        }

        try {
            $gameService->makeMove($game, $this->currentPlayer, $boardIndex, $cellIndex);

            // Refresh room setelah langkah (current_turn mungkin berubah)
            $this->room->refresh();
        } catch (\RuntimeException $e) {
            // Langkah tidak valid — abaikan saja (tidak perlu tampilkan error)
        }
    }

    /**
     * Vote untuk main lagi.
     * Jika kedua pemain setuju, GameService akan mereset game secara otomatis.
     */
    public function voteRematch(GameService $gameService): void
    {
        $this->room->refresh();

        $game = $this->room->game;

        if (! $game || $this->room->status !== 'finished') {
            return;
        }

        $gameService->voteRematch($game, $this->currentPlayer);

        // Refresh untuk mencerminkan perubahan votes
        $this->room->refresh();
    }

    public function render()
    {
        // Refresh untuk mendapatkan data terkini
        $this->room->loadMissing(['players', 'game']);

        // Ambil kedua pemain (X dan O)
        $players = $this->room->players->sortBy('symbol');
        $playerX = $players->firstWhere('symbol', 'X');
        $playerO = $players->firstWhere('symbol', 'O');

        // Ambil game state dari database
        $game      = $this->room->game;
        $gameState = $game?->game_state ?? $this->emptyGameState();

        // Pemenang tiap sub-board
        $boardWinners = $gameState['board_winners'];

        // Pemenang keseluruhan game (null | 'X' | 'O' | 'draw')
        $gameWinner = $gameState['winner'] ?? null;

        // Tentukan giliran saat ini
        $currentTurnPlayer = $this->room->current_turn
            ? Player::find($this->room->current_turn)
            : $playerX;

        // Apakah ini giliran pemain yang sedang membuka halaman ini?
        $isMyTurn = ! $gameWinner
            && $this->room->status === 'playing'
            && $currentTurnPlayer?->id === $this->currentPlayer?->id;

        // State rematch: siapa saja yang sudah vote
        $rematchVotes = $gameState['rematch_votes'] ?? [];
        $myVoted      = in_array($this->currentPlayer?->id, $rematchVotes, true);
        $voteCount    = count($rematchVotes);

        return view('livewire.game.game-board', [
            'playerX'           => $playerX,
            'playerO'           => $playerO,
            'gameState'         => $gameState,
            'boardWinners'      => $boardWinners,
            'gameWinner'        => $gameWinner,
            'currentTurnPlayer' => $currentTurnPlayer,
            'isMyTurn'          => $isMyTurn,
            'myVoted'           => $myVoted,
            'voteCount'         => $voteCount,
        ]);
    }

    /**
     * Buat state papan kosong (fallback jika game belum diinisialisasi).
     */
    private function emptyGameState(): array
    {
        return [
            'boards'        => array_fill(0, 9, array_fill(0, 9, null)),
            'board_winners' => array_fill(0, 9, null),
            'active_board'  => null,
            'winner'        => null,
        ];
    }
}
