<div x-data x-init="$wire.on('clear-ticket-query', () => {
        const url = new URL(window.location);
        url.searchParams.delete('ticket');
        window.history.replaceState({}, '', url);
     })">
@php
    $statusLabels = [
        'open'        => __('messages.status_open'),
        'in_progress' => __('messages.status_in_progress'),
        'answered'    => __('messages.status_answered'),
        'closed'      => __('messages.status_closed'),
    ];
    $priorityLabels = [
        'low'    => __('messages.priority_label_low'),
        'normal' => __('messages.priority_label_normal'),
        'high'   => __('messages.priority_label_high'),
        'urgent' => __('messages.priority_label_urgent'),
    ];
    $statusBadge = [
        'open'        => 'bg-gradient-to-r from-sky-500 to-cyan-500 text-white shadow-md shadow-sky-500/30',
        'in_progress' => 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-md shadow-amber-500/30',
        'answered'    => 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-md shadow-emerald-500/30',
        'closed'      => 'bg-gradient-to-r from-slate-500 to-slate-600 text-white shadow-md shadow-slate-500/30',
    ];
    $priorityBadge = [
        'low'    => 'bg-slate-100 text-slate-700 ring-1 ring-slate-300/60 dark:bg-slate-500/15 dark:text-slate-300 dark:ring-slate-500/30',
        'normal' => 'bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-md shadow-blue-500/25',
        'high'   => 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-md shadow-amber-500/25',
        'urgent' => 'bg-gradient-to-r from-rose-500 to-red-600 text-white shadow-md shadow-rose-500/40 animate-pulse',
    ];
    $statusDot = [
        'open' => 'bg-sky-500', 'in_progress' => 'bg-amber-500',
        'answered' => 'bg-emerald-500', 'closed' => 'bg-slate-400',
    ];
    $statusBorder = [
        'open' => 'border-l-sky-500', 'in_progress' => 'border-l-amber-500',
        'answered' => 'border-l-emerald-500', 'closed' => 'border-l-slate-400',
    ];
    $statusGradient = [
        'open' => 'from-sky-500 to-cyan-500', 'in_progress' => 'from-amber-500 to-orange-500',
        'answered' => 'from-emerald-500 to-teal-500', 'closed' => 'from-slate-500 to-slate-600',
    ];
@endphp

