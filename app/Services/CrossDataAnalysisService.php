<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\SleepRecord;
use App\Models\FeedingRecord;
use App\Models\DiaperRecord;
use App\Models\GrowthRecord;
use App\Models\HealthRecord;
use App\Models\TeethingRecord;
use Carbon\Carbon;

class CrossDataAnalysisService
{
    /**
     * Run ALL cross-data analyses for a baby
     */
    public function fullAnalysis(Baby $baby, int $days = 14): array
    {
        return [
            'teething_sleep' => $this->teethingSleepCorrelation($baby, $days),
            'feeding_diaper' => $this->feedingDiaperHydration($baby, $days),
            'food_health' => $this->foodAllergyDetection($baby, 30),
            'sleep_quality' => $this->sleepQualityAnalysis($baby, $days),
            'diaper_color' => $this->diaperColorAnalysis($baby, $days),
            'growth_feeding' => $this->growthFeedingCorrelation($baby),
            'illness_sleep' => $this->illnessSleepImpact($baby, $days),
            'daily_pattern' => $this->dailyPatternAnalysis($baby, $days),
            'feeding_duration' => $this->feedingDurationTrend($baby, $days),
            'overall_wellness' => $this->overallWellnessScore($baby, $days),
        ];
    }

    /**
     * Diş çıkarma döneminde uyku bozulması analizi
     */
    public function teethingSleepCorrelation(Baby $baby, int $days = 14): array
    {
        $recentTeeth = TeethingRecord::where('baby_id', $baby->id)
            ->where('noticed_at', '>=', now()->subDays($days))
            ->get();

        if ($recentTeeth->isEmpty()) {
            $ageMonths = $baby->age_in_months;
            $schedule = collect(config('teething_schedule', []));
            $expectedNow = $schedule->filter(fn($t) => $ageMonths >= $t['range_start'] && $ageMonths <= $t['range_end'])->count();
            $emerged = TeethingRecord::where('baby_id', $baby->id)->count();

            return [
                'active_teething' => false,
                'expected_teeth' => $expectedNow,
                'emerged_teeth' => $emerged,
                'sleep_impact' => null,
                'message' => $expectedNow > $emerged
                    ? "Su an {$expectedNow} dis beklenen donemdesiniz. Dis cikarma belirtilerine dikkat edin."
                    : null,
            ];
        }

        // Diş çıkarma dönemindeki uyku vs normal dönem
        $teethingDates = $recentTeeth->pluck('noticed_at')->map(fn($d) => Carbon::parse($d));
        $teethingSleepMin = 0;
        $teethingDays = 0;

        foreach ($teethingDates as $date) {
            $windowStart = (clone $date)->subDays(3);
            $windowEnd = (clone $date)->addDays(7);
            $sleep = SleepRecord::where('baby_id', $baby->id)
                ->whereBetween('started_at', [$windowStart, $windowEnd])
                ->completed()->sum('duration_minutes');
            $teethingSleepMin += $sleep;
            $teethingDays += min(10, (int) $windowStart->diffInDays($windowEnd));
        }

        $normalSleep = SleepRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays(30))
            ->completed()->get();
        $normalDays = $normalSleep->groupBy(fn($r) => $r->started_at->format('Y-m-d'))->count();
        $normalAvg = $normalDays > 0 ? $normalSleep->sum('duration_minutes') / $normalDays : 0;
        $teethingAvg = $teethingDays > 0 ? $teethingSleepMin / $teethingDays : 0;

        $impact = ($normalAvg > 0 && $teethingAvg > 0) ? round((1 - $teethingAvg / $normalAvg) * 100) : 0;

