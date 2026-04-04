<?php

namespace App\Http\Middleware;

use App\Services\AiCoachService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackAiUsage
{
    /**
     * Handle an incoming request - check AI usage limits.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $service = app(AiCoachService::class);

        if ($service->hasExceededDailyLimit($request->user())) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => __('messages.daily_limit_reached'),
                    'upgrade_url' => route('pricing'),
                ], 429);
            }

            return redirect()->route('pricing')
                ->with('error', __('messages.daily_limit_reached'));
        }

        return $next($request);
    }
}
