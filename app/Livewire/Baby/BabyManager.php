<?php

namespace App\Livewire\Baby;

use App\Models\Baby;
use Livewire\Component;

class BabyManager extends Component
{
    public bool $showForm = false;
    public bool $editing = false;
    public ?int $editingBabyId = null;

    public string $name = '';
    public string $birth_date = '';
    public ?string $gender = null;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date|before_or_equal:today',
            'gender' => 'nullable|in:male,female',
        ];
    }

    public function openForm(): void
    {
        $this->reset(['name', 'birth_date', 'gender', 'editingBabyId', 'editing']);
        $this->showForm = true;
    }

    public function editBaby(int $babyId): void
    {
        $baby = auth()->user()->babies()->findOrFail($babyId);
        $this->editingBabyId = $baby->id;
        $this->name = $baby->name;
        $this->birth_date = $baby->birth_date->format('Y-m-d');
        $this->gender = $baby->gender;
        $this->editing = true;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editing && $this->editingBabyId) {
            $baby = auth()->user()->babies()->findOrFail($this->editingBabyId);
            $baby->update([
                'name' => $this->name,
                'birth_date' => $this->birth_date,
                'gender' => $this->gender,
            ]);

            session()->flash('success', __('messages.baby_updated'));
        } else {
            $baby = auth()->user()->babies()->create([
                'name' => $this->name,
                'birth_date' => $this->birth_date,
                'gender' => $this->gender,
            ]);

            session(['selected_baby_id' => $baby->id]);
            session()->flash('success', __('messages.baby_created'));
        }

        $this->showForm = false;
        $this->reset(['name', 'birth_date', 'gender', 'editingBabyId', 'editing']);
    }

    public function deleteBaby(int $babyId): void
    {
        $baby = auth()->user()->babies()->findOrFail($babyId);
        $baby->delete();

        if (session('selected_baby_id') == $babyId) {
            $nextBaby = auth()->user()->babies()->first();
            session(['selected_baby_id' => $nextBaby?->id]);
        }

        session()->flash('success', __('messages.baby_deleted'));
    }

    public function render()
    {
        return view('livewire.baby.baby-manager', [
            'babies' => auth()->user()->babies()->orderBy('name')->get(),
        ]);
    }
}
