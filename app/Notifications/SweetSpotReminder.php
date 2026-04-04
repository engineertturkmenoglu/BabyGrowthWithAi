<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SweetSpotReminder extends Notification
{
    use Queueable;

    public function __construct(
        public string $babyName,
        public string $sweetSpotTime,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Sweet Spot Hatirlatmasi - {$this->babyName}")
            ->greeting("Merhaba {$notifiable->name}!")
            ->line("{$this->babyName} icin ideal uyutma zamani yaklasti!")
            ->line("Sweet Spot: {$this->sweetSpotTime}")
            ->line("Bebeginizi simdi uyutmak uyku kalitesini arttirir.")
            ->action('Dashboard', url('/dashboard'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'sweet_spot',
            'baby_name' => $this->babyName,
            'sweet_spot_time' => $this->sweetSpotTime,
            'message' => "{$this->babyName} icin ideal uyutma zamani: {$this->sweetSpotTime}",
        ];
    }
}
