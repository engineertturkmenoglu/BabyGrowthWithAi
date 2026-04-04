<?php

namespace Database\Seeders;

use App\Models\WakeWindow;
use Illuminate\Database\Seeder;

class WakeWindowSeeder extends Seeder
{
    public function run(): void
    {
        $windows = config('sleep.wake_windows');

        foreach ($windows as $window) {
            WakeWindow::updateOrCreate(
                [
                    'min_age_weeks' => $window['min_age_weeks'],
                    'max_age_weeks' => $window['max_age_weeks'],
                ],
                [
                    'nap_count' => $window['nap_count'],
                    'windows_minutes' => $window['windows'],
                    'total_day_sleep_minutes' => $window['total_day_sleep'],
                    'total_night_sleep_minutes' => $window['total_night_sleep'],
                    'label' => $window['label'],
                ]
            );
        }
    }
}
