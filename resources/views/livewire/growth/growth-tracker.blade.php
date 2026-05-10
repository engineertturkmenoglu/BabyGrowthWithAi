<div>
    @if(!$baby)
        <div class="text-center py-12">
            <p class="text-slate-500 dark:text-stone-400">{{ __('messages.please_add_baby') }}</p>
            <a href="{{ route('babies.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-slate-700 text-white rounded-lg text-sm font-medium hover:bg-slate-800">{{ __('messages.add_baby') }}</a>
        </div>
    @else
        <!-- Latest Summary -->
        @if($summary)
        <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            @if(isset($summary['weight']))
            <div class="p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 ring-1 ring-slate-200/80 dark:ring-slate-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z" /></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.weight') }}</p>
                        <p class="text-xl font-bold text-slate-900 dark:text-stone-50">{{ $summary['weight']['value'] }} kg</p>
                    </div>
                </div>
                <p class="text-xs font-medium text-slate-600 dark:text-slate-400">{{ __('messages.percentile') }}: {{ $summary['weight']['percentile'] }}</p>
            </div>
            @endif

            @if(isset($summary['height']))
            <div class="p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 ring-1 ring-slate-200/80 dark:ring-slate-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21" /></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.height') }}</p>
                        <p class="text-xl font-bold text-slate-900 dark:text-stone-50">{{ $summary['height']['value'] }} cm</p>
                    </div>
                </div>
                <p class="text-xs font-medium text-green-600 dark:text-green-400">{{ __('messages.percentile') }}: {{ $summary['height']['percentile'] }}</p>
            </div>
            @endif

            @if(isset($summary['head']))
            <div class="p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 ring-1 ring-slate-200/80 dark:ring-slate-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.head_circumference') }}</p>
                        <p class="text-xl font-bold text-slate-900 dark:text-stone-50">{{ $summary['head']['value'] }} cm</p>
                    </div>
                </div>
                <p class="text-xs font-medium text-slate-600 dark:text-slate-400">{{ __('messages.percentile') }}: {{ $summary['head']['percentile'] }}</p>
            </div>
            @endif
        </div>
        @endif

        <!-- Growth Chart -->
        <div class="mb-6 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <div class="px-4 sm:px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50 shrink-0">{{ __('messages.growth_chart_who') }}</h3>
                    <div class="flex gap-2 overflow-x-auto pb-1 sm:pb-0 -mx-1 px-1 sm:mx-0 sm:px-0">
                        @foreach(['weight' => __('messages.weight'), 'height' => __('messages.height'), 'head_circumference' => __('messages.head_abbr')] as $key => $label)
                        <button type="button" wire:click="setChart('{{ $key }}')"
                            class="shrink-0 px-3 py-1.5 text-xs font-medium rounded-lg transition-colors border border-transparent {{ $activeChart === $key ? 'bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-stone-50 border-slate-300/60 dark:border-slate-600' : 'text-slate-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700/55' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="p-5">
                <div class="relative w-full min-w-0 max-w-full h-[280px] sm:h-[350px]"
                     x-data="growthChart()"
                     x-init="initChart(@js($chartData))"
                     @chart-changed.window="updateChart($event.detail)"
                     @record-saved.window="$wire.$refresh()"
                     wire:key="chart-{{ $activeChart }}">
                    <canvas x-ref="chartCanvas"></canvas>
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-slate-500 dark:text-stone-400">
                    <span class="flex items-center gap-1"><span class="w-3 h-0.5 bg-gray-300 rounded"></span>{{ __('messages.p3_p97_range') }}</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-0.5 bg-slate-400 rounded"></span>{{ __('messages.p50_average') }}</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 bg-slate-700 rounded-full"></span>{{ __('messages.your_baby') }}</span>
                </div>
            </div>
        </div>

        <!-- Add Record Button -->
        <div class="flex justify-end mb-4">
            <button wire:click="$toggle('showForm')" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                {{ __('messages.add_measurement') }}
            </button>
        </div>

        <!-- Add Record Form -->
        @if($showForm)
        <div class="mb-6 p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <h4 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-4">{{ __('messages.new_measurement') }}</h4>
            <form wire:submit="saveRecord" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.date') }}</label>
                        <input type="date" wire:model="measuredAt" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.weight_kg') }}</label>
                        <input type="number" wire:model="weightKg" step="0.01" min="0" max="30" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="3.50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.height_cm') }}</label>
                        <input type="number" wire:model="heightCm" step="0.1" min="0" max="120" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="50.0">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.head_circumference_cm') }}</label>
                        <input type="number" wire:model="headCircumferenceCm" step="0.1" min="0" max="60" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="34.5">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_notes') }}</label>
                    <textarea wire:model="notes" rows="2" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="{{ __('messages.doctor_notes_placeholder') }}"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium">{{ __('messages.save') }}</button>
                    <button type="button" wire:click="$set('showForm', false)" class="px-4 py-2 bg-stone-100 dark:bg-stone-800/55 text-slate-700 dark:text-stone-300 rounded-lg text-sm font-medium hover:bg-stone-200 dark:hover:bg-stone-700">{{ __('messages.cancel') }}</button>
                </div>
            </form>
        </div>
        @endif

        <!-- Records Table -->
        <!-- Growth Predictions -->
        @if($predictions)
        <div class="bg-slate-50 dark:bg-slate-800/30 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" /></svg>
                    <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100">{{ __('messages.growth_prediction_6m') }}</h3>
                </div>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach(['weight' => __('messages.weight'), 'height' => __('messages.height'), 'head' => __('messages.head_circumference')] as $key => $label)
                    @if(isset($predictions[$key]))
                    @php $p = $predictions[$key]; @endphp
                    <div class="p-4 bg-white dark:bg-stone-800/80 rounded-xl border border-slate-200 dark:border-slate-700">
                        <p class="text-xs text-slate-600 dark:text-slate-400 font-medium mb-1">{{ $label }}</p>
                        <div class="flex items-end gap-2 mb-2">
                            <span class="text-lg font-bold text-slate-900 dark:text-stone-50">{{ $p['current_value'] }}</span>
                            <svg class="w-4 h-4 text-slate-400 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                            <span class="text-lg font-bold text-slate-700 dark:text-slate-200">{{ $p['six_month_estimate'] }}</span>
                            <span class="text-xs text-slate-500 dark:text-stone-400 mb-0.5">{{ $p['unit'] }}</span>
                        </div>
                        <p class="text-[10px] text-slate-400 dark:text-stone-500">{{ __('messages.monthly_increase') }}: {{ $p['growth_rate'] > 0 ? '+' : '' }}{{ round($p['growth_rate'], 2) }} {{ $p['unit'] }}</p>
                    </div>
                    @endif
                    @endforeach
                </div>
                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-3 text-center">{{ __('messages.growth_prediction_disclaimer') }}</p>
            </div>
        </div>
        @endif

        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.measurement_history') }}</h3>
            </div>
            @if($records->isEmpty())
                <div class="p-8 text-center text-slate-500 dark:text-stone-400 text-sm">{{ __('messages.no_measurement_records') }}</div>
            @else
                {{-- Mobil: Kart layout --}}
                <div class="sm:hidden divide-y divide-stone-100 dark:divide-stone-700/70">
                    @foreach($records as $record)
                    <div class="flex items-start justify-between gap-3 px-4 py-4">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-900 dark:text-stone-50">{{ $record->measured_at->format('d.m.Y') }}</p>
                            <div class="mt-1 flex flex-wrap gap-x-3 gap-y-0.5 text-xs text-gray-600 dark:text-gray-300">
                                <span>{{ $record->weight_kg ? $record->weight_kg . ' kg' : '-' }}</span>
                                <span>{{ $record->height_cm ? $record->height_cm . ' cm' : '-' }}</span>
                                <span>{{ $record->head_circumference_cm ? $record->head_circumference_cm . ' cm' : '-' }}</span>
                            </div>
                            @if($record->notes)
                            <p class="mt-1.5 text-xs text-slate-500 dark:text-stone-400 break-words">{{ $record->notes }}</p>
                            @endif
                        </div>
                        <button wire:click="deleteRecord({{ $record->id }})" wire:confirm="{{ __('messages.confirm_delete_record') }}" class="shrink-0 p-1.5 text-slate-400 dark:text-stone-500 hover:text-red-500 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        </button>
                    </div>
                    @endforeach
                </div>

                {{-- Masaustu: Tablo --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm min-w-[500px]">
                        <thead class="bg-stone-50 dark:bg-stone-800/40">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-stone-400 uppercase">{{ __('messages.date') }}</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-stone-400 uppercase">{{ __('messages.weight') }}</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-stone-400 uppercase">{{ __('messages.height') }}</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-stone-400 uppercase">{{ __('messages.head_circumference') }}</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 dark:text-stone-400 uppercase">{{ __('messages.sleep_notes') }}</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 dark:divide-stone-700/70">
                            @foreach($records as $record)
                            <tr>
                                <td class="px-5 py-3 text-slate-900 dark:text-stone-50 font-medium">{{ $record->measured_at->format('d.m.Y') }}</td>
                                <td class="px-5 py-3 text-gray-600 dark:text-gray-300">{{ $record->weight_kg ? $record->weight_kg . ' kg' : '-' }}</td>
                                <td class="px-5 py-3 text-gray-600 dark:text-gray-300">{{ $record->height_cm ? $record->height_cm . ' cm' : '-' }}</td>
                                <td class="px-5 py-3 text-gray-600 dark:text-gray-300">{{ $record->head_circumference_cm ? $record->head_circumference_cm . ' cm' : '-' }}</td>
                                <td class="px-5 py-3 text-slate-500 dark:text-stone-400 text-xs max-w-xs">{{ $record->notes ?? '-' }}</td>
                                <td class="px-5 py-3">
                                    <button wire:click="deleteRecord({{ $record->id }})" wire:confirm="{{ __('messages.confirm_delete_record') }}" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-red-500 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
</div>

@script
<script>
    Alpine.data('growthChart', () => ({
        chart: null,
        initChart(chartData) {
            if (!chartData) return;
            this.renderChart(chartData);
        },
        updateChart(detail) {
            // Chart will be re-rendered on Livewire refresh
        },
        renderChart(data) {
            const ctx = this.$refs.chartCanvas;
            if (!ctx) return;

            if (this.chart) {
                this.chart.destroy();
            }

            // Load Chart.js from CDN if not loaded
            if (typeof Chart === 'undefined') {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
                script.onload = () => this.buildChart(ctx, data);
                document.head.appendChild(script);
            } else {
                this.buildChart(ctx, data);
            }
        },
        buildChart(ctx, data) {
            const percentiles = data.percentiles;
            const babyData = data.babyData;
            const metric = data.metric;

            const yLabel = metric === 'weight' ? 'Kilo (kg)' : (metric === 'height' ? 'Boy (cm)' : 'Bas Cevresi (cm)');
            const colors = {
                p3: 'rgba(200,200,200,0.4)',
                p15: 'rgba(180,180,220,0.5)',
                p50: 'rgba(99,102,241,0.8)',
                p85: 'rgba(180,180,220,0.5)',
                p97: 'rgba(200,200,200,0.4)',
            };

            const datasets = [
                {
                    label: 'P97',
                    data: percentiles.percentiles['P97'],
                    borderColor: colors.p97,
                    borderWidth: 1,
                    borderDash: [5,5],
                    fill: false,
                    pointRadius: 0,
                    tension: 0.4,
                },
                {
                    label: 'P85',
                    data: percentiles.percentiles['P85'],
                    borderColor: colors.p85,
                    borderWidth: 1,
                    fill: '-1',
                    backgroundColor: 'rgba(200,200,220,0.1)',
                    pointRadius: 0,
                    tension: 0.4,
                },
                {
                    label: 'P50',
                    data: percentiles.percentiles['P50'],
                    borderColor: colors.p50,
                    borderWidth: 2,
                    fill: false,
                    pointRadius: 0,
                    tension: 0.4,
                },
                {
                    label: 'P15',
                    data: percentiles.percentiles['P15'],
                    borderColor: colors.p15,
                    borderWidth: 1,
                    fill: '+1',
                    backgroundColor: 'rgba(200,200,220,0.1)',
                    pointRadius: 0,
                    tension: 0.4,
                },
                {
                    label: 'P3',
                    data: percentiles.percentiles['P3'],
                    borderColor: colors.p3,
                    borderWidth: 1,
                    borderDash: [5,5],
                    fill: false,
                    pointRadius: 0,
                    tension: 0.4,
                },
            ];

            if (babyData.length > 0) {
                datasets.push({
                    label: 'Bebeginiz',
                    data: babyData,
                    borderColor: 'rgba(99,102,241,1)',
                    backgroundColor: 'rgba(99,102,241,1)',
                    borderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    showLine: true,
                    tension: 0.3,
                    parsing: {
                        xAxisKey: 'x',
                        yAxisKey: 'y',
                    },
                });
            }

            this.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: percentiles.labels,
                    datasets: datasets,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: (items) => 'Ay: ' + items[0].label,
                            }
                        }
                    },
                    scales: {
                        x: {
                            title: { display: true, text: 'Ay' },
                            grid: { display: false },
                        },
                        y: {
                            title: { display: true, text: yLabel },
                        }
                    }
                }
            });
        }
    }));
</script>
@endscript
