<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> <?php echo e(__('messages.dashboard')); ?> <?php $__env->endSlot(); ?>

    <?php
        $baby = null;
        $babyId = session('selected_baby_id');
        if ($babyId) {
            $baby = auth()->user()->babies()->find($babyId);
        }
        if (!$baby) {
            $baby = auth()->user()->babies()->first();
        }

        $devService = app(\App\Services\BabyDevelopmentService::class);
        $devInfo = $baby ? $devService->getInfo($baby) : null;
        $dailyPlan = $baby ? $devService->getDailyPlan($baby) : null;

        $anomalyService = app(\App\Services\AnomalyDetectionService::class);
        $alerts = $baby ? $anomalyService->detectAnomalies($baby) : [];

        $weeklyService = app(\App\Services\WeeklyReportService::class);
        $weeklyReport = $baby ? $weeklyService->generate($baby) : null;

        // Cross data analysis
        $crossService = app(\App\Services\CrossDataAnalysisService::class);
        $crossAnalysis = $baby ? $crossService->fullAnalysis($baby, 14) : [];
        $wellnessScore = $crossAnalysis['overall_wellness'] ?? [];

        // Today's feeding summary
        $todayFeedings = $baby ? $baby->feedingRecords()->where('started_at', '>=', now()->startOfDay())->get() : collect();
        $todayFeedCount = $todayFeedings->count();
        $todayBreast = $todayFeedings->whereIn('type', ['breast_left', 'breast_right'])->count();
        $todayBottle = $todayFeedings->where('type', 'bottle')->count();
        $todaySolid = $todayFeedings->where('type', 'solid')->count();
        $lastFeed = $baby ? $baby->feedingRecords()->latest('started_at')->first() : null;

        // Today's diaper summary
        $todayDiapers = $baby ? $baby->diaperRecords()->where('changed_at', '>=', now()->startOfDay())->get() : collect();
        $todayDiaperCount = $todayDiapers->count();
        $todayWet = $todayDiapers->whereIn('type', ['wet', 'both'])->count();
        $todayDirty = $todayDiapers->whereIn('type', ['dirty', 'both'])->count();

        // Latest growth
        $latestGrowth = $baby ? $baby->growthRecords()->latest('measured_at')->first() : null;

        // Teething status
        $teethEmerged = $baby ? \App\Models\TeethingRecord::where('baby_id', $baby->id)->count() : 0;
        $teethExpected = 0;
        if ($baby) {
            $teethSchedule = collect(config('teething_schedule', []));
            $emergedPositions = \App\Models\TeethingRecord::where('baby_id', $baby->id)->pluck('position')->toArray();
            $teethExpected = $teethSchedule->filter(fn($t) => $baby->age_in_months >= $t['range_start'] && $baby->age_in_months <= $t['range_end'] && !in_array($t['position'], $emergedPositions))->count();
        }
    ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$baby): ?>
        <!-- No Baby State -->
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="flex items-center justify-center w-24 h-24 mb-6 rounded-3xl bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900 dark:to-purple-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.no_babies')); ?></h2>
            <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md">Bebeğinizi ekleyin ve yaşına özel gelişim takibi, uyku programı ve beslenme önerilerini hemen görmeye başlayın.</p>
            <a href="<?php echo e(route('babies.index')); ?>" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors shadow-lg shadow-indigo-500/25">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <?php echo e(__('messages.add_baby')); ?>

            </a>
        </div>
    <?php else: ?>
        <!-- Baby Age Hero Card -->
        <div class="mb-6 p-6 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl text-white shadow-xl shadow-indigo-500/20 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/4"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/4"></div>

            <div class="relative z-10">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center justify-center w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm text-3xl font-bold">
                            <?php echo e(substr($baby->name, 0, 1)); ?>

                        </div>
                        <div>
                            <h1 class="text-xl sm:text-2xl font-bold truncate max-w-[200px] sm:max-w-none"><?php echo e($baby->name); ?></h1>
                            <p class="text-white/80 text-sm"><?php echo e($baby->birth_date->format('d.m.Y')); ?> doğumlu</p>
                        </div>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="text-2xl sm:text-3xl font-bold"><?php echo e($devInfo['age_short']); ?></p>
                        <p class="text-white/80 text-sm"><?php echo e($devInfo['total_days']); ?> gün | <?php echo e($devInfo['total_weeks']); ?> hafta</p>
                    </div>
                </div>

                <!-- Month Progress -->
                <div class="mt-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-white/80"><?php echo e($devInfo['total_months']); ?>. ay ilerlemesi (%<?php echo e($devInfo['month_progress']); ?>)</span>
                        <span class="text-sm text-white/80"><?php echo e($devInfo['total_months'] + 1); ?>. aya <?php echo e($devInfo['days_until_next_month']); ?> gun</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2.5">
                        <div class="h-full rounded-full bg-white transition-all duration-500" style="width: <?php echo e($devInfo['month_progress']); ?>%"></div>
                    </div>
                </div>

                <!-- Quick Info Tags -->
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-sm text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                        Uyku: <?php echo e($devInfo['sleep']['total_hours'] ?? '-'); ?> saat/gün
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-sm text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Uyanıklık: <?php echo e(($devInfo['sleep']['wake_window_min'] ?? 0)); ?>-<?php echo e(($devInfo['sleep']['wake_window_max'] ?? 0)); ?> dk
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-sm text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                        <?php echo e($devInfo['sleep']['nap_count'] ?? '-'); ?> gündüz uykusu
                    </span>
                </div>
            </div>
        </div>

        <!-- Today's Stats -->
        <?php
            $totalMin = $baby->sleepRecords()->today()->completed()->sum('duration_minutes');
            $hrs = intdiv($totalMin, 60);
            $mins = $totalMin % 60;
            $todayNaps = $baby->sleepRecords()->today()->naps()->count();
            $lastSleep = $baby->last_sleep;

            $wakeWindow = \App\Models\WakeWindow::forAge($baby->age_in_weeks);
            $windows = $wakeWindow?->windows_minutes ?? [];
            $avgWindow = count($windows) > 0 ? round(array_sum($windows) / count($windows)) : 0;

            $sweetSpot = null;
            if ($lastSleep && $wakeWindow && count($windows) > 0) {
                $sweetSpot = $lastSleep->ended_at->addMinutes($windows[0]);
            }
        ?>

        <!-- Wellness Score Bar -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($wellnessScore) && ($wellnessScore['overall'] ?? 0) > 0): ?>
        <div class="mb-6 p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white">Genel Saglik Skoru</span>
                </div>
                <?php
                    $wColor = $wellnessScore['overall'] >= 75 ? '#22c55e' : ($wellnessScore['overall'] >= 50 ? '#f59e0b' : '#ef4444');
                ?>
                <span class="text-lg font-bold" style="color: <?php echo e($wColor); ?>;">%<?php echo e($wellnessScore['overall']); ?></span>
            </div>
            <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-2.5 mb-3">
                <div class="h-full rounded-full transition-all duration-700" style="width: <?php echo e($wellnessScore['overall']); ?>%; background-color: <?php echo e($wColor); ?>;"></div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
                <?php
                    $wMetrics = [
                        ['key' => 'sleep', 'label' => 'Uyku', 'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z'],
                        ['key' => 'feeding', 'label' => 'Beslenme', 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
                        ['key' => 'hydration', 'label' => 'Hidrasyon', 'icon' => 'M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z'],
                        ['key' => 'growth', 'label' => 'Buyume', 'icon' => 'M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21'],
                        ['key' => 'health', 'label' => 'Saglik', 'icon' => 'M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0'],
                        ['key' => 'vaccination', 'label' => 'Asilar', 'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
                    ];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $wMetrics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $mVal = $wellnessScore[$m['key']] ?? 0; $mC = $mVal >= 75 ? '#22c55e' : ($mVal >= 50 ? '#f59e0b' : '#ef4444'); ?>
                <div class="text-center p-2 rounded-xl" style="background-color: <?php echo e($mVal >= 75 ? '#f0fdf4' : ($mVal >= 50 ? '#fffbeb' : '#fef2f2')); ?>;">
                    <svg class="w-4 h-4 mx-auto mb-1" style="color: <?php echo e($mC); ?>;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($m['icon']); ?>" /></svg>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400"><?php echo e($m['label']); ?></p>
                    <p class="text-xs font-bold" style="color: <?php echo e($mC); ?>;">%<?php echo e($mVal); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php
            // Yaşa göre hedef uyku süresini hesapla
            $targetTotalMin = 0;
            $targetNightMin = 0;
            $targetDayMin = 0;
            $targetNapCount = 0;
            if ($wakeWindow) {
                $targetNightMin = $wakeWindow->total_night_sleep_minutes ?? 0;
                $targetDayMin = $wakeWindow->total_day_sleep_minutes ?? 0;
                $targetTotalMin = $targetNightMin + $targetDayMin;
                $targetNapCount = $wakeWindow->nap_count ?? 0;
            }
            $sleepPercent = $targetTotalMin > 0 ? min(100, round(($totalMin / $targetTotalMin) * 100)) : 0;
            $remainingMin = max(0, $targetTotalMin - $totalMin);
            $remainingH = intdiv($remainingMin, 60);
            $remainingM = $remainingMin % 60;
            $sleepColor = $sleepPercent >= 80 ? '#22c55e' : ($sleepPercent >= 50 ? '#f59e0b' : '#6366f1');

            // Gece ve gündüz ayrımı
            $todayNightMin = $baby->sleepRecords()->today()->completed()->where('type', 'night')->sum('duration_minutes');
            $todayDayMin = $baby->sleepRecords()->today()->completed()->where('type', 'nap')->sum('duration_minutes');
        ?>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-4">
            <div class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900">
                            <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(__('messages.total_sleep')); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($targetTotalMin > 0): ?>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full" style="background-color: <?php echo e($sleepColor); ?>15; color: <?php echo e($sleepColor); ?>;">%<?php echo e($sleepPercent); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($hrs); ?>s <?php echo e($mins); ?>dk</p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($targetTotalMin > 0): ?>
                <!-- Progress Bar -->
                <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-2 mt-2.5 mb-2">
                    <div class="h-full rounded-full transition-all duration-700" style="width: <?php echo e($sleepPercent); ?>%; background-color: <?php echo e($sleepColor); ?>;"></div>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-[10px] text-gray-400">Hedef: <?php echo e(intdiv($targetTotalMin, 60)); ?>s <?php echo e($targetTotalMin % 60); ?>dk</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($remainingMin > 0): ?>
                    <p class="text-[10px] font-medium" style="color: <?php echo e($sleepColor); ?>;">Kalan: <?php echo e($remainingH); ?>s <?php echo e($remainingM); ?>dk</p>
                    <?php else: ?>
                    <p class="text-[10px] font-medium text-emerald-600">Hedef tamamlandi!</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Night vs Day breakdown -->
                <div class="flex gap-2 mt-2.5 pt-2.5 border-t border-gray-100 dark:border-gray-800">
                    <div class="flex-1 text-center p-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-950/40">
                        <p class="text-[9px] text-gray-500 dark:text-gray-400">Gece</p>
                        <p class="text-[11px] font-bold text-gray-900 dark:text-white"><?php echo e(intdiv($todayNightMin, 60)); ?>s <?php echo e($todayNightMin % 60); ?>dk</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($targetNightMin > 0): ?>
                        <p class="text-[9px] text-gray-400">/ <?php echo e(intdiv($targetNightMin, 60)); ?>s</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="flex-1 text-center p-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/40">
                        <p class="text-[9px] text-gray-500 dark:text-gray-400">Gunduz</p>
                        <p class="text-[11px] font-bold text-gray-900 dark:text-white"><?php echo e(intdiv($todayDayMin, 60)); ?>s <?php echo e($todayDayMin % 60); ?>dk</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($targetDayMin > 0): ?>
                        <p class="text-[9px] text-gray-400">/ <?php echo e(intdiv($targetDayMin, 60)); ?>s</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><?php echo e(__('messages.today')); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900">
                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(__('messages.naps_today')); ?></span>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($todayNaps); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Önerilen: <?php echo e($devInfo['sleep']['nap_count'] ?? '-'); ?></p>
            </div>

            <div class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(__('messages.wake_window')); ?></span>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e(($devInfo['sleep']['wake_window_min'] ?? 0)); ?>-<?php echo e(($devInfo['sleep']['wake_window_max'] ?? 0)); ?> dk</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Uyanıklık penceresi</p>
            </div>

            <div class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900">
                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" /></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400"><?php echo e(__('messages.sweet_spot')); ?></span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sweetSpot): ?>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($sweetSpot->format('H:i')); ?></p>
                    <p class="text-xs <?php echo e($sweetSpot->isPast() ? 'text-red-500' : 'text-emerald-500'); ?> mt-1">
                        <?php echo e($sweetSpot->isPast() ? __('messages.sweet_spot_passed') : __('messages.sweet_spot_approaching')); ?>

                    </p>
                <?php else: ?>
                    <p class="text-2xl font-bold text-gray-400 dark:text-gray-600">--:--</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><?php echo e(__('messages.no_data')); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Second row: Feeding, Diaper, Growth, Teething -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
            <!-- Feeding -->
            <a href="<?php echo e(route('feeding.index')); ?>" class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl" style="background-color: #fce7f3;">
                        <svg class="w-5 h-5" style="color: #ec4899;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Beslenme</span>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($todayFeedCount); ?></p>
                <div class="flex items-center gap-2 mt-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayBreast > 0): ?><span class="text-[10px] px-1.5 py-0.5 rounded-full" style="background-color: #fce7f3; color: #be185d;">Anne <?php echo e($todayBreast); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayBottle > 0): ?><span class="text-[10px] px-1.5 py-0.5 rounded-full" style="background-color: #ede9fe; color: #6d28d9;">Bibe <?php echo e($todayBottle); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todaySolid > 0): ?><span class="text-[10px] px-1.5 py-0.5 rounded-full" style="background-color: #dcfce7; color: #15803d;">Ek <?php echo e($todaySolid); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastFeed): ?>
                <p class="text-[10px] text-gray-400 mt-1">Son: <?php echo e($lastFeed->started_at->diffForHumans()); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <!-- Diaper -->
            <a href="<?php echo e(route('diaper.index')); ?>" class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl" style="background-color: #dbeafe;">
                        <svg class="w-5 h-5" style="color: #3b82f6;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Bez</span>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($todayDiaperCount); ?></p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full" style="background-color: #dbeafe; color: #1d4ed8;">Islak <?php echo e($todayWet); ?></span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full" style="background-color: #fef3c7; color: #92400e;">Kirli <?php echo e($todayDirty); ?></span>
                </div>
                <?php $hydrationOk = $todayWet >= (now()->hour >= 12 ? 3 : 1); ?>
                <p class="text-[10px] mt-1" style="color: <?php echo e($hydrationOk ? '#16a34a' : '#dc2626'); ?>;">
                    <?php echo e($hydrationOk ? 'Hidrasyon normal' : 'Islak bez az - sivi artirin!'); ?>

                </p>
            </a>

            <!-- Growth -->
            <a href="<?php echo e(route('growth.index')); ?>" class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl" style="background-color: #d1fae5;">
                        <svg class="w-5 h-5" style="color: #10b981;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5L7.5 3m0 0L12 7.5M7.5 3v13.5m13.5-4.5L16.5 7.5m0 0L12 12m4.5-4.5V21" /></svg>
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Buyume</span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestGrowth): ?>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($latestGrowth->weight_kg ?? '-'); ?> kg</p>
                <div class="flex items-center gap-2 mt-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestGrowth->height_cm): ?><span class="text-[10px] px-1.5 py-0.5 rounded-full" style="background-color: #d1fae5; color: #065f46;"><?php echo e($latestGrowth->height_cm); ?> cm</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestGrowth->head_circumference_cm): ?><span class="text-[10px] px-1.5 py-0.5 rounded-full" style="background-color: #ede9fe; color: #5b21b6;">Bas <?php echo e($latestGrowth->head_circumference_cm); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <p class="text-[10px] text-gray-400 mt-1"><?php echo e($latestGrowth->measured_at->diffForHumans()); ?></p>
                <?php else: ?>
                <p class="text-2xl font-bold text-gray-400 dark:text-gray-600">--</p>
                <p class="text-xs text-gray-400 mt-1">Olcum ekleyin</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>

            <!-- Teething -->
            <a href="<?php echo e(route('teething.index')); ?>" class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl" style="background-color: #fef3c7;">
                        <span class="text-lg">🦷</span>
                    </div>
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Disler</span>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($teethEmerged); ?>/20</p>
                <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-1.5 mt-2">
                    <div class="h-full rounded-full" style="width: <?php echo e(($teethEmerged / 20) * 100); ?>%; background-color: #22c55e;"></div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teethExpected > 0): ?>
                <p class="text-[10px] mt-1" style="color: #f59e0b;"><?php echo e($teethExpected); ?> dis bekleniyor</p>
                <?php else: ?>
                <p class="text-[10px] text-gray-400 mt-1">Dis takvimi</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>
        </div>

        <!-- Smart Notifications (Action-oriented) -->
        <?php
            $smartNotifService = app(\App\Services\SmartNotificationService::class);
            $smartNotifs = $baby ? $smartNotifService->generateSmartNotifications($baby) : [];
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($smartNotifs)): ?>
        <div class="mb-6">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Akilli Bildirimler</h3>
                <span class="text-[10px] px-2 py-0.5 rounded-full font-medium" style="background-color: #eef2ff; color: #4f46e5;"><?php echo e(count($smartNotifs)); ?></span>
            </div>
            <div class="space-y-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($smartNotifs, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($notif['action']); ?>" class="flex items-start gap-3 p-3 rounded-xl border hover:shadow-md transition-all" style="background-color: <?php echo e($notif['bg']); ?>; border-color: <?php echo e($notif['color']); ?>20;">
                    <span class="text-lg shrink-0 mt-0.5"><?php echo e($notif['icon']); ?></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold" style="color: <?php echo e($notif['color']); ?>;"><?php echo e($notif['title']); ?></p>
                        <p class="text-[11px] mt-0.5" style="color: <?php echo e($notif['color']); ?>; opacity: 0.8;"><?php echo e($notif['message']); ?></p>
                    </div>
                    <span class="shrink-0 text-[10px] font-medium px-2 py-1 rounded-lg" style="background-color: <?php echo e($notif['color']); ?>; color: white;"><?php echo e($notif['action_label']); ?></span>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Smart Alerts -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($alerts)): ?>
        <div class="mb-6 space-y-3">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($alerts, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $alertBg = match($alert['severity']) {
                    3 => 'bg-red-50 dark:bg-red-950/30 border-red-200 dark:border-red-800',
                    2 => 'bg-amber-50 dark:bg-amber-950/30 border-amber-200 dark:border-amber-800',
                    default => 'bg-blue-50 dark:bg-blue-950/30 border-blue-200 dark:border-blue-800',
                };
                $alertText = match($alert['severity']) {
                    3 => 'text-red-800 dark:text-red-300',
                    2 => 'text-amber-800 dark:text-amber-300',
                    default => 'text-blue-800 dark:text-blue-300',
                };
                $alertIcon = match($alert['severity']) {
                    3 => 'text-red-500',
                    2 => 'text-amber-500',
                    default => 'text-blue-500',
                };
            ?>
            <div class="flex items-start gap-3 p-4 rounded-xl border <?php echo e($alertBg); ?>">
                <div class="shrink-0 mt-0.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($alert['severity'] >= 2): ?>
                    <svg class="w-5 h-5 <?php echo e($alertIcon); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                    <?php else: ?>
                    <svg class="w-5 h-5 <?php echo e($alertIcon); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold <?php echo e($alertText); ?>"><?php echo e($alert['title']); ?></p>
                    <p class="text-xs <?php echo e($alertText); ?> opacity-80 mt-0.5"><?php echo e($alert['message']); ?></p>
                    <p class="text-xs <?php echo e($alertText); ?> opacity-60 mt-1"><?php echo e($alert['suggestion']); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Weekly Report Summary -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($weeklyReport && $weeklyReport['score']['overall'] > 0): ?>
        <div class="mb-6 p-5 bg-gradient-to-r from-violet-50 to-purple-50 dark:from-violet-950/20 dark:to-purple-950/20 rounded-2xl border border-violet-200 dark:border-violet-800">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                    <h3 class="text-sm font-semibold text-violet-800 dark:text-violet-300">Bu Haftanin Ozeti</h3>
                </div>
                <a href="<?php echo e(route('analytics.index')); ?>" class="text-xs font-medium text-violet-600 dark:text-violet-400 hover:underline">Detay &rarr;</a>
            </div>
            <p class="text-xs text-violet-700 dark:text-violet-400 mb-3 leading-relaxed"><?php echo e($weeklyReport['ai_summary']); ?></p>
            <div class="flex flex-wrap gap-2">
                <?php
                    $scorePairs = [
                        ['key' => 'sleep', 'label' => 'Uyku'],
                        ['key' => 'feeding', 'label' => 'Beslenme'],
                        ['key' => 'diaper', 'label' => 'Bez'],
                        ['key' => 'overall', 'label' => 'Genel'],
                    ];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $scorePairs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $sv = $weeklyReport['score'][$sp['key']] ?? 0; $sc = $sv >= 70 ? '#16a34a' : ($sv >= 40 ? '#d97706' : '#dc2626'); ?>
                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-gray-900 rounded-lg">
                    <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($sp['label']); ?></span>
                    <span class="text-xs font-bold" style="color: <?php echo e($sc); ?>;">%<?php echo e($sv); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($weeklyReport['teething']) && $weeklyReport['teething']['new_this_week'] > 0): ?>
            <div class="mt-3 flex items-center gap-2 px-3 py-2 rounded-lg" style="background-color: #fffbeb; border: 1px solid #fde68a;">
                <span>🦷</span>
                <span class="text-[11px] font-medium" style="color: #92400e;">Bu hafta <?php echo e($weeklyReport['teething']['new_this_week']); ?> yeni dis cikti: <?php echo e(implode(', ', $weeklyReport['teething']['new_names'])); ?></span>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Cross-Data Insights -->
        <?php
            $crossInsights = [];
            // Teething-Sleep
            $ts = $crossAnalysis['teething_sleep'] ?? [];
            if (!empty($ts['active_teething']) || !empty($ts['message'])) {
                $crossInsights[] = ['icon' => '🦷', 'bg' => '#fffbeb', 'border' => '#fde68a', 'color' => '#92400e',
                    'title' => 'Dis-Uyku Iliskisi', 'message' => $ts['message'] ?? 'Analiz icin veri bekleniyor.',
                    'detail' => !empty($ts['sleep_impact']) ? "Uyku etkisi: %{$ts['sleep_impact']}" : null];
            }
            // Hydration
            $hy = $crossAnalysis['feeding_diaper'] ?? [];
            if (!empty($hy['message'])) {
                $hyBg = ($hy['hydration_status'] ?? '') === 'good' ? '#f0fdf4' : (($hy['hydration_status'] ?? '') === 'warning' ? '#fef2f2' : '#fffbeb');
                $hyBorder = ($hy['hydration_status'] ?? '') === 'good' ? '#bbf7d0' : (($hy['hydration_status'] ?? '') === 'warning' ? '#fecaca' : '#fde68a');
                $hyColor = ($hy['hydration_status'] ?? '') === 'good' ? '#166534' : (($hy['hydration_status'] ?? '') === 'warning' ? '#991b1b' : '#92400e');
                $crossInsights[] = ['icon' => '💧', 'bg' => $hyBg, 'border' => $hyBorder, 'color' => $hyColor,
                    'title' => 'Hidrasyon Durumu', 'message' => $hy['message'],
                    'detail' => "Gunde ort. {$hy['avg_wet_diapers']} islak bez, {$hy['avg_feedings']} beslenme"];
            }
            // Sleep Quality
            $sq = $crossAnalysis['sleep_quality'] ?? [];
            if ($sq['has_data'] ?? false) {
                $sqBg = ($sq['avg_quality'] ?? 0) >= 4 ? '#f0fdf4' : (($sq['avg_quality'] ?? 0) >= 3 ? '#fffbeb' : '#fef2f2');
                $sqBorder = ($sq['avg_quality'] ?? 0) >= 4 ? '#bbf7d0' : (($sq['avg_quality'] ?? 0) >= 3 ? '#fde68a' : '#fecaca');
                $sqColor = ($sq['avg_quality'] ?? 0) >= 4 ? '#166534' : (($sq['avg_quality'] ?? 0) >= 3 ? '#92400e' : '#991b1b');
                $crossInsights[] = ['icon' => '😴', 'bg' => $sqBg, 'border' => $sqBorder, 'color' => $sqColor,
                    'title' => 'Uyku Kalitesi', 'message' => $sq['message'],
                    'detail' => "Gece: {$sq['night_quality']}/5, Gunduz: {$sq['nap_quality']}/5 | Trend: {$sq['trend_label']}"];
            }
            // Food allergy
            $fa = $crossAnalysis['food_health'] ?? [];
            if (!empty($fa['suspicious_foods'])) {
                $crossInsights[] = ['icon' => '⚠️', 'bg' => '#fef2f2', 'border' => '#fecaca', 'color' => '#991b1b',
                    'title' => 'Gida Reaksiyonu Suphe', 'message' => implode('; ', $fa['alerts'] ?? []),
                    'detail' => 'Toplam ' . ($fa['total_foods_tried'] ?? 0) . ' farkli gida denendi'];
            }
            // Daily patterns
            $dp = $crossAnalysis['daily_pattern'] ?? [];
            if ($dp['best_nap_time'] ?? null) {
                $crossInsights[] = ['icon' => '📊', 'bg' => '#ede9fe', 'border' => '#c4b5fd', 'color' => '#5b21b6',
                    'title' => 'Gunluk Ritim', 'message' => $dp['message'],
                    'detail' => ($dp['peak_feeding_hour'] ? "En cok beslenme: {$dp['peak_feeding_hour']}" : null)];
            }
            // Diaper color
            $dc = $crossAnalysis['diaper_color'] ?? [];
            if (!empty($dc['alerts'])) {
                foreach ($dc['alerts'] as $dcAlert) {
                    $crossInsights[] = ['icon' => '🚨', 'bg' => '#fef2f2', 'border' => '#fecaca', 'color' => '#991b1b',
                        'title' => 'Bez Rengi Uyarisi', 'message' => $dcAlert['message'], 'detail' => null];
                }
            }
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($crossInsights)): ?>
        <div class="mb-6">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-4 h-4 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" /></svg>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Capraz Veri Analizi</h3>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($crossInsights, 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-4 rounded-xl border" style="background-color: <?php echo e($insight['bg']); ?>; border-color: <?php echo e($insight['border']); ?>;">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-base"><?php echo e($insight['icon']); ?></span>
                        <span class="text-xs font-semibold" style="color: <?php echo e($insight['color']); ?>;"><?php echo e($insight['title']); ?></span>
                    </div>
                    <p class="text-[11px] leading-relaxed" style="color: <?php echo e($insight['color']); ?>;"><?php echo e($insight['message']); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insight['detail'] ?? null): ?>
                    <p class="text-[10px] mt-1 opacity-70" style="color: <?php echo e($insight['color']); ?>;"><?php echo e($insight['detail']); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Quick Actions Bar -->
        <?php
            $dashIsSleeping = $baby->is_currently_sleeping;
            $dashCurrentSleep = $dashIsSleeping ? $baby->current_sleep : null;
        ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
            <a href="<?php echo e(route('sleep.index')); ?>" class="relative flex items-center gap-3 p-3 rounded-2xl text-white shadow-md hover:shadow-lg transition-all <?php echo e($dashIsSleeping ? 'bg-gradient-to-r from-emerald-500 to-emerald-600' : 'bg-gradient-to-r from-indigo-500 to-indigo-600'); ?>">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-white/20 shrink-0">
                    <svg class="w-4 h-4 <?php echo e($dashIsSleeping ? 'animate-pulse' : ''); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                </div>
                <div class="min-w-0">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dashIsSleeping): ?>
                    <p class="text-xs font-bold truncate">Uyuyor</p>
                    <p class="text-[10px] opacity-80"><?php echo e($dashCurrentSleep->started_at->format('H:i')); ?>'den beri</p>
                    <?php else: ?>
                    <p class="text-xs font-bold truncate">Uyku</p>
                    <p class="text-[10px] opacity-80">Kayit ekle</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dashIsSleeping): ?>
                <span class="absolute top-2 right-2 flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>
            <a href="<?php echo e(route('feeding.index')); ?>" class="flex items-center gap-3 p-3 rounded-2xl text-white shadow-md hover:shadow-lg transition-all bg-gradient-to-r from-pink-500 to-pink-600">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-white/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">Beslenme</p>
                    <p class="text-[10px] opacity-80">Kayit ekle</p>
                </div>
            </a>
            <a href="<?php echo e(route('diaper.index')); ?>" class="flex items-center gap-3 p-3 rounded-2xl text-white shadow-md hover:shadow-lg transition-all bg-gradient-to-r from-blue-500 to-blue-600">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-white/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">Bez</p>
                    <p class="text-[10px] opacity-80">Kayit ekle</p>
                </div>
            </a>
            <a href="<?php echo e(route('growth.index')); ?>" class="flex items-center gap-3 p-3 rounded-2xl text-white shadow-md hover:shadow-lg transition-all bg-gradient-to-r from-emerald-500 to-emerald-600">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-white/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">Buyume</p>
                    <p class="text-[10px] opacity-80">Boy/Kilo</p>
                </div>
            </a>
            <a href="<?php echo e(route('health.index')); ?>" class="flex items-center gap-3 p-3 rounded-2xl text-white shadow-md hover:shadow-lg transition-all bg-gradient-to-r from-green-500 to-green-600">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-white/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">Saglik</p>
                    <p class="text-[10px] opacity-80">Asi & doktor</p>
                </div>
            </a>
            <a href="<?php echo e(route('ai-coach.index')); ?>" class="flex items-center gap-3 p-3 rounded-2xl text-white shadow-md hover:shadow-lg transition-all bg-gradient-to-r from-purple-500 to-purple-600">
                <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-white/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">AI Koc</p>
                    <p class="text-[10px] opacity-80">Soru sor</p>
                </div>
            </a>
        </div>

        <!-- Main Content Grid -->
        <div class="grid gap-6 lg:grid-cols-3 mb-6">
            <!-- Left Column: Daily Plan + Development -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Today's Schedule -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900">
                                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Bugünün Programı</h3>
                        </div>
                        <a href="<?php echo e(route('daily-plan')); ?>" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700">Detaylı Plan &rarr;</a>
                    </div>
                    <div class="p-5">
                        <div class="relative">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dailyPlan['schedule']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex gap-4 <?php echo e(!$loop->last ? 'pb-5' : ''); ?>">
                                <!-- Timeline dot -->
                                <div class="flex flex-col items-center">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full shrink-0
                                        <?php if($item['type'] === 'bedtime'): ?> bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400
                                        <?php elseif($item['type'] === 'nap'): ?> bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400
                                        <?php else: ?> bg-amber-100 dark:bg-amber-900 text-amber-600 dark:text-amber-400
                                        <?php endif; ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['type'] === 'bedtime' || $item['type'] === 'nap'): ?>
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                                        <?php else: ?>
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->last): ?>
                                        <div class="w-0.5 flex-1 bg-gray-200 dark:bg-gray-700 mt-1"></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <!-- Content -->
                                <div class="flex-1 min-w-0 pb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-gray-900 dark:text-white"><?php echo e($item['time']); ?></span>
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e($item['event']); ?></span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5"><?php echo e($item['description']); ?></p>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Development Milestones -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900">
                                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Gelişim Durumu</h3>
                        </div>
                        <a href="<?php echo e(route('development.index')); ?>" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700">Gelişim Takvimi &rarr;</a>
                    </div>
                    <div class="p-5">
                        <!-- Development Categories -->
                        <div class="grid gap-4 sm:grid-cols-2">
                            <?php
                                $devCategories = [
                                    ['key' => 'motor', 'label' => 'Motor Gelişim', 'color' => 'blue', 'icon' => 'M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.841m2.699-5.959V3.75a.75.75 0 01.75-.75h7.5a.75.75 0 01.75.75v2.482a.75.75 0 01-.218.53l-1.843 1.844'],
                                    ['key' => 'cognitive', 'label' => 'Bilişsel Gelişim', 'color' => 'purple', 'icon' => 'M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18'],
                                    ['key' => 'social', 'label' => 'Sosyal Gelişim', 'color' => 'pink', 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
                                    ['key' => 'language', 'label' => 'Dil Gelişimi', 'color' => 'amber', 'icon' => 'M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z'],
                                ];
                            ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $items = $devInfo['development'][$cat['key']] ?? []; ?>
                                <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/50 border border-gray-100 dark:border-gray-700/50">
                                    <div class="flex items-center gap-2 mb-3">
                                        <svg class="w-4 h-4 text-<?php echo e($cat['color']); ?>-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($cat['icon']); ?>" /></svg>
                                        <h5 class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e($cat['label']); ?></h5>
                                    </div>
                                    <ul class="space-y-1.5">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($items, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="flex items-start gap-2 text-xs text-gray-600 dark:text-gray-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-<?php echo e($cat['color']); ?>-400 shrink-0 mt-1"></span>
                                            <?php echo e($item); ?>

                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </ul>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Current Milestones -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['milestones'])): ?>
                        <div class="mt-4 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/50">
                            <h5 class="text-sm font-semibold text-emerald-800 dark:text-emerald-300 mb-3">Bu Donemdeki Hedefler</h5>
                            <div class="grid grid-cols-2 gap-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['milestones']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="flex items-center gap-2 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                                    <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500">
                                    <?php echo e($ms['text']); ?>

                                </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Feeding Info -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900">
                            <svg class="w-4 h-4 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.126-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.125 1.124H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M16.5 8.25V6.75a4.5 4.5 0 10-9 0v1.5" /></svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Beslenme Bilgisi</h3>
                    </div>
                    <div class="p-5">
                        <?php $feeding = $devInfo['feeding']; ?>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-orange-100 dark:bg-orange-900 text-orange-700 dark:text-orange-300"><?php echo e($feeding['type'] ?? ''); ?></span>
                                </div>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500 dark:text-gray-400">Sıklık</span>
                                        <span class="text-gray-900 dark:text-white font-medium"><?php echo e($feeding['frequency'] ?? '-'); ?></span>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($feeding['amount'])): ?>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500 dark:text-gray-400">Miktar</span>
                                        <span class="text-gray-900 dark:text-white font-medium"><?php echo e($feeding['amount']); ?></span>
                                    </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                            <div class="p-3 rounded-lg bg-orange-50 dark:bg-orange-950/30 border border-orange-100 dark:border-orange-900/50">
                                <p class="text-xs text-orange-800 dark:text-orange-300"><?php echo e($feeding['notes'] ?? ''); ?></p>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($feeding['first_foods'])): ?>
                        <div class="mt-4 p-3 rounded-lg bg-green-50 dark:bg-green-950/30 border border-green-100 dark:border-green-900/50">
                            <p class="text-xs font-semibold text-green-800 dark:text-green-300 mb-2">Ilk Gidalar:</p>
                            <div class="flex flex-wrap gap-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $feeding['first_foods']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $food): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300"><?php echo e($food); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Activities + Tips + Warnings -->
            <div class="space-y-6">

                <!-- Recommended Activities -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['activities'])): ?>
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-900">
                            <svg class="w-4 h-4 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 01-.657.643 48.491 48.491 0 01-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 01-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 00-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 01-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 00.657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 01-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.401.604-.401.959v0c0 .333.277.599.61.58a48.1 48.1 0 005.427-.63 48.05 48.05 0 00.582-4.717.532.532 0 00-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.959.401v0a.656.656 0 00.658-.663 48.422 48.422 0 00-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 01-.61-.58v0z" /></svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Onerilen Aktiviteler</h3>
                    </div>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['activities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-2.5 p-2.5 rounded-lg bg-violet-50 dark:bg-violet-950/30 border border-violet-100 dark:border-violet-900/50">
                            <svg class="w-4 h-4 text-violet-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" /></svg>
                            <span class="text-xs text-gray-700 dark:text-gray-300"><?php echo e($activity); ?></span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Sleep Info Card -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900">
                            <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                        </div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Uyku Bilgisi</h3>
                    </div>
                    <?php $sleepInfo = $devInfo['sleep']; ?>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Toplam uyku</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><?php echo e($sleepInfo['total_hours'] ?? '-'); ?> saat</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Gece uykusu</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><?php echo e($sleepInfo['night_hours'] ?? '-'); ?> saat</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Gunduz uykusu</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><?php echo e($sleepInfo['day_hours'] ?? '-'); ?> saat</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-gray-500 dark:text-gray-400">Yatma saati</span>
                            <span class="font-semibold text-gray-900 dark:text-white"><?php echo e($sleepInfo['bedtime'] ?? '-'); ?></span>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($sleepInfo['notes'])): ?>
                    <div class="mt-3 p-3 rounded-lg bg-indigo-50 dark:bg-indigo-950/30 text-xs text-indigo-800 dark:text-indigo-300">
                        <?php echo e($sleepInfo['notes']); ?>

                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Warnings -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['warnings'])): ?>
                <div class="bg-red-50 dark:bg-red-950/30 rounded-2xl border border-red-200 dark:border-red-900 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                        <h3 class="text-sm font-semibold text-red-800 dark:text-red-300">Dikkat Edilmesi Gerekenler</h3>
                    </div>
                    <ul class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['warnings']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-start gap-2 text-xs text-red-700 dark:text-red-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0 mt-1"></span>
                            <?php echo e($warning); ?>

                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Doctor Visits -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['doctor_visits'])): ?>
                <div class="bg-blue-50 dark:bg-blue-950/30 rounded-2xl border border-blue-200 dark:border-blue-900 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                        <h3 class="text-sm font-semibold text-blue-800 dark:text-blue-300">Doktor Kontrolleri & Asilar</h3>
                    </div>
                    <ul class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['doctor_visits']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-center gap-2 text-xs text-blue-700 dark:text-blue-400">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                            <?php echo e($visit); ?>

                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Daily Tip -->
                <?php
                    $tipOfDay = $devInfo['tips'][now()->dayOfYear % count($devInfo['tips'])] ?? '';
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tipOfDay): ?>
                <div class="p-5 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-950/30 dark:to-orange-950/30 rounded-2xl border border-amber-200 dark:border-amber-800">
                    <div class="flex items-start gap-3">
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900 shrink-0">
                            <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300"><?php echo e(__('messages.daily_tip')); ?></h3>
                            <p class="text-xs text-amber-700 dark:text-amber-400 mt-1"><?php echo e($tipOfDay); ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Recent Sleep Records -->
        <?php
            $recentSleeps = $baby->sleepRecords()->latest('started_at')->limit(5)->get();
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recentSleeps->isNotEmpty()): ?>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.sleep_history')); ?></h3>
                <a href="<?php echo e(route('sleep.index')); ?>" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">
                    <?php echo e(__('messages.sleep_records')); ?> &rarr;
                </a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $recentSleeps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sleep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="flex items-center justify-center w-9 h-9 rounded-lg <?php echo e($sleep->type === 'night' ? 'bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400' : 'bg-amber-100 dark:bg-amber-900 text-amber-600 dark:text-amber-400'); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sleep->type === 'night'): ?>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                            <?php else: ?>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo e($sleep->started_at->format('d.m H:i')); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sleep->ended_at): ?> &rarr; <?php echo e($sleep->ended_at->format('H:i')); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>
                        <span class="text-sm font-semibold text-gray-600 dark:text-gray-300"><?php echo e($sleep->duration_formatted); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/dashboard.blade.php ENDPATH**/ ?>