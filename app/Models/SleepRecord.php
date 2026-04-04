<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SleepRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_id',
        'started_at',
        'ended_at',
        'type',
        'quality',
        'notes',
        'duration_minutes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'quality' => 'integer',
            'duration_minutes' => 'integer',
        ];
    }

    /**
     * Get the baby that owns the sleep record.
     */
    public function baby(): BelongsTo
    {
        return $this->belongsTo(Baby::class);
    }

    /**
     * Calculate duration in minutes automatically before saving.
     */
    protected static function booted(): void
    {
        static::saving(function (SleepRecord $record) {
            if ($record->started_at && $record->ended_at) {
                $record->duration_minutes = (int) $record->started_at->diffInMinutes($record->ended_at);
            }
        });
        static::created(fn (SleepRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
        static::updated(fn (SleepRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
    }

    /**
     * Get formatted duration (e.g., "2h 30m").
     */
    public function getDurationFormattedAttribute(): string
    {
        if (!$this->duration_minutes) {
            if ($this->started_at && !$this->ended_at) {
                $minutes = (int) $this->started_at->diffInMinutes(now());
            } else {
                return '-';
            }
        } else {
            $minutes = $this->duration_minutes;
        }

        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        if ($hours > 0) {
            return $hours . 'h ' . $mins . 'm';
        }

        return $mins . 'm';
    }

    /**
     * Scope for today's records.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('started_at', today());
    }

    /**
     * Scope for naps.
     */
    public function scopeNaps($query)
    {
        return $query->where('type', 'nap');
    }

    /**
     * Scope for night sleep.
     */
    public function scopeNight($query)
    {
        return $query->where('type', 'night');
    }

    /**
     * Scope for completed sleep records.
     */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('ended_at');
    }
}
