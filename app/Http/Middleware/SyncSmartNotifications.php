<?php

namespace App\Http\Middleware;

use App\Services\PersistSmartNotificationsService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SyncSmartNotifications
{
    public function __construct(
        protected PersistSmartNotificationsService $persistSmartNotifications,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            if (Schema::hasTable('notifications')) {
                $last = (int) $request->session()->get('_smart_notif_synced_at', 0);
                if ($last === 0 || (now()->timestamp - $last) >= 600) {
                    $this->persistSmartNotifications->syncForUser($request->user());
                    $request->session()->put('_smart_notif_synced_at', now()->timestamp);
                }

                View::share(
                    'unreadNotificationCount',
                    $request->user()->unreadNotifications()->count()
                );
            } else {
                View::share('unreadNotificationCount', 0);
            }
        } else {
            View::share('unreadNotificationCount', 0);
        }

        return $next($request);
    }
}
