<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeethingRecord extends Model
{
    protected $fillable = [
        'baby_id',
        'position',
        'tooth_name',
        'noticed_at',
        'erupted_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'noticed_at' => 'date',
            'erupted_at' => 'date',
        ];
    }

    public function baby(): BelongsTo
    {
        return $this->belongsTo(Baby::class);
    }

    protected static function booted(): void
    {
        static::created(fn (TeethingRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
        static::updated(fn (TeethingRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
    }
}
