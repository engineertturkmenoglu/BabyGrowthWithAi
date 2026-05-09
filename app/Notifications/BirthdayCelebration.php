<?php

namespace App\Notifications;

use App\Models\Baby;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BirthdayCelebration extends Notification
{
    use Queueable;

    public function __construct(public Baby $baby) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $age = $this->ageLabel();

        return (new MailMessage)
            ->subject("Dogum Gunu: {$this->baby->name} {$age} oldu!")
            ->greeting("Tebrikler!")
            ->line("{$this->baby->name} bugun {$age} oldu.")
            ->line("Bu ozel gunde BabyGrowth AI sizinle birlikte kutluyor!")
            ->action('Uygulamaya Git', url('/dashboard'))
            ->line("Buyume yolculugunu kaydetmeye devam edin.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'      => 'birthday',
            'baby_name' => $this->baby->name,
            'baby_id'   => $this->baby->id,
            'message'   => "{$this->baby->name} bugun {$this->ageLabel()} oldu! Dogum gununuz kutlu olsun!",
        ];
    }

    private function ageLabel(): string
    {
        $months = $this->baby->age_in_months;

        if ($months < 12) {
            return "{$months} aylik";
        }

        $years = (int) ($months / 12);
        return "{$years} yasinda";
    }
}
