<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Mobile / PWA / WebView native feel --}}
    <meta name="theme-color" content="#08111f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BabyGrowthWithAi">
    <meta name="format-detection" content="telephone=no">

    <title>{{ config('app.name', 'BabyGrowthWithAi') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --auth-bg: #08111f;
            --auth-line: rgba(148, 163, 184, 0.18);
            --auth-text: rgba(226, 232, 240, 0.74);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(124, 58, 237, 0.26), transparent 26%),
                radial-gradient(circle at bottom right, rgba(37, 99, 235, 0.22), transparent 30%),
                linear-gradient(180deg, #06101d 0%, #091425 100%);
        }

        .auth-shell {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(390px, .76fr);
            gap: 28px;
            align-items: center;
            padding: 28px 0;
        }

        .auth-side {
            position: relative;
            overflow: hidden;
            min-height: 680px;
            border-radius: 38px;
            padding: 34px;
            border: 1px solid var(--auth-line);
            background:
                radial-gradient(circle at 22% 18%, rgba(168, 85, 247, 0.22), transparent 28%),
                radial-gradient(circle at 82% 12%, rgba(59, 130, 246, 0.18), transparent 24%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.9), rgba(10, 17, 31, 0.78));
            box-shadow: 0 36px 90px rgba(2, 6, 23, 0.38);
            color: white;
        }

        .auth-side::before,
        .auth-side::after {
            content: "";
            position: absolute;
            border-radius: 9999px;
            filter: blur(90px);
            pointer-events: none;
            opacity: 0.45;
        }

        .auth-side::before {
            width: 280px;
            height: 280px;
            left: -80px;
            top: 90px;
            background: rgba(124, 58, 237, 0.36);
        }

        .auth-side::after {
            width: 240px;
            height: 240px;
            right: -60px;
            bottom: 80px;
            background: rgba(37, 99, 235, 0.28);
        }

        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: white;
            text-decoration: none;
        }

        .auth-brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
            box-shadow: 0 18px 38px rgba(37, 99, 235, 0.25);
        }

        .auth-copy {
            position: relative;
            z-index: 1;
            margin-top: 78px;
            max-width: 520px;
        }

        .auth-copy-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: rgba(255, 255, 255, 0.04);
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .auth-copy-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: linear-gradient(135deg, #8b5cf6, #60a5fa);
        }

        .auth-copy h1 {
            margin: 18px 0 0;
            font-size: clamp(36px, 5vw, 56px);
            line-height: 1.02;
            letter-spacing: -0.05em;
            font-weight: 900;
        }

        .auth-copy p {
            margin-top: 18px;
            color: var(--auth-text);
            font-size: 17px;
            line-height: 1.8;
        }

        .auth-points {
            display: grid;
            gap: 14px;
            margin-top: 34px;
        }

        .auth-point {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(148, 163, 184, 0.12);
        }

        .auth-point-mark {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(16, 185, 129, 0.14);
            color: #6ee7b7;
            font-size: 14px;
            font-weight: 800;
            flex: 0 0 28px;
        }

        .auth-point-title {
            font-size: 14px;
            font-weight: 700;
            color: #f8fafc;
        }

        .auth-point-copy {
            margin-top: 4px;
            font-size: 13px;
            line-height: 1.7;
            color: rgba(226, 232, 240, 0.62);
        }

        .auth-card-wrap {
            display: flex;
            justify-content: center;
            position: relative;
        }

        .auth-card {
            position: relative;
            width: min(100%, 430px);
            border-radius: 38px;
            padding: 14px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.04)),
                rgba(15, 11, 30, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow:
                0 34px 90px rgba(2, 6, 23, 0.52),
                0 0 0 1px rgba(255, 255, 255, 0.06) inset;
            color: #f8fafc;
            backdrop-filter: blur(26px) saturate(150%);
            -webkit-backdrop-filter: blur(26px) saturate(150%);
        }

        .auth-card::before {
            content: "";
            display: block;
            width: 74px;
            height: 5px;
            margin: 3px auto 14px;
            border-radius: 999px;
            background: rgba(226, 232, 240, 0.32);
        }

        .auth-card-inner {
            border-radius: 29px;
            padding: 26px 24px 24px;
            background:
                radial-gradient(circle at 18% 0%, rgba(124, 58, 237, 0.22), transparent 32%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.76), rgba(8, 13, 27, 0.84));
            border: 1px solid rgba(148, 163, 184, 0.12);
        }

        .auth-card h1,
        .auth-card h2,
        .auth-card h3,
        .auth-card label {
            color: #f8fafc !important;
        }

        .auth-card p,
        .auth-card .text-slate-500,
        .auth-card .text-slate-600,
        .auth-card [class*="text-slate"] {
            color: rgba(226, 232, 240, 0.68) !important;
        }

        .auth-card a {
            color: #c4b5fd !important;
            font-weight: 700;
        }

        .auth-card input,
        .auth-card select,
        .auth-card textarea {
            min-height: 52px;
            border-radius: 17px !important;
            background: rgba(255, 255, 255, 0.055) !important;
            border: 1px solid rgba(148, 163, 184, 0.18) !important;
            color: #f8fafc !important;
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.04) inset !important;
        }

        .auth-card input:focus,
        .auth-card select:focus,
        .auth-card textarea:focus {
            border-color: rgba(139, 92, 246, 0.7) !important;
            background: rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2) !important;
        }

        .auth-card input::placeholder {
            color: rgba(226, 232, 240, 0.35) !important;
        }

        .auth-card input[type="checkbox"] {
            min-height: 0;
            width: 19px;
            height: 19px;
            border-radius: 7px !important;
            background: rgba(255, 255, 255, 0.06) !important;
        }

        .auth-card button[type="submit"] {
            min-height: 54px;
            border-radius: 18px !important;
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 46%, #38bdf8 100%) !important;
            color: #fff !important;
            box-shadow: 0 20px 42px rgba(124, 58, 237, 0.42) !important;
            border: 0 !important;
        }

        .auth-footer {
            margin-top: 22px;
            text-align: center;
            font-size: 12px;
            color: rgba(226, 232, 240, 0.34);
        }

        @media (max-width: 980px) {
            .auth-shell {
                grid-template-columns: 1fr;
                padding: 20px 0;
            }

            .auth-side {
                min-height: auto;
                padding: 28px;
            }

            .auth-copy {
                margin-top: 44px;
            }
        }

        /* ═══════════════════════════════════════════
           Modern dark mobile-app design (≤ 640px)
        ═══════════════════════════════════════════ */
        @media (max-width: 640px) {
            html {
                -webkit-tap-highlight-color: transparent;
                -webkit-text-size-adjust: 100%;
                background: #06060f;
            }
            body {
                position: relative;
                min-height: 100dvh;
                background:
                    radial-gradient(ellipse 110% 55% at 0% 0%, rgba(124, 58, 237, 0.55) 0%, transparent 55%),
                    radial-gradient(ellipse 90% 50% at 100% 0%, rgba(236, 72, 153, 0.38) 0%, transparent 50%),
                    radial-gradient(ellipse 100% 60% at 50% 110%, rgba(37, 99, 235, 0.32) 0%, transparent 55%),
                    linear-gradient(180deg, #06060f 0%, #0a0418 55%, #050911 100%);
                touch-action: manipulation;
                overscroll-behavior-y: none;
                -webkit-user-select: none;
                user-select: none;
            }
            body::before, body::after {
                content: "";
                position: fixed;
                border-radius: 9999px;
                pointer-events: none;
                filter: blur(80px);
                z-index: 0;
            }
            body::before {
                width: 320px; height: 320px;
                left: -80px; top: -40px;
                background: rgba(139, 92, 246, 0.32);
            }
            body::after {
                width: 280px; height: 280px;
                right: -80px; bottom: -40px;
                background: rgba(59, 130, 246, 0.22);
            }
            input, textarea, p, h1, h2, h3, h4, h5, h6, span, a, li {
                -webkit-user-select: text; user-select: text;
            }

            /* Layout: vertical column, full viewport */
            .auth-shell {
                position: relative;
                z-index: 1;
                width: 100%;
                min-height: 100dvh;
                margin: 0;
                padding: 0;
                gap: 0;
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr auto;
                align-items: stretch;
            }

            /* Top hero section: brand + headline (NO marketing card) */
            .auth-side {
                min-height: 0;
                padding: max(1rem, calc(env(safe-area-inset-top) + 0.75rem)) 22px 8px;
                border-radius: 0;
                background: transparent;
                border: 0;
                box-shadow: none;
                color: #fff;
                display: flex;
                flex-direction: column;
                gap: 22px;
                overflow: visible;
            }
            .auth-side::before, .auth-side::after { display: none; }

            .auth-brand {
                color: #fff;
                gap: 12px;
                align-items: center;
            }
            .auth-brand-mark {
                width: 44px;
                height: 44px;
                border-radius: 14px;
                box-shadow: 0 18px 38px rgba(124, 58, 237, 0.50), 0 0 0 1px rgba(255,255,255,0.08) inset;
            }
            .auth-brand > span:last-child > span:first-child {
                font-size: 16px !important;
                font-weight: 800;
                letter-spacing: -0.02em;
                color: #fff;
            }
            .auth-brand > span:last-child > span:last-child {
                font-size: 12px !important;
                color: rgba(226, 232, 240, 0.55) !important;
                margin-top: 2px !important;
            }

            /* Marketing copy: tighter, hero-style */
            .auth-copy {
                display: block;
                position: relative;
                z-index: 1;
                margin-top: 8px;
                max-width: 100%;
            }
            .auth-points { display: none; }

            .auth-copy-kicker {
                padding: 6px 12px;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.12);
                background: rgba(255, 255, 255, 0.05);
                font-size: 10px !important;
                letter-spacing: 0.16em !important;
                font-weight: 700;
                color: rgba(226, 232, 240, 0.85);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
            }
            .auth-copy-dot { width: 6px; height: 6px; }

            .auth-copy h1 {
                margin: 14px 0 0 !important;
                font-size: 30px !important;
                line-height: 1.05 !important;
                letter-spacing: -0.035em !important;
                font-weight: 900 !important;
                background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 45%, #c4b5fd 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            .auth-copy p {
                margin-top: 10px !important;
                font-size: 14px !important;
                line-height: 1.55 !important;
                color: rgba(226, 232, 240, 0.65) !important;
            }

            /* Auth card: dark glass, modern mobile-app look */
            .auth-card-wrap {
                padding: 18px 16px 0;
                align-items: stretch;
                width: 100%;
                position: relative;
                z-index: 1;
            }
            .auth-card {
                width: 100%;
                max-width: 480px;
                margin: 0 auto;
                padding: 12px;
                border-radius: 26px;
                background: rgba(15, 11, 30, 0.72) !important;
                border: 1px solid rgba(148, 163, 184, 0.14) !important;
                box-shadow: 0 32px 64px rgba(2, 6, 23, 0.55), 0 1px 0 rgba(255, 255, 255, 0.06) inset !important;
                backdrop-filter: blur(28px) saturate(160%);
                -webkit-backdrop-filter: blur(28px) saturate(160%);
                color: #f8fafc;
            }
            .auth-card::before { margin-bottom: 11px; }
            .auth-card-inner { padding: 22px 20px 24px; border-radius: 22px; }

            /* Force dark theme inside the auth card */
            .auth-card * { color: inherit; }
            .auth-card h1, .auth-card h2, .auth-card h3, .auth-card label { color: #f8fafc !important; }
            .auth-card p, .auth-card .text-slate-500, .auth-card .text-slate-600,
            .auth-card [class*="text-slate"] { color: rgba(226, 232, 240, 0.72) !important; }

            /* Inputs */
            .auth-card input,
            .auth-card select,
            .auth-card textarea {
                font-size: 16px !important;
                min-height: 50px;
                border-radius: 14px !important;
                background: rgba(255, 255, 255, 0.04) !important;
                border: 1px solid rgba(148, 163, 184, 0.18) !important;
                color: #f8fafc !important;
                padding: 0 14px !important;
                transition: border-color 0.18s ease, background 0.18s ease;
            }
            .auth-card textarea { padding: 12px 14px !important; }
            .auth-card input:focus,
            .auth-card select:focus,
            .auth-card textarea:focus {
                outline: none !important;
                border-color: rgba(139, 92, 246, 0.6) !important;
                background: rgba(255, 255, 255, 0.07) !important;
                box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.18) !important;
            }
            .auth-card input::placeholder { color: rgba(226, 232, 240, 0.35) !important; }

            /* Buttons: full-width gradient primary, subtle ghost */
            .auth-card button[type="submit"],
            .auth-card .x-primary-button {
                width: 100%;
                justify-content: center;
                min-height: 52px;
                font-size: 15px;
                font-weight: 700;
                letter-spacing: 0.01em;
                border-radius: 14px !important;
                background: linear-gradient(135deg, #7c3aed 0%, #6366f1 50%, #3b82f6 100%) !important;
                color: #fff !important;
                border: 0 !important;
                box-shadow: 0 18px 36px rgba(124, 58, 237, 0.40), 0 0 0 1px rgba(255,255,255,0.08) inset !important;
                transition: transform 0.12s ease, box-shadow 0.18s ease;
            }
            .auth-card button[type="submit"]:active,
            .auth-card .x-primary-button:active {
                transform: scale(0.98);
                box-shadow: 0 10px 24px rgba(124, 58, 237, 0.35) !important;
            }

            .auth-card a, .auth-card button { -webkit-tap-highlight-color: transparent; }
            .auth-card a {
                color: #c4b5fd !important;
                font-weight: 600;
            }

            /* Checkbox label tweak */
            .auth-card input[type="checkbox"] {
                min-height: 0;
                width: 18px;
                height: 18px;
                background: rgba(255,255,255,0.05) !important;
                border: 1px solid rgba(148, 163, 184, 0.3) !important;
            }

            /* Info box (login_info_box etc) */
            .auth-card .bg-slate-50 {
                background: rgba(255, 255, 255, 0.03) !important;
                border-color: rgba(148, 163, 184, 0.12) !important;
                color: rgba(226, 232, 240, 0.6) !important;
            }
            .auth-card [class*="border-slate-200"] {
                border-color: rgba(148, 163, 184, 0.14) !important;
            }

            .auth-footer {
                position: relative;
                z-index: 1;
                margin-top: 22px;
                padding: 0 22px max(0.875rem, env(safe-area-inset-bottom));
                color: rgba(226, 232, 240, 0.35);
                font-size: 11px;
            }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    <div class="auth-shell">
        <section class="auth-side">
            <a href="{{ route('home') }}" class="auth-brand">
                <span class="auth-brand-mark">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </span>
                <span>
                    <span style="display:block;font-size:16px;font-weight:800;letter-spacing:-.03em;">BabyGrowthWithAi</span>
                    <span style="display:block;margin-top:3px;font-size:12px;color:rgba(226,232,240,.52);">{{ __('messages.ai_child_dev_coach') }}</span>
                </span>
            </a>

            <div class="auth-copy">
                <span class="auth-copy-kicker">
                    <span class="auth-copy-dot"></span>
                    {{ __('messages.auth_kicker') }}
                </span>

                <h1>
                    {{ __('messages.auth_headline') }}
                </h1>

                <p>
                    {{ __('messages.auth_description') }}
                </p>

                <div class="auth-points">
                    <div class="auth-point">
                        <span class="auth-point-mark">✓</span>
                        <div>
                            <div class="auth-point-title">{{ __('messages.auth_point1_title') }}</div>
                            <div class="auth-point-copy">{{ __('messages.auth_point1_copy') }}</div>
                        </div>
                    </div>
                    <div class="auth-point">
                        <span class="auth-point-mark">✓</span>
                        <div>
                            <div class="auth-point-title">{{ __('messages.auth_point2_title') }}</div>
                            <div class="auth-point-copy">{{ __('messages.auth_point2_copy') }}</div>
                        </div>
                    </div>
                    <div class="auth-point">
                        <span class="auth-point-mark">✓</span>
                        <div>
                            <div class="auth-point-title">{{ __('messages.auth_point3_title') }}</div>
                            <div class="auth-point-copy">{{ __('messages.auth_point3_copy') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="auth-card-wrap">
            <div class="auth-card">
                <div class="auth-card-inner">
                    {{ $slot }}
                </div>
            </div>
        </section>
    </div>

    <div class="auth-footer">&copy; {{ date('Y') }} BabyGrowthWithAi</div>
</body>
</html>
