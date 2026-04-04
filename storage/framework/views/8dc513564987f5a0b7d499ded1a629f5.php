<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$baby): ?>
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">Lutfen once bir bebek ekleyin.</p>
        </div>
    <?php else: ?>
        <!-- Weekly Summary Cards -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($weeklySummary): ?>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <?php
                $summaryItems = [
                    ['key' => 'sleep', 'label' => 'Haftalik Uyku', 'unit' => 'saat', 'icon' => 'M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z', 'color' => 'indigo'],
                    ['key' => 'feeding', 'label' => 'Haftalik Beslenme', 'unit' => 'sefer', 'icon' => 'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z', 'color' => 'pink'],
                    ['key' => 'diaper', 'label' => 'Haftalik Bez', 'unit' => 'adet', 'icon' => 'M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z', 'color' => 'blue'],
                ];
            ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $summaryItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $data = $weeklySummary[$item['key']]; ?>
            <div class="p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-<?php echo e($item['color']); ?>-100 dark:bg-<?php echo e($item['color']); ?>-900 flex items-center justify-center">
                            <svg class="w-4 h-4 text-<?php echo e($item['color']); ?>-600 dark:text-<?php echo e($item['color']); ?>-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($item['icon']); ?>" /></svg>
                        </div>
                        <span class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($item['label']); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['change'] != 0): ?>
                    <span class="text-xs font-medium <?php echo e($data['change'] > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'); ?>">
                        <?php echo e($data['change'] > 0 ? '+' : ''); ?><?php echo e($data['change']); ?>%
                    </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo e($data['this_week']); ?> <span class="text-sm font-normal text-gray-400"><?php echo e($item['unit']); ?></span></p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Gecen hafta: <?php echo e($data['last_week']); ?> <?php echo e($item['unit']); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Growth Summary -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($growthSummary): ?>
        <div class="mb-6 p-5 bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-950/30 dark:to-teal-950/30 rounded-2xl border border-emerald-200 dark:border-emerald-800">
            <h3 class="text-sm font-semibold text-emerald-800 dark:text-emerald-300 mb-3">Son Buyume Olcumu (<?php echo e($growthSummary['date']); ?>)</h3>
            <div class="grid grid-cols-3 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($growthSummary['weight'])): ?>
                <div>
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($growthSummary['weight']['value']); ?> kg</p>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400"><?php echo e($growthSummary['weight']['percentile']); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($growthSummary['height'])): ?>
                <div>
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($growthSummary['height']['value']); ?> cm</p>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400"><?php echo e($growthSummary['height']['percentile']); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($growthSummary['head'])): ?>
                <div>
                    <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo e($growthSummary['head']['value']); ?> cm</p>
                    <p class="text-xs text-emerald-600 dark:text-emerald-400"><?php echo e($growthSummary['head']['percentile']); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Chart Section -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex gap-2 overflow-x-auto">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['sleep' => 'Uyku', 'feeding' => 'Beslenme', 'diaper' => 'Bez', 'temperature' => 'Ates']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chart => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button wire:click="setChart('<?php echo e($chart); ?>')"
                            class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap <?php echo e($activeChart === $chart ? 'bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'); ?>">
                            <?php echo e($label); ?>

                        </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeChart !== 'temperature'): ?>
                    <div class="flex gap-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [7 => '7g', 14 => '14g', 30 => '30g']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button wire:click="setDays(<?php echo e($d); ?>)"
                            class="px-2.5 py-1 text-xs font-medium rounded transition-colors <?php echo e($days === $d ? 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'); ?>">
                            <?php echo e($label); ?>

                        </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <div class="p-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($chartData && !empty($chartData['labels'])): ?>
                <div class="w-full min-w-0 max-w-full h-[250px] sm:h-[300px]"
                     x-data="analyticsChart()"
                     x-init="initChart(<?php echo \Illuminate\Support\Js::from($chartData)->toHtml() ?>, '<?php echo e($activeChart); ?>')"
                     wire:key="analytics-chart-<?php echo e($activeChart); ?>-<?php echo e($days); ?>">
                    <canvas x-ref="analyticsCanvas"></canvas>
                </div>
                <!-- Legend -->
                <div class="mt-3 flex flex-wrap gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chartData['datasets']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ds): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                        <span class="w-3 h-3 rounded-full" style="background: <?php echo e($ds['color']); ?>"></span>
                        <?php echo e($ds['label']); ?>

                    </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-12 text-gray-500 dark:text-gray-400 text-sm">
                    Bu donem icin veri yok.
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- AI Insights Section -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aiAnalytics && $aiAnalytics['total_questions'] > 0): ?>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm mb-6">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">AI Koc Analizi</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Son <?php echo e($days); ?> gunde <?php echo e($aiAnalytics['total_questions']); ?> soru soruldu</p>
                    </div>
                </div>
            </div>
            <div class="p-5">
                <!-- Category Distribution -->
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">En Cok Sorulan Konular</h4>
                    <div class="space-y-2">
                        <?php
                            $categoryColors = [
                                'sleep' => ['bg' => 'bg-indigo-500', 'light' => 'bg-indigo-100 dark:bg-indigo-900/30'],
                                'feeding' => ['bg' => 'bg-pink-500', 'light' => 'bg-pink-100 dark:bg-pink-900/30'],
                                'health' => ['bg' => 'bg-red-500', 'light' => 'bg-red-100 dark:bg-red-900/30'],
                                'development' => ['bg' => 'bg-emerald-500', 'light' => 'bg-emerald-100 dark:bg-emerald-900/30'],
                                'behavior' => ['bg' => 'bg-amber-500', 'light' => 'bg-amber-100 dark:bg-amber-900/30'],
                                'crying' => ['bg' => 'bg-orange-500', 'light' => 'bg-orange-100 dark:bg-orange-900/30'],
                                'growth' => ['bg' => 'bg-blue-500', 'light' => 'bg-blue-100 dark:bg-blue-900/30'],
                                'general' => ['bg' => 'bg-gray-500', 'light' => 'bg-gray-100 dark:bg-gray-900/30'],
                            ];
                            $categoryLabels = [
                                'sleep' => 'Uyku', 'feeding' => 'Beslenme', 'health' => 'Saglik',
                                'development' => 'Gelisim', 'behavior' => 'Davranis', 'crying' => 'Aglama',
                                'growth' => 'Buyume', 'general' => 'Genel',
                            ];
                            $maxCount = max(array_values($aiAnalytics['category_distribution']));
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $aiAnalytics['category_distribution']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $percentage = $maxCount > 0 ? round(($count / $maxCount) * 100) : 0;
                            $color = $categoryColors[$cat] ?? $categoryColors['general'];
                        ?>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-medium text-gray-600 dark:text-gray-400"><?php echo e($categoryLabels[$cat] ?? $cat); ?></span>
                                <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($count); ?> soru</span>
                            </div>
                            <div class="w-full h-2 rounded-full <?php echo e($color['light']); ?>">
                                <div class="<?php echo e($color['bg']); ?> h-2 rounded-full transition-all" style="width: <?php echo e($percentage); ?>%"></div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Popular Tags -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($aiAnalytics['top_tags'])): ?>
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Sik Gecen Konular</h4>
                    <div class="flex flex-wrap gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $aiAnalytics['top_tags']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-full text-xs">
                            #<?php echo e(str_replace('_', ' ', $tag)); ?>

                            <span class="text-gray-400 dark:text-gray-500 text-[10px]"><?php echo e($count); ?></span>
                        </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Concern Level Distribution -->
                <?php
                    $concernLabels = [1 => 'Bilgi', 2 => 'Hafif Endise', 3 => 'Orta Endise', 4 => 'Dikkat Gerekli', 5 => 'Acil'];
                    $concernColors = [1 => 'emerald', 2 => 'blue', 3 => 'amber', 4 => 'orange', 5 => 'red'];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($aiAnalytics['concern_distribution'])): ?>
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Endise Dagilimi</h4>
                    <div class="flex gap-2 flex-wrap">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $aiAnalytics['concern_distribution']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $cColor = $concernColors[$level] ?? 'gray'; ?>
                        <div class="flex items-center gap-1.5 px-3 py-2 bg-<?php echo e($cColor); ?>-50 dark:bg-<?php echo e($cColor); ?>-900/20 border border-<?php echo e($cColor); ?>-200 dark:border-<?php echo e($cColor); ?>-800 rounded-xl">
                            <span class="w-2 h-2 rounded-full bg-<?php echo e($cColor); ?>-500"></span>
                            <span class="text-xs font-medium text-<?php echo e($cColor); ?>-700 dark:text-<?php echo e($cColor); ?>-300"><?php echo e($concernLabels[$level] ?? 'Diger'); ?></span>
                            <span class="text-xs text-<?php echo e($cColor); ?>-500 dark:text-<?php echo e($cColor); ?>-400">(<?php echo e($count); ?>)</span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- High Concern Items -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aiAnalytics['high_concern']->isNotEmpty()): ?>
                <div>
                    <h4 class="text-sm font-medium text-red-600 dark:text-red-400 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                        Dikkat Gerektiren Konular
                    </h4>
                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $aiAnalytics['high_concern']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-3 bg-red-50 dark:bg-red-950/20 border border-red-200 dark:border-red-800/50 rounded-xl">
                            <div class="flex items-start justify-between mb-1">
                                <span class="text-xs font-semibold text-red-700 dark:text-red-300"><?php echo e($insight->getCategoryLabel()); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insight->subcategory): ?> / <?php echo e(str_replace('_', ' ', $insight->subcategory)); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
                                <span class="text-[10px] text-red-400"><?php echo e($insight->created_at->diffForHumans()); ?></span>
                            </div>
                            <p class="text-sm text-red-900 dark:text-red-100"><?php echo e($insight->question_summary); ?></p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insight->ai_recommendation): ?>
                            <p class="text-xs text-red-600 dark:text-red-400 mt-1 line-clamp-2"><?php echo e(\Str::limit($insight->ai_recommendation, 150)); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Print Button -->
        <div class="flex justify-end">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" /></svg>
                Yazdir / PDF
            </button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

    <?php
        $__scriptKey = '3182039992-0';
        ob_start();
    ?>
