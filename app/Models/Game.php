<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     */
    protected $fillable = [
        'room_id',
        'game_state',
        'winner',
    ];

    /**
     * Cast tipe data otomatis.
     * game_state disimpan sebagai JSON dan otomatis di-decode menjadi array.
     */
    protected $casts = [
        'game_state' => 'array',
    ];

    /**
     * Game milik satu room.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
