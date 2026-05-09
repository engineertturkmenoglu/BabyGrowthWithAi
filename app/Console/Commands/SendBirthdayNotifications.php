<?php

namespace App\Console\Commands;

use App\Models\Baby;
use App\Notifications\BirthdayCelebration;
use Illuminate\Console\Command;

class SendBirthdayNotifications extends Command
{
    protected $signature = 'notifications:birthdays';

    protected $description = 'Send birthday email notifications for babies whose birthday is today';

    public function handle(): void
    {
        $today = now();

        Baby::with('user')
            ->whereMonth('birth_date', $today->month)
            ->whereDay('birth_date', $today->day)
            ->each(function (Baby $baby): void {
                $baby->user->notify(new BirthdayCelebration($baby));
                $this->info("Birthday notification sent for: {$baby->name}");
            });
    }
}
