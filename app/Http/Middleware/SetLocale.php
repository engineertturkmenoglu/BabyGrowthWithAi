<?php

namespace App\Http\Middleware;

use Closure;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Priority: query param > session > user preference > config default
        $locale = $request->query('lang')
            ?? session('locale')
            ?? ($request->user()?->locale)
            ?? config('app.locale', 'tr');

        // Only allow supported locales
        if (!in_array($locale, ['tr', 'en'])) {
            $locale = config('app.locale', 'tr');
        }

        App::setLocale($locale);
        session(['locale' => $locale]);

        // Persist to DB when user explicitly switches language
        if ($request->query('lang') && $request->user() && $request->user()->locale !== $locale) {
            $request->user()->updateQuietly(['locale' => $locale]);
        }

        $userTz = $request->user()?->timezone;
        if (is_string($userTz) && $userTz !== '') {
            try {
                new DateTimeZone($userTz);
                Config::set('app.timezone', $userTz);
                date_default_timezone_set($userTz);
            } catch (\Exception) {
                // gecersiz timezone: config varsayilanini kullan
            }
        }

        return $next($request);
    }
}
