<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$baby): ?>
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">Lutfen once bir bebek ekleyin.</p>
            <a href="<?php echo e(route('babies.index')); ?>" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700">Bebek Ekle</a>
        </div>
    <?php else: ?>
        <!-- Upcoming Reminders -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upcoming->isNotEmpty()): ?>
        <div class="mb-6 p-4 bg-amber-50 dark:bg-amber-950/30 rounded-2xl border border-amber-200 dark:border-amber-800">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300">Yaklasan Randevular</h3>
            </div>
            <div class="space-y-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-amber-700 dark:text-amber-400"><?php echo e($event->title); ?></span>
                    <span class="text-xs font-medium text-amber-600 dark:text-amber-500"><?php echo e($event->next_date->format('d.m.Y')); ?> (<?php echo e($event->next_date->diffForHumans()); ?>)</span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Tabs -->
        <div class="flex gap-2 overflow-x-auto mb-6 pb-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                'vaccinations' => ['Asi Takvimi', 'green'],
                'doctor' => ['Doktor', 'blue'],
                'temperature' => ['Ates', 'red'],
                'medication' => ['Ilac', 'purple'],
                'illness' => ['Hastalik', 'amber'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab => [$label, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button wire:click="setTab('<?php echo e($tab); ?>')"
                class="px-4 py-2 text-sm font-medium rounded-lg transition-colors whitespace-nowrap <?php echo e($activeTab === $tab ? 'bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800'); ?>">
                <?php echo e($label); ?>

            </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Vaccination Tab -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'vaccinations'): ?>
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Asi Takvimi (TC Saglik Bakanligi)</h3>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        <?php echo e($vaccinations->where('done', true)->count()); ?>/<?php echo e($vaccinations->count()); ?> tamamlandi
                    </span>
                </div>
                <!-- Progress bar -->
                <div class="mt-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                    <?php $progress = $vaccinations->count() > 0 ? ($vaccinations->where('done', true)->count() / $vaccinations->count()) * 100 : 0; ?>
                    <div class="h-full rounded-full bg-green-500 transition-all" style="width: <?php echo e($progress); ?>%"></div>
                </div>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $vaccinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vaccine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-4 px-5 py-3.5 <?php echo e($vaccine['done'] ? 'bg-green-50/50 dark:bg-green-950/20' : ''); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($vaccine['done']): ?>
                    <button wire:click="markVaccination('<?php echo e($vaccine['name']); ?>', <?php echo e($vaccine['age_months']); ?>)"
                        style="background-color: #22c55e; border-color: #22c55e;"
                        class="flex items-center justify-center w-9 h-9 rounded-xl border-2 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    </button>
                    <?php else: ?>
                    <button wire:click="markVaccination('<?php echo e($vaccine['name']); ?>', <?php echo e($vaccine['age_months']); ?>)"
                        style="background-color: #fef2f2; border-color: #fca5a5;"
                        class="flex items-center justify-center w-9 h-9 rounded-xl border-2 shrink-0 hover:opacity-80">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="#f87171" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium <?php echo e($vaccine['done'] ? 'text-green-700 dark:text-green-400 line-through' : 'text-gray-900 dark:text-white'); ?>">
                            <?php echo e($vaccine['name']); ?>

                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($vaccine['description']); ?></p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium
                            <?php echo e($vaccine['done'] ? 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300' : ''); ?>

                            <?php echo e((!$vaccine['done'] && isset($vaccine['is_overdue']) && $vaccine['is_overdue']) ? 'bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300' : ''); ?>

                            <?php echo e((!$vaccine['done'] && isset($vaccine['is_upcoming']) && $vaccine['is_upcoming']) ? 'bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300' : ''); ?>

                            <?php echo e((!$vaccine['done'] && !isset($vaccine['is_overdue']) && !isset($vaccine['is_upcoming'])) ? 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' : ''); ?>

                            <?php echo e((!$vaccine['done'] && isset($vaccine['is_overdue']) && !$vaccine['is_overdue'] && isset($vaccine['is_upcoming']) && !$vaccine['is_upcoming']) ? 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' : ''); ?>">
                            <?php echo e($vaccine['age_label']); ?>

                        </span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($vaccine['due_date'])): ?>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5"><?php echo e($vaccine['due_date']->format('d.m.Y')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Doctor / Temperature / Medication / Illness Tabs -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($activeTab, ['doctor', 'temperature', 'medication', 'illness'])): ?>
        <div class="flex justify-end mb-4">
            <button wire:click="openForm('<?php echo e($type); ?>')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Kayit Ekle
            </button>
        </div>

        <!-- Add Record Form -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showForm): ?>
        <div class="mb-6 p-5 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">
                Yeni <?php echo e(match($type) { 'doctor_visit' => 'Doktor Ziyareti', 'temperature' => 'Ates Kaydi', 'medication' => 'Ilac Kaydi', 'illness' => 'Hastalik Kaydi', default => 'Kayit' }); ?>

            </h4>
            <form wire:submit="saveRecord" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Baslik</label>
                        <input type="text" wire:model="title" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm"
                            placeholder="<?php echo e(match($type) { 'doctor_visit' => 'Doktor adi...', 'temperature' => 'Ates olcumu', 'medication' => 'Ilac adi...', 'illness' => 'Hastalik adi...', default => '' }); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tarih/Saat</label>
                        <input type="datetime-local" wire:model="recordedAt" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'temperature'): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ates (°C)</label>
                        <input type="number" wire:model="value" step="0.1" min="35" max="42" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm" placeholder="37.5">
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'medication'): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Doz</label>
                        <div class="flex gap-2">
                            <input type="number" wire:model="value" step="0.1" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm" placeholder="5">
                            <select wire:model="unit" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                                <option value="ml">ml</option>
                                <option value="mg">mg</option>
                                <option value="damla">damla</option>
                            </select>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sonraki Randevu</label>
                        <input type="date" wire:model="nextDate" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Aciklama</label>
                    <textarea wire:model="description" rows="2" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm" placeholder="Detaylar..."></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Not</label>
                    <textarea wire:model="notes" rows="2" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm" placeholder="Ek notlar..."></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium">Kaydet</button>
                    <button type="button" wire:click="$set('showForm', false)" class="px-4 py-2 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">Iptal</button>
                </div>
            </form>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Records List -->
        <?php
            $currentRecords = match($activeTab) {
                'doctor' => $doctorVisits,
                'temperature' => $temperatures,
                'medication' => $medications,
                'illness' => $illnesses,
                default => collect(),
            };
        ?>

        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                    <?php echo e(match($activeTab) { 'doctor' => 'Doktor Ziyaretleri', 'temperature' => 'Ates Kayitlari', 'medication' => 'Ilac Kayitlari', 'illness' => 'Hastalik Kayitlari', default => '' }); ?>

                </h3>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentRecords->isEmpty()): ?>
                <div class="p-8 text-center text-gray-500 dark:text-gray-400 text-sm">Henuz kayit yok.</div>
            <?php else: ?>
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $currentRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl shrink-0
                            bg-<?php echo e($record->getTypeColor()); ?>-100 dark:bg-<?php echo e($record->getTypeColor()); ?>-900
                            text-<?php echo e($record->getTypeColor()); ?>-600 dark:text-<?php echo e($record->getTypeColor()); ?>-400">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->type === 'temperature'): ?>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
                            <?php elseif($record->type === 'doctor_visit'): ?>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3" /></svg>
                            <?php else: ?>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo e($record->title); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->value): ?> <span class="text-<?php echo e($record->getTypeColor()); ?>-600 dark:text-<?php echo e($record->getTypeColor()); ?>-400">(<?php echo e($record->value); ?><?php echo e($record->unit); ?>)</span> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                <?php echo e($record->recorded_at->format('d.m.Y H:i')); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->description): ?> &middot; <?php echo e(Str::limit($record->description, 50)); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record->next_date): ?>
                            <p class="text-xs text-amber-600 dark:text-amber-400 mt-0.5">Sonraki: <?php echo e($record->next_date->format('d.m.Y')); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <button wire:click="deleteRecord(<?php echo e($record->id); ?>)" wire:confirm="Bu kaydi silmek istediginize emin misiniz?" class="p-1.5 text-gray-400 hover:text-red-500 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        </button>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\pc\Desktop\BabyGrowthWithAi\resources\views/livewire/health/health-tracker.blade.php ENDPATH**/ ?>