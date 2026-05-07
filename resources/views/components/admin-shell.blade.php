@props(['title' => null, 'subtitle' => null])

@once
    <style>
        [x-cloak] { display: none !important; }

        /* —— Premium admin scope —— */
        .ap-admin {
            position: relative;
            isolation: isolate;
            --ap-violet: rgb(124, 58, 237);
            --ap-indigo: rgb(79, 70, 229);
        }

        .ap-admin::before {
            content: "";
            position: absolute;
            inset: -2rem -1rem 0 -1rem;
            z-index: 0;
            pointer-events: none;
            opacity: 0.55;
            background:
                radial-gradient(ellipse 80% 55% at 12% -10%, rgba(124, 58, 237, 0.16), transparent 55%),
                radial-gradient(ellipse 65% 50% at 92% 0%, rgba(14, 165, 233, 0.1), transparent 50%),
                radial-gradient(ellipse 50% 40% at 50% 100%, rgba(99, 102, 241, 0.08), transparent 55%);
        }

        .dark .ap-admin::before {
            opacity: 0.42;
            background:
                radial-gradient(ellipse 80% 55% at 12% -10%, rgba(124, 58, 237, 0.22), transparent 55%),
                radial-gradient(ellipse 65% 50% at 92% 0%, rgba(14, 165, 233, 0.12), transparent 50%),
                radial-gradient(ellipse 55% 45% at 50% 100%, rgba(99, 102, 241, 0.1), transparent 55%);
        }

        .ap-admin-inner {
            position: relative;
            z-index: 1;
        }

        /* Header */
        .ap-admin-header {
            position: relative;
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
        }
        .dark .ap-admin-header {
            border-bottom-color: rgba(51, 65, 85, 0.55);
        }
        .ap-admin-header::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -1px;
            height: 2px;
            width: min(280px, 55%);
            border-radius: 999px;
            background: linear-gradient(90deg, var(--ap-violet), var(--ap-indigo), transparent);
            opacity: 0.85;
        }

        .ap-admin-title {
            font-size: clamp(1.5rem, 2.4vw, 1.85rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.15;
            color: rgb(15, 23, 42);
        }
        .dark .ap-admin-title {
            color: rgb(248, 250, 252);
        }
        @supports ((-webkit-background-clip: text) or (background-clip: text)) {
            .ap-admin-title {
                background: linear-gradient(120deg, rgb(15, 23, 42) 0%, rgb(51, 65, 85) 45%, rgb(91, 33, 182) 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            .dark .ap-admin-title {
                background: linear-gradient(120deg, rgb(248, 250, 252) 0%, rgb(203, 213, 225) 40%, rgb(196, 181, 253) 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
        }

        /* Elevate common admin “card” patterns used across Livewire views */
        .ap-admin .rounded-2xl.border.border-slate-200.bg-white.shadow-sm,
        .ap-admin .rounded-2xl.border.border-slate-200.bg-white {
            background: linear-gradient(165deg, rgba(255, 255, 255, 0.98) 0%, rgba(248, 250, 252, 0.92) 100%) !important;
            border-color: rgb(203 213 225) !important;
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.7) inset,
                0 14px 40px -18px rgba(15, 23, 42, 0.18),
                0 0 0 1px rgba(255, 255, 255, 0.35) inset !important;
        }

        .dark .ap-admin .rounded-2xl.border.border-slate-200.bg-white.shadow-sm,
        .dark .ap-admin .rounded-2xl.border.border-slate-200.bg-white,
        .ap-admin .rounded-2xl.border.border-slate-800.bg-slate-900.shadow-sm,
        .ap-admin .rounded-2xl.border.border-slate-800.bg-slate-900 {
            background: linear-gradient(165deg, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.78) 100%) !important;
            border-color: rgba(51, 65, 85, 0.65) !important;
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.04) inset,
                0 18px 48px -22px rgba(0, 0, 0, 0.55),
                0 0 0 1px rgba(148, 163, 184, 0.08) inset !important;
        }

        /* KPI / small metric tiles */
        .ap-admin .rounded-2xl.border.border-slate-200.bg-white.p-5.shadow-sm:hover,
        .ap-admin .rounded-2xl.border.border-slate-800.bg-slate-900.p-5.shadow-sm:hover {
            transform: translateY(-1px);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        /* List rows & buttons: subtle hover */
        .ap-admin button[type="button"].group:hover,
        .ap-admin a.group:hover {
            box-shadow: 0 12px 32px -20px rgba(124, 58, 237, 0.35);
        }

        /* Chat thread panel (support detail — class on wrapper) */
        .ap-admin .ap-thread-surface {
            background: linear-gradient(180deg, rgba(248, 250, 252, 0.85) 0%, rgba(241, 245, 249, 0.5) 100%) !important;
            border-color: rgb(203 213 225) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.65),
                0 12px 36px -24px rgba(15, 23, 42, 0.2) !important;
        }
        .dark .ap-admin .ap-thread-surface {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.65) 0%, rgba(15, 23, 42, 0.4) 100%) !important;
            border-color: rgba(51, 65, 85, 0.65) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.04),
                0 14px 40px -26px rgba(0, 0, 0, 0.5) !important;
        }

        /* Primary CTAs in admin header actions */
        .ap-admin a.rounded-xl.bg-violet-600,
        .ap-admin button.rounded-xl.bg-violet-600 {
            box-shadow: 0 10px 28px -10px rgba(124, 58, 237, 0.55);
        }
    </style>
@endonce

<div {{ $attributes->merge(['class' => 'ap-admin']) }}>
    <div class="ap-admin-inner">
        @if($title)
            <div class="ap-admin-header flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <div class="mb-2 inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-violet-600 dark:text-violet-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-gradient-to-br from-violet-500 to-indigo-600 shadow-sm shadow-violet-500/40"></span>
                        Admin
                    </div>
                    <h1 class="ap-admin-title">{{ $title }}</h1>
                    @if($subtitle)
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $subtitle }}</p>
                    @endif
                </div>
                @isset($actions)
                    <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                @endisset
            </div>
        @endif

        {{ $slot }}
    </div>
</div>
