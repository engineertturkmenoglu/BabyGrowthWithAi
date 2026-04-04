<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\GrowthRecord;

class GrowthPredictionService
{
    /**
     * Generate growth predictions for the next 6 months
     */
    public function predict(Baby $baby): ?array
    {
        $records = GrowthRecord::where('baby_id', $baby->id)
            ->orderBy('measured_at')
            ->get();

        if ($records->count() < 2) {
            return null; // Need at least 2 data points
        }

        $gender = $baby->gender ?? 'male';
        $currentMonth = $baby->age_in_months;
        $whoData = config('who_growth_data.' . $gender, []);

        $result = [
            'weight' => $this->predictMetric($records, 'weight_kg', $currentMonth, $whoData, 'weight'),
            'height' => $this->predictMetric($records, 'height_cm', $currentMonth, $whoData, 'height'),
            'head' => $this->predictMetric($records, 'head_circumference_cm', $currentMonth, $whoData, 'head_circumference'),
        ];

        // Filter out null predictions
        return array_filter($result);
    }

    protected function predictMetric(
        $records,
        string $field,
        int $currentMonth,
        array $whoData,
        string $whoKey
    ): ?array {
        $dataPoints = $records->filter(fn($r) => $r->$field !== null)
            ->map(fn($r) => [
                'month' => (int) $r->measured_at->diffInMonths($records->first()->baby->birth_date),
                'value' => (float) $r->$field,
            ])->values()->toArray();

        if (count($dataPoints) < 2) return null;

        // Calculate growth rate using last two measurements
        $last = end($dataPoints);
        $prev = prev($dataPoints);
        $monthDiff = max(1, $last['month'] - $prev['month']);
        $growthRate = ($last['value'] - $prev['value']) / $monthDiff;

        // Get average growth rate from all data
        $first = reset($dataPoints);
        $totalMonths = max(1, $last['month'] - $first['month']);
        $avgRate = ($last['value'] - $first['value']) / $totalMonths;

        // Blend recent rate with average (weighted toward recent)
        $blendedRate = ($growthRate * 0.6) + ($avgRate * 0.4);

        // Generate predictions for next 6 months
        $predictions = [];
        $labels = [];
        $predictedValues = [];
        $whoP50 = [];
        $whoP3 = [];
        $whoP97 = [];

        // Include historical data points
        $historical = [];
        $histLabels = [];
        foreach ($dataPoints as $dp) {
            $histLabels[] = $dp['month'] . '. ay';
            $historical[] = round($dp['value'], 2);
        }

        // Predict forward
        for ($m = 1; $m <= 6; $m++) {
            $targetMonth = $currentMonth + $m;
            if ($targetMonth > 36) break;

            $labels[] = $targetMonth . '. ay';

            // Apply diminishing growth rate for realism
            $diminishFactor = 1 - ($m * 0.03); // Slightly reduce rate each month
            $predicted = $last['value'] + ($blendedRate * $m * max(0.7, $diminishFactor));
            $predictedValues[] = round($predicted, 2);

            // WHO reference data
            if (isset($whoData[$targetMonth][$whoKey])) {
                $who = $whoData[$targetMonth][$whoKey];
                $whoP50[] = $who['P50'] ?? null;
                $whoP3[] = $who['P3'] ?? null;
                $whoP97[] = $who['P97'] ?? null;
            } else {
                $whoP50[] = null;
                $whoP3[] = null;
                $whoP97[] = null;
            }
        }

        $metricLabels = [
            'weight_kg' => ['label' => 'Kilo (kg)', 'unit' => 'kg'],
            'height_cm' => ['label' => 'Boy (cm)', 'unit' => 'cm'],
            'head_circumference_cm' => ['label' => 'Bas Cevresi (cm)', 'unit' => 'cm'],
        ];

        return [
            'label' => $metricLabels[$field]['label'] ?? $field,
            'unit' => $metricLabels[$field]['unit'] ?? '',
            'current_value' => $last['value'],
            'growth_rate' => round($blendedRate, 3),
            'historical' => [
                'labels' => $histLabels,
                'values' => $historical,
            ],
            'predictions' => [
                'labels' => $labels,
                'values' => $predictedValues,
                'who_p50' => $whoP50,
                'who_p3' => $whoP3,
                'who_p97' => $whoP97,
            ],
            'six_month_estimate' => !empty($predictedValues) ? end($predictedValues) : null,
        ];
    }
}
