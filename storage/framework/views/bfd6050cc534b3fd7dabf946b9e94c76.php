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
     <?php $__env->slot('header', null, []); ?> <?php echo e(__('messages.sleep_guide')); ?> <?php $__env->endSlot(); ?>

    <?php
        $baby = null;
        $babyId = session('selected_baby_id');
        if ($babyId) $baby = auth()->user()->babies()->find($babyId);
        if (!$baby) $baby = auth()->user()->babies()->first();

        $compliance = null;
        if ($baby) {
            $ww = \App\Models\WakeWindow::forAge($baby->age_in_weeks);

            // Son 7 günlük gerçek veriler
            $weekSleeps = $baby->sleepRecords()->where('started_at', '>=', now()->subDays(7))->completed()->get();
            $daysWithData = $weekSleeps->groupBy(fn($r) => $r->started_at->format('Y-m-d'));
            $dataCount = $daysWithData->count();

            if ($dataCount > 0 && $ww) {
                $dailyTotals = $daysWithData->map(fn($g) => $g->sum('duration_minutes'));
                $avgTotalMin = round($dailyTotals->avg());
                $targetTotal = $ww->total_day_sleep_minutes + $ww->total_night_sleep_minutes;

                $dailyNight = $daysWithData->map(fn($g) => $g->where('type', 'night')->sum('duration_minutes'));
                $avgNightMin = round($dailyNight->avg());
                $targetNight = $ww->total_night_sleep_minutes;

                $dailyDay = $daysWithData->map(fn($g) => $g->where('type', 'nap')->sum('duration_minutes'));
                $avgDayMin = round($dailyDay->avg());
                $targetDay = $ww->total_day_sleep_minutes;

                $dailyNapCount = $daysWithData->map(fn($g) => $g->where('type', 'nap')->count());
                $avgNapCount = round($dailyNapCount->avg(), 1);
                $targetNapCount = $ww->nap_count;

                // Wake window uyumu (son 3 gün)
                $recentSleeps = $baby->sleepRecords()->where('started_at', '>=', now()->subDays(3))
                    ->completed()->orderBy('started_at')->get();
                $wwWindows = $ww->windows_minutes;
                $avgWWMin = count($wwWindows) > 0 ? round(array_sum($wwWindows) / count($wwWindows)) : 0;
                $actualGaps = [];
                for ($i = 1; $i < $recentSleeps->count(); $i++) {
                    $prev = $recentSleeps[$i-1];
                    $curr = $recentSleeps[$i];
                    if ($prev->ended_at && $curr->started_at) {
                        $gap = $prev->ended_at->diffInMinutes($curr->started_at);
                        if ($gap > 10 && $gap < 600) $actualGaps[] = $gap;
                    }
                }
                $avgActualWW = count($actualGaps) > 0 ? round(array_sum($actualGaps) / count($actualGaps)) : 0;

                // Uyum yüzdeleri hesapla
                $totalComp = $targetTotal > 0 ? min(100, round(($avgTotalMin / $targetTotal) * 100)) : 0;
                $nightComp = $targetNight > 0 ? min(100, round(($avgNightMin / $targetNight) * 100)) : 0;
                $dayComp = $targetDay > 0 ? min(100, round(($avgDayMin / $targetDay) * 100)) : 0;
                $napComp = $targetNapCount > 0 ? min(100, round(($avgNapCount / $targetNapCount) * 100)) : 0;
                $wwComp = ($avgWWMin > 0 && $avgActualWW > 0) ? max(0, min(100, 100 - abs(round(($avgActualWW - $avgWWMin) / $avgWWMin * 100)))) : null;

                // Kalite
                $qualityRecords = $weekSleeps->where('quality', '>', 0);
                $avgQuality = $qualityRecords->isNotEmpty() ? round($qualityRecords->avg('quality'), 1) : null;

                // Genel uyum
                $scores = [$totalComp, $nightComp, $dayComp, $napComp];
                if ($wwComp !== null) $scores[] = $wwComp;
                $overallComp = round(array_sum($scores) / count($scores));

                $compliance = [
                    'data_days' => $dataCount,
                    'avg_total' => $avgTotalMin,
                    'target_total' => $targetTotal,
                    'total_comp' => $totalComp,
                    'avg_night' => $avgNightMin,
                    'target_night' => $targetNight,
                    'night_comp' => $nightComp,
                    'avg_day' => $avgDayMin,
                    'target_day' => $targetDay,
                    'day_comp' => $dayComp,
                    'avg_nap_count' => $avgNapCount,
                    'target_nap_count' => $targetNapCount,
                    'nap_comp' => $napComp,
                    'avg_ww' => $avgActualWW,
                    'target_ww' => $avgWWMin,
                    'ww_comp' => $wwComp,
                    'avg_quality' => $avgQuality,
                    'overall' => $overallComp,
                ];
            }
        }
    ?>

    <div class="max-w-5xl mx-auto space-y-8">

        <!-- Hero -->
        <div class="relative overflow-hidden p-6 sm:p-8 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl text-white">
            <div class="relative">
                <h1 class="text-2xl sm:text-3xl font-bold mb-2"><?php echo e(__('messages.sleep_guide_title')); ?></h1>
                <p class="text-indigo-100 text-sm sm:text-base max-w-xl"><?php echo e(__('messages.sleep_guide_subtitle')); ?></p>
            </div>
        </div>

        <!-- Personal Compliance Report -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($compliance): ?>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                        <?php echo e($baby->name); ?> - Uyku Rehberine Uyum
                    </h2>
                    <span class="text-xs text-gray-400">Son <?php echo e($compliance['data_days']); ?> gunluk veri</span>
                </div>
            </div>
            <div class="p-6">
                <!-- Overall Score -->
                <div class="flex items-center justify-center mb-6">
                    <div class="relative w-32 h-32">
                        <?php
                            $ov = $compliance['overall'];
                            $ovColor = $ov >= 80 ? '#22c55e' : ($ov >= 60 ? '#f59e0b' : ($ov >= 40 ? '#f97316' : '#ef4444'));
                            $ovLabel = $ov >= 80 ? 'Mukemmel' : ($ov >= 60 ? 'Iyi' : ($ov >= 40 ? 'Gelistirilebilir' : 'Dikkat'));
                            $circumference = 2 * 3.14159 * 54;
                            $dashOffset = $circumference * (1 - $ov / 100);
                        ?>
                        <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="54" stroke="#e5e7eb" stroke-width="8" fill="none" />
                            <circle cx="60" cy="60" r="54" stroke="<?php echo e($ovColor); ?>" stroke-width="8" fill="none"
                                stroke-dasharray="<?php echo e($circumference); ?>" stroke-dashoffset="<?php echo e($dashOffset); ?>"
                                stroke-linecap="round" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold" style="color: <?php echo e($ovColor); ?>;">%<?php echo e($ov); ?></span>
                            <span class="text-[10px] text-gray-500"><?php echo e($ovLabel); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Metric Cards -->
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Toplam Uyku -->
                    <?php $tc = $compliance['total_comp']; $tcC = $tc >= 80 ? '#22c55e' : ($tc >= 60 ? '#f59e0b' : '#ef4444'); ?>
                    <div class="p-4 rounded-xl border" style="border-color: <?php echo e($tcC); ?>30; background-color: <?php echo e($tcC); ?>08;">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Toplam Uyku</span>
                            <span class="text-sm font-bold" style="color: <?php echo e($tcC); ?>;">%<?php echo e($tc); ?></span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-2 mb-2">
                            <div class="h-full rounded-full transition-all" style="width: <?php echo e($tc); ?>%; background-color: <?php echo e($tcC); ?>;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500">
                            <span>Gercek: <?php echo e(intdiv($compliance['avg_total'], 60)); ?>s <?php echo e($compliance['avg_total'] % 60); ?>dk/gun</span>
                            <span>Hedef: <?php echo e(intdiv($compliance['target_total'], 60)); ?>s <?php echo e($compliance['target_total'] % 60); ?>dk</span>
                        </div>
                    </div>

                    <!-- Gece Uykusu -->
                    <?php $nc = $compliance['night_comp']; $ncC = $nc >= 80 ? '#22c55e' : ($nc >= 60 ? '#f59e0b' : '#ef4444'); ?>
                    <div class="p-4 rounded-xl border" style="border-color: <?php echo e($ncC); ?>30; background-color: <?php echo e($ncC); ?>08;">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Gece Uykusu</span>
                            <span class="text-sm font-bold" style="color: <?php echo e($ncC); ?>;">%<?php echo e($nc); ?></span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-2 mb-2">
                            <div class="h-full rounded-full transition-all" style="width: <?php echo e($nc); ?>%; background-color: <?php echo e($ncC); ?>;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500">
                            <span>Gercek: <?php echo e(intdiv($compliance['avg_night'], 60)); ?>s <?php echo e($compliance['avg_night'] % 60); ?>dk</span>
                            <span>Hedef: <?php echo e(intdiv($compliance['target_night'], 60)); ?>s <?php echo e($compliance['target_night'] % 60); ?>dk</span>
                        </div>
                    </div>

                    <!-- Gündüz Uykusu -->
                    <?php $dc = $compliance['day_comp']; $dcC = $dc >= 80 ? '#22c55e' : ($dc >= 60 ? '#f59e0b' : '#ef4444'); ?>
                    <div class="p-4 rounded-xl border" style="border-color: <?php echo e($dcC); ?>30; background-color: <?php echo e($dcC); ?>08;">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Gunduz Uykusu</span>
                            <span class="text-sm font-bold" style="color: <?php echo e($dcC); ?>;">%<?php echo e($dc); ?></span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-2 mb-2">
                            <div class="h-full rounded-full transition-all" style="width: <?php echo e($dc); ?>%; background-color: <?php echo e($dcC); ?>;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500">
                            <span>Gercek: <?php echo e(intdiv($compliance['avg_day'], 60)); ?>s <?php echo e($compliance['avg_day'] % 60); ?>dk</span>
                            <span>Hedef: <?php echo e(intdiv($compliance['target_day'], 60)); ?>s <?php echo e($compliance['target_day'] % 60); ?>dk</span>
                        </div>
                    </div>

                    <!-- Şekerleme Sayısı -->
                    <?php $npc = $compliance['nap_comp']; $npcC = $npc >= 80 ? '#22c55e' : ($npc >= 60 ? '#f59e0b' : '#ef4444'); ?>
                    <div class="p-4 rounded-xl border" style="border-color: <?php echo e($npcC); ?>30; background-color: <?php echo e($npcC); ?>08;">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Sekerleme Sayisi</span>
                            <span class="text-sm font-bold" style="color: <?php echo e($npcC); ?>;">%<?php echo e($npc); ?></span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-2 mb-2">
                            <div class="h-full rounded-full transition-all" style="width: <?php echo e($npc); ?>%; background-color: <?php echo e($npcC); ?>;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500">
                            <span>Gercek: <?php echo e($compliance['avg_nap_count']); ?>/gun</span>
                            <span>Hedef: <?php echo e($compliance['target_nap_count']); ?>/gun</span>
                        </div>
                    </div>

                    <!-- Uyanıklık Penceresi -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($compliance['ww_comp'] !== null): ?>
                    <?php $wc = $compliance['ww_comp']; $wcC = $wc >= 80 ? '#22c55e' : ($wc >= 60 ? '#f59e0b' : '#ef4444'); ?>
                    <div class="p-4 rounded-xl border" style="border-color: <?php echo e($wcC); ?>30; background-color: <?php echo e($wcC); ?>08;">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Uyaniklik Penceresi</span>
                            <span class="text-sm font-bold" style="color: <?php echo e($wcC); ?>;">%<?php echo e($wc); ?></span>
                        </div>
                        <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-2 mb-2">
                            <div class="h-full rounded-full transition-all" style="width: <?php echo e($wc); ?>%; background-color: <?php echo e($wcC); ?>;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500">
                            <span>Gercek: <?php echo e($compliance['avg_ww']); ?> dk</span>
                            <span>Hedef: <?php echo e($compliance['target_ww']); ?> dk</span>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <!-- Uyku Kalitesi -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($compliance['avg_quality']): ?>
                    <?php $qv = $compliance['avg_quality']; $qc = $qv >= 4 ? '#22c55e' : ($qv >= 3 ? '#f59e0b' : '#ef4444'); ?>
                    <div class="p-4 rounded-xl border" style="border-color: <?php echo e($qc); ?>30; background-color: <?php echo e($qc); ?>08;">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-600 dark:text-gray-400">Uyku Kalitesi</span>
                            <span class="text-sm font-bold" style="color: <?php echo e($qc); ?>;"><?php echo e($qv); ?>/5</span>
                        </div>
                        <div class="flex gap-1 mt-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                            <svg class="w-5 h-5" fill="<?php echo e($i <= round($qv) ? $qc : '#e5e7eb'); ?>" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <p class="text-[10px] text-gray-500 mt-1">Son 7 gunluk ortalama</p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Advice based on compliance -->
                <div class="mt-5 p-4 rounded-xl" style="background-color: <?php echo e($ovColor); ?>10; border: 1px solid <?php echo e($ovColor); ?>30;">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" style="color: <?php echo e($ovColor); ?>;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
                        <div>
                            <p class="text-xs font-semibold mb-1" style="color: <?php echo e($ovColor); ?>;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($compliance['overall'] >= 80): ?> Harika gidiyorsunuz!
                                <?php elseif($compliance['overall'] >= 60): ?> Iyi yoldasiniz!
                                <?php else: ?> Uyku duzeninde iyilestirme alani var
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <p class="text-[11px] leading-relaxed" style="color: <?php echo e($ovColor); ?>; opacity: 0.85;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($compliance['total_comp'] < 70): ?> Toplam uyku suresi onerilenin altinda. Yatma saatini biraz one cekmeyi deneyin.
                                <?php elseif($compliance['nap_comp'] < 70): ?> Gunduz uyku sayisi az. Uyaniklik pencerelerini takip ederek daha duzgun sekerleme yapabilirsiniz.
                                <?php elseif($compliance['night_comp'] < 70): ?> Gece uykusu suresi kisa. Uyku rutinini guclendirmek ve yatma saatini duzenlemek yardimci olabilir.
                                <?php elseif($compliance['ww_comp'] !== null && $compliance['ww_comp'] < 70): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($compliance['avg_ww'] > $compliance['target_ww']): ?> Uyaniklik suresi onerilenin uzerinde. Bebek asiri yorulmus olabilir, daha erken uyutmayi deneyin.
                                    <?php else: ?> Uyaniklik suresi onerilenin altinda. Bebek henuz uykuya hazir olmayabilir, biraz daha bekleyebilirsiniz.
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?> Uyku duzeni rehber onerilarle uyumlu. Ayni rutini korumaya devam edin!
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php elseif($baby): ?>
        <div class="p-5 rounded-2xl border border-indigo-200 dark:border-indigo-800" style="background-color: #eef2ff;">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                <div>
                    <p class="text-sm font-semibold text-indigo-800 dark:text-indigo-300">Kisisel Uyum Raporu</p>
                    <p class="text-xs text-indigo-700 dark:text-indigo-400 mt-1">Uyku kaydi eklemeye baslayin! En az 3 gunluk veri toplandiktan sonra bebeginizin uyku rehberine ne kadar uyum sagladigini burada goreceksiniz.</p>
                    <a href="<?php echo e(route('sleep.index')); ?>" class="inline-flex items-center gap-1 mt-2 text-xs font-medium text-indigo-600 hover:underline">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Uyku Kaydi Ekle
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Age-Based Sleep Needs -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <?php echo e(__('messages.sleep_needs')); ?> - <?php echo e(__('messages.age_groups')); ?>

                </h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php
                    $ageGroups = [
                        ['age' => '0-4 hafta', 'total' => '16-18 saat', 'night' => '8-9 saat', 'day' => '8-9 saat', 'naps' => '4-6', 'wake' => '45-60 dk', 'emoji' => 'Yenidoğan'],
                        ['age' => '1-2 ay', 'total' => '15-17 saat', 'night' => '8-10 saat', 'day' => '6-8 saat', 'naps' => '4-5', 'wake' => '60-75 dk', 'emoji' => 'Bebek'],
                        ['age' => '3-4 ay', 'total' => '14-16 saat', 'night' => '10-12 saat', 'day' => '4-5 saat', 'naps' => '3-4', 'wake' => '75-120 dk', 'emoji' => 'Bebek'],
                        ['age' => '5-6 ay', 'total' => '14-15 saat', 'night' => '10-12 saat', 'day' => '3-4 saat', 'naps' => '2-3', 'wake' => '2-2.5 saat', 'emoji' => 'Bebek'],
                        ['age' => '7-9 ay', 'total' => '13-15 saat', 'night' => '10-12 saat', 'day' => '2.5-3.5 saat', 'naps' => '2', 'wake' => '2.5-3.5 saat', 'emoji' => 'Bebek'],
                        ['age' => '10-12 ay', 'total' => '13-14 saat', 'night' => '10-12 saat', 'day' => '2-3 saat', 'naps' => '2', 'wake' => '3-4 saat', 'emoji' => 'Toddler'],
                        ['age' => '13-18 ay', 'total' => '12-14 saat', 'night' => '11-12 saat', 'day' => '2-3 saat', 'naps' => '1-2', 'wake' => '3.5-5 saat', 'emoji' => 'Toddler'],
                        ['age' => '18-24 ay', 'total' => '12-13 saat', 'night' => '11-12 saat', 'day' => '1.5-2.5 saat', 'naps' => '1', 'wake' => '5-6 saat', 'emoji' => 'Toddler'],
                    ];
                ?>
                <?php
                    // Bebeğin yaş grubunu belirle
                    $babyWeeks = $baby ? $baby->age_in_weeks : -1;
                    $babyAgeGroup = -1;
                    if ($babyWeeks >= 0 && $babyWeeks < 4) $babyAgeGroup = 0;
                    elseif ($babyWeeks >= 4 && $babyWeeks < 12) $babyAgeGroup = 1;
                    elseif ($babyWeeks >= 12 && $babyWeeks < 16) $babyAgeGroup = 2;
                    elseif ($babyWeeks >= 16 && $babyWeeks < 24) $babyAgeGroup = 3;
                    elseif ($babyWeeks >= 24 && $babyWeeks < 36) $babyAgeGroup = 4;
                    elseif ($babyWeeks >= 36 && $babyWeeks < 48) $babyAgeGroup = 5;
                    elseif ($babyWeeks >= 48 && $babyWeeks < 72) $babyAgeGroup = 6;
                    elseif ($babyWeeks >= 72) $babyAgeGroup = 7;
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $ageGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $isActive = ($idx === $babyAgeGroup); ?>
                <div class="px-6 py-4 transition-colors <?php echo e($isActive ? 'bg-indigo-50 dark:bg-indigo-950/50 ring-1 ring-indigo-200 dark:ring-indigo-800' : 'hover:bg-gray-50 dark:hover:bg-gray-800/50'); ?>" x-data="{ open: <?php echo e($isActive ? 'true' : 'false'); ?> }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl <?php echo e($isActive ? 'bg-indigo-200 dark:bg-indigo-800 ring-2 ring-indigo-500' : 'bg-indigo-100 dark:bg-indigo-900'); ?>">
                                <span class="text-xs font-bold <?php echo e($isActive ? 'text-indigo-800 dark:text-indigo-200' : 'text-indigo-600 dark:text-indigo-400'); ?> text-center leading-tight"><?php echo e($group['age']); ?></span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                    <?php echo e($group['emoji']); ?> (<?php echo e($group['age']); ?>)
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isActive): ?>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-indigo-600 text-white"><?php echo e($baby->name); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Toplam: <?php echo e($group['total']); ?> | Gunduz uykusu: <?php echo e($group['naps']); ?></p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 transition-transform" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-3 rounded-xl bg-indigo-50 dark:bg-indigo-950">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Toplam Uyku</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e($group['total']); ?></p>
                        </div>
                        <div class="p-3 rounded-xl bg-purple-50 dark:bg-purple-950">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Gece Uykusu</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e($group['night']); ?></p>
                        </div>
                        <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-950">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Gündüz Uykusu</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e($group['day']); ?></p>
                        </div>
                        <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Uyanıklık Süresi</p>
                            <p class="text-sm font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e($group['wake']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Sleep Training Methods -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" /></svg>
                    <?php echo e(__('messages.sleep_training_methods')); ?>

                </h2>
            </div>
            <div class="p-6 grid gap-4 sm:grid-cols-2">
                <!-- Ferber Method -->
                <div class="p-5 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-700 hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.method_ferber')); ?></h3>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-gray-500 dark:text-gray-400">6+ ay</span>
                                <span class="text-xs text-gray-300 dark:text-gray-600">|</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Orta</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo e(__('messages.method_ferber_desc')); ?></p>
                </div>

                <!-- CIO Method -->
                <div class="p-5 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-rose-300 dark:hover:border-rose-700 hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.method_cio')); ?></h3>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-gray-500 dark:text-gray-400">6+ ay</span>
                                <span class="text-xs text-gray-300 dark:text-gray-600">|</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Zor</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo e(__('messages.method_cio_desc')); ?></p>
                </div>

                <!-- Chair Method -->
                <div class="p-5 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-amber-300 dark:hover:border-amber-700 hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.method_chair')); ?></h3>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-gray-500 dark:text-gray-400">4+ ay</span>
                                <span class="text-xs text-gray-300 dark:text-gray-600">|</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Orta</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo e(__('messages.method_chair_desc')); ?></p>
                </div>

                <!-- Pick Up/Put Down -->
                <div class="p-5 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-pink-300 dark:hover:border-pink-700 hover:shadow-md transition-all">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-pink-100 dark:bg-pink-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-600 dark:text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.method_pickup')); ?></h3>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-gray-500 dark:text-gray-400">3+ ay</span>
                                <span class="text-xs text-gray-300 dark:text-gray-600">|</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Kolay</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo e(__('messages.method_pickup_desc')); ?></p>
                </div>

                <!-- Gentle Methods -->
                <div class="p-5 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-emerald-300 dark:hover:border-emerald-700 hover:shadow-md transition-all sm:col-span-2">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.method_gentle')); ?></h3>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs text-gray-500 dark:text-gray-400">Her yaş</span>
                                <span class="text-xs text-gray-300 dark:text-gray-600">|</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Kolay</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo e(__('messages.method_gentle_desc')); ?></p>
                </div>
            </div>
        </div>

        <!-- Sleep Environment Tips -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                    <?php echo e(__('messages.sleep_environment')); ?>

                </h2>
            </div>
            <div class="p-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="p-4 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-100 dark:border-indigo-900">
                    <div class="flex items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Karanlık Oda</h3>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">Melatonin üretimi için odayı mümkün olduğunca karanlık yapın. Karartma perdeleri kullanın.</p>
                </div>
                <div class="p-4 rounded-xl bg-cyan-50 dark:bg-cyan-950/50 border border-cyan-100 dark:border-cyan-900">
                    <div class="flex items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-cyan-600 dark:text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Serin Oda</h3>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">İdeal oda sıcaklığı 18-22°C arasında olmalı. Aşırı sıcak veya soğuk uykuyu bozar.</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-100 dark:border-emerald-900">
                    <div class="flex items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" /></svg>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Beyaz Gürültü</h3>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">Düşük frekanslı sesler bebeği sakinleştirir ve dış sesleri maskeler. 50-60 dB idealdir.</p>
                </div>
                <div class="p-4 rounded-xl bg-pink-50 dark:bg-pink-950/50 border border-pink-100 dark:border-pink-900">
                    <div class="flex items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-600 dark:text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Uyku Kıyafeti</h3>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">Bebeği rahat ve mevsime uygun giydirin. Uyku tulumu kullanmak güvenli bir alternatiftir.</p>
                </div>
                <div class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-100 dark:border-red-900">
                    <div class="flex items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Güvenli Uyku</h3>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">Sırt üstü yatırın, sert yatak kullanın, yatakta ekstra yastık/battaniye bırakmayın (AAP).</p>
                </div>
                <div class="p-4 rounded-xl bg-purple-50 dark:bg-purple-950/50 border border-purple-100 dark:border-purple-900">
                    <div class="flex items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" /></svg>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Tutarlı Rutin</h3>
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">Her gece aynı sırayla: banyo, masaj, ninni, uyku. 20-30 dakikalık bir rutin yeterlidir.</p>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                    <?php echo e(__('messages.faq')); ?>

                </h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php
                    $faqs = [
                        ['q' => 'Uyku eğitimine ne zaman başlamalıyım?', 'a' => 'Çoğu uzman 4-6 aylık dönemde başlanmasını önerir. Bu yaşta bebekler gece boyunca beslenme ihtiyacı olmadan uyuyabilir ve uyku-uyanıklık döngüleri olgunlaşmıştır. Ancak her bebek farklıdır, doktorunuza danışın.'],
                        ['q' => 'Bebeğim gece hala biberonla/emzirerek uyuyor, sorun mu?', 'a' => 'Emzirerek/biberonla uyutma bir "uyku ilişkilendirmesi"dir. Bebek her uyanışında aynı yönteme ihtiyaç duyar. 4-6 ay sonra, kademeli olarak bu ilişkilendirmeyi kırmak uyku kalitesini artırabilir.'],
                        ['q' => 'Uyku regresyonu nedir?', 'a' => 'Gelişimsel sıçramalar sırasında (4, 8, 12, 18 ay) uyku düzeninin bozulmasıdır. Genellikle 2-6 hafta sürer. Tutarlılığı korumak en iyi stratejdir.'],
                        ['q' => 'Gece uyanmalarına nasıl müdahale etmeliyim?', 'a' => '2-3 dakika bekleyin, çoğu bebek tekrar uykuya dalar. Müdahale gerekiyorsa sessiz ve karanlıkta, minimum uyaranla yapın. Göz teması kurmamaya ve konuşmamaya çalışın.'],
                        ['q' => 'Gündüz uykusu ile gece uykusu arasındaki ilişki nedir?', 'a' => 'Gündüz iyi uyuyan bebekler gece de daha iyi uyur. Aşırı yorgunluk (gündüz az uyku) paradoks olarak gece uyanmalarını artırır. Uyanıklık pencerelerini takip edin.'],
                        ['q' => 'Dişler çıkarken uyku düzeni bozuluyor, ne yapmalıyım?', 'a' => 'Diş çıkarma 3-7 gün sürer. Soğuk diş kaşıyıcıları ve doktor onaylı ağrı kesiciler yardımcı olabilir. Uyku rutininizi korumaya devam edin, bu geçici bir dönemdir.'],
                    ];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="px-6 py-4" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left gap-4">
                        <span class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e($faq['q']); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 shrink-0 transition-transform" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <p class="mt-3 text-sm text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo e($faq['a']); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- When to See Doctor -->
        <div class="p-6 bg-red-50 dark:bg-red-950/30 rounded-2xl border border-red-200 dark:border-red-800">
            <div class="flex items-start gap-4">
                <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-red-800 dark:text-red-300 mb-2"><?php echo e(__('messages.when_to_see_doctor')); ?></h3>
                    <ul class="space-y-1.5 text-sm text-red-700 dark:text-red-400">
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>Horlama veya nefes durması (uyku apnesi şüphesi)</li>
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>6 aydan büyük bebeğin sürekli gece uyanması (5+ kez)</li>
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>Gündüz aşırı uyuklama veya halsizlik</li>
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>Ateş ile birlikte uyku bozukluğu</li>
                        <li class="flex items-start gap-2"><span class="mt-1 w-1.5 h-1.5 rounded-full bg-red-500 shrink-0"></span>Kilo alamama veya beslenme sorunları</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CTA: Ask AI Coach -->
        <div class="p-6 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl text-white text-center">
            <h3 class="text-xl font-bold mb-2">Daha Kişisel Tavsiye İster Misiniz?</h3>
            <p class="text-indigo-100 text-sm mb-4">AI Uyku Koçumuza bebeğinizin uyku düzeni hakkında sorular sorun.</p>
            <a href="<?php echo e(route('ai-coach.index')); ?>" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold bg-white text-indigo-600 rounded-xl hover:bg-indigo-50 transition-colors shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                AI Koçu ile Konuş
            </a>
        </div>
    </div>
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
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/pages/sleep-guide.blade.php ENDPATH**/ ?>