<?php

namespace App\Livewire\Insights;

use App\Models\AiInsight;
use App\Models\Baby;
use App\Services\AiInsightService;
use Livewire\Component;
use Livewire\WithPagination;

class AiInsightsDashboard extends Component
{
    use WithPagination;

    public ?int $babyId = null;
    public string $filterCategory = 'all';
    public int $filterDays = 30;

    public function mount()
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;
    }

    public function setCategory(string $category)
    {
        $this->filterCategory = $category;
        $this->resetPage();
    }

    public function setDays(int $days)
    {
        $this->filterDays = $days;
        $this->resetPage();
    }

    public function render()
    {
        $baby = $this->babyId ? Baby::find($this->babyId) : null;
        $insightService = app(AiInsightService::class);

        $analytics = null;
        $insights = collect();

        if ($baby) {
            $analytics = $insightService->getBabyAnalytics($baby, $this->filterDays);

            $query = AiInsight::where('baby_id', $baby->id)
                ->where('created_at', '>=', now()->subDays($this->filterDays))
                ->latest();

            if ($this->filterCategory !== 'all') {
                $query->where('category', $this->filterCategory);
            }

            $insights = $query->paginate(15);
        }

        return view('livewire.insights.ai-insights-dashboard', [
            'baby' => $baby,
            'analytics' => $analytics,
            'insights' => $insights,
        ]);
    }
}
