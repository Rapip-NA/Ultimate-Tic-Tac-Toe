<?php

namespace App\Services;

use App\Events\GameMoved;
use App\Models\Game;
use App\Models\Player;
use App\Models\Room;

class GameService
{
    /**
     * Pola kemenangan untuk papan 3×3 (indeks 0-8).
     * Mencakup horizontal, vertikal, dan diagonal.
     */
    private const WIN_PATTERNS = [
        [0, 1, 2], // baris atas
        [3, 4, 5], // baris tengah
        [6, 7, 8], // baris bawah
        [0, 3, 6], // kolom kiri
        [1, 4, 7], // kolom tengah
        [2, 5, 8], // kolom kanan
        [0, 4, 8], // diagonal kiri-ke-kanan
        [2, 4, 6], // diagonal kanan-ke-kiri
    ];

    /**
     * Inisialisasi game baru untuk room yang diberikan.
     * Membuat record Game dengan state kosong dan mengatur giliran awal ke player X.
     */
    public function initGame(Room $room): Game
    {
        // Hapus game lama jika ada (restart)
        $room->game()->delete();

        $game = Game::create([
            'room_id'    => $room->id,
            'game_state' => [
                'boards'        => array_fill(0, 9, array_fill(0, 9, null)),
                'board_winners' => array_fill(0, 9, null),
                'active_board'  => null, // Tidak ada aturan board aktif (custom rules)
                'winner'        => null,
            ],
        ]);

        // Player X (host) mendapat giliran pertama
        $playerX = $room->players()->where('symbol', 'X')->first();
        $room->update(['current_turn' => $playerX?->id]);

        return $game;
    }

    /**
     * Proses langkah pemain di cell tertentu.
     *
     * @param  int  $boardIndex  Indeks sub-board (0-8)
     * @param  int  $cellIndex   Indeks cell dalam sub-board (0-8)
     *
     * @throws \RuntimeException Jika langkah tidak valid
     */
    public function makeMove(Game $game, Player $player, int $boardIndex, int $cellIndex): Game
    {
        $state = $game->game_state;

        // --- Validasi langkah ---

        // Game sudah selesai
        if ($state['winner'] !== null) {
            throw new \RuntimeException('Game sudah selesai.');
        }

        // Board sudah dimenangkan atau seri — tidak bisa dimainkan
        if ($state['board_winners'][$boardIndex] !== null) {
            throw new \RuntimeException('Board ini sudah selesai dimainkan.');
        }

        // Cell sudah terisi
        if ($state['boards'][$boardIndex][$cellIndex] !== null) {
            throw new \RuntimeException('Cell sudah diisi.');
        }

        // --- Proses langkah ---

        // Isi cell dengan simbol pemain
        $state['boards'][$boardIndex][$cellIndex] = $player->symbol;

        // Cek apakah sub-board ini sekarang dimenangkan
        $boardWinner = $this->checkBoardWinner($state['boards'][$boardIndex]);

        if ($boardWinner) {
            // Sub-board dimenangkan oleh X atau O
            $state['board_winners'][$boardIndex] = $boardWinner;
        } elseif ($this->isBoardFull($state['boards'][$boardIndex])) {
            // Sub-board penuh tapi tidak ada pemenang → seri di board ini
            $state['board_winners'][$boardIndex] = 'draw';
        }

        // --- Cek kondisi akhir game ---

        // Cek apakah big board sudah ada pemenangnya
        $gameWinner = $this->checkGameWinner($state['board_winners']);

        if ($gameWinner) {
            $state['winner'] = $gameWinner;
            $game->update(['game_state' => $state, 'winner' => $gameWinner]);
            $game->room->update(['status' => 'finished']);

            // Broadcast ke semua client bahwa game selesai
            GameMoved::dispatch($game->room);

            return $game->fresh();
        }

        // Cek apakah semua board sudah selesai → seri keseluruhan
        if ($this->isGameDraw($state['board_winners'])) {
            $state['winner'] = 'draw';
            $game->update(['game_state' => $state, 'winner' => 'draw']);
            $game->room->update(['status' => 'finished']);

            // Broadcast ke semua client bahwa game seri
            GameMoved::dispatch($game->room);

            return $game->fresh();
        }

        // --- Game masih berlanjut: ganti giliran ---
        $nextSymbol = $player->symbol === 'X' ? 'O' : 'X';
        $nextPlayer = $game->room->players()->where('symbol', $nextSymbol)->first();
        $game->room->update(['current_turn' => $nextPlayer?->id]);
        $game->update(['game_state' => $state]);

        // Broadcast langkah ke semua client
        GameMoved::dispatch($game->room);

        return $game->fresh();
    }

