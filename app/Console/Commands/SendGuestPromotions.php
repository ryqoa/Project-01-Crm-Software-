<?php

namespace App\Console\Commands;

use App\Models\Guest;
use App\Models\Promotion;
use App\Models\PromotionDelivery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendGuestPromotions extends Command
{
    protected $signature = 'crm:send-guest-promotions';

    protected $description = 'Kirim promo aktif kepada tamu yang sudah pernah menginap.';

    public function handle(): int
    {
        $promotions = Promotion::where('is_active', true)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->get();

        $guests = Guest::whereHas('reservations', fn ($query) => $query
            ->where('status', 'confirmed')
            ->whereDate('check_out', '<=', today()))->get();

        foreach ($guests as $guest) {
            foreach ($promotions as $promotion) {
                if (PromotionDelivery::where('guest_id', $guest->id)->where('promotion_id', $promotion->id)->exists()) {
                    continue;
                }

                $preference = $guest->preferences ? "Kami juga mengingat preferensi menginap Anda: {$guest->preferences}." : '';
                $body = "Halo {$guest->full_name},\n\n{$promotion->title}\n{$promotion->description}\nDiskon {$promotion->discount_percent}%.\n{$preference}\n\nSalam hangat, Mercure Tangerang Center";

                Mail::raw($body, fn ($mail) => $mail->to($guest->email, $guest->full_name)->subject($promotion->title));

                PromotionDelivery::create([
                    'guest_id' => $guest->id,
                    'promotion_id' => $promotion->id,
                    'sent_at' => now(),
                ]);
            }
        }

        return self::SUCCESS;
    }
}
