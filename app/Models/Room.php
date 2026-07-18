<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Room extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     */
    protected $fillable = [
        'room_code',
        'status',
        'current_turn',
    ];

    /**
     * Cast tipe data otomatis.
     */
    protected $casts = [
        'current_turn' => 'integer',
    ];

    /**
     * Room memiliki banyak player.
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * Room memiliki satu game aktif.
     */
    public function game(): HasOne
    {
        return $this->hasOne(Game::class);
    }

    /**
     * Cek apakah room sudah penuh (2 pemain).
     */
    public function isFull(): bool
    {
        return $this->players()->count() >= 2;
    }

    /**
     * Cek apakah room masih bisa dimasuki.
     */
    public function isJoinable(): bool
    {
        return $this->status === 'waiting' && ! $this->isFull();
    }
}
