<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_id',
        'type',
        'started_at',
        'ended_at',
        'duration_minutes',
        'amount_ml',
        'food_name',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'duration_minutes' => 'integer',
            'amount_ml' => 'integer',
        ];
    }

    public function baby(): BelongsTo
    {
        return $this->belongsTo(Baby::class);
    }

    protected static function booted(): void
    {
        static::saving(function (FeedingRecord $record) {
            if ($record->started_at && $record->ended_at) {
                $record->duration_minutes = (int) $record->started_at->diffInMinutes($record->ended_at);
            }
        });
        static::created(fn (FeedingRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
        static::updated(fn (FeedingRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
    }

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
            return $hours . 'sa ' . $mins . 'dk';
        }
        return $mins . 'dk';
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'breast_left' => 'Sol Gogus',
            'breast_right' => 'Sag Gogus',
            'bottle' => 'Biberon',
            'solid' => 'Ek Gida',
            default => $this->type,
        };
    }

    public function scopeToday($query)
    {
        return $query->whereDate('started_at', today());
    }

    public function scopeBreast($query)
    {
        return $query->whereIn('type', ['breast_left', 'breast_right']);
    }

    public function scopeBottle($query)
    {
        return $query->where('type', 'bottle');
    }

    public function scopeSolid($query)
    {
        return $query->where('type', 'solid');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('ended_at');
    }
}
