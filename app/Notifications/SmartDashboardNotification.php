<?php

namespace App\Notifications;

use App\Models\Baby;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SmartDashboardNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Baby $baby,
        public array $payload,
        public string $dedupeKey,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'dedupe_key' => $this->dedupeKey,
            'baby_id' => $this->baby->id,
            'baby_name' => $this->baby->name,
            'title' => $this->payload['title'],
            'message' => $this->payload['message'],
            'action' => $this->payload['action'] ?? null,
            'action_label' => $this->payload['action_label'] ?? null,
            'smart_type' => $this->payload['type'],
            'icon' => $this->payload['icon'] ?? null,
        ];
    }
}
