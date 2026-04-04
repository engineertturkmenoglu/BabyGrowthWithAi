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
     <?php $__env->slot('header', null, []); ?> <?php echo e(__('messages.sleep_records')); ?> <?php $__env->endSlot(); ?>

    <?php
        $baby = null;
        $babyId = session('selected_baby_id');
        if ($babyId) $baby = auth()->user()->babies()->find($babyId);
        if (!$baby) $baby = auth()->user()->babies()->first();
    ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($baby): ?>
    <?php
        $todayRecords = $baby->sleepRecords()->today()->completed()->get();
        $todayTotal = $todayRecords->sum('duration_minutes');
        $todayNaps = $todayRecords->where('type', 'nap');
        $todayNight = $todayRecords->where('type', 'night');
        $todayNightMin = $todayNight->sum('duration_minutes');
        $todayDayMin = $todayNaps->sum('duration_minutes');
        $avgNapDuration = $todayNaps->count() > 0 ? round($todayNaps->avg('duration_minutes')) : 0;
        $longestSleep = $todayRecords->max('duration_minutes') ?? 0;
        $ww = \App\Models\WakeWindow::forAge($baby->age_in_weeks);
        $targetTotal = $ww ? ($ww->total_day_sleep_minutes + $ww->total_night_sleep_minutes) : 0;
        $targetNightMin = $ww?->total_night_sleep_minutes ?? 0;
        $targetDayMin = $ww?->total_day_sleep_minutes ?? 0;
        $targetNapCount = $ww?->nap_count ?? 0;
        $sleepPct = $targetTotal > 0 ? min(100, round(($todayTotal / $targetTotal) * 100)) : 0;
        $remainMin = max(0, $targetTotal - $todayTotal);
        $pctColor = $sleepPct >= 80 ? '#22c55e' : ($sleepPct >= 50 ? '#f59e0b' : '#6366f1');
    ?>

    <!-- Today's Sleep Target Card -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($targetTotal > 0): ?>
    <div class="mb-6 p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                <span class="text-sm font-semibold text-gray-900 dark:text-white">Bugunun Uyku Hedefi</span>
            </div>
            <span class="text-sm font-bold px-2.5 py-1 rounded-full" style="background-color: <?php echo e($pctColor); ?>15; color: <?php echo e($pctColor); ?>;">%<?php echo e($sleepPct); ?></span>
        </div>

        <!-- Main progress -->
        <div class="flex items-end gap-4 mb-3">
            <div class="flex-1">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e(intdiv($todayTotal, 60)); ?>s <?php echo e($todayTotal % 60); ?>dk</span>
                    <span class="text-sm text-gray-400">/ <?php echo e(intdiv($targetTotal, 60)); ?>s <?php echo e($targetTotal % 60); ?>dk</span>
                </div>
                <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-3 mt-2">
                    <div class="h-full rounded-full transition-all duration-700" style="width: <?php echo e($sleepPct); ?>%; background-color: <?php echo e($pctColor); ?>;"></div>
                </div>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($remainMin > 0): ?>
        <p class="text-xs mb-3" style="color: <?php echo e($pctColor); ?>;">
            Bugun <?php echo e(intdiv($remainMin, 60)); ?> saat <?php echo e($remainMin % 60); ?> dakika daha uyku gerekiyor
        </p>
        <?php else: ?>
        <p class="text-xs text-emerald-600 font-medium mb-3">Bugunun uyku hedefi tamamlandi!</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Breakdown grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3 border-t border-gray-100 dark:border-gray-800">
            <!-- Gece -->
            <?php $nPct = $targetNightMin > 0 ? min(100, round(($todayNightMin / $targetNightMin) * 100)) : 0; $nC = $nPct >= 80 ? '#22c55e' : ($nPct >= 50 ? '#f59e0b' : '#6366f1'); ?>
            <div class="p-3 rounded-xl bg-indigo-50 dark:bg-indigo-950/40">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-gray-500">Gece Uykusu</span>
                    <span class="text-[10px] font-bold" style="color: <?php echo e($nC); ?>;">%<?php echo e($nPct); ?></span>
                </div>
                <p class="text-sm font-bold text-gray-900 dark:text-white"><?php echo e(intdiv($todayNightMin, 60)); ?>s <?php echo e($todayNightMin % 60); ?>dk</p>
                <div class="w-full bg-white dark:bg-gray-800 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full" style="width: <?php echo e($nPct); ?>%; background-color: <?php echo e($nC); ?>;"></div>
                </div>
                <p class="text-[9px] text-gray-400 mt-1">Hedef: <?php echo e(intdiv($targetNightMin, 60)); ?>s <?php echo e($targetNightMin % 60); ?>dk</p>
            </div>

            <!-- Gündüz -->
            <?php $dPct = $targetDayMin > 0 ? min(100, round(($todayDayMin / $targetDayMin) * 100)) : 0; $dC = $dPct >= 80 ? '#22c55e' : ($dPct >= 50 ? '#f59e0b' : '#f59e0b'); ?>
            <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-950/40">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-gray-500">Gunduz Uykusu</span>
                    <span class="text-[10px] font-bold" style="color: <?php echo e($dC); ?>;">%<?php echo e($dPct); ?></span>
                </div>
                <p class="text-sm font-bold text-gray-900 dark:text-white"><?php echo e(intdiv($todayDayMin, 60)); ?>s <?php echo e($todayDayMin % 60); ?>dk</p>
                <div class="w-full bg-white dark:bg-gray-800 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full" style="width: <?php echo e($dPct); ?>%; background-color: <?php echo e($dC); ?>;"></div>
                </div>
                <p class="text-[9px] text-gray-400 mt-1">Hedef: <?php echo e(intdiv($targetDayMin, 60)); ?>s <?php echo e($targetDayMin % 60); ?>dk</p>
            </div>

            <!-- Şekerleme Sayısı -->
            <?php $napPct = $targetNapCount > 0 ? min(100, round(($todayNaps->count() / $targetNapCount) * 100)) : 0; $napC = $napPct >= 80 ? '#22c55e' : ($napPct >= 50 ? '#f59e0b' : '#6366f1'); ?>
            <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/40">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-gray-500">Sekerleme</span>
                    <span class="text-[10px] font-bold" style="color: <?php echo e($napC); ?>;"><?php echo e($todayNaps->count()); ?>/<?php echo e($targetNapCount); ?></span>
                </div>
                <p class="text-sm font-bold text-gray-900 dark:text-white"><?php echo e($todayNaps->count()); ?> kez</p>
                <div class="w-full bg-white dark:bg-gray-800 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full" style="width: <?php echo e($napPct); ?>%; background-color: <?php echo e($napC); ?>;"></div>
                </div>
                <p class="text-[9px] text-gray-400 mt-1">Ort: <?php echo e($avgNapDuration); ?> dk/sekerleme</p>
            </div>

            <!-- En Uzun Uyku -->
            <div class="p-3 rounded-xl bg-purple-50 dark:bg-purple-950/40">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-medium text-gray-500">En Uzun Uyku</span>
                    <svg class="w-3.5 h-3.5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497" /></svg>
                </div>
                <p class="text-sm font-bold text-gray-900 dark:text-white"><?php echo e(intdiv($longestSleep, 60)); ?>s <?php echo e($longestSleep % 60); ?>dk</p>
                <div class="w-full bg-white dark:bg-gray-800 rounded-full h-1.5 mt-1.5">
                    <div class="h-full rounded-full bg-purple-400" style="width: <?php echo e($targetTotal > 0 ? min(100, round(($longestSleep / $targetTotal) * 100)) : 0); ?>%;"></div>
                </div>
                <p class="text-[9px] text-gray-400 mt-1">Bugunun rekoru</p>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('sleep.sleep-record-form', []);

$key = null;

$key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1819663125-0', null);

$__html = app('livewire')->mount($__name, $__params, $key);

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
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
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/pages/sleep.blade.php ENDPATH**/ ?>