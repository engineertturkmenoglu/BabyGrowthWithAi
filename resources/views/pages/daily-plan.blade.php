<x-app-layout>
    <x-slot name="header">Gunluk Plan</x-slot>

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
        $dailyPlan = $baby ? $devService->getDailyPlan($baby) : null;
    @endphp

    @if(!$baby)
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <p class="text-gray-500 dark:text-gray-400 mb-4">Gunluk plan gormek icin bebek ekleyin.</p>
            <a href="{{ route('babies.index') }}" class="px-4 py-2 text-sm font-medium text-white bg-slate-700 rounded-xl hover:bg-slate-800">{{ __('messages.add_baby') }}</a>
        </div>
    @else
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-3 mb-1">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $baby->name }} - Gunluk Plan</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">{{ $devInfo['age_short'] }}</span>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $devInfo['label'] }} - {{ now()->isoFormat('D MMMM Y, dddd') }}</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Main: Schedule Timeline -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Uyku & Beslenme Programi</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Uyaniklik penceresi: {{ $dailyPlan['wake_window'] }} | Hedef yatma: {{ $dailyPlan['bedtime'] }}
                        </p>
                    </div>
                    <div class="p-5">
                        <!-- Schedule -->
                        <div class="relative">
                            @foreach($dailyPlan['schedule'] as $idx => $item)
                            @php
                                $now = now();
                                $itemTime = \Carbon\Carbon::parse($item['time']);
                                $isPast = $itemTime->lt($now);
                                $isCurrent = false;
                                if ($idx < count($dailyPlan['schedule']) - 1) {
                                    $nextTime = \Carbon\Carbon::parse($dailyPlan['schedule'][$idx + 1]['time']);
                                    $isCurrent = $now->gte($itemTime) && $now->lt($nextTime);
                                }
                            @endphp
                            <div class="flex gap-4 {{ !$loop->last ? 'pb-6' : '' }} {{ $isCurrent ? 'relative' : '' }}">
                                <!-- Timeline -->
                                <div class="flex flex-col items-center">
                                    <div class="flex items-center justify-center w-10 h-10 rounded-full shrink-0 {{ $isCurrent ? 'ring-4 ring-slate-300 dark:ring-slate-600' : '' }}
                                        @if($item['type'] === 'bedtime') bg-slate-700 text-white
                                        @elseif($item['type'] === 'nap') bg-slate-500 text-white
                                        @else {{ $isPast ? 'bg-gray-200 dark:bg-gray-700 text-gray-500' : 'bg-amber-100 dark:bg-amber-900 text-amber-600 dark:text-amber-400' }}
                                        @endif">
                                        @if($item['type'] === 'bedtime' || $item['type'] === 'nap')
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                                        @endif
                                    </div>
                                    @if(!$loop->last)
                                        <div class="w-0.5 flex-1 {{ $isPast ? 'bg-gray-300 dark:bg-gray-600' : 'bg-gray-200 dark:bg-gray-700' }} mt-1"></div>
                                    @endif
                                </div>
                                <!-- Content -->
                                <div class="flex-1 min-w-0 {{ $isCurrent ? 'p-3 -m-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600' : '' }}">
                                    <div class="flex items-center gap-3">
                                        <span class="text-lg font-bold {{ $isPast ? 'text-gray-400 dark:text-gray-500' : 'text-gray-900 dark:text-white' }}">{{ $item['time'] }}</span>
                                        <span class="text-sm font-semibold {{ $isPast ? 'text-gray-400 dark:text-gray-500' : 'text-gray-700 dark:text-gray-300' }}">{{ $item['event'] }}</span>
                                        @if($isCurrent)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-600 dark:bg-slate-300 animate-pulse"></span>
                                                Simdi
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs {{ $isPast ? 'text-gray-400 dark:text-gray-600' : 'text-gray-500 dark:text-gray-400' }} mt-1">{{ $item['description'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">

                <!-- Sleep Summary -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Uyku Onerisi</h3>
                    @php $sleepInfo = $devInfo['sleep']; @endphp
                    <div class="space-y-4">
                        <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                            <p class="text-3xl font-bold text-slate-800 dark:text-slate-100">{{ $sleepInfo['total_hours'] ?? '-' }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">saat/gun toplam uyku</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $sleepInfo['night_hours'] ?? '-' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gece</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $sleepInfo['day_hours'] ?? '-' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gunduz</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $sleepInfo['nap_count'] ?? '-' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gunduz uykusu</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ ($sleepInfo['wake_window_min'] ?? 0) }}-{{ ($sleepInfo['wake_window_max'] ?? 0) }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">dk uyaniklik</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feeding Guide -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Beslenme Rehberi</h3>
                    @php $feeding = $devInfo['feeding']; @endphp
                    <div class="space-y-3">
                        <div class="p-3 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600">
                            <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">{{ $feeding['type'] ?? '' }}</p>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">{{ $feeding['frequency'] ?? '' }}</p>
                        </div>
                        @if(!empty($feeding['amount']))
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Miktar</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $feeding['amount'] }}</span>
                        </div>
                        @endif
                        <p class="text-xs text-gray-600 dark:text-gray-400">{{ $feeding['notes'] ?? '' }}</p>

                        @if(!empty($feeding['signs_of_hunger']))
                        <div class="pt-2 border-t border-gray-100 dark:border-gray-800">
                            <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Aclik Isretleri:</p>
                            <ul class="space-y-1">
                                @foreach($feeding['signs_of_hunger'] as $sign)
                                <li class="flex items-center gap-2 text-xs text-gray-600 dark:text-gray-400">
                                    <span class="w-1 h-1 rounded-full bg-slate-400"></span>
                                    {{ $sign }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Today's Activities -->
                @if(!empty($devInfo['activities']))
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Bugunku Aktiviteler</h3>
                    <div class="space-y-2">
                        @foreach($devInfo['activities'] as $activity)
                        <label class="flex items-center gap-3 p-2.5 rounded-lg bg-gray-50 dark:bg-gray-800/50 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-slate-600 focus:ring-slate-500">
                            <span class="text-xs text-gray-700 dark:text-gray-300">{{ $activity }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Tips -->
                @if(!empty($devInfo['tips']))
                <div class="bg-slate-50 dark:bg-slate-800/40 rounded-2xl border border-slate-200 dark:border-slate-700 p-5">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200 mb-3">Gunun Ipuclari</h3>
                    <div class="space-y-2">
                        @foreach($devInfo['tips'] as $tip)
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
                            <p class="text-xs text-slate-600 dark:text-slate-300">{{ $tip }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    @endif
</x-app-layout>