        return [
            'active_teething' => true,
            'recent_teeth_count' => $recentTeeth->count(),
            'teeth_names' => $recentTeeth->pluck('tooth_name')->toArray(),
            'sleep_impact' => $impact,
            'teething_avg_sleep' => round($teethingAvg / 60, 1),
            'normal_avg_sleep' => round($normalAvg / 60, 1),
            'message' => $impact > 10
                ? "Dis cikarma doneminde uyku %{$impact} azaldi. Bu normal bir durumdur."
                : "Dis cikarma uyku duzeni uzerinde belirgin etki yapmadi.",
        ];
    }

    /**
     * Beslenme-Bez hidrasyon analizi
     */
    public function feedingDiaperHydration(Baby $baby, int $days = 7): array
    {
        $wetDiapers = DiaperRecord::where('baby_id', $baby->id)
            ->whereIn('type', ['wet', 'both'])
            ->where('changed_at', '>=', now()->subDays($days))
            ->get();

        $feedings = FeedingRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays($days))
            ->get();

        $dailyWet = $wetDiapers->groupBy(fn($r) => $r->changed_at->format('Y-m-d'))
            ->map->count();
        $dailyFeed = $feedings->groupBy(fn($r) => $r->started_at->format('Y-m-d'))
            ->map->count();

        $avgWet = $dailyWet->count() > 0 ? round($dailyWet->avg(), 1) : 0;
        $avgFeed = $dailyFeed->count() > 0 ? round($dailyFeed->avg(), 1) : 0;

        $hydrationOk = $avgWet >= 6;
        $hydrationWarning = $avgWet < 4;

        $status = 'good';
        $message = "Hidrasyon durumu iyi. Gunluk ortalama {$avgWet} islak bez.";

        if ($hydrationWarning) {
            $status = 'warning';
            $message = "Gunluk ortalama {$avgWet} islak bez - beklenenin altinda! Sivi alimini artirin.";
        } elseif (!$hydrationOk) {
            $status = 'attention';
            $message = "Gunluk ortalama {$avgWet} islak bez - takip edilmeli.";
        }

        return [
            'avg_wet_diapers' => $avgWet,
            'avg_feedings' => $avgFeed,
            'hydration_status' => $status,
            'message' => $message,
            'daily_data' => [
                'wet' => $dailyWet->toArray(),
                'feed' => $dailyFeed->toArray(),
            ],
        ];
    }

    /**
     * Gıda-Sağlık alerji tespiti
     */
    public function foodAllergyDetection(Baby $baby, int $days = 30): array
    {
        $solidFeedings = FeedingRecord::where('baby_id', $baby->id)
            ->where('type', 'solid')
            ->whereNotNull('food_name')
            ->where('started_at', '>=', now()->subDays($days))
            ->orderBy('started_at')
            ->get();

        if ($solidFeedings->isEmpty()) return ['has_data' => false, 'foods' => [], 'alerts' => []];

        // Tüm verilen yemekler
        $foodList = $solidFeedings->pluck('food_name')->map(fn($f) => mb_strtolower(trim($f)))->unique()->values()->toArray();

        // Son 30 gündeki sağlık sorunları
        $healthIssues = HealthRecord::where('baby_id', $baby->id)
            ->whereIn('type', ['illness', 'temperature'])
            ->where('recorded_at', '>=', now()->subDays($days))
            ->get();

        // Her yeni gıda sonrası 48 saat içinde sağlık sorunu var mı?
        $suspiciousFoods = [];
        $foodTimeline = [];

        foreach ($solidFeedings as $feeding) {
            $foodName = mb_strtolower(trim($feeding->food_name));
            $feedDate = $feeding->started_at;

            if (!isset($foodTimeline[$foodName])) {
                $foodTimeline[$foodName] = [
                    'first_given' => $feedDate->format('d.m.Y'),
                    'count' => 0,
                    'last_given' => $feedDate->format('d.m.Y'),
                ];
            }
            $foodTimeline[$foodName]['count']++;
            $foodTimeline[$foodName]['last_given'] = $feedDate->format('d.m.Y');

            // 48 saat içinde sağlık sorunu kontrolü
            $issuesAfter = $healthIssues->filter(function ($issue) use ($feedDate) {
                return $issue->recorded_at->isAfter($feedDate)
                    && (int) $issue->recorded_at->diffInHours($feedDate) <= 48;
            });

            if ($issuesAfter->isNotEmpty()) {
                $suspiciousFoods[$foodName] = [
                    'food' => $foodName,
                    'date' => $feedDate->format('d.m.Y'),
                    'issues' => $issuesAfter->map(fn($i) => $i->title . ' (' . $i->recorded_at->format('d.m H:i') . ')')->toArray(),
                ];
            }
        }

        return [
            'has_data' => true,
            'total_foods_tried' => count($foodList),
            'food_list' => $foodList,
            'food_timeline' => $foodTimeline,
            'suspicious_foods' => $suspiciousFoods,
            'alerts' => !empty($suspiciousFoods)
                ? array_values(array_map(fn($f) => "{$f['food']} verildikten sonra saglik sorunu tespit edildi ({$f['date']})", $suspiciousFoods))
                : [],
        ];
    }

    /**
     * Uyku kalitesi analizi
     */
    public function sleepQualityAnalysis(Baby $baby, int $days = 14): array
    {
        $records = SleepRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays($days))
            ->completed()
            ->whereNotNull('quality')
            ->where('quality', '>', 0)
            ->get();

        if ($records->isEmpty()) return ['has_data' => false, 'avg_quality' => null];

        $avgQuality = round($records->avg('quality'), 1);
        $nightQuality = round($records->where('type', 'night')->avg('quality') ?? 0, 1);
        $napQuality = round($records->where('type', 'nap')->avg('quality') ?? 0, 1);

        // Trend: quality getting better or worse?
        $firstHalf = $records->take((int) ceil($records->count() / 2))->avg('quality');
        $secondHalf = $records->skip((int) ceil($records->count() / 2))->avg('quality');
        $trend = ($secondHalf && $firstHalf) ? round($secondHalf - $firstHalf, 1) : 0;

        // Low quality days correlation with health
        $lowQualityDates = $records->where('quality', '<=', 2)
            ->pluck('started_at')
            ->map(fn($d) => $d->format('Y-m-d'))
            ->unique();

        $healthOnBadDays = HealthRecord::where('baby_id', $baby->id)
            ->whereIn(\DB::raw('DATE(recorded_at)'), $lowQualityDates->toArray())
            ->get();

        return [
            'has_data' => true,
            'avg_quality' => $avgQuality,
            'night_quality' => $nightQuality,
            'nap_quality' => $napQuality,
            'quality_trend' => $trend,
            'trend_label' => $trend > 0.3 ? 'Iyilesiyor' : ($trend < -0.3 ? 'Kotulessiyor' : 'Stabil'),
            'low_quality_count' => $lowQualityDates->count(),
            'health_on_bad_days' => $healthOnBadDays->pluck('title')->toArray(),
            'message' => $avgQuality >= 4 ? "Uyku kalitesi cok iyi ({$avgQuality}/5)."
                : ($avgQuality >= 3 ? "Uyku kalitesi ortalama ({$avgQuality}/5)."
                : "Uyku kalitesi dusuk ({$avgQuality}/5). Ortam ve rutin kontrol edilmeli."),
        ];
    }

    /**
     * Bez rengi analizi - sağlık göstergesi
     */
    public function diaperColorAnalysis(Baby $baby, int $days = 14): array
    {
        $records = DiaperRecord::where('baby_id', $baby->id)
            ->whereNotNull('color')
            ->where('color', '!=', '')
            ->where('changed_at', '>=', now()->subDays($days))
            ->get();

        if ($records->isEmpty()) return ['has_data' => false, 'distribution' => []];

        $distribution = $records->groupBy('color')->map->count()->sortDesc()->toArray();
        $total = array_sum($distribution);

        $alerts = [];
        $colorLabels = [
            'yellow' => 'Sari', 'green' => 'Yesil', 'brown' => 'Kahverengi',
            'black' => 'Siyah', 'orange' => 'Turuncu', 'red' => 'Kirmizi', 'white' => 'Beyaz',
        ];

        // Anormal renk uyarıları
        if (isset($distribution['black']) && $baby->age_in_weeks > 1) {
            $alerts[] = ['severity' => 3, 'message' => 'Siyah dis - kan sindirimi isareti olabilir, doktora danisin.'];
        }
        if (isset($distribution['red'])) {
            $alerts[] = ['severity' => 3, 'message' => 'Kirmizi/kanli dis - hemen doktora basvurun.'];
        }
        if (isset($distribution['white'])) {
            $alerts[] = ['severity' => 3, 'message' => 'Beyaz/soluk dis - karaciger sorunu isareti olabilir, doktora danisin.'];
        }
        if (isset($distribution['green']) && $total > 0 && ($distribution['green'] / $total) > 0.5) {
            $alerts[] = ['severity' => 1, 'message' => 'Yesil dis yogunlugu - genellikle normal, anne sutundeki dengesizlik olabilir.'];
        }

        return [
            'has_data' => true,
            'distribution' => $distribution,
            'distribution_labels' => array_map(fn($c) => $colorLabels[$c] ?? $c, array_keys($distribution)),
            'total' => $total,
            'alerts' => $alerts,
            'dominant_color' => array_key_first($distribution),
            'message' => empty($alerts)
                ? 'Dis renkleri normal gorunuyor.'
                : 'Dikkat edilmesi gereken dis rengi tespit edildi.',
        ];
    }

    /**
     * Büyüme-Beslenme korelasyonu
     */
    public function growthFeedingCorrelation(Baby $baby): array
    {
        $growthRecords = GrowthRecord::where('baby_id', $baby->id)
            ->orderBy('measured_at')
            ->get();

        if ($growthRecords->count() < 2) return ['has_data' => false];

        $last = $growthRecords->last();
        $prev = $growthRecords->skip($growthRecords->count() - 2)->first();

        $periodStart = $prev->measured_at;
        $periodEnd = $last->measured_at;
        $daysBetween = (int) $periodStart->diffInDays($periodEnd);

        if ($daysBetween < 7) return ['has_data' => false];

        $feedCount = FeedingRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$periodStart, $periodEnd])->count();
        $avgFeedPerDay = round($feedCount / $daysBetween, 1);

        $weightChange = ($last->weight_kg && $prev->weight_kg)
            ? round($last->weight_kg - $prev->weight_kg, 2) : null;
        $heightChange = ($last->height_cm && $prev->height_cm)
            ? round($last->height_cm - $prev->height_cm, 1) : null;

        $message = '';
        if ($weightChange !== null) {
            if ($weightChange > 0) {
                $message = "{$daysBetween} gunde {$weightChange}kg kilo aldi (gunluk ort. {$avgFeedPerDay} beslenme).";
            } elseif ($weightChange == 0) {
                $message = "{$daysBetween} gunde kilo degismedi. Beslenme yeterliligi kontrol edilmeli.";
            } else {
                $message = "{$daysBetween} gunde " . abs($weightChange) . "kg kilo kaybi! Doktora danisin.";
            }
        }

        return [
            'has_data' => true,
            'period_days' => $daysBetween,
            'weight_change' => $weightChange,
            'height_change' => $heightChange,
            'avg_feeds_per_day' => $avgFeedPerDay,
            'message' => $message,
        ];
    }

    /**
     * Hastalık-Uyku etkisi
     */
    public function illnessSleepImpact(Baby $baby, int $days = 30): array
    {
        $illnesses = HealthRecord::where('baby_id', $baby->id)
            ->whereIn('type', ['illness', 'temperature'])
            ->where('recorded_at', '>=', now()->subDays($days))
            ->get();

        if ($illnesses->isEmpty()) return ['has_data' => false, 'impact' => null];

        $sickDates = $illnesses->pluck('recorded_at')->map(fn($d) => $d->format('Y-m-d'))->unique();

        $sickSleep = SleepRecord::where('baby_id', $baby->id)
            ->whereIn(\DB::raw('DATE(started_at)'), $sickDates->toArray())
            ->completed()->sum('duration_minutes');
        $sickDaysCount = $sickDates->count();

        $healthySleep = SleepRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays($days))
            ->whereNotIn(\DB::raw('DATE(started_at)'), $sickDates->toArray())
            ->completed()->sum('duration_minutes');
        $healthyDays = max(1, $days - $sickDaysCount);

        $sickAvg = $sickDaysCount > 0 ? round($sickSleep / $sickDaysCount / 60, 1) : 0;
        $healthyAvg = round($healthySleep / $healthyDays / 60, 1);
        $impact = ($healthyAvg > 0) ? round((1 - $sickAvg / $healthyAvg) * 100) : 0;

        return [
            'has_data' => true,
            'sick_days' => $sickDaysCount,
            'sick_avg_sleep' => $sickAvg,
            'healthy_avg_sleep' => $healthyAvg,
            'impact_percent' => $impact,
            'message' => $sickDaysCount > 0
                ? "Hasta gunlerde uyku gunluk ort. {$sickAvg} saat (normal: {$healthyAvg} saat)."
                : null,
        ];
    }

    /**
     * Günün saatine göre pattern analizi
     */
    public function dailyPatternAnalysis(Baby $baby, int $days = 14): array
    {
        // Best sleep hour
        $sleeps = SleepRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays($days))
            ->completed()->get();

        $bestNapHour = null;
        $bestBedtimeHour = null;
        if ($sleeps->isNotEmpty()) {
            $napHours = $sleeps->where('type', 'nap')->groupBy(fn($r) => $r->started_at->format('H'))
                ->map(fn($g) => $g->avg('duration_minutes'))->sortDesc();
            $bestNapHour = $napHours->isNotEmpty() ? $napHours->keys()->first() . ':00' : null;

            $nightHours = $sleeps->where('type', 'night')->groupBy(fn($r) => $r->started_at->format('H'))
                ->map->count()->sortDesc();
            $bestBedtimeHour = $nightHours->isNotEmpty() ? $nightHours->keys()->first() . ':00' : null;
        }

        // Peak feeding hours
        $feeds = FeedingRecord::where('baby_id', $baby->id)
            ->where('started_at', '>=', now()->subDays($days))->get();

        $peakFeedHour = null;
        if ($feeds->isNotEmpty()) {
            $feedHours = $feeds->groupBy(fn($r) => $r->started_at->format('H'))
                ->map->count()->sortDesc();
            $peakFeedHour = $feedHours->isNotEmpty() ? $feedHours->keys()->first() . ':00' : null;
        }

        return [
            'best_nap_time' => $bestNapHour,
            'usual_bedtime' => $bestBedtimeHour,
            'peak_feeding_hour' => $peakFeedHour,
            'message' => $bestNapHour
                ? "En verimli sekerleme saati: {$bestNapHour}, yatma saati: {$bestBedtimeHour}."
                : null,
        ];
    }

    /**
     * Emzirme süresi trend analizi
     */
    public function feedingDurationTrend(Baby $baby, int $days = 14): array
    {
        $breastFeeds = FeedingRecord::where('baby_id', $baby->id)
            ->whereIn('type', ['breast_left', 'breast_right'])
            ->where('started_at', '>=', now()->subDays($days))
            ->whereNotNull('duration_minutes')
            ->where('duration_minutes', '>', 0)
            ->orderBy('started_at')
            ->get();

        if ($breastFeeds->count() < 3) return ['has_data' => false];

        $avgDuration = round($breastFeeds->avg('duration_minutes'));
        $firstHalf = $breastFeeds->take((int) ceil($breastFeeds->count() / 2))->avg('duration_minutes');
        $secondHalf = $breastFeeds->skip((int) ceil($breastFeeds->count() / 2))->avg('duration_minutes');
        $trend = round($secondHalf - $firstHalf);

        return [
            'has_data' => true,
            'avg_duration' => $avgDuration,
            'trend_minutes' => $trend,
            'trend_label' => $trend > 2 ? 'Artiyor' : ($trend < -2 ? 'Azaliyor' : 'Stabil'),
            'message' => "Ortalama emzirme suresi: {$avgDuration} dk."
                . ($trend < -3 ? ' Sure azaliyor, bebek daha verimli emiyor olabilir.' : ''),
        ];
    }

    /**
     * Genel wellness skoru (0-100)
     */
    public function overallWellnessScore(Baby $baby, int $days = 7): array
    {
        $scores = [];

        // Sleep score
        $sleepMin = SleepRecord::where('baby_id', $baby->id)->where('started_at', '>=', now()->subDays($days))
            ->completed()->sum('duration_minutes');
        $sleepDays = max(1, SleepRecord::where('baby_id', $baby->id)->where('started_at', '>=', now()->subDays($days))
            ->completed()->get()->groupBy(fn($r) => $r->started_at->format('Y-m-d'))->count());
        $avgSleepH = $sleepMin / $sleepDays / 60;
        $expectedH = max(11, 16 - $baby->age_in_months * 0.25);
        $scores['sleep'] = min(100, max(0, round($avgSleepH / $expectedH * 100)));

        // Feeding score
        $feedCount = FeedingRecord::where('baby_id', $baby->id)->where('started_at', '>=', now()->subDays($days))->count();
        $avgFeed = $feedCount / max(1, $days);
        $expectedFeed = max(3, 10 - $baby->age_in_months * 0.5);
        $scores['feeding'] = min(100, max(0, round($avgFeed / $expectedFeed * 100)));

        // Hydration score (wet diapers)
        $wetCount = DiaperRecord::where('baby_id', $baby->id)->whereIn('type', ['wet', 'both'])
            ->where('changed_at', '>=', now()->subDays($days))->count();
        $avgWet = $wetCount / max(1, $days);
        $scores['hydration'] = min(100, max(0, round($avgWet / 6 * 100)));

        // Growth score
        $latestGrowth = $baby->growthRecords()->latest('measured_at')->first();
        $scores['growth'] = $latestGrowth && (int) $latestGrowth->measured_at->diffInDays(now()) < 60 ? 100 : 50;

        // Health score (no illness = 100, illness = lower)
        $illnessCount = HealthRecord::where('baby_id', $baby->id)
            ->whereIn('type', ['illness', 'temperature'])
            ->where('recorded_at', '>=', now()->subDays($days))->count();
        $scores['health'] = max(0, 100 - ($illnessCount * 20));

        // Vaccination score
        $totalVaccines = count(config('vaccination_schedule', []));
        $doneVaccines = HealthRecord::where('baby_id', $baby->id)->where('type', 'vaccination')->count();
        $expectedByAge = collect(config('vaccination_schedule', []))
            ->filter(fn($v) => $baby->age_in_months >= $v['age_months'])->count();
        $scores['vaccination'] = $expectedByAge > 0 ? min(100, round($doneVaccines / $expectedByAge * 100)) : 100;

        $scores['overall'] = round(
            $scores['sleep'] * 0.25 +
            $scores['feeding'] * 0.20 +
            $scores['hydration'] * 0.15 +
            $scores['growth'] * 0.10 +
            $scores['health'] * 0.15 +
            $scores['vaccination'] * 0.15
        );

        return $scores;
    }
}
