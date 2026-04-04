<?php

namespace Database\Seeders;

use App\Models\WhiteNoiseTrack;
use Illuminate\Database\Seeder;

class WhiteNoiseSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = [
            [
                'name' => 'Rain',
                'slug' => 'rain',
                'file_path' => 'audio/rain.mp3',
                'icon' => 'cloud-rain',
                'is_premium' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Fan',
                'slug' => 'fan',
                'file_path' => 'audio/fan.mp3',
                'icon' => 'wind',
                'is_premium' => false,
                'sort_order' => 2,
            ],
            [
                'name' => 'Ocean Waves',
                'slug' => 'ocean-waves',
                'file_path' => 'audio/ocean-waves.mp3',
                'icon' => 'waves',
                'is_premium' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Heartbeat',
                'slug' => 'heartbeat',
                'file_path' => 'audio/heartbeat.mp3',
                'icon' => 'heart-pulse',
                'is_premium' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Lullaby',
                'slug' => 'lullaby',
                'file_path' => 'audio/lullaby.mp3',
                'icon' => 'music',
                'is_premium' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Forest',
                'slug' => 'forest',
                'file_path' => 'audio/forest.mp3',
                'icon' => 'trees',
                'is_premium' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Washing Machine',
                'slug' => 'washing-machine',
                'file_path' => 'audio/washing-machine.mp3',
                'icon' => 'refresh-cw',
                'is_premium' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($tracks as $track) {
            WhiteNoiseTrack::updateOrCreate(
                ['slug' => $track['slug']],
                $track
            );
        }
    }
}
