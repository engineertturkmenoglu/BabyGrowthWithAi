<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FeedingReminder extends Notification
{
    use Queueable;

    public function __construct(
        public string $babyName,
        public string $lastFeedingTime,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'feeding',
            'baby_name' => $this->babyName,
            'last_feeding' => $this->lastFeedingTime,
            'message' => "{$this->babyName}: Son beslenme {$this->lastFeedingTime}. Beslenme zamani gelebilir.",
        ];
    }
}
