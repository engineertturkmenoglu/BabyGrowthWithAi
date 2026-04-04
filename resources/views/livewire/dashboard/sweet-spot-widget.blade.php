<div class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm" wire:poll.30s>
    <div class="flex items-center gap-3 mb-4">
        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
            </svg>
        </div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('messages.sweet_spot') }}</h3>
    </div>

    @if($baby?->is_currently_sleeping)
        <div class="flex items-center gap-3 p-4 rounded-xl bg-indigo-50 dark:bg-indigo-950">
            <div class="w-3 h-3 rounded-full bg-indigo-500 animate-pulse"></div>
            <p class="text-sm font-medium text-indigo-700 dark:text-indigo-300">{{ __('messages.currently_sleeping') }}</p>
        </div>
    @elseif($sweetSpot)
        <div class="space-y-3">
            <!-- Time Awake -->
            @if($timeAwake)
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.time_awake') }}</span>
                <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $timeAwake['formatted'] }}</span>
            </div>
            @endif

            <!-- Sweet Spot Time -->
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.sweet_spot') }}</span>
                <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $sweetSpot['ideal']->format('H:i') }}</span>
            </div>

            <!-- Progress Bar -->
            @if($timeAwake)
                @php
                    $progress = min(100, ($timeAwake['minutes'] / $sweetSpot['window_minutes']) * 100);
                    $isOverdue = $progress >= 100;
                @endphp
                <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2.5 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500 {{ $isOverdue ? 'bg-red-500' : ($progress > 75 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                         style="width: {{ min($progress, 100) }}%"></div>
                </div>
                <p class="text-xs {{ $isOverdue ? 'text-red-500' : ($progress > 75 ? 'text-amber-500' : 'text-emerald-500') }}">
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
        <p class="text-sm text-gray-400 dark:text-gray-500">{{ __('messages.no_data') }}</p>
    @endif
</div>
