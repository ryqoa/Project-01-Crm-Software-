<?php

namespace App\Console\Commands;

use App\Models\Guest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendBirthdayGreetings extends Command
{
    protected $signature = 'crm:send-birthday-greetings';

    protected $description = 'Kirim ucapan ulang tahun dan promo membership kepada tamu.';

    public function handle(): int
    {
        Guest::whereMonth('birthday', today()->month)
            ->whereDay('birthday', today()->day)
            ->each(function (Guest $guest) {
                Mail::raw(
                    "Selamat ulang tahun, {$guest->full_name}! Terima kasih telah menjadi tamu Mercure Tangerang Center. Hubungi tim kami untuk penawaran spesial membership {$guest->membership_tier} Anda.",
                    fn ($mail) => $mail->to($guest->email, $guest->full_name)->subject('Selamat ulang tahun dari Mercure Tangerang Center')
                );
            });

        return self::SUCCESS;
    }
}
