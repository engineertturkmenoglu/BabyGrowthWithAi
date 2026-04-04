<?php

namespace App\Livewire\Dashboard;

use App\Models\Baby;
use App\Services\SleepScheduleService;
use Livewire\Component;

class WakeWindowWidget extends Component
{
    public ?int $babyId = null;

    protected $listeners = ['baby-selected' => 'onBabySelected'];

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
        $schedule = null;
        $baby = null;

        if ($this->babyId) {
            $baby = auth()->user()->babies()->find($this->babyId);
            if ($baby) {
                $service = app(SleepScheduleService::class);
                $schedule = $service->getDailySchedule($baby);
            }
        }

        return view('livewire.dashboard.wake-window-widget', [
            'baby' => $baby,
            'schedule' => $schedule,
        ]);
    }
}
