<div>
@php
    $statusLabels = ['open' => 'Açık', 'in_progress' => 'İşlemde', 'answered' => 'Yanıtlandı', 'closed' => 'Kapatıldı'];
    $statusColors = [
        'open'        => 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-400 dark:ring-sky-500/30',
        'in_progress' => 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/30',
        'answered'    => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/30',
        'closed'      => 'bg-slate-100 text-slate-700 ring-slate-500/20 dark:bg-slate-500/10 dark:text-slate-400 dark:ring-slate-500/30',
    ];
    $maxSignup = max(1, collect($signupSeries)->max('value'));
    $maxTicket = max(1, collect($ticketSeries)->max('value'));

    $kpis = [
        [
            'label' => 'Toplam Talep',
            'value' => $ticketStats['total'],
            'icon'  => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z',
            'iconBg' => 'bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400',
        ],
        [
            'label' => 'Açık Talepler',
            'value' => $ticketStats['open'],
            'icon'  => 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z',
            'iconBg' => 'bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400',
        ],
        [
            'label' => 'İşlemde',
            'value' => $ticketStats['in_progress'],
            'icon'  => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
            'iconBg' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
        ],
        [
            'label' => 'Acil',
            'value' => $ticketStats['urgent'],
            'icon'  => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
            'iconBg' => 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400',
        ],
    ];
@endphp

