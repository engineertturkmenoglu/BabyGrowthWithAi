<?php

namespace App\Livewire\Feeding;

use App\Models\Baby;
use App\Models\FeedingRecord;
use App\Support\AppDate;
use Livewire\Component;
use Carbon\Carbon;

class FeedingTracker extends Component
{
    // Form fields
    public ?int $babyId = null;
    public string $type = 'breast_left';
    public ?string $startedAt = null;
    public ?string $endedAt = null;
    public ?int $amountMl = null;
    public ?string $foodName = null;
    public ?string $notes = null;

    // Timer state
    public bool $isTimerRunning = false;
    public ?int $activeRecordId = null;
    public ?string $timerStartedAt = null;

    // UI state
    public bool $showForm = false;
    public string $activeTab = 'all'; // all, breast, bottle, solid

    public function mount()
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;
        $this->startedAt = now()->format('Y-m-d\TH:i');

        // Check for active feeding
        if ($this->babyId) {
            $activeFeeding = FeedingRecord::where('baby_id', $this->babyId)
                ->whereNull('ended_at')
                ->latest('started_at')
                ->first();

            if ($activeFeeding) {
                $this->isTimerRunning = true;
                $this->activeRecordId = $activeFeeding->id;
                $this->timerStartedAt = $activeFeeding->started_at->toISOString();
                $this->type = $activeFeeding->type;
            }
        }
    }

    public function startFeeding(string $feedType)
    {
        if (!$this->babyId) return;

        // Stop any active feeding first
        if ($this->isTimerRunning) {
            $this->stopFeeding();
        }

        $record = FeedingRecord::create([
            'baby_id' => $this->babyId,
            'type' => $feedType,
            'started_at' => now(),
        ]);

        $this->isTimerRunning = true;
        $this->activeRecordId = $record->id;
        $this->timerStartedAt = $record->started_at->toISOString();
        $this->type = $feedType;
    }

    public function stopFeeding()
    {
        if (!$this->activeRecordId) return;

        $record = FeedingRecord::find($this->activeRecordId);
        if ($record) {
            $record->ended_at = now();
            $record->save();
        }

        $this->isTimerRunning = false;
        $this->activeRecordId = null;
        $this->timerStartedAt = null;
    }

    public function saveManualRecord()
    {
        if (!$this->babyId) return;

        $data = [
            'baby_id' => $this->babyId,
            'type' => $this->type,
            'started_at' => AppDate::fromDateTimeLocal($this->startedAt),
        ];

        if ($this->endedAt) {
            $data['ended_at'] = AppDate::fromDateTimeLocal($this->endedAt);
        }

        if ($this->type === 'bottle') {
            $data['amount_ml'] = $this->amountMl;
        }

        if ($this->type === 'solid') {
            $data['food_name'] = $this->foodName;
            $data['amount_ml'] = $this->amountMl;
        }

        $data['notes'] = $this->notes;

        FeedingRecord::create($data);

        $this->resetForm();
        $this->showForm = false;
        session()->flash('success', 'Beslenme kaydi eklendi.');
    }

    public function deleteRecord(int $id)
    {
        FeedingRecord::where('baby_id', $this->babyId)->where('id', $id)->delete();
    }

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
    }

    private function resetForm()
    {
        $this->type = 'breast_left';
        $this->startedAt = now()->format('Y-m-d\TH:i');
        $this->endedAt = null;
        $this->amountMl = null;
        $this->foodName = null;
        $this->notes = null;
    }

    public function render()
    {
        $baby = $this->babyId ? Baby::find($this->babyId) : null;

        $query = FeedingRecord::where('baby_id', $this->babyId)->latest('started_at');

        if ($this->activeTab === 'breast') {
            $query->breast();
        } elseif ($this->activeTab === 'bottle') {
            $query->bottle();
        } elseif ($this->activeTab === 'solid') {
            $query->solid();
        }

        $records = $query->limit(20)->get();

        // Today stats
        $todayRecords = FeedingRecord::where('baby_id', $this->babyId)->today();
        $todayBreast = (clone $todayRecords)->breast()->count();
        $todayBottle = (clone $todayRecords)->bottle()->count();
        $todayBottleMl = (clone $todayRecords)->bottle()->sum('amount_ml');
        $todaySolid = (clone $todayRecords)->solid()->count();
        $todayTotal = (clone $todayRecords)->count();
        $todayTotalMinutes = (clone $todayRecords)->completed()->sum('duration_minutes');

        $lastFeeding = FeedingRecord::where('baby_id', $this->babyId)
            ->whereNotNull('ended_at')
            ->latest('ended_at')
            ->first();

        return view('livewire.feeding.feeding-tracker', [
            'baby' => $baby,
            'records' => $records,
            'todayBreast' => $todayBreast,
            'todayBottle' => $todayBottle,
            'todayBottleMl' => $todayBottleMl,
            'todaySolid' => $todaySolid,
            'todayTotal' => $todayTotal,
            'todayTotalMinutes' => $todayTotalMinutes,
            'lastFeeding' => $lastFeeding,
        ]);
    }
}
