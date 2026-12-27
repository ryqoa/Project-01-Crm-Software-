<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestFeedback extends Model
{
    protected $fillable = ['guest_id', 'type', 'rating', 'message', 'status'];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }
}