    /**
     * Periksa apakah sebuah papan 3×3 memiliki pemenang.
     * Menerima array 9 elemen (null | 'X' | 'O').
     *
     * @return string|null Simbol pemenang ('X' atau 'O'), atau null jika belum ada.
     */
    public function checkBoardWinner(array $board): ?string
    {
        foreach (self::WIN_PATTERNS as [$a, $b, $c]) {
            if (
                $board[$a] !== null
                && $board[$a] === $board[$b]
                && $board[$b] === $board[$c]
            ) {
                return $board[$a];
            }
        }

        return null;
    }

    /**
     * Periksa apakah big board memiliki pemenang berdasarkan hasil tiap sub-board.
     * Hanya menghitung kemenangan X atau O (bukan 'draw').
     *
     * @param  array  $boardWinners  Array 9 elemen (null | 'X' | 'O' | 'draw')
     * @return string|null Simbol pemenang besar ('X' atau 'O'), atau null.
     */
    public function checkGameWinner(array $boardWinners): ?string
    {
        // Normalisasi: 'draw' → null sehingga tidak terhitung sebagai kemenangan
        $normalised = array_map(
            fn ($w) => ($w === 'X' || $w === 'O') ? $w : null,
            $boardWinners,
        );

        return $this->checkBoardWinner($normalised);
    }

    /**
     * Periksa apakah game berakhir seri (semua sub-board selesai, tidak ada pemenang besar).
     */
    public function isGameDraw(array $boardWinners): bool
    {
        // Game draw jika semua 9 sub-board sudah selesai (ada isinya: X, O, atau draw)
        return ! in_array(null, $boardWinners, true);
    }

    /**
     * Periksa apakah semua cell dalam sebuah board sudah terisi.
     */
    private function isBoardFull(array $board): bool
    {
        return ! in_array(null, $board, true);
    }

    /**
     * Catat vote "Main Lagi" dari seorang pemain.
     * Jika kedua pemain setuju, game di-reset otomatis.
     *
     * @return string 'voted' | 'already_voted' | 'reset'
     */
    public function voteRematch(Game $game, Player $player): string
    {
        $state = $game->game_state;

        // Game harus sudah selesai
        if (($state['winner'] ?? null) === null) {
            return 'not_finished';
        }

        // Inisialisasi array votes jika belum ada
        if (! isset($state['rematch_votes'])) {
            $state['rematch_votes'] = [];
        }

        // Jangan duplikat vote
        if (in_array($player->id, $state['rematch_votes'], true)) {
            return 'already_voted';
        }

        // Tambahkan vote pemain ini
        $state['rematch_votes'][] = $player->id;
        $game->update(['game_state' => $state]);

        // Broadcast agar pemain lain tahu ada yang sudah vote
        GameMoved::dispatch($game->room);

        // Cek apakah kedua pemain sudah vote
        $totalPlayers = $game->room->players()->count();

        if (count($state['rematch_votes']) >= $totalPlayers) {
            // Kedua setuju — reset game
            $this->resetGame($game->room);

            return 'reset';
        }

        return 'voted';
    }

    /**
     * Reset game dalam room yang sama.
     * Room dan player tetap sama, hanya game state yang dikosongkan.
     */
    public function resetGame(Room $room): Game
    {
        // Set status room kembali ke playing
        $room->update(['status' => 'playing']);

        // initGame akan menghapus game lama dan membuat game baru
        $newGame = $this->initGame($room);

        // Broadcast agar kedua client me-refresh dan melihat board kosong
        GameMoved::dispatch($room->fresh());

        return $newGame;
    }
}
