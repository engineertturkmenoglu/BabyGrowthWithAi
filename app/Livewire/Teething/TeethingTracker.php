<?php

namespace App\Livewire\Teething;

use App\Models\Baby;
use App\Models\TeethingRecord;
use Livewire\Component;
use Carbon\Carbon;

class TeethingTracker extends Component
{
    public ?int $babyId = null;

    public function mount()
    {
        $this->babyId = session('selected_baby_id') ?? auth()->user()->babies()->first()?->id;
    }

    public function toggleTooth(string $position, string $toothName)
    {
        if (!$this->babyId) return;

        $existing = TeethingRecord::where('baby_id', $this->babyId)
            ->where('position', $position)->first();

        if ($existing) {
            $existing->delete();
        } else {
            TeethingRecord::create([
                'baby_id' => $this->babyId,
                'position' => $position,
                'tooth_name' => $toothName,
                'noticed_at' => now()->toDateString(),
            ]);
        }
    }

    public function render()
    {
        $baby = $this->babyId ? Baby::find($this->babyId) : null;
        $schedule = collect(config('teething_schedule', []));

        $emerged = [];
        if ($baby) {
            $emerged = TeethingRecord::where('baby_id', $baby->id)
                ->pluck('noticed_at', 'position')
                ->toArray();
        }

        // Enrich schedule with status
        $teeth = $schedule->map(function ($tooth) use ($baby, $emerged) {
            $tooth['emerged'] = isset($emerged[$tooth['position']]);
            $tooth['emerged_date'] = $emerged[$tooth['position']] ?? null;

            if ($baby) {
                $ageMonths = $baby->age_in_months;
                $tooth['is_expected'] = !$tooth['emerged']
                    && $ageMonths >= $tooth['range_start']
                    && $ageMonths <= $tooth['range_end'];
                $tooth['is_upcoming'] = !$tooth['emerged']
                    && $ageMonths < $tooth['range_start']
                    && ($tooth['range_start'] - $ageMonths) <= 2;
                $tooth['is_late'] = !$tooth['emerged']
                    && $ageMonths > $tooth['range_end'];
            } else {
                $tooth['is_expected'] = false;
                $tooth['is_upcoming'] = false;
                $tooth['is_late'] = false;
            }

            return $tooth;
        });

        $emergedCount = $teeth->where('emerged', true)->count();
        $totalTeeth = $teeth->count();
        $expectedNow = $teeth->where('is_expected', true)->count();

        return view('livewire.teething.teething-tracker', [
            'baby' => $baby,
            'teeth' => $teeth,
            'emergedCount' => $emergedCount,
            'totalTeeth' => $totalTeeth,
            'expectedNow' => $expectedNow,
            'upperTeeth' => $teeth->where('group', 'upper')->sortBy('order'),
            'lowerTeeth' => $teeth->where('group', 'lower')->sortBy('order'),
        ]);
    }
}
