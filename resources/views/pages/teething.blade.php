<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3 min-w-0 flex-1">
            <div class="w-10 h-10 shrink-0 rounded-xl bg-slate-700 flex items-center justify-center text-xl text-white shadow-sm">
                🦷
            </div>
            <div class="min-w-0">
                <h2 class="text-base sm:text-xl font-bold text-slate-900 dark:text-stone-50 truncate">{{ __('messages.teething_title') }}</h2>
                <p class="text-sm text-slate-500 dark:text-stone-400 hidden sm:block">{{ __('messages.teething_subtitle') }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:teething.teething-tracker />
        </div>
    </div>
</x-app-layout>
