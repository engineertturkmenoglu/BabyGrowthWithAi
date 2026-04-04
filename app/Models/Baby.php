<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Baby extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'birth_date',
        'gender',
        'avatar',
        'preferences',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'preferences' => 'array',
        ];
    }

    /**
     * Get the user that owns the baby.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the sleep records for the baby.
     */
    public function sleepRecords(): HasMany
    {
        return $this->hasMany(SleepRecord::class);
    }

    /**
     * Get the AI conversations for the baby.
     */
    public function aiConversations(): HasMany
    {
        return $this->hasMany(AiConversation::class);
    }

    /**
     * Get the feeding records for the baby.
     */
    public function feedingRecords(): HasMany
    {
        return $this->hasMany(FeedingRecord::class);
    }

    /**
     * Get the diaper records for the baby.
     */
    public function diaperRecords(): HasMany
    {
        return $this->hasMany(DiaperRecord::class);
    }

    /**
     * Get the growth records for the baby.
     */
    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    /**
     * Get the health records for the baby.
     */
    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }

    /**
     * Get the AI insights for the baby.
     */
    public function aiInsights(): HasMany
    {
        return $this->hasMany(AiInsight::class);
    }

    /**
     * Get the teething records for the baby.
     */
    public function teethingRecords(): HasMany
    {
        return $this->hasMany(TeethingRecord::class);
    }

    /**
     * Get baby's age in days.
     */
    public function getAgeInDaysAttribute(): int
    {
        return (int) $this->birth_date->diffInDays(now());
    }

    /**
     * Get baby's age in weeks.
     */
    public function getAgeInWeeksAttribute(): int
    {
        return (int) $this->birth_date->diffInWeeks(now());
    }

    /**
     * Get baby's age in months.
     */
    public function getAgeInMonthsAttribute(): int
    {
        return (int) $this->birth_date->diffInMonths(now());
    }

    /**
     * Get baby's age in a human-readable format.
     */
    public function getAgeFormattedAttribute(): string
    {
        $months = $this->age_in_months;
        $weeks = $this->age_in_weeks;

        if ($months < 1) {
            $days = (int) $this->birth_date->diffInDays(now());
            return $days . ' ' . __('messages.days');
        }

        if ($months < 3) {
            return $weeks . ' ' . __('messages.weeks');
        }

        return $months . ' ' . __('messages.months');
    }

    /**
     * Get the last sleep record.
     */
    public function getLastSleepAttribute(): ?SleepRecord
    {
        return $this->sleepRecords()
            ->whereNotNull('ended_at')
            ->latest('ended_at')
            ->first();
    }

    /**
     * Check if baby is currently sleeping.
     */
    public function getIsCurrentlySleepingAttribute(): bool
    {
        return $this->sleepRecords()
            ->whereNull('ended_at')
            ->exists();
    }

    /**
     * Get the current sleep record (if sleeping).
     */
    public function getCurrentSleepAttribute(): ?SleepRecord
    {
        return $this->sleepRecords()
            ->whereNull('ended_at')
            ->latest('started_at')
            ->first();
    }
}
