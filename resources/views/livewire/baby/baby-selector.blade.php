<div>
    @if($this->babies->count() > 0)
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex w-full items-center gap-3 rounded-lg border border-stone-200/80 bg-stone-50 px-3 py-2 text-left transition-colors hover:bg-stone-100 dark:border-stone-600/60 dark:bg-stone-700/40 dark:hover:bg-stone-700/60">
                @php $selectedBaby = $this->babies->firstWhere('id', $selectedBabyId); @endphp
                @if($selectedBaby)
                    <div class="flex items-center justify-center w-8 h-8 rounded-full {{ $selectedBaby->gender === 'female' ? 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' : 'bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200' }} text-sm font-semibold shrink-0">
                        {{ substr($selectedBaby->name, 0, 1) }}
                    </div>
                    <div class="min-w-0 flex-1 text-left">
                        <p class="text-sm font-medium text-slate-900 dark:text-stone-50 truncate">{{ $selectedBaby->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-stone-400">{{ $selectedBaby->age_formatted }}</p>
                    </div>
                @else
                    <span class="text-sm text-slate-500 dark:text-stone-400">{{ __('messages.select_baby') }}</span>
                @endif
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-slate-400 dark:text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                </svg>
            </button>

            <div x-show="open" @click.outside="open = false" x-transition
                 class="absolute left-0 right-0 z-20 mt-1 max-h-60 overflow-y-auto rounded-lg border border-stone-200 bg-white shadow-lg dark:border-stone-600 dark:bg-stone-800">
                @foreach($this->babies as $baby)
                    <button wire:click="selectBaby({{ $baby->id }})" @click="open = false"
                            class="flex items-center gap-3 w-full px-3 py-2 text-left hover:bg-stone-50 dark:hover:bg-stone-700 transition-colors {{ $selectedBabyId === $baby->id ? 'bg-slate-100 dark:bg-slate-800' : '' }}">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full {{ $baby->gender === 'female' ? 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' : 'bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200' }} text-xs font-semibold">
                            {{ substr($baby->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 dark:text-stone-50 truncate">{{ $baby->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-stone-400">{{ $baby->age_formatted }}</p>
                        </div>
                        @if($selectedBabyId === $baby->id)
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    @else
        <a href="{{ route('babies.index') }}" title="{{ __('messages.add_baby') }}" class="flex items-center gap-2 rounded-lg border border-dashed border-stone-300 px-3 py-2 text-sm text-slate-700 transition-colors hover:border-stone-400 hover:bg-stone-50 dark:border-stone-600 dark:text-stone-200 dark:hover:bg-stone-700/40 dark:hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>{{ __('messages.add_baby') }}</span>
        </a>
    @endif
</div>
