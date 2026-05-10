<div>
    @if(!$baby)
        <div class="rounded-3xl border border-dashed border-stone-300 dark:border-stone-600 bg-stone-50/80 dark:bg-stone-900/40 px-6 py-16 text-center">
            <p class="text-slate-600 dark:text-stone-300 font-medium">{{ __('messages.please_select_or_add_baby') }}</p>
            <a href="{{ route('babies.index') }}" class="mt-5 inline-flex items-center gap-2 min-h-11 px-6 rounded-full text-sm font-semibold text-white shadow-lg transition hover:opacity-95" style="background-color: rgb(51, 65, 85);">{{ __('messages.add_baby') }}</a>
        </div>
    @else
        <div class="space-y-8">
        <!-- Hizli baslat -->
        <section class="relative overflow-hidden rounded-3xl border border-stone-200/90 dark:border-stone-700/80 bg-white/90 dark:bg-stone-900/50 shadow-lg shadow-stone-900/[0.04] dark:shadow-none ring-1 ring-stone-100 dark:ring-stone-800">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-rose-200/80 dark:via-rose-500/30 to-transparent pointer-events-none"></div>
            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-slate-100 dark:bg-stone-800 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-600 dark:text-stone-400">{{ __('messages.quick_start') }}</span>
                        <h2 class="mt-2 text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-stone-50">{{ __('messages.record_feeding') }}</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-stone-400 max-w-xl">{{ __('messages.start_timer_or_manual') }}</p>
                    </div>
                </div>

            @if($isTimerRunning)
                <div class="rounded-2xl border border-slate-200/90 dark:border-slate-600/60 bg-gradient-to-b from-slate-50/90 to-white dark:from-slate-900/80 dark:to-stone-900/90 px-6 py-10 text-center" x-data="feedingTimer('{{ $timerStartedAt }}')" x-init="startTimer()">
                    <div class="inline-flex items-center gap-2.5 rounded-full bg-white/80 dark:bg-stone-800/80 px-4 py-2 text-sm font-medium text-slate-700 dark:text-stone-200 shadow-sm ring-1 ring-slate-200/80 dark:ring-stone-600 mb-6">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                        </span>
                        {{ match($type) { 'breast_left' => __('messages.breast_left'), 'breast_right' => __('messages.breast_right'), 'bottle' => __('messages.bottle'), 'solid' => __('messages.solid_food'), default => '' } }}
                        <span class="text-slate-500 dark:text-stone-400 font-normal">· {{ __('messages.ongoing') }}</span>
                    </div>
                    <p class="text-5xl sm:text-6xl font-bold tabular-nums tracking-tight text-slate-900 dark:text-stone-50 font-mono mb-8" x-text="display"></p>
                    <button type="button" wire:click="stopFeeding" class="inline-flex items-center justify-center min-h-12 px-8 rounded-2xl bg-red-500 hover:bg-red-600 text-white text-sm font-semibold shadow-lg shadow-red-500/25 ring-2 ring-red-400/30 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        {{ __('messages.stop_timer') }}
                    </button>
                </div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    {{-- Sol gogus --}}
                    <div class="flex flex-col rounded-2xl overflow-hidden border border-rose-200/70 dark:border-rose-900/50 bg-gradient-to-b from-rose-50/95 to-white dark:from-rose-950/35 dark:to-stone-900/80 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <button type="button" wire:click="startFeeding('breast_left')" class="flex flex-col items-center gap-3 p-4 sm:p-5 hover:bg-white/50 dark:hover:bg-rose-950/20 transition-colors group text-center">
                            <div class="w-14 h-14 rounded-2xl bg-rose-100 dark:bg-rose-900/50 flex items-center justify-center group-hover:scale-105 transition-transform shadow-inner">
                                <svg class="w-7 h-7 text-rose-600 dark:text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            </div>
                            <span class="text-sm font-bold text-rose-950 dark:text-rose-100">{{ __('messages.breast_left') }}</span>
                            <span class="text-[11px] text-rose-700/80 dark:text-rose-300/80">{{ __('messages.start_timer') }}</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-3 pt-0 border-t border-rose-200/50 dark:border-rose-900/40">
                            <button type="button" wire:click="openManualFormForType('breast_left')" class="text-[11px] font-semibold text-rose-800 dark:text-rose-200 py-2 rounded-xl hover:bg-rose-100/60 dark:hover:bg-rose-950/40 transition-colors">{{ __('messages.add_past') }}</button>
                            <button type="button" wire:click="setTab('breast')" class="text-[10px] font-medium text-rose-600/90 dark:text-rose-400/90 py-1 rounded-lg hover:bg-rose-50/50 dark:hover:bg-rose-950/30">{{ __('messages.open_list') }}</button>
                        </div>
                    </div>
                    {{-- Sag gogus --}}
                    <div class="flex flex-col rounded-2xl overflow-hidden border border-violet-200/70 dark:border-violet-900/50 bg-gradient-to-b from-violet-50/95 to-white dark:from-violet-950/35 dark:to-stone-900/80 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <button type="button" wire:click="startFeeding('breast_right')" class="flex flex-col items-center gap-3 p-4 sm:p-5 hover:bg-white/50 dark:hover:bg-violet-950/20 transition-colors group text-center">
                            <div class="w-14 h-14 rounded-2xl bg-violet-100 dark:bg-violet-900/50 flex items-center justify-center group-hover:scale-105 transition-transform shadow-inner">
                                <svg class="w-7 h-7 text-violet-600 dark:text-violet-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            </div>
                            <span class="text-sm font-bold text-violet-950 dark:text-violet-100">{{ __('messages.breast_right') }}</span>
                            <span class="text-[11px] text-violet-700/80 dark:text-violet-300/80">{{ __('messages.start_timer') }}</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-3 pt-0 border-t border-violet-200/50 dark:border-violet-900/40">
                            <button type="button" wire:click="openManualFormForType('breast_right')" class="text-[11px] font-semibold text-violet-800 dark:text-violet-200 py-2 rounded-xl hover:bg-violet-100/60 dark:hover:bg-violet-950/40 transition-colors">{{ __('messages.add_past') }}</button>
                            <button type="button" wire:click="setTab('breast')" class="text-[10px] font-medium text-violet-600/90 dark:text-violet-400/90 py-1 rounded-lg hover:bg-violet-50/50 dark:hover:bg-violet-950/30">{{ __('messages.open_list') }}</button>
                        </div>
                    </div>
                    {{-- Biberon --}}
                    <div class="flex flex-col rounded-2xl overflow-hidden border border-sky-200/70 dark:border-sky-900/50 bg-gradient-to-b from-sky-50/95 to-white dark:from-sky-950/35 dark:to-stone-900/80 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <button type="button" wire:click="startFeeding('bottle')" class="flex flex-col items-center gap-3 p-4 sm:p-5 hover:bg-white/50 dark:hover:bg-sky-950/20 transition-colors group text-center">
                            <div class="w-14 h-14 rounded-2xl bg-sky-100 dark:bg-sky-900/50 flex items-center justify-center group-hover:scale-105 transition-transform shadow-inner">
                                <svg class="w-7 h-7 text-sky-600 dark:text-sky-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                            </div>
                            <span class="text-sm font-bold text-sky-950 dark:text-sky-100">{{ __('messages.bottle') }}</span>
                            <span class="text-[11px] text-sky-700/80 dark:text-sky-300/80">{{ __('messages.start_timer') }}</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-3 pt-0 border-t border-sky-200/50 dark:border-sky-900/40">
                            <button type="button" wire:click="openManualFormForType('bottle')" class="text-[11px] font-semibold text-sky-800 dark:text-sky-200 py-2 rounded-xl hover:bg-sky-100/60 dark:hover:bg-sky-950/40 transition-colors">{{ __('messages.add_past') }}</button>
                            <button type="button" wire:click="setTab('bottle')" class="text-[10px] font-medium text-sky-600/90 dark:text-sky-400/90 py-1 rounded-lg hover:bg-sky-50/50 dark:hover:bg-sky-950/30">{{ __('messages.open_list') }}</button>
                        </div>
                    </div>
                    {{-- Ek gida --}}
                    <div class="flex flex-col rounded-2xl overflow-hidden border border-amber-200/70 dark:border-amber-900/50 bg-gradient-to-b from-amber-50/95 to-white dark:from-amber-950/35 dark:to-stone-900/80 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <button type="button" wire:click="openSolidFoodForm" class="flex flex-col items-center gap-3 p-4 sm:p-5 hover:bg-white/50 dark:hover:bg-amber-950/20 transition-colors group text-center">
                            <div class="w-14 h-14 rounded-2xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center group-hover:scale-105 transition-transform shadow-inner">
                                <svg class="w-7 h-7 text-amber-600 dark:text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.126-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.125 1.124H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M16.5 8.25V6.75a4.5 4.5 0 10-9 0v1.5" /></svg>
                            </div>
                            <span class="text-sm font-bold text-amber-950 dark:text-amber-100">{{ __('messages.solid_food') }}</span>
                            <span class="text-[11px] text-amber-800/80 dark:text-amber-300/80">{{ __('messages.open_form') }}</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-3 pt-0 border-t border-amber-200/50 dark:border-amber-900/40">
                            <button type="button" wire:click="setTab('solid')" class="text-[11px] font-semibold text-amber-900 dark:text-amber-200 py-2 rounded-xl hover:bg-amber-100/60 dark:hover:bg-amber-950/40 transition-colors">{{ __('messages.open_list') }}</button>
                        </div>
                    </div>
                </div>
            @endif
            </div>
        </section>

        <!-- Bugun ozeti -->
        <section aria-label="Bugunun ozeti">
            <h3 class="text-sm font-semibold text-slate-500 dark:text-stone-400 uppercase tracking-wide mb-3">{{ __('messages.todays_summary') }}</h3>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div class="relative overflow-hidden rounded-2xl border border-stone-200/90 dark:border-stone-700/80 bg-gradient-to-br from-white to-stone-50/80 dark:from-stone-800/90 dark:to-stone-900/80 p-4 sm:p-5 shadow-sm">
                    <p class="text-[11px] font-medium text-slate-500 dark:text-stone-400 uppercase tracking-wide">{{ __('messages.total') }}</p>
                    <p class="mt-1 text-3xl sm:text-4xl font-bold tabular-nums tracking-tight text-slate-900 dark:text-stone-50">{{ $todayTotal }}</p>
                    <p class="text-xs text-slate-500 dark:text-stone-500 mt-0.5">{{ __('messages.records') }}</p>
                </div>
                <div class="relative overflow-hidden rounded-2xl border border-rose-200/60 dark:border-rose-900/40 bg-gradient-to-br from-rose-50/90 to-white dark:from-rose-950/30 dark:to-stone-900/80 p-4 sm:p-5 shadow-sm">
                    <p class="text-[11px] font-medium text-rose-700/80 dark:text-rose-300/90 uppercase tracking-wide">{{ __('messages.breastfeeding') }}</p>
                    <p class="mt-1 text-3xl sm:text-4xl font-bold tabular-nums tracking-tight text-rose-900 dark:text-rose-100">{{ $todayBreast }}</p>
                </div>
                <div class="relative overflow-hidden rounded-2xl border border-sky-200/60 dark:border-sky-900/40 bg-gradient-to-br from-sky-50/90 to-white dark:from-sky-950/30 dark:to-stone-900/80 p-4 sm:p-5 shadow-sm">
                    <p class="text-[11px] font-medium text-sky-700/80 dark:text-sky-300/90 uppercase tracking-wide">{{ __('messages.bottle') }}</p>
                    <p class="mt-1 text-3xl sm:text-4xl font-bold tabular-nums tracking-tight text-sky-900 dark:text-sky-100">{{ $todayBottle > 0 ? $todayBottleMl . ' ml' : $todayBottle }}</p>
                </div>
                <div class="relative overflow-hidden rounded-2xl border border-amber-200/60 dark:border-amber-900/40 bg-gradient-to-br from-amber-50/90 to-white dark:from-amber-950/30 dark:to-stone-900/80 p-4 sm:p-5 shadow-sm">
                    <p class="text-[11px] font-medium text-amber-800/80 dark:text-amber-300/90 uppercase tracking-wide">{{ __('messages.solid_food') }}</p>
                    <p class="mt-1 text-3xl sm:text-4xl font-bold tabular-nums tracking-tight text-amber-900 dark:text-amber-100">{{ $todaySolid }}</p>
                </div>
            </div>
        </section>

        @if($lastFeeding)
        <div class="rounded-2xl border border-amber-200/70 dark:border-amber-800/50 bg-gradient-to-r from-amber-50/95 via-orange-50/40 to-amber-50/30 dark:from-amber-950/40 dark:via-stone-900/60 dark:to-amber-950/25 p-4 sm:p-5 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-300 shadow-inner">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-amber-800/80 dark:text-amber-400/90">{{ __('messages.last_feeding') }}</p>
                    <p class="text-sm sm:text-base font-semibold text-amber-950 dark:text-amber-100 truncate">{{ $lastFeeding->getTypeLabel() }}</p>
                    <p class="text-xs text-amber-700/90 dark:text-amber-400/80">{{ $lastFeeding->ended_at->diffForHumans() }} · {{ $lastFeeding->duration_formatted }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Liste filtresi + manuel -->
        <section class="rounded-3xl border border-stone-200/90 dark:border-stone-700/80 bg-stone-50/80 dark:bg-stone-900/40 p-4 sm:p-5 shadow-sm">
            <div class="flex flex-wrap gap-1.5 sm:gap-2 p-1 rounded-2xl bg-white/90 dark:bg-stone-950/50 ring-1 ring-stone-200/80 dark:ring-stone-700/80" role="tablist" aria-label="Beslenme kayit filtresi">
                @foreach(['all' => __('messages.all'), 'breast' => __('messages.breastfeeding'), 'bottle' => __('messages.bottle'), 'solid' => __('messages.solid_food')] as $tab => $label)
                <button type="button" wire:click="setTab('{{ $tab }}')" role="tab" aria-selected="{{ $activeTab === $tab ? 'true' : 'false' }}"
                    class="flex-1 min-w-[4.5rem] sm:flex-none px-3 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-xl transition-all duration-200 whitespace-nowrap
                        {{ $activeTab === $tab
                            ? 'bg-slate-800 dark:bg-stone-100 text-white dark:text-stone-900 shadow-md'
                            : 'text-slate-600 dark:text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800/80 hover:text-slate-900 dark:hover:text-stone-100' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-xs sm:text-sm text-slate-600 dark:text-stone-400">
                    @if($activeTab === 'all')
                        {{ __('messages.filter_all_records') }}
                    @elseif($activeTab === 'breast')
                        {{ __('messages.filter_breast_only') }}
                    @elseif($activeTab === 'bottle')
                        {{ __('messages.filter_bottle_only') }}
                    @else
                        {{ __('messages.filter_solid_only') }}
                    @endif
                </p>
                <button type="button" wire:click="toggleManualForm" class="inline-flex shrink-0 items-center justify-center gap-2 min-h-11 px-5 rounded-full text-sm font-semibold text-white shadow-lg shadow-slate-900/15 transition hover:opacity-95 active:scale-[0.98]" style="background-color: rgb(51, 65, 85);">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    {{ __('messages.manual_record') }}
                </button>
            </div>
            @if($inlineNotice)
            <div class="mt-4 rounded-xl border border-amber-200/80 dark:border-amber-800/60 bg-amber-50/90 dark:bg-amber-950/40 px-4 py-3 text-sm text-amber-950 dark:text-amber-100" role="status">
                {{ $inlineNotice }}
            </div>
            @endif
        </section>

        <!-- Manual Record Form (ortalanmis modal — uyku formu ile ayni desen) -->
        @if($showForm)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6 bg-stone-900/45 dark:bg-stone-950/60 backdrop-blur-sm overflow-y-auto safe-area-top safe-area-bottom" wire:click.self="cancelManualForm" role="dialog" aria-modal="true" aria-labelledby="feeding-manual-form-title">
            <div wire:key="feeding-manual-card-{{ $editingRecordId ?? 'new' }}" class="w-full max-w-xl my-auto bg-white dark:bg-stone-800 rounded-3xl shadow-2xl shadow-stone-900/20 dark:shadow-black/40 border border-stone-200/90 dark:border-stone-600/60 max-h-[min(90vh,48rem)] flex flex-col min-h-0 overflow-hidden ring-1 ring-stone-100 dark:ring-stone-700/50">
                <div class="shrink-0 flex items-start justify-between gap-3 p-5 sm:p-6 border-b border-stone-200/90 dark:border-stone-700/75">
                    <div class="min-w-0">
                        <h3 id="feeding-manual-form-title" class="text-lg font-semibold text-slate-900 dark:text-stone-50 pr-2">{{ $editingRecordId ? __('messages.edit_record') : __('messages.manual_feeding_record') }}</h3>
                        @if($type === 'solid')
                            <p class="text-xs text-slate-500 dark:text-stone-400 mt-1">{{ __('messages.solid_form_hint') }}</p>
                        @else
                            <p class="text-xs text-slate-500 dark:text-stone-400 mt-1">{{ __('messages.feeding_form_hint') }}</p>
                        @endif
                    </div>
                    <button type="button" wire:click="cancelManualForm" class="shrink-0 p-1.5 text-slate-500 dark:text-stone-400 hover:text-slate-800 dark:hover:text-stone-200 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors" aria-label="{{ __('messages.close') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form wire:submit.prevent="saveManualRecord" class="flex flex-col min-h-0 flex-1">
                    <div class="overflow-y-auto overscroll-contain p-5 sm:p-6 space-y-4 min-h-0">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.type') }}</label>
                                <select wire:model.live="type" class="w-full min-h-11 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/50 text-slate-900 dark:text-stone-50 text-sm px-3 focus:ring-2 focus:ring-slate-400/50 dark:focus:ring-stone-500/40 focus:border-slate-400 transition-shadow">
                                    <option value="breast_left">{{ __('messages.breast_left') }}</option>
                                    <option value="breast_right">{{ __('messages.breast_right') }}</option>
                                    <option value="bottle">{{ __('messages.bottle') }}</option>
                                    <option value="solid">{{ __('messages.solid_food') }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_start') }}</label>
                                <input type="datetime-local" wire:model="startedAt" class="w-full min-h-11 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/50 text-slate-900 dark:text-stone-50 text-sm px-3 focus:ring-2 focus:ring-slate-400/50 dark:focus:ring-stone-500/40 focus:border-slate-400 transition-shadow">
                                @error('startedAt') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_end') }} @if($type === 'solid')<span class="font-normal text-slate-400">({{ __('messages.optional') }})</span>@endif</label>
                                <input type="datetime-local" wire:model="endedAt" class="w-full min-h-11 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/50 text-slate-900 dark:text-stone-50 text-sm px-3 focus:ring-2 focus:ring-slate-400/50 dark:focus:ring-stone-500/40 focus:border-slate-400 transition-shadow">
                                @error('endedAt') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            @if($type === 'bottle' || $type === 'solid')
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.amount_ml') }} <span class="font-normal text-slate-400">({{ __('messages.optional') }})</span></label>
                                <input type="number" wire:model="amountMl" class="w-full min-h-11 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/50 text-slate-900 dark:text-stone-50 text-sm px-3 focus:ring-2 focus:ring-slate-400/50 dark:focus:ring-stone-500/40 focus:border-slate-400 transition-shadow" min="0" step="10" placeholder="{{ $type === 'solid' ? 'Orn. 50' : '' }}">
                            </div>
                            @endif
                            @if($type === 'solid')
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.what_was_given') }} <span class="text-red-500">*</span></label>
                                <input type="text" wire:model="foodName" class="w-full min-h-11 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/50 text-slate-900 dark:text-stone-50 text-sm px-3 focus:ring-2 focus:ring-slate-400/50 dark:focus:ring-stone-500/40 focus:border-slate-400 transition-shadow" placeholder="{{ __('messages.solid_food_placeholder') }}">
                                @error('foodName') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                            </div>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_notes') }}</label>
                            <textarea wire:model="notes" rows="2" class="w-full rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/50 text-slate-900 dark:text-stone-50 text-sm px-3 py-2.5 focus:ring-2 focus:ring-slate-400/50 dark:focus:ring-stone-500/40 focus:border-slate-400 transition-shadow resize-none" placeholder="{{ __('messages.optional_note') }}"></textarea>
                        </div>
                    </div>
                    <div class="shrink-0 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-stretch p-4 sm:p-5 pt-3 border-t border-stone-200 dark:border-stone-700 bg-stone-100/95 dark:bg-stone-900/90">
                        <button type="submit"
                            class="w-full sm:flex-1 sm:min-w-[8rem] inline-flex items-center justify-center min-h-11 px-5 py-2.5 rounded-xl text-sm font-semibold border-2 border-slate-900/25 dark:border-slate-400/40 shadow-md hover:opacity-95 transition-opacity appearance-none"
                            style="background-color: rgb(51, 65, 85); color: #ffffff; -webkit-appearance: none;">
                            {{ $editingRecordId ? __('messages.update') : __('messages.save') }}
                        </button>
                        <button type="button" wire:click="cancelManualForm"
                            class="w-full sm:flex-1 sm:min-w-[8rem] inline-flex items-center justify-center min-h-11 px-5 py-2.5 rounded-xl text-sm font-medium bg-white dark:bg-stone-800 border-2 border-stone-300 dark:border-stone-600 text-slate-700 dark:text-stone-300 hover:bg-stone-50 dark:hover:bg-stone-700">
                            {{ __('messages.cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        <!-- Kayitlar -->
        <section class="rounded-3xl border border-stone-200/90 dark:border-stone-700/80 bg-white/90 dark:bg-stone-900/50 shadow-lg shadow-stone-900/[0.03] dark:shadow-none overflow-hidden">
            <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-stone-100 dark:border-stone-800 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-stone-50 tracking-tight">{{ __('messages.records') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-stone-400 mt-0.5">{{ __('messages.filter_and_edit') }}</p>
                </div>
            </div>
            @if($records->isEmpty())
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-stone-100 dark:bg-stone-800 text-stone-400">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                    </div>
                    <p class="text-sm font-medium text-slate-600 dark:text-stone-300">{{ __('messages.no_records_yet') }}</p>
                    <p class="text-xs text-slate-500 dark:text-stone-500 mt-1">{{ __('messages.no_records_hint') }}</p>
                </div>
            @else
                <div class="p-3 sm:p-4 space-y-2">
                    @foreach($records as $record)
                    @php
                        $iconWrap = match ($record->type) {
                            'breast_left' => 'bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-300 ring-rose-200/60 dark:ring-rose-800/50',
                            'breast_right' => 'bg-violet-100 dark:bg-violet-950/50 text-violet-600 dark:text-violet-300 ring-violet-200/60 dark:ring-violet-800/50',
                            'bottle' => 'bg-sky-100 dark:bg-sky-950/50 text-sky-600 dark:text-sky-300 ring-sky-200/60 dark:ring-sky-800/50',
                            default => 'bg-amber-100 dark:bg-amber-950/50 text-amber-600 dark:text-amber-300 ring-amber-200/60 dark:ring-amber-800/50',
                        };
                    @endphp
                    <div class="group flex items-center gap-3 sm:gap-4 rounded-2xl border border-stone-100 dark:border-stone-800/80 bg-stone-50/40 dark:bg-stone-950/30 px-3 py-3 sm:px-4 sm:py-3.5 transition-all duration-200 hover:border-stone-200 dark:hover:border-stone-600 hover:bg-white dark:hover:bg-stone-800/40 hover:shadow-sm">
                        <div class="flex h-11 w-11 sm:h-12 sm:w-12 shrink-0 items-center justify-center rounded-xl ring-1 {{ $iconWrap }}">
                            @if(in_array($record->type, ['breast_left', 'breast_right']))
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            @elseif($record->type === 'bottle')
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                            @else
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.126-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.125 1.124H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M16.5 8.25V6.75a4.5 4.5 0 10-9 0v1.5" /></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-stone-50 leading-snug">
                                {{ $record->getTypeLabel() }}
                                @if($record->food_name)<span class="font-normal text-slate-600 dark:text-stone-400"> · {{ $record->food_name }}</span>@endif
                                @if($record->amount_ml)<span class="text-slate-500 dark:text-stone-500 font-medium tabular-nums"> · {{ $record->amount_ml }} ml</span>@endif
                            </p>
                            <p class="text-xs text-slate-500 dark:text-stone-400 mt-0.5 tabular-nums">
                                {{ $record->started_at->format('d.m H:i') }}
                                @if($record->ended_at) <span class="text-slate-400">→</span> {{ $record->ended_at->format('H:i') }} @endif
                                @if(!$record->ended_at) <span class="ml-1 inline-flex items-center rounded-full bg-amber-100 dark:bg-amber-950/60 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-800 dark:text-amber-300">{{ __('messages.ongoing') }}</span> @endif
                            </p>
                            @if($record->notes)
                            <p class="text-[11px] text-slate-400 dark:text-stone-500 mt-1 truncate">{{ $record->notes }}</p>
                            @endif
                        </div>
                        <span class="text-sm font-bold tabular-nums text-slate-700 dark:text-stone-300 shrink-0 min-w-[3rem] text-right">{{ $record->duration_formatted }}</span>
                        <div class="flex items-center shrink-0 gap-0.5 opacity-90 group-hover:opacity-100">
                            @if($record->ended_at)
                            <button type="button" wire:click="editRecord({{ $record->id }})" title="Duzenle" class="p-2 text-slate-500 dark:text-stone-400 hover:text-slate-900 dark:hover:text-stone-100 rounded-xl hover:bg-stone-200/80 dark:hover:bg-stone-600/50 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            @endif
                            <button type="button" wire:click="deleteRecord({{ $record->id }})" wire:confirm="{{ __('messages.confirm_delete_record') }}" title="{{ __('messages.delete') }}" class="p-2 text-slate-500 dark:text-stone-400 hover:text-red-600 dark:hover:text-red-400 rounded-xl hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </section>
        </div>
    @endif
</div>

@script
<script>
    Alpine.data('feedingTimer', (startedAt) => ({
        display: '00:00',
        interval: null,
        startTimer() {
            const start = new Date(startedAt).getTime();
            this.interval = setInterval(() => {
                const now = Date.now();
                const diff = Math.floor((now - start) / 1000);
                const hours = Math.floor(diff / 3600);
                const minutes = Math.floor((diff % 3600) / 60);
                const seconds = diff % 60;
                if (hours > 0) {
                    this.display = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
                } else {
                    this.display = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
                }
            }, 1000);
        },
        destroy() {
            if (this.interval) clearInterval(this.interval);
        }
    }));
</script>
@endscript
