<div>
    @if(!$baby)
        <div class="text-center py-12">
            <p class="text-slate-500 dark:text-stone-400">{{ __('messages.please_add_baby') }}</p>
        </div>
    @else
        <!-- Weekly Summary Cards -->
        @if($weeklySummary)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            @php
                $summaryItems = [
                    ['key' => 'sleep', 'label' => __('messages.weekly_sleep'), 'unit' => __('messages.hours_abbr'), 'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z', 'color' => 'slate'],
                    ['key' => 'feeding', 'label' => __('messages.weekly_feeding'), 'unit' => __('messages.times_unit'), 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z', 'color' => 'slate'],
                    ['key' => 'diaper', 'label' => __('messages.weekly_diaper'), 'unit' => __('messages.pieces_unit'), 'icon' => 'M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z', 'color' => 'slate'],
                ];
            @endphp
            @foreach($summaryItems as $item)
            @php $data = $weeklySummary[$item['key']]; @endphp
            <div class="p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" /></svg>
                        </div>
                        <span class="text-sm text-slate-500 dark:text-stone-400">{{ $item['label'] }}</span>
                    </div>
                    @if($data['change'] != 0)
                    <span class="text-xs font-medium {{ $data['change'] > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                        {{ $data['change'] > 0 ? '+' : '' }}{{ $data['change'] }}%
                    </span>
                    @endif
                </div>
                <p class="text-2xl font-bold text-slate-900 dark:text-stone-50">{{ $data['this_week'] }} <span class="text-sm font-normal text-slate-400 dark:text-stone-500">{{ $item['unit'] }}</span></p>
                <p class="text-xs text-slate-500 dark:text-stone-400 mt-1">{{ __('messages.last_week') }}: {{ $data['last_week'] }} {{ $item['unit'] }}</p>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Growth Summary -->
        @if($growthSummary)
        <div class="mb-6 p-5 bg-slate-50 dark:bg-slate-800/40 rounded-2xl border border-slate-200 dark:border-slate-700">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100 mb-3">{{ __('messages.last_growth_measurement') }} ({{ $growthSummary['date'] }})</h3>
            <div class="grid grid-cols-3 gap-4">
                @if(isset($growthSummary['weight']))
                <div>
                    <p class="text-lg font-bold text-slate-900 dark:text-stone-50">{{ $growthSummary['weight']['value'] }} kg</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $growthSummary['weight']['percentile'] }}</p>
                </div>
                @endif
                @if(isset($growthSummary['height']))
                <div>
                    <p class="text-lg font-bold text-slate-900 dark:text-stone-50">{{ $growthSummary['height']['value'] }} cm</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $growthSummary['height']['percentile'] }}</p>
                </div>
                @endif
                @if(isset($growthSummary['head']))
                <div>
                    <p class="text-lg font-bold text-slate-900 dark:text-stone-50">{{ $growthSummary['head']['value'] }} cm</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $growthSummary['head']['percentile'] }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Chart Section -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex gap-2 overflow-x-auto">
                        @foreach(['sleep' => __('messages.sleep'), 'feeding' => __('messages.feeding'), 'diaper' => __('messages.diaper'), 'temperature' => __('messages.temperature')] as $chart => $label)
                        <button type="button" wire:click="setChart('{{ $chart }}')"
                            class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap border border-transparent {{ $activeChart === $chart ? 'bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-stone-50 border-slate-300/60 dark:border-slate-600' : 'text-slate-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700/55' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                    @if($activeChart !== 'temperature')
                    <div class="flex gap-1">
                        @foreach([7 => '7g', 14 => '14g', 30 => '30g'] as $d => $label)
                        <button type="button" wire:click="setDays({{ $d }})"
                            class="px-2.5 py-1 text-xs font-medium rounded transition-colors {{ $days === $d ? 'bg-stone-200 dark:bg-stone-700 text-slate-800 dark:text-stone-100' : 'text-slate-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700/55' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            <div class="p-5">
                @if($chartData && !empty($chartData['labels']))
                <div class="w-full min-w-0 max-w-full h-[250px] sm:h-[300px]"
                     x-data="analyticsChart()"
                     x-init="initChart(@js($chartData), '{{ $activeChart }}')"
                     wire:key="analytics-chart-{{ $activeChart }}-{{ $days }}">
                    <canvas x-ref="analyticsCanvas"></canvas>
                </div>
                <!-- Legend -->
                <div class="mt-3 flex flex-wrap gap-4">
                    @foreach($chartData['datasets'] as $ds)
                    <span class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-stone-400">
                        <span class="w-3 h-3 rounded-full" style="background: {{ $ds['color'] }}"></span>
                        {{ $ds['label'] }}
                    </span>
                    @endforeach
                </div>
                @else
                <div class="text-center py-12 text-slate-500 dark:text-stone-400 text-sm">
                    {{ __('messages.no_data_for_period') }}
                </div>
                @endif
            </div>
        </div>

        <!-- AI Insights Section -->
        @if($aiAnalytics && $aiAnalytics['total_questions'] > 0)
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-slate-700 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.ai_coach_analysis') }}</h3>
                        <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.questions_asked_in_days', ['count' => $aiAnalytics['total_questions'], 'days' => $days]) }}</p>
                    </div>
                </div>
            </div>
            <div class="p-5">
                <!-- Category Distribution -->
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-slate-700 dark:text-stone-300 mb-3">{{ __('messages.most_asked_topics') }}</h4>
                    <div class="space-y-2">
                        @php
                            $categoryColors = [
                                'sleep' => ['bg' => 'bg-slate-600', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                                'feeding' => ['bg' => 'bg-slate-500', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                                'health' => ['bg' => 'bg-slate-700', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                                'development' => ['bg' => 'bg-slate-500', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                                'behavior' => ['bg' => 'bg-slate-600', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                                'crying' => ['bg' => 'bg-slate-500', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                                'growth' => ['bg' => 'bg-slate-600', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                                'general' => ['bg' => 'bg-slate-400', 'light' => 'bg-slate-100 dark:bg-slate-800/50'],
                            ];
                            $categoryLabels = [
                                'sleep' => __('messages.cat_sleep'), 'feeding' => __('messages.cat_feeding'), 'health' => __('messages.cat_health'),
                                'development' => __('messages.cat_development'), 'behavior' => __('messages.cat_behavior'), 'crying' => __('messages.cat_crying'),
                                'growth' => __('messages.cat_growth'), 'general' => __('messages.cat_general'),
                            ];
                            $maxCount = max(array_values($aiAnalytics['category_distribution']));
                        @endphp
                        @foreach($aiAnalytics['category_distribution'] as $cat => $count)
                        @php
                            $percentage = $maxCount > 0 ? round(($count / $maxCount) * 100) : 0;
                            $color = $categoryColors[$cat] ?? $categoryColors['general'];
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-medium text-slate-600 dark:text-stone-400">{{ $categoryLabels[$cat] ?? $cat }}</span>
                                <span class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.question_count', ['count' => $count]) }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full {{ $color['light'] }}">
                                <div class="{{ $color['bg'] }} h-2 rounded-full transition-all" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Popular Tags -->
                @if(!empty($aiAnalytics['top_tags']))
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-slate-700 dark:text-stone-300 mb-3">{{ __('messages.frequent_topics') }}</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($aiAnalytics['top_tags'] as $tag => $count)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-stone-100 dark:bg-stone-800/55 text-slate-700 dark:text-stone-300 rounded-full text-xs">
                            #{{ str_replace('_', ' ', $tag) }}
                            <span class="text-slate-400 dark:text-stone-500 text-[10px]">{{ $count }}</span>
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Concern Level Distribution -->
                @php
                    $concernLabels = [1 => __('messages.concern_info'), 2 => __('messages.concern_mild'), 3 => __('messages.concern_moderate'), 4 => __('messages.concern_attention'), 5 => __('messages.concern_urgent')];
                @endphp
                @if(!empty($aiAnalytics['concern_distribution']))
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-slate-700 dark:text-stone-300 mb-3">Endise Dagilimi</h4>
                    <div class="flex gap-2 flex-wrap">
                        @foreach($aiAnalytics['concern_distribution'] as $level => $count)
                        @php
                            $concernChip = match ((int) $level) {
                                1 => ['box' => 'bg-emerald-50 dark:bg-emerald-950/25 border-emerald-200 dark:border-emerald-800', 'dot' => 'bg-emerald-500', 'label' => 'text-emerald-900 dark:text-emerald-100', 'count' => 'text-emerald-700 dark:text-emerald-300'],
                                2 => ['box' => 'bg-blue-50 dark:bg-blue-950/25 border-blue-200 dark:border-blue-800', 'dot' => 'bg-blue-500', 'label' => 'text-blue-900 dark:text-blue-100', 'count' => 'text-blue-700 dark:text-blue-300'],
                                3 => ['box' => 'bg-amber-50 dark:bg-amber-950/25 border-amber-200 dark:border-amber-800', 'dot' => 'bg-amber-500', 'label' => 'text-amber-950 dark:text-amber-100', 'count' => 'text-amber-800 dark:text-amber-300'],
                                4 => ['box' => 'bg-orange-50 dark:bg-orange-950/25 border-orange-200 dark:border-orange-800', 'dot' => 'bg-orange-500', 'label' => 'text-orange-950 dark:text-orange-100', 'count' => 'text-orange-800 dark:text-orange-300'],
                                5 => ['box' => 'bg-red-50 dark:bg-red-950/25 border-red-200 dark:border-red-800', 'dot' => 'bg-red-500', 'label' => 'text-red-950 dark:text-red-100', 'count' => 'text-red-800 dark:text-red-300'],
                                default => ['box' => 'bg-stone-100 dark:bg-stone-800 border-stone-200 dark:border-stone-600', 'dot' => 'bg-stone-500', 'label' => 'text-stone-800 dark:text-stone-200', 'count' => 'text-stone-600 dark:text-stone-400'],
                            };
                        @endphp
                        <div class="flex items-center gap-1.5 px-3 py-2 border rounded-xl {{ $concernChip['box'] }}">
                            <span class="w-2 h-2 rounded-full shrink-0 {{ $concernChip['dot'] }}"></span>
                            <span class="text-xs font-medium {{ $concernChip['label'] }}">{{ $concernLabels[$level] ?? __('messages.other') }}</span>
                            <span class="text-xs {{ $concernChip['count'] }}">({{ $count }})</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- High Concern Items -->
                @if($aiAnalytics['high_concern']->isNotEmpty())
                <div>
                    <h4 class="text-sm font-medium text-red-600 dark:text-red-400 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                        {{ __('messages.attention_required_topics') }}
                    </h4>
                    <div class="space-y-2">
                        @foreach($aiAnalytics['high_concern'] as $insight)
                        <div class="p-3 bg-red-50 dark:bg-red-950/20 border border-red-200 dark:border-red-800/50 rounded-xl">
                            <div class="flex items-start justify-between mb-1">
                                <span class="text-xs font-semibold text-red-700 dark:text-red-300">{{ $insight->getCategoryLabel() }}@if($insight->subcategory) / {{ str_replace('_', ' ', $insight->subcategory) }}@endif</span>
                                <span class="text-[10px] text-red-400">{{ $insight->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-red-900 dark:text-red-100">{{ $insight->question_summary }}</p>
                            @if($insight->ai_recommendation)
                            <p class="text-xs text-red-600 dark:text-red-400 mt-1 line-clamp-2">{{ \Str::limit($insight->ai_recommendation, 150) }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Print Button -->
        <div class="flex justify-end">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-stone-100 dark:bg-stone-800/55 text-slate-700 dark:text-stone-300 rounded-lg text-sm font-medium hover:bg-stone-200 dark:hover:bg-stone-700 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" /></svg>
                {{ __('messages.print_pdf') }}
            </button>
        </div>
    @endif
</div>

@script
<script>
    Alpine.data('analyticsChart', () => ({
        chart: null,
        initChart(chartData, chartType) {
            if (!chartData || !chartData.labels || chartData.labels.length === 0) return;
            this.renderChart(chartData, chartType);
        },
        renderChart(data, chartType) {
            const ctx = this.$refs.analyticsCanvas;
            if (!ctx) return;

            if (this.chart) this.chart.destroy();

            if (typeof Chart === 'undefined') {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
                script.onload = () => this.buildChart(ctx, data, chartType);
                document.head.appendChild(script);
            } else {
                this.buildChart(ctx, data, chartType);
            }
        },
        buildChart(ctx, data, chartType) {
            const isBar = ['feeding', 'diaper'].includes(chartType);

            const datasets = data.datasets.map((ds, i) => ({
                label: ds.label,
                data: ds.data,
                borderColor: ds.color,
                backgroundColor: isBar ? ds.color.replace('rgb', 'rgba').replace(')', ',0.7)') : ds.color.replace('rgb', 'rgba').replace(')', ',0.1)'),
                borderWidth: isBar ? 0 : 2,
                fill: !isBar,
                tension: 0.4,
                pointRadius: isBar ? 0 : 3,
                pointHoverRadius: isBar ? 0 : 5,
            }));

            this.chart = new Chart(ctx, {
                type: isBar ? 'bar' : 'line',
                data: {
                    labels: data.labels,
                    datasets: datasets,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true },
                    }
                }
            });
        }
    }));
</script>
@endscript
