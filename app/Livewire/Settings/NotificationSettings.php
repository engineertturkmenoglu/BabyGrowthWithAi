<?php

namespace App\Livewire\Settings;

use App\Models\NotificationSetting;
use App\Services\PersistSmartNotificationsService;
use Livewire\Component;

class NotificationSettings extends Component
{
    public array $settings = [];

    public function updatedSettings($value, $key): void
    {
        // Support array updates like settings.sweet_spot in a single handler.
        $userId = auth()->id();
        if (! $userId) {
            return;
        }

        $type = is_string($key) ? $key : (string) $key;
        if (str_contains($type, '.')) {
            $parts = explode('.', $type);
            $type = (string) array_pop($parts);
        }

        NotificationSetting::updateOrCreate(
            ['user_id' => $userId, 'type' => $type],
            ['enabled' => (bool) $value]
        );
    }

    public function mount()
    {
        $userId = auth()->id();
        $types = ['sweet_spot', 'vaccination', 'feeding', 'doctor_visit', 'teething', 'growth', 'food_tracking', 'general'];

        foreach ($types as $type) {
            $setting = NotificationSetting::getForUser($userId, $type);
            $this->settings[$type] = $setting->enabled;
        }

        if ($userId) {
            app(PersistSmartNotificationsService::class)->syncForUser(auth()->user());
        }
    }

    public function toggleSetting(string $type)
    {
        $this->settings[$type] = ! $this->settings[$type];

        NotificationSetting::updateOrCreate(
            ['user_id' => auth()->id(), 'type' => $type],
            ['enabled' => $this->settings[$type]]
        );
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function render()
    {
        $notifications = auth()->user()->notifications()->latest()->limit(20)->get();
        $unreadCount = auth()->user()->unreadNotifications()->count();

        $notificationTypes = [
            'sweet_spot' => [
                'label' => 'Sweet Spot Hatirlatmalari',
                'description' => 'Bebeginizin ideal uyutma zamani yaklastiginda bildirim alin.',
                'icon' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z',
                'color' => 'slate',
            ],
            'vaccination' => [
                'label' => 'Asi Hatirlatmalari',
                'description' => 'Yaklasan ve gecikmis asilar icin otomatik bildirim alin.',
                'icon' => 'M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0',
                'color' => 'green',
            ],
            'feeding' => [
                'label' => 'Beslenme Hatirlatmalari',
                'description' => 'Beslenme araligi uzadiginda ve ek gida zamaninda bildirim alin.',
                'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z',
                'color' => 'slate',
            ],
            'doctor_visit' => [
                'label' => 'Doktor Randevulari',
                'description' => 'Yasa gore onerilen doktor kontrolleri icin hatirlatma.',
                'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75',
                'color' => 'blue',
            ],
            'teething' => [
                'label' => 'Dis Cikarma Bildirimleri',
                'description' => 'Beklenen dis cikarma donemleri ve uyku etkileri hakkinda bildirim.',
                'icon' => 'M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75',
                'color' => 'amber',
            ],
            'growth' => [
                'label' => 'Buyume Olcum Hatirlatma',
                'description' => 'Boy, kilo ve bas cevresi olcum zamani geldiginde bildirim.',
                'icon' => 'M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21',
                'color' => 'emerald',
            ],
            'food_tracking' => [
                'label' => 'Gida Takip Bildirimleri',
                'description' => 'Yeni gida denemeleri ve cesitlilik icin hatirlatmalar.',
                'icon' => 'M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165',
                'color' => 'orange',
            ],
            'general' => [
                'label' => 'Genel Bildirimler',
                'description' => 'Gunluk ipuclari, anomali uyarilari ve genel bilgilendirmeler.',
                'icon' => 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0',
                'color' => 'gray',
            ],
        ];

        return view('livewire.settings.notification-settings', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'notificationTypes' => $notificationTypes,
        ]);
    }
}
