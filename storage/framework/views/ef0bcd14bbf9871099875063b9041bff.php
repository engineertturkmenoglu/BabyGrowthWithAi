<div>
    <!-- Notification Settings -->
    <div class="mb-6 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Bildirim Tercihleri</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Hangi bildirimleri almak istediginizi secin.</p>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $notificationTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center justify-between px-5 py-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-<?php echo e($info['color']); ?>-100 dark:bg-<?php echo e($info['color']); ?>-900 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-<?php echo e($info['color']); ?>-600 dark:text-<?php echo e($info['color']); ?>-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($info['icon']); ?>" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e($info['label']); ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($info['description']); ?></p>
                    </div>
                </div>
                <button wire:click="toggleSetting('<?php echo e($type); ?>')"
                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors <?php echo e($settings[$type] ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'); ?>">
                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform shadow <?php echo e($settings[$type] ? 'translate-x-6' : 'translate-x-1'); ?>"></span>
                </button>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Recent Notifications -->
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-800">
            <div>
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">Bildirimler</h3>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                <p class="text-xs text-indigo-600 dark:text-indigo-400"><?php echo e($unreadCount); ?> okunmamis bildirim</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
            <button wire:click="markAllRead" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 font-medium">
                Tumunu okundu isaretle
            </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->isEmpty()): ?>
            <div class="p-8 text-center text-gray-500 dark:text-gray-400 text-sm">Henuz bildirim yok.</div>
        <?php else: ?>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-start gap-3 px-5 py-3.5 <?php echo e($notification->read_at ? '' : 'bg-indigo-50/50 dark:bg-indigo-950/20'); ?>">
                    <div class="w-2 h-2 rounded-full mt-2 shrink-0 <?php echo e($notification->read_at ? 'bg-gray-300 dark:bg-gray-600' : 'bg-indigo-500'); ?>"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900 dark:text-white"><?php echo e($notification->data['message'] ?? ''); ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/livewire/settings/notification-settings.blade.php ENDPATH**/ ?>