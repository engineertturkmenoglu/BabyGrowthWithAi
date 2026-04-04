<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->babies->count() > 0): ?>
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-3 lg:flex-col lg:gap-0.5 lg:justify-center lg:py-2 lg:px-0 w-full px-3 py-2 text-left rounded-lg bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <?php $selectedBaby = $this->babies->firstWhere('id', $selectedBabyId); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedBaby): ?>
                    <div class="flex items-center justify-center w-8 h-8 rounded-full <?php echo e($selectedBaby->gender === 'female' ? 'bg-pink-100 dark:bg-pink-900 text-pink-600 dark:text-pink-400' : 'bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400'); ?> text-sm font-semibold shrink-0">
                        <?php echo e(substr($selectedBaby->name, 0, 1)); ?>

                    </div>
                    <div class="flex-1 min-w-0 lg:hidden text-left">
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate"><?php echo e($selectedBaby->name); ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($selectedBaby->age_formatted); ?></p>
                    </div>
                <?php else: ?>
                    <span class="text-sm text-gray-500 dark:text-gray-400 lg:hidden"><?php echo e(__('messages.select_baby')); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0 lg:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                </svg>
            </button>

            <div x-show="open" @click.outside="open = false" x-transition
                 class="absolute left-0 lg:left-full lg:ml-1 lg:top-0 right-0 mt-1 lg:mt-0 min-w-[180px] bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-10 overflow-hidden">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $this->babies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baby): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button wire:click="selectBaby(<?php echo e($baby->id); ?>)" @click="open = false"
                            class="flex items-center gap-3 w-full px-3 py-2 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors <?php echo e($selectedBabyId === $baby->id ? 'bg-indigo-50 dark:bg-indigo-950' : ''); ?>">
                        <div class="flex items-center justify-center w-7 h-7 rounded-full <?php echo e($baby->gender === 'female' ? 'bg-pink-100 dark:bg-pink-900 text-pink-600 dark:text-pink-400' : 'bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400'); ?> text-xs font-semibold">
                            <?php echo e(substr($baby->name, 0, 1)); ?>

                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate"><?php echo e($baby->name); ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($baby->age_formatted); ?></p>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedBabyId === $baby->id): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <a href="<?php echo e(route('babies.index')); ?>" title="<?php echo e(__('messages.add_baby')); ?>" class="flex items-center gap-2 lg:justify-center lg:py-2 lg:px-0 px-3 py-2 text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-950 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span class="lg:hidden"><?php echo e(__('messages.add_baby')); ?></span>
        </a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH /var/www/html/resources/views/livewire/baby/baby-selector.blade.php ENDPATH**/ ?>