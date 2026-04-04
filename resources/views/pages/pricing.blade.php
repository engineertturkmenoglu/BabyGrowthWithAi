<x-app-layout>
    <x-slot name="header">{{ __('messages.pricing') }}</x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('messages.pricing') }}</h2>
            @if(__('messages.ai_coach_subtitle'))
            <p class="mt-2 text-gray-500 dark:text-gray-400">{{ __('messages.ai_coach_subtitle') }}</p>
            @endif
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <!-- Free Plan -->
            <div class="relative p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('messages.free_plan') }}</h3>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">$0</p>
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
            <div class="relative p-6 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl text-white shadow-xl shadow-indigo-500/25">
                <div class="absolute -top-3 right-6 px-3 py-1 text-xs font-semibold bg-amber-400 text-amber-900 rounded-full">Popular</div>
                <h3 class="text-lg font-semibold">{{ __('messages.premium_plan') }}</h3>
                <p class="mt-2 text-3xl font-bold">$4.99<span class="text-base font-normal text-indigo-200">{{ __('messages.per_month') }}</span></p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.ai_coach') }} - Unlimited
                    </li>
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.white_noise') }} - All sounds
                    </li>
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        {{ __('messages.sweet_spot') }} Notifications
                    </li>
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Advanced Charts & Reports
                    </li>
                </ul>
                <button class="w-full mt-6 px-4 py-3 text-sm font-semibold bg-white text-indigo-600 rounded-xl hover:bg-indigo-50 transition-colors">
                    {{ __('messages.subscribe') }}
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
