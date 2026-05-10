<x-app-layout>
    <x-slot name="header">{{ __('messages.sleep_records') }}</x-slot>

    @php
        $baby = null;
        $babyId = session('selected_baby_id');
        if ($babyId) $baby = auth()->user()->babies()->find($babyId);
        if (!$baby) $baby = auth()->user()->babies()->first();
    @endphp

    @if($baby)
    @php
        $todayRecords = $baby->sleepRecords()->today()->completed()->get();
        $todayTotal = $todayRecords->sum('duration_minutes');
        $todayNaps = $todayRecords->where('type', 'nap');
        $todayNight = $todayRecords->where('type', 'night');
        $todayNightMin = $todayNight->sum('duration_minutes');
        $todayDayMin = $todayNaps->sum('duration_minutes');
        $avgNapDuration = $todayNaps->count() > 0 ? round($todayNaps->avg('duration_minutes')) : 0;
        $longestSleep = $todayRecords->max('duration_minutes') ?? 0;
        $ww = \App\Models\WakeWindow::forAge($baby->age_in_weeks);
        $targetTotal = $ww ? ($ww->total_day_sleep_minutes + $ww->total_night_sleep_minutes) : 0;
        $targetNightMin = $ww?->total_night_sleep_minutes ?? 0;
        $targetDayMin = $ww?->total_day_sleep_minutes ?? 0;
        $targetNapCount = $ww?->nap_count ?? 0;
        $sleepPct = $targetTotal > 0 ? min(100, round(($todayTotal / $targetTotal) * 100)) : 0;
        $remainMin = max(0, $targetTotal - $todayTotal);
        $pctColor = $sleepPct >= 80 ? '#22c55e' : ($sleepPct >= 50 ? '#ca8a04' : '#475569');
    @endphp

    <!-- Today's Sleep Target Card -->
    @if($targetTotal > 0)
    <div class="mb-6 p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                <span class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.todays_sleep_goal') }}</span>
            </div>
            <span class="text-sm font-bold px-2.5 py-1 rounded-full" style="background-color: {{ $pctColor }}15; color: {{ $pctColor }};">%{{ $sleepPct }}</span>
        </div>

        <!-- Main progress -->
        <div class="flex items-end gap-4 mb-3">
            <div class="flex-1">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-3xl font-bold text-slate-900 dark:text-stone-50">{{ intdiv($todayTotal, 60) }}{{ __('messages.hours_abbr') }} {{ $todayTotal % 60 }}{{ __('messages.min_abbr') }}</span>
                    <span class="text-sm text-slate-400 dark:text-stone-500">/ {{ intdiv($targetTotal, 60) }}{{ __('messages.hours_abbr') }} {{ $targetTotal % 60 }}{{ __('messages.min_abbr') }}</span>
                </div>
                <div class="w-full bg-stone-100 dark:bg-stone-800/55 rounded-full h-3 mt-2">
                    <div class="h-full rounded-full transition-all duration-700" style="width: {{ $sleepPct }}%; background-color: {{ $pctColor }};"></div>
                </div>
            </div>
        </div>

        @if($remainMin > 0)
        <p class="text-xs mb-3" style="color: {{ $pctColor }};">
            {{ __('messages.sleep_remaining_today', ['hours' => intdiv($remainMin, 60), 'mins' => $remainMin % 60]) }}
        </p>
        @else
        <p class="text-xs text-slate-700 dark:text-slate-300 font-medium mb-3">{{ __('messages.sleep_goal_completed') }}</p>
        @endif

        <!-- Breakdown grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3 border-t border-stone-100 dark:border-stone-700/50 dark:border-stone-700/75">
            <!-- Gece -->
            @php $nPct = $targetNightMin > 0 ? min(100, round(($todayNightMin / $targetNightMin) * 100)) : 0; $nC = $nPct >= 80 ? '#22c55e' : ($nPct >= 50 ? '#ca8a04' : '#475569'); @endphp
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-slate-600 dark:text-stone-400">{{ __('messages.night_sleep') }}</span>
                    <span class="text-[10px] font-bold tabular-nums" style="color: {{ $nC }};">%{{ $nPct }}</span>
                </div>
                <p class="text-sm font-bold text-slate-900 dark:text-stone-50">{{ intdiv($todayNightMin, 60) }}{{ __('messages.hours_abbr') }} {{ $todayNightMin % 60 }}{{ __('messages.min_abbr') }}</p>
                <div class="w-full bg-stone-200/80 dark:bg-stone-900/60 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full" style="width: {{ $nPct }}%; background-color: {{ $nC }};"></div>
                </div>
                <p class="text-[9px] text-slate-500 dark:text-stone-500 mt-1">{{ __('messages.target') }}: {{ intdiv($targetNightMin, 60) }}{{ __('messages.hours_abbr') }} {{ $targetNightMin % 60 }}{{ __('messages.min_abbr') }}</p>
            </div>

            <!-- Gündüz -->
            @php $dPct = $targetDayMin > 0 ? min(100, round(($todayDayMin / $targetDayMin) * 100)) : 0; $dC = $dPct >= 80 ? '#22c55e' : ($dPct >= 50 ? '#ca8a04' : '#64748b'); @endphp
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-slate-600 dark:text-stone-400">{{ __('messages.day_sleep') }}</span>
                    <span class="text-[10px] font-bold tabular-nums" style="color: {{ $dC }};">%{{ $dPct }}</span>
                </div>
                <p class="text-sm font-bold text-slate-900 dark:text-stone-50">{{ intdiv($todayDayMin, 60) }}{{ __('messages.hours_abbr') }} {{ $todayDayMin % 60 }}{{ __('messages.min_abbr') }}</p>
                <div class="w-full bg-stone-200/80 dark:bg-stone-900/60 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full" style="width: {{ $dPct }}%; background-color: {{ $dC }};"></div>
                </div>
                <p class="text-[9px] text-slate-500 dark:text-stone-500 mt-1">{{ __('messages.target') }}: {{ intdiv($targetDayMin, 60) }}{{ __('messages.hours_abbr') }} {{ $targetDayMin % 60 }}{{ __('messages.min_abbr') }}</p>
            </div>

            <!-- Şekerleme Sayısı -->
            @php $napPct = $targetNapCount > 0 ? min(100, round(($todayNaps->count() / $targetNapCount) * 100)) : 0; $napC = $napPct >= 80 ? '#22c55e' : ($napPct >= 50 ? '#ca8a04' : '#64748b'); @endphp
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-slate-600 dark:text-stone-400">{{ __('messages.nap') }}</span>
                    <span class="text-[10px] font-bold tabular-nums" style="color: {{ $napC }};">{{ $todayNaps->count() }}/{{ $targetNapCount }}</span>
                </div>
                <p class="text-sm font-bold text-slate-900 dark:text-stone-50">{{ $todayNaps->count() }} {{ __('messages.times') }}</p>
                <div class="w-full bg-stone-200/80 dark:bg-stone-900/60 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full" style="width: {{ $napPct }}%; background-color: {{ $napC }};"></div>
                </div>
                <p class="text-[9px] text-slate-500 dark:text-stone-500 mt-1">{{ __('messages.avg_short') }}: {{ $avgNapDuration }} {{ __('messages.min_abbr') }}/{{ __('messages.nap') }}</p>
            </div>

            <!-- En Uzun Uyku -->
            @php $longestPct = $targetTotal > 0 ? min(100, round(($longestSleep / $targetTotal) * 100)) : 0; $longC = $longestPct >= 80 ? '#22c55e' : ($longestPct >= 50 ? '#ca8a04' : '#64748b'); @endphp
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-slate-600 dark:text-stone-400">{{ __('messages.longest_sleep') }}</span>
                    <span class="text-[10px] font-bold tabular-nums" style="color: {{ $longC }};">%{{ $longestPct }}</span>
                </div>
                <p class="text-sm font-bold text-slate-900 dark:text-stone-50">{{ intdiv($longestSleep, 60) }}{{ __('messages.hours_abbr') }} {{ $longestSleep % 60 }}{{ __('messages.min_abbr') }}</p>
                <div class="w-full bg-stone-200/80 dark:bg-stone-900/60 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full" style="width: {{ $longestPct }}%; background-color: {{ $longC }};"></div>
                </div>
                <p class="text-[9px] text-slate-500 dark:text-stone-500 mt-1">{{ __('messages.todays_record') }}</p>
            </div>
        </div>
    </div>
    @endif
    @endif

    <livewire:sleep.sleep-record-form />
</x-app-layout>
