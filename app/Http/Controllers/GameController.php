<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class GameController extends Controller
{
    /**
     * Halaman game board.
     * Menggunakan Route Model Binding via room_code.
     */
    public function board(Room $room): View
    {
        return view('game.board', compact('room'));
    }
}
