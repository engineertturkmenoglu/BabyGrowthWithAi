<div class="p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm" wire:poll.30s>
    <div class="flex items-center gap-3 mb-4">
        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 ring-1 ring-slate-200/80 dark:ring-slate-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
            </svg>
        </div>
        <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.sweet_spot') }}</h3>
    </div>

    @if($baby?->is_currently_sleeping)
        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-600">
            <div class="w-3 h-3 rounded-full bg-slate-600 dark:bg-slate-400 animate-pulse"></div>
            <p class="text-sm font-medium text-slate-800 dark:text-slate-100">{{ __('messages.currently_sleeping') }}</p>
        </div>
    @elseif($sweetSpot)
        <div class="space-y-3">
            <!-- Time Awake -->
            @if($timeAwake)
            <div class="flex items-center justify-between">
                <span class="text-sm text-slate-500 dark:text-stone-400">{{ __('messages.time_awake') }}</span>
                <span class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ $timeAwake['formatted'] }}</span>
            </div>
            @endif

            <!-- Sweet Spot Time -->
            <div class="flex items-center justify-between">
                <span class="text-sm text-slate-500 dark:text-stone-400">{{ __('messages.sweet_spot') }}</span>
                <span class="text-lg font-bold text-slate-900 dark:text-stone-50">{{ $sweetSpot['ideal']->format('H:i') }}</span>
            </div>

            <!-- Progress Bar -->
            @if($timeAwake)
                @php
                    $progress = min(100, ($timeAwake['minutes'] / $sweetSpot['window_minutes']) * 100);
                    $isOverdue = $progress >= 100;
                @endphp
                <div class="w-full bg-stone-200 dark:bg-stone-800/55 rounded-full h-2.5 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500 {{ $isOverdue ? 'bg-slate-700' : ($progress > 75 ? 'bg-slate-500' : 'bg-slate-400') }}"
                         style="width: {{ min($progress, 100) }}%"></div>
                </div>
                <p class="text-xs {{ $isOverdue ? 'text-slate-700 dark:text-slate-300' : ($progress > 75 ? 'text-slate-600 dark:text-slate-400' : 'text-slate-500 dark:text-slate-400') }}">
                    @if($isOverdue)
                        {{ __('messages.sweet_spot_passed') }}
                    @elseif($progress > 75)
                        {{ __('messages.sweet_spot_approaching') }}
                    @else
                        {{ $sweetSpot['window_minutes'] - $timeAwake['minutes'] }} {{ __('messages.minutes') }}
                    @endif
                </p>
            @endif
        </div>
    @else
        <p class="text-sm text-slate-400 dark:text-stone-500">{{ __('messages.no_data') }}</p>
    @endif
</div>
