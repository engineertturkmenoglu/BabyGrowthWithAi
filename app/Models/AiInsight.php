<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiInsight extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_id',
        'user_id',
        'conversation_id',
        'category',
        'subcategory',
        'question_summary',
        'ai_recommendation',
        'tags',
        'concern_level',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'concern_level' => 'integer',
        ];
    }

    public function baby(): BelongsTo
    {
        return $this->belongsTo(Baby::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AiConversation::class, 'conversation_id');
    }

    public function getCategoryLabel(): string
    {
        return match($this->category) {
            'sleep' => 'Uyku',
            'feeding' => 'Beslenme',
            'health' => 'Saglik',
            'development' => 'Gelisim',
            'behavior' => 'Davranis',
            'crying' => 'Aglama',
            'growth' => 'Buyume',
            'general' => 'Genel',
            default => $this->category,
        };
    }

    public function getCategoryColor(): string
    {
        return match($this->category) {
            'sleep' => 'indigo',
            'feeding' => 'pink',
            'health' => 'red',
            'development' => 'emerald',
            'behavior' => 'amber',
            'crying' => 'orange',
            'growth' => 'blue',
            'general' => 'gray',
            default => 'gray',
        };
    }

    public function getConcernLabel(): string
    {
        return match($this->concern_level) {
            1 => 'Bilgi',
            2 => 'Hafif Endise',
            3 => 'Orta Endise',
            4 => 'Dikkat Gerekli',
            5 => 'Acil',
            default => 'Bilgi',
        };
    }

    public function scopeForBaby($query, int $babyId)
    {
        return $query->where('baby_id', $babyId);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeConcerning($query)
    {
        return $query->where('concern_level', '>=', 3);
    }
}
