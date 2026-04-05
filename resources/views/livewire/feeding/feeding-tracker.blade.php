<div>
    @if(!$baby)
        <div class="text-center py-12">
            <p class="text-slate-500 dark:text-stone-400">Lutfen once bir bebek ekleyin.</p>
            <a href="{{ route('babies.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-slate-700 text-white rounded-lg text-sm font-medium hover:bg-slate-800">Bebek Ekle</a>
        </div>
    @else
        <!-- Quick Timer Section -->
        <div class="mb-6 p-6 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-stone-50 mb-4">Hizli Beslenme Baslat</h3>

            @if($isTimerRunning)
                <!-- Active Timer -->
                <div class="text-center py-6" x-data="feedingTimer('{{ $timerStartedAt }}')" x-init="startTimer()">
                    <div class="inline-flex items-center gap-3 mb-4">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-slate-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-slate-600 dark:bg-slate-400"></span>
                        </span>
                        <span class="text-sm font-medium text-slate-700 dark:text-stone-200">
                            {{ match($type) { 'breast_left' => 'Sol Gogus', 'breast_right' => 'Sag Gogus', 'bottle' => 'Biberon', 'solid' => 'Ek Gida', default => '' } }} - Devam Ediyor
                        </span>
                    </div>
                    <p class="text-5xl font-bold text-slate-900 dark:text-stone-50 font-mono mb-6" x-text="display"></p>
                    <button type="button" wire:click="stopFeeding" class="px-8 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl font-semibold text-sm transition-colors shadow-lg shadow-red-500/20">
                        Durdur
                    </button>
                </div>
            @else
                <!-- Start Buttons: simdi = sure; alt satir = gecmis formu + liste filtresi -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="flex flex-col rounded-xl bg-slate-50 dark:bg-slate-800/40 border-2 border-slate-200 dark:border-slate-600 overflow-hidden">
                        <button type="button" wire:click="startFeeding('breast_left')" class="flex flex-col items-center gap-2 p-4 hover:bg-slate-100/80 dark:hover:bg-slate-700/40 transition-colors group">
                            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center group-hover:scale-110 transition-transform ring-1 ring-slate-200/80 dark:ring-slate-600">
                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-800 dark:text-slate-100 text-center">Sol Gogus</span>
                            <span class="text-[10px] text-slate-500 dark:text-stone-400">Simdi sure baslat</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-2 pt-0 border-t border-slate-200/80 dark:border-slate-600/80">
                            <button type="button" wire:click="openManualFormForType('breast_left')" class="text-[11px] font-semibold text-slate-700 dark:text-slate-200 py-1.5 rounded-lg hover:bg-white/60 dark:hover:bg-slate-600/40">Gecmise donuk ekle</button>
                            <button type="button" wire:click="setTab('breast')" class="text-[10px] font-medium text-slate-500 dark:text-stone-400 py-1 rounded-lg hover:bg-white/50 dark:hover:bg-slate-600/30">Emzirmeyi listele</button>
                        </div>
                    </div>

                    <div class="flex flex-col rounded-xl bg-slate-50 dark:bg-slate-800/40 border-2 border-slate-200 dark:border-slate-600 overflow-hidden">
                        <button type="button" wire:click="startFeeding('breast_right')" class="flex flex-col items-center gap-2 p-4 hover:bg-slate-100/80 dark:hover:bg-slate-700/40 transition-colors group">
                            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center group-hover:scale-110 transition-transform ring-1 ring-slate-200/80 dark:ring-slate-600">
                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-800 dark:text-slate-100 text-center">Sag Gogus</span>
                            <span class="text-[10px] text-slate-500 dark:text-stone-400">Simdi sure baslat</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-2 pt-0 border-t border-slate-200/80 dark:border-slate-600/80">
                            <button type="button" wire:click="openManualFormForType('breast_right')" class="text-[11px] font-semibold text-slate-700 dark:text-slate-200 py-1.5 rounded-lg hover:bg-white/60 dark:hover:bg-slate-600/40">Gecmise donuk ekle</button>
                            <button type="button" wire:click="setTab('breast')" class="text-[10px] font-medium text-slate-500 dark:text-stone-400 py-1 rounded-lg hover:bg-white/50 dark:hover:bg-slate-600/30">Emzirmeyi listele</button>
                        </div>
                    </div>

                    <div class="flex flex-col rounded-xl bg-slate-50 dark:bg-slate-800/40 border-2 border-slate-200 dark:border-slate-600 overflow-hidden">
                        <button type="button" wire:click="startFeeding('bottle')" class="flex flex-col items-center gap-2 p-4 hover:bg-slate-100/80 dark:hover:bg-slate-700/40 transition-colors group">
                            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center group-hover:scale-110 transition-transform ring-1 ring-slate-200/80 dark:ring-slate-600">
                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-800 dark:text-slate-100 text-center">Biberon</span>
                            <span class="text-[10px] text-slate-500 dark:text-stone-400">Simdi sure baslat</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-2 pt-0 border-t border-slate-200/80 dark:border-slate-600/80">
                            <button type="button" wire:click="openManualFormForType('bottle')" class="text-[11px] font-semibold text-slate-700 dark:text-slate-200 py-1.5 rounded-lg hover:bg-white/60 dark:hover:bg-slate-600/40">Gecmise donuk ekle</button>
                            <button type="button" wire:click="setTab('bottle')" class="text-[10px] font-medium text-slate-500 dark:text-stone-400 py-1 rounded-lg hover:bg-white/50 dark:hover:bg-slate-600/30">Biberonlari listele</button>
                        </div>
                    </div>

                    <div class="flex flex-col rounded-xl bg-slate-50 dark:bg-slate-800/40 border-2 border-slate-200 dark:border-slate-600 overflow-hidden">
                        <button type="button" wire:click="openSolidFoodForm" class="flex flex-col items-center gap-1.5 p-4 hover:bg-slate-100/80 dark:hover:bg-slate-700/40 transition-colors group">
                            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center group-hover:scale-110 transition-transform ring-1 ring-slate-200/80 dark:ring-slate-600">
                                <svg class="w-6 h-6 text-slate-600 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.126-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.125 1.124H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M16.5 8.25V6.75a4.5 4.5 0 10-9 0v1.5" /></svg>
                            </div>
                            <span class="text-xs font-semibold text-slate-800 dark:text-slate-100 text-center leading-tight">Ek Gida</span>
                            <span class="text-[10px] font-medium text-slate-500 dark:text-stone-400 text-center">Form ile kaydet</span>
                        </button>
                        <div class="flex flex-col gap-1 px-2 pb-2 pt-0 border-t border-slate-200/80 dark:border-slate-600/80">
                            <button type="button" wire:click="setTab('solid')" class="text-[11px] font-semibold text-slate-700 dark:text-slate-200 py-1.5 rounded-lg hover:bg-white/60 dark:hover:bg-slate-600/40">Ek gidayi listele</button>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Today's Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-3xl font-bold text-slate-900 dark:text-stone-50">{{ $todayTotal }}</p>
                <p class="text-xs text-slate-500 dark:text-stone-400 mt-1">Bugunku Toplam</p>
            </div>
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-3xl font-bold text-slate-700 dark:text-slate-200">{{ $todayBreast }}</p>
                <p class="text-xs text-slate-500 dark:text-stone-400 mt-1">Emzirme</p>
            </div>
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-3xl font-bold text-slate-800 dark:text-stone-100 tabular-nums">{{ $todayBottle > 0 ? $todayBottleMl . 'ml' : $todayBottle }}</p>
                <p class="text-xs text-slate-500 dark:text-stone-400 mt-1">Biberon</p>
            </div>
            <div class="p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm text-center">
                <p class="text-3xl font-bold text-slate-800 dark:text-stone-100 tabular-nums">{{ $todaySolid }}</p>
                <p class="text-xs text-slate-500 dark:text-stone-400 mt-1">Ek Gida</p>
            </div>
        </div>

        <!-- Last Feeding Info -->
        @if($lastFeeding)
        <div class="mb-6 p-4 bg-amber-50 dark:bg-amber-950/30 rounded-2xl border border-amber-200 dark:border-amber-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <div>
                        <p class="text-sm font-medium text-amber-800 dark:text-amber-300">Son beslenme: {{ $lastFeeding->getTypeLabel() }}</p>
                        <p class="text-xs text-amber-600 dark:text-amber-400">{{ $lastFeeding->ended_at->diffForHumans() }} ({{ $lastFeeding->duration_formatted }})</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Filter Tabs (aktif sekme belirgin) + Manuel kayit -->
        <div class="flex flex-col gap-3 mb-4">
            <div class="flex flex-wrap gap-2 p-1 rounded-2xl bg-stone-100/90 dark:bg-stone-900/50 border border-stone-200 dark:border-stone-700" role="tablist" aria-label="Beslenme kayit filtresi">
                @foreach(['all' => 'Tumu', 'breast' => 'Emzirme', 'bottle' => 'Biberon', 'solid' => 'Ek Gida'] as $tab => $label)
                <button type="button" wire:click="setTab('{{ $tab }}')" role="tab" aria-selected="{{ $activeTab === $tab ? 'true' : 'false' }}"
                    class="px-4 py-2.5 text-sm font-semibold rounded-xl transition-all whitespace-nowrap border-2
                        {{ $activeTab === $tab
                            ? 'bg-white dark:bg-stone-800 text-slate-900 dark:text-stone-50 border-slate-800 dark:border-stone-400 shadow-sm'
                            : 'bg-transparent text-slate-600 dark:text-stone-400 border-transparent hover:text-slate-900 dark:hover:text-stone-200 hover:bg-white/50 dark:hover:bg-stone-800/40' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <p class="text-xs text-slate-500 dark:text-stone-400">
                    @if($activeTab === 'all')
                        Tum kayitlar gosteriliyor.
                    @elseif($activeTab === 'breast')
                        Sadece emzirme (sol/sag) kayitlari.
                    @elseif($activeTab === 'bottle')
                        Sadece biberon kayitlari.
                    @else
                        Sadece ek gida kayitlari.
                    @endif
                </p>
                <button type="button" wire:click="toggleManualForm" class="inline-flex shrink-0 items-center justify-center gap-2 px-4 py-2.5 bg-slate-700 hover:bg-slate-800 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm border border-slate-800/20">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Manuel Kayit
                </button>
            </div>
            @if($inlineNotice)
            <div class="rounded-xl border border-amber-200 dark:border-amber-800/80 bg-amber-50 dark:bg-amber-950/35 px-4 py-3 text-sm text-amber-900 dark:text-amber-200" role="status">
                {{ $inlineNotice }}
            </div>
            @endif
        </div>

        <!-- Manual Record Form -->
        @if($showForm)
        <div wire:key="feeding-manual-card-{{ $editingRecordId ?? 'new' }}" class="mb-6 p-5 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <h4 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-1">{{ $editingRecordId ? 'Kaydi duzenle' : 'Manuel Beslenme Kaydi' }}</h4>
            @if($type === 'solid')
                <p class="text-xs text-slate-500 dark:text-stone-400 mb-4">Ek gida: ne verdiginizi yazin; sure opsiyoneldir (bos birakirsaniz tek zaman kaydi olur).</p>
            @else
                <p class="text-xs text-slate-500 dark:text-stone-400 mb-4">Tur, zaman ve istege bagli not.</p>
            @endif
            <form wire:submit.prevent="saveManualRecord" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">Tur</label>
                        <select wire:model.live="type" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                            <option value="breast_left">Sol Gogus</option>
                            <option value="breast_right">Sag Gogus</option>
                            <option value="bottle">Biberon</option>
                            <option value="solid">Ek Gida</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">Baslangic</label>
                        <input type="datetime-local" wire:model="startedAt" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                        @error('startedAt') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">Bitis @if($type === 'solid')<span class="font-normal text-slate-400">(opsiyonel)</span>@endif</label>
                        <input type="datetime-local" wire:model="endedAt" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                        @error('endedAt') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    @if($type === 'bottle' || $type === 'solid')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">Miktar (ml) <span class="font-normal text-slate-400">(opsiyonel)</span></label>
                        <input type="number" wire:model="amountMl" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" min="0" step="10" placeholder="{{ $type === 'solid' ? 'Orn. 50' : '' }}">
                    </div>
                    @endif
                    @if($type === 'solid')
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">Ne verildi? <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="foodName" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="Ornek: Havuc puresi, yogurt, muz">
                        @error('foodName') <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">Not</label>
                    <textarea wire:model="notes" rows="2" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600/60 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="Opsiyonel not..."></textarea>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center pt-1">
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center min-h-11 px-5 py-2.5 rounded-xl text-sm font-semibold border-2 border-slate-900/25 dark:border-slate-400/40 shadow-md hover:opacity-95 transition-opacity appearance-none"
                        style="background-color: rgb(51, 65, 85); color: #ffffff; -webkit-appearance: none;">
                        {{ $editingRecordId ? 'Guncelle' : 'Kaydet' }}
                    </button>
                    <button type="button" wire:click="cancelManualForm"
                        class="w-full sm:w-auto inline-flex items-center justify-center min-h-11 px-5 py-2.5 rounded-xl text-sm font-medium bg-stone-100 dark:bg-stone-800/55 text-slate-700 dark:text-stone-300 hover:bg-stone-200 dark:hover:bg-stone-700">
                        Iptal
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Records List -->
        <div class="bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/75">
                <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">Beslenme Kayitlari</h3>
            </div>
            @if($records->isEmpty())
                <div class="p-8 text-center text-slate-500 dark:text-stone-400 text-sm">Henuz beslenme kaydi yok.</div>
            @else
                <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                    @foreach($records as $record)
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl shrink-0 bg-stone-100 dark:bg-stone-800 text-slate-600 dark:text-slate-300 ring-1 ring-stone-200/80 dark:ring-stone-600">
                            @if(in_array($record->type, ['breast_left', 'breast_right']))
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            @elseif($record->type === 'bottle')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.126-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.125 1.124H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M16.5 8.25V6.75a4.5 4.5 0 10-9 0v1.5" /></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 dark:text-stone-50">
                                {{ $record->getTypeLabel() }}
                                @if($record->food_name) - {{ $record->food_name }} @endif
                                @if($record->amount_ml) ({{ $record->amount_ml }}ml) @endif
                            </p>
                            <p class="text-xs text-slate-500 dark:text-stone-400">
                                {{ $record->started_at->format('d.m H:i') }}
                                @if($record->ended_at) &rarr; {{ $record->ended_at->format('H:i') }} @endif
                                @if(!$record->ended_at) <span class="text-slate-600 dark:text-amber-400 font-medium">Devam ediyor</span> @endif
                            </p>
                            @if($record->notes)
                            <p class="text-[11px] text-slate-400 dark:text-stone-500 mt-0.5 truncate">{{ $record->notes }}</p>
                            @endif
                        </div>
                        <span class="text-sm font-semibold text-gray-600 dark:text-gray-300 shrink-0">{{ $record->duration_formatted }}</span>
                        <div class="flex items-center shrink-0 gap-0.5">
                            @if($record->ended_at)
                            <button type="button" wire:click="editRecord({{ $record->id }})" title="Duzenle" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-slate-700 dark:hover:text-stone-200 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            @endif
                            <button type="button" wire:click="deleteRecord({{ $record->id }})" wire:confirm="Bu kaydi silmek istediginize emin misiniz?" title="Sil" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-red-500 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/55 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>

@script
<script>
    Alpine.data('feedingTimer', (startedAt) => ({
        display: '00:00',
        interval: null,
        startTimer() {
            const start = new Date(startedAt).getTime();
            this.interval = setInterval(() => {
                const now = Date.now();
                const diff = Math.floor((now - start) / 1000);
                const hours = Math.floor(diff / 3600);
                const minutes = Math.floor((diff % 3600) / 60);
                const seconds = diff % 60;
                if (hours > 0) {
                    this.display = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
                } else {
                    this.display = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
                }
            }, 1000);
        },
        destroy() {
            if (this.interval) clearInterval(this.interval);
        }
    }));
</script>
@endscript
