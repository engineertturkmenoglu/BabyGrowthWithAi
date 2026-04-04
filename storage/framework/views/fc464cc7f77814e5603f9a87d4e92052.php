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
     <?php $__env->slot('header', null, []); ?> Gunluk Plan <?php $__env->endSlot(); ?>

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
    ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$baby): ?>
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <p class="text-gray-500 dark:text-gray-400 mb-4">Gunluk plan gormek icin bebek ekleyin.</p>
            <a href="<?php echo e(route('babies.index')); ?>" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700"><?php echo e(__('messages.add_baby')); ?></a>
        </div>
    <?php else: ?>
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-3 mb-1">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($baby->name); ?> - Gunluk Plan</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300"><?php echo e($devInfo['age_short']); ?></span>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($devInfo['label']); ?> - <?php echo e(now()->isoFormat('D MMMM Y, dddd')); ?></p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Main: Schedule Timeline -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Uyku & Beslenme Programi</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Uyaniklik penceresi: <?php echo e($dailyPlan['wake_window']); ?> | Hedef yatma: <?php echo e($dailyPlan['bedtime']); ?>

                        </p>
                    </div>
                    <div class="p-5">
                        <!-- Schedule -->
                        <div class="relative">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dailyPlan['schedule']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $now = now();
                                $itemTime = \Carbon\Carbon::parse($item['time']);
                                $isPast = $itemTime->lt($now);
                                $isCurrent = false;
                                if ($idx < count($dailyPlan['schedule']) - 1) {
                                    $nextTime = \Carbon\Carbon::parse($dailyPlan['schedule'][$idx + 1]['time']);
                                    $isCurrent = $now->gte($itemTime) && $now->lt($nextTime);
                                }
                            ?>
                            <div class="flex gap-4 <?php echo e(!$loop->last ? 'pb-6' : ''); ?> <?php echo e($isCurrent ? 'relative' : ''); ?>">
                                <!-- Timeline -->
                                <div class="flex flex-col items-center">
                                    <div class="flex items-center justify-center w-10 h-10 rounded-full shrink-0 <?php echo e($isCurrent ? 'ring-4 ring-indigo-200 dark:ring-indigo-800' : ''); ?>

                                        <?php if($item['type'] === 'bedtime'): ?> bg-indigo-500 text-white
                                        <?php elseif($item['type'] === 'nap'): ?> bg-purple-500 text-white
                                        <?php else: ?> <?php echo e($isPast ? 'bg-gray-200 dark:bg-gray-700 text-gray-500' : 'bg-amber-100 dark:bg-amber-900 text-amber-600 dark:text-amber-400'); ?>

                                        <?php endif; ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['type'] === 'bedtime' || $item['type'] === 'nap'): ?>
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                                        <?php else: ?>
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->last): ?>
                                        <div class="w-0.5 flex-1 <?php echo e($isPast ? 'bg-gray-300 dark:bg-gray-600' : 'bg-gray-200 dark:bg-gray-700'); ?> mt-1"></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <!-- Content -->
                                <div class="flex-1 min-w-0 <?php echo e($isCurrent ? 'p-3 -m-3 rounded-xl bg-indigo-50 dark:bg-indigo-950/30 border border-indigo-200 dark:border-indigo-800' : ''); ?>">
                                    <div class="flex items-center gap-3">
                                        <span class="text-lg font-bold <?php echo e($isPast ? 'text-gray-400 dark:text-gray-500' : 'text-gray-900 dark:text-white'); ?>"><?php echo e($item['time']); ?></span>
                                        <span class="text-sm font-semibold <?php echo e($isPast ? 'text-gray-400 dark:text-gray-500' : 'text-gray-700 dark:text-gray-300'); ?>"><?php echo e($item['event']); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCurrent): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                                Simdi
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <p class="text-xs <?php echo e($isPast ? 'text-gray-400 dark:text-gray-600' : 'text-gray-500 dark:text-gray-400'); ?> mt-1"><?php echo e($item['description']); ?></p>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">

                <!-- Sleep Summary -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Uyku Onerisi</h3>
                    <?php $sleepInfo = $devInfo['sleep']; ?>
                    <div class="space-y-4">
                        <div class="text-center p-4 rounded-xl bg-indigo-50 dark:bg-indigo-950/30">
                            <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400"><?php echo e($sleepInfo['total_hours'] ?? '-'); ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">saat/gun toplam uyku</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e($sleepInfo['night_hours'] ?? '-'); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gece</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e($sleepInfo['day_hours'] ?? '-'); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gunduz</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e($sleepInfo['nap_count'] ?? '-'); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gunduz uykusu</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-gray-50 dark:bg-gray-800">
                                <p class="text-xl font-bold text-gray-900 dark:text-white"><?php echo e(($sleepInfo['wake_window_min'] ?? 0)); ?>-<?php echo e(($sleepInfo['wake_window_max'] ?? 0)); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">dk uyaniklik</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feeding Guide -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Beslenme Rehberi</h3>
                    <?php $feeding = $devInfo['feeding']; ?>
                    <div class="space-y-3">
                        <div class="p-3 rounded-lg bg-orange-50 dark:bg-orange-950/30 border border-orange-100 dark:border-orange-900/50">
                            <p class="text-xs font-semibold text-orange-800 dark:text-orange-300"><?php echo e($feeding['type'] ?? ''); ?></p>
                            <p class="text-xs text-orange-700 dark:text-orange-400 mt-1"><?php echo e($feeding['frequency'] ?? ''); ?></p>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($feeding['amount'])): ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Miktar</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?php echo e($feeding['amount']); ?></span>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <p class="text-xs text-gray-600 dark:text-gray-400"><?php echo e($feeding['notes'] ?? ''); ?></p>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($feeding['signs_of_hunger'])): ?>
                        <div class="pt-2 border-t border-gray-100 dark:border-gray-800">
                            <p class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Aclik Isretleri:</p>
                            <ul class="space-y-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $feeding['signs_of_hunger']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-center gap-2 text-xs text-gray-600 dark:text-gray-400">
                                    <span class="w-1 h-1 rounded-full bg-orange-400"></span>
                                    <?php echo e($sign); ?>

                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Today's Activities -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['activities'])): ?>
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Bugunku Aktiviteler</h3>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['activities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-center gap-3 p-2.5 rounded-lg bg-gray-50 dark:bg-gray-800/50 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-violet-500 focus:ring-violet-500">
                            <span class="text-xs text-gray-700 dark:text-gray-300"><?php echo e($activity); ?></span>
                        </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Tips -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['tips'])): ?>
                <div class="bg-amber-50 dark:bg-amber-950/30 rounded-2xl border border-amber-200 dark:border-amber-800 p-5">
                    <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300 mb-3">Gunun Ipuclari</h3>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['tips']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
                            <p class="text-xs text-amber-700 dark:text-amber-400"><?php echo e($tip); ?></p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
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
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/pages/daily-plan.blade.php ENDPATH**/ ?>