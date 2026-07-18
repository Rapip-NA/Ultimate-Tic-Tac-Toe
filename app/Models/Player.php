<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Player extends Model
{
    /**
     * Nonaktifkan timestamps default karena tabel menggunakan joined_at.
     */
    public $timestamps = false;

    /**
     * Atribut yang dapat diisi secara massal.
     */
    protected $fillable = [
        'room_id',
        'nickname',
        'symbol',
        'is_host',
        'joined_at',
    ];

    /**
     * Cast tipe data otomatis.
     */
    protected $casts = [
        'is_host'   => 'boolean',
        'joined_at' => 'datetime',
    ];

    /**
     * Player milik satu room.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
