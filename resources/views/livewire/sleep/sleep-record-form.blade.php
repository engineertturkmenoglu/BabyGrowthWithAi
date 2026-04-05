<div>
    @if(!$babyId)
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <p class="text-slate-500 dark:text-stone-400">{{ __('messages.no_babies') }}</p>
            <a href="{{ route('babies.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-600 transition-colors">
                {{ __('messages.add_baby') }}
            </a>
        </div>
    @else
        <!-- Hızlı uyku: koyu zemin sınıfları bazı tarayıcılarda düşerse beyaz üzerinde beyaz metin oluşuyordu; her zaman okunaklı kontrast -->
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center mb-6">
            <button type="button" wire:click="quickSleep" class="inline-flex w-full sm:w-auto shrink-0 items-center justify-center gap-2 px-5 py-3 text-sm font-semibold text-slate-900 dark:text-stone-50 bg-slate-100 dark:bg-slate-800 border-2 border-slate-700 dark:border-slate-500 rounded-xl shadow-sm hover:bg-slate-200 dark:hover:bg-slate-700/90 active:scale-[0.99] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-slate-700 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
                <span class="text-left sm:text-center leading-snug">{{ __('messages.fell_asleep') }} <span class="text-slate-500 dark:text-stone-400 font-medium">/</span> {{ __('messages.woke_up') }}</span>
            </button>
            <button type="button" wire:click="openForm" class="inline-flex w-full sm:w-auto shrink-0 items-center justify-center gap-2 px-5 py-3 text-sm font-semibold text-slate-800 dark:text-stone-200 bg-white dark:bg-stone-800/90 border-2 border-stone-300 dark:border-stone-600 hover:bg-stone-50 dark:hover:bg-stone-700/55 rounded-xl shadow-sm transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0 text-slate-600 dark:text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('messages.add_sleep') }}
            </button>
        </div>

        <!-- Sleep History -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.sleep_history') }}</h3>
            </div>
            @if($records->isEmpty())
                <div class="px-5 py-12 text-center">
                    <p class="text-sm text-slate-500 dark:text-stone-400">{{ __('messages.no_sleep_records') }}</p>
                </div>
            @else
                <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                    @foreach($records as $record)
                        <div class="flex items-center gap-4 px-5 py-4 hover:bg-stone-50 dark:hover:bg-stone-700/45 transition-colors">
                            <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ $record->type === 'night' ? 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 ring-1 ring-slate-200/80 dark:ring-slate-600' : 'bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300 ring-1 ring-stone-200/80 dark:ring-stone-600' }}">
                                @if($record->type === 'night')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-900 dark:text-stone-50">
                                    {{ $record->type === 'night' ? __('messages.sleep_type_night') : __('messages.sleep_type_nap') }}
                                    @if(!$record->ended_at)
                                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300">
                                            {{ __('messages.currently_sleeping') }}
                                        </span>
                                    @endif
                                </p>
                                <p class="text-xs text-slate-500 dark:text-stone-400 mt-0.5">
                                    {{ $record->started_at->format('d.m H:i') }}
                                    @if($record->ended_at)
                                        → {{ $record->ended_at->format('H:i') }}
                                    @endif
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ $record->duration_formatted }}</p>
                                @if($record->quality)
                                    <div class="flex gap-0.5 mt-1 justify-end">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 {{ $i <= $record->quality ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                            </svg>
                                        @endfor
                                    </div>
                                @endif
                            </div>
                            <div class="flex items-center gap-1">
                                <button wire:click="editRecord({{ $record->id }})" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
                                    </svg>
                                </button>
                                <button wire:click="deleteRecord({{ $record->id }})" wire:confirm="{{ __('messages.confirm') }}" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-red-500 rounded-lg hover:bg-red-50 dark:hover:bg-red-950 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Sleep Form Modal -->
        @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-stone-900/40 backdrop-blur-sm overflow-y-auto safe-area-top safe-area-bottom" wire:click.self="$set('showForm', false)">
            <div class="w-full max-w-md my-auto bg-white dark:bg-stone-800 rounded-2xl shadow-2xl border border-stone-200/90 dark:border-stone-700/75 max-h-[min(90vh,44rem)] flex flex-col min-h-0 overflow-hidden">
                <div class="shrink-0 flex items-center justify-between p-5 sm:p-6 border-b border-stone-200/90 dark:border-stone-700/75">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 pr-2">
                        {{ $recordId ? __('messages.edit_sleep') : __('messages.add_sleep') }}
                    </h3>
                    <button type="button" wire:click="$set('showForm', false)" class="shrink-0 p-1.5 text-slate-500 dark:text-stone-400 hover:text-slate-800 dark:hover:text-stone-200 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors" aria-label="{{ __('messages.cancel') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form wire:submit="save" class="flex flex-col min-h-0 flex-1">
                    <div class="overflow-y-auto overscroll-contain p-5 sm:p-6 space-y-4 min-h-0">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_start') }}</label>
                            <input type="datetime-local" wire:model.blur="started_at" class="w-full min-h-11 px-4 py-2.5 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/60 text-slate-900 dark:text-stone-50 focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-colors">
                            @error('started_at') <p class="mt-1.5 text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_end') }}</label>
                            <input type="datetime-local" wire:model.blur="ended_at" class="w-full min-h-11 px-4 py-2.5 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/60 text-slate-900 dark:text-stone-50 focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-colors">
                            @error('ended_at') <p class="mt-1.5 text-sm font-medium text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1.5">{{ __('messages.sleep_type') }}</label>
                            <div class="grid grid-cols-2 gap-2.5" role="group" aria-label="{{ __('messages.sleep_type') }}">
                                <label class="relative flex flex-col items-center justify-center gap-1 px-3 py-3 rounded-xl border-2 cursor-pointer transition-all {{ $type === 'nap' ? 'border-amber-500 bg-amber-50 dark:bg-amber-950/45 ring-2 ring-amber-400/50 dark:ring-amber-500/40 shadow-sm' : 'border-stone-200 dark:border-stone-600 bg-stone-50/80 dark:bg-stone-900/40 hover:border-stone-300 dark:hover:border-stone-500' }}">
                                    <input type="radio" wire:model.live="type" value="nap" class="sr-only">
                                    <span class="text-sm font-semibold text-slate-900 dark:text-stone-100">{{ __('messages.sleep_type_nap') }}</span>
                                    @if($type === 'nap')
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-amber-700 dark:text-amber-300">{{ __('messages.selected') }}</span>
                                    @endif
                                </label>
                                <label class="relative flex flex-col items-center justify-center gap-1 px-3 py-3 rounded-xl border-2 cursor-pointer transition-all {{ $type === 'night' ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-950/50 ring-2 ring-indigo-500/45 dark:ring-indigo-400/35 shadow-sm' : 'border-stone-200 dark:border-stone-600 bg-stone-50/80 dark:bg-stone-900/40 hover:border-stone-300 dark:hover:border-stone-500' }}">
                                    <input type="radio" wire:model.live="type" value="night" class="sr-only">
                                    <span class="text-sm font-semibold text-slate-900 dark:text-stone-100">{{ __('messages.sleep_type_night') }}</span>
                                    @if($type === 'night')
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-indigo-700 dark:text-indigo-300">{{ __('messages.selected') }}</span>
                                    @endif
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_quality') }}</label>
                            <div class="flex flex-wrap gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @php $filled = ($quality ?? 0) >= $i; @endphp
                                    <button type="button" wire:click="$set('quality', {{ $i }})" class="flex items-center justify-center w-11 h-11 rounded-xl border-2 transition-colors {{ $filled ? 'bg-amber-100 dark:bg-amber-950/60 border-amber-400 dark:border-amber-600' : 'border-stone-200 dark:border-stone-600 bg-white dark:bg-stone-900/40 hover:bg-stone-50 dark:hover:bg-stone-800/80' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 {{ $filled ? 'text-amber-500 dark:text-amber-400' : 'text-stone-300 dark:text-stone-600' }}" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                    </button>
                                @endfor
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.sleep_notes') }}</label>
                            <textarea wire:model="notes" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-900/60 text-slate-900 dark:text-stone-50 focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition-colors resize-none" placeholder="{{ __('messages.sleep_notes') }}..."></textarea>
                        </div>
                    </div>
                    <div class="shrink-0 flex flex-col-reverse sm:flex-row gap-2.5 p-4 sm:p-5 pt-3 border-t border-stone-200 dark:border-stone-700 bg-stone-100/95 dark:bg-stone-900/90">
                        <button type="button" wire:click="$set('showForm', false)" class="w-full sm:flex-1 min-h-11 px-4 py-2.5 text-sm font-semibold text-slate-800 dark:text-stone-200 bg-white dark:bg-stone-800 border-2 border-stone-300 dark:border-stone-600 hover:bg-stone-50 dark:hover:bg-stone-700 rounded-xl transition-colors">
                            {{ __('messages.cancel') }}
                        </button>
                        <button type="submit" class="w-full sm:flex-1 min-h-11 px-4 py-2.5 text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 dark:bg-slate-600 dark:hover:bg-slate-500 rounded-xl transition-colors shadow-md border border-slate-900/20 dark:border-slate-500/30">
                            {{ $recordId ? __('messages.update') : __('messages.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endif
</div>
