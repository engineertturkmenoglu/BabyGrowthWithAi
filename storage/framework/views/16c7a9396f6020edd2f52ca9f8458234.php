<?php if (! $__env->hasRenderedOnce('e0c50a96-e1f2-4e11-a450-1d701a38a002')): $__env->markAsRenderedOnce('e0c50a96-e1f2-4e11-a450-1d701a38a002'); ?>
<style>
    /* Dashboard ile aynı alt bar stilleri */
    .grad-hero {
        background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%);
    }

    .bottom-nav-glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .notif-toggle-wrap {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
    }

    .notif-toggle-input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
    }

    .notif-toggle {
        width: 48px;
        height: 28px;
        padding: 0 4px;
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        border: 1px solid rgba(0, 0, 0, 0.08);
        background: #d1d5db;
        transition: background-color 0.2s ease;
    }

    .notif-toggle-knob {
        width: 20px;
        height: 20px;
        border-radius: 9999px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.18);
        transform: translateX(0);
        transition: transform 0.2s ease;
    }

    .notif-toggle-input:checked + .notif-toggle {
        background: #f97316;
    }

    .notif-toggle-input:checked + .notif-toggle .notif-toggle-knob {
        transform: translateX(20px);
    }

    .notif-toggle-input:focus-visible + .notif-toggle {
        outline: 3px solid rgba(249, 115, 22, 0.35);
        outline-offset: 2px;
    }
</style>
<?php endif; ?>

<?php
    $iconStyles = [
        'purple' => 'bg-violet-100 text-violet-600 dark:bg-violet-900/40 dark:text-violet-300',
        'green' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-300',
        'pink' => 'bg-pink-100 text-pink-600 dark:bg-pink-900/40 dark:text-pink-300',
        'blue' => 'bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-300',
        'amber' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/40 dark:text-amber-300',
        'emerald' => 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-300',
        'orange' => 'bg-orange-100 text-orange-600 dark:bg-orange-900/40 dark:text-orange-300',
        'gray' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300',
    ];
?>

<div>
    <div class="max-w-md mx-auto space-y-6 pb-24">
        <section class="grad-hero p-5 rounded-3xl shadow-lg shadow-violet-200/60">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-xs font-semibold uppercase tracking-wider">Bildirim Merkezi</p>
                    <h2 class="text-white text-xl font-extrabold">Bildirim Ayarlari</h2>
                </div>
                <div class="px-3 py-1 rounded-full bg-white/20 text-white text-xs font-bold">
                    <?php echo e($unreadCount); ?> okunmamis
                </div>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest px-1">Bildirim Tercihleri</h3>

            <div class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-200 dark:border-gray-800 shadow-sm p-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $notificationTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $enabled = !empty($settings[$type]); ?>
                    <label
                        wire:key="notif-setting-<?php echo e($type); ?>"
                        class="w-full flex items-center gap-3 px-3 py-3 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors text-left cursor-pointer select-none"
                    >
                        <div class="w-11 h-11 rounded-2xl flex items-center justify-center <?php echo e($iconStyles[$meta['color']] ?? $iconStyles['gray']); ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($meta['icon']); ?>" />
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-800 dark:text-gray-100 truncate"><?php echo e($meta['label']); ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-snug"><?php echo e($meta['description']); ?></p>
                        </div>

                        <span class="notif-toggle-wrap">
                            <input
                                type="checkbox"
                                class="notif-toggle-input"
                                wire:model.live="settings.<?php echo e($type); ?>"
                                <?php if($enabled): echo 'checked'; endif; ?>
                            >
                            <span class="notif-toggle" aria-hidden="true">
                                <span class="notif-toggle-knob"></span>
                            </span>
                        </span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        <section class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">Son Bildirimler</h3>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                    <button
                        type="button"
                        wire:click="markAllRead"
                        class="text-[11px] font-extrabold text-orange-500 hover:text-orange-600"
                    >
                        Tumunu Okundu Isaretle
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->isEmpty()): ?>
                <div class="bg-white dark:bg-gray-900 rounded-3xl border border-gray-200 dark:border-gray-800 shadow-sm p-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Henuz bildirim bulunmuyor.</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isUnread = is_null($notification->read_at);
                            $title = $notification->data['title'] ?? \Illuminate\Support\Str::headline(class_basename($notification->type));
                            $body = $notification->data['message'] ?? ($notification->data['body'] ?? null);
                        ?>
                        <div class="bg-white dark:bg-gray-900 rounded-3xl border <?php echo e($isUnread ? 'border-orange-200 dark:border-orange-900/50' : 'border-gray-200 dark:border-gray-800'); ?> shadow-sm p-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center <?php echo e($isUnread ? 'bg-orange-100 text-orange-600 dark:bg-orange-900/40 dark:text-orange-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-300'); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                    </svg>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-bold text-gray-800 dark:text-gray-100 truncate"><?php echo e($title); ?></p>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isUnread): ?>
                                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($body): ?>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><?php echo e($body); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <p class="text-[11px] text-gray-400 mt-1"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    </div>

</div><?php /**PATH /var/www/html/resources/views/livewire/settings/notification-settings.blade.php ENDPATH**/ ?>