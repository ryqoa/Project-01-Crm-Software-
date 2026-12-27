<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['name', 'description', 'capacity', 'price_per_night', 'quantity', 'image_url', 'is_active'];

    protected function casts(): array
    {
        return ['price_per_night' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
