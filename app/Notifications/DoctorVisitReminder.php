<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DoctorVisitReminder extends Notification
{
    use Queueable;

    public function __construct(
        public string $babyName,
        public string $visitTitle,
        public string $visitDate,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Doktor Randevusu - {$this->babyName}")
            ->greeting("Merhaba {$notifiable->name}!")
            ->line("{$this->babyName} icin doktor randevunuz yaklasti!")
            ->line("Randevu: {$this->visitTitle}")
            ->line("Tarih: {$this->visitDate}")
            ->action('Saglik Kayitlari', url('/health'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'doctor_visit',
            'baby_name' => $this->babyName,
            'visit_title' => $this->visitTitle,
            'visit_date' => $this->visitDate,
            'message' => "{$this->babyName}: {$this->visitTitle} - {$this->visitDate}",
        ];
    }
}
