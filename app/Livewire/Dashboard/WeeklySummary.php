<?php

namespace App\Livewire\Dashboard;

use App\Models\Baby;
use App\Services\SleepScheduleService;
use Livewire\Component;

class WeeklySummary extends Component
{
    public ?int $babyId = null;

    protected $listeners = ['baby-selected' => 'onBabySelected', 'sleep-updated' => '$refresh'];

    public function mount(): void
    {
        $this->babyId = session('selected_baby_id')
            ?? auth()->user()->babies()->first()?->id;
    }

    public function onBabySelected(int $babyId): void
    {
        $this->babyId = $babyId;
    }

    public function render()
    {
        $weekData = [];
        $baby = null;

        if ($this->babyId) {
            $baby = auth()->user()->babies()->find($this->babyId);
            if ($baby) {
                for ($i = 6; $i >= 0; $i--) {
                    $date = now()->subDays($i);
                    $dayRecords = $baby->sleepRecords()
                        ->whereDate('started_at', $date)
                        ->completed()
                        ->get();

                    $totalMin = $dayRecords->sum('duration_minutes');
                    $napMin = $dayRecords->where('type', 'nap')->sum('duration_minutes');
                    $nightMin = $dayRecords->where('type', 'night')->sum('duration_minutes');

                    $weekData[] = [
                        'date' => $date,
                        'day_name' => $date->isToday() ? __('messages.today') : $date->locale(app()->getLocale())->shortDayName,
                        'total_minutes' => $totalMin,
                        'nap_minutes' => $napMin,
                        'night_minutes' => $nightMin,
                        'nap_count' => $dayRecords->where('type', 'nap')->count(),
                    ];
                }
            }
        }

        return view('livewire.dashboard.weekly-summary', [
            'baby' => $baby,
            'weekData' => $weekData,
        ]);
    }
}
