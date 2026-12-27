<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionDelivery extends Model
{
    protected $fillable = ['guest_id', 'promotion_id', 'sent_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }
}
