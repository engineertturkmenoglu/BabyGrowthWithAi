<div>
    @if(!$baby)
        <div class="text-center py-12">
            <p class="text-slate-500 dark:text-stone-400">{{ __('messages.please_add_baby') }}</p>
            <a href="{{ route('babies.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-slate-700 text-white rounded-lg text-sm font-medium hover:bg-slate-800">{{ __('messages.add_baby') }}</a>
        </div>
    @else
        <!-- Upcoming Reminders -->
        @if($upcoming->isNotEmpty())
        <div class="mb-6 p-4 bg-amber-50 dark:bg-amber-950/30 rounded-2xl border border-amber-200 dark:border-amber-800">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300">{{ __('messages.upcoming_appointments') }}</h3>
            </div>
            <div class="space-y-2">
                @foreach($upcoming as $event)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-amber-700 dark:text-amber-400">{{ $event->title }}</span>
                    <span class="text-xs font-medium text-amber-600 dark:text-amber-500">{{ $event->next_date->format('d.m.Y') }} ({{ $event->next_date->diffForHumans() }})</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Tabs (horizontal scroll, snap, edge gradient on mobile) -->
        <div class="relative mb-6 -mx-3 sm:mx-0">
            <div class="scroll-snap-x scrollbar-hide flex gap-2 overflow-x-auto px-3 sm:px-0 py-1 scroll-pl-3 sm:scroll-pl-0">
                @foreach([
                    'vaccinations' => [__('messages.vaccination_schedule'), 'green'],
                    'doctor' => [__('messages.doctor'), 'blue'],
                    'temperature' => [__('messages.temperature'), 'red'],
                    'medication' => [__('messages.medication'), 'slate'],
                    'illness' => [__('messages.illness'), 'amber'],
                ] as $tab => [$label, $color])
                <button type="button" wire:click="setTab('{{ $tab }}')"
                    class="shrink-0 snap-start min-h-11 px-4 py-2 text-sm font-semibold rounded-xl transition-colors whitespace-nowrap border shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2 focus-visible:ring-offset-stone-50 dark:focus-visible:ring-offset-stone-900 {{ $activeTab === $tab ? 'bg-slate-300 dark:bg-slate-600 text-slate-950 dark:text-white border-slate-400/70 dark:border-slate-500' : 'bg-white dark:bg-stone-800 text-slate-800 dark:text-stone-100 border-stone-200/90 dark:border-stone-600 hover:bg-stone-100 dark:hover:bg-stone-700/80' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>
            {{-- Right edge gradient — visual hint that the row scrolls --}}
            <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-stone-50 to-transparent dark:from-stone-900 sm:hidden"></div>
        </div>

        <!-- Vaccination Tab -->
        @if($activeTab === 'vaccinations')
        <div class="bg-white dark:bg-stone-800/75 rounded-2xl border border-stone-200/90 dark:border-stone-700/85 shadow-sm">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/85">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">{{ __('messages.vaccination_schedule_full') }}</h3>
                    <span class="text-xs text-slate-500 dark:text-stone-400">
                        {{ __('messages.done_count', ['done' => $vaccinations->where('done', true)->count(), 'total' => $vaccinations->count()]) }}
                    </span>
                </div>
                <!-- Progress bar -->
                <div class="mt-2 w-full bg-stone-200 dark:bg-stone-700/80 rounded-full h-2">
                    @php $progress = $vaccinations->count() > 0 ? ($vaccinations->where('done', true)->count() / $vaccinations->count()) * 100 : 0; @endphp
                    <div class="h-full rounded-full bg-green-500 transition-all" style="width: {{ $progress }}%"></div>
                </div>
            </div>
            <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                @foreach($vaccinations as $vaccine)
                <div class="flex items-center gap-4 px-5 py-3.5 {{ $vaccine['done'] ? 'bg-green-50/50 dark:bg-green-950/20' : '' }}">
                    @if($vaccine['done'])
                    <button wire:click="markVaccination('{{ $vaccine['name'] }}', {{ $vaccine['age_months'] }})"
                        style="background-color: #22c55e; border-color: #22c55e;"
                        class="flex items-center justify-center w-9 h-9 rounded-xl border-2 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    </button>
                    @else
                    <button wire:click="markVaccination('{{ $vaccine['name'] }}', {{ $vaccine['age_months'] }})"
                        style="background-color: #fef2f2; border-color: #fca5a5;"
                        class="flex items-center justify-center w-9 h-9 rounded-xl border-2 shrink-0 hover:opacity-80">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="#f87171" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium {{ $vaccine['done'] ? 'text-green-700 dark:text-green-400 line-through' : 'text-slate-900 dark:text-stone-50' }}">
                            {{ $vaccine['name'] }}
                        </p>
                        <p class="text-xs text-slate-500 dark:text-stone-400">{{ $vaccine['description'] }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $vaccine['done'] ? 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300' : '' }}
                            {{ (!$vaccine['done'] && isset($vaccine['is_overdue']) && $vaccine['is_overdue']) ? 'bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300' : '' }}
                            {{ (!$vaccine['done'] && isset($vaccine['is_upcoming']) && $vaccine['is_upcoming']) ? 'bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300' : '' }}
                            {{ (!$vaccine['done'] && !isset($vaccine['is_overdue']) && !isset($vaccine['is_upcoming'])) ? 'bg-stone-100 dark:bg-stone-800/55 text-slate-600 dark:text-stone-400' : '' }}
                            {{ (!$vaccine['done'] && isset($vaccine['is_overdue']) && !$vaccine['is_overdue'] && isset($vaccine['is_upcoming']) && !$vaccine['is_upcoming']) ? 'bg-stone-100 dark:bg-stone-800/55 text-slate-600 dark:text-stone-400' : '' }}">
                            {{ $vaccine['age_label'] }}
                        </span>
                        @if(isset($vaccine['due_date']))
                        <p class="text-xs text-slate-400 dark:text-stone-500 mt-0.5">{{ $vaccine['due_date']->format('d.m.Y') }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Doctor / Temperature / Medication / Illness Tabs -->
        @if(in_array($activeTab, ['doctor', 'temperature', 'medication', 'illness']))
        <div class="flex justify-end mb-4">
            <button wire:click="openForm('{{ $type }}')" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                {{ __('messages.add_record') }}
            </button>
        </div>

        <!-- Add Record Form -->
        @if($showForm)
        <div class="mb-6 p-5 bg-white dark:bg-stone-800/75 rounded-2xl border border-stone-200/90 dark:border-stone-700/85 shadow-sm">
            <h4 class="text-sm font-semibold text-slate-900 dark:text-stone-50 mb-4">
                {{ __('messages.new') }} {{ match($type) { 'doctor_visit' => __('messages.doctor_visit'), 'temperature' => __('messages.temperature_record'), 'medication' => __('messages.medication_record'), 'illness' => __('messages.illness_record'), default => __('messages.record') } }}
            </h4>
            <form wire:submit="saveRecord" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.title') }}</label>
                        <input type="text" wire:model="title" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm"
                            placeholder="{{ match($type) { 'doctor_visit' => __('messages.doctor_name_placeholder'), 'temperature' => __('messages.temperature_placeholder'), 'medication' => __('messages.medication_name_placeholder'), 'illness' => __('messages.illness_name_placeholder'), default => '' } }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.date_time') }}</label>
                        <input type="datetime-local" wire:model="recordedAt" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                    </div>
                    @if($type === 'temperature')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.temperature_c') }}</label>
                        <input type="number" wire:model="value" step="0.1" min="35" max="42" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="37.5">
                    </div>
                    @endif
                    @if($type === 'medication')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.dose') }}</label>
                        <div class="flex gap-2">
                            <input type="number" wire:model="value" step="0.1" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="5">
                            <select wire:model="unit" class="rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                                <option value="ml">ml</option>
                                <option value="mg">mg</option>
                                <option value="damla">damla</option>
                            </select>
                        </div>
                    </div>
                    @endif
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.next_appointment') }}</label>
                        <input type="date" wire:model="nextDate" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.description') }}</label>
                    <textarea wire:model="description" rows="2" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="{{ __('messages.details_placeholder') }}"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-stone-300 mb-1">{{ __('messages.notes') }}</label>
                    <textarea wire:model="notes" rows="2" class="w-full rounded-lg border-stone-300/90 dark:border-stone-600 bg-white dark:bg-stone-800/55 text-slate-900 dark:text-stone-50 text-sm" placeholder="{{ __('messages.extra_notes_placeholder') }}"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-lg text-sm font-medium">{{ __('messages.save') }}</button>
                    <button type="button" wire:click="$set('showForm', false)" class="px-4 py-2 bg-stone-100 dark:bg-stone-800/55 text-slate-700 dark:text-stone-300 rounded-lg text-sm font-medium hover:bg-stone-200 dark:hover:bg-stone-700">{{ __('messages.cancel') }}</button>
                </div>
            </form>
        </div>
        @endif

        <!-- Records List -->
        @php
            $currentRecords = match($activeTab) {
                'doctor' => $doctorVisits,
                'temperature' => $temperatures,
                'medication' => $medications,
                'illness' => $illnesses,
                default => collect(),
            };
        @endphp

        <div class="bg-white dark:bg-stone-800/75 rounded-2xl border border-stone-200/90 dark:border-stone-700/85 shadow-sm">
            <div class="px-5 py-4 border-b border-stone-200/90 dark:border-stone-700/85">
                <h3 class="text-base font-semibold text-slate-900 dark:text-stone-50">
                    {{ match($activeTab) { 'doctor' => __('messages.doctor_visits'), 'temperature' => __('messages.temperature_records'), 'medication' => __('messages.medication_records'), 'illness' => __('messages.illness_records'), default => '' } }}
                </h3>
            </div>
            @if($currentRecords->isEmpty())
                <div class="p-8 text-center text-slate-500 dark:text-stone-400 text-sm">{{ __('messages.no_records_yet') }}</div>
            @else
                <div class="divide-y divide-stone-100 dark:divide-stone-700/70">
                    @foreach($currentRecords as $record)
                    @php
                        $recordIconClasses = match ($record->type) {
                            'temperature' => 'bg-red-100 dark:bg-red-950/50 text-red-600 dark:text-red-300',
                            'doctor_visit' => 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200',
                            'medication' => 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200',
                            'illness' => 'bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-200',
                            'vaccination' => 'bg-green-100 dark:bg-green-950/40 text-green-700 dark:text-green-300',
                            default => 'bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300',
                        };
                        $valueTextClasses = match ($record->type) {
                            'temperature' => 'text-red-600 dark:text-red-300',
                            default => 'text-slate-600 dark:text-stone-400',
                        };
                    @endphp
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl shrink-0 {{ $recordIconClasses }}">
                            @if($record->type === 'temperature')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
                            @elseif($record->type === 'doctor_visit')
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3" /></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-950 dark:text-stone-50">
                                {{ $record->title }}
                                @if($record->value) <span class="font-medium {{ $valueTextClasses }}">({{ $record->value }}{{ $record->unit }})</span> @endif
                            </p>
                            <p class="text-xs text-slate-700 dark:text-stone-300">
                                {{ $record->recorded_at->format('d.m.Y H:i') }}
                                @if($record->description) &middot; {{ Str::limit($record->description, 50) }} @endif
                            </p>
                            @if($record->next_date)
                            <p class="text-xs text-amber-600 dark:text-amber-400 mt-0.5">{{ __('messages.next_label') }}: {{ $record->next_date->format('d.m.Y') }}</p>
                            @endif
                        </div>
                        <button wire:click="deleteRecord({{ $record->id }})" wire:confirm="{{ __('messages.confirm_delete_record') }}" class="p-1.5 text-slate-400 dark:text-stone-500 hover:text-red-500 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700/70 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        </button>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
        @endif
    @endif
</div>