<x-admin-shell title="Kontrol Merkezi" subtitle="Sistem durumu, destek operasyonları ve kullanıcı genel görünümü.">
    <x-slot:actions>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            Kullanıcılar
        </a>
        <a href="{{ route('admin.support.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-violet-500">
            Talep Kuyruğu
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </a>
    </x-slot:actions>

    <div class="space-y-6">

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach($kpis as $k)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $k['iconBg'] }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $k['icon'] }}"/></svg>
                    </div>
                    <p class="mt-4 text-sm font-medium text-slate-500 dark:text-slate-400">{{ $k['label'] }}</p>
                    <p class="mt-1 text-3xl font-bold tracking-tight tabular-nums text-slate-900 dark:text-slate-50">{{ $k['value'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            {{-- Signups chart --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-5 flex items-baseline justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900 dark:text-slate-50">Yeni Kayıtlar</h3>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Son 7 gün</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold tabular-nums text-slate-900 dark:text-slate-50">+{{ collect($signupSeries)->sum('value') }}</p>
                        <p class="text-[11px] font-semibold text-violet-600 dark:text-violet-400">Toplam</p>
                    </div>
                </div>
                <div class="flex h-36 items-end justify-between gap-2">
                    @foreach($signupSeries as $point)
                        <div class="group flex flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-bold tabular-nums text-slate-400 transition group-hover:text-violet-600 dark:group-hover:text-violet-400">{{ $point['value'] }}</span>
                            <div class="w-full rounded-md bg-gradient-to-t from-violet-600 to-violet-400 transition group-hover:from-violet-700 group-hover:to-violet-500" style="height: {{ max(6, ($point['value'] / $maxSignup) * 100) }}%"></div>
                            <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tickets chart --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-5 flex items-baseline justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900 dark:text-slate-50">Yeni Talepler</h3>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Son 7 gün</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold tabular-nums text-slate-900 dark:text-slate-50">{{ collect($ticketSeries)->sum('value') }}</p>
                        <p class="text-[11px] font-semibold text-sky-600 dark:text-sky-400">Toplam</p>
                    </div>
                </div>
                <div class="flex h-36 items-end justify-between gap-2">
                    @foreach($ticketSeries as $point)
                        <div class="group flex flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-bold tabular-nums text-slate-400 transition group-hover:text-sky-600 dark:group-hover:text-sky-400">{{ $point['value'] }}</span>
                            <div class="w-full rounded-md bg-gradient-to-t from-sky-500 to-cyan-400 transition group-hover:from-sky-600 group-hover:to-cyan-500" style="height: {{ max(6, ($point['value'] / $maxTicket) * 100) }}%"></div>
                            <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- System Overview --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Sistem Geneli</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Anlık metrikler</p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/30">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    </span>
                    Canlı
                </span>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach([
                    ['Bebek Profilleri', $systemStats['babies'], 'M12 4.5v15m7.5-7.5h-15'],
                    ['AI Sohbet',         $systemStats['ai_conversations'], 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                    ['AI Mesaj',          $systemStats['ai_messages'], 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0z'],
                    ['Bugünkü Talep',     $systemStats['tickets_today'], 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25'],
                    ['Ort. Yanıt (sa)',   $systemStats['avg_response_hours'] ?? '—', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
                ] as [$lbl, $val, $icon])
                    <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                        <div class="flex items-center gap-2">
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $lbl }}</p>
                        </div>
                        <p class="mt-2 text-2xl font-bold tabular-nums text-slate-900 dark:text-slate-50">{{ $val }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Latest tickets + Sidebar --}}
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1fr)_320px]">

            {{-- Latest tickets --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4 dark:border-slate-800">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Son Destek Talepleri</h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">En yeni 5 talep</p>
                    </div>
                    <a href="{{ route('admin.support.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-500 dark:text-violet-400 dark:hover:text-violet-300">
                        Tümü
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                </div>
                @if($latestTickets->isEmpty())
                    <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                        </div>
                        <p class="mt-3 text-sm font-medium text-slate-500 dark:text-slate-400">Henüz destek talebi yok</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($latestTickets as $ticket)
                            <a href="{{ route('admin.support.index', ['ticket' => $ticket->id]) }}" class="group flex items-center gap-3 px-6 py-3.5 transition hover:bg-slate-50 dark:hover:bg-slate-800/60">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-xs font-bold text-white shadow-sm">
                                    {{ mb_strtoupper(mb_substr($ticket->user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $ticket->subject }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ $ticket->user->name }} &middot; {{ $ticket->replies_count }} yanıt</p>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $statusColors[$ticket->status] ?? $statusColors['closed'] }}">
                                    {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                                </span>
                                <svg class="hidden h-4 w-4 text-slate-300 transition-transform group-hover:translate-x-0.5 sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-4">

                {{-- Users mini --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-50">Kullanıcılar</h3>
                        <a href="{{ route('admin.users.index') }}" class="text-[11px] font-semibold text-violet-600 hover:text-violet-500 dark:text-violet-400">Tümü →</a>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3 text-center dark:border-slate-800 dark:bg-slate-800/40">
                            <p class="text-xl font-bold tabular-nums text-slate-900 dark:text-slate-50">{{ $userStats['total'] }}</p>
                            <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Toplam</p>
                        </div>
                        <div class="rounded-xl border border-violet-100 bg-violet-50/60 p-3 text-center dark:border-violet-900/40 dark:bg-violet-500/10">
                            <p class="text-xl font-bold tabular-nums text-violet-700 dark:text-violet-300">{{ $userStats['admins'] }}</p>
                            <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-violet-500">Admin</p>
                        </div>
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-3 text-center dark:border-emerald-900/40 dark:bg-emerald-500/10">
                            <p class="text-xl font-bold tabular-nums text-emerald-700 dark:text-emerald-300">{{ $userStats['today'] }}</p>
                            <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-emerald-600">Bugün</p>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="mb-4 text-sm font-semibold text-slate-900 dark:text-slate-50">Hızlı Aksiyonlar</h3>
                    <div class="space-y-2">
                        @foreach([
                            ['route' => 'admin.users.index',     'label' => 'Kullanıcı Yönetimi', 'iconBg' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400', 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                            ['route' => 'admin.support.index',   'label' => 'Destek Kuyruğu',     'iconBg' => 'bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400',     'icon' => 'M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
                            ['route' => 'admin.templates.index', 'label' => 'Yanıt Şablonları',   'iconBg' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',         'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2'],
                        ] as $a)
                            <a href="{{ route($a['route']) }}" class="group flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 transition hover:border-violet-300 hover:bg-violet-50/40 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-violet-700 dark:hover:bg-violet-500/10">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $a['iconBg'] }}">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $a['icon'] }}"/></svg>
                                </div>
                                <span class="flex-1 text-sm font-medium text-slate-700 dark:text-slate-200">{{ $a['label'] }}</span>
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
