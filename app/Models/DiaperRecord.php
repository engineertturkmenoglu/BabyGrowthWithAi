<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiaperRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_id',
        'changed_at',
        'type',
        'color',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

    public function baby(): BelongsTo
    {
        return $this->belongsTo(Baby::class);
    }

    protected static function booted(): void
    {
        static::created(fn (DiaperRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
        static::updated(fn (DiaperRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'wet' => 'Islak',
            'dirty' => 'Kirli',
            'both' => 'Islak + Kirli',
            'dry' => 'Kuru',
            default => $this->type,
        };
    }

    public function getColorLabel(): string
    {
        return match($this->color) {
            'yellow' => 'Sari',
            'green' => 'Yesil',
            'brown' => 'Kahverengi',
            'black' => 'Siyah',
            'orange' => 'Turuncu',
            default => $this->color ?? '-',
        };
    }

    public function scopeToday($query)
    {
        return $query->whereDate('changed_at', today());
    }

    public function scopeWet($query)
    {
        return $query->whereIn('type', ['wet', 'both']);
    }

    public function scopeDirty($query)
    {
        return $query->whereIn('type', ['dirty', 'both']);
    }
}
