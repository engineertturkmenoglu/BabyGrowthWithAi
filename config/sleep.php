<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Wake Windows (minutes)
    |--------------------------------------------------------------------------
    |
    | Wake windows by age range in weeks. Each entry contains:
    | - min_age_weeks / max_age_weeks: age range
    | - nap_count: recommended naps per day
    | - windows: array of wake windows in minutes (between each nap)
    | - total_day_sleep: recommended total daytime sleep in minutes
    | - total_night_sleep: recommended total nighttime sleep in minutes
    |
    | Sources: AAP, Weissbluth, Huckleberry
    |
    */

    'wake_windows' => [
        [
            'min_age_weeks' => 0,
            'max_age_weeks' => 4,
            'nap_count' => 5,
            'windows' => [45, 45, 45, 45, 45],
            'total_day_sleep' => 480,
            'total_night_sleep' => 480,
            'label' => '0-4 weeks',
        ],
        [
            'min_age_weeks' => 4,
            'max_age_weeks' => 8,
            'nap_count' => 4,
            'windows' => [60, 60, 60, 60],
            'total_day_sleep' => 420,
            'total_night_sleep' => 510,
            'label' => '4-8 weeks',
        ],
        [
            'min_age_weeks' => 8,
            'max_age_weeks' => 12,
            'nap_count' => 4,
            'windows' => [75, 75, 90, 90],
            'total_day_sleep' => 360,
            'total_night_sleep' => 540,
            'label' => '2-3 months',
        ],
        [
            'min_age_weeks' => 12,
            'max_age_weeks' => 16,
            'nap_count' => 4,
            'windows' => [75, 90, 105, 105],
            'total_day_sleep' => 300,
            'total_night_sleep' => 570,
            'label' => '3-4 months',
        ],
        [
            'min_age_weeks' => 16,
            'max_age_weeks' => 21,
            'nap_count' => 3,
            'windows' => [105, 120, 120, 120],
            'total_day_sleep' => 270,
            'total_night_sleep' => 600,
            'label' => '4-5 months',
        ],
        [
            'min_age_weeks' => 21,
            'max_age_weeks' => 30,
            'nap_count' => 3,
            'windows' => [120, 135, 150, 165],
            'total_day_sleep' => 210,
            'total_night_sleep' => 630,
            'label' => '5-7 months',
        ],
        [
            'min_age_weeks' => 30,
            'max_age_weeks' => 42,
            'nap_count' => 2,
            'windows' => [165, 180, 210],
            'total_day_sleep' => 180,
            'total_night_sleep' => 660,
            'label' => '7-10 months',
        ],
        [
            'min_age_weeks' => 42,
            'max_age_weeks' => 60,
            'nap_count' => 2,
            'windows' => [195, 210, 240],
            'total_day_sleep' => 150,
            'total_night_sleep' => 660,
            'label' => '10-14 months',
        ],
        [
            'min_age_weeks' => 60,
            'max_age_weeks' => 104,
            'nap_count' => 1,
            'windows' => [300, 300],
            'total_day_sleep' => 120,
            'total_night_sleep' => 660,
            'label' => '14-24 months',
        ],
        [
            'min_age_weeks' => 104,
            'max_age_weeks' => 156,
            'nap_count' => 1,
            'windows' => [360, 300],
            'total_day_sleep' => 90,
            'total_night_sleep' => 660,
            'label' => '2-3 years',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Sleep Quality Scale
    |--------------------------------------------------------------------------
    */
    'quality_scale' => [
        1 => 'very_poor',
        2 => 'poor',
        3 => 'fair',
        4 => 'good',
        5 => 'excellent',
    ],
];
