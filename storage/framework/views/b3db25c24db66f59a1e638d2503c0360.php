<div x-data="whiteNoisePlayer()" @white-noise-play.window="play($event.detail.filePath)" @white-noise-stop.window="stop()" @white-noise-pause.window="pause()" @white-noise-resume.window="resume()" @white-noise-volume.window="setVolume($event.detail.volume)">
    <div class="max-w-4xl">

        <!-- Info Banner -->
        <div class="mb-6 p-5 bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-950/30 dark:to-teal-950/30 rounded-2xl border border-emerald-200 dark:border-emerald-800">
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                <div>
                    <p class="text-sm font-medium text-emerald-800 dark:text-emerald-300">Beyaz gürültü bebekleri sakinleştirir</p>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-0.5">Anne karnındaki seslere benzer frekanslarda ses üreterek bebeğin rahatlamasını sağlar. Ses seviyesini 50-60 dB'de tutun.</p>
                </div>
            </div>
        </div>

        <!-- Now Playing Bar -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentTrack): ?>
        <div class="mb-6 p-5 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl text-white shadow-lg shadow-indigo-500/25">
            <div class="flex items-center gap-4">
                <button wire:click="togglePlay" class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20 hover:bg-white/30 transition-colors">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPlaying): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                        </svg>
                    <?php else: ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </button>
                <div class="flex-1 min-w-0">
                    <p class="text-lg font-semibold truncate"><?php echo e(__('messages.now_playing')); ?></p>
                    <p class="text-sm text-indigo-100"><?php echo e($currentTrack->name); ?></p>
                </div>
                <button wire:click="stop" class="p-2 text-white/70 hover:text-white hover:bg-white/10 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 6h12v12H6z"/>
                    </svg>
                </button>
            </div>

            <!-- Volume -->
            <div class="flex items-center gap-3 mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                </svg>
                <input type="range" wire:change="setVolume($event.target.value)" value="<?php echo e($volume); ?>" min="0" max="100" class="flex-1 h-2 rounded-full appearance-none bg-white/30 accent-white">
                <span class="text-sm text-white/70 w-8 text-right"><?php echo e($volume); ?>%</span>
            </div>

            <!-- Timer -->
            <div class="flex items-center gap-2 mt-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="text-xs text-white/70"><?php echo e(__('messages.timer')); ?>:</span>
                <div class="flex gap-1.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [0, 15, 30, 45, 60]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $min): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button @click="setTimer(<?php echo e($min); ?>)"
                                class="px-2.5 py-1 text-xs font-medium rounded-lg transition-colors"
                                :class="timerMinutes === <?php echo e($min); ?> ? 'bg-white text-indigo-600' : 'bg-white/20 text-white hover:bg-white/30'">
                            <?php echo e($min === 0 ? __('messages.timer_off') : $min . 'dk'); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <span x-show="timerMinutes > 0 && timerRemaining > 0" class="ml-auto text-xs text-white/70">
                    <span x-text="Math.floor(timerRemaining / 60)"></span>:<span x-text="String(timerRemaining % 60).padStart(2, '0')"></span>
                </span>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Tracks Grid -->
        <div class="space-y-4">
            <!-- Free Sounds -->
            <div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3"><?php echo e(__('messages.free_sounds')); ?></h3>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $tracks->where('is_premium', false); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="relative p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-all cursor-pointer group <?php echo e($currentTrackId === $track->id ? 'ring-2 ring-indigo-500 border-indigo-300 dark:border-indigo-700' : ''); ?>"
                             wire:click="play(<?php echo e($track->id); ?>)">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 group-hover:bg-indigo-100 dark:group-hover:bg-indigo-900 transition-colors <?php echo e($currentTrackId === $track->id ? '!bg-indigo-100 dark:!bg-indigo-900' : ''); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($track->icon):
                                        case ('cloud-rain'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 <?php echo e($currentTrackId === $track->id ? '!text-indigo-600 dark:!text-indigo-400' : ''); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" /></svg>
                                            <?php break; ?>
                                        <?php case ('wind'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 <?php echo e($currentTrackId === $track->id ? '!text-indigo-600 dark:!text-indigo-400' : ''); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>
                                            <?php break; ?>
                                        <?php case ('heart-pulse'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 <?php echo e($currentTrackId === $track->id ? '!text-indigo-600 dark:!text-indigo-400' : ''); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 <?php echo e($currentTrackId === $track->id ? '!text-indigo-600 dark:!text-indigo-400' : ''); ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" /></svg>
                                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e($track->name); ?></p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentTrackId === $track->id && $isPlaying): ?>
                                        <div class="flex items-center gap-0.5 mt-1">
                                            <div class="w-1 h-3 bg-indigo-500 rounded-full animate-pulse"></div>
                                            <div class="w-1 h-4 bg-indigo-500 rounded-full animate-pulse" style="animation-delay: 150ms"></div>
                                            <div class="w-1 h-2 bg-indigo-500 rounded-full animate-pulse" style="animation-delay: 300ms"></div>
                                            <div class="w-1 h-5 bg-indigo-500 rounded-full animate-pulse" style="animation-delay: 100ms"></div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <!-- Premium Sounds -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tracks->where('is_premium', true)->count() > 0): ?>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <?php echo e(__('messages.premium_sounds')); ?>

                    <span class="px-2 py-0.5 text-xs font-semibold bg-gradient-to-r from-amber-400 to-orange-500 text-white rounded-full">PRO</span>
                </h3>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $tracks->where('is_premium', true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="relative p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm hover:shadow-md transition-all cursor-pointer group opacity-75 hover:opacity-100 <?php echo e($currentTrackId === $track->id ? 'ring-2 ring-indigo-500' : ''); ?>"
                             wire:click="play(<?php echo e($track->id); ?>)">
                            <div class="absolute top-3 right-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1l3.22 6.636 7.28 1.056-5.25 5.18 1.24 7.328L12 17.77l-6.49 3.43 1.24-7.328-5.25-5.18 7.28-1.056z"/></svg>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z" /></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white"><?php echo e($track->name); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

    <?php
        $__scriptKey = '3988424082-0';
        ob_start();
    ?>
<script>
    Alpine.data('whiteNoisePlayer', () => ({
        audio: null,
        timerMinutes: 0,
        timerRemaining: 0,
        timerInterval: null,

        play(filePath) {
            this.stop();
            this.audio = new Audio(filePath);
            this.audio.loop = true;
            this.audio.volume = window.Livewire.find('<?php echo e($_instance->getId()); ?>').volume / 100;
            this.audio.play().catch(e => console.log('Audio play failed:', e));
        },

        stop() {
            if (this.audio) {
                this.audio.pause();
                this.audio.currentTime = 0;
                this.audio = null;
            }
            this.clearTimer();
        },

        pause() {
            if (this.audio) {
                this.audio.pause();
            }
        },

        resume() {
            if (this.audio) {
                this.audio.play().catch(e => console.log('Audio resume failed:', e));
            }
        },

        setVolume(vol) {
            if (this.audio) {
                this.audio.volume = vol;
            }
        },

        setTimer(minutes) {
            this.clearTimer();
            this.timerMinutes = minutes;
            if (minutes > 0) {
                this.timerRemaining = minutes * 60;
                this.timerInterval = setInterval(() => {
                    this.timerRemaining--;
                    if (this.timerRemaining <= 0) {
                        this.clearTimer();
                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('stop');
                    }
                }, 1000);
            }
        },

        clearTimer() {
            if (this.timerInterval) {
                clearInterval(this.timerInterval);
                this.timerInterval = null;
            }
            this.timerMinutes = 0;
            this.timerRemaining = 0;
        }
    }));
</script>
    <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?><?php /**PATH /var/www/html/resources/views/livewire/white-noise/player.blade.php ENDPATH**/ ?>