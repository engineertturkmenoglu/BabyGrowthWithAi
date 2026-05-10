<div>
@php
    $statusLabels = [
        'open'        => __('messages.status_open'),
        'in_progress' => __('messages.status_in_progress'),
        'answered'    => __('messages.status_answered'),
        'closed'      => __('messages.status_closed'),
    ];
    $statusPill = [
        'open'        => 'bg-gradient-to-r from-sky-500 to-cyan-500 text-white shadow-sky-500/30',
        'in_progress' => 'bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-amber-500/30',
        'answered'    => 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-emerald-500/30',
        'closed'      => 'bg-gradient-to-r from-slate-500 to-slate-600 text-white shadow-slate-500/30',
    ];
    $maxSignup = max(1, collect($signupSeries)->max('value'));
    $maxTicket = max(1, collect($ticketSeries)->max('value'));

    $kpis = [
        [
            'label'    => __('messages.admin_kpi_total_tickets'),
            'value'    => $ticketStats['total'],
            'caption'  => __('messages.admin_kpi_all_time'),
            'gradient' => 'from-violet-500 via-purple-500 to-indigo-600',
            'glow'     => 'shadow-violet-500/40',
            'iconBg'   => 'from-violet-500 to-indigo-600',
            'numColor' => 'text-violet-600 dark:text-violet-300',
            'icon'     => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z',
        ],
        [
            'label'    => __('messages.admin_kpi_open_tickets'),
            'value'    => $ticketStats['open'],
            'caption'  => __('messages.admin_kpi_pending'),
            'gradient' => 'from-sky-500 via-cyan-500 to-blue-600',
            'glow'     => 'shadow-sky-500/40',
            'iconBg'   => 'from-sky-500 to-blue-600',
            'numColor' => 'text-sky-600 dark:text-sky-300',
            'icon'     => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',
        ],
        [
            'label'    => __('messages.admin_kpi_in_progress'),
            'value'    => $ticketStats['in_progress'],
            'caption'  => __('messages.admin_kpi_ongoing'),
            'gradient' => 'from-amber-400 via-orange-500 to-amber-600',
            'glow'     => 'shadow-amber-500/40',
            'iconBg'   => 'from-amber-500 to-orange-600',
            'numColor' => 'text-amber-600 dark:text-amber-300',
            'icon'     => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'label'    => __('messages.admin_kpi_urgent'),
            'value'    => $ticketStats['urgent'],
            'caption'  => __('messages.admin_kpi_immediate'),
            'gradient' => 'from-rose-500 via-pink-500 to-red-600',
            'glow'     => 'shadow-rose-500/40',
            'iconBg'   => 'from-rose-500 to-red-600',
            'numColor' => 'text-rose-600 dark:text-rose-300',
            'icon'     => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
        ],
    ];
@endphp

