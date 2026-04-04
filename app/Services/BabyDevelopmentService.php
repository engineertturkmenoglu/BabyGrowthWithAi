<?php

namespace App\Services;

use App\Models\Baby;
use Carbon\Carbon;

class BabyDevelopmentService
{
    /**
     * Get comprehensive development info for baby's current age.
     */
    public function getInfo(Baby $baby): array
    {
        $birthDate = $baby->birth_date;
        $now = now();

        $totalDays = (int) $birthDate->diffInDays($now);
        $totalWeeks = (int) $birthDate->diffInWeeks($now);
        $months = (int) $birthDate->diffInMonths($now);
        $ageMonths = min($months, 12); // Cap at 12 for config lookup

        // Precise age breakdown
        $years = intdiv($months, 12);
        $remainingMonths = $months % 12;
        $daysSinceLastMonth = (int) $birthDate->copy()->addMonths($months)->diffInDays($now);

        // Config data
        $devData = config("development.months.{$ageMonths}", config('development.months.12'));

        // Next milestone age
        $nextMonth = min($ageMonths + 1, 12);
        $nextDevData = config("development.months.{$nextMonth}");

        // Days until next month birthday
        $nextMonthDate = $birthDate->copy()->addMonths($months + 1);
        $daysUntilNextMonth = (int) max(0, $now->diffInDays($nextMonthDate, false));

        // Progress in current month (0-100)
        $currentMonthStart = $birthDate->copy()->addMonths($months);
        $currentMonthEnd = $birthDate->copy()->addMonths($months + 1);
        $monthTotalDays = (int) $currentMonthStart->diffInDays($currentMonthEnd);
        $monthProgress = $monthTotalDays > 0 ? min(100, round(($daysSinceLastMonth / $monthTotalDays) * 100)) : 0;

        return [
            // Age info
            'total_days' => $totalDays,
            'total_weeks' => $totalWeeks,
            'total_months' => $months,
            'years' => $years,
            'months' => $remainingMonths,
            'days_in_month' => $daysSinceLastMonth,
            'days_until_next_month' => $daysUntilNextMonth,
            'month_progress' => $monthProgress,

            // Formatted age
            'age_detailed' => $this->formatDetailedAge($totalDays, $totalWeeks, $months),
            'age_short' => $this->formatShortAge($months, $daysSinceLastMonth),

            // Development data
            'label' => $devData['label'] ?? '',
            'sleep' => $devData['sleep'] ?? [],
            'feeding' => $devData['feeding'] ?? [],
            'development' => $devData['development'] ?? [],
            'milestones' => $devData['milestones'] ?? [],
            'activities' => $devData['activities'] ?? [],
            'warnings' => $devData['warnings'] ?? [],
            'doctor_visits' => $devData['doctor_visits'] ?? [],
            'tips' => $devData['tips'] ?? [],

            // Next month info
            'next_month_label' => $nextDevData['label'] ?? '',
            'next_milestones' => $nextDevData['milestones'] ?? [],
        ];
    }

    /**
     * Format detailed age string.
     */
    private function formatDetailedAge(int $totalDays, int $totalWeeks, int $months): string
    {
        if ($totalDays < 7) {
            return "{$totalDays} günlük";
        }

        if ($totalDays < 30) {
            $days = $totalDays % 7;
            return "{$totalWeeks} hafta" . ($days > 0 ? " {$days} gün" : '');
        }

        $years = intdiv($months, 12);
        $remainingMonths = $months % 12;

        if ($years > 0) {
            return "{$years} yıl" . ($remainingMonths > 0 ? " {$remainingMonths} ay" : '');
        }

        return "{$months} ay";
    }

    /**
     * Format short age string.
     */
    private function formatShortAge(int $months, int $daysInMonth): string
    {
        if ($months == 0) {
            return "{$daysInMonth} günlük";
        }

        return "{$months} ay {$daysInMonth} gün";
    }

    /**
     * Get today's daily plan based on baby's age.
     */
    public function getDailyPlan(Baby $baby): array
    {
        $info = $this->getInfo($baby);
        $sleep = $info['sleep'];

        $wakeTime = Carbon::today()->setTime(7, 0); // Default wake time
        $lastSleep = $baby->sleepRecords()->whereNotNull('ended_at')->latest('ended_at')->first();

        if ($lastSleep && $lastSleep->ended_at->isToday()) {
            $wakeTime = $lastSleep->ended_at;
        }

        $wakeWindowMin = $sleep['wake_window_min'] ?? 90;
        $wakeWindowMax = $sleep['wake_window_max'] ?? 120;
        $avgWakeWindow = ($wakeWindowMin + $wakeWindowMax) / 2;
        $napCount = is_string($sleep['nap_count'] ?? '2') ? intval($sleep['nap_count']) : ($sleep['nap_count'] ?? 2);

        $schedule = [];
        $currentTime = $wakeTime->copy();

        // Morning wake
        $schedule[] = [
            'time' => $currentTime->format('H:i'),
            'event' => 'Sabah Uyanış',
            'type' => 'wake',
            'icon' => 'sun',
            'description' => 'Günaydın! Beslenme zamanı.',
        ];

        // Generate nap schedule
        for ($i = 1; $i <= $napCount; $i++) {
            // Wake window before nap
            $currentTime->addMinutes($avgWakeWindow);

            $napDuration = $i == $napCount ? 30 : 60; // Last nap is shorter
            if ($napCount <= 2) $napDuration = 75;

            $schedule[] = [
                'time' => $currentTime->format('H:i'),
                'event' => "{$i}. Gündüz Uykusu",
                'type' => 'nap',
                'icon' => 'moon',
                'description' => "Uyku süresi: ~{$napDuration} dk | Uyanıklık penceresi: {$wakeWindowMin}-{$wakeWindowMax} dk",
            ];

            $currentTime->addMinutes($napDuration);

            $schedule[] = [
                'time' => $currentTime->format('H:i'),
                'event' => 'Uyanış',
                'type' => 'wake',
                'icon' => 'sun',
                'description' => 'Beslenme ve oyun zamanı.',
            ];
        }

        // Feeding schedule based on age
        $feedingTimes = [];
        $feeding = $info['feeding'];
        $feedingNote = $feeding['type'] ?? '';

        // Bedtime
        $bedtime = $sleep['bedtime'] ?? '19:00-20:00';
        $schedule[] = [
            'time' => explode('-', $bedtime)[0],
            'event' => 'Gece Uykusu',
            'type' => 'bedtime',
            'icon' => 'stars',
            'description' => "Uyku rutini başlatın. Hedef: {$bedtime}",
        ];

        // Sort by time
        usort($schedule, fn($a, $b) => strcmp($a['time'], $b['time']));

        return [
            'schedule' => $schedule,
            'wake_window' => "{$wakeWindowMin}-{$wakeWindowMax} dk",
            'bedtime' => $bedtime,
            'nap_count' => $napCount,
            'feeding_note' => $feedingNote,
        ];
    }
}
