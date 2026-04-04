<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\User;
use App\Models\NotificationSetting;
use App\Models\HealthRecord;
use App\Models\TeethingRecord;
use App\Models\FeedingRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class SmartNotificationService
{
    /**
     * Generate all smart notifications for a baby's user
     * Returns array of notification data for dashboard display
     */
    public function generateSmartNotifications(Baby $baby): array
    {
        $notifications = [];

        $notifications = array_merge($notifications, $this->vaccinationReminders($baby));
        $notifications = array_merge($notifications, $this->teethingNotifications($baby));
        $notifications = array_merge($notifications, $this->feedingReminders($baby));
        $notifications = array_merge($notifications, $this->growthMeasurementReminders($baby));
        $notifications = array_merge($notifications, $this->doctorVisitReminders($baby));
        $notifications = array_merge($notifications, $this->foodIntroductionReminders($baby));
        $notifications = array_merge($notifications, $this->sleepPatternNotifications($baby));

        // Sort by priority
        usort($notifications, fn($a, $b) => $b['priority'] <=> $a['priority']);

        return $notifications;
    }

    /**
     * Yaklaşan aşı hatırlatmaları
     */
    protected function vaccinationReminders(Baby $baby): array
    {
        $notifications = [];
        $schedule = collect(config('vaccination_schedule', []));
        $doneVaccines = $baby->healthRecords()->where('type', 'vaccination')->pluck('title')->toArray();

        foreach ($schedule as $vaccine) {
            if (in_array($vaccine['name'], $doneVaccines)) continue;

            $dueDate = $baby->birth_date->addMonths($vaccine['age_months']);
            $daysUntil = (int) now()->diffInDays($dueDate, false);

            // 7 gün içinde yapılması gereken
            if ($daysUntil >= 0 && $daysUntil <= 7) {
                $notifications[] = [
                    'type' => 'vaccination_upcoming',
                    'priority' => 3,
                    'icon' => '💉',
                    'color' => '#dc2626',
                    'bg' => '#fef2f2',
                    'title' => 'Asi Zamani Yaklasti!',
                    'message' => "{$vaccine['name']} asisi {$dueDate->format('d.m.Y')} tarihinde yapilmali ({$daysUntil} gun kaldi).",
                    'action' => route('health.index'),
                    'action_label' => 'Asi Takvimi',
                ];
            }
            // 30 gün içinde yapılması gereken
            elseif ($daysUntil > 7 && $daysUntil <= 30) {
                $notifications[] = [
                    'type' => 'vaccination_soon',
                    'priority' => 2,
                    'icon' => '📋',
                    'color' => '#d97706',
                    'bg' => '#fffbeb',
                    'title' => 'Yaklasan Asi',
                    'message' => "{$vaccine['name']} asisi {$dueDate->format('d.m.Y')} tarihinde yapilmali.",
                    'action' => route('health.index'),
                    'action_label' => 'Asi Takvimi',
                ];
            }
            // Gecikmiş
            elseif ($daysUntil < 0 && $daysUntil >= -60) {
                $notifications[] = [
                    'type' => 'vaccination_overdue',
                    'priority' => 3,
                    'icon' => '⚠️',
                    'color' => '#dc2626',
                    'bg' => '#fef2f2',
                    'title' => 'Gecikmis Asi!',
                    'message' => "{$vaccine['name']} asisi " . abs($daysUntil) . " gundur gecikiyor!",
                    'action' => route('health.index'),
                    'action_label' => 'Asi Takvimi',
                ];
            }
        }

        return $notifications;
    }

    /**
     * Diş çıkarma bildirimleri
     */
    protected function teethingNotifications(Baby $baby): array
    {
        $notifications = [];
        $ageMonths = $baby->age_in_months;
        $schedule = collect(config('teething_schedule', []));
        $emergedPositions = TeethingRecord::where('baby_id', $baby->id)->pluck('position')->toArray();

        // Beklenen dişler
        $expectedNow = $schedule->filter(function ($t) use ($ageMonths, $emergedPositions) {
            return $ageMonths >= $t['range_start'] && $ageMonths <= $t['range_end']
                && !in_array($t['position'], $emergedPositions);
        });

        if ($expectedNow->isNotEmpty()) {
            $teethNames = $expectedNow->pluck('name')->take(3)->implode(', ');
            $notifications[] = [
                'type' => 'teething_expected',
                'priority' => 1,
                'icon' => '🦷',
                'color' => '#d97706',
                'bg' => '#fffbeb',
                'title' => 'Dis Cikarma Donemi',
                'message' => "Bu donemde beklenen disler: {$teethNames}. Huzursuzluk, tukuruk artisi ve istahtasizlik olabilir.",
                'action' => route('teething.index'),
                'action_label' => 'Dis Takvimi',
            ];
        }

        // Son 3 günde çıkan diş → uyku uyarısı
        $recentTeeth = TeethingRecord::where('baby_id', $baby->id)
            ->where('noticed_at', '>=', now()->subDays(3))->get();

        if ($recentTeeth->isNotEmpty()) {
            $notifications[] = [
                'type' => 'teething_sleep_warning',
                'priority' => 2,
                'icon' => '😴',
                'color' => '#6366f1',
                'bg' => '#eef2ff',
                'title' => 'Dis Cikarma & Uyku',
                'message' => 'Yeni dis cikarma doneminde uyku duzensizligi normaldir. Soguk dis kasimalari ve ekstra yakinlik rahatlatabilir.',
                'action' => route('teething.index'),
                'action_label' => 'Dis Takvimi',
            ];
        }

        return $notifications;
    }

    /**
     * Beslenme hatırlatmaları
     */
    protected function feedingReminders(Baby $baby): array
    {
        $notifications = [];

        $lastFeed = $baby->feedingRecords()->latest('started_at')->first();
        if ($lastFeed) {
            $hoursSince = (int) $lastFeed->started_at->diffInHours(now());
            $maxGap = $baby->age_in_months < 3 ? 4 : ($baby->age_in_months < 6 ? 5 : 6);

            if ($hoursSince >= $maxGap && now()->hour >= 7 && now()->hour <= 22) {
                $notifications[] = [
                    'type' => 'feeding_gap',
                    'priority' => $hoursSince > $maxGap + 2 ? 3 : 2,
                    'icon' => '🍼',
                    'color' => '#ec4899',
                    'bg' => '#fdf2f8',
                    'title' => 'Beslenme Zamani',
                    'message' => "Son beslenmenin uzerinden {$hoursSince} saat gecti. {$baby->name} ac olabilir.",
                    'action' => route('feeding.index'),
                    'action_label' => 'Beslenme Kaydi',
                ];
            }
        }

        // Ek gıda başlama hatırlatması
        if ($baby->age_in_months >= 5 && $baby->age_in_months <= 7) {
            $hasSolids = $baby->feedingRecords()->where('type', 'solid')->exists();
            if (!$hasSolids) {
                $notifications[] = [
                    'type' => 'solid_food_intro',
                    'priority' => 1,
                    'icon' => '🥄',
                    'color' => '#16a34a',
                    'bg' => '#f0fdf4',
                    'title' => 'Ek Gida Zamani',
                    'message' => "{$baby->name} {$baby->age_in_months} aylik oldu. Doktorunuzla goruserek ek gidaya baslama zamani!",
                    'action' => route('feeding.index'),
                    'action_label' => 'Beslenme',
                ];
            }
        }

        return $notifications;
    }

    /**
     * Büyüme ölçüm hatırlatması
     */
    protected function growthMeasurementReminders(Baby $baby): array
    {
        $notifications = [];
        $latest = $baby->growthRecords()->latest('measured_at')->first();
        $interval = $baby->age_in_months <= 6 ? 30 : 60;

        if (!$latest) {
            if ($baby->age_in_weeks >= 2) {
                $notifications[] = [
                    'type' => 'growth_first',
                    'priority' => 1,
                    'icon' => '📏',
                    'color' => '#10b981',
                    'bg' => '#ecfdf5',
                    'title' => 'Ilk Olcum',
                    'message' => 'Henuz buyume olcumu girilmedi. Boy, kilo ve bas cevresi olcumlerini girin.',
                    'action' => route('growth.index'),
                    'action_label' => 'Buyume Takibi',
                ];
            }
        } elseif ((int) $latest->measured_at->diffInDays(now()) > $interval) {
            $daysSince = (int) $latest->measured_at->diffInDays(now());
            $notifications[] = [
                'type' => 'growth_overdue',
                'priority' => 1,
                'icon' => '📐',
                'color' => '#10b981',
                'bg' => '#ecfdf5',
                'title' => 'Olcum Zamani',
                'message' => "Son olcum {$daysSince} gun once yapildi. Yeni olcum zamani geldi!",
                'action' => route('growth.index'),
                'action_label' => 'Olcum Ekle',
            ];
        }

        return $notifications;
    }

    /**
     * Doktor ziyaret hatırlatması (yaşa göre)
     */
    protected function doctorVisitReminders(Baby $baby): array
    {
        $notifications = [];

        // Standart kontrol zamanları (ay)
        $checkupMonths = [1, 2, 4, 6, 9, 12, 15, 18, 24];
        $ageMonths = $baby->age_in_months;

        foreach ($checkupMonths as $month) {
            $checkDate = $baby->birth_date->addMonths($month);
            $daysUntil = (int) now()->diffInDays($checkDate, false);

            if ($daysUntil >= 0 && $daysUntil <= 14) {
                // Zaten yapıldı mı kontrol et
                $visited = $baby->healthRecords()
                    ->where('type', 'doctor_visit')
                    ->where('recorded_at', '>=', $checkDate->subDays(7))
                    ->where('recorded_at', '<=', $checkDate->addDays(14))
                    ->exists();

                if (!$visited) {
                    $notifications[] = [
                        'type' => 'doctor_checkup',
                        'priority' => 2,
                        'icon' => '🏥',
                        'color' => '#3b82f6',
                        'bg' => '#eff6ff',
                        'title' => "{$month}. Ay Kontrolu",
                        'message' => "{$baby->name} icin {$month}. ay doktor kontrolu zamani yaklasti ({$daysUntil} gun kaldi).",
                        'action' => route('health.index'),
                        'action_label' => 'Saglik Kaydi',
                    ];
                }
            }
        }

        return $notifications;
    }

    /**
     * Gıda tanıtım bildirimleri (yaşa uygun)
     */
    protected function foodIntroductionReminders(Baby $baby): array
    {
        $notifications = [];
        $ageMonths = $baby->age_in_months;

        if ($ageMonths < 6) return $notifications;

        $triedFoods = $baby->feedingRecords()
            ->where('type', 'solid')
            ->whereNotNull('food_name')
            ->pluck('food_name')
            ->map(fn($f) => mb_strtolower(trim($f)))
            ->unique();

        $lastSolidDays = null;
        $lastSolid = $baby->feedingRecords()->where('type', 'solid')->latest('started_at')->first();
        if ($lastSolid) {
            $lastSolidDays = (int) $lastSolid->started_at->diffInDays(now());
        }

        // Uzun süredir yeni gıda denenmediyse
        if ($triedFoods->isNotEmpty() && $lastSolidDays !== null && $lastSolidDays >= 5) {
            $notifications[] = [
                'type' => 'food_variety',
                'priority' => 1,
                'icon' => '🥕',
                'color' => '#ea580c',
                'bg' => '#fff7ed',
                'title' => 'Gida Cesitliligi',
                'message' => "{$lastSolidDays} gundur ek gida kaydedilmedi. Duzgun kayit tutmak gida alerjisi takibi icin cok onemli!",
                'action' => route('feeding.index'),
                'action_label' => 'Ek Gida Ekle',
            ];
        }

        // Toplam gıda sayısı
        $totalFoods = $triedFoods->count();
        if ($ageMonths >= 8 && $totalFoods > 0 && $totalFoods < 10) {
            $notifications[] = [
                'type' => 'food_variety_low',
                'priority' => 1,
                'icon' => '🍎',
                'color' => '#ea580c',
                'bg' => '#fff7ed',
                'title' => 'Gida Cesitlendirin',
                'message' => "Simdiye kadar {$totalFoods} farkli gida denendi. Bu yasta daha fazla cesitlilik oneriliyor.",
                'action' => route('feeding.index'),
                'action_label' => 'Ek Gida',
            ];
        }

        return $notifications;
    }

    /**
     * Uyku düzeni bildirimleri
     */
    protected function sleepPatternNotifications(Baby $baby): array
    {
        $notifications = [];

        // Bugün uyku kaydı yoksa
        if (now()->hour >= 14) {
            $todaySleep = $baby->sleepRecords()->whereDate('started_at', today())->count();
            if ($todaySleep === 0) {
                $notifications[] = [
                    'type' => 'no_sleep_today',
                    'priority' => 1,
                    'icon' => '🌙',
                    'color' => '#6366f1',
                    'bg' => '#eef2ff',
                    'title' => 'Uyku Kaydi Hatirlatma',
                    'message' => 'Bugun henuz uyku kaydi girilmedi. Duzgun takip icin kayit eklemeyi unutmayin!',
                    'action' => route('sleep.index'),
                    'action_label' => 'Uyku Kaydi',
                ];
            }
        }

        return $notifications;
    }
}
