<x-app-layout>
    <x-slot name="header">{{ __('messages.settings') }}</x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Dil + Tema (navbar'dan tasindi) -->
            <div class="p-4 sm:p-6 bg-white dark:bg-stone-800/80 shadow-sm rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                <div class="flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold tracking-wide text-slate-500 dark:text-stone-400 uppercase">{{ __('messages.app') }}</p>
                        <h3 class="mt-1 text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.language_appearance') }}</h3>
                    </div>
                    <button type="button" @click="$store.darkMode.toggle()" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-stone-200/90 dark:border-stone-700/75 bg-stone-50 dark:bg-stone-900 text-gray-700 dark:text-gray-200 hover:bg-stone-100 dark:hover:bg-stone-800/80 transition-colors">
                        <svg x-show="!$store.darkMode.on" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                        <svg x-show="$store.darkMode.on" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                        <span class="text-sm font-semibold" x-text="$store.darkMode.on ? '{{ __('messages.dark') }}' : '{{ __('messages.light') }}'"></span>
                    </button>
                </div>

                <div class="mt-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.language') }}</p>
                        <p class="text-xs text-slate-500 dark:text-stone-400">{{ __('messages.language_select_hint') }}</p>
                    </div>
                    <div class="inline-flex rounded-xl border border-stone-200/90 dark:border-stone-700/75 overflow-hidden bg-white dark:bg-stone-900">
                        <a href="?lang=tr"
                           class="px-4 py-2 text-sm font-semibold {{ app()->getLocale() === 'tr' ? 'bg-slate-700 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-stone-50 dark:hover:bg-stone-800/80' }}">
                            TR
                        </a>
                        <a href="?lang=en"
                           class="px-4 py-2 text-sm font-semibold {{ app()->getLocale() === 'en' ? 'bg-slate-700 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-stone-50 dark:hover:bg-stone-800/80' }}">
                            EN
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-stone-800/80 shadow-sm rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-stone-800/80 shadow-sm rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-stone-800/80 shadow-sm rounded-2xl border border-stone-200/90 dark:border-stone-700/75">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