<script>
    Alpine.data('analyticsChart', () => ({
        chart: null,
        initChart(chartData, chartType) {
            if (!chartData || !chartData.labels || chartData.labels.length === 0) return;
            this.renderChart(chartData, chartType);
        },
        renderChart(data, chartType) {
            const ctx = this.$refs.analyticsCanvas;
            if (!ctx) return;

            if (this.chart) this.chart.destroy();

            if (typeof Chart === 'undefined') {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
                script.onload = () => this.buildChart(ctx, data, chartType);
                document.head.appendChild(script);
            } else {
                this.buildChart(ctx, data, chartType);
            }
        },
        buildChart(ctx, data, chartType) {
            const isBar = ['feeding', 'diaper'].includes(chartType);

            const datasets = data.datasets.map((ds, i) => ({
                label: ds.label,
                data: ds.data,
                borderColor: ds.color,
                backgroundColor: isBar ? ds.color.replace('rgb', 'rgba').replace(')', ',0.7)') : ds.color.replace('rgb', 'rgba').replace(')', ',0.1)'),
                borderWidth: isBar ? 0 : 2,
                fill: !isBar,
                tension: 0.4,
                pointRadius: isBar ? 0 : 3,
                pointHoverRadius: isBar ? 0 : 5,
            }));

            this.chart = new Chart(ctx, {
                type: isBar ? 'bar' : 'line',
                data: {
                    labels: data.labels,
                    datasets: datasets,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true },
                    }
                }
            });
        }
    }));
</script>
    <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/livewire/analytics/analytics-dashboard.blade.php ENDPATH**/ ?>