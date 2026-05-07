@props([
    'wire' => 'showModal',  // Livewire property name OR alpine state expression
    'maxWidth' => 'md',      // sm | md | lg | xl
    'title' => null,
    'subtitle' => null,
])

@php
    $widthClass = match($maxWidth) {
        'sm' => 'ax-modal-sm',
        'lg' => 'ax-modal-lg',
        'xl' => 'ax-modal-xl',
        default => 'ax-modal-md',
    };
@endphp

<x-ax-styles />

<div x-data="{ open: @entangle($wire) }"
     x-show="open"
     x-cloak
     @keydown.escape.window="open = false"
     class="ax">
    <div x-show="open" x-transition.opacity.duration.150ms class="ax-modal-backdrop" @click="open = false"></div>
    <div x-show="open" class="ax-modal-wrap" @click.self="open = false">
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-8 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 sm:scale-95"
             class="ax-modal {{ $widthClass }}">
            <div class="ax-modal-grab"></div>
            @if($title)
                <div class="ax-modal-head">
                    <div class="min-w-0">
                        <h3 class="truncate text-base font-black text-slate-900 dark:text-slate-50">{{ $title }}</h3>
                        @if($subtitle)
                            <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
                        @endif
                    </div>
                    <button type="button" @click="open = false" class="ax-btn ax-btn-icon ax-btn-ghost" aria-label="Kapat">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
            <div class="ax-modal-body ax-scroll">{{ $slot }}</div>
            @isset($footer)
                <div class="ax-modal-foot">{{ $footer }}</div>
            @endisset
        </div>
    </div>
</div>
