<x-app-layout>
    <x-slot name="header">{{ __('messages.daily') }}</x-slot>

    @php
        $modIcon = 'w-11 h-11 sm:w-12 sm:h-12 rounded-xl mb-2 flex items-center justify-center bg-gradient-to-br from-violet-100 to-indigo-100 ring-1 ring-violet-200/80 dark:from-violet-900/50 dark:to-indigo-900/50 dark:ring-violet-700/50';
        $modSvg = 'h-5 w-5 sm:h-6 sm:w-6 text-violet-600 dark:text-violet-300';
        $card = 'vivid-card p-3 sm:p-4 flex flex-col items-center justify-center text-center min-h-[100px] sm:min-h-[112px] tap-press';
        $panel = 'rounded-2xl border border-white/50 bg-white/75 shadow-lg shadow-violet-900/5 backdrop-blur-md dark:border-white/10 dark:bg-[#0d0525]/70';
    @endphp

    <div class="mx-auto max-w-lg space-y-5 sm:space-y-6 lg:max-w-3xl">
        <div class="{{ $panel }} flex items-start justify-between gap-3 p-4 sm:p-5">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-stone-400">{{ __('messages.welcome_back') }},</p>
                <h1 class="mt-0.5 text-xl font-semibold tracking-tight text-slate-900 dark:text-stone-50">{{ auth()->user()->name }}</h1>
            </div>
            <a href="{{ route('notifications.index') }}" class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-slate-200/90 bg-stone-50 shadow-sm transition-colors hover:bg-stone-100 dark:border-stone-600 dark:bg-stone-700/50 dark:hover:bg-stone-700" title="{{ __('messages.notifications') }}">
                <svg class="h-5 w-5 text-slate-600 dark:text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                @if(($unreadNotificationCount ?? 0) > 0)
                    <span class="absolute -right-0.5 -top-0.5 flex h-[1.125rem] min-w-[1.125rem] items-center justify-center rounded-full bg-red-600 px-1 text-[9px] font-bold tabular-nums leading-none text-white ring-2 ring-white dark:ring-stone-800">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                @endif
            </a>
        </div>

        <div class="{{ $panel }} p-4 sm:p-6">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="flex h-14 w-14 sm:h-16 sm:w-16 items-center justify-center rounded-2xl bg-slate-100 ring-1 ring-slate-200/80 dark:bg-stone-700/50 dark:ring-stone-600">
                    <span class="text-xl sm:text-2xl font-semibold text-slate-700 dark:text-stone-200">E</span>
                </div>
                <div class="min-w-0">
                    <h2 class="truncate text-base sm:text-lg font-semibold text-slate-900 dark:text-stone-50">Elif Nil</h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-slate-500 dark:text-stone-400">4 Ay 12 Günlük</p>
                </div>
            </div>
            <div class="mt-5 grid grid-cols-3 gap-2 sm:mt-6 sm:gap-3">
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-2.5 sm:p-3 text-center dark:border-stone-600/50 dark:bg-stone-700/30">
                    <p class="text-[10px] font-medium uppercase tracking-wide text-slate-500 dark:text-stone-400">Atak Haftası</p>
                    <p class="mt-1 text-xs font-semibold text-slate-800 dark:text-stone-200">19. Hafta</p>
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-2.5 sm:p-3 text-center dark:border-stone-600/50 dark:bg-stone-700/30">
                    <p class="text-[10px] font-medium uppercase tracking-wide text-slate-500 dark:text-stone-400">Son Aşı</p>
                    <p class="mt-1 text-xs font-semibold text-slate-800 dark:text-stone-200">Verem (BCG)</p>
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-2.5 sm:p-3 text-center dark:border-stone-600/50 dark:bg-stone-700/30">
                    <p class="text-[10px] font-medium uppercase tracking-wide text-slate-500 dark:text-stone-400">Diş Çıkarma</p>
                    <p class="mt-1 text-xs font-semibold text-slate-800 dark:text-stone-200">%20 Tamam</p>
                </div>
            </div>
        </div>

        <section>
            <h3 class="mb-3 px-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">{{ __('messages.main_modules') }}</h3>
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                <a href="{{ route('babies.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.babies') }}</span>
                </a>
                <a href="{{ route('sleep.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.sleep_records') }}</span>
                </a>
                <a href="{{ route('feeding.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.feeding') }}</span>
                </a>
                <a href="{{ route('diaper.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.diaper_tracking') }}</span>
                </a>
                <a href="{{ route('growth.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.growth') }}</span>
                </a>
                <a href="{{ route('health.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.health') }}</span>
                </a>
            </div>
        </section>

        <section>
            <h3 class="mb-3 px-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">{{ __('messages.analytics_ai') }}</h3>
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                <a href="{{ route('analytics.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.statistics') }}</span>
                </a>
                <a href="{{ route('insights.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.336-6.364l-.707-.707M6.364 18.636l-.707.707M12 21v-1m6.364-1.636l-.707.707M12 7a5 5 0 015 5 5 5 0 01-5 5 5 5 0 01-5-5 5 5 0 015-5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.ai_analysis') }}</span>
                </a>
                <a href="{{ route('ai-coach.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.ai_coach') }}</span>
                </a>
            </div>
        </section>

        <section>
            <h3 class="mb-3 px-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">{{ __('messages.tools') }}</h3>
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                <a href="{{ route('white-noise.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.white_noise') }}</span>
                </a>
                <a href="{{ route('daily-plan') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.daily_plan') }}</span>
                </a>
                <a href="{{ route('development.index') }}" class="{{ $card }}">
                    <div class="{{ $modIcon }}">
                        <svg class="{{ $modSvg }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-700 dark:text-stone-200">{{ __('messages.development') }}</span>
                </a>
            </div>
        </section>

        <section>
            <h3 class="mb-3 px-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-stone-400">{{ __('messages.guide') }}</h3>
            <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                <a href="{{ route('teething.index') }}" class="tap-press flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-white p-3 sm:p-4 shadow-sm dark:border-stone-700/80 dark:bg-stone-800/60">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 ring-1 ring-slate-200/80 dark:bg-stone-700/50 dark:ring-stone-600">
                        <svg class="h-5 w-5 text-slate-600 dark:text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-[13px] sm:text-sm font-semibold leading-tight text-slate-700 dark:text-stone-200">{{ __('messages.teething_schedule') }}</span>
                </a>
                <a href="{{ route('sleep-guide.index') }}" class="tap-press flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-white p-3 sm:p-4 shadow-sm dark:border-stone-700/80 dark:bg-stone-800/60">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 ring-1 ring-slate-200/80 dark:bg-stone-700/50 dark:ring-stone-600">
                        <svg class="h-5 w-5 text-slate-600 dark:text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    </div>
                    <span class="text-[13px] sm:text-sm font-semibold leading-tight text-slate-700 dark:text-stone-200">{{ __('messages.sleep_guide') }}</span>
                </a>
            </div>
        </section>
    </div>
</x-app-layout>
