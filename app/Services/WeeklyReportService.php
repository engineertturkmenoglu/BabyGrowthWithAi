<?php

namespace App\Services;

use App\Models\Baby;
use App\Models\SleepRecord;
use App\Models\FeedingRecord;
use App\Models\DiaperRecord;
use App\Models\GrowthRecord;
use App\Models\HealthRecord;
use App\Models\AiInsight;
use App\Models\TeethingRecord;
use Carbon\Carbon;

class WeeklyReportService
{
    /**
     * Generate a comprehensive weekly report for a baby
     */
    public function generate(Baby $baby, ?Carbon $weekStart = null): array
    {
        $start = $weekStart ?? now()->startOfWeek();
        $end = (clone $start)->endOfWeek();
        $prevStart = (clone $start)->subWeek();
        $prevEnd = (clone $prevStart)->endOfWeek();

        return [
            'period' => [
                'start' => $start->format('d.m.Y'),
                'end' => $end->format('d.m.Y'),
                'baby_name' => $baby->name,
                'baby_age' => $baby->age_in_months . ' ay (' . $baby->age_in_weeks . ' hafta)',
            ],
            'sleep' => $this->sleepSummary($baby, $start, $end, $prevStart, $prevEnd),
            'feeding' => $this->feedingSummary($baby, $start, $end, $prevStart, $prevEnd),
            'diaper' => $this->diaperSummary($baby, $start, $end, $prevStart, $prevEnd),
            'growth' => $this->growthSummary($baby, $start, $end),
            'health' => $this->healthSummary($baby, $start, $end),
            'teething' => $this->teethingSummary($baby, $start, $end),
            'concerns' => $this->concernsSummary($baby, $start, $end),
            'score' => $this->calculateWeeklyScore($baby, $start, $end),
            'cross_analysis' => $this->crossAnalysisSummary($baby),
            'ai_summary' => $this->generateAiNarrative($baby, $start, $end),
        ];
    }

