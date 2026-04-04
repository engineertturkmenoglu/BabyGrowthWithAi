<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3 min-w-0 flex-1">
            <div class="w-10 h-10 shrink-0 rounded-xl bg-gradient-to-br from-pink-400 to-rose-500 flex items-center justify-center text-xl">
                🦷
            </div>
            <div class="min-w-0">
                <h2 class="text-base sm:text-xl font-bold text-gray-900 dark:text-white truncate">Dis Cikarma Takvimi</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 hidden sm:block">Bebeginizin dis gelisimini takip edin</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:teething.teething-tracker />
        </div>
    </div>
</x-app-layout>
