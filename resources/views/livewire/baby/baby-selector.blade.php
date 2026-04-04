<div>
    @if($this->babies->count() > 0)
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-3 lg:flex-col lg:gap-0.5 lg:justify-center lg:py-2 lg:px-0 w-full px-3 py-2 text-left rounded-lg bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                @php $selectedBaby = $this->babies->firstWhere('id', $selectedBabyId); @endphp
                @if($selectedBaby)
                    <div class="flex items-center justify-center w-8 h-8 rounded-full {{ $selectedBaby->gender === 'female' ? 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' : 'bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200' }} text-sm font-semibold shrink-0">
                        {{ substr($selectedBaby->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0 lg:hidden text-left">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $selectedBaby->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $selectedBaby->age_formatted }}</p>
                    </div>
                @else
                    <span class="text-sm text-gray-500 dark:text-gray-400 lg:hidden">{{ __('messages.select_baby') }}</span>
                @endif
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                </svg>
            </button>

            <div x-show="open" @click.outside="open = false" x-transition
                 class="absolute left-0 lg:left-full lg:ml-1 lg:top-0 right-0 mt-1 lg:mt-0 min-w-[180px] bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-10 overflow-hidden">
                @foreach($this->babies as $baby)
                    <button wire:click="selectBaby({{ $baby->id }})" @click="open = false"
                            class="flex items-center gap-3 w-full px-3 py-2 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors {{ $selectedBabyId === $baby->id ? 'bg-slate-100 dark:bg-slate-800' : '' }}">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full {{ $baby->gender === 'female' ? 'bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200' : 'bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200' }} text-xs font-semibold">
                            {{ substr($baby->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $baby->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $baby->age_formatted }}</p>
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
        <a href="{{ route('babies.index') }}" title="{{ __('messages.add_baby') }}" class="flex items-center gap-2 lg:justify-center lg:py-2 lg:px-0 px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:text-slate-900 dark:hover:text-white rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span class="lg:hidden">{{ __('messages.add_baby') }}</span>
        </a>
    @endif
</div>
