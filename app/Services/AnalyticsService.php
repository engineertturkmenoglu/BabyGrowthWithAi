<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\SleepRecord;
use App\Models\FeedingRecord;
use App\Models\DiaperRecord;
use App\Models\HealthRecord;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AnalyticsService
{
    /**
     * Get sleep trend data for last N days
     */
    public function getSleepTrend(Baby $baby, int $days = 14): array
    {
        $labels = [];
        $totalSleep = [];
        $nightSleep = [];
        $napSleep = [];

        $period = CarbonPeriod::create(now()->subDays($days - 1), now());

        foreach ($period as $date) {
            $labels[] = $date->format('d.m');

            $dayRecords = SleepRecord::where('baby_id', $baby->id)
                ->whereDate('started_at', $date)
                ->completed()
                ->get();

            $totalMin = $dayRecords->sum('duration_minutes');
            $nightMin = $dayRecords->where('type', 'night')->sum('duration_minutes');
            $napMin = $dayRecords->where('type', 'nap')->sum('duration_minutes');

            $totalSleep[] = round($totalMin / 60, 1);
            $nightSleep[] = round($nightMin / 60, 1);
            $napSleep[] = round($napMin / 60, 1);
        }

        return [
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Toplam Uyku (saat)', 'data' => $totalSleep, 'color' => 'rgb(99,102,241)'],
                ['label' => 'Gece Uykusu', 'data' => $nightSleep, 'color' => 'rgb(129,140,248)'],
                ['label' => 'Gunduz Uykusu', 'data' => $napSleep, 'color' => 'rgb(251,191,36)'],
            ],
        ];
    }

    /**
     * Get feeding trend data for last N days
     */
    public function getFeedingTrend(Baby $baby, int $days = 14): array
    {
        $labels = [];
        $breastCount = [];
        $bottleCount = [];
        $solidCount = [];

        $period = CarbonPeriod::create(now()->subDays($days - 1), now());

        foreach ($period as $date) {
            $labels[] = $date->format('d.m');

            $dayRecords = FeedingRecord::where('baby_id', $baby->id)
                ->whereDate('started_at', $date);

            $breastCount[] = (clone $dayRecords)->breast()->count();
            $bottleCount[] = (clone $dayRecords)->bottle()->count();
            $solidCount[] = (clone $dayRecords)->solid()->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Emzirme', 'data' => $breastCount, 'color' => 'rgb(236,72,153)'],
                ['label' => 'Biberon', 'data' => $bottleCount, 'color' => 'rgb(59,130,246)'],
                ['label' => 'Ek Gida', 'data' => $solidCount, 'color' => 'rgb(34,197,94)'],
            ],
        ];
    }

    /**
     * Get diaper trend data for last N days
     */
    public function getDiaperTrend(Baby $baby, int $days = 14): array
    {
        $labels = [];
        $wetCount = [];
        $dirtyCount = [];
        $totalCount = [];

        $period = CarbonPeriod::create(now()->subDays($days - 1), now());

        foreach ($period as $date) {
            $labels[] = $date->format('d.m');

            $dayRecords = DiaperRecord::where('baby_id', $baby->id)
                ->whereDate('changed_at', $date);

            $totalCount[] = (clone $dayRecords)->count();
            $wetCount[] = (clone $dayRecords)->wet()->count();
            $dirtyCount[] = (clone $dayRecords)->dirty()->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Toplam', 'data' => $totalCount, 'color' => 'rgb(99,102,241)'],
                ['label' => 'Islak', 'data' => $wetCount, 'color' => 'rgb(59,130,246)'],
                ['label' => 'Kirli', 'data' => $dirtyCount, 'color' => 'rgb(245,158,11)'],
            ],
        ];
    }

    /**
     * Get temperature trend
     */
    public function getTemperatureTrend(Baby $baby, int $days = 30): array
    {
        $records = HealthRecord::where('baby_id', $baby->id)
            ->temperatures()
            ->whereNotNull('value')
            ->where('recorded_at', '>=', now()->subDays($days))
            ->orderBy('recorded_at')
            ->get();

        $labels = [];
        $values = [];

        foreach ($records as $record) {
            $labels[] = $record->recorded_at->format('d.m H:i');
            $values[] = (float) $record->value;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Ates (°C)', 'data' => $values, 'color' => 'rgb(239,68,68)'],
            ],
        ];
    }

    /**
     * Get weekly summary comparison
     */
    public function getWeeklySummary(Baby $baby): array
    {
        $thisWeekStart = now()->startOfWeek();
        $lastWeekStart = now()->subWeek()->startOfWeek();
        $lastWeekEnd = now()->subWeek()->endOfWeek();

        // This week sleep
        $thisWeekSleep = SleepRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', $thisWeekStart)
            ->completed()
            ->sum('duration_minutes');

        $lastWeekSleep = SleepRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$lastWeekStart, $lastWeekEnd])
            ->completed()
            ->sum('duration_minutes');

        // This week feedings
        $thisWeekFeeding = FeedingRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', $thisWeekStart)
            ->count();

        $lastWeekFeeding = FeedingRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$lastWeekStart, $lastWeekEnd])
            ->count();

        // This week diapers
        $thisWeekDiaper = DiaperRecord::where('baby_id', $baby->id)
            ->where('changed_at', '>=', $thisWeekStart)
            ->count();

        $lastWeekDiaper = DiaperRecord::where('baby_id', $baby->id)
            ->whereBetween('changed_at', [$lastWeekStart, $lastWeekEnd])
            ->count();

        return [
            'sleep' => [
                'this_week' => round($thisWeekSleep / 60, 1),
                'last_week' => round($lastWeekSleep / 60, 1),
                'change' => $lastWeekSleep > 0 ? round((($thisWeekSleep - $lastWeekSleep) / $lastWeekSleep) * 100) : 0,
            ],
            'feeding' => [
                'this_week' => $thisWeekFeeding,
                'last_week' => $lastWeekFeeding,
                'change' => $lastWeekFeeding > 0 ? round((($thisWeekFeeding - $lastWeekFeeding) / $lastWeekFeeding) * 100) : 0,
            ],
            'diaper' => [
                'this_week' => $thisWeekDiaper,
                'last_week' => $lastWeekDiaper,
                'change' => $lastWeekDiaper > 0 ? round((($thisWeekDiaper - $lastWeekDiaper) / $lastWeekDiaper) * 100) : 0,
            ],
        ];
    }
}
