<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <title>BabyGrowthWithAi — AI Child Development Coach</title>
    <meta name="description" content="AI-powered child development coach. Sleep, feeding, milestones and smart notifications in one polished experience.">

    {{-- Mobile / PWA / WebView native --}}
    <meta name="theme-color" content="#06060f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="BabyGrowthWithAi">
    <meta name="format-detection" content="telephone=no">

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
            overflow-x: hidden;
            position: relative;
            background:
                radial-gradient(ellipse 90% 50% at 0% 0%, rgba(124, 58, 237, 0.45) 0%, transparent 55%),
                radial-gradient(ellipse 85% 45% at 100% 0%, rgba(236, 72, 153, 0.30) 0%, transparent 55%),
                radial-gradient(ellipse 100% 50% at 50% 105%, rgba(37, 99, 235, 0.30) 0%, transparent 55%),
                linear-gradient(180deg, #06060f 0%, #0a0418 50%, #050911 100%);
        }
        p, h1, h2, h3, h4, h5, h6, span, a, li {
            -webkit-user-select: text;
            user-select: text;
        }

        /* ─── Floating orbs ─── */
        body::before, body::after {
            content: "";
            position: fixed;
            border-radius: 9999px;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
        }
        body::before {
            width: 300px; height: 300px;
            left: -100px; top: 80px;
            background: rgba(139, 92, 246, 0.35);
        }
        body::after {
            width: 280px; height: 280px;
            right: -100px; top: 360px;
            background: rgba(59, 130, 246, 0.22);
        }

        .shell {
            position: relative;
            z-index: 1;
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
        }

        /* ─── Top bar: brand + sign in (mobile-first) ─── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: max(0.875rem, calc(env(safe-area-inset-top) + 0.625rem)) 20px 14px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: #fff;
            text-decoration: none;
        }
        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
            box-shadow: 0 14px 30px rgba(124, 58, 237, 0.40), 0 0 0 1px rgba(255,255,255,0.08) inset;
            color: #fff;
        }
        .brand-name { font-size: 15px; font-weight: 800; letter-spacing: -0.02em; }
        .brand-sub { display: block; margin-top: 2px; font-size: 11px; color: rgba(226, 232, 240, 0.5); }
        .nav-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 0 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            backdrop-filter: blur(10px);
        }
        .nav-cta:active { transform: scale(0.97); }

        /* ─── Hero ─── */
        .hero {
            padding: 22px 20px 28px;
            text-align: left;
        }
        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.05);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(226, 232, 240, 0.85);
            backdrop-filter: blur(10px);
        }
        .hero-kicker .dot {
            width: 6px; height: 6px;
            border-radius: 999px;
            background: linear-gradient(135deg, #8b5cf6, #60a5fa);
            box-shadow: 0 0 12px rgba(139, 92, 246, 0.7);
        }
        .hero h1 {
            margin: 16px 0 0;
            font-size: 38px;
            line-height: 1.02;
            letter-spacing: -0.04em;
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff 0%, #e0e7ff 45%, #c4b5fd 80%, #93c5fd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p {
            margin-top: 14px;
            font-size: 15px;
            line-height: 1.65;
            color: rgba(226, 232, 240, 0.7);
        }
        .hero-actions {
            margin-top: 22px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 54px;
            padding: 0 22px;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.01em;
            text-decoration: none;
            transition: transform 0.12s ease, box-shadow 0.18s ease;
        }
        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #7c3aed 0%, #6366f1 50%, #3b82f6 100%);
            box-shadow: 0 20px 40px rgba(124, 58, 237, 0.40), 0 0 0 1px rgba(255,255,255,0.08) inset;
            border: 0;
        }
        .btn-ghost {
            color: #e2e8f0;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(10px);
        }
        .btn:active { transform: scale(0.98); }

        .trust {
            margin-top: 22px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .trust-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.10);
            background: rgba(255, 255, 255, 0.04);
            font-size: 12px;
            font-weight: 600;
            color: rgba(226, 232, 240, 0.85);
            backdrop-filter: blur(10px);
        }
        .trust-pill i {
            display: inline-flex;
            width: 18px; height: 18px;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
            font-style: normal;
            font-size: 11px;
            font-weight: 800;
        }

        /* ─── Section header ─── */
        .section { padding: 30px 20px; }
        .section-kicker {
            display: block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #93c5fd;
        }
        .section-title {
            margin: 8px 0 0;
            font-size: 24px;
            line-height: 1.15;
            letter-spacing: -0.025em;
            font-weight: 800;
            color: #f8fafc;
        }
        .section-sub {
            margin-top: 10px;
            font-size: 14px;
            line-height: 1.6;
            color: rgba(226, 232, 240, 0.65);
        }

        /* ─── Feature cards (vertical stack on mobile) ─── */
        .features {
            margin-top: 18px;
            display: grid;
            gap: 12px;
        }
        .feature {
            display: flex;
            gap: 14px;
            padding: 16px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background:
                linear-gradient(150deg, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0.01) 100%),
                rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(14px);
        }
        .feature-icon {
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .feature h3 {
            margin: 2px 0 0;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.015em;
            color: #f8fafc;
        }
        .feature p {
            margin-top: 6px;
            font-size: 13px;
            line-height: 1.6;
            color: rgba(226, 232, 240, 0.62);
        }

        /* ─── Modules vertical list ─── */
        .modules {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }
        .module {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 42, 0.45);
        }
        .module-icon {
            flex: 0 0 38px;
            width: 38px; height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .module-title { font-size: 14px; font-weight: 700; color: #f8fafc; }
        .module-copy { margin-top: 2px; font-size: 12px; line-height: 1.55; color: rgba(226, 232, 240, 0.58); }

        /* ─── CTA band ─── */
        .cta-band {
            padding: 28px 20px 36px;
        }
        .cta-card {
            padding: 26px 22px 28px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background:
                radial-gradient(circle at 20% 20%, rgba(124, 58, 237, 0.28), transparent 55%),
                radial-gradient(circle at 90% 90%, rgba(59, 130, 246, 0.25), transparent 55%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.7) 0%, rgba(8, 19, 40, 0.85) 100%);
            backdrop-filter: blur(20px);
            box-shadow: 0 32px 64px rgba(2, 6, 23, 0.55);
        }
        .cta-card h2 {
            margin: 12px 0 0;
            font-size: 26px;
            line-height: 1.1;
            letter-spacing: -0.035em;
            font-weight: 900;
            color: #fff;
        }
        .cta-card p {
            margin-top: 12px;
            font-size: 14px;
            line-height: 1.6;
            color: rgba(226, 232, 240, 0.68);
        }
        .cta-card .btn { margin-top: 18px; }

        /* Footer */
        footer {
            position: relative;
            z-index: 1;
            padding: 20px 20px max(1rem, env(safe-area-inset-bottom));
            border-top: 1px solid rgba(148, 163, 184, 0.10);
            text-align: center;
        }
        footer .brand {
            justify-content: center;
            margin-bottom: 10px;
        }
        footer .copy {
            font-size: 11px;
            color: rgba(226, 232, 240, 0.35);
        }

        /* ═══════ Desktop (≥ 768px) — same design, more space ═══════ */
        @media (min-width: 768px) {
            .topbar { padding: 1.5rem 2rem 1rem; max-width: 1080px; margin: 0 auto; }
            .hero { padding: 36px 2rem 40px; max-width: 720px; margin: 0 auto; }
            .hero h1 { font-size: 56px; }
            .hero p { font-size: 17px; max-width: 580px; }
            .hero-actions { flex-direction: row; max-width: 460px; }
            .btn { width: auto; min-width: 180px; }

            .section { padding: 50px 2rem; max-width: 1080px; margin: 0 auto; }
            .section-title { font-size: 32px; }
            .section-sub { font-size: 16px; max-width: 600px; }
            .features { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
            .feature { padding: 22px; }
            .modules { grid-template-columns: repeat(2, minmax(0, 1fr)); }

            .cta-band { padding: 40px 2rem 60px; max-width: 1080px; margin: 0 auto; }
            .cta-card { padding: 40px; display: grid; grid-template-columns: 1fr auto; gap: 24px; align-items: center; }
            .cta-card h2 { font-size: 34px; }
            .cta-card .btn { margin-top: 0; }
        }
    </style>
</head>
<body>
@php
    $isTr = app()->getLocale() === 'tr';
    $features = [
        [
            'title' => $isTr ? 'Akıllı Takip' : 'Smart Tracking',
            'copy'  => $isTr
                ? 'Uyku, beslenme, bez ve büyüme tek panelde toplanır. Dağınık not yerine temiz bir günlük.'
                : 'Sleep, feeding, diaper and growth in one clean panel instead of scattered notes.',
            'grad'  => 'linear-gradient(135deg, #7c3aed, #2563eb)',
            'icon'  => 'M3.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25',
        ],
        [
            'title' => $isTr ? 'AI Koç & Analiz' : 'AI Coach & Insights',
            'copy'  => $isTr
                ? 'Bebeğinin verisini bilen yapay zekâ koçu. Uyku-beslenme desenlerini yorumlar.'
                : 'AI coach that knows your baby\'s data. Interprets sleep and feeding patterns.',
            'grad'  => 'linear-gradient(135deg, #ec4899, #7c3aed)',
            'icon'  => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z',
        ],
        [
            'title' => $isTr ? 'Zamanında Bildirim' : 'Timely Reminders',
            'copy'  => $isTr
                ? 'Aşı takvimi, beslenme aralığı, diş çıkarma, doğum günü — hepsi kaçırılmaz.'
                : 'Vaccine schedule, feeding intervals, teething, birthdays — never miss one.',
            'grad'  => 'linear-gradient(135deg, #2563eb, #0ea5e9)',
            'icon'  => 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0',
        ],
        [
            'title' => $isTr ? 'Büyüme & Sağlık' : 'Growth & Health',
            'copy'  => $isTr
                ? 'DSÖ persentil eğrileri, aşı geçmişi, sağlık notları. Pediyatri için tek tıkla özet.'
                : 'WHO percentile curves, vaccine history, health notes. One-tap summary for the doctor.',
            'grad'  => 'linear-gradient(135deg, #10b981, #14b8a6)',
            'icon'  => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z',
        ],
        [
            'title' => $isTr ? 'Uyku Penceresi' : 'Sleep Window',
            'copy'  => $isTr
                ? 'Sweet spot ile ideal uyutma zamanını öner. Wake window\'u akıllıca yönet.'
                : 'Predict the ideal sleep window. Smart wake-window guidance.',
            'grad'  => 'linear-gradient(135deg, #8b5cf6, #6366f1)',
            'icon'  => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z',
        ],
        [
            'title' => $isTr ? 'Çoklu Kullanıcı' : 'Multi-User',
            'copy'  => $isTr
                ? 'Anne, baba, bakıcı — hepsi aynı hesabı paylaşır. Veriler senkron, anlık.'
                : 'Mom, dad, caregiver — all share the same account. Real-time sync.',
            'grad'  => 'linear-gradient(135deg, #f59e0b, #ef4444)',
            'icon'  => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        ],
    ];

    $modules = [
        ['t' => $isTr ? 'Uyku Takibi' : 'Sleep Tracking', 'c' => $isTr ? 'Gece + gündüz şekerleme' : 'Night + nap logs', 'grad' => 'linear-gradient(135deg, #7c3aed, #2563eb)', 'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z'],
        ['t' => $isTr ? 'Beslenme' : 'Feeding', 'c' => $isTr ? 'Anne sütü, biberon, katı' : 'Breast, bottle, solid', 'grad' => 'linear-gradient(135deg, #f59e0b, #ef4444)', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['t' => $isTr ? 'Bez Takibi' : 'Diaper', 'c' => $isTr ? 'Sıvı, katı, renk notu' : 'Wet, dirty, color notes', 'grad' => 'linear-gradient(135deg, #06b6d4, #3b82f6)', 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
        ['t' => $isTr ? 'Büyüme' : 'Growth', 'c' => $isTr ? 'WHO persentil + tahmin' : 'WHO percentile + forecast', 'grad' => 'linear-gradient(135deg, #10b981, #0f766e)', 'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
        ['t' => $isTr ? 'Sağlık & Aşı' : 'Health & Vaccines', 'c' => $isTr ? 'Aşı, ateş, ilaç, randevu' : 'Vaccines, fever, meds', 'grad' => 'linear-gradient(135deg, #ef4444, #ec4899)', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
        ['t' => $isTr ? 'AI Koç' : 'AI Coach', 'c' => $isTr ? '24/7 kişisel rehber' : '24/7 personal guide', 'grad' => 'linear-gradient(135deg, #8b5cf6, #ec4899)', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
    ];
@endphp

<div class="shell">
    {{-- Top bar --}}
    <header class="topbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
            </span>
            <span>
                <span class="brand-name" style="display:block;">BabyGrowthWithAi</span>
                <span class="brand-sub">{{ $isTr ? 'AI Çocuk Gelişim Koçu' : 'AI Child Development Coach' }}</span>
            </span>
        </a>
        @auth
            <a href="{{ route('dashboard') }}" class="nav-cta">{{ __('messages.dashboard') }}</a>
        @else
            <a href="{{ route('login') }}" class="nav-cta">{{ __('messages.login') }}</a>
        @endauth
    </header>

    {{-- Hero --}}
    <section class="hero">
        <span class="hero-kicker">
            <span class="dot"></span>
            {{ $isTr ? 'Daha sakin ebeveynlik' : 'Calmer parenting' }}
        </span>
        <h1>
            {{ $isTr ? 'Bebeğinin tüm gelişimi tek bir akıllı panelde.' : 'Your baby\'s entire journey in one smart panel.' }}
        </h1>
        <p>
            {{ $isTr
                ? 'Uyku, beslenme, büyüme, sağlık ve AI rehberlik — hepsi tek bir mobil deneyimde. Daha az dağınıklık, daha net görüntü.'
                : 'Sleep, feeding, growth, health and AI coaching — all in one mobile experience. Less noise, clearer signal.' }}
        </p>
        <div class="hero-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    {{ $isTr ? 'Panele Git' : 'Open Dashboard' }}
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary">
                    {{ $isTr ? 'Ücretsiz Başla' : 'Start Free' }}
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </a>
                <a href="{{ route('login') }}" class="btn btn-ghost">{{ __('messages.login') }}</a>
            @endauth
        </div>
        <div class="trust">
            <span class="trust-pill"><i>✓</i>{{ $isTr ? 'Kredi kartı gerekmez' : 'No credit card' }}</span>
            <span class="trust-pill"><i>✓</i>{{ $isTr ? 'TR & EN' : 'TR & EN' }}</span>
            <span class="trust-pill"><i>✓</i>{{ $isTr ? 'AI Koç dahil' : 'AI Coach included' }}</span>
        </div>
    </section>

    {{-- Features --}}
    <section class="section">
        <span class="section-kicker">{{ $isTr ? 'Ürün Özellikleri' : 'Product Features' }}</span>
        <h2 class="section-title">{{ $isTr ? 'Tek akış. Daha az dikkat dağınıklığı.' : 'One flow. Less noise.' }}</h2>
        <p class="section-sub">
            {{ $isTr
                ? 'Yoğun ebeveyn günlerinde sade ve güven veren bir deneyim için tasarlandı.'
                : 'Designed to feel calm and trustworthy during busy parenting days.' }}
        </p>
        <div class="features">
            @foreach($features as $f)
                <article class="feature">
                    <span class="feature-icon" style="background: {{ $f['grad'] }};">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $f['icon'] }}" /></svg>
                    </span>
                    <div>
                        <h3>{{ $f['title'] }}</h3>
                        <p>{{ $f['copy'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Modules --}}
    <section class="section">
        <span class="section-kicker">{{ $isTr ? 'Moduller' : 'Modules' }}</span>
        <h2 class="section-title">{{ $isTr ? '6 modül, tek uygulama.' : '6 modules, one app.' }}</h2>
        <p class="section-sub">
            {{ $isTr
                ? 'Her modül diğerini besler. Beslenme verisi AI yorumuna, büyüme verisi bildirime girer.'
                : 'Each module feeds the others. Feeding data informs AI insights, growth data drives reminders.' }}
        </p>
        <div class="modules">
            @foreach($modules as $m)
                <div class="module">
                    <span class="module-icon" style="background: {{ $m['grad'] }};">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $m['icon'] }}" /></svg>
                    </span>
                    <div style="min-width:0;flex:1;">
                        <div class="module-title">{{ $m['t'] }}</div>
                        <div class="module-copy">{{ $m['c'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="cta-band">
        <div class="cta-card">
            <div>
                <span class="section-kicker" style="color:#c4b5fd;">{{ $isTr ? 'Hemen Başla' : 'Get Started' }}</span>
                <h2>{{ $isTr ? 'Daha akıllı bir ebeveynliğe geçiş.' : 'Step into smarter parenting.' }}</h2>
                <p>
                    {{ $isTr
                        ? 'Kurulum 30 saniye. Ücretsiz başla, akıllı bildirimleri uygulama içinde takip et.'
                        : 'Set up in 30 seconds. Start free; track smart reminders inside the app.' }}
                </p>
            </div>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">{{ $isTr ? 'Panele Git' : 'Open Dashboard' }}</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary">{{ $isTr ? 'Ücretsiz Hesap Aç' : 'Create Free Account' }}</a>
            @endauth
        </div>
    </section>
</div>

<footer>
    <a href="{{ route('home') }}" class="brand" style="display:inline-flex;">
        <span class="brand-mark" style="width:32px;height:32px;border-radius:10px;">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
            </svg>
        </span>
        <span style="font-size:13px;font-weight:800;">BabyGrowthWithAi</span>
    </a>
    <div class="copy">&copy; {{ date('Y') }} BabyGrowthWithAi · {{ $isTr ? 'AI Çocuk Gelişim Koçu' : 'AI Child Development Coach' }}</div>
</footer>

</body>
</html>
