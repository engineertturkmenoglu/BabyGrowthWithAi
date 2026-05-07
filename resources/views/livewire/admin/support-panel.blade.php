<div x-data x-init="$wire.on('clear-ticket-query', () => {
        const url = new URL(window.location);
        url.searchParams.delete('ticket');
        window.history.replaceState({}, '', url);
     })">
@php
    $statusLabels = [
        'open' => 'Açık', 'in_progress' => 'İşlemde', 'answered' => 'Yanıtlandı', 'closed' => 'Kapatıldı',
    ];
    $priorityLabels = [
        'low' => 'Düşük', 'normal' => 'Normal', 'high' => 'Yüksek', 'urgent' => 'Acil',
    ];
    $statusBadge = [
        'open'        => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-400 dark:ring-sky-500/30',
        'in_progress' => 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/30',
        'answered'    => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/30',
        'closed'      => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-slate-500/10 dark:text-slate-400 dark:ring-slate-500/30',
    ];
    $priorityBadge = [
        'low'    => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-slate-500/10 dark:text-slate-400 dark:ring-slate-500/30',
        'normal' => 'bg-blue-50 text-blue-700 ring-blue-600/20 dark:bg-blue-500/10 dark:text-blue-400 dark:ring-blue-500/30',
        'high'   => 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/30',
        'urgent' => 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-400 dark:ring-red-500/30',
    ];
    $statusDot = [
        'open' => 'bg-sky-500', 'in_progress' => 'bg-amber-500',
        'answered' => 'bg-emerald-500', 'closed' => 'bg-slate-400',
    ];
    $statusBorder = [
        'open' => 'border-l-sky-500', 'in_progress' => 'border-l-amber-500',
        'answered' => 'border-l-emerald-500', 'closed' => 'border-l-slate-400',
    ];
@endphp

