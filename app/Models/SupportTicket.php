<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportTicket extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'message',
        'status',
        'priority',
        'last_replied_at',
    ];

    protected function casts(): array
    {
        return [
            'last_replied_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(SupportTicketReply::class, 'ticket_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'open'        => 'Açık',
            'in_progress' => 'İşlemde',
            'answered'    => 'Yanıtlandı',
            'closed'      => 'Kapatıldı',
            default       => $this->status,
        };
    }

    public function priorityLabel(): string
    {
        return match ($this->priority) {
            'low'    => 'Düşük',
            'normal' => 'Normal',
            'high'   => 'Yüksek',
            'urgent' => 'Acil',
            default  => $this->priority,
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'open'        => 'blue',
            'in_progress' => 'amber',
            'answered'    => 'emerald',
            'closed'      => 'slate',
            default       => 'slate',
        };
    }

    public function priorityColor(): string
    {
        return match ($this->priority) {
            'low'    => 'slate',
            'normal' => 'blue',
            'high'   => 'amber',
            'urgent' => 'red',
            default  => 'slate',
        };
    }
}
