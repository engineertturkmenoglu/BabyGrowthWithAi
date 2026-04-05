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
    public ?int $editingRecordId = null;

    /** @var string|null Kullaniciya kisa uyari (or. devam eden kayit) */
    public ?string $inlineNotice = null;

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
                if ($activeFeeding->type === 'solid') {
                    $activeFeeding->update(['ended_at' => now()]);
                } else {
                    $this->isTimerRunning = true;
                    $this->activeRecordId = $activeFeeding->id;
                    $this->timerStartedAt = $activeFeeding->started_at->toISOString();
                    $this->type = $activeFeeding->type;
                }
            }
        }
    }

    public function openSolidFoodForm(): void
    {
        $this->openManualFormForType('solid');
    }

    /**
     * Gecmise donuk veya detayli kayit: sure baslatmadan form acar.
     */
    public function openManualFormForType(string $feedType): void
    {
        if (! $this->babyId) {
            return;
        }

        if (! in_array($feedType, ['breast_left', 'breast_right', 'bottle', 'solid'], true)) {
            return;
        }

        if ($this->isTimerRunning) {
            $this->stopFeeding();
        }

        $this->type = $feedType;
        $this->foodName = null;
        $this->amountMl = null;
        $this->notes = null;
        $this->startedAt = now()->format('Y-m-d\TH:i');

        if ($feedType === 'solid') {
            $this->endedAt = now()->format('Y-m-d\TH:i');
        } else {
            $this->endedAt = null;
        }

        $this->activeTab = match ($feedType) {
            'breast_left', 'breast_right' => 'breast',
            'bottle' => 'bottle',
            'solid' => 'solid',
            default => $this->activeTab,
        };

        $this->editingRecordId = null;
        $this->inlineNotice = null;
        $this->showForm = true;
    }

    public function openManualRecord(): void
    {
        if (! $this->babyId) {
            return;
        }

        if ($this->isTimerRunning) {
            $this->stopFeeding();
        }

        $this->resetForm();
        $this->editingRecordId = null;
        $this->inlineNotice = null;
        $this->showForm = true;
    }

    public function toggleManualForm(): void
    {
        if ($this->showForm) {
            $this->cancelManualForm();

            return;
        }

        $this->openManualRecord();
    }

    public function cancelManualForm(): void
    {
        $this->showForm = false;
        $this->inlineNotice = null;
        $this->resetForm();
    }

    public function editRecord(int $id): void
    {
        if (! $this->babyId) {
            return;
        }

        $record = FeedingRecord::where('baby_id', $this->babyId)->findOrFail($id);

        if ($record->ended_at === null) {
            $this->inlineNotice = 'Devam eden beslenmeyi once ustteki "Durdur" ile bitirin; sonra kalemden duzenleyebilirsiniz.';

            return;
        }

        if ($this->isTimerRunning) {
            $this->stopFeeding();
        }

        $this->editingRecordId = $record->id;
        $this->type = $record->type;
        $this->startedAt = $record->started_at->format('Y-m-d\TH:i');
        $this->endedAt = $record->ended_at?->format('Y-m-d\TH:i');
        $this->amountMl = $record->amount_ml;
        $this->foodName = $record->food_name;
        $this->notes = $record->notes ?? '';
        $this->inlineNotice = null;
        $this->showForm = true;
    }

    public function startFeeding(string $feedType)
    {
        if (!$this->babyId) return;

        if ($feedType === 'solid') {
            $this->openSolidFoodForm();

            return;
        }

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

        if ($this->endedAt !== null && trim((string) $this->endedAt) === '') {
            $this->endedAt = null;
        }

        $rules = [
            'startedAt' => 'required|date',
            'type' => 'required|in:breast_left,breast_right,bottle,solid',
            'notes' => 'nullable|string|max:500',
        ];

        if ($this->type === 'bottle') {
            $rules['amountMl'] = 'nullable|integer|min:0';
            $rules['endedAt'] = 'nullable|date|after_or_equal:startedAt';
        } elseif ($this->type === 'solid') {
            $rules['foodName'] = 'required|string|min:1|max:200';
            $rules['amountMl'] = 'nullable|integer|min:0';
            $rules['endedAt'] = 'nullable|date|after_or_equal:startedAt';
        } else {
            $rules['endedAt'] = 'nullable|date|after_or_equal:startedAt';
        }

        $this->validate($rules, [
            'foodName.required' => 'Ek gida kaydinda ne verildigini yazmaniz gerekir.',
            'endedAt.after_or_equal' => 'Bitis zamani baslangictan once olamaz.',
        ]);

        $data = [
            'baby_id' => $this->babyId,
            'type' => $this->type,
            'started_at' => AppDate::fromDateTimeLocal($this->startedAt),
        ];

        if ($this->type === 'solid') {
            $data['food_name'] = trim($this->foodName);
            $data['amount_ml'] = $this->amountMl;
            $data['ended_at'] = $this->endedAt
                ? AppDate::fromDateTimeLocal($this->endedAt)
                : $data['started_at'];
        } else {
            if ($this->endedAt) {
                $data['ended_at'] = AppDate::fromDateTimeLocal($this->endedAt);
            }
            if ($this->type === 'bottle') {
                $data['amount_ml'] = $this->amountMl;
            }
        }

        $data['notes'] = $this->notes ?: null;

        if (! in_array($this->type, ['bottle', 'solid'], true)) {
            $data['amount_ml'] = null;
            $data['food_name'] = null;
        }
        if ($this->type === 'bottle') {
            $data['food_name'] = null;
        }

        if ($this->editingRecordId) {
            $record = FeedingRecord::where('baby_id', $this->babyId)->findOrFail($this->editingRecordId);
            $record->update($data);
            session()->flash('success', 'Beslenme kaydi guncellendi.');
        } else {
            FeedingRecord::create($data);
            session()->flash('success', 'Beslenme kaydi eklendi.');
        }

        $this->inlineNotice = null;
        $this->resetForm();
        $this->showForm = false;
    }

    public function deleteRecord(int $id)
    {
        FeedingRecord::where('baby_id', $this->babyId)->where('id', $id)->delete();
    }

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
    }

    private function resetForm(): void
    {
        $this->editingRecordId = null;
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
