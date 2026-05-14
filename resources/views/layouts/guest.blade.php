<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Mobile / PWA / WebView native --}}
    <meta name="theme-color" content="#06060f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BabyGrowthWithAi">
    <meta name="format-detection" content="telephone=no">

    <title>{{ config('app.name', 'BabyGrowthWithAi') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html, body { background: #06060f; }
        body {
            margin: 0;
            min-height: 100dvh;
            font-family: 'Inter', sans-serif;
            color: #f8fafc;
            -webkit-user-select: none;
            user-select: none;
            touch-action: manipulation;
            overscroll-behavior-y: none;
            position: relative;
            overflow-x: hidden;
        }
        input, textarea, p, h1, h2, h3, h4, h5, h6, span, a, li {
            -webkit-user-select: text;
            user-select: text;
        }

        /* ─── Background orbs (decorative) ─── */
        .auth-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(ellipse 90% 50% at 0% 0%, rgba(124, 58, 237, 0.55) 0%, transparent 55%),
                radial-gradient(ellipse 85% 45% at 100% 0%, rgba(236, 72, 153, 0.36) 0%, transparent 50%),
                radial-gradient(ellipse 100% 55% at 50% 105%, rgba(37, 99, 235, 0.32) 0%, transparent 55%),
                linear-gradient(180deg, #06060f 0%, #0a0418 50%, #050911 100%);
        }
        .auth-bg::before, .auth-bg::after {
            content: "";
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
        }
        .auth-bg::before {
            width: 300px; height: 300px;
            left: -80px; top: -60px;
            background: rgba(139, 92, 246, 0.32);
        }
        .auth-bg::after {
            width: 260px; height: 260px;
            right: -80px; bottom: -40px;
            background: rgba(59, 130, 246, 0.22);
        }

        /* ─── Container (mobile-first) ─── */
        .auth-screen {
            position: relative;
            z-index: 1;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
        }

        /* ─── Header brand (mobile-first) ─── */
        .auth-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: max(0.875rem, calc(env(safe-area-inset-top) + 0.625rem)) 20px 12px;
        }
        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: #fff;
            text-decoration: none;
        }
        .auth-brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
            box-shadow: 0 14px 30px rgba(124, 58, 237, 0.40), 0 0 0 1px rgba(255,255,255,0.08) inset;
        }
        .auth-brand-name {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }
        .auth-brand-sub {
            margin-top: 2px;
            font-size: 11px;
            color: rgba(226, 232, 240, 0.5);
        }
        .auth-lang {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 2px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
        }
        .auth-lang a {
            min-width: 32px;
            padding: 4px 9px;
            border-radius: 999px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: rgba(226, 232, 240, 0.7);
            text-decoration: none;
            transition: color 0.18s ease, background 0.18s ease;
        }
        .auth-lang a.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
        }

        /* ─── Hero copy (mobile-first) ─── */
        .auth-hero {
            padding: 8px 20px 14px;
        }
        .auth-hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.05);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(226, 232, 240, 0.85);
            backdrop-filter: blur(10px);
        }
        .auth-hero-kicker .dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: linear-gradient(135deg, #8b5cf6, #60a5fa);
            box-shadow: 0 0 12px rgba(139, 92, 246, 0.7);
        }
        .auth-hero h1 {
            margin: 14px 0 0;
            font-size: 30px;
            line-height: 1.05;
            letter-spacing: -0.035em;
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 45%, #c4b5fd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .auth-hero p {
            margin-top: 10px;
            font-size: 14px;
            line-height: 1.55;
            color: rgba(226, 232, 240, 0.65);
        }

        /* ─── Card (the actual auth form) ─── */
        .auth-main {
            flex: 1;
            padding: 14px 16px 18px;
        }
        .auth-card {
            width: 100%;
            margin: 0 auto;
            padding: 22px 20px 24px;
            border-radius: 24px;
            background: rgba(15, 11, 30, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.14);
            box-shadow: 0 32px 64px rgba(2, 6, 23, 0.55), 0 1px 0 rgba(255, 255, 255, 0.06) inset;
            backdrop-filter: blur(28px) saturate(160%);
            -webkit-backdrop-filter: blur(28px) saturate(160%);
            color: #f8fafc;
        }

        /* Force dark inputs inside the card (override Tailwind defaults from x-text-input) */
        .auth-card input[type="text"],
        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card input[type="tel"],
        .auth-card input[type="number"],
        .auth-card input[type="url"],
        .auth-card textarea,
        .auth-card select {
            min-height: 50px !important;
            font-size: 16px !important;
            border-radius: 14px !important;
            background: rgba(255, 255, 255, 0.04) !important;
            border: 1px solid rgba(148, 163, 184, 0.18) !important;
            color: #f8fafc !important;
            padding: 0 14px !important;
            box-shadow: none !important;
        }
        .auth-card textarea { padding: 12px 14px !important; }
        .auth-card input:focus,
        .auth-card textarea:focus,
        .auth-card select:focus {
            outline: none !important;
            border-color: rgba(139, 92, 246, 0.6) !important;
            background: rgba(255, 255, 255, 0.07) !important;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.18) !important;
        }
        .auth-card input::placeholder { color: rgba(226, 232, 240, 0.30) !important; }

        /* Labels look like compact uppercase tags */
        .auth-card label {
            color: rgba(226, 232, 240, 0.65) !important;
            font-weight: 700;
        }

        /* Primary submit (matches x-primary-button) */
        .auth-card button[type="submit"],
        .auth-card .primary-cta,
        .auth-card .x-primary-button {
            width: 100% !important;
            min-height: 52px;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.01em;
            border-radius: 14px !important;
            background: linear-gradient(135deg, #7c3aed 0%, #6366f1 50%, #3b82f6 100%) !important;
            color: #fff !important;
            border: 0 !important;
            box-shadow: 0 18px 36px rgba(124, 58, 237, 0.40), 0 0 0 1px rgba(255,255,255,0.08) inset !important;
            text-transform: none !important;
            justify-content: center !important;
            transition: transform 0.12s ease, box-shadow 0.18s ease;
        }
        .auth-card button[type="submit"]:active,
        .auth-card .primary-cta:active {
            transform: scale(0.98);
        }

        /* Links */
        .auth-card a {
            color: #c4b5fd !important;
            font-weight: 600;
            text-decoration: none;
        }

        /* Generic dark theme for content inside the card */
        .auth-card h1, .auth-card h2, .auth-card h3 { color: #f8fafc !important; }
        .auth-card p { color: rgba(226, 232, 240, 0.72) !important; }
        .auth-card [class*="text-slate"] { color: rgba(226, 232, 240, 0.72) !important; }

        /* Info box */
        .auth-card [class*="bg-slate-50"],
        .auth-card .info-box {
            background: rgba(255, 255, 255, 0.04) !important;
            border-color: rgba(148, 163, 184, 0.14) !important;
            color: rgba(226, 232, 240, 0.65) !important;
        }
        .auth-card [class*="border-slate"] {
            border-color: rgba(148, 163, 184, 0.14) !important;
        }

        /* Checkbox styling */
        .auth-card input[type="checkbox"] {
            min-height: 0 !important;
            width: 18px;
            height: 18px;
            padding: 0 !important;
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(148, 163, 184, 0.3) !important;
            border-radius: 4px !important;
        }

        /* Auth-card alt link (e.g. "Don't have an account? Register") */
        .auth-alt {
            margin: 18px 16px 0;
            text-align: center;
            font-size: 14px;
            color: rgba(226, 232, 240, 0.55);
        }
        .auth-alt a {
            color: #c4b5fd;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-alt a:active { opacity: 0.7; }

        /* Footer */
        .auth-footer {
            text-align: center;
            padding: 16px 20px max(1rem, env(safe-area-inset-bottom));
            font-size: 11px;
            color: rgba(226, 232, 240, 0.3);
        }

        /* ─── Desktop ≥ 640px: same design, just wider card ─── */
        @media (min-width: 640px) {
            .auth-header { padding: 1.5rem 2rem 1rem; }
            .auth-hero { padding: 0 2rem 1rem; max-width: 560px; margin: 0 auto; }
            .auth-hero h1 { font-size: 38px; }
            .auth-hero p { font-size: 15px; }
            .auth-main { padding: 16px 2rem 24px; display: flex; justify-content: center; }
            .auth-card { max-width: 480px; padding: 28px 28px 30px; }
            .auth-alt { max-width: 480px; }
        }

        /* Desktop tablet+ : keep mobile-app feel but center everything */
        @media (min-width: 1024px) {
            .auth-screen {
                max-width: 520px;
                margin: 0 auto;
            }
            .auth-hero { max-width: 100%; }
            .auth-main { max-width: 100%; padding: 16px 0 24px; }
            .auth-card { max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="auth-bg"></div>

    <div class="auth-screen">
        {{-- Brand bar + language switcher --}}
        <header class="auth-header">
            <a href="{{ route('home') }}" class="auth-brand">
                <span class="auth-brand-mark">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;color:#fff;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </span>
                <span>
                    <span class="auth-brand-name" style="display:block;">BabyGrowthWithAi</span>
                    <span class="auth-brand-sub" style="display:block;">{{ __('messages.ai_child_dev_coach') }}</span>
                </span>
            </a>
            <div class="auth-lang">
                <a href="?lang=tr" class="{{ app()->getLocale() === 'tr' ? 'active' : '' }}">TR</a>
                <a href="?lang=en" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
            </div>
        </header>

        {{-- Hero copy (the marketing line) --}}
        <section class="auth-hero">
            <span class="auth-hero-kicker">
                <span class="dot"></span>
                {{ __('messages.auth_kicker') }}
            </span>
            <h1>{{ __('messages.auth_headline') }}</h1>
            <p>{{ __('messages.auth_description') }}</p>
        </section>

        {{-- The form lives inside the card --}}
        <main class="auth-main">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </main>

        <div class="auth-footer">&copy; {{ date('Y') }} BabyGrowthWithAi</div>
    </div>
</body>
</html>
