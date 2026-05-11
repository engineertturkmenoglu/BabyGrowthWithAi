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
            width: min(1160px, calc(100% - 32px));
            margin: 0 auto;
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(420px, .9fr);
            gap: 28px;
            align-items: center;
            padding: 28px 0;
        }

        .auth-side {
            position: relative;
            overflow: hidden;
            min-height: 680px;
            border-radius: 32px;
            padding: 36px;
            border: 1px solid var(--auth-line);
            background:
                radial-gradient(circle at top right, rgba(96, 165, 250, 0.18), transparent 28%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.9), rgba(10, 17, 31, 0.84));
            box-shadow: 0 32px 80px rgba(2, 6, 23, 0.34);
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
        }

        .auth-card {
            width: min(100%, 480px);
            border-radius: 32px;
            padding: 34px;
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 36px 90px rgba(15, 23, 42, 0.14);
            color: #0f172a;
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

        /* ───────── Native-app mobile (≤ 640px) ───────── */
        @media (max-width: 640px) {
            html, body {
                height: 100%;
                background: #f6f4ff;
                background-image:
                    radial-gradient(ellipse 100% 60% at 5% 0%, rgba(124, 58, 237, 0.20) 0%, transparent 55%),
                    radial-gradient(ellipse 90% 55% at 100% 0%, rgba(236, 72, 153, 0.16) 0%, transparent 55%),
                    radial-gradient(ellipse 80% 60% at 50% 100%, rgba(6, 182, 212, 0.12) 0%, transparent 55%),
                    linear-gradient(180deg, #faf7ff 0%, #fff5fb 50%, #f3faff 100%);
                -webkit-tap-highlight-color: transparent;
                touch-action: manipulation;
                overscroll-behavior-y: none;
                -webkit-user-select: none;
                user-select: none;
            }
            input, textarea, p, h1, h2, h3, h4, h5, h6, span, a { -webkit-user-select: text; user-select: text; }

            .auth-shell {
                width: 100%;
                min-height: 100dvh;
                margin: 0;
                padding: 0;
                gap: 0;
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr;
                align-items: stretch;
            }

            /* Compact in-page header instead of giant hero side */
            .auth-side {
                min-height: 0;
                padding: max(0.75rem, calc(env(safe-area-inset-top) + 0.5rem)) 18px 16px;
                border-radius: 0;
                background: transparent;
                border: 0;
                box-shadow: none;
                color: #0f172a;
                display: flex;
                flex-direction: column;
                gap: 14px;
            }
            .auth-side::before, .auth-side::after { display: none; }

            .auth-brand { color: #0f172a; gap: 10px; }
            .auth-brand-mark { width: 38px; height: 38px; border-radius: 12px; box-shadow: 0 10px 24px rgba(124, 58, 237, 0.30); }
            .auth-brand > span:last-child > span:first-child { font-size: 15px !important; color: #0f172a; }
            .auth-brand > span:last-child > span:last-child { font-size: 11px !important; color: #64748b !important; }

            /* Hide the marketing copy on mobile — it's a login screen */
            .auth-copy { display: none; }

            /* Card becomes the full screen */
            .auth-card-wrap {
                padding: 4px 16px 0;
                align-items: stretch;
                width: 100%;
            }

            .auth-card {
                width: 100%;
                max-width: 480px;
                margin: 0 auto;
                padding: 22px 20px 28px;
                border-radius: 24px;
                box-shadow: 0 24px 50px rgba(15, 23, 42, 0.10), 0 1px 0 rgba(255, 255, 255, 0.9) inset;
                background: rgba(255, 255, 255, 0.94);
                border-color: rgba(255, 255, 255, 0.85);
            }

            .auth-footer {
                margin-top: 18px;
                padding-bottom: max(1rem, env(safe-area-inset-bottom));
                color: rgba(15, 23, 42, 0.36);
            }

            /* Tap-friendly inputs / buttons */
            .auth-card input, .auth-card select, .auth-card textarea {
                font-size: 16px !important;
                min-height: 48px;
            }
            .auth-card button[type="submit"],
            .auth-card .x-primary-button,
            .auth-card .primary-cta {
                min-height: 50px;
                font-size: 15px;
                letter-spacing: 0.01em;
                width: 100%;
                justify-content: center;
            }
            .auth-card a, .auth-card button { -webkit-tap-highlight-color: transparent; }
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
                {{ $slot }}
            </div>
        </section>
    </div>

    <div class="auth-footer">&copy; {{ date('Y') }} BabyGrowthWithAi</div>
</body>
</html>
