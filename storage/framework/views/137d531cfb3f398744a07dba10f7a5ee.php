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
     <?php $__env->slot('header', null, []); ?> Gelisim Takvimi <?php $__env->endSlot(); ?>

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
        $currentMonth = $baby ? min($baby->age_in_months, 12) : 0;
        $allMonths = config('development.months', []);
    ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$baby): ?>
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <p class="text-gray-500 dark:text-gray-400 mb-4">Gelisim takvimini gormek icin bebek ekleyin.</p>
            <a href="<?php echo e(route('babies.index')); ?>" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700"><?php echo e(__('messages.add_baby')); ?></a>
        </div>
    <?php else: ?>
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center gap-3 mb-1">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($baby->name); ?> - Gelisim Takvimi</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300"><?php echo e($devInfo['age_short']); ?></span>
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($devInfo['label']); ?> - Ay ay gelisim takibi</p>
        </div>

        <!-- Month Progress Bar -->
        <div class="mb-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-gray-900 dark:text-white">Gelisim Yolculugu</span>
                <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($devInfo['age_short']); ?> / 12 ay</span>
            </div>
            <div class="flex gap-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i <= 12; $i++): ?>
                <div class="flex-1 h-3 rounded-full <?php echo e($i < $currentMonth ? 'bg-emerald-400' : ($i == $currentMonth ? 'bg-indigo-500' : 'bg-gray-200 dark:bg-gray-700')); ?>"></div>
                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="flex justify-between mt-2">
                <span class="text-xs text-gray-400">Dogum</span>
                <span class="text-xs text-gray-400">12 ay</span>
            </div>
        </div>

        <!-- Current Month Detail -->
        <?php $currentData = $allMonths[$currentMonth] ?? []; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($currentData)): ?>
        <div class="mb-6 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl text-white shadow-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold"><?php echo e($currentData['label'] ?? ''); ?></h2>
                    <p class="text-indigo-100 text-sm mt-1">Suanki donem - <?php echo e($devInfo['age_short']); ?></p>
                </div>
                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20 text-2xl font-bold">
                    <?php echo e($currentMonth); ?>

                </div>
            </div>

            <!-- Development Grid -->
            <div class="grid gap-3 sm:grid-cols-2 mt-4">
                <?php
                    $categories = [
                        ['key' => 'motor', 'label' => 'Motor Gelisim', 'emoji' => '💪'],
                        ['key' => 'cognitive', 'label' => 'Bilissel Gelisim', 'emoji' => '🧠'],
                        ['key' => 'social', 'label' => 'Sosyal Gelisim', 'emoji' => '❤️'],
                        ['key' => 'language', 'label' => 'Dil Gelisimi', 'emoji' => '🗣️'],
                    ];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $items = $currentData['development'][$cat['key']] ?? []; ?>
                    <div class="p-4 rounded-xl bg-white/10 backdrop-blur-sm">
                        <h4 class="text-sm font-semibold mb-2"><?php echo e($cat['label']); ?></h4>
                        <ul class="space-y-1.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start gap-2 text-xs text-white/90">
                                <span class="w-1.5 h-1.5 rounded-full bg-white/60 shrink-0 mt-1"></span>
                                <?php echo e($item); ?>

                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </ul>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Milestones -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($currentData['milestones'])): ?>
            <div class="mt-4 p-4 rounded-xl bg-white/10 backdrop-blur-sm">
                <h4 class="text-sm font-semibold mb-3">Hedef Kilometre Taslari</h4>
                <div class="grid gap-2 sm:grid-cols-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $currentData['milestones']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center gap-2 text-xs cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 rounded border-white/30 bg-white/10 text-emerald-400 focus:ring-emerald-400">
                        <span><?php echo e($ms['text']); ?></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- All Months Timeline -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Tum Aylar</h2>
        <div class="space-y-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $allMonths; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $monthIdx => $monthData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $isPast = $monthIdx < $currentMonth;
                $isCurrent = $monthIdx == $currentMonth;
                $isFuture = $monthIdx > $currentMonth;
            ?>
            <div class="bg-white dark:bg-gray-900 rounded-2xl border <?php echo e($isCurrent ? 'border-indigo-300 dark:border-indigo-700 ring-2 ring-indigo-100 dark:ring-indigo-900' : 'border-gray-200 dark:border-gray-800'); ?> shadow-sm overflow-hidden" x-data="{ open: <?php echo e($isCurrent ? 'true' : 'false'); ?> }">
                <!-- Month Header -->
                <button @click="open = !open" class="w-full flex items-center justify-between p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl text-sm font-bold
                            <?php echo e($isPast ? 'bg-emerald-100 dark:bg-emerald-900 text-emerald-600 dark:text-emerald-400' : ($isCurrent ? 'bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400' : 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500')); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPast): ?>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <?php else: ?>
                                <?php echo e($monthIdx); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="text-left">
                            <h3 class="text-sm font-semibold <?php echo e($isFuture ? 'text-gray-400 dark:text-gray-500' : 'text-gray-900 dark:text-white'); ?>"><?php echo e($monthData['label']); ?></h3>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCurrent): ?>
                                <span class="text-xs text-indigo-600 dark:text-indigo-400 font-medium">Suanki donem</span>
                            <?php elseif($isPast): ?>
                                <span class="text-xs text-emerald-600 dark:text-emerald-400">Tamamlandi</span>
                            <?php else: ?>
                                <span class="text-xs text-gray-400 dark:text-gray-500">Yaklasan</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                </button>

                <!-- Month Detail -->
                <div x-show="open" x-collapse>
                    <div class="px-4 pb-4 space-y-4">
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="text-center p-3 rounded-xl bg-indigo-50 dark:bg-indigo-950/30">
                                <p class="text-sm font-bold text-indigo-600 dark:text-indigo-400"><?php echo e($monthData['sleep']['total_hours'] ?? '-'); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">saat uyku</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-amber-50 dark:bg-amber-950/30">
                                <p class="text-sm font-bold text-amber-600 dark:text-amber-400"><?php echo e($monthData['sleep']['nap_count'] ?? '-'); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">gunduz uykusu</p>
                            </div>
                            <div class="text-center p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/30">
                                <p class="text-sm font-bold text-emerald-600 dark:text-emerald-400"><?php echo e(($monthData['sleep']['wake_window_min'] ?? 0)); ?>-<?php echo e(($monthData['sleep']['wake_window_max'] ?? 0)); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">dk uyaniklik</p>
                            </div>
                        </div>

                        <!-- Milestones -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($monthData['milestones'])): ?>
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Kilometre Taslari</h4>
                            <div class="grid gap-2 sm:grid-cols-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $monthData['milestones']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center gap-2 p-2.5 rounded-lg bg-gray-50 dark:bg-gray-800/50 text-xs text-gray-700 dark:text-gray-300">
                                    <?php
                                        $catColor = match($ms['category'] ?? '') {
                                            'motor' => 'blue',
                                            'cognitive' => 'purple',
                                            'social' => 'pink',
                                            'language' => 'amber',
                                            'feeding' => 'orange',
                                            default => 'gray',
                                        };
                                    ?>
                                    <span class="w-2 h-2 rounded-full bg-<?php echo e($catColor); ?>-400 shrink-0"></span>
                                    <?php echo e($ms['text']); ?>

                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Feeding -->
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Beslenme</h4>
                            <div class="p-3 rounded-lg bg-orange-50 dark:bg-orange-950/30 border border-orange-100 dark:border-orange-900/50">
                                <p class="text-xs font-medium text-orange-800 dark:text-orange-300"><?php echo e($monthData['feeding']['type'] ?? ''); ?></p>
                                <p class="text-xs text-orange-700 dark:text-orange-400 mt-1"><?php echo e($monthData['feeding']['frequency'] ?? ''); ?></p>
                                <p class="text-xs text-orange-600 dark:text-orange-500 mt-1"><?php echo e($monthData['feeding']['notes'] ?? ''); ?></p>
                            </div>
                        </div>

                        <!-- Activities -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($monthData['activities'])): ?>
                        <div>
                            <h4 class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Aktiviteler</h4>
                            <div class="flex flex-wrap gap-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $monthData['activities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs bg-violet-50 dark:bg-violet-950/30 text-violet-700 dark:text-violet-400 border border-violet-100 dark:border-violet-900/50"><?php echo e($act); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Warnings -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($monthData['warnings'])): ?>
                        <div>
                            <h4 class="text-xs font-semibold text-red-700 dark:text-red-300 mb-2 uppercase tracking-wider">Dikkat</h4>
                            <div class="flex flex-wrap gap-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $monthData['warnings']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 border border-red-100 dark:border-red-900/50"><?php echo e($w); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Doctor Visits -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($monthData['doctor_visits'])): ?>
                        <div>
                            <h4 class="text-xs font-semibold text-blue-700 dark:text-blue-300 mb-2 uppercase tracking-wider">Doktor & Asilar</h4>
                            <div class="space-y-1.5">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $monthData['doctor_visits']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center gap-2 text-xs text-blue-700 dark:text-blue-400">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                                    <?php echo e($v); ?>

                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Tips -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($monthData['tips'])): ?>
                        <div class="p-3 rounded-lg bg-amber-50 dark:bg-amber-950/30 border border-amber-100 dark:border-amber-900/50">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $monthData['tips']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p class="text-xs text-amber-700 dark:text-amber-400 <?php echo e(!$loop->last ? 'mb-1.5' : ''); ?>">• <?php echo e($tip); ?></p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/pages/development.blade.php ENDPATH**/ ?>