<x-admin-shell title="{{ __('messages.admin_control_center') }}" subtitle="{{ __('messages.admin_control_center_sub') }}">
    <x-slot:actions>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white/80 px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur transition hover:border-violet-300 hover:bg-white hover:text-violet-700 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-200 dark:hover:border-violet-500 dark:hover:text-violet-300">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            {{ __('messages.admin_btn_users') }}
        </a>
        <a href="{{ route('admin.support.index') }}" class="group relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-violet-600 via-indigo-600 to-violet-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/40 transition hover:shadow-violet-500/60">
            <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full"></span>
            <span class="relative">{{ __('messages.admin_btn_ticket_queue') }}</span>
            <svg class="relative h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </a>
    </x-slot:actions>

    <div class="space-y-6">

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach($kpis as $k)
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $k['gradient'] }}"></div>
                    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-gradient-to-br {{ $k['gradient'] }} opacity-10 blur-2xl transition group-hover:opacity-20"></div>

                    <div class="relative">
                        <div class="flex items-start justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br {{ $k['iconBg'] }} text-white shadow-lg {{ $k['glow'] }}">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $k['icon'] }}"/></svg>
                            </div>
                        </div>
                        <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $k['label'] }}</p>
                        <p class="mt-1.5 bg-gradient-to-br {{ $k['gradient'] }} bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums">{{ $k['value'] }}</p>
                        <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">{{ $k['caption'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            {{-- Signups chart --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-5 flex items-baseline justify-between">
                    <div>
                        <div class="mb-1 inline-flex items-center gap-2 rounded-full bg-violet-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-violet-700 dark:bg-violet-500/10 dark:text-violet-300">
                            <span class="h-1 w-1 rounded-full bg-violet-500"></span>
                            {{ __('messages.admin_chart_7days') }}
                        </div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_chart_new_signups') }}</h3>
                    </div>
                    <div class="text-right">
                        <p class="bg-gradient-to-br from-violet-600 to-indigo-600 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums">+{{ collect($signupSeries)->sum('value') }}</p>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_chart_total') }}</p>
                    </div>
                </div>
                <div class="flex h-36 items-end justify-between gap-2">
                    @foreach($signupSeries as $point)
                        <div class="group relative flex flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-bold tabular-nums text-slate-400 transition group-hover:text-violet-600 dark:group-hover:text-violet-300">{{ $point['value'] }}</span>
                            <div class="relative w-full overflow-hidden rounded-md bg-gradient-to-t from-violet-600 via-indigo-500 to-purple-400 shadow-md shadow-violet-500/20 transition group-hover:shadow-lg group-hover:shadow-violet-500/40" style="height: {{ max(8, ($point['value'] / $maxSignup) * 100) }}%">
                                <span class="absolute inset-0 bg-gradient-to-t from-white/0 via-white/10 to-white/30 opacity-0 transition group-hover:opacity-100"></span>
                            </div>
                            <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tickets chart --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-5 flex items-baseline justify-between">
                    <div>
                        <div class="mb-1 inline-flex items-center gap-2 rounded-full bg-sky-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-sky-700 dark:bg-sky-500/10 dark:text-sky-300">
                            <span class="h-1 w-1 rounded-full bg-sky-500"></span>
                            {{ __('messages.admin_chart_7days') }}
                        </div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_chart_new_tickets') }}</h3>
                    </div>
                    <div class="text-right">
                        <p class="bg-gradient-to-br from-sky-600 to-cyan-500 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums">{{ collect($ticketSeries)->sum('value') }}</p>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_chart_total') }}</p>
                    </div>
                </div>
                <div class="flex h-36 items-end justify-between gap-2">
                    @foreach($ticketSeries as $point)
                        <div class="group relative flex flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-bold tabular-nums text-slate-400 transition group-hover:text-sky-600 dark:group-hover:text-sky-300">{{ $point['value'] }}</span>
                            <div class="relative w-full overflow-hidden rounded-md bg-gradient-to-t from-sky-600 via-cyan-500 to-teal-400 shadow-md shadow-sky-500/20 transition group-hover:shadow-lg group-hover:shadow-sky-500/40" style="height: {{ max(8, ($point['value'] / $maxTicket) * 100) }}%">
                                <span class="absolute inset-0 bg-gradient-to-t from-white/0 via-white/10 to-white/30 opacity-0 transition group-hover:opacity-100"></span>
                            </div>
                            <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- System Overview --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_system_overview') }}</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('messages.admin_system_realtime') }}</p>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 px-3 py-1 text-[11px] font-bold text-white shadow-md shadow-emerald-500/30">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-white"></span>
                    </span>
                    {{ __('messages.admin_live_badge') }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach([
                    [__('messages.admin_metric_babies'),         $systemStats['babies'],                        'from-pink-500 to-rose-500',    'shadow-pink-500/30',    'M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z'],
                    [__('messages.admin_metric_ai_chats'),       $systemStats['ai_conversations'],             'from-fuchsia-500 to-purple-600','shadow-fuchsia-500/30', 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                    [__('messages.admin_metric_ai_messages'),    $systemStats['ai_messages'],                  'from-blue-500 to-indigo-600',   'shadow-blue-500/30',    'M3.75 7.5l16.5-4.125M12 6.75c-2.708 0-5.363.224-7.948.655C2.999 7.58 2.25 8.507 2.25 9.574v9.176A2.25 2.25 0 004.5 21h15a2.25 2.25 0 002.25-2.25V9.574c0-1.067-.75-1.994-1.802-2.169A48.329 48.329 0 0012 6.75z'],
                    [__('messages.admin_metric_tickets_today'),  $systemStats['tickets_today'],                'from-amber-500 to-orange-600',  'shadow-amber-500/30',   'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25'],
                    [__('messages.admin_metric_avg_response'),   $systemStats['avg_response_hours'] ?? '—',   'from-emerald-500 to-teal-600',  'shadow-emerald-500/30', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
                ] as [$lbl, $val, $grad, $glow, $icon])
                    <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-4 transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-800 dark:from-slate-800/40 dark:to-slate-900">
                        <div class="flex items-start justify-between">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br {{ $grad }} text-white shadow-md {{ $glow }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                            </div>
                        </div>
                        <p class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $lbl }}</p>
                        <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900 dark:text-slate-50">{{ $val }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Latest tickets + Sidebar --}}
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1fr)_320px]">

            {{-- Latest tickets --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between gap-2 border-b border-slate-200 bg-gradient-to-r from-slate-50 to-white px-6 py-4 dark:border-slate-800 dark:from-slate-800/50 dark:to-slate-900">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_latest_tickets') }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ __('messages.admin_latest_tickets_sub') }}</p>
                    </div>
                    <a href="{{ route('admin.support.index') }}" class="inline-flex items-center gap-1 rounded-lg bg-violet-50 px-3 py-1.5 text-xs font-bold text-violet-700 transition hover:bg-violet-100 dark:bg-violet-500/10 dark:text-violet-300 dark:hover:bg-violet-500/20">
                        {{ __('messages.admin_view_all') }}
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                </div>
                @if($latestTickets->isEmpty())
                    <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 dark:from-slate-800 dark:to-slate-700 dark:text-slate-500">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-600 dark:text-slate-300">{{ __('messages.admin_no_tickets') }}</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($latestTickets as $ticket)
                            <a href="{{ route('admin.support.index', ['ticket' => $ticket->id]) }}" class="group flex items-center gap-3 px-6 py-3.5 transition hover:bg-gradient-to-r hover:from-violet-50/50 hover:to-transparent dark:hover:from-violet-500/5">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-xs font-bold text-white shadow-md shadow-violet-500/30">
                                    {{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->subject }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $ticket->user->name }} &middot; {{ $ticket->replies_count }} {{ __('messages.admin_replies_suffix') }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider shadow-md {{ $statusPill[$ticket->status] ?? '' }}">
                                    {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                                </span>
                                <svg class="hidden h-4 w-4 text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-violet-500 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-4">

                {{-- Users mini --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_users_section') }}</h3>
                        <a href="{{ route('admin.users.index') }}" class="text-[11px] font-bold text-violet-600 hover:text-violet-500 dark:text-violet-400">{{ __('messages.admin_view_all') }} →</a>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="rounded-xl border border-slate-100 bg-gradient-to-br from-slate-50 to-white p-3 text-center dark:border-slate-800 dark:from-slate-800/40 dark:to-slate-900">
                            <p class="text-2xl font-bold tabular-nums text-slate-900 dark:text-slate-50">{{ $userStats['total'] }}</p>
                            <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ __('messages.admin_stat_total') }}</p>
                        </div>
                        <div class="rounded-xl border border-violet-200 bg-gradient-to-br from-violet-50 to-purple-50 p-3 text-center dark:border-violet-900/40 dark:from-violet-500/10 dark:to-purple-500/10">
                            <p class="bg-gradient-to-br from-violet-600 to-purple-600 bg-clip-text text-2xl font-bold tabular-nums text-transparent dark:from-violet-300 dark:to-purple-300">{{ $userStats['admins'] }}</p>
                            <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-violet-500">{{ __('messages.admin_stat_admin') }}</p>
                        </div>
                        <div class="rounded-xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-teal-50 p-3 text-center dark:border-emerald-900/40 dark:from-emerald-500/10 dark:to-teal-500/10">
                            <p class="bg-gradient-to-br from-emerald-600 to-teal-600 bg-clip-text text-2xl font-bold tabular-nums text-transparent dark:from-emerald-300 dark:to-teal-300">{{ $userStats['today'] }}</p>
                            <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-emerald-600">{{ __('messages.admin_stat_today') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="mb-4 text-sm font-bold text-slate-900 dark:text-slate-50">{{ __('messages.admin_quick_actions') }}</h3>
                    <div class="space-y-2">
                        @foreach([
                            ['route' => 'admin.users.index',     'label' => __('messages.admin_link_user_mgmt'),     'grad' => 'from-emerald-500 to-teal-600', 'glow' => 'shadow-emerald-500/40', 'hoverBg' => 'hover:from-emerald-50/40 hover:to-teal-50/40 dark:hover:from-emerald-500/5 dark:hover:to-teal-500/5', 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                            ['route' => 'admin.support.index',   'label' => __('messages.admin_link_support_queue'),  'grad' => 'from-violet-500 to-indigo-600', 'glow' => 'shadow-violet-500/40', 'hoverBg' => 'hover:from-violet-50/40 hover:to-indigo-50/40 dark:hover:from-violet-500/5 dark:hover:to-indigo-500/5', 'icon' => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                            ['route' => 'admin.templates.index', 'label' => __('messages.admin_link_templates'),      'grad' => 'from-amber-500 to-orange-600',  'glow' => 'shadow-amber-500/40',  'hoverBg' => 'hover:from-amber-50/40 hover:to-orange-50/40 dark:hover:from-amber-500/5 dark:hover:to-orange-500/5',   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2'],
                        ] as $a)
                            <a href="{{ route($a['route']) }}" class="group flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 transition hover:border-transparent hover:bg-gradient-to-r {{ $a['hoverBg'] }} dark:border-slate-800 dark:bg-slate-900">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br {{ $a['grad'] }} text-white shadow-md {{ $a['glow'] }}">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $a['icon'] }}"/></svg>
                                </div>
                                <span class="flex-1 text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $a['label'] }}</span>
                                <svg class="h-4 w-4 text-slate-300 transition-transform group-hover:translate-x-0.5 group-hover:text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-admin-shell>
</div>
