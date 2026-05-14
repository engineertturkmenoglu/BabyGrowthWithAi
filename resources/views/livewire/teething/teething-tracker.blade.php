<div>
    @if(!$baby)
        <div class="text-center py-12">
            <p class="text-slate-500 dark:text-stone-400">{{ __('messages.please_add_baby') }}</p>
        </div>
    @else
        <!-- Summary Stats -->
        <div class="grid grid-cols-3 gap-2 sm:gap-4 mb-6">
            <div class="p-3 sm:p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 text-center">
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-stone-50 tabular-nums">{{ $emergedCount }}</p>
                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-1 leading-tight">{{ __('messages.emerged_teeth') }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 text-center">
                <p class="text-2xl sm:text-3xl font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ $expectedNow }}</p>
                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-1 leading-tight">{{ __('messages.expected_teeth') }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 text-center">
                <p class="text-2xl sm:text-3xl font-bold text-slate-400 dark:text-stone-500 tabular-nums">{{ $totalTeeth - $emergedCount }}</p>
                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-1 leading-tight">{{ __('messages.remaining_teeth') }}</p>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mb-6 p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-700 dark:text-stone-300">{{ __('messages.tooth_development') }}</span>
                <span class="text-sm text-slate-500 dark:text-stone-400">{{ $emergedCount }}/{{ $totalTeeth }}</span>
            </div>
            <div class="w-full bg-stone-200 dark:bg-gray-700 rounded-full h-3">
                @php $progress = $totalTeeth > 0 ? ($emergedCount / $totalTeeth) * 100 : 0; @endphp
                <div class="h-full rounded-full bg-slate-600 dark:bg-slate-500 transition-all" style="width: {{ $progress }}%"></div>
            </div>
        </div>

        <!-- Upper Teeth -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm mb-4">
            <div class="px-5 py-3 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.upper_jaw') }}</h3>
            </div>
            <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                @foreach($upperTeeth as $tooth)
                @php
                    if ($tooth['emerged']) {
                        $rowBg = '#f0fdf4'; $iconBg = '#22c55e'; $iconColor = 'white';
                    } elseif ($tooth['is_expected']) {
                        $rowBg = '#fffbeb'; $iconBg = '#fbbf24'; $iconColor = 'white';
                    } elseif ($tooth['is_late']) {
                        $rowBg = '#fef2f2'; $iconBg = '#f87171'; $iconColor = 'white';
                    } else {
                        $rowBg = 'transparent'; $iconBg = '#f3f4f6'; $iconColor = '#9ca3af';
                    }
                @endphp
                <button wire:click="toggleTooth('{{ $tooth['position'] }}', '{{ $tooth['name'] }}')"
                    style="background-color: {{ $rowBg }};"
                    class="flex items-center gap-3 w-full px-5 py-3 text-left hover:opacity-80 transition-opacity">
                    {{-- Icon --}}
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0" style="background-color: {{ $iconBg }};">
                        @if($tooth['emerged'])
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="{{ $iconColor }}" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        @elseif($tooth['is_expected'])
                            <span class="text-sm">🦷</span>
                        @elseif($tooth['is_late'])
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="{{ $iconColor }}" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
                        @else
                            <span class="text-xs" style="color: {{ $iconColor }};">🦷</span>
                        @endif
                    </div>
                    {{-- Name + Info --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium" style="color: {{ $tooth['emerged'] ? '#15803d' : '#111827' }};">{{ $tooth['name'] }}</p>
                        <p class="text-xs" style="color: {{ $tooth['emerged'] ? '#16a34a' : '#9ca3af' }};">
                            @if($tooth['emerged'] && $tooth['emerged_date'])
                                {{ __('messages.tooth_emerged_on', ['date' => \Carbon\Carbon::parse($tooth['emerged_date'])->format('d.m.Y')]) }}
                            @else
                                {{ __('messages.tooth_expected_range', ['start' => $tooth['range_start'], 'end' => $tooth['range_end']]) }}
                            @endif
                        </p>
                    </div>
                    {{-- Badge --}}
                    <div class="shrink-0">
                        @if($tooth['emerged'])
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #dcfce7; color: #15803d;">{{ __('messages.tooth_emerged') }}</span>
                        @elseif($tooth['is_expected'])
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fef3c7; color: #92400e;">
                                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #f59e0b;"></span>
                                {{ __('messages.tooth_expected') }}
                            </span>
                        @elseif($tooth['is_late'])
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fee2e2; color: #dc2626;">{{ __('messages.tooth_late') }}</span>
                        @else
                            <span class="text-[10px] font-medium" style="color: #d1d5db;">{{ $tooth['avg_month'] }}. {{ __('messages.month_abbr') }}</span>
                        @endif
                    </div>
                </button>
                @endforeach
            </div>
        </div>

        <!-- Lower Teeth -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm mb-6">
            <div class="px-5 py-3 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.lower_jaw') }}</h3>
            </div>
            <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                @foreach($lowerTeeth as $tooth)
                @php
                    if ($tooth['emerged']) {
                        $rowBg = '#f0fdf4'; $iconBg = '#22c55e'; $iconColor = 'white';
                    } elseif ($tooth['is_expected']) {
                        $rowBg = '#fffbeb'; $iconBg = '#fbbf24'; $iconColor = 'white';
                    } elseif ($tooth['is_late']) {
                        $rowBg = '#fef2f2'; $iconBg = '#f87171'; $iconColor = 'white';
                    } else {
                        $rowBg = 'transparent'; $iconBg = '#f3f4f6'; $iconColor = '#9ca3af';
                    }
                @endphp
                <button wire:click="toggleTooth('{{ $tooth['position'] }}', '{{ $tooth['name'] }}')"
                    style="background-color: {{ $rowBg }};"
                    class="flex items-center gap-3 w-full px-5 py-3 text-left hover:opacity-80 transition-opacity">
                    {{-- Icon --}}
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0" style="background-color: {{ $iconBg }};">
                        @if($tooth['emerged'])
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="{{ $iconColor }}" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        @elseif($tooth['is_expected'])
                            <span class="text-sm">🦷</span>
                        @elseif($tooth['is_late'])
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="{{ $iconColor }}" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
                        @else
                            <span class="text-xs" style="color: {{ $iconColor }};">🦷</span>
                        @endif
                    </div>
                    {{-- Name + Info --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium" style="color: {{ $tooth['emerged'] ? '#15803d' : '#111827' }};">{{ $tooth['name'] }}</p>
                        <p class="text-xs" style="color: {{ $tooth['emerged'] ? '#16a34a' : '#9ca3af' }};">
                            @if($tooth['emerged'] && $tooth['emerged_date'])
                                {{ __('messages.tooth_emerged_on', ['date' => \Carbon\Carbon::parse($tooth['emerged_date'])->format('d.m.Y')]) }}
                            @else
                                {{ __('messages.tooth_expected_range', ['start' => $tooth['range_start'], 'end' => $tooth['range_end']]) }}
                            @endif
                        </p>
                    </div>
                    {{-- Badge --}}
                    <div class="shrink-0">
                        @if($tooth['emerged'])
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #dcfce7; color: #15803d;">{{ __('messages.tooth_emerged') }}</span>
                        @elseif($tooth['is_expected'])
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fef3c7; color: #92400e;">
                                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #f59e0b;"></span>
                                {{ __('messages.tooth_expected') }}
                            </span>
                        @elseif($tooth['is_late'])
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fee2e2; color: #dc2626;">{{ __('messages.tooth_late') }}</span>
                        @else
                            <span class="text-[10px] font-medium" style="color: #d1d5db;">{{ $tooth['avg_month'] }}. {{ __('messages.month_abbr') }}</span>
                        @endif
                    </div>
                </button>
                @endforeach
            </div>
        </div>

        <!-- Info Card -->
        <div class="p-5 bg-slate-50 dark:bg-slate-800/40 rounded-2xl border border-slate-200 dark:border-slate-700">
            <div class="flex items-start gap-3">
                <span class="text-2xl">💡</span>
                <div>
                    <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 mb-2">{{ __('messages.teething_signs_title') }}</h4>
                    <ul class="space-y-1 text-xs text-slate-600 dark:text-slate-400">
                        <li>• {{ __('messages.teething_sign_1') }}</li>
                        <li>• {{ __('messages.teething_sign_2') }}</li>
                        <li>• {{ __('messages.teething_sign_3') }}</li>
                        <li>• {{ __('messages.teething_sign_4') }}</li>
                        <li>• {{ __('messages.teething_sign_5') }}</li>
                    </ul>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-2 font-medium">{{ __('messages.teething_click_hint') }}</p>
                </div>
            </div>
        </div>
    @endif
</div>
