<div class="p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.weekly_overview') }}</h3>
        <span class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.last_7_days') }}</span>
    </div>

    @if(count($weekData) > 0)
        <!-- Bar Chart -->
        <div class="flex items-end gap-2 h-40 mb-4">
            @php
                $maxMin = max(array_column($weekData, 'total_minutes')) ?: 1;
            @endphp
            @foreach($weekData as $day)
                <div class="flex-1 flex flex-col items-center gap-1">
                    <span class="text-xs font-medium text-slate-500 dark:text-stone-400">
                        @if($day['total_minutes'] > 0)
                            {{ intdiv($day['total_minutes'], 60) }}h
                        @endif
                    </span>
                    <div class="w-full flex flex-col justify-end" style="height: 120px;">
                        @if($day['total_minutes'] > 0)
                            @php
                                $nightHeight = ($day['night_minutes'] / $maxMin) * 100;
                                $napHeight = ($day['nap_minutes'] / $maxMin) * 100;
                            @endphp
                            <div class="w-full rounded-t-md bg-slate-600 dark:bg-slate-500 transition-all duration-300"
                                 style="height: {{ $nightHeight }}%"></div>
                            <div class="w-full bg-stone-400 dark:bg-stone-500 transition-all duration-300"
                                 style="height: {{ $napHeight }}%"></div>
                        @else
                            <div class="w-full h-1 rounded bg-stone-200 dark:bg-stone-800/55"></div>
                        @endif
                    </div>
                    <span class="text-xs font-medium {{ $day['date']->isToday() ? 'text-slate-800 dark:text-slate-200 font-semibold' : 'text-slate-500 dark:text-stone-400' }}">
                        {{ $day['day_name'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <!-- Legend -->
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-1.5">
                <div class="w-3 h-3 rounded-sm bg-slate-600 dark:bg-slate-500"></div>
                <span class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.sleep_type_night') }}</span>
            </div>
            <div class="flex items-center gap-1.5">
                <div class="w-3 h-3 rounded-sm bg-stone-400 dark:bg-stone-500"></div>
                <span class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.sleep_type_nap') }}</span>
            </div>
        </div>
    @else
        <div class="flex items-center justify-center h-40">
            <p class="text-sm text-slate-400 dark:text-stone-500">{{ __('messages.no_data') }}</p>
        </div>
    @endif
</div>
