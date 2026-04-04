<x-app-layout>
    <x-slot name="header">{{ __('messages.pricing') }}</x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-stone-50">{{ __('messages.pricing') }}</h2>
            @if(__('messages.ai_coach_subtitle'))
            <p class="mt-2 text-slate-500 dark:text-stone-400">{{ __('messages.ai_coach_subtitle') }}</p>
            @endif
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <!-- Free Plan -->
            <div class="relative p-6 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.free_plan') }}</h3>
                <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-stone-50">$0</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.sleep_records') }}
                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.wake_window') }}
                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        AI Coach - 3 msg/day
                    </li>
                </ul>
            </div>

            <!-- Premium Plan -->
            <div class="relative p-6 bg-slate-800 dark:bg-slate-900 rounded-2xl text-white border border-slate-700 shadow-sm">
                <div class="absolute -top-3 right-6 px-3 py-1 text-xs font-semibold bg-slate-100 text-slate-800 rounded-full border border-slate-200">Popular</div>
                <h3 class="text-lg font-semibold">{{ __('messages.premium_plan') }}</h3>
                <p class="mt-2 text-3xl font-bold">$4.99<span class="text-base font-normal text-slate-400">{{ __('messages.per_month') }}</span></p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-2 text-sm text-slate-200">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.ai_coach') }} - Unlimited
                    </li>
                    <li class="flex items-center gap-2 text-sm text-slate-200">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.white_noise') }} - All sounds
                    </li>
                    <li class="flex items-center gap-2 text-sm text-slate-200">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.sweet_spot') }} Notifications
                    </li>
                    <li class="flex items-center gap-2 text-sm text-slate-200">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Advanced Charts & Reports
                    </li>
                </ul>
                <button class="w-full mt-6 px-4 py-3 text-sm font-semibold bg-white text-slate-800 rounded-xl hover:bg-slate-100 transition-colors">
                    {{ __('messages.subscribe') }}
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
