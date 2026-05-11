<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <title>BabyGrowthWithAi — AI Child Development Coach</title>
    <meta name="description" content="AI-powered child development coach. Sleep, feeding, milestones and smart notifications in one polished experience.">

    {{-- Mobile / PWA / WebView native feel --}}
    <meta name="theme-color" content="#06101d">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BabyGrowthWithAi">
    <meta name="format-detection" content="telephone=no">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            color-scheme: dark;
            --bg: #07111f;
            --bg-soft: #0c1730;
            --card: rgba(8, 19, 40, 0.78);
            --card-strong: rgba(255, 255, 255, 0.08);
            --line: rgba(148, 163, 184, 0.18);
            --text: #f8fafc;
            --muted: rgba(226, 232, 240, 0.72);
            --brand: #7c3aed;
            --brand-2: #2563eb;
            --green: #10b981;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(ellipse 90% 55% at 0% 0%, rgba(124, 58, 237, 0.36), transparent 55%),
                radial-gradient(ellipse 80% 48% at 100% 0%, rgba(236, 72, 153, 0.22), transparent 50%),
                radial-gradient(ellipse 100% 60% at 50% 105%, rgba(37, 99, 235, 0.22), transparent 55%),
                linear-gradient(180deg, #06060f 0%, #0a0418 48%, #07111f 100%);
            color: var(--text);
            overflow-x: hidden;
        }

        .shell {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            backdrop-filter: blur(18px);
            background: rgba(6, 16, 29, 0.62);
            border-bottom: 1px solid rgba(148, 163, 184, 0.08);
        }

        .topbar-shell {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 78px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #fff;
            text-decoration: none;
        }

        .nav-brand-copy {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .nav-brand-title {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .nav-brand-subtitle {
            font-size: 12px;
            color: rgba(226, 232, 240, 0.56);
        }

        .nav-center {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.14);
            background: rgba(255, 255, 255, 0.04);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 999px;
            color: rgba(226, 232, 240, 0.78);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background .18s ease, color .18s ease, transform .18s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.07);
            color: #fff;
            transform: translateY(-1px);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-mark,
        .primary-cta {
            background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
        }

        .ghost-button,
        .stat-pill,
        .hero-panel,
        .feature-card,
        .section-card,
        .mini-panel {
            border: 1px solid var(--line);
            backdrop-filter: blur(18px);
        }

        .ghost-button {
            background: rgba(255, 255, 255, 0.03);
        }

        .nav-ghost {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(148, 163, 184, 0.14);
            color: #e2e8f0;
        }

        .nav-primary {
            box-shadow: 0 18px 42px rgba(37, 99, 235, 0.22);
        }

        .hero-wrap {
            position: relative;
            padding: 82px 0 64px;
        }

        .hero-wrap::before,
        .hero-wrap::after {
            content: "";
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            opacity: 0.45;
            pointer-events: none;
        }

        .hero-wrap::before {
            width: 320px;
            height: 320px;
            left: -40px;
            top: 48px;
            background: rgba(124, 58, 237, 0.34);
        }

        .hero-wrap::after {
            width: 260px;
            height: 260px;
            right: 10%;
            top: 72px;
            background: rgba(37, 99, 235, 0.28);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.52);
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: linear-gradient(135deg, #8b5cf6, #3b82f6);
            box-shadow: 0 0 0 6px rgba(139, 92, 246, 0.12);
        }

        .headline {
            margin: 18px 0 0;
            font-size: clamp(42px, 8vw, 72px);
            line-height: 0.98;
            font-weight: 900;
            letter-spacing: -0.045em;
        }

        .headline-accent {
            display: inline-block;
            background: linear-gradient(135deg, #ffffff 0%, #dbeafe 32%, #c4b5fd 68%, #93c5fd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .lead {
            margin-top: 22px;
            max-width: 620px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.75;
        }

        .hero-grid,
        .feature-grid,
        .proof-grid,
        .cta-grid,
        .footer-row {
            display: grid;
            gap: 24px;
        }

        .hero-grid {
            grid-template-columns: minmax(0, 1.08fr) minmax(360px, .92fr);
            align-items: center;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 34px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 54px;
            padding: 0 24px;
            border-radius: 16px;
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            transition: transform .18s ease, opacity .18s ease, border-color .18s ease;
        }

        .button:hover { transform: translateY(-1px); }
        .primary-cta { box-shadow: 0 20px 48px rgba(37, 99, 235, 0.25); }
        .ghost-button { color: #e2e8f0; }

        .hero-trust {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.03);
            color: #dbeafe;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-pill i {
            display: inline-flex;
            width: 24px;
            height: 24px;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.18);
            color: #6ee7b7;
            font-style: normal;
            font-size: 14px;
        }

        .hero-panel {
            position: relative;
            overflow: hidden;
            justify-self: center;
            width: min(100%, 394px);
            border-radius: 42px;
            padding: 13px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.045)),
                rgba(15, 11, 30, 0.74);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow:
                0 34px 90px rgba(2, 6, 23, 0.52),
                0 0 0 1px rgba(255, 255, 255, 0.06) inset;
            backdrop-filter: blur(28px) saturate(150%);
            -webkit-backdrop-filter: blur(28px) saturate(150%);
        }

        .hero-panel::before {
            content: "";
            position: absolute;
            left: 50%;
            top: 8px;
            width: 72px;
            height: 5px;
            border-radius: 999px;
            transform: translateX(-50%);
            background:
                linear-gradient(90deg, rgba(226, 232, 240, 0.24), rgba(255, 255, 255, 0.42), rgba(226, 232, 240, 0.24));
            pointer-events: none;
            z-index: 2;
        }

        .dashboard-window {
            position: relative;
            z-index: 1;
            margin-top: 17px;
            border-radius: 31px;
            padding: 20px;
            background:
                radial-gradient(circle at 24% 0%, rgba(124, 58, 237, 0.2), transparent 36%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.82) 0%, rgba(8, 13, 27, 0.9) 100%);
            border: 1px solid rgba(148, 163, 184, 0.12);
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.05) inset;
        }

        .window-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .window-title {
            font-size: 15px;
            font-weight: 700;
            color: #f8fafc;
        }

        .window-meta {
            margin-top: 4px;
            font-size: 12px;
            color: rgba(226, 232, 240, 0.58);
        }

        .status-chip {
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #a7f3d0;
            font-size: 12px;
            font-weight: 700;
        }

        .panel-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .mini-panel {
            border-radius: 18px;
            padding: 16px;
            background: rgba(255, 255, 255, 0.04);
        }

        .mini-kicker {
            color: rgba(191, 219, 254, 0.72);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.04em;
        }

        .mini-value {
            margin-top: 10px;
            font-size: 26px;
            line-height: 1;
            font-weight: 800;
        }

        .mini-copy {
            margin-top: 8px;
            color: rgba(226, 232, 240, 0.6);
            font-size: 13px;
            line-height: 1.55;
        }

        .activity-list {
            margin-top: 16px;
            display: grid;
            gap: 12px;
        }

        .activity-item {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 0;
            border-top: 1px solid rgba(148, 163, 184, 0.1);
        }

        .activity-item:first-child { border-top: 0; padding-top: 0; }
        .activity-label { font-size: 14px; font-weight: 600; color: #e2e8f0; }
        .activity-desc { margin-top: 4px; font-size: 12px; color: rgba(226, 232, 240, 0.56); }
        .activity-tag {
            white-space: nowrap;
            align-self: center;
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(124, 58, 237, 0.14);
            color: #ddd6fe;
            font-size: 11px;
            font-weight: 700;
        }

        .section-light {
            position: relative;
            background:
                radial-gradient(circle at left top, rgba(124, 58, 237, 0.07), transparent 24%),
                linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
            color: #0f172a;
        }

        .section-shell { padding: 96px 0; }
        .section-kicker {
            color: #4f46e5;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .section-title {
            margin: 10px 0 0;
            font-size: clamp(30px, 5vw, 48px);
            line-height: 1.04;
            letter-spacing: -0.04em;
            font-weight: 800;
        }

        .section-subtitle {
            margin-top: 16px;
            max-width: 640px;
            color: #475569;
            font-size: 18px;
            line-height: 1.75;
        }

        .feature-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-top: 44px;
        }

        .feature-card {
            border-radius: 24px;
            padding: 28px;
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        .feature-icon {
            display: inline-flex;
            width: 52px;
            height: 52px;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            color: white;
            margin-bottom: 18px;
        }

        .feature-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .feature-copy {
            margin-top: 12px;
            color: #475569;
            font-size: 14px;
            line-height: 1.75;
        }

        .proof-grid {
            grid-template-columns: 1.2fr .8fr;
            align-items: stretch;
            margin-top: 28px;
        }

        .module-showcase {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 28px;
            margin-top: 34px;
        }

        .module-list {
            display: grid;
            gap: 14px;
        }

        .module-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 18px;
            border-radius: 20px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: rgba(255, 255, 255, 0.72);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
        }

        .module-icon {
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: white;
        }

        .module-item-title {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        .module-item-copy {
            margin-top: 6px;
            font-size: 13px;
            line-height: 1.75;
            color: #475569;
        }

        .module-panel {
            border-radius: 28px;
            padding: 28px;
            background: linear-gradient(180deg, #0f172a 0%, #172554 100%);
            color: white;
            box-shadow: 0 28px 80px rgba(15, 23, 42, 0.22);
        }

        .module-panel-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 22px;
        }

        .module-chip {
            padding: 16px;
            border-radius: 18px;
            border: 1px solid rgba(191, 219, 254, 0.12);
            background: rgba(255, 255, 255, 0.05);
        }

        .module-chip-title {
            font-size: 13px;
            font-weight: 700;
            color: #f8fafc;
        }

        .module-chip-copy {
            margin-top: 8px;
            font-size: 12px;
            line-height: 1.7;
            color: rgba(226, 232, 240, 0.68);
        }

        .section-card {
            border-radius: 28px;
            padding: 32px;
            background: rgba(255, 255, 255, 0.82);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        .list-clean {
            display: grid;
            gap: 16px;
            margin-top: 24px;
        }

        .list-clean-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .list-clean-mark {
            flex: 0 0 28px;
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: rgba(79, 70, 229, 0.1);
            color: #4338ca;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .metric-box {
            border-radius: 22px;
            padding: 24px;
            background: linear-gradient(180deg, #0f172a 0%, #172554 100%);
            color: white;
        }

        .metric-number {
            font-size: 42px;
            line-height: 1;
            font-weight: 900;
            letter-spacing: -0.05em;
        }

        .metric-copy {
            margin-top: 8px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            line-height: 1.7;
        }

        .cta-band {
            position: relative;
            padding: 92px 0;
        }

        .cta-grid {
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            padding: 34px;
            border-radius: 28px;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.92), rgba(30, 41, 59, 0.86));
            border: 1px solid rgba(148, 163, 184, 0.16);
            box-shadow: 0 28px 80px rgba(2, 6, 23, 0.3);
        }

        .section-light::before,
        .cta-band::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .section-light::before {
            background:
                radial-gradient(circle at 20% 0%, rgba(124, 58, 237, 0.1), transparent 24%),
                radial-gradient(circle at 82% 18%, rgba(37, 99, 235, 0.08), transparent 22%);
        }

        .cta-band::before {
            background:
                radial-gradient(circle at 18% 28%, rgba(124, 58, 237, 0.18), transparent 26%),
                radial-gradient(circle at 88% 12%, rgba(37, 99, 235, 0.16), transparent 22%);
        }

        .section-transition {
            position: relative;
            z-index: 1;
            height: 124px;
            overflow: hidden;
            line-height: 0;
        }

        .section-transition svg {
            display: block;
            width: 100%;
            height: 124px;
            animation: wave-drift 14s ease-in-out infinite alternate;
        }

        .section-transition::before {
            content: "";
            position: absolute;
            left: 12%;
            top: 18px;
            width: 240px;
            height: 240px;
            border-radius: 999px;
            filter: blur(70px);
            opacity: 0.28;
            pointer-events: none;
            animation: divider-glow 10s ease-in-out infinite;
        }

        .section-transition--to-light {
            margin-top: -14px;
            background: linear-gradient(180deg, rgba(9, 20, 37, 0) 0%, rgba(9, 20, 37, 0.2) 100%);
        }

        .section-transition--to-light::before {
            background: rgba(124, 58, 237, 0.32);
        }

        .section-transition--to-light svg {
            fill: #f8fafc;
        }

        .section-transition--to-dark {
            margin-top: -24px;
            background: linear-gradient(180deg, rgba(248, 250, 252, 0) 0%, rgba(238, 242, 255, 0.42) 100%);
        }

        .section-transition--to-dark::before {
            left: auto;
            right: 10%;
            top: 6px;
            background: rgba(37, 99, 235, 0.28);
        }

        .section-transition--to-dark svg {
            fill: #091425;
        }

        .section-transition--footer {
            margin-top: -20px;
            height: 110px;
            background: linear-gradient(180deg, rgba(9, 20, 37, 0) 0%, rgba(9, 20, 37, 0.3) 100%);
        }

        .section-transition--footer::before {
            width: 220px;
            height: 220px;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            background: rgba(124, 58, 237, 0.22);
        }

        .section-transition--footer svg {
            height: 110px;
            fill: rgba(2, 6, 23, 0.4);
        }

        @keyframes wave-drift {
            0% { transform: translateX(0) translateY(0); }
            50% { transform: translateX(-1.2%) translateY(4px); }
            100% { transform: translateX(1.2%) translateY(-2px); }
        }

        @keyframes divider-glow {
            0%, 100% { opacity: 0.18; transform: scale(1); }
            50% { opacity: 0.34; transform: scale(1.08); }
        }

        footer {
            border-top: 1px solid rgba(148, 163, 184, 0.12);
            background: rgba(2, 6, 23, 0.4);
        }

        .footer-row {
            grid-template-columns: auto 1fr auto;
            align-items: center;
            padding: 24px 0 34px;
        }

        @media (max-width: 1024px) {
            .hero-grid,
            .proof-grid,
            .module-showcase,
            .cta-grid,
            .footer-row {
                grid-template-columns: 1fr;
            }

            .hero-wrap { padding-top: 64px; }
            .nav-center { display: none; }
        }

        @media (max-width: 820px) {
            .feature-grid,
            .panel-grid,
            .module-panel-grid {
                grid-template-columns: 1fr;
            }

            .shell { width: min(1180px, calc(100% - 28px)); }
            .section-shell, .cta-band { padding: 72px 0; }
        }

        /* ───────── Native-app mobile (≤ 640px) ───────── */
        @media (max-width: 640px) {
            html {
                -webkit-tap-highlight-color: transparent;
                -webkit-text-size-adjust: 100%;
            }
            body {
                touch-action: manipulation;
                overscroll-behavior-y: none;
                -webkit-user-select: none;
                user-select: none;
            }
            p, h1, h2, h3, h4, h5, h6, span, li, a { -webkit-user-select: text; user-select: text; }

            .shell { width: 100%; padding: 0 18px; }

            /* Compact topbar — pill style, safe-area top */
            .topbar {
                padding-top: env(safe-area-inset-top);
                background: rgba(6, 16, 29, 0.72);
            }
            .topbar-shell { min-height: 56px; gap: 10px; }
            .nav-brand-subtitle { display: none; }
            .nav-brand-mark, .nav-brand .brand-mark { width: 36px !important; height: 36px !important; border-radius: 12px !important; }
            .nav-actions .button { min-height: 38px !important; padding: 0 12px !important; font-size: 13px !important; border-radius: 12px; }
            .nav-actions .nav-primary { display: none; }
            .nav-actions .nav-ghost {
                display: inline-flex;
                background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
                border-color: rgba(255, 255, 255, 0.12);
                color: #fff;
                box-shadow: 0 14px 30px rgba(37, 99, 235, 0.24);
            }

            /* Hero: phone-screen friendly */
            .hero-wrap { padding: 36px 0 28px; }
            .hero-wrap::before { width: 220px; height: 220px; top: 10px; opacity: 0.45; }
            .hero-wrap::after { display: none; }
            .hero-grid { gap: 24px; }
            .eyebrow { padding: 7px 12px; font-size: 11px; letter-spacing: 0.10em; }
            .headline { font-size: 38px !important; line-height: 1.02; letter-spacing: -0.035em; margin-top: 14px; }
            .lead { font-size: 15px; line-height: 1.65; margin-top: 14px; }
            .hero-actions { gap: 10px; margin-top: 22px; flex-direction: column; }
            .hero-actions .button { width: 100%; min-height: 52px; }
            .hero-trust { gap: 8px; margin-top: 18px; }
            .stat-pill { padding: 9px 11px; font-size: 12px; }

            /* Native app preview stays visible, but compact */
            .hero-panel {
                display: block;
                width: min(100%, 360px);
                margin: 2px auto 0;
                border-radius: 34px;
                padding: 10px;
            }
            .dashboard-window {
                margin-top: 14px;
                border-radius: 26px;
                padding: 16px;
            }
            .window-title { font-size: 13px; }
            .window-meta { font-size: 11px; }
            .status-chip { padding: 6px 9px; font-size: 10px; }
            .mini-panel { padding: 13px; border-radius: 16px; }
            .mini-value { font-size: 22px; }
            .activity-item { padding: 11px 0; }
            .activity-label { font-size: 13px; }
            .activity-desc { font-size: 11px; }

            /* Section transitions — flatter on mobile */
            .section-transition { height: 60px; }
            .section-transition svg { height: 60px; }

            /* Light section */
            .section-shell { padding: 48px 0 !important; }
            .section-title { font-size: 28px !important; line-height: 1.1; }
            .section-subtitle { font-size: 15px; line-height: 1.65; }
            .feature-grid { margin-top: 26px; gap: 14px; }
            .feature-card { padding: 20px; border-radius: 20px; }
            .feature-icon { width: 44px; height: 44px; border-radius: 13px; margin-bottom: 12px; }
            .feature-title { font-size: 16px; }
            .feature-copy { font-size: 13px; line-height: 1.65; margin-top: 8px; }

            .proof-grid { gap: 14px; margin-top: 18px; }
            .section-card { padding: 22px; border-radius: 22px; }

            /* Module section */
            .cta-band { padding: 48px 0 !important; }
            .module-showcase { gap: 18px; margin-top: 24px; }
            .module-list { gap: 10px; }
            .module-item { padding: 14px; border-radius: 16px; gap: 12px; }
            .module-icon { flex: 0 0 40px; width: 40px; height: 40px; border-radius: 12px; }
            .module-item-title { font-size: 14px; }
            .module-item-copy { font-size: 12px; line-height: 1.6; }
            .module-panel { padding: 22px; border-radius: 22px; }
            .module-panel-grid { gap: 10px; margin-top: 16px; }
            .module-chip { padding: 12px; border-radius: 14px; }

            /* CTA band */
            .cta-grid { padding: 22px; border-radius: 22px; gap: 16px; grid-template-columns: 1fr; }
            .cta-grid > div:last-child { flex-direction: column; width: 100%; gap: 10px; }
            .cta-grid .button { width: 100%; min-height: 52px; }

            /* Footer — compact, safe-area bottom */
            footer { padding-bottom: env(safe-area-inset-bottom); }
            .footer-row { grid-template-columns: 1fr !important; gap: 12px; padding: 18px 0 22px; text-align: center; }
            .footer-row > div:first-child { justify-content: center; }
        }
    </style>
</head>
<body>
@php
    $features = [
        [
            'title' => app()->getLocale() === 'tr' ? 'Akıllı Takip' : 'Smart Tracking',
            'copy' => app()->getLocale() === 'tr'
                ? 'Uyku, beslenme, bez ve büyüme kayıtları tek yerde toplanır. Dağınık notlar yerine temiz bir günlük sunar.'
                : 'Sleep, feeding, diaper and growth records live in one clean timeline instead of scattered notes.',
            'gradient' => 'linear-gradient(135deg, #7c3aed 0%, #2563eb 100%)',
            'icon' => 'M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'AI Koç ve Analiz' : 'AI Coach & Insights',
            'copy' => app()->getLocale() === 'tr'
                ? 'Bebeğinizin son kayıtlarını yorumlar, düzeni fark eder ve ebeveyni gereksiz veri karmaşasından kurtarır.'
                : 'Interprets recent records, finds patterns and reduces data overload for parents.',
            'gradient' => 'linear-gradient(135deg, #2563eb 0%, #0f172a 100%)',
            'icon' => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'Zamanında Bildirimler' : 'Timely Reminders',
            'copy' => app()->getLocale() === 'tr'
                ? 'Beslenme aralığı, aşı takvimi, diş ve gelişim gibi konular için kişiye özel hatırlatma üretir.'
                : 'Creates personalized reminders for feeding gaps, vaccinations, teething and development.',
            'gradient' => 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%)',
            'icon' => 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'Büyüme ve Sağlık' : 'Growth & Health',
            'copy' => app()->getLocale() === 'tr'
                ? 'WHO persentil çizelgeleri, sağlık kayıtları ve doktor görüşmesi için düzenli bir temel sağlar.'
                : 'Provides a clean base for WHO percentiles, health records and doctor visits.',
            'gradient' => 'linear-gradient(135deg, #059669 0%, #0f172a 100%)',
            'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'Uyku Penceresi' : 'Sleep Window',
            'copy' => app()->getLocale() === 'tr'
                ? 'Sweet spot mantığıyla ideal uyku zamanını öne çıkarır, ebeveyn kararını destekler.'
                : 'Highlights the best sleep window using sweet-spot logic to support parent decisions.',
            'gradient' => 'linear-gradient(135deg, #7c3aed 0%, #1e293b 100%)',
            'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'Net ve Sakin Arayüz' : 'Calm Product UI',
            'copy' => app()->getLocale() === 'tr'
                ? 'Yoğun ebeveyn günlerinde dikkat dağıtmayan, profesyonel ve güven veren bir kullanım deneyimi.'
                : 'A calmer, product-grade interface built to feel trustworthy during busy parenting days.',
            'gradient' => 'linear-gradient(135deg, #334155 0%, #2563eb 100%)',
            'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];

    $modules = [
        [
            'title' => app()->getLocale() === 'tr' ? 'Uyku Takibi ve Sweet Spot' : 'Sleep Tracking & Sweet Spot',
            'copy' => app()->getLocale() === 'tr'
                ? 'Uyku kayitlari, uyaniklik pencereleri ve ideal uyutma zamanini tek akista gosterir.'
                : 'Combines sleep logs, wake windows and ideal sleep timing in one flow.',
            'gradient' => 'linear-gradient(135deg, #7c3aed 0%, #2563eb 100%)',
            'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'Beslenme ve Ek Gida Kayitlari' : 'Feeding & Solids Logs',
            'copy' => app()->getLocale() === 'tr'
                ? 'Anne sutunden biberona, ek gidaya kadar gunluk beslenme duzenini duzenli tutar.'
                : 'Keeps daily feeding consistent across breast, bottle and solids logs.',
            'gradient' => 'linear-gradient(135deg, #ea580c 0%, #f59e0b 100%)',
            'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'Buyume, Saglik ve Asi Takibi' : 'Growth, Health & Vaccines',
            'copy' => app()->getLocale() === 'tr'
                ? 'Persentil, olcum, saglik notlari ve asi takvimi gibi kritik verileri bir arada toplar.'
                : 'Brings percentiles, measurements, health notes and vaccine planning together.',
            'gradient' => 'linear-gradient(135deg, #059669 0%, #0f766e 100%)',
            'icon' => 'M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21',
        ],
        [
            'title' => app()->getLocale() === 'tr' ? 'AI Koc, Analiz ve Bildirimler' : 'AI Coach, Insights & Reminders',
            'copy' => app()->getLocale() === 'tr'
                ? 'Kayitlari yorumlar, trendleri one cikarir ve ebeveyne zamaninda bildirim uretir.'
                : 'Interprets records, highlights patterns and delivers timely in-app reminders.',
            'gradient' => 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%)',
            'icon' => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z',
        ],
    ];
@endphp

<nav class="topbar">
    <div class="shell topbar-shell">
        <a href="{{ route('home') }}" class="nav-brand">
            <span class="brand-mark" style="display:inline-flex;width:42px;height:42px;align-items:center;justify-content:center;border-radius:14px;box-shadow:0 16px 34px rgba(59,130,246,.24);">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
            </span>
            <span class="nav-brand-copy">
                <span class="nav-brand-title">BabyGrowthWithAi</span>
                <span class="nav-brand-subtitle">AI Child Development Coach</span>
            </span>
        </a>

        <div class="nav-center">
            <a href="#features" class="nav-link">{{ app()->getLocale() === 'tr' ? 'Ozellikler' : 'Features' }}</a>
            <a href="#modules" class="nav-link">{{ app()->getLocale() === 'tr' ? 'Moduller' : 'Modules' }}</a>
            <a href="#start" class="nav-link">{{ app()->getLocale() === 'tr' ? 'Baslayin' : 'Get Started' }}</a>
        </div>

        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="button primary-cta nav-primary" style="min-height:46px;padding:0 18px;">
                    {{ __('messages.dashboard') }}
                </a>
            @else
                <a href="{{ route('login') }}" class="button nav-ghost" style="min-height:46px;padding:0 18px;">
                    {{ __('messages.login') }}
                </a>
                <a href="{{ route('register') }}" class="button primary-cta nav-primary" style="min-height:46px;padding:0 18px;">
                    {{ __('messages.register') }}
                </a>
            @endauth
        </div>
    </div>
</nav>

<header class="hero-wrap">
    <div class="shell hero-grid">
        <div style="position:relative;z-index:1;">
            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                {{ app()->getLocale() === 'tr' ? 'Daha düzenli ebeveyn deneyimi' : 'Calmer parenting workflow' }}
            </span>

            <h1 class="headline">
                {{ app()->getLocale() === 'tr' ? 'Bebeğinizin düzenini' : 'A polished place for your baby\'s' }}
                <span class="headline-accent">
                    {{ app()->getLocale() === 'tr' ? 'tek bir profesyonel panelde yönetin.' : 'routine, growth and AI guidance.' }}
                </span>
            </h1>

            <p class="lead">
                {{ app()->getLocale() === 'tr'
                    ? 'Uyku, beslenme, gelişim ve bildirim akışını tek bir ürün deneyiminde toplar. Daha az dağınıklık, daha net takip, daha güven veren bir kullanım.'
                    : 'Bring sleep, feeding, development and smart reminders into one product-grade experience with less noise and clearer daily tracking.' }}
            </p>

            <div class="hero-actions">
                <a href="{{ route('register') }}" class="button primary-cta">
                    {{ app()->getLocale() === 'tr' ? 'Ücretsiz Başla' : 'Start Free' }}
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="#features" class="button ghost-button">
                    {{ app()->getLocale() === 'tr' ? 'Özellikleri Gör' : 'View Features' }}
                </a>
            </div>

            <div class="hero-trust">
                @foreach([
                    app()->getLocale() === 'tr' ? 'Kredi kartı gerekmez' : 'No credit card needed',
                    app()->getLocale() === 'tr' ? 'Türkçe ve İngilizce' : 'Turkish and English',
                    app()->getLocale() === 'tr' ? 'Akıllı bildirim akışı' : 'Smart in-app reminders',
                ] as $item)
                    <span class="stat-pill"><i>✓</i>{{ $item }}</span>
                @endforeach
            </div>
        </div>

        <div class="hero-panel">
            <div class="dashboard-window">
                <div class="window-header">
                    <div>
                        <div class="window-title">{{ app()->getLocale() === 'tr' ? 'Günlük Kontrol Paneli' : 'Daily Overview' }}</div>
                        <div class="window-meta">{{ app()->getLocale() === 'tr' ? 'Uyku, beslenme, bildirim ve AI özetleri' : 'Sleep, feeding, reminders and AI summaries' }}</div>
                    </div>
                    <span class="status-chip">{{ app()->getLocale() === 'tr' ? 'Canlı Takip' : 'Live Tracking' }}</span>
                </div>

                <div class="panel-grid">
                    <div class="mini-panel">
                        <div class="mini-kicker">{{ app()->getLocale() === 'tr' ? 'Son uyku' : 'Last sleep' }}</div>
                        <div class="mini-value">2s 10dk</div>
                        <div class="mini-copy">{{ app()->getLocale() === 'tr' ? 'Sweet spot zamanı 18:40 için önerildi.' : 'Sweet spot suggested for 6:40 PM.' }}</div>
                    </div>
                    <div class="mini-panel">
                        <div class="mini-kicker">{{ app()->getLocale() === 'tr' ? 'Beslenme aralığı' : 'Feeding window' }}</div>
                        <div class="mini-value">3s 42dk</div>
                        <div class="mini-copy">{{ app()->getLocale() === 'tr' ? 'Son kayda göre bir sonraki kontrol yaklaşıyor.' : 'Next check is approaching based on the last log.' }}</div>
                    </div>
                </div>

                <div class="activity-list">
                    <div class="activity-item">
                        <div>
                            <div class="activity-label">{{ app()->getLocale() === 'tr' ? 'Akıllı bildirim' : 'Smart reminder' }}</div>
                            <div class="activity-desc">{{ app()->getLocale() === 'tr' ? 'Beslenme aralığı uzadı, son kayıt üzerinden takip önerildi.' : 'Feeding gap increased and a follow-up was suggested.' }}</div>
                        </div>
                        <span class="activity-tag">{{ app()->getLocale() === 'tr' ? 'Beslenme' : 'Feeding' }}</span>
                    </div>
                    <div class="activity-item">
                        <div>
                            <div class="activity-label">{{ app()->getLocale() === 'tr' ? 'AI içgörüsü' : 'AI insight' }}</div>
                            <div class="activity-desc">{{ app()->getLocale() === 'tr' ? 'Son 3 güne göre gündüz uykusu düzeni daha stabil.' : 'Daytime sleep looks more stable across the last 3 days.' }}</div>
                        </div>
                        <span class="activity-tag">{{ app()->getLocale() === 'tr' ? 'Analiz' : 'Insight' }}</span>
                    </div>
                    <div class="activity-item">
                        <div>
                            <div class="activity-label">{{ app()->getLocale() === 'tr' ? 'Sağlık kaydı' : 'Health note' }}</div>
                            <div class="activity-desc">{{ app()->getLocale() === 'tr' ? 'Aşı takviminde yaklaşan tarih için uyarı hazırlandı.' : 'An upcoming vaccine date reminder is ready.' }}</div>
                        </div>
                        <span class="activity-tag">{{ app()->getLocale() === 'tr' ? 'Takvim' : 'Calendar' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="section-transition section-transition--to-light" aria-hidden="true">
    <svg viewBox="0 0 1440 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 26L48 35.3C96 45 192 63 288 66.7C384 70 480 58 576 54.7C672 51 768 57 864 70C960 83 1056 103 1152 101.3C1248 99 1344 77 1392 66L1440 54V140H1392C1344 140 1248 140 1152 140C1056 140 960 140 864 140C768 140 672 140 576 140C480 140 384 140 288 140C192 140 96 140 48 140H0V26Z"/>
    </svg>
</div>

<section id="features" class="section-light">
    <div class="shell section-shell">
        <div>
            <div class="section-kicker">{{ app()->getLocale() === 'tr' ? 'Ürün Özellikleri' : 'Product Features' }}</div>
            <h2 class="section-title">
                {{ app()->getLocale() === 'tr' ? 'Renkli ama dağınık değil; güçlü ama sade.' : 'Designed to feel premium, calm and useful.' }}
            </h2>
            <p class="section-subtitle">
                {{ app()->getLocale() === 'tr'
                    ? 'Bu deneyim gösterişli görünmek için değil, ebeveynin gün içinde gerçekten işini kolaylaştırmak için tasarlandı.'
                    : 'The experience is built to feel trustworthy and useful first, instead of merely decorative.' }}
            </p>
        </div>

        <div class="feature-grid">
            @foreach($features as $feature)
                <article class="feature-card">
                    <span class="feature-icon" style="background: {{ $feature['gradient'] }};">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:22px;height:22px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}" />
                        </svg>
                    </span>
                    <h3 class="feature-title">{{ $feature['title'] }}</h3>
                    <p class="feature-copy">{{ $feature['copy'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="proof-grid">
            <div class="section-card">
                <div class="section-kicker">{{ app()->getLocale() === 'tr' ? 'Neden farklı?' : 'Why it stands out' }}</div>
                <h3 style="margin:10px 0 0;font-size:28px;line-height:1.15;letter-spacing:-.035em;font-weight:800;color:#0f172a;">
                    {{ app()->getLocale() === 'tr' ? 'Takip, analiz ve hatırlatmayı tek akışta birleştirir.' : 'Combines logging, analysis and reminders in one flow.' }}
                </h3>
                <div class="list-clean">
                    <div class="list-clean-item">
                        <span class="list-clean-mark">1</span>
                        <div>
                            <div style="font-weight:700;color:#0f172a;">{{ app()->getLocale() === 'tr' ? 'Tek bakışta durum' : 'One-look overview' }}</div>
                            <div style="margin-top:4px;color:#475569;font-size:14px;line-height:1.7;">{{ app()->getLocale() === 'tr' ? 'Son uyku, beslenme ve bildirimleri ayrı ekranlara girmeden görebilirsiniz.' : 'See recent sleep, feeding and reminders without hopping between screens.' }}</div>
                        </div>
                    </div>
                    <div class="list-clean-item">
                        <span class="list-clean-mark">2</span>
                        <div>
                            <div style="font-weight:700;color:#0f172a;">{{ app()->getLocale() === 'tr' ? 'Bağlama duyarlı AI' : 'Context-aware AI' }}</div>
                            <div style="margin-top:4px;color:#475569;font-size:14px;line-height:1.7;">{{ app()->getLocale() === 'tr' ? 'AI cevapları, bebeğinizin yakın tarihli kayıtlarını dikkate alarak daha anlamlı olur.' : 'AI responses are grounded in your baby’s recent records for more relevant guidance.' }}</div>
                        </div>
                    </div>
                    <div class="list-clean-item">
                        <span class="list-clean-mark">3</span>
                        <div>
                            <div style="font-weight:700;color:#0f172a;">{{ app()->getLocale() === 'tr' ? 'Sessiz ama etkili bildirimler' : 'Quiet but useful reminders' }}</div>
                            <div style="margin-top:4px;color:#475569;font-size:14px;line-height:1.7;">{{ app()->getLocale() === 'tr' ? 'Bildirimler uygulama içinde net görünür, gereksiz gürültü yaratmaz.' : 'In-app reminders stay visible without becoming noisy or distracting.' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card" style="display:grid;gap:18px;">
                <div class="metric-box">
                    <div class="metric-number">7/24</div>
                    <div class="metric-copy">{{ app()->getLocale() === 'tr' ? 'AI koç desteği ve kayıt üstünden anlık yorum.' : 'AI coach support and instant interpretation on top of logs.' }}</div>
                </div>
                <div class="metric-box" style="background:linear-gradient(180deg, #1e293b 0%, #0f766e 100%);">
                    <div class="metric-number">1</div>
                    <div class="metric-copy">{{ app()->getLocale() === 'tr' ? 'tek panel içinde uyku, beslenme, büyüme ve bildirim görünümü.' : 'single place for sleep, feeding, growth and reminders.' }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-transition section-transition--to-dark" aria-hidden="true">
    <svg viewBox="0 0 1440 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 80L48 71.3C96 63 192 45 288 35.3C384 25 480 25 576 37.3C672 49 768 75 864 81.3C960 87 1056 73 1152 58.7C1248 45 1344 29 1392 21.3L1440 14V140H1392C1344 140 1248 140 1152 140C1056 140 960 140 864 140C768 140 672 140 576 140C480 140 384 140 288 140C192 140 96 140 48 140H0V80Z"/>
    </svg>
</div>

<section id="modules" class="cta-band" style="padding-top:32px;">
    <div class="shell">
        <div class="section-kicker" style="color:#93c5fd;">{{ app()->getLocale() === 'tr' ? 'Moduller' : 'Modules' }}</div>
        <h2 style="margin:10px 0 0;font-size:clamp(30px,4vw,44px);line-height:1.08;letter-spacing:-.04em;font-weight:800;">
            {{ app()->getLocale() === 'tr' ? 'Sistem sadece bir takip ekrani degil; birden fazla modulu ayni merkezde toplar.' : 'The system is more than a tracker; it brings multiple modules into one center.' }}
        </h2>
        <p style="margin:16px 0 0;max-width:760px;color:rgba(226,232,240,.68);font-size:17px;line-height:1.8;">
            {{ app()->getLocale() === 'tr'
                ? 'Ana hedef, ebeveynin farkli ihtiyaclar icin ayri ayri uygulamalar kullanmak zorunda kalmamasi. Uyku, beslenme, buyume, saglik, AI yorumlari ve hatirlatmalar ayni sistem icinde birlikte calisir.'
                : 'The goal is to remove the need for separate apps by combining sleep, feeding, growth, health, AI insights and reminders in one connected product.' }}
        </p>

        <div class="module-showcase">
            <div class="module-list">
                @foreach($modules as $module)
                    <article class="module-item">
                        <span class="module-icon" style="background: {{ $module['gradient'] }};">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $module['icon'] }}" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="module-item-title">{{ $module['title'] }}</h3>
                            <p class="module-item-copy">{{ $module['copy'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="module-panel">
                <div style="font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#93c5fd;">{{ app()->getLocale() === 'tr' ? 'Tek sistem mantigi' : 'One-system logic' }}</div>
                <h3 style="margin:12px 0 0;font-size:30px;line-height:1.12;letter-spacing:-.04em;font-weight:800;">
                    {{ app()->getLocale() === 'tr' ? 'Butun moduller birbirini besler.' : 'Each module strengthens the others.' }}
                </h3>
                <p style="margin:16px 0 0;color:rgba(226,232,240,.68);font-size:15px;line-height:1.8;">
                    {{ app()->getLocale() === 'tr'
                        ? 'Ornegin beslenme ve uyku kayitlari AI yorumlarina veri saglar; buyume ve saglik kayitlari ise daha anlamli hatirlatmalar uretilmesine yardim eder. Bu yuzden sistem parca parca degil, birlikte calisan bir urun olarak tasarlandi.'
                        : 'Feeding and sleep logs support AI guidance, while growth and health records improve reminder quality. The system is designed as one connected product rather than isolated tools.' }}
                </p>

                <div class="module-panel-grid">
                    <div class="module-chip">
                        <div class="module-chip-title">{{ app()->getLocale() === 'tr' ? 'Gunluk Kayit' : 'Daily Logging' }}</div>
                        <div class="module-chip-copy">{{ app()->getLocale() === 'tr' ? 'Uyku, beslenme, bez ve diger gunluk veriler hizli sekilde kaydedilir.' : 'Sleep, feeding, diaper and other daily records are logged quickly.' }}</div>
                    </div>
                    <div class="module-chip">
                        <div class="module-chip-title">{{ app()->getLocale() === 'tr' ? 'Akilli Yorum' : 'Smart Interpretation' }}</div>
                        <div class="module-chip-copy">{{ app()->getLocale() === 'tr' ? 'AI koc, kayitlari okuyup daha anlamli bir baglam sunar.' : 'AI coaching reads those records and turns them into practical context.' }}</div>
                    </div>
                    <div class="module-chip">
                        <div class="module-chip-title">{{ app()->getLocale() === 'tr' ? 'Hatirlatma Sistemi' : 'Reminder Layer' }}</div>
                        <div class="module-chip-copy">{{ app()->getLocale() === 'tr' ? 'Bildirimler, ebeveyni kritik noktalar icin zamaninda uyarir.' : 'Reminders surface important moments at the right time.' }}</div>
                    </div>
                    <div class="module-chip">
                        <div class="module-chip-title">{{ app()->getLocale() === 'tr' ? 'Uzun Donem Takip' : 'Long-Term Visibility' }}</div>
                        <div class="module-chip-copy">{{ app()->getLocale() === 'tr' ? 'Trendler ve gelisim akisi daha uzun vadede daha net gorunur.' : 'Trends and development become easier to understand over time.' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="start" class="cta-band">
    <div class="shell">
        <div class="cta-grid">
            <div>
                <div class="section-kicker" style="color:#93c5fd;">{{ app()->getLocale() === 'tr' ? 'Hemen Başlayın' : 'Get Started' }}</div>
                <h2 style="margin:10px 0 0;font-size:clamp(30px,4vw,44px);line-height:1.08;letter-spacing:-.04em;font-weight:800;">
                    {{ app()->getLocale() === 'tr' ? 'Daha profesyonel bir ebeveyn takip deneyimine geçin.' : 'Move to a cleaner and more professional parenting workflow.' }}
                </h2>
                <p style="margin:16px 0 0;max-width:620px;color:rgba(226,232,240,.68);font-size:17px;line-height:1.8;">
                    {{ app()->getLocale() === 'tr'
                        ? 'Kurulum saniyeler sürer. Ücretsiz başlayın, kayıt tutun ve akıllı bildirimleri uygulama içinde takip edin.'
                        : 'Set up in seconds, start free and manage smart reminders directly inside the app.' }}
                </p>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:12px;">
                <a href="{{ route('register') }}" class="button primary-cta">{{ app()->getLocale() === 'tr' ? 'Ücretsiz Hesap Oluştur' : 'Create Free Account' }}</a>
                <a href="{{ route('login') }}" class="button ghost-button">{{ __('messages.login') }}</a>
            </div>
        </div>
    </div>
</section>

<div class="section-transition section-transition--footer" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 70L40 67.5C80 65 160 60 240 67.5C320 75 400 95 480 97.5C560 100 640 85 720 72.5C800 60 880 50 960 52.5C1040 55 1120 70 1200 75C1280 80 1360 75 1400 72.5L1440 70V120H1400C1360 120 1280 120 1200 120C1120 120 1040 120 960 120C880 120 800 120 720 120C640 120 560 120 480 120C400 120 320 120 240 120C160 120 80 120 40 120H0V70Z"/>
    </svg>
</div>

<footer>
    <div class="shell footer-row">
        <div style="display:flex;align-items:center;gap:12px;">
            <span class="brand-mark" style="display:inline-flex;width:38px;height:38px;align-items:center;justify-content:center;border-radius:12px;">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
            </span>
            <div>
                <div style="font-size:15px;font-weight:800;letter-spacing:-.03em;">BabyGrowthWithAi</div>
                <div style="margin-top:3px;font-size:12px;color:rgba(226,232,240,.5);">AI Child Development Coach</div>
            </div>
        </div>
        <div></div>
        <div style="font-size:12px;color:rgba(226,232,240,.46);">&copy; {{ date('Y') }} BabyGrowthWithAi</div>
    </div>
</footer>
</body>
</html>
