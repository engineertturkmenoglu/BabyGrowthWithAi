<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhiteNoiseTrack extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'file_path',
        'icon',
        'is_premium',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeFree($query)
    {
        return $query->where('is_premium', false);
    }

    public function scopePremium($query)
    {
        return $query->where('is_premium', true);
    }
}
