@props([
    'wire' => 'showModal',
    'maxWidth' => 'md',
    'title' => null,
    'subtitle' => null,
])

@php
    $widthClass = match($maxWidth) {
        'sm' => 'sm:max-w-md',
        'lg' => 'sm:max-w-2xl',
        'xl' => 'sm:max-w-4xl',
        default => 'sm:max-w-lg',
    };
@endphp

@once
    <style>[x-cloak] { display: none !important; }</style>
@endonce

<div x-data="{ open: @entangle($wire) }"
     x-show="open"
     x-cloak
     @keydown.escape.window="open = false"
     class="relative z-50">

    <div x-show="open"
         x-transition.opacity.duration.150ms
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
         @click="open = false"></div>

    <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto" @click.self="open = false">
        <div class="flex min-h-full items-end justify-center p-0 sm:items-center sm:p-4">
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-8 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 sm:scale-95"
                 class="relative flex max-h-[92vh] w-full flex-col overflow-hidden rounded-t-3xl bg-white shadow-2xl sm:max-h-[88vh] sm:rounded-2xl {{ $widthClass }} dark:bg-slate-900 dark:ring-1 dark:ring-slate-800">

                <div class="mx-auto mt-2 h-1 w-10 rounded-full bg-slate-300 sm:hidden dark:bg-slate-700"></div>

                @if($title)
                    <div class="flex flex-shrink-0 items-center justify-between gap-3 border-b border-slate-200 px-6 py-4 dark:border-slate-800">
                        <div class="min-w-0">
                            <h3 class="truncate text-base font-semibold text-slate-900 dark:text-slate-50">{{ $title }}</h3>
                            @if($subtitle)
                                <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
                            @endif
                        </div>
                        <button type="button" @click="open = false" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-slate-200" aria-label="Kapat">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @endif

                <div class="min-h-0 flex-1 overflow-y-auto px-6 py-5">{{ $slot }}</div>

                @isset($footer)
                    <div class="flex flex-shrink-0 items-center justify-end gap-2 border-t border-slate-200 bg-slate-50 px-6 py-4 dark:border-slate-800 dark:bg-slate-950/50">{{ $footer }}</div>
                @endisset
            </div>
        </div>
    </div>
</div>
