<?php

namespace App\Livewire\Dashboard;

use App\Models\Baby;
use App\Services\SleepScheduleService;
use Livewire\Component;

class SweetSpotWidget extends Component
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
        $sweetSpot = null;
        $timeAwake = null;
        $baby = null;

        if ($this->babyId) {
            $baby = auth()->user()->babies()->find($this->babyId);
            if ($baby) {
                $service = app(SleepScheduleService::class);
                $sweetSpot = $service->getSweetSpot($baby);
                $timeAwake = $service->getTimeAwake($baby);
            }
        }

        return view('livewire.dashboard.sweet-spot-widget', [
            'baby' => $baby,
            'sweetSpot' => $sweetSpot,
            'timeAwake' => $timeAwake,
        ]);
    }
}
