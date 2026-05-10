<div class="p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
    <div class="flex items-center gap-3 mb-4">
        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 ring-1 ring-slate-200/80 dark:ring-slate-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.wake_window_info') }}</h3>
    </div>

    @if($schedule)
        <div class="space-y-3">
            <!-- Recommended Schedule -->
            <div class="space-y-2">
                @foreach($schedule['naps'] as $nap)
                    <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-stone-50 dark:bg-stone-800/55">
                        <div class="flex items-center justify-center w-7 h-7 rounded-lg bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-200 text-xs font-bold ring-1 ring-stone-200/80 dark:ring-stone-600">
                            {{ $nap['nap_number'] }}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-slate-900 dark:text-stone-50">
                                {{ $nap['start']->format('H:i') }} - {{ $nap['end']->format('H:i') }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-stone-400">
                                {{ __('messages.wake_window') }}: {{ intdiv($nap['wake_window_minutes'], 60) }}h {{ $nap['wake_window_minutes'] % 60 }}m
                            </p>
                        </div>
                        <span class="text-xs font-medium text-slate-500 dark:text-stone-400">
                            {{ intdiv($nap['duration_minutes'], 60) }}h {{ $nap['duration_minutes'] % 60 }}m
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Bedtime -->
            <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-600">
                <div class="flex items-center justify-center w-7 h-7 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100">{{ __('messages.bedtime') }}: {{ $schedule['bedtime']->format('H:i') }}</p>
                </div>
            </div>
        </div>
    @else
        <p class="text-sm text-slate-400 dark:text-stone-500">{{ __('messages.no_data') }}</p>
    @endif
</div>
