<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BabyGrowthWithAi — AI Child Development Coach</title>
    <meta name="description" content="AI-powered child development coach. Sleep, feeding, milestones, smart notifications — all in one app.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-bg {
            background: #0f0a1e;
            background-image:
                radial-gradient(ellipse 120% 70% at -5% -5%,  rgba(124,58,237,.85)  0%, transparent 48%),
                radial-gradient(ellipse 90%  60% at 110% -5%, rgba(236,72,153,.65)  0%, transparent 45%),
                radial-gradient(ellipse 80%  60% at 55%  110%,rgba(6,182,212,.40)   0%, transparent 50%),
                radial-gradient(ellipse 60%  50% at 85%   65%,rgba(251,146,60,.25)  0%, transparent 48%);
        }
        .features-bg {
            background: #faf9ff;
            background-image:
                radial-gradient(ellipse 70% 50% at 0%   0%,  rgba(139,92,246,.12) 0%, transparent 55%),
                radial-gradient(ellipse 60% 45% at 100% 100%,rgba(236,72,153,.08) 0%, transparent 55%);
        }
        @keyframes blob {
            0%,100% { transform: translate(0,0) scale(1); }
            33%      { transform: translate(20px,-25px) scale(1.06); }
            66%      { transform: translate(-15px,15px) scale(.95); }
        }
        .blob { animation: blob 8s ease-in-out infinite; }
        .blob-d1 { animation-delay:0s; }
        .blob-d2 { animation-delay:2.5s; }
        .blob-d3 { animation-delay:5s; }
        @keyframes fadein { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:none} }
        .fadein { animation: fadein .8s ease forwards; }
        .fadein-d1 { animation-delay:.1s; opacity:0; }
        .fadein-d2 { animation-delay:.25s; opacity:0; }
        .fadein-d3 { animation-delay:.4s; opacity:0; }
        .fadein-d4 { animation-delay:.55s; opacity:0; }
        .feature-card {
            background: rgba(255,255,255,.92);
            border: 1px solid rgba(255,255,255,.7);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 32px rgba(109,40,217,.07), 0 1px 0 rgba(255,255,255,.9) inset;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(109,40,217,.13), 0 1px 0 rgba(255,255,255,.9) inset;
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden" style="background:#0f0a1e">

{{-- ════════════════ HEADER ════════════════ --}}
<header class="hero-bg min-h-screen flex flex-col">

    {{-- Fixed nav --}}
    <nav class="fixed inset-x-0 top-0 z-50" style="background:rgba(15,10,30,.65);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,.1)">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 sm:px-8">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl text-white" style="background:linear-gradient(135deg,#7c3aed,#4f46e5);box-shadow:0 4px 14px rgba(124,58,237,.45)">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                </div>
                <span class="text-base font-bold text-white tracking-tight">BabyGrowthWithAi</span>
            </a>
            {{-- Nav links --}}
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl px-5 py-2 text-sm font-semibold text-white transition" style="background:linear-gradient(135deg,#7c3aed,#4f46e5);box-shadow:0 4px 14px rgba(124,58,237,.4)">
                        {{ __('messages.dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-white/80 transition hover:text-white">
                        {{ __('messages.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl px-5 py-2 text-sm font-semibold text-white transition hover:opacity-90" style="background:linear-gradient(135deg,#7c3aed,#4f46e5);box-shadow:0 4px 14px rgba(124,58,237,.4)">
                        {{ __('messages.register') }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero body --}}
    <div class="relative flex flex-1 flex-col items-center justify-center px-5 pt-28 pb-24 text-center sm:px-8">

        {{-- Blob decorations --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="blob blob-d1 absolute left-1/4 top-1/4 h-72 w-72 rounded-full opacity-30" style="background:rgba(124,58,237,.6);filter:blur(80px)"></div>
            <div class="blob blob-d2 absolute right-1/4 top-1/3 h-64 w-64 rounded-full opacity-25" style="background:rgba(236,72,153,.6);filter:blur(70px)"></div>
            <div class="blob blob-d3 absolute bottom-1/4 left-1/3 h-80 w-80 rounded-full opacity-20" style="background:rgba(6,182,212,.5);filter:blur(90px)"></div>
        </div>

        <div class="relative z-10 max-w-4xl">

            {{-- Badge --}}
            <div class="fadein fadein-d1 mb-8 inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-bold uppercase tracking-widest" style="background:rgba(124,58,237,.2);border:1px solid rgba(124,58,237,.4);color:#c4b5fd">
                <span class="h-2 w-2 rounded-full bg-violet-400" style="animation:pulse 2s cubic-bezier(.4,0,.6,1) infinite"></span>
                AI-Powered Child Development Coach
            </div>

            {{-- H1 --}}
            <h1 class="fadein fadein-d2 text-5xl font-black leading-[1.08] tracking-tight text-white sm:text-6xl lg:text-7xl">
                {{ app()->getLocale() === 'tr' ? 'Bebeğinizin' : "Your Baby's" }}<br>
                <span style="background:linear-gradient(90deg,#a78bfa,#f472b6,#fb923c);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">
                    {{ app()->getLocale() === 'tr' ? 'AI Gelişim Koçu' : 'AI Growth Coach' }}
                </span>
            </h1>

            {{-- Subtitle --}}
            <p class="fadein fadein-d3 mx-auto mt-7 max-w-2xl text-lg leading-relaxed" style="color:rgba(255,255,255,.72)">
                {{ app()->getLocale() === 'tr'
                    ? 'Uyku, beslenme, büyüme ve gelişim — hepsi tek yerde. Akıllı hatırlatmalar ve 7/24 AI koç desteği.'
                    : 'Sleep, feeding, growth and milestones — all in one place. Smart reminders and 24/7 AI support.' }}
            </p>

            {{-- CTA --}}
            <div class="fadein fadein-d4 mt-10 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="group inline-flex items-center gap-2 rounded-2xl px-9 py-4 text-base font-bold text-white transition hover:-translate-y-0.5 hover:opacity-95" style="background:linear-gradient(135deg,#7c3aed,#db2777);box-shadow:0 6px 30px rgba(124,58,237,.5)">
                    {{ app()->getLocale() === 'tr' ? 'Ücretsiz Başla' : 'Start Free' }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="#features" class="inline-flex items-center rounded-2xl px-9 py-4 text-base font-semibold text-white transition hover:-translate-y-0.5" style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(12px)">
                    {{ app()->getLocale() === 'tr' ? 'Daha Fazla' : 'Learn More' }}
                </a>
            </div>

            {{-- Trust badges --}}
            <div class="mt-12 flex flex-wrap items-center justify-center gap-6 text-sm" style="color:rgba(255,255,255,.55)">
                @foreach([
                    app()->getLocale() === 'tr' ? 'Kredi kartı gerekmez' : 'No credit card',
                    app()->getLocale() === 'tr' ? 'Türkçe & İngilizce' : 'Turkish & English',
                    '7/24 AI ' . (app()->getLocale() === 'tr' ? 'Destek' : 'Support'),
                ] as $badge)
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ $badge }}
                </span>
                @endforeach
            </div>

        </div>{{-- /max-w-4xl --}}
    </div>{{-- /hero body --}}

    {{-- Wave divider --}}
    <div class="relative h-20 overflow-hidden" aria-hidden="true">
        <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="absolute bottom-0 w-full" style="fill:#faf9ff">
            <path d="M0,40 C240,80 480,0 720,40 C960,80 1200,0 1440,40 L1440,80 L0,80 Z"/>
        </svg>
    </div>

</header>{{-- /hero --}}

{{-- ════════════════ FEATURES ════════════════ --}}
<section id="features" class="features-bg py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">

        {{-- Section heading --}}
        <div class="mb-16 text-center">
            <p class="mb-3 text-xs font-bold uppercase tracking-[.2em]" style="color:#7c3aed">{{ app()->getLocale() === 'tr' ? 'Özellikler' : 'Features' }}</p>
            <h2 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                {{ app()->getLocale() === 'tr' ? 'Her şey tek uygulamada' : 'Everything in one app' }}
            </h2>
            <p class="mx-auto mt-4 max-w-xl text-lg text-slate-500">
                {{ app()->getLocale() === 'tr' ? 'Tek yerde izle, analiz et, AI ile sor.' : 'Track, analyze, and ask AI — all in one place.' }}
            </p>
        </div>

        {{-- Cards grid --}}
        @php
        $features = [
            [
                'title'   => app()->getLocale() === 'tr' ? 'AI Koç' : 'AI Coach',
                'desc'    => app()->getLocale() === 'tr'
                    ? '7/24 anlık cevaplar. Bebeğinizin verileriyle beslenmiş kişisel AI koç.'
                    : '24/7 answers powered by your baby\'s real data. Context-aware coaching.',
                'icon'    => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z',
                'from' => '#7c3aed', 'to' => '#4f46e5', 'shadow' => 'rgba(124,58,237,.35)',
                'tag_color' => '#7c3aed',
            ],
            [
                'title'   => app()->getLocale() === 'tr' ? 'Uyku Takibi' : 'Sleep Tracker',
                'desc'    => app()->getLocale() === 'tr'
                    ? 'Zamanlayıcı, grafikler, sweet spot hesaplama ve haftalık trendler.'
                    : 'Timer, charts, sweet spot calculation and weekly trends.',
                'icon'    => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z',
                'from' => '#4f46e5', 'to' => '#0ea5e9', 'shadow' => 'rgba(79,70,229,.35)',
                'tag_color' => '#4f46e5',
            ],
            [
                'title'   => app()->getLocale() === 'tr' ? 'Sweet Spot' : 'Sweet Spot',
                'desc'    => app()->getLocale() === 'tr'
                    ? 'Yaşa göre uyanıklık pencereleri ve ideal uyutma zamanı tahmini.'
                    : 'Age-based wake windows and optimal nap timing predictions.',
                'icon'    => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
                'from' => '#db2777', 'to' => '#9333ea', 'shadow' => 'rgba(219,39,119,.35)',
                'tag_color' => '#db2777',
            ],
            [
                'title'   => app()->getLocale() === 'tr' ? 'Beslenme' : 'Feeding',
                'desc'    => app()->getLocale() === 'tr'
                    ? 'Anne sütü, biberon, ek gıda. Alerji takibi ve çeşitlilik analizi.'
                    : 'Breast, bottle, solids. Allergy detection and food variety tracking.',
                'icon'    => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z',
                'from' => '#ea580c', 'to' => '#f59e0b', 'shadow' => 'rgba(234,88,12,.35)',
                'tag_color' => '#ea580c',
            ],
            [
                'title'   => app()->getLocale() === 'tr' ? 'Büyüme & Sağlık' : 'Growth & Health',
                'desc'    => app()->getLocale() === 'tr'
                    ? 'WHO persentil grafikleri, aşı takvimi ve büyüme trendi tahmini.'
                    : 'WHO percentile charts, vaccine schedule and growth predictions.',
                'icon'    => 'M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21',
                'from' => '#059669', 'to' => '#0ea5e9', 'shadow' => 'rgba(5,150,105,.35)',
                'tag_color' => '#059669',
            ],
            [
                'title'   => app()->getLocale() === 'tr' ? 'Akıllı Bildirimler' : 'Smart Notifications',
                'desc'    => app()->getLocale() === 'tr'
                    ? 'Aşı, beslenme, diş ve büyüme hatırlatmaları. Otomatik ve kişiselleştirilmiş.'
                    : 'Vaccine, feeding, teething reminders. Automatic and personalized.',
                'icon'    => 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0',
                'from' => '#d97706', 'to' => '#f43f5e', 'shadow' => 'rgba(217,119,6,.35)',
                'tag_color' => '#d97706',
            ],
        ];
        @endphp

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($features as $f)
            <div class="feature-card rounded-2xl p-7">
                <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl" style="background:linear-gradient(135deg,{{ $f['from'] }},{{ $f['to'] }});box-shadow:0 6px 20px {{ $f['shadow'] }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $f['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="mb-2 text-lg font-bold text-slate-900">{{ $f['title'] }}</h3>
                <p class="mb-5 text-sm leading-relaxed text-slate-500">{{ $f['desc'] }}</p>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-1 text-xs font-bold" style="color:{{ $f['tag_color'] }}">
                    {{ app()->getLocale() === 'tr' ? 'Hemen Başla' : 'Get Started' }}
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════ STATS STRIP ════════════════ --}}
<div style="background:linear-gradient(135deg,#7c3aed,#db2777)">
    <div class="mx-auto grid max-w-4xl grid-cols-3 divide-x divide-white/20 py-12 text-center">
        @foreach([
            ['0', app()->getLocale() === 'tr' ? 'Kredi kartı' : 'Credit card'],
            ['7/24', 'AI ' . (app()->getLocale() === 'tr' ? 'Destek' : 'Support')],
            ['∞', app()->getLocale() === 'tr' ? 'Bebek kaydı' : 'Baby records'],
        ] as $stat)
        <div class="px-6 py-2">
            <p class="text-3xl font-black text-white">{{ $stat[0] }}</p>
            <p class="mt-1 text-sm font-medium text-white/70">{{ $stat[1] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- ════════════════ CTA ════════════════ --}}
<section class="py-28" style="background:#0f0a1e;background-image:radial-gradient(ellipse 80% 60% at 50% 50%,rgba(124,58,237,.35) 0%,transparent 60%)">
    <div class="mx-auto max-w-3xl px-5 text-center sm:px-8">
        <h2 class="text-4xl font-extrabold text-white sm:text-5xl">
            {{ app()->getLocale() === 'tr' ? 'Hemen Ücretsiz Başlayın' : 'Start Free Today' }}
        </h2>
        <p class="mx-auto mt-5 max-w-lg text-lg" style="color:rgba(255,255,255,.65)">
            {{ app()->getLocale() === 'tr'
                ? 'Kredi kartı gerekmez. Uyku takibi ve günde 3 AI mesajı tamamen ücretsiz.'
                : 'No credit card required. Sleep tracking and 3 AI messages per day, free.' }}
        </p>
        <a href="{{ route('register') }}" class="mt-10 inline-flex items-center gap-2 rounded-2xl px-10 py-5 text-base font-bold text-white transition hover:-translate-y-0.5 hover:opacity-95" style="background:linear-gradient(135deg,#7c3aed,#db2777);box-shadow:0 8px 40px rgba(124,58,237,.5)">
            {{ app()->getLocale() === 'tr' ? 'Ücretsiz Hesap Oluştur' : 'Create Free Account' }}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
        <p class="mt-5 text-xs" style="color:rgba(255,255,255,.35)">{{ app()->getLocale() === 'tr' ? 'Saniyeler içinde başla.' : 'Set up in seconds.' }}</p>
    </div>
</section>

{{-- ════════════════ FOOTER ════════════════ --}}
<footer style="background:#070410;border-top:1px solid rgba(255,255,255,.08)">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-8 sm:px-8">
        <div class="flex items-center gap-3">
            <div class="flex h-8 w-8 items-center justify-center rounded-xl text-white" style="background:linear-gradient(135deg,#7c3aed,#4f46e5)">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
            </div>
            <span class="text-sm font-bold text-white">BabyGrowthWithAi</span>
        </div>
        <p class="text-xs" style="color:rgba(255,255,255,.35)">&copy; {{ date('Y') }} BabyGrowthWithAi. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
