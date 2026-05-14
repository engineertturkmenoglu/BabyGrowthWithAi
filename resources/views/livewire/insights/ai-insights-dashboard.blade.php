<div>
    @if(!$baby)
        <div class="text-center py-12">
            <p class="text-slate-500 dark:text-stone-400">{{ __('messages.please_add_baby') }}</p>
        </div>
    @else
        <!-- Header Stats -->
        @if($analytics && $analytics['total_questions'] > 0)
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                <p class="text-2xl font-bold text-slate-900 dark:text-stone-50">{{ $analytics['total_questions'] }}</p>
                <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.total_questions') }}</p>
            </div>
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                <p class="text-2xl font-bold text-slate-900 dark:text-stone-50">{{ count($analytics['category_distribution']) }}</p>
                <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.different_topics') }}</p>
            </div>
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                @php
                    $highConcernCount = ($analytics['concern_distribution'][3] ?? 0) + ($analytics['concern_distribution'][4] ?? 0) + ($analytics['concern_distribution'][5] ?? 0);
                @endphp
                <p class="text-2xl font-bold {{ $highConcernCount > 0 ? 'text-slate-800 dark:text-slate-200' : 'text-slate-600 dark:text-slate-400' }}">{{ $highConcernCount }}</p>
                <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.concern_topics') }}</p>
            </div>
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                @php $topCategory = array_key_first($analytics['category_distribution']); @endphp
                <p class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    {{ [
                        'sleep' => __('messages.cat_sleep'), 'feeding' => __('messages.cat_feeding'), 'health' => __('messages.cat_health'),
                        'development' => __('messages.cat_development'), 'behavior' => __('messages.cat_behavior'), 'crying' => __('messages.cat_crying'),
                        'growth' => __('messages.cat_growth'), 'general' => __('messages.cat_general')
                    ][$topCategory] ?? '-' }}
                </p>
                <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.most_asked') }}</p>
            </div>
        </div>

        <!-- Category Distribution Chart (visual bars) -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.topic_distribution') }}</h3>
            </div>
            <div class="p-5">
                @php
                    $categoryLabels = [
                        'sleep' => ['label' => __('messages.cat_sleep'), 'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z', 'color' => 'slate'],
                        'feeding' => ['label' => __('messages.cat_feeding'), 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z', 'color' => 'slate'],
                        'health' => ['label' => __('messages.cat_health'), 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z', 'color' => 'slate'],
                        'development' => ['label' => __('messages.cat_development'), 'icon' => 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5', 'color' => 'slate'],
                        'behavior' => ['label' => __('messages.cat_behavior'), 'icon' => 'M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z', 'color' => 'slate'],
                        'crying' => ['label' => __('messages.cat_crying'), 'icon' => 'M15.182 16.318A4.486 4.486 0 0012.016 15a4.486 4.486 0 00-3.198 1.318M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z', 'color' => 'slate'],
                        'growth' => ['label' => __('messages.cat_growth'), 'icon' => 'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941', 'color' => 'slate'],
                        'general' => ['label' => __('messages.cat_general'), 'icon' => 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z', 'color' => 'slate'],
                    ];
                    $maxVal = max(array_values($analytics['category_distribution']));
                @endphp
                <div class="space-y-3">
                    @foreach($analytics['category_distribution'] as $cat => $count)
                    @php
                        $info = $categoryLabels[$cat] ?? ['label' => $cat, 'icon' => '', 'color' => 'gray'];
                        $pct = $maxVal > 0 ? round(($count / $maxVal) * 100) : 0;
                        $barTone = match ($info['color'] ?? 'slate') {
                            'gray' => ['icon' => 'text-stone-500', 'fill' => 'bg-stone-500'],
                            default => ['icon' => 'text-slate-500', 'fill' => 'bg-slate-600'],
                        };
                    @endphp
                    <div class="flex items-center gap-3">
                        <div class="w-24 flex items-center gap-2">
                            <svg class="w-4 h-4 {{ $barTone['icon'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $info['icon'] }}" /></svg>
                            <span class="text-xs font-medium text-slate-700 dark:text-stone-300 whitespace-nowrap">{{ $info['label'] }}</span>
                        </div>
                        <div class="flex-1 h-6 bg-stone-100 dark:bg-stone-800/55 rounded-lg overflow-hidden">
                            <div class="h-full {{ $barTone['fill'] }} rounded-lg flex items-center justify-end pr-2 transition-all" style="width: {{ $pct }}%">
                                @if($pct > 15)
                                <span class="text-[10px] font-bold text-white">{{ $count }}</span>
                                @endif
                            </div>
                        </div>
                        @if($pct <= 15)
                        <span class="text-xs text-slate-500 dark:text-stone-400 w-6 text-right">{{ $count }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Popular Tags -->
        @if(!empty($analytics['top_tags']))
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.keywords_tags') }}</h3>
            </div>
            <div class="p-5 flex flex-wrap gap-2">
                @foreach($analytics['top_tags'] as $tag => $count)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-medium border border-slate-200 dark:border-slate-600">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5l-3.9 19.5m-2.1-19.5l-3.9 19.5" /></svg>
                    {{ str_replace('_', ' ', $tag) }}
                    <span class="inline-flex items-center justify-center w-4 h-4 text-[9px] bg-slate-200 dark:bg-slate-600 text-slate-800 dark:text-slate-100 rounded-full">{{ $count }}</span>
                </span>
                @endforeach
            </div>
        </div>
        @endif
        @endif

        <!-- Filter & List -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <div class="px-4 sm:px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-3">{{ __('messages.question_history') }}</h3>

                {{-- Category filter (horizontal scroll with edge fade hint) --}}
                <div class="relative -mx-4 sm:mx-0 mb-2">
                    <div class="scroll-snap-x scrollbar-hide flex gap-1.5 overflow-x-auto px-4 sm:px-0 py-1 scroll-pl-4 sm:scroll-pl-0">
                        @foreach(['all' => __('messages.all'), 'sleep' => __('messages.cat_sleep'), 'feeding' => __('messages.cat_feeding'), 'health' => __('messages.cat_health'), 'development' => __('messages.cat_development'), 'behavior' => __('messages.cat_behavior'), 'growth' => __('messages.cat_growth')] as $cat => $label)
                        <button type="button" wire:click="setCategory('{{ $cat }}')"
                            class="shrink-0 snap-start px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap border {{ $filterCategory === $cat ? 'bg-slate-200 dark:bg-slate-700 text-slate-900 dark:text-stone-50 border-slate-300/70 dark:border-slate-600' : 'border-transparent text-slate-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700/55' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                    {{-- Scroll-hint gradient on the right (mobile only) --}}
                    <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-white to-transparent dark:from-stone-800 sm:hidden"></div>
                </div>

                {{-- Days filter --}}
                <div class="flex gap-1.5">
                    @foreach([7 => '7g', 14 => '14g', 30 => '30g', 90 => '90g'] as $d => $label)
                    <button type="button" wire:click="setDays({{ $d }})"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ $filterDays === $d ? 'bg-stone-200 dark:bg-stone-700 text-slate-800 dark:text-stone-100' : 'text-slate-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700/55' }}">
                        {{ $label }}
                    </button>
                    @endforeach
                </div>
            </div>
            <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                @forelse($insights as $insight)
                @php
                    $concernBg = match(true) {
                        $insight->concern_level >= 4 => 'bg-red-50 dark:bg-red-950/10',
                        $insight->concern_level === 3 => 'bg-amber-50 dark:bg-amber-950/10',
                        default => '',
                    };
                @endphp
                <div class="px-5 py-4 {{ $concernBg }}">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2 py-0.5 bg-slate-100 dark:bg-slate-800/70 text-slate-800 dark:text-slate-100 rounded text-[10px] font-semibold uppercase tracking-wide">
                                {{ $insight->getCategoryLabel() }}
                            </span>
                            @if($insight->subcategory)
                            <span class="text-[10px] text-slate-400 dark:text-stone-500">{{ str_replace('_', ' ', $insight->subcategory) }}</span>
                            @endif
                            @if($insight->concern_level >= 3)
                            <span class="inline-flex items-center gap-0.5 text-[10px] font-medium {{ $insight->concern_level >= 4 ? 'text-red-600 dark:text-red-400' : 'text-amber-600 dark:text-amber-400' }}">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                                {{ $insight->getConcernLabel() }}
                            </span>
                            @endif
                        </div>
                        <span class="text-[10px] text-slate-400 dark:text-stone-500 whitespace-nowrap">{{ $insight->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-slate-900 dark:text-stone-50 mb-1">{{ $insight->question_summary }}</p>
                    @if($insight->ai_recommendation)
                    <p class="text-xs text-slate-500 dark:text-stone-400 line-clamp-2">{{ \Str::limit($insight->ai_recommendation, 200) }}</p>
                    @endif
                    @if($insight->tags && count($insight->tags) > 1)
                    <div class="flex flex-wrap gap-1 mt-2">
                        @foreach(array_slice($insight->tags, 1, 5) as $tag)
                        <span class="text-[10px] px-1.5 py-0.5 bg-stone-100 dark:bg-stone-800/55 text-slate-500 dark:text-stone-400 rounded">#{{ str_replace('_', ' ', $tag) }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
                @empty
                <div class="text-center py-12">
                    <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                    <p class="text-slate-500 dark:text-stone-400 text-sm">{{ __('messages.no_ai_questions_yet') }}</p>
                    <p class="text-slate-400 dark:text-stone-500 text-xs mt-1">{{ __('messages.ai_questions_hint') }}</p>
                </div>
                @endforelse
            </div>

            @if($insights instanceof \Illuminate\Pagination\LengthAwarePaginator && $insights->hasPages())
            <div class="px-5 py-3 border-t border-stone-200/90 dark:border-stone-700/75">
                {{ $insights->links() }}
            </div>
            @endif
        </div>
    @endif
</div>