{{-- ============================== LIST VIEW ============================== --}}
@if($view === 'list')
    <x-admin-shell title="{{ __('messages.admin_sp_title') }}" subtitle="{{ __('messages.admin_sp_subtitle') }}">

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
                    ['label' => __('messages.admin_sp_stat_total'),       'value' => $stats['total'],       'grad' => 'from-violet-500 via-purple-500 to-indigo-600', 'glow' => 'shadow-violet-500/40',  'icon' => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                    ['label' => __('messages.admin_sp_stat_open'),        'value' => $stats['open'],        'grad' => 'from-sky-500 via-cyan-500 to-blue-600',         'glow' => 'shadow-sky-500/40',     'icon' => 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z'],
                    ['label' => __('messages.admin_sp_stat_in_progress'), 'value' => $stats['in_progress'], 'grad' => 'from-amber-400 via-orange-500 to-amber-600',    'glow' => 'shadow-amber-500/40',   'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => __('messages.admin_sp_stat_answered'),    'value' => $stats['answered'],    'grad' => 'from-emerald-500 via-teal-500 to-green-600',    'glow' => 'shadow-emerald-500/40', 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['label' => __('messages.admin_sp_stat_closed'),      'value' => $stats['closed'],      'grad' => 'from-slate-500 via-slate-600 to-slate-700',     'glow' => 'shadow-slate-500/30',   'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ] as $s)
                    <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $s['grad'] }}"></div>
                        <div class="pointer-events-none absolute -right-4 -top-4 h-20 w-20 rounded-full bg-gradient-to-br {{ $s['grad'] }} opacity-10 blur-2xl transition group-hover:opacity-20"></div>
                        <div class="relative">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br {{ $s['grad'] }} text-white shadow-lg {{ $s['glow'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/></svg>
                            </div>
                            <p class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $s['label'] }}</p>
                            <p class="mt-1 bg-gradient-to-br {{ $s['grad'] }} bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums">{{ $s['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Filters --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="group relative flex-1">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 transition group-focus-within:text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="{{ __('messages.admin_sp_search_ph') }}"
                               class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-violet-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/30 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-100 dark:focus:bg-slate-800">
                    </div>
                    <div class="flex gap-2">
                        <select wire:model.live="filterStatus"
                                class="block rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30 sm:w-40 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <option value="">{{ __('messages.admin_sp_filter_all_status') }}</option>
                            <option value="open">{{ __('messages.status_open') }}</option>
                            <option value="in_progress">{{ __('messages.status_in_progress') }}</option>
                            <option value="answered">{{ __('messages.status_answered') }}</option>
                            <option value="closed">{{ __('messages.status_closed') }}</option>
                        </select>
                        <select wire:model.live="filterPriority"
                                class="block rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30 sm:w-40 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <option value="">{{ __('messages.admin_sp_filter_all_priority') }}</option>
                            <option value="low">{{ __('messages.priority_label_low') }}</option>
                            <option value="normal">{{ __('messages.priority_label_normal') }}</option>
                            <option value="high">{{ __('messages.priority_label_high') }}</option>
                            <option value="urgent">{{ __('messages.priority_label_urgent') }}</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Tickets --}}
            @if($tickets->isEmpty())
                <div class="flex flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-100 to-indigo-100 text-violet-500 shadow-md shadow-violet-500/20 dark:from-violet-500/15 dark:to-indigo-500/15 dark:text-violet-300">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                    </div>
                    <p class="mt-4 text-base font-bold text-slate-700 dark:text-slate-200">{{ __('messages.admin_sp_not_found') }}</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('messages.admin_sp_not_found_hint') }}</p>
                </div>
            @else
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    @foreach($tickets as $i => $ticket)
                        @php
                            $isNew = ! $ticket->last_replied_at && $ticket->status === 'open';
                            $bdr = $statusBorder[$ticket->status] ?? 'border-l-slate-400';
                            $dot = $statusDot[$ticket->status] ?? 'bg-slate-400';
                            $sgrad = $statusGradient[$ticket->status] ?? 'from-slate-500 to-slate-600';
                        @endphp
                        <button wire:key="t-{{ $ticket->id }}" wire:click="openTicket({{ $ticket->id }})" type="button"
                                class="group relative flex w-full items-start gap-4 border-l-4 px-5 py-4 text-left transition-all hover:bg-gradient-to-r hover:from-violet-50/40 hover:to-transparent dark:hover:from-violet-500/5 {{ $bdr }} {{ $i > 0 ? 'border-t border-t-slate-100 dark:border-t-slate-800' : '' }}">
                            <div class="mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 via-purple-500 to-indigo-600 text-sm font-bold text-white shadow-md shadow-violet-500/30 transition group-hover:shadow-lg group-hover:shadow-violet-500/40">
                                {{ mb_strtoupper(mb_substr($ticket->user?->name ?? '?', 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-[11px] font-bold text-slate-400">#{{ $ticket->id }}</span>
                                    @if($isNew)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-sky-500 to-cyan-500 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-md shadow-sky-500/30">
                                            <span class="h-1 w-1 rounded-full bg-white"></span>{{ __('messages.admin_sp_badge_new') }}
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $statusBadge[$ticket->status] ?? '' }}">
                                        {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $priorityBadge[$ticket->priority] ?? '' }}">
                                        {{ $priorityLabels[$ticket->priority] ?? $ticket->priority }}
                                    </span>
                                </div>
                                <p class="mt-1.5 text-sm font-bold text-slate-900 dark:text-slate-100">{{ $ticket->subject }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $ticket->user?->name ?? __('messages.admin_sp_deleted_user') }} &middot; {{ $ticket->user?->email ?? '—' }}</p>
                                <p class="mt-1.5 text-[11px] text-slate-400">{{ $ticket->replies_count ?? 0 }} {{ __('messages.admin_replies_suffix') }} &middot; {{ ($ticket->last_replied_at ?? $ticket->created_at)->diffForHumans() }}</p>
                            </div>
                            <svg class="mt-1 hidden h-4 w-4 shrink-0 text-slate-300 transition-all group-hover:translate-x-0.5 group-hover:text-violet-500 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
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
        $dot = $statusDot[$activeTicket->status] ?? 'bg-slate-400';
        $subtitle = '#'.$activeTicket->id.' · '.\Illuminate\Support\Str::limit((string) ($activeTicket->subject ?? ''), 120);
    @endphp

    <x-admin-shell title="{{ __('messages.admin_sp_detail_title') }}" :subtitle="$subtitle">
        <x-slot:actions>
            <button wire:click="goBack" type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                {{ __('messages.admin_sp_back') }}
            </button>
        </x-slot:actions>

        <div class="space-y-4">

        {{-- User summary --}}
        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-slate-600 to-slate-800 text-sm font-bold text-white shadow-sm">
                {{ mb_strtoupper(mb_substr($activeTicket->user?->name ?? '?', 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="truncate text-sm font-bold text-slate-900 dark:text-slate-100">{{ $activeTicket->user?->name ?? __('messages.admin_sp_deleted_user') }}</p>
                    <span class="font-mono text-[11px] font-semibold text-slate-500 dark:text-slate-400">#{{ $activeTicket->id }}</span>
                </div>
                <p class="truncate text-xs text-slate-600 dark:text-slate-400">{{ $activeTicket->user?->email ?? '—' }}</p>
                <div class="mt-2 flex flex-wrap gap-1.5 sm:hidden">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $statusBadge[$activeTicket->status] ?? '' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
                        {{ $statusLabels[$activeTicket->status] ?? $activeTicket->status }}
                    </span>
                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $priorityBadge[$activeTicket->priority] ?? '' }}">
                        {{ $priorityLabels[$activeTicket->priority] ?? $activeTicket->priority }}
                    </span>
                </div>
            </div>
            <div class="hidden shrink-0 items-center gap-1.5 sm:flex">
                <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $statusBadge[$activeTicket->status] ?? '' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
                    {{ $statusLabels[$activeTicket->status] ?? $activeTicket->status }}
                </span>
                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $priorityBadge[$activeTicket->priority] ?? '' }}">
                    {{ $priorityLabels[$activeTicket->priority] ?? $activeTicket->priority }}
                </span>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('admin_support_success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm dark:border-emerald-900/40 dark:bg-emerald-500/10 dark:text-emerald-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('admin_support_success') }}</span>
            </div>
        @endif
        @if(session('admin_support_error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                 class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 shadow-sm dark:border-red-900/40 dark:bg-red-500/10 dark:text-red-300">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <span>{{ session('admin_support_error') }}</span>
            </div>
        @endif

        {{-- CHAT THREAD --}}
        <div class="ap-thread-surface rounded-2xl border border-slate-200 bg-slate-50/40 p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900/40">

            <div class="mb-5 flex items-center justify-center">
                <div class="rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-medium text-slate-500 shadow-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400">
                    {{ $activeTicket->created_at->format('d M Y, H:i') }} · {{ __('messages.admin_sp_ticket_created') }}
                </div>
            </div>

            <div class="space-y-4">
                {{-- Original message bubble (user, left) --}}
                <div class="flex items-end gap-2.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-slate-600 to-slate-800 text-xs font-bold text-white shadow-sm">
                        {{ mb_strtoupper(mb_substr($activeTicket->user?->name ?? '?', 0, 1)) }}
                    </div>
                    <div class="flex max-w-[85%] flex-col items-start sm:max-w-[75%]">
                        <div class="rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-3 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                            <p class="whitespace-pre-wrap text-sm leading-6 text-slate-800 dark:text-slate-100">{{ $activeTicket->message }}</p>
                        </div>
                        <p class="mt-1 px-1 text-[10px] text-slate-400">{{ $activeTicket->user?->name ?? __('messages.admin_sp_reply_user') }} · {{ $activeTicket->created_at->format('H:i') }}</p>
                    </div>
                </div>

                {{-- Reply bubbles --}}
                @foreach($replies as $reply)
                    @if($reply->is_admin)
                        <div class="flex items-end justify-end gap-2.5">
                            <div class="flex max-w-[85%] flex-col items-end sm:max-w-[75%]">
                                <div class="rounded-2xl rounded-br-sm bg-gradient-to-br from-violet-600 to-indigo-600 px-4 py-3 text-white shadow-md">
                                    <p class="whitespace-pre-wrap text-sm leading-6">{{ $reply->message }}</p>
                                </div>
                                <p class="mt-1 px-1 text-[10px] text-slate-400">{{ __('messages.admin_sp_reply_you') }} · {{ $reply->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-indigo-600 text-xs font-bold text-white shadow-sm">A</div>
                        </div>
                    @else
                        <div class="flex items-end gap-2.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-slate-600 to-slate-800 text-xs font-bold text-white shadow-sm">
                                {{ mb_strtoupper(mb_substr($reply->user?->name ?? '?', 0, 1)) }}
                            </div>
                            <div class="flex max-w-[85%] flex-col items-start sm:max-w-[75%]">
                                <div class="rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-4 py-3 shadow-sm dark:border-slate-700 dark:bg-slate-800">
                                    <p class="whitespace-pre-wrap text-sm leading-6 text-slate-800 dark:text-slate-100">{{ $reply->message }}</p>
                                </div>
                                <p class="mt-1 px-1 text-[10px] text-slate-400">{{ $reply->user?->name ?? __('messages.admin_sp_reply_user') }} · {{ $reply->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- COMPOSER --}}
        @if($activeTicket->status !== 'closed')
            <div x-data="{ sending: false }"
                 wire:loading.class="opacity-90"
                 wire:target="sendReply"
                 class="rounded-2xl border-2 border-violet-200 bg-white shadow-lg ring-4 ring-violet-100/50 dark:border-violet-900/40 dark:bg-slate-900 dark:ring-violet-900/20">

                @if($templates->isNotEmpty())
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-4 py-2 dark:border-slate-800">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-400">{{ __('messages.admin_sp_compose_label') }}</p>
                        <div x-data="{ open: false }" class="relative">
                            <button type="button" @click="open = !open"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg>
                                {{ __('messages.admin_sp_quick_reply') }}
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
                    </div>
                @endif

                <div class="flex items-end gap-3 p-3 sm:p-4">
                    <textarea wire:model="replyMessage"
                              @keydown.ctrl.enter.prevent="$wire.sendReply()"
                              @keydown.meta.enter.prevent="$wire.sendReply()"
                              rows="3"
                              placeholder="{{ __('messages.admin_sp_compose_label') }}…"
                              class="block min-h-[56px] w-full resize-y rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-900 shadow-inner placeholder:text-slate-500 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/25 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-violet-500"></textarea>

                    <button wire:click="sendReply"
                            wire:loading.attr="disabled"
                            wire:target="sendReply"
                            type="button"
                            class="group flex h-[56px] shrink-0 items-center gap-2 rounded-xl bg-gradient-to-br from-violet-600 to-indigo-600 px-5 text-sm font-bold text-white shadow-lg shadow-violet-500/30 transition hover:shadow-xl hover:shadow-violet-500/40 active:scale-95 disabled:opacity-60">
                        <span class="hidden sm:inline">{{ __('messages.admin_sp_send') }}</span>
                        <svg wire:loading.remove wire:target="sendReply" class="h-5 w-5 transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        <svg wire:loading wire:target="sendReply" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </button>
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-4 py-2 dark:border-slate-800">
                    <p class="text-[11px] text-slate-400">
                        <kbd class="rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] text-slate-600 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300">Ctrl</kbd>
                        +
                        <kbd class="rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 font-mono text-[10px] text-slate-600 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-300">Enter</kbd>
                        {{ __('messages.admin_sp_send_hint') }}
                    </p>
                    <button wire:click="askClose" type="button" class="text-[11px] font-semibold text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">{{ __('messages.admin_sp_close_ticket') }}</button>
                </div>

                @error('replyMessage')<p class="border-t border-red-100 bg-red-50 px-4 py-2 text-xs font-semibold text-red-600 dark:border-red-900/40 dark:bg-red-500/10 dark:text-red-400">{{ $message }}</p>@enderror
            </div>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                </div>
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('messages.admin_sp_ticket_closed_title') }}</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('messages.admin_sp_ticket_closed_hint') }}</p>
                <button wire:click="askReopen" type="button"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
                    {{ __('messages.admin_sp_reopen') }}
                </button>
            </div>
        @endif

        {{-- Management + Notes --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

            {{-- Management --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center gap-2 border-b border-slate-200 bg-slate-50/60 px-5 py-3 dark:border-slate-800 dark:bg-slate-800/40">
                    <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">{{ __('messages.admin_sp_mgmt_section') }}</p>
                </div>
                <div class="space-y-4 p-5">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1.5 block text-[11px] font-semibold text-slate-600 dark:text-slate-400">{{ __('messages.admin_sp_mgmt_status') }}</label>
                            <select wire:model.live="newStatus" wire:change="updateStatus"
                                    class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                <option value="open">{{ __('messages.status_open') }}</option>
                                <option value="in_progress">{{ __('messages.status_in_progress') }}</option>
                                <option value="answered">{{ __('messages.status_answered') }}</option>
                                <option value="closed">{{ __('messages.status_closed') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-[11px] font-semibold text-slate-600 dark:text-slate-400">{{ __('messages.admin_sp_mgmt_priority') }}</label>
                            <select wire:model.live="newPriority" wire:change="updatePriority"
                                    class="block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                <option value="low">{{ __('messages.priority_label_low') }}</option>
                                <option value="normal">{{ __('messages.priority_label_normal') }}</option>
                                <option value="high">{{ __('messages.priority_label_high') }}</option>
                                <option value="urgent">{{ __('messages.priority_label_urgent') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-slate-600 to-slate-800 text-xs font-bold text-white">{{ mb_strtoupper(mb_substr($activeTicket->user?->name ?? '?', 0, 1)) }}</div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $activeTicket->user?->name ?? __('messages.admin_sp_deleted_user') }}</p>
                                <p class="truncate text-[11px] text-slate-500 dark:text-slate-400">{{ $activeTicket->user?->email ?? '—' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_sp_mgmt_created') }}</p>
                            <p class="mt-0.5 text-xs font-semibold text-slate-700 dark:text-slate-200">{{ $activeTicket->created_at->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_sp_mgmt_last_reply') }}</p>
                            <p class="mt-0.5 text-xs font-semibold text-slate-700 dark:text-slate-200">{{ $activeTicket->last_replied_at ? $activeTicket->last_replied_at->diffForHumans() : '—' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_sp_mgmt_replies') }}</p>
                            <p class="mt-0.5 text-xs font-semibold text-slate-700 dark:text-slate-200">{{ $replies->count() }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_sp_mgmt_notes') }}</p>
                            <p class="mt-0.5 text-xs font-semibold text-slate-700 dark:text-slate-200">{{ $internalNotes->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Internal notes --}}
            <div class="overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm dark:border-amber-900/40 dark:bg-slate-900">
                <div class="flex items-center gap-2.5 border-b border-amber-200 bg-amber-50 px-5 py-3 dark:border-amber-900/40 dark:bg-amber-500/10">
                    <svg class="h-4 w-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-amber-800 dark:text-amber-300">{{ __('messages.admin_sp_notes_section') }}</p>
                    <span class="ml-auto rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:bg-amber-500/20 dark:text-amber-300">{{ __('messages.admin_sp_notes_admin_only') }}</span>
                </div>

                <div class="p-5">
                    @forelse($internalNotes as $note)
                        <div class="mb-3 rounded-xl border border-amber-100 bg-amber-50/40 p-3 dark:border-amber-900/30 dark:bg-amber-500/5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-xs font-semibold text-amber-900 dark:text-amber-200">{{ $note->user?->name ?? 'Admin' }}</p>
                                        <span class="text-[10px] text-amber-600/80 dark:text-amber-400/70">{{ $note->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1.5 whitespace-pre-wrap text-xs leading-6 text-slate-700 dark:text-slate-200">{{ $note->body }}</p>
                                </div>
                                <button wire:click="askDeleteNote({{ $note->id }})" type="button"
                                        class="shrink-0 rounded-lg p-1 text-slate-400 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10 dark:hover:text-red-400">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79"/></svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="mb-4 text-xs text-amber-700/70 dark:text-amber-400/70">{{ __('messages.admin_sp_no_notes') }}</p>
                    @endforelse

                    <div class="border-t border-amber-200 pt-4 dark:border-amber-900/40">
                        <div class="flex items-end gap-2">
                            <textarea wire:model="internalNote"
                                      @keydown.ctrl.enter.prevent="$wire.addInternalNote()"
                                      @keydown.meta.enter.prevent="$wire.addInternalNote()"
                                      rows="2"
                                      placeholder="{{ __('messages.admin_sp_note_placeholder') }}"
                                      class="block w-full resize-y rounded-xl border border-amber-200 bg-white px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-500/20 dark:border-amber-900/40 dark:bg-slate-800 dark:text-slate-100"></textarea>
                            <button wire:click="addInternalNote" type="button"
                                    class="flex h-[44px] shrink-0 items-center justify-center rounded-xl bg-amber-600 px-3 text-white shadow-sm transition hover:bg-amber-500">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            </button>
                        </div>
                        @error('internalNote')<p class="mt-2 text-[11px] font-semibold text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

    </div>
    </x-admin-shell>
@endif

{{-- MODALS --}}

{{-- Confirm: Close --}}
<x-admin-modal state="showConfirmClose" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_sp_confirm_close_title') }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ __('messages.admin_sp_confirm_close_body') }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_sp_btn_cancel') }}</button>
        <button wire:click="confirmClose" type="button" class="inline-flex items-center gap-2 rounded-xl bg-slate-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-500">{{ __('messages.admin_sp_btn_yes_close') }}</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Reopen --}}
<x-admin-modal state="showConfirmReopen" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_sp_confirm_reopen_title') }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ __('messages.admin_sp_confirm_reopen_body') }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_sp_btn_cancel') }}</button>
        <button wire:click="confirmReopen" type="button" class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">{{ __('messages.admin_sp_btn_reopen') }}</button>
    </x-slot:footer>
</x-admin-modal>

{{-- Confirm: Delete Note --}}
<x-admin-modal state="showConfirmDeleteNote" maxWidth="sm">
    <div class="py-2 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-500/10 dark:text-red-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_sp_confirm_del_note') }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ __('messages.admin_sp_confirm_del_note_body') }}</p>
    </div>
    <x-slot:footer>
        <button type="button" @click="open = false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('messages.admin_sp_btn_cancel') }}</button>
        <button wire:click="confirmDeleteNote" type="button" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500">{{ __('messages.admin_sp_btn_yes_delete') }}</button>
    </x-slot:footer>
</x-admin-modal>

</div>
