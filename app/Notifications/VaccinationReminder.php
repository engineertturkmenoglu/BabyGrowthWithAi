<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VaccinationReminder extends Notification
{
    use Queueable;

    public function __construct(
        public string $babyName,
        public string $vaccineName,
        public string $dueDate,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Asi Hatirlatmasi - {$this->babyName}")
            ->greeting("Merhaba {$notifiable->name}!")
            ->line("{$this->babyName} icin asi zamani yaklasti!")
            ->line("Asi: {$this->vaccineName}")
            ->line("Planlanan tarih: {$this->dueDate}")
            ->line("Lutfen doktorunuzla iletisime gecin.")
            ->action('Saglik Kayitlari', url('/health'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'vaccination',
            'baby_name' => $this->babyName,
            'vaccine_name' => $this->vaccineName,
            'due_date' => $this->dueDate,
            'message' => "{$this->babyName}: {$this->vaccineName} asisi - {$this->dueDate}",
        ];
    }
}
