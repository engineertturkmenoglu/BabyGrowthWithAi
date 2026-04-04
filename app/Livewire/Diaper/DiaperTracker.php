<?php

namespace App\Livewire\Diaper;

use App\Models\Baby;
use App\Models\DiaperRecord;
use App\Support\AppDate;
use Livewire\Component;

class DiaperTracker extends Component
{
    public ?int $babyId = null;
    public string $type = 'wet';
    public ?string $color = null;
    public ?string $notes = null;
    public ?string $changedAt = null;
    public bool $showForm = false;

    public function mount()
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;
        $this->changedAt = now()->format('Y-m-d\TH:i');
    }

    public function quickRecord(string $type)
    {
        if (!$this->babyId) return;

        DiaperRecord::create([
            'baby_id' => $this->babyId,
            'changed_at' => now(),
            'type' => $type,
        ]);
    }

    public function saveRecord()
    {
        if (!$this->babyId) return;

        DiaperRecord::create([
            'baby_id' => $this->babyId,
            'changed_at' => AppDate::fromDateTimeLocal($this->changedAt),
            'type' => $this->type,
            'color' => $this->color,
            'notes' => $this->notes,
        ]);

        $this->resetForm();
        $this->showForm = false;
        session()->flash('success', 'Bez kaydi eklendi.');
    }

    public function deleteRecord(int $id)
    {
        DiaperRecord::where('baby_id', $this->babyId)->where('id', $id)->delete();
    }

    private function resetForm()
    {
        $this->type = 'wet';
        $this->color = null;
        $this->notes = null;
        $this->changedAt = now()->format('Y-m-d\TH:i');
    }

    public function render()
    {
        $baby = $this->babyId ? Baby::find($this->babyId) : null;

        $records = DiaperRecord::where('baby_id', $this->babyId)
            ->latest('changed_at')
            ->limit(20)
            ->get();

        // Today stats
        $todayQuery = DiaperRecord::where('baby_id', $this->babyId)->today();
        $todayTotal = (clone $todayQuery)->count();
        $todayWet = (clone $todayQuery)->wet()->count();
        $todayDirty = (clone $todayQuery)->dirty()->count();

        // Last 7 days average
        $last7Days = DiaperRecord::where('baby_id', $this->babyId)
            ->where('changed_at', '>=', now()->subDays(7))
            ->count();
        $dailyAvg = $last7Days > 0 ? round($last7Days / 7, 1) : 0;

        $lastDiaper = DiaperRecord::where('baby_id', $this->babyId)
            ->latest('changed_at')
            ->first();

        return view('livewire.diaper.diaper-tracker', [
            'baby' => $baby,
            'records' => $records,
            'todayTotal' => $todayTotal,
            'todayWet' => $todayWet,
            'todayDirty' => $todayDirty,
            'dailyAvg' => $dailyAvg,
            'lastDiaper' => $lastDiaper,
        ]);
    }
}
