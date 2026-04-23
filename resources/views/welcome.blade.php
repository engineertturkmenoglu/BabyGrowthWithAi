<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BabyGrowthWithAi - AI Child Development Coach</title>
    <meta name="description" content="AI-powered child development coach. Get personalized advice on sleep, feeding, milestones, and more - all in one app.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="guest-mesh min-h-screen font-sans antialiased" x-data="{ dark: localStorage.getItem('darkMode') === 'true' }" :class="dark ? 'dark' : ''">
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-20 -top-20 h-80 w-80 rounded-full bg-violet-400/30 blur-3xl dark:bg-violet-700/20"></div>
        <div class="absolute -right-16 top-1/4 h-96 w-96 rounded-full bg-fuchsia-200/40 blur-3xl dark:bg-fuchsia-900/20"></div>
        <div class="absolute bottom-0 left-1/2 h-72 w-[120%] -translate-x-1/2 rounded-full bg-sky-200/25 blur-3xl dark:bg-sky-900/20"></div>
    </div>
    <div class="relative z-10">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 border-b border-white/40 bg-white/65 backdrop-blur-md dark:border-stone-600/40 dark:bg-stone-900/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-slate-700 to-slate-900 text-white shadow-md shadow-slate-900/20 ring-1 ring-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-slate-900 dark:text-stone-50">BabyGrowthWithAi</span>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-gradient-to-r from-slate-800 to-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-slate-900/20 transition hover:from-slate-700 hover:to-slate-800">
                            {{ __('messages.dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-700 dark:text-stone-300 hover:text-slate-900 dark:hover:text-stone-50 transition-colors">
                            {{ __('messages.login') }}
                        </a>
                        <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-slate-800 to-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-md shadow-slate-900/20 transition hover:from-slate-700 hover:to-slate-800">
                            {{ __('messages.register') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-32 pb-20">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-4xl text-center">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-violet-200/80 bg-violet-100/80 px-4 py-1.5 text-sm font-semibold text-violet-800 shadow-sm backdrop-blur-sm dark:border-violet-500/30 dark:bg-violet-950/50 dark:text-violet-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                    </svg>
                    AI-Powered Child Development Coaching
                </div>
                <h1 class="text-4xl font-extrabold leading-[1.1] text-slate-900 dark:text-stone-50 sm:text-5xl lg:text-6xl">
                    {{ app()->getLocale() === 'tr' ? 'Bebeğinizin Çocuk Gelişim Koçu' : 'Your Baby\'s' }} <br>
                    <span class="bg-gradient-to-r from-slate-900 via-violet-800 to-rose-700 bg-clip-text text-transparent dark:from-stone-100 dark:via-violet-300 dark:to-rose-300">
                        {{ app()->getLocale() === 'tr' ? 'Yapay Zeka ile' : 'AI Child Development Coach' }}
                    </span>
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-slate-600/95 dark:text-stone-400">
                    {{ app()->getLocale() === 'tr'
                        ? 'Bebeğinizin uyku, beslenme ve gelişimi için kişiselleştirilmiş çocuk gelişim koçunuz. Akıllı öneriler ve 7/24 AI desteği.'
                        : 'Your personalized child development coach for sleep, feeding, and milestones. Smart recommendations and 24/7 AI support.' }}
                </p>
                <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-slate-800 to-slate-900 px-8 py-4 text-base font-semibold text-white shadow-lg shadow-slate-900/25 transition hover:from-slate-700 hover:to-slate-800">
                        {{ app()->getLocale() === 'tr' ? 'Ücretsiz Başla' : 'Start Free' }}
                    </a>
                    <a href="#features" class="inline-flex items-center justify-center rounded-2xl border border-slate-200/80 bg-white/60 px-8 py-4 text-base font-semibold text-slate-800 shadow-sm backdrop-blur-sm transition hover:bg-white/90 dark:border-stone-600 dark:bg-stone-800/60 dark:text-stone-100 dark:hover:bg-stone-800">
                        {{ app()->getLocale() === 'tr' ? 'Daha Fazla' : 'Learn More' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-16 text-center">
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-stone-50">
                    {{ app()->getLocale() === 'tr' ? 'Neler Sunuyoruz?' : 'What We Offer' }}
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-slate-600 dark:text-stone-400">{{ app()->getLocale() === 'tr' ? 'Tek yerde izle, analiz et, AI ile sor.' : 'Track, analyze, and ask AI — all in one place.' }}</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 sm:gap-7 lg:grid-cols-3">
                <!-- AI Coach -->
                <div class="group rounded-2xl border border-white/50 bg-white/50 p-6 shadow-lg shadow-stone-900/5 backdrop-blur-md transition hover:-translate-y-0.5 hover:shadow-xl dark:border-stone-600/50 dark:bg-stone-800/50">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-100 to-slate-100 ring-1 ring-violet-200/80 dark:from-violet-900/50 dark:to-slate-800 dark:ring-violet-700/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.ai_coach') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-stone-400">
                        {{ app()->getLocale() === 'tr'
                            ? '7/24 anlık uyku tavsiyeleri. Bebeğinize özel, senaryoya göre AI destekli cevaplar.'
                            : '24/7 instant sleep advice. AI-powered answers tailored to your baby and situation.' }}
                    </p>
                </div>

                <!-- Sleep Tracking -->
                <div class="group rounded-2xl border border-white/50 bg-white/50 p-6 shadow-lg shadow-stone-900/5 backdrop-blur-md transition hover:-translate-y-0.5 hover:shadow-xl dark:border-stone-600/50 dark:bg-stone-800/50">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-stone-100 ring-1 ring-slate-200/90 dark:from-slate-800 dark:to-stone-900 dark:ring-slate-600/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.sleep_records') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-stone-400">
                        {{ app()->getLocale() === 'tr'
                            ? 'Uyku kayıtları, grafikler, günlük/haftalık özet ve trendler. Bir bakışta her şey.'
                            : 'Sleep logs, charts, daily/weekly summaries and trends. Everything at a glance.' }}
                    </p>
                </div>

                <!-- Wake Windows -->
                <div class="group rounded-2xl border border-white/50 bg-white/50 p-6 shadow-lg shadow-stone-900/5 backdrop-blur-md transition hover:-translate-y-0.5 hover:shadow-xl dark:border-stone-600/50 dark:bg-stone-800/50">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-stone-100 ring-1 ring-slate-200/90 dark:from-slate-800 dark:to-stone-900 dark:ring-slate-600/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.sweet_spot') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-stone-400">
                        {{ app()->getLocale() === 'tr'
                            ? 'Yaşa göre uyanıklık pencereleri ve ideal uyutma zamanı tahmini. Aşırı yorgun olmasını önleyin.'
                            : 'Age-based wake windows and sweet spot predictions. Prevent overtiredness.' }}
                    </p>
                </div>

                <!-- White Noise -->
                <div class="group rounded-2xl border border-white/50 bg-white/50 p-6 shadow-lg shadow-stone-900/5 backdrop-blur-md transition hover:-translate-y-0.5 hover:shadow-xl dark:border-stone-600/50 dark:bg-stone-800/50">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-stone-100 ring-1 ring-slate-200/90 dark:from-slate-800 dark:to-stone-900 dark:ring-slate-600/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.white_noise') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-stone-400">
                        {{ app()->getLocale() === 'tr'
                            ? 'Yağmur, fan, okyanus, kalp atışı... Arka planda çalan rahatlatıcı sesler.'
                            : 'Rain, fan, ocean, heartbeat... Soothing sounds that play in the background.' }}
                    </p>
                </div>

                <!-- Multi-baby -->
                <div class="group rounded-2xl border border-white/50 bg-white/50 p-6 shadow-lg shadow-stone-900/5 backdrop-blur-md transition hover:-translate-y-0.5 hover:shadow-xl dark:border-stone-600/50 dark:bg-stone-800/50">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-stone-100 ring-1 ring-slate-200/90 dark:from-slate-800 dark:to-stone-900 dark:ring-slate-600/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.babies') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-stone-400">
                        {{ app()->getLocale() === 'tr'
                            ? 'Birden fazla bebek profili. İkiz veya kardeşleri ayrı ayrı takip edin.'
                            : 'Multiple baby profiles. Track twins or siblings separately.' }}
                    </p>
                </div>

                <!-- Multi-language -->
                <div class="group rounded-2xl border border-white/50 bg-white/50 p-6 shadow-lg shadow-stone-900/5 backdrop-blur-md transition hover:-translate-y-0.5 hover:shadow-xl dark:border-stone-600/50 dark:bg-stone-800/50">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-stone-100 ring-1 ring-slate-200/90 dark:from-slate-800 dark:to-stone-900 dark:ring-slate-600/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 21l5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 016-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 01-3.827-5.802" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-2">{{ __('messages.language') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-stone-400">
                        {{ app()->getLocale() === 'tr'
                            ? 'Türkçe ve İngilizce dil desteği. AI koç sorunuzu hangi dilde yazarsanız o dilde yanıtlar.'
                            : 'Turkish and English language support. AI coach responds in the language you ask.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="border-y border-white/10 bg-gradient-to-br from-slate-900 via-violet-950/80 to-slate-900 py-20 dark:from-stone-950 dark:via-violet-950/60 dark:to-stone-950">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="mb-4 text-3xl font-bold text-white">
                {{ app()->getLocale() === 'tr' ? 'Hemen Ücretsiz Başlayın' : 'Start Free Today' }}
            </h2>
            <p class="mb-8 text-lg text-violet-100/90">
                {{ app()->getLocale() === 'tr'
                    ? 'Kredi kartı gerekmez. Uyku takibi ve günde 3 AI mesajı ücretsiz.'
                    : 'No credit card required. Sleep tracking and 3 AI messages per day free.' }}
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center rounded-2xl bg-white px-8 py-4 text-base font-semibold text-slate-900 shadow-lg shadow-black/20 transition hover:bg-violet-50">
                {{ app()->getLocale() === 'tr' ? 'Ücretsiz Hesap Oluştur' : 'Create Free Account' }}
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/30 bg-white/40 py-12 backdrop-blur-md dark:border-stone-700/50 dark:bg-stone-900/40">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-slate-700 to-slate-900 text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-slate-900 dark:text-stone-50">BabyGrowthWithAi</span>
                </div>
                <p class="text-sm text-slate-600 dark:text-stone-400">&copy; {{ date('Y') }} BabyGrowthWithAi. All rights reserved.</p>
            </div>
        </div>
    </footer>

    </div>

</body>
</html>
