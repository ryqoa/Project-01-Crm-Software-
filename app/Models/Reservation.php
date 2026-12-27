<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = ['reservation_code', 'guest_id', 'room_id', 'check_in', 'check_out', 'guest_count', 'total_price', 'status', 'special_request'];

    protected function casts(): array
    {
        return ['check_in' => 'date', 'check_out' => 'date', 'total_price' => 'decimal:2'];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
