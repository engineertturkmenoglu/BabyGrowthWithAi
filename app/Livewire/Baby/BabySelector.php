<?php

namespace App\Livewire\Baby;

use App\Models\Baby;
use Illuminate\Support\Collection;
use Livewire\Component;

class BabySelector extends Component
{
    public ?int $selectedBabyId = null;

    public function mount(): void
    {
        $this->selectedBabyId = session('selected_baby_id')
            ?? auth()->user()->babies()->first()?->id;

        if ($this->selectedBabyId !== null && ! session()->has('selected_baby_id')) {
            session(['selected_baby_id' => $this->selectedBabyId]);
        }
    }

    public function selectBaby(int $babyId): void
    {
        $baby = auth()->user()->babies()->findOrFail($babyId);
        $this->selectedBabyId = $baby->id;
        session(['selected_baby_id' => $baby->id]);
        $this->dispatch('baby-selected', babyId: $baby->id);

        // Sayfayı yenile - dashboard gibi statik blade sayfalarının güncellenmesi için
        $this->js('setTimeout(() => window.location.reload(), 100)');
    }

    public function getBabiesProperty(): Collection
    {
        return auth()->user()->babies()->orderBy('name')->get();
    }

    public function render()
    {
        return view('livewire.baby.baby-selector');
    }
}
