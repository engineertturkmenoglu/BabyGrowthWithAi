@props([
    'state' => 'showModal',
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
    <style>
        [x-cloak] { display: none !important; }

        /* Premium admin modal — matches ap-admin vocabulary */
        .ap-modal-backdrop {
            background:
                radial-gradient(ellipse 90% 60% at 50% -20%, rgba(217, 70, 239, 0.22), transparent 55%),
                radial-gradient(ellipse 70% 50% at 100% 100%, rgba(34, 211, 238, 0.15), transparent 50%),
                rgba(15, 23, 42, 0.65) !important;
        }
        .ap-modal-sheet {
            --ap-violet: rgb(139, 92, 246);
            --ap-indigo: rgb(99, 102, 241);
            background: linear-gradient(165deg, rgba(255, 255, 255, 0.99) 0%, rgba(248, 250, 252, 0.94) 100%) !important;
            border: 1px solid rgba(226, 232, 240, 0.92) !important;
            box-shadow:
                0 0 0 1px rgba(255, 255, 255, 0.5) inset,
                0 28px 64px -24px rgba(15, 23, 42, 0.35),
                0 12px 40px -18px rgba(124, 58, 237, 0.12) !important;
        }
        .dark .ap-modal-sheet {
            background: linear-gradient(165deg, rgba(15, 23, 42, 0.96) 0%, rgba(15, 23, 42, 0.88) 100%) !important;
            border-color: rgba(51, 65, 85, 0.7) !important;
            box-shadow:
                0 0 0 1px rgba(255, 255, 255, 0.05) inset,
                0 32px 64px -20px rgba(0, 0, 0, 0.65),
                0 12px 36px -16px rgba(124, 58, 237, 0.15) !important;
        }

        .ap-modal-header-strip {
            position: relative;
            border-bottom-color: rgba(226, 232, 240, 0.95);
        }
        .dark .ap-modal-header-strip {
            border-bottom-color: rgba(51, 65, 85, 0.55);
        }
        .ap-modal-header-strip::after {
            content: "";
            position: absolute;
            left: 1.5rem;
            right: 1.5rem;
            bottom: -1px;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--ap-violet), var(--ap-indigo), transparent);
            opacity: 0.8;
            pointer-events: none;
        }

        .ap-modal-title {
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.2;
            color: rgb(15, 23, 42);
        }
        .dark .ap-modal-title {
            color: rgb(248, 250, 252);
        }
        @supports ((-webkit-background-clip: text) or (background-clip: text)) {
            .ap-modal-title {
                background: linear-gradient(120deg, rgb(15, 23, 42) 0%, rgb(51, 65, 85) 48%, rgb(91, 33, 182) 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            .dark .ap-modal-title {
                background: linear-gradient(120deg, rgb(248, 250, 252) 0%, rgb(203, 213, 225) 42%, rgb(196, 181, 253) 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
        }

        .ap-modal-footer {
            background: linear-gradient(180deg, rgba(248, 250, 252, 0.85), rgba(241, 245, 249, 0.65)) !important;
            border-top-color: rgba(226, 232, 240, 0.9) !important;
        }
        .dark .ap-modal-footer {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.9), rgba(2, 6, 23, 0.75)) !important;
            border-top-color: rgba(51, 65, 85, 0.55) !important;
        }
    </style>
@endonce

{{-- $wire.entangle: Livewire kökü içinde çalışır; @entangle direktifi anonim bileşende ortam hatasına yol açabiliyor --}}
<div x-data="{ open: $wire.entangle('{{ $state }}').live }"
     x-show="open"
     x-cloak
     @keydown.escape.window="open = false"
     class="relative z-50">

    <div x-show="open"
         x-transition.opacity.duration.150ms
         class="ap-modal-backdrop fixed inset-0 backdrop-blur-md"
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
                 class="ap-modal-sheet relative flex max-h-[92vh] w-full flex-col overflow-hidden rounded-t-3xl shadow-2xl sm:max-h-[88vh] sm:rounded-2xl {{ $widthClass }}">

                <div class="mx-auto mt-2 h-1 w-10 rounded-full bg-slate-300/90 sm:hidden dark:bg-slate-600"></div>

                @if($title)
                    <div class="ap-modal-header-strip flex flex-shrink-0 items-center justify-between gap-3 border-b px-6 py-4">
                        <div class="min-w-0">
                            <h3 class="ap-modal-title truncate text-base">{{ $title }}</h3>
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
                    <div class="ap-modal-footer flex flex-shrink-0 items-center justify-end gap-2 border-t px-6 py-4">{{ $footer }}</div>
                @endisset
            </div>
        </div>
    </div>
</div>
