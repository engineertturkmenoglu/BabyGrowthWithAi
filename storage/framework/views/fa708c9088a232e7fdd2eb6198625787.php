<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.babies')); ?></h3>
        </div>
        <button wire:click="openForm" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <?php echo e(__('messages.add_baby')); ?>

        </button>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($babies->isEmpty()): ?>
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="flex items-center justify-center w-20 h-20 mb-6 rounded-3xl bg-indigo-100 dark:bg-indigo-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.no_babies')); ?></h2>
            <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-sm">Bebeginizi ekleyin ve yasina uygun uyku programini hemen gorun.</p>
            <button wire:click="openForm" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors shadow-lg shadow-indigo-500/25">
                <?php echo e(__('messages.add_baby')); ?>

            </button>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $babies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baby): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $devService = app(\App\Services\BabyDevelopmentService::class);
                    $devInfo = $devService->getInfo($baby);
                    $todayTotal = $baby->sleepRecords()->today()->completed()->sum('duration_minutes');
                    $todayNaps = $baby->sleepRecords()->today()->naps()->count();
                    $isSleeping = $baby->is_currently_sleeping;
                ?>

                <!-- Baby Card -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
                    <!-- Header with Age -->
                    <div class="p-5 bg-gradient-to-r <?php echo e($baby->gender === 'female' ? 'from-pink-500 to-rose-500' : 'from-blue-500 to-indigo-500'); ?> text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/4"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20 text-2xl font-bold">
                                    <?php echo e(substr($baby->name, 0, 1)); ?>

                                </div>
                                <div>
                                    <h4 class="text-lg font-bold"><?php echo e($baby->name); ?></h4>
                                    <p class="text-white/80 text-sm"><?php echo e($baby->birth_date->format('d.m.Y')); ?> dogumlu</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-white/20">
                                            <?php echo e($devInfo['label']); ?>

                                        </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSleeping): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-400/30">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-300 animate-pulse"></span>
                                                <?php echo e(__('messages.currently_sleeping')); ?>

                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold"><?php echo e($devInfo['age_short']); ?></p>
                                <p class="text-white/80 text-xs"><?php echo e($devInfo['total_days']); ?> gun | <?php echo e($devInfo['total_weeks']); ?> hafta</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <button wire:click="editBaby(<?php echo e($baby->id); ?>)" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-white/20 hover:bg-white/30 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" /></svg>
                                        <?php echo e(__('messages.edit')); ?>

                                    </button>
                                    <button wire:click="deleteBaby(<?php echo e($baby->id); ?>)" wire:confirm="<?php echo e(__('messages.confirm_delete_baby')); ?>" class="inline-flex items-center justify-center p-1.5 bg-white/20 hover:bg-red-400/40 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Progress bar -->
                        <div class="mt-4">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs text-white/70">Ay ilerleme</span>
                                <span class="text-xs text-white/70">Sonraki aya <?php echo e($devInfo['days_until_next_month']); ?> gun</span>
                            </div>
                            <div class="w-full bg-white/20 rounded-full h-1.5">
                                <div class="h-full rounded-full bg-white transition-all" style="width: <?php echo e($devInfo['month_progress']); ?>%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Row -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-gray-100 dark:bg-gray-800">
                        <div class="p-4 bg-white dark:bg-gray-900 text-center">
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('messages.total_sleep')); ?></p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e(intdiv($todayTotal, 60)); ?>h <?php echo e($todayTotal % 60); ?>m</p>
                            <p class="text-xs text-gray-400">Onerilen: <?php echo e($devInfo['sleep']['total_hours'] ?? '-'); ?>s</p>
                        </div>
                        <div class="p-4 bg-white dark:bg-gray-900 text-center">
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('messages.naps_today')); ?></p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e($todayNaps); ?></p>
                            <p class="text-xs text-gray-400">Onerilen: <?php echo e($devInfo['sleep']['nap_count'] ?? '-'); ?></p>
                        </div>
                        <div class="p-4 bg-white dark:bg-gray-900 text-center">
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('messages.wake_window')); ?></p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e(($devInfo['sleep']['wake_window_min'] ?? 0)); ?>-<?php echo e(($devInfo['sleep']['wake_window_max'] ?? 0)); ?> dk</p>
                            <p class="text-xs text-gray-400">Uyaniklik penceresi</p>
                        </div>
                        <div class="p-4 bg-white dark:bg-gray-900 text-center">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Yatma Saati</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white mt-0.5"><?php echo e($devInfo['sleep']['bedtime'] ?? '-'); ?></p>
                            <p class="text-xs text-gray-400">Onerilen</p>
                        </div>
                    </div>

                    <!-- Info Sections -->
                    <div class="p-5 grid gap-4 sm:grid-cols-2">
                        <!-- Milestones -->
                        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/50">
                            <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.milestones')); ?></h5>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['milestones'])): ?>
                            <div class="space-y-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['milestones']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="flex items-center gap-2 text-xs text-gray-600 dark:text-gray-400 cursor-pointer">
                                    <input type="checkbox" class="w-3.5 h-3.5 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500">
                                    <?php echo e($ms['text']); ?>

                                </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Feeding Info -->
                        <div class="p-4 rounded-xl bg-orange-50 dark:bg-orange-950/30 border border-orange-100 dark:border-orange-900/50">
                            <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Beslenme</h5>
                            <?php $feeding = $devInfo['feeding']; ?>
                            <div class="space-y-1.5 text-xs text-gray-600 dark:text-gray-400">
                                <p><span class="font-medium text-gray-700 dark:text-gray-300">Tur:</span> <?php echo e($feeding['type'] ?? ''); ?></p>
                                <p><span class="font-medium text-gray-700 dark:text-gray-300">Siklik:</span> <?php echo e($feeding['frequency'] ?? ''); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($feeding['amount'])): ?>
                                <p><span class="font-medium text-gray-700 dark:text-gray-300">Miktar:</span> <?php echo e($feeding['amount']); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- Development Overview -->
                        <div class="p-4 rounded-xl bg-purple-50 dark:bg-purple-950/30 border border-purple-100 dark:border-purple-900/50">
                            <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.development_stage')); ?></h5>
                            <div class="space-y-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['motor' => 'Motor', 'cognitive' => 'Bilissel', 'social' => 'Sosyal', 'language' => 'Dil']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $items = $devInfo['development'][$key] ?? []; ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($items)): ?>
                                    <div>
                                        <p class="text-xs font-medium text-purple-700 dark:text-purple-400"><?php echo e($label); ?>:</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400"><?php echo e($items[0] ?? ''); ?></p>
                                    </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- Tips -->
                        <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-100 dark:border-amber-900/50">
                            <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-2"><?php echo e(__('messages.age_based_tips')); ?></h5>
                            <ul class="space-y-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['tips']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-start gap-2 text-xs text-gray-600 dark:text-gray-400">
                                    <svg class="w-3.5 h-3.5 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
                                    <?php echo e($tip); ?>

                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- Activities & Warnings -->
                    <div class="px-5 pb-5 grid gap-4 sm:grid-cols-2">
                        <!-- Recommended Activities -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['activities'])): ?>
                        <div class="p-4 rounded-xl bg-violet-50 dark:bg-violet-950/30 border border-violet-100 dark:border-violet-900/50">
                            <h5 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Onerilen Aktiviteler</h5>
                            <div class="flex flex-wrap gap-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['activities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-violet-100 dark:bg-violet-900/50 text-violet-700 dark:text-violet-400"><?php echo e($act); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Warnings -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($devInfo['warnings'])): ?>
                        <div class="p-4 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-100 dark:border-red-900/50">
                            <h5 class="text-sm font-semibold text-red-800 dark:text-red-300 mb-2">Dikkat Edilmesi Gerekenler</h5>
                            <ul class="space-y-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $devInfo['warnings']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-start gap-2 text-xs text-red-700 dark:text-red-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0 mt-1"></span>
                                    <?php echo e($w); ?>

                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Quick Links -->
                    <div class="px-5 pb-5">
                        <div class="flex flex-wrap gap-2">
                            <a href="<?php echo e(route('daily-plan')); ?>" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-indigo-700 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/30 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-950/50 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                Gunluk Plan
                            </a>
                            <a href="<?php echo e(route('development.index')); ?>" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/30 rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-950/50 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                                Gelisim Takvimi
                            </a>
                            <a href="<?php echo e(route('sleep.index')); ?>" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-purple-700 dark:text-purple-400 bg-purple-50 dark:bg-purple-950/30 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-950/50 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                                Uyku Takibi
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Baby Form Modal -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showForm): ?>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-gray-900/50 backdrop-blur-sm overflow-y-auto safe-area-top safe-area-bottom" wire:click.self="$set('showForm', false)">
        <div class="w-full max-w-md my-auto bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-800 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    <?php echo e($editing ? __('messages.edit_baby') : __('messages.add_baby')); ?>

                </h3>
                <button wire:click="$set('showForm', false)" class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form wire:submit="save" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"><?php echo e(__('messages.baby_name')); ?></label>
                    <input type="text" wire:model="name" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="<?php echo e(__('messages.baby_name')); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"><?php echo e(__('messages.birth_date')); ?></label>
                    <input type="date" wire:model="birth_date" max="<?php echo e(date('Y-m-d')); ?>" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"><?php echo e(__('messages.gender')); ?></label>
                    <div class="flex gap-3">
                        <label class="flex-1 flex items-center gap-3 px-4 py-3 rounded-xl border cursor-pointer transition-colors <?php echo e($gender === 'male' ? 'border-blue-500 bg-blue-50 dark:bg-blue-950' : 'border-gray-300 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800'); ?>">
                            <input type="radio" wire:model="gender" value="male" class="sr-only">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e(__('messages.gender_male')); ?></span>
                        </label>
                        <label class="flex-1 flex items-center gap-3 px-4 py-3 rounded-xl border cursor-pointer transition-colors <?php echo e($gender === 'female' ? 'border-pink-500 bg-pink-50 dark:bg-pink-950' : 'border-gray-300 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800'); ?>">
                            <input type="radio" wire:model="gender" value="female" class="sr-only">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300"><?php echo e(__('messages.gender_female')); ?></span>
                        </label>
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" wire:click="$set('showForm', false)" class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-xl transition-colors">
                        <?php echo e(__('messages.cancel')); ?>

                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-colors shadow-sm">
                        <?php echo e($editing ? __('messages.update') : __('messages.create')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/livewire/baby/baby-manager.blade.php ENDPATH**/ ?>