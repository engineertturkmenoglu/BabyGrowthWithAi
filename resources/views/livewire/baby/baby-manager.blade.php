<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.babies') }}</h3>
        </div>
        <button wire:click="openForm" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-slate-700 hover:bg-slate-800 rounded-xl transition-colors shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            {{ __('messages.add_baby') }}
        </button>
    </div>

    @if($babies->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="flex items-center justify-center w-20 h-20 mb-6 rounded-3xl bg-slate-100 dark:bg-slate-800 ring-1 ring-slate-200/80 dark:ring-slate-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.no_babies') }}</h2>
            <p class="text-slate-500 dark:text-stone-400 mb-6 max-w-sm">{{ __('messages.add_baby_prompt') }}</p>
            <button wire:click="openForm" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-slate-700 hover:bg-slate-800 rounded-xl transition-colors shadow-lg shadow-slate-900/15 dark:shadow-black/30">
                {{ __('messages.add_baby') }}
            </button>
        </div>
    @else
        <div class="space-y-6">
            @foreach($babies as $baby)
                @php
                    $devService = app(\App\Services\BabyDevelopmentService::class);
                    $devInfo = $devService->getInfo($baby);
                    $todayTotal = $baby->sleepRecords()->today()->completed()->sum('duration_minutes');
                    $todayNaps = $baby->sleepRecords()->today()->naps()->count();
                    $isSleeping = $baby->is_currently_sleeping;
                @endphp

                <!-- Baby Card -->
                <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm overflow-hidden">
                    <!-- Header with Age -->
                    <div class="p-5 bg-slate-800 dark:bg-slate-900 text-white relative overflow-hidden border-b border-slate-700">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/4"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20 text-2xl font-bold">
                                    {{ substr($baby->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold">{{ $baby->name }}</h4>
                                    <p class="text-white/80 text-sm">{{ $baby->birth_date->format('d.m.Y') }} {{ __('messages.born_on') }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-white/20">
                                            {{ $devInfo['label'] }}
                                        </span>
                                        @if($isSleeping)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-400/30">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-300 animate-pulse"></span>
                                                {{ __('messages.currently_sleeping') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold">{{ $devInfo['age_short'] }}</p>
                                <p class="text-white/80 text-xs">{{ $devInfo['total_days'] }} {{ __('messages.days') }} | {{ $devInfo['total_weeks'] }} {{ __('messages.weeks_label') }}</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <button wire:click="editBaby({{ $baby->id }})" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-white/20 hover:bg-white/30 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" /></svg>
                                        {{ __('messages.edit') }}
                                    </button>
                                    <button wire:click="deleteBaby({{ $baby->id }})" wire:confirm="{{ __('messages.confirm_delete_baby') }}" class="inline-flex items-center justify-center p-1.5 bg-white/20 hover:bg-red-400/40 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Progress bar -->
                        <div class="mt-4">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs text-white/70">{{ __('messages.month_progress') }}</span>
                                <span class="text-xs text-white/70">{{ __('messages.days_until_next_month', ['days' => $devInfo['days_until_next_month']]) }}</span>
                            </div>
                            <div class="w-full bg-white/20 rounded-full h-1.5">
                                <div class="h-full rounded-full bg-white transition-all" style="width: {{ $devInfo['month_progress'] }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Row -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-stone-100 dark:bg-stone-800/55">
                        <div class="p-4 bg-white dark:bg-stone-800/80 text-center">
                            <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.total_sleep') }}</p>
                            <p class="text-lg font-bold text-slate-900 dark:text-stone-50 mt-0.5">{{ intdiv($todayTotal, 60) }}h {{ $todayTotal % 60 }}m</p>
                            <p class="text-xs text-slate-400 dark:text-stone-500">{{ __('messages.recommended') }}: {{ $devInfo['sleep']['total_hours'] ?? '-' }}{{ __('messages.hours_abbr') }}</p>
                        </div>
                        <div class="p-4 bg-white dark:bg-stone-800/80 text-center">
                            <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.naps_today') }}</p>
                            <p class="text-lg font-bold text-slate-900 dark:text-stone-50 mt-0.5">{{ $todayNaps }}</p>
                            <p class="text-xs text-slate-400 dark:text-stone-500">{{ __('messages.recommended') }}: {{ $devInfo['sleep']['nap_count'] ?? '-' }}</p>
                        </div>
                        <div class="p-4 bg-white dark:bg-stone-800/80 text-center">
                            <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.wake_window') }}</p>
                            <p class="text-lg font-bold text-slate-900 dark:text-stone-50 mt-0.5">{{ ($devInfo['sleep']['wake_window_min'] ?? 0) }}-{{ ($devInfo['sleep']['wake_window_max'] ?? 0) }} dk</p>
                            <p class="text-xs text-slate-400 dark:text-stone-500">{{ __('messages.wake_window') }}</p>
                        </div>
                        <div class="p-4 bg-white dark:bg-stone-800/80 text-center">
                            <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.bedtime') }}</p>
                            <p class="text-lg font-bold text-slate-900 dark:text-stone-50 mt-0.5">{{ $devInfo['sleep']['bedtime'] ?? '-' }}</p>
                            <p class="text-xs text-slate-400 dark:text-stone-500">{{ __('messages.recommended') }}</p>
                        </div>
                    </div>

                    <!-- Info Sections -->
                    <div class="p-5 grid gap-4 sm:grid-cols-2">
                        <!-- Milestones -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700">
                            <h5 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.milestones') }}</h5>
                            @if(!empty($devInfo['milestones']))
                            <div class="space-y-1.5">
                                @foreach($devInfo['milestones'] as $ms)
                                <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-stone-400 cursor-pointer">
                                    <input type="checkbox" class="w-3.5 h-3.5 rounded border-stone-300/90 text-slate-600 focus:ring-slate-500">
                                    {{ $ms['text'] }}
                                </label>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <!-- Feeding Info -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700">
                            <h5 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.feeding') }}</h5>
                            @php $feeding = $devInfo['feeding']; @endphp
                            <div class="space-y-1.5 text-xs text-slate-600 dark:text-stone-400">
                                <p><span class="font-medium text-slate-700 dark:text-stone-300">{{ __('messages.type') }}:</span> {{ $feeding['type'] ?? '' }}</p>
                                <p><span class="font-medium text-slate-700 dark:text-stone-300">{{ __('messages.frequency') }}:</span> {{ $feeding['frequency'] ?? '' }}</p>
                                @if(!empty($feeding['amount']))
                                <p><span class="font-medium text-slate-700 dark:text-stone-300">{{ __('messages.amount') }}:</span> {{ $feeding['amount'] }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Development Overview -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700">
                            <h5 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.development_stage') }}</h5>
                            <div class="space-y-2">
                                @foreach(['motor' => __('messages.dev_motor'), 'cognitive' => __('messages.dev_cognitive'), 'social' => __('messages.dev_social'), 'language' => __('messages.dev_language')] as $key => $label)
                                    @php $items = $devInfo['development'][$key] ?? []; @endphp
                                    @if(!empty($items))
                                    <div>
                                        <p class="text-xs font-medium text-slate-700 dark:text-slate-300">{{ $label }}:</p>
                                        <p class="text-xs text-slate-600 dark:text-stone-400">{{ $items[0] ?? '' }}</p>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Tips -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700">
                            <h5 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.age_based_tips') }}</h5>
                            <ul class="space-y-1.5">
                                @foreach($devInfo['tips'] as $tip)
                                <li class="flex items-start gap-2 text-xs text-slate-600 dark:text-stone-400">
                                    <svg class="w-3.5 h-3.5 text-slate-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
                                    {{ $tip }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Activities & Warnings -->
                    <div class="px-5 pb-5 grid gap-4 sm:grid-cols-2">
                        <!-- Recommended Activities -->
                        @if(!empty($devInfo['activities']))
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700">
                            <h5 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.recommended_activities') }}</h5>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($devInfo['activities'] as $act)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-slate-200/80 dark:bg-slate-700 text-slate-800 dark:text-slate-100">{{ $act }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Warnings -->
                        @if(!empty($devInfo['warnings']))
                        <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/35 border border-amber-200/90 dark:border-amber-800/80">
                            <h5 class="text-sm font-semibold text-amber-950 dark:text-amber-100 mb-2">{{ __('messages.things_to_watch') }}</h5>
                            <ul class="space-y-1">
                                @foreach($devInfo['warnings'] as $w)
                                <li class="flex items-start gap-2 text-xs text-stone-900 dark:text-stone-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600 dark:bg-amber-400 shrink-0 mt-1"></span>
                                    {{ $w }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>

                    <!-- Quick Links -->
                    <div class="px-5 pb-5">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('daily-plan') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                {{ __('messages.daily_plan') }}
                            </a>
                            <a href="{{ route('development.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                                {{ __('messages.development_schedule') }}
                            </a>
                            <a href="{{ route('sleep.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 rounded-lg hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                                {{ __('messages.sleep_tracking') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Baby Form Modal -->
    @if($showForm)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-stone-900/40 backdrop-blur-sm overflow-y-auto safe-area-top safe-area-bottom" wire:click.self="$set('showForm', false)">
        <div class="w-full max-w-md my-auto bg-white dark:bg-stone-800/80 rounded-2xl shadow-2xl border border-stone-200/90 dark:border-stone-700/75 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50">
                    {{ $editing ? __('messages.edit_baby') : __('messages.add_baby') }}
                </h3>
                <button wire:click="$set('showForm', false)" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form wire:submit="save" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.baby_name') }}</label>
                    <input type="text" wire:model="name" class="w-full px-4 py-2.5 rounded-xl border border-stone-300/90 dark:border-stone-600/70 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-colors" placeholder="{{ __('messages.baby_name') }}">
                    @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.birth_date') }}</label>
                    <input type="date" wire:model="birth_date" max="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 rounded-xl border border-stone-300/90 dark:border-stone-600/70 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-colors">
                    @error('birth_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.gender') }}</label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center gap-3 px-4 py-3 rounded-xl border cursor-pointer transition-colors {{ $gender === 'male' ? 'border-slate-600 bg-slate-100 dark:bg-slate-800' : 'border-stone-300/90 dark:border-stone-600/70 hover:bg-stone-50 dark:hover:bg-stone-700/55' }}">
                            <input type="radio" wire:model="gender" value="male" class="sr-only">
                            <span class="text-sm font-medium text-slate-700 dark:text-stone-300">{{ __('messages.gender_male') }}</span>
                        </label>
                        <label class="flex-1 flex items-center gap-3 px-4 py-3 rounded-xl border cursor-pointer transition-colors {{ $gender === 'female' ? 'border-slate-600 bg-slate-100 dark:bg-slate-800' : 'border-stone-300/90 dark:border-stone-600/70 hover:bg-stone-50 dark:hover:bg-stone-700/55' }}">
                            <input type="radio" wire:model="gender" value="female" class="sr-only">
                            <span class="text-sm font-medium text-slate-700 dark:text-stone-300">{{ __('messages.gender_female') }}</span>
                        </label>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" wire:click="$set('showForm', false)" class="flex-1 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-stone-300 bg-stone-100 dark:bg-stone-800/55 hover:bg-stone-200 dark:hover:bg-stone-700 rounded-xl transition-colors">
                        {{ __('messages.cancel') }}
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-slate-700 hover:bg-slate-800 rounded-xl transition-colors shadow-sm">
                        {{ $editing ? __('messages.update') : __('messages.create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
