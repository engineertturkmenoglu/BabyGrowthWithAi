<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_id',
        'type',
        'title',
        'description',
        'recorded_at',
        'value',
        'unit',
        'next_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
            'next_date' => 'date',
            'value' => 'decimal:1',
        ];
    }

    public function baby(): BelongsTo
    {
        return $this->belongsTo(Baby::class);
    }

    protected static function booted(): void
    {
        static::created(fn (HealthRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
        static::updated(fn (HealthRecord $r) => \App\Services\AiCoachService::invalidateBabyContextCache($r->baby));
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'vaccination' => 'Asi',
            'doctor_visit' => 'Doktor Ziyareti',
            'medication' => 'Ilac',
            'temperature' => 'Ates',
            'illness' => 'Hastalik',
            default => $this->type,
        };
    }

    public function getTypeColor(): string
    {
        return match($this->type) {
            'vaccination' => 'green',
            'doctor_visit' => 'blue',
            'medication' => 'purple',
            'temperature' => 'red',
            'illness' => 'amber',
            default => 'gray',
        };
    }

    public function scopeVaccinations($query)
    {
        return $query->where('type', 'vaccination');
    }

    public function scopeDoctorVisits($query)
    {
        return $query->where('type', 'doctor_visit');
    }

    public function scopeMedications($query)
    {
        return $query->where('type', 'medication');
    }

    public function scopeTemperatures($query)
    {
        return $query->where('type', 'temperature');
    }

    public function scopeIllnesses($query)
    {
        return $query->where('type', 'illness');
    }
}
