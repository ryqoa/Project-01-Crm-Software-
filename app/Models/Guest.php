<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = ['full_name', 'email', 'phone', 'birthday', 'membership_tier', 'preferences', 'guest_segment'];

    protected function casts(): array
    {
        return ['birthday' => 'date'];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(GuestFeedback::class);
    }
}
