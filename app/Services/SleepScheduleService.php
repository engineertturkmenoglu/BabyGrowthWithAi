<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\SleepRecord;
use App\Models\WakeWindow;
use Carbon\Carbon;

class SleepScheduleService
{
    /**
     * Get the wake window data for a baby based on age.
     */
    public function getWakeWindow(Baby $baby): ?WakeWindow
    {
        return WakeWindow::forAge($baby->age_in_weeks);
    }

    /**
     * Calculate the sweet spot (next ideal sleep time) based on last sleep end.
     *
     * @return array{min: Carbon, max: Carbon, window_minutes: int}|null
     */
    public function getSweetSpot(Baby $baby, ?Carbon $lastSleepEnd = null): ?array
    {
        $wakeWindow = $this->getWakeWindow($baby);
        if (!$wakeWindow) {
            return null;
        }

        if (!$lastSleepEnd) {
            $lastSleep = $baby->sleepRecords()
                ->whereNotNull('ended_at')
                ->latest('ended_at')
                ->first();

            if (!$lastSleep) {
                return null;
            }

            $lastSleepEnd = $lastSleep->ended_at;
        }

        $windows = $wakeWindow->windows_minutes;
        if (empty($windows)) {
            return null;
        }

        // Determine which nap we're at based on today's completed naps
        $todayNaps = $baby->sleepRecords()
            ->whereDate('started_at', today())
            ->naps()
            ->completed()
            ->count();

        $windowIndex = min($todayNaps, count($windows) - 1);
        $windowMinutes = $windows[$windowIndex];

        // Sweet spot is a range: ideal - 15min to ideal + 15min
        $idealTime = $lastSleepEnd->copy()->addMinutes($windowMinutes);

        return [
            'min' => $idealTime->copy()->subMinutes(15),
            'max' => $idealTime->copy()->addMinutes(15),
            'ideal' => $idealTime,
            'window_minutes' => $windowMinutes,
        ];
    }

    /**
     * Generate a recommended daily schedule for the baby.
     *
     * @return array{naps: array, bedtime: Carbon, wake_time: Carbon}|null
     */
    public function getDailySchedule(Baby $baby, ?Carbon $morningWake = null): ?array
    {
        $wakeWindow = $this->getWakeWindow($baby);
        if (!$wakeWindow) {
            return null;
        }

        $morningWake = $morningWake ?? Carbon::today()->setTime(7, 0);
        $windows = $wakeWindow->windows_minutes;
        $napCount = $wakeWindow->nap_count;

        $schedule = [];
        $currentTime = $morningWake->copy();

        // Average nap duration based on total day sleep / nap count
        $avgNapDuration = $napCount > 0 ? intdiv($wakeWindow->total_day_sleep_minutes, $napCount) : 60;

        for ($i = 0; $i < $napCount && $i < count($windows); $i++) {
            $napStart = $currentTime->copy()->addMinutes($windows[$i]);
            $napEnd = $napStart->copy()->addMinutes($avgNapDuration);

            $schedule[] = [
                'nap_number' => $i + 1,
                'start' => $napStart,
                'end' => $napEnd,
                'duration_minutes' => $avgNapDuration,
                'wake_window_minutes' => $windows[$i],
            ];

            $currentTime = $napEnd->copy();
        }

        // Calculate bedtime using the last wake window
        $lastWindow = end($windows) ?: 120;
        $bedtime = $currentTime->copy()->addMinutes($lastWindow);

        // Estimated wake time based on night sleep duration
        $wakeTime = $bedtime->copy()->addMinutes($wakeWindow->total_night_sleep_minutes);

        return [
            'morning_wake' => $morningWake,
            'naps' => $schedule,
            'bedtime' => $bedtime,
            'wake_time' => $wakeTime,
            'nap_count' => $napCount,
        ];
    }

    /**
     * Get estimated morning wake time based on bedtime.
     */
    public function getEstimatedWakeTime(Baby $baby, Carbon $bedtime): ?Carbon
    {
        $wakeWindow = $this->getWakeWindow($baby);
        if (!$wakeWindow) {
            return null;
        }

        return $bedtime->copy()->addMinutes($wakeWindow->total_night_sleep_minutes);
    }

    /**
     * Calculate time awake since last sleep.
     *
     * @return array{minutes: int, formatted: string}|null
     */
    public function getTimeAwake(Baby $baby): ?array
    {
        $lastSleep = $baby->sleepRecords()
            ->whereNotNull('ended_at')
            ->latest('ended_at')
            ->first();

        if (!$lastSleep) {
            return null;
        }

        // If baby is currently sleeping, return null
        if ($baby->is_currently_sleeping) {
            return null;
        }

        $minutes = (int) $lastSleep->ended_at->diffInMinutes(now());
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        return [
            'minutes' => $minutes,
            'formatted' => $hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m",
            'since' => $lastSleep->ended_at,
        ];
    }

    /**
     * Get today's sleep statistics.
     */
    public function getTodayStats(Baby $baby): array
    {
        $todayRecords = $baby->sleepRecords()
            ->today()
            ->completed()
            ->get();

        $totalMinutes = $todayRecords->sum('duration_minutes');
        $napMinutes = $todayRecords->where('type', 'nap')->sum('duration_minutes');
        $nightMinutes = $todayRecords->where('type', 'night')->sum('duration_minutes');
        $napCount = $todayRecords->where('type', 'nap')->count();

        return [
            'total_minutes' => $totalMinutes,
            'total_formatted' => $this->formatMinutes($totalMinutes),
            'nap_minutes' => $napMinutes,
            'nap_formatted' => $this->formatMinutes($napMinutes),
            'night_minutes' => $nightMinutes,
            'night_formatted' => $this->formatMinutes($nightMinutes),
            'nap_count' => $napCount,
        ];
    }

    /**
     * Format minutes to hours and minutes string.
     */
    private function formatMinutes(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        if ($hours > 0) {
            return "{$hours}h {$mins}m";
        }

        return "{$mins}m";
    }
}
