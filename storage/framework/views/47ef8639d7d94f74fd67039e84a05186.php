<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$baby): ?>
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">Lutfen once bir bebek ekleyin.</p>
        </div>
    <?php else: ?>
        <!-- Summary Stats -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 text-center">
                <p class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e($emergedCount); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Cikan Dis</p>
            </div>
            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 text-center">
                <p class="text-3xl font-bold text-amber-600 dark:text-amber-400"><?php echo e($expectedNow); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Beklenen</p>
            </div>
            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 text-center">
                <p class="text-3xl font-bold text-gray-400"><?php echo e($totalTeeth - $emergedCount); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kalan</p>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mb-6 p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Dis Gelisimi</span>
                <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($emergedCount); ?>/<?php echo e($totalTeeth); ?></span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                <?php $progress = $totalTeeth > 0 ? ($emergedCount / $totalTeeth) * 100 : 0; ?>
                <div class="h-full rounded-full bg-gradient-to-r from-pink-400 to-pink-600 transition-all" style="width: <?php echo e($progress); ?>%"></div>
            </div>
        </div>

        <!-- Upper Teeth -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm mb-4">
            <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Ust Cene</h3>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $upperTeeth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tooth): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    if ($tooth['emerged']) {
                        $rowBg = '#f0fdf4'; $iconBg = '#22c55e'; $iconColor = 'white';
                    } elseif ($tooth['is_expected']) {
                        $rowBg = '#fffbeb'; $iconBg = '#fbbf24'; $iconColor = 'white';
                    } elseif ($tooth['is_late']) {
                        $rowBg = '#fef2f2'; $iconBg = '#f87171'; $iconColor = 'white';
                    } else {
                        $rowBg = 'transparent'; $iconBg = '#f3f4f6'; $iconColor = '#9ca3af';
                    }
                ?>
                <button wire:click="toggleTooth('<?php echo e($tooth['position']); ?>', '<?php echo e($tooth['name']); ?>')"
                    style="background-color: <?php echo e($rowBg); ?>;"
                    class="flex items-center gap-3 w-full px-5 py-3 text-left hover:opacity-80 transition-opacity">
                    
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0" style="background-color: <?php echo e($iconBg); ?>;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tooth['emerged']): ?>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="<?php echo e($iconColor); ?>" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <?php elseif($tooth['is_expected']): ?>
                            <span class="text-sm">🦷</span>
                        <?php elseif($tooth['is_late']): ?>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="<?php echo e($iconColor); ?>" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
                        <?php else: ?>
                            <span class="text-xs" style="color: <?php echo e($iconColor); ?>;">🦷</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium" style="color: <?php echo e($tooth['emerged'] ? '#15803d' : '#111827'); ?>;"><?php echo e($tooth['name']); ?></p>
                        <p class="text-xs" style="color: <?php echo e($tooth['emerged'] ? '#16a34a' : '#9ca3af'); ?>;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tooth['emerged'] && $tooth['emerged_date']): ?>
                                <?php echo e(\Carbon\Carbon::parse($tooth['emerged_date'])->format('d.m.Y')); ?> tarihinde cikti
                            <?php else: ?>
                                <?php echo e($tooth['range_start']); ?>-<?php echo e($tooth['range_end']); ?> ay arasi beklenir
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                    
                    <div class="shrink-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tooth['emerged']): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #dcfce7; color: #15803d;">Cikti</span>
                        <?php elseif($tooth['is_expected']): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fef3c7; color: #92400e;">
                                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #f59e0b;"></span>
                                Bekleniyor
                            </span>
                        <?php elseif($tooth['is_late']): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fee2e2; color: #dc2626;">Gecikti</span>
                        <?php else: ?>
                            <span class="text-[10px] font-medium" style="color: #d1d5db;"><?php echo e($tooth['avg_month']); ?>. ay</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Lower Teeth -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm mb-6">
            <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Alt Cene</h3>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $lowerTeeth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tooth): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    if ($tooth['emerged']) {
                        $rowBg = '#f0fdf4'; $iconBg = '#22c55e'; $iconColor = 'white';
                    } elseif ($tooth['is_expected']) {
                        $rowBg = '#fffbeb'; $iconBg = '#fbbf24'; $iconColor = 'white';
                    } elseif ($tooth['is_late']) {
                        $rowBg = '#fef2f2'; $iconBg = '#f87171'; $iconColor = 'white';
                    } else {
                        $rowBg = 'transparent'; $iconBg = '#f3f4f6'; $iconColor = '#9ca3af';
                    }
                ?>
                <button wire:click="toggleTooth('<?php echo e($tooth['position']); ?>', '<?php echo e($tooth['name']); ?>')"
                    style="background-color: <?php echo e($rowBg); ?>;"
                    class="flex items-center gap-3 w-full px-5 py-3 text-left hover:opacity-80 transition-opacity">
                    
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0" style="background-color: <?php echo e($iconBg); ?>;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tooth['emerged']): ?>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="<?php echo e($iconColor); ?>" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <?php elseif($tooth['is_expected']): ?>
                            <span class="text-sm">🦷</span>
                        <?php elseif($tooth['is_late']): ?>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="<?php echo e($iconColor); ?>" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg>
                        <?php else: ?>
                            <span class="text-xs" style="color: <?php echo e($iconColor); ?>;">🦷</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium" style="color: <?php echo e($tooth['emerged'] ? '#15803d' : '#111827'); ?>;"><?php echo e($tooth['name']); ?></p>
                        <p class="text-xs" style="color: <?php echo e($tooth['emerged'] ? '#16a34a' : '#9ca3af'); ?>;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tooth['emerged'] && $tooth['emerged_date']): ?>
                                <?php echo e(\Carbon\Carbon::parse($tooth['emerged_date'])->format('d.m.Y')); ?> tarihinde cikti
                            <?php else: ?>
                                <?php echo e($tooth['range_start']); ?>-<?php echo e($tooth['range_end']); ?> ay arasi beklenir
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                    
                    <div class="shrink-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tooth['emerged']): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #dcfce7; color: #15803d;">Cikti</span>
                        <?php elseif($tooth['is_expected']): ?>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fef3c7; color: #92400e;">
                                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #f59e0b;"></span>
                                Bekleniyor
                            </span>
                        <?php elseif($tooth['is_late']): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold" style="background-color: #fee2e2; color: #dc2626;">Gecikti</span>
                        <?php else: ?>
                            <span class="text-[10px] font-medium" style="color: #d1d5db;"><?php echo e($tooth['avg_month']); ?>. ay</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Info Card -->
        <div class="p-5 bg-gradient-to-r from-pink-50 to-rose-50 dark:from-pink-950/20 dark:to-rose-950/20 rounded-2xl border border-pink-200 dark:border-pink-800">
            <div class="flex items-start gap-3">
                <span class="text-2xl">💡</span>
                <div>
                    <h4 class="text-sm font-semibold text-pink-800 dark:text-pink-300 mb-2">Dis Cikarma Belirtileri</h4>
                    <ul class="space-y-1 text-xs text-pink-700 dark:text-pink-400">
                        <li>• Asiri salya akisi ve agza elini gotorme</li>
                        <li>• Huzursuzluk, aglama ve uyku bozuklugu</li>
                        <li>• Dis etlerinde sislik ve kizariklik</li>
                        <li>• Isirma istegi ve beslenme sorunlari</li>
                        <li>• Hafif ates (38°C altinda normal)</li>
                    </ul>
                    <p class="text-xs text-pink-600 dark:text-pink-400 mt-2 font-medium">Dis uzerine tiklayin cikmis olarak isaretleyin.</p>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/livewire/teething/teething-tracker.blade.php ENDPATH**/ ?>