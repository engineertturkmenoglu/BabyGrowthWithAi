<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$baby): ?>
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">Lutfen once bir bebek ekleyin.</p>
        </div>
    <?php else: ?>
        <!-- Header Stats -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($analytics && $analytics['total_questions'] > 0): ?>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($analytics['total_questions']); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Toplam Soru</p>
            </div>
            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e(count($analytics['category_distribution'])); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Farkli Konu</p>
            </div>
            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                <?php
                    $highConcernCount = ($analytics['concern_distribution'][3] ?? 0) + ($analytics['concern_distribution'][4] ?? 0) + ($analytics['concern_distribution'][5] ?? 0);
                ?>
                <p class="text-2xl font-bold <?php echo e($highConcernCount > 0 ? 'text-amber-600' : 'text-emerald-600'); ?>"><?php echo e($highConcernCount); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Endise Konusu</p>
            </div>
            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                <?php $topCategory = array_key_first($analytics['category_distribution']); ?>
                <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                    <?php echo e(['sleep' => 'Uyku', 'feeding' => 'Beslenme', 'health' => 'Saglik', 'development' => 'Gelisim', 'behavior' => 'Davranis', 'crying' => 'Aglama', 'growth' => 'Buyume', 'general' => 'Genel'][$topCategory] ?? '-'); ?>

                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">En Cok Sorulan</p>
            </div>
        </div>

        <!-- Category Distribution Chart (visual bars) -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Konu Dagilimi</h3>
            </div>
            <div class="p-5">
                <?php
                    $categoryLabels = [
                        'sleep' => ['label' => 'Uyku', 'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z', 'color' => 'indigo'],
                        'feeding' => ['label' => 'Beslenme', 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z', 'color' => 'pink'],
                        'health' => ['label' => 'Saglik', 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z', 'color' => 'red'],
                        'development' => ['label' => 'Gelisim', 'icon' => 'M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5', 'color' => 'emerald'],
                        'behavior' => ['label' => 'Davranis', 'icon' => 'M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z', 'color' => 'amber'],
                        'crying' => ['label' => 'Aglama', 'icon' => 'M15.182 16.318A4.486 4.486 0 0012.016 15a4.486 4.486 0 00-3.198 1.318M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z', 'color' => 'orange'],
                        'growth' => ['label' => 'Buyume', 'icon' => 'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941', 'color' => 'blue'],
                        'general' => ['label' => 'Genel', 'icon' => 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z', 'color' => 'gray'],
                    ];
                    $maxVal = max(array_values($analytics['category_distribution']));
                ?>
                <div class="space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $analytics['category_distribution']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $info = $categoryLabels[$cat] ?? ['label' => $cat, 'icon' => '', 'color' => 'gray'];
                        $pct = $maxVal > 0 ? round(($count / $maxVal) * 100) : 0;
                    ?>
                    <div class="flex items-center gap-3">
                        <div class="w-24 flex items-center gap-2">
                            <svg class="w-4 h-4 text-<?php echo e($info['color']); ?>-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($info['icon']); ?>" /></svg>
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap"><?php echo e($info['label']); ?></span>
                        </div>
                        <div class="flex-1 h-6 bg-gray-100 dark:bg-gray-800 rounded-lg overflow-hidden">
                            <div class="h-full bg-<?php echo e($info['color']); ?>-500 rounded-lg flex items-center justify-end pr-2 transition-all" style="width: <?php echo e($pct); ?>%">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pct > 15): ?>
                                <span class="text-[10px] font-bold text-white"><?php echo e($count); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pct <= 15): ?>
                        <span class="text-xs text-gray-500 dark:text-gray-400 w-6 text-right"><?php echo e($count); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Popular Tags -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($analytics['top_tags'])): ?>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Anahtar Kelimeler & Etiketler</h3>
            </div>
            <div class="p-5 flex flex-wrap gap-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $analytics['top_tags']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-violet-50 dark:bg-violet-900/20 text-violet-700 dark:text-violet-300 rounded-xl text-xs font-medium border border-violet-200 dark:border-violet-800">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5l-3.9 19.5m-2.1-19.5l-3.9 19.5" /></svg>
                    <?php echo e(str_replace('_', ' ', $tag)); ?>

                    <span class="inline-flex items-center justify-center w-4 h-4 text-[9px] bg-violet-200 dark:bg-violet-800 text-violet-800 dark:text-violet-200 rounded-full"><?php echo e($count); ?></span>
                </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Filter & List -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Soru Gecmisi</h3>
                    <div class="flex gap-2 flex-wrap">
                        <!-- Category filter -->
                        <div class="flex gap-1 overflow-x-auto">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['all' => 'Tumu', 'sleep' => 'Uyku', 'feeding' => 'Beslenme', 'health' => 'Saglik', 'development' => 'Gelisim', 'behavior' => 'Davranis', 'growth' => 'Buyume']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button wire:click="setCategory('<?php echo e($cat); ?>')"
                                class="px-2.5 py-1 text-xs font-medium rounded-lg transition-colors whitespace-nowrap <?php echo e($filterCategory === $cat ? 'bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'); ?>">
                                <?php echo e($label); ?>

                            </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <!-- Days filter -->
                        <div class="flex gap-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [7 => '7g', 14 => '14g', 30 => '30g', 90 => '90g']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button wire:click="setDays(<?php echo e($d); ?>)"
                                class="px-2 py-1 text-xs font-medium rounded transition-colors <?php echo e($filterDays === $d ? 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'); ?>">
                                <?php echo e($label); ?>

                            </button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $insights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $catColor = match($insight->category) {
                        'sleep' => 'indigo', 'feeding' => 'pink', 'health' => 'red',
                        'development' => 'emerald', 'behavior' => 'amber', 'crying' => 'orange',
                        'growth' => 'blue', default => 'gray',
                    };
                    $concernBg = match(true) {
                        $insight->concern_level >= 4 => 'bg-red-50 dark:bg-red-950/10',
                        $insight->concern_level === 3 => 'bg-amber-50 dark:bg-amber-950/10',
                        default => '',
                    };
                ?>
                <div class="px-5 py-4 <?php echo e($concernBg); ?>">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2 py-0.5 bg-<?php echo e($catColor); ?>-100 dark:bg-<?php echo e($catColor); ?>-900/30 text-<?php echo e($catColor); ?>-700 dark:text-<?php echo e($catColor); ?>-300 rounded text-[10px] font-semibold uppercase tracking-wide">
                                <?php echo e($insight->getCategoryLabel()); ?>

                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insight->subcategory): ?>
                            <span class="text-[10px] text-gray-400 dark:text-gray-500"><?php echo e(str_replace('_', ' ', $insight->subcategory)); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insight->concern_level >= 3): ?>
                            <span class="inline-flex items-center gap-0.5 text-[10px] font-medium <?php echo e($insight->concern_level >= 4 ? 'text-red-600 dark:text-red-400' : 'text-amber-600 dark:text-amber-400'); ?>">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                                <?php echo e($insight->getConcernLabel()); ?>

                            </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <span class="text-[10px] text-gray-400 dark:text-gray-500 whitespace-nowrap"><?php echo e($insight->created_at->diffForHumans()); ?></span>
                    </div>
                    <p class="text-sm text-gray-900 dark:text-white mb-1"><?php echo e($insight->question_summary); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insight->ai_recommendation): ?>
                    <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2"><?php echo e(\Str::limit($insight->ai_recommendation, 200)); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insight->tags && count($insight->tags) > 1): ?>
                    <div class="flex flex-wrap gap-1 mt-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = array_slice($insight->tags, 1, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="text-[10px] px-1.5 py-0.5 bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 rounded">#<?php echo e(str_replace('_', ' ', $tag)); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-12">
                    <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Henuz AI Koca soru sorulmamis.</p>
                    <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">AI Koca sorular sordukca burada analiz verileri gorunecek.</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insights instanceof \Illuminate\Pagination\LengthAwarePaginator && $insights->hasPages()): ?>
            <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-800">
                <?php echo e($insights->links()); ?>

            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/livewire/insights/ai-insights-dashboard.blade.php ENDPATH**/ ?>