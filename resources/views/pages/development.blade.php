<x-app-layout>
    <x-slot name="header">Gelisim Takvimi</x-slot>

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
            <p class="text-gray-500 dark:text-gray-400 mb-4">Gelisim takvimini gormek icin bebek ekleyin.</p>
            <a href="{{ route('babies.index') }}" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700">{{ __('messages.add_baby') }}</a>
        </div>
    @else
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-3 mb-1">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $baby->name }} - Gelisim Takvimi</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300">{{ $devInfo['age_short'] }}</span>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $devInfo['label'] }} - Ay ay gelisim takibi</p>
        </div>

        <!-- Month Progress Bar -->
        <div class="mb-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-gray-900 dark:text-white">Gelisim Yolculugu</span>
                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $devInfo['age_short'] }} / 12 ay</span>
            </div>
            <div class="flex gap-1">
                @for($i = 0; $i <= 12; $i++)
                <div class="flex-1 h-3 rounded-full {{ $i < $currentMonth ? 'bg-emerald-400' : ($i == $currentMonth ? 'bg-indigo-500' : 'bg-gray-200 dark:bg-gray-700') }}"></div>
                @endfor
            </div>
            <div class="flex justify-between mt-2">
                <span class="text-xs text-gray-400">Dogum</span>
                <span class="text-xs text-gray-400">12 ay</span>
            </div>
        </div>

        <!-- Current Month Detail -->
        @php $currentData = $allMonths[$currentMonth] ?? []; @endphp
        @if(!empty($currentData))
        <div class="mb-6 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl text-white shadow-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold">{{ $currentData['label'] ?? '' }}</h2>
                    <p class="text-indigo-100 text-sm mt-1">Suanki donem - {{ $devInfo['age_short'] }}</p>
                </div>
                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20 text-2xl font-bold">
                    {{ $currentMonth }}
                </div>
            </div>

            <!-- Development Grid -->
            <div class="grid gap-3 sm:grid-cols-2 mt-4">
                @php
                    $categories = [
                        ['key' => 'motor', 'label' => 'Motor Gelisim', 'emoji' => '💪'],
                        ['key' => 'cognitive', 'label' => 'Bilissel Gelisim', 'emoji' => '🧠'],
                        ['key' => 'social', 'label' => 'Sosyal Gelisim', 'emoji' => '❤️'],
                        ['key' => 'language', 'label' => 'Dil Gelisimi', 'emoji' => '🗣️'],
                    ];
                @endphp
                @foreach($categories as $cat)
                    @php $items = $currentData['development'][$cat['key']] ?? []; @endphp
                    <div class="p-4 rounded-xl bg-white/10 backdrop-blur-sm">
                        <h4 class="text-sm font-semibold mb-2">{{ $cat['label'] }}</h4>
                        <ul class="space-y-1.5">
                            @foreach($items as $item)
                            <li class="flex items-start gap-2 text-xs text-white/90">
                                <span class="w-1.5 h-1.5 rounded-full bg-white/60 shrink-0 mt-1"></span>
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <!-- Milestones -->
            @if(!empty($currentData['milestones']))
            <div class="mt-4 p-4 rounded-xl bg-white/10 backdrop-blur-sm">
                <h4 class="text-sm font-semibold mb-3">Hedef Kilometre Taslari</h4>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach($currentData['milestones'] as $ms)
                    <label class="flex items-center gap-2 text-xs cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 rounded border-white/30 bg-white/10 text-emerald-400 focus:ring-emerald-400">
                        <span>{{ $ms['text'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endif

        <!-- All Months Timeline -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Tum Aylar</h2>
        <div class="space-y-4">
            @foreach($allMonths as $monthIdx => $monthData)
            @php
                $isPast = $monthIdx < $currentMonth;
                $isCurrent = $monthIdx == $currentMonth;
                $isFuture = $monthIdx > $currentMonth;
            @endphp
            <div class="bg-white dark:bg-gray-900 rounded-2xl border {{ $isCurrent ? 'border-indigo-300 dark:border-indigo-700 ring-2 ring-indigo-100 dark:ring-indigo-900' : 'border-gray-200 dark:border-gray-800' }} shadow-sm overflow-hidden" x-data="{ open: {{ $isCurrent ? 'true' : 'false' }} }">
                <!-- Month Header -->
                <button @click="open = !open" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl text-sm font-bold
                            {{ $isPast ? 'bg-emerald-100 dark:bg-emerald-900 text-emerald-600 dark:text-emerald-400' : ($isCurrent ? 'bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400' : 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500') }}">
                            @if($isPast)
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            @else
                                {{ $monthIdx }}
                            @endif
                        </div>
                        <div class="text-left">
                            <h3 class="text-sm font-semibold {{ $isFuture ? 'text-gray-400 dark:text-gray-500' : 'text-gray-900 dark:text-white' }}">{{ $monthData['label'] }}</h3>
                            @if($isCurrent)
                                <span class="text-xs text-indigo-600 dark:text-indigo-400 font-medium">Suanki donem</span>
                            @elseif($isPast)
                                <span class="text-xs text-emerald-600 dark:text-emerald-400">Tamamlandi</span>
                            @else
                                <span class="text-xs text-gray-400 dark:text-gray-500">Yaklasan</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                </button>

                <!-- Month Detail -->
                <div x-show="open" x-collapse>
                    <div class="px-4 pb-4 space-y-4">
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="text-center p-3 rounded-xl bg-indigo-50 dark:bg-indigo-950/30">
                                <p class="text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ $monthData['sleep']['total_hours'] ?? '-' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">saat uyku</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-amber-50 dark:bg-amber-950/30">
                                <p class="text-sm font-bold text-amber-600 dark:text-amber-400">{{ $monthData['sleep']['nap_count'] ?? '-' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gunduz uykusu</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/30">
                                <p class="text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ ($monthData['sleep']['wake_window_min'] ?? 0) }}-{{ ($monthData['sleep']['wake_window_max'] ?? 0) }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">dk uyaniklik</p>
                            </div>
                        </div>

                        <!-- Milestones -->
                        @if(!empty($monthData['milestones']))
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Kilometre Taslari</h4>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach($monthData['milestones'] as $ms)
                                <div class="flex items-center gap-2 p-2.5 rounded-lg bg-gray-50 dark:bg-gray-800/50 text-xs text-gray-700 dark:text-gray-300">
                                    @php
                                        $catColor = match($ms['category'] ?? '') {
                                            'motor' => 'blue',
                                            'cognitive' => 'purple',
                                            'social' => 'pink',
                                            'language' => 'amber',
                                            'feeding' => 'orange',
                                            default => 'gray',
                                        };
                                    @endphp
                                    <span class="w-2 h-2 rounded-full bg-{{ $catColor }}-400 shrink-0"></span>
                                    {{ $ms['text'] }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Feeding -->
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Beslenme</h4>
                            <div class="p-3 rounded-lg bg-orange-50 dark:bg-orange-950/30 border border-orange-100 dark:border-orange-900/50">
                                <p class="text-xs font-medium text-orange-800 dark:text-orange-300">{{ $monthData['feeding']['type'] ?? '' }}</p>
                                <p class="text-xs text-orange-700 dark:text-orange-400 mt-1">{{ $monthData['feeding']['frequency'] ?? '' }}</p>
                                <p class="text-xs text-orange-600 dark:text-orange-500 mt-1">{{ $monthData['feeding']['notes'] ?? '' }}</p>
                            </div>
                        </div>

                        <!-- Activities -->
                        @if(!empty($monthData['activities']))
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Aktiviteler</h4>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($monthData['activities'] as $act)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs bg-violet-50 dark:bg-violet-950/30 text-violet-700 dark:text-violet-400 border border-violet-100 dark:border-violet-900/50">{{ $act }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Warnings -->
                        @if(!empty($monthData['warnings']))
                        <div>
                            <h4 class="text-xs font-semibold text-red-700 dark:text-red-300 mb-2 uppercase tracking-wider">Dikkat</h4>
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
                            <h4 class="text-xs font-semibold text-blue-700 dark:text-blue-300 mb-2 uppercase tracking-wider">Doktor & Asilar</h4>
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
