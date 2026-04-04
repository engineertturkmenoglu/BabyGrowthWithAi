<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'enabled',
        'config',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'config' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get or create notification setting for a user
     */
    public static function getForUser(int $userId, string $type): self
    {
        return self::firstOrCreate(
            ['user_id' => $userId, 'type' => $type],
            ['enabled' => true, 'config' => []]
        );
    }

    /**
     * Check if a notification type is enabled for a user
     */
    public static function isEnabled(int $userId, string $type): bool
    {
        $setting = self::where('user_id', $userId)->where('type', $type)->first();
        return $setting ? $setting->enabled : true; // Default enabled
    }
}
