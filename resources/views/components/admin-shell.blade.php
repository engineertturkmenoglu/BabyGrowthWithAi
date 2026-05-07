@props(['title' => null, 'subtitle' => null])

@once
    <style>
        [x-cloak] { display: none !important; }

        @keyframes ap-float {
            0%, 100% { opacity: 0.55; transform: translateY(0) scale(1); }
            50% { opacity: 0.75; transform: translateY(-6px) scale(1.03); }
        }

        /* —— Lively premium admin scope —— */
        .ap-admin {
            position: relative;
            isolation: isolate;
            --ap-violet: rgb(139, 92, 246);
            --ap-fuchsia: rgb(217, 70, 239);
            --ap-indigo: rgb(99, 102, 241);
            --ap-cyan: rgb(34, 211, 238);
            --ap-amber: rgb(251, 191, 36);
        }

        .ap-admin::before {
            content: "";
            position: absolute;
            inset: -4rem -2rem -2rem -2rem;
            z-index: 0;
            pointer-events: none;
            opacity: 1;
            background:
                radial-gradient(ellipse 100% 80% at 0% -20%, rgba(139, 92, 246, 0.28), transparent 50%),
                radial-gradient(ellipse 80% 70% at 100% -10%, rgba(217, 70, 239, 0.22), transparent 48%),
                radial-gradient(ellipse 65% 60% at 88% 100%, rgba(34, 211, 238, 0.16), transparent 52%),
                radial-gradient(ellipse 55% 50% at 10% 100%, rgba(251, 191, 36, 0.12), transparent 50%),
                linear-gradient(180deg, rgba(248, 250, 252, 0.5) 0%, rgba(255, 255, 255, 0.92) 100%);
            animation: ap-float 14s ease-in-out infinite;
        }

        .dark .ap-admin::before {
            background:
                radial-gradient(ellipse 100% 80% at 0% -20%, rgba(139, 92, 246, 0.32), transparent 50%),
                radial-gradient(ellipse 80% 70% at 100% -10%, rgba(217, 70, 239, 0.26), transparent 48%),
                radial-gradient(ellipse 65% 60% at 88% 100%, rgba(34, 211, 238, 0.14), transparent 52%),
                radial-gradient(ellipse 55% 50% at 10% 100%, rgba(251, 113, 133, 0.1), transparent 50%),
                linear-gradient(180deg, rgba(2, 6, 23, 0.65) 0%, rgba(15, 23, 42, 0.94) 100%);
        }

        .ap-admin-inner {
            position: relative;
            z-index: 1;
        }

        .ap-admin-header {
            position: relative;
            padding: 1.25rem 1.25rem 1.75rem;
            margin: 0 -0.75rem 1.75rem;
            border-radius: 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.55);
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.78) 0%,
                rgba(250, 245, 255, 0.65) 40%,
                rgba(239, 246, 255, 0.55) 100%
            );
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.9) inset,
                0 20px 50px -28px rgba(139, 92, 246, 0.45),
                0 14px 40px -30px rgba(34, 211, 238, 0.2);
            backdrop-filter: blur(14px);
        }
        .dark .ap-admin-header {
            border-color: rgba(148, 163, 184, 0.2);
            background: linear-gradient(
                135deg,
                rgba(15, 23, 42, 0.85) 0%,
                rgba(49, 46, 129, 0.35) 48%,
                rgba(17, 24, 39, 0.9) 100%
            );
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.06) inset,
                0 24px 60px -24px rgba(139, 92, 246, 0.35),
                0 12px 40px -28px rgba(6, 182, 212, 0.12);
        }
        .ap-admin-header::after {
            content: "";
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: 0;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(
                90deg,
                var(--ap-violet),
                var(--ap-fuchsia),
                var(--ap-cyan),
                var(--ap-indigo)
            );
            opacity: 0.9;
            filter: saturate(1.15);
        }

        .ap-admin-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            background: linear-gradient(120deg, rgba(139, 92, 246, 0.15), rgba(217, 70, 239, 0.12));
            border: 1px solid rgba(139, 92, 246, 0.35);
            color: rgb(109, 40, 217);
            box-shadow: 0 0 24px -4px rgba(139, 92, 246, 0.5);
        }
        .dark .ap-admin-eyebrow {
            color: rgb(216, 180, 254);
            border-color: rgba(167, 139, 250, 0.35);
            background: linear-gradient(120deg, rgba(139, 92, 246, 0.25), rgba(217, 70, 239, 0.15));
            box-shadow: 0 0 28px -4px rgba(167, 139, 250, 0.35);
        }

        .ap-admin-title {
            margin-top: 0.85rem;
            font-size: clamp(1.6rem, 2.8vw, 2.05rem);
            font-weight: 900;
            letter-spacing: -0.035em;
            line-height: 1.15;
            color: rgb(15, 23, 42);
        }
        .dark .ap-admin-title {
            color: rgb(248, 250, 252);
        }
        @supports ((-webkit-background-clip: text) or (background-clip: text)) {
            .ap-admin-title {
                background: linear-gradient(
                    115deg,
                    rgb(15, 23, 42) 10%,
                    rgb(109, 40, 217) 55%,
                    rgb(217, 70, 239) 88%
                );
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            .dark .ap-admin-title {
                background: linear-gradient(
                    115deg,
                    rgb(248, 250, 252) 5%,
                    rgb(216, 180, 254) 45%,
                    rgb(167, 243, 208) 95%
                );
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
        }

        /* Glass-lift cards */
        .ap-admin .rounded-2xl.border.border-slate-200.bg-white.shadow-sm,
        .ap-admin .rounded-2xl.border.border-slate-200.bg-white {
            background: linear-gradient(
                158deg,
                rgba(255, 255, 255, 0.97) 0%,
                rgba(250, 245, 255, 0.55) 45%,
                rgba(240, 249, 255, 0.75) 100%
            ) !important;
            border-color: rgba(167, 139, 250, 0.25) !important;
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.95) inset,
                0 16px 48px -28px rgba(139, 92, 246, 0.28),
                0 12px 40px -26px rgba(34, 211, 238, 0.12),
                0 0 0 1px rgba(255, 255, 255, 0.6) inset !important;
        }

        .dark .ap-admin .rounded-2xl.border.border-slate-200.bg-white.shadow-sm,
        .dark .ap-admin .rounded-2xl.border.border-slate-200.bg-white,
        .ap-admin .rounded-2xl.border.border-slate-800.bg-slate-900.shadow-sm,
        .ap-admin .rounded-2xl.border.border-slate-800.bg-slate-900 {
            background: linear-gradient(
                158deg,
                rgba(15, 23, 42, 0.95) 0%,
                rgba(30, 27, 75, 0.35) 50%,
                rgba(15, 23, 42, 0.88) 100%
            ) !important;
            border-color: rgba(99, 102, 241, 0.25) !important;
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.06) inset,
                0 22px 56px -24px rgba(139, 92, 246, 0.25),
                0 14px 40px -22px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(148, 163, 184, 0.1) inset !important;
        }

        .ap-admin .rounded-2xl.border.border-slate-200.bg-white.p-5.shadow-sm:hover,
        .ap-admin .rounded-2xl.border.border-slate-800.bg-slate-900.p-5.shadow-sm:hover {
            transform: translateY(-2px);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .ap-admin button[type="button"].group:hover,
        .ap-admin a.group:hover {
            box-shadow: 0 16px 42px -18px rgba(217, 70, 239, 0.4);
        }

        .ap-admin .ap-thread-surface {
            background: linear-gradient(
                180deg,
                rgba(250, 245, 255, 0.6) 0%,
                rgba(240, 249, 255, 0.45) 100%
            ) !important;
            border-color: rgba(167, 139, 250, 0.3) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.75),
                0 16px 48px -26px rgba(139, 92, 246, 0.18) !important;
        }
        .dark .ap-admin .ap-thread-surface {
            background: linear-gradient(
                180deg,
                rgba(30, 27, 75, 0.28) 0%,
                rgba(15, 23, 42, 0.55) 100%
            ) !important;
            border-color: rgba(99, 102, 241, 0.28) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.05),
                0 18px 50px -24px rgba(0, 0, 0, 0.55) !important;
        }

        .ap-admin a.rounded-xl.bg-violet-600,
        .ap-admin button.rounded-xl.bg-violet-600 {
            box-shadow: 0 14px 36px -10px rgba(139, 92, 246, 0.6);
        }
    </style>
@endonce

<div {{ $attributes->merge(['class' => 'ap-admin']) }}>
    <div class="ap-admin-inner">
        @if($title)
            <div class="ap-admin-header flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <div class="ap-admin-eyebrow">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-gradient-to-br from-violet-500 via-fuchsia-500 to-cyan-400 shadow-md shadow-violet-500/50"></span>
                        Admin
                    </div>
                    <h1 class="ap-admin-title">{{ $title }}</h1>
                    @if($subtitle)
                        <p class="mt-2 max-w-2xl text-sm font-medium leading-relaxed text-slate-600 dark:text-slate-300">{{ $subtitle }}</p>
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
