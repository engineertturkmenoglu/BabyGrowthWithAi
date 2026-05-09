<?php

use App\Services\PersistSmartNotificationsService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    app(PersistSmartNotificationsService::class)->syncAllUsers();
})->hourly();

Schedule::command('notifications:birthdays')->dailyAt('08:00');

Schedule::call(function () {
    $old = \Illuminate\Support\Facades\DB::table('notifications')
        ->where('created_at', '<', now()->subMonth())
        ->get();

    if ($old->isEmpty()) {
        return;
    }

    \Illuminate\Support\Facades\DB::table('notifications_archive')->insert(
        $old->map(fn($n) => [
            'id'              => $n->id,
            'type'            => $n->type,
            'notifiable_type' => $n->notifiable_type,
            'notifiable_id'   => $n->notifiable_id,
            'data'            => $n->data,
            'read_at'         => $n->read_at,
            'archived_at'     => now(),
            'created_at'      => $n->created_at,
            'updated_at'      => $n->updated_at,
        ])->toArray()
    );

    \Illuminate\Support\Facades\DB::table('notifications')
        ->whereIn('id', $old->pluck('id'))
        ->delete();
})->daily();