{{-- ============================== LIST VIEW ============================== --}}
@if($view === 'list')
    <x-admin-shell title="Destek Talepleri" subtitle="Kullanıcı sorunlarını öncelik, durum ve konuşma geçmişiyle tek panelden yönet.">

        <div class="space-y-6">

            {{-- Flash --}}
            @if(session('admin_support_success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900/40 dark:bg-emerald-500/10 dark:text-emerald-300">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('admin_support_success') }}</span>
                </div>
            @endif
            @if(session('admin_support_error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                     class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-900/40 dark:bg-red-500/10 dark:text-red-300">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    <span>{{ session('admin_support_error') }}</span>
                </div>
            @endif

            {{-- Stats grid --}}
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach([
                    ['label' => 'Toplam',     'value' => $stats['total'],       'iconBg' => 'bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400',     'icon' => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                    ['label' => 'Açık',       'value' => $stats['open'],        'iconBg' => 'bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400',                 'icon' => 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z'],
                    ['label' => 'İşlemde',    'value' => $stats['in_progress'], 'iconBg' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',         'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Yanıtlandı', 'value' => $stats['answered'],    'iconBg' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400', 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => 'Kapatıldı',  'value' => $stats['closed'],      'iconBg' => 'bg-slate-100 text-slate-600 dark:bg-slate-500/10 dark:text-slate-400',         'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ] as $s)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg {{ $s['iconBg'] }}">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/></svg>
                        </div>
                        <p class="mt-3 text-xs font-medium text-slate-500 dark:text-slate-400">{{ $s['label'] }}</p>
                        <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900 dark:text-slate-50">{{ $s['value'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Filters --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Kullanıcı, e-posta, konu veya mesaj ara…"
                               class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-100 dark:focus:bg-slate-800">
                    </div>
                    <div class="flex gap-2">
                        <select wire:model.live="filterStatus"
                                class="block rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 sm:w-40 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <option value="">Tüm Durumlar</option>
                            <option value="open">Açık</option>
                            <option value="in_progress">İşlemde</option>
                            <option value="answered">Yanıtlandı</option>
                            <option value="closed">Kapatıldı</option>
                        </select>
                        <select wire:model.live="filterPriority"
                                class="block rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 sm:w-40 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <option value="">Tüm Öncelikler</option>
                            <option value="low">Düşük</option>
                            <option value="normal">Normal</option>
                            <option value="high">Yüksek</option>
                            <option value="urgent">Acil</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Tickets --}}
            @if($tickets->isEmpty())
                <div class="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                    </div>
                    <p class="mt-4 text-base font-semibold text-slate-700 dark:text-slate-200">Talep bulunamadı</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Arama veya filtreleri temizleyin.</p>
                </div>
            @else
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    @foreach($tickets as $i => $ticket)
                        @php
                            $isNew = ! $ticket->last_replied_at && $ticket->status === 'open';
                            $bdr = $statusBorder[$ticket->status] ?? 'border-l-slate-400';
                            $dot = $statusDot[$ticket->status] ?? 'bg-slate-400';
                        @endphp
                        <button wire:key="t-{{ $ticket->id }}" wire:click="openTicket({{ $ticket->id }})" type="button"
                                class="group flex w-full items-start gap-4 border-l-4 px-5 py-4 text-left transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/60 {{ $bdr }} {{ $i > 0 ? 'border-t border-t-slate-100 dark:border-t-slate-800' : '' }}">
                            <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-sm font-bold text-white shadow-sm">
                                {{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-[11px] font-semibold text-slate-400">#{{ $ticket->id }}</span>
                                    @if($isNew)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-sky-700 dark:bg-sky-500/20 dark:text-sky-300">
                                            <span class="h-1 w-1 rounded-full bg-sky-500"></span>Yeni
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $statusBadge[$ticket->status] ?? '' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
                                        {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $priorityBadge[$ticket->priority] ?? '' }}">
                                        {{ $priorityLabels[$ticket->priority] ?? $ticket->priority }}
                                    </span>
                                </div>
                                <p class="mt-1.5 text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->subject }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $ticket->user->name }} &middot; {{ $ticket->user->email }}</p>
                                <p class="mt-1.5 text-[11px] text-slate-400">{{ $ticket->replies_count }} yanıt &middot; {{ ($ticket->last_replied_at ?? $ticket->created_at)->diffForHumans() }}</p>
                            </div>
                            <svg class="mt-1 hidden h-4 w-4 shrink-0 text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-violet-500 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </button>
                    @endforeach
                </div>

                @if($tickets->hasPages())
                    <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        {{ $tickets->links() }}
                    </div>
                @endif
            @endif

        </div>
    </x-admin-shell>

{{-- ============================== DETAIL VIEW ============================== --}}
@elseif($view === 'detail' && $activeTicket)
    @php
        $bdr = $statusBorder[$activeTicket->status] ?? 'border-l-slate-400';
        $dot = $statusDot[$activeTicket->status] ?? 'bg-slate-400';
    @endphp

    <div class="space-y-4">

        {{-- Detail header --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900 border-l-4 {{ $bdr }}">
            <div class="flex items-start gap-4">
                <button wire:click="goBack" type="button"
                        class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                </button>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-semibold text-slate-400">#{{ $activeTicket->id }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $statusBadge[$activeTicket->status] ?? '' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
                            {{ $statusLabels[$activeTicket->status] }}
                        </span>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $priorityBadge[$activeTicket->priority] ?? '' }}">
                            {{ $priorityLabels[$activeTicket->priority] }}
                        </span>
                    </div>
                    <h2 class="mt-2 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl dark:text-slate-50">{{ $activeTicket->subject }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $activeTicket->user->name }} &middot; {{ $activeTicket->user->email }} &middot; {{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('admin_support_success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900/40 dark:bg-emerald-500/10 dark:text-emerald-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_support_success') }}</span>
            </div>
        @endif
        @if(session('admin_support_error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                 class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-900/40 dark:bg-red-500/10 dark:text-red-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <span>{{ session('admin_support_error') }}</span>
            </div>
        @endif

        {{-- Original message --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50/60 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-slate-600 to-slate-800 text-xs font-bold text-white shadow-sm">
                    {{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $activeTicket->user->name }}</p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $activeTicket->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:bg-slate-700/60 dark:text-slate-400">İlk Mesaj</span>
            </div>
            <div class="px-5 py-5 sm:px-6">
                <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $activeTicket->message }}</p>
            </div>
        </div>

        {{-- Replies --}}
        @foreach($replies as $reply)
            @if($reply->is_admin)
                <div class="overflow-hidden rounded-2xl border-l-4 border-l-violet-500 border-y border-r border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:border-l-violet-500">
                    <div class="flex items-center gap-3 border-b border-violet-100 bg-violet-50/60 px-5 py-3.5 dark:border-violet-900/30 dark:bg-violet-500/10">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-xs font-bold text-white shadow-sm">A</div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-semibold text-violet-700 dark:text-violet-300">Destek Ekibi</p>
                                <span class="rounded-full bg-violet-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-violet-700 dark:bg-violet-500/20 dark:text-violet-300">Admin</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="px-5 py-5 sm:px-6">
                        <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $reply->message }}</p>
                    </div>
                </div>
            @else
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50/60 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-slate-600 to-slate-800 text-xs font-bold text-white shadow-sm">
                            {{ mb_strtoupper(mb_substr($reply->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $reply->user->name }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $reply->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="px-5 py-5 sm:px-6">
                        <p class="whitespace-pre-wrap text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $reply->message }}</p>
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Reply form / closed notice --}}
        @if($activeTicket->status !== 'closed')
            <div class="overflow-hidden rounded-2xl border-l-4 border-l-violet-500 border-y border-r border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:border-l-violet-500">
                <div class="flex items-center justify-between gap-3 border-b border-violet-100 bg-violet-50/60 px-5 py-3.5 dark:border-violet-900/30 dark:bg-violet-500/10">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-xs font-bold text-white">A</div>
                        <p class="text-sm font-semibold text-violet-700 dark:text-violet-300">Yanıt Yaz</p>
                    </div>
                    @if($templates->isNotEmpty())
                        <div x-data="{ open: false }" class="relative">
                            <button type="button" @click="open = !open"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
                                Hazır Yanıt
                            </button>
                            <div x-show="open" x-cloak @click.outside="open = false" x-transition
                                 class="absolute right-0 top-full z-30 mt-2 w-72 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-800">
                                <div class="max-h-72 overflow-y-auto p-1.5">
                                    @foreach($templates as $template)
                                        <button type="button" @click="$wire.applyTemplate({{ $template->id }}); open = false"
                                                class="block w-full rounded-lg px-3 py-2.5 text-left transition hover:bg-violet-50 dark:hover:bg-violet-500/10">
                                            <p class="truncate text-xs font-semibold text-slate-700 dark:text-slate-200">{{ $template->title }}</p>
                                            <p class="mt-0.5 truncate text-[10px] text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($template->body, 70) }}</p>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="px-5 py-5 sm:px-6">
                    <textarea wire:model="replyMessage" rows="5" placeholder="Kullanıcıya net, çözüm odaklı bir yanıt yazın…"
                              class="block w-full resize-y rounded-xl border border-slate-200 bg-slate-50/30 px-4 py-3 text-sm leading-6 text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-100 dark:focus:bg-slate-800"></textarea>
                    @error('replyMessage')<p class="mt-2 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <button wire:click="askClose" type="button"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Talebi Kapat
                        </button>
                        <button wire:click="sendReply" type="button"
                                class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                            Yanıtı Gönder
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                </div>
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Bu talep kapatılmıştır</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Yanıt göndermek için talebi yeniden açın.</p>
                <button wire:click="askReopen" type="button"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
                    Talebi Yeniden Aç
                </button>
            </div>
        @endif

        {{-- Management card --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200 bg-slate-50/60 px-5 py-3 dark:border-slate-800 dark:bg-slate-800/40">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">Yönetim</p>
            </div>
            <div class="px-5 py-5 sm:px-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Durum</label>
                        <select wire:model.live="newStatus" wire:change="updateStatus"
                                class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <option value="open">Açık</option>
                            <option value="in_progress">İşlemde</option>
                            <option value="answered">Yanıtlandı</option>
                            <option value="closed">Kapatıldı</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Öncelik</label>
                        <select wire:model.live="newPriority" wire:change="updatePriority"
                                class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <option value="low">Düşük</option>
                            <option value="normal">Normal</option>
                            <option value="high">Yüksek</option>
                            <option value="urgent">Acil</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Kullanıcı</label>
                        <div class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 dark:border-slate-700 dark:bg-slate-800/60" style="min-height: 42px;">
                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-violet-500 to-indigo-600 text-[11px] font-bold text-white">{{ mb_strtoupper(mb_substr($activeTicket->user->name, 0, 1)) }}</div>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-slate-800 dark:text-slate-100">{{ $activeTicket->user->name }}</p>
                                <p class="truncate text-[10px] text-slate-500 dark:text-slate-400">{{ $activeTicket->user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-1.5 border-t border-slate-100 pt-4 dark:border-slate-800">
                    <span class="text-xs text-slate-500 dark:text-slate-400">Oluşturulma: <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ $activeTicket->created_at->format('d M Y, H:i') }}</strong></span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Son yanıt: <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ $activeTicket->last_replied_at ? $activeTicket->last_replied_at->diffForHumans() : '—' }}</strong></span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Yanıt: <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ $replies->count() }}</strong></span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">İç not: <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ $internalNotes->count() }}</strong></span>
                    <div class="ml-auto">
                        @if($activeTicket->status !== 'closed')
                            <button wire:click="askClose" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Kapat
                            </button>
                        @else
                            <button wire:click="askReopen" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-violet-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-violet-500">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
                                Yeniden Aç
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Internal notes --}}
        <div class="overflow-hidden rounded-2xl border border-amber-200 bg-amber-50/30 shadow-sm dark:border-amber-900/40 dark:bg-amber-500/5">
            <div class="flex items-center gap-3 border-b border-amber-200 bg-amber-50 px-5 py-3.5 dark:border-amber-900/40 dark:bg-amber-500/10">
                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                </div>
                <p class="text-sm font-semibold text-amber-900 dark:text-amber-200">İç Notlar</p>
                <span class="ml-auto rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Sadece Admin</span>
            </div>

            <div class="p-5">
                @forelse($internalNotes as $note)
                    <div class="mb-3 rounded-xl border border-amber-100 bg-white p-4 shadow-sm dark:border-amber-900/30 dark:bg-slate-900/60">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-xs font-semibold text-amber-900 dark:text-amber-200">{{ $note->user->name ?? 'Admin' }}</p>
                                    <span class="text-[10px] text-amber-600/80 dark:text-amber-400/70">{{ $note->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mt-1.5 whitespace-pre-wrap text-xs leading-6 text-slate-700 dark:text-slate-200">{{ $note->body }}</p>
                            </div>
                            <button wire:click="askDeleteNote({{ $note->id }})" type="button"
                                    class="shrink-0 rounded-lg p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10 dark:hover:text-red-400" title="Sil">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="mb-4 text-xs text-amber-700/70 dark:text-amber-400/70">Henüz iç not yok. Aşağıdan ilk notu ekleyin.</p>
                @endforelse

                <div class="border-t border-amber-200 pt-4 dark:border-amber-900/40">
                    <textarea wire:model="internalNote" rows="2" placeholder="İç not ekle (sadece adminler görür)…"
                              class="block w-full resize-y rounded-xl border border-amber-200 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20 dark:border-amber-900/40 dark:bg-slate-900 dark:text-slate-100"></textarea>
                    @error('internalNote')<p class="mt-2 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    <div class="mt-3 flex justify-end">
                        <button wire:click="addInternalNote" type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-500">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            Not Ekle
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endif

{{-- ============================== MODALS ============================== --}}

{{-- Confirm: Close --}}
<x-admin-modal wire="showConfirmClose" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">Talebi Kapat</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Bu talebi kapatmak istediğinize emin misiniz? Kapatıldıktan sonra yanıt gönderemezsiniz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">İptal</button>
        <button wire:click="confirmClose" type="button" class="inline-flex items-center gap-2 rounded-xl bg-slate-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-500">Evet, Kapat</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Reopen --}}
<x-admin-modal wire="showConfirmReopen" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">Talebi Yeniden Aç</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Talep açık duruma getirilecek ve yanıt göndermeye devam edebileceksiniz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">İptal</button>
        <button wire:click="confirmReopen" type="button" class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">Yeniden Aç</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Delete Note --}}
<x-admin-modal wire="showConfirmDeleteNote" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-500/10 dark:text-red-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084 a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">Notu Sil</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Bu iç notu silmek istediğinize emin misiniz? Bu işlem geri alınamaz.</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">İptal</button>
        <button wire:click="confirmDeleteNote" type="button" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500">Evet, Sil</button>
    </x-slot:footer>
</x-admin-modal>

</div>