    protected function sleepSummary(Baby $baby, Carbon $start, Carbon $end, Carbon $prevStart, Carbon $prevEnd): array
    {
        $thisWeek = SleepRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$start, $end])
            ->completed()->get();

        $prevWeek = SleepRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$prevStart, $prevEnd])
            ->completed()->get();

        $totalMin = $thisWeek->sum('duration_minutes');
        $prevTotalMin = $prevWeek->sum('duration_minutes');
        $nightMin = $thisWeek->where('type', 'night')->sum('duration_minutes');
        $napMin = $thisWeek->where('type', 'nap')->sum('duration_minutes');
        $napCount = $thisWeek->where('type', 'nap')->count();
        $daysWithData = $thisWeek->groupBy(fn($r) => $r->started_at->format('Y-m-d'))->count();
        $avgPerDay = $daysWithData > 0 ? round($totalMin / $daysWithData / 60, 1) : 0;

        // Best/worst sleep day
        $dailySleep = $thisWeek->groupBy(fn($r) => $r->started_at->format('Y-m-d'))
            ->map(fn($g) => $g->sum('duration_minutes'));
        $bestDay = $dailySleep->isNotEmpty() ? $dailySleep->sortDesc()->keys()->first() : null;
        $worstDay = $dailySleep->isNotEmpty() ? $dailySleep->sort()->keys()->first() : null;

        return [
            'total_hours' => round($totalMin / 60, 1),
            'prev_total_hours' => round($prevTotalMin / 60, 1),
            'change_percent' => $prevTotalMin > 0 ? round(($totalMin - $prevTotalMin) / $prevTotalMin * 100) : 0,
            'night_hours' => round($nightMin / 60, 1),
            'nap_hours' => round($napMin / 60, 1),
            'nap_count' => $napCount,
            'avg_per_day' => $avgPerDay,
            'best_day' => $bestDay ? Carbon::parse($bestDay)->format('d.m (l)') : null,
            'worst_day' => $worstDay ? Carbon::parse($worstDay)->format('d.m (l)') : null,
            'days_with_data' => $daysWithData,
        ];
    }

    protected function feedingSummary(Baby $baby, Carbon $start, Carbon $end, Carbon $prevStart, Carbon $prevEnd): array
    {
        $thisWeek = FeedingRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$start, $end])->get();

        $prevWeek = FeedingRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$prevStart, $prevEnd])->get();

        $total = $thisWeek->count();
        $prevTotal = $prevWeek->count();
        $breastCount = $thisWeek->whereIn('type', ['breast_left', 'breast_right'])->count();
        $bottleCount = $thisWeek->where('type', 'bottle')->count();
        $solidCount = $thisWeek->where('type', 'solid')->count();
        $totalMl = $thisWeek->sum('amount_ml');
        $avgDuration = $thisWeek->where('duration_minutes', '>', 0)->avg('duration_minutes');

        return [
            'total' => $total,
            'prev_total' => $prevTotal,
            'change_percent' => $prevTotal > 0 ? round(($total - $prevTotal) / $prevTotal * 100) : 0,
            'breast_count' => $breastCount,
            'bottle_count' => $bottleCount,
            'solid_count' => $solidCount,
            'total_ml' => round($totalMl),
            'avg_duration' => $avgDuration ? round($avgDuration) : null,
        ];
    }

    protected function diaperSummary(Baby $baby, Carbon $start, Carbon $end, Carbon $prevStart, Carbon $prevEnd): array
    {
        $thisWeek = DiaperRecord::where('baby_id', $baby->id)
            ->whereBetween('changed_at', [$start, $end])->get();

        $prevWeek = DiaperRecord::where('baby_id', $baby->id)
            ->whereBetween('changed_at', [$prevStart, $prevEnd])->get();

        $total = $thisWeek->count();
        $prevTotal = $prevWeek->count();
        $wetCount = $thisWeek->whereIn('type', ['wet', 'both'])->count();
        $dirtyCount = $thisWeek->whereIn('type', ['dirty', 'both'])->count();
        $daysWithData = $thisWeek->groupBy(fn($r) => $r->changed_at->format('Y-m-d'))->count();
        $avgPerDay = $daysWithData > 0 ? round($total / $daysWithData, 1) : 0;

        return [
            'total' => $total,
            'prev_total' => $prevTotal,
            'change_percent' => $prevTotal > 0 ? round(($total - $prevTotal) / $prevTotal * 100) : 0,
            'wet_count' => $wetCount,
            'dirty_count' => $dirtyCount,
            'avg_per_day' => $avgPerDay,
        ];
    }

    protected function growthSummary(Baby $baby, Carbon $start, Carbon $end): array
    {
        $latest = GrowthRecord::where('baby_id', $baby->id)
            ->where('measured_at', '<=', $end)
            ->latest('measured_at')->first();

        $previous = GrowthRecord::where('baby_id', $baby->id)
            ->where('measured_at', '<', $start)
            ->latest('measured_at')->first();

        return [
            'latest' => $latest ? [
                'weight' => $latest->weight_kg,
                'height' => $latest->height_cm,
                'head' => $latest->head_circumference_cm,
                'date' => $latest->measured_at->format('d.m.Y'),
            ] : null,
            'weight_change' => ($latest && $previous && $latest->weight_kg && $previous->weight_kg)
                ? round($latest->weight_kg - $previous->weight_kg, 2) : null,
            'height_change' => ($latest && $previous && $latest->height_cm && $previous->height_cm)
                ? round($latest->height_cm - $previous->height_cm, 1) : null,
        ];
    }

    protected function healthSummary(Baby $baby, Carbon $start, Carbon $end): array
    {
        $records = HealthRecord::where('baby_id', $baby->id)
            ->whereBetween('recorded_at', [$start, $end])->get();

        $vaccinations = $records->where('type', 'vaccination')->count();
        $doctorVisits = $records->where('type', 'doctor_visit')->count();
        $medications = $records->where('type', 'medication');
        $temperatures = $records->where('type', 'temperature');
        $maxTemp = $temperatures->max('value');
        $illnesses = $records->where('type', 'illness')->count();

        return [
            'vaccinations' => $vaccinations,
            'doctor_visits' => $doctorVisits,
            'medications' => $medications->count(),
            'medication_names' => $medications->pluck('title')->unique()->values()->toArray(),
            'max_temperature' => $maxTemp,
            'illnesses' => $illnesses,
        ];
    }

    protected function concernsSummary(Baby $baby, Carbon $start, Carbon $end): array
    {
        $concerns = AiInsight::where('baby_id', $baby->id)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $topCategories = $concerns->groupBy('category')->map->count()->sortDesc()->take(3)->toArray();
        $highConcerns = $concerns->where('concern_level', '>=', 3);

        return [
            'total_questions' => $concerns->count(),
            'top_categories' => $topCategories,
            'high_concern_count' => $highConcerns->count(),
            'high_concerns' => $highConcerns->take(3)->map(fn($c) => [
                'category' => $c->getCategoryLabel(),
                'summary' => $c->question_summary,
                'level' => $c->concern_level,
            ])->values()->toArray(),
        ];
    }

    protected function calculateWeeklyScore(Baby $baby, Carbon $start, Carbon $end): array
    {
        $scores = [];

        // Sleep score (0-100)
        $sleepMin = SleepRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$start, $end])
            ->completed()->sum('duration_minutes');
        $daysInRange = min(7, (int) $start->diffInDays(min($end, now())) + 1);
        $avgSleepHrs = $daysInRange > 0 ? ($sleepMin / $daysInRange / 60) : 0;
        // Expected ~14h for newborn, ~12h for 12m
        $expectedHrs = max(11, 16 - ($baby->age_in_months * 0.25));
        $sleepScore = min(100, round(($avgSleepHrs / $expectedHrs) * 100));
        $scores['sleep'] = max(0, $sleepScore);

        // Feeding score
        $feedCount = FeedingRecord::where('baby_id', $baby->id)
            ->whereBetween('started_at', [$start, $end])->count();
        $avgFeedPerDay = $daysInRange > 0 ? ($feedCount / $daysInRange) : 0;
        $expectedFeeds = max(3, 10 - ($baby->age_in_months * 0.5));
        $feedScore = min(100, round(($avgFeedPerDay / $expectedFeeds) * 100));
        $scores['feeding'] = max(0, $feedScore);

        // Diaper score
        $diaperCount = DiaperRecord::where('baby_id', $baby->id)
            ->whereBetween('changed_at', [$start, $end])->count();
        $avgDiaperPerDay = $daysInRange > 0 ? ($diaperCount / $daysInRange) : 0;
        $expectedDiapers = max(4, 8 - ($baby->age_in_months * 0.2));
        $diaperScore = min(100, round(($avgDiaperPerDay / $expectedDiapers) * 100));
        $scores['diaper'] = max(0, $diaperScore);

        // Overall
        $scores['overall'] = round(array_sum($scores) / 3);

        return $scores;
    }

    protected function teethingSummary(Baby $baby, Carbon $start, Carbon $end): array
    {
        $newTeeth = TeethingRecord::where('baby_id', $baby->id)
            ->whereBetween('noticed_at', [$start, $end])->get();

        $totalEmerged = TeethingRecord::where('baby_id', $baby->id)->count();

        return [
            'new_this_week' => $newTeeth->count(),
            'new_names' => $newTeeth->pluck('tooth_name')->toArray(),
            'total_emerged' => $totalEmerged,
        ];
    }

    protected function crossAnalysisSummary(Baby $baby): array
    {
        try {
            $crossService = app(CrossDataAnalysisService::class);
            $wellness = $crossService->overallWellnessScore($baby, 7);
            $hydration = $crossService->feedingDiaperHydration($baby, 7);
            $sleepQuality = $crossService->sleepQualityAnalysis($baby, 7);
            $pattern = $crossService->dailyPatternAnalysis($baby, 7);

            return [
                'wellness' => $wellness,
                'hydration_status' => $hydration['hydration_status'] ?? 'unknown',
                'hydration_message' => $hydration['message'] ?? '',
                'sleep_quality' => $sleepQuality['avg_quality'] ?? null,
                'sleep_quality_trend' => $sleepQuality['trend_label'] ?? null,
                'best_nap_time' => $pattern['best_nap_time'] ?? null,
                'usual_bedtime' => $pattern['usual_bedtime'] ?? null,
            ];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Generate a human-readable AI narrative summary
     */
    protected function generateAiNarrative(Baby $baby, Carbon $start, Carbon $end): string
    {
        $sleep = $this->sleepSummary($baby, $start, $end, (clone $start)->subWeek(), (clone $start)->subDay());
        $feed = $this->feedingSummary($baby, $start, $end, (clone $start)->subWeek(), (clone $start)->subDay());
        $diaper = $this->diaperSummary($baby, $start, $end, (clone $start)->subWeek(), (clone $start)->subDay());
        $teething = $this->teethingSummary($baby, $start, $end);
        $health = $this->healthSummary($baby, $start, $end);

        $parts = [];

        // Sleep narrative
        if ($sleep['days_with_data'] > 0) {
            $sleepText = "Bu hafta toplam {$sleep['total_hours']} saat uyku kaydedildi (gunluk ortalama {$sleep['avg_per_day']} saat).";
            if ($sleep['change_percent'] > 10) {
                $sleepText .= " Gecen haftaya gore uyku suresi %{$sleep['change_percent']} artti, bu cok olumlu!";
            } elseif ($sleep['change_percent'] < -10) {
                $sleepText .= " Gecen haftaya gore uyku suresi %" . abs($sleep['change_percent']) . " azaldi, dikkat edilmeli.";
            }
            $parts[] = $sleepText;
        }

        // Feeding narrative
        if ($feed['total'] > 0) {
            $feedText = "Toplam {$feed['total']} beslenme kaydedildi";
            $details = [];
            if ($feed['breast_count'] > 0) $details[] = "{$feed['breast_count']} emzirme";
            if ($feed['bottle_count'] > 0) $details[] = "{$feed['bottle_count']} biberon";
            if ($feed['solid_count'] > 0) $details[] = "{$feed['solid_count']} ek gida";
            if (!empty($details)) $feedText .= " (" . implode(', ', $details) . ")";
            $feedText .= ".";
            if ($feed['change_percent'] < -20) {
                $feedText .= " Beslenme sikligi gecen haftaya gore azalmis, bebek yeterli beslendiginden emin olunmali.";
            }
            $parts[] = $feedText;
        }

        // Diaper narrative
        if ($diaper['total'] > 0) {
            $diaperText = "Gunluk ortalama {$diaper['avg_per_day']} bez degisimi yapildi";
            if ($diaper['avg_per_day'] < 4) {
                $diaperText .= " - bu beklenenin altinda, hidrasyon kontrol edilmeli.";
            } else {
                $diaperText .= ".";
            }
            $parts[] = $diaperText;
        }

        // Teething narrative
        if ($teething['new_this_week'] > 0) {
            $teethNames = implode(', ', $teething['new_names']);
            $parts[] = "Bu hafta {$teething['new_this_week']} yeni dis cikti ({$teethNames}). Toplam {$teething['total_emerged']}/20 dis mevcut.";
        }

        // Health narrative
        if ($health['illnesses'] > 0) {
            $parts[] = "Bu hafta {$health['illnesses']} hastalik kaydi var.";
        }
        if ($health['max_temperature'] && (float)$health['max_temperature'] >= 38) {
            $parts[] = "En yuksek ates: {$health['max_temperature']}°C.";
        }
        if ($health['vaccinations'] > 0) {
            $parts[] = "{$health['vaccinations']} asi yapildi.";
        }

        if (empty($parts)) {
            return "Bu hafta icin henuz yeterli veri yok. Kayit ekledikce haftalik ozet otomatik olusacak.";
        }

        return implode(" ", $parts);
    }
}
