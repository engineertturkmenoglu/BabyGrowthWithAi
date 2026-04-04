<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\SleepRecord;
use App\Models\FeedingRecord;
use App\Models\DiaperRecord;
use App\Models\HealthRecord;
use App\Models\TeethingRecord;
use Carbon\Carbon;

class AnomalyDetectionService
{
    /**
     * Run all anomaly checks and return active alerts
     */
    public function detectAnomalies(Baby $baby): array
    {
        $alerts = [];

        $alerts = array_merge($alerts, $this->checkSleepAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkFeedingAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkDiaperAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkHealthAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkGrowthAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkTeethingAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkDiaperColorAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkSleepQualityAnomalies($baby));
        $alerts = array_merge($alerts, $this->checkFoodAllergyAnomalies($baby));

        // Sort by severity
        usort($alerts, fn($a, $b) => $b['severity'] <=> $a['severity']);

        return $alerts;
    }

    protected function checkSleepAnomalies(Baby $baby): array
    {
        $alerts = [];
        $today = now()->startOfDay();

        // Get last 7 days average
        $weekData = SleepRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays(7))
            ->completed()->get();

        $dailyTotals = $weekData->groupBy(fn($r) => $r->started_at->format('Y-m-d'))
            ->map(fn($g) => $g->sum('duration_minutes'));

        if ($dailyTotals->count() >= 3) {
            $avg = $dailyTotals->avg();
            $todayTotal = $dailyTotals->get($today->format('Y-m-d'), 0);

            // Check if today's sleep is significantly less than average
            if ($todayTotal > 0 && $todayTotal < $avg * 0.6) {
                $alerts[] = [
                    'type' => 'sleep_low',
                    'severity' => 2, // 1=info, 2=warning, 3=critical
                    'icon' => 'moon',
                    'color' => 'indigo',
                    'title' => 'Dusuk Uyku',
                    'message' => 'Bugun uyku suresi ortalamanin %' . round((1 - $todayTotal / $avg) * 100) . ' altinda.',
                    'suggestion' => 'Uyku ortamini ve rutinini kontrol edin.',
                ];
            }
        }

        // Night waking trend (last 3 nights)
        $nightRecords = SleepRecord::where('baby_id', $baby->id)
            ->where('type', 'night')
            ->where('started_at', '>=', now()->subDays(3))
            ->completed()->get();

        $nightWakings = $nightRecords->groupBy(fn($r) => $r->started_at->format('Y-m-d'))->count();
        if ($nightRecords->count() > 0) {
            $avgFragments = $nightRecords->count() / max(1, $nightWakings);
            if ($avgFragments >= 4) {
                $alerts[] = [
                    'type' => 'night_waking',
                    'severity' => 2,
                    'icon' => 'moon',
                    'color' => 'indigo',
                    'title' => 'Sik Gece Uyanmasi',
                    'message' => 'Son 3 gecede ortalama ' . round($avgFragments) . ' parcali uyku tespit edildi.',
                    'suggestion' => 'Uyku regresyonu veya dis cikarma olabilir. AI Koca danisabilirsiniz.',
                ];
            }
        }

        // No sleep recorded today (after 12:00)
        if (now()->hour >= 12) {
            $todaySleep = SleepRecord::where('baby_id', $baby->id)
                ->whereDate('started_at', $today)->count();
            if ($todaySleep === 0) {
                $alerts[] = [
                    'type' => 'no_sleep_today',
                    'severity' => 1,
                    'icon' => 'moon',
                    'color' => 'gray',
                    'title' => 'Uyku Kaydi Yok',
                    'message' => 'Bugun henuz uyku kaydi girilmedi.',
                    'suggestion' => 'Uyku kayitlarini duzgun tutmak analiz icin onemlidir.',
                ];
            }
        }

