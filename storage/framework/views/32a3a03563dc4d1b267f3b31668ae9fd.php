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
     <?php $__env->slot('header', null, []); ?> <?php echo e(__('messages.pricing')); ?> <?php $__env->endSlot(); ?>

    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white"><?php echo e(__('messages.pricing')); ?></h2>
            <p class="mt-2 text-gray-500 dark:text-gray-400"><?php echo e(__('messages.ai_coach_subtitle')); ?></p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <!-- Free Plan -->
            <div class="relative p-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo e(__('messages.free_plan')); ?></h3>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">$0</p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <?php echo e(__('messages.sleep_records')); ?>

                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <?php echo e(__('messages.wake_window')); ?>

                    </li>
                    <li class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        AI Coach - 3 msg/day
                    </li>
                </ul>
            </div>

            <!-- Premium Plan -->
            <div class="relative p-6 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl text-white shadow-xl shadow-indigo-500/25">
                <div class="absolute -top-3 right-6 px-3 py-1 text-xs font-semibold bg-amber-400 text-amber-900 rounded-full">Popular</div>
                <h3 class="text-lg font-semibold"><?php echo e(__('messages.premium_plan')); ?></h3>
                <p class="mt-2 text-3xl font-bold">$4.99<span class="text-base font-normal text-indigo-200"><?php echo e(__('messages.per_month')); ?></span></p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <?php echo e(__('messages.ai_coach')); ?> - Unlimited
                    </li>
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <?php echo e(__('messages.white_noise')); ?> - All sounds
                    </li>
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        <?php echo e(__('messages.sweet_spot')); ?> Notifications
                    </li>
                    <li class="flex items-center gap-2 text-sm text-indigo-100">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Advanced Charts & Reports
                    </li>
                </ul>
                <button class="w-full mt-6 px-4 py-3 text-sm font-semibold bg-white text-indigo-600 rounded-xl hover:bg-indigo-50 transition-colors">
                    <?php echo e(__('messages.subscribe')); ?>

                </button>
            </div>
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
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/pages/pricing.blade.php ENDPATH**/ ?>