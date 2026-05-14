<x-app-layout>
    <x-slot name="header">{{ __('messages.development') }}</x-slot>

    @php
        $baby = null;
        $babyId = session('selected_baby_id');
        if ($babyId) {
            $baby = auth()->user()->babies()->find($babyId);
        }
        if (!$baby) {
            $baby = auth()->user()->babies()->first();
        }

        $devService = app(\App\Services\BabyDevelopmentService::class);
        $devInfo = $baby ? $devService->getInfo($baby) : null;
        $currentMonth = $baby ? min($baby->age_in_months, 12) : 0;
        $allMonths = config('development.months', []);
    @endphp

    @if(!$baby)
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <p class="text-slate-500 dark:text-stone-400 mb-4">{{ __('messages.add_baby_for_development') }}</p>
            <a href="{{ route('babies.index') }}" class="px-4 py-2 text-sm font-medium text-white bg-slate-700 rounded-xl hover:bg-slate-800">{{ __('messages.add_baby') }}</a>
        </div>
    @else
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-3 mb-1">
                <h1 class="text-2xl font-bold text-slate-900 dark:text-stone-50">{{ $baby->name }} - {{ __('messages.development') }}</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">{{ $devInfo['age_short'] }}</span>
            </div>
            <p class="text-sm text-slate-500 dark:text-stone-400">{{ $devInfo['label'] }} - {{ __('messages.monthly_development_tracking') }}</p>
        </div>

        <!-- Month Progress Bar -->
        <div class="mb-6 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.development_journey') }}</span>
                <span class="text-sm text-slate-500 dark:text-stone-400">{{ $devInfo['age_short'] }} / 12 ay</span>
            </div>
            <div class="flex gap-1">
                @for($i = 0; $i <= 12; $i++)
                <div class="flex-1 h-3 rounded-full {{ $i < $currentMonth ? 'bg-slate-400' : ($i == $currentMonth ? 'bg-slate-700' : 'bg-stone-200 dark:bg-gray-700') }}"></div>
                @endfor
            </div>
            <div class="flex justify-between mt-2">
                <span class="text-xs text-slate-400 dark:text-stone-500">{{ __('messages.birth') }}</span>
                <span class="text-xs text-slate-400 dark:text-stone-500">12 {{ __('messages.months') }}</span>
            </div>
        </div>

        <!-- Current Month Detail -->
        @php $currentData = $allMonths[$currentMonth] ?? []; @endphp
        @if(!empty($currentData))
        <div class="mb-6 bg-white dark:bg-stone-800/80 rounded-2xl border border-slate-200 dark:border-stone-600/70 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-stone-50">{{ $currentData['label'] ?? '' }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('messages.current_period') }} - {{ $devInfo['age_short'] }}</p>
                </div>
                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 text-2xl font-bold text-slate-800 dark:text-slate-100 ring-1 ring-slate-200/80 dark:ring-slate-600">
                    {{ $currentMonth }}
                </div>
            </div>

            <!-- Development Grid -->
            <div class="grid gap-3 sm:grid-cols-2 mt-4">
                @php
                    $categories = [
                        ['key' => 'motor', 'label' => __('messages.dev_motor')],
                        ['key' => 'cognitive', 'label' => __('messages.dev_cognitive')],
                        ['key' => 'social', 'label' => __('messages.dev_social')],
                        ['key' => 'language', 'label' => __('messages.dev_language')],
                    ];
                @endphp
                @foreach($categories as $cat)
                    @php $items = $currentData['development'][$cat['key']] ?? []; @endphp
                    <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                        <h4 class="text-sm font-semibold mb-2 text-slate-900 dark:text-stone-50">{{ $cat['label'] }}</h4>
                        <ul class="space-y-1.5">
                            @foreach($items as $item)
                            <li class="flex items-start gap-2 text-xs text-slate-600 dark:text-slate-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 shrink-0 mt-1"></span>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <!-- Milestones -->
            @if(!empty($currentData['milestones']))
            <div class="mt-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                <h4 class="text-sm font-semibold mb-3 text-slate-900 dark:text-stone-50">{{ __('messages.target_milestones') }}</h4>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach($currentData['milestones'] as $ms)
                    <label class="flex items-center gap-2 text-xs cursor-pointer text-slate-700 dark:text-slate-200">
                        <input type="checkbox" class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-slate-600 focus:ring-slate-500">
                        <span>{{ $ms['text'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endif

        <!-- All Months Timeline -->
        <h2 class="text-lg font-bold text-slate-900 dark:text-stone-50 mb-4">{{ __('messages.all_months') }}</h2>
        <div class="space-y-4">
            @foreach($allMonths as $monthIdx => $monthData)
            @php
                $isPast = $monthIdx < $currentMonth;
                $isCurrent = $monthIdx == $currentMonth;
                $isFuture = $monthIdx > $currentMonth;
            @endphp
            <div class="bg-white dark:bg-stone-800/80 rounded-2xl border {{ $isCurrent ? 'border-slate-300 dark:border-slate-600 ring-2 ring-slate-100 dark:ring-slate-800' : 'border-stone-200/90 dark:border-stone-700/75' }} shadow-sm overflow-hidden" x-data="{ open: {{ $isCurrent ? 'true' : 'false' }} }">
                <!-- Month Header -->
                <button @click="open = !open" class="w-full flex items-center justify-between p-4 hover:bg-stone-50 dark:hover:bg-stone-700/45 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl text-sm font-bold
                            {{ $isPast ? 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' : ($isCurrent ? 'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100' : 'bg-stone-100 dark:bg-stone-800/55 text-slate-400 dark:text-stone-500') }}">
                            @if($isPast)
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            @else
                                {{ $monthIdx }}
                            @endif
                        </div>
                        <div class="text-left">
                            <h3 class="text-sm font-semibold {{ $isFuture ? 'text-slate-400 dark:text-stone-500' : 'text-slate-900 dark:text-stone-50' }}">{{ $monthData['label'] }}</h3>
                            @if($isCurrent)
                                <span class="text-xs text-slate-700 dark:text-slate-300 font-medium">{{ __('messages.current_period') }}</span>
                            @elseif($isPast)
                                <span class="text-xs text-slate-500 dark:text-slate-400">{{ __('messages.completed') }}</span>
                            @else
                                <span class="text-xs text-slate-400 dark:text-stone-500">{{ __('messages.upcoming') }}</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 dark:text-stone-500 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                </button>

                <!-- Month Detail -->
                <div x-show="open" x-collapse>
                    <div class="px-4 pb-4 pt-4 sm:pt-3 space-y-4 border-t border-stone-100 dark:border-stone-700/70">
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-3 gap-2 sm:gap-3">
                            <div class="text-center px-2 py-3 sm:p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                                <p class="text-sm sm:text-base font-bold text-slate-800 dark:text-slate-100 tabular-nums">{{ $monthData['sleep']['total_hours'] ?? '-' }}</p>
                                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-0.5 leading-tight">{{ __('messages.hours_sleep') }}</p>
                            </div>
                            <div class="text-center px-2 py-3 sm:p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                                <p class="text-sm sm:text-base font-bold text-slate-700 dark:text-slate-200 tabular-nums">{{ $monthData['sleep']['nap_count'] ?? '-' }}</p>
                                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-0.5 leading-tight">{{ __('messages.sleep_type_nap') }}</p>
                            </div>
                            <div class="text-center px-2 py-3 sm:p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                                <p class="text-sm sm:text-base font-bold text-slate-700 dark:text-slate-200 tabular-nums">{{ ($monthData['sleep']['wake_window_min'] ?? 0) }}-{{ ($monthData['sleep']['wake_window_max'] ?? 0) }}</p>
                                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-0.5 leading-tight">{{ __('messages.min_awake') }}</p>
                            </div>
                        </div>

                        <!-- Milestones -->
                        @if(!empty($monthData['milestones']))
                        <div>
                            <h4 class="text-xs font-semibold text-slate-700 dark:text-stone-300 mb-2 uppercase tracking-wider">{{ __('messages.milestones') }}</h4>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach($monthData['milestones'] as $ms)
                                <div class="flex items-center gap-2 p-2.5 rounded-lg bg-stone-50 dark:bg-stone-800/40 text-xs text-slate-700 dark:text-stone-300">
                                    @php
                                        $dotClass = match($ms['category'] ?? '') {
                                            'motor' => 'bg-slate-500',
                                            'cognitive' => 'bg-slate-600',
                                            'social' => 'bg-stone-500',
                                            'language' => 'bg-slate-400',
                                            'feeding' => 'bg-stone-600',
                                            default => 'bg-gray-400',
                                        };
                                    @endphp
                                    <span class="w-2 h-2 rounded-full {{ $dotClass }} shrink-0"></span>
                                    {{ $ms['text'] }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Feeding -->
                        <div>
                            <h4 class="text-xs font-semibold text-slate-700 dark:text-stone-300 mb-2 uppercase tracking-wider">{{ __('messages.feeding') }}</h4>
                            <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                                <p class="text-xs font-medium text-slate-800 dark:text-slate-100">{{ $monthData['feeding']['type'] ?? '' }}</p>
                                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">{{ $monthData['feeding']['frequency'] ?? '' }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-500 mt-1">{{ $monthData['feeding']['notes'] ?? '' }}</p>
                            </div>
                        </div>

                        <!-- Activities -->
                        @if(!empty($monthData['activities']))
                        <div>
                            <h4 class="text-xs font-semibold text-slate-700 dark:text-stone-300 mb-2 uppercase tracking-wider">{{ __('messages.activities') }}</h4>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($monthData['activities'] as $act)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">{{ $act }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Warnings -->
                        @if(!empty($monthData['warnings']))
                        <div>
                            <h4 class="text-xs font-semibold text-red-700 dark:text-red-300 mb-2 uppercase tracking-wider">{{ __('messages.attention') }}</h4>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($monthData['warnings'] as $w)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 border border-red-100 dark:border-red-900/50">{{ $w }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Doctor Visits -->
                        @if(!empty($monthData['doctor_visits']))
                        <div>
                            <h4 class="text-xs font-semibold text-blue-700 dark:text-blue-300 mb-2 uppercase tracking-wider">{{ __('messages.doctor_vaccines') }}</h4>
                            <div class="space-y-1.5">
                                @foreach($monthData['doctor_visits'] as $v)
                                <div class="flex items-center gap-2 text-xs text-blue-700 dark:text-blue-400">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                                    {{ $v }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Tips -->
                        @if(!empty($monthData['tips']))
                        <div class="p-3 rounded-lg bg-amber-50 dark:bg-amber-950/30 border border-amber-100 dark:border-amber-900/50">
                            @foreach($monthData['tips'] as $tip)
                            <p class="text-xs text-amber-700 dark:text-amber-400 {{ !$loop->last ? 'mb-1.5' : '' }}">• {{ $tip }}</p>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
