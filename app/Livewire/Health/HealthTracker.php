<?php

namespace App\Livewire\Health;

use App\Models\Baby;
use App\Models\HealthRecord;
use App\Support\AppDate;
use Livewire\Component;
use Carbon\Carbon;

class HealthTracker extends Component
{
    public ?int $babyId = null;
    public string $activeTab = 'vaccinations'; // vaccinations, doctor, medication, temperature, illness
    public bool $showForm = false;

    // Form fields
    public string $type = 'vaccination';
    public string $title = '';
    public ?string $description = null;
    public ?string $recordedAt = null;
    public ?float $value = null;
    public ?string $unit = null;
    public ?string $nextDate = null;
    public ?string $notes = null;

    public function mount()
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;
        $this->recordedAt = now()->format('Y-m-d\TH:i');
    }

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
        $this->type = match($tab) {
            'vaccinations' => 'vaccination',
            'doctor' => 'doctor_visit',
            'medication' => 'medication',
            'temperature' => 'temperature',
            'illness' => 'illness',
            default => 'vaccination',
        };
    }

    public function markVaccination(string $vaccineName, int $ageMonths)
    {
        if (!$this->babyId) return;

        $baby = Baby::find($this->babyId);
        if (!$baby) return;

        // Check if already recorded
        $exists = HealthRecord::where('baby_id', $this->babyId)
            ->where('type', 'vaccination')
            ->where('title', $vaccineName)
            ->exists();

        if ($exists) {
            // Remove the vaccination mark
            HealthRecord::where('baby_id', $this->babyId)
                ->where('type', 'vaccination')
                ->where('title', $vaccineName)
                ->delete();
        } else {
            // Add vaccination record
            $vaccineDate = $baby->birth_date->addMonths($ageMonths);
            HealthRecord::create([
                'baby_id' => $this->babyId,
                'type' => 'vaccination',
                'title' => $vaccineName,
                'recorded_at' => min($vaccineDate, now()),
                'notes' => "Planlanan ay: {$ageMonths}",
            ]);
        }
    }

    public function saveRecord()
    {
        if (!$this->babyId || !$this->title) return;

        $data = [
            'baby_id' => $this->babyId,
            'type' => $this->type,
            'title' => $this->title,
            'description' => $this->description,
            'recorded_at' => AppDate::fromDateTimeLocal($this->recordedAt),
            'notes' => $this->notes,
        ];

        if ($this->value !== null) {
            $data['value'] = $this->value;
            $data['unit'] = $this->unit;
        }

        if ($this->nextDate) {
            $data['next_date'] = AppDate::fromDateInput($this->nextDate);
        }

        HealthRecord::create($data);

        $this->resetForm();
        $this->showForm = false;
        session()->flash('success', 'Saglik kaydi eklendi.');
    }

    public function deleteRecord(int $id)
    {
        HealthRecord::where('baby_id', $this->babyId)->where('id', $id)->delete();
    }

    public function openForm(string $type)
    {
        $this->type = $type;
        $this->showForm = true;
        if ($type === 'temperature') {
            $this->unit = '°C';
        }
    }

    private function resetForm()
    {
        $this->title = '';
        $this->description = null;
        $this->recordedAt = now()->format('Y-m-d\TH:i');
        $this->value = null;
        $this->unit = null;
        $this->nextDate = null;
        $this->notes = null;
    }

    public function render()
    {
        $baby = $this->babyId ? Baby::find($this->babyId) : null;

        // Vaccination schedule with done status
        $vaccinations = collect(config('vaccination_schedule', []))->map(function ($vaccine) {
            $done = HealthRecord::where('baby_id', $this->babyId)
                ->where('type', 'vaccination')
                ->where('title', $vaccine['name'])
                ->exists();
            $vaccine['done'] = $done;

            // Calculate due date
            if ($this->babyId) {
                $baby = Baby::find($this->babyId);
                if ($baby) {
                    $dueDate = $baby->birth_date->addMonths($vaccine['age_months']);
                    $vaccine['due_date'] = $dueDate;
                    $vaccine['is_overdue'] = !$done && $dueDate->isPast();
                    $vaccine['is_upcoming'] = !$done && !$dueDate->isPast() && (int) $dueDate->diffInDays(now()) <= 30;
                }
            }

            return $vaccine;
        });

        // Group records by type
        $doctorVisits = HealthRecord::where('baby_id', $this->babyId)
            ->doctorVisits()->latest('recorded_at')->limit(15)->get();

        $medications = HealthRecord::where('baby_id', $this->babyId)
            ->medications()->latest('recorded_at')->limit(15)->get();

        $temperatures = HealthRecord::where('baby_id', $this->babyId)
            ->temperatures()->latest('recorded_at')->limit(15)->get();

        $illnesses = HealthRecord::where('baby_id', $this->babyId)
            ->illnesses()->latest('recorded_at')->limit(15)->get();

        // Upcoming events
        $upcoming = HealthRecord::where('baby_id', $this->babyId)
            ->whereNotNull('next_date')
            ->where('next_date', '>=', today())
            ->orderBy('next_date')
            ->limit(5)
            ->get();

        return view('livewire.health.health-tracker', [
            'baby' => $baby,
            'vaccinations' => $vaccinations,
            'doctorVisits' => $doctorVisits,
            'medications' => $medications,
            'temperatures' => $temperatures,
            'illnesses' => $illnesses,
            'upcoming' => $upcoming,
        ]);
    }
}
