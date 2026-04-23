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
</head>
<body class="guest-mesh min-h-screen font-sans antialiased" x-data="{ dark: localStorage.getItem('darkMode') === 'true' }" :class="dark ? 'dark' : ''">

    {{-- Decorative blobs --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden select-none" aria-hidden="true">
        <div class="animate-pulse-glow absolute -left-32 -top-32 h-[500px] w-[500px] rounded-full bg-violet-500/40 blur-[100px] dark:bg-violet-600/30"></div>
        <div class="animate-pulse-glow absolute -right-24 top-10 h-[450px] w-[450px] rounded-full bg-fuchsia-500/35 blur-[90px] dark:bg-pink-700/25" style="animation-delay:.8s"></div>
        <div class="animate-pulse-glow absolute bottom-0 left-1/2 h-[400px] w-[700px] -translate-x-1/2 rounded-full bg-cyan-400/30 blur-[90px] dark:bg-cyan-700/20" style="animation-delay:1.6s"></div>
    </div>

    <div class="relative z-10 flex min-h-screen flex-col">

    {{-- NAV --}}
    <nav class="fixed inset-x-0 top-0 z-50 border-b border-white/30 bg-white/60 backdrop-blur-xl dark:border-white/10 dark:bg-black/40">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-indigo-700 text-white shadow-lg shadow-violet-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                </div>
                <span class="text-base font-bold tracking-tight text-slate-900 dark:text-white">BabyGrowthWithAi</span>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                        {{ __('messages.dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-700 transition hover:text-violet-700 dark:text-slate-200 dark:hover:text-violet-300">
                        {{ __('messages.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:from-violet-500 hover:to-indigo-500">
                        {{ __('messages.register') }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="flex flex-1 flex-col items-center justify-center px-4 pt-32 pb-24 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl text-center">

            {{-- Badge --}}
            <div class="mb-8 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-violet-600/15 to-indigo-600/15 px-4 py-1.5 text-sm font-semibold text-violet-700 ring-1 ring-violet-500/30 backdrop-blur-sm dark:from-violet-500/20 dark:to-indigo-500/20 dark:text-violet-300">
                <span class="h-2 w-2 animate-ping rounded-full bg-violet-500"></span>
                AI-Powered Child Development Coach
            </div>

            {{-- Heading --}}
            <h1 class="text-5xl font-black leading-[1.08] tracking-tight text-slate-900 dark:text-white sm:text-6xl lg:text-7xl">
                {{ app()->getLocale() === 'tr' ? 'Bebeğinizin' : 'Your Baby's' }}<br>
                <span class="bg-gradient-to-r from-violet-600 via-fuchsia-500 to-rose-500 bg-clip-text text-transparent">
                    {{ app()->getLocale() === 'tr' ? 'AI Gelişim Koçu' : 'AI Growth Coach' }}
                </span>
            </h1>

            {{-- Sub --}}
            <p class="mx-auto mt-7 max-w-2xl text-xl leading-relaxed text-slate-600 dark:text-slate-300">
                {{ app()->getLocale() === 'tr'
                    ? 'Uyku, beslenme, büyüme ve gelişim — hepsi tek yerde. Akıllı hatırlatmalar ve 7/24 AI koç desteği.'
                    : 'Sleep, feeding, growth and milestones — all in one place. Smart reminders and 24/7 AI support.' }}
            </p>

            {{-- CTA buttons --}}
            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="group inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 px-8 py-4 text-base font-bold text-white shadow-xl shadow-violet-500/30 transition-all hover:-translate-y-0.5 hover:from-violet-500 hover:to-indigo-500 hover:shadow-violet-500/40">
                    {{ app()->getLocale() === 'tr' ? 'Ücretsiz Başla' : 'Start Free' }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </a>
                <a href="#features" class="inline-flex items-center rounded-2xl border border-white/60 bg-white/70 px-8 py-4 text-base font-semibold text-slate-800 shadow-lg backdrop-blur-sm transition hover:-translate-y-0.5 hover:bg-white dark:border-white/15 dark:bg-white/10 dark:text-white dark:hover:bg-white/15">
                    {{ app()->getLocale() === 'tr' ? 'Daha Fazla' : 'Learn More' }}
                </a>
            </div>

            {{-- Trust badges --}}
            <div class="mt-12 flex flex-wrap items-center justify-center gap-5 text-sm text-slate-500 dark:text-slate-400">
                <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> {{ app()->getLocale() === 'tr' ? 'Kredi kartı gerekmez' : 'No credit card' }}</span>
                <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> {{ app()->getLocale() === 'tr' ? 'Türkçe ve İngilizce' : 'Turkish & English' }}</span>
                <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> 7/24 AI {{ app()->getLocale() === 'tr' ? 'Destek' : 'Support' }}</span>
            </div>
        </div>
    </section>

    {{-- FEATURES --}}
    <section id="features" class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-16 text-center">
                <p class="mb-3 text-sm font-bold uppercase tracking-widest text-violet-600 dark:text-violet-400">{{ app()->getLocale() === 'tr' ? 'Özellikler' : 'Features' }}</p>
                <h2 class="text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    {{ app()->getLocale() === 'tr' ? 'Her şey tek uygulamada' : 'Everything in one app' }}
                </h2>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                {{-- AI Coach --}}
                <div class="vivid-card group p-6">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 shadow-lg shadow-violet-400/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                    </div>
                    <h3 class="mb-2 text-lg font-bold text-slate-900 dark:text-white">{{ __('messages.ai_coach') }}</h3>
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ app()->getLocale() === 'tr' ? '7/24 anlık cevaplar. Bebeğinizin tüm verileriyle beslenmiş, bağlamsal AI koç.' : '24/7 instant answers. Context-aware AI coach powered by your baby\'s real data.' }}</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-violet-600 dark:text-violet-400">{{ app()->getLocale() === 'tr' ? 'Keşfet' : 'Explore' }} <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></div>
                </div>

                {{-- Sleep --}}
                <div class="vivid-card group p-6">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 shadow-lg shadow-indigo-400/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                    </div>
                    <h3 class="mb-2 text-lg font-bold text-slate-900 dark:text-white">{{ __('messages.sleep_records') }}</h3>
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ app()->getLocale() === 'tr' ? 'Zamanlayıcı, grafikler ve haftalık trendler. Sweet Spot hesaplama.' : 'Timer, charts, weekly trends. Automatic Sweet Spot calculation.' }}</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ app()->getLocale() === 'tr' ? 'Keşfet' : 'Explore' }} <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></div>
                </div>

                {{-- Sweet Spot --}}
                <div class="vivid-card group p-6">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-pink-600 shadow-lg shadow-fuchsia-400/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="mb-2 text-lg font-bold text-slate-900 dark:text-white">{{ __('messages.sweet_spot') }}</h3>
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ app()->getLocale() === 'tr' ? 'Yaşa göre uyanıklık pencereleri ve ideal uyutma zamanı. Aşırı yorgunluğu önleyin.' : 'Age-based wake windows and optimal nap timing. Prevent overtiredness.' }}</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-fuchsia-600 dark:text-fuchsia-400">{{ app()->getLocale() === 'tr' ? 'Keşfet' : 'Explore' }} <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></div>
                </div>

                {{-- Feeding --}}
                <div class="vivid-card group p-6">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-rose-500 to-orange-500 shadow-lg shadow-rose-400/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                    </div>
                    <h3 class="mb-2 text-lg font-bold text-slate-900 dark:text-white">{{ app()->getLocale() === 'tr' ? 'Beslenme Takibi' : 'Feeding Tracker' }}</h3>
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ app()->getLocale() === 'tr' ? 'Anne sütü, biberon ve ek gıda. Alerji takibi ve çeşitlilik analizi.' : 'Breast milk, bottle and solids. Allergy tracking and variety analysis.' }}</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ app()->getLocale() === 'tr' ? 'Keşfet' : 'Explore' }} <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></div>
                </div>

                {{-- Growth --}}
                <div class="vivid-card group p-6">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-lg shadow-emerald-400/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21" /></svg>
                    </div>
                    <h3 class="mb-2 text-lg font-bold text-slate-900 dark:text-white">{{ app()->getLocale() === 'tr' ? 'Büyüme & Sağlık' : 'Growth & Health' }}</h3>
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ app()->getLocale() === 'tr' ? 'WHO persentil grafikleri, aşı takvimi ve büyüme trendi tahmini.' : 'WHO percentile charts, vaccine schedule and growth trend prediction.' }}</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ app()->getLocale() === 'tr' ? 'Keşfet' : 'Explore' }} <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></div>
                </div>

                {{-- Notifications --}}
                <div class="vivid-card group p-6">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 shadow-lg shadow-amber-400/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                    </div>
                    <h3 class="mb-2 text-lg font-bold text-slate-900 dark:text-white">{{ app()->getLocale() === 'tr' ? 'Akıllı Bildirimler' : 'Smart Notifications' }}</h3>
                    <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ app()->getLocale() === 'tr' ? 'Aşı, beslenme, diş ve büyüme hatırlatmaları. Otomatik, kişiselleştirilmiş.' : 'Vaccine, feeding, teething and growth reminders. Automatic, personalized.' }}</p>
                    <div class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-amber-600 dark:text-amber-400">{{ app()->getLocale() === 'tr' ? 'Keşfet' : 'Explore' }} <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></div>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA BAND --}}
    <section class="mx-4 mb-20 overflow-hidden rounded-3xl bg-gradient-to-br from-violet-700 via-indigo-700 to-blue-700 px-8 py-20 text-center shadow-2xl shadow-violet-700/30 sm:mx-6 lg:mx-auto lg:max-w-6xl">
        <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-3xl" aria-hidden="true">
            <div class="absolute -left-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-12 -right-12 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        </div>
        <div class="relative">
            <h2 class="mb-4 text-3xl font-extrabold text-white sm:text-4xl">
                {{ app()->getLocale() === 'tr' ? 'Hemen Ücretsiz Başlayın' : 'Start Free Today' }}
            </h2>
            <p class="mx-auto mb-10 max-w-lg text-lg text-indigo-100">
                {{ app()->getLocale() === 'tr'
                    ? 'Kredi kartı gerekmez. Uyku takibi ve günde 3 AI mesajı tamamen ücretsiz.'
                    : 'No credit card required. Sleep tracking and 3 AI messages per day, free.' }}
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-2xl bg-white px-10 py-4 text-base font-bold text-violet-700 shadow-xl shadow-black/20 transition hover:-translate-y-0.5 hover:bg-violet-50">
                {{ app()->getLocale() === 'tr' ? 'Ücretsiz Hesap Oluştur' : 'Create Free Account' }}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-white/25 bg-white/30 py-10 backdrop-blur-md dark:border-white/10 dark:bg-black/20">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-indigo-700 text-white shadow-md shadow-violet-500/25">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                </div>
                <span class="text-sm font-bold text-slate-900 dark:text-white">BabyGrowthWithAi</span>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">&copy; {{ date('Y') }} BabyGrowthWithAi. All rights reserved.</p>
        </div>
    </footer>

    </div>{{-- /z-10 --}}
</body>
</html>
