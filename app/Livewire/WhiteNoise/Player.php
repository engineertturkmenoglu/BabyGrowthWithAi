<?php

namespace App\Livewire\WhiteNoise;

use App\Models\WhiteNoiseTrack;
use Livewire\Component;

class Player extends Component
{
    public ?int $currentTrackId = null;
    public bool $isPlaying = false;
    public int $volume = 70;

    public function play(int $trackId): void
    {
        $track = WhiteNoiseTrack::findOrFail($trackId);

        // Check premium access
        if ($track->is_premium && !auth()->user()->isPremium()) {
            session()->flash('error', __('messages.premium_sound'));
            return;
        }

        $this->currentTrackId = $trackId;
        $this->isPlaying = true;
        $this->dispatch(
            'white-noise-play',
            trackId: $trackId,
            filePath: asset($track->file_path),
            slug: $track->slug,
        );
    }

    public function stop(): void
    {
        $this->isPlaying = false;
        $this->currentTrackId = null;
        $this->dispatch('white-noise-stop');
    }

    public function togglePlay(): void
    {
        if ($this->isPlaying) {
            $this->isPlaying = false;
            $this->dispatch('white-noise-pause');
        } else {
            $this->isPlaying = true;
            $this->dispatch('white-noise-resume');
        }
    }

    public function setVolume(int|string $volume): void
    {
        $this->volume = (int) $volume;
        $this->dispatch('white-noise-volume', volume: $this->volume / 100);
    }

    public function render()
    {
        $tracks = WhiteNoiseTrack::orderBy('sort_order')->get();
        $currentTrack = $this->currentTrackId ? WhiteNoiseTrack::find($this->currentTrackId) : null;

        return view('livewire.white-noise.player', [
            'tracks' => $tracks,
            'currentTrack' => $currentTrack,
        ]);
    }
}
