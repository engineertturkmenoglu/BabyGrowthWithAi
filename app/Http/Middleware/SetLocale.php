<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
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

        return $next($request);
    }
}
