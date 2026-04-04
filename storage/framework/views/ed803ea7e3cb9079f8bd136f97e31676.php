<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SleepBuddy - AI Baby Sleep Coach</title>
    <meta name="description" content="AI-powered baby sleep coach. Get personalized sleep advice, track sleep patterns, and manage wake windows - all in one app.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased bg-white dark:bg-gray-950" x-data="{ dark: localStorage.getItem('darkMode') === 'true' }" :class="dark ? 'dark' : ''">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-950/80 backdrop-blur-sm border-b border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-indigo-600 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">SleepBuddy</span>
                </div>
                <div class="flex items-center gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors">
                            <?php echo e(__('messages.dashboard')); ?>

                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors">
                            <?php echo e(__('messages.login')); ?>

                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors shadow-sm">
                            <?php echo e(__('messages.register')); ?>

                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-gray-950 dark:via-gray-900 dark:to-indigo-950"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 mb-6 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                    </svg>
                    AI-Powered Sleep Coaching
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 dark:text-white leading-tight">
                    <?php echo e(app()->getLocale() === 'tr' ? 'Bebeğinizin Uyku Koçu' : 'Your Baby\'s'); ?> <br>
                    <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        <?php echo e(app()->getLocale() === 'tr' ? 'Yapay Zeka ile' : 'AI Sleep Coach'); ?>

                    </span>
                </h1>
                <p class="mt-6 text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    <?php echo e(app()->getLocale() === 'tr'
                        ? 'Gece 3\'te uyanan bebeğinize ne yapmanız gerektiğini anında söyleyen, kişiselleştirilmiş uyku koçunuz. Uyku takibi, akıllı öneriler ve 7/24 AI desteği.'
                        : 'Get instant, personalized sleep advice when your baby wakes at 3 AM. Sleep tracking, smart recommendations, and 24/7 AI support.'); ?>

                </p>
                <div class="flex items-center justify-center gap-4 mt-8">
                    <a href="<?php echo e(route('register')); ?>" class="px-8 py-4 text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-2xl transition-colors shadow-xl shadow-indigo-500/25 hover:shadow-2xl hover:shadow-indigo-500/30">
                        <?php echo e(app()->getLocale() === 'tr' ? 'Ücretsiz Başla' : 'Start Free'); ?>

                    </a>
                    <a href="#features" class="px-8 py-4 text-base font-semibold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-2xl transition-colors">
                        <?php echo e(app()->getLocale() === 'tr' ? 'Daha Fazla' : 'Learn More'); ?>

                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                    <?php echo e(app()->getLocale() === 'tr' ? 'Neler Sunuyoruz?' : 'What We Offer'); ?>

                </h2>
            </div>
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <!-- AI Coach -->
                <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-2xl bg-purple-100 dark:bg-purple-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.ai_coach')); ?></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        <?php echo e(app()->getLocale() === 'tr'
                            ? '7/24 anlık uyku tavsiyeleri. Bebeğinize özel, senaryoya göre AI destekli cevaplar.'
                            : '24/7 instant sleep advice. AI-powered answers tailored to your baby and situation.'); ?>

                    </p>
                </div>

                <!-- Sleep Tracking -->
                <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-2xl bg-indigo-100 dark:bg-indigo-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.sleep_records')); ?></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        <?php echo e(app()->getLocale() === 'tr'
                            ? 'Uyku kayıtları, grafikler, günlük/haftalık özet ve trendler. Bir bakışta her şey.'
                            : 'Sleep logs, charts, daily/weekly summaries and trends. Everything at a glance.'); ?>

                    </p>
                </div>

                <!-- Wake Windows -->
                <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-2xl bg-emerald-100 dark:bg-emerald-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.sweet_spot')); ?></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        <?php echo e(app()->getLocale() === 'tr'
                            ? 'Yaşa göre uyanıklık pencereleri ve ideal uyutma zamanı tahmini. Aşırı yorgun olmasını önleyin.'
                            : 'Age-based wake windows and sweet spot predictions. Prevent overtiredness.'); ?>

                    </p>
                </div>

                <!-- White Noise -->
                <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-2xl bg-amber-100 dark:bg-amber-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.white_noise')); ?></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        <?php echo e(app()->getLocale() === 'tr'
                            ? 'Yağmur, fan, okyanus, kalp atışı... Arka planda çalan rahatlatıcı sesler.'
                            : 'Rain, fan, ocean, heartbeat... Soothing sounds that play in the background.'); ?>

                    </p>
                </div>

                <!-- Multi-baby -->
                <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-2xl bg-pink-100 dark:bg-pink-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-pink-600 dark:text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.babies')); ?></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        <?php echo e(app()->getLocale() === 'tr'
                            ? 'Birden fazla bebek profili. İkiz veya kardeşleri ayrı ayrı takip edin.'
                            : 'Multiple baby profiles. Track twins or siblings separately.'); ?>

                    </p>
                </div>

                <!-- Multi-language -->
                <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-center w-12 h-12 mb-4 rounded-2xl bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 21l5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 016-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 01-3.827-5.802" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.language')); ?></h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        <?php echo e(app()->getLocale() === 'tr'
                            ? 'Türkçe ve İngilizce dil desteği. AI koç sorunuzu hangi dilde yazarsanız o dilde yanıtlar.'
                            : 'Turkish and English language support. AI coach responds in the language you ask.'); ?>

                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-br from-indigo-600 to-purple-700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">
                <?php echo e(app()->getLocale() === 'tr' ? 'Hemen Ücretsiz Başlayın' : 'Start Free Today'); ?>

            </h2>
            <p class="text-lg text-indigo-100 mb-8">
                <?php echo e(app()->getLocale() === 'tr'
                    ? 'Kredi kartı gerekmez. Uyku takibi ve günde 3 AI mesajı ücretsiz.'
                    : 'No credit card required. Sleep tracking and 3 AI messages per day free.'); ?>

            </p>
            <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center px-8 py-4 text-base font-semibold text-indigo-600 bg-white hover:bg-indigo-50 rounded-2xl transition-colors shadow-xl">
                <?php echo e(app()->getLocale() === 'tr' ? 'Ücretsiz Hesap Oluştur' : 'Create Free Account'); ?>

            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-8 h-8 rounded-xl bg-indigo-600 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white">SleepBuddy</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">&copy; <?php echo e(date('Y')); ?> SleepBuddy. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/welcome.blade.php ENDPATH**/ ?>