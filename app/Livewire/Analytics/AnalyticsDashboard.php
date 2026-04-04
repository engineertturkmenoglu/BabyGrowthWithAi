<?php

namespace App\Livewire\Analytics;

use App\Models\Baby;
use App\Services\AnalyticsService;
use App\Services\AiInsightService;
use App\Services\GrowthChartService;
use Livewire\Component;

class AnalyticsDashboard extends Component
{
    public ?int $babyId = null;
    public int $days = 14;
    public string $activeChart = 'sleep'; // sleep, feeding, diaper, temperature

    public function mount()
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;
    }

    public function setChart(string $chart)
    {
        $this->activeChart = $chart;
    }

    public function setDays(int $days)
    {
        $this->days = $days;
    }

    public function render()
    {
        $baby = $this->babyId ? Baby::find($this->babyId) : null;
        $analytics = app(AnalyticsService::class);
        $growthService = app(GrowthChartService::class);
        $insightService = app(AiInsightService::class);

        $chartData = null;
        $weeklySummary = null;
        $growthSummary = null;
        $aiAnalytics = null;

        if ($baby) {
            $chartData = match($this->activeChart) {
                'sleep' => $analytics->getSleepTrend($baby, $this->days),
                'feeding' => $analytics->getFeedingTrend($baby, $this->days),
                'diaper' => $analytics->getDiaperTrend($baby, $this->days),
                'temperature' => $analytics->getTemperatureTrend($baby, 30),
                default => null,
            };

            $weeklySummary = $analytics->getWeeklySummary($baby);
            $growthSummary = $growthService->getLatestSummary($baby);
            $aiAnalytics = $insightService->getBabyAnalytics($baby, $this->days);
        }

        return view('livewire.analytics.analytics-dashboard', [
            'baby' => $baby,
            'chartData' => $chartData,
            'weeklySummary' => $weeklySummary,
            'growthSummary' => $growthSummary,
            'aiAnalytics' => $aiAnalytics,
        ]);
    }
}
