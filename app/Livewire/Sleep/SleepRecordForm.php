<?php

namespace App\Livewire\Sleep;

use App\Models\Baby;
use App\Models\SleepRecord;
use App\Support\AppDate;
use Livewire\Component;

class SleepRecordForm extends Component
{
    public ?int $babyId = null;
    public ?int $recordId = null;
    public bool $showForm = false;

    public string $started_at = '';
    public ?string $ended_at = null;
    public string $type = 'nap';
    public ?int $quality = null;
    public string $notes = '';

    protected $listeners = ['baby-selected' => 'onBabySelected'];

    protected function rules(): array
    {
        return [
            'started_at' => 'required|date',
            'ended_at' => 'nullable|date|after:started_at',
            'type' => 'required|in:nap,night',
            'quality' => 'nullable|integer|between:1,5',
            'notes' => 'nullable|string|max:500',
        ];
    }

    protected function messages(): array
    {
        return [
            'ended_at.after' => __('messages.sleep_end_after_start'),
        ];
    }

    public function mount(): void
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;

        if ($this->babyId !== null && ! session()->has('selected_baby_id')) {
            session(['selected_baby_id' => $this->babyId]);
        }
    }

    public function onBabySelected(int $babyId): void
    {
        $this->babyId = $babyId;
    }

    public function openForm(): void
    {
        $this->reset(['recordId', 'started_at', 'ended_at', 'type', 'quality', 'notes']);
        $this->started_at = now()->format('Y-m-d\TH:i');
        $this->showForm = true;
    }

    public function quickSleep(): void
    {
        if (!$this->babyId) return;

        $baby = auth()->user()->babies()->findOrFail($this->babyId);

        // Check if already sleeping
        $currentSleep = $baby->sleepRecords()->whereNull('ended_at')->first();
        if ($currentSleep) {
            // End the current sleep
            $currentSleep->update(['ended_at' => now()]);
            session()->flash('success', __('messages.woke_up') . ' - ' . $currentSleep->duration_formatted);
        } else {
            // Start new sleep
            $baby->sleepRecords()->create([
                'started_at' => now(),
                'type' => (now()->hour >= 19 || now()->hour < 7) ? 'night' : 'nap',
            ]);
            session()->flash('success', __('messages.fell_asleep'));
        }
    }

    public function editRecord(int $recordId): void
    {
        $record = SleepRecord::whereHas('baby', fn($q) => $q->where('user_id', auth()->id()))
            ->findOrFail($recordId);

        $this->recordId = $record->id;
        $this->babyId = $record->baby_id;
        $this->started_at = $record->started_at->format('Y-m-d\TH:i');
        $this->ended_at = $record->ended_at?->format('Y-m-d\TH:i');
        $this->type = $record->type;
        $this->quality = $record->quality;
        $this->notes = $record->notes ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        if (!$this->babyId) return;

        $baby = auth()->user()->babies()->findOrFail($this->babyId);

        $data = [
            'started_at' => AppDate::fromDateTimeLocal($this->started_at),
            'ended_at' => $this->ended_at ? AppDate::fromDateTimeLocal($this->ended_at) : null,
            'type' => $this->type,
            'quality' => $this->quality,
            'notes' => $this->notes ?: null,
        ];

        if ($this->recordId) {
            $record = $baby->sleepRecords()->findOrFail($this->recordId);
            $record->update($data);
            session()->flash('success', __('messages.sleep_updated'));
        } else {
            $baby->sleepRecords()->create($data);
            session()->flash('success', __('messages.sleep_created'));
        }

        $this->showForm = false;
        $this->dispatch('sleep-updated');
    }

    public function deleteRecord(int $recordId): void
    {
        $record = SleepRecord::whereHas('baby', fn($q) => $q->where('user_id', auth()->id()))
            ->findOrFail($recordId);
        $record->delete();

        session()->flash('success', __('messages.sleep_deleted'));
        $this->dispatch('sleep-updated');
    }

    public function render()
    {
        $records = collect();

        if ($this->babyId) {
            $baby = auth()->user()->babies()->find($this->babyId);
            if ($baby) {
                $records = $baby->sleepRecords()
                    ->orderByDesc('started_at')
                    ->limit(20)
                    ->get();
            }
        }

        return view('livewire.sleep.sleep-record-form', [
            'records' => $records,
        ]);
    }
}
