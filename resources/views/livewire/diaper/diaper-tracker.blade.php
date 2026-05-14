<div>
    @if(!$baby)
        <div class="text-center py-12">
            <p class="text-slate-500 dark:text-stone-400">{{ __('messages.please_add_baby') }}</p>
            <a href="{{ route('babies.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-slate-700 text-white rounded-lg text-sm font-medium hover:bg-slate-800">{{ __('messages.add_baby') }}</a>
        </div>
    @else
        <!-- Quick Record Section -->
        <div class="mb-6 p-6 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-4">{{ __('messages.quick_diaper_record') }}</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <button wire:click="quickRecord('wet')" class="flex flex-col items-center gap-3 p-5 rounded-xl bg-blue-50 dark:bg-blue-950/30 border-2 border-blue-200 dark:border-blue-800 hover:border-blue-400 dark:hover:border-blue-600 transition-all group">
                    <div class="w-14 h-14 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
                    </div>
                    <span class="text-sm font-semibold text-blue-700 dark:text-blue-300">{{ __('messages.diaper_wet') }}</span>
                </button>

                <button wire:click="quickRecord('dirty')" class="flex flex-col items-center gap-3 p-5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border-2 border-amber-200 dark:border-amber-800 hover:border-amber-400 dark:hover:border-amber-600 transition-all group">
                    <div class="w-14 h-14 rounded-full bg-amber-100 dark:bg-amber-900 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                    </div>
                    <span class="text-sm font-semibold text-amber-700 dark:text-amber-300">{{ __('messages.diaper_dirty') }}</span>
                </button>

                <button wire:click="quickRecord('both')" class="flex flex-col items-center gap-3 p-5 rounded-xl bg-slate-50 dark:bg-slate-800/40 border-2 border-slate-200 dark:border-slate-600 hover:border-slate-400 dark:hover:border-slate-500 transition-all group">
                    <div class="w-14 h-14 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-slate-700 dark:text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                    </div>
                    <span class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ __('messages.diaper_both') }}</span>
                </button>

                <button wire:click="quickRecord('dry')" class="flex flex-col items-center gap-3 p-5 rounded-xl bg-stone-50 dark:bg-stone-800/40 border-2 border-stone-200/90 dark:border-stone-600/70 hover:border-gray-400 dark:hover:border-gray-500 transition-all group">
                    <div class="w-14 h-14 rounded-full bg-stone-100 dark:bg-stone-800/55 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-slate-500 dark:text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <span class="text-sm font-semibold text-slate-600 dark:text-stone-400">{{ __('messages.diaper_dry') }}</span>
                </button>
            </div>
        </div>

        <!-- Today's Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4 mb-6">
            <div class="p-3 sm:p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-stone-50 tabular-nums">{{ $todayTotal }}</p>
                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-1 leading-tight">{{ __('messages.todays_total') }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-2xl sm:text-3xl font-bold text-blue-600 dark:text-blue-400 tabular-nums">{{ $todayWet }}</p>
                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-1 leading-tight">{{ __('messages.diaper_wet') }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-2xl sm:text-3xl font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ $todayDirty }}</p>
                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-1 leading-tight">{{ __('messages.diaper_dirty') }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-2xl sm:text-3xl font-bold text-gray-600 dark:text-gray-300 tabular-nums">{{ $dailyAvg }}</p>
                <p class="text-[10px] sm:text-xs text-slate-500 dark:text-stone-400 mt-1 leading-tight">{{ __('messages.daily_average') }}</p>
            </div>
        </div>

        <!-- Last Diaper Info -->
        @if($lastDiaper)
        <div class="mb-6 p-4 bg-slate-50 dark:bg-slate-800/40 rounded-2xl border border-slate-200 dark:border-slate-700">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <div>
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100">{{ __('messages.last_diaper_change', ['type' => $lastDiaper->getTypeLabel()]) }}</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $lastDiaper->changed_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Manual Record Button -->
        <div class="flex justify-end mb-4">
            <button wire:click="$toggle('showForm')" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                {{ __('messages.detailed_record') }}
            </button>
        </div>

        <!-- Detailed Record Form -->
        @if($showForm)
        <div class="mb-6 p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <h4 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-4">{{ __('messages.detailed_diaper_record') }}</h4>
            <form wire:submit="saveRecord" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.type') }}</label>
                        <select wire:model="type" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                            <option value="wet">{{ __('messages.diaper_wet') }}</option>
                            <option value="dirty">{{ __('messages.diaper_dirty') }}</option>
                            <option value="both">{{ __('messages.diaper_wet') }} + {{ __('messages.diaper_dirty') }}</option>
                            <option value="dry">{{ __('messages.diaper_dry') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.time') }}</label>
                        <input type="datetime-local" wire:model="changedAt" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.color') }}</label>
                        <select wire:model="color" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                            <option value="">{{ __('messages.color_unspecified') }}</option>
                            <option value="yellow">{{ __('messages.color_yellow') }}</option>
                            <option value="green">{{ __('messages.color_green') }}</option>
                            <option value="brown">{{ __('messages.color_brown') }}</option>
                            <option value="black">{{ __('messages.color_black') }}</option>
                            <option value="orange">{{ __('messages.color_orange') }}</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_notes') }}</label>
                    <textarea wire:model="notes" rows="2" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="{{ __('messages.optional_note') }}"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium">{{ __('messages.save') }}</button>
                    <button type="button" wire:click="$set('showForm', false)" class="px-4 py-2 bg-stone-100 dark:bg-stone-800/55 text-slate-700 dark:text-stone-300 rounded-lg text-sm font-medium hover:bg-stone-200 dark:hover:bg-stone-700">{{ __('messages.cancel') }}</button>
                </div>
            </form>
        </div>
        @endif

        <!-- Records List -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.diaper_records') }}</h3>
            </div>
            @if($records->isEmpty())
                <div class="p-8 text-center text-slate-500 dark:text-stone-400 text-sm">{{ __('messages.no_diaper_records') }}</div>
            @else
                <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                    @foreach($records as $record)
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl shrink-0
                            {{ in_array($record->type, ['wet', 'both']) ? 'bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400' : '' }}
                            {{ $record->type === 'dirty' ? 'bg-amber-100 dark:bg-amber-900 text-amber-600 dark:text-amber-400' : '' }}
                            {{ $record->type === 'dry' ? 'bg-stone-100 dark:bg-stone-800/55 text-slate-500 dark:text-stone-400' : '' }}">
                            @if(in_array($record->type, ['wet', 'both']))
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
                            @elseif($record->type === 'dirty')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 dark:text-stone-50">{{ $record->getTypeLabel() }}</p>
                            <p class="text-xs text-slate-500 dark:text-stone-400">
                                {{ $record->changed_at->format('d.m H:i') }}
                                @if($record->color) &middot; {{ $record->getColorLabel() }} @endif
                                @if($record->notes) &middot; {{ $record->notes }} @endif
                            </p>
                        </div>
                        <span class="text-xs text-slate-500 dark:text-stone-400">{{ $record->changed_at->diffForHumans() }}</span>
                        <button wire:click="deleteRecord({{ $record->id }})" wire:confirm="{{ __('messages.confirm_delete_record') }}" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-red-500 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        </button>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
