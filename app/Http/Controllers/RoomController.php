<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class RoomController extends Controller
{
    /**
     * Halaman utama (Home).
     */
    public function index(): View
    {
        return view('home');
    }

    /**
     * Halaman untuk membuat room baru.
     */
    public function create(): View
    {
        return view('room.create');
    }

    /**
     * Halaman untuk bergabung ke room yang sudah ada.
     */
    public function join(): View
    {
        return view('room.join');
    }

    /**
     * Halaman waiting room sebelum game dimulai.
     * Menggunakan Route Model Binding via room_code.
     */
    public function waiting(Room $room): View
    {
        return view('room.waiting', compact('room'));
    }
}

