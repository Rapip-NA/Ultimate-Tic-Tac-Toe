<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', [RoomController::class, 'index'])->name('home');

// Halaman room
Route::get('/room/create', [RoomController::class, 'create'])->name('room.create');
Route::get('/room/join', [RoomController::class, 'join'])->name('room.join');
Route::get('/room/{room:room_code}/waiting', [RoomController::class, 'waiting'])->name('room.waiting');

// Halaman game
Route::get('/room/{room:room_code}/game', [GameController::class, 'board'])->name('game.board');