        return $alerts;
    }

    protected function checkFeedingAnomalies(Baby $baby): array
    {
        $alerts = [];

        // Get last 7 days average
        $weekFeeds = FeedingRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays(7))->get();

        $dailyCounts = $weekFeeds->groupBy(fn($r) => $r->started_at->format('Y-m-d'))
            ->map(fn($g) => $g->count());

        if ($dailyCounts->count() >= 3) {
            $avg = $dailyCounts->avg();
            $todayCount = $dailyCounts->get(now()->format('Y-m-d'), 0);

            // Significant decrease in feeding
            if ($todayCount > 0 && $avg > 0 && $todayCount < $avg * 0.5 && now()->hour >= 15) {
                $alerts[] = [
                    'type' => 'feeding_low',
                    'severity' => 2,
                    'icon' => 'heart',
                    'color' => 'pink',
                    'title' => 'Dusuk Beslenme',
                    'message' => 'Bugun beslenme sayisi (' . $todayCount . ') ortalamanin (' . round($avg) . ') cok altinda.',
                    'suggestion' => 'Bebegin istahini ve genel durumunu kontrol edin.',
                ];
            }
        }

        // Last feeding time check
        $lastFeed = FeedingRecord::where('baby_id', $baby->id)
            ->latest('started_at')->first();

        if ($lastFeed) {
            $hoursSinceFeed = (int) $lastFeed->started_at->diffInHours(now());
            $maxGap = $baby->age_in_months < 3 ? 4 : ($baby->age_in_months < 6 ? 5 : 6);

            if ($hoursSinceFeed >= $maxGap && now()->hour >= 7 && now()->hour <= 22) {
                $alerts[] = [
                    'type' => 'feeding_gap',
                    'severity' => $hoursSinceFeed > $maxGap + 2 ? 3 : 2,
                    'icon' => 'heart',
                    'color' => 'pink',
                    'title' => 'Uzun Beslenme Arasi',
                    'message' => "Son beslenmenin uzerinden {$hoursSinceFeed} saat gecti.",
                    'suggestion' => 'Yasa gore onerilen maksimum ara: ' . $maxGap . ' saat.',
                ];
            }
        }

        return $alerts;
    }

    protected function checkDiaperAnomalies(Baby $baby): array
    {
        $alerts = [];

        // Daily average check
        $weekDiapers = DiaperRecord::where('baby_id', $baby->id)
            ->where('changed_at', '>=', now()->subDays(7))->get();

        $dailyCounts = $weekDiapers->groupBy(fn($r) => $r->changed_at->format('Y-m-d'))
            ->map(fn($g) => $g->count());

        if ($dailyCounts->count() >= 3) {
            $avg = $dailyCounts->avg();

            // Very low diaper count today (hydration concern)
            $todayCount = $dailyCounts->get(now()->format('Y-m-d'), 0);
            if ($todayCount > 0 && $todayCount < 3 && now()->hour >= 16 && $avg >= 5) {
                $alerts[] = [
                    'type' => 'diaper_low',
                    'severity' => 2,
                    'icon' => 'droplet',
                    'color' => 'blue',
                    'title' => 'Dusuk Bez Degisimi',
                    'message' => "Bugun sadece {$todayCount} bez degisimi (ortalama: " . round($avg) . ").",
                    'suggestion' => 'Bebegin yeterli sivi aldigini kontrol edin.',
                ];
            }
        }

        // No wet diaper for extended period
        $wetDiapers = DiaperRecord::where('baby_id', $baby->id)
            ->whereIn('type', ['wet', 'both'])
            ->latest('changed_at')->first();

        if ($wetDiapers) {
            $hoursSinceWet = (int) $wetDiapers->changed_at->diffInHours(now());
            if ($hoursSinceWet >= 8 && now()->hour >= 8) {
                $alerts[] = [
                    'type' => 'no_wet_diaper',
                    'severity' => 3,
                    'icon' => 'droplet',
                    'color' => 'red',
                    'title' => 'Islak Bez Yok',
                    'message' => "{$hoursSinceWet} saattir islak bez kaydedilmedi.",
                    'suggestion' => 'Dehidrasyon belirtisi olabilir. Sivi alimini artirin, devam ederse doktora basvurun.',
                ];
            }
        }

        return $alerts;
    }

    protected function checkHealthAnomalies(Baby $baby): array
    {
        $alerts = [];

        // Recent high temperature
        $recentTemp = HealthRecord::where('baby_id', $baby->id)
            ->where('type', 'temperature')
            ->where('recorded_at', '>=', now()->subDay())
            ->whereNotNull('value')
            ->latest('recorded_at')->first();

        if ($recentTemp && (float) $recentTemp->value >= 38.0) {
            $severity = (float) $recentTemp->value >= 39.0 ? 3 : 2;
            $alerts[] = [
                'type' => 'high_temperature',
                'severity' => $severity,
                'icon' => 'thermometer',
                'color' => 'red',
                'title' => 'Yuksek Ates',
                'message' => "Son olcum: {$recentTemp->value}°C ({$recentTemp->recorded_at->diffForHumans()}).",
                'suggestion' => $severity === 3
                    ? '39°C ustu ates! Hemen doktora basvurun.'
                    : 'Atesi takip edin, yeterli sivi alimini saglayin.',
            ];
        }

        // Overdue vaccinations
        $schedule = collect(config('vaccination_schedule', []));
        $doneVaccines = HealthRecord::where('baby_id', $baby->id)
            ->where('type', 'vaccination')->pluck('title')->toArray();

        $overdueCount = 0;
        foreach ($schedule as $vaccine) {
            if (!in_array($vaccine['name'], $doneVaccines)) {
                $dueDate = $baby->birth_date->addMonths($vaccine['age_months']);
                if ($dueDate->isPast() && (int) $dueDate->diffInDays(now()) > 30) {
                    $overdueCount++;
                }
            }
        }

        if ($overdueCount > 0) {
            $alerts[] = [
                'type' => 'overdue_vaccination',
                'severity' => 2,
                'icon' => 'shield',
                'color' => 'amber',
                'title' => 'Geciken Asi',
                'message' => "{$overdueCount} asi zamani gecmis durumda.",
                'suggestion' => 'Asi takviminizi kontrol edin ve doktorunuza danisin.',
            ];
        }

        return $alerts;
    }

    protected function checkGrowthAnomalies(Baby $baby): array
    {
        $alerts = [];

        // Check if growth hasn't been measured recently
        $latestGrowth = $baby->growthRecords()->latest('measured_at')->first();

        if ($latestGrowth) {
            $daysSinceMeasure = (int) $latestGrowth->measured_at->diffInDays(now());
            $recommendedInterval = $baby->age_in_months <= 6 ? 30 : 60; // monthly for <6m, bimonthly after

            if ($daysSinceMeasure > $recommendedInterval) {
                $alerts[] = [
                    'type' => 'growth_overdue',
                    'severity' => 1,
                    'icon' => 'chart',
                    'color' => 'emerald',
                    'title' => 'Olcum Zamani',
                    'message' => "Son buyume olcumu {$daysSinceMeasure} gun once yapildi.",
                    'suggestion' => "Bebeginizin buyumesini takip etmek icin yeni olcum ekleyin.",
                ];
            }

            // Weight stagnation check - compare last 2 measurements
            $prevGrowth = $baby->growthRecords()
                ->where('measured_at', '<', $latestGrowth->measured_at)
                ->latest('measured_at')->first();

            if ($prevGrowth && $latestGrowth->weight_kg && $prevGrowth->weight_kg) {
                $weightDiff = $latestGrowth->weight_kg - $prevGrowth->weight_kg;
                $daysBetween = (int) $prevGrowth->measured_at->diffInDays($latestGrowth->measured_at);

                if ($daysBetween >= 14 && $weightDiff <= 0) {
                    $alerts[] = [
                        'type' => 'weight_stagnation',
                        'severity' => 2,
                        'icon' => 'chart',
                        'color' => 'amber',
                        'title' => 'Kilo Durgunlugu',
                        'message' => "{$daysBetween} gunde kilo artisi yok ({$prevGrowth->weight_kg}kg -> {$latestGrowth->weight_kg}kg).",
                        'suggestion' => 'Beslenme yeterliligi kontrol edilmeli, doktora danisilmali.',
                    ];
                }
            }
        } elseif ($baby->age_in_weeks >= 2) {
            $alerts[] = [
                'type' => 'no_growth_data',
                'severity' => 1,
                'icon' => 'chart',
                'color' => 'gray',
                'title' => 'Buyume Verisi Yok',
                'message' => 'Henuz buyume olcumu kaydedilmedi.',
                'suggestion' => 'Boy, kilo ve bas cevresi olcumlerini kaydedin.',
            ];
        }

        return $alerts;
    }

    /**
     * Diş çıkarma anomalileri
     */
    protected function checkTeethingAnomalies(Baby $baby): array
    {
        $alerts = [];
        $ageMonths = $baby->age_in_months;
        $schedule = collect(config('teething_schedule', []));
        $emerged = TeethingRecord::where('baby_id', $baby->id)->pluck('position')->toArray();

        // Beklenen ama çıkmamış dişler
        $expectedNow = $schedule->filter(fn($t) => $ageMonths >= $t['range_start'] && $ageMonths <= $t['range_end']);
        $expectedNotEmerged = $expectedNow->filter(fn($t) => !in_array($t['position'], $emerged));

        if ($expectedNotEmerged->count() >= 2) {
            $names = $expectedNotEmerged->pluck('name')->implode(', ');
            $alerts[] = [
                'type' => 'teething_expected',
                'severity' => 1,
                'icon' => 'tooth',
                'color' => 'amber',
                'title' => 'Dis Cikarma Donemi',
                'message' => "{$expectedNotEmerged->count()} dis bu donemde bekleniyor: {$names}.",
                'suggestion' => 'Dis cikarma huzursuzluguna hazirlikli olun. Dis kasima halkalari ve soguk cevirmeler rahatlatabilir.',
            ];
        }

        // Gecikmiş dişler
        $late = $schedule->filter(fn($t) => $ageMonths > $t['range_end'] && !in_array($t['position'], $emerged));
        if ($late->isNotEmpty()) {
            $lateNames = $late->pluck('name')->take(3)->implode(', ');
            $alerts[] = [
                'type' => 'teething_late',
                'severity' => $late->count() >= 4 ? 2 : 1,
                'icon' => 'tooth',
                'color' => $late->count() >= 4 ? 'amber' : 'gray',
                'title' => 'Gecikmis Dis',
                'message' => "{$late->count()} dis beklenen donemden sonra hala cikmadi: {$lateNames}.",
                'suggestion' => 'Genellikle endiselenecek bir durum degildir ama bir sonraki doktor kontrolunde sorun.',
            ];
        }

        // Son zamanlarda çıkan diş - uyku etkilenebilir uyarısı
        $recentTeeth = TeethingRecord::where('baby_id', $baby->id)
            ->where('noticed_at', '>=', now()->subDays(7))->get();
        if ($recentTeeth->isNotEmpty()) {
            $alerts[] = [
                'type' => 'teething_active',
                'severity' => 1,
                'icon' => 'tooth',
                'color' => 'blue',
                'title' => 'Aktif Dis Cikarma',
                'message' => 'Son 7 gunde ' . $recentTeeth->count() . ' dis cikti/fark edildi. Bu donemde uyku bozulmasi, huzursuzluk ve istahtasizlik normal.',
                'suggestion' => 'Soguk dis kasimalari ve yakinlik rahatlatir. Uyku duzeni gecici bozulabilir.',
            ];
        }

        return $alerts;
    }

    /**
     * Bez rengi anomalileri
     */
    protected function checkDiaperColorAnomalies(Baby $baby): array
    {
        $alerts = [];

        $recentDiapers = DiaperRecord::where('baby_id', $baby->id)
            ->whereNotNull('color')
            ->where('color', '!=', '')
            ->where('changed_at', '>=', now()->subDays(3))
            ->get();

        if ($recentDiapers->isEmpty()) return $alerts;

        $colors = $recentDiapers->pluck('color')->countBy();

        if (isset($colors['black']) && $baby->age_in_weeks > 1) {
            $alerts[] = [
                'type' => 'diaper_black',
                'severity' => 3,
                'icon' => 'droplet',
                'color' => 'red',
                'title' => 'Siyah Dis',
                'message' => 'Siyah renkli dis tespit edildi (yenidogan mekonyumu haric).',
                'suggestion' => 'Sindirilen kan isareti olabilir. Hemen doktora basvurun.',
            ];
        }

        if (isset($colors['red'])) {
            $alerts[] = [
                'type' => 'diaper_red',
                'severity' => 3,
                'icon' => 'droplet',
                'color' => 'red',
                'title' => 'Kanli Dis',
                'message' => 'Kirmizi/kanli dis tespit edildi.',
                'suggestion' => 'Derhal doktora basvurun. Kanli dis ciddi bir durum isareti olabilir.',
            ];
        }

        if (isset($colors['white'])) {
            $alerts[] = [
                'type' => 'diaper_white',
                'severity' => 3,
                'icon' => 'droplet',
                'color' => 'red',
                'title' => 'Beyaz/Soluk Dis',
                'message' => 'Beyaz veya cok soluk renkli dis tespit edildi.',
                'suggestion' => 'Karaciger veya safra yolu sorunu isareti olabilir. Doktora danisin.',
            ];
        }

        return $alerts;
    }

    /**
     * Uyku kalitesi düşüşü anomalisi
     */
    protected function checkSleepQualityAnomalies(Baby $baby): array
    {
        $alerts = [];

        $recentQuality = SleepRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays(7))
            ->completed()
            ->whereNotNull('quality')
            ->where('quality', '>', 0)
            ->get();

        if ($recentQuality->count() < 3) return $alerts;

        $avgQuality = $recentQuality->avg('quality');

        // Compare with previous week
        $prevQuality = SleepRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [now()->subDays(14), now()->subDays(7)])
            ->completed()
            ->whereNotNull('quality')
            ->where('quality', '>', 0)
            ->avg('quality');

        if ($prevQuality && $avgQuality < $prevQuality * 0.7) {
            $drop = round((1 - $avgQuality / $prevQuality) * 100);
            $alerts[] = [
                'type' => 'sleep_quality_drop',
                'severity' => 2,
                'icon' => 'moon',
                'color' => 'indigo',
                'title' => 'Uyku Kalitesi Dustu',
                'message' => "Uyku kalitesi gecen haftaya gore %{$drop} dustu (ortalama " . round($avgQuality, 1) . "/5).",
                'suggestion' => 'Uyku ortami, dis cikarma, hastalik veya gelisim atilimi etkili olabilir.',
            ];
        }

        if ($avgQuality <= 2) {
            $alerts[] = [
                'type' => 'sleep_quality_low',
                'severity' => 2,
                'icon' => 'moon',
                'color' => 'amber',
                'title' => 'Dusuk Uyku Kalitesi',
                'message' => 'Son 7 gunde ortalama uyku kalitesi ' . round($avgQuality, 1) . '/5.',
                'suggestion' => 'Uyku rutinini gozden gecirin. AI Koca danisarak oneriler alabilirsiniz.',
            ];
        }

        return $alerts;
    }

    /**
     * Gıda alerjisi olası tespiti
     */
    protected function checkFoodAllergyAnomalies(Baby $baby): array
    {
        $alerts = [];

        $solidFeedings = FeedingRecord::where('baby_id', $baby->id)
            ->where('type', 'solid')
            ->whereNotNull('food_name')
            ->where('started_at', '>=', now()->subDays(7))
            ->orderBy('started_at')
            ->get();

        if ($solidFeedings->isEmpty()) return $alerts;

        // Her yeni gıdadan sonra 48 saat içinde sağlık sorunu?
        $healthIssues = HealthRecord::where('baby_id', $baby->id)
            ->whereIn('type', ['illness', 'temperature'])
            ->where('recorded_at', '>=', now()->subDays(7))
            ->get();

        foreach ($solidFeedings as $feeding) {
            $foodName = mb_strtolower(trim($feeding->food_name));
            $issuesAfter = $healthIssues->filter(function ($issue) use ($feeding) {
                return $issue->recorded_at->isAfter($feeding->started_at)
                    && (int) $issue->recorded_at->diffInHours($feeding->started_at) <= 48;
            });

            if ($issuesAfter->isNotEmpty()) {
                $issueNames = $issuesAfter->pluck('title')->implode(', ');
                $alerts[] = [
                    'type' => 'food_allergy_possible',
                    'severity' => 2,
                    'icon' => 'shield',
                    'color' => 'amber',
                    'title' => 'Gida Reaksiyonu Olasi',
                    'message' => "\"{$foodName}\" verildikten sonra 48 saat icinde saglik sorunu: {$issueNames}.",
                    'suggestion' => "Bu gidayi gecici olarak birakin ve doktora danisin. Alerjik reaksiyon olabilir.",
                ];
                break; // Sadece ilk tespiti göster
            }
        }

        return $alerts;
    }
}
