<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_id',
        'measured_at',
        'weight_kg',
        'height_cm',
        'head_circumference_cm',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'measured_at' => 'date',
            'weight_kg' => 'decimal:2',
            'height_cm' => 'decimal:1',
            'head_circumference_cm' => 'decimal:1',
        ];
    }

    public function baby(): BelongsTo
    {
        return $this->belongsTo(Baby::class);
    }

    protected static function booted(): void
    {
        static::created(fn (GrowthRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
        static::updated(fn (GrowthRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
    }

    public function scopeLatestMeasurement($query)
    {
        return $query->latest('measured_at');
    }
}
