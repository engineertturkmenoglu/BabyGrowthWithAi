<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WakeWindow extends Model
{
    protected $fillable = [
        'min_age_weeks',
        'max_age_weeks',
        'nap_count',
        'windows_minutes',
        'total_day_sleep_minutes',
        'total_night_sleep_minutes',
        'label',
    ];

    protected function casts(): array
    {
        return [
            'windows_minutes' => 'array',
            'min_age_weeks' => 'integer',
            'max_age_weeks' => 'integer',
            'nap_count' => 'integer',
            'total_day_sleep_minutes' => 'integer',
            'total_night_sleep_minutes' => 'integer',
        ];
    }

    /**
     * Find the wake window data for a given age in weeks.
     */
    public static function forAge(int $ageInWeeks): ?self
    {
        return static::where('min_age_weeks', '<=', $ageInWeeks)
            ->where('max_age_weeks', '>', $ageInWeeks)
            ->first();
    }
}
