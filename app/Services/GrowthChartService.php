<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\GrowthRecord;

class GrowthChartService
{
    /**
     * Get WHO percentile data for chart rendering
     */
    public function getPercentileData(Baby $baby, string $metric = 'weight'): array
    {
        $gender = $baby->gender ?? 'male';
        $whoData = config("who_growth_data.{$metric}.{$gender}", []);

        $percentileLabels = ['P3', 'P15', 'P50', 'P85', 'P97'];
        $months = range(0, 24);

        $percentiles = [];
        foreach ([0, 1, 2, 3, 4] as $pIndex) {
            $data = [];
            foreach ($months as $month) {
                $data[] = $whoData[$month][$pIndex] ?? null;
            }
            $percentiles[$percentileLabels[$pIndex]] = $data;
        }

        return [
            'labels' => $months,
            'percentiles' => $percentiles,
        ];
    }

    /**
     * Get baby's actual measurement data for chart overlay
     */
    public function getBabyData(Baby $baby, string $metric = 'weight'): array
    {
        $column = match($metric) {
            'weight' => 'weight_kg',
            'height' => 'height_cm',
            'head_circumference' => 'head_circumference_cm',
        };

        $records = GrowthRecord::where('baby_id', $baby->id)
            ->whereNotNull($column)
            ->orderBy('measured_at')
            ->get();

        $data = [];
        foreach ($records as $record) {
            $ageInMonths = (int) $baby->birth_date->diffInMonths($record->measured_at);
            $ageInDays = (int) $baby->birth_date->diffInDays($record->measured_at);
            // More precise month calculation for chart positioning
            $preciseMonth = round($ageInDays / 30.44, 1);

            $data[] = [
                'x' => $preciseMonth,
                'y' => (float) $record->$column,
                'date' => $record->measured_at->format('d.m.Y'),
            ];
        }

        return $data;
    }

    /**
     * Calculate which percentile range a value falls into
     */
    public function getPercentileRange(Baby $baby, string $metric, float $value, int $ageMonths): string
    {
        $gender = $baby->gender ?? 'male';
        $whoData = config("who_growth_data.{$metric}.{$gender}", []);

        if (!isset($whoData[$ageMonths])) {
            return '-';
        }

        $percentiles = $whoData[$ageMonths];

        if ($value < $percentiles[0]) return '%3 alti';
        if ($value < $percentiles[1]) return '%3 - %15';
        if ($value < $percentiles[2]) return '%15 - %50';
        if ($value < $percentiles[3]) return '%50 - %85';
        if ($value < $percentiles[4]) return '%85 - %97';
        return '%97 ustu';
    }

    /**
     * Get a summary of latest measurements with percentile info
     */
    public function getLatestSummary(Baby $baby): ?array
    {
        $latest = GrowthRecord::where('baby_id', $baby->id)
            ->latest('measured_at')
            ->first();

        if (!$latest) return null;

        $ageMonths = min((int) $baby->birth_date->diffInMonths($latest->measured_at), 24);

        $summary = [
            'date' => $latest->measured_at->format('d.m.Y'),
            'age_months' => $ageMonths,
        ];

        if ($latest->weight_kg) {
            $summary['weight'] = [
                'value' => $latest->weight_kg,
                'percentile' => $this->getPercentileRange($baby, 'weight', (float) $latest->weight_kg, $ageMonths),
            ];
        }

        if ($latest->height_cm) {
            $summary['height'] = [
                'value' => $latest->height_cm,
                'percentile' => $this->getPercentileRange($baby, 'height', (float) $latest->height_cm, $ageMonths),
            ];
        }

        if ($latest->head_circumference_cm) {
            $summary['head'] = [
                'value' => $latest->head_circumference_cm,
                'percentile' => $this->getPercentileRange($baby, 'head_circumference', (float) $latest->head_circumference_cm, $ageMonths),
            ];
        }

        return $summary;
    }
}
