<?php

namespace Database\Seeders;

use App\Models\Baby;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'is_admin' => true,
                'locale' => 'tr',
                'timezone' => 'Europe/Istanbul',
                'email_verified_at' => now(),
            ]
        );

        // Create a demo baby
        Baby::updateOrCreate(
            ['user_id' => $user->id, 'name' => 'Elif'],
            [
                'birth_date' => now()->subMonths(5),
                'gender' => 'female',
            ]
        );
    }
}
