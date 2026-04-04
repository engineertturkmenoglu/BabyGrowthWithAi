<?php

namespace App\Livewire\Growth;

use App\Models\Baby;
use App\Models\GrowthRecord;
use App\Services\GrowthChartService;
use App\Services\GrowthPredictionService;
use App\Support\AppDate;
use Livewire\Component;
use Carbon\Carbon;

class GrowthTracker extends Component
{
    public ?int $babyId = null;
    public ?string $measuredAt = null;
    public ?float $weightKg = null;
    public ?float $heightCm = null;
    public ?float $headCircumferenceCm = null;
    public ?string $notes = null;
    public bool $showForm = false;
    public string $activeChart = 'weight'; // weight, height, head_circumference

    public function mount()
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;
        $this->measuredAt = now()->format('Y-m-d');
    }

    public function setChart(string $chart)
    {
        $this->activeChart = $chart;
        $this->dispatch('chart-changed', metric: $chart);
    }

    public function saveRecord()
    {
        if (!$this->babyId) return;

        if (!$this->weightKg && !$this->heightCm && !$this->headCircumferenceCm) {
            session()->flash('error', 'En az bir olcum degeri girin.');
            return;
        }

        GrowthRecord::create([
            'baby_id' => $this->babyId,
            'measured_at' => AppDate::fromDateInput($this->measuredAt),
            'weight_kg' => $this->weightKg,
            'height_cm' => $this->heightCm,
            'head_circumference_cm' => $this->headCircumferenceCm,
            'notes' => $this->notes,
        ]);

        $this->resetForm();
        $this->showForm = false;
        session()->flash('success', 'Olcum kaydi eklendi.');
        $this->dispatch('record-saved');
    }

    public function deleteRecord(int $id)
    {
        GrowthRecord::where('baby_id', $this->babyId)->where('id', $id)->delete();
        $this->dispatch('record-saved');
    }

    private function resetForm()
    {
        $this->measuredAt = now()->format('Y-m-d');
        $this->weightKg = null;
        $this->heightCm = null;
        $this->headCircumferenceCm = null;
        $this->notes = null;
    }

    public function render()
    {
        $baby = $this->babyId ? Baby::find($this->babyId) : null;
        $chartService = app(GrowthChartService::class);

        $records = GrowthRecord::where('baby_id', $this->babyId)
            ->latest('measured_at')
            ->get();

        $summary = $baby ? $chartService->getLatestSummary($baby) : null;

        // Chart data
        $chartData = null;
        if ($baby) {
            $percentileData = $chartService->getPercentileData($baby, $this->activeChart);
            $babyData = $chartService->getBabyData($baby, $this->activeChart);

            $chartData = [
                'percentiles' => $percentileData,
                'babyData' => $babyData,
                'metric' => $this->activeChart,
            ];
        }

        // Growth predictions
        $predictions = null;
        if ($baby) {
            $predictionService = app(GrowthPredictionService::class);
            $predictions = $predictionService->predict($baby);
        }

        return view('livewire.growth.growth-tracker', [
            'baby' => $baby,
            'records' => $records,
            'summary' => $summary,
            'chartData' => $chartData,
            'predictions' => $predictions,
        ]);
    }
}
