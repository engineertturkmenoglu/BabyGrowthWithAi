<?php

namespace App\Services;

use App\Models\NotificationSetting;
use App\Models\User;
use App\Notifications\SmartDashboardNotification;
use Illuminate\Support\Collection;

class PersistSmartNotificationsService
{
    public function __construct(
        protected SmartNotificationService $smartNotificationService,
    ) {}

    public function syncAllUsers(): void
    {
        User::query()->chunkById(100, function (Collection $users): void {
            foreach ($users as $user) {
                $this->syncForUser($user);
            }
        });
    }

    public function syncForUser(User $user): void
    {
        $user->loadMissing('babies');

        foreach ($user->babies as $baby) {
            $items = $this->smartNotificationService->generateSmartNotifications($baby);

            foreach ($items as $item) {
                $preference = $this->mapSmartTypeToPreference($item['type']);

                if (! NotificationSetting::isEnabled($user->id, $preference)) {
                    continue;
                }

                $dedupeKey = $baby->id.'|'.$item['type'].'|'.md5($item['message']);

                if ($this->recentUnreadDuplicateExists($user, $dedupeKey)) {
                    continue;
                }

                $user->notify(new SmartDashboardNotification($baby, $item, $dedupeKey));
            }
        }
    }

    protected function recentUnreadDuplicateExists(User $user, string $dedupeKey): bool
    {
        return $user->notifications()
            ->where('type', SmartDashboardNotification::class)
            ->whereNull('read_at')
            ->where('created_at', '>=', now()->subDays(10))
            ->orderByDesc('created_at')
            ->limit(150)
            ->get()
            ->contains(fn ($n) => ($n->data['dedupe_key'] ?? '') === $dedupeKey);
    }

    protected function mapSmartTypeToPreference(string $smartType): string
    {
        return match ($smartType) {
            'vaccination_upcoming', 'vaccination_soon', 'vaccination_overdue' => 'vaccination',
            'teething_expected', 'teething_sleep_warning' => 'teething',
            'feeding_gap' => 'feeding',
            'solid_food_intro' => 'food_tracking',
            'growth_first', 'growth_overdue' => 'growth',
            'doctor_checkup' => 'doctor_visit',
            'food_variety', 'food_variety_low' => 'food_tracking',
            'no_sleep_today' => 'sweet_spot',
            default => 'general',
        };
    }
}
